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
        
        if ($this->plan_id == '0' || $this->plan_id == '1' || $this->plan_id == '2') {
            return false; // No expiration check for Basic and Silver cards
        }
    
        // Set the threshold date: April 22, 2025
        $thresholdDate = \Carbon\Carbon::create(2025, 5, 16);
        
        // Check if the purchase date is on or after the threshold date
        if ($purchaseDate >= $thresholdDate) {
            $now = now(); // Get current time
            
            // Define expiration logic based on plan ID
            switch ($this->plan_id) {
                case '1': // Basic card
                    $expirationPeriod = 43; // 32 days for Gold card
                    break;
                case '2': // Silver card
                    $expirationPeriod = 80; // 60 days for Gold card
                    break;
                case '3': // Gold card
                    $expirationPeriod = 80; // 60 days for Gold card
                    break;
                case '4': // Platinum card
                    $expirationPeriod = 80; // 60 days for Platinum card
                    break;
                case '5': // Diamond card
                    $expirationPeriod = 80; // 60 days for Diamond card
                    break;
                case '6': // Diamond Pro card
                    $expirationPeriod = 115; // 90 days for Diamond card
                    break;
                case '7': // Diamond elite card
                    $expirationPeriod = 115; // 90 days for Diamond card
                    break;
                case '8': // Diamond elite card
                    $expirationPeriod = 115; // 90 days for Diamond card
                    break;
                case '9': // Diamond elite card
                    $expirationPeriod = 115; // 90 days for Diamond card
                    break;
                case '10': // Diamond elite card
                    $expirationPeriod = 115; // 90 days for Diamond card
                    break;
                case '11': // primex  card
                    $expirationPeriod = 160; // 120 days for prime x card
                    break;
                case '12': // primex  card
                    $expirationPeriod = 160; // 120 days for prime x card
                    break;
                case '13': // primex  card
                    $expirationPeriod = 160; // 120 days for prime x card
                    break;
                case '14': // primex  card
                    $expirationPeriod = 160; // 90 days for fredom card card
                    break;
                    case '16': // primex  card
                    $expirationPeriod = 220; // 90 days for fredom card card
                    break;
                    case '17': // primex  card
                    $expirationPeriod = 220; // 90 days for fredom card card
                    break;
                    case '18': // primex  card
                    $expirationPeriod = 220; // 90 days for fredom card card
                    break;
                    case '19': // primex  card
                    $expirationPeriod = 220; // 90 days for fredom card card
                    break;
                    case '20': // primex  card
                    $expirationPeriod = 220; // 90 days for fredom card card
                    break;
                    case '21': // primex  card
                    $expirationPeriod = 220; // 90 days for fredom card card
                    break;
                    case '22': // primex  card
                        $expirationPeriod = 220; // 90 days for fredom card card
                        break;
                    case '24': // primex  card
                        $expirationPeriod = 60; // 90 days for fredom card card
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
