<?php

namespace App\Services;

/**
 * Backward-compatible facade for Diamond Plus; logic lives in InvestPlanQualificationService.
 */
class DiamondPlusQualificationService
{
    public const FALLBACK_DIAMOND_PLUS_PLAN_ID = InvestPlanQualificationService::FALLBACK_DIAMOND_PLUS_PLAN_ID;

    public function __construct(
        protected InvestPlanQualificationService $planQualification
    ) {
    }

    public function isDiamondPlusUser(int $userId): bool
    {
        return $this->hasDiamondPlusActivation($userId);
    }

    public function diamondPlusPlanId(): int
    {
        return $this->planQualification->resolveDiamondPlusPlanId();
    }

    public function isDiamondPlusPlanId(int $planId): bool
    {
        return $this->planQualification->isDiamondPlusPlanId($planId);
    }

    public function hasDiamondPlusActivation(int $userId): bool
    {
        return $this->planQualification->hasPlanActivation($userId, $this->diamondPlusPlanId());
    }

    public function diamondPlusActivationDate(int $userId): ?\Carbon\Carbon
    {
        return $this->planQualification->planActivationDate($userId, $this->diamondPlusPlanId());
    }

    /** @return array<int, float> */
    public function cumulativeTargets(): array
    {
        return $this->planQualification->cumulativeTargetsForPlan($this->diamondPlusPlanId());
    }

    public function isLevelUnlocked(int $userId, int $level): bool
    {
        return $this->planQualification->isLevelUnlockedForPlan($userId, $this->diamondPlusPlanId(), $level);
    }

    public function getDirectSalesTotal(int $userId): float
    {
        return $this->planQualification->getDirectSalesTotalForPlan($userId, $this->diamondPlusPlanId());
    }

    public function highestUnlockedLevel(int $userId): int
    {
        return $this->planQualification->highestUnlockedLevelForPlan($userId, $this->diamondPlusPlanId());
    }
}
