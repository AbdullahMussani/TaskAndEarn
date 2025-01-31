<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Session;
use App\Models\User;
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
        $users = User::all();

        // Return users data as JSON
       

        return response()->json([
            'status' => true,
            'message' => 'users data!',
            'dataType' => 'json',
            'data' => [
                [
                    'id' => 1,
                    'username' => 'ch-ammar3222',
                    'email' => 'ammar2111@gmail.com',
                    'withdraw' => '7',
                    'country' => 'pk'
                ],
                [
                    'id' => 2,
                    'username' => 'kashifkhan2311',
                    'email' => 'kashif23111@gmail.com',
                    'withdraw' => '5',
                    'country' => 'pk'
                ],
                [
                    'id' => 3,
                    'username' => 'bobsmith2357',
                    'email' => 'bob21@gmail.com',
                    'withdraw' => '5.3',
                    'country' => 'us'
                ],
                [
                    'id' => 4,
                    'username' => 'arshadmalik2008',
                    'email' => 'arshad332@gmail.com',
                    'withdraw' => '11',
                    'country' => 'pk'
                ],
                [
                    'id' => 5,
                    'username' => 'kamran9909',
                    'email' => 'kamran@gmail.com',
                    'withdraw' => '8',
                    'country' => 'pk'
                ],
                [
                    'id' => 6,
                    'username' => 'mikebrown0293',
                    'email' => 'mike231@gmail.com',
                    'withdraw' => '6',
                    'country' => 'gb'
                ],
                [
                    'id' => 7,
                    'username' => 'emilydavis3411',
                    'email' => 'devis2312@gmail.com',
                    'withdraw' => '8',
                    'country' => 'gb'
                ],
                [
                    'id' => 8,
                    'username' => 'davidlee7644',
                    'email' => 'david@gmail.com',
                    'withdraw' => '5.4',
                    'country' => 'us'
                ],
                [
                    'id' => 9,
                    'username' => 'sarahkhan4244',
                    'email' => 'sarah@gmail.com',
                    'withdraw' => '9',
                    'country' => 'pk'
                ],
                [
                    'id' => 10,
                    'username' => 'aliraza1129',
                    'email' => 'ali@gmail.com',
                    'withdraw' => '5.5',
                    'country' => 'pk'
                ],
                [
                    'id' => 11,
                    'username' => 'jennifermartin',
                    'email' => 'jennifer@gmail.com',
                    'withdraw' => '14.3',
                    'country' => 'au'
                ],
                [
                    'id' => 12,
                    'username' => 'm-ibrahim494',
                    'email' => 'ibrahim@gmail.com',
                    'withdraw' => '5',
                    'country' => 'pk'
                ],
                 [
                    'id' => 13,
                    'username' => 'baing-chan8876',
                    'email' => 'being@gmail.com',
                    'withdraw' => '5.95',
                    'country' => 'pk'
                ]
                ]
            ], 200);

    }

   
   
}
