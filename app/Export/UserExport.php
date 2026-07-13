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
use App\Models\Reward;
use App\Services\ReferralLevelResolver;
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
        $user = User::where('username', $this->request->username)->first();

        $totalDeposit = Deposit::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
        $totalWithdraw = Withdraw::where('user_id', $user->id)->whereIn('status', ['approved', 'paid'])->sum(\DB::raw('amount + charges'));
        $totalInvestment = Investment::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
        $totalTaskEarning = TaskView::where('user_id', $user->id)->where('status', 'approved')->sum('amount');
        $reffEarning = ReffEarning::where('user_id', $user->id)->sum('amount');
        $reffBonus = Reward::where('user_id', $user->id)->where('remarks', 'referral_reward')->sum('amount');
        $profit = Profit::where('user_id', $user->id)->sum('profit');
        $levelBonus = LevelBonus::where('user_id', $user->id)->sum('amount');

        // Level-wise stats using dynamic level resolver (1 - 10)
        /** @var ReferralLevelResolver $levelResolver */
        $levelResolver = app(ReferralLevelResolver::class);
        $levelResolver->clearCache();
        $levelMap = $levelResolver->buildLevelMap($user->id, 10); // [child_id => level]

        $referralCounts = [];
        $levelInvestments = [];
        $levelCards = [];
        $levelKycs = [];

        for ($i = 1; $i <= 10; $i++) {
            // All user IDs that are exactly at this level from root user
            $levelUserIds = collect($levelMap)
                ->filter(fn ($lvl) => $lvl === $i)
                ->keys()
                ->values()
                ->all();

            $referralCounts[$i] = count($levelUserIds);

            if (!empty($levelUserIds)) {
                $levelInvestments[$i] = Investment::whereIn('user_id', $levelUserIds)
                    ->where('status', 'approved')
                    ->sum('amount');

                $levelCards[$i] = PurchaseCard::whereIn('user_id', $levelUserIds)
                    ->sum('amount');

                $levelKycs[$i] = Kyc::whereIn('user_id', $levelUserIds)
                    ->where('status', 'approved')
                    ->count();
            } else {
                $levelInvestments[$i] = 0;
                $levelCards[$i] = 0;
                $levelKycs[$i] = 0;
            }
        }

        return view('admin.reports.user-csv', get_defined_vars());
    }


}
