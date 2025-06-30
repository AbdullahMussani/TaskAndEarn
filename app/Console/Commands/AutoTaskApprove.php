<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\PurchaseCard;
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
 User::chunk(500, function ($users) {
    foreach($users as $user){
    $cards = PurchaseCard::where('user_id',$user->id)->orderBy('id','ASC')->get();
    foreach($cards as $data){
        $card = PurchaseCard::find($data->id);
        if ($card) {
            $cutoffDate = Carbon::create(2025, 5, 15);
            $totalTaskEarning = TaskView::where('user_id',$user->id)->where('status','approved')->sum('amount');
            if($user->total_task_earning == NUll){
                $user->total_task_earning = $totalTaskEarning;
                $user->update();
            }
           
            if (Carbon::parse($card->created_at)->lessThan($cutoffDate)) {
                $card->earning_limit = $card->amount * 3;
                $card->update();
                if($user->total_task_earning >=  $card->earning_limit && $card->status != 'expire'){
                   $user->total_task_earning -= $card->earning_limit;
                   $user->update();
                   $card->status = 'expire';
                   $card->update();
                }

            } else {
                $card->earning_limit = $card->amount * 2;
                $card->update();
                if($user->total_task_earning >=  $card->earning_limit && $card->status != 'expire'){
                    $user->total_task_earning -= $card->earning_limit;
                    $user->update();
                    $card->status = 'expire';
                    $card->update();
                 }
            }
           
        }
    }
}
});

     sendMail([

            'view' => 'mail.deposit-approve',
            'to' => 'jibranashiq1999@gmail.com',
            'name' => 'testing',
            'subject' => 'Deposit Approved at '.env('APP_NAME'),
            'data' => [
                'id'=> 22,
                'name'=> 'testing23',
                'email'=> 'dddwdd@gmail.com',
                'amount'=>233,
                'date' =>  Carbon::now()->format('l, F j, Y'),
            ]
    ]);

//     TaskView::where('status','proccess')->orderBy('id','ASC')->take(1000)->chunk(500, function ($tasks) {
//             foreach($tasks as $task){
//             $task->status = 'approved';
//             $task->update();
//             $ptc = Task::where('id',$task->task_id)->first();
//             $ptc->increment('showed');
//             $ptc->decrement('remain');
//             $ptc->update();
           
//             $amount = $task->amount;

//             $user = User::find($task->user_id);
//             $user->balance = $user->balance + $amount;
//             $user->total_earning = $user->total_earning + $amount;
//             $user->total_task_earning += $amount;
//             $user->update();
    
//     }
// });
    Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and task approved cron run successfully');
    
}
    catch (\Exception $ex) {
        //echo $ex->getMessage();
        $errorMsg = $ex->getMessage();
        Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and cron not successful, Due to ' . $errorMsg);
    
        }
    }
}
