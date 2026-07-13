<?php

namespace App\Services;

use App\Models\{User, Rank, RankAchievement, RankSalary, Investment, TaskView, ReffEarning, Reward, Profit, SpreadIncome, LevelBonus};
use Carbon\Carbon;
use Illuminate\Support\Facades\{Cache, DB, Log};

/**
 * Unified Rank Service
 * 
 * Handles all rank-related functionality:
 * - Rank Progression (tracking investments, promoting users)
 * - Rank Expiration (checking and handling expired ranks)
 * - Rank Salary (calculating and distributing monthly salaries)
 */
class RankService
{
    // ==========================================
    // RANK PROGRESSION METHODS
    // ==========================================
    
    /**
     * Track approved investment and update user rank
     */
    public function trackInvestment(Investment $investment)
    {
        if ($investment->status !== 'approved') {
            return;
        }

        // Only count real investments (not gift/dummy) for direct business
        $investType = strtolower(trim((string) ($investment->invest_type ?? '')));
        if ($investType !== 'real') {
            return;
        }
        
        $investor = $investment->user;
        $sponsor = $investor->Parent;
        
        if (!$sponsor || $investment->created_at < $this->getTrackingStartDate()) {
            return;
        }
        
        // Get or create current active achievement
        $currentAchievement = $this->getCurrentAchievement($sponsor);
        
        // Check expiration before updating
        if ($currentAchievement) {
            $this->checkAndHandleExpiration($sponsor, $currentAchievement);
            
            // Reload in case it was expired and deleted
            $currentAchievement = $this->getCurrentAchievement($sponsor);
        }
        
        // If no current achievement, create a tracking record
        if (!$currentAchievement) {
            $currentAchievement = $this->createTrackingRecord($sponsor);
        }
        
        // Check if user is already at max rank (Rank 7)
        if ($sponsor->rank && $sponsor->currentRank && $sponsor->currentRank->level >= 7) {
            Log::info("User {$sponsor->id} is at max rank (Level 7). Not tracking business until expiration.");
            return;
        }
        
        // Add investment to business total
        $currentAchievement->current_cycle_business += $investment->amount;
        $currentAchievement->save();
        
        // Check for rank promotion
        $this->checkForPromotion($sponsor, $currentAchievement);
    }
    
    /**
     * Get user's current active achievement
     */
    private function getCurrentAchievement(User $user): ?RankAchievement
    {
        return RankAchievement::where('user_id', $user->id)
            ->where('is_current_active', true)
            ->first();
    }
    
    /**
     * Create tracking record for user with no rank
     */
    private function createTrackingRecord(User $user): RankAchievement
    {
        return RankAchievement::create([
            'user_id' => $user->id,
            'rank_id' => null,
            'direct_business_at_achievement' => 0,
            'current_cycle_business' => 0,
            'instant_reward_amount' => 0,
            'instant_reward_paid' => true,
            'achieved_at' => now(),
            'expires_at' => null,
            'is_current_active' => true,
        ]);
    }
    
    /**
     * Check if user should be promoted to next rank
     */
   private function checkForPromotion(User $user, RankAchievement $currentAchievement)
    {
        $currentRankLevel = $user->currentRank ? (int) $user->currentRank->level : 0;
        $targetRankLevel = $this->calculateTargetRankLevel($currentAchievement->current_cycle_business);
        
        Log::info("Rank Check for User {$user->id}: Current Level {$currentRankLevel}, Business {$currentAchievement->current_cycle_business}, Target Level {$targetRankLevel}");

        if ($targetRankLevel > $currentRankLevel) {
            $targetRank = Rank::where('level', $targetRankLevel)->first();
            
            if ($targetRank) {
                $this->promoteToRank($user, $targetRank, $currentAchievement);
            }
        }
    }
    
    /**
     * Calculate rank level from business amount
     */
    private function calculateTargetRankLevel($business): int
    {
        if ($business < 5000) return 0;
        return min(7, floor($business / 5000));
    }
    
