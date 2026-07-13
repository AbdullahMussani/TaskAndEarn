<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\LevelBonus;
use App\Models\Profit;
use App\Models\PurchaseCard;
use App\Models\SpreadIncome;
use App\Models\User;
use App\Models\Withdraw;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Dashboard "Earned" vs investment cap (2x plan 6, else 3x on active approved investments).
 * Used for progress bar, withdrawal blocks, and auto-expiring plans when cap is reached.
 */
class UserEarningCapService
{
    public const PKR_TO_USD = 270;

    /**
     * @return array{
     *   currentPlanId: int|null,
     *   multiplier: int,
     *   totalInvested: float,
     *   cap: float,
     *   totalEarned: float,
     *   totalProfit: float,
     *   atOrOverCap: bool
     * }
     */
    public static function dashboardCapSnapshot(int $userId): array
    {
        $latestActiveInvestment = Investment::where('user_id', $userId)
            ->where('status', 'approved')
            ->orderByDesc('action_date')
            ->orderByDesc('id')
            ->first();

        $currentPlanId = $latestActiveInvestment->invest_plan ?? null;
        $multiplier = ((int) $currentPlanId === 6) ? 2 : 3;

        $activeInvestmentIds = Investment::where('user_id', $userId)
            ->where('status', 'approved')
            ->pluck('id');

        $totalInvested = (float) (Investment::whereIn('id', $activeInvestmentIds)->sum('amount') ?? 0);

        $totalProfit = (float) Profit::where('user_id', $userId)
            ->where(function ($q) use ($activeInvestmentIds) {
                $q->whereIn('invest_id', $activeInvestmentIds)
                    ->orWhereNull('invest_id');
            })
            ->sum('profit');

        if ($totalInvested <= 0) {
            return [
                'currentPlanId' => $currentPlanId !== null ? (int) $currentPlanId : null,
                'multiplier' => $multiplier,
                'totalInvested' => 0.0,
                'cap' => 0.0,
                'totalEarned' => 0.0,
                'totalProfit' => $totalProfit,
                'atOrOverCap' => false,
            ];
        }

        $cap = $totalInvested * $multiplier;

        $levelBonus = (float) LevelBonus::where('user_id', $userId)->sum('amount');
        $totalSpread = (float) SpreadIncome::where('user_id', $userId)->sum('amount');
        $totalCashback = (float) Withdraw::where('user_id', $userId)
            ->where('withdraw_method', 'cashback')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(DB::raw('amount + charges'));

        $totalEidPromoRewardUsd = (float) Withdraw::where('user_id', $userId)
            ->where('withdraw_method', 'eid-reward')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(DB::raw(
                'CASE WHEN withdraw_method = \'eid-reward\' THEN (amount + charges) / ' . self::PKR_TO_USD . ' '
                . 'WHEN currency = \'PKR\' THEN (amount + charges) / ' . self::PKR_TO_USD . ' '
                . 'ELSE (amount + charges) END'
            ));

        $rawTotal = $totalProfit + $levelBonus + $totalSpread + $totalCashback + $totalEidPromoRewardUsd;
        $totalEarned = floor($rawTotal * 100) / 100;

        $atOrOverCap = $totalEarned >= $cap - 0.005;

        return [
            'currentPlanId' => $currentPlanId !== null ? (int) $currentPlanId : null,
            'multiplier' => $multiplier,
            'totalInvested' => $totalInvested,
            'cap' => $cap,
            'totalEarned' => $totalEarned,
            'totalProfit' => $totalProfit,
            'atOrOverCap' => $atOrOverCap,
        ];
    }

    /**
     * Gross withdrawal total in USD for methods that count toward the 3x bucket (same rates as dashboard promo rows).
     */
    public static function sumEarningWithdrawsGrossUsd(int $userId, $cycleStart = null): float
    {
        return self::sumWithdrawsGrossUsdForMethods(
            $userId,
            ['profit-balance', 'level-income', 'spread-income', 'rank-reward', 'cashback', 'eid-reward'],
            $cycleStart
        );
    }

    /**
     * @param  list<string>  $methods
     */
    public static function sumWithdrawsGrossUsdForMethods(int $userId, array $methods, $cycleStart = null): float
    {
        $q = Withdraw::where('user_id', $userId)
            ->whereIn('withdraw_method', $methods)
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid']);

        if ($cycleStart !== null) {
            $q->where('created_at', '>=', $cycleStart);
        }

        return (float) $q->sum(DB::raw(
            'CASE WHEN withdraw_method = \'eid-reward\' THEN (amount + charges) / ' . self::PKR_TO_USD . ' '
            . 'WHEN currency = \'PKR\' THEN (amount + charges) / ' . self::PKR_TO_USD . ' '
            . 'ELSE (amount + charges) END'
        ));
    }

    /**
     * When dashboard-style earned >= cap, expire all approved investments and sync stored plan.
     */
    public static function expireApprovedInvestmentsIfOverCap(int $userId): bool
    {
        if (! self::dashboardCapSnapshot($userId)['atOrOverCap']) {
            return false;
        }

        $count = Investment::where('user_id', $userId)
            ->where('status', 'approved')
            ->update(['status' => Investment::STATUS_EXPIRE]);

        if ($count > 0) {
            app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($userId);
            $snap = self::dashboardCapSnapshot($userId);
            Log::info("USER EARNING CAP | Expired {$count} approved investment(s) for user {$userId} | earned={$snap['totalEarned']} cap={$snap['cap']}");
        }

        self::expireActivePurchaseCardsForCap($userId);

        return $count > 0;
    }

    /**
     * Run 3x/2x cap enforcement (investments + task card). Safe to call on dashboard / middleware / cron.
     */
    public static function enforceEarningCap(int $userId): bool
    {
        return self::expireApprovedInvestmentsIfOverCap($userId);
    }

    /** Expire watch/task cards when investment earning cap is complete. */
    private static function expireActivePurchaseCardsForCap(int $userId): void
    {
        $approvedCards = PurchaseCard::where('user_id', $userId)
            ->where('status', 'approved')
            ->get();

        if ($approvedCards->isEmpty()) {
            return;
        }

        foreach ($approvedCards as $card) {
            $card->status = 'expire';
            $card->save();
        }

        $user = User::find($userId);
        if ($user !== null && (int) $user->plan > 0) {
            $user->plan = 0;
            $user->save();
        }

        Log::info('USER EARNING CAP | Expired active purchase card(s) for user ' . $userId);
    }
}
