<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kyc;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Image;
class KycController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_kyc']);
    }
  
    public function index(){
         $usersKyc = Kyc::where('status','pending')->get();
         return view('admin.kyc.pending',get_defined_vars());
    }

    public function kycApproved(){
        $usersKyc = Kyc::where('status','approved')->get();
        return view('admin.kyc.approved',get_defined_vars());
    }

    public function kycCancel(){
        $usersKyc = Kyc::where('status','cancel')->get();
        return view('admin.kyc.cancel',get_defined_vars());
    }

    public function approveKyc($id){
        $usersKyc = Kyc::find($id);
        if($usersKyc->status == 'approved'){
            return redirect()->back()->with('message','This Kyc detail already approved!');
        }
        $usersKyc->status = 'approved';
        $usersKyc->update();
        return redirect()->route('admin.kyc')->with('message','Kyc Approved Successfully!');
    }

    public function cancelKyc(Request $request){
        $usersKyc = Kyc::find($request->id);
        if($usersKyc->status == 'cancel'){
            return redirect()->back()->with('message','This Kyc detail already cancel!');
        }

        $usersKyc->status = 'cancel';
        $usersKyc->remarks = $request->admin_feedback;
        $usersKyc->update();
        return redirect()->route('admin.kyc')->with('message','Kyc Cancel Successfully!');

    }

    public function editKyc(Request $request){
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:255'],
        ]);
        $usersKyc = Kyc::find($request->id);
        $checkIdentity = Kyc::where('identity_number',$request->identity_number)->where('status','approved')->first();
        if(isset($checkIdentity)){
            return redirect()->back()->with('error','This Identity Number Already Exist!');
        }
        $usersKyc->full_name = $request->full_name;
        $usersKyc->identity_number = $request->identity_number;
        $usersKyc->update();
        return redirect()->route('admin.kyc')->with('message','Kyc Update Successfully!');
    }
}
