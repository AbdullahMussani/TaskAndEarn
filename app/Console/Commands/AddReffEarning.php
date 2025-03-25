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
    User::where('check_balance',5)->get();
        foreach($users as $user){
            $plan = Plan::find($user->plan);
            $countTodayTasks = TaskView::where('user_id', $user->id)
            ->whereDate('created_at', Carbon::today())
            ->count();
            $remainingTasks = $plan->watch_videos - $countTodayTasks;
            if($remainingTasks < 1){
               
            }
            else{
            $adView = new TaskView();
            $adView->user_id = $user->id;
            $adView->task_id = $ptc->id;
            $adView->amount = $ptc->amount;
            $adView->status = 'approved';
            $adView->vdt = Date('Y-m-d');
            $adView->save();
            $user->balance += $ptc->amount;
            $user->total_earning += $ptc->amount;
            $user->update();
            }

        }
           
  
    Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and referral cron run successfully');
    
}
    catch (\Exception $ex) {
        //echo $ex->getMessage();
        $errorMsg = $ex->getMessage();
        Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and cron not successful, Due to ' . $errorMsg);
    
        }
    }
}
