<?php

namespace App\Models;

use App\Enums\NotificationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    use HasFactory;

    protected $table = 'notification_logs';

    public $timestamps = false;

    protected $fillable = [
        'notification_id',
        'user_id',
        'device_token_id',
        'status',
        'error_message',
        'sent_at',
    ];

    protected $casts = [
        'sent_at' => 'datetime',
        'created_at' => 'datetime',
        'status' => NotificationStatus::class,
    ];

    /**
     * Relationship: Log thuộc về Notification
     */
    public function notification()
    {
        return $this->belongsTo(Notification::class, 'notification_id');
    }

    /**
     * Relationship: Log thuộc về User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relationship: Log thuộc về Device Token
     */
    public function deviceToken()
    {
        return $this->belongsTo(DeviceToken::class, 'device_token_id');
    }

    /**
     * Scope: Lấy logs thành công
     */
    public function scopeSuccess($query)
    {
        return $query->where('status', NotificationStatus::SENT);
    }

    /**
     * Scope: Lấy logs thất bại
     */
    public function scopeFailed($query)
    {
        return $query->where('status', NotificationStatus::FAILED);
    }
}
