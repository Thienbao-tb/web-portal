<?php

namespace App\Models;

use App\Enums\NotificationType;
use App\Enums\NotificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $table = 'notifications';

    protected $fillable = [
        'customer_id',
        'type',
        'title',
        'body',
        'data',
        'image_url',
        'action_type',
        'action_data',
        'target_type',
        'scheduled_at',
        'sent_at',
        'status',
        'is_read',
        'created_by',
    ];

    protected $casts = [
        'data' => 'array',
        'action_data' => 'array',
        'scheduled_at' => 'datetime',
        'sent_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'type' => NotificationType::class,
        'status' => NotificationStatus::class,
    ];

    /**
     * Relationship: Notification có nhiều logs
     */
    public function logs()
    {
        return $this->hasMany(NotificationLog::class, 'notification_id');
    }

    /**
     * Scope: Lấy notification đang pending
     */
    public function scopePending($query)
    {
        return $query->where('status', NotificationStatus::PENDING);
    }

    /**
     * Scope: Lấy notification cần gửi (scheduled)
     */
    public function scopeReadyToSend($query)
    {
        return $query->where('status', NotificationStatus::PENDING)
            ->where(function ($q) {
                $q->whereNull('scheduled_at')
                    ->orWhere('scheduled_at', '<=', now());
            });
    }

    /**
     * Mark notification as sent
     */
    public function markAsSent()
    {
        $this->update([
            'status' => NotificationStatus::SENT,
            'sent_at' => now(),
        ]);
    }

    /**
     * Mark notification as failed
     */
    public function markAsFailed()
    {
        $this->update([
            'status' => NotificationStatus::FAILED,
        ]);
    }
}
