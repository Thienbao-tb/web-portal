<?php

namespace App\Http\Controllers\API\Orders;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CustomerOrder;
use App\Models\CustomerOrderItem;
use App\Models\ErpOrder;
use App\Models\ErpOrderItem;
use App\Models\ErpOrderPromotion;
use App\Models\ErpPromotionGift;
use App\Models\SyncLogErp;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Models\AuditLog;

class OrdersToErpController extends Controller
{
    /**
     * API: Nhận đơn hàng từ App khách
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function createOrder(Request $request)
    {
        Log::info('=== [createOrder] START ===', [
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'raw_input' => $request->all()
        ]);

        // ✅ FIX 1: Thêm validation cho product_name
        $validated = $request->validate([
            'warehouse_id' => 'required|integer',
            'customer_id' => 'required|integer',
            'sales_user_id' => 'nullable|integer',
            'note' => 'nullable|string',
            'payment_method' => 'nullable|string',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|integer',
            'products.*.product_code' => 'nullable|string',
            'products.*.product_name' => 'required|string',
            'products.*.product_unit_code' => 'nullable|string',
            'products.*.quantity' => 'required|numeric|min:0.0001',
            'products.*.unit_price' => 'required|numeric|min:0',
        ]);

        $scheduledTime = $this->calculateScheduledTime();

        Log::info('[createOrder] Validated data', [
            'warehouse_id' => $validated['warehouse_id'],
            'customer_id' => $validated['customer_id'],
            'products_count' => count($validated['products']),
            'scheduled_time' => $scheduledTime
        ]);

        DB::beginTransaction();
        try {
            // Lưu đơn hàng bằng Model
            $customerOrder = CustomerOrder::create([
                'warehouse_id' => $validated['warehouse_id'],
                'customer_id' => $validated['customer_id'],
                'sales_user_id' => $validated['sales_user_id'] ?? null,
                'note' => $validated['note'] ?? '',
                'sync_status' => CustomerOrder::STATUS_PENDING,
                'sync_attempts' => 0,
                'max_sync_attempts' => 5,
                'scheduled_sync_at' => $scheduledTime,
            ]);

            Log::info('[createOrder] CustomerOrder created', [
                'order_id' => $customerOrder->id,
                'customer_id' => $customerOrder->customer_id,
                'warehouse_id' => $customerOrder->warehouse_id
            ]);

            // ✅ FIX 2: Thêm unit_price vào items
            foreach ($validated['products'] as $product) {
                $customerOrder->items()->create([
                    'product_id' => $product['product_id'],
                    'product_code' => $product['product_code'] ?? null,
                    'product_name' => $product['product_name'],    // ✅ ĐÃ CÓ
                    'product_unit_code' => $product['product_unit_code'] ?? null,
                    'quantity' => $product['quantity'],
                    'unit_price' => $product['unit_price'],        // ✅ THÊM
                    'created_at' => time()
                ]);
            }

            DB::commit();

            Log::info('[createOrder] SUCCESS - Order committed', [
                'order_id' => $customerOrder->id,
                'items_count' => $customerOrder->items()->count()
            ]);

            AuditLog::create([
                'user_id' => null,
                'customer_id' => $customerOrder->customer_id,
                'action' => 'create',
                'table_name' => 'customer_orders',
                'record_id' => $customerOrder->id,
                'old_data' => null,
                'new_data' => [
                    'order' => $customerOrder->toArray(),
                    'products' => $validated['products']
                ],
                'ip_address' => $request->ip()
            ]);

            // ✅ FIX 3: Trả về đúng format cho frontend
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $customerOrder->id,
                    'customer_order_id' => $customerOrder->id,
                    'warehouse_id' => $customerOrder->warehouse_id,
                    'customer_id' => $customerOrder->customer_id,
                    'sales_user_id' => $customerOrder->sales_user_id,
                    'note' => $customerOrder->note,
                    'sync_status' => $customerOrder->sync_status,
                    'scheduled_sync_at' => $scheduledTime,
                    'created_at' => $customerOrder->created_at,
                ],
                'message' => 'Đơn hàng đã được tạo thành công',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to create order: ' . $e->getMessage());
            Log::error('Stack trace: ' . $e->getTraceAsString());  // ✅ THÊM debug

            return response()->json([
                'success' => false,
                'message' => 'Không thể tạo đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Sửa đơn hàng (chỉ khi chưa sync lên ERP)
     *
     * @param Request $request
     * @param int $customerOrderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrder(Request $request, $customerOrderId)
    {
        Log::info('=== [updateOrder] START ===', [
            'customer_order_id' => $customerOrderId,
            'input' => $request->all()
        ]);

        $order = CustomerOrder::with('items')->find($customerOrderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        $oldData = [
            'order' => $order->toArray(),
            'items' => $order->items->toArray()
        ];

        // Chỉ cho phép sửa khi chưa sync hoặc đang chờ retry
        $allowedStatuses = [
            CustomerOrder::STATUS_PENDING,
            CustomerOrder::STATUS_RETRY,
            CustomerOrder::STATUS_FAILED
        ];

        if (!in_array($order->sync_status, $allowedStatuses)) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể sửa đơn hàng đã được xử lý',
                'sync_status' => $order->sync_status
            ], 400);
        }

        // Validate request
        $validated = $request->validate([
            'warehouse_id' => 'sometimes|integer',
            'sales_user_id' => 'nullable|integer',
            'note' => 'nullable|string',
            'products' => 'sometimes|array|min:1',
            'products.*.product_id' => 'required_with:products|integer',
            'products.*.product_code' => 'nullable|string',
            'products.*.product_name' => 'nullable|string|max:255',
            'products.*.product_unit_code' => 'nullable|string',
            'products.*.quantity' => 'required_with:products|numeric|min:0.0001',
            'products.*.unit_price' => 'required_with:products|numeric|min:0',
        ]);

        DB::beginTransaction();
        try {
            // Cập nhật thông tin đơn hàng
            $updateData = [];
            if (isset($validated['warehouse_id'])) {
                $updateData['warehouse_id'] = $validated['warehouse_id'];
            }
            if (array_key_exists('sales_user_id', $validated)) {
                $updateData['sales_user_id'] = $validated['sales_user_id'];
            }
            if (array_key_exists('note', $validated)) {
                $updateData['note'] = $validated['note'];
            }

            // Reset sync nếu đang ở trạng thái failed/retry
            if (in_array($order->sync_status, [CustomerOrder::STATUS_FAILED, CustomerOrder::STATUS_RETRY])) {
                $updateData['sync_status'] = CustomerOrder::STATUS_PENDING;
                $updateData['sync_attempts'] = 0;
                $updateData['erp_error'] = null;
                $updateData['scheduled_sync_at'] = $this->calculateScheduledTime();
            }

            if (!empty($updateData)) {
                $order->update($updateData);
            }

            // Cập nhật products nếu có
            if (isset($validated['products'])) {
                // Xóa items cũ
                $order->items()->delete();

                // Thêm items mới
                foreach ($validated['products'] as $product) {
                    $order->items()->create([
                        'product_id' => $product['product_id'],
                        'product_code' => $product['product_code'] ?? null,
                        'product_name' => $product['product_name'] ?? null,
                        'product_unit_code' => $product['product_unit_code'] ?? null,
                        'quantity' => $product['quantity'],
                        'unit_price' => $product['unit_price'],
                        'created_at' => time()
                    ]);
                }
            }

            DB::commit();

            // Load lại order với items mới
            $order->load('items');

            // Ghi AuditLog
            AuditLog::create([
                "user_id" => null,
                "customer_id" => $order->customer_id,
                'action' => 'update',
                'table_name' => 'customer_orders',
                'record_id' => $order->id,
                'old_data' => $oldData,
                'new_data' => [
                    'order' => $order->toArray(),
                    'products' => $order->items->toArray()
                ],
                'ip_address' => $request->ip()
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Đơn hàng đã được cập nhật',
                'data' => [
                    'customer_order_id' => $order->id,
                    'sync_status' => $order->sync_status,
                    'scheduled_sync_at' => $order->scheduled_sync_at,
                    'items_count' => $order->items->count(),
                    'total' => $order->items->sum(fn($item) => $item->quantity * $item->unit_price)
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('[updateOrder] FAILED', [
                'order_id' => $customerOrderId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Không thể cập nhật đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * API: Hủy đơn hàng (chỉ khi chưa sync lên ERP)
     *
     * @param int $customerOrderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function cancelOrder($customerOrderId, Request $request)
    {
        Log::info('=== [cancelOrder] START ===', [
            'customer_order_id' => $customerOrderId
        ]);

        $order = CustomerOrder::find($customerOrderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        $oldData = [
            'order' => $order->toArray(),
            'items' => $order->items->toArray()
        ];

        // Chỉ cho phép hủy khi chưa sync hoặc đang chờ retry
        $allowedStatuses = [
            CustomerOrder::STATUS_PENDING,
            CustomerOrder::STATUS_RETRY,
            CustomerOrder::STATUS_FAILED
        ];

        if (!in_array($order->sync_status, $allowedStatuses)) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể hủy đơn hàng đã được xử lý',
                'sync_status' => $order->sync_status
            ], 400);
        }

        DB::beginTransaction();
        try {
            // Xóa items trước
            $order->items()->delete();

            // Xóa sync logs nếu có
            SyncLogErp::where('customer_order_id', $order->id)->delete();

            // Xóa đơn hàng
            $order->delete();

            DB::commit();

            AuditLog::create([
                'user_id' => null,
                'customer_id' => $order->customer_id,
                'action' => 'delete',
                'table_name' => 'customer_orders',
                'record_id' => $customerOrderId,
                'old_data' => $oldData,
                'new_data' => null,
                'ip_address' => $request->ip()
            ]);


            return response()->json([
                'success' => true,
                'message' => 'Đơn hàng đã được hủy thành công'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Failed to cancel order: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Không thể hủy đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tính thời gian dự định đẩy lên ERP
     * Ví dụ: sau 5 phút, hoặc vào khung giờ cố định
     */
    private function calculateScheduledTime()
    {
        // Cách 1: Đẩy sau X giây
        return date('Y-m-d H:i:s', strtotime('+1 minutes'));
        // return date('Y-m-d H:i:s', strtotime('+30 seconds'));

        // Cách 2: Đẩy vào khung giờ cố định (mỗi 15 phút)
        // $now = time();
        // $next = ceil($now / 900) * 900; // 900s = 15 phút
        // return date('Y-m-d H:i:s', $next);

        // Cách 3: Đẩy vào giờ cố định trong ngày
        // $hour = date('H');
        // if ($hour < 9) return date('Y-m-d 09:00:00');
        // if ($hour < 14) return date('Y-m-d 14:00:00');
        // return date('Y-m-d 17:00:00');
    }

