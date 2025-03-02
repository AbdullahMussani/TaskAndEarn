<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CreditWallet extends Model
{
    use HasFactory;
    public function User()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function From()
    {
        return $this->belongsTo('App\Models\User', 'from_id');
    }

    public function withdraw()
    {
        return $this->belongsTo('App\Models\Withdraw', 'withdraw_id');
    }
}
