<?php

namespace App\Services;

use App\Models\User;
use App\Models\Profit;
use App\Models\Investment;
use App\Models\LevelBonus;
use App\Models\SpreadIncome;
use App\Models\Referral;
use App\Services\InvestPlanQualificationService;
use App\Services\UserEarningCapService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class DailyProfitService
{
    private const USER_BATCH_LIMIT = 120;
    protected ReferralLevelService $referralLevelService;
    protected ReferralLevelResolver $levelResolver;
    protected InvestPlanQualificationService $investPlanQualificationService;
    protected ProfitEligibilityService $profitEligibilityService;

    /**
     * ✅ Spread percentages (Level 1-10)
     */
    private const SPREAD_PERCENTAGES = [
        1 => 4,
        2 => 3,
        3 => 2,
        4 => 1,
        5 => 1,
        6 => 1,
        7 => 1,
        8 => 1,
        9 => 0.5,
        10 => 0.5,
    ];

    /**
     * ✅ Cutoff date for new ROI % and spread eligibility (created_at based)
     */
    private const CUTOFF_DATE = '2025-12-01';
    private const UNLOCK_TIER_START_DATE = '2026-05-08';

    /**
     * ✅ Gift grace days
     */
    private const GIFT_GRACE_DAYS = 15;

    /** From this date (inclusive) normal daily ROI/spread resumes for all users. Before this date: paused for everyone. */
    private const ROI_GLOBAL_RESUME_DATE = '2026-06-01';

    public function __construct(
        ReferralLevelService $referralLevelService,
        ReferralLevelResolver $levelResolver,
        InvestPlanQualificationService $investPlanQualificationService,
        ProfitEligibilityService $profitEligibilityService
    ) {
        $this->referralLevelService = $referralLevelService;
        $this->levelResolver = $levelResolver;
        $this->investPlanQualificationService = $investPlanQualificationService;
        $this->profitEligibilityService = $profitEligibilityService;
    }

    /* ==========================================================
     | Helpers
     ========================================================== */

    /**
     * ✅ Clear resolver cache to prevent stale data issues
     */
    private function clearResolverCache(): void
    {
        try {
            $reflection = new \ReflectionClass($this->levelResolver);

            if ($reflection->hasProperty('immediateParentCache')) {
                $property = $reflection->getProperty('immediateParentCache');
                $property->setAccessible(true);
                $property->setValue($this->levelResolver, []);
            }
        } catch (\Exception $e) {
            Log::warning('Could not clear resolver cache: ' . $e->getMessage());
        }
    }

    private function getImmediateParentSafe(int $childId): ?int
    {
        $parentId = null;

        try {
            $parentId = $this->levelResolver->immediateParentOf($childId);
        } catch (\Throwable $e) {
            Log::warning('Error resolving immediate parent via ReferralLevelResolver: ' . $e->getMessage());
        }

        if ($parentId === null) {
            $parentId = Referral::where('child_id', $childId)->value('parent_id');
        }

        return $parentId ? (int) $parentId : null;
    }

    /**
     * ✅ Normalize amount
     */
    private function normalizeAmount($value): float
    {
        if ($value === null)
            return 0.0;

        $clean = str_replace([',', ' '], '', (string) $value);
        $clean = preg_replace('/[^0-9.\-]/', '', $clean);

        return (float) $clean;
    }

    /**
     * ✅ Normalize SUM for string columns
     */
    private function normalizedColumnSum($query, string $column): float
    {
        $values = $query->pluck($column);

        $sum = 0.0;
        foreach ($values as $v) {
            $sum += $this->normalizeAmount($v);
        }
        return $sum;
    }

    /**
     * ✅ Today range (PKT) -> UTC range
     */
    private function dayRangeUtc(Carbon $dayLocal): array
    {
        $startLocal = $dayLocal->copy()->startOfDay();
        $endLocal = $dayLocal->copy()->endOfDay();

        return [$startLocal->copy()->timezone('UTC'), $endLocal->copy()->timezone('UTC')];
    }

    /**
     * Daily ROI/spread paused until ROI_GLOBAL_RESUME_DATE (today through 31 May 2026).
     */
    public function isProfitGenerationStopped(Carbon $runDateLocal): bool
    {
        return $runDateLocal->copy()->startOfDay()->lt(
            Carbon::parse(self::ROI_GLOBAL_RESUME_DATE)->startOfDay()
        );
    }

    private function totalInvestedAmount(int $userId): float
    {
        $amounts = Investment::where('user_id', $userId)
            ->whereIn('status', ['approved', 'expire'])
            ->pluck('amount');

        $sum = 0.0;
        foreach ($amounts as $a) {
            $sum += $this->normalizeAmount($a);
        }

        return $sum;
    }

    /**
     * ✅ Total credited earnings (gross)
     */
    private function totalCreditedEarnings(int $userId): float
    {
        $profitSum = (float) Profit::where('user_id', $userId)->sum('profit');

        $levelBonusSum = $this->normalizedColumnSum(
            LevelBonus::where('user_id', $userId),
            'amount'
        );

        $spreadSum = $this->normalizedColumnSum(
            SpreadIncome::where('user_id', $userId),
            'amount'
        );

        return $profitSum + $levelBonusSum + $spreadSum;
    }

    /**
     * ✅ Resolve daily ROI percentage
     */
    private function resolveDailyPercentage(int $userId, Investment $investment, Carbon $cutoffDate): float
    {
        $planId = (int) (
            $investment->invest_plan
            ?? $investment->plan_id
            ?? $investment->plan
            ?? 0
        );
        $createdDate = Carbon::parse($investment->created_at);
        $unlockTierStartDate = Carbon::parse(self::UNLOCK_TIER_START_DATE)->startOfDay();

        $tierDef = $this->investPlanQualificationService->definitionForInvestPlan($planId);
        $isNewTierSystemInvestment = $createdDate->greaterThanOrEqualTo($unlockTierStartDate);

        // Apply unlocked ROI tiers only for new-system investments.
        if (
            $isNewTierSystemInvestment &&
            $tierDef !== null &&
            $this->investPlanQualificationService->hasPlanActivation($userId, $planId)
        ) {
            $highestUnlocked = $this->investPlanQualificationService->highestUnlockedLevelForPlan($userId, $planId);
            $level = max(1, (int) $highestUnlocked);
            $pct = $this->investPlanQualificationService->dailyRoiPercentForLevel($planId, $level);

            return $pct ?? 0.5;
        }

        if ($planId === 6) {
            return 1.67;
        }

        if ($createdDate->greaterThanOrEqualTo($cutoffDate)) {
            return 0.83;
        }

        return 0.4;
    }

    /* ==========================================================
     | ✅ Gift Investment Removal Rule
     ========================================================== */

    /**
     * ✅ Remove gift investments if within 15 days:
     * user did NOT invest real
     * AND level-1 direct did NOT invest real
     *
     * Keep gift if (self OR level1) invested real.
     */
    private function purgeExpiredGiftInvestments(): void
    {
        $tz = config('app.timezone', 'Asia/Karachi');
        $nowLocal = Carbon::now($tz);

        // No start date, just check all gift investments
        Investment::query()
            ->where('status', 'approved')
            ->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['gift'])
            ->orderBy('id', 'asc')
            ->chunkById(500, function ($giftInvestments) use ($tz, $nowLocal) {

                foreach ($giftInvestments as $giftInv) {

                    $userId = (int) $giftInv->user_id;

                    // created_at -> local
                    $giftCreatedLocal = Carbon::parse($giftInv->created_at)->timezone($tz);

                    // deadline local (end of day after grace days)
                    $deadlineLocal = $giftCreatedLocal->copy()
                        ->addDays((int) self::GIFT_GRACE_DAYS)
                        ->endOfDay();

                    // ✅ not expired yet
                    if ($nowLocal->lessThanOrEqualTo($deadlineLocal)) {
                        continue;
                    }

                    // window in UTC
                    $fromUtc = $giftCreatedLocal->copy()->timezone('UTC');
                    $toUtc = $deadlineLocal->copy()->timezone('UTC');

                    // ✅ A) user himself invested REAL within window
                    $userHasReal = Investment::query()
                        ->where('user_id', $userId)
                        ->where('status', 'approved')
                        ->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['real'])
                        ->whereBetween('created_at', [$fromUtc, $toUtc])
                        ->exists();

                    // ✅ B) immediate referral only (`referrals` table has uplines too with parent_id=$userId)
                    $directIds = User::where('referral_id', $userId)->pluck('id');

                    $level1HasReal = false;
                    if ($directIds->isNotEmpty()) {
                        $level1HasReal = Investment::query()
                            ->whereIn('user_id', $directIds->all())
                            ->where('status', 'approved')
                            ->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['real'])
                            ->whereBetween('created_at', [$fromUtc, $toUtc])
                            ->exists();
                    }

                    // ✅ KEEP gift if (self OR level1) invested
                    if ($userHasReal || $level1HasReal) {
                        Log::info("✅ GIFT KEPT | UserID: {$userId} | GiftInvestID: {$giftInv->id} | Reason: self OR level1 invested");
                        continue;
                    }

                    // ❌ REMOVE gift
                    try {
                        $giftInv->delete();
                        Log::info("🗑️ GIFT REMOVED | UserID: {$userId} | GiftInvestID: {$giftInv->id} | Reason: no real investment in grace window (self + level1)");
                    } catch (\Throwable $e) {
                        Log::error("❌ GIFT REMOVE FAILED | UserID: {$userId} | GiftInvestID: {$giftInv->id} | " . $e->getMessage());
                    }
                }
            });
    }
    /* ==========================================================
     | Main Runner
     ========================================================== */
    public function run(?string $forDate = null): void
    {
        try {
            Log::info('DailyProfitService STARTED | Legacy ROI 2x + New unlock cap rules');

            $tz = config('app.timezone', 'Asia/Karachi');
            $runDateLocal = $forDate
                ? Carbon::parse($forDate, $tz)->startOfDay()
                : Carbon::now($tz)->startOfDay();
            $runDateStr = $runDateLocal->toDateString();
            $cacheExpiry = $runDateLocal->copy()->endOfDay();

            // ✅ Eid Holiday Hold: Skip profit from 20–23 March 2026 (PKT)
            $eidHoldDates = [
                '2026-03-20',
                '2026-03-21',
                '2026-03-22',
                '2026-03-23',
                '2026-05-01',
            ];

            if (in_array($runDateStr, $eidHoldDates, true)) {
                Log::info("DailyProfitService SKIPPED due to Eid holidays | Date: {$runDateStr}");
                return;
            }

            $globalPause = $this->isProfitGenerationStopped($runDateLocal);
            $hasAdminResumeRules = $this->profitEligibilityService->whitelistedUserIds() !== []
                || $this->profitEligibilityService->whitelistedPlanIds() !== [];

            if ($globalPause && !$hasAdminResumeRules) {
                Log::info("DailyProfitService SKIPPED | Global profit paused until " . self::ROI_GLOBAL_RESUME_DATE . " | Date: {$runDateStr}");
                return;
            }

            $progressKey = "daily_profit_progress_last_user_{$runDateStr}";
            $completedKey = "daily_profit_completed_{$runDateStr}";
            $lastProcessedUserId = (int) Cache::get($progressKey, 0);
            // Always batch (cron + manual date). A single huge batch was timing out HTTP (60s) on /force-run-profit-now.
            $batchLimit = self::USER_BATCH_LIMIT;

            if (Cache::get($completedKey) && !$forDate) {
                Log::info("DailyProfitService already completed for date {$runDateStr}");
                return;
            }

            $this->clearResolverCache();

            // ✅ NEW: remove gifts if rule violated (27 Jan 2026 + 15 days)
            $this->purgeExpiredGiftInvestments();

            $cutoffDate = Carbon::parse(self::CUTOFF_DATE)->startOfDay();
            $unlockTierStartDate = Carbon::parse(InvestPlanQualificationService::NEW_UNLOCK_SYSTEM_START_DATE)->startOfDay();
            [$todayStartUtc, $todayEndUtc] = $this->dayRangeUtc($runDateLocal);

            $entryTimestampUtc = $runDateLocal->copy()->startOfDay()->timezone('UTC');
            $userIds = Investment::where('status', 'approved')
                ->where('user_id', '>', $lastProcessedUserId)
                ->groupBy('user_id')
                ->orderBy('user_id')
                ->limit($batchLimit)
                ->pluck('user_id');

            if ($userIds->isEmpty()) {
                Cache::forget($progressKey);
                Cache::put($completedKey, true, $cacheExpiry);
                Log::info("DailyProfitService COMPLETED | Date: {$runDateStr} | No pending users");
                return;
            }

            $maxProcessedUserId = $lastProcessedUserId;

            foreach ($userIds as $userIdRaw) {
                $userId = (int) $userIdRaw;
                $maxProcessedUserId = max($maxProcessedUserId, $userId);

                try {
                    $user = User::find($userId);
                    if (!$user || $user->status !== 'active') {
                        continue;
                    }

                    UserEarningCapService::enforceEarningCap($userId);

                    $approvedInvestments = Investment::where('user_id', $userId)
                        ->where('status', 'approved')
                        ->orderBy('id', 'asc')
                        ->get();

                    if ($approvedInvestments->isEmpty()) {
                        continue;
                    }

                    foreach ($approvedInvestments as $investment) {
                        $investType = strtolower(trim((string) $investment->invest_type));
                        $giftEnabled = (bool) ($investment->gift_profit_enabled ?? false);

                        if ($investType !== 'real' && !($investType === 'gift' && $giftEnabled)) {
                            Log::info("⛔ ROI BLOCKED | UserID: {$userId} | InvestID: {$investment->id} | invest_type: {$investment->invest_type} | gift_profit_enabled: " . (int) $giftEnabled);
                            continue;
                        }

                        if ($globalPause && !$this->profitEligibilityService->shouldBypassGlobalProfitPause($investment)) {
                            Log::info("⛔ ROI GLOBAL PAUSE | UserID: {$userId} | InvestID: {$investment->id} | Global pause until " . self::ROI_GLOBAL_RESUME_DATE);
                            continue;
                        }

                        if (!$this->profitEligibilityService->isInvestmentEligibleForDailyProfit($investment)) {
                            Log::info("⛔ ROI ELIGIBILITY BLOCKED | UserID: {$userId} | InvestID: {$investment->id} | created_at: {$investment->created_at}");
                            continue;
                        }

                        $investmentAmount = $this->normalizeAmount($investment->amount);
                        $totalProfitSoFar = Profit::where('invest_id', $investment->id)->sum('profit');
                        $profitCap = $investmentAmount * 2;
                        $investmentCreated = Carbon::parse($investment->created_at);
                        $isNewUnlockInvestment = $investmentCreated->greaterThanOrEqualTo($unlockTierStartDate);

                        if ($isNewUnlockInvestment) {
                            $newBucketCap = $this->totalInvestedAmount($userId); // e.g. 370 + 277 = 647
                            $levelIncomeTotal = $this->normalizedColumnSum(LevelBonus::where('user_id', $userId), 'amount');
                            $spreadIncomeTotal = $this->normalizedColumnSum(SpreadIncome::where('user_id', $userId), 'amount');
                            $newBucketEarnings = $levelIncomeTotal + $spreadIncomeTotal;

                            if ($newBucketCap > 0 && $newBucketEarnings >= $newBucketCap) {
                                $investment->status = Investment::STATUS_EXPIRE;
                                $investment->save();

                                Log::info("❌ PLAN EXPIRED | UserID: {$userId} | InvestID: {$investment->id} | NewBucket Earning: {$newBucketEarnings}/{$newBucketCap} | Plan expired due to new unlock cap (level+spread)");
                                continue;
                            }
                        }

                        if ($totalProfitSoFar >= $profitCap) {
                            $investment->status = Investment::STATUS_EXPIRE;
                            $investment->save();

                            Log::info("❌ PLAN EXPIRED | UserID: {$userId} | InvestID: {$investment->id} | Total Profit: {$totalProfitSoFar}/{$profitCap} | Plan expired due to 2x profit cap");
                            continue;
                        }

                        if ($this->profitEligibilityService->shouldSkipWeekendProfit($userId, $investment, $runDateLocal)) {
                            Log::info("⛔ ROI WEEKEND SKIP | UserID: {$userId} | InvestID: {$investment->id} | 25% monthly ROI — no profit on Sat/Sun | Date: {$runDateStr}");
                            continue;
                        }

                        $dailyPercentage = $this->resolveDailyPercentage($userId, $investment, $cutoffDate);

                        $planId = (int) (
                            $investment->invest_plan
                            ?? $investment->plan_id
                            ?? $investment->plan
                            ?? 0
                        );

                        $dailyProfit = round($investmentAmount * ($dailyPercentage / 100), 2);

                        if ($dailyProfit > $profitCap - $totalProfitSoFar) {
                            $dailyProfit = $profitCap - $totalProfitSoFar;
                        }

                        if ($dailyProfit <= 0) {
                            continue;
                        }

                        $alreadyProfitToday = Profit::where('user_id', $userId)
                            ->where('invest_id', $investment->id)
                            ->whereBetween('created_at', [$todayStartUtc, $todayEndUtc])
                            ->exists();

                        if ($alreadyProfitToday) {
                            Log::info("⚠️ PROFIT DUPLICATE SKIPPED | UserID: {$userId} | InvestID: {$investment->id} | Already added today");
                            continue;
                        }

                        Profit::create([
                            'user_id' => $userId,
                            'invest_id' => $investment->id,
                            'amount' => $investmentAmount,
                            'percentage' => $dailyPercentage,
                            'profit' => $dailyProfit,
                            'created_at' => $entryTimestampUtc,
                            'updated_at' => $entryTimestampUtc,
                        ]);

                        $user->increment('profit', $dailyProfit);

                        Log::info("✅ PROFIT ADDED | UserID: {$userId} | InvestID: {$investment->id} | Profit: {$dailyProfit}");

                        $this->distributeSpreadIncome(
                            $user,
                            $investment,
                            $dailyProfit,
                            $cutoffDate,
                            $todayStartUtc,
                            $todayEndUtc,
                            $runDateLocal
                        );
                    }
                } catch (\Throwable $userError) {
                    Log::error("DailyProfitService user failed | UserID: {$userId} | " . $userError->getMessage());
                }
            }

            Cache::put($progressKey, $maxProcessedUserId, $cacheExpiry);

            if (count($userIds) < $batchLimit) {
                Cache::forget($progressKey);
                Cache::put($completedKey, true, $cacheExpiry);
                Log::info("DailyProfitService COMPLETED | Date: {$runDateStr} | Final batch processed");
                return;
            }

            Cache::forget($completedKey);
            Log::info("DailyProfitService PARTIAL BATCH DONE | Date: {$runDateStr} | Last User ID: {$maxProcessedUserId} | Batch size: " . count($userIds));
        } catch (\Exception $e) {
            Log::error('DailyProfitService Error: ' . $e->getMessage());
            Log::error($e->getTraceAsString());
        }
    }

    /**
     * When downline already has Profit for a PKT calendar day but uplines missed SpreadIncome,
     * re-run the same spread pipeline. Existing SpreadIncome rows for that day are skipped (duplicate guard).
     *
     * @return array{profits_scanned: int, spread_runs: int, errors: list<string>}
     */
    public function backfillSpreadIncomeForDate(
        string $forDate,
        ?int $onlyDownlineUserId = null,
        ?int $onlyInvestId = null
    ): array {
        $stats = [
            'profits_scanned' => 0,
            'spread_runs' => 0,
            'errors' => [],
        ];

        $tz = config('app.timezone', 'Asia/Karachi');
        $runDateLocal = Carbon::parse($forDate, $tz)->startOfDay();
        $runDateStr = $runDateLocal->toDateString();

        $globalPause = $this->isProfitGenerationStopped($runDateLocal);
        $hasAdminResumeRules = $this->profitEligibilityService->whitelistedUserIds() !== []
            || $this->profitEligibilityService->whitelistedPlanIds() !== [];

        if ($globalPause && !$hasAdminResumeRules) {
            Log::info("backfillSpreadIncomeForDate SKIPPED | Global profit paused until " . self::ROI_GLOBAL_RESUME_DATE . " | Date: {$runDateStr}");
            return $stats;
        }

        [$todayStartUtc, $todayEndUtc] = $this->dayRangeUtc($runDateLocal);
        $cutoffDate = Carbon::parse(self::CUTOFF_DATE)->startOfDay();

        $this->clearResolverCache();

        $q = Profit::query()
            ->whereBetween('created_at', [$todayStartUtc, $todayEndUtc]);

        if ($onlyDownlineUserId !== null) {
            $q->where('user_id', $onlyDownlineUserId);
        }
        if ($onlyInvestId !== null) {
            $q->where('invest_id', $onlyInvestId);
        }

        $n = 0;
        foreach ($q->orderBy('id')->cursor() as $profit) {
            if ((++$n % 150) === 0) {
                @set_time_limit(900);
            }
            $stats['profits_scanned']++;
            try {
                $investment = Investment::find($profit->invest_id);
                $downline = User::find($profit->user_id);
                if (!$investment || !$downline || strtolower((string) ($downline->status ?? '')) !== 'active') {
                    continue;
                }

                // Spread is only generated from real downline investments (same as nightly run).
                $invType = strtolower(trim((string) ($investment->invest_type ?? '')));
                if ($invType !== 'real') {
                    continue;
                }

                $this->distributeSpreadIncome(
                    $downline,
                    $investment,
                    (float) $profit->profit,
                    $cutoffDate,
                    $todayStartUtc,
                    $todayEndUtc,
                    $runDateLocal
                );
                $stats['spread_runs']++;
            } catch (\Throwable $e) {
                $stats['errors'][] = "profit_id={$profit->id}: " . $e->getMessage();
                Log::error('backfillSpreadIncomeForDate row failed', [
                    'profit_id' => $profit->id,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        Log::info('backfillSpreadIncomeForDate done', [
            'date' => $runDateStr,
            'profits_scanned' => $stats['profits_scanned'],
            'spread_runs' => $stats['spread_runs'],
            'error_count' => count($stats['errors']),
        ]);

        return $stats;
    }

    /* ==========================================================
     | Spread Income Distribution
     ========================================================== */

    /**
     * Approved Diamond (invest_plan 5): real ⇒ counts for spread grandfather.
     * gift ⇒ counts only when gift_profit_enabled (daily ROI on), aligned with ROI rules.
     * dummy excluded. Latest Diamond Plus still uses unlock block only.
     */
    private function hasApprovedDiamondPlanFiveHistory(int $userId): bool
    {
        return Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->where('invest_plan', 5)
            ->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) != ?', ['dummy'])
            ->where(function ($q) {
                $q->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['real'])
                    ->orWhere(function ($q2) {
                        $q2->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['gift'])
                            ->where('gift_profit_enabled', true);
                    });
            })
            ->exists();
    }

    private function distributeSpreadIncome(
        User $downline,
        Investment $downlineInvestment,
        float $creditedDailyProfit,
        Carbon $cutoffDate,
        Carbon $todayStartUtc,
        Carbon $todayEndUtc,
        Carbon $runDateLocal
    ): void {
        $currentUserId = $downline->id;

        $investType = strtolower(trim((string) $downlineInvestment->invest_type));
        if ($investType !== 'real') {
            Log::info("⛔ SPREAD BLOCKED | Downline InvestID: {$downlineInvestment->id} | invest_type: {$downlineInvestment->invest_type}");
            return;
        }

        for ($level = 1; $level <= 10; $level++) {

            $uplineId = $this->getImmediateParentSafe($currentUserId);
            if (!$uplineId) {
                Log::info("⚠️ SPREAD STOPPED | Level {$level} | No parent found for user {$currentUserId}");
                break;
            }

            $upline = User::find($uplineId);
            $uplineStatus = $upline ? (string) ($upline->status ?? '') : '';
            $uplineIsActive = $upline && (strtolower(trim($uplineStatus)) === 'active' || (string) $uplineStatus === '1');
            if (!$uplineIsActive) {
                Log::info("⚠️ SPREAD SKIPPED | Level {$level} | Upline {$uplineId} inactive (status: {$uplineStatus})");
                $currentUserId = $uplineId;
                continue;
            }

            $uplinePlanId = (int) ($this->investPlanQualificationService->effectiveQualificationPlanId($uplineId) ?? 0);
            $diamondPlanId = 5;
            $diamondPlusPlanId = $this->investPlanQualificationService->resolveDiamondPlusPlanId();
            $hasDiamondFiveHistory = $this->hasApprovedDiamondPlanFiveHistory($uplineId);

            // Latest = Diamond Plus ⇒ is condition se plan-5 history use NAHI hoti (&& !== diamondPlus).
            $eligibleDiamondStyleSpread =
                ($uplinePlanId === $diamondPlanId) ||
                ($hasDiamondFiveHistory && $uplinePlanId !== $diamondPlusPlanId);

            if (!$eligibleDiamondStyleSpread && $uplinePlanId !== $diamondPlusPlanId) {
                Log::info("⚠️ SPREAD SKIPPED | Level {$level} | Upline {$uplineId} not eligible plan (plan: {$uplinePlanId}) | approved_plan5_history=" . ($hasDiamondFiveHistory ? '1' : '0'));
                $currentUserId = $uplineId;
                continue;
            }

            // Diamond Plus spread: always gate by direct-sale ladder (same as plan-level UI / ROI tiers).
            if ($uplinePlanId === $diamondPlusPlanId) {
                if (!$this->investPlanQualificationService->isLevelUnlockedForPlan($uplineId, $diamondPlusPlanId, $level)) {
                    Log::info("🔒 SPREAD LOCKED | Level {$level} | Upline {$uplineId} target not achieved");
                    $currentUserId = $uplineId;
                    continue;
                }
            }

            $uplineInvested = $this->totalInvestedAmount($uplineId);
            if ($uplineInvested <= 0) {
                Log::info("⚠️ SPREAD SKIPPED | Level {$level} | Upline {$uplineId} has no investment");
                $currentUserId = $uplineId;
                continue;
            }

            $uplineHasQualifiedInvestment = Investment::where('user_id', $uplineId)
                ->where('status', 'approved')
                ->where(function ($q) {
                    // Some rows store "approval" in action_date; fallback to created_at.
                    $q->whereDate('action_date', '>=', self::CUTOFF_DATE)
                        ->orWhereDate('created_at', '>=', self::CUTOFF_DATE);
                })
                ->exists();

            if (!$uplineHasQualifiedInvestment) {
                Log::info("⚠️ SPREAD SKIPPED | Level {$level} | Upline {$uplineId} no qualified investment (post Dec-1)");
                $currentUserId = $uplineId;
                continue;
            }

            $uplineLimit3x = $uplineInvested * 3;
            $uplineGross = $this->totalCreditedEarnings($uplineId);

            if ($uplineGross >= $uplineLimit3x) {
                Log::info("⚠️ SPREAD BLOCKED | Level {$level} | Upline {$uplineId} reached 3x limit ({$uplineGross}/{$uplineLimit3x})");
                $currentUserId = $uplineId;
                continue;
            }

            $percentage = self::SPREAD_PERCENTAGES[$level] ?? 0;
            if ($percentage <= 0) {
                $currentUserId = $uplineId;
                continue;
            }

            $spreadAmount = round($creditedDailyProfit * ($percentage / 100), 4);

            $remainingUpline3x = max(0, $uplineLimit3x - $uplineGross);
            if ($spreadAmount > $remainingUpline3x) {
                $spreadAmount = $remainingUpline3x;
            }

            if ($spreadAmount <= 0.0001) {
                Log::info("⚠️ SPREAD SKIPPED | Level {$level} | Upline {$uplineId} spread amount too small");
                $currentUserId = $uplineId;
                continue;
            }

            $alreadyDistributed = SpreadIncome::where('user_id', $uplineId)
                ->where('from_user_id', $downline->id)
                ->where('invest_id', $downlineInvestment->id)
                ->where('level', $level)
                ->whereBetween('created_at', [$todayStartUtc, $todayEndUtc])
                ->exists();

            if ($alreadyDistributed) {
                Log::info("⚠️ SPREAD DUPLICATE | Level {$level} | Upline {$uplineId} already received today");
                $currentUserId = $uplineId;
                continue;
            }

            SpreadIncome::create([
                'user_id' => $uplineId,
                'from_user_id' => $downline->id,
                'invest_id' => $downlineInvestment->id,
                'level' => $level,
                'amount' => $spreadAmount,
                'spread_date' => $runDateLocal->toDateString(),
                'created_at' => $todayStartUtc,
                'updated_at' => $todayStartUtc,
            ]);

            $upline->increment('profit', $spreadAmount);
            $upline->increment('total_earning', $spreadAmount);

            Log::info("✅ SPREAD SUCCESS | Level {$level} | Upline {$uplineId} | Amount {$spreadAmount} | From {$downline->id}");

            $currentUserId = $uplineId;
        }
    }
}
