<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */

    public function showFirstStepLoginForm(Request $request){
        return view('auth.signup-step-one',get_defined_vars());
    }


    public function create(): View
    {
    
        return view('auth.login');
    }

    public function checkAccount(Request $request){
        $request->validate([
            'account' => ['required', 'string', 'max:255'],
            'referral_id' => ['required', 'string', 'max:255'],
        ]);

        $number = ltrim($request->account, '0');
        $number = str_replace(' ', '', $number);
       
        if(isset($request->referral_id)) {
            $chckReferral = User::where('username',$request->referral_id)->first();
            if(!isset($chckReferral)){
                return redirect()->back()->with('error','Referral Id is Invalid!');
            }

            $parentID = $chckReferral->id;  
        }
        session(['parentid' => $parentID]);
        session(['account' => $number]);
        return redirect()->route('signup.steptwo');

    }    

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
    
        $request->validate([
        //    'g-recaptcha-response' => 'required', 
        ]);

           
        $request->authenticate();

        $request->session()->regenerate();

       if(Auth::user()->hasRole('User')){
        if(Auth::user()->status == 'blocked'){
            Auth::guard('web')->logout();
            return redirect()->route('login')->with('error', 'You are blocked by the admin.');
           }
        $request->session()->put('user_fresh_login', true);
        return redirect()->route('user.dashboard');
       }
       elseif(Auth::user()->hasRole('Admin')){
   
        return redirect()->route('admin.dashboard');
       }
       elseif(Auth::user()->hasRole('Verification Team')){
   
        return redirect()->route('admin.dashboard');
       }
       elseif(Auth::user()->hasRole('Customers Support')){
   
        return redirect()->route('admin.dashboard');
       }
       
       elseif(Auth::user()->hasRole('Merchant')){
        return redirect()->route('user.merchant.dashboard');
    }

       elseif(Auth::user()->status == 'blocked'){
        Auth::guard('web')->logout();
        return redirect()->route('login')->with('error', 'You are blocked by the admin.');
       }
       else{
        Auth::guard('web')->logout();
        return redirect()->route('login')->with('error', 'You Are Not Allowed To Login Here');
       }
      
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        // Clear wallet address before logout
        if (Auth::check()) {
            $user = Auth::user();
            $user->wallet_address = null;
            $user->save();
        }
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
