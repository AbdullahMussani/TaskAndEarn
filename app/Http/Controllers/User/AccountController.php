<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kyc;
use App\Models\User;
use Illuminate\Support\Facades\Crypt;
use App\Models\Account;
use App\Models\Bank;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Image;
use DB;
use Session;
class AccountController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:browse_user']);
    }
    public function account(){
        $banks = Bank::all();
        $accounts = Account::where('user_id',Auth::Id())->where('status','active')->get();
        return view('user.profile.account',get_defined_vars());
    }

    public function accountStore(Request $request){
    
        $request->validate([
            'account_type' => ['required', 'string', 'max:555'],
        ]);
        if($request->account_type == 'paypal'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'usdt'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'bank'){
            $request->validate([
                'bank_name' => ['required', 'string', 'max:555'], 
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else{
            $request->validate([
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }
       

        $user = User::find(Auth::Id());
        $chckAccount = Account::where('account_number',$request->account_number)->where('status','active')->first();
        // if(isset($chckAccount)){
        // Session::flash('message', 'Your '.$request->account_number.' Account Already Exist!'); 
        // return redirect()->back()->with('error','Your '.$request->account_number.' Account Already Exist!');
        // }

        $chckAccountType = Account::where('user_id',Auth::Id())->where('account_type',$request->account_type)->where('status','active')->first();
        // if(isset($chckAccount)){
        // Session::flash('message', 'Your '.$request->account_type.' Account Already Exist!'); 
        // return redirect()->back()->with('error','Your '.$request->account_type.' Account Already Exist!');
        // }
        $account = new Account();
        $account->user_id = $user->id;
        $account->bank_name = $request->bank_name;
        $account->account_type = $request->account_type;
        $account->account_title = $request->account_title;
        $account->account_number = $request->account_number;
        $account->save();

        Session::flash('message', 'Your '.$request->account_type.' Account Updated Successfully!'); 
        return redirect()->route('user.account')->with('message','Your '.$request->account_type.' Account Updated Successfully!');

    }

     // edit account detail
     public function accountEdit($id){
        $decrypted = Crypt::decryptString($id);
        $dcdata  = explode('|', $decrypted);

        $id = $dcdata[0];
        $userId = $dcdata[1];
        $account = Account::find($id);
        $banks = Bank::all();
        return view('user.edit-account',get_defined_vars());
   
    }

    public function accountUpdate(Request $request){
        
        $request->validate([
            'account_type' => ['required', 'string', 'max:555'],
            'otp_code' => ['required', 'string', 'max:555'],
        ]);
        if($request->account_type == 'paypal'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'usdt'){
            $request->validate([
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else if($request->account_type == 'bank'){
            $request->validate([
                'bank_name' => ['required', 'string', 'max:555'], 
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }

        else{
            $request->validate([
                'account_title' => ['required', 'string', 'max:555'],          
                'account_number' => ['required', 'string', 'max:255'],
            ]);
        }
       

        $user = User::find(Auth::Id());
        $chckAccount = Account::where('user_id','!=',Auth::Id())->where('account_number',$request->account_number)->first();
        // if(isset($chckAccount)){
        // Session::flash('message', 'Your '.$request->account_type.' Account Already Exist!'); 
        // return redirect()->back()->with('error','Your '.$request->account_type.' Account Already Exist!');
        // }
        $account = new Account();
        $account->user_id = $user->id;
        $account->bank_name = $request->bank_name;
        $account->account_type = $request->account_type;
        $account->account_title = $request->account_title;
        $account->account_number = $request->account_number;
        $account->save();
        $oldAccount = Account::find($request->old_account);
        $oldAccount->status ='old';
        $oldAccount->update();

        Session::flash('message', 'Your '.$request->account_type.' Account Updated Successfully!'); 
        return redirect()->route('user.account')->with('message','Your '.$request->account_type.' Account Updated Successfully!');

    }

}
