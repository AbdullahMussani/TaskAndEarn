<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Withdraw;
use Illuminate\Support\Facades\File;
use Carbon\Carbon;
use App\Models\Deposit;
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
        $this->middleware(['permission:user_browse_investment']);
    }
  public function index(){
       
       $investPlans = InvestPlan::orderByRaw('CAST(amount AS UNSIGNED) ASC')->get();
       $investments = Investment::where('user_id',Auth::Id())->orderBy('id','desc')->get();
       $approvedInvest = Investment::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
       $paymentMethods = Account::where('user_id',Auth::Id())->get();
       return view('user.investment',get_defined_vars());
  }

  public function addInvestment(Request $request){
 
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000000',
            'plan_id' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'max:255'],
            'trans_id' => ['required', 'string', 'max:255'],
            'attachment' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

    if(Auth::user()->status == 'blocked'){
        return redirect()->back()->with('error','You Account is blocked!');
    }


    if(Investment::where('user_id', Auth::Id())->where('created_at', '>', \Carbon\Carbon::now()->subMinutes(5))->count()) {
        return redirect()->back()->with('error', 'You can make only 1 Investment every 5 mints. please wait 5 mints to make new Investment');
    }

    $transId = str_replace(' ', '', $request->trans_id);
        $checkTrans = Deposit::where('trans_id',$transId)->where('status','!=','cancel')->first();
        if(isset($checkTrans)){
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');

        }

        $checkTrans = Investment::where('trans_id',$transId)->where('status','!=','cancel')->first();
        if(isset($checkTrans)){
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');

        }

    $checkPlan6 = Investment::where('user_id', Auth::id())
        ->where('invest_plan', 6)
        ->first();
    
    if ($request->plan_id == 6) {
        if ($checkPlan6) {
            return redirect()->back()->with('error', 'Fast Track Plan can only be activated once per account.');
        }
    }
    $investment = new Investment();
    $investment->user_id = Auth::Id();
    $investment->payment_method = $request->payment_method;
    $investment->trx = getTrx();
    $investment->invest_plan = $request->plan_id;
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
        $ex_path = $investment->attachment;
          if (File::exists($ex_path)) {
              File::delete($ex_path);
          }
          $image = $request->file('attachment');
          $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
          $img = Image::make($image);
          $image_name = $img->save('uploads/deposits'.'/'.$name, 20);
          $investment->attachment = 'uploads/deposits'.'/'.$name;
        }
    // if($request->hasfile('attachment')){
    //     $string = mt_rand(300000, 400000);
    //     $image = $request->file('attachment');
    //     $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
    //     $img = Image::make($image);
    //     $img->encode('jpg', 75); 
    //     $filePath = 'uploads/deposits/'. $name;
    //     Storage::disk('spaces')->put($filePath, $img,'public');
    //     $investment->attachment = 'uploads/deposits/'.$name;
    //     $investment->save();
    // }
    $investment->save();

    return redirect()->route('user.investment')->with('message','Investment Plan Purchase Successfully.Thanks!');
}


public function getPlanAmount(Request $request)
{
    $planId = $request->input('plan_id');
    $plan = InvestPlan::find($planId);
    return response()->json(['amount' => $plan->amount]);
}

public function cashback(Request $request){

    $cashbackStart = Carbon::create(2025, 10, 10);
    $cashbackEnd   = Carbon::create(2025, 10, 27)->endOfDay();
    $today         = now();

    if (! $today->between($cashbackStart, $cashbackEnd)) {
        return back()->with('error', 'Cashback offer is not active at this time.');
    }

    $investment = Investment::find($request->investid);
    if($investment->detail == 'cashback'){
        return redirect()->back()->with('error','Cashback Already Received!');

    }
    $checkAccount = Account::find($request->account_type);
    if(!isset($checkAccount)){
        return redirect()->back()->with('error','Your account is invalid!');
    }

    
    if($investment->invest_plan == 1){
        $cashback = 5;
    }
    else if($investment->invest_plan == 2){
        $cashback = 10; 
    }
    else if($investment->invest_plan == 3){
        $cashback = 12; 
    }
    else if($investment->invest_plan == 4){
        $cashback = 15;
    }
    else if($investment->invest_plan == 5){
        $cashback = 20;
    }
    else{
        return redirect()->back();
    }
  
    $withdrawal = new Withdraw();
    $withdrawal->user_id = Auth::Id();
    $withdrawal->username = Auth::user()->username;
    $withdrawal->withdraw_method = 'cashback';
    $withdrawal->amount = $cashback;
    $withdrawal->charges = 0;
    $withdrawal->detail = $investment->id;
    $withdrawal->currency = 'USD';
    $withdrawal->account_id = $checkAccount->id;
    $withdrawal->account_type = $checkAccount->account_type;
    $withdrawal->account_number = $checkAccount->account_number;
    $withdrawal->trx = getTrx();
    $withdrawal->save();

    $investment->detail = 'cashback';
    $investment->update();
    
    return redirect()->route('user.withdrawals')->with('message','Withdraw Request Submited');
}

}
