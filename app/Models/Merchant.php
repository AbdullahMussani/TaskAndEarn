<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Merchant extends Model
{
    use HasFactory;
    public function user()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function merchantPlan()
    {
        return $this->belongsTo('App\Models\MerchantPlan', 'merchant_plan_id');
    }
}
