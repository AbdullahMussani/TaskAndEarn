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
        $users = User::withSum(['deposit as total_deposits' => function ($query) {
            $query->where('status', 'approved');
        }], 'amount')
        ->withSum(['investment as total_investments' => function ($query) {
            $query->where('status', 'approved');
        }], 'amount')
        ->withSum(['withdrawals as total_withdrawals' => function ($query) {
            $query->whereIn('status', ['approve', 'paid']);
        }], 'amount')
        ->get();

    // $withdraw =  Withdraw::where('status','proccess')->pluck('user_id')->unique();
    // $users = User::whereIn('id',$withdraw)->get();

    //     $topUsers = \App\Models\User::select('users.*', 
    //     DB::raw('(SELECT SUM(amount) FROM task_views WHERE task_views.user_id = users.id AND task_views.status = "approved") as total_earnings'),
    //     DB::raw('(SELECT SUM(amount) FROM rewards WHERE rewards.user_id = users.id AND rewards.remarks = "referral_reward") as refferral_amt'),
    //     DB::raw('(SELECT SUM(amount) FROM reff_earnings WHERE reff_earnings.user_id = users.id) as refferral_earn'),
    //     DB::raw('COALESCE((SELECT SUM(amount + charges) FROM withdraws WHERE withdraws.user_id = users.id AND withdraws.status IN ("paid", "approved")), 0) as total_withdrawals'),
    //     DB::raw('(SELECT COUNT(*) FROM users AS u WHERE u.referral_id = users.id) as total_referrals')

    // )
    // ->orderByDesc(DB::raw('total_earnings + refferral_amt + refferral_earn'))
    // ->orderByDesc('total_withdrawals')
    // ->limit(20)
    // ->get();

        // $topReferrers = User::whereHas('userReferrals', function ($query) {
        //     $query->where('level', 'level1');
          
        // })->withCount(['userReferrals as referral_count' => function ($query) {
        //     $query->where('level', 'level1');
        //     $query->whereRaw( "(created_at >= ? AND created_at <= ?)",[$this->from." 00:00:00", $this->to." 23:59:59"] );

        // }])->orderBy('referral_count', 'desc')->with('withdrawals')->take(60)->get();
        
        // $threshold = 20; // adjust the threshold as needed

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
