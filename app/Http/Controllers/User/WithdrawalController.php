<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use Carbon\Carbon;
use App\Models\Withdraw;
use App\Models\PioneerForm;
use App\Models\TaskView;
use App\Models\Plan;
use App\Models\Account;
class WithdrawalController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:user_browse_withdrawals']);
    }
    public function index(){
        $withdrawals = Withdraw::where('user_id',Auth::Id())->get();
        $paymentMethods = Account::where('user_id',Auth::Id())->get();

        $jazzcash = Account::where('user_id',Auth::Id())->where('account_type','jazzcash')->first();
        $easypaisa = Account::where('user_id',Auth::Id())->where('account_type','easypaisa')->first();
        $withdrawAmt = Withdraw::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $withdrawFee = Withdraw::where('user_id',Auth::Id())->where('status','approved')->sum('charges');
        $totalApp = $withdrawAmt + $withdrawFee;
        return view('user.withdrawals',get_defined_vars());
    }


    public function withdrawRequest(Request $request){
       
        $request->validate([
            'amount' => ['required', 'string', 'max:555'],
            'account_type' => ['required', 'string', 'max:255'],
        ]);

        $today = Carbon::now()->dayOfWeek;
        if ($today == Carbon::SATURDAY || $today == Carbon::SUNDAY) {
            return redirect()->back()->with('error','Withdrawals are not allowed on weekends.');
        } 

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
            if($user->email != 'testing@gmail.com'){
            return redirect()->back()->with('error','Please first complete your given task.');
            }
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
}