    /**
     * Promote user to new rank
     */
    private function promoteToRank(User $user, Rank $rank, RankAchievement $oldAchievement)
    {
        DB::transaction(function() use ($user, $rank, $oldAchievement) {
            // Deactivate old achievement
            $oldAchievement->is_current_active = false;
            $oldAchievement->save();
            
            // Create new achievement for new rank
            $newAchievement = RankAchievement::create([
                'user_id' => $user->id,
                'rank_id' => $rank->id,
                'direct_business_at_achievement' => $oldAchievement->current_cycle_business,
                'current_cycle_business' => $oldAchievement->current_cycle_business,
                'instant_reward_amount' => $rank->instant_reward,
                'instant_reward_paid' => false,
                'achieved_at' => now(),
                'expires_at' => now()->addMonths(5), // Expires after 5 months
                'is_current_active' => true,
            ]);
            
            // Update user's rank in users table
            $user->rank = $rank->id;
            $user->save();
            
            // Mark instant reward as "paid"
            $this->markInstantRewardPaid($newAchievement);
            
            Log::info("User {$user->id} promoted to Rank {$rank->level} ({$rank->name})");
        });
    }
    
    /**
     * Mark instant reward as paid
     */
    private function markInstantRewardPaid(RankAchievement $achievement)
    {
        $achievement->instant_reward_paid = true;
        $achievement->reward_paid_at = now();
        $achievement->save();
        
        Log::info("Marked instant reward of {$achievement->instant_reward_amount} as paid for user {$achievement->user_id}");
    }
    
    /**
     * Recalculate user's progress from scratch
     */
    public function recalculateUser(User $user)
    {
        $startDate = $this->getTrackingStartDate();
        
        $totalBusiness = Investment::whereHas('user', function($q) use ($user) {
                $q->where('referral_id', $user->id);
            })
            ->where('created_at', '>=', $startDate)
            ->where('status', 'approved')
            ->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['real'])
            ->sum('amount');
        
        // Get or create current achievement
        $achievement = $this->getCurrentAchievement($user);
        if (!$achievement) {
            $achievement = $this->createTrackingRecord($user);
        }
        
        $achievement->current_cycle_business = $totalBusiness;
        $achievement->save();
        
        $this->checkForPromotion($user, $achievement);
        
