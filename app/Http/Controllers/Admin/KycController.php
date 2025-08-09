<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kyc;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use App\Models\Reward;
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
        $user = User::find($usersKyc->user_id);
     

        if ($user->referral_id != 0) {
            $referrer = User::find($user->referral_id);
            if(isset($referrer)){
                $referrer->kyc_count +=1;
                $referrer->update();
            }
           
            if ($referrer->kyc_count >= 10) {
                $rewards = new Reward();
                $rewards->user_id = $referrer->id;
                $rewards->trx = getTrx();
                $rewards->amount = 1;
                $rewards->detail = '1$ reward on 10 referrals';
                $rewards->remarks = 'referral_reward';
                $rewards->save();
                
                $referrer->total_earning += 1;
                $referrer->referral_income += 1;
                $referrer->total_task_earning +=1;
                $referrer->balance += 1;
                $referrer->kyc_count = 0;
                $referrer->update();
            }
        }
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
        $checkIdentity = Kyc::where('user_id','!=',$usersKyc->user_id)->where('identity_number',$request->identity_number)->where('status','approved')->first();
        if(isset($checkIdentity)){
            return redirect()->back()->with('error','This Identity Number Already Exist!');
        }
        $usersKyc->full_name = $request->full_name;
        $usersKyc->identity_number = $request->identity_number;
        $usersKyc->update();
        return redirect()->back()->with('message','Kyc Update Successfully!');
    }

    public function approvedKycData(request $request){
        $query = Kyc::with('user')->where('status','approved')->select('kycs.*');

        return DataTables::of($query)
            ->addIndexColumn()
            ->addColumn('username', function ($data) {
                return $data->user->username ?? '';
            })
            ->addColumn('front_side', function ($data) {
                if ($data->front_side) {
                    return '<button class="btn btn-sm btn-primary view-image1" data-bs-toggle="modal" data-bs-target="#imageModal1" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/'.$data->front_side.'"><i class="fa fa-eye"></i></button>';
                }
                return 'N/A';
            })
            ->addColumn('back_side', function ($data) {
                if ($data->back_side) {
                    return '<button class="btn btn-sm btn-primary view-image2" data-bs-toggle="modal" data-bs-target="#imageModal2" data-image="https://taskandearn.sfo3.digitaloceanspaces.com/'.$data->back_side.'"><i class="fa fa-eye"></i></button>';
                }
                return 'N/A';
            })
            ->addColumn('status', function ($data) {
                if ($data->status == 'pending') {
                    return '<span class="badge bg-primary">Pending</span>';
                } elseif ($data->status == 'cancel') {
                    return '<span class="badge bg-danger">Cancel</span>';
                } elseif ($data->status == 'approved') {
                    return '<span class="badge bg-success">Approved</span>';
                }
                return '<span class="badge bg-warning">'.$data->status.'</span>';
            })
            ->addColumn('action', function ($data) {
                if ($data->full_name == null) {
                    return '<a class="btn btn-outline-primary btn-sm editBtn" 
                                data-id="'.$data->id.'" 
                                data-fullname="'.$data->full_name.'" 
                                data-idnumber="'.$data->identity_number.'" 
                                data-user="'.$data->user->username.'" 
                                data-route="'.route('admin.edit.kyc',$data->id).'">
                                <i class="fas fa-pencil"></i> Edit
                            </a>';
                }
                return 'N/A';
            })
            ->editColumn('created_at', function ($row) {
                return $row->created_at->format('d-M-Y h:i A');
            })
            ->rawColumns(['front_side', 'back_side', 'status', 'action','created_at'])
            ->make(true);
    
    }
}
