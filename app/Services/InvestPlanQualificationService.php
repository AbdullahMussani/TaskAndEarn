<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Unified plan tiers: level income / spread / ROI boost labels / direct-sale unlock brackets,
 * plus direct-sales totals after first approved activation of that invest_plan.
 *
 * Unlock rule (all tiered plans): each bracket needs **new** direct-sale volume; sales consumed
 * by earlier brackets do not count toward later ones. `cumulative_usd` is the running display total.
 */
class InvestPlanQualificationService
{
    public const FALLBACK_DIAMOND_PLUS_PLAN_ID = 7;

    /** Direct-sale level unlocks (all tiered plans) apply only from this first-approval date onward. */
    public const NEW_UNLOCK_SYSTEM_START_DATE = '2026-05-08';

    /** PKR↔USD drift + display rounding: gap ≤ $0.50 counts as target met (remaining shows $0). */
    private const UNLOCK_USD_EQ_TOLERANCE = 0.5;

    private ?int $diamondPlusPlanIdCache = null;

    /** @var array<int, list<array{levels: list<int>, incremental_usd: float, cumulative_usd: float}>> */
    private array $unlockBracketGroupsCache = [];

    /**
     * Bronze — Monthly ROI sheet (daily % aligns with monthly 15–24% tier).
     */
    private const BRONZE = [
        'slug' => 'bronze',
        'title' => 'BRONZE PLAN',
        'monthly_roi_range' => '15% to 24%',
        'footer' => [
            'level_income_sum' => 18,
            'roi_boost_range' => '0.5% - 0.8%',
            'unlock_note' => 'Total Direct sale = $120',
        ],
        'levels' => [
            1 => ['level_income' => 6.0, 'spread_income' => null, 'daily_roi_pct' => 0.5, 'roi_boost_label' => 'Base ROI', 'unlock_label' => 'No', 'cumulative_usd' => 0.0],
            2 => ['level_income' => 5.0, 'spread_income' => null, 'daily_roi_pct' => 0.6, 'roi_boost_label' => '0.60%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 40.0],
            3 => ['level_income' => 4.0, 'spread_income' => null, 'daily_roi_pct' => 0.7, 'roi_boost_label' => '0.70%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 80.0],
            4 => ['level_income' => 3.0, 'spread_income' => null, 'daily_roi_pct' => 0.8, 'roi_boost_label' => '0.80%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 120.0],
        ],
    ];

    private const SILVER = [
        'slug' => 'silver',
        'title' => 'SILVER PLAN',
        'monthly_roi_range' => '15% to 27%',
        'footer' => [
            'level_income_sum' => 20,
            'roi_boost_range' => '0.5% - 0.9%',
            'unlock_note' => 'Total Direct sale = $220',
        ],
        'levels' => [
            1 => ['level_income' => 6.0, 'spread_income' => null, 'daily_roi_pct' => 0.5, 'roi_boost_label' => 'Base ROI', 'unlock_label' => 'No', 'cumulative_usd' => 0.0],
            2 => ['level_income' => 5.0, 'spread_income' => null, 'daily_roi_pct' => 0.6, 'roi_boost_label' => '0.60%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 40.0],
            3 => ['level_income' => 4.0, 'spread_income' => null, 'daily_roi_pct' => 0.7, 'roi_boost_label' => '0.70%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 80.0],
            4 => ['level_income' => 3.0, 'spread_income' => null, 'daily_roi_pct' => 0.8, 'roi_boost_label' => '0.80%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 120.0],
            5 => ['level_income' => 2.0, 'spread_income' => null, 'daily_roi_pct' => 0.9, 'roi_boost_label' => '0.90%', 'unlock_label' => 'direct sale $100', 'cumulative_usd' => 220.0],
        ],
    ];

    private const GOLD = [
        'slug' => 'gold',
        'title' => 'GOLD PLAN',
        'monthly_roi_range' => '15% to 30%',
        'footer' => [
            'level_income_sum' => 22,
            'roi_boost_range' => '0.5% - 1%',
            'unlock_note' => 'Total Direct sale = $320',
        ],
        'levels' => [
            1 => ['level_income' => 6.0, 'spread_income' => null, 'daily_roi_pct' => 0.5, 'roi_boost_label' => 'Base ROI', 'unlock_label' => 'No', 'cumulative_usd' => 0.0],
            2 => ['level_income' => 5.0, 'spread_income' => null, 'daily_roi_pct' => 0.6, 'roi_boost_label' => '0.60%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 40.0],
            3 => ['level_income' => 4.0, 'spread_income' => null, 'daily_roi_pct' => 0.7, 'roi_boost_label' => '0.70%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 80.0],
            4 => ['level_income' => 3.0, 'spread_income' => null, 'daily_roi_pct' => 0.8, 'roi_boost_label' => '0.80%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 120.0],
            5 => ['level_income' => 2.0, 'spread_income' => null, 'daily_roi_pct' => 0.9, 'roi_boost_label' => '0.90%', 'unlock_label' => 'direct sale $100', 'cumulative_usd' => 220.0],
            6 => ['level_income' => 2.0, 'spread_income' => null, 'daily_roi_pct' => 1.0, 'roi_boost_label' => '1%', 'unlock_label' => 'direct sale $100', 'cumulative_usd' => 320.0],
        ],
    ];

    private const PLATINUM = [
        'slug' => 'platinum',
        'title' => 'PLATINUM PLAN',
        'monthly_roi_range' => '15% to 30%',
        'footer' => [
            'level_income_sum' => 22.5,
            'roi_boost_range' => '0.5% - 1%',
            'unlock_note' => 'Total Direct sale = $420',
        ],
        'levels' => [
            1 => ['level_income' => 6.0, 'spread_income' => null, 'daily_roi_pct' => 0.5, 'roi_boost_label' => 'Base ROI', 'unlock_label' => 'No', 'cumulative_usd' => 0.0],
            2 => ['level_income' => 5.0, 'spread_income' => null, 'daily_roi_pct' => 0.6, 'roi_boost_label' => '0.60%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 40.0],
            3 => ['level_income' => 4.0, 'spread_income' => null, 'daily_roi_pct' => 0.7, 'roi_boost_label' => '0.70%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 80.0],
            4 => ['level_income' => 3.0, 'spread_income' => null, 'daily_roi_pct' => 0.8, 'roi_boost_label' => '0.80%', 'unlock_label' => 'direct sale $40', 'cumulative_usd' => 120.0],
            5 => ['level_income' => 2.0, 'spread_income' => null, 'daily_roi_pct' => 0.9, 'roi_boost_label' => '0.90%', 'unlock_label' => 'direct sale $100', 'cumulative_usd' => 220.0],
            6 => ['level_income' => 1.5, 'spread_income' => null, 'daily_roi_pct' => 1.0, 'roi_boost_label' => '1%', 'unlock_label' => 'direct sale $100', 'cumulative_usd' => 320.0],
            7 => ['level_income' => 1.0, 'spread_income' => null, 'daily_roi_pct' => 1.0, 'roi_boost_label' => '1%', 'unlock_label' => 'direct sale $100', 'cumulative_usd' => 420.0],
        ],
    ];

    /**
     * Diamond Plus — `unlock_threshold_usd` = nayi direct sale is bracket ke liye ($370 / $740 / …).
     * `cumulative_usd` = running total (370, 1110, 2221, …). Paired levels share one bracket.
     */
    private const DIAMOND_PLUS = [
        'slug' => 'diamond_plus',
        'title' => 'Diamond Plus Plan',
        'monthly_roi_range' => '15% to 45%',
        'footer' => [
            'level_income_sum' => 25,
            'spread_income_sum' => 15,
            'roi_boost_range' => '0.5% - 1.5%',
            'unlock_note' => '',
        ],
        'levels' => [
            1 => ['level_income' => 6.0, 'spread_income' => 4.0, 'daily_roi_pct' => 0.5, 'roi_boost_label' => 'Base ROI', 'unlock_label' => 'No', 'cumulative_usd' => 0.0],
            2 => ['level_income' => 5.0, 'spread_income' => 3.0, 'daily_roi_pct' => 0.6, 'roi_boost_label' => '0.60%', 'unlock_label' => 'Direct sale Target $370.38', 'unlock_threshold_usd' => 370.38, 'cumulative_usd' => 370.38],
            3 => ['level_income' => 4.0, 'spread_income' => 2.0, 'daily_roi_pct' => 0.6, 'roi_boost_label' => '0.60%', 'unlock_label' => 'Direct sale Target $370.38', 'unlock_threshold_usd' => 370.38, 'cumulative_usd' => 370.38],
            4 => ['level_income' => 3.0, 'spread_income' => 1.0, 'daily_roi_pct' => 0.8, 'roi_boost_label' => '0.80%', 'unlock_label' => 'Direct sale Target $740.75', 'unlock_threshold_usd' => 740.76, 'cumulative_usd' => 1111.14],
            5 => ['level_income' => 2.0, 'spread_income' => 1.0, 'daily_roi_pct' => 0.8, 'roi_boost_label' => '0.80%', 'unlock_label' => 'Direct sale Target $740.75', 'unlock_threshold_usd' => 740.76, 'cumulative_usd' => 1111.14],
            6 => ['level_income' => 2.0, 'spread_income' => 1.0, 'daily_roi_pct' => 1.0, 'roi_boost_label' => '1%', 'unlock_label' => 'Direct sale Target $1,111.12', 'unlock_threshold_usd' => 1111.12, 'cumulative_usd' => 2222.26],
            7 => ['level_income' => 1.0, 'spread_income' => 1.0, 'daily_roi_pct' => 1.0, 'roi_boost_label' => '1%', 'unlock_label' => 'Direct sale Target $1,111.12', 'unlock_threshold_usd' => 1111.12, 'cumulative_usd' => 2222.26],
            8 => ['level_income' => 1.0, 'spread_income' => 1.0, 'daily_roi_pct' => 1.2, 'roi_boost_label' => '1.20%', 'unlock_label' => 'Direct sale Target $1,851.85', 'unlock_threshold_usd' => 1851.85, 'cumulative_usd' => 4074.11],
            9 => ['level_income' => 0.5, 'spread_income' => 0.5, 'daily_roi_pct' => 1.3, 'roi_boost_label' => '1.30%', 'unlock_label' => 'Direct sale Target $2,962.97', 'unlock_threshold_usd' => 2962.97, 'cumulative_usd' => 7037.08],
            10 => ['level_income' => 0.5, 'spread_income' => 0.5, 'daily_roi_pct' => 1.5, 'roi_boost_label' => '1.50%', 'unlock_label' => 'Direct sale Target $3,703.70', 'unlock_threshold_usd' => 3703.70, 'cumulative_usd' => 10740.78],
        ],
    ];

    private const STANDARD_BY_PLAN_ID = [
        1 => self::BRONZE,
        2 => self::SILVER,
        3 => self::GOLD,
        4 => self::PLATINUM,
    ];

    public function resolveDiamondPlusPlanId(): int
    {
        if ($this->diamondPlusPlanIdCache !== null) {
            return $this->diamondPlusPlanIdCache;
        }

        $id = InvestPlan::query()
            ->whereRaw('LOWER(TRIM(name)) = ?', ['diamond plus'])
            ->value('id');

        $this->diamondPlusPlanIdCache = $id ? (int) $id : self::FALLBACK_DIAMOND_PLUS_PLAN_ID;

        return $this->diamondPlusPlanIdCache;
    }

    public function isDiamondPlusPlanId(int $planId): bool
    {
        return $planId === $this->resolveDiamondPlusPlanId();
    }

    /**
     * Latest approved investment (by approval date). Prefer {@see qualificationReferenceInvestment} for “current plan” rules.
     */
    public function latestApprovedInvestmentForUser(int $userId): ?Investment
    {
        return Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->orderByDesc(DB::raw('COALESCE(action_date, created_at)'))
            ->orderByDesc('id')
            ->first();
    }

    public function latestApprovedPlanId(int $userId): ?int
    {
        $row = $this->latestApprovedInvestmentForUser($userId);

        return $row !== null ? (int) $row->invest_plan : null;
    }

    /**
     * Effective plan for income tiers / spreads / unlock tracking:
     * approved Diamond Plus (resolved plan id, typically same as DB id 7) beats plan 5; if both exist → Diamond Plus.
     * If neither exists → plan comes from the approved investment with the largest amount (not “latest approved”).
     */
    public function effectiveQualificationPlanId(int $userId): ?int
    {
        $diamondPlusId = $this->resolveDiamondPlusPlanId();

        $hasDiamond = Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->where('invest_plan', $diamondPlusId)
            ->exists();

        $hasFive = Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->where('invest_plan', 5)
            ->exists();

        if ($hasDiamond && $hasFive) {
            return $diamondPlusId;
        }
        if ($hasDiamond) {
            return $diamondPlusId;
        }
        if ($hasFive) {
            return 5;
        }

        $maxInv = Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->orderByDesc('amount')
            ->orderByDesc(DB::raw('COALESCE(action_date, created_at)'))
            ->orderByDesc('id')
            ->first();

        return $maxInv !== null ? (int) $maxInv->invest_plan : null;
    }

    /**
     * Approved investment row used with {@see effectiveQualificationPlanId()} — largest amount in that plan (ties: newest approval).
     */
    public function qualificationReferenceInvestment(int $userId): ?Investment
    {
        $planId = $this->effectiveQualificationPlanId($userId);
        if ($planId === null) {
            return null;
        }

        return Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->where('invest_plan', $planId)
            ->orderByDesc('amount')
            ->orderByDesc(DB::raw('COALESCE(action_date, created_at)'))
            ->orderByDesc('id')
            ->first();
    }

    /**
     * Max network depth (L1…Ln) for level-income % from the plan sheet / legacy rules.
     */
    public function maxLevelIncomeDepthForPlan(int $planId): int
    {
        $def = $this->definitionForInvestPlan($planId);
        if ($def !== null) {
            return count($def['levels']);
        }

        if ($planId === 5) {
            return 10;
        }

        if ($planId === 6) {
            return 3;
        }

        return 3;
    }

    /**
     * Legacy helper: Diamond Plus + first DP activation on/after unlock start date (spread/bonus hooks).
     */
    public function levelBonusUsesDiamondPlusUnlockGate(int $userId): bool
    {
        $pid = $this->effectiveQualificationPlanId($userId);
        if ($pid === null || !$this->isDiamondPlusPlanId($pid)) {
            return false;
        }

        return $this->directSaleUnlockLadderApplies($userId, $pid);
    }

    public function syncUserStoredPlanFromLatestApproved(int $userId): void
    {
        $user = User::query()->find($userId);
        if ($user === null) {
            return;
        }

        $pid = $this->effectiveQualificationPlanId($userId);
        if ($pid !== null) {
            $user->invest_plan = $pid;
            $user->save();

            return;
        }

        $user->invest_plan = 0;
        $user->save();
    }

    /** @return array<string, mixed>|null */
    public function definitionForInvestPlan(int $planId): ?array
    {
        if ($this->isDiamondPlusPlanId($planId)) {
            return self::DIAMOND_PLUS;
        }

        return self::STANDARD_BY_PLAN_ID[$planId] ?? null;
    }

    public function supportsTieredUnlocks(int $planId): bool
    {
        return $this->definitionForInvestPlan($planId) !== null;
    }

    /**
     * Brackets: paired levels share one slot; each bracket needs fresh direct sales (not re-used).
     *
     * @return list<array{levels: list<int>, incremental_usd: float, cumulative_usd: float}>
     */
    private function unlockBracketGroupsForPlan(int $planId): array
    {
        if (isset($this->unlockBracketGroupsCache[$planId])) {
            return $this->unlockBracketGroupsCache[$planId];
        }

        $def = $this->definitionForInvestPlan($planId);
        if ($def === null) {
            return $this->unlockBracketGroupsCache[$planId] = [];
        }

        $groups = [];
        $runningCumulative = 0.0;
        $prevSheetCumulative = null;

        foreach ($def['levels'] as $level => $row) {
            $level = (int) $level;
            if ($level <= 1) {
                continue;
            }

            $sheetCumulative = (float) ($row['cumulative_usd'] ?? 0.0);

            if (
                $prevSheetCumulative !== null
                && abs($sheetCumulative - $prevSheetCumulative) < 0.01
                && $sheetCumulative > 0.0
            ) {
                $groups[count($groups) - 1]['levels'][] = $level;

                continue;
            }

            if (isset($row['unlock_threshold_usd'])) {
                $incremental = (float) $row['unlock_threshold_usd'];
            } elseif ($sheetCumulative > $runningCumulative + 1e-9) {
                $incremental = $sheetCumulative - $runningCumulative;
            } else {
                $incremental = $sheetCumulative;
            }

            $runningCumulative += $incremental;

            $groups[] = [
                'levels' => [$level],
                'incremental_usd' => $incremental,
                'cumulative_usd' => $runningCumulative,
            ];

            $prevSheetCumulative = $sheetCumulative;
        }

        return $this->unlockBracketGroupsCache[$planId] = $groups;
    }

    /** @return array{highest_level: int, remaining_sales_usd: float} */
    private function bracketUnlockState(float $totalSalesUsd, int $planId): array
    {
        $highest = 1;
        $remaining = $totalSalesUsd;

        foreach ($this->unlockBracketGroupsForPlan($planId) as $group) {
            if ($this->directSalesMeetUnlockUsd($remaining, (float) $group['incremental_usd'])) {
                $highest = max($highest, ...$group['levels']);
                $remaining = max(0.0, $remaining - (float) $group['incremental_usd']);
            } else {
                break;
            }
        }

        return ['highest_level' => $highest, 'remaining_sales_usd' => $remaining];
    }

    private function bracketGroupForLevel(int $planId, int $level): ?array
    {
        foreach ($this->unlockBracketGroupsForPlan($planId) as $group) {
            if (in_array($level, $group['levels'], true)) {
                return $group;
            }
        }

        return null;
    }

    private function cumulativeTargetUsdForLevel(int $planId, int $level): float
    {
        $group = $this->bracketGroupForLevel($planId, $level);

        return $group !== null ? (float) $group['cumulative_usd'] : 0.0;
    }

    private function incrementalTargetUsdForLevel(int $planId, int $level): float
    {
        $group = $this->bracketGroupForLevel($planId, $level);

        return $group !== null ? (float) $group['incremental_usd'] : 0.0;
    }

    /** Sales counted toward this level’s bracket (earlier brackets already consumed). */
    private function effectiveSalesForLevelBracket(float $totalSalesUsd, int $planId, int $level): float
    {
        $consumed = 0.0;

        foreach ($this->unlockBracketGroupsForPlan($planId) as $group) {
            if (in_array($level, $group['levels'], true)) {
                return max(0.0, $totalSalesUsd - $consumed);
            }

            if ($this->directSalesMeetUnlockUsd($totalSalesUsd - $consumed, (float) $group['incremental_usd'])) {
                $consumed += (float) $group['incremental_usd'];
            } else {
                return max(0.0, $totalSalesUsd - $consumed);
            }
        }

        return 0.0;
    }

    private function allPriorBracketsMet(float $totalSalesUsd, int $planId, int $level): bool
    {
        if ($level <= 1) {
            return true;
        }

        $consumed = 0.0;

        foreach ($this->unlockBracketGroupsForPlan($planId) as $group) {
            if (in_array($level, $group['levels'], true)) {
                return true;
            }

            if (!$this->directSalesMeetUnlockUsd($totalSalesUsd - $consumed, (float) $group['incremental_usd'])) {
                return false;
            }

            $consumed += (float) $group['incremental_usd'];
        }

        return false;
    }

    private function directSalesMeetUnlockUsd(float $salesUsd, float $requiredUsd): bool
    {
        if ($requiredUsd <= 0.0) {
            return true;
        }

        return $salesUsd + 1e-9 >= $requiredUsd - self::UNLOCK_USD_EQ_TOLERANCE;
    }

    private function remainingTowardUnlockUsd(float $salesUsd, float $requiredUsd): float
    {
        if ($requiredUsd <= 0.0) {
            return 0.0;
        }

        $gap = max(0.0, $requiredUsd - $salesUsd);

        if ($gap <= self::UNLOCK_USD_EQ_TOLERANCE) {
            return 0.0;
        }

        return $gap;
    }

    /** @return array<int, float> level => running cumulative USD (display total when bracket is complete) */
    public function cumulativeTargetsForPlan(int $planId): array
    {
        $def = $this->definitionForInvestPlan($planId);
        if ($def === null) {
            return [];
        }

        $out = [(int) 1 => 0.0];
        foreach ($def['levels'] as $level => $row) {
            $level = (int) $level;
            if ($level <= 1) {
                continue;
            }
            $out[$level] = $this->cumulativeTargetUsdForLevel($planId, $level);
        }

        return $out;
    }

    /** Sum of **new** direct-sale slots for every bracket (L2…last). */
    public function sumDirectSaleUnlockTargetsForPlan(int $planId): float
    {
        $sum = 0.0;
        foreach ($this->unlockBracketGroupsForPlan($planId) as $group) {
            $sum += (float) $group['incremental_usd'];
        }

        return $sum;
    }

    public function hasPlanActivation(int $userId, int $planId): bool
    {
        return Investment::query()
            ->where('user_id', $userId)
            ->where('invest_plan', $planId)
            ->where('status', 'approved')
            ->exists();
    }

    public function planActivationDate(int $userId, int $planId): ?Carbon
    {
        $first = Investment::query()
            ->where('user_id', $userId)
            ->where('invest_plan', $planId)
            ->where('status', 'approved')
            ->orderByRaw('COALESCE(action_date, created_at) ASC')
            ->first(['action_date', 'created_at']);

        if ($first === null) {
            return null;
        }

        $dt = $first->action_date ?? $first->created_at;

        return $dt ? Carbon::parse($dt) : null;
    }

    /**
     * Tiered direct-sale unlock ladder applies only if this plan’s first approved activation is on/after NEW_UNLOCK_SYSTEM_START_DATE.
     * Earlier activations keep legacy behaviour (full plan depth; no per-level sales gate).
     */
    public function usesNewTieredDirectSaleUnlocks(int $userId, int $planId): bool
    {
        if (!$this->supportsTieredUnlocks($planId)) {
            return false;
        }

        $activation = $this->planActivationDate($userId, $planId);
        if ($activation === null) {
            return false;
        }

        return $activation->gte(Carbon::parse(self::NEW_UNLOCK_SYSTEM_START_DATE)->startOfDay());
    }

    /**
     * ROI / spread / level-bonus unlock checks: Diamond Plus always follows the sales ladder (matches plan-level UI).
     * Other tiered plans keep legacy “full depth” until first activation on/after {@see NEW_UNLOCK_SYSTEM_START_DATE}.
     */
    private function directSaleUnlockLadderApplies(int $userId, int $planId): bool
    {
        if ($this->isDiamondPlusPlanId($planId)) {
            return true;
        }

        return $this->usesNewTieredDirectSaleUnlocks($userId, $planId);
    }

    public function getDirectSalesTotalForPlan(int $userId, int $planId): float
    {
        if (!$this->supportsTieredUnlocks($planId)) {
            return 0.0;
        }

        // Only immediate referrals: `referrals` also stores level2/level3 rows (same child_id, upline parent_id).
        $directIds = User::where('referral_id', $userId)->pluck('id');
        if ($directIds->isEmpty()) {
            return 0.0;
        }

        $activationDate = $this->planActivationDate($userId, $planId);
        if (!$activationDate) {
            return 0.0;
        }

        return (float) Investment::query()
            ->whereIn('user_id', $directIds)
            ->where('status', 'approved')
            ->whereRaw('LOWER(TRIM(COALESCE(invest_type,""))) = ?', ['real'])
            ->where('created_at', '>=', $activationDate)
            ->sum('amount');
    }

    public function isLevelUnlockedForPlan(int $userId, int $planId, int $level): bool
    {
        $def = $this->definitionForInvestPlan($planId);
        if ($def === null) {
            return true;
        }

        $row = $def['levels'][$level] ?? null;
        if ($row === null) {
            return false;
        }

        if (!$this->directSaleUnlockLadderApplies($userId, $planId)) {
            return true;
        }

        // L1 level income is never gated by direct-sale brackets (only L2+).
        if ($level <= 1) {
            return true;
        }

        $sales = $this->getDirectSalesTotalForPlan($userId, $planId);

        if (!$this->allPriorBracketsMet($sales, $planId, $level)) {
            return false;
        }

        $incremental = $this->incrementalTargetUsdForLevel($planId, $level);
        $effective = $this->effectiveSalesForLevelBracket($sales, $planId, $level);

        return $this->directSalesMeetUnlockUsd($effective, $incremental);
    }

    /**
     * Highest level unlocked via incremental direct-sale brackets (sales already used in earlier brackets excluded).
     */
    public function highestSalesQualifiedLevelForPlan(int $userId, int $planId): int
    {
        if (!$this->supportsTieredUnlocks($planId) || !$this->hasPlanActivation($userId, $planId)) {
            return 0;
        }

        $sales = $this->getDirectSalesTotalForPlan($userId, $planId);

        return $this->bracketUnlockState($sales, $planId)['highest_level'];
    }

    /**
     * For payouts / ROI tier resolution: same sales ladder as {@see highestSalesQualifiedLevelForPlan} when
     * {@see directSaleUnlockLadderApplies} is true. Otherwise (non–Diamond Plus, activation before unlock date)
     * full plan depth is treated as unlocked.
     */
    public function highestUnlockedLevelForPlan(int $userId, int $planId): int
    {
        if (!$this->supportsTieredUnlocks($planId) || !$this->hasPlanActivation($userId, $planId)) {
            return 0;
        }

        $def = $this->definitionForInvestPlan($planId);
        if ($def !== null && !$this->directSaleUnlockLadderApplies($userId, $planId)) {
            return max(array_keys($def['levels']));
        }

        return $this->highestSalesQualifiedLevelForPlan($userId, $planId);
    }

    public function dailyRoiPercentForLevel(int $planId, int $level): ?float
    {
        $def = $this->definitionForInvestPlan($planId);
        if ($def === null) {
            return null;
        }

        $row = $def['levels'][$level] ?? null;
        if ($row === null) {
            return null;
        }

        return (float) $row['daily_roi_pct'];
    }

    /** @return list<array<string, mixed>> */
    public function levelTrackingRows(int $userId, int $planId): array
    {
        $def = $this->definitionForInvestPlan($planId);
        if ($def === null) {
            return [];
        }

        $sales = $this->getDirectSalesTotalForPlan($userId, $planId);
        $ladderApplies = $this->directSaleUnlockLadderApplies($userId, $planId);
        $rows = [];

        foreach ($def['levels'] as $level => $row) {
            $level = (int) $level;
            $cumulativeTarget = $this->cumulativeTargetUsdForLevel($planId, $level);
            $incrementalTarget = $this->incrementalTargetUsdForLevel($planId, $level);

            if (!$ladderApplies || $level <= 1) {
                $unlocked = true;
                $remaining = 0.0;
                $progressTowardTarget = 100.0;
            } else {
                $priorMet = $this->allPriorBracketsMet($sales, $planId, $level);
                $effective = $this->effectiveSalesForLevelBracket($sales, $planId, $level);
                $unlocked = $this->isLevelUnlockedForPlan($userId, $planId, $level);
                $remaining = $priorMet
                    ? $this->remainingTowardUnlockUsd($effective, $incrementalTarget)
                    : $incrementalTarget;
                $progressTowardTarget = $incrementalTarget <= 0 ? 100.0 : (
                    $unlocked ? 100.0 : min(100.0, ($effective / $incrementalTarget) * 100.0)
                );
            }

            $rows[] = [
                'level' => $level,
                'level_income' => $row['level_income'],
                'spread_income' => $row['spread_income'],
                'roi_boost_label' => $row['roi_boost_label'],
                'unlock_label' => $row['unlock_label'],
                'incremental_target_usd' => $incrementalTarget,
                'cumulative_target_usd' => $cumulativeTarget,
                'direct_sales_total_usd' => $sales,
                'unlocked' => $unlocked,
                'remaining_usd' => $remaining,
                'progress_percent' => round($progressTowardTarget, 2),
            ];
        }

        return $rows;
    }

    /**
     * @return list<int> Distinct approved invest_plan ids for this user that have tier configs.
     */
    public function activeTierPlanIdsForUser(int $userId): array
    {
        $diamondId = $this->resolveDiamondPlusPlanId();

        return Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->whereIn('invest_plan', [1, 2, 3, 4, $diamondId])
            ->distinct()
            ->pluck('invest_plan')
            ->map(fn ($v) => (int) $v)
            ->unique()
            ->values()
            ->filter(fn (int $id) => $this->supportsTieredUnlocks($id))
            ->values()
            ->all();
    }

    /** @return list<array<string, mixed>> */
    public function trackingSummariesForUser(int $userId): array
    {
        $planId = $this->effectiveQualificationPlanId($userId);
        if ($planId === null) {
            return [];
        }

        $def = $this->definitionForInvestPlan($planId);
        if ($def === null) {
            return [];
        }

        $planRecord = InvestPlan::query()->find($planId);

        $sales = $this->getDirectSalesTotalForPlan($userId, $planId);
        $highest = $this->highestSalesQualifiedLevelForPlan($userId, $planId);
        $maxLevel = count($def['levels']);
        $nextLevel = ($highest > 0 && $highest < $maxLevel) ? $highest + 1 : null;
        $nextTarget = $nextLevel !== null ? $this->cumulativeTargetUsdForLevel($planId, $nextLevel) : null;
        $nextIncremental = $nextLevel !== null ? $this->incrementalTargetUsdForLevel($planId, $nextLevel) : null;
        $remainingForNext = 0.0;
        if ($nextLevel !== null && $nextIncremental !== null) {
            $priorMet = $this->allPriorBracketsMet($sales, $planId, $nextLevel);
            $effective = $this->effectiveSalesForLevelBracket($sales, $planId, $nextLevel);
            $remainingForNext = $priorMet
                ? $this->remainingTowardUnlockUsd($effective, (float) $nextIncremental)
                : (float) $nextIncremental;
        }

        $footer = $def['footer'];
        $sumTargets = $this->sumDirectSaleUnlockTargetsForPlan($planId);
        $footer['unlock_note'] = 'Sum of **new** direct sale slots (L2–L' . $maxLevel . '): $'
            . number_format($sumTargets, 2);

        return [[
            'plan_id' => $planId,
            'plan_name' => $planRecord->name ?? $def['title'],
            'title' => $def['title'],
            'monthly_roi_range' => $def['monthly_roi_range'],
            'footer' => $footer,
            'sum_direct_sale_targets_usd' => $sumTargets,
            'direct_sales' => $sales,
            'highest_unlocked_level' => $highest,
            'next_level' => $nextLevel,
            'next_target_usd' => $nextTarget,
            'next_incremental_usd' => $nextIncremental,
            'remaining_for_next_usd' => $remainingForNext,
            'rows' => $this->levelTrackingRows($userId, $planId),
        ]];
    }
}
