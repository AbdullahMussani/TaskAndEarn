<?php

namespace App\Export;

use Auth;
use App\Models\User;
use App\Models\Deposit;
use App\Models\Withdraw;
use App\Models\Investment;
use App\Models\Profit;
use App\Models\ReffEarning;
use App\Models\LevelBonus;
use App\Models\TaskView;
use App\Models\Reward;
use DB;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;

class UserExport implements  FromView
{

    public $request;
    public function __construct($request)
    {
   
        $this->request = $request;
    }

    public function view(): View
    {  
        
        $user = User::where('username',$this->request->username)->first();
        $totalDeposit = Deposit::where('user_id',$user->id)->where('status','approved')->sum('amount');
        $totalWithdraw = Withdraw::where('user_id',$user->id)->whereIn('status',['approved','paid'])->sum(\DB::raw('amount + charges'));
        $totalInvestment = Investment::where('user_id',$user->id)->where('status','approved')->sum('amount');
        $totalTaskEarning = TaskView::where('user_id',$user->id)->where('status','approved')->sum('amount');
        $reffEarning = ReffEarning::where('user_id',$user->id)->sum('amount');
        $reffBonus = Reward::where('user_id',$user->id)->where('remarks','referral_reward')->sum('amount');
        $profit = Profit::where('user_id',$user->id)->sum('profit');
        $levelBonus = LevelBonus::where('user_id',$user->id)->sum('amount');
        $referral1 = User::where('referral_id',$user->id)->count();

        return view('admin.reports.user-csv', get_defined_vars());

     }


}
