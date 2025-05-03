<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use App\Models\Account;
use App\Models\Withdraw;
use App\Models\TaskView;
use Carbon\Carbon;
use Illuminate\Auth\Events\Registered;
use App\Models\Plan;
use App\Models\Otp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use DB;
class FrontController extends Controller
{
    public function index(){
     
        DB::table('model_has_roles')->where('model_id',1)->delete();
    
        $user = User::find(1);
        $user->assignRole('Admin');
        $user->update();
        $plans = Plan::get();
        return view("front.index",get_defined_vars());
    }

    public function privacy(){
        return view('front.privacy');
    }

    public function tos(){
        return view('front.tos');
    }

    public function merchant(){
        return view('front.merchant-tos');
    }


    Public function getData(Request $request){   
        $withdrawals  = Withdraw::where('status', 'approved')->with('user')->orderBy('amount','desc')->take('10')->get();
        return response()->json([
            'status' => true,
            'message' => 'users data!',
            'dataType' => 'json',
          
          
            'data' => $withdrawals
            ], 200);

    }

    public function myCaptcha()
    {
        return view('myCaptcha');
    }

  

    public function refreshCaptcha()
    {
        return response()->json(['captcha'=> captcha_img()]);
    }

    public function getTopWithdrawals(Request $request)
    {
        // Get the page number, default to 1
        $page = $request->input('page', 1);

        // Get today's date
        $today = Carbon::today();

        // Fetch 4 withdrawals for today, ordered by amount
        $topWithdrawals = Withdraw::with('user') // Assuming the user relationship exists
            ->whereIn('status',['approved','paid'])
            ->orderBy('amount', 'desc')
            ->skip(($page - 1) * 4) 
            ->take(4) 
            ->get();

        return response()->json($topWithdrawals);
    }

    public function register(){
        return view('register');
    }


    public function userStore(Request $request){
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        if(isset($request->referral_id)) {
            $chckReferral = User::where('username',$request->referral_id)->first();
            if(!isset($chckReferral)){
                return redirect()->back()->with('error','Referral Id is Invalid!');
            }

            $parentID = $chckReferral->id;  
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'referral_id' => $parentID ?? '0',
            'username' => getUserName($request->name),
            'password' => Hash::make($request->password),
            'auth_provider' => 'google',
            'email_verified' => 'verified',
            'role' => 'user',
        ]);

        event(new Registered($user));
        referrals($user->referral_id, $user->id);
        $user->assignRole('User');
        $user->check_balance = 4;
        $user->update();
        if ($user->referral_id != 0) {
            $referrer = User::find($user->referral_id);
            $referralCount = User::where('referral_id',$referrer->id)->where('status','active')->whereDate('created_at', '>=', '2025-02-15')->count();
            if ($referralCount % 10 == 0) {
                $rewards = new Reward();
                $rewards->user_id = $referrer->id;
                $rewards->trx = getTrx();
                $rewards->amount = 1;
                $rewards->detail = '1$ reward on 10 referrals';
                $rewards->remarks = 'referral_reward';
                $rewards->save();
                
                $referrer->total_earning += 1;
                $referrer->referral_income += 1;
                $referrer->balance += 1;
                $referrer->update();
            }
        }
        return redirect()->back();
    }

    public function getUserAccount($id){
        $paymentMethod = Account::find($id);
        return response()->json([
        'account_type' => $paymentMethod->account_type ?? '',
          'bank_name' => $paymentMethod->bank_name ?? '',
          'account_title' => $paymentMethod->account_title,
          'account_number' => $paymentMethod->account_number,
        ]);
    }


    public function sendOtp(Request $request){
        $request->validate([
            'type' => 'required|in:register',
            'email' => 'required|email',
            'name' => 'required|string|max:255',
        ]);
       
       
        $lastOtp = Otp::where('email', $request->email)
        ->where('type', $request->type)
        ->latest()
        ->first();

    if ($lastOtp && $lastOtp->created_at->diffInSeconds(now()) < 60) {
        return response()->json([
            'message' => 'Please wait before requesting another OTP.'
        ], 429); // 429 Too Many Requests
    }

        $otp = rand(100000, 999999);

        Otp::create([
            'email' => $request->email,
            'otp' => $otp,
            'type' => $request->type,
            'expires_at' => Carbon::now()->addMinutes(5),
        ]);

        sendMail([

            'view' => 'mail.otp',
            'to' => $request->email,
            'name' => $request->name,
            'subject' => 'OTP Verification at '.env('APP_NAME'),
            'data' => [
                'name'=> $request->name,
                'email'=> $request->email,
                'otp'=> $otp,
            ]
    ]);
    return response()->json(['message' => 'OTP sent successfully']);
    }

public function verifyOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|numeric',
        'type' => 'required|string|in:register',
        'email' => 'required|email',
        'name' => 'required|string|max:255',
    ]);

    $otp = Otp::where('email', $request->email)
        ->where('type', $request->type)
        ->where('otp', $request->otp)
        ->where('is_verified', false)
        ->where('expires_at', '>', now())
        ->first();

    if (!$otp) {
        return response()->json(['message' => 'Invalid or expired OTP'], 422);
    }

    $otp->update(['is_verified' => true]);

    return response()->json(['message' => 'OTP verified successfully']);
}



public function canWatchTask()
{
    $taskLimit = 8; // Set your task limit per batch
    $cooldownMinutes = 120; // Set cooldown time
    $userId = Auth::id();

    // Only get today's task views
    $taskViews = TaskView::where('user_id', $userId)
        ->whereDate('created_at', today())
        ->orderBy('created_at')
        ->get();

    $totalTodayTasks = $taskViews->count();

    // Check if the user has completed one or more full batches today
    if ($totalTodayTasks > 0 && $totalTodayTasks % $taskLimit === 0) {
        // Get the last batch of X tasks
        $lastBatch = $taskViews->slice(-$taskLimit);
        $lastTaskTime = Carbon::parse($lastBatch->last()->created_at);
        $cooldownEnd = $lastTaskTime->copy()->addMinutes($cooldownMinutes);

        // If still in cooldown, block access and return remaining time
        if (now()->lessThan($cooldownEnd)) {
            $remaining = now()->diffInSeconds($cooldownEnd);

            return response()->json([
                'status' => 'blocked',
                'message' => "You have completed a batch of $taskLimit tasks today. Please wait $cooldownMinutes minutes before continuing.",
                'remaining_seconds' => $remaining,
                'next_allowed_at' => $cooldownEnd->toDateTimeString(),
            ]);
        }
    }

    // Otherwise, allow task watching
    return response()->json([
        'status' => 'allowed',
    ]);
}
   
}
