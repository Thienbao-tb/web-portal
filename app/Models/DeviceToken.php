<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class DeviceToken extends Model
{
    use HasFactory;

    protected $table = 'device_tokens';

    protected $fillable = [
        'user_id',
        'device_token',
        'device_type',
        'device_name',
        'device_id',
        'app_version',
        'last_used_at',
    ];

    protected $casts = [
        'user_id' => 'integer',
        'last_used_at' => 'datetime',
    ];

    /**
     * Relationship: DeviceToken belongs to User
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    /**
     * Relationship: Token có nhiều notification logs
     * THÊM CÁI NÀY
     */
    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class, 'device_token_id');
    }

    /**
     * Scope: Lấy device tokens active (được sử dụng trong 30 ngày)
     */
    public function scopeActive($query)
    {
        return $query->where('last_used_at', '>=', now()->subDays(30));
    }

    /**
     * Scope: Lọc theo device type
     */
    public function scopeByDeviceType($query, $type)
    {
        return $query->where('device_type', $type);
    }

    /**
     * Scope: Lọc theo user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Update last used timestamp
     * THÊM CÁI NÀY
     */
    public function updateLastUsed()
    {
        $this->update(['last_used_at' => now()]);
    }
}
