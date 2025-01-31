<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use App\Models\Withdraw;
use App\Models\Task;
use App\Export\WithdrawExport;
use Validator;
use Excel;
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
        $user->balance += $withdraw->amount + $withdraw->charges;
        $user->update();
        return redirect()->back()->with('message','Withdrawal has been Rejected.');
    }

    public function downloadWithdrawal(Request $request){
        $from = $request->from;
        $to   = $request->to;
        $get_withdraw_report = Excel::download(new WithdrawExport($from, $to, $request->status ), date('d-M-Y').'_withdraw.csv');
        return  $get_withdraw_report;

    }

}
