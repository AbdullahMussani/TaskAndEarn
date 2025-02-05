<?php

namespace App\Http\Controllers\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Task;
use App\Models\Withdraw;
use App\Models\PioneerForm;
use App\Models\Plan;
use Illuminate\Support\Facades\Storage;
use App\Models\Referral;
use App\Models\Transaction;
use App\Models\ReffEarning;
use App\Models\TaskView;
use App\Models\Account;
use App\Models\Promo;
use App\Models\PromoUse;
use Spatie\Permission\Models\Permission;
use Validator;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Validation\Rules;
use Cohensive\OEmbed\Facades\OEmbed;
use Cohensive\OEmbed\Embed;
use Session;
use Image;
use Illuminate\Support\Facades\File;

class UserController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:browse_user']);
    }
    public function dashboard(){
        $todayEarning = TaskView::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->where('status','approved')->sum('amount');
        $totalEarning = TaskView::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
    	$viewed = TaskView::where('user_id',auth()->user()->id)->pluck('task_id')->toArray();
        $reffEarning = ReffEarning::where('user_id',Auth::Id())->sum('amount');
        $todayReffEarning = ReffEarning::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->sum('amount');
        $checkWithdraw = Withdraw::where('user_id',Auth::Id())->where('status','approved')->first();
        $view = TaskView::where('user_id',auth()->user()->id)->where('vdt',Date('Y-m-d'))->pluck('task_id')->toArray();
        $totalWithdraw = Withdraw::where('user_id',Auth::Id())->where('status','approved')->sum(\DB::raw('amount + charges'));
        $promoUsed = PromoUse::where('user_id',Auth::Id())->first();
        $viewTask = Task::whereIn('id',$view)->get();
        $plan = Plan::find(Auth::user()->plan);
        $pioneerForm = PioneerForm::where('user_id',Auth::id())->first();
            $user = auth()->user();
           
        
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

        
        $countTodayTasks = TaskView::where('user_id', $user->id)
        ->whereDate('created_at', Carbon::today())
        ->count();
        $remainingTasks = $plan->watch_videos - $countTodayTasks;


     
        $level = auth()->user()->plan;
        $progress = [
            0 => 0,
            1 => 20,
            2 => 40,
            3 => 60,
            4 => 80,
            5 => 100,
        ][$level];

        if(Auth::user()->hasRole('Admin')){
            return view('admin.dashboard',get_defined_vars());
        }
        else if(Auth::user()->hasRole('User')){
            return view("user.dashboard",get_defined_vars());
        }
        else{
            return redirect()->back();
        }
       
      
    }


    private function getCurrentTask($tasks, $userTasks)
    {
        foreach ($tasks as $task) {
            if (!$userTasks->contains('task_id', $task->id)) {
                return $task;
            }
        }

        return null;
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
        $accounts = Account::where('user_id',Auth::Id())->get();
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

    public function watchTask($id){

        $task = Task::where('id',$id)->where('status','active')->firstOrFail();
        $viewads = TaskView::where('user_id',auth()->user()->id)->get();
       
    
     
        // if($viewads->count() == $limit->ad_limit){
         
        //     return redirect()->back()->with('error','Opps! Your limit is over. You cannot see more ads today');
        // }
        if ($viewads->where('task_id',$task->id)->first()) {
            Session::flash('message', 'You already complete this task'); 
            return redirect()->back()->with('error','You already complete this task');
        }

        $n1 = rand(0,9);
        $n2 = rand(0,9);
        $res = $n1+$n2;
        $duration = $task->duration;
        $milisecond = $duration * 1000;
        $url = $task->link;
      

       
        return view('user.watch-task',get_defined_vars());
    }

    public function reloadCaptcha(){
        return response()->json(['captcha'=>captcha_img('math')]);
    }

    

    public function taskConfirm(Request $request, $id)
    {
       $request->validate([
         'g-recaptcha-response' => 'required',
        ]);
        
        $user = auth()->user();
     
        // if($id != $user->id){
        //     return redirect()->back()->with('error','Opps! You are not aligable for this link');
        // }

        $checkCode = Task::find($id);
        if(isset($checkCode->code_number)){
        if($checkCode->code_number != $request->code_number){
            return redirect()->back()->with('error','Your Code Does Not Match.');

        }
    }

        $ptc = Task::where('id',$id)->where('status','active')->firstOrFail();
        $viewads = TaskView::where('user_id',$user->id)->get();
      
        if ($viewads->where('task_id',$ptc->id)->first()) {
           
            return redirect()->route('user.dashboard')->with('error','You already complete this task');
        }

        if($ptc->task_type == 'video' || $ptc->task_type == 'reel' && $ptc->social_media == 'youtube'  ){
       
        $ptc->increment('showed');
        $ptc->decrement('remain');
        $ptc->update();
       
        $user->balance += $ptc->amount;
        $user->total_earning += $ptc->amount;
        $user->update();
     
         
         $adView = new TaskView();
         $adView->user_id = $user->id;
         $adView->task_id = $ptc->id;
         $adView->amount = $ptc->amount;
         $adView->vdt = Date('Y-m-d');
         $adView->save();
         if(isset($user->referral_id)){
            $lvl1 = User::find($user->referral_id);
            if(isset($lvl1)){
               $plan = Plan::find($lvl1->plan);
               if(isset($plan) && $plan->id > 3){
               $per =  $ptc->amount * ($plan->lvl1/100);
               $addEarning = new ReffEarning();
               $addEarning->user_id = $lvl1->id;
               $addEarning->from = $user->id;
               $addEarning->level = 1;
               $addEarning->task_id = $ptc->id;
               $addEarning->percentage = 10;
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
                    $per =  $ptc->amount * ($plan2->lvl2/100);
                    $addEarning = new ReffEarning();
                    $addEarning->user_id = $lvl2->id;
                    $addEarning->from = $user->id;
                    $addEarning->level = 2;
                    $addEarning->task_id = $ptc->id;
                    $addEarning->percentage = 3;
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
                            $per =  $ptc->amount * ($plan3->lvl3/100);
                            $addEarning = new ReffEarning();
                            $addEarning->user_id = $lvl3->id;
                            $addEarning->from = $user->id;
                            $addEarning->level = 3;
                            $addEarning->task_id = $ptc->id;
                            $addEarning->percentage = 2;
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
}
else{
    $adView = new TaskView();
    $adView->user_id = $user->id;
    $adView->task_id = $ptc->id;
    $adView->amount = $ptc->amount;
    $adView->vdt = Date('Y-m-d');
    $adView->status = 'pending';
    $adView->save();
    return redirect()->route('user.dashboard')->with('message','Successfully viewed this task after verification amount added to your wallet.');
}
       
        return redirect()->route('user.dashboard')->with('message','Your view has been counted! You have got '.$ptc->amount.'USD to your account balance');
    }

    public function balance(){
        $withdrawals = Withdraw::where('user_id',Auth::Id())->get();
        $paymentMethods = Account::where('user_id',Auth::Id())->get();

        $jazzcash = Account::where('user_id',Auth::Id())->where('account_type','jazzcash')->first();
        $easypaisa = Account::where('user_id',Auth::Id())->where('account_type','easypaisa')->first();
        $withdrawAmt = Withdraw::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $withdrawFee = Withdraw::where('user_id',Auth::Id())->where('status','approved')->sum('charges');
        $totalApp = $withdrawAmt + $withdrawFee;
        return view('user.balance',get_defined_vars());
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

    public function withdraw(Request $request){
       
        $request->validate([
            'amount' => ['required', 'string', 'max:555'],
            'account_type' => ['required', 'string', 'max:255'],
        ]);

        $user = User::find(Auth::Id());
        if($user->auth_provider == null &&  $user->email_verified != 'verified'){
            return redirect()->back()->with('error','Your Email Address is unverified. Please first Verify Your email address!');

        }
       
        $totalAmt = Withdraw::where('user_id',Auth::Id())->whereIn('status',['approved','pending'])->sum('amount');
        $totalCharges = Withdraw::where('user_id',Auth::Id())->whereIn('status',['approved','pending'])->sum('charges');
        $totalWithdraw = $totalAmt + $totalCharges;
        $totalAmt = $totalWithdraw + $request->amount;
        $userPlan = Plan::find($user->plan);
        $threeX = $userPlan->amount * 3; 

        if($user->plan == 0){
            return redirect()->back()->with('error','Please First Upgrade Your Plan. Thanks!');
        }

        if($totalAmt > $threeX ){
            return redirect()->back()->with('error','Your 3X Limit is Complete.Please Upgrade Your Plan!');

        }
        $tasks = TaskView::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->count();
         
        if ($tasks < $user->userPlan->watch_videos) {
            return redirect()->back()->with('error','Please first complete your given task.');

        }
        if($request->amount > Auth::user()->balance ){
            return redirect()->back()->with('error','Your Available Balance is not enough for this transaction.');
        }

        if($request->amount < 5 ){
            return redirect()->back()->with('error','Minimum withdraw limit is $5!');
        }
  
        if($user->status == 'blocked' ){
            return redirect()->back()->with('error','Your account is blocked!');
        }
        $checkAccount = Account::find($request->account_type);
        if(!isset($checkAccount)){
            return redirect()->back()->with('error','Your account is invalid!');
        }
        $charges  = $request->amount * (0.5/100);
        $remaining = $request->amount - $charges;

        $withdrawal = new Withdraw();
        $withdrawal->user_id = Auth::Id();
        $withdrawal->amount = $remaining;
        $withdrawal->charges = $charges;
        $withdrawal->currency = 'usdt';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();

        $user->balance -= $request->amount;
        $user->update();
        return redirect()->route('user.balance')->with('message','Withdraw Request Submited');


    } 

    public function referrals(){
        $referrals = Referral::where('parent_id',Auth::Id())->get();
        $lvl1 = Referral::where('parent_id',Auth::Id())->where('level','level1')->count();
        $lvl2 = Referral::where('parent_id',Auth::Id())->where('level','level2')->count();
        $lvl3 = Referral::where('parent_id',Auth::Id())->where('level','level3')->count();
        return view('user.referral',get_defined_vars());
    }

    public function upgradePlan($plan){
        $plan = Plan::where('title',$plan)->first();
       
        return view('user.upgrade-plan',get_defined_vars());
    }

    public function purchasePlan(Request $request,$id){
        $plan = Plan::find($id);
        $user = User::find(Auth::Id());
        if($user->plan == $plan->id){
            return redirect()->back()->with('error','You Already purchase this card.');
        }
        
        if($plan->amount > $user->balance){
            return redirect()->back()->with('error','Your referral amount is not enough to purchase this card.');
        }
        if(isset($request->promo_code)){
            $checkPromo = Promo::where('code',$request->promo_code)->where('status','active')->first();
            if(isset($checkPromo)){
                $checkPromoUsed = PromoUse::where('user_id',$user->id)->first();
                if(isset($checkPromoUsed)){
                    return redirect()->back()->with('error','You Already Use This Promo Code!.');

                }
                if($checkPromo->user_id == $user->id){
                    $discount = $plan->amount * (25/100); 
                    $amount = $plan->amount - $discount;
                    $user->balance -= $amount;

                    $promoUse = new PromoUse();
                    $promoUse->user_id = $user->id;
                    $promoUse->from_id = $checkPromo->user_id;
                    $promoUse->plan_id = $plan->id;
                    $promoUse->promo_id = $checkPromo->id;
                    $promoUse->discount = 25;
                    $promoUse->save();


                }
                elseif ($user->referral_id == $checkPromo->user_id) {
                    $discount = $plan->amount * (10/100); 
                    $amount = $plan->amount - $discount;
                    $user->balance -= $amount;

                    $promoUse = new PromoUse();
                    $promoUse->user_id = $user->id;
                    $promoUse->from_id = $checkPromo->user_id;
                    $promoUse->plan_id = $plan->id;
                    $promoUse->promo_id = $checkPromo->id;
                    $promoUse->discount = 10;
                    $promoUse->save();
                
                }
            
            }
            else{
                return redirect()->back()->with('error','This Promo Code Cannot Exist!.');

            }
        }


       
        if(isset($checkPromo)){
           
        }
        else{
            $amount = $plan->amount;
            $user->balance -= $amount;
        }
       
        $user->plan = $plan->id;
        $user->update();

        $transaction = new Transaction();
        $transaction->user_id = $user->id;
        $transaction->amount = $amount;
        $transaction->charge = 0;
        $transaction->post_balance -= $amount;
        $transaction->trx_type = '-';
        $transaction->details = 'Upgrade plan to'. $plan->title;
        $transaction->trx = getTrx();
        $transaction->remarks = 'upgrade_plan';
        $transaction->save();

        Session::flash('message', 'Congratulation! Your account upgrade to Level'.$plan->id); 
        return redirect()->route('user.dashboard')->with('message','Congratulation! Your account upgrade to Level'.$plan->id);

    }

    public function accountUpdate(Request $request){
       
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
        $chckAccount = Account::where('user_id',Auth::Id())->where('account_type',$request->account_type)->first();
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
              $filePath = 'uploads/users/'. $name;
              Storage::disk('s3')->put($filePath, file_get_contents($image));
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
}
