<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use App\Models\Task;
use App\Models\TaskView;
use App\Models\ReffEarning;
use App\Models\Profit;
use App\Models\Investment;
use App\Models\Transaction;
use App\Models\Plan;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class addProfitCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'profitcron:daily';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'add Profit earning to the user.';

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
    Investment::where('status','approved')->chunk(500, function ($investments) {
    foreach($investments as $data){
        $user = User::find($data->user_id);
        $calDailyProfit =round($data->amount * (0.483/100),2);
        $profit = new Profit();
        if(isset($user) && $user->status == 'active'){
            $profit->user_id = $user->id;
            $profit->invest_id = $data->id;
            $profit->amount = $data->amount;
            $profit->percentage = 0.483;
            $profit->profit = $calDailyProfit;
            $profit->save();

            $user->profit += $calDailyProfit;
            $user->update();
        }    
}
});  
    Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and profit cron run successfully');
    
}
    catch (\Exception $ex) {
        //echo $ex->getMessage();
        $errorMsg = $ex->getMessage();
        Log::info('Today date is ' . date('d-m-Y h:i:s') . ' and cron not successful, Due to ' . $errorMsg);
    
        }
    }
}
