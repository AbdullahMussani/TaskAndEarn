<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SpinPurchase extends Model
{
    use HasFactory;
    protected $fillable = ['user_id', 'spin_count', 'amount', 'status','transaction_id','payment_proof'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
