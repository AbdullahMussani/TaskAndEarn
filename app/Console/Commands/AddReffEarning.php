<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\ReffEarning;
use App\Models\Transaction;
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
    $countRef = User::where('referral_id',$user->id)->where('status','active')->whereDate('created_at', '>=', '2025-02-15')->count();
    $reff =  floor($countRef  / 10);
    $earning = $reff - $user->referral_income;

    if($user->status == 'active'){
        for ($i = 1; $i <= $earning; $i++) {
            $user->total_earning += 1;
            $user->referral_income += 1;
            $user->balance += 1;
            $user->update();
            $transaction = new Transaction();
            $transaction->user_id = $user->id;
            $transaction->amount = 1;
            $transaction->charge = 0;
            $transaction->post_balance += 1;
            $transaction->trx_type = '+';
            $transaction->details = '1$ reward on 10 referrals';
            $transaction->trx = getTrx();
            $transaction->remarks = 'referral_reward';
            $transaction->save();
        }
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
