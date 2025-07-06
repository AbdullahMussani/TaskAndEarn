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
    
        User::where('id','3')->chunkById(500, function ($users) {
            foreach ($users as $user) {
               $cards = PurchaseCard::where('user_id',$user->id)->orderBy('id','asc')->get();
               foreach($cards as $card){
                    if($card->status != 'expire'){
                        $totalTaskEarning = $user->total_task_earning - 5;
                        $cardDate = Carbon::parse($card->created_at);
                        $cutoffDate = Carbon::createFromDate(2025, 5, 15); 
                        if($cardDate->lt($cutoffDate)) {
                            // Card before 15 May => 3x
                           $earningLimit = $card->amount * 3;
                           if($totalTaskEarning >= $earningLimit){
                            $card->status = 'expire';
                            $card->update();
                            $user->total_task_earning -= $earningLimit;
                            $user->update();
                           }

                        } else {
                            // Card on or after 15 May => 2x
                            $earningLimit = $card->amount * 2;
                            if($totalTaskEarning >= $earningLimit){
                                $card->status = 'expire';
                                $card->update();
                                $user->total_task_earning -= $earningLimit;
                                $user->update();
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
                'name'=> 'dededed',
                'email'=> 'testing@gmail.com',
                'amount'=>2324,
                'date' =>  Carbon::now()->format('l, F j, Y'),
            ]
    ]);
    
    Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and referral cron run successfully');
    
}
    catch (\Exception $ex) {
        //echo $ex->getMessage();
        $errorMsg = $ex->getMessage();
        Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and cron not successful, Due to ' . $errorMsg);
    
        }
    }
}
