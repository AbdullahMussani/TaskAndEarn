<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfitResumePlanWhitelist extends Model
{
    protected $table = 'profit_resume_plan_whitelist';

    protected $fillable = [
        'invest_plan_id',
        'added_by',
    ];

    public function investPlan(): BelongsTo
    {
        return $this->belongsTo(InvestPlan::class, 'invest_plan_id');
    }

    public function addedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
