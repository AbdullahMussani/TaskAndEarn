<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
use App\Models\Withdraw;
use Carbon\Carbon;
use App\Models\Plan;
class FrontController extends Controller
{
    public function index(){
        $plans = Plan::get();
        return view("front.index",get_defined_vars());
    }

    public function privacy(){
        return view('front.privacy');
    }

    public function tos(){
        return view('front.tos');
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

   
}
