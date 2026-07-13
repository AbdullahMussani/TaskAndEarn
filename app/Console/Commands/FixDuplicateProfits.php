<?php
namespace App\Console\Commands;
use App\Models\Profit;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
class FixDuplicateProfits extends Command
{
    protected $signature = 'fix:duplicate-profits';
    protected $description = 'Remove duplicate profits for 10 Dec and 11 Dec 2025 while keeping 1 record per user + invest + date';
   public function handle()
{
    $datesToFix = [
        '2025-12-10',
        '2025-12-11'
    ];
    $totalDeleted = 0;
    foreach ($datesToFix as $date) {
        $this->info("Fixing duplicates for date: $date");
        $groups = Profit::select(
                'user_id',
                'invest_id',
                DB::raw('DATE(created_at) as profit_date'),
                DB::raw('COUNT(*) as total')
            )
            ->whereDate('created_at', $date)
            ->groupBy('user_id', 'invest_id', DB::raw('DATE(created_at)'))
            ->having('total', '>', 1)
            ->get();
        foreach ($groups as $grp) {
            $records = Profit::where('user_id', $grp->user_id)
                ->where('invest_id', $grp->invest_id)
                ->whereDate('created_at', $date)
                ->orderBy('id', 'asc')
                ->get();
            $keep = $records->first();
            $duplicates = $records->skip(1);
            // Sum of duplicate profits
            $extraProfit = $duplicates->sum('profit');
            // Adjust user balance
            $user = \App\Models\User::find($grp->user_id);
            if ($user) {
                $user->profit -= $extraProfit;
                if ($user->profit < 0) $user->profit = 0;
                $user->save();
            }
            // Delete duplicates
            Profit::whereIn('id', $duplicates->pluck('id'))->delete();
            $totalDeleted += $duplicates->count();
            $this->info("User {$grp->user_id} | Extra removed: $extraProfit | Deleted rows: " . $duplicates->count());
        }
    }
    $this->info("TOTAL DUPLICATE ROWS DELETED: $totalDeleted");
    return 0;
}
}