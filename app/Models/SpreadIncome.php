<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpreadIncome extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'from_user_id',
        'invest_id',
        'amount',
        'level',
        'spread_date',
    ];

    /**
     * Relationship: The user who received the spread income
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: The user who generated the spread income (downline)
     * ✅ This is the missing relationship
     */
    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from_user_id');
    }

    /**
     * Relationship: The investment that generated this spread income
     */
    public function investment()
    {
        return $this->belongsTo(Investment::class, 'invest_id');
    }
}