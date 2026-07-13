-- User available balances (fast: aggregate once + JOIN)
-- Run in phpMyAdmin / MySQL client on taskandearn database

WITH
w AS (
    SELECT
        user_id,
        withdraw_method,
        SUM(amount + charges) AS withdrawn
    FROM withdraws
    WHERE status IN ('pending', 'proccess', 'approved', 'paid')
    GROUP BY user_id, withdraw_method
),
w_task AS (
    SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'task-earning'
),
w_profit AS (
    SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'profit-balance'
),
w_level AS (
    SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'level-income'
),
w_spread AS (
    SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'spread-income'
),
w_rank AS (
    SELECT user_id, withdrawn FROM w WHERE withdraw_method = 'rank-reward'
),
tv AS (
    SELECT user_id, SUM(amount) AS earned
    FROM task_views
    WHERE status = 'approved'
    GROUP BY user_id
),
re AS (
    SELECT user_id, SUM(amount) AS earned
    FROM reff_earnings
    GROUP BY user_id
),
rb AS (
    SELECT user_id, SUM(amount) AS earned
    FROM rewards
    WHERE remarks = 'referral_reward'
    GROUP BY user_id
),
pr AS (
    SELECT user_id, SUM(profit) AS earned
    FROM profits
    GROUP BY user_id
),
lb AS (
    SELECT user_id, SUM(CAST(amount AS DECIMAL(16, 8))) AS earned
    FROM level_bonuses
    GROUP BY user_id
),
si AS (
    SELECT user_id, SUM(amount) AS earned
    FROM spread_incomes
    GROUP BY user_id
),
ra AS (
    SELECT user_id, SUM(instant_reward_amount) AS earned
    FROM rank_achievements
    GROUP BY user_id
),
rs AS (
    SELECT user_id, SUM(salary_amount) AS earned
    FROM rank_salaries
    GROUP BY user_id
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
WHERE
    task_earning > 0
    OR profit_balance > 0
    OR level_income > 0
    OR spread_income > 0
    OR rank_reward > 0
    OR rank_salary > 0

UNION ALL

SELECT
    NULL,
    '*** GRAND TOTAL ***',
    NULL,
    NULL,
    ROUND(SUM(task_earning), 2),
    ROUND(SUM(profit_balance), 2),
    ROUND(SUM(level_income), 2),
    ROUND(SUM(spread_income), 2),
    ROUND(SUM(rank_reward), 2),
    ROUND(SUM(rank_salary), 2),
    ROUND(SUM(
        task_earning + profit_balance + level_income
        + spread_income + rank_reward + rank_salary
    ), 2)
FROM user_available

ORDER BY
    CASE WHEN user_id IS NULL THEN 1 ELSE 0 END,
    user_name;
