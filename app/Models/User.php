<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable,HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'referral_id',
        'auth_provider',
        'role',
        'country',
        'phone_number',
        'email_verified',
        'total_earning',
        'balance',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];


    public function clicks()
    {
        return $this->hasMany(TaskView::class);
    }

    public function Parent()
    {
        return $this->belongsTo('App\Models\User', 'referral_id', 'id');
    }


    public function referrals(): HasMany
    {
        return $this->hasMany(User::class, 'referral_id');
    }

    public function transactions()
{
    return $this->hasMany(Transaction::class);
}


    public function userReferrals()
        {
            return $this->hasMany(Referral::class,'parent_id');
        }

    public function userPlan()
    {
        return $this->belongsTo('App\Models\Plan', 'plan');
    }

    public function promo()
    {
        return $this->hasOne('App\Models\Promo', 'user_id');
    }

    public function kyc()
    {
        return $this->hasOne('App\Models\Kyc', 'user_id');
    }

    public function merchant()
    {
        return $this->hasOne('App\Models\Merchant', 'user_id');
    }

    public function addPromo()
    {
        return $this->hasOne('App\Models\PromoUse', 'user_id');
    }

    public function account()
    {
        return $this->hasMany('App\Models\Account', 'user_id');
    }

    public function deposit()
    {
        return $this->hasMany(Deposit::class);
    }

    public function investment()
    {
        return $this->hasMany(Investment::class);
    }

    public function withdrawals()
    {
        return $this->hasMany(Withdraw::class);
    }

    public function investPlan()
    {
        return $this->belongsTo('App\Models\InvestPlan', 'invest_plan');
    }

    public function purchases()
    {
        return $this->hasMany(PurchaseCard::class);
    }

    /**
     * User's current rank (nullable if no rank or rank record missing).
     */
    public function currentRank()
    {
        return $this->belongsTo(Rank::class, 'rank');
    }

}
