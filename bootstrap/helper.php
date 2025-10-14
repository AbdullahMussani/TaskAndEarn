<?php
use Carbon\Carbon;
use App\Models\User;
use App\Models\Referral;
use App\Models\Setting;
use App\Models\Investment;
use App\Models\TaskView;
use App\Models\Withdraw;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Cohensive\OEmbed\Facades\OEmbed;
 function setting()
 {
     return Setting::pluck('value', 'key')->toArray();
 }

 function sendMail($data)
 {
     Mail::send($data['view'], ['data' => $data['data']], function ($message) use ($data) {
         $message->to($data['to'], $data['name'])->subject($data['subject']);
     });
 }
function checkAccount($account, $newUser){

    $checkWithdraw = Withdraw::where('account_number', $account)->first();
   
    if(isset($checkWithdraw)){
        $user = User::where('username',$checkWithdraw->username)->first(); 
        // if user data exist 
        if(isset($user)){
            $user->username = $checkWithdraw->username;
            $user->remarks = 'update-data';
            $user->update();
            $getWithdraw = Withdraw::where('username', $user->username)->get();
            foreach($getWithdraw as $data){
                $data->user_id = $user->id;
                $data->save();
            }
        }
        // user not exist add withdraw to new user
        else{
            $newUser->username = $checkWithdraw->username;
            $newUser->remarks = 'update-data';
            $newUser->update();
            $getWithdraw = Withdraw::where('account_number', $account)->get();
            foreach($getWithdraw as $data){
                $data->user_id = $newUser->id;
                $data->save();
            }

        }
    }  
}

 function investPlan($id){
    $user = User::find($id);
   
    $investment = Investment::where('user_id',$id)->where('status','approved')->sum('amount');
    if($investment >= 18 && $investment < 37 ){
        $user->invest_plan = 6;
    }
    elseif($investment >= 37 && $investment < 92 ){
        $user->invest_plan = 1;
    }
    elseif($investment >= 92 && $investment < 185 ){
        $user->invest_plan = 2;
    }
    elseif($investment >= 185 && $investment < 277 ){
        $user->invest_plan = 3;
    }
    elseif($investment >= 277 && $investment < 370 ){
        
        $user->invest_plan = 4;
    }
    elseif($investment >= 370 ){
        $user->invest_plan = 5;
    }
    elseif($investment < 0 ){
        $user->invest_plan = 0;
    }
     else{
        $user->invest_plan = 0;
    }
 
        $user->update();
 }


 function getUserIpAddr(){
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP']))
        $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    else if(isset($_SERVER['HTTP_X_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_X_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    else if(isset($_SERVER['HTTP_FORWARDED_FOR']))
        $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
    else if(isset($_SERVER['HTTP_FORWARDED']))
        $ipaddress = $_SERVER['HTTP_FORWARDED'];
    else if(isset($_SERVER['REMOTE_ADDR']))
        $ipaddress = $_SERVER['REMOTE_ADDR'];
    else
        $ipaddress = 'UNKNOWN';    
    return $ipaddress;
 }

 function checkReward($id){
    $user = User::find($id);
    $countRef = User::where('referral_id',$user->id)->count();
    $rewardAmount = floor($countRef  / 5);
    $alreadyRewarded = Transaction::where('user_id', $user->id)->where('remarks','referral_reward')->count() + 1;
    if($user->status == 'active'){
        if($rewardAmount > 0 && $alreadyRewarded == $rewardAmount) {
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
            $transaction->details = '1$ reward on 5 referrals';
            $transaction->trx = getTrx();
            $transaction->remarks = 'referral_reward';
            $transaction->save();

        }
    }
    
 }

 function greetings(){
    $time = Carbon::now();
    if ($time->hour < 12) {
        $greeting = 'Good Morning!';
    } elseif ($time->hour < 17) {
        $greeting = 'Good Afternoon!';
    } else {
        $greeting = 'Good Evening!';
    }
    return $greeting;
 }

 function getTrx($length = 12)
{
    $characters = 'ABCDEFGHJKMNOPQRSTUVWXYZ123456789';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}


function getUserName($name)
{
   $myStr = $name;
   $result = mb_substr($myStr, 0, 10);
   $username = Str::slug($result) . (User::max('id') + random_int(99, 9999));
   return $username;
}

function getVideo($value){
    $embed = OEmbed::get($value);
    if($embed){
        return $embed->html();
    }
}


function canUserViewTask($taskId): bool
{
    $userId = Auth::id();
    $ip = getUserIpAddr();

    // Count how many distinct users from this IP have viewed this task
    $userCountFromIp = TaskView::where('task_id', $taskId)
        ->where('ip_address', $ip)
        ->distinct('user_id')
        ->count('user_id');

    // Check if current user already viewed it
    $alreadyViewed = TaskView::where('task_id', $taskId)
        ->where('ip_address', $ip)
        ->where('user_id', $userId)
        ->exists();

    if ($alreadyViewed) {
        return true; // let them view again
    }

    if ($userCountFromIp >= 4) {
        return false; // more than 2 users already viewed from this IP
    }

   

    return true;
}

function referrals($parentId, $id){
    $user1_parent = User::where('id', $parentId)->first();
        if(isset($user1_parent)){
            $referral = new Referral();
            $referral->parent_id = $user1_parent->id;
            $referral->child_id = $id;
            $referral->level = 'level1';
            $referral->save();
            $user1_parent->reff_lvl1 += 1;
            $user1_parent->update();
        }
      
        if(isset($user1_parent->referral_id)){
            $user2_parent = User::where('id', $user1_parent->referral_id)->first();
            if(isset($user2_parent)){
                $referral = new Referral();
                $referral->parent_id = $user2_parent->id;
                $referral->child_id = $id;
                $referral->level = 'level2';
                $referral->save();
            }
            if(isset($user2_parent->referral_id)){
                $user3_parent = User::where('id', $user2_parent->referral_id)->first();
                if(isset($user3_parent)){
                $referral = new Referral();
                $referral->parent_id = $user3_parent->id;
                $referral->child_id = $id;
                $referral->level = 'level3';
                $referral->save();
                }
            }
    
        }
    
    }
 ?>