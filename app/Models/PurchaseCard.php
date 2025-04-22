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

    public function isExpired()
    {
        $thresholdDate = \Carbon\Carbon::create(2025, 4, 22); // April 22, 2025
        if ($this->created_at >= $thresholdDate) {
        $now = now();

        // Define expiration logic
        switch ($this->plan_id) {
            case '3':
                return $now->diffInDays($this->created_at) > 42; // Gold card expires in 42 days
            case '4':
                return $now->diffInDays($this->created_at) > 39; // Platinum card expires in 39 days
            case '5':
                return $now->diffInDays($this->created_at) > 32; // Diamond card expires in 32 days
            default:
                return true; // If card type is invalid, consider it expired
        }
    }
    return false;
}
}
