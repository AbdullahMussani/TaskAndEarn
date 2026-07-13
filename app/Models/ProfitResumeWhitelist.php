<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProfitResumeWhitelist extends Model
{
    protected $table = 'profit_resume_whitelist';

    protected $fillable = [
        'user_id',
        'added_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function addedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'added_by');
    }
}
