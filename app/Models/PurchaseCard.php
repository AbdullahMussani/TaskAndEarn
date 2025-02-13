<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseCard extends Model
{
    use HasFactory;

    public function plan()
    {
        return $this->belongsTo('App\Models\Plan', 'plan_id');
    }
    
    public function User()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}
