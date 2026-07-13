<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelBonus extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'from',
        'invest_id',
        'level',
        'percentage',
        'amount',
        'remark',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function fromUser()
    {
        return $this->belongsTo(User::class, 'from');
    }

    public function invest()
    {
        return $this->belongsTo(Investment::class, 'invest_id');
    }
}
