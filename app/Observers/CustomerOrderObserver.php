<?php

namespace App\Observers;

use App\Models\CustomerOrder;
use App\Models\User;
use App\Enums\NotificationType;
use App\Services\Notification\NotificationService;
use App\Jobs\SendOrderNotificationJob;
use Illuminate\Support\Facades\Log;

class CustomerOrderObserver
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the CustomerOrder "updated" event.
     */
    public function updated(CustomerOrder $customerOrder): void
    {
        // Kiểm tra nếu sync_status thay đổi
        if ($customerOrder->isDirty('sync_status')) {
            $oldStatus = $customerOrder->getOriginal('sync_status');
            $newStatus = $customerOrder->sync_status;

            Log::info('🔄 CustomerOrder status changed', [
                'order_id' => $customerOrder->id,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);

            // ✅ GỬI KHI ĐẾN TRẠNG THÁI COMPLETED (từ bất kỳ status nào)
            if ($newStatus === CustomerOrder::STATUS_COMPLETED) {
                // Kiểm tra xem đã từng ở completed chưa
                $wasCompleted = $oldStatus === CustomerOrder::STATUS_COMPLETED;

                if (!$wasCompleted) {
                    Log::info('✅ Triggering order confirmed notification', [
                        'order_id' => $customerOrder->id,
                        'old_status' => $oldStatus,
                    ]);

                    $this->sendOrderConfirmedNotification($customerOrder);
                } else {
                    Log::info('⏭️ Skip notification - already completed', [
                        'order_id' => $customerOrder->id,
                    ]);
                }
            }
        }
    }

    /**
     * Gửi notification: Đơn hàng đã được xác nhận
     */
    protected function sendOrderConfirmedNotification(CustomerOrder $customerOrder): void
    {
        try {
            // Lấy user từ customer
            $user = $this->getUserFromCustomerOrder($customerOrder);

            if (!$user) {
                Log::warning('User not found for customer order', [
                    'customer_order_id' => $customerOrder->id,
                    'customer_id' => $customerOrder->customer_id,
                ]);
                return;
            }

            // Tạo notification
            $notification = $this->notificationService->createOrderNotification(
                $user->id,
                NotificationType::ORDER_CONFIRMED,
                [
                    // 'customer_order_id' => $customerOrder->id,
                    'order_id' => $customerOrder->id,
                    'reference_no' => $customerOrder->erp_reference_no ?? "#{$customerOrder->id}",
                    'order_type' => 'customer',
                ]
            );

            // Dispatch job để gửi notification
            SendOrderNotificationJob::dispatch($notification, $user->id);

            Log::info('Order confirmed notification dispatched', [
                'notification_id' => $notification->id,
                'customer_order_id' => $customerOrder->id,
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send order confirmed notification', [
                'customer_order_id' => $customerOrder->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Lấy User từ CustomerOrder
     */
    protected function getUserFromCustomerOrder(CustomerOrder $customerOrder): ?User
    {
        // Tìm user qua customer_id
        return User::where('id_customer', $customerOrder->customer_id)
            ->where('type', 2) // type = 2 là customer
            ->where('status', 1) // active
            ->first();
    }
}
