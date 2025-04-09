<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\MerchantPlan;
class MerchantController extends Controller
{
    public function convertToMerchant(){
        $plans = MerchantPlan::get();
        return view('user.merchant-form',get_defined_vars());
    }
}
