<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankAchievement extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'rank_id',
        'direct_business_at_achievement',
        'current_cycle_business',
        'instant_reward_amount',
        'instant_reward_paid',
        'achieved_at',
        'expires_at',
        'reward_paid_at',
        'is_current_active',
    ];

    protected $casts = [
        'direct_business_at_achievement' => 'decimal:2',
        'current_cycle_business' => 'decimal:2',
        'instant_reward_amount' => 'decimal:2',
        'instant_reward_paid' => 'boolean',
        'achieved_at' => 'datetime',
        'expires_at' => 'datetime',
        'reward_paid_at' => 'datetime',
        'is_current_active' => 'boolean',
    ];

    /**
     * Get the user who achieved this rank
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rank that was achieved
     */
    public function rank()
    {
        return $this->belongsTo(Rank::class);
    }
}
