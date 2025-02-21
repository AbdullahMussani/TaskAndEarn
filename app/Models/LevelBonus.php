<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LevelBonus extends Model
{
    use HasFactory;
    public function User()
    {
        return $this->belongsTo('App\Models\User', 'user_id');
    }

    public function From()
    {
        return $this->belongsTo('App\Models\User', 'from');
    }

    public function invest()
    {
        return $this->belongsTo('App\Models\Investment', 'invest_id');
    }
}
