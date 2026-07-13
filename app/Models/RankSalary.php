<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RankSalary extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'parent_user_id',
        'parent_level',
        'month',
        'year',
        'period',
        'parent_total_earning',
        'salary_percentage',
        'salary_amount',
        'is_paid',
        'paid_at',
    ];

    protected $casts = [
        'parent_total_earning' => 'decimal:2',
        'salary_percentage' => 'decimal:2',
        'salary_amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_user_id');
    }
}
