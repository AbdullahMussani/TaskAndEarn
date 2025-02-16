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

class ReferralExport implements  FromView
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
        $topReferrers = User::whereHas('userReferrals', function ($query) {
            $query->where('level', 'level1');
          
        })->withCount(['userReferrals as referral_count' => function ($query) {
            $query->where('level', 'level1');
            $query->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] );

        }])->orderBy('referral_count', 'desc')->with('withdrawals')->take(60)->get();
        
        $threshold = 20; // adjust the threshold as needed

    //     $users = User::with('userReferrals', 'userReferrals.transactions')
    //    ->whereHas('userReferrals', function ($query) {
    //        $query->whereHas('transactions', function ($query) {
    //            $query->where('remarks', 'upgrade_plan');
    //        });
    //    })
       
    //    ->get();
       
        return view('admin.referral-excel', get_defined_vars());

     }


}
