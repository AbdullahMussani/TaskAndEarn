<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Investment extends Model
{
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_CANCEL = 'cancel';

    public const STATUS_REVERT = 'revert';

    public const STATUS_ON_HOLD = 'on_hold';

    /** Plan finished (2x/3x cap, expiry date, or earning cap). DB ENUM value is "expire", not "expired". */
    public const STATUS_EXPIRE = 'expire';

    protected $fillable = [
        'user_id',
        'amount',
        'invest_type',
        'status',
        'payment_method',
        'trans_id',
        'attachment',
        'remarks',
        'invest_plan',
        'promo_code',
        'profit_amount',
        'profit_percentage',
        'duration',
        'start_date',
        'end_date',
        'is_gift',
        'is_real',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $investment): void {
            if ($investment->status === 'expired') {
                $investment->status = self::STATUS_EXPIRE;
            }
        });
    }

    protected $casts = [
        'amount' => 'decimal:8',
        'profit_amount' => 'decimal:8',
        'profit_percentage' => 'decimal:2',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_gift' => 'boolean',
        'is_real' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'action_date' => 'datetime',
    ];

    public function investPlan()
    {
        return $this->belongsTo(InvestPlan::class, 'invest_plan');
    }

    // Alias to support legacy relationship naming used by some API controllers
    public function plan()
    {
        return $this->belongsTo(InvestPlan::class, 'invest_plan');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function cashbackwithdraw()
    {
        return $this->hasOne(Withdraw::class, 'detail');
    }
}
