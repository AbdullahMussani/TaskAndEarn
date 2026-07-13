<?php

namespace App\Http\Controllers\User;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Withdraw;
use Carbon\Carbon;
use App\Models\Deposit;
use App\Models\TaskView;
use App\Models\Plan;
use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\Account;
use App\Models\LevelBonus;
use App\Services\IphonePromoCampaignService;
use App\Services\DiamondPlusQualificationService;
use App\Services\InvestPlanQualificationService;
use App\Services\EidQurbanPromoService;
use Image;
use Illuminate\Support\Facades\Storage;

class InvestmentController extends Controller
{

    // public function __construct()
    // {
    //     $this->middleware(['permission:user_browse_investment']);
    // }
    public function index()
    {
        $eidPromo = app(EidQurbanPromoService::class);
        $investPlans = InvestPlan::orderByRaw('CAST(amount AS UNSIGNED) ASC')->get();

        $investments = Investment::where('user_id', Auth::id())
            ->orderBy('id', 'desc')
            ->get();

        $approvedInvest = Investment::where('user_id', Auth::id())
            ->where('status', 'approved')
            ->sum('amount');

        $paymentMethods = Account::where('user_id', Auth::id())->get();

        // Cashback offer A (lower tiers, user only): 10k/25k/50k/75k PKR, 22-25 April 2026
        // Cashback offer B (main tiers): 1L to 5L PKR, 22-30 April 2026
        $cashbackBelowOneLacTiers = [
            10000 => 5,
            25000 => 6,
            50000 => 7,
            75000 => 8,
        ];
        $cashbackBelowOneLacStartDate = \Carbon\Carbon::create(2026, 4, 22, 19, 0, 0);
        $cashbackBelowOneLacEndDate = \Carbon\Carbon::create(2026, 4, 25)->endOfDay();
        $cashbackMinAmount = 100000;
        $cashbackMaxAmount = 500000;
        $cashbackStartDate = \Carbon\Carbon::create(2026, 4, 22, 19, 0, 0);
        $cashbackEndDate = \Carbon\Carbon::create(2026, 4, 30)->endOfDay();
        $eidPromoStats = $eidPromo->summariesForUser(Auth::user());
        $eidPromoUiActive = $eidPromo->isUiActive(Auth::user());

        $investPlanQualification = app(InvestPlanQualificationService::class);
        $planTierDefinitions = [];
        foreach ($investPlans as $p) {
            $pid = (int) $p->id;
            $def = $investPlanQualification->definitionForInvestPlan($pid);
            if ($def !== null) {
                $planTierDefinitions[$pid] = $def;
            }
        }

        return view('user.investment', get_defined_vars());
    }

