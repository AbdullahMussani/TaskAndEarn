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
        $from = $this->from;
        $to   = $this->to;

        $totalUsers = User::whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->count();

        $totalWithdraw = Withdraw::whereIn('status', ['approved', 'paid'])
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->sum(\DB::raw('amount + charges'));

        $totalInvestment = Investment::where('status', 'approved')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->sum('amount');

        $totalDeposit = Deposit::where('status', 'approved')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->sum('amount');

        $depositCards = PurchaseCard::where('payment_method', 'deposit')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->count();

        $balanceCards = PurchaseCard::where('payment_method', 'balance')
            ->whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->count();

        $totalTaskViews = TaskView::whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->count();

        $totalTaskEarning = TaskView::whereDate('created_at', '>=', $from)
            ->whereDate('created_at', '<=', $to)
            ->sum('amount');

        return view('admin.reports.website-report', get_defined_vars());
    }


}
