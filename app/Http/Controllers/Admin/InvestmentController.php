<?php

namespace App\Http\Controllers\Admin;

use DB;
use Carbon\Carbon;
use App\Models\Plan;
use App\Models\Task;
use App\Models\User;
use App\Models\Profit;
use App\Models\Account;
use App\Models\Deposit;
use App\Models\TaskView;
use App\Models\Withdraw;
use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\LevelBonus;
use App\Models\ProfitResumePlanWhitelist;
use App\Models\ProfitResumeWhitelist;
use App\Models\SpreadIncome;
use App\Models\DebitWallet;
use App\Models\TransactionLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\AdminInvestmentSideEffectsService;
use App\Services\DiamondPlusQualificationService;
use App\Services\EidQurbanPromoService;
use App\Services\InvestPlanQualificationService;
use App\Services\DailyProfitService;
use App\Services\ProfitEligibilityService;

class InvestmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_investment']);
    }
    public function pendingInvestments()
    {
        $investPlans = InvestPlan::get();
        $investments = Investment::where('status', 'pending')->orderBy('id', 'asc')->get();
        $adminSelectablePromos = app(EidQurbanPromoService::class)->selectablePromosForAdmin();

        return view('admin.investment.pending', get_defined_vars());
    }

    public function approvedInvestments()
    {
        $deposits = Investment::where('status', 'approved')->orderBy('id', 'DESC')->get();
        $profitResumeWhitelist = ProfitResumeWhitelist::with(['user', 'addedByAdmin'])
            ->orderByDesc('id')
            ->get();
        $investPlans = InvestPlan::orderByRaw('CAST(amount AS UNSIGNED) ASC')->get();
        $profitResumePlanWhitelist = ProfitResumePlanWhitelist::with(['investPlan', 'addedByAdmin'])
            ->orderByDesc('id')
            ->get();
        $whitelistedPlanIds = $profitResumePlanWhitelist->pluck('invest_plan_id')->map(fn ($id) => (int) $id)->all();

        return view('admin.investment.approved', get_defined_vars());
    }

    public function rejectedInvestments()
    {
        $deposits = Investment::where('status', 'cancel')->orderBy('id', 'DESC')->get();
        return view('admin.investment.rejected', get_defined_vars());
    }

    public function investApprove($id)
    {
        Log::info('INVEST APPROVE START', ['investment_id' => $id]);

        $investment = Investment::find($id);

        if (!$investment) {
            Log::error('Investment not found', ['id' => $id]);
            return redirect()->back()->with('error', 'Investment not found');
        }

        if ($investment->status === 'approved') {
            Log::warning('Investment already approved', ['id' => $id]);
            return redirect()->back()->with('error', 'This Investment Already Approved');
        }

        $user = User::find($investment->user_id);
        if (!$user) {
            Log::error('User not found', ['user_id' => $investment->user_id]);
            return redirect()->back()->with('error', 'User not found');
        }

        /* ===============================
     | APPROVE INVESTMENT
     =============================== */
        $investment->status      = 'approved';
        $investment->action_by  = Auth::user()->username;
        $investment->action_date = Carbon::now();
        $diamondPlusPlanId = app(DiamondPlusQualificationService::class)->diamondPlusPlanId();
        if (
            (int) $investment->invest_plan === $diamondPlusPlanId
            && strtolower(trim((string) ($investment->detail ?? ''))) !== 'diamond_plus'
        ) {
            $investment->detail = 'diamond_plus';
        }
        $investment->save();

        Log::info('Investment approved', [
            'investment_id' => $investment->id,
            'user_id'       => $user->id,
            'plan'          => $investment->invest_plan
        ]);

        /* ===============================
     | NORMALIZE AMOUNT
     =============================== */
        $amount = ($investment->currency === 'PKR')
            ? round($investment->amount / 270, 2)
            : round($investment->amount, 2);

        /* ===============================
     | UPDATE USER
     =============================== */
        $user->total_investment += $amount;
        $user->invest_plan = $investment->invest_plan;
        $user->save();

        app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);

        // Track investment for rank progression
        app(\App\Services\RankService::class)->trackInvestment($investment);


        /* ===============================
     | LEVEL BONUS LOGIC
     =============================== */
        if (!$user->referral_id) {
            Log::info('No referral, skipping level bonus', ['user_id' => $user->id]);
            return redirect()->back()->with('message', 'Investment Approved Successfully');
        }

        $currentUser = $user;
        $level = 1;

        while ($currentUser->referral_id) {

            $upline = User::find($currentUser->referral_id);
            if (!$upline) {
                break;
            }

            // Cashback Upline Reward: 22 Apr 2026 7:00 PM – 30 Apr 2026, level 1 parent gets 5%
            // Eligible only for real downline investment in 1L–5L PKR range (inclusive),
            // and only if parent has at least one approved investment (real/gift/dummy any).
            if ($level == 1 && $upline->status === 'active') {
                // Use purchase timestamp for cashback eligibility, not approval timestamp.
                $investDate = $investment->created_at ? Carbon::parse($investment->created_at) : Carbon::parse($investment->action_date);
                $rewardStart = Carbon::create(2026, 4, 22, 19, 0, 0);
                $rewardEnd = Carbon::create(2026, 4, 30)->endOfDay();
                $downlineInvestType = strtolower(trim((string) ($investment->invest_type ?? 'real')));
                $defaultPkrRate = 270;
                $rateRaw = $investment->rate !== null ? (float) $investment->rate : $defaultPkrRate;
                $effectiveRate = ($rateRaw > 1) ? $rateRaw : $defaultPkrRate;
                $pkrAmountRounded = round(((float) $amount) * $effectiveRate, 0);
                $inCashbackRange = $pkrAmountRounded >= 100000 && $pkrAmountRounded <= 500000;
                $parentHasApprovedInvestment = Investment::where('user_id', $upline->id)
                    ->where('status', 'approved')
                    ->exists();

                Log::info('UPLINE CASHBACK ELIGIBILITY CHECK (investApprove)', [
                    'investment_id' => $investment->id,
                    'downline_user_id' => $user->id,
                    'parent_user_id' => $upline->id,
                    'invest_date' => $investDate->toDateTimeString(),
                    'reward_start' => $rewardStart->toDateTimeString(),
                    'reward_end' => $rewardEnd->toDateTimeString(),
                    'in_reward_window' => $investDate->between($rewardStart, $rewardEnd),
                    'downline_invest_type' => $downlineInvestType,
                    'is_real' => $downlineInvestType === 'real',
                    'amount_usd' => (float) $amount,
                    'effective_rate' => $effectiveRate,
                    'amount_pkr_rounded' => $pkrAmountRounded,
                    'in_cashback_range' => $inCashbackRange,
                    'parent_status' => $upline->status,
                    'parent_has_approved_investment' => $parentHasApprovedInvestment,
                ]);

                if (
                    $investDate->between($rewardStart, $rewardEnd) &&
                    $downlineInvestType === 'real' &&
                    $inCashbackRange &&
                    $parentHasApprovedInvestment
                ) {
                    $uplineReward = round(((float) $amount) * 0.05, 2);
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
                        $upline->level_income  += $uplineReward;
                        $upline->save();
                        Log::info('Cashback Upline Reward credited', ['investment_id' => $investment->id, 'parent_id' => $upline->id, 'reward' => $uplineReward]);
                    }
                }
            }

            // Skip this upline if inactive (no bonus), but continue chain above
            if ($upline->status !== 'active') {
                $currentUser = $upline;
                $level++;
                continue;
            }

            $planQual = app(InvestPlanQualificationService::class);
            $uplineInvestment = $planQual->qualificationReferenceInvestment((int) $upline->id);

            // Skip this upline if no plan/investment, but continue chain above
            if (!$uplineInvestment) {
                Log::warning('Upline has no approved investment, skipping', ['upline_id' => $upline->id]);
                $currentUser = $upline;
                $level++;
                continue;
            }

            $effectiveUplinePlanId = (int) $uplineInvestment->invest_plan;

            // 🔒 Decide OLD vs NEW system (BASED ON UPLINE PLAN DATE)
            $isUplineNewPlan = Carbon::parse($uplineInvestment->action_date)
                ->gte(Carbon::create(2025, 12, 1)->startOfDay());

            /* ===============================
         | MAX LEVEL BY *LATEST APPROVED* PLAN
         =============================== */
            $maxLevel = $isUplineNewPlan
                ? $planQual->maxLevelIncomeDepthForPlan($effectiveUplinePlanId)
                : 3;

            if ($level > $maxLevel) {
                $currentUser = $upline;
                $level++;
                continue;
            }

            /* ===============================
         | LEVEL PERCENTAGE
         =============================== */
            if ($isUplineNewPlan) {

                // ✅ NEW SYSTEM (After 1 Dec 2025)
                $newPercentages = [
                    1  => 6,
                    2  => 5,
                    3  => 4,
                    4  => 3,
                    5  => 2,
                    6  => 2,
                    7  => 1,
                    8  => 1,
                    9  => 0.5,
                    10 => 0.5,
                ];

                $percentage = $newPercentages[$level] ?? 0;
            } else {

                // ✅ OLD SYSTEM (DB based)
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

            Log::info('Level calculation', [
                'upline_id'      => $upline->id,
                'level'          => $level,
                'percentage'     => $percentage,
                'system'         => $isUplineNewPlan ? 'NEW' : 'OLD',
                'upline_plan_at' => $uplineInvestment->action_date
            ]);

            if ($percentage > 0) {
                if (!$planQual->isLevelUnlockedForPlan($upline->id, $effectiveUplinePlanId, $level)) {
                    Log::info('INVEST APPROVE - Tier direct-sale target not met, skipping level bonus', [
                        'upline_id' => $upline->id,
                        'plan_id' => $effectiveUplinePlanId,
                        'level' => $level,
                    ]);
                    $currentUser = $upline;
                    $level++;
                    continue;
                }

                $bonusAmount = round($amount * ($percentage / 100), 2);

                LevelBonus::create([
                    'user_id'    => $upline->id,
                    'from'       => $user->id,
                    'level'      => $level,
                    'invest_id'  => $investment->id,
                    'percentage' => $percentage,
                    'amount'     => $bonusAmount,
                ]);

                $upline->total_earning += $bonusAmount;
                $upline->level_income  += $bonusAmount;
                $upline->save();

                Log::info('Level bonus created', [
                    'upline_id' => $upline->id,
                    'amount'   => $bonusAmount
                ]);
            }

            $currentUser = $upline;
            $level++;
        }

        Log::info('INVEST APPROVE END', ['investment_id' => $investment->id]);

        return redirect()->back()->with('message', 'Investment Approved Successfully');
    }



    public function investReject(Request $request)
    {

        $investment = Investment::find($request->id);
        if ($investment->status == 'cancel') {
            return redirect()->back()->with('error', 'This Investment Already Rejected');
        }
        $user = User::find($investment->user_id);
        $investment->status = 'cancel';
        $investment->admin_feedback = $request->admin_feedback;
        $investment->action_by = Auth::user()->username;;
        $investment->action_date = Carbon::now();
        $investment->update();

        app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);
        return redirect()->back()->with('message', 'This Investment Rejected Successfully!');
    }

    public function investUpdate(Request $request, $id)
    {
        $investment = Investment::find($id);
        $investment->amount = $request->amount;
        $investment->trans_id = $request->trans_id;
        $investment->payment_method = $request->payment_method;
        $investment->created_at = $request->created_at;
        $investment->updated_at = $request->updated_at;
        $investment->action_by = Auth::user()->username;;
        $investment->action_date = Carbon::now();
        $investment->update();
        return redirect()->back()->with('message', 'This Investment Updated Successfully!');
    }

    public function getPlanAmount(Request $request)
    {
        $planId = $request->input('plan_id');
        $plan = InvestPlan::find($planId);
        return response()->json(['amount' => $plan->amount]);
    }

    public function userPromoLock(Request $request)
    {
        $username = trim((string) $request->input('username', ''));
        Log::info('PROMO LOCK CHECK START', ['username_input' => $username]);

        if ($username === '') {
            Log::info('PROMO LOCK CHECK EARLY RETURN - EMPTY USERNAME');
            return response()->json([
                'found'       => false,
                'locked'      => false,
                'promo_code'  => null,
                'promo_title' => null,
                'won'         => false,
            ]);
        }

        $user = User::whereRaw('LOWER(username) = ?', [strtolower($username)])->first();
        if (! $user) {
            Log::warning('PROMO LOCK CHECK USER NOT FOUND', ['username_input' => $username]);
            return response()->json([
                'found'       => false,
                'locked'      => false,
                'promo_code'  => null,
                'promo_title' => null,
                'won'         => false,
            ]);
        }

        // Use the service which respects WIN condition:
        // - locked = true  → promo selected but not yet won (admin cannot change)
        // - locked = false → no promo OR promo already won (admin can freely choose new one)
        $eidPromoService = app(EidQurbanPromoService::class);
        $status = $eidPromoService->activePromoStatusForUser($user);

        Log::info('PROMO LOCK CHECK RESULT', [
            'username_input' => $username,
            'user_id'        => $user->id,
            'locked'         => $status['locked'],
            'promo_code'     => $status['promo_code'],
            'won'            => $status['won'],
        ]);

        return response()->json([
            'found'       => true,
            'locked'      => $status['locked'],
            'promo_code'  => $status['promo_code'],
            'promo_title' => $status['promo_title'],
            'won'         => $status['won'],
            'new_round'   => $status['new_round'] ?? false,
        ]);
    }
    private function getMaxLevelByPlan(int $planId): int
    {
        return match ($planId) {
            1 => 3,   // Bronze – level 3 tak
            2 => 5,   // Silver
            3 => 6,   // Gold
            4 => 7,   // Platinum
            5 => 10,  // Diamond
            default => 3,
        };
    }

    private function getLevelBonusPercentage($plan, int $level): float
    {
        return match ($level) {
            1 => (float) $plan->lvl1_bonus,
            2 => (float) $plan->lvl2_bonus,
            3 => (float) $plan->lvl3_bonus,
            default => (float) $plan->lvl3_bonus, // fallback for lvl 4+
        };
    }

    private function isNewInvestment($investment): bool
    {
        if (!$investment->action_date) {
            return false;
        }

        return \Carbon\Carbon::parse($investment->action_date)
            ->greaterThanOrEqualTo(\Carbon\Carbon::create(2025, 12, 1)->startOfDay());
    }


    public function addInvestment(Request $request)
    {
        $eidPromoService = app(EidQurbanPromoService::class);
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'amount' => 'required|numeric|min:1|max:100000000',
            'plan_id' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'max:255'],
            'trans_id' => ['required', 'string', 'max:255'],
            'offer_type' => ['nullable', 'string', 'in:cashback,iphone_promo'],
            'promo_code' => ['nullable', 'string', 'max:64'],
            'created_at' => ['required', 'date'],
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
        ]);
        $user = User::where('username', $request->username)->first();
        if (!$user) {
            Log::warning('ADMIN ADD INVESTMENT - USER NOT FOUND', ['username' => $request->username]);
            return redirect()->back()->with('error', 'This username cannot find!');
        }
        if ($user->status == 'blocked') {
            Log::warning('ADMIN ADD INVESTMENT - USER BLOCKED', ['user_id' => $user->id, 'username' => $user->username]);
            return redirect()->back()->with('error', 'Your account is blocked!');
        }

        // Validate Diamond Plus plan minimum amount (PKR 100,000 or USD 370.37).
        $diamondPlusPlanId = app(DiamondPlusQualificationService::class)->diamondPlusPlanId();
        if ((int) $request->plan_id === $diamondPlusPlanId) {
            $minPkr = 100000;
            $minUsd = 370.37;
            if ($request->currency === 'PKR') {
                if ((float) $request->amount < $minPkr) {
                    return redirect()->back()->with('error', 'Diamond Plus plan requires a minimum investment of 100,000 PKR.');
                }
            } else {
                if ((float) $request->amount < $minUsd) {
                    return redirect()->back()->with('error', 'Diamond Plus plan requires a minimum investment of $370.37 USD (100,000 PKR).');
                }
            }
        }

        Log::info('ADMIN ADD INVESTMENT START', [
            'username'       => $user->username,
            'user_id'        => $user->id,
            'plan_id'        => $request->plan_id,
            'amount'         => $request->amount,
            'payment_method' => $request->payment_method,
            'trans_id'       => $request->trans_id,
            'type'           => $request->type ?? null,
        ]);
        // -----------------------------
        // Create investment
        // -----------------------------
        $investment = new Investment();
        $investment->user_id = $user->id;
        $investment->payment_method = $request->payment_method;
        $investment->trx = getTrx();
        $investment->invest_plan = $request->plan_id;
        $investType = strtolower(trim((string) $request->input('type', 'real')));
        if (!in_array($investType, ['real', 'gift', 'dummy'], true)) {
            $investType = 'real';
        }
        $investment->invest_type = $investType;
        $investment->status = 'approved';
        $investment->currency = 'USD';
        if ($request->currency == "PKR") {
            $investment->rate = 270;
            $amount = round($request->amount / 270, 2);
        } else {
            $investment->rate = 1;
            $amount = round($request->amount, 2);
        }
        $investment->amount = $amount;
        $promoCode = $request->input('promo_code');
        if (! $eidPromoService->isValidPromoCode($promoCode)) {
            $promoCode = null;
        }

        // WIN-aware promo lock: if user has an unfinished promo, they stay locked to it.
        // If they have WON their promo, admin is free to select a new one.
        $promoStatus = $eidPromoService->activePromoStatusForUser($user);
        Log::info('ADMIN ADD INVESTMENT PROMO LOCK EVAL', [
            'user_id'        => $user->id,
            'username'       => $user->username,
            'incoming_promo' => $promoCode,
            'locked'         => $promoStatus['locked'],
            'locked_to'      => $promoStatus['promo_code'],
            'won'            => $promoStatus['won'],
        ]);
        if ($promoStatus['locked']) {
            $lockedPromoCode = $promoStatus['promo_code'];
            if ($promoCode !== null && $promoCode !== $lockedPromoCode) {
                Log::warning('ADMIN ADD INVESTMENT PROMO LOCK VIOLATION', [
                    'user_id'        => $user->id,
                    'username'       => $user->username,
                    'incoming_promo' => $promoCode,
                    'locked_promo'   => $lockedPromoCode,
                ]);
                return redirect()->back()->with('error', 'This user is locked to "' . $promoStatus['promo_title'] . '" promo (not yet won). You cannot select a different promo.');
            }
            // Force-keep the locked promo even if admin sent no code
            $promoCode = $lockedPromoCode;
        } elseif ($promoCode !== null && ! $eidPromoService->isAdminSelectablePromoCode($promoCode)) {
            return redirect()->back()->with('error', 'The selected promo is not available (inactive or outside its start/end dates).');
        }
        // If promoStatus is NOT locked (no promo yet, or all promos won), use whatever admin submitted
        $investment->promo_code = $promoCode;

        // Offer selection:
        // - Cashback: detail null (5% cashback if real investment and 1L-5L/date eligible)
        // - iPhone Promo: detail iphone_promo
        $offerType = $request->input('offer_type');
        if (! in_array($offerType, ['cashback', 'iphone_promo'], true)) {
            $offerType = null;
        }
        $pkrForTier = $request->currency === 'PKR'
            ? (float) $request->amount
            : (float) $request->amount * 270;
        $pkrForTierRounded = round($pkrForTier, 0);
        $cashbackMinAmount = 100000;
        $cashbackMaxAmount = 500000;

        if ($offerType === null) {
            // Auto mode: eligible range gets cashback; otherwise no campaign tag.
            // Avoid auto-tagging iPhone promo on admin add.
            $offerType = ($pkrForTierRounded >= $cashbackMinAmount && $pkrForTierRounded <= $cashbackMaxAmount) ? 'cashback' : null;
        }

        // iPhone promo is allowed only when explicitly requested and within campaign dates.
        if ($offerType === 'iphone_promo') {
            $investmentDateForOffer = $request->filled('created_at')
                ? Carbon::parse($request->created_at)->startOfDay()
                : Carbon::now();
            $iphonePromoStart = Carbon::create(2026, 4, 1)->startOfDay();
            $iphonePromoEnd = Carbon::create(2026, 4, 17)->endOfDay();
            if (!$investmentDateForOffer->between($iphonePromoStart, $iphonePromoEnd)) {
                $offerType = null;
            }
        }

        $diamondPlusPlanId = app(DiamondPlusQualificationService::class)->diamondPlusPlanId();
        if ((int) $request->plan_id === $diamondPlusPlanId) {
            $investment->detail = 'diamond_plus';
        } elseif ($offerType === 'iphone_promo') {
            $investment->detail = 'iphone_promo';
        } else {
            $investment->detail = null;
        }

        $investment->trans_id = $request->trans_id;
        if ($request->hasfile('attachment')) {
            $image = $request->file('attachment');
            $contents = file_get_contents($image->getRealPath());
            $investment->attachment_data = base64_encode($contents);
            $investment->attachment_mime = $image->getClientMimeType();
            $investment->attachment = $image->getClientOriginalName();
        }
        $investment->action_by = Auth::user()->username;
        // Use form date for cashback checks; on 22 Apr 2026, enforce 7:00 PM offer start.
        $investmentDate = $request->filled('created_at')
            ? Carbon::parse($request->created_at)->startOfDay()
            : Carbon::now();
        if ($investmentDate->isSameDay(Carbon::create(2026, 4, 22))) {
            $investmentDate->setTime(19, 0, 0);
        }
        $investment->action_date = $investmentDate;
        $investment->created_at = $investmentDate;
        $investment->save();
        $user->total_investment += $amount;
        $user->invest_plan = $investment->invest_plan;
        $user->update();
        app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);

        app(AdminInvestmentSideEffectsService::class)->runAfterApprovedInvestment($investment, $user, (float) $amount);

        Log::info('ADMIN ADD INVESTMENT END', ['investment_id' => $investment->id]);

        return redirect()->back()->with('message', 'Investment Plan Purchase Successfully.Thanks!');
    }

    /**
     * Delete all investments for a user whose created_at falls in the date range (inclusive).
     */
    public function deleteInvestmentsByDateRange(Request $request)
    {
        $request->validate([
            'username' => ['required', 'string', 'max:255'],
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
        ]);

        $user = User::where('username', $request->username)->first();
        if (! $user) {
            return redirect()->back()->with('error', 'This username cannot be found.');
        }

        $from = Carbon::parse($request->from)->startOfDay();
        $to = Carbon::parse($request->to)->endOfDay();

        $investments = Investment::where('user_id', $user->id)
            ->whereBetween('created_at', [$from, $to])
            ->orderBy('id')
            ->get();

        if ($investments->isEmpty()) {
            return redirect()->back()->with('error', 'No investments found for this user in the selected date range.');
        }

        DB::beginTransaction();

        try {
            $deletedIds = [];

            foreach ($investments as $investment) {
                $this->purgeInvestmentAndRelatedRecords($investment);
                $deletedIds[] = $investment->id;
            }

            app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);

            if (! empty($user->referral_id)) {
                $sponsor = User::find($user->referral_id);
                if ($sponsor) {
                    app(\App\Services\RankService::class)->recalculateUser($sponsor);
                }
            }

            DB::commit();

            Log::info('ADMIN DELETE INVESTMENTS BY DATE RANGE', [
                'admin' => Auth::user()->username ?? null,
                'user_id' => $user->id,
                'username' => $user->username,
                'from' => $from->toDateString(),
                'to' => $to->toDateString(),
                'deleted_count' => count($deletedIds),
                'investment_ids' => $deletedIds,
            ]);

            return redirect()->back()->with(
                'message',
                'Deleted ' . count($deletedIds) . ' investment(s) for ' . $user->username
                . ' from ' . $from->toDateString() . ' to ' . $to->toDateString() . '.'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('ADMIN DELETE INVESTMENTS BY DATE RANGE FAILED', [
                'username' => $request->username,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Delete failed: ' . $e->getMessage());
        }
    }

    /**
     * Remove investment row and reverse linked profit, level bonus, spread, etc.
     */
    private function purgeInvestmentAndRelatedRecords(Investment $investment): void
    {
        $user = User::find($investment->user_id);

        if ($user && in_array($investment->status, [Investment::STATUS_APPROVED, Investment::STATUS_EXPIRE], true)) {
            $user->total_investment = max(0, (float) $user->total_investment - (float) $investment->amount);
            $user->save();
        }

        $investId = (string) $investment->id;

        foreach (LevelBonus::where('invest_id', $investId)->orWhere('invest_id', $investment->id)->get() as $bonus) {
            $recipient = User::find($bonus->user_id);
            if ($recipient) {
                $recipient->total_earning = max(0, (float) $recipient->total_earning - (float) $bonus->amount);
                $recipient->level_income = max(0, (float) $recipient->level_income - (float) $bonus->amount);
                $recipient->save();
            }
            $bonus->delete();
        }

        foreach (Profit::where('invest_id', $investment->id)->get() as $profit) {
            $profitUser = User::find($profit->user_id);
            if ($profitUser) {
                $profitUser->profit = max(0, (float) $profitUser->profit - (float) $profit->profit);
                $profitUser->save();
            }
            $profit->delete();
        }

        SpreadIncome::where('invest_id', $investment->id)->delete();
        DebitWallet::where('invest_id', $investment->id)->delete();
        TransactionLog::where('investment_id', $investment->id)->delete();

        $investment->delete();
    }

    public function addGiftStatus($id)
    {
        $investment = Investment::find($id);
        $investment->invest_type = 'gift';
        $investment->update();
        return redirect()->back()->with('message', 'Investment Change from real to gift!');
    }

    public function addRealStatus($id)
    {
        $investment = Investment::find($id);
        $investment->invest_type = 'real';
        $investment->update();
        return redirect()->back()->with('message', 'Investment Change from gift to real!');
    }

    public function investRevert($id)
    {
        $investment = Investment::find($id);
        if ($investment->status == 'revert') {
            return redirect()->back()->with('error', 'This Investment Already Revert');
        }
        if ($investment->status != 'approved') {
            return redirect()->back()->with('error', 'This Investment cannot approved yet!');
        }
        $user = User::find($investment->user_id);
        $user->total_investment -= $investment->amount;
        $user->update();
        $investment->status = 'revert';
        $investment->update();
        app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);

        // Recalculate sponsor's rank business so reverted investment
        // is removed from direct business count
        if (!empty($user->referral_id)) {
            $sponsor = User::find($user->referral_id);
            if ($sponsor) {
                app(\App\Services\RankService::class)->recalculateUser($sponsor);
            }
        }

        // revert level Bonus
        $revertInvestBonus = LevelBonus::where('invest_id', $investment->id)->get();
        foreach ($revertInvestBonus as $data) {
            $touser = User::find($data->user_id);
            $touser->total_earning -= $data->amount;
            $touser->level_income -= $data->amount;
            $touser->update();
            $data->delete();
        }



        $revertProfit = Profit::where('invest_id', $investment->id)->get();
        foreach ($revertProfit as $data) {
            $profitUser = User::find($data->user_id);
            $profitUser->profit -= $data->profit;
            $profitUser->update();
            $data->delete();
        }
        return redirect()->back()->with('message', 'This Investment Revert Successfully!');
    }

    /**
     * Approved USD investment after funds were deducted from a balance bucket (e.g. admin reinvest).
     * Plan minimum ticket sizes (e.g. Diamond Plus) are not enforced on this path.
     *
     * @param  array{plan_id: string|int, amount_usd: float, trans_id?: string, promo_code?: ?string, payment_method?: string}  $payload
     */
    public function storeApprovedInvestmentForBalanceFunding(User $user, array $payload): Investment
    {
        $eidPromoService = app(EidQurbanPromoService::class);
        $amountUsd = round((float) ($payload['amount_usd'] ?? 0), 2);
        $planId = (string) ($payload['plan_id'] ?? '');
        $transId = (string) ($payload['trans_id'] ?? ('REINV-' . Str::uuid()->toString()));
        $paymentMethod = (string) ($payload['payment_method'] ?? 'Balance Reinvest');

        $diamondPlusPlanId = app(DiamondPlusQualificationService::class)->diamondPlusPlanId();
        // Plan sheet minimums (e.g. Diamond Plus $370.37) do not apply to balance-funded reinvest.

        $promoCode = $payload['promo_code'] ?? null;
        if (! $eidPromoService->isValidPromoCode($promoCode)) {
            $promoCode = null;
        }

        $promoStatus = $eidPromoService->activePromoStatusForUser($user);
        if ($promoStatus['locked']) {
            $lockedPromoCode = $promoStatus['promo_code'];
            if ($promoCode !== null && $promoCode !== $lockedPromoCode) {
                throw new \InvalidArgumentException(
                    'This user is locked to "' . $promoStatus['promo_title'] . '" promo (not yet won). You cannot select a different promo.'
                );
            }
            $promoCode = $lockedPromoCode;
        } elseif ($promoCode !== null && ! $eidPromoService->isAdminSelectablePromoCode($promoCode)) {
            throw new \InvalidArgumentException('The selected promo is not available (inactive or outside its start/end dates).');
        }

        $investment = new Investment();
        $investment->user_id = $user->id;
        $investment->payment_method = $paymentMethod;
        $investment->trx = getTrx();
        $investment->invest_plan = $planId;
        $investment->invest_type = 'real';
        $investment->status = 'approved';
        $investment->currency = 'USD';
        $investment->rate = 1;
        $investment->amount = $amountUsd;
        $investment->promo_code = $promoCode;
        $investment->detail = (int) $planId === $diamondPlusPlanId ? 'diamond_plus' : null;
        $investment->trans_id = $transId;
        $investment->action_by = Auth::user()->username;
        $investmentDate = Carbon::now();
        $investment->action_date = $investmentDate;
        $investment->created_at = $investmentDate;
        $investment->save();

        $user->total_investment += $amountUsd;
        $user->invest_plan = $investment->invest_plan;
        $user->save();

        app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);
        app(AdminInvestmentSideEffectsService::class)->runAfterApprovedInvestment($investment, $user, $amountUsd);

        Log::info('BALANCE-FUNDED INVESTMENT STORED', [
            'investment_id' => $investment->id,
            'user_id'       => $user->id,
            'amount_usd'    => $amountUsd,
            'plan_id'       => $planId,
        ]);

        return $investment;
    }

    public function addProfit(Request $request)
    {
        $investment = Investment::findOrFail($request->id);

        if ($investment->status === Investment::STATUS_EXPIRE) {
            return redirect()->back()->with('error', 'This plan is already expired.');
        }

        $user = User::findOrFail($investment->user_id);

        $percentage = (float) $request->percentage;
        $startDate = Carbon::parse($request->from)->startOfDay();
        $endDate = Carbon::parse($request->to)->startOfDay();

        if ($endDate->lt($startDate)) {
            return redirect()->back()->with('error', 'End date must be on or after start date.');
        }

        $investmentAmount = (float) $investment->amount;
        // Same per-investment 2x ROI cap as DailyProfitService (not withdrawals/level income).
        $profitCap = $investmentAmount * 2;

        $added = 0;
        $skipped = 0;

        DB::beginTransaction();

        try {
            for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {

                if (app(ProfitEligibilityService::class)->shouldSkipWeekendProfit((int) $user->id, $investment, $date)) {
                    $skipped++;
                    continue;
                }

                if ($investment->expiry_date
                    && $date->greaterThanOrEqualTo(Carbon::parse($investment->expiry_date)->startOfDay())) {
                    $investment->status = Investment::STATUS_EXPIRE;
                    $investment->save();
                    break;
                }

                $alreadyExists = Profit::where('invest_id', $investment->id)
                    ->whereDate('created_at', $date->toDateString())
                    ->exists();

                if ($alreadyExists) {
                    $skipped++;
                    continue;
                }

                $totalProfitSoFar = (float) Profit::where('invest_id', $investment->id)->sum('profit');

                if ($totalProfitSoFar >= $profitCap) {
                    $investment->status = Investment::STATUS_EXPIRE;
                    $investment->save();
                    break;
                }

                $dailyProfitAmount = round($investmentAmount * ($percentage / 100), 2);

                if (($totalProfitSoFar + $dailyProfitAmount) > $profitCap) {
                    $dailyProfitAmount = max(0, round($profitCap - $totalProfitSoFar, 2));
                }

                if ($dailyProfitAmount <= 0) {
                    $investment->status = Investment::STATUS_EXPIRE;
                    $investment->save();
                    break;
                }

                $profit = new Profit();
                $profit->user_id = $user->id;
                $profit->invest_id = $investment->id;
                $profit->amount = $investmentAmount;
                $profit->percentage = $percentage;
                $profit->profit = $dailyProfitAmount;
                $profit->created_at = $date;
                $profit->updated_at = $date;
                $profit->save();

                $user->increment('profit', $dailyProfitAmount);
                $added++;

                if (($totalProfitSoFar + $dailyProfitAmount) >= $profitCap) {
                    $investment->status = Investment::STATUS_EXPIRE;
                    $investment->save();
                    break;
                }
            }

            DB::commit();

            $message = "Profit added for {$added} day(s).";
            if ($skipped > 0) {
                $message .= " Skipped {$skipped} day(s) (profit already exists for that date).";
            }
            if ($investment->fresh()->status === Investment::STATUS_EXPIRE) {
                $message .= ' Plan marked expire (2x profit cap or expiry date reached).';
            }

            return redirect()->back()->with('message', $message);
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Issue: ' . $e->getMessage());
        }
    }

    public function storeProfitResumeWhitelist(Request $request)
    {
        $request->validate([
            'username' => 'required|string|max:255',
        ]);

        $username = trim((string) $request->username);
        $user = User::where('username', $username)->first();

        if (!$user) {
            return redirect()->back()->with('error', 'Username not found.');
        }

        $existing = ProfitResumeWhitelist::where('user_id', $user->id)->first();
        if ($existing) {
            return redirect()->back()->with('message', "User {$username} is already on the profit resume whitelist.");
        }

        ProfitResumeWhitelist::create([
            'user_id' => $user->id,
            'added_by' => Auth::id(),
        ]);

        app(ProfitEligibilityService::class)->clearCache();

        Log::info('Profit resume whitelist added', [
            'user_id' => $user->id,
            'username' => $username,
            'added_by' => Auth::id(),
        ]);

        return redirect()->back()->with('message', "User {$username} added to profit resume whitelist.");
    }

    public function destroyProfitResumeWhitelist(int $id)
    {
        $entry = ProfitResumeWhitelist::findOrFail($id);
        $username = $entry->user?->username ?? ('#' . $entry->user_id);
        $entry->delete();

        app(ProfitEligibilityService::class)->clearCache();

        Log::info('Profit resume whitelist removed', [
            'user_id' => $entry->user_id,
            'username' => $username,
            'removed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('message', "User {$username} removed from profit resume whitelist.");
    }

    public function storeProfitResumePlanWhitelist(Request $request)
    {
        $request->validate([
            'invest_plan_id' => 'required|integer|exists:invest_plans,id',
        ]);

        $planId = (int) $request->invest_plan_id;
        $plan = InvestPlan::findOrFail($planId);

        $existing = ProfitResumePlanWhitelist::where('invest_plan_id', $planId)->first();
        if ($existing) {
            return redirect()->back()->with('message', "Plan {$plan->name} is already enabled for profit resume.");
        }

        ProfitResumePlanWhitelist::create([
            'invest_plan_id' => $planId,
            'added_by' => Auth::id(),
        ]);

        app(ProfitEligibilityService::class)->clearCache();

        Log::info('Profit resume plan whitelist added', [
            'invest_plan_id' => $planId,
            'plan_name' => $plan->name,
            'added_by' => Auth::id(),
        ]);

        return redirect()->back()->with('message', "Plan {$plan->name} enabled for profit resume. Approved real users on this plan will receive daily profit and can withdraw.");
    }

    public function runProfitForPlan(Request $request)
    {
        $request->validate([
            'invest_plan_id' => 'required|integer|exists:invest_plans,id',
        ]);

        $planId = (int) $request->invest_plan_id;
        $plan = InvestPlan::findOrFail($planId);

        $whitelistEntry = ProfitResumePlanWhitelist::where('invest_plan_id', $planId)->first();
        if (!$whitelistEntry) {
            ProfitResumePlanWhitelist::create([
                'invest_plan_id' => $planId,
                'added_by' => Auth::id(),
            ]);
            app(ProfitEligibilityService::class)->clearCache();
        }

        try {
            app(DailyProfitService::class)->run();
        } catch (\Throwable $e) {
            Log::error('Run profit for plan failed', [
                'invest_plan_id' => $planId,
                'error' => $e->getMessage(),
            ]);

            return redirect()->back()->with('error', 'Plan enabled but profit run failed: ' . $e->getMessage());
        }

        Log::info('Profit run triggered for plan', [
            'invest_plan_id' => $planId,
            'plan_name' => $plan->name,
            'triggered_by' => Auth::id(),
        ]);

        return redirect()->back()->with('message', "Profit run started for {$plan->name}. Approved real users on this plan will receive daily profit and can withdraw.");
    }

    public function destroyProfitResumePlanWhitelist(int $id)
    {
        $entry = ProfitResumePlanWhitelist::findOrFail($id);
        $planName = $entry->investPlan?->name ?? ('Plan #' . $entry->invest_plan_id);
        $entry->delete();

        app(ProfitEligibilityService::class)->clearCache();

        Log::info('Profit resume plan whitelist removed', [
            'invest_plan_id' => $entry->invest_plan_id,
            'plan_name' => $planName,
            'removed_by' => Auth::id(),
        ]);

        return redirect()->back()->with('message', "Plan {$planName} removed from profit resume whitelist.");
    }
}