    public function addInvestment(Request $request)
    {

        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000000',
            'plan_id' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'max:255'],
            'trans_id' => ['nullable', 'string', 'max:255'],
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tx_hash' => ['nullable', 'string', 'max:255'],
            'wallet_address_used' => ['nullable', 'string', 'max:255'],
        ]);

        if (Auth::user()->status == 'blocked') {
            return redirect()->back()->with('error', 'You Account is blocked!');
        }


        // if (Investment::where('user_id', Auth::Id())->where('created_at', '>', \Carbon\Carbon::now()->subMinutes(5))->count()) {
        //     return redirect()->back()->with('error', 'You can make only 1 Investment every 5 mints. please wait 5 mints to make new Investment');
        // }

        // Detect Web3 payment
        $isWeb3Payment = $request->has('tx_hash') && $request->payment_method === 'usdt-wallet';

        // For Web3, validate that tx_hash is present
        if ($isWeb3Payment && !$request->trans_id) {
            return redirect()->back()->with('error', 'Transaction hash is required for Web3 payments');
        }

        if ($isWeb3Payment) {
            $transId = str_replace(' ', '', $request->tx_hash);
        } else {
            if (!$request->trans_id) {
                return redirect()->back()->with('error', 'Transaction ID is required');
            }
            $transId = str_replace(' ', '', $request->trans_id);
        }


        // Check for duplicate transaction in deposits AND investments
        $checkTrans = Deposit::where('trans_id', $transId)->where('status', '!=', 'cancel')->first();
        if (isset($checkTrans)) {
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');
        }

        $checkTrans = Investment::where('trans_id', $transId)->where('status', '!=', 'cancel')->first();
        if (isset($checkTrans)) {
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');
        }

        $checkPlan6 = Investment::where('user_id', Auth::id())
            ->where('invest_plan', 6)
            ->first();

        if ($request->plan_id == 6) {
            if ($checkPlan6) {
                return redirect()->back()->with('error', 'Fast Track Plan can only be activated once per account.');
            }
        }

        $diamondPlusPlanId = app(DiamondPlusQualificationService::class)->diamondPlusPlanId();

        // Validate Diamond Plus plan minimum amount
        if ((int) $request->plan_id === $diamondPlusPlanId) {
            $minPkr = 100000;
            $minUsd = 370.37; // 100,000 PKR / 270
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

        // Calculate amount
        if ($request->currency == 'PKR') {
            $amount = floor(($request->amount / 270) * 100) / 100;
            $rate = 270;
        } else {
            $amount = floor($request->amount * 100) / 100;
            $rate = 1;
        }

        // Initialize verification result
        $verificationResult = null;

        // Verify Web3 payment BEFORE creating investment
        if ($isWeb3Payment) {
            try {
                $verificationService = new \App\Services\Web3VerificationService();
                $result = $verificationService->verifyTransaction($request->tx_hash, $amount);

                if (!$result['verified']) {
                    // Log failed verification
                    \App\Models\TransactionLog::create([
                        'user_id' => Auth::id(),
                        'tx_hash' => $request->tx_hash,
                        'from_address' => $result['from'] ?? 'unknown',
                        'to_address' => $result['to'] ?? config('web3.receiver_address'),
                        'amount' => $result['actual_amount'] ?? $amount,
                        'currency' => 'USDT',
                        'block_number' => $result['block_number'] ?? null,
                        'verified' => false,
                        'verification_data' => $result,
                        'status' => 'failed',
                        'error_message' => $result['error'] ?? 'Unknown error',
                    ]);

                    \Log::warning('Web3 verification failed', [
                        'tx_hash' => $request->tx_hash,
                        'error' => $result['error'] ?? 'Unknown error',
                        'user_id' => Auth::id()
                    ]);

                    return redirect()->back()->with('error', 'Payment verification failed: ' . ($result['error'] ?? 'Transaction could not be verified on blockchain.'));
                }

                // Store successful verification for linking after investment creation
                $verificationResult = $result;

                \Log::info('Web3 verification successful', [
                    'tx_hash' => $request->tx_hash,
                    'verified_amount' => $result['amount'],
                    'block_number' => $result['block_number']
                ]);

            } catch (\Exception $e) {
                // Log exception
                \App\Models\TransactionLog::create([
                    'user_id' => Auth::id(),
                    'tx_hash' => $request->tx_hash,
                    'from_address' => 'unknown',
                    'to_address' => config('web3.receiver_address'),
                    'amount' => $amount,
                    'currency' => 'USDT',
                    'verified' => false,
                    'status' => 'failed',
                    'error_message' => 'Verification service error: ' . $e->getMessage(),
                ]);

                \Log::error('Web3 verification service error', [
                    'tx_hash' => $request->tx_hash,
                    'error' => $e->getMessage()
                ]);

                return redirect()->back()->with('error', 'Payment verification error. Please try again or contact support.');
            }
        }

        // Create investment (only reached if verification passed or not Web3)
        $investment = new Investment();
        $investment->user_id = Auth::Id();
        $investment->payment_method = $request->payment_method;
        $investment->trx = getTrx();
        $investment->invest_plan = $request->plan_id;
        $investment->currency = 'USD';
        $investment->rate = $rate;
        $investment->amount = $amount;
        $investment->trans_id = $transId;
        if ((int) $request->plan_id === $diamondPlusPlanId) {
            $investment->detail = 'diamond_plus';
        }

        // Auto-approve verified Web3 payments
        if ($isWeb3Payment && isset($verificationResult)) {
            $investment->status = 'approved';
            $investment->action_by = 'Blockchain Verified';
            $investment->action_date = \Carbon\Carbon::now();
        } else if ($isWeb3Payment) {
            // Fallback if verification result missing
            $investment->status = 'pending';
        }

        // Only process attachment for non-Web3 payments
        if ($request->hasfile('attachment')) {
            $image = $request->file('attachment');
            $contents = file_get_contents($image->getRealPath());
            $investment->attachment_data = base64_encode($contents);
            $investment->attachment_mime = $image->getClientMimeType();
            $investment->attachment = $image->getClientOriginalName();
        }

        $investment->save();

        // Auto-approve logic for verified Web3 payments
        if ($isWeb3Payment && isset($verificationResult) && $investment->status === 'approved') {
            $user = \App\Models\User::find(Auth::id());

            // Update user investment totals
            $user->total_investment += $amount;
            $user->invest_plan = $request->plan_id;
            $user->save();

            // Call investPlan helper
            app(InvestPlanQualificationService::class)->syncUserStoredPlanFromLatestApproved($user->id);

            // Distribute level bonuses
            $this->distributeLevelBonuses($investment, $user, $amount);

            // Track investment for rank progression
            app(\App\Services\RankService::class)->trackInvestment($investment);


            \Log::info('Investment auto-approved', [
                'investment_id' => $investment->id,
                'user_id' => $user->id,
                'amount' => $amount
            ]);
        }

        // Create transaction log for successful Web3 payment
        if ($isWeb3Payment && isset($verificationResult)) {
            \App\Models\TransactionLog::create([
                'user_id' => Auth::id(),
                'investment_id' => $investment->id,
                'tx_hash' => $request->tx_hash,
                'from_address' => $verificationResult['from'],
                'to_address' => $verificationResult['to'],
                'amount' => $verificationResult['amount'],
                'currency' => 'USDT',
                'block_number' => $verificationResult['block_number'],
                'verified' => true,
                'verification_data' => $verificationResult,
                'status' => 'verified',
            ]);
        }

        return redirect()->route('user.investment')->with('message', 'Investment Plan Purchase Successfully.Thanks!');
    }


    public function getPlanAmount(Request $request)
    {
        $planId = $request->input('plan_id');
        $plan = InvestPlan::find($planId);
        return response()->json(['amount' => $plan->amount]);
    }

    /**
     * Cashback rules:
     * - 10k/25k/50k/75k PKR => 5%/6%/7%/8% (user only, 22-25 Apr 2026)
     * - 1L-5L PKR => 5% (22-30 Apr 2026), upline reward handled in level bonus flow
     */
    public function cashback(Request $request)
    {
        $request->validate(['investid' => 'required|integer', 'account_type' => 'required']);

        $investment = Investment::where('id', $request->investid)
            ->where('user_id', Auth::id())
            ->first();

        if (!$investment) {
            \Log::warning('CASHBACK CLAIM - investment not found for user', [
                'requested_investment_id' => $request->investid,
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()->with('error', 'Invalid investment.');
        }

        \Log::info('CASHBACK CLAIM START', [
            'investment_id' => $investment->id,
            'user_id' => Auth::id(),
            'status' => $investment->status,
            'detail' => $investment->detail,
            'invest_type' => $investment->invest_type,
            'created_at' => (string) $investment->created_at,
            'action_date' => (string) $investment->action_date,
            'amount_usd' => (float) $investment->amount,
            'rate' => $investment->rate,
            'account_type_id' => $request->account_type,
        ]);

        $existingCashbackRequest = Withdraw::where('user_id', Auth::id())
            ->where('withdraw_method', 'cashback')
            ->where('detail', (string) $investment->id)
            ->exists();

        if ($existingCashbackRequest) {
            \Log::info('CASHBACK CLAIM BLOCKED - request already exists', [
                'investment_id' => $investment->id,
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()->with('error', 'Cashback Already Received for this investment!');
        }

        if ($investment->detail == 'iphone_promo') {
            \Log::info('CASHBACK CLAIM BLOCKED - iphone promo investment', [
                'investment_id' => $investment->id,
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()->with('error', 'iPhone Promo is already active for this investment. Cashback is not available.');
        }

        if ($investment->status != 'approved') {
            \Log::info('CASHBACK CLAIM BLOCKED - investment not approved', [
                'investment_id' => $investment->id,
                'user_id' => Auth::id(),
                'status' => $investment->status,
            ]);
            return redirect()->back()->with('error', 'Only approved investments are eligible for cashback.');
        }

        $investType = strtolower(trim((string) ($investment->invest_type ?? 'real')));
        if ($investType !== 'real') {
            \Log::info('CASHBACK CLAIM BLOCKED - non-real investment', [
                'investment_id' => $investment->id,
                'user_id' => Auth::id(),
                'invest_type' => $investType,
            ]);
            return redirect()->back()->with('error', 'Cashback is only available on real investments.');
        }

        // Cashback offer windows
        $cashbackStartDate = \Carbon\Carbon::create(2026, 4, 22, 19, 0, 0);
        $cashbackEndDate = \Carbon\Carbon::create(2026, 4, 30)->endOfDay();
        $belowOneLacStartDate = \Carbon\Carbon::create(2026, 4, 22, 19, 0, 0);
        $belowOneLacEndDate = \Carbon\Carbon::create(2026, 4, 25)->endOfDay();
        // Eligibility should follow investment purchase time, not admin approval time.
        $investDate = $investment->created_at
            ? \Carbon\Carbon::parse($investment->created_at)
            : \Carbon\Carbon::parse($investment->action_date);

        $amount = (float) $investment->amount;
        // Use default PKR rate 270 when rate is null/1 (old records: amount in USD)
        $defaultPkrRate = 270;
        $r = $investment->rate !== null ? (float) $investment->rate : $defaultPkrRate;
        $effectiveRate = ($r > 1) ? $r : $defaultPkrRate;
        $pkrAmount = $amount * $effectiveRate;
        $pkrAmountRounded = round($pkrAmount, 0);
        $mainTierMinAmount = 100000;
        $mainTierMaxAmount = 500000;
        $belowOneLacTiers = [
            10000 => 5,
            25000 => 6,
            50000 => 7,
            75000 => 8,
        ];
        $tierTolerancePkr = 2;

        $cashbackPercent = null;
        $isMainTier = $pkrAmountRounded >= $mainTierMinAmount && $pkrAmountRounded <= $mainTierMaxAmount;
        $matchedBelowOneLacTier = collect($belowOneLacTiers)->keys()->first(function ($tier) use ($pkrAmount, $tierTolerancePkr) {
            return abs(((float) $tier) - ((float) $pkrAmount)) <= $tierTolerancePkr;
        });
        $isBelowOneLacTier = $matchedBelowOneLacTier !== null;

        if ($isMainTier && $investDate->between($cashbackStartDate, $cashbackEndDate)) {
            $cashbackPercent = 5;
        } elseif ($isBelowOneLacTier && $investDate->between($belowOneLacStartDate, $belowOneLacEndDate)) {
            $cashbackPercent = $belowOneLacTiers[(int) $matchedBelowOneLacTier];
        }

        \Log::info('CASHBACK CLAIM ELIGIBILITY CHECK', [
            'investment_id' => $investment->id,
            'user_id' => Auth::id(),
            'invest_date' => $investDate->toDateTimeString(),
            'cashback_window_start' => $cashbackStartDate->toDateTimeString(),
            'cashback_window_end' => $cashbackEndDate->toDateTimeString(),
            'below_window_start' => $belowOneLacStartDate->toDateTimeString(),
            'below_window_end' => $belowOneLacEndDate->toDateTimeString(),
            'amount_usd' => $amount,
            'effective_rate' => $effectiveRate,
            'amount_pkr' => $pkrAmount,
            'amount_pkr_rounded' => $pkrAmountRounded,
            'is_main_tier' => $isMainTier,
            'matched_below_one_lac_tier' => $matchedBelowOneLacTier,
            'is_below_one_lac_tier' => $isBelowOneLacTier,
            'cashback_percent' => $cashbackPercent,
        ]);

        if ($cashbackPercent === null) {
            \Log::warning('CASHBACK CLAIM REJECTED - not eligible by tier/date', [
                'investment_id' => $investment->id,
                'user_id' => Auth::id(),
            ]);
            return redirect()->back()->with('error', 'Cashback is not available for this investment tier/date.');
        }

        $checkAccount = Account::where('id', $request->account_type)
            ->where('user_id', Auth::id())
            ->first();

        if (!$checkAccount) {
            \Log::warning('CASHBACK CLAIM BLOCKED - invalid payout account', [
                'investment_id' => $investment->id,
                'user_id' => Auth::id(),
                'account_type_id' => $request->account_type,
            ]);
            return redirect()->back()->with('error', 'Your account is invalid!');
        }

        // Cashback amount is always stored in USD-equivalent
        // For PKR investments, amount is already saved as PKR->USD converted value.
        $cashbackAmountUsd = round($amount * ($cashbackPercent / 100), 2);

        $withdrawal = new Withdraw();
        $withdrawal->user_id = Auth::id();
        $withdrawal->username = Auth::user()->username;
        $withdrawal->withdraw_method = 'cashback';
        $withdrawal->amount = $cashbackAmountUsd;
        $withdrawal->charges = 0;
        $withdrawal->detail = $investment->id;
        $withdrawal->currency = $investment->currency ?? 'USD';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();

        $investment->detail = 'cashback';
        $investment->save();

        \Log::info('CASHBACK CLAIM SUCCESS', [
            'investment_id' => $investment->id,
            'user_id' => Auth::id(),
            'cashback_percent' => $cashbackPercent,
            'cashback_amount_usd' => $cashbackAmountUsd,
            'withdraw_id' => $withdrawal->id,
            'withdraw_trx' => $withdrawal->trx,
        ]);

        return redirect()->route('user.withdrawals')->with('message', $cashbackPercent . '% cashback withdraw request submitted successfully.');
    }

    public function connectWallet()
    {
        return view('user.connect-wallet');
    }

    public function saveWalletAddress(Request $request)
    {
        $request->validate([
            'wallet_address' => 'required|string|max:255'
        ]);

        $user = Auth::user();
        $user->wallet_address = strtolower($request->wallet_address);
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Wallet address saved successfully'
        ]);
    }

    public function clearWalletAddress()
    {
        $user = Auth::user();
        $user->wallet_address = null;
        $user->save();

        return response()->json([
            'success' => true,
            'message' => 'Wallet address cleared successfully'
        ]);
    }

    public function processWeb3Payment(Request $request)
    {
        try {
            $request->validate([
                'plan_id' => 'required|integer|exists:invest_plans,id',
                'plan_amount' => 'required|numeric|min:1',
                'tx_hash' => 'required|string|max:255',
                'wallet_address' => 'required|string|max:255',
                'description' => 'nullable|string|max:500'
            ]);

            // Check if user is blocked
            if (Auth::user()->status == 'blocked') {
                return response()->json([
                    'success' => false,
                    'message' => 'Your account is blocked'
                ], 403);
            }

            // Check for duplicate transaction hash
            $existingTx = Investment::where('trans_id', $request->tx_hash)
                ->where('status', '!=', 'cancel')
                ->first();

            if ($existingTx) {
                return response()->json([
                    'success' => false,
                    'message' => 'This transaction has already been processed'
                ], 400);
            }

            // Create investment record
            $investment = new Investment();
            $investment->user_id = Auth::id();
            $investment->payment_method = 'web3-wallet';
            $investment->trx = getTrx();
            $investment->invest_plan = $request->plan_id;
            $investment->currency = 'USD';
            $investment->rate = 1;
            $investment->amount = $request->plan_amount;
            $investment->trans_id = $request->tx_hash;
            $diamondPlusPlanId = app(DiamondPlusQualificationService::class)->diamondPlusPlanId();
            if ((int) $request->plan_id === $diamondPlusPlanId) {
                $investment->detail = 'diamond_plus';
            } else {
                $investment->detail = 'Web3 Payment: ' . ($request->description ?? 'USDT Payment');
            }
            $investment->status = 'pending'; // Admin will verify and approve
            $investment->save();

            // Update user's wallet address if different
            $user = Auth::user();
            if ($user->wallet_address !== strtolower($request->wallet_address)) {
                $user->wallet_address = strtolower($request->wallet_address);
                $user->save();
            }

            return response()->json([
                'success' => true,
                'message' => 'Payment received! Your investment is being processed.',
                'investment_id' => $investment->id
            ]);

        } catch (\Exception $e) {
            \Log::error('Web3 Payment Error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Payment processing failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Distribute level bonuses for auto-approved investments
     * Replicates logic from Admin\InvestmentController@investApprove
     */
    private function distributeLevelBonuses($investment, $user, $amount)
    {
        if (!$user->referral_id) {
            \Log::info('No referral, skipping level bonus', ['user_id' => $user->id]);
            return;
        }

        $currentUser = $user;
        $level = 1;

        while ($currentUser->referral_id) {
            $upline = \App\Models\User::find($currentUser->referral_id);
            if (!$upline) {
                break;
            }

            // Cashback Upline Reward: 22 Apr 2026 – 30 Apr 2026, level 1 parent gets 5%
            // Eligible only for real downline investment in 1L–5L PKR range (inclusive),
            // and only if parent has at least one approved investment (real/gift/dummy any).
            if ($level == 1 && $upline->status === 'active') {
                // Eligibility should follow investment purchase time, not admin approval time.
                $investDate = $investment->created_at ? \Carbon\Carbon::parse($investment->created_at) : \Carbon\Carbon::parse($investment->action_date);
                $rewardStart = \Carbon\Carbon::create(2026, 4, 22)->startOfDay();
                $rewardEnd = \Carbon\Carbon::create(2026, 4, 30)->endOfDay();
                $downlineInvestType = strtolower(trim((string) ($investment->invest_type ?? 'real')));
                $defaultPkrRate = 270;
                $rateRaw = $investment->rate !== null ? (float) $investment->rate : $defaultPkrRate;
                $effectiveRate = ($rateRaw > 1) ? $rateRaw : $defaultPkrRate;
                $pkrAmountRounded = round(((float) $amount) * $effectiveRate, 0);
                $inCashbackRange = $pkrAmountRounded >= 100000 && $pkrAmountRounded <= 500000;
                $parentHasApprovedInvestment = \App\Models\Investment::where('user_id', $upline->id)
                    ->where('status', 'approved')
                    ->exists();

                if (
                    $investDate->between($rewardStart, $rewardEnd) &&
                    $downlineInvestType === 'real' &&
                    $inCashbackRange &&
                    $parentHasApprovedInvestment
                ) {
                    $uplineReward = round(((float) $amount) * 0.05, 2);
                    if ($uplineReward > 0) {
                        \App\Models\LevelBonus::create([
                            'user_id' => $upline->id,
                            'from' => $user->id,
                            'level' => '1',
                            'invest_id' => (string) $investment->id,
                            'percentage' => 5,
                            'amount' => $uplineReward,
                            'remark' => 'Cashback Upline Reward',
                        ]);

                        $upline->total_earning += $uplineReward;
                        $upline->level_income += $uplineReward;
                        $upline->save();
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
                \Log::warning('Upline has no approved investment, skipping', ['upline_id' => $upline->id]);
                $currentUser = $upline;
                $level++;
                continue;
            }

            $effectiveUplinePlanId = (int) $uplineInvestment->invest_plan;

            // Decide OLD vs NEW system (based on upline plan date)
            $isUplineNewPlan = \Carbon\Carbon::parse($uplineInvestment->action_date)
                ->gte(\Carbon\Carbon::create(2025, 12, 1)->startOfDay());

            // Max level by *latest approved* plan (Diamond then Bronze ⇒ Bronze depth only)
            $maxLevel = $isUplineNewPlan
                ? $planQual->maxLevelIncomeDepthForPlan($effectiveUplinePlanId)
                : 3;

            if ($level > $maxLevel) {
                $currentUser = $upline;
                $level++;
                continue;
            }

            // Level percentage
            if ($isUplineNewPlan) {
                // NEW SYSTEM (After 1 Dec 2025)
                $newPercentages = [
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

                $percentage = $newPercentages[$level] ?? 0;
            } else {
                // OLD SYSTEM (DB based)
                $uplinePlan = \App\Models\InvestPlan::find($effectiveUplinePlanId);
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

            \Log::info('Level calculation', [
                'upline_id' => $upline->id,
                'level' => $level,
                'percentage' => $percentage,
                'system' => $isUplineNewPlan ? 'NEW' : 'OLD',
                'upline_plan_at' => $uplineInvestment->action_date
            ]);

            if ($percentage > 0) {
                if (!$planQual->isLevelUnlockedForPlan($upline->id, $effectiveUplinePlanId, $level)) {
                    \Log::info('Tier direct-sale target not met, skipping level bonus', [
                        'upline_id' => $upline->id,
                        'plan_id' => $effectiveUplinePlanId,
                        'level' => $level,
                    ]);
                    $currentUser = $upline;
                    $level++;
                    continue;
                }

                $bonusAmount = round($amount * ($percentage / 100), 2);

                \App\Models\LevelBonus::create([
                    'user_id' => $upline->id,
                    'from' => $user->id,
                    'level' => $level,
                    'invest_id' => $investment->id,
                    'percentage' => $percentage,
                    'amount' => $bonusAmount,
                ]);

                $upline->total_earning += $bonusAmount;
                $upline->balance += $bonusAmount;
                $upline->level_income += $bonusAmount;
                $upline->save();

                \Log::info('Level bonus distributed', [
                    'upline_id' => $upline->id,
                    'level' => $level,
                    'amount' => $bonusAmount
                ]);
            }

            $currentUser = $upline;
            $level++;

            // Safety limit
            if ($level > 10) {
                break;
            }
        }
    }

    /**
     * iPhone mega reward campaign detail (only available during the campaign window).
     */
    public function iphonePromoCampaign(IphonePromoCampaignService $iphonePromo)
    {
        // Same window as dashboard popup/link (1–17 Apr 2026); sales counts use 3–17 Apr inside the service.
        $start = Carbon::create(2026, 4, 1)->startOfDay();
        $end = Carbon::create(2026, 4, 17)->endOfDay();
        if (! Carbon::now()->between($start, $end)) {
            return redirect()->route('user.dashboard')->with('error', 'iPhone promo campaign is not active.');
        }

        $stats = $iphonePromo->summarizeForUser(Auth::user());

        return view('user.iphone-promo-campaign', [
            'stats' => $stats,
            'promo' => $iphonePromo,
        ]);
    }

    public function eidQurbanPromos(EidQurbanPromoService $eidPromo)
    {
        $user = Auth::user();

        if (! $eidPromo->isUiActive($user)) {
            return redirect()->route('user.investment')->with('error', 'No active promo campaigns at the moment.');
        }

        $stats = $eidPromo->summariesForUser($user);

        if ($stats === []) {
            return redirect()->route('user.investment')->with('error', 'No active promo campaigns at the moment.');
        }
        $promos = $eidPromo->promos();

        // Win status per promo card
        foreach ($stats as $code => &$item) {
            $item['is_won'] = $eidPromo->isWon($user, $code);
        }
        unset($item);

        $activeStatus   = $eidPromo->activePromoStatusForUser($user);
        $newRoundSummary = null;

        if ($activeStatus['new_round']) {
            // Previous round WON + same promo re-selected for new round
            // → keep WIN trophy on the old card  (is_won stays true)
            // → calculate fresh 0-based progress for new round
            $lockedPromoCode  = $activeStatus['promo_code'];
            $lockedPromoTitle = $activeStatus['promo_title'];
            $userHasWon       = false; // "Mubarak Ho" banner only when waiting for new promo
            $newRoundSummary  = $eidPromo->newRoundSummaryForUser($user, $lockedPromoCode);
        } else {
            $lockedPromoCode  = $activeStatus['locked']  ? $activeStatus['promo_code']  : null;
            $lockedPromoTitle = $activeStatus['locked']  ? $activeStatus['promo_title'] : null;
            $userHasWon       = $activeStatus['won'] && ! $activeStatus['locked'];
        }

        return view('user.eid-qurban-promos', [
            'stats'            => $stats,
            'promo'            => $eidPromo,
            'lockedPromoCode'  => $lockedPromoCode,
            'lockedPromoTitle' => $lockedPromoTitle,
            'userHasWon'       => $userHasWon,
            'newRoundSummary'  => $newRoundSummary,   // fresh calculation for new round
        ]);
    }
}
