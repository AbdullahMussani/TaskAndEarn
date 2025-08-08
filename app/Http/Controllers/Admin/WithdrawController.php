<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Carbon\Carbon;
use App\Models\Investment;
use App\Models\CreditWallet;
use App\Models\Withdraw;
use App\Models\Account;
use App\Models\InvestPlan;
use App\Models\Task;
use App\Models\Plan;
use App\Models\PurchaseCard;
use App\Models\TaskView;
use App\Export\WithdrawExport;
use Yajra\DataTables\Facades\DataTables;
use Validator;
use Excel;
use Image;
use Illuminate\Support\Facades\Storage;
class WithdrawController extends Controller
{

    public function __construct()
    {
        $this->middleware(['permission:admin_browse_withdrawals']);
       

    }
    public function index(){
        $pendingWithdraw = Withdraw::where('status','pending')->orderBy('id','asc')->get();
        return view('admin.withdrawals.pending',get_defined_vars());
    }

    public function approvedWithdraw(){
        $withdrawals = Withdraw::where('status','approved')->orderBy('id','desc')->get();
        return view('admin.withdrawals.approved',get_defined_vars());
    }

    public function rejectedWithdraw(){
        $withdrawals = Withdraw::where('status','cancel')->orderBy('id','desc')->get();
        return view('admin.withdrawals.rejected',get_defined_vars());
    }

    public function verifiedWithdraw(){
        $withdrawals = Withdraw::where('status','proccess')->orderBy('id','asc')->get();
        return view('admin.withdrawals.verified',get_defined_vars());
    }

    public function WithdrawPaid(){
        $withdrawals = Withdraw::where('status','paid')->orderBy('id','desc')->get();
        return view('admin.withdrawals.paid',get_defined_vars());
    }

    public function verify($id){
        $withdraw = Withdraw::find($id);
        if($withdraw->status == 'proccess'){
            return redirect()->back()->with('error','This Withdraw Already Verified!');
          }
        $withdraw->status = 'proccess';
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();
        return redirect()->back()->with('message','Withdrawal has been Verified.');
    }

    public function approve($id){
        $withdraw = Withdraw::find($id);
        $user = User::find($withdraw->user_id);
        if($withdraw->status == 'approved'){
            return redirect()->back()->with('error','This Withdraw Already Approved');
          }
        $withdraw->status = 'approved';
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();
    
        return redirect()->back()->with('message','Withdrawal has been Approved.');
    }

    public function reject(Request $request){
        $withdraw = Withdraw::find($request->id);
        if($withdraw->status == 'cancel'){
          return redirect()->back()->with('error','This Withdraw Already Rejected');
        }
        $withdraw->status = 'cancel';
        $withdraw->admin_feedback = $request->message;
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();

        $user = User::find($withdraw->user_id);
        if($withdraw->withdraw_method == 'task-earning'){
            $user->balance += $withdraw->amount + $withdraw->charges;
        }
        elseif($withdraw->withdraw_method == 'profit-balance'){
            $user->profit += $withdraw->amount + $withdraw->charges;
        }
        elseif($withdraw->withdraw_method == 'level-income'){
            $user->level_income += $withdraw->amount + $withdraw->charges;
        }
       
        $user->update();
        return redirect()->back()->with('message','Withdrawal has been Rejected.');
    }

   

    public function paidWithdraw(Request $request){
        $withdraw = Withdraw::find($request->id);
        if($request->hasfile('attachment')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('attachment');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $filePath = 'uploads/withdrawals/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $withdraw->attachment = 'uploads/withdrawals/'.$name;
            $withdraw->update();
        }
        $withdraw->status = $request->status;
        $withdraw->action_by = Auth::user()->username;;
        $withdraw->action_date = Carbon::now();
        $withdraw->update();
        return redirect()->back()->with('message','Withdrawal has been Paid.');


    }

    public function getUserAccounts(Request $request){
        $username = $request->input('username');
        $user = User::where('username', 'like', '%' . $username . '%')->first();

        if (!isset($user)) {
            return response()->json(['error' => 'Username not found']);
        }

        $accounts = Account::where('user_id',$user->id)->get();
        if ($accounts->isEmpty()) {
            return response()->json(['error' => 'Please First Add User Payment Method']);
        }
      

        return response()->json($accounts);
    }

