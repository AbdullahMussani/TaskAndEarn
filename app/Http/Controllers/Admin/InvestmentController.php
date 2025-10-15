<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Withdraw;
use Carbon\Carbon;
use App\Models\Deposit;
use App\Models\Profit;
use App\Models\LevelBonus;
use App\Models\TaskView;
use App\Models\Plan;
use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\Account;
use Image;
use DB;
use Illuminate\Support\Facades\Storage;
class InvestmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_investment']);
    }
    public function pendingInvestments(){
        $investPlans = InvestPlan::get();
        $investments = Investment::where('status','pending')->orderBy('id','asc')->get();
        return view('admin.investment.pending', get_defined_vars());
    }

    public function approvedInvestments(){
        $deposits = Investment::where('status','approved')->orderBy('id','DESC')->get();
        return view('admin.investment.approved', get_defined_vars());
    }

    public function rejectedInvestments(){
        $deposits = Investment::where('status','cancel')->orderBy('id','DESC')->get();
        return view('admin.investment.rejected', get_defined_vars());
    }

    public function investApprove($id){
        $investment = Investment::find($id);
        if($investment->status == 'approved'){
            return redirect()->back()->with('error','This Investment Already Approved');
        }
        $user = User::find($investment->user_id);
        $investment->status = 'approved';
        $investment->action_by = Auth::user()->username;;
        $investment->action_date = Carbon::now();
        $investment->update();

        if($investment->currency == "PKR"){
            $amount = round($investment->amount / 270,2);
        }
        else{
            $amount = round($investment->amount,2); 
        }

        $user->total_investment += $amount;
        $user->update();
        investPlan($user->id);

        if($user->plan == 15){
            $this->networkerBonus($user,$investment);
        }

        if(isset($user->referral_id)){
            $lvl1 = User::find($user->referral_id);
            if(isset($lvl1) && $lvl1->status == 'active'){
               $plan = InvestPlan::find($lvl1->invest_plan);
               if(isset($plan)){
               $per =  $amount * ($plan->lvl1_bonus/100);
               $addEarning = new LevelBonus();
               $addEarning->user_id = $lvl1->id;
               $addEarning->from = $user->id;
               $addEarning->level = 1;
               $addEarning->invest_id = $investment->id;
               $addEarning->percentage = $plan->lvl1_bonus;
               $addEarning->amount = $per;
               $addEarning->save();
               $lvl1->total_earning += $per;
               $lvl1->level_income += $per;
               $lvl1->update();
               }
               if(isset($lvl1->referral_id)){
                $lvl2 = User::find($lvl1->referral_id);
                if(isset($lvl2) && $lvl2->status == 'active'){
                    $plan2 = InvestPlan::find($lvl2->invest_plan);
                    if(isset($plan2)){
                    $per =  $amount * ($plan2->lvl2_bonus/100);
                    $addEarning = new LevelBonus();
                    $addEarning->user_id = $lvl2->id;
                    $addEarning->from = $user->id;
                    $addEarning->level = 2;
                    $addEarning->invest_id = $investment->id;
                    $addEarning->percentage = $plan2->lvl2_bonus;
                    $addEarning->amount = $per;
                    $addEarning->save();
                    $lvl2->total_earning += $per;
                    $lvl2->level_income += $per;
                    $lvl2->update();
                    }
                    if(isset($lvl2->referral_id)){
                        $lvl3 = User::find($lvl2->referral_id);
                        if(isset($lvl3) && $lvl3->status == 'active' ){
                            $plan3 = InvestPlan::find($lvl3->invest_plan);
                            if(isset($plan3)){
                            $per =  $amount * ($plan3->lvl3_bonus/100);
                            $addEarning = new LevelBonus();
                            $addEarning->user_id = $lvl3->id;
                            $addEarning->from = $user->id;
                            $addEarning->level = 3;
                            $addEarning->invest_id = $investment->id;
                            $addEarning->percentage = $plan3->lvl3_bonus;
                            $addEarning->amount = $per;
                            $addEarning->save();
                            $lvl3->total_earning += $per;
                            $lvl3->level_income += $per;
                            $lvl3->update();
                            }
                        }
                    }
                }
            }
        }
    }

//     sendMail([

//         'view' => 'mail.invest-approve',
//         'to' => $user->email,
//         'name' => $user->name,
//         'subject' => 'Investment Approved at '.env('APP_NAME'),
//         'data' => [
//             'id'=> $user->id,
//             'name'=> $user->name,
//             'email'=> $user->email,
//             'amount'=> number_format($investment->amount,2),
//             'date' =>  Carbon::now()->format('l, F j, Y'),
//         ]
// ]);
        return redirect()->back()->with('message','This Investment Approved Successfully!');
    }

    public function investReject(Request $request){
        
        $investment = Investment::find($request->id);
        if($investment->status == 'cancel'){
            return redirect()->back()->with('error','This Investment Already Rejected');
        }
        $user = User::find($investment->user_id);
        $investment->status = 'cancel';
        $investment->admin_feedback = $request->admin_feedback;
        $investment->action_by = Auth::user()->username;;
        $investment->action_date = Carbon::now();
        $investment->update();

        investPlan($user->id);
        return redirect()->back()->with('message','This Investment Rejected Successfully!');
    }

    public function investUpdate(Request $request, $id){
        $investment = Investment::find($id);
        $investment->amount = $request->amount;
        $investment->trans_id = $request->trans_id;
        $investment->payment_method = $request->payment_method;
        $investment->created_at = $request->created_at;
        $investment->updated_at = $request->updated_at;
        $investment->action_by = Auth::user()->username;;
        $investment->action_date = Carbon::now();
        $investment->update();
        return redirect()->back()->with('message','This Investment Updated Successfully!');

    }

