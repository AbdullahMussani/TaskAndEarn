<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\ReffEarning;
use App\Models\Transaction;
use App\Models\PurchaseCard;
use App\Models\Withdraw;
use App\Models\Reward;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AddReffEarning extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reffEarning:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'add reff earning to the user.';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
try{
    User::chunk(500, function ($users) {
        foreach($users as $user){
            $countRef = User::where('referral_id',$user->id)->where('status','active')->whereDate('created_at', '<', '2025-02-15')->count();
            $rewardCount = intval($countRef / 5);
            $totalTaskEarning = TaskView::where('user_id',$user->id)->where('status','approved')->sum('amount');
            $totalWithdraw = Withdraw::where('user_id',$user->id)->whereIn('status',['approved','paid'])->sum(\DB::raw('amount + charges'));
            $reffEarning = ReffEarning::where('user_id',$user->id)->sum('amount');
            $cardPurchase = PurchaseCard::where('user_id',$user->id)->where('payment_method','balance')->sum('amount');
            $totalEarning = $totalTaskEarning + $reffEarning;
            $afterWithdraw = $totalEarning - $totalWithdraw;
            $remBalance = $afterWithdraw - $cardPurchase;
            $balance = 0;
            
            $user->balance = ($balance < 0) ? 0 : $balance;
            $user->total_earning =($balance < 0) ? 0 : $balance;
            $user->referral_income = ($balance < 0) ? 0 : $balance;
            $user->update();


            $user->balance = $remBalance;
            $user->total_earning = $remBalance;
            $user->referral_income = $reffEarning;
            $user->update();

            for ($i = 0; $i < $rewardCount; $i++) {
                $rewards = new Reward();
                $rewards->user_id = $user->id;
                $rewards->trx = getTrx();
                $rewards->amount = 1;
                $rewards->detail = '1$ reward on 5 referrals';
                $rewards->remarks = 'referral_reward';
                $rewards->save();


                $user->total_earning += 1;
                $user->referral_income += 1;
                $user->balance += 1;
                $user->update();

            }

        }
    });
    Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and referral cron run successfully');
    
}
    catch (\Exception $ex) {
        //echo $ex->getMessage();
        $errorMsg = $ex->getMessage();
        Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and cron not successful, Due to ' . $errorMsg);
    
        }
    }
}
