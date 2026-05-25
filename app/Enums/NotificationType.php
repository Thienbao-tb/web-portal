<?php

namespace App\Enums;

enum NotificationType: string
{
    // Đơn hàng
    case ORDER_CONFIRMED = 'order_confirmed'; // Đơn hàng đã được xác nhận
    case ORDER_PROCESSING = 'order_processing'; // Đang xử lý (pending)
    case ORDER_SHIPPING = 'order_shipping';
    case ORDER_COMPLETED = 'order_completed';
    case ORDER_FAILED = 'order_failed';

        //Thanh toán
    case PAYMENT_PAID = 'payment_paid'; // Đã thanh toán
    case PAYMENT_PARTIAL = 'payment_partial'; // Thanh toán một phần

        // Khác
    case SYSTEM = 'system';
    case PROMOTION = 'promotion';
}
