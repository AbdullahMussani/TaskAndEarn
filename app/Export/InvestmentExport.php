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
        $from = $this->from;
        $to   = $this->to;

        $query = Investment::where('status', $this->request->status)
            ->where('invest_type', $this->request->invest_type)
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to);

        if (isset($this->request->username) && !empty($this->request->username)) {
            $user = User::where('username', $this->request->username)->first();

            if ($user) {
                $query->where('user_id', $user->id);
            } else {
                $investments = collect([]);
                return view('admin.reports.investment-csv', get_defined_vars());
            }
        }

        $investments = $query->get();

        return view('admin.reports.investment-csv', get_defined_vars());
    }


}
