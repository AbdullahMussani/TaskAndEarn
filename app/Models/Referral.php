<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Referral extends Model
{
    use HasFactory;
    protected $fillable = [
        'parent_id',
        'child_id',
        'level',
       
    ];

    public function parent()
    {
        return $this->belongsTo('App\Models\User', 'parent_id');
    }

    public function child()
    {
        return $this->belongsTo('App\Models\User', 'child_id');
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id', 'id');
    }
}
