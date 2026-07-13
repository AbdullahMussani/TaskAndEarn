<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\User;
use App\Models\Withdraw;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RealInvestmentDepositWithdrawReportService
{
    public function build(): array
    {
        $investmentUserIds = Investment::query()
            ->where('status', 'approved')
            ->whereRaw("LOWER(TRIM(COALESCE(invest_type, ''))) = 'real'")
            ->distinct()
            ->pluck('user_id');

        $withdrawUserIds = Withdraw::query()
            ->whereIn('status', ['approved', 'paid'])
            ->distinct()
            ->pluck('user_id');

        $userIds = $investmentUserIds->merge($withdrawUserIds)->unique()->filter()->values();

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

        $withdrawTotals = Withdraw::query()
            ->select('user_id', DB::raw('SUM(amount + charges) as total'))
            ->whereIn('user_id', $userIds)
            ->whereIn('status', ['approved', 'paid'])
            ->groupBy('user_id')
            ->pluck('total', 'user_id');

        $withdrawByMethod = $this->withdrawBreakdownByUser($userIds);

        $rows = collect();

        foreach ($userIds as $userId) {
            $user = $users->get($userId);
            if (!$user) {
                continue;
            }

            $deposit = (float) ($realInvestmentTotals[$userId] ?? 0);
            $withdrawal = (float) ($withdrawTotals[$userId] ?? 0);
            $difference = round($withdrawal - $deposit, 2);
            $methods = $withdrawByMethod[$userId] ?? [];

            $rows->push((object) [
                'user_id' => $user->id,
                'username' => $user->username,
                'name' => $user->name,
                'email' => $user->email,
                'total_real_investment' => $deposit,
                'total_withdrawal' => $withdrawal,
                'withdrawal_minus_deposit' => $difference,
                'amount_remaining' => max(0, round($deposit - $withdrawal, 2)),
                'withdrawn_more_than_deposit' => max(0, round($withdrawal - $deposit, 2)),
                'deposit_fully_withdrawn' => $deposit > 0 && $withdrawal >= $deposit ? 'Yes' : 'No',
                'withdraw_profit_balance' => (float) ($methods['profit-balance'] ?? 0),
                'withdraw_level_income' => (float) ($methods['level-income'] ?? 0),
                'withdraw_spread_income' => (float) ($methods['spread-income'] ?? 0),
                'withdraw_task_earning' => (float) ($methods['task-earning'] ?? 0),
                'withdraw_rank_reward' => (float) ($methods['rank-reward'] ?? 0),
                'withdraw_other' => (float) ($methods['other'] ?? 0),
            ]);
        }

        $rows = $rows->sortBy('username')->values();

        $withDeposit = $rows->filter(fn ($r) => $r->total_real_investment > 0);
        $withdrawnMore = $rows->filter(fn ($r) => $r->withdrawn_more_than_deposit > 0);
        $notFullyWithdrawn = $rows->filter(fn ($r) => $r->deposit_fully_withdrawn === 'No' && $r->total_real_investment > 0);

        return [
            'users' => $rows,
            'with_deposit_users' => $withDeposit->values(),
            'withdrawn_more_than_deposit' => $withdrawnMore->values(),
            'not_fully_withdrawn' => $notFullyWithdrawn->values(),
            'summary' => [
                'total_users' => $rows->count(),
                'users_with_real_investment' => $withDeposit->count(),
                'users_fully_withdrawn_deposit' => $rows->where('deposit_fully_withdrawn', 'Yes')->count(),
                'users_withdrawn_more_than_deposit' => $withdrawnMore->count(),
                'total_real_investment' => (float) $rows->sum('total_real_investment'),
                'total_withdrawal' => (float) $rows->sum('total_withdrawal'),
                'total_amount_remaining' => (float) $rows->sum('amount_remaining'),
                'total_withdrawn_extra' => (float) $rows->sum('withdrawn_more_than_deposit'),
            ],
            'generated_at' => now()->format('d-M-Y H:i'),
        ];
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

    private function emptyReport(): array
    {
        $emptySummary = [
            'total_users' => 0,
            'users_with_real_investment' => 0,
            'users_fully_withdrawn_deposit' => 0,
            'users_withdrawn_more_than_deposit' => 0,
            'total_real_investment' => 0.0,
            'total_withdrawal' => 0.0,
            'total_amount_remaining' => 0.0,
            'total_withdrawn_extra' => 0.0,
        ];

        return [
            'users' => collect(),
            'with_deposit_users' => collect(),
            'withdrawn_more_than_deposit' => collect(),
            'not_fully_withdrawn' => collect(),
            'summary' => $emptySummary,
            'generated_at' => now()->format('d-M-Y H:i'),
        ];
    }
}
