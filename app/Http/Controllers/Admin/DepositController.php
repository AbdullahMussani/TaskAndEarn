<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Models\Task;
use App\Models\Withdraw;
use App\Models\Deposit;
use App\Models\TaskView;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Plan;
use App\Models\Account;
use Carbon\Carbon;
use App\Models\CreditWallet;

use Image;
use Illuminate\Support\Facades\Storage;
class DepositController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_deposits']);
    }
    public function pendingDeposits(){
        $deposits = Deposit::where('status','pending')->orderBy('id','asc')->get();
        return view('admin.deposits.pending', get_defined_vars());
    }

    public function approvedDeposits(){
        $deposits = Deposit::where('status','approved')->orderBy('id','DESC')->get();
        return view('admin.deposits.approved', get_defined_vars());
    }

    public function rejectedDeposits(){
        $deposits = Deposit::where('status','cancel')->orderBy('id','DESC')->get();
        return view('admin.deposits.rejected', get_defined_vars());
    }

    public function depositApprove($id){
        $deposit = Deposit::find($id);
        if($deposit->status == 'approved'){
            return redirect()->back()->with('error','This Deposit Already Approved');
        }
        $user = User::find($deposit->user_id);
        $deposit->status = 'approved';
        $deposit->update();
        if($deposit->detail == 'eid_reward'){
            $creditWallet = new CreditWallet();
            $creditWallet->user_id = $user->id;
            $creditWallet->amount = 5;
            $creditWallet->fee = 0;
            $creditWallet->source = 'eid_reward';
            $creditWallet->status = 'approved';
            $creditWallet->save();
    
            $user->wallet_balance += 5;
            $user->update();
        }
        else{
        $user->total_deposits += $deposit->amount;
        $user->update();
        }

    //     sendMail([

    //         'view' => 'mail.deposit-approve',
    //         'to' => $user->email,
    //         'name' => $user->name,
    //         'subject' => 'Deposit Approved at '.env('APP_NAME'),
    //         'data' => [
    //             'id'=> $user->id,
    //             'name'=> $user->name,
    //             'email'=> $user->email,
    //             'amount'=> number_format($deposit->amount,2),
    //             'date' =>  Carbon::now()->format('l, F j, Y'),
    //         ]
    // ]);
        return redirect()->back()->with('message','This Deposit Approved Successfully!');
    }

    public function depositReject(Request $request){
        
        $deposit = Deposit::find($request->id);
        if($deposit->status == 'cancel'){
            return redirect()->back()->with('error','This Deposit Already Rejected');
        }
        $deposit->status = 'cancel';
        $deposit->admin_feedback = $request->admin_feedback;
        $deposit->update();
        return redirect()->back()->with('message','This Deposit Rejected Successfully!');
    }

    public function depositUpdate(Request $request, $id){
        $deposit = Deposit::find($id);
        $deposit->amount = $request->amount;
        $deposit->trans_id = $request->trans_id;
        $deposit->update();
        return redirect()->back()->with('message','This Deposit Updated Successfully!');

    }

    public function ajaxApprovedDeposits(Request $request){
        $deposits = Deposit::where('status','approved')->with('user')->latest();

        return DataTables::of($deposits)
            ->addIndexColumn()
            ->addColumn('username', fn($row) => $row->user->username ?? 'N/A')
            ->editColumn('amount', fn($row) => number_format($row->amount, 2))

            ->addColumn('status_badge', function ($row) {
                return match ($row->status) {
                    'pending' => '<span class="badge bg-primary">Pending</span>',
                    'cancel'  => '<span class="badge bg-danger">Cancel</span>',
                    'approved'=> '<span class="badge bg-success">Approved</span>',
                    default   => '<span class="badge bg-warning">'.e($row->status).'</span>',
                };
            })
            ->addColumn('attachment_btn', function ($row) {
                if ($row->attachment) {
                    $url = "https://taskandearn.sfo3.digitaloceanspaces.com/{$row->attachment}";
                    return '<button class="btn btn-sm btn-primary view-image" data-bs-toggle="modal" data-bs-target="#imageModal" data-image="'.$url.'" style="cursor:pointer;font-size:20px;"><i class="fa fa-eye"></i></button>';
                }
                return 'N/A';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d-M-Y h:i A');
            })
            ->rawColumns(['status_badge', 'attachment_btn'])
            ->make(true);
    }
}