    /**
     * CRONJOB: Chạy mỗi phút để đẩy đơn lên ERP
     * Cấu hình cron: * * * * * php artisan orders:sync-to-erp
     *
     * @return array
     */
    public function syncPendingOrdersToERP()
    {
        $batchId = uniqid('sync_batch_');
        $startTime = microtime(true);

        Log::info('[SYNC_ERP][START]', [
            'batch_id' => $batchId,
            'time' => now()->toDateTimeString()
        ]);

        $orders = CustomerOrder::with('items')
            ->pendingSync()
            ->orderBy('created_at', 'asc')
            ->limit(50)
            ->get();

        Log::info('[SYNC_ERP][FETCH_ORDERS]', [
            'batch_id' => $batchId,
            'order_count' => $orders->count(),
            'order_ids' => $orders->pluck('id')->toArray(),
        ]);

        $successCount = 0;
        $failedCount = 0;

        foreach ($orders as $order) {
            Log::info('[SYNC_ERP][PROCESS_ORDER]', [
                'batch_id' => $batchId,
                'order_id' => $order->id,
                'sync_attempts' => $order->sync_attempts
            ]);

            try {
                $result = $this->pushOrderToERP($order);

                if ($result['success']) {
                    $successCount++;
                    Log::info('[SYNC_ERP][ORDER_SUCCESS]', [
                        'batch_id' => $batchId,
                        'order_id' => $order->id
                    ]);
                } else {
                    $failedCount++;
                    Log::warning('[SYNC_ERP][ORDER_FAILED]', [
                        'batch_id' => $batchId,
                        'order_id' => $order->id,
                        'error' => $result['error']
                    ]);
                }
            } catch (\Throwable $e) {
                $failedCount++;
                Log::error('[SYNC_ERP][ORDER_EXCEPTION]', [
                    'batch_id' => $batchId,
                    'order_id' => $order->id,
                    'message' => $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ]);
            }

            usleep(200000);
        }

        $executionTime = round(microtime(true) - $startTime, 2);

        Log::info('[SYNC_ERP][END]', [
            'batch_id' => $batchId,
            'processed' => $orders->count(),
            'success' => $successCount,
            'failed' => $failedCount,
            'execution_time' => $executionTime
        ]);

        return [
            'success' => true,
            'processed' => $orders->count(),
            'success_count' => $successCount,
            'failed_count' => $failedCount,
            'execution_time' => $executionTime
        ];
    }


    /**
     * Đẩy 1 đơn hàng lên ERP
     *
     * @param CustomerOrder $order Order Model
     * @return array Result với success/error
     */
    private function pushOrderToERP(CustomerOrder $order)
    {
        $traceId = uniqid('order_sync_');
        $requestStartTime = microtime(true);

        Log::info('[ERP_PUSH][START]', [
            'trace_id' => $traceId,
            'order_id' => $order->id,
            'customer_id' => $order->customer_id,
            'warehouse_id' => $order->warehouse_id,
            'sync_status' => $order->sync_status,
            'sync_attempts' => $order->sync_attempts,
        ]);

        // Update trạng thái
        $order->update([
            'sync_status' => CustomerOrder::STATUS_PROCESSING,
            'sync_attempts' => $order->sync_attempts + 1,
            'last_sync_attempt_at' => now(),
        ]);

        AuditLog::create([
            'user_id' => null,
            'customer_id' => $order->customer_id,
            'action' => 'sync_to_erp_start',
            'table_name' => 'customer_orders',
            'record_id' => $order->id,
            'old_data' => [
                'sync_status' => $order->getOriginal('sync_status'),
                'sync_attempts' => $order->getOriginal('sync_attempts')
            ],
            'new_data' => [
                'sync_status' => CustomerOrder::STATUS_PROCESSING,
                'sync_attempts' => $order->sync_attempts
            ]
        ]);

        Log::debug('[ERP_PUSH][ORDER_MARKED_PROCESSING]', [
            'trace_id' => $traceId,
            'order_id' => $order->id,
        ]);

        $requestData = [];

        try {
            $items = $order->items->map(function ($item) {
                return [
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'unit_price' => $item->unit_price,
                ];
            })->toArray();

            Log::debug('[ERP_PUSH][ITEMS_MAPPED]', [
                'trace_id' => $traceId,
                'order_id' => $order->id,
                'item_count' => count($items),
            ]);

            $requestData = [
                'warehouse_id' => $order->warehouse_id,
                'customer_id' => $order->customer_id,
                'sales_user_id' => $order->sales_user_id,
                'note' => $order->note ?? '',
                'products' => $items,
                'middleware_order_id' => $order->id
            ];

            Log::info('[ERP_PUSH][REQUEST]', [
                'trace_id' => $traceId,
                'order_id' => $order->id,
                'payload' => $requestData
            ]);

            $response = $this->callERPAPI($requestData);

            $executionTime = round(microtime(true) - $requestStartTime, 3);

            Log::info('[ERP_PUSH][RESPONSE]', [
                'trace_id' => $traceId,
                'order_id' => $order->id,
                'success' => $response['success'] ?? false,
                'execution_time' => $executionTime,
                'response' => $response
            ]);

            if ($response['success']) {

                $order->update([
                    'sync_status' => CustomerOrder::STATUS_COMPLETED,
                    'erp_order_id' => $response['order_id'],
                    'erp_reference_no' => $response['reference_no'],
                    'erp_response' => $response,
                    'synced_at' => now(),
                ]);

                AuditLog::create([
                    'user_id' => null,
                    'customer_id' => $order->customer_id,
                    'action' => 'sync_to_erp_success',
                    'table_name' => 'customer_orders',
                    'record_id' => $order->id,
                    'old_data' => [
                        'sync_status' => CustomerOrder::STATUS_PROCESSING
                    ],
                    'new_data' => [
                        'sync_status' => CustomerOrder::STATUS_COMPLETED,
                        'erp_order_id' => $response['order_id'],
                        'erp_reference_no' => $response['reference_no']
                    ]
                ]);

                Log::info('[ERP_PUSH][ORDER_COMPLETED]', [
                    'trace_id' => $traceId,
                    'order_id' => $order->id,
                    'erp_order_id' => $response['order_id'],
                ]);

                if (!empty($response['order_data'])) {
                    Log::debug('[ERP_PUSH][SAVE_ERP_ORDER]', [
                        'trace_id' => $traceId,
                        'order_id' => $order->id,
                    ]);

                    $this->saveERPOrderFromPush($order->id, $response['order_data']);
                }

                $this->logSync(
                    $order->id,
                    'push_to_erp',
                    'success',
                    $requestData,
                    $response,
                    null,
                    $executionTime
                );

                return ['success' => true];
            }

            Log::warning('[ERP_PUSH][ERP_FAILED]', [
                'trace_id' => $traceId,
                'order_id' => $order->id,
                'error' => $response['error'] ?? 'Unknown error',
            ]);

            $this->handleSyncFailure(
                $order,
                $response['error'] ?? 'Unknown error',
                $requestData,
                $response,
                $executionTime
            );

            return ['success' => false, 'error' => $response['error'] ?? 'Unknown error'];
        } catch (\Throwable $e) {

            $executionTime = round(microtime(true) - $requestStartTime, 3);

            Log::error('[ERP_PUSH][EXCEPTION]', [
                'trace_id' => $traceId,
                'order_id' => $order->id,
                'message' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'execution_time' => $executionTime
            ]);

            $this->handleSyncFailure(
                $order,
                $e->getMessage(),
                $requestData,
                null,
                $executionTime
            );

            AuditLog::create([
                'user_id' => null,
                'customer_id' => $order->customer_id,
                'action' => 'sync_to_erp_failed',
                'table_name' => 'customer_orders',
                'record_id' => $order->id,
                'old_data' => [
                    'sync_status' => CustomerOrder::STATUS_PROCESSING
                ],
                'new_data' => [
                    'error' => $e->getMessage(),          // ✅ Không dùng $response nữa
                    'exception_class' => get_class($e),   // thêm cho dễ debug
                ]
            ]);


            return ['success' => false, 'error' => $e->getMessage()];
        }
    }