public function getPlanAmount(Request $request)
{
    $planId = $request->input('plan_id');
    $plan = InvestPlan::find($planId);
    return response()->json(['amount' => $plan->amount]);
}

public function addInvestment(Request $request){
    
    $request->validate([
        'username' => ['required', 'string', 'max:255'],
        'amount' => 'required|numeric|min:1|max:100000000',
        'plan_id' => ['required', 'string', 'max:255'],
        'payment_method' => ['required', 'string', 'max:255'],
        'trans_id' => ['required', 'string', 'max:255'],
        'attachment' => 'image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $user = User::where('username',$request->username)->first();
    if(!isset($user)){
        return redirect()->back()->with('error','This username cannot find!');

    }

    if($user->status == 'blocked'){
        return redirect()->back()->with('error','You Account is blocked!');
    }
 
    $checkTrans = Investment::where('trans_id',$request->trans_id)->first();
    // if(isset($checkTrans)){
    //     return redirect()->back()->with('error', 'This Transaction ID Already Exist!');

    // }

$investment = new Investment();
$investment->user_id = $user->id;
$investment->payment_method = $request->payment_method;
$investment->trx = getTrx();
$investment->invest_plan = $request->plan_id;
$investment->invest_type = $request->type;
$investment->created_at = $request->created_at;
$investment->updated_at = $request->created_at;
$investment->status = 'approved';
$investment->currency = 'USD';

if ($request->currency == 'PKR') {
    $investment->rate = 270;
    $amount = floor(($request->amount / 270) * 100) / 100;
} else {
    $investment->rate = 1;
    $amount = floor($request->amount * 100) / 100;
}

$investment->amount = $amount;
$investment->trans_id = $request->trans_id;

if($request->hasfile('attachment')){
    $string = mt_rand(300000, 400000);
    $image = $request->file('attachment');
    $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
    $img = Image::make($image);
    $img->encode('jpg', 75); 
    $filePath = 'uploads/deposits/'. $name;
    Storage::disk('spaces')->put($filePath, $img,'public');
    $investment->attachment = 'uploads/deposits/'.$name;
   
}

$investment->action_by = Auth::user()->username;;
$investment->action_date = Carbon::now();
$investment->save();
$user->total_investment += $amount;
$user->invest_plan = $investment->invest_plan;
$user->update();
investPlan($user->id);

if($investment->invest_type == 'real'){
    if(isset($user->referral_id)){
        $lvl1 = User::find($user->referral_id);
        if(isset($lvl1) && $lvl1->status == 'active'){
           $plan = InvestPlan::find($lvl1->invest_plan);
           if(isset($plan)){
           $per =  $amount * ($plan->lvl1_bonus/100);
           $addEarning = new LevelBonus();
           $addEarning->user_id = $lvl1->id;
           $addEarning->from = $user->id;
           $addEarning->level = 1;
           $addEarning->invest_id = $investment->id;
           $addEarning->percentage = $plan->lvl1_bonus;
           $addEarning->amount = $per;
           $addEarning->save();
           $lvl1->total_earning += $per;
           $lvl1->level_income += $per;
           $lvl1->update();
           }
           if(isset($lvl1->referral_id)){
            $lvl2 = User::find($lvl1->referral_id);
            if(isset($lvl2) && $lvl2->status == 'active'){
                $plan2 = InvestPlan::find($lvl2->invest_plan);
                if(isset($plan2)){
                $per =  $amount * ($plan2->lvl2_bonus/100);
                $addEarning = new LevelBonus();
                $addEarning->user_id = $lvl2->id;
                $addEarning->from = $user->id;
                $addEarning->level = 2;
                $addEarning->invest_id = $investment->id;
                $addEarning->percentage = $plan->lvl2_bonus;
                $addEarning->amount = $per;
                $addEarning->save();
                $lvl2->total_earning += $per;
                $lvl2->level_income += $per;
                $lvl2->update();
                }
                if(isset($lvl2->referral_id)){
                    $lvl3 = User::find($lvl2->referral_id);
                    if(isset($lvl3) && $lvl3->status == 'active' ){
                        $plan3 = InvestPlan::find($lvl3->invest_plan);
                        if(isset($plan3)){
                        $per =  $amount * ($plan3->lvl3_bonus/100);
                        $addEarning = new LevelBonus();
                        $addEarning->user_id = $lvl3->id;
                        $addEarning->from = $user->id;
                        $addEarning->level = 3;
                        $addEarning->invest_id = $investment->id;
                        $addEarning->percentage = $plan->lvl3_bonus;
                        $addEarning->amount = $per;
                        $addEarning->save();
                        $lvl3->total_earning += $per;
                        $lvl3->level_income += $per;
                        $lvl3->update();
                        }
                    }
                }
            }
        }
    }
  }
}
return redirect()->back()->with('message','Investment Plan Purchase Successfully.Thanks!');
}

public function addGiftStatus($id){
    $investment = Investment::find($id);
    $investment->invest_type = 'gift';
    $investment->update();
    return redirect()->back()->with('message','Investment Change from real to gift!');

}

public function addRealStatus($id){
    $investment = Investment::find($id);
    $investment->invest_type = 'real';
    $investment->update();
    return redirect()->back()->with('message','Investment Change from gift to real!');

}

public function investRevert($id){
    $investment = Investment::find($id);
    if($investment->status == 'revert'){
        return redirect()->back()->with('error','This Investment Already Revert');
    }
    if($investment->status != 'approved'){
        return redirect()->back()->with('error','This Investment cannot approved yet!');
    }
    $user = User::find($investment->user_id);
    $user->total_investment -= $investment->amount;
    $user->update();
    $investment->status = 'revert';
    $investment->update();
    investPlan($user->id);

            // revert level Bonus
            $revertInvestBonus = LevelBonus::where('invest_id' , $investment->id)->get();
            foreach($revertInvestBonus as $data){
                $touser = User::find($data->user_id);
                $touser->total_earning -= $data->amount;
                $touser->level_income -= $data->amount;
                $touser->update();
                $data->delete();
            }
          
    
       
            $revertProfit = Profit::where('invest_id' , $investment->id)->get();
            foreach($revertProfit as $data){
                $profitUser = User::find($data->user_id);
                $profitUser->profit -= $data->profit;
                $profitUser->update();
                $data->delete();
            }
    return redirect()->back()->with('message','This Investment Revert Successfully!');
}

public function addProfit(Request $request)
{
    $investment = Investment::findOrFail($request->id);

    if (!$investment) {
        return redirect()->back()->with('error', 'Wrong Data');
    }

    $user = User::findOrFail($investment->user_id);

    $percentage = $request->percentage; // e.g., 0.8
    $startDate = Carbon::parse($request->from);
    $endDate = Carbon::parse($request->to);

    DB::beginTransaction();

    try {
        for ($date = $startDate->copy(); $date->lte($endDate); $date->addDay()) {
            $dailyProfitAmount = round($investment->amount * ($percentage / 100), 2);

           
            $profit = new Profit();
            $profit->user_id = $user->id;
            $profit->invest_id = $investment->id;
            $profit->amount = $investment->amount;
            $profit->percentage = $percentage;
            $profit->profit = $dailyProfitAmount;
            $profit->created_at = $date;
            $profit->updated_at = $date;
            $profit->save();

            $user->profit += $dailyProfitAmount;
        }

        $user->save(); // Save user once, after loop

        DB::commit();
        return redirect()->back()->with('message', 'Profit Added Successfully!');
    } catch (\Exception $e) {
        DB::rollBack();
        return redirect()->back()->with('error', 'Issue: ' . $e->getMessage());
    }
}

public function networkerBonus($user,$investment){
    $amount = $investment->amount;
    if(isset($user->referral_id)){
        $lvl1 = User::find($user->referral_id);
        if(isset($lvl1) && $lvl1->plan == 15){
           $per =  $amount * (10/100);
           $addEarning = new LevelBonus();
           $addEarning->user_id = $lvl1->id;
           $addEarning->from = $user->id;
           $addEarning->level = 1;
           $addEarning->invest_id = $investment->id;
           $addEarning->percentage = 10;
           $addEarning->amount = $per;
           $addEarning->save();
           $lvl1->total_earning += $per;
           $lvl1->level_income += $per;
           $lvl1->update();

           if(isset($lvl1->referral_id)){
            $lvl2 = User::find($lvl1->referral_id);
                if(isset($lvl2) && $lvl2->plan == 15){
                    $per =  $amount * (5/100);
                    $addEarning = new LevelBonus();
                    $addEarning->user_id = $lvl2->id;
                    $addEarning->from = $user->id;
                    $addEarning->level = 2;
                    $addEarning->invest_id = $investment->id;
                    $addEarning->percentage = 5;
                    $addEarning->amount = $per;
                    $addEarning->save();
                    $lvl2->total_earning += $per;
                    $lvl2->level_income += $per;
                    $lvl2->update();
                if(isset($lvl2->referral_id)){
                    $lvl3 = User::find($lvl2->referral_id);
                        if(isset($lvl3) && $lvl3->plan == 15){
                            $per =  $amount * (3/100);
                            $addEarning = new LevelBonus();
                            $addEarning->user_id = $lvl3->id;
                            $addEarning->from = $user->id;
                            $addEarning->level = 3;
                            $addEarning->invest_id = $investment->id;
                            $addEarning->percentage = 3;
                            $addEarning->amount = $per;
                            $addEarning->save();
                            $lvl2->total_earning += $per;
                            $lvl2->level_income += $per;
                            $lvl2->update();
        
                        }
                    }
                }
            }
        }
    }

}

}
