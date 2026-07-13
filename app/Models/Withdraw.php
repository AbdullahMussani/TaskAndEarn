<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Withdraw extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id',
        'amount',
        'charges',
        'currency',
        'trx',
        'detail',
        'account_type',
        'account_title',
        'account_number',
        'admin_feedback',
        'status',
        'action_date',
        'action_by',
        'account_id',
        'attachment',
        'withdraw_method',
        'username',
        'bank_name',
        'admin_notes',
    ];

    protected $casts = [
        'amount' => 'decimal:8',
        'charges' => 'decimal:8',
        'action_date' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function accounts()
    {
        return $this->belongsTo(Account::class, 'account_id');
    }
}
