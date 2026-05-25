<?php

namespace App\Models;

use App\Enums\NotificationType;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{
    protected $fillable = [
        'customer_id',
        'push_enabled',
        'order_updates',
        'promotion_updates',
        'system_updates',
    ];

    protected $casts = [
        'push_enabled' => 'boolean',
        'order_updates' => 'boolean',
        'promotion_updates' => 'boolean',
        'system_updates' => 'boolean',
    ];

    // Relationship
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    // Helper: Kiểm tra có được gửi thông báo không
    public function canSendNotification(string $type): bool
    {
        // Nếu tắt hẳn thì không gửi
        if (!$this->push_enabled) {
            return false;
        }

        // Kiểm tra từng loại
        return match ($type) {
            'order' => $this->order_updates,
            'promotion' => $this->promotion_updates,
            'system' => $this->system_updates,
            default => false,
        };
    }

    // Tạo setting mặc định cho user mới
    public static function createDefault(int $customerId): self
    {
        return self::create([
            'customer_id' => $customerId,
            'push_enabled' => true,
            'order_updates' => true,
            'promotion_updates' => true,
            'system_updates' => true,
        ]);
    }

    /**
     * Kiểm tra có được gửi thông báo theo NotificationType không
     */
    public function canSendNotificationType(NotificationType $type): bool
    {
        // Nếu tắt hẳn push thì không gửi
        if (!$this->push_enabled) {
            return false;
        }

        // Map NotificationType sang setting category
        $settingType = $this->mapNotificationTypeToSetting($type);

        return $this->canSendNotification($settingType);
    }

    /**
     * Map NotificationType enum sang setting category
     *
     * - order: Tất cả thông báo về đơn hàng (đặt hàng, xử lý, vận chuyển, hoàn thành, thanh toán)
     * - promotion: Thông báo khuyến mãi
     * - system: Thông báo hệ thống
     */
    protected function mapNotificationTypeToSetting(NotificationType $type): string
    {
        return match ($type) {
            // Tất cả thông báo về đơn hàng (bao gồm cả vận chuyển)
            NotificationType::ORDER_CONFIRMED,
            NotificationType::ORDER_PROCESSING,
            NotificationType::ORDER_SHIPPING,
            NotificationType::ORDER_COMPLETED,
            NotificationType::ORDER_FAILED,
            NotificationType::PAYMENT_PAID,
            NotificationType::PAYMENT_PARTIAL => 'order',

            // Thông báo khuyến mãi
            NotificationType::PROMOTION => 'promotion',

            // Thông báo hệ thống
            NotificationType::SYSTEM => 'system',

            default => 'system',
        };
    }
}
