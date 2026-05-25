<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'id',
        'username',
        'password',
        'type',
        'status',
        'remember_token',
        'id_customer',
        'id_users_erp'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'type' => 'integer',
        'password' => 'hashed',
    ];

    public $timestamps = true;

    // Relationship: User has one Admin Profile
    public function adminProfile()
    {
        return $this->hasOne(AdminProfile::class, 'user_id', 'id_users_erp');
    }

    public function CustomerProfile()
    {
        return $this->hasOne(Customer::class, 'id', 'id_customer');
    }

    // Relationship: User belongs to many Roles
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'user_role', 'user_id', 'role_id');
    }

    // Relationship: User belongs to Warehouse
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id', 'external_id');
    }

    public function isAdmin()
    {
        return $this->type === 1;
    }

    // Check if user is customer
    public function isCustomer()
    {
        return $this->type === 2;
    }

    // Check if account is active
    public function isActive()
    {
        return $this->status === 1;
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * User có 1 notification setting
     */
    public function notificationSetting(): HasOne
    {
        return $this->hasOne(NotificationSetting::class);
    }

    /**
     * Lấy hoặc tạo notification setting
     */
    public function getOrCreateNotificationSetting(): NotificationSetting
    {
        return $this->notificationSetting()->firstOrCreate([
            'user_id' => $this->id
        ]);
    }

    /**
     * Lấy số lượng thông báo chưa đọc
     */
    public function getUnreadNotificationsCountAttribute(): int
    {
        return $this->notifications()->unread()->count();
    }

    // ===== THÊM CÁC RELATIONSHIPS MỚI Ở ĐÂY =====

    /**
     * User có nhiều device tokens
     */
    public function deviceTokens(): HasMany
    {
        return $this->hasMany(DeviceToken::class, 'user_id');
    }

    /**
     * User có nhiều notification logs
     */
    public function notificationLogs(): HasMany
    {
        return $this->hasMany(NotificationLog::class, 'user_id');
    }

    /**
     * Lấy device tokens đang active (dùng trong 30 ngày)
     */
    public function activeDeviceTokens(): HasMany
    {
        return $this->deviceTokens()->active();
    }

    // Thêm relationship tới NotificationSetting
    public function notificationSettings()
    {
        return $this->hasOne(NotificationSetting::class);
    }

    // Helper để lấy notification settings hoặc tạo mới nếu chưa có
    public function getNotificationSettings()
    {
        return $this->notificationSettings ?? NotificationSetting::createDefault($this->id);
    }
}
