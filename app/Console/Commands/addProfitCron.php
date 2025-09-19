<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\Profit;
use App\Models\Investment;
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

                    if ($user && $user->status == 'active') {
                        $calDailyProfit = round($data->amount * ($todayPercentage / 100), 2);

                        $profit = new Profit();
                        $profit->user_id = $user->id;
                        $profit->invest_id = $data->id;
                        $profit->amount = $data->amount;
                        $profit->percentage = $todayPercentage;
                        $profit->profit = $calDailyProfit;
                        $profit->save();

                        $user->profit += $calDailyProfit;
                        $user->update();
                    }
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
