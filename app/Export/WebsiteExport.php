<?php

namespace App\Export;

use Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdraw;
use App\Models\TaskView;
use App\Models\Investment;
use DB;
use App\Models\PurchaseCard;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class WebsiteExport implements  FromView
{

    public $from;
    public $to;
    public function __construct($from , $to)
    {
        $this->from= $from;
        $this->to= $to;
    }

    public function view(): View
    {  
        $totalUsers = User::whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->count();
        $totalWithdraw = Withdraw::whereIn('status',['approved','paid'])->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->sum(\DB::raw('amount + charges'));
        $totalInvestment = Investment::where('status','approved')->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->sum('amount');
        $totalDeposit= Deposit::where('status','approved')->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->sum('amount');
        $depositCards =  PurchaseCard::where('payment_method','deposit')->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->count();
        $balanceCards =  PurchaseCard::where('payment_method','balance')->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->count();
        $totalTaskViews = TaskView::whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->count();
        $totalTaskEarning = TaskView::whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] )->sum('amount');

        return view('admin.reports.website-report', get_defined_vars());

     }


}
