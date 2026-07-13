<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Reward;
use Session;
use Laravel\Socialite\Facades\Socialite;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request)
    {
        
        return view('auth.register',get_defined_vars());
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
       
        if(isset($request->referral_id)) {
            $chckReferral = User::where('username',$request->referral_id)->first();
            if(!isset($chckReferral)){
                return redirect()->back()->with('error','Referral Id is Invalid!');
            }

            $parentID = $chckReferral->id;  
        }
        else{
            return redirect()->back()->with('error','Please Enter Referral ID!');
        }

        if($request->submit_button == 'google')
        {
            $request->validate([
                'referral_id' => ['required', 'string', 'max:255'],
                'g-recaptcha-response' => 'required',
            ]);
            if(isset($parentID))
            {
                Session::put('referral_id', $parentID);
            }
       
            return Socialite::driver('google')->redirect();
        }


        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:255'],
            'country_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $user = User::create([
            'name' => $request->name,
            'username' => getUserName($request->name),
            'email' => $request->email,
            'country' => $request->country_name,
            'phone_number' => $request->phone,
            'referral_id' => $parentID ?? '0',
            
            'password' => Hash::make($request->password),
            'role' => 'user',
            'ip_address' => getUserIpAddr(),
            'email_verified' => 'pending',
            'balance' => 0,
            'total_earning'=>0,
         
        ]);


        event(new Registered($user));
        referrals($user->referral_id, $user->id);
        $user->assignRole('User');
       
        $user->update();
        Auth::login($user);
        $request->session()->put('user_fresh_login', true);

        if(Auth::user()->hasRole('User')){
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
}
