<?php

use App\Http\Controllers\API\UsersErp\UserAPIController;
use App\Http\Controllers\Admin\PromotionSyncController;
use App\Http\Controllers\API\PromotionController;
use App\Http\Controllers\API\Auth\AuthApiController;
use App\Http\Controllers\API\Feedback\FeedbackApiController;
use App\Http\Controllers\API\Cart\CartAPIController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\API\Orders\OrdersToErpController;
use App\Http\Controllers\API\Orders\OrderApiController;
use App\Http\Controllers\API\Notification\NotificationApiController;
use App\Http\Controllers\API\Notification\NotificationSettingApiController;
use App\Http\Controllers\API\SyncCustomer\SyncCustomerController;
use App\Http\Controllers\Customer\ProductController;
use App\Http\Controllers\Customer\OrderController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\API\Location\LocationController;
use App\Http\Controllers\API\PromotionText\PromotionTextController;
use App\Http\Controllers\Admin\ProductSyncController;
use Illuminate\Support\Facades\Route;

// Forgot Password API cho web và app tránh bị lỗi csrf
Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('api.password.request');
Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])->name('api.password.email');

// Reset Password API
Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])->name('api.password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('api.password.update');

Route::post('/users/from-erp', [UserAPIController::class, 'storeCustomerFromErp'])
    ->name('users.fromErp');

//Đồng bộ khuyến mãi và  api lấy khuyến mãi cho 2 app
Route::post('/promotions/sync', [PromotionSyncController::class, 'sync']);
Route::get('/promotions', [PromotionController::class, 'index']);

// API Khuyến mãi text (bảng promotions)
Route::get('/promotion-text', [PromotionTextController::class, 'index']);
Route::get('/promotion-text/{id}', [PromotionTextController::class, 'show']);

// API dia chi
Route::get('/locations/provinces', [LocationController::class, 'getProvinces']);
Route::get('/locations/wards', [LocationController::class, 'getWardsByParent']);

// API lấy sản phẩm ẩn trên app
Route::get('/products', [ProductSyncController::class, 'getProducts']);


// Cart API for Web (Requires web authentication - session)
Route::middleware(['web', 'auth'])->prefix('web/cart')->group(function () {
    Route::get('/', [CartController::class, 'getCart']);
    Route::get('/count', [CartController::class, 'getCartCount']);

    // Thao tác với items
    Route::post('/items/add', [CartController::class, 'addItem']);
    Route::post('/items/{id}/update', [CartController::class, 'updateItem']);
    Route::post('/items/{id}/remove', [CartController::class, 'removeItem']);

    // Quản lý giỏ hàng
    Route::post('/clear', [CartController::class, 'clearCart']);
    Route::post('/items/{id}/toggle-select', [CartController::class, 'toggleSelection']);
    Route::post('/items/toggle-select-all', [CartController::class, 'toggleAllSelection']);

    // Checkout
    Route::post('/checkout', [CartController::class, 'checkout']);
    Route::get('/history', [CartController::class, 'checkoutHistory']);
});

// Products API for Web
Route::middleware(['web', 'auth'])->prefix('web')->group(function () {
    Route::get('/products', [ProductController::class, 'getProductsApi']);
});

Route::prefix('web/orders')->group(function () {

    // Tạo đơn hàng mới từ App khách
    Route::post('/create', [OrdersToErpController::class, 'createOrder']);

    // Sửa đơn hàng (chỉ khi chưa sync lên ERP)
    Route::post('/{customerOrderId}', [OrdersToErpController::class, 'updateOrder']);

    // Hủy đơn hàng (chỉ khi chưa sync lên ERP)
    Route::post('/{customerOrderId}/cancel', [OrdersToErpController::class, 'cancelOrder']);

    //Lấy danh sách đơn hàng
    Route::get('/unified-orders', [OrderApiController::class, 'orders_list']);
    Route::get('/detail', [OrderApiController::class, 'order_detail']);

    // Lấy danh sách đơn hàng theo trạng thái (thành công/thất bại)
    Route::get('/orders-by-status', [OrderApiController::class, 'getOrdersByStatus']);

    // Lấy chi tiết đơn hàng ERP theo ID
    Route::get('/erp-detail', [OrderApiController::class, 'getErpOrderDetailById']);

    //Lấy thông tin công nợ
    Route::get('/customer-debt', [OrderApiController::class, 'getCustomerDebt']);
    // Tab theo ngày
    Route::get('/orderbyday', [OrderApiController::class, 'getOrderByDay']);
    // Tab hóa đơn / công nợ
    Route::get('/invoice', [OrderApiController::class, 'invoice']);
    Route::get('/', [OrderApiController::class, 'getOrder']);
});

// Temp Order Edit API for Web
Route::middleware(['web', 'auth'])->prefix('web/orders')->group(function () {
    Route::post('/temp/{id}/update', [OrderController::class, 'updateTempOrder']);
});



// Đăng nhập app khách hàng
Route::prefix('auth')->group(function () {
    // Đăng ký tài khoản khách hàng
    Route::post('register', [AuthApiController::class, 'register']);

    // Đăng nhập bằng số điện thoại
    Route::post('login', [AuthApiController::class, 'login']);

    // Đăng nhập bằng username (backup)
    // Route::post('login-username', [AuthApiController::class, 'loginByUsername']);
});


Route::middleware('auth:sanctum')->group(function () {

    Route::prefix('auth')->group(function () {
        // Đăng xuất
        Route::post('logout', [AuthApiController::class, 'logout']);

        // Đăng xuất tất cả thiết bị
        Route::post('logout-all', [AuthApiController::class, 'logoutAll']);

        // Lấy thông tin user hiện tại
        Route::get('me', [AuthApiController::class, 'me']);

        // Đổi mật khẩu
        Route::post('change-password', [AuthApiController::class, 'changePassword']);

        // Quản lý thiết bị
        Route::get('devices', [AuthApiController::class, 'devices']);
        Route::post('revoke-device', [AuthApiController::class, 'revokeDevice']);

        // Quản lý device token (FCM)
        Route::post('device-token/update', [AuthApiController::class, 'updateDeviceToken']);
        Route::post('device-token/remove', [AuthApiController::class, 'removeDeviceToken']);
        Route::get('device-tokens', [AuthApiController::class, 'getDeviceTokens']);
    });

    // Feedback routes
    Route::prefix('feedback')->group(function () {
        // Danh sách chủ đề và trạng thái
        // Route::get('subjects', [FeedbackApiController::class, 'getSubjects']);
        // Route::get('statuses', [FeedbackApiController::class, 'getStatuses']);

        // CRUD góp ý
        // Route::get('/', [FeedbackApiController::class, 'index']);
        Route::post('/', [FeedbackApiController::class, 'store']);
        // Route::get('/{id}', [FeedbackApiController::class, 'show']);
        // Route::delete('/{id}', [FeedbackApiController::class, 'destroy']);
    });

    Route::prefix('cart')->group(function () {
        Route::get('/', [CartAPIController::class, 'getCart']);
        Route::get('/count', [CartAPIController::class, 'getCartCount']);

        // Thao tác với items
        Route::post('/items/add', [CartAPIController::class, 'addItem']); // Thêm /add cho rõ
        Route::post('/items/{id}/update', [CartAPIController::class, 'updateItem']); // Thêm /update
        Route::post('/items/update-bulk', [CartAPIController::class, 'updateItems']); // Đổi tên
        Route::post('/items/{id}/remove', [CartAPIController::class, 'removeItem']); // Thêm /remove
        Route::post('/items/remove-bulk', [CartAPIController::class, 'removeItems']);

        // Quản lý giỏ hàng
        Route::post('/clear', [CartAPIController::class, 'clearCart']);
        Route::post('/items/{id}/toggle-select', [CartAPIController::class, 'toggleItemSelection']);
        Route::post('/items/toggle-select-all', [CartAPIController::class, 'toggleAllSelection']);

        Route::get('/validate', [CartAPIController::class, 'validateCart']);

        // Checkout
        Route::post('/checkout', [CartAPIController::class, 'checkout']);
        Route::get('/history', [CartAPIController::class, 'getCheckoutHistory']);
    });

    // Orders API - Đơn hàng (App khách -> Middleware -> ERP)
    Route::prefix('orders')->group(function () {

        // Tạo đơn hàng mới từ App khách
        Route::post('/create', [OrdersToErpController::class, 'createOrder']);

        // Sửa đơn hàng (chỉ khi chưa sync lên ERP)
        Route::post('/{customerOrderId}', [OrdersToErpController::class, 'updateOrder']);

        // Hủy đơn hàng (chỉ khi chưa sync lên ERP)
        Route::post('/{customerOrderId}/cancel', [OrdersToErpController::class, 'cancelOrder']);

        //Lấy danh sách đơn hàng
        Route::get('/unified-orders', [OrderApiController::class, 'orders_list']);
        Route::get('/detail', [OrderApiController::class, 'order_detail']);

        // Lấy danh sách đơn hàng theo trạng thái (thành công/thất bại)
        Route::get('/orders-by-status', [OrderApiController::class, 'getOrdersByStatus']);

        // Lấy chi tiết đơn hàng ERP theo ID
        Route::get('/erp-detail', [OrderApiController::class, 'getErpOrderDetailById']);

        //Lấy thông tin công nợ
        Route::get('/customer-debt', [OrderApiController::class, 'getCustomerDebt']);
        // Tab theo ngày
        Route::get('/orderbyday', [OrderApiController::class, 'getOrderByDay']);
        // Tab hóa đơn / công nợ
        Route::get('/invoice', [OrderApiController::class, 'invoice']);
        Route::get('/', [OrderApiController::class, 'getOrder']);
    });

    Route::prefix('notifications')->group(function () {

        Route::get('/settings', [NotificationSettingApiController::class, 'index']);
        Route::post('/settings', [NotificationSettingApiController::class, 'update']);
        Route::post('/settings/toggle', [NotificationSettingApiController::class, 'togglePush']);

        Route::get('/unread/count', [NotificationApiController::class, 'countUnread']);
        Route::get('/unread/list', [NotificationApiController::class, 'getUnread']);

        Route::post('/read/all', [NotificationApiController::class, 'markAllAsRead']);
        Route::post('/delete/all-read', [NotificationApiController::class, 'deleteAllRead']);

        Route::get('/filter/{type}', [NotificationApiController::class, 'filterByType']);

        Route::get('/', [NotificationApiController::class, 'index']);
        Route::post('/create', [NotificationApiController::class, 'store']);

        Route::get('/{id}', [NotificationApiController::class, 'show']);
        Route::post('/{id}/read', [NotificationApiController::class, 'markAsRead']);
        Route::post('/{id}/delete', [NotificationApiController::class, 'delete']);
    });
});

// ============================================================
// ERP Webhook API - Nhận dữ liệu từ ERP (bảo vệ bằng secret key)
// ============================================================
// Route::prefix('erp')->middleware('erp.webhook')->group(function () {
//     // ERP gửi đơn hàng hoàn chỉnh về
//     Route::post('/orders/webhook', [OrdersToErpController::class, 'syncOrdersFromERP'])
//         ->name('erp.orders.webhook');
// });

// Route::post('/erp/orders/webhook', [OrdersToErpController::class, 'syncOrdersFromERP'])
//     ->name('erp.orders.webhook');
Route::post('/erp/orders/webhook', [OrdersToErpController::class, 'receiveERPWebhook'])
    ->name('erp.orders.webhook');

// ============================================================
// ERP Webhook API - Customer Account Sync
// ============================================================
use App\Http\Controllers\API\Webhook\CustomerAccountWebhookController;

Route::post('/erp/customer_account', [CustomerAccountWebhookController::class, 'handle'])
    ->middleware(['webhook.signature', 'throttle:webhook'])
    ->name('erp.customer-account.webhook');


// Internal API - Dành cho Cronjob/Scheduler (cần bảo vệ bằng API key)
Route::prefix('internal')->middleware('api.key')->group(function () {
    // Cronjob: Đẩy đơn hàng pending lên ERP
    Route::post('/orders/sync-to-erp', [OrdersToErpController::class, 'syncPendingOrdersToERP'])
        ->name('internal.orders.sync-to-erp');
});

Route::post('/erp/orders/status-update', [OrdersToErpController::class, 'updateOrderStatus'])
    ->name('erp.orders.status-update');

Route::post('/erp/orders/payment-update', [OrdersToErpController::class, 'updateOrderPaymentStatus'])
    ->name('erp.orders.payment-update');




// =====================================================
// Sync Customer API - Đồng bộ customers từ hệ thống ERP
// =====================================================
Route::prefix('sync/customers')->middleware('sync.api.key')->group(function () {
    // API chính để đồng bộ (create, update, delete, bulk_sync)
    Route::post('/', [SyncCustomerController::class, 'sync'])
        ->name('sync.customers');

    // API đồng bộ toàn bộ (xóa hết và import lại)
    Route::post('/full-sync', [SyncCustomerController::class, 'fullSync'])
        ->name('sync.customers.full');

    // API lấy danh sách customers (để kiểm tra)
    Route::get('/', [SyncCustomerController::class, 'getCustomers'])
        ->name('sync.customers.list');

    // API lấy chi tiết một customer
    Route::get('/{id}', [SyncCustomerController::class, 'getCustomer'])
        ->name('sync.customers.show');

    // =====================================================
    // Sync từ ERP
    // =====================================================

    // Đồng bộ lần đầu từ ERP - lấy toàn bộ customers
    Route::post('/erp/initial-sync', [SyncCustomerController::class, 'initialSyncFromErp'])
        ->name('sync.customers.erp.initial');

    // Đồng bộ incremental - chỉ lấy customers thay đổi từ lần sync cuối
    Route::post('/erp/incremental-sync', [SyncCustomerController::class, 'incrementalSyncFromErp'])
        ->name('sync.customers.erp.incremental');

    // Lấy thống kê từ ERP để so sánh với local
    Route::get('/erp/stats', [SyncCustomerController::class, 'getErpStats'])
        ->name('sync.customers.erp.stats');

    // Debug: Test lấy data từ ERP để xem cấu trúc
    Route::get('/erp/debug', [SyncCustomerController::class, 'debugErpData'])
        ->name('sync.customers.erp.debug');
});
