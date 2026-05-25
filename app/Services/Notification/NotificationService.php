<?php

namespace App\Services\Notification;

use App\Models\Notification;
use App\Models\NotificationLog;
use App\Models\NotificationSetting;
use App\Models\User;
use App\Enums\NotificationType;
use App\Enums\NotificationStatus;
use Illuminate\Support\Facades\Log;
use Exception;

class NotificationService
{
    protected $fcmService;

    public function __construct(FCMService $fcmService)
    {
        $this->fcmService = $fcmService;
    }

    /**
     * Kiểm tra user có cho phép nhận notification type này không
     *
     * @param int $userId
     * @param NotificationType $type
     * @return bool
     */
    public function canSendToUser(int $userId, NotificationType $type): bool
    {
        // Lấy settings của user
        $settings = NotificationSetting::where('customer_id', $userId)->first();

        // Nếu chưa có settings -> mặc định cho phép gửi
        if (!$settings) {
            return true;
        }

        return $settings->canSendNotificationType($type);
    }

    /**
     * Tạo notification cho đơn hàng
     *
     * @param int $userId
     * @param NotificationType $type
     * @param array $orderData ['order_id', 'reference_no', 'total', ...]
     * @return Notification
     */
    public function createOrderNotification($userId, NotificationType $type, array $orderData)
    {
        $messages = $this->getNotificationMessages($type, $orderData);

        return Notification::create([
            'customer_id' => $userId,
            'type' => $type,
            'title' => $messages['title'],
            'body' => $messages['body'],
            'data' => [
                'order_id' => $orderData['order_id'] ?? null,
                'reference_no' => $orderData['reference_no'] ?? null,
                'customer_order_id' => $orderData['customer_order_id'] ?? null,
                'order_type' => $orderData['order_type'] ?? 'erp',
            ],
            'action_type' => 'open_order_detail',
            'action_data' => [
                'order_id' => $orderData['order_id'] ?? null,
            ],
            'target_type' => 'user',
            'status' => NotificationStatus::PENDING,
            'scheduled_at' => now(),
        ]);
    }

    /**
     * Gửi notification đến user
     *
     * @param Notification $notification
     * @param User $user
     * @return array
     */
    public function sendToUser(Notification $notification, User $user)
    {
        // Kiểm tra user settings trước khi gửi
        if (!$this->canSendToUser($user->id, $notification->type)) {
            Log::info('Notification blocked by user settings', [
                'notification_id' => $notification->id,
                'user_id' => $user->id,
                'type' => $notification->type->value,
            ]);

            // Đánh dấu notification là đã bị chặn bởi settings
            $notification->update(['status' => NotificationStatus::BLOCKED]);

            return [
                'success' => false,
                'message' => 'Notification blocked by user settings',
                'blocked_by_settings' => true,
            ];
        }

        // Lấy tất cả device tokens active của user
        $deviceTokens = $user->activeDeviceTokens()->get();

        if ($deviceTokens->isEmpty()) {
            Log::warning('No active device tokens for user', ['user_id' => $user->id]);
            return [
                'success' => false,
                'message' => 'No active device tokens',
            ];
        }

        $results = [
            'success_count' => 0,
            'failure_count' => 0,
            'logs' => []
        ];

        foreach ($deviceTokens as $deviceToken) {
            $result = $this->sendToDevice($notification, $user, $deviceToken);

            if ($result['success']) {
                $results['success_count']++;
            } else {
                $results['failure_count']++;
            }

            $results['logs'][] = $result;
        }

        // Update notification status
        if ($results['success_count'] > 0) {
            $notification->markAsSent();
        } else {
            $notification->markAsFailed();
        }

        return $results;
    }

