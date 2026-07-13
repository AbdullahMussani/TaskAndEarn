<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Profit;
use App\Models\Investment;
use App\Models\LevelBonus;
use App\Models\Withdraw;
use Carbon\Carbon;
class addProfitCron extends Command
{
    protected $signature = 'profitcron:daily';
    protected $description = 'Add daily profit based on old or new ROI rules (only once per 24 hours)';
    public function handle()
    {
        try {
            $now = Carbon::now(config('app.timezone', 'Asia/Karachi'));

            if (in_array($now->dayOfWeekIso, [6, 7], true)) {
                Log::info("addProfitCron SKIPPED due to weekend | Date: {$now->toDateString()}");
                return;
            }

            // ✅ Eid Holiday Hold: Skip profit from 20–23 March 2026 (server/app timezone)
            $today = $now->toDateString();
            $eidHoldDates = [
                '2026-03-20',
                '2026-03-21',
                '2026-03-22',
                '2026-03-23',
            ];

            if (in_array($today, $eidHoldDates, true)) {
                Log::info("addProfitCron SKIPPED due to Eid holidays | Date: {$today}");
                return;
            }

            if ($now->copy()->startOfDay()->lt(Carbon::parse('2026-06-01')->startOfDay())) {
                Log::info("addProfitCron SKIPPED | Global profit paused until 2026-06-01 | Date: {$now->toDateString()}");
                return;
            }

            Investment::where('status', 'approved')->chunk(500, function ($investments) {
                foreach ($investments as $data) {
                    // ---- 0) Check if profit already added TODAY ----
                    $alreadyAddedToday = Profit::where('invest_id', $data->id)
                        ->whereDate('created_at', Carbon::today())
                        ->exists();
                    if ($alreadyAddedToday) {
                        continue;
                    }
                    // ---- 1) Already expired? ----
                    if ($data->status === 'expire') {
                        continue;
                    }
                    // ---- 2) Expiry date ----
                    if ($data->expiry_date && now()->greaterThanOrEqualTo($data->expiry_date)) {
                        $data->status = 'expire';
                        $data->save();
                        continue;
                    }
                    $user = User::find($data->user_id);
                    if (!$user || $user->status !== 'active') {
                        continue;
                    }

                    // ======================================
                    //        ROI CALCULATION LOGIC
                    // ======================================
                    if ($data->invest_plan == 6) {
                        // :star: Plan 6 ko hum hamesha 50% monthly denge
                        // Old or New user — doesn’t matter
                        $dailyPercentage = 50 / 30;   // 1.666%
                    } else {
                        // OLD plans (created before 14 Dec 2025)
                        if ($data->created_at < '2025-12-14 00:00:00') {
                            $dailyPercentage = 0.4;  // old global ROI
                        } else {
                            // NEW ROI RULES for non-plan-6
                            if (in_array($data->invest_plan, [1, 5])) {
                                $dailyPercentage = 25 / 30;   // 0.833%
                            } else {
                                $dailyPercentage = 12 / 30;   // 0.4%
                            }
                        }
                    }
                    // ---- Calculate daily profit ----
                    $calDailyProfit = round($data->amount * ($dailyPercentage / 100), 2);
                    // ---- Save profit entry ----
                    $profit = new Profit();
                    $profit->user_id    = $user->id;
                    $profit->invest_id  = $data->id;
                    $profit->amount     = $data->amount;
                    $profit->percentage = $dailyPercentage;
                    $profit->profit     = $calDailyProfit;
                    $profit->save();
                    $user->profit += $calDailyProfit;
                    $user->save();
                    // ========================================
                    //        2x / 3x LIMIT CHECK
                    // ========================================
                    $planMultiplier = ($data->invest_plan == 6) ? 2 : 3;
                    $totalProfit      = Profit::where('invest_id', $data->id)->sum('profit');
                    $totalLevelIncome = LevelBonus::where('from', $data->user_id)->sum('amount');
                    $totalWithdraw = Withdraw::where('user_id', $user->id)
                        ->whereNotIn('withdraw_method', ['profit-balance', 'level-income', 'task-earning'])
                        ->sum('amount');
                    $totalEarned = $totalProfit + $totalLevelIncome + $totalWithdraw;
                    $earningLimit = $data->amount * $planMultiplier;
                    if ($totalEarned >= $earningLimit) {
                        $data->status = 'expire';
                        $data->save();
                        continue;
                    }
                }
            });
            Log::info("Profit cron executed successfully at " . now());
        } catch (\Exception $ex) {
            Log::error("Profit Cron Error: " . $ex->getMessage());
        }
    }
}