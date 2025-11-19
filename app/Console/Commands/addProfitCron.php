<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Profit;
use App\Models\Investment;
use App\Models\InvestPlan;
use Illuminate\Support\Facades\Log;

class addProfitCron extends Command
{
    protected $signature = 'profitcron:daily';
    protected $description = 'Add daily profit earning to the user (randomized but monthly total = 0.4% × days).';

    public function __construct()
    {
        parent::__construct();
    }

    public function handle()
    {

        $alreadyRan = Profit::whereDate('created_at', today())->exists();
        if ($alreadyRan) {
            Log::info("Today's profit already added. Cron skipped.");
            return;
        }

        dd('dd');
        try {
            $daysInMonth = now()->daysInMonth;
            $basePercentage = 0.4; // fixed base percentage

            // Generate or load monthly random percentages
            $monthKey = 'profit_percentages_' . now()->format('Y_m');
            if (!cache()->has($monthKey)) {
                $percentages = $this->generateMonthlyPercentages($daysInMonth, $basePercentage);
                cache()->put($monthKey, $percentages, now()->endOfMonth());
            }
            $percentages = cache()->get($monthKey);

            // Get today's percentage
            $dayIndex = now()->day - 1; // zero-based index
            $todayPercentage = $percentages[$dayIndex];

            // Apply profits
            Investment::where('status', 'approved')->chunk(500, function ($investments) use ($todayPercentage) {
                foreach ($investments as $data) {
                    $user = User::find($data->user_id);
                    if (!$user || $user->status !== 'active') {
                        continue;
                    }

                    if ($data->created_at->addYear() <= now()) {
                        $data->status = 'expire';
                        $data->update();
                    }

                    // Check for plan-specific percentage
                    if (in_array($data->invest_plan, [1, 6])) {
                        $plan = InvestPlan::find($data->invest_plan);
                        if ($plan && $plan->daily_per) {
                            $profitPercentage = $plan->daily_per; // use plan-defined percentage
                        } else {
                            $profitPercentage = $todayPercentage; // fallback
                        }
                    } else {
                        $profitPercentage = $todayPercentage;
                    }

                    // Calculate profit
                    $calDailyProfit = round($data->amount * ($profitPercentage / 100), 2);

                    // Save profit record
                    $profit = new Profit();
                    $profit->user_id = $user->id;
                    $profit->invest_id = $data->id;
                    $profit->amount = $data->amount;
                    $profit->percentage = $profitPercentage;
                    $profit->profit = $calDailyProfit;
                    $profit->save();

                    // Update user's total profit
                    $user->profit += $calDailyProfit;
                    $user->save();
                }
            });

            Log::info('Profit cron ran successfully on ' . now()->toDateTimeString() . ' | Today % = ' . $todayPercentage);
        } catch (\Exception $ex) {
            Log::error('Profit cron failed on ' . now()->toDateTimeString() . ' | Error: ' . $ex->getMessage());
        }
    }

    /**
     * Generate random daily percentages for the month
     * Ensures that sum = basePercentage × daysInMonth
     */
    private function generateMonthlyPercentages($daysInMonth, $basePercentage)
    {
        $totalMonthlyPercent = $basePercentage * $daysInMonth; // e.g. 0.4 × 30 = 12%

        // Generate random weights
        $randomNumbers = [];
        for ($i = 0; $i < $daysInMonth; $i++) {
            $randomNumbers[] = mt_rand(1, 100);
        }

        $sum = array_sum($randomNumbers);

        // Convert weights into percentages
        $percentages = [];
        foreach ($randomNumbers as $rand) {
            $percentages[] = round(($rand / $sum) * $totalMonthlyPercent, 4);
        }

        // Adjust rounding difference
        $diff = $totalMonthlyPercent - array_sum($percentages);
        $percentages[0] += $diff;

        return $percentages;
    }
}