    /**
     * Xử lý khi đẩy thất bại
     *
     * @param CustomerOrder $order Order Model
     * @param string $error Error message
     * @param array $requestData Request đã gửi
     * @param array|null $response Response từ ERP
     * @param float $executionTime Thời gian thực thi
     */
    private function handleSyncFailure(CustomerOrder $order, $error, $requestData, $response, $executionTime)
    {
        Log::warning('[handleSyncFailure] Processing failure', [
            'order_id' => $order->id,
            'error' => $error,
            'current_attempts' => $order->sync_attempts,
            'execution_time' => $executionTime
        ]);

        $newAttempts = $order->sync_attempts + 1;
        $maxAttempts = $order->max_sync_attempts ?? 5;

        // Kiểm tra còn thử lại được không
        if ($newAttempts >= $maxAttempts) {
            // Hết số lần thử -> đánh dấu failed
            $order->update([
                'sync_status' => CustomerOrder::STATUS_FAILED,
                'erp_error' => $error,
            ]);

            // Gửi thông báo cho admin
            $this->notifyAdminOrderFailed($order->id, $error);
        } else {
            // Còn thử lại -> đánh dấu retry và lên lịch thử lại sau
            $nextRetryTime = $this->calculateRetryTime($newAttempts);

            $order->update([
                'sync_status' => CustomerOrder::STATUS_RETRY,
                'erp_error' => $error,
                'scheduled_sync_at' => $nextRetryTime,
            ]);
        }

        // Log failed bằng Model
        SyncLogErp::createLog(
            $order->id,
            SyncLogErp::TYPE_PUSH_TO_ERP,
            SyncLogErp::STATUS_FAILED,
            $requestData,
            $response ?? [],
            $error,
            $executionTime
        );
    }

    /**
     * Tính thời gian thử lại (exponential backoff)
     */
    private function calculateRetryTime($attempt)
    {
        // Lần 1: sau 2 phút
        // Lần 2: sau 5 phút
        // Lần 3: sau 10 phút
        $delays = [2, 5, 10, 30]; // phút
        $delay = $delays[$attempt - 1] ?? 60;

        return now()->addMinutes($delay);
    }

    /**
     * Log đồng bộ vào bảng sync_logs_erp bằng Model
     */
    private function logSync($orderId, $syncType, $status, $requestData, $responseData, $error, $executionTime)
    {
        SyncLogErp::createLog(
            $orderId,
            $syncType,
            $status,
            $requestData,
            $responseData ?? [],
            $error,
            $executionTime
        );
    }

