<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvestPlan extends Model
{
    use HasFactory;

    // Provide a 'title' attribute to be compatible with consumers expecting Plan->title
    public function getTitleAttribute()
    {
        return $this->name;
    }
}
