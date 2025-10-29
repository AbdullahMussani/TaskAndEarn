<?php

namespace App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Profit;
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
        $reffBonus = Reward::where('user_id',Auth::Id())->whereIn('remarks',['referral_reward','card_purchase'])->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        $cardPurchase = PurchaseCard::where('user_id',Auth::Id())->sum('amount');
        $setLimit = $cardPurchase * 1.1;
        if($user->check_balance == 0 || $user->check_balance == 1 || $user->check_balance == 2 || $user->check_balance == 3 ){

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
   
      $merchant = Merchant::where('user_id',Auth::Id())->first();
      $userKyc = Kyc::where('user_id',Auth::Id())->first();


        $currentCard = PurchaseCard::where('user_id',Auth::Id())->where('plan_id',Auth::user()->plan)->first();
        $planDurationDays = $plan->expire; // Duration of the plan in days
        if(isset($currentCard)){
        $expiryDate = Carbon::parse($currentCard->created_at)->addDays($planDurationDays);
        
        $remainingDays = Carbon::now()->diffInDays($expiryDate, false); // false: returns negative if expired

        if ($remainingDays <= 0) {
            $expire = "Your plan expires in 0 days";
        } else {
            $expire = "Your plan expires in $remainingDays days";
        }
    }
    else{
        $expire = "Your plan expires in 0 days";
    }


        $checkActiveCard = PurchaseCard::where('user_id',Auth::Id())->where('status','approved')->first();
        $currentCard = PurchaseCard::where('user_id', $user->id)
        ->where('plan_id',$user->plan)
        ->orderBy('created_at', 'desc')
        ->first();

        $basicCardPromo = PurchaseCard::where('user_id', Auth::id())
        ->where('status', 'expire')
        ->where('plan_id',1)
        ->where('tp_bonus_given', false)
        ->whereDate('card_expired_at', '>', Carbon::create(2025, 7, 6))
        ->first();


    
        // Check user's current plan from user table
$currentPlanId = $user->invest_plan ?? null;

// ✅ If plan_id == 6 → 2x, otherwise 3x
$multiplier = ($currentPlanId == 6) ? 2 : 3;

// --- Calculate investments and earnings only if user has an active plan ---
$totalInvested = Investment::where('user_id', $user->id)
    ->where('status', 'approved')
    ->sum('amount');

$totalProfit = Profit::where('user_id', $user->id)->sum('profit');
$levelBonus = LevelBonus::where('user_id', $user->id)->sum('amount');

$investWithdraw = Withdraw::where('user_id', $user->id)
    ->whereNotIn('withdraw_method', [
        'profit-balance', 'level-income', 'task-earning', 
        'return', 'eid-reward', 'card-cashback'
    ]);

$totalWithdrawn = $investWithdraw->sum('amount');

// ✅ Only calculate earning limit if total invested > 0
if ($totalInvested > 0) {
    $totalEarningLimit = $totalInvested * $multiplier;
    $totalEarned = $totalProfit + $levelBonus + $totalWithdrawn;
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
    
        // Finally, calculate total withdraw (amount + charges)
        $totalWithdraw = $query->sum(\DB::raw('amount + charges'));        
        $pendingWithdraw = Withdraw::where('user_id',Auth::Id())->whereIn('status',['pending','proccess'])->sum(\DB::raw('amount + charges'));
        $todayEarning = TaskView::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->where('status','approved')->sum('amount');
        $lvl1Reff = User::where('referral_id',$user->id)->count();
        $totalProfit = Profit::where('user_id',$user->id)->sum('profit');
        $totalLevelIncome = LevelBonus::where('user_id',$user->id)->sum('amount');
        $reffReward = Reward::where('user_id',Auth::Id())->whereIn('remarks',['referral_reward','card_purchase_reward'])->sum('amount');
        $cardPurchase = PurchaseCard::where('user_id',Auth::Id())->sum('amount');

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
        return redirect()->back()->with('error', 'Contact with support.');


        $request->validate([
            'payment_method' => ['required', 'string', 'max:255'],
        ]);
     

        $userPlan = Plan::find($id);
        if($id == 15){
            return redirect()->back()->with('error', 'Contact with support.');
        }
        $user = User::find(Auth::Id());
        if (in_array($userPlan->id, [1,2,3,4,5,6,7,8,9,10,11,12,13,14,15]) ) {
            return redirect()->back()->with('error', '');
        }
        
            $amount = $userPlan->amount;
            if($request->payment_method == 'deposit'){
                if($amount > $user->total_deposits){
                    return redirect()->back()->with('error','Your deposit amount is not enough to purchase this card.');
                }
                $user->total_deposits -= $amount;
                $user->plan = $userPlan->id;
            }
            else if($request->payment_method == 'tpbalance'){
             
                if($amount > $user->tp_balance){
                    return redirect()->back()->with('error','Your TP Balance amount is not enough to purchase this card.');
                }
                $user->tp_balance -= $amount;
                $user->plan = $userPlan->id;
            }
            else{
                return redirect()->back();
            }
       
        $transaction = new PurchaseCard();
        $transaction->user_id = $user->id;
        $transaction->payment_method = $request->payment_method;
        $transaction->trx = getTrx();
        $transaction->plan_id = $userPlan->id;
        $transaction->currency = 'USD';
        $transaction->earning_limit = $amount * 2;
        $transaction->amount = $amount;
        $transaction->status = 'approved';
        $transaction->save();
        $user->update();
        //  Basic card promo
        $basicCardPromo = PurchaseCard::where('user_id', Auth::id())
        ->where('status', 'expire')
        ->where('plan_id',1)
        ->where('tp_bonus_given', false)
        ->whereDate('card_expired_at', '>', Carbon::create(2025, 7, 6))
        ->first();
        if ($basicCardPromo && now()->diffInDays($basicCardPromo->card_expired_at) <= 7 &&  $transaction->plan_id > 2) {
            // Reward 500 TP
            $user->tp_points += 100;
            $user->reward_tasks += 5;
            $user->update();
        
            $basicCardPromo->tp_bonus_given = true;
            $basicCardPromo->update();

            $rewards = new Reward();
            $rewards->user_id = $user->id;
            $rewards->trx = getTrx();
            $rewards->amount = 0;
            $rewards->detail = '200TP + 5 Extra Tasks';
            $rewards->remarks = 'basic_card_expire_promo';
            $rewards->save();
        }

        // above basic card purchase bonus
        if($transaction->plan_id >=2){
            $user->tp_points += 500;
            $user->update();
            
            $rewards = new Reward();
            $rewards->user_id = $user->id;
            $rewards->trx = getTrx();
            $rewards->amount = 0;
            $rewards->detail = '500TP reward on card purchase';
            $rewards->remarks = 'basic_card_above_purcase_bonus';
            $rewards->save();
        }
    //    Reward Setting 
        if(isset($user->referral_id)){
            $lvl1 = User::find($user->referral_id);
            if(isset($lvl1)){
               $plan1 = Plan::find($lvl1->plan);
               if(isset($plan1) && $plan1->lvl1 > 0) {
               $per = $amount * ($plan1->lvl1/100);
               $addEarning = new ReffEarning();
               $addEarning->user_id = $lvl1->id;
               $addEarning->from = $user->id;
               $addEarning->level = 1;
               $addEarning->remarks = 'card-purchase';
               $addEarning->task_id = $plan1->id;
               $addEarning->percentage = $plan1->lvl1;
               $addEarning->amount = $per;
               $addEarning->save();
               $lvl1->total_earning += $per;
               $lvl1->balance += $per;
               $lvl1->referral_income += $per;
               $lvl1->total_task_earning += $per;
               $lvl1->update();
               }
               if(isset($lvl1->referral_id)){
                $lvl2 = User::find($lvl1->referral_id);
                if(isset($lvl2)){
                    $plan2 = Plan::find($lvl2->plan);
                    if (isset($plan2) && $plan2->lvl2 > 0) {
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
                    $lvl2->total_task_earning += $per;
                    $lvl2->update();
                    }
                    if(isset($lvl2->referral_id)){
                        $lvl3 = User::find($lvl2->referral_id);
                        if(isset($lvl3)){
                            $plan3 = Plan::find($lvl3->plan);
                            if (isset($plan3) && $plan3->lvl3 > 0) {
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
                            $lvl3->total_task_earning += $per;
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
            'planName'=> $userPlan->title ?? 'n/a',
            'planAmount'=> $userPlan->amount ?? 'n/a',
            'taskLimit'=> $userPlan->watch_videos ?? 'n/a',
            'date' =>  Carbon::now()->format('l, F j, Y'),
        ]
]);
        Session::flash('message', 'Congratulation! Your account upgrade to '.$userPlan->title); 
        return redirect()->route('user.dashboard')->with('message','Congratulation! Your account upgrade to '.$userPlan->title);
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
        $user = User::find(Auth::Id());
        $plans = Plan::where('id','>',15)
             ->whereNotIn('title', ['networker','starter'])
             ->get();
        $starter = Plan::where('title','starter')->first();
        $networker = Plan::where('title','networker')->first();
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
        $balancePurchase = PurchaseCard::where('payment_method','balance')->where('user_id',Auth::Id())->sum('amount');
        $depositPurchase = PurchaseCard::where('payment_method','deposit')->where('user_id',Auth::Id())->sum('amount');
        $walletPurchase = PurchaseCard::where('payment_method','wallet-balance')->where('user_id',Auth::Id())->sum('amount');
        $paymentMethods = Account::where('user_id',Auth::Id())->get();
        $cardPurchase = PurchaseCard::where('user_id',Auth::Id())->orderBy('created_at','asc')->get();
        return view('user.logs.card-purchase',get_defined_vars());
    }

    public function lastMonthProfit(){
        $firstDayOfLastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastDayOfLastMonth = Carbon::now()->subMonth()->endOfMonth();
    
        $lastProfit = Profit::where('user_id', Auth::Id())
        ->whereBetween('created_at', [$firstDayOfLastMonth, $lastDayOfLastMonth])
         ->get();
        return view('user.logs.last-month-profit',get_defined_vars());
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
        $lvl2Id = Referral::where('parent_id',Auth::Id())->where('level','level2')->pluck('child_id');
        $lvl3Id = Referral::where('parent_id',Auth::Id())->where('level','level3')->pluck('child_id');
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

        $approvedInvestments = DB::table('investments')
        ->select('user_id', DB::raw('SUM(amount) as total_approved_investment'))
        ->where('status', 'approved')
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
            ->leftJoinSub($approvedInvestments, 'inv', function ($join) {
                $join->on('u.id', '=', 'inv.user_id');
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
                DB::raw('COALESCE(inv.total_approved_investment, 0) as total_investment'),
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

   

    public function sendOtp(Request $request){
        $request->validate([
            'type' => 'required|in:change_account,withdrawal,wallet_transfer,verify_email',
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

public function teamBonusAjax(){
   
    $teambonus = ReffEarning::where('reff_earnings.user_id', Auth::id())->orderBy('id','desc')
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


public function setTotalEarning(){
   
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
            $adView->vdt = '2025-05-23 14:53:27';;
            $adView->ip_address = 'balance_correction';
            $adView->created_at ='2025-05-23 14:53:27';;
            $adView->updated_at = '2025-05-23 14:53:27';;
            $adView->save();
        }
    }
}

public function rewards(){
    $reffRewards = Reward::where('user_id',Auth::Id())->whereNotIn('remarks',['eidi_reward'])->get();
    return view('user.logs.rewards',get_defined_vars());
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
    } 
    elseif ($data->remarks == 'BASIC CARD') {
        $tp = 13500;
        $user->tp_points += 13500;
    }
    $user->update();
    $data->status = 'redeem';
    $data->update();
    return response()->json(['success' => true]);
    return redirect()->route('user.reward')->whith('message','TP Added Successfully!');
}


public function cardCashback(Request $request){
 
        $card = PurchaseCard::find($request->cardid);
        if(!isset($card)){
            return redirect()->back()->with('error','Invalid request');
    
        }

        if($card->detail == 'cashback'){
            return redirect()->back()->with('error','Already receive cashback');
    
        }
        $checkAccount = Account::find($request->account_type);
        if(!isset($checkAccount)){
            return redirect()->back()->with('error','Your account is invalid!');
        }

        if($card->plan_id == 14){
            $cashback = 1;
        }
        else if($card->plan_id == 6){
            $cashback = 3; 
        }
        else if($card->plan_id == 7){
            $cashback = 5; 
        }
        else if($card->plan_id == 8){
            $cashback = 10; 
        }
        else if($card->plan_id == 9){
            $cashback = 20; 
        }
        else if($card->plan_id == 10){
            $cashback = 30; 
        }
        else if($card->plan_id == 11){
            $cashback = 50; 
        }
        else if($card->plan_id == 12){
            $cashback = 75; 
        }
        else if($card->plan_id == 13){
            $cashback = 100; 
        }
        else{
            return redirect()->back();
        }
        $withdrawal = new Withdraw();
        $withdrawal->user_id = Auth::Id();
        $withdrawal->username = Auth::user()->username;
        $withdrawal->withdraw_method = 'card-cashback';
        $withdrawal->amount = $cashback;
        $withdrawal->charges = 0;
        $withdrawal->detail = 'card cashback for august';
        $withdrawal->currency = 'USD';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();
        $card->detail = 'cashback';
        $card->update();
        
        return redirect()->route('user.withdrawals')->with('message','Withdraw Request Submited');

    
}


public function emailVerification(Request $request){
 $user = User::find(Auth::Id());
 if($user->email_verified == 'verified'){
    return redirect()->back()->with('message','Your email already verified!');

 }

 $user->email_verified = 'verified';
 $user->update();
 if($user->id > 218642 && $user->tp_points == 0){
 
 $user->tp_points +=100;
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
 if(isset($parent)){
     $parent->tp_points += 50;
     $parent->update();
     $rewards = new Reward();
     $rewards->user_id = $parent->id;
     $rewards->trx = getTrx();
     $rewards->amount = 0;
     $rewards->detail = '50TP bonus on referral ('.$user->username.')';
     $rewards->remarks = 'signup_referral_promo';
     $rewards->save();
 }

}
 return redirect()->route('user.dashboard')->with('message','Your email verified successfully!');

}
}
