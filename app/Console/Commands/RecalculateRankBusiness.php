<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use App\Models\RankAchievement;
use App\Services\RankService;

/**
 * Recalculate direct business (current_cycle_business) for all relevant users.
 * Uses new rules: only REAL investments, only after cutoff date.
 * Use this once to fix old counts that included gift/dummy.
 */
class RecalculateRankBusiness extends Command
{
    protected $signature = 'rank:recalculate-business 
                            {--dry-run : Show what would be done without saving}';

    protected $description = 'Recalculate rank direct business for all users (only real investments, after cutoff date)';

    public function handle()
    {
        $dryRun = $this->option('dry-run');

        if ($dryRun) {
            $this->warn('DRY RUN – no changes will be saved.');
        }

        $rankService = app(RankService::class);

        // Users who have rank_achievements OR who have direct referrals
        $userIdsFromRank = RankAchievement::pluck('user_id')->unique();
        $userIdsFromReferrals = User::has('referrals')->pluck('id');
        $userIds = $userIdsFromRank->merge($userIdsFromReferrals)->unique()->values();

        $this->info('Users to recalculate: ' . $userIds->count());

        $bar = $this->output->createProgressBar($userIds->count());
        $bar->start();

        $updated = 0;
        foreach ($userIds as $userId) {
            $user = User::find($userId);
            if (!$user) {
                $bar->advance();
                continue;
            }

            if (!$dryRun) {
                $rankService->recalculateUser($user);
            }
            $updated++;
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info($dryRun
            ? 'Dry run complete. Run without --dry-run to apply changes.'
            : "Recalculated direct business for {$updated} users. Only real investments after cutoff date are counted now."
        );

        return 0;
    }
}
