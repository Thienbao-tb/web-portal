<?php

namespace App\Observers;

use App\Models\ErpOrder;
use App\Models\User;
use App\Enums\NotificationType;
use App\Services\Notification\NotificationService;
use App\Jobs\SendOrderNotificationJob;
use Illuminate\Support\Facades\Log;

class ErpOrderObserver
{
    protected $notificationService;

    public function __construct(NotificationService $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    /**
     * Handle the ErpOrder "created" event.
     */
    public function created(ErpOrder $erpOrder): void
    {
        // PUSH #2: Khi ERP order được tạo (pending)
        if ($erpOrder->sale_status === 'pending') {
            $this->sendOrderProcessingNotification($erpOrder);
        }
    }

    /**
     * Handle the ErpOrder "updated" event.
     */
    public function updated(ErpOrder $erpOrder): void
    {
        // Kiểm tra nếu sale_status thay đổi
        if ($erpOrder->isDirty('sale_status')) {
            $oldStatus = $erpOrder->getOriginal('sale_status');
            $newStatus = $erpOrder->sale_status;

            Log::info('ErpOrder sale status changed', [
                'erp_order_id' => $erpOrder->id,
                'reference_no' => $erpOrder->reference_no,
                'old_status' => $oldStatus,
                'new_status' => $newStatus,
            ]);

            // PUSH #3: Đang giao hàng
            if ($newStatus === 'delivering') {
                $this->sendOrderShippingNotification($erpOrder);
            }

            // Khi completed -> KHÔNG gửi notification, đợi payment update
            if ($newStatus === 'completed') {
                Log::info('Order completed, waiting for payment status update', [
                    'erp_order_id' => $erpOrder->id,
                    'payment_status' => $erpOrder->payment_status,
                ]);
                // KHÔNG GỬI NOTIFICATION Ở ĐÂY
            }

            // PUSH #5: Thất bại
            if ($newStatus === 'delivery_failed') {
                $this->sendOrderFailedNotification($erpOrder);
            }
        }

        // Kiểm tra nếu payment_status thay đổi
        if ($erpOrder->isDirty('payment_status')) {
            $oldPaymentStatus = $erpOrder->getOriginal('payment_status');
            $newPaymentStatus = $erpOrder->payment_status;

            Log::info('ErpOrder payment status changed', [
                'erp_order_id' => $erpOrder->id,
                'reference_no' => $erpOrder->reference_no,
                'old_payment_status' => $oldPaymentStatus,
                'new_payment_status' => $newPaymentStatus,
                'sale_status' => $erpOrder->sale_status,
            ]);

            // PUSH #4: Khi payment = paid VÀ đơn hàng đã completed
            // -> Gửi notification gộp: Giao hàng thành công + Đã thanh toán
            if ($newPaymentStatus === 'paid' && $erpOrder->sale_status === 'completed') {
                $this->sendOrderCompletedWithPaymentNotification($erpOrder);
            }
            // Trường hợp thanh toán trước khi giao hàng (không phải COD)
            else if ($newPaymentStatus === 'paid' && $erpOrder->sale_status !== 'completed') {
                $this->sendPaymentPaidNotification($erpOrder);
            }
            // Thanh toán một phần
            else if ($newPaymentStatus === 'partial') {
                $this->sendPaymentPartialNotification($erpOrder);
            }
        }
    }


    /**
     * PUSH #2: Đơn hàng đang xử lý
     */
    protected function sendOrderProcessingNotification(ErpOrder $erpOrder): void
    {
        $this->sendNotification($erpOrder, NotificationType::ORDER_PROCESSING);
    }

    /**
     * PUSH #3: Đơn hàng đang vận chuyển
     */
    protected function sendOrderShippingNotification(ErpOrder $erpOrder): void
    {
        $this->sendNotification($erpOrder, NotificationType::ORDER_SHIPPING);
    }

    /**
     * PUSH #4: Đơn hàng hoàn thành + Đã thanh toán (GỘP)
     * -> Chỉ gửi khi payment_status = paid
     */
    protected function sendOrderCompletedWithPaymentNotification(ErpOrder $erpOrder): void
    {
        $this->sendNotification($erpOrder, NotificationType::ORDER_COMPLETED);
    }

    /**
     * PUSH #5: Đơn hàng thất bại
     */
    protected function sendOrderFailedNotification(ErpOrder $erpOrder): void
    {
        $this->sendNotification($erpOrder, NotificationType::ORDER_FAILED);
    }

    /**
     * PUSH: Thanh toán đầy đủ (trường hợp thanh toán trước khi giao hàng)
     */
    protected function sendPaymentPaidNotification(ErpOrder $erpOrder): void
    {
        $this->sendNotification($erpOrder, NotificationType::PAYMENT_PAID);
    }

    /**
     * PUSH: Thanh toán một phần
     */
    protected function sendPaymentPartialNotification(ErpOrder $erpOrder): void
    {
        $this->sendNotification($erpOrder, NotificationType::PAYMENT_PARTIAL);
    }

    /**
     * Helper: Gửi notification
     */
    protected function sendNotification(ErpOrder $erpOrder, NotificationType $type): void
    {
        try {
            // Lấy user từ erp order
            $user = $this->getUserFromErpOrder($erpOrder);

            if (!$user) {
                Log::warning('User not found for ERP order', [
                    'erp_order_id' => $erpOrder->id,
                    'customer_id' => $erpOrder->customer_id,
                ]);
                return;
            }

            // Tạo notification
            $notification = $this->notificationService->createOrderNotification(
                $user->id,
                $type,
                [
                    'order_id' => $erpOrder->id,
                    'reference_no' => $erpOrder->reference_no,
                    'customer_order_id' => $erpOrder->customer_order_id,
                    'paid_amount' => $erpOrder->paid, // Số tiền đã thanh toán
                    'grand_total' => $erpOrder->grand_total, // Tổng tiền
                    'payment_status' => $erpOrder->payment_status, // Trạng thái thanh toán
                    'order_type' => 'erp', // Loại đơn hàng
                ]
            );

            // Dispatch job để gửi notification
            SendOrderNotificationJob::dispatch($notification, $user->id);

            Log::info('ERP order notification dispatched', [
                'type' => $type->value,
                'notification_id' => $notification->id,
                'erp_order_id' => $erpOrder->id,
                'user_id' => $user->id,
                'sale_status' => $erpOrder->sale_status,
                'payment_status' => $erpOrder->payment_status,
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to send ERP order notification', [
                'type' => $type->value,
                'erp_order_id' => $erpOrder->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Lấy User từ ErpOrder
     */
    protected function getUserFromErpOrder(ErpOrder $erpOrder): ?User
    {
        // Tìm user qua customer_id
        return User::where('id_customer', $erpOrder->customer_id)
            ->where('type', 2) // type = 2 là customer
            ->where('status', 1) // active
            ->first();
    }
}
