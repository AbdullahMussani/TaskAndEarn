<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\PurchaseCard;
use App\Models\ReffEarning;
use App\Models\Reward;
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
           
            $amount = $task->amount;

            $user = User::find($task->user_id);
            $user->balance = $user->balance + $amount;
            $user->total_earning = $user->total_earning + $amount;
            $user->total_task_earning += $amount;
            $user->update();
            $this->expiryCheck($user);
    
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


    public function expiryCheck($user){
        $cards = PurchaseCard::where('user_id',$user->id)->orderBy('id','asc')->get();
        $firstCard = $cards->first();
        if ($firstCard) {
        // check earning complete before card purchase
        $freeEarnings = TaskView::where('user_id', $user->id)
        ->where('created_at', '<', $firstCard->created_at)
        ->sum('amount');

        foreach($cards as $card){
             if($card->status != 'expire'){
                if ($freeEarnings >= 5) {
                    $totalTaskEarning = $user->total_task_earning - 5;
                }
                else{
                    $totalTaskEarning = $user->total_task_earning;
                }
                
                 $cardDate = Carbon::parse($card->created_at);
                 $cutoffDate = Carbon::createFromDate(2025, 5, 16); 
                 if($cardDate->lt($cutoffDate)) {
                     // Card before 15 May => 3x
                    $earningLimit = $card->amount * 3;
                    if($totalTaskEarning >= $earningLimit){
                     $card->status = 'expire';
                     $card->card_expired_at = now();
                     $card->tp_bonus_given = false;
                     $card->update();
                     $user->total_task_earning -= $earningLimit;
                     $user->update();
                    }

                 } else {
                     // Card on or after 15 May => 2x
                     if($card->plan_id == 1){
                        $earningLimit = $card->amount * 3;
                     }
                     else{
                        $earningLimit = $card->amount * 2;
                     }
                
                     if($totalTaskEarning >= $earningLimit){
                         $card->status = 'expire';
                         $card->card_expired_at = now();
                         $card->tp_bonus_given = false;
                         $card->update();
                         $user->total_task_earning -= $earningLimit;
                       
                         $user->update();
                     }
                 }
                 
             }
        }
    }
    }
}
