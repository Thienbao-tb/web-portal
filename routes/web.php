<?php
// web.php
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\API\Orders\OrdersToErpController;
use Illuminate\Support\Facades\Log;

include 'public.php'; // trang landing page
include 'auth.php';
include 'customer.php';
include 'admin.php';


// Route::get('/', function () {
//     if (auth()->check()) {
//         $type = (int) auth()->user()->type;

//         if ($type === 1) {
//             return redirect()->route('admin.dashboard');
//         }

//         if ($type === 2) {
//             return redirect()->route('customer.dashboard');
//         }
//     }
//     return view('public.home');
// })->name('home');


Route::get('/', function () {
    if (Auth::check()) {
        $type = (int) Auth::user()->type;

        if ($type === 1) {
            return redirect()->route('admin.dashboard');
        }

        if ($type === 2) {
            return redirect()->route('customer.dashboard');
        }
    }
    return redirect()->route('login');
})->name('home');

// Route cron sync orders
Route::get('/cron/sync-orders', function () {
    // Bảo mật bằng secret key
    $secret = request('secret');
    $expectedSecret = env('CRON_SECRET', 'kimdopharma-2024-secret');

    if ($secret !== $expectedSecret) {
        abort(403, 'Unauthorized - Invalid secret key');
    }

    try {
        $service = app(OrdersToErpController::class);
        $result = $service->syncPendingOrdersToERP();

        return response()->json([
            'status' => 'success',
            'timestamp' => now()->toDateTimeString(),
            'data' => $result
        ]);
    } catch (\Exception $e) {
        Log::error("Cron sync error: " . $e->getMessage());

        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage(),
            'timestamp' => now()->toDateTimeString()
        ], 500);
    }
})->name('cron.sync-orders');












use App\Services\Notification\FCMService;

Route::get('/test-fcm', function () {
    $fcmService = app(FCMService::class);

    // Token cứng để test
    $deviceToken = 'eWltCIwRTJezaD6BEDbirj:APA91bH7zGKK7jpVu-mR6WX6J3Urv1t3FqbqvfEl1YjJDQ5j2cqv1bjPkkTolggEvz3vks6mX6M9X7ZioyhJekVXfTk6ZMs3AeJcora7O40BCDcFRKMNVFc';

    $result = $fcmService->sendToDevice(
        $deviceToken,
        'Test Notification',
        'Đây là test push notification từ server',
        [
            'test' => 'true',
            'order_id' => '123',
            'type' => 'test'
        ]
    );

    return response()->json($result);
});


// Test thông báo cho CustomerOrder và ErpOrder
use App\Models\CustomerOrder;
use App\Models\DeviceToken;
use App\Models\User;

Route::get('/test-customer-order-notification', function () {
    // 1. Lấy hoặc tạo user customer
    $user = User::where('type', 2)->first();

    if (!$user) {
        return response()->json(['error' => 'No customer user found']);
    }

    // 2. Đảm bảo user có device token
    DeviceToken::updateOrCreate(
        [
            'user_id' => $user->id,
            'device_token' => 'eWltCIwRTJezaD6BEDbirj:APA91bH7zGKK7jpVu-mR6WX6J3Urv1t3FqbqvfEl1YjJDQ5j2cqv1bjPkkTolggEvz3vks6mX6M9X7ZioyhJekVXfTk6ZMs3AeJcora7O40BCDcFRKMNVFc',
        ],
        [
            'device_type' => 'android',
            'last_used_at' => now(),
        ]
    );

    // 3. Tạo customer order
    $customerOrder = CustomerOrder::create([
        'customer_id' => $user->id_customer,
        'warehouse_id' => 1,
        'sync_status' => 'pending',
        'scheduled_sync_at' => now()->addMinutes(5),
    ]);

    // 4. Update status thành completed (giả lập sau 5 phút)
    // Observer sẽ tự động trigger gửi notification
    $customerOrder->update([
        'sync_status' => 'completed',
        'erp_reference_no' => 'TEST-' . $customerOrder->id,
    ]);

    return response()->json([
        'message' => 'CustomerOrder created and updated to completed',
        'order_id' => $customerOrder->id,
        'user_id' => $user->id,
        'note' => 'Check your phone for notification! Also check jobs table and notification_logs'
    ]);
});

use App\Models\ErpOrder;

Route::get('/test-erp-order-notification', function () {
    // 1. Lấy user customer
    $user = User::where('type', 2)->first();

    if (!$user) {
        return response()->json(['error' => 'No customer user found']);
    }

    // 2. Tạo ERP Order với sale_status = pending → PUSH #2 (Đang xử lý)
    $erpOrder = ErpOrder::create([
        'id' => rand(100000, 999999),
        'customer_id' => $user->id_customer,
        'reference_no' => 'ERP-TEST-' . time(),
        'date' => now(),
        'customer_name' => $user->CustomerProfile->name ?? 'Test Customer',
        'warehouse_id' => 1,
        'sale_status' => 'pending', // PUSH #2: Đang xử lý
        'payment_status' => 'chuathanhtoan',
        'grand_total' => 1000000,
        'synced_at' => now(),
    ]);

    sleep(3);

    // 3. Update sale_status = delivering → PUSH #3 (Đang giao hàng)
    $erpOrder->update(['sale_status' => 'delivering']);

    sleep(3);

    // 4. Update sale_status = completed VÀ payment_status = paid → PUSH #4 (Giao thành công + Đã thanh toán)
    $erpOrder->update([
        'sale_status' => 'completed',
        'payment_status' => 'paid',
        'paid' => 1000000,
    ]);

    return response()->json([
        'message' => 'ErpOrder created and updated through statuses',
        'erp_order_id' => $erpOrder->id,
        'reference_no' => $erpOrder->reference_no,
        'user_id' => $user->id,
        'statuses_flow' => [
            '1. sale_status = pending' => 'PUSH #2: Đang xử lý',
            '2. sale_status = delivering' => 'PUSH #3: Đang giao hàng',
            '3. sale_status = completed + payment_status = paid' => 'PUSH #4: Giao thành công',
        ],
        'note' => 'You should receive 3 notifications. Check your phone!'
    ]);
});
