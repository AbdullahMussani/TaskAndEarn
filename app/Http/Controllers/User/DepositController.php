<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Withdraw;
use Carbon\Carbon;
use Illuminate\Support\Facades\File;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\TaskView;
use App\Models\Plan;
use App\Models\Account;
use Image;
use Illuminate\Support\Facades\Storage;
class DepositController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:user_browse_deposits']);
    }
    public function index(){
        $paymentMethods = Account::where('user_id',Auth::Id())->get();
        $deposits = Deposit::where('user_id',Auth::Id())->orderBy('id','desc')->get();
        $returnDeposit = Deposit::where('user_id',Auth::Id())->where('payment_method','return')->first();
        $pendingDeposits = Deposit::where('user_id',Auth::Id())->where('status','pending')->sum('amount');
        $approveddeposits = Deposit::where('user_id',Auth::Id())->where('status','approved')->sum('amount');
        return view('user.deposits',get_defined_vars());
    }

    public function addDeposit(Request $request){
    
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000000',
            'payment_method' => ['required', 'string', 'max:255'],
            'deposit_type' => ['required', 'string', 'max:255'],
            'trans_id' => ['required', 'string', 'max:255'],
            'attachment' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if(Auth::user()->status == 'blocked'){
            return redirect()->back()->with('error','You Account is blocked!');
        }

        if($request->currency == "PKR"){
            $amount = round($request->amount / 270,2);
        }
        else{
            $amount = round($request->amount,2); 
        }

        if($request->deposit_type == 'eid_reward'){
            if($amount < 55){
                return redirect()->back()->with('error','Mini eid reward deposit limit is $55');
            }
        }
        else{
            if($amount < 5){
                return redirect()->back()->with('error','Mini Deposit Limit is 5$');
            }
        }

       

        if(Deposit::where('user_id', Auth::Id())->where('created_at', '>', \Carbon\Carbon::now()->subMinutes(5))->count()) {
            return redirect()->back()->with('error', 'You can make only 1 deposit every 5 mints. please wait 5 mints to make new deposit');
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

        $deposit = new Deposit();
        $deposit->user_id = Auth::Id();
        $deposit->payment_method = $request->payment_method;
        $deposit->trx = getTrx();
        $deposit->detail = $request->deposit_type;
        $deposit->currency = $request->currency;
        if($request->currency == "PKR"){
           $deposit->rate = 270;
        }
        else{
            $deposit->rate = 1;
        }
        $deposit->amount = $amount;
        $deposit->trans_id = $transId;

        if($request->hasfile('attachment')){
            $string = mt_rand(300000, 400000);
            $ex_path = $deposit->attachment;
              if (File::exists($ex_path)) {
                  File::delete($ex_path);
              }
              $image = $request->file('attachment');
              $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
              $img = Image::make($image);
              $image_name = $img->save('uploads/deposits'.'/'.$name, 20);
              $deposit->attachment = 'uploads/deposits'.'/'.$name;
            }
        
        $deposit->save();
        return redirect()->route('user.deposits')->with('message','Deposit Created Successfully.Thanks!');
    }

    public function depositReturn(Request $request){

        $deposit = Deposit::find($request->depositId);
        if($deposit->detail == 'cashback'){
            return redirect()->back()->with('error','Return Deposit Already Received!');
    
        }

        if($deposit->amount < 7.4){
            return redirect()->back()->with('error','Return Deposit Mini Limit is 7.4$!');

        }
        $checkAccount = Account::find($request->account_type);
        if(!isset($checkAccount)){
            return redirect()->back()->with('error','Your account is invalid!');
        }

         
    $withdrawal = new Withdraw();
    $withdrawal->user_id = Auth::Id();
    $withdrawal->username = Auth::user()->username;
    $withdrawal->withdraw_method = 'return';
    $withdrawal->amount = $deposit->amount;
    $withdrawal->charges = 0;
    $withdrawal->detail = $deposit->id;
    $withdrawal->currency = 'USD';
    $withdrawal->account_id = $checkAccount->id;
    $withdrawal->account_type = $checkAccount->account_type;
    $withdrawal->account_number = $checkAccount->account_number;
    $withdrawal->trx = getTrx();
    $withdrawal->save();

    $deposit->detail = 'return';
    $deposit->update();
    return redirect()->route('user.withdrawals')->with('message','Deposit Return Withdrawal Request Submited');



    }
}
