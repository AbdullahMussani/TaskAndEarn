<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\ProfitResumePlanWhitelist;
use App\Models\ProfitResumeWhitelist;
use Carbon\Carbon;

class ProfitEligibilityService
{
    /** Investments created on/after this date (PKT) auto-qualify for daily profit from resume date. */
    public const AUTO_ELIGIBLE_START_DATE = '2026-04-15';

    /** Post-cutoff flat 25% monthly ROI (0.83%/day) — no profit on Saturday/Sunday. */
    public const ROI_CUTOFF_DATE = '2025-12-01';

    public const UNLOCK_TIER_START_DATE = '2026-05-08';

    /** @var list<int>|null */
    private ?array $whitelistedUserIds = null;

    /** @var list<int>|null */
    private ?array $whitelistedPlanIds = null;

    private InvestPlanQualificationService $investPlanQualificationService;

    public function __construct(InvestPlanQualificationService $investPlanQualificationService)
    {
        $this->investPlanQualificationService = $investPlanQualificationService;
    }

    public function isUserWhitelisted(int $userId): bool
    {
        return in_array($userId, $this->whitelistedUserIds(), true);
    }

    public function isPlanWhitelisted(int $planId): bool
    {
        return in_array($planId, $this->whitelistedPlanIds(), true);
    }

    public function isInvestmentEligibleForDailyProfit(Investment $investment): bool
    {
        $userId = (int) $investment->user_id;
        $planId = (int) ($investment->invest_plan ?? 0);

        if ($this->isUserWhitelisted($userId)) {
            return true;
        }

        if ($planId > 0 && $this->isPlanWhitelisted($planId)) {
            return true;
        }

        $createdLocal = $this->investmentCreatedDateLocal($investment);
        $startDate = Carbon::parse(self::AUTO_ELIGIBLE_START_DATE, $this->timezone())->startOfDay();

        return $createdLocal->greaterThanOrEqualTo($startDate);
    }

    public function isWeekend(Carbon $dateLocal): bool
    {
        $dateLocal = $dateLocal->copy()->timezone($this->timezone())->startOfDay();

        return $dateLocal->isSaturday() || $dateLocal->isSunday();
    }

    /**
     * Flat 25% monthly ROI (0.83%/day) — matches DailyProfitService::resolveDailyPercentage().
     */
    public function isFlat25PercentMonthlyRoi(int $userId, Investment $investment): bool
    {
        $planId = (int) (
            $investment->invest_plan
            ?? $investment->plan_id
            ?? $investment->plan
            ?? 0
        );
        $createdDate = Carbon::parse($investment->created_at)->timezone($this->timezone())->startOfDay();
        $cutoffDate = Carbon::parse(self::ROI_CUTOFF_DATE, $this->timezone())->startOfDay();
        $unlockTierStartDate = Carbon::parse(self::UNLOCK_TIER_START_DATE, $this->timezone())->startOfDay();
        $tierDef = $this->investPlanQualificationService->definitionForInvestPlan($planId);
        $isNewTierSystemInvestment = $createdDate->greaterThanOrEqualTo($unlockTierStartDate);

        if (
            $isNewTierSystemInvestment &&
            $tierDef !== null &&
            $this->investPlanQualificationService->hasPlanActivation($userId, $planId)
        ) {
            return false;
        }

        if ($planId === 6) {
            return false;
        }

        return $createdDate->greaterThanOrEqualTo($cutoffDate);
    }

    public function shouldSkipWeekendProfit(int $userId, Investment $investment, Carbon $dateLocal): bool
    {
        return $this->isWeekend($dateLocal)
            && $this->isFlat25PercentMonthlyRoi($userId, $investment);
    }

    /**
     * Admin-enabled user/plan resume: bypass global profit pause and pre-June withdraw hold.
     */
    public function shouldBypassGlobalProfitPause(Investment $investment): bool
    {
        return $this->isUserWhitelisted((int) $investment->user_id)
            || $this->isPlanWhitelisted((int) ($investment->invest_plan ?? 0));
    }

    /**
     * User may withdraw profit-balance / spread-income under admin resume rules.
     */
    public function isUserEligibleForProfitResume(int $userId): bool
    {
        if ($this->isUserWhitelisted($userId)) {
            return true;
        }

        $planIds = $this->whitelistedPlanIds();
        if ($planIds === []) {
            return false;
        }

        return Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(invest_type)) = 'real'")
            ->whereIn('invest_plan', $planIds)
            ->exists();
    }

    public function investmentCreatedDateLocal(Investment $investment): Carbon
    {
        return Carbon::parse($investment->created_at)->timezone($this->timezone())->startOfDay();
    }

    /** @return list<int> */
    public function whitelistedUserIds(): array
    {
        if ($this->whitelistedUserIds !== null) {
            return $this->whitelistedUserIds;
        }

        $this->whitelistedUserIds = ProfitResumeWhitelist::query()
            ->pluck('user_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return $this->whitelistedUserIds;
    }

    /** @return list<int> */
    public function whitelistedPlanIds(): array
    {
        if ($this->whitelistedPlanIds !== null) {
            return $this->whitelistedPlanIds;
        }

        $this->whitelistedPlanIds = ProfitResumePlanWhitelist::query()
            ->pluck('invest_plan_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        return $this->whitelistedPlanIds;
    }

    public function clearCache(): void
    {
        $this->whitelistedUserIds = null;
        $this->whitelistedPlanIds = null;
    }

    private function timezone(): string
    {
        return config('app.timezone', 'Asia/Karachi');
    }
}
