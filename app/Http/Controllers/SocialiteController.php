<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Auth;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\User;
use App\Models\Reward;
use Session;
use Illuminate\Auth\Events\Registered;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Support\Facades\Hash;
use Cookie;

class SocialiteController extends Controller
{
    public function loginGoogle(){
        session(['login' => 'google']);
        return Socialite::driver('google')->redirect(); 
}
public function googleRedirect(Request $request)
{

    try{

    $get_user = Socialite::driver('google')->stateLess()->user();

    $user  =  User::where(['email' => $get_user->getEmail()])->first();

    // this conditon is check the user email verify by google auth
    if(Session::has('type')){
        $userVerify = User::find(Auth::Id());
        if(Auth::user()->email != $get_user->getEmail()){
            return redirect()->route('user.dashboard')->with('error', 'You verification email does not match to this account email address!');
        }
        $userVerify->email_verified = 'verified';
        $userVerify->update();
        return redirect()->route('user.dashboard')->with('message', 'Your Email Verified Successfully. Thanks!');
    }

    // check user data
    if(Session::has('login')){
        if (!$user){
            return redirect()->route('register')->with('Your Account Cannot Exist. Please First Register!');
        }
    }

    if (!$user)
    {

        $ref_id = Session::has('referral_id')? Session::get('referral_id'): 0;
        $password = Str::random(12);
      
        $user = User::create([
            'name' => $get_user->getName(),
            'username' => getUserName($get_user->getName()),
            'email' => $get_user->getEmail(),
            'referral_id' => $ref_id ?? '0',
            'auth_provider'     => 'google',
            'password' => Hash::make($password),
            'role' => 'user',
            'ip_address' => getUserIpAddr(),
            'email_verified' => 'verified'
        ]);
        
        
        event(new Registered($user));
        referrals($user->referral_id, $user->id);
        
        $user->assignRole('user');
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
    }
    $account = Session::has('account')? Session::get('account'): 0;
    checkAccount($account,$user);
    if (session('account') == $account) {
        session()->forget('account');
    }
    Auth::login($user);
    if(Auth::user()->hasRole('User')){
        return redirect()->route('user.dashboard');
    }
    elseif(Auth::user()->hasRole('Admin')){
        return redirect()->route('admin.dashboard');
    }
    else{
        Auth::guard('web')->logout();
        return redirect()->route('login')->with('error', 'You Are Not Allowed To Login Here');
    }
}
catch(Exception $e){
dd($e->getMessage());
}
}

public function verifyEmail(){
    $user = User::find(Auth::Id());
    Session::put('type', 'verification');
    return Socialite::driver('google')->redirect(); 
}

}
