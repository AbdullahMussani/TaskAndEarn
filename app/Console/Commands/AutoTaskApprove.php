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
           
            $amount = round($task->amount, 8);

            $user = User::find($task->user_id);
            $user->balance = round($user->balance + $amount, 8);
            $user->total_earning = round($user->total_earning + $amount, 8);
            $user->update();
    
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
