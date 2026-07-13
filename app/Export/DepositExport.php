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

class DepositExport implements  FromView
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
        $from = $this->from;
        $to   = $this->to;

        $investments = Deposit::where('status', $this->request->status)
            ->where('deposit_type', $this->request->deposit_type)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->get();

        return view('admin.reports.deposit-csv', get_defined_vars());
    }


}
