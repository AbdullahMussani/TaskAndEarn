<?php

namespace App\Http\Controllers\User;

use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Profit;
use App\Models\SpreadIncome;
use App\Models\Kyc;
use App\Models\TpSpinRedeem;
use App\Models\Withdraw;
use App\Models\TpDollarConversion;
use App\Models\Reward;
use App\Models\MerchantPlan;
use App\Models\Otp;
use App\Models\Merchant;
use App\Models\PioneerForm;
use App\Models\LevelBonus;
use App\Models\PurchaseCard;
use App\Models\Plan;
use Illuminate\Support\Facades\Storage;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\ReffEarning;
use App\Models\TaskView;
use Illuminate\Support\Facades\Crypt;
use App\Models\Account;
use App\Models\Promo;
use App\Models\Investment;
use App\Models\PromoUse;
use App\Models\Deposit;
use App\Models\CampaignPromo;
use Spatie\Permission\Models\Permission;
use Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use Cohensive\OEmbed\Facades\OEmbed;
use Cohensive\OEmbed\Embed;
use Session;
use Image;
use DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use App\Services\InvestPlanQualificationService;

class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:browse_user']);
    }

    public function dashboard()
    {

        $user = auth()->user();

        if ($user->created_at >= '2025-03-03 00:00:00' && $user->created_at < '2025-03-06 00:00:00') {
            if ($user->remarks != 'update-form') {
                return view('user.form');
            }
        }

        $referrals = count($this->buildReferralLevelMap(Auth::id()));
        $reffEarning = ReffEarning::where('user_id', Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id', Auth::Id())->where('status', 'approved')->sum('amount');
        $reffBonus = Reward::where('user_id', Auth::Id())->whereIn('remarks', ['referral_reward', 'card_purchase'])->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        $cardPurchase = PurchaseCard::where('user_id', Auth::Id())->sum('amount');
        $setLimit = $cardPurchase * 1.1;
        if ($user->check_balance == 0 || $user->check_balance == 1 || $user->check_balance == 2 || $user->check_balance == 3) {

            $totalWithdraw = Withdraw::where('user_id', Auth::Id())->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])->where('withdraw_method', 'task-earning')->sum(\DB::raw('amount + charges'));
            $totalExpense = $totalWithdraw + $cardPurchase;
            $remBalance = $totalEarning - $totalExpense;
            if ($remBalance < 0) {
                $adView = new TaskView();
                $adView->user_id = $user->id;
                $adView->task_id = 90;
                $adView->amount = abs($remBalance);
                $adView->status = 'approved';
                $adView->vdt = Date('Y-m-d');
                $adView->save();
                $user->balance = 0;
            } else {
                $user->balance = $remBalance;
            }
            $user->check_balance = 4;
            $user->update();
        }
        $checkWithdraw = Withdraw::where('user_id', Auth::Id())->where('status', 'approved')->first();
        $view = TaskView::where('user_id', auth()->user()->id)->where('vdt', Date('Y-m-d'))->pluck('task_id')->toArray();
        $viewTask = Task::whereIn('id', $view)->get();
        $plan = Plan::find(Auth::user()->plan);
        $cardBuy = PurchaseCard::where('user_id', $user->id)->sum('amount');
        $threeX = $cardBuy * 3;
        $threeX = $threeX + 5;


        $tasks = Task::where('status', 'active')
            ->when(!isset($checkWithdraw), function ($query) {
                $query->where('task_type', '!=', 'review');
            })
            ->when(isset($user->userPlan) && $user->userPlan->watch_videos <= 10, function ($query) {
                $query->where('duration', '>', 30);
            })
            ->when(isset($user->userPlan) && $user->userPlan->watch_videos > 10, function ($query) {
                $query->where('duration', '<', 60);
            })
            ->orderBy('task_type', 'asc')
            ->get();

        // Get all user-completed tasks
        $userTasks = TaskView::where('user_id', $user->id)->get();

        // Step 2: Check if all tasks are completed
        $allTaskIds = $tasks->pluck('id');
        $completedTaskIds = $userTasks->pluck('task_id');

        if ($completedTaskIds->intersect($allTaskIds)->count() == $allTaskIds->count()) {
            // User completed all tasks — switch to video cycle mode

            $videoTasks = Task::where('status', 'active')
                ->where('social_media', 'youtube')
                ->where('task_type', 'video')
                ->orderBy('id') // or 'task_type' if that's the order you want
                ->get();

            // Filter video tasks that the user hasn't completed in this round
            $completedVideoIds = $completedTaskIds->intersect($videoTasks->pluck('id'));

            if ($completedVideoIds->count() == $videoTasks->count()) {
                // User has completed all video tasks — reset cycle (start over)
                $completedVideoIds = collect(); // clear completed videos
            }

            // Get first uncompleted video task
            $nextVideoTask = $videoTasks->first(function ($task) use ($completedVideoIds) {
                return !$completedVideoIds->contains($task->id);
            });

            $nextTask = $nextVideoTask;
        } else {
            // Still in regular task flow
            $nextTask = $this->getCurrentTask($tasks, $userTasks);
        }

        $countTodayTasks = TaskView::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();

        $plan = $user->userPlan; // assuming relation user->userPlan
        $remainingTasks = $plan->watch_videos - $countTodayTasks;

        // avoid division by zero
        if ($plan->watch_videos > 0) {
            $percentage = min(100, ($countTodayTasks / $plan->watch_videos) * 100);
        } else {
            $percentage = 0;
        }
        $twoHoursAgo = now()->subHours(2);
        $recentWatch = TaskView::where('user_id', Auth::id())
            ->where('created_at', '>=', $twoHoursAgo)
            ->orderBy('created_at', 'desc')
            ->first();
        $recentWatches = TaskView::where('user_id', Auth::Id())
            ->where('created_at', '>=', $twoHoursAgo)
            ->count();

        if ($recentWatch) {
            $timePassed = now()->diffInSeconds($recentWatch->created_at);  // Time passed in seconds
            $remainingTime = 7200 - $timePassed; // 7200 seconds = 2 hours

            if ($remainingTime <= 0) {
            } else {
                $hours = floor($remainingTime / 3600);
                $minutes = floor(($remainingTime % 3600) / 60);
                $seconds = $remainingTime % 60;
            }
        }
        $firstDayOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastDayOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        $totalProfitLastMonth = Profit::where('user_id', Auth::Id())
            ->whereBetween('created_at', [$firstDayOfLastMonth, $lastDayOfLastMonth])
            ->sum('percentage');

        $merchant = Merchant::where('user_id', Auth::Id())->first();
        $userKyc = Kyc::where('user_id', Auth::Id())->first();


        $currentCard = PurchaseCard::where('user_id', Auth::Id())->where('plan_id', Auth::user()->plan)->first();
        $planDurationDays = $plan->expire; // Duration of the plan in days
        if (isset($currentCard)) {
            $expiryDate = Carbon::parse($currentCard->created_at)->addDays($planDurationDays);

            $remainingDays = Carbon::now()->diffInDays($expiryDate, false); // false: returns negative if expired

            if ($remainingDays <= 0) {
                $expire = "Your plan expires in 0 days";
            } else {
                $expire = "Your plan expires in $remainingDays days";
            }
        } else {
            $expire = "Your plan expires in 0 days";
        }


        $checkActiveCard = PurchaseCard::where('user_id', Auth::Id())->where('status', 'approved')->first();
        $currentCard = PurchaseCard::where('user_id', $user->id)
            ->where('plan_id', $user->plan)
            ->orderBy('created_at', 'desc')
            ->first();

        $basicCardPromo = PurchaseCard::where('user_id', Auth::id())
            ->where('status', 'expire')
            ->where('plan_id', 1)
            ->where('tp_bonus_given', false)
            ->whereDate('card_expired_at', '>', Carbon::create(2025, 7, 6))
            ->first();



        // Effective plan: Diamond Plus (plan 7) over plan 5 if both; else largest approved investment amount (not latest date).
        $investPlanQualification = app(InvestPlanQualificationService::class);
        $referenceInvestment = $investPlanQualification->qualificationReferenceInvestment((int) $user->id);

        $currentPlanId = $referenceInvestment !== null
            ? (int) $referenceInvestment->invest_plan
            : ($user->invest_plan ?? null);
        $currentPlanName = $referenceInvestment !== null
            ? (optional($referenceInvestment->investPlan)->name ?? optional($user->investPlan)->name ?? 'N/A')
            : (optional($user->investPlan)->name ?? 'N/A');

        if (\App\Services\UserEarningCapService::dashboardCapSnapshot($user->id)['atOrOverCap']) {
            \App\Services\UserEarningCapService::enforceEarningCap($user->id);
        }

        $capSnapshot = \App\Services\UserEarningCapService::dashboardCapSnapshot($user->id);
        $multiplier = $capSnapshot['multiplier'];
        $totalInvested = $capSnapshot['totalInvested'];
        $totalProfit = $capSnapshot['totalProfit'];

        $investWithdraw = Withdraw::where('user_id', $user->id)
            ->whereNotIn('withdraw_method', [
                'profit-balance',
                'level-income',
                'task-earning',
                'return',
                'eid-reward',
                'card-cashback',
            ]);

        $totalWithdrawn = $investWithdraw->sum('amount');

        if ($totalInvested > 0) {
            $totalEarningLimit = $capSnapshot['cap'];
            $totalEarned = $capSnapshot['totalEarned'];
            $remainingEarning = max($totalEarningLimit - $totalEarned, 0);
            $progress = $totalEarningLimit > 0
                ? round(($totalEarned / $totalEarningLimit) * 100, 2)
                : 0;
        } else {
            // No investment yet — hide progress and values
            $totalEarningLimit = 0;
            $totalEarned = 0;
            $remainingEarning = 0;
            $progress = 0;
        }

        $currentMonthProfit = Profit::where('user_id', $user->id)
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('percentage');

        // Rank data
        $currentRankName = $user->currentRank?->name ?? 'No Rank';

        // Total rank rewards earned
        $totalRankRewards = \App\Models\RankAchievement::where('user_id', $user->id)
            ->sum('instant_reward_amount');

        // Total withdrawn rank rewards (gross)
        $withdrawnRankRewards = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'rank-reward')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        // Remaining rank rewards balance
        $rankRewardBalance = floor((($totalRankRewards - $withdrawnRankRewards)) * 100) / 100;

        // Rank salary
        $totalRankSalary = \App\Models\RankSalary::where('user_id', $user->id)
            ->sum('salary_amount');

        // Level Income: from LevelBonus table sum minus withdrawn (pending/approved/paid)
        $totalLevelIncomeTable = LevelBonus::where('user_id', $user->id)->sum('amount');
        $withdrawnLevelIncome = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'level-income')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));
        $totalLevelIncome = floor(($totalLevelIncomeTable - $withdrawnLevelIncome) * 100) / 100;

        if (Auth::user()->hasAnyRole(['Admin', 'Verification Team', 'Customers Support'])) {
            return redirect()->route('admin.dashboard');
        } else if (Auth::user()->hasRole('Merchant')) {
            return redirect()->route('user.merchant.dashboard');
        } else if (Auth::user()->hasRole('User')) {
            $eidPromoUiActive = app(\App\Services\EidQurbanPromoService::class)->isUiActive(Auth::user());
            $showPromoLoginPopup = (bool) request()->session()->pull('user_fresh_login', false);
            $promoLoginBanners = collect();
            if ($showPromoLoginPopup) {
                $promoLoginBanners = CampaignPromo::query()
                    ->where('is_active', true)
                    ->whereNotNull('login_banner_path')
                    ->where('login_banner_path', '!=', '')
                    ->where('starts_at', '<=', now())
                    ->where('ends_at', '>=', now())
                    ->orderByDesc('id')
                    ->get();
            }

            return view('user.dashboard', get_defined_vars());
        } else {
            return redirect()->back();
        }
    }

    public function promoBanner(CampaignPromo $campaignPromo)
    {
        if (
            ! $campaignPromo->is_active ||
            empty($campaignPromo->login_banner_path) ||
            now()->lt($campaignPromo->starts_at) ||
            now()->gt($campaignPromo->ends_at)
        ) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($campaignPromo->login_banner_path)) {
            abort(404);
        }

        return Storage::disk('public')->response($campaignPromo->login_banner_path);
    }


    public function userData(Request $request)
    {
        $user = User::find(Auth::Id());
        $reffEarning = ReffEarning::where('user_id', Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id', Auth::Id())->where('status', 'approved')->sum('amount');
        $reffBonus = Reward::where('user_id', Auth::Id())->where('remarks', 'referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        $totalDeposit = Deposit::where('user_id', Auth::Id())->where('status', 'approved')->sum('amount');
        $specialUsernames = [
            'ghazala-wa157980',
            'mohammad-w176109',
            'saifee-akh186785'
        ];
        $query = Withdraw::where('user_id', $user->id)
            ->whereIn('status', ['approved', 'paid']);

        // If username is in the special list, filter by specific payment methods
        if (in_array($user->username, $specialUsernames)) {
            $query->whereIn('withdraw_method', ['profit-balance', 'level-income']);
        }

        // Total withdrawals shown in USD on dashboard: PKR rows (incl. eid-reward promo cash) must ÷270 like withdrawals.blade.php
        $totalWithdraw = (float) $query->sum(\DB::raw(
            "CASE WHEN withdraw_method = 'eid-reward' THEN (amount + charges) / 270 "
            . "WHEN currency = 'PKR' THEN (amount + charges) / 270 "
            . 'ELSE (amount + charges) END'
        ));
        // Dashboard cards are displayed in USD; convert PKR withdrawals to USD first.
        $pendingWithdraw = Withdraw::where('user_id', Auth::Id())
            ->whereIn('status', ['pending', 'proccess'])
            ->sum(\DB::raw("CASE WHEN currency = 'PKR' THEN (amount + charges) / 270 ELSE (amount + charges) END"));
        $todayEarning = TaskView::where('user_id', Auth::Id())->whereDate('created_at', Carbon::today())->where('status', 'approved')->sum('amount');
        $lvl1Reff = User::where('referral_id', $user->id)->count();
        $totalProfit = Profit::where('user_id', $user->id)->sum('profit');
        $totalLevelIncomeTable = LevelBonus::where('user_id', $user->id)->sum('amount');
        $withdrawnLevelIncome = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'level-income')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));
        $totalLevelIncome = floor(($totalLevelIncomeTable - $withdrawnLevelIncome) * 100) / 100;
        $reffReward = Reward::where('user_id', Auth::Id())->whereIn('remarks', ['referral_reward', 'card_purchase_reward'])->sum('amount');
        $cardPurchase = PurchaseCard::where('user_id', Auth::Id())->sum('amount');

        return response()->json([
            'totalLevelIncome' => $totalLevelIncome,
            'totalProfit' => $totalProfit,
            'userBalance' => $user->balance,
            'totalEarning' => $totalEarning,
            'totalDeposit' => $totalDeposit,
            'cardPurchase' => $cardPurchase,
            'totalWithdraw' => $totalWithdraw,
            'todayEarning' => $todayEarning,
            'lvl1Reff' => $lvl1Reff,
            'pendingWithdraw' => $pendingWithdraw,

            'reffEarning' => $reffEarning,
            'totalTaskEarning' => $totalTaskEarning,
            'totalViews' => auth()->user()->clicks->count(),
            'todayViews' => $todayEarning,
            'reffReward' => $reffReward,

        ]);
    }


    private function getCurrentTask($tasks, $userTasks)
    {
        // 1. Return the first incomplete task
        foreach ($tasks as $task) {
            if (!$userTasks->contains('task_id', $task->id)) {
                return $task;
            }
        }

        // 2. All tasks completed, so repeat YouTube video tasks — but cycle through them
        $youtubeVideoTasks = $tasks->filter(function ($task) {
            return $task->social_media === 'youtube' && $task->task_type === 'video';
        })->values(); // reindex for consistent access

        if ($youtubeVideoTasks->isEmpty()) {
            return null; // no fallback tasks exist
        }

        // Get the last shown YouTube video task from somewhere (e.g. session, user meta, DB)
        $lastTaskId = session('last_youtube_task_id'); // example using session

        // Find index of last shown task
        $lastIndex = $youtubeVideoTasks->search(function ($task) use ($lastTaskId) {
            return $task->id === $lastTaskId;
        });

        // Determine the next index (wrap around if needed)
        $nextIndex = is_int($lastIndex) ? ($lastIndex + 1) % $youtubeVideoTasks->count() : 0;

        $nextTask = $youtubeVideoTasks[$nextIndex];

        // Store the current task ID for next call
        session(['last_youtube_task_id' => $nextTask->id]);

        return $nextTask;
    }


    private function getNextTask($currentTask, $userTasks)
    {
        $tasks = Task::where('status', 'active')->get();
        $currentTaskIndex = $tasks->pluck('id')->search($currentTask->id);

        if ($currentTaskIndex !== false && $currentTaskIndex < $tasks->count() - 1) {
            $nextTask = $tasks[$currentTaskIndex + 1];
            if (!$userTasks->contains('task_id', $nextTask->id)) {
                return $nextTask;
            }
        }

        return null;
    }

    public function profile()
    {
        $accounts = Account::where('user_id', Auth::Id())->where('status', 'active')->get();
        $countries = DB::table('countries')->get();
        $userkyc = Kyc::where('user_id', Auth::Id())->first();
        return view('user.profile', get_defined_vars());
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = User::find(Auth::Id());

        if (Hash::check($request->old_password, $user->password)) {
            $user->fill([
                'password' => Hash::make($request->password)
            ])->save();

            return redirect()->route('user.profile')->with('message', 'Password Change Successfully');
        } else {
            return redirect()->route('user.profile')->with('error', 'Old password does not match!');
        }
    }

    public function getUserAccount($id)
    {
        $paymentMethod = Account::find($id);
        return response()->json([
            'account_type' => $paymentMethod->account_type ?? '',
            'bank_name' => $paymentMethod->bank_name ?? '',
            'account_title' => $paymentMethod->account_title,
            'account_number' => $paymentMethod->account_number,
        ]);
    }


    public function upgradePlan($plan)
    {
        $plan = Plan::where('title', $plan)->first();
        return view('user.upgrade-plan', get_defined_vars());
    }

    // public function purchasePlan(Request $request, $id)
    // {
    //     return redirect()->back()->with('error', 'Contact with support.');


    //     $request->validate([
    //         'payment_method' => ['required', 'string', 'max:255'],
    //     ]);


    //     $userPlan = Plan::find($id);
    //     if ($id == 15) {
    //         return redirect()->back()->with('error', 'Contact with support.');
    //     }
    //     $user = User::find(Auth::Id());
    //     if (in_array($userPlan->id, [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15])) {
    //         return redirect()->back()->with('error', '');
    //     }

    //     $amount = $userPlan->amount;
    //     if ($request->payment_method == 'deposit') {
    //         if ($amount > $user->total_deposits) {
    //             return redirect()->back()->with('error', 'Your deposit amount is not enough to purchase this card.');
    //         }
    //         $user->total_deposits -= $amount;
    //         $user->plan = $userPlan->id;
    //     } else if ($request->payment_method == 'tpbalance') {

    //         if ($amount > $user->tp_balance) {
    //             return redirect()->back()->with('error', 'Your TP Balance amount is not enough to purchase this card.');
    //         }
    //         $user->tp_balance -= $amount;
    //         $user->plan = $userPlan->id;
    //     } else {
    //         return redirect()->back();
    //     }

    //     $transaction = new PurchaseCard();
    //     $transaction->user_id = $user->id;
    //     $transaction->payment_method = $request->payment_method;
    //     $transaction->trx = getTrx();
    //     $transaction->plan_id = $userPlan->id;
    //     $transaction->currency = 'USD';
    //     $transaction->earning_limit = $amount * 2;
    //     $transaction->amount = $amount;
    //     $transaction->status = 'approved';
    //     $transaction->save();
    //     $user->update();
    //     //  Basic card promo
    //     $basicCardPromo = PurchaseCard::where('user_id', Auth::id())
    //         ->where('status', 'expire')
    //         ->where('plan_id', 1)
    //         ->where('tp_bonus_given', false)
    //         ->whereDate('card_expired_at', '>', Carbon::create(2025, 7, 6))
    //         ->first();
    //     if ($basicCardPromo && now()->diffInDays($basicCardPromo->card_expired_at) <= 7 &&  $transaction->plan_id > 2) {
    //         // Reward 500 TP
    //         $user->tp_points += 100;
    //         $user->reward_tasks += 5;
    //         $user->update();

    //         $basicCardPromo->tp_bonus_given = true;
    //         $basicCardPromo->update();

    //         $rewards = new Reward();
    //         $rewards->user_id = $user->id;
    //         $rewards->trx = getTrx();
    //         $rewards->amount = 0;
    //         $rewards->detail = '200TP + 5 Extra Tasks';
    //         $rewards->remarks = 'basic_card_expire_promo';
    //         $rewards->save();
    //     }

    //     // above basic card purchase bonus
    //     if ($transaction->plan_id >= 2) {
    //         $user->tp_points += 500;
    //         $user->update();

    //         $rewards = new Reward();
    //         $rewards->user_id = $user->id;
    //         $rewards->trx = getTrx();
    //         $rewards->amount = 0;
    //         $rewards->detail = '500TP reward on card purchase';
    //         $rewards->remarks = 'basic_card_above_purcase_bonus';
    //         $rewards->save();
    //     }
    //     //    Reward Setting 
    //     if (isset($user->referral_id)) {
    //         $lvl1 = User::find($user->referral_id);
    //         if (isset($lvl1)) {
    //             $plan1 = Plan::find($lvl1->plan);
    //             if (isset($plan1) && $plan1->lvl1 > 0) {
    //                 $per = $amount * ($plan1->lvl1 / 100);
    //                 $addEarning = new ReffEarning();
    //                 $addEarning->user_id = $lvl1->id;
    //                 $addEarning->from = $user->id;
    //                 $addEarning->level = 1;
    //                 $addEarning->remarks = 'card-purchase';
    //                 $addEarning->task_id = $plan1->id;
    //                 $addEarning->percentage = $plan1->lvl1;
    //                 $addEarning->amount = $per;
    //                 $addEarning->save();
    //                 $lvl1->total_earning += $per;
    //                 $lvl1->balance += $per;
    //                 $lvl1->referral_income += $per;
    //                 $lvl1->total_task_earning += $per;
    //                 $lvl1->update();
    //             }
    //             if (isset($lvl1->referral_id)) {
    //                 $lvl2 = User::find($lvl1->referral_id);
    //                 if (isset($lvl2)) {
    //                     $plan2 = Plan::find($lvl2->plan);
    //                     if (isset($plan2) && $plan2->lvl2 > 0) {
    //                         $per =  $amount * ($plan2->lvl2 / 100);
    //                         $addEarning = new ReffEarning();
    //                         $addEarning->user_id = $lvl2->id;
    //                         $addEarning->from = $user->id;
    //                         $addEarning->level = 2;
    //                         $addEarning->remarks = 'card-purchase';
    //                         $addEarning->task_id = $plan2->id;
    //                         $addEarning->percentage = $plan2->lvl2;
    //                         $addEarning->amount = $per;
    //                         $addEarning->save();
    //                         $lvl2->total_earning += $per;
    //                         $lvl2->balance += $per;
    //                         $lvl2->referral_income += $per;
    //                         $lvl2->total_task_earning += $per;
    //                         $lvl2->update();
    //                     }
    //                     if (isset($lvl2->referral_id)) {
    //                         $lvl3 = User::find($lvl2->referral_id);
    //                         if (isset($lvl3)) {
    //                             $plan3 = Plan::find($lvl3->plan);
    //                             if (isset($plan3) && $plan3->lvl3 > 0) {
    //                                 $per =  $amount * ($plan3->lvl3 / 100);
    //                                 $addEarning = new ReffEarning();
    //                                 $addEarning->user_id = $lvl3->id;
    //                                 $addEarning->from = $user->id;
    //                                 $addEarning->level = 3;
    //                                 $addEarning->remarks = 'card-purchase';
    //                                 $addEarning->task_id = $plan3->id;
    //                                 $addEarning->percentage = $plan3->lvl3;
    //                                 $addEarning->amount = $per;
    //                                 $addEarning->save();
    //                                 $lvl3->total_earning += $per;
    //                                 $lvl3->balance += $per;
    //                                 $lvl3->referral_income += $per;
    //                                 $lvl3->total_task_earning += $per;
    //                                 $lvl3->update();
    //                             }
    //                         }
    //                     }
    //                 }
    //             }
    //         }
    //     }




    //     sendMail([

    //         'view' => 'mail.card-purchase',
    //         'to' => $user->email,
    //         'name' => $user->name,
    //         'subject' => 'Card purchase at ' . env('APP_NAME'),
    //         'data' => [
    //             'id' => $user->id,
    //             'name' => $user->name,
    //             'email' => $user->email,
    //             'planName' => $userPlan->title ?? 'n/a',
    //             'planAmount' => $userPlan->amount ?? 'n/a',
    //             'taskLimit' => $userPlan->watch_videos ?? 'n/a',
    //             'date' =>  Carbon::now()->format('l, F j, Y'),
    //         ]
    //     ]);
    //     Session::flash('message', 'Congratulation! Your account upgrade to ' . $userPlan->title);
    //     return redirect()->route('user.dashboard')->with('message', 'Congratulation! Your account upgrade to ' . $userPlan->title);
    // }

    public function purchasePlan(Request $request, $id)
    {
        // Validation
        $request->validate([
            'payment_method' => ['required', 'string', 'max:255'],
            'amount' => 'required|numeric|min:1',
            'trans_id' => ['nullable', 'string', 'max:255'],
            'attachment' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'tx_hash' => ['nullable', 'string', 'max:255'],
            'wallet_address_used' => ['nullable', 'string', 'max:255'],
        ]);

        $userPlan = Plan::find($id);

        if (!$userPlan) {
            return redirect()->back()->with('error', 'Plan not found.');
        }

        $user = User::find(Auth::Id());

        // ✅ Block old plans (1-24) - Only allow 25-29
        if ($userPlan->id < 25 || $userPlan->id > 29) {
            return redirect()->back()->with('error', 'This plan is not available for purchase.');
        }

        // ✅ Check if user already has an active card (pending or approved)
        $hasActiveCard = PurchaseCard::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved'])
            ->exists();

        if ($hasActiveCard) {
            return redirect()->back()->with('error', 'You already have an active card. Please wait until it expires before purchasing a new one.');
        }

        $amount = $request->amount;

        // Detect Web3 payment
        $isWeb3Payment = $request->has('tx_hash') && $request->payment_method === 'usdt-wallet';

        // Determine transaction ID
        if ($isWeb3Payment) {
            $transId = str_replace(' ', '', $request->tx_hash);
        } else {
            if (!$request->trans_id) {
                return redirect()->back()->with('error', 'Transaction ID is required');
            }
            $transId = str_replace(' ', '', $request->trans_id);
        }

        // Initialize verification result
        $verificationResult = null;

        // Verify Web3 payment BEFORE creating card purchase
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

                    \Log::warning('Card Web3 verification failed', [
                        'tx_hash' => $request->tx_hash,
                        'error' => $result['error'] ?? 'Unknown error',
                        'user_id' => Auth::id()
                    ]);

                    return redirect()->back()->with('error', 'Payment verification failed: ' . ($result['error'] ?? 'Transaction could not be verified on blockchain.'));
                }

                // Store successful verification for linking after card purchase creation
                $verificationResult = $result;

                \Log::info('Card Web3 verification successful', [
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

                \Log::error('Card Web3 verification service error', [
                    'tx_hash' => $request->tx_hash,
                    'error' => $e->getMessage()
                ]);

                return redirect()->back()->with('error', 'Payment verification error. Please try again or contact support.');
            }
        }

        // ✅ Upload Payment Proof (only for non-Web3) - store in DB
        $attachmentData = null;
        $attachmentMime = null;
        $attachmentName = null;
        if ($request->hasFile('attachment')) {
            try {
                $image = $request->file('attachment');
                $contents = file_get_contents($image->getRealPath());
                $attachmentData = base64_encode($contents);
                $attachmentMime = $image->getClientMimeType();
                $attachmentName = $image->getClientOriginalName();
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to upload attachment: ' . $e->getMessage());
            }
        }

        // ✅ Create Purchase Card Entry
        try {
            $transaction = new PurchaseCard();
            $transaction->user_id = $user->id;
            $transaction->payment_method = $request->payment_method;
            $transaction->trx = getTrx();
            $transaction->plan_id = $userPlan->id;
            $transaction->currency = 'USD';
            $transaction->earning_limit = $amount * 2;
            $transaction->amount = $amount;
            $transaction->trans_id = $transId;
            $transaction->attachment_data = $attachmentData;
            $transaction->attachment_mime = $attachmentMime;
            $transaction->attachment = $attachmentName;

            // Auto-approve verified Web3 payments
            if ($isWeb3Payment && isset($verificationResult)) {
                $transaction->status = 'approved';
                $transaction->action_by = 'Blockchain Verified';
                $transaction->action_date = \Carbon\Carbon::now();
            } else {
                $transaction->status = 'pending'; // ✅ Admin approval required for non-Web3
            }
            $transaction->save();

            // Auto-approve logic: update user plan immediately for verified Web3 payments
            if ($isWeb3Payment && isset($verificationResult) && $transaction->status === 'approved') {
                $user->plan = $userPlan->id;
                $user->save();

                \Log::info('Card purchase auto-approved', [
                    'card_id' => $transaction->id,
                    'user_id' => $user->id,
                    'plan_id' => $userPlan->id
                ]);

                // Distribute team bonuses (ReffEarning) for card purchase
                if (isset($user->referral_id)) {
                    // Level 1
                    $lvl1 = User::find($user->referral_id);
                    if (isset($lvl1)) {
                        // Check if upline has valid plan (25-29)
                        if (!$lvl1->plan || $lvl1->plan < 25 || $lvl1->plan > 29) {
                            \Log::info('Card purchase team bonus chain broken at L1', [
                                'upline_id' => $lvl1->id,
                                'upline_plan' => $lvl1->plan
                            ]);
                            // Break the chain - no bonuses for this level or below
                            return;
                        }

                        $plan1 = Plan::find($lvl1->plan);
                        if (isset($plan1) && $plan1->lvl1 > 0) {
                            $per = $amount * ($plan1->lvl1 / 100);
                            $addEarning = new ReffEarning();
                            $addEarning->user_id = $lvl1->id;
                            $addEarning->from = $user->id;
                            $addEarning->level = 1;
                            $addEarning->remarks = 'card-purchase';
                            $addEarning->task_id = $plan1->id;
                            $addEarning->percentage = $plan1->lvl1;
                            $addEarning->amount = $per;
                            $addEarning->save();

                            // Only update total_earning
                            $lvl1->total_earning += $per;
                            $lvl1->update();

                            \Log::info('Card purchase team bonus L1', [
                                'upline_id' => $lvl1->id,
                                'amount' => $per
                            ]);
                        }

                        // Level 2
                        if (isset($lvl1->referral_id)) {
                            $lvl2 = User::find($lvl1->referral_id);
                            if (isset($lvl2)) {
                                // Check if upline has valid plan (25-29)
                                if (!$lvl2->plan || $lvl2->plan < 25 || $lvl2->plan > 29) {
                                    \Log::info('Card purchase team bonus chain broken at L2', [
                                        'upline_id' => $lvl2->id,
                                        'upline_plan' => $lvl2->plan
                                    ]);
                                    // Break the chain
                                    return;
                                }

                                $plan2 = Plan::find($lvl2->plan);
                                if (isset($plan2) && $plan2->lvl2 > 0) {
                                    $per = $amount * ($plan2->lvl2 / 100);
                                    $addEarning = new ReffEarning();
                                    $addEarning->user_id = $lvl2->id;
                                    $addEarning->from = $user->id;
                                    $addEarning->level = 2;
                                    $addEarning->remarks = 'card-purchase';
                                    $addEarning->task_id = $plan2->id;
                                    $addEarning->percentage = $plan2->lvl2;
                                    $addEarning->amount = $per;
                                    $addEarning->save();

                                    // Only update total_earning
                                    $lvl2->total_earning += $per;
                                    $lvl2->update();

                                    \Log::info('Card purchase team bonus L2', [
                                        'upline_id' => $lvl2->id,
                                        'amount' => $per
                                    ]);
                                }

                                // Level 3
                                if (isset($lvl2->referral_id)) {
                                    $lvl3 = User::find($lvl2->referral_id);
                                    if (isset($lvl3)) {
                                        // Check if upline has valid plan (25-29)
                                        if (!$lvl3->plan || $lvl3->plan < 25 || $lvl3->plan > 29) {
                                            \Log::info('Card purchase team bonus chain broken at L3', [
                                                'upline_id' => $lvl3->id,
                                                'upline_plan' => $lvl3->plan
                                            ]);
                                            // Break the chain
                                            return;
                                        }

                                        $plan3 = Plan::find($lvl3->plan);
                                        if (isset($plan3) && $plan3->lvl3 > 0) {
                                            $per = $amount * ($plan3->lvl3 / 100);
                                            $addEarning = new ReffEarning();
                                            $addEarning->user_id = $lvl3->id;
                                            $addEarning->from = $user->id;
                                            $addEarning->level = 3;
                                            $addEarning->remarks = 'card-purchase';
                                            $addEarning->task_id = $plan3->id;
                                            $addEarning->percentage = $plan3->lvl3;
                                            $addEarning->amount = $per;
                                            $addEarning->save();

                                            // Only update total_earning
                                            $lvl3->total_earning += $per;
                                            $lvl3->update();

                                            \Log::info('Card purchase team bonus L3', [
                                                'upline_id' => $lvl3->id,
                                                'amount' => $per
                                            ]);
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }

            // Create transaction log for successful Web3 payment
            if ($isWeb3Payment && isset($verificationResult)) {
                \App\Models\TransactionLog::create([
                    'user_id' => Auth::id(),
                    'investment_id' => null, // Card purchases don't go in investments
                    'card_id' => $transaction->id, // Link to card purchase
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

            return redirect()->route('user.cards')->with('message', 'Card purchase request submitted successfully! Waiting for admin approval.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to save purchase: ' . $e->getMessage());
        }
    }


    public function avatarUpdate(Request $request)
    {
        $request->validate([
            'avatar' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = User::find(Auth::id());

        // If user uploaded an image
        if ($request->hasFile('avatar')) {

            $image = $request->file('avatar');

            // Convert to BASE64
            $imageData = base64_encode(file_get_contents($image));

            // Save Base64 to DB
            $user->avatar = $imageData;
            $user->save();
        } else {
            $user->save();
        }

        return redirect()->route('user.profile')->with('message', 'Profile Image Updated Successfully');
    }


    public function purchase($plan)
    {
        return redirect()->route('user.upgrade.plan', $plan);
    }

    public function cards()
    {
        // Fetch plans with ID between 25-29 (excluding demo and networker)
        $plans = Plan::whereBetween('id', [25, 29])
            ->whereNotIn('title', ['demo', 'Demo', 'Networker'])
            ->get();

        // Get active card (pending or approved) if exists
        $activeCard = PurchaseCard::where('user_id', Auth::id())
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        return view('user.cards', get_defined_vars());
    }


    public function userLoginAdmin()
    {
        if (session()->get('back_to_admin')) {
            $adminid = session()->get('Admin_Id');
            session()->put('back_to_admin', false);

            Session::remove('adminUserType');
            Session::remove('adminUserObj');

            \Auth::loginUsingId(User::where('id', $adminid)->first()->id);

            return redirect()->route('admin.users');
        }
    }

    public function pioneerAchiver(Request $request)
    {
        $check = PioneerForm::where('user_id', Auth::Id())->first();
        if (isset($check)) {
            return redirect()->back()->with('error', 'You Already Register');
        }

        $newUser = new PioneerForm();
        $newUser->user_id = Auth::Id();
        $newUser->full_name = $request->name;
        $newUser->contact_number = $request->contact_number;
        $newUser->identity_number = $request->identity_number;
        $newUser->country = $request->country;
        $newUser->state = $request->state;
        $newUser->address = $request->address;
        $newUser->save();
        return redirect()->route('user.dashboard')->with('message', 'Your Detail Submited Successfully!');
    }
    public function userSpreadIncome()
    {
        $user = Auth::user();

        /* ===============================
        | FETCH SPREAD INCOMES
        =============================== */
        $spreadIncomes = SpreadIncome::where('user_id', $user->id)
            ->with(['fromUser'])
            ->orderBy('created_at', 'desc')
            ->orderBy('level', 'asc')
            ->get();

        /* ===============================
        | TOTALS
        =============================== */
        $totalSpreadIncomeRaw = $spreadIncomes->sum('amount');
        $totalSpreadIncome = floor($totalSpreadIncomeRaw * 100) / 100;

        $withdrawSpread = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'spread-income')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        $remainingSpreadRaw = $totalSpreadIncomeRaw - $withdrawSpread;
        $remainingSpread = floor($remainingSpreadRaw * 100) / 100;
        if ($remainingSpread < 0)
            $remainingSpread = 0;

        /* ===============================
        | SPREAD % CONFIG (DIAMOND PLAN)
        =============================== */
        $spreadPercentages = [
            1 => 4,
            2 => 3,
            3 => 2,
            4 => 1,
            5 => 1,
            6 => 1,
            7 => 1,
            8 => 1,
            9 => 0.5,
            10 => 0.5,
        ];

        /* ===============================
        | PRE-LOOP: shared instances
        =============================== */
        $cutoffDate         = Carbon::parse('2025-12-01')->startOfDay();
        $investPlanQualification = app(InvestPlanQualificationService::class);

        $spreadData = collect();

        foreach ($spreadIncomes as $spread) {

            /* ---------- LEVEL (FROM SPREAD TABLE – FINAL SOURCE) ---------- */
            $level = (int) $spread->level;
            $level = $level > 0 ? $level : 1; // safety

            $percentage = $spreadPercentages[$level] ?? 0;

            /* ---------- INVESTMENT ---------- */
            $investment = Investment::find($spread->invest_id);

            /* ---------- DAILY PROFIT (DISPLAY ONLY) ---------- */
            $dailyProfit = 0;

            if ($investment) {

                $planId = (int) (
                    $investment->invest_plan
                    ?? $investment->plan_id
                    ?? $investment->plan
                    ?? 0
                );

                $downlineUserId = (int) $investment->user_id;

                // Tiered plans (Bronze–Platinum, Diamond Plus) → ROI by unlocked level
                if ($investPlanQualification->definitionForInvestPlan($planId) !== null
                    && $investPlanQualification->hasPlanActivation($downlineUserId, $planId)) {

                    $highestUnlocked = $investPlanQualification->highestUnlockedLevelForPlan($downlineUserId, $planId);
                    $unlockLevel = max(1, (int) $highestUnlocked);
                    $dailyPercentage = $investPlanQualification->dailyRoiPercentForLevel($planId, $unlockLevel) ?? 0.5;

                } elseif ($planId === 6) {
                    // Plan 6 = special 1.67%
                    $dailyPercentage = 1.67;

                } else {
                    // All other plans: use created_at (same as DailyProfitService)
                    $createdDate = Carbon::parse($investment->created_at);

                    if ($createdDate->greaterThanOrEqualTo($cutoffDate)) {
                        $dailyPercentage = 0.83; // 25/30 ≈ 0.8333 rounded
                    } else {
                        $dailyPercentage = 0.4;
                    }
                }

                $dailyProfit = round(
                    $investment->amount * ($dailyPercentage / 100),
                    2  // matches DailyProfitService::run() precision exactly
                );
            }

            /* ---------- FINAL ROW ---------- */
            $spreadData->push([
                'from_user' => optional($spread->fromUser)->username ?? 'Unknown',
                'level' => $level,
                'trx' => optional($investment)->trx ?? '-',
                'invest_amount' => optional($investment)->amount ?? 0,
                'daily_profit' => $dailyProfit,
                'percentage' => $percentage,
                'amount' => $spread->amount,
                'date' => $spread->created_at->format('d M Y H:i'),
                'date_ts' => $spread->created_at ? $spread->created_at->timestamp : 0,
            ]);
        }

        return view('user.logs.spread-income', compact(
            'spreadData',
            'totalSpreadIncome',
            'withdrawSpread',
            'remainingSpread'
        ));
    }

    // user earnings logs
    public function userProfit()
    {
        $profits = Profit::where('user_id', Auth::Id())->get();
        $withdrawProfit = Withdraw::where('user_id', Auth::Id())->where('withdraw_method', 'profit-balance')->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])->sum(\DB::raw('amount + charges'));
        return view('user.logs.profit', get_defined_vars());
    }

    public function levelIncome()
    {
        $levelIncome = LevelBonus::where('user_id', Auth::Id())->with('fromUser')->get();
        $withdrawProfit = Withdraw::where('user_id', Auth::Id())->where('withdraw_method', 'level-income')->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])->sum(\DB::raw('amount + charges'));
        $totalLevelIncome = $levelIncome->sum('amount');
        $remainingLevelIncome = floor(($totalLevelIncome - $withdrawProfit) * 100) / 100;
        return view('user.logs.level-income', get_defined_vars());
    }

    public function teamBonus()
    {
        $teamBonus = ReffEarning::where('user_id', Auth::Id())
            ->whereBetween('task_id', [25, 29])
            ->get();
        return view('user.logs.team-bonus', get_defined_vars());
    }

    public function cardPurchase()
    {
        $balancePurchase = PurchaseCard::where('payment_method', 'balance')->where('user_id', Auth::Id())->sum('amount');
        $depositPurchase = PurchaseCard::where('payment_method', 'deposit')->where('user_id', Auth::Id())->sum('amount');
        $walletPurchase = PurchaseCard::where('payment_method', 'wallet-balance')->where('user_id', Auth::Id())->sum('amount');
        $paymentMethods = Account::where('user_id', Auth::Id())->get();
        $cardPurchase = PurchaseCard::where('user_id', Auth::Id())->orderBy('created_at', 'asc')->get();
        return view('user.logs.card-purchase', get_defined_vars());
    }

    public function lastMonthProfit()
    {
        $firstDayOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastDayOfLastMonth = Carbon::now()->subMonth()->endOfMonth();

        $lastProfit = Profit::where('user_id', Auth::Id())
            ->whereBetween('created_at', [$firstDayOfLastMonth, $lastDayOfLastMonth])
            ->get();
        return view('user.logs.last-month-profit', get_defined_vars());
    }

    public function referrals()
    {
        $referrals = Referral::where('parent_id', Auth::Id())->get();

        $lvl1 = Referral::where('parent_id', Auth::Id())->where('level', 'level1')->count();
        $lvl2 = Referral::where('parent_id', Auth::Id())->where('level', 'level2')->count();
        $lvl3 = Referral::where('parent_id', Auth::Id())->where('level', 'level3')->count();
        $reffEarning = Reward::where('user_id', Auth::Id())->where('remarks', 'referral_reward')->sum('amount');
        $fiveReffReward = User::where('referral_id', Auth::Id())->whereDate('created_at', '<', '2025-02-15')->count();
        $tenReffReward = User::where('referral_id', Auth::Id())->whereDate('created_at', '>=', '2025-02-15')->count();
        $lvl1Id = Referral::where('parent_id', Auth::Id())->where('level', 'level1')->pluck('child_id');
        $lvl2Id = Referral::where('parent_id', Auth::Id())->where('level', 'level2')->pluck('child_id');
        $lvl3Id = Referral::where('parent_id', Auth::Id())->where('level', 'level3')->pluck('child_id');
        $lvl1Invest = Investment::whereIn("user_id", $lvl1Id)->where('status', 'approved')->sum('amount');
        $lvl2Invest = Investment::whereIn("user_id", $lvl2Id)->where('status', 'approved')->sum('amount');
        $lvl3Invest = Investment::whereIn("user_id", $lvl3Id)->where('status', 'approved')->sum('amount');
        return view('user.referral', get_defined_vars());
    }

    // public function referralsAjax()
    // {
    //     try {

    //         \Log::info("🔥 referralsAjax called by user: " . Auth::id());

    //         $userId = Auth::id();

    //         $lvl1 = Referral::where('parent_id', $userId)->pluck('child_id')->toArray();
    //         $lvl2 = !empty($lvl1) ? Referral::whereIn('parent_id', $lvl1)->pluck('child_id')->toArray() : [];
    //         $lvl3 = !empty($lvl2) ? Referral::whereIn('parent_id', $lvl2)->pluck('child_id')->toArray() : [];

    //         $all = collect([]);

    //         foreach ($lvl1 as $id) $all->push(['id' => $id, 'level' => 1]);
    //         foreach ($lvl2 as $id) $all->push(['id' => $id, 'level' => 2]);
    //         foreach ($lvl3 as $id) $all->push(['id' => $id, 'level' => 3]);

    //         if ($all->isEmpty()) {
    //             return response()->json([
    //                 "data" => [],
    //                 "recordsTotal" => 0,
    //                 "recordsFiltered" => 0
    //             ]);
    //         }

    //         $ids = $all->pluck('id')->toArray();

    //         $cardData = DB::table('purchase_cards')
    //             ->select('user_id', DB::raw('COUNT(*) as total_card_entries'), DB::raw('SUM(amount) as total_card_amount'))
    //             ->groupBy('user_id');

    //         $investData = DB::table('investments')
    //             ->select('user_id', DB::raw('SUM(amount) as total_approved_investment'))
    //             ->where('status', 'approved')
    //             ->groupBy('user_id');

    //         $referrals = User::whereIn('users.id', $ids)
    //             ->leftJoin('kycs as kyc', 'users.id', '=', 'kyc.user_id')
    //             ->leftJoin('plans as p', 'users.plan', '=', 'p.id')
    //             ->leftJoinSub($investData, 'inv', fn($q) => $q->on('users.id', '=', 'inv.user_id'))
    //             ->leftJoinSub($cardData, 'card_stats', fn($q) => $q->on('users.id', '=', 'card_stats.user_id'))
    //             ->leftJoin('task_views as tv', function ($q) {
    //                 $q->on('users.id', '=', 'tv.user_id')->whereDate('tv.created_at', today());
    //             })
    //             ->select(
    //                 'users.id',
    //                 'users.username',
    //                 'users.email',
    //                 'users.created_at',
    //                 'kyc.phone_number',
    //                 'kyc.status as kyc_status',
    //                 'p.title as plan_name',
    //                 DB::raw('SUM(tv.amount) as today_earning'),
    //                 DB::raw('COALESCE(inv.total_approved_investment, 0) as total_investment'),
    //                 DB::raw('COALESCE(card_stats.total_card_entries, 0) as total_card_entries'),
    //                 DB::raw('COALESCE(card_stats.total_card_amount, 0) as total_card_amount')
    //             )
    //             ->groupBy(
    //                 'users.id',
    //                 'users.username',
    //                 'users.email',
    //                 'users.created_at',
    //                 'p.title',
    //                 'kyc.phone_number',
    //                 'kyc.status',
    //                 'inv.total_approved_investment',
    //                 'card_stats.total_card_entries',
    //                 'card_stats.total_card_amount'
    //             )

    //             ->get();

    //         // LEVEL SAFE CHECK
    //         $referrals->transform(function ($row) use ($all) {
    //             $levelData = $all->firstWhere('id', $row->id);
    //             $row->level = $levelData['level'] ?? 0;
    //             return $row;
    //         });

    //         \Log::info("🔥 Total referrals returned: " . $referrals->count());

    //         return datatables()->of($referrals)
    //             ->addIndexColumn()
    //             ->addColumn('phoneno', fn($r) => $r->phone_number ?? 'N/A')
    //             ->addColumn('userplan', fn($r) => $r->plan_name ?? 'No Plan')
    //             ->addColumn('todayEarning', fn($r) => number_format($r->today_earning ?? 0, 4))
    //             ->addColumn('userkyc', fn($r) => $r->kyc_status ?? 'Not Submitted')
    //             ->addColumn('totalInvestment', fn($r) => number_format($r->total_investment ?? 0, 2))
    //             ->addColumn('totalCardsBought', fn($r) => $r->total_card_entries ?? 0)
    //             ->addColumn('totalCardAmount', fn($r) => number_format($r->total_card_amount ?? 0, 2))
    //             ->addColumn('level', fn($r) => "Level " . $r->level)
    //             ->addColumn('created_at', fn($r) => $r->created_at->format('Y-m-d'))
    //             ->rawColumns(['level'])
    //             ->make(true);
    //     } catch (\Exception $e) {

    //         \Log::error("❌ referralsAjax error: " . $e->getMessage());

    //         return response()->json([
    //             'error' => $e->getMessage(),
    //             'line' => $e->getLine(),
    //             'file' => $e->getFile(),
    //         ], 500);
    //     }
    // }


    public function referralsAjax()
    {
        try {
            \Log::info("🔥 referralsAjax called by user: " . Auth::id());

            $userId = Auth::id();
            $maxLevel = 10;
            // ✅ Level filter from dropdown (1–10)
            $filterLevel = request()->filled('level')
                ? (int) request()->level
                : null;

            // ✅ cache immediate parent results to reduce queries
            $immediateParentCache = [];

            $getImmediateParent = function ($childId) use (&$immediateParentCache) {
                if (isset($immediateParentCache[$childId])) {
                    return $immediateParentCache[$childId];
                }

                $parents = Referral::where('child_id', $childId)
                    ->pluck('parent_id')
                    ->unique()
                    ->values()
                    ->toArray();

                if (empty($parents)) {
                    return $immediateParentCache[$childId] = null;
                }

                if (count($parents) === 1) {
                    return $immediateParentCache[$childId] = $parents[0];
                }

                // If a parent is ancestor of another parent, it's NOT immediate
                // Get all relations between parent candidates in ONE query
                $pairs = Referral::whereIn('parent_id', $parents)
                    ->whereIn('child_id', $parents)
                    ->get(['parent_id', 'child_id']);

                $isAncestor = [];
                foreach ($pairs as $p) {
                    $isAncestor[(int) $p->parent_id] = true; // means parent_id is above someone else
                }

                // Immediate parent = the parent that is NOT ancestor of any other parent candidate
                foreach ($parents as $p) {
                    if (!isset($isAncestor[(int) $p])) {
                        return $immediateParentCache[$childId] = (int) $p;
                    }
                }

                // fallback (data messy)
                return $immediateParentCache[$childId] = (int) $parents[0];
            };

            // ✅ Build levels up to 10 using DIRECT edges only
            $levelMap = []; // [child_id => level]
            $currentParents = [$userId];

            for ($lvl = 1; $lvl <= $maxLevel; $lvl++) {

                if (empty($currentParents))
                    break;

                $candidateChildren = Referral::whereIn('parent_id', $currentParents)
                    ->pluck('child_id')
                    ->unique()
                    ->toArray();

                if (empty($candidateChildren))
                    break;

                $nextParents = [];

                foreach ($candidateChildren as $childId) {

                    // keep each child only once (smallest level)
                    if (isset($levelMap[$childId]))
                        continue;

                    $immediateParent = $getImmediateParent($childId);

                    // ✅ Only accept if this child's immediate parent is in currentParents
                    if ($immediateParent && in_array($immediateParent, $currentParents)) {
                        $levelMap[$childId] = $lvl;
                        $nextParents[] = $childId;
                    }
                }

                $currentParents = array_values(array_unique($nextParents));
            }

            if (empty($levelMap)) {
                return response()->json([
                    "draw" => (int) request('draw'),
                    "recordsTotal" => 0,
                    "recordsFiltered" => 0,
                    "data" => [],
                ]);
            }

            $ids = array_keys($levelMap);

            // ✅ Gift-only star for referral rows:
            // show star if user has approved GIFT investment AND NO approved REAL investment
            // (same rule as navbar in layouts/user.blade.php)
            $giftUserIds = DB::table('investments')
                ->whereIn('user_id', $ids)
                ->where('status', 'approved')
                ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['gift'])
                ->distinct()
                ->pluck('user_id')
                ->map(fn ($v) => (int) $v)
                ->all();

            $realUserIds = DB::table('investments')
                ->whereIn('user_id', $ids)
                ->where('status', 'approved')
                ->whereRaw('LOWER(TRIM(invest_type)) = ?', ['real'])
                ->distinct()
                ->pluck('user_id')
                ->map(fn ($v) => (int) $v)
                ->all();

            $giftUserIdSet = array_flip($giftUserIds);
            $realUserIdSet = array_flip($realUserIds);

            // Admin "login as user" — show per-type investment breakdown
            $isAdminViewingUser = (bool) session('back_to_admin') && (bool) session('Admin_Id');

            // ---- your existing sub queries ----
            $cardData = DB::table('purchase_cards')
                ->select('user_id', DB::raw('COUNT(*) as total_card_entries'), DB::raw('SUM(amount) as total_card_amount'))
                ->groupBy('user_id');

            $investData = DB::table('investments')
                ->select('user_id', DB::raw('SUM(amount) as total_approved_investment'))
                ->where('status', 'approved')
                ->groupBy('user_id');

            $investTypeData = null;
            if ($isAdminViewingUser) {
                $perInvestType = DB::table('investments')
                    ->select(
                        'user_id',
                        DB::raw("LOWER(TRIM(COALESCE(invest_type,''))) as itype_key"),
                        DB::raw('SUM(amount) as type_amount')
                    )
                    ->where('status', 'approved')
                    ->groupBy('user_id', DB::raw("LOWER(TRIM(COALESCE(invest_type,'')))"));

                $investTypeData = DB::query()
                    ->fromSub($perInvestType, 'pt')
                    // One selectRaw — mixing select('user_id', DB::raw(...)) can emit an extra ")" in subqueries (MariaDB 1064).
                    ->selectRaw("pt.user_id, GROUP_CONCAT(
                        CONCAT(pt.itype_key, ': \$', FORMAT(pt.type_amount, 2))
                        ORDER BY pt.itype_key
                        SEPARATOR ' | '
                    ) as invest_type_breakdown")
                    ->groupBy('user_id');
            }

            $referralsQuery = User::whereIn('users.id', $ids)
                ->leftJoin('kycs as kyc', 'users.id', '=', 'kyc.user_id')
                ->leftJoin('plans as p', 'users.plan', '=', 'p.id')
                ->leftJoinSub($investData, 'inv', fn($q) => $q->on('users.id', '=', 'inv.user_id'))
                ->leftJoinSub($cardData, 'card_stats', fn($q) => $q->on('users.id', '=', 'card_stats.user_id'));

            if ($isAdminViewingUser && $investTypeData) {
                $referralsQuery->leftJoinSub($investTypeData, 'inv_types', fn($q) => $q->on('users.id', '=', 'inv_types.user_id'));
            }

            $selectParts = [
                'users.id',
                'users.username',
                'users.email',
                'users.created_at',
                'kyc.phone_number',
                'kyc.status as kyc_status',
                'p.title as plan_name',
                DB::raw('SUM(tv.amount) as today_earning'),
                DB::raw('COALESCE(inv.total_approved_investment, 0) as total_investment'),
                DB::raw('COALESCE(card_stats.total_card_entries, 0) as total_card_entries'),
                DB::raw('COALESCE(card_stats.total_card_amount, 0) as total_card_amount'),
            ];
            $groupByParts = [
                'users.id',
                'users.username',
                'users.email',
                'users.created_at',
                'p.title',
                'kyc.phone_number',
                'kyc.status',
                'inv.total_approved_investment',
                'card_stats.total_card_entries',
                'card_stats.total_card_amount',
            ];
            if ($isAdminViewingUser) {
                $selectParts[] = DB::raw('COALESCE(inv_types.invest_type_breakdown, \'\') as invest_type_breakdown');
                $groupByParts[] = 'inv_types.invest_type_breakdown';
            }

            $referrals = $referralsQuery
                ->leftJoin('task_views as tv', function ($q) {
                    $q->on('users.id', '=', 'tv.user_id')->whereDate('tv.created_at', today());
                })
                ->select($selectParts)
                ->groupBy($groupByParts)
                ->get();

            // ✅ attach correct level AND parent_id
            $referrals->transform(function ($row) use ($levelMap, $getImmediateParent, $giftUserIdSet, $realUserIdSet) {
                $row->level = $levelMap[$row->id] ?? 0;
                $row->parent_id = $getImmediateParent($row->id);
                $row->show_gift_star = isset($giftUserIdSet[(int) $row->id]) && !isset($realUserIdSet[(int) $row->id]);
                return $row;
            });
            // ✅ APPLY LEVEL FILTER ON COLLECTION
            if ($filterLevel && $filterLevel >= 1 && $filterLevel <= 10) {
                $referrals = $referrals->filter(function ($row) use ($filterLevel) {
                    return (int) $row->level === $filterLevel;
                })->values(); // values() important for DataTables
            }


            $dataTable = datatables()->of($referrals)
                ->addIndexColumn()
                ->editColumn('username', function ($r) {
                    $u = e($r->username ?? 'n/a');
                    if (!empty($r->show_gift_star)) {
                        return $u . ' <i class="bi bi-star-fill text-white ms-1" style="font-size:.85rem;"></i>';
                    }
                    return $u;
                })
                ->addColumn('phoneno', fn($r) => $r->phone_number ?? 'N/A')
                ->addColumn('userplan', fn($r) => $r->plan_name ?? 'No Plan')
                ->addColumn('todayEarning', fn($r) => number_format($r->today_earning ?? 0, 4))
                ->addColumn('userkyc', fn($r) => $r->kyc_status ?? 'Not Submitted')
                ->addColumn('totalInvestment', fn($r) => number_format($r->total_investment ?? 0, 2));

            if ($isAdminViewingUser) {
                $dataTable->addColumn('investmentTypeBreakdown', function ($r) {
                    $s = trim((string) ($r->invest_type_breakdown ?? ''));

                    return $s !== '' ? $s : '—';
                });
            }

            return $dataTable
                ->addColumn('totalCardsBought', fn($r) => $r->total_card_entries ?? 0)
                ->addColumn('totalCardAmount', fn($r) => number_format($r->total_card_amount ?? 0, 2))
                ->addColumn('level', fn($r) => "Level " . (int) $r->level)
                ->addColumn('level_num', fn($r) => (int) $r->level)  // Raw level number for chart
                ->addColumn('parent_id', fn($r) => $r->parent_id ?? null)
                ->addColumn('created_at', fn($r) => \Carbon\Carbon::parse($r->created_at)->format('Y-m-d'))
                ->rawColumns(['level', 'username'])
                ->make(true);
        } catch (\Exception $e) {

            \Log::error("❌ referralsAjax error: " . $e->getMessage());

            return response()->json([
                'error' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile(),
            ], 500);
        }
    }

    /** child_user_id => level (1–10); same tree as referral page `referralStats`. */
    protected function buildReferralLevelMap(int $userId, int $maxLevel = 10): array
    {
        $immediateParentCache = [];

        $getImmediateParent = function ($childId) use (&$immediateParentCache) {
            if (isset($immediateParentCache[$childId])) {
                return $immediateParentCache[$childId];
            }

            $parents = Referral::where('child_id', $childId)
                ->pluck('parent_id')
                ->unique()
                ->values()
                ->toArray();

            if (empty($parents)) {
                return $immediateParentCache[$childId] = null;
            }

            if (count($parents) === 1) {
                return $immediateParentCache[$childId] = (int) $parents[0];
            }

            $pairs = Referral::whereIn('parent_id', $parents)
                ->whereIn('child_id', $parents)
                ->get(['parent_id', 'child_id']);

            $isAncestor = [];
            foreach ($pairs as $p) {
                $isAncestor[(int) $p->parent_id] = true;
            }

            foreach ($parents as $p) {
                if (!isset($isAncestor[(int) $p])) {
                    return $immediateParentCache[$childId] = (int) $p;
                }
            }

            return $immediateParentCache[$childId] = (int) $parents[0];
        };

        $levelMap = [];
        $currentParents = [$userId];

        for ($lvl = 1; $lvl <= $maxLevel; $lvl++) {
            if (empty($currentParents)) {
                break;
            }

            $candidateChildren = Referral::whereIn('parent_id', $currentParents)
                ->pluck('child_id')
                ->unique()
                ->toArray();

            if (empty($candidateChildren)) {
                break;
            }

            $nextParents = [];

            foreach ($candidateChildren as $childId) {
                if (isset($levelMap[$childId])) {
                    continue;
                }

                $immediateParent = $getImmediateParent($childId);

                if ($immediateParent && in_array($immediateParent, $currentParents)) {
                    $levelMap[$childId] = $lvl;
                    $nextParents[] = $childId;
                }
            }

            $currentParents = array_values(array_unique($nextParents));
        }

        return $levelMap;
    }

    public function referralStats()
    {
        try {
            $userId = Auth::id();

            // ✅ If level is provided => use it, otherwise All Levels (null)
            $filterLevel = request()->filled('level') ? (int) request()->level : null;

            $levelMap = $this->buildReferralLevelMap($userId);

            // ✅ Decide users based on filter
            if ($filterLevel) {
                // specific level
                $usersAtLevel = array_filter($levelMap, fn($lvl) => $lvl === $filterLevel);
                $userIds = array_keys($usersAtLevel);
            } else {
                // ✅ All levels
                $userIds = array_keys($levelMap);
            }

            $totalReferrals = count($userIds);

            // Calculate total investment (only 'real')
            $totalInvestment = 0;
            if (!empty($userIds)) {
                $totalInvestment = DB::table('investments')
                    ->whereIn('user_id', $userIds)
                    ->where('status', 'approved')
                    ->where('invest_type', 'real')
                    ->sum('amount');
            }

            return response()->json([
                'level' => $filterLevel, // null means All Levels
                'totalReferrals' => $totalReferrals,
                'totalInvestment' => number_format($totalInvestment, 2),
            ]);

        } catch (\Exception $e) {
            \Log::error("❌ referralStats error: " . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function verifyAccount(Request $request)
    {
        $user = User::find(Auth::Id());
        $number = ltrim($request->account, '0');
        $number = str_replace(' ', '', $number);

        checkAccount($number, $user);
        $user->remarks = 'update-form';
        $user->update();
        return redirect()->route('user.dashboard');
    }

    public function convertToMerchant()
    {
        $plans = MerchantPlan::get();
        return view('user.merchant-form', get_defined_vars());
    }

    public function merchantStore(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000',
            'payment_method' => ['required', 'string', 'max:255'],
            'merchant_id' => ['required', 'string', 'max:255'],
            'trans_id' => ['required', 'string', 'max:255'],
            'attachment' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'confirm_deposit' => 'required|accepted',
        ]);
        $checkMerchant = Merchant::where('user_id', Auth::Id())->first();
        if (isset($checkMerchant)) {
            return redirect()->back()->with('error', 'Your request for merchant account already submited');
        }
        $lastMerchant = Merchant::orderBy('id', 'desc')->first();
        $merchantId = $lastMerchant ? 'TM' . str_pad((int) substr($lastMerchant->uid, 2) + 1, 4, '0', STR_PAD_LEFT) : 'TM0001';

        $merchant = new Merchant();
        $merchant->user_id = Auth::Id();
        $merchant->merchant_plan_id = $request->merchant_id;
        $merchant->uid = Auth::user()->username;
        $merchant->security_deposit = $request->amount;
        $merchant->payment_method = $request->payment_method;
        $merchant->trans_id = $request->trans_id;
        $merchant->status = 'pending';

        if ($request->hasfile('attachment')) {
            $image = $request->file('attachment');
            $contents = file_get_contents($image->getRealPath());
            $merchant->attachment_data = base64_encode($contents);
            $merchant->attachment_mime = $image->getClientMimeType();
            $merchant->attachment = $image->getClientOriginalName();
        }
        $merchant->save();
        return redirect()->route('user.dashboard')->with('message', 'Your Request for merchant account send successfully!');
    }



    public function sendOtp(Request $request)
    {
        \Log::info('[sendOtp] Method called', ['user_id' => auth()->id(), 'type' => $request->type]);
        $request->validate([
            'type' => 'required|in:change_account,withdrawal,wallet_transfer,verify_email',
        ]);
        \Log::info('[sendOtp] Validation passed');
        $user = User::find(Auth::Id());
        $lastOtp = Otp::where('user_id', auth()->id())
            ->where('type', $request->type)
            ->latest()
            ->first();

        if ($lastOtp && $lastOtp->created_at->diffInSeconds(now()) < 60) {
            \Log::warning('[sendOtp] Rate limited');
            return response()->json([
                'message' => 'Please wait before requesting another OTP.'
            ], 429); // 429 Too Many Requests
        }

        $otp = rand(100000, 999999);

        Otp::create([
            'user_id' => auth()->id(),
            'otp' => $otp,
            'type' => $request->type,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);

        \Log::info('[sendOtp] Calling sendMail for user: ' . $user->email);

        sendMail([

            'view' => 'mail.otp',
            'to' => $user->email,
            'name' => $user->name,
            'subject' => 'OTP Verification at ' . env('APP_NAME'),
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'otp' => $otp,
            ]
        ]);
        return response()->json(['message' => 'OTP sent successfully']);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric',
            'type' => 'required|in:change_account,withdrawal,wallet_transfer,verify_email',
        ]);

        $otp = Otp::where('user_id', auth()->id())
            ->where('type', $request->type)
            ->where('otp', $request->otp)
            ->where('is_verified', false)
            ->where('expires_at', '>', now())
            ->first();

        if (!$otp) {
            return response()->json(['message' => 'Invalid or expired OTP'], 422);
        }

        $otp->update(['is_verified' => true]);

        return response()->json(['message' => 'OTP verified successfully']);
    }

    public function teamBonusAjax()
    {

        $teambonus = ReffEarning::where('reff_earnings.user_id', Auth::id())
            ->whereBetween('reff_earnings.task_id', [25, 29])
            ->orderBy('id', 'desc')
            ->join('users as u', 'reff_earnings.user_id', '=', 'u.id')
            ->select(
                'reff_earnings.*',
                'u.username as user_username',
                'u.email as user_email'
            );



        return datatables()->of($teambonus)
            ->addIndexColumn()

            ->addColumn('username', fn($row) => $row->user_username)
            ->addColumn('email', fn($row) => $row->user_email)
            ->addColumn('from', fn($row) => $row->From->username ?? 'n/a')
            ->addColumn('amount', fn($row) => number_format($row->amount, 3 ?? ''))
            ->addColumn('currency', fn($row) => 'USD')

            ->rawColumns(['username', 'email', 'from', 'currency', 'amount'])
            ->make(true);
    }


    public function setTotalEarning()
    {

        $user = User::find(Auth::Id());

        // Calculate total earnings
        $reffEarning = ReffEarning::where('user_id', $user->id)->sum('amount');
        $totalTaskEarning = TaskView::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
        $reffBonus = Reward::where('user_id', $user->id)->where('remarks', 'referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;

        // Calculate total spending
        $totalWithdraw = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'task-earning')
            ->whereIn('status', ['approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        $pendingWithdraw = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'task-earning')
            ->whereIn('status', ['pending', 'proccess'])
            ->sum(\DB::raw('amount + charges'));

        $cardPurchase = PurchaseCard::where('payment_method', 'balance')
            ->where('user_id', $user->id)
            ->sum('amount');

        $totalSpend = $totalWithdraw + $pendingWithdraw + $cardPurchase;

        // Expected remaining balance
        $expectedBalance = $totalEarning - $totalSpend;

        // Check for balance mismatch
        if (round($expectedBalance, 2) != round($user->balance, 2)) {

            $adjustmentAmount = abs($expectedBalance - $user->balance);
            // Avoid double correction
            $checkTaskViews = TaskView::where('user_id', $user->id)
                ->where('ip_address', 'balance_correction')
                ->first();

            if (!$checkTaskViews) {
                $now = now()->toDateTimeString();
                $adView = new TaskView();
                $adView->user_id = $user->id;
                $adView->task_id = 100; // dummy/correction task
                $adView->amount = $adjustmentAmount;
                $adView->status = 'approved';
                $adView->vdt = '2025-05-23 14:53:27';
                ;
                $adView->ip_address = 'balance_correction';
                $adView->created_at = '2025-05-23 14:53:27';
                ;
                $adView->updated_at = '2025-05-23 14:53:27';
                ;
                $adView->save();
            }
        }
    }

    public function rewards()
    {
        $reffRewards = Reward::where('user_id', Auth::Id())->whereNotIn('remarks', ['eidi_reward'])->get();
        return view('user.logs.rewards', get_defined_vars());
    }

    public function ranks()
    {
        $user = Auth::user();

        // Get user's current active rank achievement for progress tracking
        $currentAchievement = \App\Models\RankAchievement::where('user_id', $user->id)
            ->where('is_current_active', true)
            ->first();

        // Get current cycle business (direct referral investments)
        $directBusiness = $currentAchievement ? $currentAchievement->current_cycle_business : 0;

        // Get all ranks from database
        $ranksFromDB = \App\Models\Rank::orderBy('level')->get();

        return view('user.logs.ranks', compact('directBusiness', 'ranksFromDB'));
    }

    public function diamondPlusLevels()
    {
        return redirect()->route('user.plan.level.unlocks');
    }

    public function planLevelUnlocks(InvestPlanQualificationService $investPlanQualification)
    {
        $summaries = $investPlanQualification->trackingSummariesForUser((int) Auth::id());

        return view('user.logs.plan-level-unlocks', compact('summaries'));
    }
    public function rankRewards()
    {
        $user = Auth::user();

        // Fetch rank achievements for the user
        $rankAchievements = DB::table('rank_achievements')
            ->where('user_id', $user->id)
            ->orderBy('achieved_at', 'desc')
            ->get();

        // Total rank rewards (instant_reward_amount)
        $totalRankRewards = \App\Models\RankAchievement::where('user_id', $user->id)
            ->sum('instant_reward_amount');

        // Total withdrawn rank rewards (gross)
        $withdrawnRankRewards = Withdraw::where('user_id', $user->id)
            ->where('withdraw_method', 'rank-reward')
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));

        // Remaining rank rewards
        $remainingRankRewards = max(0, $totalRankRewards - $withdrawnRankRewards);

        return view('user.logs.rank-rewards', compact(
            'rankAchievements',
            'totalRankRewards',
            'remainingRankRewards',
            'withdrawnRankRewards'
        ));
    }
    public function ranksSalary()
    {
        $user = Auth::user();
        // Fetch rank salaries for the user
        $rankSalaries = DB::table('rank_salaries')
            ->where('user_id', $user->id)
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();
        return view('user.logs.rank-salary', compact('rankSalaries'));
    }

    public function redeemSpin(Request $request)
    {
        $user = Auth::user();
        $redeemType = $request->input('redeem_type'); // "spin" or "dollar"

        // ✅ Handle Spin Redemption
        if ($redeemType === 'spin') {
            $spinCount = (int) $request->input('spin_count');
            $spinCost = 1500;
            $totalCost = $spinCount * $spinCost;

            // Validation
            if ($spinCount <= 0) {
                return back()->with('error', 'Please enter a valid number of spins.');
            }

            if ($user->tp_points < $totalCost) {
                return back()->with('error', 'You do not have enough TP Points to redeem this many spins.');
            }

            // Process Redemption
            $user->tp_points -= $totalCost;
            $user->spin_chances += $spinCount; // or however you track spins
            $user->save();

            // Log spin redemption
            TpSpinRedeem::create([
                'user_id' => $user->id,
                'spin_count' => $spinCount,
                'tp_used' => $totalCost,
            ]);

            return redirect()->back()->with('message', $spinCount . ' spin(s) redeemed successfully!');
        }

        // ✅ Handle TP to Dollar Conversion
        elseif ($redeemType === 'dollar') {
            $convertTp = (int) $request->input('convert_tp');
            $conversionRate = 2700;

            // Validation
            if ($convertTp < $conversionRate) {
                return back()->with('error', 'Minimum conversion is 2700 TP.');
            }

            if ($user->tp_points < $convertTp) {
                return back()->with('error', 'You do not have enough TP Points for this conversion.');
            }

            // Calculate Dollar
            $dollarAmount = round($convertTp / $conversionRate, 2);

            // Process Conversion
            $user->tp_points -= $convertTp;
            $user->tp_balance += $dollarAmount; // Assuming user has a `wallet_balance` field
            $user->save();

            // Log conversion (optional)
            TpDollarConversion::create([
                'user_id' => $user->id,
                'tp_converted' => $convertTp,
                'dollar_amount' => $dollarAmount,
            ]);

            return redirect()->back()->with('message', "$convertTp TP converted to \$$dollarAmount successfully!");
        }

        // ❌ Invalid Type
        return redirect()->back()->with('error', 'Invalid redeem option selected.');
    }


    public function redeemTP(Request $request)
    {
        $data = Reward::find($request->id);

        if (!$data) {
            return response()->json(['error' => 'Data not found'], 404);
        }
        $user = User::find($data->user_id);
        $tp = 0;
        if ($data->remarks == '3 TASK SKIP') {
            $tp = 30;
            $user->tp_points += 30;
        }
        if ($data->remarks == '5 TASK SKIP') {
            $tp = 50;
            $user->tp_points += 50;
        } elseif ($data->remarks == 'BASIC CARD') {
            $tp = 13500;
            $user->tp_points += 13500;
        }
        $user->update();
        $data->status = 'redeem';
        $data->update();
        return response()->json(['success' => true]);
        return redirect()->route('user.reward')->whith('message', 'TP Added Successfully!');
    }


    // public function cardCashback(Request $request)
    // {

    //     $card = PurchaseCard::find($request->cardid);
    //     if (!isset($card)) {
    //         return redirect()->back()->with('error', 'Invalid request');
    //     }

    //     if ($card->detail == 'cashback') {
    //         return redirect()->back()->with('error', 'Already receive cashback');
    //     }
    //     $checkAccount = Account::find($request->account_type);
    //     if (!isset($checkAccount)) {
    //         return redirect()->back()->with('error', 'Your account is invalid!');
    //     }

    //     if ($card->plan_id == 14) {
    //         $cashback = 1;
    //     } else if ($card->plan_id == 6) {
    //         $cashback = 3;
    //     } else if ($card->plan_id == 7) {
    //         $cashback = 5;
    //     } else if ($card->plan_id == 8) {
    //         $cashback = 10;
    //     } else if ($card->plan_id == 9) {
    //         $cashback = 20;
    //     } else if ($card->plan_id == 10) {
    //         $cashback = 30;
    //     } else if ($card->plan_id == 11) {
    //         $cashback = 50;
    //     } else if ($card->plan_id == 12) {
    //         $cashback = 75;
    //     } else if ($card->plan_id == 13) {
    //         $cashback = 100;
    //     } else {
    //         return redirect()->back();
    //     }
    //     $withdrawal = new Withdraw();
    //     $withdrawal->user_id = Auth::Id();
    //     $withdrawal->username = Auth::user()->username;
    //     $withdrawal->withdraw_method = 'card-cashback';
    //     $withdrawal->amount = $cashback;
    //     $withdrawal->charges = 0;
    //     $withdrawal->detail = 'card cashback for august';
    //     $withdrawal->currency = 'USD';
    //     $withdrawal->account_id = $checkAccount->id;
    //     $withdrawal->account_type = $checkAccount->account_type;
    //     $withdrawal->account_number = $checkAccount->account_number;
    //     $withdrawal->trx = getTrx();
    //     $withdrawal->save();
    //     $card->detail = 'cashback';
    //     $card->update();

    //     return redirect()->route('user.withdrawals')->with('message', 'Withdraw Request Submited');
    // }

    public function cardCashback(Request $request)
    {
        return redirect()->back()->with('error', 'Card Cashback offer has ended.');
    }

    public function emailVerification(Request $request)
    {
        $user = User::find(Auth::Id());
        if ($user->email_verified == 'verified') {
            return redirect()->back()->with('message', 'Your email already verified!');
        }

        $user->email_verified = 'verified';
        $user->update();
        if ($user->id > 218642 && $user->tp_points == 0) {

            $user->tp_points += 100;
            $user->spin_chances += 1;
            $user->update();
            $rewards = new Reward();
            $rewards->user_id = $user->id;
            $rewards->trx = getTrx();
            $rewards->amount = 0;
            $rewards->detail = '100TP bonus on signup';
            $rewards->remarks = 'signup_promo';
            $rewards->save();

            $parent = User::find($user->referral_id);
            if (isset($parent)) {
                $parent->tp_points += 50;
                $parent->update();
                $rewards = new Reward();
                $rewards->user_id = $parent->id;
                $rewards->trx = getTrx();
                $rewards->amount = 0;
                $rewards->detail = '50TP bonus on referral (' . $user->username . ')';
                $rewards->remarks = 'signup_referral_promo';
                $rewards->save();
            }
        }
        return redirect()->route('user.dashboard')->with('message', 'Your email verified successfully!');
    }
}