        return $totalBusiness;
    }
    
    // ==========================================
    // RANK EXPIRATION METHODS
    // ==========================================
    
    /**
     * Check ALL users for rank expiration (runs via middleware)
     * Uses global cache to run at most once per hour
     */
    public function checkAllUsersExpiration(): int
    {
        $cacheKey = "rank_expiration_all_users_" . now()->format('Y-m-d-H');
        
        // Check at most once per hour globally
        if (Cache::has($cacheKey)) {
            return 0;
        }
        
        // Mark as checked for this hour
        Cache::put($cacheKey, true, now()->addHour());
        
        // Find all expired ranks
        $expiredAchievements = RankAchievement::where('is_current_active', true)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->with('user')
            ->get();
        
        $count = 0;
        foreach ($expiredAchievements as $achievement) {
            if ($achievement->user) {
                $this->handleExpiration($achievement->user, $achievement);
                $count++;
            }
        }
        
        if ($count > 0) {
            Log::info("Batch rank expiration: Reset {$count} user(s) to NO RANK.");
        }
        
        // Run rank salary calculation (on 28th)
        $this->calculateMonthlySalaries();
        
        return $count;
    }
    
    /**
     * Check and handle rank expiration for single user
     */
    public function checkAndHandleExpiration(User $user, RankAchievement $achievement = null)
    {
        if (!$achievement) {
            $achievement = $this->getCurrentAchievement($user);
        }
        
        if (!$achievement || !$achievement->expires_at) {
            return;
        }
        
        if (now()->greaterThan($achievement->expires_at)) {
            $this->handleExpiration($user, $achievement);
        }
    }
    
    /**
     * Reset user to NO RANK when expired
     */
    private function handleExpiration(User $user, RankAchievement $achievement): void
    {
        DB::transaction(function() use ($user, $achievement) {
            // Deactivate expired achievement
            $achievement->is_current_active = false;
            $achievement->save();
            
            // Reset user to NO RANK (null)
            $user->rank = null;
            $user->save();
            
            Log::info("Rank expired for user {$user->id}. Reset to NO RANK.");
        });
    }
    
    // ==========================================
    // RANK SALARY METHODS
    // ==========================================
    
    /**
     * Calculate and create monthly salary records on 28th
     * Salary periods are based on rank achievement date
     */
    public function calculateMonthlySalaries(): int
    {
        // Only run on 28th
        if (now()->day != 28) {
            return 0;
        }
        
        // Cache: Run once per month
        $cacheKey = "rank_salary_calculated_" . now()->format('Y-m');
        
        if (Cache::has($cacheKey)) {
            return 0;
        }
        
        Cache::put($cacheKey, true, now()->addMonth());
        
        // Get all users with active ranks
        $activeAchievements = RankAchievement::where('is_current_active', true)
            ->whereNotNull('rank_id')
            ->with(['user', 'user.currentRank'])
            ->get();
        
        $totalRecords = 0;
        
        foreach ($activeAchievements as $achievement) {
            if ($achievement->user && $achievement->user->currentRank) {
                $totalRecords += $this->processUserSalaries($achievement->user, $achievement);
            }
        }
        
        Log::info("Rank Salary: Created {$totalRecords} salary records on " . now()->format('Y-m-d'));
        
        return $totalRecords;
    }
    
    /**
     * Process salaries for a single user
     */
    private function processUserSalaries(User $user, RankAchievement $achievement): int
    {
        if (!$user->currentRank) {
            return 0;
        }
        $rankLevel = $user->currentRank->level;
        $recordsCreated = 0;
        
        // Determine period for this salary payment
        $salaryPeriod = $this->calculateSalaryPeriod($achievement);
        
        if (!$salaryPeriod) {
            return 0;
        }
        
        // Get parent chain
        $parents = $this->getParentChain($user, $rankLevel);
        
        // Create salary record for each parent level
        foreach ($parents as $level => $parent) {
            $salary = $this->createSalaryRecord($user, $parent, $level + 1, $salaryPeriod);
            if ($salary) {
                $recordsCreated++;
            }
        }
        
        return $recordsCreated;
    }
    
    /**
     * Calculate salary period (MAX 6 PAYMENTS)
     */
    private function calculateSalaryPeriod(RankAchievement $achievement): ?array
    {
        $achievedAt = Carbon::parse($achievement->achieved_at);
        $expiresAt = Carbon::parse($achievement->expires_at);
        $today = now();
        
        // Check payment count - MAX 6 payments
        $paymentCount = RankSalary::where('user_id', $achievement->user_id)
            ->where('created_at', '>=', $achievedAt)
            ->where('created_at', '<=', $expiresAt)
            ->count();
        
        if ($paymentCount >= 6) {
            Log::info("User {$achievement->user_id} already has 6 salary payments. No more allowed.");
            return null;
        }
        
        // Check if we already paid salary this month
        $alreadyPaid = RankSalary::where('user_id', $achievement->user_id)
            ->where('month', $today->month)
            ->where('year', $today->year)
            ->exists();
        
        if ($alreadyPaid) {
            return null;
        }
        
        // Find the start date for this salary period
        $lastSalary = RankSalary::where('user_id', $achievement->user_id)
            ->where('created_at', '>=', $achievedAt)
            ->orderBy('created_at', 'desc')
            ->first();
        
        if (!$lastSalary) {
            // First salary period
            $periodStart = $achievedAt->copy();
            
            if ($achievedAt->day > 28) {
                $periodEnd = $achievedAt->copy()->addMonth()->day(28);
            } else {
                $periodEnd = $achievedAt->copy()->day(28);
            }
        } else {
            // Subsequent salary
            $lastPeriodEnd = Carbon::parse(explode(' to ', $lastSalary->period)[1]);
            $periodStart = $lastPeriodEnd->copy()->addDay();
            
            if ($periodStart->day > $periodStart->daysInMonth) {
                $periodStart = $periodStart->copy()->addMonth()->startOfMonth();
            }
            
            $periodEnd = $periodStart->copy()->day(28);
        }
        
        // Only create salary if period end is today OR expiration date
        if ($paymentCount >= 6) {
            return null;
        }
        
        if (!$periodEnd->isToday() && !$expiresAt->isToday()) {
            return null;
        }
        
        // If rank expires before period end, use expiration date as end
        if ($expiresAt->lessThan($periodEnd)) {
            $periodEnd = $expiresAt->copy();
        }
        
        return [
            'start' => $periodStart,
            'end' => $periodEnd,
        ];
    }
    
    
    /**
     * Get parent chain up to rank level
     */
    private function getParentChain(User $user, int $levels): array
    {
        $parents = [];
        $currentUser = $user;
        
        for ($i = 0; $i < $levels; $i++) {
            if (!$currentUser->Parent) {
                break;
            }
            
            $parents[$i] = $currentUser->Parent;
            $currentUser = $currentUser->Parent;
        }
        
        return $parents;
    }
    
    /**
     * Create salary record
     */
    private function createSalaryRecord(User $user, User $parent, int $level, array $salaryPeriod): ?RankSalary
    {
        $periodStart = $salaryPeriod['start'];
        $periodEnd = $salaryPeriod['end'];
        $period = $periodStart->format('Y-m-d') . ' to ' . $periodEnd->format('Y-m-d');
        
        // Calculate parent's total earnings
        $totalEarning = $this->calculateParentTotalEarning($parent, $periodStart, $periodEnd);
        
        if ($totalEarning <= 0) {
            Log::info("No earnings for parent {$parent->id} in period {$period}. Skipping salary.");
            return null;
        }
        
        // 3% pool
        $poolAmount = $totalEarning * 0.03;
        
        // Equal distribution
        $qualifiedCount = $this->countQualifiedUsersAtLevel($parent, $level);
        $salaryAmount = round($poolAmount / $qualifiedCount, 2);
        
        // Create salary record - marked as paid
        return RankSalary::create([
            'user_id' => $user->id,
            'parent_user_id' => $parent->id,
            'parent_level' => $level,
            'month' => now()->month,
            'year' => now()->year,
            'period' => $period,
            'parent_total_earning' => $totalEarning,
            'salary_percentage' => 3.00,
            'salary_amount' => $salaryAmount,
            'is_paid' => true,
            'paid_at' => now(),
        ]);
    }
    
    /**
     * Calculate parent's total earning
     */
    private function calculateParentTotalEarning(User $parent, Carbon $start, Carbon $end): float
    {
        $taskEarning = TaskView::where('user_id', $parent->id)
            ->where('status', 'approved')
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');
        
        $reffEarning = ReffEarning::where('user_id', $parent->id)
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');
        
        $reffBonus = Reward::where('user_id', $parent->id)
            ->where('remarks', 'referral_reward')
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');
        
        $profit = Profit::where('user_id', $parent->id)
            ->whereBetween('created_at', [$start, $end])
            ->sum('profit');
        
        $levelIncome = LevelBonus::where('user_id', $parent->id)
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');
        
        $spreadIncome = SpreadIncome::where('user_id', $parent->id)
            ->whereBetween('created_at', [$start, $end])
            ->sum('amount');
        
        $total = $taskEarning + $reffEarning + $reffBonus + $profit + $levelIncome + $spreadIncome;
        
        Log::info("Parent {$parent->id} total earning: {$total}");
        
        return $total;
    }
    
    /**
     * Count qualified users at level
     */
    private function countQualifiedUsersAtLevel(User $parent, int $level): int
    {
        $count = 0;
        $children = $this->getChildrenAtLevel($parent, $level);
        
        foreach ($children as $child) {
            if ($child->rank && $child->currentRank && $child->currentRank->level >= $level) {
                $count++;
            }
        }
        
        return max(1, $count);
    }
    
    /**
     * Get children at specified level
     */
    private function getChildrenAtLevel(User $parent, int $level): array
    {
        $children = [];
        $currentLevel = [$parent];
        
        for ($i = 0; $i < $level; $i++) {
            $nextLevel = [];
            
            foreach ($currentLevel as $user) {
                $directChildren = User::where('referral_id', $user->id)->get();
                foreach ($directChildren as $child) {
                    $nextLevel[] = $child;
                }
            }
            
            if (empty($nextLevel)) {
                break;
            }
            
            $currentLevel = $nextLevel;
        }
        
        return $currentLevel;
    }
    
    // ==========================================
    // UTILITY METHODS
    // ==========================================
    
    /**
     * Get tracking start date
     */
    private function getTrackingStartDate(): Carbon
    {
        $setting = \App\Models\Setting::where('key', 'rank_tracking_start_date')->first();
        return Carbon::parse($setting->value ?? '2026-01-14');
    }
}
