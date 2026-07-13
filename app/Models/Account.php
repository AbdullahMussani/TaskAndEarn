<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'account_type',
        'bank_name',
        'account_title',
        'account_number',
        'routing_number',
        'swift_code',
        'status',
        'account_name',
        'branch_code',
        'account_holder_name',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdraw::class, 'account_id');
    }
}