    /**
     * Gọi API ERP để tạo đơn hàng
     *
     * @param array $data Payload gửi lên ERP
     * @return array Response đã được chuẩn hóa
     * @throws \Exception
     */
    private function callERPAPI($data)
    {
        $url = env('ERP_API_URL') . 'api/post/customer_orders';
        $apiKey = env('ERP_API_KEY');



        Log::debug('[callERPAPI] Calling ERP', [
            'url' => $url,
            'api_key_length' => strlen($apiKey ?? ''),

            'payload' => $data
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Content-Type: application/json',
            // <<<<<<< HEAD
            //             // 'Authorization: Bearer ' . $apiKey
            //             'X-API-KEY: ' . env('ERP_API_KEY')
            // =======
            'x-api-key: ' . $apiKey
            // >>>>>>> 7ef8e949cb5e8c73e2861a63fac6f44b56110954
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlInfo = curl_getinfo($ch);

        Log::debug('[callERPAPI] cURL response', [
            'http_code' => $httpCode,
            'total_time' => $curlInfo['total_time'] ?? null,
            'response_length' => strlen($response ?? ''),
            'raw_response' => $response
        ]);

        if (curl_errno($ch)) {
            $curlError = curl_error($ch);
            Log::error('[callERPAPI] cURL error', ['error' => $curlError]);
            throw new \Exception('cURL Error: ' . $curlError);
        }

        curl_close($ch);

        $responseData = json_decode($response, true);

        // Xử lý response từ ERP
        // ERP trả về: { "status": "success", "data": [ {...order...} ] }
        if (
            in_array($httpCode, [200, 201]) &&
            isset($responseData['status']) &&
            $responseData['status'] === true
        ) {
            $orderData = $responseData['data'] ?? null;

            if ($orderData) {
                return [
                    'success'       => true,
                    'order_id'      => $orderData['sale_id'],
                    'reference_no'  => $orderData['reference_no'],
                    'order_data'    => $orderData
                ];
            }
        }

        // Xử lý lỗi
        $errorMessage = $responseData['message'] ?? $responseData['error'] ?? "ERP API returned HTTP {$httpCode}";
        return [
            'success' => false,
            'error' => $errorMessage,
            'http_code' => $httpCode,
            'raw_response' => $responseData
        ];

        // Mock response for testing (uncomment để test)
        // return [
        //     'success' => true,
        //     'order_id' => rand(1000, 9999),
        //     'reference_no' => 'BH/' . str_pad(rand(1, 999), 4, '0', STR_PAD_LEFT),
        //     'order_data' => [
        //         'id' => rand(1000, 9999),
        //         'reference_no' => 'BH/' . str_pad(rand(1, 999), 4, '0', STR_PAD_LEFT),
        //         'grand_total' => 1057500,
        //         'sale_status' => 'pending',
        //         // ... mock data
        //     ]
        // ];
    }

    /**
     * Lưu đơn hoàn chỉnh từ ERP ngay sau khi push thành công
     * Giúp app khách có thể xem đơn ngay mà không cần chờ cronjob pull
     *
     * @param int $customerOrderId ID của customer_orders
     * @param array $orderData Dữ liệu đơn từ ERP response
     */
    private function saveERPOrderFromPush($customerOrderId, $orderData)
    {
        try {
            // Lưu order chính
            $this->saveERPOrder(array_merge($orderData, [
                'customer_order_id_ref' => $customerOrderId
            ]));

            // Lưu items
            if (!empty($orderData['items'])) {
                $this->saveERPOrderItems($orderData['id'], $orderData['items']);
            }

            // Lưu promotions
            if (!empty($orderData['promotions'])) {
                $this->saveERPOrderPromotions($orderData['id'], $orderData['promotions']);
            }

            Log::info("Saved ERP order #{$orderData['id']} from push response for customer_order #{$customerOrderId}");
        } catch (\Exception $e) {
            // Log lỗi nhưng không throw - việc lưu đơn ERP có thể được thực hiện lại bởi cronjob pull
            Log::error("Failed to save ERP order from push response: " . $e->getMessage(), [
                'customer_order_id' => $customerOrderId,
                'erp_order_id' => $orderData['id'] ?? null
            ]);
        }
    }

    /**
     * Thông báo admin khi đơn thất bại
     *
     * @param int $orderId Customer Order ID
     * @param string $error Error message
     */
    private function notifyAdminOrderFailed($orderId, $error)
    {
        try {
            // Lưu vào bảng admin_notifications (nếu có)
            // Có thể thay thế bằng gửi email, Slack, SMS...

            Log::warning("Order sync failed - Order #{$orderId}: {$error}");
        } catch (\Exception $e) {
            Log::error("Failed to notify admin: " . $e->getMessage());
        }
    }

    /**
     * CRONJOB: Đồng bộ đơn hàng từ ERP về (chạy mỗi 5-10 phút)
     * Cập nhật trạng thái đơn đã được ERP xử lý
     *
     * @return array
     */
    public function syncOrdersFromERP()
    {
        $startTime = microtime(true);
        Log::info("Bắt đầu đồng bộ đơn từ ERP");

        // Lấy danh sách khách hàng đã có đơn sync thành công trong 7 ngày qua bằng Model
        $customerIds = CustomerOrder::synced()
            ->where('synced_at', '>=', now()->subDays(7))
            ->distinct()
            ->pluck('customer_id');

        $totalOrders = 0;

        foreach ($customerIds as $customerId) {
            try {
                $result = $this->syncCustomerOrdersFromERP($customerId);
                $totalOrders += $result['synced_count'];
            } catch (\Exception $e) {
                Log::error("Lỗi đồng bộ khách #{$customerId}: {$e->getMessage()}");
            }
        }

        $executionTime = round(microtime(true) - $startTime, 2);
        Log::info("Hoàn thành đồng bộ {$totalOrders} đơn từ ERP (Thời gian: {$executionTime}s)");

        return [
            'success' => true,
            'synced_orders' => $totalOrders,
            'execution_time' => $executionTime
        ];
    }

    /**
     * Đồng bộ đơn hàng của 1 khách từ ERP
     *
     * @param int $customerId
     * @return array
     */
    private function syncCustomerOrdersFromERP($customerId)
    {
        // Gọi API ERP lấy đơn hàng
        $response = $this->getOrdersFromERPAPI($customerId);

        if ($response['status'] !== 'success') {
            throw new \Exception('ERP API failed: ' . ($response['message'] ?? 'Unknown error'));
        }

        $syncedCount = 0;

        foreach ($response['data'] as $orderData) {
            // Lưu order
            $this->saveERPOrder($orderData);

            // Lưu items
            if (!empty($orderData['items'])) {
                $this->saveERPOrderItems($orderData['id'], $orderData['items']);
            }

            // Lưu promotions
            if (!empty($orderData['promotions'])) {
                $this->saveERPOrderPromotions($orderData['id'], $orderData['promotions']);
            }

            $syncedCount++;
        }

        return ['synced_count' => $syncedCount];
    }

    public function receiveERPWebhook(Request $request)
    {
        try {
            // // Verify secret
            // $secret = $request->header('X-Webhook-Secret');
            // if ($secret !== 'df7e2ac41791ff6f25b3179f90cd') {
            //     Log::warning('Invalid webhook secret', ['secret' => $secret]);
            //     return response()->json(['error' => 'Unauthorized'], 401);
            // }

            // Log payload nhận được
            $payload = $request->all();
            $eventType = $payload['event'] ?? 'unknown';
            
            Log::info('📥 [receiveERPWebhook] Nhận webhook từ ERP', [
                'event' => $eventType,
                'ip' => $request->ip(),
                'headers' => $request->headers->all(),
                'payload' => $payload
            ]);

            // Kiểm tra event type - chấp nhận cả order.exported và order.updated
            $allowedEvents = ['order.exported', 'order.updated'];
            if (!isset($payload['event']) || !in_array($payload['event'], $allowedEvents)) {
                Log::warning('[receiveERPWebhook] Invalid event type', [
                    'received_event' => $payload['event'] ?? null,
                    'allowed_events' => $allowedEvents
                ]);
                return response()->json([
                    'error' => 'Invalid event type',
                    'allowed_events' => $allowedEvents
                ], 400);
            }

            // Lấy data
            $orderData = $payload['data'] ?? null;
            if (!$orderData) {
                return response()->json(['error' => 'Missing order data'], 400);
            }

            // Lưu đơn vào DB (updateOrCreate tự động xử lý cả create và update)
            $this->saveERPOrder($orderData);

            // Lưu items nếu có
            if (!empty($orderData['items'])) {
                $this->saveERPOrderItems($orderData['id'], $orderData['items']);
            }

            // Lưu promotions nếu có
            if (!empty($orderData['promotions'])) {
                $this->saveERPOrderPromotions($orderData['id'], $orderData['promotions']);
            }

            $actionText = $eventType === 'order.updated' ? 'cập nhật' : 'lưu';
            Log::info("✅ Đã {$actionText} đơn ERP #{$orderData['id']} từ webhook [{$eventType}]");

            return response()->json([
                'success' => true,
                'message' => 'Order received and ' . ($eventType === 'order.updated' ? 'updated' : 'saved'),
                'event' => $eventType,
                'order_id' => $orderData['id']
            ], 200);
        } catch (\Exception $e) {
            Log::error('❌ Lỗi xử lý webhook: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'error' => 'Internal server error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lưu đơn ERP vào database bằng Eloquent
     *
     * @param array $data Dữ liệu đơn từ ERP
     */
    private function saveERPOrder($data)
    {
        Log::info('[saveERPOrder] START', [
            'erp_order_id' => $data['id'] ?? null,
            'reference_no' => $data['reference_no'] ?? null,
            'app_code' => $data['app_code'] ?? null,
            'phieu_xuat_api_id' => $data['phieu_xuat_api_id'] ?? null,
            'customer_id' => $data['customer_id'] ?? null
        ]);

        // ===== BƯỚC 1: TÌM CUSTOMERORDER (CHỈ CHO ĐƠN TỪ APP KHÁCH) =====
        $customerOrder = null;
        
        // Chỉ tìm CustomerOrder nếu có app_code (đơn từ App khách)
        if (!empty($data['app_code'])) {
            // Bước 1.1: Tìm theo app_code
            $customerOrder = CustomerOrder::where('erp_reference_no', $data['app_code'])->first();
            
            // Bước 1.2: Nếu không tìm thấy, tìm theo erp_order_id
            if (!$customerOrder) {
                $customerOrder = CustomerOrder::where('erp_order_id', $data['id'])->first();
            }
            
            // Bước 1.3: Nếu vẫn không tìm thấy, tìm theo customer_id chưa sync
            if (!$customerOrder && !empty($data['customer_id'])) {
                $customerOrder = CustomerOrder::where('customer_id', $data['customer_id'])
                    ->whereNull('synced_at')
                    ->orderBy('created_at', 'desc')
                    ->first();
            }

            Log::info('[saveERPOrder] Đơn từ App khách - Tìm CustomerOrder', [
                'app_code' => $data['app_code'],
                'customer_order_found' => $customerOrder ? $customerOrder->id : null
            ]);
        } else {
            // Đơn tạo từ ERP - Không tìm CustomerOrder
            Log::info('[saveERPOrder] Đơn tạo từ ERP - Không tìm CustomerOrder', [
                'phieu_xuat_api_id' => $data['phieu_xuat_api_id']
            ]);
        }

        $customerOrderId = $customerOrder?->id;

        // ===== BƯỚC 2: TÌM ERPORDER HIỆN TẠI (ĐỂ XÁC ĐỊNH CREATE/UPDATE) =====
        $existingErpOrder = null;
        
        // Tìm theo phieu_xuat_api_id trước (cho đơn tạo từ ERP khi update)
        if (!empty($data['phieu_xuat_api_id'])) {
            $existingErpOrder = ErpOrder::where('phieu_xuat_api_id', $data['phieu_xuat_api_id'])->first();
            Log::info('[saveERPOrder] Tìm ErpOrder theo phieu_xuat_api_id', [
                'phieu_xuat_api_id' => $data['phieu_xuat_api_id'],
                'found' => $existingErpOrder ? $existingErpOrder->id : null
            ]);
        }
        
        // Nếu không tìm thấy theo phieu_xuat_api_id, tìm theo id
        if (!$existingErpOrder) {
            $existingErpOrder = ErpOrder::find($data['id']);
        }
        
        $isNewRecord = !$existingErpOrder;
        
        Log::info('[saveERPOrder] Xác định action', [
            'is_new_record' => $isNewRecord,
            'existing_erp_order_id' => $existingErpOrder ? $existingErpOrder->id : null
        ]);

        // ===== BƯỚC 3: LƯU ERPORDER =====
        $erpOrder = ErpOrder::updateOrCreate(
            ['id' => $data['id']],
            [
                'id' => $data['id'],
                'customer_order_id' => $customerOrderId,
                'date' => $data['date'],
                'app_code' => $data['app_code'] ?? null,
                'reference_no' => $data['reference_no'],
                'customer_id' => $data['customer_id'],
                'customer_name' => $data['customer'] ?? $data['customer_name'] ?? null,
                'customer_address' => $data['customer_address'] ?? null,
                'customer_phone' => $data['customer_phone'] ?? null,
                'customer_email' => $data['customer_email'] ?? null,
                'biller_id' => $data['biller_id'] ?? null,
                'biller_name' => $data['biller'] ?? $data['biller_name'] ?? null,
                'warehouse_id' => $data['warehouse_id'] ?? null,
                'warehouse_name' => $data['warehouse_name'] ?? null,
                'warehouse_code' => $data['warehouse_code'] ?? null,
                'note' => $data['note'] ?? null,
                'staff_note' => $data['staff_note'] ?? null,
                'total' => $data['total'] ?? 0,
                'product_discount' => $data['product_discount'] ?? 0,
                'order_discount' => $data['order_discount'] ?? 0,
                'total_discount' => $data['total_discount'] ?? 0,
                'product_tax' => $data['product_tax'] ?? 0,
                'order_tax' => $data['order_tax'] ?? 0,
                'total_tax' => $data['total_tax'] ?? 0,
                'shipping' => $data['shipping'] ?? 0,
                'grand_total' => $data['grand_total'] ?? 0,
                'paid' => $data['paid'] ?? 0,
                'sale_status' => $data['sale_status'] ?? null,
                'delivery_status' => $data['delivery_status'] ?? null,
                'delivery_status_text' => $data['delivery_status_text'] ?? null,
                'payment_status' => $data['payment_status'] ?? null,
                'total_items' => $data['total_items'] ?? 0,
                'phieu_xuat_api_id' => $data['phieu_xuat_api_id'] ?? null,
                'phieu_xuat_api_code' => $data['phieu_xuat_api_code'] ?? null,
                'vat_no' => $data['vat_no'] ?? null,
                'invoice_status' => $data['invoice_status'] ?? null,
                'created_by' => $data['created_by'] ?? null,
                'updated_by' => $data['updated_by'] ?? null,
                'synced_at' => now(),
                'sales_name' => $data['sales_name'] ?? null,
                'sales_phone' => $data['sales_phone'] ?? null,
                'dieu_phoi_name' => $data['dieu_phoi_name'] ?? null,
            ]
        );

        // ===== BƯỚC 4: GHI AUDIT LOG =====
        $action = $isNewRecord ? 'create' : 'update';
        
        $auditData = [
            'user_id' => null,
            'customer_id' => $data['customer_id'] ?? null,
            'action' => $action,
            'table_name' => 'erp_orders',
            'record_id' => $data['id'],
            'new_data' => $erpOrder->toArray(),
            'ip_address' => request()->ip()
        ];

        // Nếu là update, lưu toàn bộ old_data
        if (!$isNewRecord && $existingErpOrder) {
            $auditData['old_data'] = $existingErpOrder->toArray();
        } else {
            $auditData['old_data'] = null;
        }

        AuditLog::create($auditData);

        // ===== BƯỚC 5: CẬP NHẬT NGƯỢC LẠI CUSTOMERORDER =====
        if ($customerOrder) {
            $customerOrder->update([
                'erp_order_id' => $data['id'],
                'sync_status' => CustomerOrder::STATUS_COMPLETED,
                'synced_at' => now(),
                'erp_response' => $data,
            ]);
            
            Log::info('[saveERPOrder] Đã cập nhật CustomerOrder', [
                'customer_order_id' => $customerOrder->id,
                'erp_order_id' => $data['id']
            ]);
        } else {
            // Chỉ warning nếu là đơn từ App khách (có app_code) mà không tìm thấy
            if (!empty($data['app_code'])) {
                Log::warning("⚠️ Đơn từ App khách nhưng không tìm thấy CustomerOrder", [
                    'app_code' => $data['app_code'],
                    'erp_order_id' => $data['id']
                ]);
            } else {
                Log::info('[saveERPOrder] Đơn tạo từ ERP - Không cần CustomerOrder', [
                    'erp_order_id' => $data['id'],
                    'phieu_xuat_api_id' => $data['phieu_xuat_api_id']
                ]);
            }
        }

        return $erpOrder;
    }

    /**
     * Lưu items của đơn ERP bằng Eloquent
     *
     * @param int $erpOrderId
     * @param array $items
     */
    private function saveERPOrderItems($erpOrderId, $items)
    {
        // Xóa items cũ trước khi insert mới
        ErpOrderItem::where('erp_order_id', $erpOrderId)->delete();

        foreach ($items as $item) {
            ErpOrderItem::create([
                'id' => $item['id'],
                'erp_order_id' => $erpOrderId,
                'product_id' => $item['product_id'],
                'product_code' => $item['product_code'] ?? null,
                'product_name' => $item['product_name'] ?? null,
                'product_type' => $item['product_type'] ?? null,
                'net_unit_price' => $item['net_unit_price'] ?? 0,
                'unit_price' => $item['unit_price'] ?? 0,
                'real_unit_price' => $item['real_unit_price'] ?? 0,
                'quantity' => $item['quantity'] ?? 0,
                'tax_rate_id' => $item['tax_rate_id'] ?? null,
                'tax' => $item['tax'] ?? null,
                'item_tax' => $item['item_tax'] ?? 0,
                'discount' => $item['discount'] ?? null,
                'item_discount' => $item['item_discount'] ?? 0,
                'subtotal' => $item['subtotal'] ?? 0,
                'product_unit_id' => $item['product_unit_id'] ?? null,
                'product_unit_code' => $item['product_unit_code'] ?? null,
                'unit_quantity' => $item['unit_quantity'] ?? 0,
                'gift_id' => $item['gift_id'] ?? 0,
                'promotion_id' => $item['promotion_id'] ?? 0,
                'promotion_product' => $item['promotion_product'] ?? 0,
                'batch_promotion_id' => $item['batch_promotion_id'] ?? 0,
                'batch_promotion_code' => $item['batch_promotion_code'] ?? null,
                'batch_promotion_name' => $item['batch_promotion_name'] ?? null,
                'batch_promotion_tier' => $item['batch_promotion_tier'] ?? null,
                'batch_promotion_percent' => $item['batch_promotion_percent'] ?? 0,
                'batch_promotion_amount' => $item['batch_promotion_amount'] ?? 0,
                'is_batch_gift' => $item['is_batch_gift'] ?? 0,
                'warehouse_id' => $item['warehouse_id'] ?? null,
                'product_image' => $item['product_image'] ?? null
            ]);
        }
    }

    /**
     * Lưu promotions của đơn ERP bằng Eloquent
     * Hỗ trợ cấu trúc API mới với product_promotions và invoice_promotions
     *
     * @param int $erpOrderId
     * @param array $promotions
     */
    private function saveERPOrderPromotions($erpOrderId, $promotions)
    {
        // Xóa promotions cũ và gifts liên quan
        $oldPromotions = ErpOrderPromotion::where('erp_order_id', $erpOrderId)->get();
        foreach ($oldPromotions as $oldPromo) {
            $oldPromo->gifts()->delete();
        }
        ErpOrderPromotion::where('erp_order_id', $erpOrderId)->delete();

        // DEBUG: Log cấu trúc promotions
        Log::info('[saveERPOrderPromotions] START', [
            'erp_order_id' => $erpOrderId,
            'promotions_keys' => array_keys($promotions),
            'has_product_promotions' => isset($promotions['product_promotions']),
            'has_invoice_promotions' => isset($promotions['invoice_promotions']),
        ]);

        // ===== XỬ LÝ CẤU TRÚC API MỚI =====
        // Cấu trúc: { "product_promotions": [...], "invoice_promotions": [...] }
        if (isset($promotions['product_promotions']) || isset($promotions['invoice_promotions'])) {

            // 1. Xử lý PRODUCT PROMOTIONS (khuyến mãi theo sản phẩm)
            $productPromotions = $promotions['product_promotions'] ?? [];
            foreach ($productPromotions as $productPromo) {
                $this->saveProductPromotion($erpOrderId, $productPromo);
            }

            // 2. Xử lý INVOICE PROMOTIONS (khuyến mãi theo hóa đơn)
            $invoicePromotions = $promotions['invoice_promotions'] ?? [];
            foreach ($invoicePromotions as $invoicePromo) {
                $this->saveInvoicePromotion($erpOrderId, $invoicePromo);
            }

            Log::info('[saveERPOrderPromotions] DONE (New API structure)', [
                'erp_order_id' => $erpOrderId,
                'product_promotions_count' => count($productPromotions),
                'invoice_promotions_count' => count($invoicePromotions),
            ]);

            return;
        }

        // ===== FALLBACK: CẤU TRÚC API CŨ =====
        // Cấu trúc cũ: array of promotions trực tiếp
        foreach ($promotions as $promo) {
            $this->saveLegacyPromotion($erpOrderId, $promo);
        }

        Log::info('[saveERPOrderPromotions] DONE (Legacy API structure)', [
            'erp_order_id' => $erpOrderId,
            'promotions_count' => count($promotions),
        ]);
    }

    /**
     * Lưu Product Promotion (khuyến mãi theo sản phẩm)
     * Mỗi sản phẩm có thể có nhiều CTKM áp dụng
     *
     * @param int $erpOrderId
     * @param array $productPromo Dữ liệu từ product_promotions[]
     */
    private function saveProductPromotion($erpOrderId, $productPromo)
    {
        // Thông tin sản phẩm được áp dụng KM
        $saleItemId = $productPromo['sale_item_id'] ?? null;
        $productId = $productPromo['product_id'] ?? null;
        $productCode = $productPromo['product_code'] ?? null;
        $productName = $productPromo['product_name'] ?? null;
        $quantity = $productPromo['quantity'] ?? 0;
        $unitPrice = $productPromo['unit_price'] ?? 0;
        $lineTotal = $productPromo['line_total'] ?? 0;
        $totalDiscount = $productPromo['total_discount'] ?? 0;
        $discountSummary = $productPromo['discount_summary'] ?? [];

        // Lặp qua các CTKM áp dụng cho sản phẩm này
        $promotionsList = $productPromo['promotions'] ?? [];

        foreach ($promotionsList as $promo) {
            $discount = $promo['discount'] ?? [];
            $rawGifts = $promo['gifts'] ?? [];

            // Validate và lọc gifts hợp lệ (tránh lỗi "Over 9 levels deep")
            $gifts = $this->filterValidGifts($rawGifts);

            $validGiftCount = count($gifts);

            // Tạo record promotion
            $erpPromotion = ErpOrderPromotion::create([
                'erp_order_id' => $erpOrderId,
                // Thông tin SP được áp dụng
                'sale_item_id' => $saleItemId,
                'applied_product_id' => $productId,
                'applied_product_code' => $productCode,
                'applied_product_name' => $productName,
                'applied_quantity' => $quantity,
                'applied_unit_price' => $unitPrice,
                'applied_line_total' => $lineTotal,
                // Thông tin CTKM
                'promotion_id' => $promo['promotion_id'] ?? null,
                'promotion_code' => $promo['promotion_code'] ?? null,
                'promotion_name' => $promo['promotion_name'] ?? null,
                'promotion_type' => $promo['promotion_type'] ?? 'product',
                'promotion_type_label' => $promo['promotion_type_label'] ?? null,
                'promotion_mode' => $promo['promotion_mode'] ?? null,
                'is_stackable' => $promo['is_stackable'] ?? 1,
                // Thông tin giảm giá
                'discount_percent' => $this->extractDiscountValue($discount, 'percent'),
                'discount_amount' => $this->extractDiscountValue($discount, 'amount'),
                'discount_total' => $this->extractDiscountValue($discount, 'total', $totalDiscount),
                'discount_text' => $this->extractDiscountValue($discount, 'text'),
                'total_percent' => 0,
                'summary_text' => $discountSummary['text'] ?? null,
                'total_gift_value' => 0,
                'total_gift_items' => $validGiftCount,
                'base_total' => 0,
            ]);

            // Lưu gifts của promotion này
            foreach ($gifts as $gift) {
                $erpPromotion->gifts()->create([
                    'applied_sale_item_id' => $saleItemId,
                    'sale_item_id' => $gift['sale_item_id'] ?? null,
                    'product_id' => $gift['product_id'],
                    'product_code' => $gift['product_code'] ?? null,
                    'product_name' => $gift['product_name'] ?? null,
                    'quantity' => $gift['quantity'] ?? 0,
                    'is_gift' => $gift['is_gift'] ?? true,
                ]);
            }

            // Log nếu gifts bị truncate
            if (count($rawGifts) > 0 && $validGiftCount === 0) {
                Log::warning('[saveProductPromotion] Gifts bị truncate (Over 9 levels deep)', [
                    'erp_order_id' => $erpOrderId,
                    'sale_item_id' => $saleItemId,
                    'promotion_id' => $promo['promotion_id'] ?? null,
                    'raw_gifts_count' => count($rawGifts),
                ]);
            }
        }
    }

    /**
     * Lưu Invoice Promotion (khuyến mãi theo hóa đơn/tổng đơn)
     *
     * @param int $erpOrderId
     * @param array $invoicePromo Dữ liệu từ invoice_promotions[]
     */
    private function saveInvoicePromotion($erpOrderId, $invoicePromo)
    {
        $rawGifts = $invoicePromo['gifts'] ?? [];

        // Validate và lọc gifts hợp lệ
        $gifts = $this->filterValidGifts($rawGifts);

        // Tạo record promotion cho hóa đơn
        $erpPromotion = ErpOrderPromotion::create([
            'erp_order_id' => $erpOrderId,
            // Không có SP cụ thể (áp dụng cho toàn đơn)
            'sale_item_id' => null,
            'applied_product_id' => null,
            'applied_product_code' => null,
            'applied_product_name' => null,
            'applied_quantity' => 0,
            'applied_unit_price' => 0,
            'applied_line_total' => 0,
            // Thông tin CTKM
            'promotion_id' => $invoicePromo['promotion_id'] ?? null,
            'promotion_code' => $invoicePromo['promotion_code'] ?? null,
            'promotion_name' => $invoicePromo['promotion_name'] ?? null,
            'promotion_type' => $invoicePromo['promotion_type'] ?? 'total',
            'promotion_type_label' => $invoicePromo['promotion_type_label'] ?? 'Khuyến mãi hóa đơn',
            'promotion_mode' => $invoicePromo['promotion_mode'] ?? null,
            'is_stackable' => $invoicePromo['is_stackable'] ?? 1,
            // Thông tin giảm giá (cho toàn đơn)
            'discount_percent' => $invoicePromo['discount_percent'] ?? 0,
            'discount_amount' => $invoicePromo['discount_amount'] ?? 0,
            'discount_total' => $invoicePromo['total_discount'] ?? 0,
            'discount_text' => $invoicePromo['text'] ?? null,
            'total_percent' => $invoicePromo['discount_percent'] ?? 0,
            'summary_text' => $invoicePromo['text'] ?? null,
            'total_gift_value' => 0,
            'total_gift_items' => count($gifts),
            'base_total' => $invoicePromo['base_total'] ?? 0,
        ]);

        // Lưu gifts của promotion hóa đơn
        foreach ($gifts as $gift) {
            $erpPromotion->gifts()->create([
                'applied_sale_item_id' => null, // Không có SP cụ thể
                'sale_item_id' => $gift['sale_item_id'] ?? null,
                'product_id' => $gift['product_id'],
                'product_code' => $gift['product_code'] ?? null,
                'product_name' => $gift['product_name'] ?? null,
                'quantity' => $gift['quantity'] ?? 0,
                'is_gift' => $gift['is_gift'] ?? true,
            ]);
        }

        Log::info('[saveInvoicePromotion] Saved', [
            'erp_order_id' => $erpOrderId,
            'promotion_id' => $invoicePromo['promotion_id'] ?? null,
            'gifts_count' => count($gifts),
        ]);
    }

    /**
     * Lưu promotion theo cấu trúc API cũ (fallback)
     *
     * @param int $erpOrderId
     * @param array $promo
     */
    private function saveLegacyPromotion($erpOrderId, $promo)
    {
        $promoInfo = [
            'promotion_id' => $promo['id'] ?? $promo['promotion_id'] ?? null,
            'promotion_code' => $promo['code'] ?? $promo['promotion_code'] ?? null,
            'promotion_name' => $promo['name'] ?? $promo['promotion_name'] ?? null,
            'promotion_type' => $promo['type'] ?? $promo['promotion_type'] ?? null,
            'promotion_type_label' => $promo['type_label'] ?? null,
            'promotion_mode' => $promo['mode'] ?? null,
            'is_stackable' => $promo['is_stackable'] ?? 1,
        ];

        $summary = $promo['summary'] ?? [];
        $appliedProducts = $promo['applied_products'] ?? [];
        $promoGiftItems = $promo['gift_items'] ?? $promo['gift_items_summary'] ?? $promo['gifts'] ?? [];

        // Nếu có applied_products → lưu theo từng SP
        if (!empty($appliedProducts)) {
            foreach ($appliedProducts as $appliedProduct) {
                $discount = $appliedProduct['discount'] ?? [];
                $giftItems = $appliedProduct['gift_items'] ?? $promoGiftItems;

                $erpPromotion = ErpOrderPromotion::create(array_merge($promoInfo, [
                    'erp_order_id' => $erpOrderId,
                    'sale_item_id' => $appliedProduct['sale_item_id'] ?? null,
                    'applied_product_id' => $appliedProduct['product_id'] ?? null,
                    'applied_product_code' => $appliedProduct['product_code'] ?? null,
                    'applied_product_name' => $appliedProduct['product_name'] ?? null,
                    'applied_quantity' => $appliedProduct['quantity'] ?? 0,
                    'applied_unit_price' => $appliedProduct['unit_price'] ?? 0,
                    'applied_line_total' => $appliedProduct['line_total'] ?? 0,
                    'discount_percent' => $discount['percent'] ?? 0,
                    'discount_amount' => $discount['amount'] ?? 0,
                    'discount_total' => $discount['amount'] ?? 0,
                    'discount_text' => $discount['text'] ?? null,
                    'total_percent' => 0,
                    'summary_text' => $summary['text'] ?? null,
                    'total_gift_value' => $summary['total_gift_value'] ?? 0,
                    'total_gift_items' => count($giftItems),
                    'base_total' => 0,
                ]));

                $appliedSaleItemId = $appliedProduct['sale_item_id'] ?? null;
                foreach ($giftItems as $gift) {
                    $erpPromotion->gifts()->create([
                        'applied_sale_item_id' => $appliedSaleItemId,
                        'sale_item_id' => $gift['sale_item_id'] ?? null,
                        'product_id' => $gift['product_id'],
                        'product_code' => $gift['product_code'] ?? null,
                        'product_name' => $gift['product_name'] ?? null,
                        'quantity' => $gift['quantity'] ?? 0,
                        'is_gift' => $gift['is_gift'] ?? true,
                    ]);
                }
            }
        } else {
            // Không có applied_products → lưu như promotion đơn
            $discount = $promo['discount'] ?? [];

            $erpPromotion = ErpOrderPromotion::create(array_merge($promoInfo, [
                'erp_order_id' => $erpOrderId,
                'sale_item_id' => null,
                'applied_product_id' => null,
                'applied_product_code' => null,
                'applied_product_name' => null,
                'applied_quantity' => 0,
                'applied_unit_price' => 0,
                'applied_line_total' => 0,
                'discount_percent' => $discount['percent'] ?? 0,
                'discount_amount' => $discount['amount'] ?? 0,
                'discount_total' => $summary['total_discount'] ?? $discount['total'] ?? 0,
                'discount_text' => $discount['text'] ?? null,
                'total_percent' => $summary['total_percent'] ?? 0,
                'summary_text' => $summary['text'] ?? null,
                'total_gift_value' => $summary['total_gift_value'] ?? 0,
                'total_gift_items' => count($promoGiftItems),
                'base_total' => $promo['base_total'] ?? 0,
            ]));

            foreach ($promoGiftItems as $gift) {
                $erpPromotion->gifts()->create([
                    'applied_sale_item_id' => null,
                    'sale_item_id' => $gift['sale_item_id'] ?? null,
                    'product_id' => $gift['product_id'],
                    'product_code' => $gift['product_code'] ?? null,
                    'product_name' => $gift['product_name'] ?? null,
                    'quantity' => $gift['quantity'] ?? 0,
                    'is_gift' => $gift['is_gift'] ?? true,
                ]);
            }
        }
    }

    /**
     * Trích xuất giá trị từ discount object (có thể bị "Over 9 levels deep")
     *
     * @param mixed $discount
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    private function extractDiscountValue($discount, $key, $default = 0)
    {
        if (!is_array($discount)) {
            return $default;
        }

        $value = $discount[$key] ?? $default;

        // Xử lý trường hợp "Over 9 levels deep, aborting normalization"
        if (is_string($value) && str_contains($value, 'Over 9 levels deep')) {
            return $default;
        }

        return $value;
    }

    /**
     * Lọc và validate danh sách gifts
     * Loại bỏ các gift bị truncate hoặc không hợp lệ
     *
     * @param array $rawGifts Danh sách gifts từ API
     * @return array Danh sách gifts hợp lệ
     */
    private function filterValidGifts($rawGifts)
    {
        if (!is_array($rawGifts)) {
            return [];
        }

        $validGifts = [];

        foreach ($rawGifts as $gift) {
            // Bỏ qua nếu gift là string (bị truncate "Over 9 levels deep")
            if (!is_array($gift)) {
                continue;
            }

            // Bỏ qua nếu không có product_id
            if (!isset($gift['product_id'])) {
                continue;
            }

            $validGifts[] = $gift;
        }

        return $validGifts;
    }

    /**
     * Lấy danh sách đơn từ ERP API
     */
    private function getOrdersFromERPAPI($customerId)
    {
        $url = env('ERP_API_URL') . '/api/orders?customer_id=' . $customerId;
        $apiKey = env('ERP_API_KEY');

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            // 'Authorization: Bearer ' . $apiKey
            'X-API-KEY: ' . env('ERP_API_KEY')
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if (curl_errno($ch)) {
            curl_close($ch);
            throw new \Exception('cURL Error: ' . curl_error($ch));
        }

        curl_close($ch);

        $data = json_decode($response, true);

        // Chuẩn hóa response
        if ($httpCode === 200 && isset($data['data'])) {
            return [
                'status' => 'success',
                'data' => $data['data']
            ];
        }

        return [
            'status' => 'error',
            'message' => $data['message'] ?? "HTTP {$httpCode}",
            'data' => []
        ];
    }

    /**
     * API: Kiểm tra trạng thái đơn hàng vừa tạo
     *
     * @param int $customerOrderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function checkOrderStatus($customerOrderId)
    {
        Log::info('[checkOrderStatus] Checking order', [
            'customer_order_id' => $customerOrderId
        ]);

        // Sử dụng Eloquent với relationship
        $order = CustomerOrder::with('erpOrder')->find($customerOrderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        $erpOrder = $order->erpOrder;

        return response()->json([
            'success' => true,
            'data' => [
                'customer_order_id' => $order->id,
                'sync_status' => $order->sync_status,
                'erp_order_id' => $order->erp_order_id,
                'erp_reference_no' => $order->erp_reference_no ?? $erpOrder?->reference_no,
                'scheduled_sync_at' => $order->scheduled_sync_at,
                'synced_at' => $order->synced_at,
                'sync_attempts' => $order->sync_attempts,
                'error' => $order->erp_error,
                'order_details' => $erpOrder ? [
                    'grand_total' => $erpOrder->grand_total,
                    'sale_status' => $erpOrder->sale_status,
                    'delivery_status' => $erpOrder->delivery_status,
                    'payment_status' => $erpOrder->payment_status
                ] : null
            ]
        ]);
    }

    /**
     * API: Lấy chi tiết đơn hàng hoàn chỉnh từ ERP
     *
     * @param int $erpOrderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getOrderDetail($erpOrderId)
    {
        // Sử dụng Eloquent với eager loading
        $order = ErpOrder::with(['items', 'promotions.gifts'])
            ->find($erpOrderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        // Transform response
        $data = $order->toArray();
        // $data['customer_order'] = $order->customerOrder;
        $data['is_synced'] = true;

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * API: Lấy chi tiết đơn hàng pending (chưa sync lên ERP)
     *
     * @param int $customerOrderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function getPendingOrderDetail($customerOrderId)
    {
        $order = CustomerOrder::with('items')->find($customerOrderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        // Nếu đơn đã sync, redirect sang ERP order detail
        if ($order->sync_status === CustomerOrder::STATUS_COMPLETED && $order->erp_order_id) {
            return $this->getOrderDetail($order->erp_order_id);
        }

        // Trả về thông tin đơn pending
        $data = [
            'id' => null, // Chưa có ERP order id
            'customer_order_id' => $order->id,
            'reference_no' => null, // Chưa có mã từ ERP
            'date' => $order->created_at?->format('Y-m-d'),
            'customer_id' => $order->customer_id,
            'warehouse_id' => $order->warehouse_id,
            'sales_user_id' => $order->sales_user_id,
            'note' => $order->note,
            'total' => $order->items->sum(fn($item) => $item->quantity * $item->unit_price),
            'product_discount' => 0,
            'order_discount' => 0,
            'grand_total' => $order->items->sum(fn($item) => $item->quantity * $item->unit_price),
            'sale_status' => 'pending',
            'delivery_status' => null,
            'payment_status' => null,
            'sync_status' => $order->sync_status,
            'sync_error' => $order->erp_error,
            'sync_attempts' => $order->sync_attempts,
            'scheduled_sync_at' => $order->scheduled_sync_at,
            'synced_at' => $order->synced_at,
            'created_at' => $order->created_at,
            'is_synced' => false,
            'items' => $order->items->map(fn($item) => [
                'product_id' => $item->product_id,
                // 'product_code' => $item->product_code,
                // 'product_name' => $item->product_name,
                'quantity' => $item->quantity,
                'unit_price' => $item->unit_price,
                'discount' => 0,
                'subtotal' => $item->quantity * $item->unit_price,
                'is_gift' => 0,
            ])->toArray(),
            'promotions' => [], // Chưa có khuyến mãi
        ];

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }

    /**
     * API: Retry sync đơn hàng bị lỗi (dành cho admin)
     *
     * @param int $customerOrderId
     * @return \Illuminate\Http\JsonResponse
     */
    public function retrySync($customerOrderId)
    {
        Log::info('[retrySync] START', [
            'customer_order_id' => $customerOrderId
        ]);

        // Sử dụng Eloquent Model
        $order = CustomerOrder::find($customerOrderId);

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy đơn hàng'
            ], 404);
        }

        if (!in_array($order->sync_status, [CustomerOrder::STATUS_FAILED, CustomerOrder::STATUS_RETRY])) {
            return response()->json([
                'success' => false,
                'message' => 'Đơn hàng không ở trạng thái có thể retry'
            ], 400);
        }

        // Reset để sync lại bằng Eloquent
        $order->update([
            'sync_status' => CustomerOrder::STATUS_PENDING,
            'sync_attempts' => 0,
            'scheduled_sync_at' => now(),
            'erp_error' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Đơn hàng đã được đưa vào hàng đợi sync lại'
        ]);
    }



    /**
     * API Webhook: Nhận thông báo cập nhật trạng thái đơn hàng từ ERP
     * Event: order.status_changed
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrderStatus(Request $request)
    {
        try {
            // Log payload nhận được
            $payload = $request->all();
            // Validate event type
            if (!isset($payload['event']) || $payload['event'] !== 'order.status_changed') {

                return response()->json([
                    'success' => false,
                    'message' => 'Invalid event type'
                ], 400);
            }

            // Lấy data từ payload
            $data = $payload['data'] ?? null;
            if (!$data || !isset($data['erp_order_id'])) {

                return response()->json([
                    'success' => false,
                    'message' => 'Missing required order data'
                ], 400);
            }

            // Tìm đơn hàng ERP theo erp_order_id
            $erpOrderId = $data['erp_order_id'];
            $order = ErpOrder::find($erpOrderId);

            if (!$order) {

                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng ERP',
                    'erp_order_id' => $erpOrderId
                ], 404);
            }

            $oldData = [
                'sale_status' => $order->sale_status,
                'delivery_status' => $order->delivery_status,
                'delivery_status_text' => $order->delivery_status_text,
                'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
                'phieu_xuat_api_code' => $order->phieu_xuat_api_code
            ];

            // Chuẩn bị dữ liệu cập nhật
            $updateData = [];

            // Cập nhật các trạng thái
            if (isset($data['sale_status'])) {
                $updateData['sale_status'] = $data['sale_status'];
            }

            if (isset($data['delivery_status'])) {
                $updateData['delivery_status'] = $data['delivery_status'];
            }

            if (isset($data['delivery_status_text'])) {
                $updateData['delivery_status_text'] = $data['delivery_status_text'];
            }

            if (isset($data['phieu_xuat_api_id'])) {
                $updateData['phieu_xuat_api_id'] = $data['phieu_xuat_api_id'];
            }

            if (isset($data['phieu_xuat_api_code'])) {
                $updateData['phieu_xuat_api_code'] = $data['phieu_xuat_api_code'];
            }

            // Cập nhật thời gian
            if (isset($data['updated_at'])) {
                $updateData['updated_at'] = $data['updated_at'];
            }

            // Thực hiện cập nhật
            if (!empty($updateData)) {
                $order->update($updateData);
                AuditLog::create([
                    'user_id' => null, // webhook ERP
                    'customer_id' => $order->customer_id ?? null,
                    'action' => 'update_order_status',
                    'table_name' => 'erp_orders',
                    'record_id' => $order->id,
                    'old_data' => $oldData,
                    'new_data' => [
                        'sale_status' => $order->sale_status,
                        'delivery_status' => $order->delivery_status,
                        'delivery_status_text' => $order->delivery_status_text,
                        'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
                        'phieu_xuat_api_code' => $order->phieu_xuat_api_code,
                        'updated_fields' => array_keys($updateData)
                    ],
                    'ip_address' => $request->ip()
                ]);
            } else {
                Log::warning('[updateOrderStatus] No fields to update', [
                    'erp_order_id' => $erpOrderId
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái đơn hàng thành công',
                'data' => [
                    'erp_order_id' => $order->id,
                    'reference_no' => $order->reference_no,
                    'sale_status' => $order->sale_status,
                    'delivery_status' => $order->delivery_status,
                    'delivery_status_text' => $order->delivery_status_text,
                    'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
                ]
            ], 200);
        } catch (\Exception $e) {
            Log::error('❌ [updateOrderStatus] Lỗi cập nhật trạng thái đơn ERP', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống khi cập nhật trạng thái đơn hàng',
                'error' => $e->getMessage()
            ], 500);
        }
    }


    /**
     * API Webhook: Nhận thông báo cập nhật trạng thái thanh toán từ ERP
     * Event: order.payment_updated
     *
     * Payload example:
     * {
     *   "event": "order.payment_updated",
     *   "data": {
     *     "erp_order_id": 12345,
     *     "reference_no": "SL2025-001234",
     *     "customer_id": 456,
     *     "warehouse_id": 7,
     *     "status_type": "payment",
     *     "old_payment_status": "pending",
     *     "new_payment_status": "paid",
     *     "payment_status": "paid",
     *     "grand_total": 1500000,
     *     "paid": 1500000,
     *     "con_no": 0,
     *     "phieu_xuat_api_id": 789,
     *     "updated_at": "2025-12-30 15:00:00",
     *     "payment_details": {...}
     *   },
     *   "sent_at": "2025-12-30T15:00:00+07:00",
     *   "source": "https://deverp.kimdopharma.com/"
     * }
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrderPaymentStatus(Request $request)
    {
        try {
            // Log payload nhận được
            $payload = $request->all();
            Log::info('💰 [updateOrderPaymentStatus] Nhận webhook cập nhật thanh toán từ ERP', [
                'ip' => $request->ip(),
                'payload' => $payload
            ]);

            // Validate event type
            if (!isset($payload['event']) || $payload['event'] !== 'order.payment_updated') {
                Log::warning('[updateOrderPaymentStatus] Invalid event type', [
                    'event' => $payload['event'] ?? null
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid event type'
                ], 400);
            }

            // Lấy data từ payload
            $data = $payload['data'] ?? null;
            if (!$data || !isset($data['erp_order_id'])) {
                Log::warning('[updateOrderPaymentStatus] Missing required data', [
                    'data' => $data
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Missing required order data'
                ], 400);
            }

            // Tìm đơn hàng ERP theo erp_order_id
            $erpOrderId = $data['erp_order_id'];
            $order = ErpOrder::find($erpOrderId);

            if (!$order) {
                Log::warning('[updateOrderPaymentStatus] ERP Order not found', [
                    'erp_order_id' => $erpOrderId,
                    'reference_no' => $data['reference_no'] ?? null
                ]);
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy đơn hàng ERP',
                    'erp_order_id' => $erpOrderId
                ], 404);
            }

            $oldData = [
                'payment_status' => $order->payment_status,
                'paid' => $order->paid,
                'grand_total' => $order->grand_total,
                'phieu_xuat_api_id' => $order->phieu_xuat_api_id
            ];

            // Chuẩn bị dữ liệu cập nhật
            $updateData = [];

            // Cập nhật trạng thái thanh toán
            if (isset($data['payment_status'])) {
                $updateData['payment_status'] = $data['payment_status'];
            }

            // Cập nhật số tiền đã thanh toán
            if (isset($data['paid'])) {
                $updateData['paid'] = $data['paid'];
            }

            // Cập nhật grand_total nếu có thay đổi
            if (isset($data['grand_total'])) {
                $updateData['grand_total'] = $data['grand_total'];
            }

            // Cập nhật phieu_xuat_api_id nếu có
            if (isset($data['phieu_xuat_api_id'])) {
                $updateData['phieu_xuat_api_id'] = $data['phieu_xuat_api_id'];
            }

            // Cập nhật thời gian
            if (isset($data['updated_at'])) {
                $updateData['updated_at'] = $data['updated_at'];
            }

            // Thực hiện cập nhật
            if (!empty($updateData)) {
                $order->update($updateData);

                AuditLog::create([
                    'user_id' => null, // webhook từ ERP nên không có user
                    'customer_id' => $order->customer_id ?? null,
                    'action' => 'update_payment_status',
                    'table_name' => 'erp_orders',
                    'record_id' => $order->id,
                    'old_data' => $oldData,
                    'new_data' => [
                        'payment_status' => $order->payment_status,
                        'paid' => $order->paid,
                        'grand_total' => $order->grand_total,
                        'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
                        'updated_fields' => array_keys($updateData)
                    ],
                    'ip_address' => $request->ip()
                ]);

                // Tính số tiền còn nợ
                $conNo = $order->grand_total - $order->paid;

                Log::info('✅ [updateOrderPaymentStatus] Cập nhật thanh toán thành công', [
                    'erp_order_id' => $erpOrderId,
                    'reference_no' => $order->reference_no,
                    'old_payment_status' => $data['old_payment_status'] ?? null,
                    'new_payment_status' => $data['new_payment_status'] ?? $data['payment_status'],
                    'paid_amount' => $order->paid,
                    'grand_total' => $order->grand_total,
                    'con_no' => $conNo,
                    'updated_fields' => array_keys($updateData)
                ]);
            } else {
                Log::warning('[updateOrderPaymentStatus] No fields to update', [
                    'erp_order_id' => $erpOrderId
                ]);
            }

            // Tính số tiền còn nợ cho response
            $remaining = $order->grand_total - $order->paid;

            return response()->json([
                'success' => true,
                'message' => 'Cập nhật trạng thái thanh toán thành công',
                'data' => [
                    'erp_order_id' => $order->id,
                    'reference_no' => $order->reference_no,
                    'payment_status' => $order->payment_status,
                    'paid' => $order->paid,
                    'grand_total' => $order->grand_total,
                    'con_no' => $remaining,
                    'phieu_xuat_api_id' => $order->phieu_xuat_api_id,
                ]
            ], 200);
        } catch (\Exception $e) {
            Log::error('❌ [updateOrderPaymentStatus] Lỗi cập nhật thanh toán đơn ERP', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Lỗi hệ thống khi cập nhật trạng thái thanh toán',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}