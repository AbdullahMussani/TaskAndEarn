<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Merchant;
use Illuminate\Support\Facades\Auth;
use App\Models\MerchantPlan;
use Image;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentLetterMail;
use Barryvdh\DomPDF\Facade\Pdf;
use DB;
use Illuminate\Support\Facades\Storage;
class MerchantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:admin_browse_merchant']);
    }
    public function merchantAccount(){
        $merchants = Merchant::where('status','pending')->get();
       return view('admin.merchant.index',get_defined_vars());
    }

    public function approvedMerchant(){
        $merchants = Merchant::where('status','approved')->get();
        return view('admin.merchant.approved',get_defined_vars());
    }

    public function rejectedMerchant(){
        $merchants = Merchant::where('status','rejected')->get();
        return view('admin.merchant.rejected',get_defined_vars());
    }

    public function merchantApprove($id){
        $merchant = Merchant::find($id);
        $user = User::find($merchant->user_id);
        if($merchant->status == 'approved'){
            return redirect()->back()->with('error','This Merchant Account Already Approved!');
        }
        $lastMerchant = Merchant::where('status','approved')->orderBy('id', 'desc')->first();
        $merchantId = $lastMerchant ? 'TM' . str_pad((int) substr($lastMerchant->uid, 2) + 1, 4, '0', STR_PAD_LEFT) : 'TM0001';
        $merchant->uid = $merchantId;
        $merchant->status ='approved';
        $merchant->update();
        $user->role = 'Merchant';
        $user->username = $merchant->uid;
        $user->update();
        DB::table('model_has_roles')->where('model_id',$merchant->user_id)->delete();
        $user->assignRole('Merchant');

        $data = [
            'name' =>$user->name ,
            'username' =>$user->username ,
            'planTitle' => $merchant->merchantPlan->title,
            'monthlyReffTarget' => $merchant->merchantPlan->reff_target,
            'monthlyCardTarget' => $merchant->merchantPlan->card_target,
            'basicSalary' => $merchant->merchantPlan->basic_salary,
            'incentive' => $merchant->merchantPlan->incentive,
            'total' => $merchant->merchantPlan->total_salary,
            'date' => now()->format('Y-m-d'),
        ];
    
        $pdf = Pdf::loadView('mail.pdf.letter', $data);
        $pdfContent = $pdf->output();
    
        Mail::to($user->email)->send(new AppointmentLetterMail($pdfContent));
    
        return redirect()->back()->with('message','This Merchant Account Approved Successfully!');
    }

    public function merchantReject(Request $request){
        $merchant = Merchant::find($request->id);
        $merchant->status ='rejected';
        $merchant->remarks = $request->remarks;
        $merchant->update();
        return redirect()->back()->with('message','This Merchant Account Rejected Successfully!');
    }
}
