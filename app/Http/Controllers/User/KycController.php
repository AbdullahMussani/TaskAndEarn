<?php

namespace App\Http\Controllers\User;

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
        $this->middleware(['permission:user_browse_kyc']);
    }
    public function store(Request $request){
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:255'],
            'identity_type' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'identity_front_side' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:8048',
            'identity_back_side' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:8048',
    
        ]);
       
        $user = User::find(Auth::Id());
        $checkKyc = Kyc::where('user_id',$user->id)->first();
        if(isset($checkKyc)){
            return redirect()->back()->with('error','This Kyc Detail Already Submited!');
        }

        $checkPhone = Kyc::where('phone_number',$request->phone_number)->first();
        if(isset($checkPhone)){
            return redirect()->back()->with('error','This Phone Number Already Exist!');
        }

        $checkIdentity = Kyc::where('identity_number',$request->identity_number)->first();
        if(isset($checkIdentity)){
            return redirect()->back()->with('error','This Identity Number Already Exist!');
        }
        $kyc = new Kyc();
        $kyc->user_id = $user->id;
        $kyc->full_name = $request->full_name;
        $kyc->identity_number = $request->identity_number;
        $kyc->phone_number = $request->phone_number;
        $kyc->identity_type = $request->identity_type;
        $kyc->country = $request->country;
        $kyc->city = $request->city;

        if($request->hasfile('identity_front_side')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('identity_front_side');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/kyc/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $kyc->front_side = 'uploads/kyc/'.$name;
           
        }

        if($request->hasfile('identity_back_side')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('identity_back_side');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/kyc/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $kyc->back_side = 'uploads/kyc/'.$name;
           
        }
        $kyc->save();
        $user->country = $request->country;
        $user->update();

      return redirect()->route('user.profile')->with('message','Your Kyc Submited Successfully!');
    }


    public function update(Request $request, $id){
        $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
            'phone_number' => ['required', 'string', 'max:255'],
            'identity_type' => ['required', 'string', 'max:255'],
            'identity_number' => ['required', 'string', 'max:255'],
            'country' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'identity_front_side' => 'required|file|mimes:jpeg,png,jpg|max:3048',
            'identity_back_side' => 'required|file|mimes:jpeg,png,jpg|max:3048',
        ]);
       
        $user = User::find(Auth::Id());
        $kyc = Kyc::find($id);
        $kyc->user_id = $user->id;
        $kyc->full_name = $request->full_name;
        $kyc->identity_number = $request->identity_number;
        $kyc->phone_number = $request->phone_number;
        $kyc->identity_type = $request->identity_type;
        $kyc->country = $request->country;
        $kyc->city = $request->city;
        $kyc->status = 'pending';
        if($request->hasfile('identity_front_side')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('identity_front_side');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/kyc/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $kyc->front_side = 'uploads/kyc/'.$name;
           
        }

        if($request->hasfile('identity_back_side')){
            $string = mt_rand(300000, 400000);
            $image = $request->file('identity_back_side');
            $name= date('d-M-Y-h-i-s').$string++.'-'.str_replace(' ', '-', $image->getClientOriginalName());
            $img = Image::make($image);
            $img->encode('jpg', 75); 
            $filePath = 'uploads/kyc/'. $name;
            Storage::disk('spaces')->put($filePath, $img,'public');
            $kyc->back_side = 'uploads/kyc/'.$name;
           
        }
        $kyc->update();
        $user->country = $request->country;
        $user->update();

      return redirect()->route('user.profile')->with('message','Your Kyc Updated Successfully!');
    }
}
