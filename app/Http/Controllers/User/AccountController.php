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
        $this->middleware(['auth']);
    }
    public function account()
    {
        $banks = Bank::all();
        $accounts = Account::where('user_id', Auth::id())
            ->where('status', 'active')
            ->get();
        $user = Auth::user();
        return view('user.profile.account', compact('banks', 'accounts', 'user'));
    }
public function accountStore(Request $request)
{
    try {
        // Log incoming request for debugging
        \Log::info('Account Store Attempt', $request->all());

        // Validate account type first
        $request->validate([
            'account_type' => 'required|string'
        ]);

        $type = $request->account_type;
        $title = null;
        $number = null;
        $bankName = null;

        // Conditional validation based on account type
        if ($type == 'bank') {
            $request->validate([
                'bank_name' => 'required|string',
                'bank_title' => 'required|string|max:255',
                'bank_number' => 'required|string|max:255',
            ]);

            $bankName = $request->bank_name;
            $title = $request->bank_title;
            $number = $request->bank_number;
            
        } elseif (in_array($type, ['jazzcash', 'easypaisa'])) {
            $request->validate([
                'jazz_title' => 'required|string|max:255',
                'jazz_number' => 'required|string|max:255',
            ]);

            $title = $request->jazz_title;
            $number = $request->jazz_number;
            
        } elseif ($type == 'paypal') {
            $request->validate([
                'paypal_account' => 'required|string|max:255'
            ]);

            $title = "Paypal";
            $number = $request->paypal_account;
            
        } elseif ($type == 'usdt') {
            $request->validate([
                'usdt_account' => 'required|string|max:255'
            ]);

            $title = "USDT";
            $number = $request->usdt_account;
        } else {
            return back()->with('error', 'Invalid account type selected.');
        }

        // Check for duplicate accounts
        $checkDuplicate = Account::where('user_id', Auth::id())
            ->where('account_type', $type)
            ->where('account_title', $title)
            ->where('account_number', $number)
            ->where('status', 'active')
            ->first();

        if ($checkDuplicate) {
            return back()->with('error', 'This account already exists. Duplicate accounts cannot be added.');
        }

        // Create the account
        Account::create([
            'user_id' => Auth::id(),
            'account_type' => $type,
            'bank_name' => $bankName,
            'account_title' => $title,
            'account_number' => $number,
            'status' => 'active'
        ]);

        \Log::info('Account created successfully');

        return back()->with('message', 'Account added successfully!');
        
    } catch (\Illuminate\Validation\ValidationException $e) {
        // Validation errors
        \Log::error('Validation failed:', $e->errors());
        return back()->withErrors($e->errors())->withInput();
        
    } catch (\Exception $e) {
        // Any other errors
        \Log::error('Account creation failed: ' . $e->getMessage());
        \Log::error('Stack trace: ' . $e->getTraceAsString());
        
        return back()->with('error', 'Failed to add account: ' . $e->getMessage());
    }
}
    // ===========================================
    // EDIT ACCOUNT
    // ===========================================
    public function accountEdit($id)
    {
        $decrypted = Crypt::decryptString($id);
        $dcdata    = explode('|', $decrypted);
        $id = $dcdata[0];
        $userId = $dcdata[1];
        $account = Account::find($id);
        $banks = Bank::all();
        return view('user.edit-account', get_defined_vars());
    }
    // ===========================================
    // UPDATE ACCOUNT
    // ===========================================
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