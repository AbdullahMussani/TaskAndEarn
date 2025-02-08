<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Deposit extends Model
{
    use HasFactory;
    protected $fillable = [
        'amount',
        'attachment',
        'trans_id',
        'payment_method',
    ];
    public function User()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }
}
