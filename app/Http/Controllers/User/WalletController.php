<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\PurchaseCard;
use Carbon\Carbon;
use App\Models\Withdraw;
use App\Models\TaskView;
use App\Models\CreditWallet;
use App\Models\DebitWallet;
use App\Models\Plan;
use App\Models\Reward;
use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\ReffEarning;
use App\Models\Transaction;
use App\Models\Account;
class WalletController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:user_browse_wallet']);
    }

    public function index(){
        $plans = Plan::where('id','>','4')->get();
        $creditWallet = CreditWallet::where('user_id',Auth::Id())->get();
        $debitWallet = DebitWallet::where('from_id',Auth::Id())->get();
        $totalCredit = CreditWallet::where('user_id',Auth::Id())->sum('amount');
        $totalDebit = DebitWallet::where('from_id',Auth::Id())->sum('amount');
        return view('user.wallet.index',get_defined_vars());   
    }

    public function walletTransfer(Request $request){
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'withdraw_method' => ['required', 'string', 'max:255'],
        ]);
        return redirect()->back()->with('error','');

        $user = User::find(Auth::Id());
        $totalWithdraw = Withdraw::where('user_id',Auth::Id())->where('withdraw_method','!=','eid-reward')->whereIn('status',['pending','proccess','approved','paid'])->sum(\DB::raw('amount + charges'));
        $totalAmt = $totalWithdraw + $request->amount;
        $userPlan = Plan::find($user->plan);
        $userInvestPlan = InvestPlan::find($user->invest_plan);
       
        if($request->amount < 5 ){
            return redirect()->back()->with('error','Minimum Transfer Limit is $5!');
        }
       
         $giftCard = PurchaseCard::where('user_id',Auth::Id())->where('payment_method','gift')->first();
         if(isset($giftCard)){
              return redirect()->back()->with('error','Contact with support!');
         }
        $investment = Investment::where('user_id',Auth::Id())->where('invest_type','gift')->where('status','approved')->first();
        if(isset($investment)){
             return redirect()->back()->with('error','Profit Withdraw Not Available.');
        }
        // For Task Balance
        if($request->withdraw_method == 'task-earning'){

            if($user->plan == 0){
                return redirect()->back()->with('error','Please First Upgrade Your Plan. Thanks!');
            }
            if($request->amount > Auth::user()->balance ){
                return redirect()->back()->with('error','Your Available Balance is not enough for this transaction.');
            }

            $tasks = TaskView::where('user_id',Auth::Id())->whereDate('created_at', Carbon::today())->count();
             
            if ($tasks < $user->userPlan->watch_videos) {
                return redirect()->back()->with('error','Please first complete your given task.');
            }
            
            $cardsAmt = PurchaseCard::where('user_id',Auth::Id())->sum('amount');
            $threeX = $cardsAmt * 3; 
            if($totalAmt > $threeX ){
                return redirect()->back()->with('error','Your 3X Limit is Complete.Please Upgrade Your Plan!');
            }
            $countReferrals = User::where('referral_id',Auth::Id())->where('status','active')->count();
            // if($countReferrals < 5){
            //    return redirect()->back()->with('error','Please first register 5 referrals in your first downline!');
   
            // }
            $user->balance -= $request->amount;
        }
        // For Investment Transfer
        else{
            $invest = Investment::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
            $invest3x = $invest * 3;

           if($totalAmt > $invest3x ){
               return redirect()->back()->with('error','Your 3X Limit is Complete.Please Upgrade Your Investment Plan!');
           }
            // check user investment profit
            if($request->withdraw_method == 'profit-balance'){
                if($request->amount > Auth::user()->profit ){
                    return redirect()->back()->with('error','Your Available Profit Balance is not enough for this transaction.');
                }
                $user->profit -= $request->amount;
            }
            // check user investment Level Bonus
            if($request->withdraw_method == 'level-income'){
                if($request->amount > Auth::user()->level_income ){
                    return redirect()->back()->with('error','Your Available Level Income Balance is not enough for this transaction.');
                }
                $user->level_income -= $request->amount;
            }
        }

        $fee = $request->amount * (3/100);
        $amount = $request->amount - $fee;

        $withdrawal = new Withdraw();
        $withdrawal->user_id = Auth::Id();
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = $amount;
        $withdrawal->charges = $fee;
        $withdrawal->currency = 'USD';
        $withdrawal->detail = 'wallet';
        $withdrawal->trx = getTrx();
        $withdrawal->status = 'paid';
        $withdrawal->save();
       
        $creditWallet = new CreditWallet();
        $creditWallet->user_id = Auth::Id();
        $creditWallet->withdraw_id = $withdrawal->id;
        $creditWallet->amount = $withdrawal->amount;
        $creditWallet->fee = 0;
        $creditWallet->source = $request->withdraw_method;
        $creditWallet->status = 'approved';
        $creditWallet->save();

        $user->wallet_balance += $withdrawal->amount;
        $user->update();
        return redirect()->route('user.withdrawals')->with('message','Your amount transfer to wallet successfully!');
    }

    // Wallet Debit Balance
    public function walletDebit(Request $request){
        $request->validate([
            'debit_type' => ['required', 'string', 'max:255'],
        ]);

        if(DebitWallet::where('user_id', Auth::Id())->where('created_at', '>', \Carbon\Carbon::now()->subMinutes(5))->count()) {
            return redirect()->back()->with('error', 'You can make only 1 debit every 5 mints. please wait 5 mints to make new debit');
        }

        $fromUser = User::find(Auth::Id());
        $plan = Plan::find($request->card);
        if($request->debit_type == 'card'){
           
            if(!isset($plan)){
                return redirect()->back()->with('error','Card Plan Not Found!');
            }
            
            if($fromUser->wallet_balance < $plan->amount ){
                return redirect()->back()->with('error','Wallet Balance is not enough!');
            }

            if($plan->id < 3){
                if($fromUser->plan == $plan->id){
                    return redirect()->back()->with('error','You Already purchase this card.');
                }
                
                if($plan->id <= $fromUser->plan){
                    return redirect()->back()->with('error','You Already purchase this card.');
                }
            }
            
            if($plan->id <= $fromUser->plan){
                return redirect()->back()->with('error','You Already purchase this card.');
            }
        }
        else {
            $request->validate([
                'amount' => 'required|numeric|min:1|max:10000',
                
            ]);
            if($fromUser->wallet_balance < $request->amount ){
                return redirect()->back()->with('error','Wallet Balance is not enough!');
            }
        }
       

        $debitBalance = new DebitWallet();
        // if type is p2p transfer
        if($request->debit_type == 'p2p-transfer'){
            $request->validate([
                'username' => ['required', 'string', 'max:255'],
            ]);
            if(Auth::user()->username == 'faisal-khi6895'){
                 if($request->amount < 2 ){
                    return redirect()->back()->with('error','Minimum Debit Limit is $2!');
                }
    
            }
            else if($request->amount < 25 ){
                return redirect()->back()->with('error','Minimum Debit Limit is $25!');
            }

            $toUser = User::where('username',$request->username)->first();
            if(!isset($toUser)){
                return redirect()->back()->with('error','This Username cannot find!');
            }

            if($toUser->id == Auth::Id()){
                return redirect()->back()->with('error','Do not transfer in same wallet!');
            }

            $level1 = User::where('referral_id', $fromUser->id)->pluck('id')->toArray();
            if(isset($level1)){
                $level2 = User::whereIn('referral_id', $level1)->pluck('id')->toArray();
            if(isset($level2)){
                 $level3 = User::whereIn('referral_id', $level2)->pluck('id')->toArray();
                }
            }

            $par1 = [];
            $par2 = [];
            $par3 = [];
            
            if ($fromUser->referral_id) {
                $parent1 = User::find($fromUser->referral_id);
                if ($parent1) {
                    $par1[] = $parent1->id;
            
                    if ($parent1->referral_id) {
                        $parent2 = User::find($parent1->referral_id);
                        if ($parent2) {
                            $par2[] = $parent2->id;
            
                            if ($parent2->referral_id) {
                                $parent3 = User::find($parent2->referral_id);
                                if ($parent3) {
                                    $par3[] = $parent3->id;
                                }
                            }
                        }
                    }
                }
            }
           
                
                $array = array_merge_recursive($level1 , $level2,$level3,$par1,$par2,$par3);
                $find = User::whereIn('id',$array)->where('username', $request->username)->first();
                if($find == NULL){
                return redirect()->back()->with('error','This Username Cannot Found in Your Tree!');
                }

              $debitBalance->user_id = $toUser->id;
              $debitBalance->amount = $request->amount;
        }
        // For card purchase
        elseif($request->debit_type == 'card'){
            return redirect()->back()->with('error','');
            $checkCard = PurchaseCard::where('user_id',$fromUser->id)->where('plan_id',$plan->id)->first();
            if(isset($checkCard)){
                return redirect()->back()->with('error','Do not renew card with wallet balance!');

            }
            $debitBalance->user_id = $fromUser->id;
            $transaction = new PurchaseCard();
            $transaction->user_id = $fromUser->id;
            $transaction->payment_method = 'wallet-balance';
            $transaction->trx = getTrx();
            $transaction->plan_id = $plan->id;
            $transaction->currency = 'USD';
            $transaction->amount = $plan->amount;
            $transaction->status = 'approved';
            $transaction->save();
            $fromUser->plan = $plan->id;
            $fromUser->update();
            $this->bonus($fromUser->id,$plan->amount );
            $debitBalance->amount = $plan->amount;
        }
        // if type is reinvest
        else{
            if($request->amount < 38 ){
                return redirect()->back()->with('error','Minimum Re Invest Limit is $38!');
            }
            $debitBalance->user_id = $fromUser->id;
            $debitBalance->amount = $request->amount;
            $reinvestFee = round($request->amount * (5 / 100), 2);
        }

        $debitBalance->from_id = Auth::Id();
        $debitBalance->fee = $reinvestFee ?? 0;
        $debitBalance->source = 'wallet-balance';
        $debitBalance->remarks = $request->debit_type;
        $debitBalance->status = 'approved';
        $debitBalance->save();

        if($request->debit_type == 'p2p-transfer'){
            $creditWallet = new CreditWallet();
            $creditWallet->user_id = $toUser->id;
            $creditWallet->from_id = Auth::Id();
            $creditWallet->amount = $request->amount;
            $creditWallet->fee = 0;
            $creditWallet->source = 'wallet-balance';
            $creditWallet->status = 'approved';
            $creditWallet->save();
            $toUser->wallet_balance += $request->amount;
            $toUser->update();
            $fromUser->wallet_balance -= $request->amount;
        }
        elseif($request->debit_type == 'card'){
            $fromUser->wallet_balance -= $plan->amount;
        }
        else{
            $investment = new Investment();
            $investment->user_id = Auth::Id();
            $investment->payment_method = 'wallet-balance';
            $investment->trx = getTrx();
            $investment->currency = 'USD';
            $investment->amount = $request->amount;
            $investment->trans_id = 'reinvest';
            $investment->status = 'approved';
            $investment->save();
    
            $fromUser->total_investment += $request->amount;;
            $fromUser->update();

            investPlan($fromUser->id);
            $investment->invest_plan = $fromUser->invest_plan;
            $investment->update();
            $debitBalance->invest_id =$investment->id;
            $debitBalance->save();
            $fromUser->wallet_balance -= ($request->amount + ($reinvestFee ?? 0));
        }
     
        $fromUser->update();

        return redirect()->route('user.wallet')->with('message','Your amount debit successfully!');

    }

    public function creditRevert($id){
        $creditWallet = CreditWallet::find($id);
        $user = User::find($creditWallet->user_id);
        $withdraw = Withdraw::find($creditWallet->withdraw_id);
        if(!isset($withdraw)){
            return redirect()->back()->with('error','Wallet transfer cannot revert!');
        }
        $withdraw->status = 'cancel';
        $withdraw->update();
        $user->wallet_balance -= $creditWallet->amount;
     
        if($creditWallet->source == 'task-earning'){
            $user->balance += $creditWallet->amount;
        }
        
   
        elseif($creditWallet->source == 'profit-balance'){
            $user->profit += $creditWallet->amount;
        }
           
        elseif($creditWallet->source == 'level-income'){
            $user->level_income += $creditWallet->amount;
        }
        $user->update();
        $creditWallet->delete();
        return redirect()->back()->with('message','Wallet Revert Successfully!');

    }

    public function bonus($id,$amount){
        $user = User::find($id);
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
               $lvl1->total_task_earning +=$per;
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
                    $lvl2->total_task_earning +=$per;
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
                            $lvl3->total_task_earning +=$per;
                            $lvl3->update();
                            }
                        }
                    }
                }
            }
        }
    }
    }
    
}
