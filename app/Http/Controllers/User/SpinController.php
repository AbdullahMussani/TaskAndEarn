<?php

namespace App\Http\Controllers\User;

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
        $this->middleware(['permission:browse_user']);
    }

    public function create()
    { 
        $spins = SpinPurchase::where('user_id',Auth::Id())->get();
        return view('user.spin.purchase-form',get_defined_vars());
    }


    public function store(Request $request)
    {
        $request->validate([
            'spin_count' => 'required|integer|min:1',
            'transaction_id' => 'required|string|max:255',
            'payment_proof' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);
    
        if(Auth::user()->status == 'blocked'){
            return redirect()->back()->with('error','You Account is blocked!');
        }

        if(SpinPurchase::where('user_id', Auth::Id())->where('created_at', '>', \Carbon\Carbon::now()->subMinutes(5))->count()) {
            return redirect()->back()->with('error', 'You can make only 1 transaction every 5 mints. please wait 5 mints to make new transaction');
        }

        $transId = str_replace(' ', '', $request->transaction_id);
        $checkTrans = SpinPurchase::where('transaction_id',$transId)->where('status','!=','cancel')->first();
        if(isset($checkTrans)){
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');

        }

        $depositTrans = Deposit::where('trans_id',$transId)->where('status','!=','cancel')->first();
        if(isset($depositTrans)){
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');

        }

        $investmentTrans = Investment::where('trans_id',$transId)->where('status','!=','cancel')->first();
        if(isset($investmentTrans)){
            return redirect()->back()->with('error', 'This Transaction ID Already Exist!');

        }

        $amount = $request->spin_count * 150;
    
        $purchase = SpinPurchase::create([
            'user_id' => Auth::id(),
            'spin_count' => $request->spin_count,
            'amount' => $amount,
            'transaction_id' => $request->transaction_id,
            'status' => 'pending',
        ]);
    
        if ($request->hasFile('payment_proof')) {
            $string = mt_rand(300000, 400000);
            $image = $request->file('payment_proof');
            $name = date('d-M-Y-h-i-s') . $string++ . '-' . str_replace(' ', '-', $image->getClientOriginalName());
    
            $img = Image::make($image);
            $img->encode('jpg', 75);
    
            $filePath = 'uploads/deposits/' . $name;
    
            Storage::disk('spaces')->put($filePath, (string) $img, 'public');
    
            $purchase->payment_proof = $filePath;
            $purchase->save();
        }
    
        return redirect()->back()->with('message', 'Purchase request submitted successfully.');
    }
    

}
