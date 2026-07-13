<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\Profit;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RealInvestmentRecoveryReportService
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

        $realInvestmentTotals = Investment::query()
            ->select('user_id', DB::raw('SUM(amount) as total'))
            ->whereIn('user_id', $userIds)
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $profitTotals = Profit::query()
            ->select('user_id', DB::raw('SUM(profit) as total'))
            ->whereIn('user_id', $userIds)
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $rows = collect();

        foreach ($userIds as $userId) {
            $user = $users->get($userId);
            if (!$user) {
                continue;
            }

            $investment = (float) ($realInvestmentTotals[$userId] ?? 0);
            $profitEarned = (float) ($profitTotals[$userId] ?? 0);
            $remaining = max(0, round($investment - $profitEarned, 2));
            $recoveryPercent = $investment > 0
                ? round(min(100, ($profitEarned / $investment) * 100), 2)
                : 0.0;

            $profitOn = $this->userHasRealProfitOn((int) $userId);

            $rows->push((object) [
                'user_id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'profit_status' => $profitOn ? 'ON' : 'OFF',
                'total_real_investment' => $investment,
                'total_profit_earned' => $profitEarned,
                'recovery_percent' => $recoveryPercent,
                'amount_remaining' => $remaining,
                'recovery_status' => $this->recoveryStatus($investment, $profitEarned),
                'investment_fully_recovered' => $investment > 0 && $profitEarned >= $investment ? 'Yes' : 'No',
            ]);
        }

        $rows = $rows->sortBy('username')->values();

        $fullyRecovered = $rows->filter(fn ($r) => $r->investment_fully_recovered === 'Yes');
        $notRecovered = $rows->filter(fn ($r) => $r->investment_fully_recovered === 'No');

        return [
            'users' => $rows,
            'summary' => [
                'total_users' => $rows->count(),
                'profit_on_users' => $rows->where('profit_status', 'ON')->count(),
                'profit_off_users' => $rows->where('profit_status', 'OFF')->count(),
                'fully_recovered_users' => $fullyRecovered->count(),
                'not_recovered_users' => $notRecovered->count(),
                'total_real_investment' => (float) $rows->sum('total_real_investment'),
                'total_profit_earned' => (float) $rows->sum('total_profit_earned'),
                'total_amount_remaining' => (float) $rows->sum('amount_remaining'),
            ],
            'profit_on_users' => $rows->where('profit_status', 'ON')->values(),
            'profit_off_users' => $rows->where('profit_status', 'OFF')->values(),
            'fully_recovered_users' => $fullyRecovered->values(),
            'not_recovered_users' => $notRecovered->values(),
            'generated_at' => now()->format('d-M-Y H:i'),
        ];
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

    private function recoveryStatus(float $investment, float $profitEarned): string
    {
        if ($investment <= 0) {
            return 'No Investment';
        }

        if ($profitEarned >= $investment) {
            return 'Fully Recovered';
        }

        if ($profitEarned > 0) {
            return 'Partially Recovered';
        }

        return 'Not Recovered Yet';
    }

    private function emptyReport(): array
    {
        $emptySummary = [
            'total_users' => 0,
            'profit_on_users' => 0,
            'profit_off_users' => 0,
            'fully_recovered_users' => 0,
            'not_recovered_users' => 0,
            'total_real_investment' => 0.0,
            'total_profit_earned' => 0.0,
            'total_amount_remaining' => 0.0,
        ];

        return [
            'users' => collect(),
            'summary' => $emptySummary,
            'profit_on_users' => collect(),
            'profit_off_users' => collect(),
            'fully_recovered_users' => collect(),
            'not_recovered_users' => collect(),
            'generated_at' => now()->format('d-M-Y H:i'),
        ];
    }
}
