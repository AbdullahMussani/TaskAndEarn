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
use App\Models\LevelBonus;
use App\Models\TaskView;
use App\Models\Plan;
use App\Models\Investment;
use App\Models\InvestPlan;
use App\Models\Account;
use Image;
use Illuminate\Support\Facades\Storage;
class InvestmentController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_investment']);
    }
    public function pendingInvestments(){
        $investments = Investment::where('status','pending')->get();
        return view('admin.investment.pending', get_defined_vars());
    }

    public function approvedInvestments(){
        $deposits = Investment::where('status','approved')->get();
        return view('admin.investment.approved', get_defined_vars());
    }

    public function rejectedInvestments(){
        $deposits = Investment::where('status','cancel')->get();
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
        $user->invest_plan = $investment->invest_plan;
        $user->update();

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
        $user->total_investment -= $investment->amount;
        $user->update();
        investPlan($user->id);
        return redirect()->back()->with('message','This Investment Rejected Successfully!');
    }

    public function investUpdate(Request $request, $id){
        $investment = Investment::find($id);
        $investment->amount = $request->amount;
        $investment->trans_id = $request->trans_id;
        $investment->action_by = Auth::user()->username;;
        $investment->action_date = Carbon::now();
        $investment->update();
        return redirect()->back()->with('message','This Deposit Updated Successfully!');

    }
}
