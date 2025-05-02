<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Task;
use App\Models\Profit;
use App\Models\Kyc;
use App\Models\Withdraw;
use App\Models\Reward;
use Illuminate\Support\Facades\Storage;
use Image;
use Spatie\Permission\Models\Permission;
use Validator;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;
use DB;
class ProfileController extends Controller
{
    public function addDetail(){
        $rawData = Session::get('profile_data', []);
        $data = is_object($rawData) ? (array) $rawData : $rawData;
        $countries  = DB::table('countries')->get();
          return view('user.profile.add-detail',get_defined_vars());
    }

    public function profileStore(Request $request, $step)
    {
     
        $data = Session::get('profile_data', []);

        if ($step == 1) {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone_number' => 'required|string|max:15',
            ]);
        } elseif ($step == 2) {
            $validated = $request->validate([
                'full_name' => 'required|string|max:255',
                'whatsapp' => 'required|numeric',
                'identity_type' => 'required|string',
                'identity_number' => 'required|numeric',
                'identity_front_side' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'identity_back_side' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'country' => 'required|string',
                'city' => 'required|string',
            ]);

            if($request->hasfile('identity_front_side')){
                $string = mt_rand(300000, 400000);
                $image = $request->file('identity_front_side');
                $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
                $img = Image::make($image);
           
                $filePath = 'uploads/kyc/'. $name;
                Storage::disk('spaces')->put($filePath, file_get_contents($image),'public');
                $frontPath= 'uploads/kyc/'.$name;
               
            }

            if($request->hasfile('identity_back_side')){
                $string = mt_rand(300000, 400000);
                $image = $request->file('identity_back_side');
                $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
                $img = Image::make($image);
                $filePath = 'uploads/kyc/'. $name;
                Storage::disk('spaces')->put($filePath, file_get_contents($image),'public');
                $backPath = 'uploads/kyc/'.$name;
            }
            
           
    
            $finalData = array_merge($data, $validated);
            dd($finalData);

            $user = User::find(Auth::Id());
            $user->name = $finalData->name;
            $user->phone_number = $finalData->phone_number;
            $user->update();
            $checkKyc = Kyc::where('user_id',$user->id)->first();
            if(isset($checkKyc)){
                return redirect()->route('user.dashboard')->with('error','This Kyc Detail Already Submited!');
            }
    
            $checkPhone = Kyc::where('phone_number',$request->phone_number)->first();
            if(isset($checkPhone)){
                return redirect()->back()->with('error','This Whatsapp Number Already Exist!');
            }
    
            $checkIdentity = Kyc::where('identity_number',$request->identity_number)->first();
            if(isset($checkIdentity)){
                return redirect()->back()->with('error','This Identity Number Already Exist!');
            }
            Profile::create($finalData);
            Session::forget('profile_data');

            return redirect()->route('user.profile.detail')->with('message', 'Profile created!');
        }

        Session::put('profile_data', array_merge($data, $validated));
        return redirect()->route('user.profile.detail')->with('step', $step + 1);
    }

}
