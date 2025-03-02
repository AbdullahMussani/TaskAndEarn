<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebitWallet extends Model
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

    public function investment()
    {
        return $this->belongsTo('App\Models\Investment', 'invest_id');
    }
}
