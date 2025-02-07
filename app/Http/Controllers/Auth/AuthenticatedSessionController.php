<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Providers\RouteServiceProvider;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
       
        return view('auth.login');

    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        // $request->validate([
        //     'g-recaptcha-response' => 'required',
        // ]);
        $request->authenticate();

        $request->session()->regenerate();
     
       if(Auth::user()->hasRole('User')){
        if(Auth::user()->status == 'blocked'){
            Auth::guard('web')->logout();
            return redirect()->route('login')->with('error', 'You are blocked by the admin.');
           }
        return redirect()->route('user.dashboard');
       }
       elseif(Auth::user()->hasRole('Admin')){
        return redirect()->route('admin.dashboard');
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
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
