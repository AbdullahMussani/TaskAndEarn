<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;


    protected $fillable = [
        'user_id',
        'title',
        'message',
        'icon',
        'is_read',
    ];



    protected $casts = [
        'is_read' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Notification belongs to a user
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope for unread notifications
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for read notifications
     */
    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    /**
     * Mark notification as read
     */
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }

    /**
     * Get icon class based on type
     */
    public function getIconAttribute($value)
    {
        if ($value) {
            return $value;
        }

        // Default icons based on type
        return match ($this->type) {
            'withdrawal_approved', 'investment_approved' => 'bi-check-circle-fill text-success',
            'withdrawal_rejected', 'investment_rejected' => 'bi-x-circle-fill text-danger',
            'withdrawal_pending' => 'bi-clock-fill text-warning',
            'withdrawal_paid' => 'bi-cash-coin text-success',
            default => 'bi-bell-fill text-primary',
        };
    }
}
