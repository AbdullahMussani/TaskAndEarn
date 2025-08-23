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

    public function watchTask($hash){
        $decrypted = Crypt::decryptString($hash);
        $dcdata  = explode('|', $decrypted);

        $id = $dcdata[0];
        $today = Carbon::now()->dayOfWeek;
        if ($today == Carbon::SATURDAY || $today == Carbon::SUNDAY  && Auth::user()->plan != 0) {
            return redirect()->back()->with('error','Task are not allowed on weekends.');
        } 
        if($dcdata[1] != auth()->user()->id){
            $notify[] = ['error',"Opps! You are not aligable for this link"];
            return redirect()->route('user.dashboard')->with($notify);
        }

        $taskViews = TaskView::where('user_id', Auth::id())
        ->whereDate('created_at', today())
        ->orderBy('created_at')
        ->get();

            $taskViews = $taskViews ?? collect(); // make sure it's always a collection
            $batches = $taskViews->chunk(10);
            $lastBatch = $batches->last();

            // ✅ Safely handle null batch
            if (!$lastBatch || $lastBatch->count() < 10) {
                // Not enough tasks watched in last batch — allow task
                // Proceed to show the task
            } else {
                // Full batch reached – check cooldown
                $lastTaskTime = Carbon::parse($lastBatch->last()->created_at);
                $cooldownEnd = $lastTaskTime->copy()->addMinutes(120);

                if (now()->greaterThanOrEqualTo($cooldownEnd)) {
                    // Cooldown expired — allow task
                } else {
                    // Cooldown active — block
                    return redirect()->route('user.dashboard')
                        ->with('error', 'You have completed a batch of 10 tasks. Please wait 2 Hour before continuing.');
                }
            }

        if(Auth::user()->status == 'blocked'){
            return redirect()->back()->with('error','You Account is blocked!');
        }
        $task = Task::where('id',$id)->where('status','active')->firstOrFail();
       
        $viewads = TaskView::where('user_id',auth()->user()->id)->get();
        $plan = Plan::find(Auth::user()->plan);
        $card = PurchaseCard::where('user_id', Auth::id())
        ->where('plan_id', Auth::user()->plan)
        ->latest()
        ->first();
    
        if ($card && $card->isExpired()) {
            // If the card is expired, block access to tasks
            return redirect()->route('user.dashboard')->with('error','Your card has expired. You cannot access tasks.');
        }

        $this->checkLimit();

        $countTodayTasks = TaskView::where('user_id', Auth::Id())
        ->whereDate('created_at', Carbon::today())
        ->count();
        $totalTasks = $plan->watch_videos + Auth::user()->reward_tasks;
        $remainingTasks = $totalTasks - $countTodayTasks;
        if($remainingTasks < 1){
            return redirect()->route('user.dashboard')->with('error','Opps! Your limit is over.');
        }
       
        $reffEarning = ReffEarning::where('user_id',Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $reffBonus = Reward::where('user_id',Auth::Id())->where('remarks','referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        if($plan->id == 0 && $totalEarning >= 5 ){
            return redirect()->route('user.dashboard')->with('error','Please Upgrade Your Plan!');
        }
        // if ($viewads->where('task_id',$task->id)->first()) {
        //     Session::flash('message', 'You already complete this task'); 
        //     return redirect()->back()->with('error','You already complete this task');
        // }

        $n1 = rand(0,9);
        $n2 = rand(0,9);
        $res = $n1+$n2;
        $duration = $task->duration;
        $milisecond = $duration * 1000;

        $seconds = $task->duration;
        $time = Carbon::createFromTimestamp($seconds)->format('i:s');
        $url = $task->link;
        return view('user.watch-task',get_defined_vars());
    }

    public function taskConfirm(Request $request, $hash)
    {
    
        $request->validate([
            'num1'      => 'required|integer|between:0,10',
            'num2'      => 'required|integer|between:0,10',
            'result'    => 'required|integer|between:0,20',
            'res'       => 'required|string',
            
        ]);     
        if(decrypt($request->res) !== intval(decrypt(encrypt($request->result)))){
            $notify[] = ['error',"Sorry the reuslt of your calculation is invalid"];
            return redirect()->back()->with($notify);
        }
        $decrypted = Crypt::decryptString($hash);
        $dcdata  = explode('|', $decrypted);
        $id = $dcdata[0];
        if($dcdata[1] != auth()->user()->id){
           
            $notify[] = ['error',"Opps! You are not aligable for this link"];
            return redirect()->route('user.dashboard')->with($notify);
        }

        // if (!canUserViewTask($id)) {
        //     return redirect()->route('user.dashboard')->with('error','Too many users from your network have viewed this task.');

        // }

        // $currentCard = PurchaseCard::where('user_id', Auth::Id())
        // ->where('plan_id',Auth::user()->plan)
        // ->orderBy('created_at', 'desc')
        // ->first();
        // if($currentCard->status == 'expire'){
        //     return redirect()->route('user.dashboard')->with('error','Your Card Expired');
        // }

        $this->checkLimit();

        $lastTaskView = TaskView::where('user_id', Auth::id())
        ->latest()
        ->first();
  
        if(isset($lastTaskView) && $id == $lastTaskView->task_id ){
            return redirect()->route('user.dashboard')->with('error','You Already Watch This Task.');
        }
    
        // Invalidate token to prevent re-use
        session()->forget('task_submit_token');

        
        $user = auth()->user();
        $card = PurchaseCard::where('user_id',Auth::Id())->where('plan_id',Auth::user()->plan)->latest()->first();
        if ($card && $card->isExpired()) {
            // If the card is expired, block access to tasks
            return redirect()->back()->with('error','Your card has expired. You cannot access tasks.');
        }
        if(Auth::user()->status == 'blocked'){
            return redirect()->route('user.dashboard')->with('error','You Account is blocked!');
        }
        // if($id != $user->id){
        //     return redirect()->back()->with('error','Opps! You are not aligable for this link');
        // }

        $checkCode = Task::find('id');
        if(isset($checkCode->code_number)){
            if($checkCode->code_number != $request->code_number){
                return redirect()->back()->with('error','Your Code Does Not Match.');
            }
        }

        $ptc = Task::where('id',$id)->where('status','active')->firstOrFail();
        $viewads = TaskView::where('user_id',$user->id)->get();
        $lastCompletedTask = TaskView::where('user_id', $user->id)
       ->orderByDesc('id') 
       ->first();
      
        // if ($viewads->where('task_id',$ptc->id)->first()) {
        //     return redirect()->route('user.dashboard')->with('error','You already complete this task');
        // }

        $plan = Plan::find(Auth::user()->plan);
        $countTodayTasks = TaskView::where('user_id', Auth::Id())
        ->whereDate('created_at', Carbon::today())
        ->count();
        $totalTasks =  $plan->watch_videos + auth::user()->reward_tasks;
        $remainingTasks = $totalTasks - $countTodayTasks;
        if($remainingTasks < 1){
            return redirect()->back()->with('error','Your Today Tasks Completed!');
        }

    
        $ptc->increment('showed');
        $ptc->decrement('remain');
        $ptc->update();
          
         $adView = new TaskView();
         $adView->user_id = $user->id;
         $adView->task_id = $ptc->id;
         $adView->amount = $plan->daily_income;
         $adView->plan_id = $user->plan;
         $adView->status = 'proccess';
         $adView->vdt = Date('Y-m-d');
         $adView->ip_address = getUserIpAddr();
         $adView->save();
         if($user->reward_tasks > 0 ){
            $user->reward_tasks -=1;
            $user->update();
         }
            
        $checkWithdraw = Withdraw::where('user_id',Auth::Id())->where('status','approved')->first();

        $tasks = Task::where('status', 'active')
        ->when(!isset($checkWithdraw), function ($query) {
            $query->where('task_type', '!=', 'review');
        })
        ->when(isset($user->userPlan) && $user->userPlan->watch_videos <= 10, function ($query) {
            $query->where('duration', '>', 30);
        })
        ->when(isset($user->userPlan) && $user->userPlan->watch_videos > 10, function ($query) {
            $query->where('duration', '<', 30);
        })
        ->orderBy('task_type', 'asc')
        ->get();
    
        $userTasks = TaskView::where('user_id', $user->id)->get();
        $nextTask = $this->getCurrentTask($tasks, $userTasks);
    
        if(isset($nextTask)){
            return redirect()->route('user.task.watch',Crypt::encryptString($nextTask->id.'|'.auth()->user()->id))->with('message','Your view has been counted! You have got '.$plan->daily_income.'USD to your account after 30 mint!');
        }
        return redirect()->route('user.dashboard')->with('message','Your view has been counted! You have got '.$plan->daily_income.'USD to your account balance after 30 mint');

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

    public function checkLimit(){
        $user = User::find(Auth::Id());
        $currentCard = PurchaseCard::where('user_id',Auth::Id())->where('plan_id',Auth::user()->plan)->first();
        $beforeMay15 = PurchaseCard::where('user_id',Auth::Id())->whereDate('created_at', '<', '2025-05-16')->sum('amount');
        $afterMay15Id = PurchaseCard::where('user_id',Auth::Id())->whereDate('created_at', '>=', '2025-05-16')->pluck('plan_id');
        $earningLimitBefore = $beforeMay15 * 3;
       
        $earningLimit = Plan::whereIn('id',$afterMay15Id)->sum('income');
        $totalEarningLimit = $earningLimitBefore + $earningLimit + 5;
        $totalTaskEarning = TaskView::where('user_id',Auth::Id())->sum('amount');
        if($totalTaskEarning > $totalEarningLimit){
            return redirect()->route('user.dashboard')->with('error','You have reached your current plans earning limit. Upgrade your plan to unlock higher earning potential.');
        }
    }
        

}
