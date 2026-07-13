<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class CampaignPromo extends Model
{
    protected $fillable = [
        'code',
        'name',
        'description',
        'starts_at',
        'ends_at',
        'is_active',
        'personal_target_pkr',
        'level_1_cap_pkr',
        'level_2_cap_pkr',
        'level_3_cap_pkr',
        'level_4_cap_pkr',
        'level_5_cap_pkr',
        'level_6_cap_pkr',
        'level_7_cap_pkr',
        'level_8_cap_pkr',
        'level_9_cap_pkr',
        'level_10_cap_pkr',
        'reward_text',
        'reward_cash_pkr',
        'login_banner_path',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'is_active' => 'boolean',
        'personal_target_pkr' => 'integer',
        'level_1_cap_pkr' => 'integer',
        'level_2_cap_pkr' => 'integer',
        'level_3_cap_pkr' => 'integer',
        'level_4_cap_pkr' => 'integer',
        'level_5_cap_pkr' => 'integer',
        'level_6_cap_pkr' => 'integer',
        'level_7_cap_pkr' => 'integer',
        'level_8_cap_pkr' => 'integer',
        'level_9_cap_pkr' => 'integer',
        'level_10_cap_pkr' => 'integer',
        'reward_cash_pkr' => 'integer',
    ];

    public function loginBannerPublicUrl(): ?string
    {
        if (empty($this->login_banner_path)) {
            return null;
        }

        if (function_exists('route')) {
            return route('user.promo.banner', ['campaignPromo' => $this->id]);
        }

        return Storage::disk('public')->url($this->login_banner_path);
    }
}
