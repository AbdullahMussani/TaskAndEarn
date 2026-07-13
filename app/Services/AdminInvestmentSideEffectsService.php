<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\LevelBonus;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

/**
 * Rank tracking + upline level bonuses after an admin-approved investment is stored.
 * Shared by {@see \App\Http\Controllers\Admin\InvestmentController::addInvestment}
 * and balance reinvest from {@see \App\Http\Controllers\Admin\WithdrawController}.
 */
class AdminInvestmentSideEffectsService
{
    public function __construct(
        protected InvestPlanQualificationService $planQual
    ) {
    }

    public function runAfterApprovedInvestment(Investment $investment, User $user, float $amountUsd): void
    {
        app(\App\Services\RankService::class)->trackInvestment($investment);

        if (strtolower(trim((string) ($investment->invest_type ?? 'real'))) !== 'real' || !$user->referral_id) {
            Log::info('ADMIN INVESTMENT SIDE EFFECTS - SKIP LEVEL BONUS', [
                'investment_id' => $investment->id,
                'user_id'       => $user->id,
                'reason'        => strtolower(trim((string) ($investment->invest_type ?? 'real'))) !== 'real' ? 'non-real investment' : 'no referral',
            ]);

            return;
        }

        $currentUser = $user;
        $level       = 1;
        while ($currentUser->referral_id) {
            $upline = User::find($currentUser->referral_id);
            if (!$upline) {
                break;
            }

            if ($level == 1 && $upline->status === 'active') {
                $investDate = $investment->created_at ? Carbon::parse($investment->created_at) : Carbon::parse($investment->action_date);
                $rewardStart = Carbon::create(2026, 4, 22, 19, 0, 0);
                $rewardEnd = Carbon::create(2026, 4, 30)->endOfDay();
                $downlineInvestType = strtolower(trim((string) ($investment->invest_type ?? 'real')));
                $defaultPkrRate = 270;
                $rateRaw = $investment->rate !== null ? (float) $investment->rate : $defaultPkrRate;
                $effectiveRate = ($rateRaw > 1) ? $rateRaw : $defaultPkrRate;
                $pkrAmountRounded = round(((float) $amountUsd) * $effectiveRate, 0);
                $inCashbackRange = $pkrAmountRounded >= 100000 && $pkrAmountRounded <= 500000;
                $parentHasApprovedInvestment = Investment::where('user_id', $upline->id)
                    ->where('status', 'approved')
                    ->exists();

                if (
                    $investDate->between($rewardStart, $rewardEnd) &&
                    $downlineInvestType === 'real' &&
                    $inCashbackRange &&
                    $parentHasApprovedInvestment
                ) {
                    $uplineReward = round(((float) $amountUsd) * 0.05, 2);
                    if ($uplineReward > 0) {
                        LevelBonus::create([
                            'user_id'    => $upline->id,
                            'from'       => $user->id,
                            'level'      => '1',
                            'invest_id'  => (string) $investment->id,
                            'percentage' => 5,
                            'amount'     => $uplineReward,
                            'remark'     => 'Cashback Upline Reward',
                        ]);
                        $upline->total_earning += $uplineReward;
                        $upline->level_income += $uplineReward;
                        $upline->update();
                    }
                }
            }

            if ($upline->status !== 'active' || $upline->total_investment <= 0) {
                $currentUser = $upline;
                $level++;
                continue;
            }

            $uplineInvestment = $this->planQual->qualificationReferenceInvestment((int) $upline->id);

            if (!$uplineInvestment) {
                $currentUser = $upline;
                $level++;
                continue;
            }

            $effectiveUplinePlanId = (int) $uplineInvestment->invest_plan;

            $isUplineNewPlan = Carbon::parse($uplineInvestment->action_date)
                ->gte(Carbon::create(2025, 12, 1)->startOfDay());

            $maxLevelForThisUpline = $isUplineNewPlan
                ? $this->planQual->maxLevelIncomeDepthForPlan($effectiveUplinePlanId)
                : 3;

            if ($level > $maxLevelForThisUpline) {
                $currentUser = $upline;
                $level++;
                continue;
            }

            if ($isUplineNewPlan) {
                $newLevelPercentages = [
                    1 => 6,
                    2 => 5,
                    3 => 4,
                    4 => 3,
                    5 => 2,
                    6 => 2,
                    7 => 1,
                    8 => 1,
                    9 => 0.5,
                    10 => 0.5,
                ];
                $percentage = $newLevelPercentages[$level] ?? 0;
            } else {
                $uplinePlan = InvestPlan::find($effectiveUplinePlanId);
                if (!$uplinePlan) {
                    $currentUser = $upline;
                    $level++;
                    continue;
                }
                $percentage = match ($level) {
                    1 => (float) $uplinePlan->lvl1_bonus,
                    2 => (float) $uplinePlan->lvl2_bonus,
                    3 => (float) $uplinePlan->lvl3_bonus,
                    default => (float) $uplinePlan->lvl3_bonus,
                };
            }

            if ($percentage > 0) {
                if (!$this->planQual->isLevelUnlockedForPlan($upline->id, $effectiveUplinePlanId, $level)) {
                    $currentUser = $upline;
                    $level++;
                    continue;
                }

                $bonusAmount = round($amountUsd * ($percentage / 100), 2);
                LevelBonus::create([
                    'user_id'    => $upline->id,
                    'from'       => $user->id,
                    'level'      => $level,
                    'invest_id'  => $investment->id,
                    'percentage' => $percentage,
                    'amount'     => $bonusAmount,
                ]);
                $upline->total_earning += $bonusAmount;
                $upline->level_income += $bonusAmount;
                $upline->update();
            }

            $currentUser = $upline;
            $level++;
        }
    }
}
