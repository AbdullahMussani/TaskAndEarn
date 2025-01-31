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
    public $status;
    public function __construct($from , $to, $status)
    {
        $this->from= $from;
        $this->to= $to;
        $this->status= $status;
    }

    public function view(): View
    {  
            $withdraw_data = Withdraw::where('status',$this->status)->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->get();
       
        return view('admin.withdraw-excel', get_defined_vars());

     }


}
