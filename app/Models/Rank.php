<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rank extends Model
{
    use HasFactory;

    protected $fillable = [
        'level',
        'name',
        'direct_business_required',
        'instant_reward',
        'is_active',
    ];

    protected $casts = [
        'direct_business_required' => 'decimal:2',
        'instant_reward' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    /**
     * Get all users with this rank
     */
    public function users()
    {
        return $this->hasMany(User::class, 'rank');
    }

    /**
     * Get all achievements for this rank
     */
    public function achievements()
    {
        return $this->hasMany(RankAchievement::class);
    }
}