    /**
     * Gửi notification đến 1 device token
     *
     * @param Notification $notification
     * @param User $user
     * @param $deviceToken
     * @return array
     */
    protected function sendToDevice(Notification $notification, User $user, $deviceToken)
    {
        try {
            // Gửi qua FCM
            $result = $this->fcmService->sendToDevice(
                $deviceToken->device_token,
                $notification->title,
                $notification->body,
                array_merge($notification->data ?? [], [
                    'notification_id' => $notification->id,
                    'type' => $notification->type->value,
                ])
            );

            // ✅ Convert error thành string TRƯỚC KHI lưu vào database
            $errorMessage = null;
            if (!$result['success'] && isset($result['error'])) {
                if (is_array($result['error']) || is_object($result['error'])) {
                    $errorMessage = json_encode($result['error']);
                } else {
                    $errorMessage = (string) $result['error'];
                }
            }

            // Tạo log
            $log = NotificationLog::create([
                'notification_id' => $notification->id,
                'user_id' => $user->id,
                'device_token_id' => $deviceToken->id,
                'status' => $result['success'] ? NotificationStatus::SENT : NotificationStatus::FAILED,
                'error_message' => $errorMessage,  // ✅ Đã là string
                'sent_at' => $result['success'] ? now() : null,
            ]);

            // Update last used
            if ($result['success']) {
                $deviceToken->updateLastUsed();
            }

            return [
                'success' => $result['success'],
                'log_id' => $log->id,
                'device_token_id' => $deviceToken->id,
                'error' => $result['error'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('Error sending notification to device', [
                'notification_id' => $notification->id,
                'device_token_id' => $deviceToken->id,
                'error' => $e->getMessage(),
            ]);

            // Tạo failed log
            NotificationLog::create([
                'notification_id' => $notification->id,
                'user_id' => $user->id,
                'device_token_id' => $deviceToken->id,
                'status' => NotificationStatus::FAILED,
                'error_message' => $e->getMessage(),  // Exception message đã là string
            ]);

            return [
                'success' => false,
                'device_token_id' => $deviceToken->id,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Get notification messages theo type
     *
     * @param NotificationType $type
     * @param array $orderData
     * @return array
     */
    protected function getNotificationMessages(NotificationType $type, array $orderData)
    {
        $referenceNo = $orderData['reference_no'] ?? 'N/A';
        $paidAmount = $orderData['paid_amount'] ?? 0;
        $grandTotal = $orderData['grand_total'] ?? 0;
        $paymentStatus = $orderData['payment_status'] ?? null;

        return match ($type) {
            NotificationType::ORDER_CONFIRMED => [
                'title' => 'Đơn hàng đã được xác nhận',
                'body' => "Đơn hàng #{$referenceNo} của bạn đã được xác nhận và đang chờ xử lý.",
            ],
            NotificationType::ORDER_PROCESSING => [
                'title' => 'Đơn hàng đang xử lý',
                'body' => "Đơn hàng #{$referenceNo} đang được chuẩn bị và đóng gói.",
            ],
            NotificationType::ORDER_SHIPPING => [
                'title' => 'Đơn hàng đang giao',
                'body' => "Đơn hàng #{$referenceNo} đang trên đường giao đến bạn.",
            ],
            NotificationType::ORDER_COMPLETED => [
                'title' => '🎉 Giao hàng thành công',
                'body' => "Đơn hàng #{$referenceNo} đã được giao thành công và đã thanh toán " . number_format($paidAmount) . "đ. Cảm ơn bạn đã mua hàng!",
            ],
            NotificationType::ORDER_FAILED => [
                'title' => 'Đơn hàng thất bại',
                'body' => "Đơn hàng #{$referenceNo} giao không thành công. Vui lòng liên hệ hỗ trợ.",
            ],

            NotificationType::PAYMENT_PAID => [
                'title' => 'Thanh toán thành công',
                'body' => "Đơn hàng #{$referenceNo} đã được thanh toán đầy đủ " . number_format($paidAmount) . "đ.",
            ],

            NotificationType::PAYMENT_PARTIAL => [
                'title' => 'Thanh toán một phần',
                'body' => "Đơn hàng #{$referenceNo} đã thanh toán " . number_format($paidAmount) . "đ/" . number_format($grandTotal) . "đ",
            ],
            default => [
                'title' => 'Thông báo',
                'body' => 'Bạn có thông báo mới.',
            ],
        };
    }
}
