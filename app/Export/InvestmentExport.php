<?php

namespace App\Export;

use Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdraw;
use App\Models\Investment;
use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class InvestmentExport implements  FromView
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
        if(isset($this->request->username)){
            $user = User::where('username',$this->request->username)->first();
            $investments = Investment::where('user_id',$user->id)->where('status',$this->request->status)->where('invest_type',$this->request->invest_type)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }
        else{
            $investments = Investment::where('status',$this->request->status)->where('invest_type',$this->request->invest_type)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
        }

        return view('admin.reports.investment-csv', get_defined_vars());

     }


}
