<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\ReffEarning;
use App\Models\Reward;
use App\Models\Withdraw;
use App\Models\PurchaseCard;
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
        foreach($users as $user)
            $reffEarning = ReffEarning::where('user_id',$user->id)->sum('amount');
            $totalTaskEarning = TaskView::where('user_id',$user->id)->where('status','approved')->sum('amount');
            $reffBonus = Reward::where('user_id',$user->id)->where('remarks','referral_reward')->sum('amount');
            $totalEarning = $totalTaskEarning + $reffEarning + $reffBonus;
            $cardPurchase = PurchaseCard::where('payment_method','balance')->where('user_id',Auth::Id())->sum('amount');
            $totalWithdraw = Withdraw::where('user_id',$user->id)->whereIn('status',['approved','paid'])->sum(\DB::raw('amount + charges'));
            $totalExpense = $totalWithdraw + $cardPurchase;
            $user->total_earning = $totalEarning;
            $user->total_withdraw = $totalExpense;
            $user->update();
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
