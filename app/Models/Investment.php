<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;
    public function investPlan()
    {
        return $this->belongsTo('App\Models\InvestPlan', 'invest_plan');
    }
    
    public function User()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function cashbackwithdraw()
    {
        return $this->hasOne('App\Models\Withdraw', 'detail');
    }
}
