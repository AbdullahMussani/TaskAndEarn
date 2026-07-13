<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'investment_id',
        'card_id',
        'tx_hash',
        'from_address',
        'to_address',
        'amount',
        'currency',
        'block_number',
        'verified',
        'verification_data',
        'status',
        'error_message',
    ];

    protected $casts = [
        'verified' => 'boolean',
        'verification_data' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function investment()
    {
        return $this->belongsTo(Investment::class);
    }

    public function card()
    {
        return $this->belongsTo(PurchaseCard::class, 'card_id');
    }
}
