<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Available balances per user (same logic as withdrawals page).
 */
class UserAvailableBalanceService
{
    private const WITHDRAW_STATUSES = ['pending', 'proccess', 'approved', 'paid'];

    /**
     * @return Collection<int, object{
     *   user_id: int|null,
     *   user_name: string,
     *   username: string|null,
     *   email: string|null,
     *   task_earning: float,
     *   profit_balance: float,
     *   level_income: float,
     *   spread_income: float,
     *   rank_reward: float,
     *   rank_salary: float,
     *   total_available: float
     * }>
     */
    public function fetch(bool $onlyNonZero = true, bool $activeUsersOnly = false): Collection
    {
        $userFilter = $activeUsersOnly ? "WHERE u.status = 'active'" : '';

        $nonZeroFilter = $onlyNonZero
            ? 'WHERE task_earning > 0 OR profit_balance > 0 OR level_income > 0
               OR spread_income > 0 OR rank_reward > 0 OR rank_salary > 0'
            : '';

        $statusList = implode(',', array_map(
            fn (string $s) => DB::getPdo()->quote($s),
            self::WITHDRAW_STATUSES
        ));

        $rows = DB::select("
            WITH
            w AS (
                SELECT user_id, withdraw_method, SUM(amount + charges) AS withdrawn
                FROM withdraws
                WHERE status IN ({$statusList})
                GROUP BY user_id, withdraw_method
            ),
            w_task AS (SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'task-earning'),
            w_profit AS (SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'profit-balance'),
            w_level AS (SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'level-income'),
            w_spread AS (SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'spread-income'),
            w_rank AS (SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'rank-reward'),
            tv AS (
                SELECT user_id, SUM(amount) AS earned
                FROM task_views WHERE status = 'approved'
                GROUP BY user_id
            ),
            re AS (
                SELECT user_id, SUM(amount) AS earned FROM reff_earnings GROUP BY user_id
            ),
            rb AS (
                SELECT user_id, SUM(amount) AS earned FROM rewards
                WHERE remarks = 'referral_reward' GROUP BY user_id
            ),
            pr AS (
                SELECT user_id, SUM(profit) AS earned FROM profits GROUP BY user_id
            ),
            lb AS (
                SELECT user_id, SUM(CAST(amount AS DECIMAL(16,8))) AS earned
                FROM level_bonuses GROUP BY user_id
            ),
            si AS (
                SELECT user_id, SUM(amount) AS earned FROM spread_incomes GROUP BY user_id
            ),
            ra AS (
                SELECT user_id, SUM(instant_reward_amount) AS earned
                FROM rank_achievements GROUP BY user_id
            ),
            rs AS (
                SELECT user_id, SUM(salary_amount) AS earned FROM rank_salaries GROUP BY user_id
            ),
            user_available AS (
                SELECT
                    u.id AS user_id,
                    u.name AS user_name,
                    u.username,
                    u.email,
                    GREATEST(0, FLOOR((
                        COALESCE(tv.earned, 0) + COALESCE(re.earned, 0) + COALESCE(rb.earned, 0)
                        - COALESCE(w_task.withdrawn, 0)
                    ) * 100) / 100) AS task_earning,
                    GREATEST(0, FLOOR((
                        COALESCE(pr.earned, 0) - COALESCE(w_profit.withdrawn, 0)
                    ) * 100) / 100) AS profit_balance,
                    GREATEST(0, FLOOR((
                        COALESCE(lb.earned, 0) - COALESCE(w_level.withdrawn, 0)
                    ) * 100) / 100) AS level_income,
                    GREATEST(0, FLOOR((
                        COALESCE(si.earned, 0) - COALESCE(w_spread.withdrawn, 0)
                    ) * 100) / 100) AS spread_income,
                    GREATEST(0, FLOOR((
                        COALESCE(ra.earned, 0) - COALESCE(w_rank.withdrawn, 0)
                    ) * 100) / 100) AS rank_reward,
                    GREATEST(0, FLOOR(COALESCE(rs.earned, 0) * 100) / 100) AS rank_salary
                FROM users u
                LEFT JOIN tv ON tv.user_id = u.id
                LEFT JOIN re ON re.user_id = u.id
                LEFT JOIN rb ON rb.user_id = u.id
                LEFT JOIN w_task ON w_task.user_id = u.id
                LEFT JOIN pr ON pr.user_id = u.id
                LEFT JOIN w_profit ON w_profit.user_id = u.id
                LEFT JOIN lb ON lb.user_id = u.id
                LEFT JOIN w_level ON w_level.user_id = u.id
                LEFT JOIN si ON si.user_id = u.id
                LEFT JOIN w_spread ON w_spread.user_id = u.id
                LEFT JOIN ra ON ra.user_id = u.id
                LEFT JOIN w_rank ON w_rank.user_id = u.id
                LEFT JOIN rs ON rs.user_id = u.id
                {$userFilter}
            )
            SELECT
                user_id,
                user_name,
                username,
                email,
                task_earning,
                profit_balance,
                level_income,
                spread_income,
                rank_reward,
                rank_salary,
                ROUND(
                    task_earning + profit_balance + level_income
                    + spread_income + rank_reward + rank_salary,
                    2
                ) AS total_available
            FROM user_available
            {$nonZeroFilter}
            ORDER BY user_name
        ");

        $collection = collect($rows)->map(function ($row) {
            $row->total_available = round(
                (float) $row->task_earning
                + (float) $row->profit_balance
                + (float) $row->level_income
                + (float) $row->spread_income
                + (float) $row->rank_reward
                + (float) $row->rank_salary,
                2
            );

            return $row;
        });

        return $collection->push($this->grandTotalRow($collection));
    }

    /**
     * @param  Collection<int, object>  $rows
     */
    private function grandTotalRow(Collection $rows): object
    {
        return (object) [
            'user_id' => null,
            'user_name' => '*** GRAND TOTAL ***',
            'username' => null,
            'email' => null,
            'task_earning' => round($rows->sum(fn ($r) => (float) $r->task_earning), 2),
            'profit_balance' => round($rows->sum(fn ($r) => (float) $r->profit_balance), 2),
            'level_income' => round($rows->sum(fn ($r) => (float) $r->level_income), 2),
            'spread_income' => round($rows->sum(fn ($r) => (float) $r->spread_income), 2),
            'rank_reward' => round($rows->sum(fn ($r) => (float) $r->rank_reward), 2),
            'rank_salary' => round($rows->sum(fn ($r) => (float) $r->rank_salary), 2),
            'total_available' => round($rows->sum(fn ($r) => (float) $r->total_available), 2),
        ];
    }
}
