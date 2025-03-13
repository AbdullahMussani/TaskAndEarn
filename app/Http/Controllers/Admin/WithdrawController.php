<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use App\Models\Withdraw;
use App\Models\Account;
use App\Models\Task;
use App\Export\WithdrawExport;
use Validator;
use Excel;
use Image;
use Illuminate\Support\Facades\Storage;
class WithdrawController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:admin_browse_withdrawals']);
       

    }
    public function index(){
        $pendingWithdraw = Withdraw::where('status','pending')->orderBy('id','desc')->get();
        return view('admin.withdrawals.pending',get_defined_vars());
    }

    public function approvedWithdraw(){
        $withdrawals = Withdraw::where('status','approved')->orderBy('id','desc')->get();
        return view('admin.withdrawals.approved',get_defined_vars());
    }

    public function rejectedWithdraw(){
        $withdrawals = Withdraw::where('status','cancel')->orderBy('id','desc')->get();
        return view('admin.withdrawals.rejected',get_defined_vars());
    }

    public function verifiedWithdraw(){
        $withdrawals = Withdraw::where('status','proccess')->orderBy('id','desc')->get();
        return view('admin.withdrawals.verified',get_defined_vars());
    }

    public function WithdrawPaid(){
        $withdrawals = Withdraw::where('status','paid')->orderBy('id','desc')->get();
        return view('admin.withdrawals.paid',get_defined_vars());
    }

    public function verify($id){
        $withdraw = Withdraw::find($id);
        if($withdraw->status == 'proccess'){
            return redirect()->back()->with('error','This Withdraw Already Verified!');
          }
        $withdraw->status = 'proccess';
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();
        return redirect()->back()->with('message','Withdrawal has been Verified.');
    }

    public function approve($id){
        $withdraw = Withdraw::find($id);
        if($withdraw->status == 'approved'){
            return redirect()->back()->with('error','This Withdraw Already Approved');
          }
        $withdraw->status = 'approved';
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();
        return redirect()->back()->with('message','Withdrawal has been Approved.');
    }

    public function reject(Request $request){
        $withdraw = Withdraw::find($request->id);
        if($withdraw->status == 'cancel'){
          return redirect()->back()->with('error','This Withdraw Already Rejected');
        }
        $withdraw->status = 'cancel';
        $withdraw->admin_feedback = $request->message;
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();

        $user = User::find($withdraw->user_id);
        if($withdraw->withdraw_method == 'task-earning'){
            $user->balance += $withdraw->amount + $withdraw->charges;
        }
        elseif($withdraw->withdraw_method == 'profit-balance'){
            $user->profit += $withdraw->amount + $withdraw->charges;
        }
        elseif($withdraw->withdraw_method == 'level-income'){
            $user->level_income += $withdraw->amount + $withdraw->charges;
        }
       
        $user->update();
        return redirect()->back()->with('message','Withdrawal has been Rejected.');
    }

    public function downloadWithdrawal(Request $request){
        $from = $request->from;
        $to   = $request->to;
        $get_withdraw_report = Excel::download(new WithdrawExport($from, $to, $request->status ), date('d-M-Y').'_withdraw.csv');
        return  $get_withdraw_report;

    }

    public function paidWithdraw(Request $request){
        $withdraw = Withdraw::find($request->id);
        if($request->hasfile('attachment')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('attachment');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $filePath = 'uploads/withdrawals/'. $name;
            Storage::disk('s3')->put($filePath, file_get_contents($image));
            $withdraw->attachment = 'uploads/withdrawals/'.$name;
            $withdraw->update();
        }
        $withdraw->status = $request->status;
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();
        return redirect()->back()->with('message','Withdrawal has been Paid.');


    }

    public function getUserAccounts(Request $request){
        $username = $request->input('username');
        $user = User::where('username', 'like', '%' . $username . '%')->first();

        if (!isset($user)) {
            return response()->json(['error' => 'Username not found']);
        }

        $accounts = Account::where('user_id',$user->id)->get();
        if ($accounts->isEmpty()) {
            return response()->json(['error' => 'Please First Add User Payment Method']);
        }
      

        return response()->json($accounts);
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

}
