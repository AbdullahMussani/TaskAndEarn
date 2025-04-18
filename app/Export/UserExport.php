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
use App\Models\PurchaseCard;
use App\Models\TaskView;
use App\Models\Kyc;
use App\Models\Referral;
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
        $reff1Id = User::where('referral_id',$user->id)->pluck('id');
        $referral2 = Referral::where('parent_id',$user->id)->where('level','level2')->count();
        $reff2Id = Referral::where('parent_id',$user->id)->where('level','level2')->pluck('id');
        $referral3 = Referral::where('parent_id',$user->id)->where('level','level3')->count();
        $reff3Id = Referral::where('parent_id',$user->id)->where('level','level3')->pluck('id');
        $lvl1Investment = Investment::whereIn('user_id',$reff1Id)->where('status','approved')->sum('amount');
        $lvl2Investment = Investment::whereIn('user_id',$reff2Id)->where('status','approved')->sum('amount');
        $lvl3Investment = Investment::whereIn('user_id',$reff3Id)->where('status','approved')->sum('amount');
        $level1Cards = PurchaseCard::whereIn('user_id',$reff1Id)->where('payment_method','deposit')->sum('amount');
        $level2Cards = PurchaseCard::whereIn('user_id',$reff2Id)->where('payment_method','deposit')->sum('amount');
        $level3Cards = PurchaseCard::whereIn('user_id',$reff3Id)->where('payment_method','deposit')->sum('amount');
        $countKyc1 = Kyc::whereIn('user_id',$reff1Id)->where('status','approved')->count();
        $countKyc2 = Kyc::whereIn('user_id',$reff2Id)->where('status','approved')->count();
        $countKyc3 = Kyc::whereIn('user_id',$reff3Id)->where('status','approved')->count();
        return view('admin.reports.user-csv', get_defined_vars());

     }


}
