<?php

namespace App\Services;

use App\Models\Deposit;
use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\Profit;
use App\Models\User;
use App\Models\Withdraw;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RealInvestmentProfitWithdrawReportService
{
    public function __construct(
        private readonly ProfitEligibilityService $profitEligibilityService
    ) {}

    public function build(): array
    {
        $this->profitEligibilityService->clearCache();

        $userIds = Investment::query()
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->distinct()
            ->pluck('user_id')
            ->filter()
            ->values();

        if ($userIds->isEmpty()) {
            return $this->emptyReport();
        }

        $users = User::whereIn('id', $userIds)->get()->keyBy('id');
        $planNames = InvestPlan::pluck('name', 'id');

        $realInvestmentTotals = $this->sumByUser(
            Investment::query()
                ->whereIn('user_id', $userIds)
                ->where('status', 'approved')
                ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
        );

        $cardDepositTotals = $this->sumByUser(
            Deposit::query()
                ->whereIn('user_id', $userIds)
                ->where('status', 'approved')
        );

        $withdrawTotals = $this->sumWithdrawByUser($userIds);
        $withdrawByMethod = $this->withdrawBreakdownByUser($userIds);
        $profitTotals = Profit::query()
            ->select('user_id', DB::raw('SUM(profit) as total'))
            ->whereIn('user_id', $userIds)
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $investmentCounts = Investment::query()
            ->select('user_id', DB::raw('COUNT(*) as total'))
            ->whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $allInvestments = Investment::query()
            ->whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->orderBy('user_id')
            ->orderByDesc('id')
            ->get();

        $bothOn = collect();
        $bothOff = collect();
        $bothOnInvestments = collect();
        $bothOffInvestments = collect();

        foreach ($userIds as $userId) {
            $user = $users->get($userId);
            if (!$user) {
                continue;
            }

            $profitOn = $this->userHasRealProfitOn((int) $user->id);
            $withdrawOn = $this->profitEligibilityService->isUserEligibleForProfitResume((int) $user->id);

            if (!($profitOn && $withdrawOn) && !(!$profitOn && !$withdrawOn)) {
                continue;
            }

            $methods = $withdrawByMethod[$user->id] ?? [];

            $row = (object) [
                'user_id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => $user->phone_number ?? '',
                'profit_status' => $profitOn ? 'ON' : 'OFF',
                'withdraw_status' => $withdrawOn ? 'ON' : 'OFF',
                'profit_reason' => $this->resolveProfitReason((int) $user->id),
                'withdraw_reason' => $this->resolveWithdrawReason((int) $user->id),
                'investment_count' => (int) ($investmentCounts[$user->id] ?? 0),
                'total_real_investment' => (float) ($realInvestmentTotals[$user->id] ?? 0),
                'total_card_deposit' => (float) ($cardDepositTotals[$user->id] ?? 0),
                'total_profit_earned' => (float) ($profitTotals[$user->id] ?? 0),
                'total_withdrawal' => (float) ($withdrawTotals[$user->id] ?? 0),
                'withdraw_profit_balance' => (float) ($methods['profit-balance'] ?? 0),
                'withdraw_level_income' => (float) ($methods['level-income'] ?? 0),
                'withdraw_spread_income' => (float) ($methods['spread-income'] ?? 0),
                'withdraw_task_earning' => (float) ($methods['task-earning'] ?? 0),
                'withdraw_rank_reward' => (float) ($methods['rank-reward'] ?? 0),
                'withdraw_other' => (float) ($methods['other'] ?? 0),
            ];

            if ($profitOn && $withdrawOn) {
                $bothOn->push($row);
            } else {
                $bothOff->push($row);
            }

            foreach ($allInvestments->where('user_id', $user->id) as $investment) {
                $planId = (int) ($investment->invest_plan ?? 0);
                $investmentProfitOn = $this->profitEligibilityService->isInvestmentEligibleForDailyProfit($investment);

                $investmentRow = (object) [
                    'user_id' => $user->id,
                    'username' => $user->username,
                    'name' => $user->name,
                    'investment_id' => $investment->id,
                    'plan_name' => $planNames[$planId] ?? ('Plan #' . $planId),
                    'investment_amount' => (float) $investment->amount,
                    'investment_date' => $investment->created_at?->format('Y-m-d H:i') ?? '',
                    'investment_profit_status' => $investmentProfitOn ? 'ON' : 'OFF',
                    'user_profit_status' => $row->profit_status,
                    'user_withdraw_status' => $row->withdraw_status,
                ];

                if ($profitOn && $withdrawOn) {
                    $bothOnInvestments->push($investmentRow);
                } else {
                    $bothOffInvestments->push($investmentRow);
                }
            }
        }

        return [
            'both_on' => [
                'summary' => $this->summarize($bothOn),
                'users' => $bothOn->sortBy('username')->values(),
                'investments' => $bothOnInvestments->sortBy(['username', 'investment_id'])->values(),
            ],
            'both_off' => [
                'summary' => $this->summarize($bothOff),
                'users' => $bothOff->sortBy('username')->values(),
                'investments' => $bothOffInvestments->sortBy(['username', 'investment_id'])->values(),
            ],
            'generated_at' => now()->format('d-M-Y H:i'),
        ];
    }

    private function sumByUser($query): Collection
    {
        return $query
            ->select('user_id', DB::raw('SUM(amount) as total'))
            ->groupBy('user_id')
            ->pluck('total', 'user_id');
    }

    private function sumWithdrawByUser(Collection $userIds): Collection
    {
        return Withdraw::query()
            ->select('user_id', DB::raw('SUM(amount + charges) as total'))
            ->whereIn('user_id', $userIds)
            ->whereIn('status', ['approved', 'paid'])
            ->groupBy('user_id')
            ->pluck('total', 'user_id');
    }

    /** @return array<int, array<string, float>> */
    private function withdrawBreakdownByUser(Collection $userIds): array
    {
        $knownMethods = ['profit-balance', 'level-income', 'spread-income', 'task-earning', 'rank-reward'];

        $rows = Withdraw::query()
            ->select('user_id', 'withdraw_method', DB::raw('SUM(amount + charges) as total'))
            ->whereIn('user_id', $userIds)
            ->whereIn('status', ['approved', 'paid'])
            ->groupBy('user_id', 'withdraw_method')
            ->get();

        $breakdown = [];
        foreach ($rows as $row) {
            $method = in_array($row->withdraw_method, $knownMethods, true) ? $row->withdraw_method : 'other';
            $breakdown[$row->user_id][$method] = ($breakdown[$row->user_id][$method] ?? 0) + (float) $row->total;
        }

        return $breakdown;
    }

    private function userHasRealProfitOn(int $userId): bool
    {
        return Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->get()
            ->contains(fn (Investment $investment) => $this->profitEligibilityService->isInvestmentEligibleForDailyProfit($investment));
    }

    private function resolveProfitReason(int $userId): string
    {
        if ($this->profitEligibilityService->isUserWhitelisted($userId)) {
            return 'User Whitelist';
        }

        $planIds = $this->profitEligibilityService->whitelistedPlanIds();
        if ($planIds !== []) {
            $hasWhitelistedPlan = Investment::query()
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
                ->whereIn('invest_plan', $planIds)
                ->exists();

            if ($hasWhitelistedPlan) {
                return 'Plan Whitelist';
            }
        }

        $hasAutoEligible = Investment::query()
            ->where('user_id', $userId)
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->get()
            ->contains(function (Investment $investment) {
                $createdLocal = $this->profitEligibilityService->investmentCreatedDateLocal($investment);
                $startDate = \Carbon\Carbon::parse(ProfitEligibilityService::AUTO_ELIGIBLE_START_DATE, config('app.timezone', 'Asia/Karachi'))->startOfDay();

                return $createdLocal->greaterThanOrEqualTo($startDate);
            });

        if ($hasAutoEligible) {
            return 'Auto (Investment >= 15 Apr 2026)';
        }

        return 'Blocked (Legacy)';
    }

    private function resolveWithdrawReason(int $userId): string
    {
        if ($this->profitEligibilityService->isUserWhitelisted($userId)) {
            return 'User Whitelist';
        }

        $planIds = $this->profitEligibilityService->whitelistedPlanIds();
        if ($planIds !== []) {
            $hasWhitelistedPlan = Investment::query()
                ->where('user_id', $userId)
                ->where('status', 'approved')
                ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
                ->whereIn('invest_plan', $planIds)
                ->exists();

            if ($hasWhitelistedPlan) {
                return 'Plan Whitelist';
            }
        }

        return 'Blocked';
    }

    private function summarize(Collection $rows): array
    {
        return [
            'user_count' => $rows->count(),
            'total_real_investment' => (float) $rows->sum('total_real_investment'),
            'total_card_deposit' => (float) $rows->sum('total_card_deposit'),
            'total_profit_earned' => (float) $rows->sum('total_profit_earned'),
            'total_withdrawal' => (float) $rows->sum('total_withdrawal'),
        ];
    }

    private function emptyReport(): array
    {
        $emptySummary = [
            'user_count' => 0,
            'total_real_investment' => 0.0,
            'total_card_deposit' => 0.0,
            'total_profit_earned' => 0.0,
            'total_withdrawal' => 0.0,
        ];

        return [
            'both_on' => ['summary' => $emptySummary, 'users' => collect(), 'investments' => collect()],
            'both_off' => ['summary' => $emptySummary, 'users' => collect(), 'investments' => collect()],
            'generated_at' => now()->format('d-M-Y H:i'),
        ];
    }
}
