<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use Carbon\Carbon;
use App\Models\Withdraw;
use App\Models\Kyc;
use App\Models\PioneerForm;
use App\Models\TaskView;
use App\Models\Investment;
use App\Models\Plan;
use App\Models\PurchaseCard;
use App\Models\Reward;
use App\Models\InvestPlan;
use App\Models\ReffEarning;
use App\Models\Deposit;
use App\Models\Transaction;
use App\Models\Account;
use App\Models\Profit;
use App\Models\SpreadIncome;
use App\Models\LevelBonus;
use App\Models\RankAchievement;
use App\Services\InvestPlanQualificationService;
use App\Services\ProfitEligibilityService;
use App\Services\UserEarningCapService;

class WithdrawalController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:user_browse_withdrawals']);
    }

    /**
     * Display withdrawals list with filters
     */
    public function index(Request $request)
    {
        $query = Withdraw::where('user_id', Auth::id());

        // Date filters
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Method filter
        if ($request->filled('withdraw_method')) {
            $query->where('withdraw_method', $request->withdraw_method);
        }

        $withdrawals = $query->orderBy('created_at', 'desc')->get();

        // Additional data for view
        $today = Carbon::now()->dayOfWeek;
        $paymentMethods = Account::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();

        $jazzcash = Account::where('user_id', Auth::id())
            ->where('account_type', 'jazzcash')
            ->where('status', 'active')
            ->first();

        $easypaisa = Account::where('user_id', Auth::id())
            ->where('account_type', 'easypaisa')
            ->where('status', 'active')
            ->first();

        // Total withdrawals
        $totalWithdraw = Withdraw::where('user_id', Auth::id())
            ->whereIn('status', ['approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        // Task earnings calculation
        $reffEarning = ReffEarning::where('user_id', Auth::id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->sum('amount');
        $reffBonus = Reward::where('user_id', Auth::id())
            ->where('remarks', 'referral_reward')
            ->sum('amount');

        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;

        $kyc = Kyc::where('user_id', Auth::id())->first();

        $checkEidReward = Deposit::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->where('detail', 'eid_reward')
            ->first();

        // Spread Income calculation
        $totalSpread = SpreadIncome::where('user_id', Auth::id())->sum('amount');
        $withdrawnSpread = Withdraw::where('user_id', Auth::id())
            ->where('withdraw_method', 'spread-income')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        $spreadIncome = max(0, $totalSpread - $withdrawnSpread);

        return view('user.withdrawals', get_defined_vars());
    }

    public function withdrawRequest(Request $request)
        {
        // ==========================================
        // VALIDATION
        // ==========================================
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'withdraw_method' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
        ]);

        $user = User::find(Auth::id());
        // Users with this permission bypass the regular withdrawal restrictions below.
        // Note: temporary date-window lock (15/16 Apr rule) still applies to everyone.
        // TEMPORARY SWITCH: keep bypass OFF for all users.
        $isAnytimeWithdrawEnabled = false;

        // ==========================================
        // TEMP RULE (until 1 JULY 2026):
        // Jis user ne kabhi bhi profit-balance withdraw liya hai:
        //   → profit-balance aur spread-income BAND
        //   → level-income, task-earning, rank-reward aur baqi sab OPEN
        // Jis user ne profit-balance kabhi nahi liya:
        //   → sab kuch OPEN
        // ==========================================
        $now = Carbon::now();
        $withdrawReopenDate = Carbon::parse('2026-07-01 00:00:00');
        $hasProfitResumeAccess = app(ProfitEligibilityService::class)->isUserEligibleForProfitResume((int) $user->id);

        if ($now->lt($withdrawReopenDate) && !$hasProfitResumeAccess) {
            $hasProfitBalanceWithdraw = Withdraw::where('user_id', Auth::id())
                ->where('withdraw_method', 'profit-balance')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->exists();

            if ($hasProfitBalanceWithdraw && in_array($request->withdraw_method, ['profit-balance', 'spread-income'], true)) {
                return redirect()->back()->with(
                    'error',
                    'Withdrawals are temporarily closed. Kindly contact support team.'
                );
            }
        }

        // ==========================================
        // HOLIDAY CHECK - MULTIPLE DATES
        // ==========================================
        $today = \Carbon\Carbon::now()->format('Y-m-d');

        $blockedDates = [
            // General bank holidays
            '2026-02-04',
            '2026-02-05',
            '2026-02-19',
            
            // Eid holidays – hold all withdrawals 20–23 March 2026
            '2026-03-20',
            '2026-03-21',
            '2026-03-22',
            '2026-03-23',
        ];

        // Bank / Eid holiday restriction (bypass if withdraw_anytime is enabled)
        if (!$isAnytimeWithdrawEnabled && in_array($today, $blockedDates)) {
            $message = in_array($today, ['2026-03-20', '2026-03-21', '2026-03-22', '2026-03-23'], true)
                ? 'Due to Eid holidays, withdrawals are temporarily stopped from 20 to 23 March 2026 and will resume on Tuesday, 24 March 2026.'
                : 'Withdrawals are disabled due to bank holidays.';

            return redirect()->back()->with('error', $message);
        }


        // ==========================================
        // ONE WITHDRAWAL EVERY 30 DAYS (rolling)
        // (not applied on selected earning methods)
        // ==========================================
        if (
            !$isAnytimeWithdrawEnabled &&
            !in_array($request->withdraw_method, ['task-earning', 'level-income', 'spread-income', 'profit-balance', 'rank-reward'])
        ) {
            $windowStart = Carbon::now()->subDays(30);

            $alreadyInLast30Days = Withdraw::where('user_id', Auth::id())
                ->where('created_at', '>=', $windowStart)
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->count();

            if ($alreadyInLast30Days > 0) {
                return redirect()->back()->with(
                    'error',
                    'You can make only ONE withdrawal every 30 days (except task-earnings, level-income, spread-income, profit-balance, and rank-reward).'
                );
            }
        }

        // ==========================================
        // PROFIT BALANCE: ONE WITHDRAWAL EVERY 30 DAYS (rolling)
        // (canceled requests are ignored)
        // ==========================================
        if (
            !$isAnytimeWithdrawEnabled &&
            $request->withdraw_method === 'profit-balance'
        ) {
            $windowStart = Carbon::now()->subDays(30);

            $profitAlreadyInLast30Days = Withdraw::where('user_id', Auth::id())
                ->where('withdraw_method', 'profit-balance')
                ->where('created_at', '>=', $windowStart)
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->count();

            if ($profitAlreadyInLast30Days > 0) {
                return redirect()->back()->with(
                    'error',
                    'You can withdraw profit balance only once every 30 days. Canceled requests do not count.'
                );
            }
        }

        // ==========================================
        // GLOBAL RULE: Only one pending withdrawal at a time
        // ==========================================
        $hasPendingWithdraw = Withdraw::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'proccess'])
            ->exists();

        if (!$isAnytimeWithdrawEnabled && $hasPendingWithdraw) {
            return redirect()->back()->with('error', 'You already have a pending withdrawal request. Please wait until it is processed.');
        }

        // ==========================================
        // DATE 1-6 LIMIT: Maximum $150
        // ==========================================
        $todayDate = Carbon::now()->day;
        if (!$isAnytimeWithdrawEnabled && $todayDate >= 1 && $todayDate <= 6) {
            if ($request->amount > 150) {
                return redirect()->back()->with(
                    'error',
                    'Maximum withdrawal limit from 1st to 6th of the month is $150.'
                );
            }
        }

        // ==========================================
        // WEEKEND RESTRICTION
        // ==========================================
        $todayWeek = Carbon::now()->dayOfWeek;
        if (!$isAnytimeWithdrawEnabled && ($todayWeek == Carbon::SATURDAY || $todayWeek == Carbon::SUNDAY)) {
            return redirect()->back()->with('error', 'Withdrawals are not allowed on weekends.');
        }

        // ==========================================
        // KYC VERIFICATION REQUIRED
        // ==========================================
        $kyc = Kyc::where('user_id', Auth::id())->first();
        if (!$isAnytimeWithdrawEnabled && (!$kyc || $kyc->status !== 'approved')) {
            return redirect()->back()->with(
                'error',
                'KYC verification required. Please complete your KYC to proceed.'
            );
        }

        // ==========================================
        // 5 MINUTE COOLDOWN
        // ==========================================
        $recentWithdraw = Withdraw::where('user_id', Auth::id())
            ->where('created_at', '>', Carbon::now()->subMinutes(5))
            ->first();

        if (!$isAnytimeWithdrawEnabled && $recentWithdraw) {
            return redirect()->back()->with(
                'error',
                'You can make only 1 withdrawal every 5 minutes.'
            );
        }

        // ==========================================
        // USER STATUS CHECK
        // ==========================================
        if ($user->status == 'blocked') {
            return redirect()->back()->with('error', 'Your account is blocked!');
        }

        // ==========================================
        // EMAIL VERIFICATION CHECK
        // ==========================================
        // if ($user->auth_provider == null && $user->email_verified != 'verified') {
        //     return redirect()->back()->with('error', 'Please verify your email address first.');
        // }

        // ==========================================
        // CHARGES CALC (5%)
        // ==========================================
        $charges = $request->amount * (5 / 100);
        $netAmount = $request->amount - $charges;

        // ==========================================
        // TASK EARNING WITHDRAWAL LOGIC
        // ==========================================
        if ($request->withdraw_method == 'task-earning') {

            // Calculate available task earning balance (same as original logic)
            $totalTaskEarning = TaskView::where('user_id', Auth::id())
                ->where('status', 'approved')
                ->sum('amount');

            $reffEarning = ReffEarning::where('user_id', Auth::id())->sum('amount');

            $reffBonus = Reward::where('user_id', Auth::id())
                ->where('remarks', 'referral_reward')
                ->sum('amount');

            $withdrawnTaskEarning = Withdraw::where('user_id', Auth::id())
                ->where('withdraw_method', 'task-earning')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges'));

            $availableTaskEarning = ($totalTaskEarning + $reffEarning + $reffBonus) - $withdrawnTaskEarning;

            if ($request->amount > $availableTaskEarning) {
                return redirect()->back()->with('error', 'Insufficient task earning balance. Available: $' . number_format($availableTaskEarning, 2));
            }

            // Task withdrawals require task plan
            if ($user->plan == 0) {
                return redirect()->back()->with('error', 'Please upgrade your plan.');
            }

            $todayTasks = TaskView::where('user_id', Auth::id())
                ->whereDate('created_at', Carbon::today())
                ->count();

            if ($todayTasks < $user->userPlan->watch_videos) {
                return redirect()->back()->with('error', 'Please complete your daily tasks first.');
            }

            if ($request->amount < 5) {
                return redirect()->back()->with('error', 'Minimum withdrawal limit is $5.');
            }

            $totalWithdrawn = Withdraw::where('user_id', Auth::id())
                ->whereNotIn('withdraw_method', ['eid-reward', 'cow-share', 'full-camel', 'camel-share'])
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges')); // gross sum

            $cardsPurchased = PurchaseCard::where('user_id', Auth::id())->sum('amount');
            $earningLimit = ($cardsPurchased * 3) + 5;

            if (($totalWithdrawn + $request->amount) > $earningLimit) {
                return redirect()->back()->with(
                    'error',
                    'Your earning limit is complete. Please upgrade your plan.'
                );
            }

            // Validate and get account details
            $checkAccount = Account::find($request->account_type);
            if (!$checkAccount || $checkAccount->user_id != Auth::id()) {
                return redirect()->back()->with('error', 'Invalid payment account selected.');
            }

            // Create withdrawal record
            $withdrawal = new Withdraw();
            $withdrawal->user_id = Auth::id();
            $withdrawal->username = Auth::user()->username;
            $withdrawal->withdraw_method = 'task-earning';
            $withdrawal->amount = $netAmount;
            $withdrawal->charges = $charges;
            $withdrawal->currency = 'USD';
            $withdrawal->account_id = $checkAccount->id;
            $withdrawal->account_type = $checkAccount->account_type;
            $withdrawal->account_number = $checkAccount->account_number;
            $withdrawal->trx = getTrx();
            $withdrawal->save();

            // Save user balance changes
            $user->save();

            return redirect()->route('user.withdrawals')->with('message', 'Task earning withdrawal request successfully submitted!');
        }

        // ==========================================
        // INVESTMENT / OTHER WITHDRAWALS
        // ==========================================
        else {

            // "koi bhi plan nahi" => withdraw nahi
            $hasAnyPlan = ($user->plan != 0) || ($user->invest_plan != 0);
            if (!$hasAnyPlan) {
                return redirect()->back()->with('error', 'Please upgrade your plan to make a withdrawal.');
            }

            // ==========================================================
            // MIN WITHDRAWAL LIMIT (non-task withdrawals)
            // ==========================================================
            // Rule:
            // - If ONLY approved plan is `invest_plan = 6` (Fast Track) => minimum $5
            // - Otherwise (no approved Fast Track OR Fast Track + any other approved plan) => minimum $20
            $approvedInvestPlanIds = Investment::where('user_id', Auth::id())
                ->where('status', 'approved')
                ->distinct()
                ->pluck('invest_plan')
                ->filter()
                ->values();

            $isFastTrackOnly = $approvedInvestPlanIds->count() === 1 && (int) $approvedInvestPlanIds->first() === 6;
            $minWithdrawal = $isFastTrackOnly ? 5 : 20;

            if ($request->amount < $minWithdrawal) {
                return redirect()->back()->with('error', 'Minimum withdrawal limit is $' . $minWithdrawal . '.');
            }

            // Dashboard-style 2x/3x cap: block further earning withdrawals and expire plans when reached.
            // Level / spread / rank require an active approved investment; profit-balance & cashback keep gift-only paths.
            $earningMethodsCapGate = ['profit-balance', 'level-income', 'spread-income', 'rank-reward', 'cashback'];
            if (in_array($request->withdraw_method, $earningMethodsCapGate, true)) {
                $capSnap = UserEarningCapService::dashboardCapSnapshot(Auth::id());
                if (
                    in_array($request->withdraw_method, ['level-income', 'spread-income', 'rank-reward'], true)
                    && $capSnap['totalInvested'] <= 0
                ) {
                    return redirect()->back()->with(
                        'error',
                        'No active investment plan. Add a new approved investment before withdrawing from this balance.'
                    );
                }
                if ($capSnap['atOrOverCap']) {
                    UserEarningCapService::expireApprovedInvestmentsIfOverCap(Auth::id());
                    return redirect()->back()->with(
                        'error',
                        'Your earning limit (' . $capSnap['multiplier'] . 'x of your active investment) is complete. Your investment plan has been expired. Add a new investment to increase your cap before withdrawing again.'
                    );
                }
            }

            // ==========================================
            // FIX: Cycle-based 3x / 2x / 1x caps
            // ==========================================
            $investmentStatuses = ['approved', 'expire'];

            // Latest investment => current cycle start
            $latestInvestment = Investment::where('user_id', Auth::id())
                ->whereIn('status', $investmentStatuses)
                ->orderByDesc('created_at')
                ->first();

            $cycleStart = $latestInvestment ? $latestInvestment->created_at : null;

            // total investment in current cycle (>= cycleStart)
            $investmentQuery = Investment::where('user_id', Auth::id())
                ->whereIn('status', $investmentStatuses);

            if ($cycleStart) {
                $investmentQuery->where('created_at', '>=', $cycleStart);
            }

            $totalInvestment = $investmentQuery->sum('amount');

            $capTotal = $totalInvestment * 3; // 3x

            // Withdraw sums in current cycle (>= cycleStart)
            // For caps we must compare gross values:
            // - request->amount is gross (before charges)
            // - Withdraw.amount is net (after charges)
            // So use SUM(amount + charges).
            $overallWithdrawn = UserEarningCapService::sumEarningWithdrawsGrossUsd(Auth::id(), $cycleStart);

            // 1x cap base amounts (lifetime)
            $totalRealInvestment1x = Investment::where('user_id', Auth::id())
                ->where('status', 'approved')
                ->where('invest_type', 'real')
                ->sum('amount');

            $totalGiftInvestment1x = Investment::where('user_id', Auth::id())
                ->where('status', 'approved')
                ->where('invest_type', 'gift')
                ->sum('amount');

            // If user has both real + gift, other earnings 1x is on total (real+gift).
            // Otherwise keep real-only 1x behavior.
            $otherEarningCap1x = ($totalRealInvestment1x > 0 && $totalGiftInvestment1x > 0)
                ? ($totalRealInvestment1x + $totalGiftInvestment1x)
                : $totalRealInvestment1x;

            $otherWithdrawn1xRealCap = UserEarningCapService::sumWithdrawsGrossUsdForMethods(
                Auth::id(),
                ['level-income', 'spread-income', 'rank-reward', 'cashback', 'eid-reward'],
                null
            );

            // Gift ROI cap logic
            // - Gift-only (daily ROI enabled): gift 1x
            // - Gift + real: gift 1x + real 2x
            $giftRoiAmount = (float) Investment::where('user_id', Auth::id())
                ->whereIn('status', $investmentStatuses)
                ->where('invest_type', 'gift')
                ->where('gift_profit_enabled', true)
                ->when($cycleStart, fn($q) => $q->where('created_at', '>=', $cycleStart))
                ->sum('amount');

            $totalGiftInvestmentAmount = (float) Investment::where('user_id', Auth::id())
                ->whereIn('status', $investmentStatuses)
                ->where('invest_type', 'gift')
                ->when($cycleStart, fn($q) => $q->where('created_at', '>=', $cycleStart))
                ->sum('amount');

            $realInvestmentAmount = (float) Investment::where('user_id', Auth::id())
                ->whereIn('status', $investmentStatuses)
                ->where('invest_type', 'real')
                ->when($cycleStart, fn($q) => $q->where('created_at', '>=', $cycleStart))
                ->sum('amount');

            $hasRealInvestment = $realInvestmentAmount > 0;
            $hasGiftInvestment = $totalGiftInvestmentAmount > 0;
            $hasGiftRoiEnabled = $giftRoiAmount > 0;
            $hasGiftWithdrawEnabled = Investment::where('user_id', Auth::id())
                ->whereIn('status', $investmentStatuses)
                ->where('invest_type', 'gift')
                ->where('gift_withdraw_enabled', true)
                ->exists();
            // Profit-balance cap:
            // - Real-only: cap should be based on total real investments (NOT just current cycle),
            //   otherwise a user having real investments can still get "cap complete"
            //   when their latest cycle real-investment portion is small.
            $profitBalanceCapRealOnly = $totalRealInvestment1x * 2;

            // Profit-balance cap (cycle based):
            // - Withdraw->amount stored as net (after charges)
            // - But request->amount is gross (before charges)
            // So we must compare using gross values: (amount + charges)
            // Withdraw->amount is net; compare using gross values: amount + charges.
            // For real-only, use lifetime withdrawn amount so the cap matches the lifetime cap base.
            $profitWithdrawnGrossInCycle = (float) Withdraw::where('user_id', Auth::id())
                ->where('withdraw_method', 'profit-balance')
                ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                ->sum(\DB::raw('amount + charges'));

            $allEarningWithdrawn = UserEarningCapService::sumEarningWithdrawsGrossUsd(Auth::id(), $cycleStart);

            if ($request->withdraw_method === 'profit-balance') {
                // Gift-only with ROI enabled: 1x gift against all earnings sum.
                if (!$hasRealInvestment && $hasGiftInvestment && $hasGiftRoiEnabled) {
                    if (($allEarningWithdrawn + $request->amount) > $giftRoiAmount) {
                        return redirect()->back()->with(
                            'error',
                            'Your gift 1x earning cap is complete. Allowed: $' . number_format($giftRoiAmount, 2)
                        );
                    }
                }
            }

            // If you strictly require investment for these methods:
            if ($totalInvestment <= 0 && in_array($request->withdraw_method, ['profit-balance', 'level-income', 'spread-income'])) {

                $hasAnyBalance =
                    (float) $user->level_income > 0 ||
                    (float) Profit::where('user_id', Auth::id())->sum('profit') > 0 ||
                    (float) SpreadIncome::where('user_id', Auth::id())->sum('amount') > 0;

                if (!$hasAnyBalance) {
                    return redirect()->back()->with('error', 'Please upgrade your investment plan.');
                }
            }

            // ==========================================
            // PROFIT BALANCE WITHDRAWAL (caps apply)
            // ==========================================
            if ($request->withdraw_method == 'profit-balance') {
                if ($totalInvestment > 0 && ($overallWithdrawn + $request->amount) > $capTotal) {
                    return redirect()->back()->with('error', 'Your total earning limit (3x) is complete.');
                }

                // Gift-only users can withdraw profit-balance only when:
                // 1) Daily ROI is enabled (gift_profit_enabled)
                // 2) Gift Withdraw is enabled
                if (!$hasGiftRoiEnabled && !$hasRealInvestment) {
                    return redirect()->back()->with('error', 'No eligible investment found for profit withdrawal.');
                }

                if (!$hasRealInvestment && $hasGiftInvestment && !$hasGiftWithdrawEnabled) {
                    return redirect()->back()->with('error', 'Gift profit withdrawal is disabled by admin.');
                }

                if (!$hasRealInvestment && $hasGiftInvestment && !$hasGiftRoiEnabled) {
                    return redirect()->back()->with('error', 'Gift profit withdrawal is allowed only for daily ROI enabled accounts.');
                }

                // Calculate total profit balance (real + gift ROI profits if available)
                $totalProfit = Profit::where('user_id', Auth::id())->sum('profit');

                $withdrawnProfit = Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'profit-balance')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));

                $availableProfit = $totalProfit - $withdrawnProfit;

                if ($request->amount > $availableProfit) {
                    return redirect()->back()->with('error', 'Your investment is not real. You cannot withdraw profit.');
                }

                $charges = $request->amount * (5 / 100);
                $netAmount = $request->amount - $charges;

                // Validate and get account details
                $checkAccount = Account::find($request->account_type);
                if (!$checkAccount || $checkAccount->user_id != Auth::id()) {
                    return redirect()->back()->with('error', 'Invalid payment account selected.');
                }

                // Deduct from user's profit
                $user->balance -= $request->amount;

                // Save withdrawal
                $withdrawal = new Withdraw();
                $withdrawal->user_id = Auth::id();
                $withdrawal->withdraw_method = 'profit-balance';
                $withdrawal->amount = $netAmount;
                $withdrawal->charges = $charges;
                $withdrawal->currency = 'USD';
                $withdrawal->account_id = $checkAccount->id;
                $withdrawal->account_type = $checkAccount->account_type;
                $withdrawal->account_number = $checkAccount->account_number;
                $withdrawal->trx = getTrx();
                $withdrawal->save();

                // Save user changes
                $user->save();

                return redirect()->route('user.withdrawals')->with('message', 'Profit balance withdrawal request successfully submitted!');
            }

            // ==========================================
            // LEVEL INCOME WITHDRAWAL (caps apply)
            // ==========================================
            if ($request->withdraw_method == 'level-income') {
                // Calculate total level income from LevelBonus table
                $totalLevelIncome = LevelBonus::where('user_id', Auth::id())->sum('amount');

                // Calculate total withdrawn level income
                $withdrawnLevelIncome = Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'level-income')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));

                // Calculate available level income
                $availableLevelIncome = $totalLevelIncome - $withdrawnLevelIncome;

                // Check if user has sufficient level income
                if ($request->amount > $availableLevelIncome) {
                    return redirect()->back()->with(
                        'error',
                        'Insufficient level income balance. Available: $' . number_format($availableLevelIncome, 2)
                    );
                }

                // New unlock system: level-income withdrawal hard cap = 1x total invested bucket
                $unlockStart = Carbon::parse(InvestPlanQualificationService::NEW_UNLOCK_SYSTEM_START_DATE)->startOfDay();
                $hasNewUnlockPlan = Investment::where('user_id', Auth::id())
                    ->whereIn('status', ['approved', 'expire'])
                    ->where('created_at', '>=', $unlockStart)
                    ->exists();

                if ($hasNewUnlockPlan) {
                    $levelIncomeWithdrawCap = Investment::where('user_id', Auth::id())
                        ->whereIn('status', ['approved', 'expire'])
                        ->sum('amount');

                    if ($levelIncomeWithdrawCap > 0 && ($withdrawnLevelIncome + $request->amount) > $levelIncomeWithdrawCap) {
                        return redirect()->back()->with(
                            'error',
                            'Level income withdrawal cap reached. Maximum allowed: $' . number_format($levelIncomeWithdrawCap, 2)
                        );
                    }
                }

                if ($totalInvestment > 0 && ($overallWithdrawn + $request->amount) > $capTotal) {
                    return redirect()->back()->with('error', 'Your total earning limit (3x) is complete.');
                }

                $charges = $request->amount * (5 / 100);
                $netAmount = $request->amount - $charges;

                // Validate and get account details
                $checkAccount = Account::find($request->account_type);
                if (!$checkAccount || $checkAccount->user_id != Auth::id()) {
                    return redirect()->back()->with('error', 'Invalid payment account selected.');
                }

                // Save withdrawal record (NO deduction from user->level_income)
                $withdrawal = new Withdraw();
                $withdrawal->user_id = Auth::id();
                $withdrawal->username = Auth::user()->username;
                $withdrawal->withdraw_method = 'level-income';
                $withdrawal->amount = $netAmount;
                $withdrawal->charges = $charges;
                $withdrawal->currency = 'USD';
                $withdrawal->account_id = $checkAccount->id;
                $withdrawal->account_type = $checkAccount->account_type;
                $withdrawal->account_number = $checkAccount->account_number;
                $withdrawal->trx = getTrx();
                $withdrawal->save();

                return redirect()->route('user.withdrawals')->with('message', 'Level income withdrawal request successfully submitted!');
            }
            if ($request->withdraw_method == 'spread-income') {
                // Calculate total spread income from SpreadIncome table
                $totalSpread = SpreadIncome::where('user_id', Auth::id())->sum('amount');

                // Calculate total withdrawn spread income
                $withdrawnSpread = Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'spread-income')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));

                // Calculate available spread income
                $availableSpread = $totalSpread - $withdrawnSpread;

                // Check if user has sufficient spread income
                if ($request->amount > $availableSpread) {
                    return redirect()->back()->with(
                        'error',
                        'Insufficient spread income balance. Available: $' . number_format($availableSpread, 2)
                    );
                }

                // Check investment caps if applicable
                if ($totalInvestment > 0) {
                    if (($overallWithdrawn + $request->amount) > $capTotal) {
                        return redirect()->back()->with('error', 'Your total earning limit (3x) is complete.');
                    }
                }

                $charges = $request->amount * (5 / 100);
                $netAmount = $request->amount - $charges;

                // Validate and get account details
                $checkAccount = Account::find($request->account_type);
                if (!$checkAccount || $checkAccount->user_id != Auth::id()) {
                    return redirect()->back()->with('error', 'Invalid payment account selected.');
                }

                // Save withdrawal record
                $withdrawal = new Withdraw();
                $withdrawal->user_id = Auth::id();
                $withdrawal->username = Auth::user()->username;
                $withdrawal->withdraw_method = 'spread-income';
                $withdrawal->amount = $netAmount;
                $withdrawal->charges = $charges;
                $withdrawal->currency = 'USD';
                $withdrawal->account_id = $checkAccount->id;
                $withdrawal->account_type = $checkAccount->account_type;
                $withdrawal->account_number = $checkAccount->account_number;
                $withdrawal->trx = getTrx();
                $withdrawal->save();

                return redirect()->route('user.withdrawals')->with('message', 'Spread income withdrawal request successfully submitted!');
            }

            // ==========================================
            // RANK REWARD WITHDRAWAL
            // (based on RankAchievement -> instant_reward_amount)
            // ==========================================
            if ($request->withdraw_method == 'rank-reward') {
                if ($totalInvestment > 0 && ($overallWithdrawn + $request->amount) > $capTotal) {
                    return redirect()->back()->with('error', 'Your total earning limit (3x) is complete.');
                }

                // Total rank rewards earned
                $totalRankRewards = RankAchievement::where('user_id', Auth::id())
                    ->sum('instant_reward_amount');

                // Total withdrawn rank rewards (gross)
                $withdrawnRankRewards = Withdraw::where('user_id', Auth::id())
                    ->where('withdraw_method', 'rank-reward')
                    ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
                    ->sum(\DB::raw('amount + charges'));

                $availableRankRewards = $totalRankRewards - $withdrawnRankRewards;

                if ($request->amount > $availableRankRewards) {
                    return redirect()->back()->with(
                        'error',
                        'Insufficient rank reward balance. Available: $' . number_format($availableRankRewards, 2)
                    );
                }

                $charges = $request->amount * (5 / 100);
                $netAmount = $request->amount - $charges;

                // Validate and get account details
                $checkAccount = Account::find($request->account_type);
                if (!$checkAccount || $checkAccount->user_id != Auth::id()) {
                    return redirect()->back()->with('error', 'Invalid payment account selected.');
                }

                // Save withdrawal record
                $withdrawal = new Withdraw();
                $withdrawal->user_id = Auth::id();
                $withdrawal->username = Auth::user()->username;
                $withdrawal->withdraw_method = 'rank-reward';
                $withdrawal->amount = $netAmount;
                $withdrawal->charges = $charges;
                $withdrawal->currency = 'USD';
                $withdrawal->account_id = $checkAccount->id;
                $withdrawal->account_type = $checkAccount->account_type;
                $withdrawal->account_number = $checkAccount->account_number;
                $withdrawal->trx = getTrx();
                $withdrawal->save();

                return redirect()->route('user.withdrawals')->with('message', 'Rank reward withdrawal request successfully submitted!');
            }
        }
    }
    private function totalActiveInvestmentLimit(User $user): float
    {
        // Get total active investment
        $activeInvestment = Investment::where('user_id', $user->id)
            ->where('status', 'approved')  // Only count approved plans
            ->sum('amount');

        return $activeInvestment;
    }
}
