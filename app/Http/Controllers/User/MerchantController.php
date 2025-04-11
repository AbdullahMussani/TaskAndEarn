<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Session;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;
use App\Models\Merchant;
use App\Models\Account;
use App\Models\PurchaseCard;
use App\Models\Profit;
use Illuminate\Support\Facades\Auth;
use App\Models\MerchantPlan;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use App\Models\Kyc;
use Image;
use Illuminate\Support\Facades\Storage;
use DB;
class MerchantController extends Controller
{
    public function __construct()
    {
        $this->middleware(['permission:browse_merchant_account']);
    }

    public function dashboard(){
        $user = User::find(Auth::Id());
        $countReff = User::where('referral_id',Auth::Id())->where('created_at', '>=', $user->merchant->created_at)->count();
        $referrals = User::where('referral_id',Auth::Id())->where('created_at', '>=', $user->merchant->created_at)->get();
        $reffIds = $referrals->pluck('id');

        $verifiedUsers = Kyc::whereIn('user_id',$reffIds)->where('status','approved')->count();
        $merchant = Merchant::where('user_id',$user->id)->first();
        $plan = MerchantPlan::find($merchant->merchant_plan_id);
       if($user->merchant->merchant_plan_id == 1){
        $cardPurchase = PurchaseCard::whereIn('user_id',$reffIds)->where('plan_id','2')->count();
        $target = 20;
        $remainingCards = $target - $cardPurchase;
       }
       else if($user->merchant->merchant_plan_id == 2){
        $cardPurchase = PurchaseCard::whereIn('user_id',$reffIds)->where('plan_id','3')->count();
        $target = 25;
        $remainingCards = $target - $cardPurchase;
       }
       else if($user->merchant->merchant_plan_id == 3){
        $cardPurchase = PurchaseCard::whereIn('user_id',$reffIds)->where('plan_id','4')->count();
        $target = 30;
        $remainingCards = $target - $cardPurchase;
       }
       else if($user->merchant->merchant_plan_id == 4){
        $cardPurchase = PurchaseCard::whereIn('user_id',$reffIds)->where('plan_id','5')->count();
        $target = 35;
        $remainingCards = $target - $cardPurchase;
       }

       else if($user->merchant->merchant_plan_id == 5){
        $cardPurchase = PurchaseCard::whereIn('user_id',$reffIds)->where('plan_id','5')->count();
        $target = 40;
        $remainingCards = $target - $cardPurchase;
       }

       
      
        $totalReffTarget  = $user->merchant->merchantPlan->reff_target;
        $remReffTarget = $totalReffTarget - $countReff;
           

        $progress = [
            'referrals' => [
                'current' => $verifiedUsers,
                'target' => $plan->reff_target,
                'percent' => round(($verifiedUsers /$plan->reff_target) * 100, 1),
            ],
            'cards' => [
                'current' => $cardPurchase,
                'target' => $target,
                'type' => $plan->card_target,
                'percent' => round(($cardPurchase / $target) * 100, 1),
            ]
        ];
           return view('merchant.dashboard',get_defined_vars());
    }
    public function convertToMerchant(){
        $plans = MerchantPlan::get();
        return view('user.merchant-form',get_defined_vars());
    }

    public function merchantStore(Request $request){
        $request->validate([
            'amount' => 'required|numeric|min:1|max:100000',
            'payment_method' => ['required', 'string', 'max:255'],
            'merchant_id' => ['required', 'string', 'max:255'],
            'trans_id' => ['required', 'string', 'max:255'],
            'attachment' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'confirm_deposit' => 'required|accepted',
        ]);
        $checkMerchant = Merchant::where('user_id',Auth::Id())->first();
        if(isset($checkMerchant)){
            return redirect()->back()->with('error','Your request for merchant account already submited');
        }
        $lastMerchant = Merchant::orderBy('id', 'desc')->first();
        $merchantId = $lastMerchant ? 'TM' . str_pad((int) substr($lastMerchant->uid, 2) + 1, 4, '0', STR_PAD_LEFT) : 'TM0001';
   
        $merchant = new Merchant();
        $merchant->user_id = Auth::Id();
        $merchant->merchant_plan_id = $request->merchant_id;
        $merchant->uid = $merchantId;
        $merchant->security_deposit = $request->amount;
        $merchant->payment_method = $request->payment_method;
        $merchant->trans_id = $request->trans_id;
        $merchant->status = 'pending';

        if($request->hasfile('attachment')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('attachment');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/deposits/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $merchant->attachment = 'uploads/deposits/'.$name;
          
        }
        $merchant->save();
        return redirect()->route('user.dashboard')->with('message','Your Request for merchant account send successfully!');
    }

