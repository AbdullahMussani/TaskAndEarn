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
    
        return Socialite::driver('google')->redirect(); 
}
public function googleRedirect(Request $request)
{
    
    try{

   
    $get_user = Socialite::driver('google')->stateLess()->user();
    $email = $get_user->getEmail();
    $allowedDomains = ['gmail.com', 'yahoo.com'];
    $domain = substr(strrchr($email, "@"), 1);  // Get the domain part of the email

    if (!in_array($domain, $allowedDomains)) {
        return redirect()->route('register')->with('error', 'Only emails from gmail.com and yahoo.com are allowed.');
    }
    $user  =  User::where(['email' => $get_user->getEmail()])->first();
    if(Session::has('type')){
        $userVerify = User::find(Auth::Id());
        if(Auth::user()->email != $get_user->getEmail()){
            return redirect()->route('user.dashboard')->with('error', 'You verification email does not match to this account email address!');
        }
        $userVerify->email_verified = 'verified';
        $userVerify->update();
        $request->session()->put('user_fresh_login', true);
        return redirect()->route('user.dashboard')->with('message', 'Your Email Verified Successfully. Thanks!');
    }

    if (!$user)
    {
        $ref_id = Session::has('referral_id') ? Session::get('referral_id') : 0;
        if (!$ref_id || $ref_id == 0) {
            return redirect()->route('register')->with('error', 'Please enter Referral ID and register again with Google.');
        }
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
        
        $user->tp_points +=100;
        $user->spin_chances += 1;
        $user->update();
        $rewards = new Reward();
        $rewards->user_id = $user->id;
        $rewards->trx = getTrx();
        $rewards->amount = 0;
        $rewards->detail = '100TP bonus on signup';
        $rewards->remarks = 'signup_promo';
        $rewards->save();

        $parent = User::find($ref_id);
        if(isset($parent)){
            $parent->tp_points += 50;
            $parent->update();
            $rewards = new Reward();
            $rewards->user_id = $parent->id;
            $rewards->trx = getTrx();
            $rewards->amount = 0;
            $rewards->detail = '50TP bonus on referral ('.$user->username.')';
            $rewards->remarks = 'signup_referral_promo';
            $rewards->save();
        }
        event(new Registered($user));
        referrals($user->referral_id, $user->id);
        
        $user->assignRole('user');
       
    }

    Auth::login($user);

    if(Auth::user()->hasRole('User')){
        $request->session()->put('user_fresh_login', true);
        return redirect()->route('user.dashboard');
    }
    elseif(Auth::user()->hasRole('Admin')){
        return redirect()->route('admin.dashboard');
    }
    elseif(Auth::user()->hasRole('Merchant')){
        return redirect()->route('user.merchant.dashboard');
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
