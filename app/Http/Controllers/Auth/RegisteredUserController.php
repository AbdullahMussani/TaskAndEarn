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
use Session;
use Laravel\Socialite\Facades\Socialite;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(Request $request)
    {
        
        if(!session()->has('parentid')) {
            return redirect()->route('register')->with('error', 'Please complete Step 1 first.');
        }
        $parentid = Session::has('parentid')? Session::get('parentid'): 0;
       
        $parent = User::find($parentid);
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

        if($request->submit_button == 'google')
        {
            $request->validate([
                // 'g-recaptcha-response' => 'required',
            ]);
            if(isset($parentID))
            {
                Session::put('referral_id', $parentID);
            }
       
            return Socialite::driver('google')->redirect();
        }


        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'g-recaptcha-response' => 'required',
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'referral_id' => $parentID ?? '0',
            'username' => getUserName($request->name),
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        event(new Registered($user));
        referrals($user->referral_id, $user->id);
        $user->assignRole('User');
        $user->check_balance = 4;
        $user->update();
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
}
