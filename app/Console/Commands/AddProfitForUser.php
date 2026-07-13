<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Profit;
use App\Models\Investment;
use App\Services\ProfitEligibilityService;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class AddProfitForUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profit:add-for-user 
                            {user_id : The ID of the user}
                            {--date= : Single date to add profit for (Y-m-d format)}
                            {--start-date= : Start date for date range (Y-m-d format)}
                            {--end-date= : End date for date range (Y-m-d format)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Add daily profit for a specific user on a specific date or date range';

    // Cutoff date for NEW ROI rates
    private const CUTOFF_DATE = '2025-12-01';

    public function __construct(
        private ProfitEligibilityService $profitEligibilityService
    ) {
        parent::__construct();
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $userId = $this->argument('user_id');
        $singleDate = $this->option('date');
        $startDate = $this->option('start-date');
        $endDate = $this->option('end-date');

        // Validate date inputs
        if ($singleDate && ($startDate || $endDate)) {
            $this->error('Cannot use --date with --start-date/--end-date. Use either single date or date range.');
            return 1;
        }

        if (($startDate && !$endDate) || (!$startDate && $endDate)) {
            $this->error('Both --start-date and --end-date are required for date range.');
            return 1;
        }

        // Determine date range
        $dates = [];
        try {
            if ($singleDate) {
                $dates[] = Carbon::parse($singleDate);
            } elseif ($startDate && $endDate) {
                $start = Carbon::parse($startDate);
                $end = Carbon::parse($endDate);
                
                if ($end->lt($start)) {
                    $this->error('End date must be after start date.');
                    return 1;
                }
                
                // Generate all dates in range
                while ($start->lte($end)) {
                    $dates[] = $start->copy();
                    $start->addDay();
                }
            } else {
                // Default to today
                $dates[] = now();
            }
        } catch (\Exception $e) {
            $this->error('Invalid date format. Use Y-m-d format (e.g., 2025-12-21)');
            return 1;
        }

        $this->info('========================================');
        $this->info('ADD PROFIT FOR SPECIFIC USER');
        $this->info("User ID: {$userId}");
        if (count($dates) === 1) {
            $this->info("Profit Date: {$dates[0]->format('Y-m-d')}");
        } else {
            $this->info("Date Range: {$dates[0]->format('Y-m-d')} to {$dates[count($dates)-1]->format('Y-m-d')}");
            $this->info("Total Days: " . count($dates));
        }
        $this->info('========================================');

        // Check if user exists
        $user = User::find($userId);
        if (!$user) {
            $this->error("User with ID {$userId} not found!");
            return 1;
        }

        // Check if user is active
        if ($user->status !== 'active') {
            $this->warn("User {$userId} is not active (Status: {$user->status})");
            if (!$this->confirm('Do you want to continue anyway?')) {
                return 0;
            }
        }

        $cutoffDate = Carbon::parse(self::CUTOFF_DATE)->startOfDay();

        // Get all approved investments for this user
        $investments = Investment::where('status', 'approved')
            ->where('user_id', $userId)
            ->get();

        if ($investments->isEmpty()) {
            $this->warn("No approved investments found for user {$userId}");
            return 0;
        }

        $this->info("Found {$investments->count()} approved investment(s) for this user");
        $this->line('');

        // Process each date
        $grandTotalProfitsAdded = 0;
        $grandTotalProfitAmount = 0;

        $profitResumeDate = Carbon::parse('2026-06-01')->startOfDay();

        foreach ($dates as $profitDate) {
            if ($profitDate->copy()->startOfDay()->lt($profitResumeDate)) {
                $this->warn("Skipping {$profitDate->format('Y-m-d')}: daily profit paused until 2026-06-01.");
                continue;
            }

            if (count($dates) > 1) {
                $this->line('');
                $this->info("📅 Processing Date: {$profitDate->format('Y-m-d')}");
                $this->line(str_repeat('-', 60));
            }

            $dailyProfitsAdded = 0;
            $dailyProfitAmount = 0;

            foreach ($investments as $investment) {
                if (count($dates) === 1) {
                    $this->line("Processing Investment ID: {$investment->id} (Amount: {$investment->amount})");
                }

                // DUPLICATE CHECK
                $alreadyExists = Profit::where('invest_id', $investment->id)
                    ->whereBetween('created_at', [
                        $profitDate->copy()->startOfDay(),
                        $profitDate->copy()->endOfDay()
                    ])
                    ->exists();

                if ($alreadyExists) {
                    if (count($dates) === 1) {
                        $this->warn("  ⚠️  Profit already exists for this date. Skipping.");
                    }
                    continue;
                }

                // PER-INVESTMENT 2X CHECK (recalculate each time for accuracy)
                $investmentAmount = (float) $investment->amount;
                $totalInvestmentProfit = Profit::where('invest_id', $investment->id)
                    ->sum('profit');
                $profitLimit2x = $investmentAmount * 2;

                if ($totalInvestmentProfit >= $profitLimit2x) {
                    if (count($dates) === 1) {
                        $this->warn("  ⚠️  Investment has reached 2X limit. Skipping.");
                        $this->line("     Current Profit: {$totalInvestmentProfit} / Limit: {$profitLimit2x}");
                    }
                    continue;
                }

                if ($this->profitEligibilityService->shouldSkipWeekendProfit($userId, $investment, $profitDate)) {
                    if (count($dates) === 1) {
                        $this->warn("  ⚠️  Weekend skip: 25% monthly ROI — no profit on Sat/Sun.");
                    }
                    continue;
                }

                // DAILY ROI % CALCULATION
                if ((int) $investment->invest_plan === 6) {
                    // Special Plan
                    $dailyPercentage = 50 / 30; // 1.667%
                } else {
                    $createdAt = Carbon::parse($investment->created_at);
                    if ($createdAt->greaterThanOrEqualTo($cutoffDate)) {
                        // New rates
                        $dailyPercentage = in_array((int) $investment->invest_plan, [1, 5])
                            ? (25 / 30)   // 0.833%
                            : (12 / 30);  // 0.4%
                    } else {
                        // Old rate
                        $dailyPercentage = 0.4;
                    }
                }

                // CALCULATE PROFIT
                $dailyProfit = round(
                    $investmentAmount * ($dailyPercentage / 100),
                    2
                );

                // Cap profit to stay within 2X
                if (($totalInvestmentProfit + $dailyProfit) > $profitLimit2x) {
                    $dailyProfit = max(0, $profitLimit2x - $totalInvestmentProfit);
                }

                if ($dailyProfit <= 0) {
                    if (count($dates) === 1) {
                        $this->warn("  ⚠️  Calculated profit is 0. Skipping.");
                    }
                    continue;
                }

                // SAVE PROFIT WITH MANUAL DATE
                $profit = new Profit();
                $profit->user_id    = $user->id;
                $profit->invest_id  = $investment->id;
                $profit->amount     = $investmentAmount;
                $profit->percentage = $dailyPercentage;
                $profit->profit     = $dailyProfit;
                $profit->created_at = $profitDate;
                $profit->updated_at = $profitDate;
                $profit->save();

                // Update user profit balance
                $user->increment('profit', $dailyProfit);

                if (count($dates) === 1) {
                    $this->info("  ✅ Profit Added: {$dailyProfit} (Rate: {$dailyPercentage}%)");
                    $this->line("     New Total: " . ($totalInvestmentProfit + $dailyProfit) . " / {$profitLimit2x}");
                }

                $dailyProfitsAdded++;
                $dailyProfitAmount += $dailyProfit;
            }

            if (count($dates) > 1 && $dailyProfitsAdded > 0) {
                $this->info("✅ Day Total: {$dailyProfitsAdded} profit(s) added, Amount: {$dailyProfitAmount}");
            }

            $grandTotalProfitsAdded += $dailyProfitsAdded;
            $grandTotalProfitAmount += $dailyProfitAmount;
        }

        $this->line('');
        $this->info('========================================');
        $this->info("TOTAL PROFITS ADDED: {$grandTotalProfitsAdded}");
        $this->info("TOTAL PROFIT AMOUNT: {$grandTotalProfitAmount}");
        $this->info('========================================');

        return 0;
    }
}