    public function profile(){
        $accounts = Account::where('user_id',Auth::Id())->get();
        $countries  = DB::table('countries')->get();
        $userkyc = Kyc::where('user_id',Auth::Id())->first();
        return view('merchant.profile',get_defined_vars());
    }

    public function profileUpdate(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'phone_number' => 'required|string|max:20',
            'selfie' => 'nullable|image|mimes:jpeg,png,jpg,gif',
            'resume' => 'nullable|mimes:pdf|max:5120',
        ]);

       
        $user = User::find(Auth::Id());
        $user->name = $request->name;
        $user->update();
        $merchant = Merchant::where('user_id',$user->id)->first();
        $merchant->phone_number = $request->phone_number;
     if($merchant->selfie === null){
        if($request->hasfile('selfie')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('selfie');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/merchant/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $merchant->selfie = 'uploads/merchant/'.$name;
         
        }
    }
    if($merchant->cv === null){
        if ($request->hasFile('resume')) {
            // Generate a unique name for the file to prevent collisions
            $string = mt_rand(300000, 400000);
            $pdf = $request->file('resume');
            $name = date('d-M-Y-h-i-s') . $string . '-' . str_replace(' ', '-', $pdf->getClientOriginalName());
            
            // Define the file path (ensure a slash exists between folder and filename)
            $filePath = 'uploads/merchant/' . $name;
        
            // Store the file in DigitalOcean Spaces (using 'spaces' disk)
            $pdf->storeAs('', $filePath, 'spaces');  // Empty string means it's storing it directly at the root folder
        
            // Update the merchant's cv field with the file path
            $merchant->cv = $filePath;
        }
    }
        $merchant->update();
       return redirect()->route('user.merchant.profile')->with('message','Profile Updated Successfully!');
    }

    public function userLoginAdmin(){
        if (session()->get('back_to_admin')) {
            $adminid = session()->get('Admin_Id');
            session()->put('back_to_admin', false);
 
            Session::remove('adminUserType');
            Session::remove('adminUserObj');
 
            \Auth::loginUsingId(User::where('id', $adminid)->first()->id);

            return redirect()->route('admin.users');
        }
    }

    public function accountUpdate(Request $request){
       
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
        $chckAccount = Account::where('user_id',Auth::Id())->where('account_type',$request->account_type)->first();
        if(isset($chckAccount)){
        Session::flash('message', 'Your '.$request->account_type.' Account Already Exist!'); 
        return redirect()->back()->with('error','Your '.$request->account_type.' Account Already Exist!');
        }
        $account = new Account();
        $account->user_id = $user->id;
        $account->bank_name = $request->bank_name;
        $account->account_type = $request->account_type;
        $account->account_title = $request->account_title;
        $account->account_number = $request->account_number;
        $account->save();

        Session::flash('message', 'Your '.$request->account_type.' Account Updated Successfully!'); 
        return redirect()->route('user.merchant.profile')->with('message','Your '.$request->account_type.' Account Updated Successfully!');

    }

    public function avatarUpdate(Request $request){
        $request->validate([
            'avatar' => 'image|mimes:jpeg,png,jpg|max:2048',
        ]);
        $user = User::where('id' , Auth::Id())->first();
        if($request->hasfile('avatar')){
              $string = mt_rand(300000, 400000);
              $image = $request->file('avatar');
              $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
              $img = Image::make($image);
              $img->encode('jpg', 75); 
              $filePath = 'uploads/users/'. $name;
              Storage::disk('spaces')->put($filePath, $img,'public');
              $user->avatar = 'uploads/users/'.$name;
              $user->update();
          }else {
              $user->update();
          }
          return redirect()->route('user.merchant.profile')->with('message', 'Profile Image Upload Succesfully');
    }

    public function changePassword(Request $request){
        $request->validate([
            'old_password' => 'required',
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

       $user = User::find(Auth::Id());

       if (Hash::check($request->old_password, $user->password)) {
        $user->fill([
         'password' => Hash::make($request->password)
         ])->save();

         return redirect()->route('user.merchant.profile')->with('message', 'Password Change Successfully');

     } else {
         return redirect()->route('user.merchant.profile')->with('error', 'Old password does not match!');
     }
    }

    public function referrals(){
        $referrals = User::where('referral_id',Auth::Id())->get();
        return view('merchant.referrals',get_defined_vars());
    }


}
