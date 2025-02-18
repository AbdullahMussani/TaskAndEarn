<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\ReffEarning;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class AutoTaskApprove extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'autotaskapprove:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'check daily pending tasks and approve.';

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
    TaskView::where('status','proccess')->orderBy('id','ASC')->take(1000)->chunk(500, function ($tasks) {
            foreach($tasks as $task){
            $task->status = 'approved';
            $task->update();
            $ptc = Task::where('id',$task->task_id)->first();
            $ptc->increment('showed');
            $ptc->decrement('remain');
            $ptc->update();
           
            $user = User::find($task->user_id);
            $user->balance += $ptc->amount;
            $user->total_earning += $ptc->amount;
            $user->update();
    
            if(isset($user->referral_id)){
                $lvl1 = User::find($user->referral_id);
                if(isset($lvl1)){
                   $plan = Plan::find($lvl1->plan);
                   if(isset($plan) && $plan->id > 3){
                   $per =  $ptc->amount * ($plan->lvl1/100);
                   $addEarning = new ReffEarning();
                   $addEarning->user_id = $lvl1->id;
                   $addEarning->from = $user->id;
                   $addEarning->level = 1;
                   $addEarning->task_id = $ptc->id;
                   $addEarning->percentage = 10;
                   $addEarning->amount = $per;
                   $addEarning->save();
                   $lvl1->total_earning += $per;
                   $lvl1->balance += $per;
                   $lvl1->referral_income += $per;
                   $lvl1->update();
                   }
                   if(isset($lvl1->referral_id)){
                    $lvl2 = User::find($lvl1->referral_id);
                    if(isset($lvl2)){
                        $plan2 = Plan::find($lvl2->plan);
                        if(isset($plan2) && $plan2->id > 3){
                        $per =  $ptc->amount * ($plan2->lvl2/100);
                        $addEarning = new ReffEarning();
                        $addEarning->user_id = $lvl2->id;
                        $addEarning->from = $user->id;
                        $addEarning->level = 2;
                        $addEarning->task_id = $ptc->id;
                        $addEarning->percentage = 3;
                        $addEarning->amount = $per;
                        $addEarning->save();
                        $lvl2->total_earning += $per;
                        $lvl2->balance += $per;
                        $lvl2->referral_income += $per;
                        $lvl2->update();
                        }
                        if(isset($lvl2->referral_id)){
                            $lvl3 = User::find($lvl2->referral_id);
                            if(isset($lvl3)){
                                $plan3 = Plan::find($lvl3->plan);
                                if(isset($plan3) && $plan3->id > 3){
                                $per =  $ptc->amount * ($plan3->lvl3/100);
                                $addEarning = new ReffEarning();
                                $addEarning->user_id = $lvl3->id;
                                $addEarning->from = $user->id;
                                $addEarning->level = 3;
                                $addEarning->task_id = $ptc->id;
                                $addEarning->percentage = 2;
                                $addEarning->amount = $per;
                                $addEarning->save();
                                $lvl3->total_earning += $per;
                                $lvl3->balance += $per;
                                $lvl3->referral_income += $per;
                                $lvl3->update();
                                }
                            }
                        }
                    }
                }
            }
        }

    }
});
    Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and task approved cron run successfully');
    
}
    catch (\Exception $ex) {
        //echo $ex->getMessage();
        $errorMsg = $ex->getMessage();
        Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and cron not successful, Due to ' . $errorMsg);
    
        }
    }
}