    public function getUserAccount($id){
        $paymentMethod = Account::find($id);
        return response()->json([
        'account_type' => $paymentMethod->account_type ?? '',
          'bank_name' => $paymentMethod->bank_name ?? '',
          'account_title' => $paymentMethod->account_title,
          'account_number' => $paymentMethod->account_number,
        ]);
    }

    public function searchAccountDetail(Request $request){
        $request->validate([
            'username' => 'required|string|min:3',
        ]);
        $user = User::where('username', $request->username)->first();
        if(isset($user)){
        $accounts = Account::where('user_id',$user->id)->get();
        return response()->json([
            'accounts' => $accounts,
        ]);
    }
    else{
        return response()->json([
            'error' => '',
        ]);
    }
    }

    public function addWithdraw(Request $request){

        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'withdraw_method' => ['required', 'string', 'max:255'],
            'account_type' => ['required', 'string', 'max:255'],
        ]);
        $user = User::where('username',$request->username)->first();
        if(!isset($user)){
            return redirect()->back()->with('error','Username not found!');
        }

        $totalWithdraw = Withdraw::where('user_id',$user->id)->where('withdraw_method','!=','eid-reward')->whereIn('status',['pending','proccess','approved','paid'])->sum(\DB::raw('amount + charges'));
        $totalAmt = $totalWithdraw + $request->amount;
        if($request->withdraw_method == 'task-earning'){
            if($request->amount > $user->balance ){
                return redirect()->back()->with('error','Your Available Balance is not enough for this transaction.');
            }
            $user->balance -= $request->amount;
        }
        else{
            if($request->withdraw_method == 'profit-balance'){
                if($request->amount > $user->profit ){
                    return redirect()->back()->with('error','Your Available Profit Balance is not enough for this transaction.');
                }

              
                $user->profit -= $request->amount;
            }

            if($request->withdraw_method == 'level-income'){
                if($request->amount > $user->level_income ){
                    return redirect()->back()->with('error','Your Available Level Income Balance is not enough for this transaction.');
                }
                $user->level_income -= $request->amount;
            }
        }

        $checkAccount = Account::find($request->account_type);
        if(!isset($checkAccount)){
            return redirect()->back()->with('error','Your account is invalid!');
        }
        $charges  = $request->amount * (5/100);
        $remaining = $request->amount - $charges;
        $withdrawal = new Withdraw();
        $withdrawal->user_id = $user->id;
        $withdrawal->username = $user->username;
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = $remaining;
        $withdrawal->charges = $charges;
        $withdrawal->currency = 'USD';
        $withdrawal->account_id = $checkAccount->id;
        $withdrawal->account_type = $checkAccount->account_type;
        $withdrawal->account_number = $checkAccount->account_number;
        $withdrawal->trx = getTrx();
        $withdrawal->save();
        $user->update();
        return redirect()->back()->with('message','Withdraw Added Successfully!');

    }

    public function walletTransfer(Request $request){
        $request->validate([
            'amount' => 'required|numeric|min:1|max:10000',
            'username' => ['required', 'string', 'max:255'],
            'withdraw_method' => ['required', 'string', 'max:255'],
        ]);
        $user = User::where('username',$request->username)->first();
        if(!isset($user)){
            return redirect()->back()->with('error','This Username Not Found!');
        }

        $totalWithdraw = Withdraw::where('user_id',$user->id)->where('withdraw_method','!=','eid-reward')->whereIn('status',['pending','proccess','approved','paid'])->sum(\DB::raw('amount + charges'));
        $totalAmt = $totalWithdraw + $request->amount;
        $userPlan = Plan::find($user->plan);
        $userInvestPlan = InvestPlan::find($user->invest_plan);

        if($request->withdraw_method == 'task-earning'){

            if($request->amount > $user->balance ){
                return redirect()->back()->with('error','Your Available Balance is not enough for this transaction.');
            }

            $tasks = TaskView::where('user_id',$user->id)->whereDate('created_at', Carbon::today())->count();
             
            $cardsAmt = PurchaseCard::where('user_id',$user->id)->sum('amount');
            $threeX = $cardsAmt * 3; 
           
            $countReferrals = User::where('referral_id',$user->id)->where('status','active')->count();
           
            $user->balance -= $request->amount;
        }
        // For Investment Transfer
        else{
            $invest = Investment::where('user_id',$user->id)->where('status','approved')->sum('amount');
            $invest3x = $invest * 3;

         
            // check user investment profit
            if($request->withdraw_method == 'profit-balance'){
                if($request->amount > $user->profit ){
                    return redirect()->back()->with('error','Your Available Profit Balance is not enough for this transaction.');
                }
                $user->profit -= $request->amount;
            }
            // check user investment Level Bonus
            if($request->withdraw_method == 'level-income'){
                if($request->amount > $user->level_income ){
                    return redirect()->back()->with('error','Your Available Level Income Balance is not enough for this transaction.');
                }
                $user->level_income -= $request->amount;
            }
        }

        $fee = $request->amount * (3/100);
        $amount = $request->amount - $fee;
        $withdrawal = new Withdraw();
        $withdrawal->user_id = $user->id;
        $withdrawal->withdraw_method = $request->withdraw_method;
        $withdrawal->amount = $amount;
        $withdrawal->charges = $fee;
        $withdrawal->currency = 'USD';
        $withdrawal->detail = 'wallet';
        $withdrawal->trx = getTrx();
        $withdrawal->status = 'paid';
        $withdrawal->save();
       
        $creditWallet = new CreditWallet();
        $creditWallet->user_id = $user->id;
        $creditWallet->withdraw_id = $withdrawal->id;
        $creditWallet->amount = $withdrawal->amount;
        $creditWallet->fee = 0;
        $creditWallet->source = $request->withdraw_method;
        $creditWallet->status = 'approved';
        $creditWallet->save();

        $user->wallet_balance += $withdrawal->amount;
        $user->update();
        return redirect()->back()->with('message','P2P Wallet Transfer Successfully!');
    }


    public function ajaxApprovedWithdrawals(Request $request){
            $query = Withdraw::where('status','approved')->with(['user', 'accounts']);
            return DataTables::of($query)
                ->addIndexColumn()
                ->editColumn('amount', fn($row) => number_format($row->amount, 4))
                ->editColumn('charges', fn($row) => number_format($row->charges, 4))
                ->editColumn('currency', fn($row) => $row->currency ?? 'N/A')
                ->addColumn('username', fn($row) => $row->user->username ?? '')
                ->addColumn('bank_name', fn($row) => str_replace('_', ' ', $row->accounts->bank_name ?? 'n/a'))
                ->addColumn('account_title', fn($row) => $row->accounts->account_title ?? 'n/a')
                ->addColumn('action', function ($row) {
                    $totalAmount = number_format($row->amount + $row->charges, 2);
                    return '<a class="btn btn-outline-success btn-sm paidBtn"
                                data-id="' . $row->id . '"
                                data-username="' . ($row->user->username ?? '') . '"
                                data-amount="' . $totalAmount . '"
                                data-action="' . route('admin.paid.withdraw') . '">
                                <i class="fas fa-ban"></i> Add Paid
                            </a>';
                })
                ->editColumn('created_at', function ($row) {
                    return $row->created_at->format('d-M-Y h:i A');
                })
                ->editColumn('status', fn($row) => '<span class="badge bg-success">' . $row->status . '</span>')
                ->rawColumns(['action', 'status'])
                ->make(true);
            
    }


    public function processWithdrawCsv(Request $request){
        
        $request->validate([
            'csv_file' => 'required|mimes:csv,txt|max:2048',
            'status' => 'required|in:approved,rejected,proccess,pending'
        ]);
    
        $statusToUpdate = $request->status;
        $file = fopen($request->file('csv_file'), 'r');
        $header = fgetcsv($file); // skip header
    
        $updated = 0;
    
        while (($row = fgetcsv($file)) !== false) {
            $id = trim($row[0]);
            $trx = trim($row[0]);
    
            // You can limit to only update certain existing statuses if needed
            if(isset($id)){
                $withdrawal = Withdraw::where('id', $id)->first();
            }
            else{
                $withdrawal = Withdraw::where('trx', $trx)->first();
            }
       
    
            if ($withdrawal) {
                $withdrawal->status = $statusToUpdate;
                $withdrawal->save();
                $updated++;
            }
        }
    
        fclose($file);
    
    }
}
