<?php

namespace App\Export;

use Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdraw;
use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class WithdrawExport implements  FromView
{

    public $from;
    public $to;
    public $request;
    public function __construct($from , $to, $request)
    {
        $this->from= $from;
        $this->to= $to;
        $this->request = $request;
    }

    public function view(): View
    {  
    if($this->request->all == 'All Data'){
        if(isset($this->request->username)){
            $user = User::where('username',$this->request->username)->first();
            $withdraw_data = Withdraw::where('user_id',$user->id)->where('status',$this->request->status)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        else{
            $withdraw_data = Withdraw::where('status',$this->request->status)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        return view('admin.reports.withdraw-excel', get_defined_vars());
    }
    elseif($this->request->faysal == 'Faysal To Faysal'){
        if(isset($this->request->username)){
            $user = User::where('username',$this->request->username)->first();
            $withdraw_data = Withdraw::where('user_id',$user->id)->where('account_type','bank')->where('status',$this->request->status)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        else{
            $withdraw_data = Withdraw::where('status',$this->request->status)->where('account_type','bank')->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        return view('admin.reports.faysal-withdraw-excel', get_defined_vars());
  
    }

    elseif($this->request->other == 'Other Banks'){
        if(isset($this->request->username)){
            $user = User::where('username',$this->request->username)->first();
            $withdraw_data = Withdraw::where('user_id',$user->id)->whereIn('account_type',['bank','easypaisa','jazzcash'])->where('status',$this->request->status)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        else{
            $withdraw_data = Withdraw::where('status',$this->request->status)->whereIn('account_type',['bank','easypaisa','jazzcash'])->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        return view('admin.reports.other-withdraw-excel', get_defined_vars());
  
    }

     }


}
