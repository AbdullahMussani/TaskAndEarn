<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use App\Models\ReffEarning;
use App\Models\TaskView;
use App\Models\Promo;
use App\Models\Investment;
use App\Models\PromoUse;
use App\Models\Deposit;
use App\Models\PurchaseCard;
use App\Models\Plan;
use App\Models\Withdraw;
use App\Models\Reward;
use App\Models\Merchant;
use App\Models\PioneerForm;
use App\Models\LevelBonus;
use Validator;
use App\Models\User;
use App\Models\Task;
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

class TaskController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:browse_user']);
    }




    // public function watchTask($hash)
    // {
    //     $decrypted = Crypt::decryptString($hash);
    //     $dcdata = explode('|', $decrypted);
    //     $taskId = $dcdata[0];

    //     if ($dcdata[1] != auth()->id()) {
    //         return redirect()->route('user.dashboard')
    //             ->with('error', 'Opps! You are not eligible for this link');
    //     }

    //     // Cooldown: 10 tasks -> 2 hours
    //     $taskViews = TaskView::where('user_id', auth()->id())
    //         ->whereDate('created_at', today())
    //         ->orderBy('created_at')
    //         ->get();

    //     $batches = $taskViews->chunk(10);
    //     $lastBatch = $batches->last();

    //     if ($lastBatch && $lastBatch->count() == 10) {
    //         $lastTaskTime = Carbon::parse($lastBatch->last()->created_at);
    //         $cooldownEnd = $lastTaskTime->copy()->addMinutes(120);

    //         if (now()->lessThan($cooldownEnd)) {
    //             return redirect()->route('user.dashboard')
    //                 ->with('error', 'You have completed a batch of 10 tasks. Please wait 2 hours before continuing.');
    //         }
    //     }

    //     if (auth()->user()->status === 'blocked') {
    //         return redirect()->route('user.dashboard')->with('error', 'Your account is blocked.');
    //     }

    //     $task = Task::where('id', $taskId)->where('status', 'active')->firstOrFail();

    //     /*
    //     |--------------------------------------------------------------------------
    //     | ✅ CARD FETCH (latest approved)
    //     | - Pehle user plan ka exact match try
    //     | - Nahi mile to latest approved card
    //     | - Sort action_date (approval) se
    //     |--------------------------------------------------------------------------
    // */
    //     $card = PurchaseCard::where('user_id', auth()->id())
    //         ->where('plan_id', auth()->user()->plan)
    //         ->where('status', 'approved')
    //         ->orderByDesc('action_date')
    //         ->first();

    //     if (!$card) {
    //         $card = PurchaseCard::where('user_id', auth()->id())
    //             ->where('status', 'approved')
    //             ->orderByDesc('action_date')
    //             ->first();
    //     }

    //     if (!$card) {
    //         return redirect()->route('user.dashboard')
    //             ->with('error', 'No active card found. Please purchase a plan.');
    //     }

    //     // ✅ Card ke plan_id se plan fetch karo
    //     $plan = Plan::find($card->plan_id);

    //     // fallback plan object
    //     if (!$plan) {
    //         $plan = (object)[
    //             'id' => 0,
    //             'watch_videos' => 5,
    //             'daily_income' => 0.0134,
    //             'expire' => 30
    //         ];
    //     }

    //     /*
    // |--------------------------------------------------------------------------
    // | ✅ EXPIRY RULE (Weekdays Only)
    // | - plan_id 25–29 => 360 weekdays (Mon–Fri), weekend skip
    // | - baqi plans => plans.expire jitne days hain, utne weekdays
    // | - base date: action_date (approval date) preferred
    // | - agar card_expired_at already set hai, use wahi
    // |--------------------------------------------------------------------------
    // */
    //     if (!empty($card->card_expired_at)) {
    //         $expiry = Carbon::parse($card->card_expired_at);
    //     } else {
    //         $base = $card->action_date ?? $card->updated_at ?? $card->created_at;

    //         if ((int)$card->plan_id >= 25 && (int)$card->plan_id <= 29) {
    //             $weekdaysToAdd = 360;
    //         } else {
    //             $weekdaysToAdd = (int)($plan->expire ?? 30);
    //         }

    //         $expiry = Carbon::parse($base)->addWeekdays($weekdaysToAdd);
    //     }

    //     if (now()->greaterThanOrEqualTo($expiry)) {
    //         return redirect()->route('user.dashboard')
    //             ->with('error', 'Your card has expired on ' . $expiry->format('Y-m-d') . '. Please renew your plan.');
    //     }

    //     $this->checkLimit();

    //     // Daily limit - card ke plan se calculate karo
    //     $countTodayTasks = TaskView::where('user_id', auth()->id())
    //         ->whereDate('created_at', today())
    //         ->count();

    //     $totalTasks = $plan->watch_videos + auth()->user()->reward_tasks;

    //     if ($countTodayTasks >= $totalTasks) {
    //         return redirect()->route('user.dashboard')
    //             ->with('error', 'Opps! Your today task limit is over.');
    //     }

    //     // Free plan cap
    //     $totalTaskEarning = TaskView::where('user_id', auth()->id())
    //         ->where('status', 'approved')
    //         ->sum('amount');

    //     $reffEarning = ReffEarning::where('user_id', auth()->id())->sum('amount');
    //     $reffBonus   = Reward::where('user_id', auth()->id())
    //         ->where('remarks', 'referral_reward')
    //         ->sum('amount');

    //     $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;

    //     if ($plan->id == 0 && $totalEarning >= 5) {
    //         return redirect()->route('user.dashboard')
    //             ->with('error', 'Please upgrade your plan.');
    //     }

    //     // ✅ REQUIRED BY BLADE
    //     $n1  = rand(0, 9);
    //     $n2  = rand(0, 9);
    //     $res = $n1 + $n2;

    //     // Timer data
    //     $duration = (int) $task->duration;
    //     $minutes = floor($duration / 60);
    //     $seconds = $duration % 60;

    //     $time = sprintf('%02d:%02d', $minutes, $seconds);
    //     $milisecond = $duration * 1000;
    //     $url = $task->link;

    //     return view('user.watch-task', get_defined_vars());
    // }

    public function watchTask($hash)
    {
        $decrypted = Crypt::decryptString($hash);
        $dcdata = explode('|', $decrypted);
        $taskId = $dcdata[0];

        if ($dcdata[1] != auth()->id()) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Opps! You are not eligible for this link');
        }

        // Cooldown: 10 tasks -> 2 hours
        $taskViews = TaskView::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->orderBy('created_at')
            ->get();

        $batches = $taskViews->chunk(10);
        $lastBatch = $batches->last();

        if ($lastBatch && $lastBatch->count() == 10) {
            $lastTaskTime = Carbon::parse($lastBatch->last()->created_at);
            $cooldownEnd = $lastTaskTime->copy()->addMinutes(120);

            if (now()->lessThan($cooldownEnd)) {
                return redirect()->route('user.dashboard')
                    ->with('error', 'You have completed a batch of 10 tasks. Please wait 2 hours before continuing.');
            }
        }

        if (auth()->user()->status === 'blocked') {
            return redirect()->route('user.dashboard')->with('error', 'Your account is blocked.');
        }

        $task = Task::where('id', $taskId)->where('status', 'active')->firstOrFail();

        /*
    |--------------------------------------------------------------------------
    | ✅ CARD FETCH (latest approved)
    | - Pehle user plan ka exact match try
    | - Nahi mile to latest approved card
    | - Sort action_date (approval) se
    |-------------------------------------------------------------------------- 
    */
        $card = PurchaseCard::where('user_id', auth()->id())
            ->where('plan_id', auth()->user()->plan)
            ->where('status', 'approved')
            ->orderByDesc('action_date')
            ->first();

        if (!$card) {
            $card = PurchaseCard::where('user_id', auth()->id())
                ->where('status', 'approved')
                ->orderByDesc('action_date')
                ->first();
        }

        if (!$card) {
            return redirect()->route('user.dashboard')
                ->with('error', 'No active card found. Please purchase a plan.');
        }

        // ✅ Card ke plan_id se plan fetch karo
        $plan = Plan::find($card->plan_id);

        // fallback plan object
        if (!$plan) {
            $plan = (object)[
                'id' => 0,
                'watch_videos' => 5,
                'daily_income' => 0.0134,
                'expire' => 30
            ];
        }

        /*
    |--------------------------------------------------------------------------
    | ✅ EXPIRY RULE (Full week count)
    | - plan_id 25–29 => 360 days (includes weekends)
    | - baqi plans => plans.expire jitne days hain, utne days
    | - base date: action_date (approval date) preferred
    | - agar card_expired_at already set hai, use wahi
    |-------------------------------------------------------------------------- 
    */
        if (!empty($card->card_expired_at)) {
            $expiry = Carbon::parse($card->card_expired_at);
        } else {
            $base = $card->action_date ?? $card->updated_at ?? $card->created_at;

            if ((int)$card->plan_id >= 25 && (int)$card->plan_id <= 29) {
                $daysToAdd = 360;
            } else {
                $daysToAdd = (int)($plan->expire ?? 30);
            }

            // ✅ Full week expiry (Sat/Sun included)
            $expiry = Carbon::parse($base)->addDays($daysToAdd);
        }

        if (now()->greaterThanOrEqualTo($expiry)) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Your card has expired on ' . $expiry->format('Y-m-d') . '. Please renew your plan.');
        }

        $this->checkLimit();

        // Daily limit - card ke plan se calculate karo
        $countTodayTasks = TaskView::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->count();

        $totalTasks = $plan->watch_videos + auth()->user()->reward_tasks;

        if ($countTodayTasks >= $totalTasks) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Opps! Your today task limit is over.');
        }

        // Free plan cap
        $totalTaskEarning = TaskView::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->sum('amount');

        $reffEarning = ReffEarning::where('user_id', auth()->id())->sum('amount');
        $reffBonus   = Reward::where('user_id', auth()->id())
            ->where('remarks', 'referral_reward')
            ->sum('amount');

        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;

        if ($plan->id == 0 && $totalEarning >= 5) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Please upgrade your plan.');
        }

        // ✅ REQUIRED BY BLADE
        $n1  = rand(0, 9);
        $n2  = rand(0, 9);
        $res = $n1 + $n2;

        // Timer data
        $duration = (int) $task->duration;
        $minutes = floor($duration / 60);
        $seconds = $duration % 60;

        $time = sprintf('%02d:%02d', $minutes, $seconds);
        $milisecond = $duration * 1000;
        $url = $task->link;

        return view('user.watch-task', get_defined_vars());
    }
    public function taskConfirm(Request $request, $hash)
    {
        $request->validate([
            'num1'   => 'required|integer|between:0,10',
            'num2'   => 'required|integer|between:0,10',
            'result' => 'required|integer|between:0,20',
            'res'    => 'required|string',
        ]);
        if (decrypt($request->res) !== intval(decrypt(encrypt($request->result)))) {
            return redirect()->back()->with('error', 'Invalid calculation result.');
        }
        $decrypted = Crypt::decryptString($hash);
        $dcdata = explode('|', $decrypted);
        $taskId = $dcdata[0];
        if ($dcdata[1] != auth()->id()) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Opps! You are not eligible for this link');
        }
        $this->checkLimit();
        $lastView = TaskView::where('user_id', auth()->id())->latest()->first();
        if ($lastView && $lastView->task_id == $taskId) {
            return redirect()->route('user.dashboard')
                ->with('error', 'You already watched this task.');
        }
        if (auth()->user()->status === 'blocked') {
            return redirect()->route('user.dashboard')->with('error', 'Your account is blocked.');
        }
        /* ===============================
        | :white_tick: CARD + PLAN CHECK (FIXED)
       =============================== */
        // :white_tick: latest approved card (approval date desc)
        $card = PurchaseCard::where('user_id', auth()->id())
            ->where('status', 'approved')
            ->orderByDesc('action_date')
            ->first();
        if (!$card) {
            return redirect()->route('user.dashboard')
                ->with('error', 'No active card found. Please purchase/renew your plan.');
        }
        // :white_tick: plan should come from card->plan_id (not user->plan)
        $plan = Plan::find($card->plan_id);
        if (!$plan) {
            $plan = (object)[
                'id' => 0,
                'watch_videos' => 5,
                'daily_income' => 0.0134,
                'expire' => 30
            ];
        }
        // :white_tick: expiry (weekdays based) - prefer DB value
        if (!empty($card->card_expired_at)) {
            $expiry = Carbon::parse($card->card_expired_at);
        } else {
            $base = $card->action_date ?? $card->updated_at ?? $card->created_at;
            // :white_tick: Rules:
            // plan_id 25–29 => 360 weekdays
            // otherwise => plans.expire weekdays
            if ((int)$card->plan_id >= 25 && (int)$card->plan_id <= 29) {
                $weekdaysToAdd = 360;
            } else {
                $weekdaysToAdd = (int)($plan->expire ?? 30);
            }
            $expiry = Carbon::parse($base)->addWeekdays($weekdaysToAdd);
        }
        if (now()->greaterThanOrEqualTo($expiry)) {
            return redirect()->route('user.dashboard')
                ->with('error', 'Your card has expired. You cannot access tasks.');
        }
        /* ===============================
        | DAILY LIMIT
       =============================== */
        $countTodayTasks = TaskView::where('user_id', auth()->id())
            ->whereDate('created_at', today())
            ->count();
        $totalTasks = $plan->watch_videos + auth()->user()->reward_tasks;
        if ($countTodayTasks >= $totalTasks) {
            return redirect()->back()->with('error', 'Your today tasks are completed.');
        }
        /* ===============================
        | SAVE TASK VIEW
       =============================== */
        $task = Task::where('id', $taskId)->where('status', 'active')->firstOrFail();
        $task->increment('showed');
        $task->decrement('remain');
        // :white_tick: Per-task income rules:
        // - Plan 1–24  => per task = plan.daily_income (direct)
        // - Plan 25–29 => per task = plan.daily_income / plan.watch_videos
        if ((int)$card->plan_id >= 1 && (int)$card->plan_id <= 24) {
            $perTaskEarning = (float)($plan->daily_income ?? 0);
        } elseif ((int)$card->plan_id >= 25 && (int)$card->plan_id <= 29) {
            $perTaskEarning = ($plan->watch_videos > 0)
                ? ((float)$plan->daily_income / (int)$plan->watch_videos)
                : 0;
        } else {
            // fallback for any other plan ids
            $perTaskEarning = ($plan->watch_videos > 0)
                ? ((float)$plan->daily_income / (int)$plan->watch_videos)
                : (float)($plan->daily_income ?? 0);
        }
        TaskView::create([
            'user_id'    => auth()->id(),
            'task_id'    => $task->id,
            'amount'     => $perTaskEarning,
            'plan_id'    => $card->plan_id, // :white_tick: card plan id
            'status'     => 'proccess',
            'vdt'        => date('Y-m-d'),
            'ip_address' => getUserIpAddr(),
        ]);
        if (auth()->user()->reward_tasks > 0) {
            auth()->user()->decrement('reward_tasks');
        }
        return redirect()->route('user.dashboard')
            ->with('message', 'Your view has been counted! You will receive ' . $perTaskEarning . ' USD after 30 minutes.');
    }

    public function checkLimit()
    {
        $user = User::find(Auth::Id());

        $beforeMay15 = PurchaseCard::where('user_id', Auth::Id())
            ->whereDate('created_at', '<', '2025-05-16')
            ->sum('amount');

        $afterMay15Id = PurchaseCard::where('user_id', Auth::Id())
            ->whereDate('created_at', '>=', '2025-05-16')
            ->pluck('plan_id');

        $earningLimitBefore = $beforeMay15 * 3;

        $earningLimit = Plan::whereIn('id', $afterMay15Id)->sum('income');
        $totalEarningLimit = $earningLimitBefore + $earningLimit + 5;

        $totalTaskEarning = TaskView::where('user_id', Auth::Id())->sum('amount');

        if ($totalTaskEarning > $totalEarningLimit) {
            return redirect()->route('user.dashboard')
                ->with('error', 'You have reached your current plans earning limit. Upgrade your plan to unlock higher earning potential.');
        }
    }
}
