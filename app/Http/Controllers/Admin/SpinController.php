<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Facades\Image;
use App\Models\User;
use App\Models\Deposit;
use Carbon\Carbon;
use App\Models\Investment;
use App\Models\SpinPurchase;
class SpinController extends Controller
{
    
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_spins']);
       
    }
    public function pendingSpins(){
        $spins = SpinPurchase::where('status','pending')->get();
        return view('admin.spins.pending',get_defined_vars());
    }

    public function approvedSpins(){
        $spins = SpinPurchase::where('status','approved')->get();
        return view('admin.spins.approved',get_defined_vars());
    }

    public function rejectedSpin(){
        $spins = SpinPurchase::where('status','rejected')->get();
        return view('admin.spins.rejected',get_defined_vars());
    }

    public function spinDepositApprove($id){
        $spin = SpinPurchase::find($id);

        if($spin->status == 'approved'){
            return redirect()->back()->with('error','This Spin Deposit Already Approved');
        }
        $user = User::find($spin->user_id);
        $spin->status = 'approved';
        $spin->update();

        $user->spin_chances +=$spin->spin_count;
        $user->update();
        return redirect()->back()->with('message','This Spin Deposit Approved Successfully!');

    }

    public function spinDepositReject(Request $request){
       
        $deposit = SpinPurchase::find($request->id);
        if($deposit->status == 'rejected'){
            return redirect()->back()->with('error','This Spin Deposit Already Rejected');
        }
        $deposit->status = 'rejected';
        $deposit->remarks = $request->remarks;
        $deposit->update();
        return redirect()->back()->with('message','This Spin Deposit Rejected Successfully!');
    }

    public function spinDepositUpdate(Request $request,$id){
        
        $deposit = SpinPurchase::find($id);
        $deposit->spin_count = $request->spin_count;
        $deposit->amount = $request->amount;
        $deposit->transaction_id = $request->trans_id;
        $deposit->update();
        return redirect()->back()->with('message','This Spin Deposit Updated Successfully!');
    }
}
