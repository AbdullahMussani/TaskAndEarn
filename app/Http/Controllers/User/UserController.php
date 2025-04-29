<?php

namespace App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Profit;
use App\Models\Kyc;
use App\Models\Withdraw;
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

class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:browse_user']);
    }
    public function dashboard(){
   
        $user = auth()->user();
        if ($user->created_at >= '2025-03-03 00:00:00' && $user->created_at < '2025-03-06 00:00:00') {
            if ($user->remarks != 'update-form') {
                return view('user.form');
            }
        }
    
        $referrals = Referral::where('parent_id', Auth::Id())->count();
        $reffEarning = ReffEarning::where('user_id',Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $reffBonus = Reward::where('user_id',Auth::Id())->where('remarks','referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        if($user->check_balance == 0 || $user->check_balance == 1 || $user->check_balance == 2 || $user->check_balance == 3 ){
        $cardPurchase = PurchaseCard::where('payment_method','balance')->where('user_id',Auth::Id())->sum('amount');
        $totalWithdraw = Withdraw::where('user_id',Auth::Id())->whereIn('status',['pending','proccess','approved','paid'])->where('withdraw_method','task-earning')->sum(\DB::raw('amount + charges'));
        $totalExpense = $totalWithdraw + $cardPurchase ;
        $remBalance = $totalEarning - $totalExpense;
        if($remBalance < 0){
            $adView = new TaskView();
            $adView->user_id = $user->id;
            $adView->task_id = 90;
            $adView->amount = abs($remBalance);
            $adView->status = 'approved';
            $adView->vdt = Date('Y-m-d');
            $adView->save();
            $user->balance = 0;
        }
        else{
            $user->balance = $remBalance;
        }
        $user->check_balance = 4;
        $user->update();
        }
        $checkWithdraw = Withdraw::where('user_id',Auth::Id())->where('status','approved')->first();
        $view = TaskView::where('user_id',auth()->user()->id)->where('vdt',Date('Y-m-d'))->pluck('task_id')->toArray();
        $viewTask = Task::whereIn('id',$view)->get();
        $plan = Plan::find(Auth::user()->plan);
        $cardBuy = PurchaseCard::where('user_id',$user->id)->sum('amount');
        $threeX = $cardBuy * 3;
        $threeX = $threeX + 5;
        

 $tasks = Task::where('status', 'active')
    ->when(!isset($checkWithdraw), function ($query) {
        $query->where('task_type', '!=', 'review');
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
        $remainingTasks = $plan->watch_videos - $countTodayTasks;     
        $level = auth()->user()->plan;
        $percentage = ( $countTodayTasks / $plan->watch_videos) * 100;
        $progress = [
            0 => 0,
            1 => 20,
            2 => 40,
            3 => 60,
            4 => 80,
            5 => 100,
        ][$level];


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
   
      $merchant = Merchant::where('user_id',Auth::Id())->first();

        if(Auth::user()->hasRole('Admin')){
            return redirect()->route('admin.dashboard');
        }
        else if(Auth::user()->hasRole('Merchnat')){
            return redirect()->route('user.merchant.dashboard');
        }
        else if(Auth::user()->hasRole('User')){
            return view("user.dashboard",get_defined_vars());
        }
        else{
            return redirect()->back();
        }
    }

    public function userData(Request $request){
        $user = User::find(Auth::Id());
        $reffEarning = ReffEarning::where('user_id',Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $reffBonus = Reward::where('user_id',Auth::Id())->where('remarks','referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        $totalDeposit = Deposit::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $totalWithdraw = Withdraw::where('user_id',Auth::Id())->whereIn('status',['approved','paid'])->sum(\DB::raw('amount + charges'));
        $pendingWithdraw = Withdraw::where('user_id',Auth::Id())->whereIn('status',['pending','proccess'])->sum(\DB::raw('amount + charges'));
        $todayEarning = TaskView::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->where('status','approved')->sum('amount');
        $lvl1Reff = User::where('referral_id',$user->id)->count();
        $totalProfit = Profit::where('user_id',$user->id)->sum('profit');
        $totalLevelIncome = LevelBonus::where('user_id',$user->id)->sum('amount');
        $reffReward = Reward::where('user_id',Auth::Id())->where('remarks','referral_reward')->sum('amount');
        $cardPurchase = PurchaseCard::where('payment_method','balance')->where('user_id',Auth::Id())->sum('amount');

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

    public function profile(){
        $accounts = Account::where('user_id',Auth::Id())->where('status','active')->get();
        $countries  = DB::table('countries')->get();
        $userkyc = Kyc::where('user_id',Auth::Id())->first();
        return view('user.profile',get_defined_vars());
    }

    public function changePassword(Request $request){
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

    public function watchTask($hash){
        $decrypted = Crypt::decryptString($hash);
        $dcdata  = explode('|', $decrypted);

        $id = $dcdata[0];

        if($dcdata[1] != auth()->user()->id){
            $notify[] = ['error',"Opps! You are not aligable for this link"];
            return redirect()->route('user.dashboard')->with($notify);
        }

        $twoHoursAgo = now()->subHours(2);
        $recentWatches = TaskView::where('user_id', Auth::Id())
                              ->where('created_at', '>=', $twoHoursAgo)
                              ->count();
        if ($recentWatches >= 8) {
            return redirect()->route('user.dashboard')->with('error','You have reached the limit. Please wait 2 hours before watching more tasks.');
        }

        if(Auth::user()->status == 'blocked'){
            return redirect()->back()->with('error','You Account is blocked!');
        }
        $task = Task::where('id',$id)->where('status','active')->firstOrFail();
       
        $viewads = TaskView::where('user_id',auth()->user()->id)->get();
        $plan = Plan::find(Auth::user()->plan);
        $card = PurchaseCard::where('user_id',Auth::Id())->where('plan_id',Auth::user()->plan)->first();
        if ($card && $card->isExpired()) {
            // If the card is expired, block access to tasks
            return redirect()->back()->with('error','Your card has expired. You cannot access tasks.');
        }

        $countTodayTasks = TaskView::where('user_id', Auth::Id())
        ->whereDate('created_at', Carbon::today())
        ->count();
        $remainingTasks = $plan->watch_videos - $countTodayTasks;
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

        if (!canUserViewTask($id)) {
            return redirect()->route('user.dashboard')->with('error','Too many users from your network have viewed this task.');

        }

        $lastTaskView = TaskView::where('user_id', Auth::id())
        ->latest()
        ->first();
  
        if(isset($lastTaskView) && $id == $lastTaskView->task_id ){
            return redirect()->route('user.dashboard')->with('error','You Already Watch This Task.');
        }
    
        // Invalidate token to prevent re-use
        session()->forget('task_submit_token');

        
        $user = auth()->user();
        $card = PurchaseCard::where('user_id',Auth::Id())->where('plan_id',Auth::user()->plan)->first();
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
        $remainingTasks = $plan->watch_videos - $countTodayTasks;
        if($remainingTasks < 1){
            return redirect()->back()->with('error','Your Today Tasks Completed!');
        }
    
        $ptc->increment('showed');
        $ptc->decrement('remain');
        $ptc->update();
          
         $adView = new TaskView();
         $adView->user_id = $user->id;
         $adView->task_id = $ptc->id;
         $adView->amount = $ptc->amount;
         $adView->status = 'proccess';
         $adView->vdt = Date('Y-m-d');
         $adView->ip_address = getUserIpAddr();
         $adView->save();
            

    $checkWithdraw = Withdraw::where('user_id',Auth::Id())->where('status','approved')->first();
        $tasks = Task::where('status', 'active')
        ->where(function ($query) use ($checkWithdraw) {
            if (!isset($checkWithdraw)) {
                $query->where('task_type','!=', 'review');
            }
        })
        ->orderBy('task_type','asc')
        ->get();
        $userTasks = TaskView::where('user_id', $user->id)->get();
        $nextTask = $this->getCurrentTask($tasks, $userTasks);
    
        if(isset($nextTask)){
            return redirect()->route('user.task.watch',Crypt::encryptString($nextTask->id.'|'.auth()->user()->id))->with('message','Your view has been counted! You have got '.$ptc->amount.'USD to your account after 30 mint!');
        }
        return redirect()->route('user.dashboard')->with('message','Your view has been counted! You have got '.$ptc->amount.'USD to your account balance after 30 mint');

    }


    public function getUserAccount($id){
        $paymentMethod = Account::find($id);
        return response()->json([
        'account_type' => $paymentMethod->account_type ?? '',
          'bank_name' => $paymentMethod->bank_name ?? '',
          'account_title' => $paymentMethod->account_title,
          'account_number' => $paymentMethod->account_number,
        ]);
    }

     

   

    public function upgradePlan($plan){
        $plan = Plan::where('title',$plan)->first();
       
        return view('user.upgrade-plan',get_defined_vars());
    }

    public function purchasePlan(Request $request,$id){
        $request->validate([
            'payment_method' => ['required', 'string', 'max:255'],
        ]);
        
        $plan = Plan::find($id);
        $user = User::find(Auth::Id());
        if($plan->id <= $user->plan ){
            return redirect()->back()->with('error','You Already purchase this card.');
        }
        

            $amount = $plan->amount;
            if($request->payment_method == 'deposit'){
                if($amount > $user->total_deposits){
                    return redirect()->back()->with('error','Your deposit amount is not enough to purchase this card.');
                }
                $user->total_deposits -= $amount;
                $user->plan = $plan->id;
            }
            else if($request->payment_method == 'balance'){
             
                if($amount > $user->balance){
                    return redirect()->back()->with('error','Your Balance amount is not enough to purchase this card.');
                }
                $user->balance -= $amount;
                $user->plan = $plan->id;
            }
            else{
                return redirect()->back();
            }
       
        $transaction = new PurchaseCard();
        $transaction->user_id = $user->id;
        $transaction->payment_method = $request->payment_method;
        $transaction->trx = getTrx();
        $transaction->plan_id = $plan->id;
        $transaction->currency = 'USD';
        $transaction->amount = $amount;
        $transaction->status = 'approved';
        $transaction->save();
        $user->update();

        if(isset($user->referral_id)){
            $lvl1 = User::find($user->referral_id);
            if(isset($lvl1)){
               $plan = Plan::find($lvl1->plan);
               if(isset($plan) && $plan->id > 3){
               $per = $amount * ($plan->lvl1/100);
               $addEarning = new ReffEarning();
               $addEarning->user_id = $lvl1->id;
               $addEarning->from = $user->id;
               $addEarning->level = 1;
               $addEarning->remarks = 'card-purchase';
               $addEarning->task_id = $plan->id;
               $addEarning->percentage = $plan->lvl1;
               $addEarning->amount = $per;
               $addEarning->save();
               $lvl1->total_earning += $per;
               $lvl1->balance += $per;
               $lvl1->referral_income += $per;
               $lvl1->update();
               }
               if(isset($lvl1->referral_id)){
                $lvl2 = User::find($lvl1->referral_id);
                if(isset($lvl2)){
                    $plan2 = Plan::find($lvl2->plan);
                    if(isset($plan2) && $plan2->id > 3){
                    $per =  $amount * ($plan2->lvl2/100);
                    $addEarning = new ReffEarning();
                    $addEarning->user_id = $lvl2->id;
                    $addEarning->from = $user->id;
                    $addEarning->level = 2;
                    $addEarning->remarks = 'card-purchase';
                    $addEarning->task_id = $plan2->id;
                    $addEarning->percentage = $plan2->lvl2;
                    $addEarning->amount = $per;
                    $addEarning->save();
                    $lvl2->total_earning += $per;
                    $lvl2->balance += $per;
                    $lvl2->referral_income += $per;
                    $lvl2->update();
                    }
                    if(isset($lvl2->referral_id)){
                        $lvl3 = User::find($lvl2->referral_id);
                        if(isset($lvl3)){
                            $plan3 = Plan::find($lvl3->plan);
                            if(isset($plan3) && $plan3->id > 3){
                            $per =  $amount * ($plan3->lvl3/100);
                            $addEarning = new ReffEarning();
                            $addEarning->user_id = $lvl3->id;
                            $addEarning->from = $user->id;
                            $addEarning->level = 3;
                            $addEarning->remarks = 'card-purchase';
                            $addEarning->task_id = $plan3->id;
                            $addEarning->percentage = $plan3->lvl3;
                            $addEarning->amount = $per;
                            $addEarning->save();
                            $lvl3->total_earning += $per;
                            $lvl3->balance += $per;
                            $lvl3->referral_income += $per;
                            $lvl3->update();
                            }
                        }
                    }
                }
            }
        }
    }
                   
    sendMail([

        'view' => 'mail.card-purchase',
        'to' => $user->email,
        'name' => $user->name,
        'subject' => 'Card purchase at '.env('APP_NAME'),
        'data' => [
            'id'=> $user->id,
            'name'=> $user->name,
            'email'=> $user->email,
            'planName'=> $plan->title ?? 'n/a',
            'planAmount'=> $plan->amount ?? 'n/a',
            'taskLimit'=> $plan->watch_videos ?? 'n/a',
            'date' =>  Carbon::now()->format('l, F j, Y'),
        ]
]);
        Session::flash('message', 'Congratulation! Your account upgrade to Level'.$plan->id); 
        return redirect()->route('user.dashboard')->with('message','Congratulation! Your account upgrade to Level'.$plan->id);
    }

    public function accountStore(Request $request){
    
        $request->validate([
            'account_type' => ['required', 'string', 'max:555'],
        ]);
        if($request->account_type == 'paypal'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'usdt'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'bank'){
            $request->validate([
                'bank_name' => ['required', 'string', 'max:555'], 
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else{
            $request->validate([
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }
       

        $user = User::find(Auth::Id());
        $chckAccount = Account::where('account_number',$request->account_number)->first();
        if(isset($chckAccount)){
        Session::flash('message', 'Your '.$request->account_number.' Account Already Exist!'); 
        return redirect()->back()->with('error','Your '.$request->account_number.' Account Already Exist!');
        }

        $chckAccountType = Account::where('user_id',Auth::Id())->where('account_type',$request->account_type)->first();
        if(isset($chckAccount)){
        Session::flash('message', 'Your '.$request->account_type.' Account Already Exist!'); 
        return redirect()->back()->with('error','Your '.$request->account_type.' Account Already Exist!');
        }
        $account = new Account();
        $account->user_id = $user->id;
        $account->bank_name = $request->bank_name;
        $account->account_type = $request->account_type;
        $account->account_title = $request->account_title;
        $account->account_number = $request->account_number;
        $account->save();

        Session::flash('message', 'Your '.$request->account_type.' Account Updated Successfully!'); 
        return redirect()->route('user.profile')->with('message','Your '.$request->account_type.' Account Updated Successfully!');

    }

    public function accountUpdate(Request $request){
        
        $request->validate([
            'account_type' => ['required', 'string', 'max:555'],
            'otp_code' => ['required', 'string', 'max:555'],
        ]);
        if($request->account_type == 'paypal'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'usdt'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'bank'){
            $request->validate([
                'bank_name' => ['required', 'string', 'max:555'], 
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else{
            $request->validate([
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }
       

        $user = User::find(Auth::Id());
        $chckAccount = Account::where('account_number',$request->account_number)->first();
        if(isset($chckAccount)){
        Session::flash('message', 'Your '.$request->account_type.' Account Already Exist!'); 
        return redirect()->back()->with('error','Your '.$request->account_type.' Account Already Exist!');
        }
        $account = new Account();
        $account->user_id = $user->id;
        $account->bank_name = $request->bank_name;
        $account->account_type = $request->account_type;
        $account->account_title = $request->account_title;
        $account->account_number = $request->account_number;
        $account->save();
        $oldAccount = Account::find($request->old_account);
        $oldAccount->status ='old';
        $oldAccount->update();

        Session::flash('message', 'Your '.$request->account_type.' Account Updated Successfully!'); 
        return redirect()->route('user.profile')->with('message','Your '.$request->account_type.' Account Updated Successfully!');

    }

    public function avatarUpdate(Request $request){
        $request->validate([
            'avatar' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $user = User::where('id' , Auth::Id())->first();
        if($request->hasfile('avatar')){
              $string = mt_rand(300000, 400000);
              $image = $request->file('avatar');
              $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
              $img = Image::make($image);
              $img->encode('jpg', 75); 
              $filePath = 'uploads/users/'. $name;
              Storage::disk('spaces')->put($filePath, $img,'public');
              $user->avatar = 'uploads/users/'.$name;
              $user->update();
          }else {
              $user->update();
          }
          return redirect()->route('user.profile')->with('message', 'Profile Image Upload Succesfully');
    }

    public function purchase($plan){
        return redirect()->route('user.upgrade.plan',$plan);
    }

    public function cards(){
        $plans = Plan::get();
        return view('user.cards',get_defined_vars());
    }


    public function userLoginAdmin(){
        if (session()->get('back_to_admin')) {
            $adminid = session()->get('Admin_Id');
            session()->put('back_to_admin', false);
 
            Session::remove('adminUserType');
            Session::remove('adminUserObj');
 
            \Auth::loginUsingId(User::where('id', $adminid)->first()->id);

            return redirect()->route('admin.users');
        }
    }

    public function pioneerAchiver(Request $request){
    $check = PioneerForm::where('user_id',Auth::Id())->first();
    if(isset($check)){
        return redirect()->back()->with('error','You Already Register');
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
    return redirect()->route('user.dashboard')->with('message','Your Detail Submited Successfully!');

    }

    // user earnings logs
    public function userProfit(){
        $profits = Profit::where('user_id',Auth::Id())->get();
        $withdrawProfit = Withdraw::where('user_id',Auth::Id())->where('withdraw_method','profit-balance')->whereIn('status',['pending','proccess','approved','paid'])->sum(\DB::raw('amount + charges'));
        return view('user.logs.profit',get_defined_vars());
    }

    public function levelIncome(){
        $levelIncome = LevelBonus::where('user_id',Auth::Id())->get();
        $withdrawProfit = Withdraw::where('user_id',Auth::Id())->where('withdraw_method','level-income')->whereIn('status',['pending','proccess','approved','paid'])->sum(\DB::raw('amount + charges'));
        return view('user.logs.level-income',get_defined_vars());
    }

    public function teamBonus(){
        $teamBonus = ReffEarning::where('user_id',Auth::Id())->get();
        return view('user.logs.team-bonus',get_defined_vars());
    }

    public function cardPurchase(){
        $cardPurchase = PurchaseCard::where('user_id',Auth::Id())->get();
        return view('user.logs.card-purchase',get_defined_vars());
    }

    public function referrals(){
        $referrals = Referral::where('parent_id',Auth::Id())->get();

        $lvl1 = Referral::where('parent_id',Auth::Id())->where('level','level1')->count();
        $lvl2 = Referral::where('parent_id',Auth::Id())->where('level','level2')->count();
        $lvl3 = Referral::where('parent_id',Auth::Id())->where('level','level3')->count();
        $reffEarning = Reward::where('user_id',Auth::Id())->where('remarks','referral_reward')->sum('amount');
        $fiveReffReward = User::where('referral_id',Auth::Id())->whereDate('created_at', '<', '2025-02-15')->count();
        $tenReffReward = User::where('referral_id',Auth::Id())->whereDate('created_at', '>=', '2025-02-15')->count();
        $lvl1Id = Referral::where('parent_id',Auth::Id())->where('level','level1')->pluck('child_id');
        $lvl2Id = Referral::where('parent_id',Auth::Id())->where('level','level1')->pluck('child_id');
        $lvl3Id = Referral::where('parent_id',Auth::Id())->where('level','level1')->pluck('child_id');
        $lvl1Invest = Investment::whereIn("user_id",$lvl1Id)->where('status','approved')->sum('amount');
        $lvl2Invest = Investment::whereIn("user_id",$lvl2Id)->where('status','approved')->sum('amount');
        $lvl3Invest = Investment::whereIn("user_id",$lvl3Id)->where('status','approved')->sum('amount');
        return view('user.referral',get_defined_vars());
    }


    public function referralsAjax()
    {
        $cardData = DB::table('purchase_cards')
        ->select('user_id',
            DB::raw('COUNT(*) as total_card_entries'),
            DB::raw('SUM(amount) as total_card_amount')
        )
        ->groupBy('user_id');
        $referrals = Referral::where('referrals.parent_id', Auth::id())
            ->join('users as u', 'referrals.child_id', '=', 'u.id')
    
            // Join KYC table
            ->leftJoin('kycs as kyc', 'u.id', '=', 'kyc.user_id')
    
            // Join today's task views
            ->leftJoin('task_views as tv', function ($join) {
                $join->on('u.id', '=', 'tv.user_id')
                    ->whereDate('tv.created_at', today());
            })
    
            // Join plans table
            ->leftJoin('plans as p', 'u.plan', '=', 'p.id')
    
            // Total approved investments
            ->leftJoin('investments as inv', function ($join) {
                $join->on('u.id', '=', 'inv.user_id')
                    ->where('inv.status', '=', 'approved');
            })
    
            ->leftJoinSub($cardData, 'card_stats', function ($join) {
                $join->on('u.id', '=', 'card_stats.user_id');
            })
    
    
            // Select all required fields
            ->select(
                'referrals.*',
                'u.username as child_username',
                'u.email as child_email',
                'kyc.status as kyc_status',
                'kyc.phone_number as phoneno',
                'p.title as plan_name',
                DB::raw('SUM(tv.amount) as today_earning'),
                DB::raw('SUM(inv.amount) as total_investment'),
                DB::raw('COALESCE(card_stats.total_card_entries, 0) as total_card_entries'),
                DB::raw('COALESCE(card_stats.total_card_amount, 0) as total_card_amount')
            )
    
            // Group by all non-aggregated fields
            ->groupBy(
                'referrals.id',
                'u.username',
                'u.email',
                'kyc.status',
                'kyc.phone_number',
                'p.title',
                'card_stats.total_card_entries',
                'card_stats.total_card_amount'
            );
    
     
   
        return datatables()->of($referrals)
            ->addIndexColumn()
    
            ->addColumn('username', fn($row) => $row->child_username)
            ->addColumn('email', fn($row) => $row->child_email)
            ->addColumn('phoneno', fn($row) => $row->phoneno ?? 'N/A')
            ->addColumn('todayEarning', fn($row) => number_format($row->today_earning ?? 0, 4))
            ->addColumn('userkyc', fn($row) => $row->kyc_status ?? 'Not Submitted')
            ->addColumn('userplan', fn($row) => $row->plan_name ?? 'No Plan')
            ->addColumn('totalInvestment', fn($row) => number_format($row->total_investment ?? 0, 2))
            ->addColumn('totalCardsBought', fn($row) => $row->total_card_entries ?? 0)
            ->addColumn('totalCardAmount', fn($row) => number_format($row->total_card_amount ?? 0, 2))
    
            ->rawColumns(['username', 'email', 'phoneno', 'todayEarning', 'userkyc', 'userplan', 'totalInvestment', 'totalCardsBought', 'totalCardAmount'])
            ->make(true);
    }
    

    public function verifyAccount(Request $request){
        $user = User::find(Auth::Id());
        $number = ltrim($request->account, '0');
        $number = str_replace(' ', '', $number);
        
        checkAccount($number,$user);
        $user->remarks = 'update-form';
        $user->update();
        return redirect()->route('user.dashboard');
        
    }

    public function convertToMerchant(){
        $plans = MerchantPlan::get();
        return view('user.merchant-form',get_defined_vars());
    }

    public function merchantStore(Request $request){
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000',
            'payment_method' => ['required', 'string', 'max:255'],
            'merchant_id' => ['required', 'string', 'max:255'],
            'trans_id' => ['required', 'string', 'max:255'],
            'attachment' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'confirm_deposit' => 'required|accepted',
        ]);
        $checkMerchant = Merchant::where('user_id',Auth::Id())->first();
        if(isset($checkMerchant)){
            return redirect()->back()->with('error','Your request for merchant account already submited');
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

        if($request->hasfile('attachment')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('attachment');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/deposits/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $merchant->attachment = 'uploads/deposits/'.$name;
          
        }
        $merchant->save();
        return redirect()->route('user.dashboard')->with('message','Your Request for merchant account send successfully!');
    }

    // edit account detail
    public function accountEdit($id){
        $decrypted = Crypt::decryptString($id);
        $dcdata  = explode('|', $decrypted);

        $id = $dcdata[0];
        $userId = $dcdata[1];
        $account = Account::find($id);
        return view('user.edit-account',get_defined_vars());
   
    }

    public function sendOtp(Request $request){
        $request->validate([
            'type' => 'required|in:change_account',
        ]);
        $user = User::find(Auth::Id());
        $lastOtp = Otp::where('user_id', auth()->id())
        ->where('type', $request->type)
        ->latest()
        ->first();

    if ($lastOtp && $lastOtp->created_at->diffInSeconds(now()) < 60) {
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

        sendMail([

            'view' => 'mail.otp',
            'to' => $user->email,
            'name' => $user->name,
            'subject' => 'OTP Verification at '.env('APP_NAME'),
            'data' => [
                'id'=> $user->id,
                'name'=> $user->name,
                'email'=> $user->email,
                'otp'=> $otp,
            ]
    ]);
    return response()->json(['message' => 'OTP sent successfully']);
    }

public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|numeric',
        'type' => 'required|string|in:change_account',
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

public function teamBonusAjax(){
   
    $teambonus = ReffEarning::where('reff_earnings.user_id', Auth::id())
        ->join('users as u', 'reff_earnings.user_id', '=', 'u.id')
        // Select all required fields
        ->select(
            'reff_earnings.*',
            'u.username as user_username',
            'u.email as user_email',
        )

        // Group by all non-aggregated fields
        ->groupBy(
            'reff_earnings.id',
            'u.username',
            'u.email',
          
        );

 

    return datatables()->of($teambonus)
        ->addIndexColumn()

        ->addColumn('username', fn($row) => $row->user_username)
        ->addColumn('email', fn($row) => $row->user_email)
        ->addColumn('from', fn($row) => $row->From->username ?? 'n/a')
        ->addColumn('amount', fn($row) => number_format($row->amount,3 ?? ''))
        ->addColumn('currency', fn($row) => 'USD')

        ->rawColumns(['username', 'email','from','currency','amount'])
        ->make(true);
}

}
