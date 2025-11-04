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
class WithdrawalController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:user_browse_withdrawals']);
    }
    
    public function index(){
        $today = Carbon::now()->dayOfWeek;
        $withdrawals = Withdraw::where('user_id',Auth::Id())->get();
        $paymentMethods = Account::where('user_id',Auth::Id())->where('status','active')->get();

        $jazzcash = Account::where('user_id',Auth::Id())->where('account_type','jazzcash')->where('status','active')->first();
        $easypaisa = Account::where('user_id',Auth::Id())->where('account_type','easypaisa')->where('status','active')->first();
        $totalWithdraw = Withdraw::where('user_id',Auth::Id())->whereIn('status',['approved','paid'])->sum(\DB::raw('amount + charges'));

        $reffEarning = ReffEarning::where('user_id',Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $reffBonus = Reward::where('user_id',Auth::Id())->where('remarks','referral_reward')->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        $kyc = Kyc::where('user_id',Auth::Id())->first();
        $checkEidReward = Deposit::where('user_id',Auth::Id())->where('status','approved')->where('detail','eid_reward')->first();
        return view('user.withdrawals',get_defined_vars());
    }


    public function withdrawRequest(Request $request){
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'withdraw_method' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
        ]);
        $user = User::find(Auth::Id());
  
        if($request->amount > 150 ){
            return redirect()->back()->with('error','Withdrawal limit is $150 until November 6.
After November 6, withdrawals above $150 will be available.');
        }
        $today = Carbon::now()->dayOfWeek;
        if ($today == Carbon::SATURDAY || $today == Carbon::SUNDAY ) {
            return redirect()->back()->with('error','Withdrawals are not allowed on weekends.');
        } 
        $kyc = Kyc::where('user_id',Auth::Id())->first();
        if (!$kyc || $kyc->status !== 'approved') {
            return redirect()->back()->with('error', 'KYC verification required. Please complete your KYC to proceed.');
        }


        if(Withdraw::where('user_id', Auth::Id())->where('created_at', '>', \Carbon\Carbon::now()->subMinutes(5))->count()) {
            return redirect()->back()->with('error', 'You can make only 1 withdrawal every 5 mints. please wait 5 mints to make new withdrawal');
        }

        
        if(Auth::user()->status == 'blocked'){
            return redirect()->back()->with('error','You Account is blocked!');
        }

       
        if($user->auth_provider == null &&  $user->email_verified != 'verified'){
            return redirect()->back()->with('error','Your Email Address is unverified. Please first Verify Your email address!');
        }
    
        $totalWithdraw = Withdraw::where('user_id', Auth::id())
        ->whereNotIn('withdraw_method', ['eid-reward', 'cow-share','full-camel','camel-share'])
        ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
        ->sum(\DB::raw('amount + charges'));
        $totalAmt = $totalWithdraw + $request->amount;
        $userPlan = Plan::find($user->plan);
        $cardsAmt = PurchaseCard::where('user_id',Auth::Id())->sum('amount');
        $userInvestPlan = InvestPlan::find($user->invest_plan);
        $threeX = $cardsAmt * 3; 
        $threeX = $threeX + 5; 

        $reffEarning = ReffEarning::where('user_id',Auth::Id())->sum('amount');
        $totalTaskEarning = TaskView::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        $reffBonus = Reward::where('user_id',Auth::Id())->whereIn('remarks',['referral_reward','card_purchase'])->sum('amount');
        $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
        $cardPurchase = PurchaseCard::where('user_id',Auth::Id())->sum('amount');
        $setLimit = $cardPurchase * 1.1;
        if($request->withdraw_method == 'task-earning'){
            if($totalEarning > $setLimit && $user->card_status == 'Normal'){
                return redirect()->back()->with('error','1.1X Earning Limit Complete.');
            }
            if($user->userPlan->title == 'starter'){
                return redirect()->back()->with('error','!');

            }
            $currentCard = PurchaseCard::where('user_id',Auth::Id())->where('plan_id',Auth::user()->plan)->first();
            $exemptedUsernames = ['hasnain123181544', 'hamza1234173666', 'rao-munib169362','hakim-khan171572'];

            if ($currentCard->payment_method == 'gift' && !in_array(auth()->user()->username, $exemptedUsernames)) {
                return redirect()->back()->with('error','Contact with support team. thanks!');
            }

            if($request->amount > Auth::user()->balance ){
                return redirect()->back()->with('error','Your Available Balance is not enough for this transaction.');
            }
            
            $countReferrals = User::where('referral_id',Auth::Id())->where('status','active')->count();
            // if($countReferrals < 5){
            //    return redirect()->back()->with('error','Please first register 5 referrals in your first downline!');
   
            // }
            
            if($user->plan == 0){
                return redirect()->back()->with('error','Please First Upgrade Your Plan. Thanks!');
            }
    
            $tasks = TaskView::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->count();
             
            if ($tasks < $user->userPlan->watch_videos) {
                return redirect()->back()->with('error','Please first complete your given task.');
            }
          
        
           
    
            if($request->amount < 5 ){
                return redirect()->back()->with('error','Minimum withdraw limit is $5!');
            }
            
            $withdrawAmt = Withdraw::where('user_id', Auth::id())
            ->whereNotIn('withdraw_method', ['eid-reward', 'cow-share','full-camel','profit','camel-share','level-income'])
            ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
            ->sum(\DB::raw('amount + charges'));
            $countWithdraw = $withdrawAmt + $request->amount;
            if($countWithdraw > $threeX ){
                return redirect()->back()->with('error','Your Earning Limit is Complete.Please Upgrade Your Plan!');
            }
            $user->balance -= $request->amount;
        }
        else{
            if($user->invest_plan == 0){
                return redirect()->back()->with('error','Please First Upgrade Your Investment Plan. Thanks!');
            }

        $investWithdraw = Withdraw::where('user_id', Auth::id())
        ->whereNotIn('withdraw_method', ['task-earning','eid-reward','card-cashback'])
        ->whereIn('status', ['pending', 'proccess', 'approved', 'paid'])
        ->sum(\DB::raw('amount + charges'));
        $totalInvestWithdraw = $investWithdraw + $request->amount;

            $invest = Investment::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
             $invest3x = $invest * 3;

            if($totalInvestWithdraw > $invest3x ){
                return redirect()->back()->with('error','Your Earning Limit is Complete.Please Upgrade Your Investment Plan!');
            }

            if($request->amount < 5 ){
                return redirect()->back()->with('error','Minimum withdraw limit for investment is $5!');
            }

            if($request->withdraw_method == 'profit-balance'){
                $investment = Investment::where('user_id',Auth::Id())->where('invest_type','gift')->where('status','approved')->first();
                if(isset($investment)){
                     return redirect()->back()->with('error','Profit Withdraw Not Available.');
                }
                
                if($request->amount > Auth::user()->profit ){
                    return redirect()->back()->with('error','Your Available Profit Balance is not enough for this transaction.');
                }

                if(Withdraw::where('user_id', Auth::Id())->where('withdraw_method','profit-balance')->where('created_at', '>', \Carbon\Carbon::now()->subDays(15))->where('status','!=','cancel')->count()) {
                    return redirect()->back()->with('error', 'Profit withdraw available every 15 days!');
                }
                $user->profit -= $request->amount;
            }

            if($request->withdraw_method == 'level-income'){
                if($request->amount > Auth::user()->level_income ){
                    return redirect()->back()->with('error','Your Available Level Income Balance is not enough for this transaction.');
                }
                $user->level_income -= $request->amount;
            }

        }
       
        
        $checkAccount = Account::find($request->account_type);
        if(!isset($checkAccount)){
            return redirect()->back()->with('error','Your account is invalid!');
        }
        $charges  = $request->amount * (5/100);
        $remaining = $request->amount - $charges;

        $withdrawal = new Withdraw();
        $withdrawal->user_id = Auth::Id();
        $withdrawal->username = Auth::user()->username;
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = $remaining;
        $withdrawal->charges = $charges;
        $withdrawal->currency = 'USD';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();
        $user->update();
        return redirect()->route('user.withdrawals')->with('message','Withdraw Request Submited');


    }

    public function eidWithdraw($request){
         
        $checkAccount = Account::find($request->account_type);
        if(!isset($checkAccount)){
            return redirect()->back()->with('error','Your account is invalid!');
        }
        
        $withdrawal = new Withdraw();
        $withdrawal->user_id = Auth::Id();
        $withdrawal->username = Auth::user()->username;
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = 50;
        $withdrawal->charges = 0;
        $withdrawal->currency = 'USD';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();
        return redirect()->route('user.withdrawals')->with('message','Withdraw Request Submited');
    }
}
