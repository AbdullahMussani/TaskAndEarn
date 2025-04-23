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
        // Ensure purchase date is available (assuming it's the `created_at` or `purchase_date`).
        $purchaseDate = $this->created_at; // or $this->purchase_date if that's the column name.
        
        if ($$this->plan_id == '0' || $this->plan_id == '1' || $this->plan_id == '2') {
            return false; // No expiration check for Basic and Silver cards
        }
    
        // Set the threshold date: April 22, 2025
        $thresholdDate = \Carbon\Carbon::create(2025, 4, 22);
        
        // Check if the purchase date is on or after the threshold date
        if ($purchaseDate >= $thresholdDate) {
            $now = now(); // Get current time
            
            // Define expiration logic based on plan ID
            switch ($this->plan_id) {
                case '3': // Gold card
                    $expirationPeriod = 42; // 42 days for Gold card
                    break;
                case '4': // Platinum card
                    $expirationPeriod = 39; // 39 days for Platinum card
                    break;
                case '5': // Diamond card
                    $expirationPeriod = 32; // 32 days for Diamond card
                    break;
                default:
                    return true; // If the card type is invalid, consider it expired
            }
            
            // Check if the number of days from purchase exceeds the expiration period
            if ($now->diffInDays($purchaseDate) > $expirationPeriod) {
                return "Error: Your card has expired."; // Card has expired
            }
            
            return false; // Card is still valid
        }
        
        // If the purchase date is before the threshold date, return false (not expired)
        return false;
    }
}
