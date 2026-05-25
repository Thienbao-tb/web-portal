<?php

namespace App\Http\Controllers\API\SyncCustomer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Http;
use App\Models\AuditLog;

class SyncCustomerController extends Controller
{
    /**
     * ERP API Configuration
     */
    private $erpBaseUrl = 'https://erp.kimdopharma.com';
    private $erpApiKey = 'gszjgproqj4nivesvgs4564zjgproqjnivesv';

    /**
     * Các trường hợp lệ của bảng customers
     */
    private $validFields = [
        'id',
        'group_id',
        'group_name',
        'customer_group_id',
        'customer_group_name',
        'name',
        'customer_code',
        'company',
        'vat_no',
        'address',
        'city',
        'state',
        'postal_code',
        'country',
        'phone',
        'email',
        'cf1',
        'cf2',
        'cf3',
        'cf4',
        'cf5',
        'cf6',
        'invoice_footer',
        'payment_term',
        'logo',
        'award_points',
        'deposit_amount',
        'price_group_id',
        'price_group_name',
        'nobandau',
        'woo_customer_id',
        'gioitinh',
        'ngaysinh',
        'ghichu',
        'loaikhach',
        'facebook',
        'idimport',
        'santmdt_customer_id',
        'external_id',
        'bank_account',
        'vat_address',
        'name_buy_vat',
        'contact',
        'city_id',
        'warehouse_id',
        'created',
        'user_init',
        'updated',
        'list_nhanvien',
        'is_warehouse_temp',
        'is_default_warehouse',
        'address_new',
        'city_id_new',
        'ward_id_new',
        'new_address_detail',
        'province_ids_new',
        'area_ids',
        'name_buy_orders',
        'cccd',
        'account_phone',
        'account_email',
        'account_password',
        'account_active',
        'account_created_at',
        'account_updated_at',
        'first_login_at',
        'last_password_change_at',
        'sync_at'
    ];

    /**
     * API chính để đồng bộ customers từ hệ thống A sang B
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sync(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'action' => 'required|in:create,update,delete,bulk_delete',
            'data' => 'required_unless:action,delete,bulk_delete',
            'id' => 'required_if:action,delete,update|integer',
            'ids' => 'required_if:action,bulk_delete|array|min:1',
            'ids.*' => 'integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $action = $request->input('action');

        try {
            switch ($action) {
                case 'create':
                    return $this->createCustomer($request);
                case 'update':
                    return $this->updateCustomer($request);
                case 'delete':
                    return $this->deleteCustomer($request);
                case 'bulk_delete':
                    return $this->bulkDeleteCustomers($request);
                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid action'
                    ], 400);
            }
        } catch (\Exception $e) {
            Log::error('Sync Customer Error: ' . $e->getMessage(), [
                'action' => $action,
                'data' => $request->all(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Sync failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tạo mới customer
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    private function createCustomer(Request $request)
    {
        $data = $request->input('data');

        // Lọc, điền null cho trường thiếu (INSERT)
        $filteredData = $this->filterValidFields($data, true);
        $filteredData['sync_at'] = now();

        // Kiểm tra xem customer đã tồn tại chưa (dựa trên id)
        if (isset($filteredData['id'])) {
            $exists = DB::table('customers')->where('id', $filteredData['id'])->exists();
            if ($exists) {
                // Nếu đã tồn tại, thực hiện update thay vì insert
                DB::table('customers')
                    ->where('id', $filteredData['id'])
                    ->update($filteredData);

                Log::info('Customer already exists, updated instead of create', ['id' => $filteredData['id']]);

                return response()->json([
                    'success' => true,
                    'message' => 'Customer already exists, updated instead',
                    'action' => 'updated',
                    'id' => $filteredData['id']
                ]);
            }
        }

        // Insert customer mới
        $id = DB::table('customers')->insertGetId($filteredData);

        AuditLog::create([
            'user_id' => null,
            'action' => 'create',
            'table_name' => 'customers',
            'record_id' => $id,
            'old_data' => null,
            'new_data' => $filteredData,
            'ip_address' => $request->ip()
        ]);

        Log::info('Customer created via sync', ['id' => $id]);

        return response()->json([
            'success' => true,
            'message' => 'Customer created successfully',
            'action' => 'created',
            'id' => $id
        ], 201);
    }

    /**
     * Cập nhật customer
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    private function updateCustomer(Request $request)
    {
        $id = $request->input('id');
        $data = $request->input('data');

        // Lấy customer hiện tại
        $customer = DB::table('customers')->where('id', $id)->first();

        // Nếu chưa tồn tại → tạo mới
        if (!$customer) {

            $data['id'] = $id;
            $filteredData = $this->filterValidFields($data, true);
            $filteredData['sync_at'] = now();

            DB::table('customers')->insert($filteredData);

            AuditLog::create([
                'user_id' => null,
                'action' => 'create',
                'table_name' => 'customers',
                'record_id' => $id,
                'old_data' => null,
                'new_data' => $filteredData,
                'ip_address' => $request->ip()
            ]);

            Log::info('Customer not found, created instead', ['id' => $id]);

            return response()->json([
                'success' => true,
                'message' => 'Customer not found, created instead',
                'action' => 'created',
                'id' => $id
            ], 201);
        }

        // Lọc dữ liệu update
        $filteredData = $this->filterValidFields($data, false);
        unset($filteredData['id']);

        $filteredData['updated'] = now();
        $filteredData['sync_at'] = now();

        DB::table('customers')
            ->where('id', $id)
            ->update($filteredData);

        // Audit log UPDATE
        AuditLog::create([
            'action' => 'update',
            'table_name' => 'customers',
            'record_id' => $id,
            'old_data' => (array) $customer,
            'new_data' => $filteredData,
            'ip_address' => $request->ip()
        ]);

        Log::info('Customer updated via sync', ['id' => $id]);

        return response()->json([
            'success' => true,
            'message' => 'Customer updated successfully',
            'action' => 'updated',
            'id' => $id
        ]);
    }

    /**
     * Xóa customer
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    private function deleteCustomer(Request $request)
    {
        $id = $request->input('id');

        // Lấy dữ liệu customer trước khi delete
        $customer = DB::table('customers')->where('id', $id)->first();

        if (!$customer) {
            return response()->json([
                'success' => true,
                'message' => 'Không tìm thấy customer để xóa, id không tồn tại',
                'action' => 'skipped',
                'id' => $id
            ]);
        }

        DB::table('customers')->where('id', $id)->delete();

        $deletedUsers = $this->deleteRelatedUsers([$id]);

        // Audit log
        AuditLog::create([
            'action' => 'delete',
            'table_name' => 'customers',
            'record_id' => $id,
            'old_data' => (array) $customer,
            'new_data' => null,
            'ip_address' => $request->ip()
        ]);

        Log::info('Customer deleted via sync', ['id' => $id, 'related_users_disabled' => $deletedUsers]);

        return response()->json([
            'success' => true,
            'message' => 'Customer deleted successfully',
            'action' => 'deleted',
            'id' => $id,
            'related_users_disabled' => $deletedUsers
        ]);
    }

    /**
     * Xóa hàng loạt customers theo danh sách ID
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    private function bulkDeleteCustomers(Request $request)
    {
        $ids = $request->input('ids');

        // Lấy danh sách customers tồn tại trước khi xóa
        $existingCustomers = DB::table('customers')
            ->whereIn('id', $ids)
            ->get();

        $existingIds = $existingCustomers->pluck('id')->toArray();
        $notFoundIds = array_values(array_diff($ids, $existingIds));

        if (empty($existingIds)) {
            return response()->json([
                'success' => true,
                'message' => 'Không tìm thấy customer nào để xóa, tất cả IDs đều không tồn tại',
                'action' => 'skipped',
                'deleted_count' => 0,
                'not_found_ids' => $notFoundIds
            ]);
        }

        DB::table('customers')->whereIn('id', $existingIds)->delete();

        $deletedUsers = $this->deleteRelatedUsers($existingIds);

        // Audit log cho từng record đã xóa
        foreach ($existingCustomers as $customer) {
            AuditLog::create([
                'action' => 'delete',
                'table_name' => 'customers',
                'record_id' => $customer->id,
                'old_data' => (array) $customer,
                'new_data' => null,
                'ip_address' => $request->ip()
            ]);
        }

        Log::info('Bulk delete customers via sync', [
            'deleted_ids' => $existingIds,
            'deleted_count' => count($existingIds),
            'not_found_ids' => $notFoundIds,
            'related_users_disabled' => $deletedUsers
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Bulk delete completed',
            'action' => 'bulk_deleted',
            'deleted_count' => count($existingIds),
            'deleted_ids' => $existingIds,
            'not_found_ids' => $notFoundIds,
            'related_users_disabled' => $deletedUsers
        ]);
    }

    /**
     * Vô hiệu hóa users liên quan đến danh sách customer IDs (đặt status = 0)
     * Điều kiện: id_customer IN ($ids) AND id_users_erp IS NULL
     *
     * @param array $customerIds
     * @return array Danh sách user IDs đã bị disable
     */
    private function deleteRelatedUsers(array $customerIds): array
    {
        if (empty($customerIds)) {
            return [];
        }

        $relatedUsers = DB::table('users')
            ->whereIn('id_customer', $customerIds)
            ->whereNull('id_users_erp')
            ->get();

        if ($relatedUsers->isEmpty()) {
            return [];
        }

        $userIds = $relatedUsers->pluck('id')->toArray();

        DB::table('users')
            ->whereIn('id', $userIds)
            ->update(['status' => 0]);

        Log::info('Đã vô hiệu hóa các user liên quan do xóa khách hàng', [
            'customer_ids' => $customerIds,
            'user_ids_disabled' => $userIds,
        ]);

        return $userIds;
    }

    /**
     * Lọc chỉ lấy các trường hợp lệ
     *
     * @param array $data
     * @return array
     */
    /**
     * Lọc chỉ lấy các trường hợp lệ
     *
     * @param array $data
     * @param bool $fillMissing - true: gán null cho các trường thiếu (dùng khi INSERT)
     *                           false: chỉ lấy các trường có trong data (dùng khi UPDATE)
     * @return array
     */
    private function filterValidFields(array $data, bool $fillMissing = false): array
    {
        $filtered = array_intersect_key($data, array_flip($this->validFields));

        if ($fillMissing) {
            // Các trường hợp lệ không có trong data sẽ được gán null (INSERT)
            foreach ($this->validFields as $field) {
                if (!array_key_exists($field, $filtered)) {
                    $filtered[$field] = null;
                }
            }
        }

        // Xử lý các giá trị date/datetime không hợp lệ từ ERP
        if (isset($filtered['ngaysinh']) && ($filtered['ngaysinh'] === '0000-00-00' || $filtered['ngaysinh'] === '')) {
            $filtered['ngaysinh'] = null;
        }

        $datetimeFields = ['created', 'updated', 'account_created_at', 'account_updated_at', 'first_login_at', 'last_password_change_at'];
        foreach ($datetimeFields as $field) {
            if (isset($filtered[$field]) && ($filtered[$field] === '0000-00-00 00:00:00' || $filtered[$field] === '')) {
                $filtered[$field] = null;
            }
        }

        return $filtered;
    }

    /**
     * API để lấy danh sách customers (hỗ trợ việc kiểm tra đồng bộ)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getCustomers(Request $request)
    {
        $perPage = $request->input('per_page', 100);
        $page = $request->input('page', 1);

        $customers = DB::table('customers')
            ->orderBy('id')
            ->paginate($perPage, ['*'], 'page', $page);

        return response()->json([
            'success' => true,
            'data' => $customers
        ]);
    }



    /**
     * API để xóa tất cả customers và đồng bộ lại từ đầu
     * CẢNH BÁO: Chỉ dùng khi cần reset hoàn toàn
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function fullSync(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'data' => 'required|array',
            'confirm_reset' => 'required|boolean|accepted'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422);
        }

        $data = $request->input('data');

        DB::beginTransaction();

        try {
            // Xóa tất cả customers hiện tại
            DB::table('customers')->truncate();

            // Insert tất cả customers mới
            $chunks = array_chunk($data, 500); // Insert theo batch 500 records
            $inserted = 0;

            foreach ($chunks as $chunk) {
                $filteredChunk = array_map(function ($item) {
                    return $this->filterValidFields($item, true);
                }, $chunk);

                DB::table('customers')->insert($filteredChunk);
                $inserted += count($filteredChunk);
            }

            DB::commit();

            Log::info('Full sync completed', ['inserted' => $inserted]);

            return response()->json([
                'success' => true,
                'message' => 'Full sync completed',
                'inserted' => $inserted
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Đồng bộ tất cả customers từ ERP lần đầu tiên
     * Gọi API của ERP và import toàn bộ dữ liệu
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function initialSyncFromErp(Request $request)
    {
        // Tăng giới hạn thời gian và memory cho 40k+ records
        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        // Disable query log để tiết kiệm memory
        DB::disableQueryLog();

        $startTime = microtime(true);

        // Tùy chọn
        $truncateFirst = $request->input('truncate_first', true); // Mặc định true cho lần đầu
        $limit = $request->input('limit', 500); // Số record mỗi trang

        try {
            // Bước 1: Lấy thống kê từ ERP
            $statsResponse = $this->callErpApi('/api_sync/customers_stats');

            if ($statsResponse['status'] !== 'ok') {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to get stats from ERP',
                    'error' => $statsResponse
                ], 500);
            }

            $totalCustomers = $statsResponse['data']['total_customers'] ?? 0;
            $totalPages = ceil($totalCustomers / $limit);

            Log::info('Starting BULK initial sync from ERP', [
                'total_customers' => $totalCustomers,
                'total_pages' => $totalPages,
                'limit' => $limit,
                'truncate_first' => $truncateFirst
            ]);

            // Bước 2: Truncate và tắt constraints để insert nhanh hơn
            if ($truncateFirst) {
                DB::statement('SET FOREIGN_KEY_CHECKS=0;');
                DB::statement('SET UNIQUE_CHECKS=0;');
                DB::table('customers')->truncate();
                Log::info('Truncated customers table');
            }

            $results = [
                'total_processed' => 0,
                'failed' => 0,
                'errors' => [],
                'pages_processed' => 0
            ];

            // Bước 3: Xử lý song song nhiều trang cùng lúc bằng cách gom data
            $allCustomers = [];
            $batchSize = 2000; // Insert 2000 records mỗi lần

            for ($page = 1; $page <= $totalPages; $page++) {
                try {
                    $customersResponse = $this->callErpApi('/api_sync/customers', [
                        'page' => $page,
                        'limit' => $limit
                    ]);

                    if ($customersResponse['status'] !== 'ok') {
                        $results['errors'][] = "Page {$page}: Failed to fetch";
                        continue;
                    }

                    $customers = $customersResponse['data']['customers'] ?? [];

                    // DEBUG: Log số lượng records nhận được từ API (chỉ 3 page đầu)
                    if ($page <= 3) {
                        Log::info("Page {$page} received", [
                            'count' => count($customers)
                        ]);
                    }

                    if (empty($customers)) {
                        Log::info("Page {$page}: Empty customers, breaking loop");
                        break;
                    }

                    // Lọc và gom data
                    foreach ($customers as $customer) {
                        $filtered = $this->filterValidFields($customer, true);
                        if (!empty($filtered)) {
                            $allCustomers[] = $filtered;
                        }
                    }

                    $results['pages_processed']++;

                    // Khi gom đủ batchSize hoặc là trang cuối, insert vào DB
                    if (count($allCustomers) >= $batchSize || $page == $totalPages) {
                        $insertCount = $this->bulkInsertCustomers($allCustomers, $truncateFirst);
                        $results['total_processed'] += $insertCount;
                        $allCustomers = []; // Reset buffer

                        // Log tiến độ
                        Log::info("Sync progress: {$results['total_processed']}/{$totalCustomers}");
                    }

                    // Check if no more pages
                    $hasMore = $customersResponse['data']['pagination']['has_more'] ?? false;
                    if (!$hasMore) {
                        break;
                    }
                } catch (\Exception $e) {
                    $results['errors'][] = "Page {$page}: " . $e->getMessage();
                    Log::error("Error syncing page {$page}", ['error' => $e->getMessage()]);
                }
            }

            // Insert phần còn lại nếu có
            if (!empty($allCustomers)) {
                $insertCount = $this->bulkInsertCustomers($allCustomers, $truncateFirst);
                $results['total_processed'] += $insertCount;
            }

            // Bật lại constraints
            if ($truncateFirst) {
                DB::statement('SET UNIQUE_CHECKS=1;');
                DB::statement('SET FOREIGN_KEY_CHECKS=1;');
            }

            $executionTime = round(microtime(true) - $startTime, 2);

            Log::info('BULK initial sync completed', [
                'total_processed' => $results['total_processed'],
                'execution_time' => $executionTime . 's',
                'records_per_second' => $results['total_processed'] > 0 ? round($results['total_processed'] / $executionTime, 0) : 0
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Initial sync from ERP completed',
                'results' => $results,
                'stats' => [
                    'total_in_erp' => $totalCustomers,
                    'total_synced' => $results['total_processed'],
                    'execution_time' => $executionTime . 's',
                    'records_per_second' => $results['total_processed'] > 0 ? round($results['total_processed'] / $executionTime, 0) : 0
                ]
            ]);
        } catch (\Exception $e) {
            // Đảm bảo bật lại constraints nếu có lỗi
            DB::statement('SET UNIQUE_CHECKS=1;');
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

            Log::error('Initial sync from ERP failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Initial sync failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Đồng bộ incremental - chỉ lấy customers đã thay đổi từ lần sync cuối
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function incrementalSyncFromErp(Request $request)
    {
        $startTime = microtime(true);

        // Lấy timestamp của lần sync cuối (từ request hoặc từ DB)
        $updatedSince = $request->input('updated_since');

        if (!$updatedSince) {
            // Nếu không có, lấy từ record mới nhất trong DB
            $lastUpdated = DB::table('customers')
                ->max('updated');

            if ($lastUpdated) {
                $updatedSince = $lastUpdated;
            } else {
                return response()->json([
                    'success' => false,
                    'message' => 'No updated_since provided and no existing data found. Please run initial sync first.'
                ], 400);
            }
        }

        $limit = $request->input('limit', 500);

        try {
            $results = [
                'created' => 0,
                'updated' => 0,
                'failed' => 0,
                'errors' => [],
                'pages_processed' => 0
            ];

            $page = 1;
            $hasMore = true;

            while ($hasMore) {
                $customersResponse = $this->callErpApi('/api_sync/customers', [
                    'page' => $page,
                    'limit' => $limit,
                    'updated_since' => $updatedSince
                ]);

                if ($customersResponse['status'] !== 'ok') {
                    $results['errors'][] = "Page {$page}: Failed to fetch from ERP";
                    break;
                }

                $customers = $customersResponse['data']['customers'] ?? [];

                if (empty($customers)) {
                    break;
                }

                // Process batch
                $pageResults = $this->processSyncBatchOptimized($customers, false);

                $results['created'] += $pageResults['created'];
                $results['updated'] += $pageResults['updated'];
                $results['failed'] += $pageResults['failed'];
                if (!empty($pageResults['errors'])) {
                    $results['errors'] = array_merge($results['errors'], array_slice($pageResults['errors'], 0, 5));
                }
                $results['pages_processed']++;

                $hasMore = $customersResponse['data']['pagination']['has_more'] ?? false;
                $page++;

                usleep(10000); // Giảm xuống 10ms
            }

            $executionTime = round(microtime(true) - $startTime, 2);

            Log::info('Incremental sync from ERP completed', array_merge($results, [
                'updated_since' => $updatedSince,
                'execution_time' => $executionTime . 's'
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Incremental sync from ERP completed',
                'results' => $results,
                'stats' => [
                    'updated_since' => $updatedSince,
                    'execution_time' => $executionTime . 's'
                ]
            ]);
        } catch (\Exception $e) {
            Log::error('Incremental sync from ERP failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Incremental sync failed: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Bulk insert customers - TỐI ƯU CAO CHO 40K+ RECORDS
     * Sử dụng raw SQL để đạt tốc độ tối đa
     *
     * @param array $customers
     * @param bool $insertOnly
     * @return int Số records đã insert
     */
    private function bulkInsertCustomers(array $customers, bool $insertOnly = true): int
    {
        if (empty($customers)) {
            return 0;
        }

        try {
            if ($insertOnly) {
                // Insert thẳng không check - nhanh nhất
                // Chia thành chunks nhỏ hơn để tránh max_allowed_packet
                $chunks = array_chunk($customers, 200); // Giảm xuống 200 để tránh lỗi
                $inserted = 0;

                foreach ($chunks as $chunkIndex => $chunk) {
                    try {
                        DB::table('customers')->insert($chunk);
                        $inserted += count($chunk);
                    } catch (\Exception $chunkE) {
                        Log::warning("Chunk {$chunkIndex} failed, trying individual insert", [
                            'error' => $chunkE->getMessage()
                        ]);

                        // Fallback: insert từng record trong chunk bị lỗi
                        foreach ($chunk as $record) {
                            try {
                                DB::table('customers')->insert($record);
                                $inserted++;
                            } catch (\Exception $recordE) {
                                Log::debug("Record insert failed", [
                                    'id' => $record['id'] ?? 'unknown',
                                    'error' => $recordE->getMessage()
                                ]);
                            }
                        }
                    }
                }

                return $inserted;
            } else {
                // Upsert cho trường hợp không truncate
                $updateColumns = array_diff($this->validFields, ['id']);

                $chunks = array_chunk($customers, 500);
                $processed = 0;

                foreach ($chunks as $chunk) {
                    DB::table('customers')->upsert($chunk, ['id'], $updateColumns);
                    $processed += count($chunk);
                }

                return $processed;
            }
        } catch (\Exception $e) {
            Log::error('Bulk insert failed', ['error' => $e->getMessage()]);

            // Fallback: insert từng record
            $inserted = 0;
            foreach ($customers as $customer) {
                try {
                    if ($insertOnly) {
                        DB::table('customers')->insert($customer);
                    } else {
                        DB::table('customers')->updateOrInsert(['id' => $customer['id']], $customer);
                    }
                    $inserted++;
                } catch (\Exception $innerE) {
                    // Skip lỗi, tiếp tục
                }
            }
            return $inserted;
        }
    }

    /**
     * API Debug: Test lấy 1 page từ ERP để xem cấu trúc data
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function debugErpData(Request $request)
    {
        $page = $request->input('page', 1);
        $limit = $request->input('limit', 10);

        try {
            $response = $this->callErpApi('/api_sync/customers', [
                'page' => $page,
                'limit' => $limit
            ]);

            $customers = $response['data']['customers'] ?? [];
            $firstCustomer = $customers[0] ?? null;

            return response()->json([
                'success' => true,
                'erp_response_status' => $response['status'] ?? 'unknown',
                'total_records_in_page' => count($customers),
                'pagination' => $response['data']['pagination'] ?? null,
                'first_customer_keys' => $firstCustomer ? array_keys($firstCustomer) : [],
                'first_customer_data' => $firstCustomer,
                'valid_fields_in_controller' => $this->validFields,
                'filtered_first_customer' => $firstCustomer ? $this->filterValidFields($firstCustomer) : null
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy thống kê từ ERP
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function getErpStats()
    {
        try {
            $statsResponse = $this->callErpApi('/api_sync/customers_stats');

            if ($statsResponse['status'] !== 'ok') {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to get stats from ERP',
                    'error' => $statsResponse
                ], 500);
            }

            // Lấy thống kê local để so sánh
            $localStats = [
                'total_customers' => DB::table('customers')->count(),
                'last_updated' => DB::table('customers')->max('updated')
            ];

            return response()->json([
                'success' => true,
                'erp_stats' => $statsResponse['data'],
                'local_stats' => $localStats,
                'diff' => [
                    'count_difference' => ($statsResponse['data']['total_customers'] ?? 0) - $localStats['total_customers']
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to get stats: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Gọi API của ERP
     *
     * @param string $endpoint
     * @param array $params
     * @return array
     */
    private function callErpApi(string $endpoint, array $params = []): array
    {
        $url = $this->erpBaseUrl . $endpoint;

        $response = Http::withHeaders([
            'X-API-KEY' => $this->erpApiKey,
            'Accept' => 'application/json',
            'Content-Type' => 'application/json'
        ])
            ->timeout(120) // Tăng timeout lên 120s
            ->connectTimeout(30)
            ->get($url, $params);

        if (!$response->successful()) {
            Log::error('ERP API call failed', [
                'url' => $url,
                'params' => $params,
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return [
                'status' => 'error',
                'message' => 'HTTP ' . $response->status() . ': ' . $response->body()
            ];
        }

        return $response->json();
    }

    /**
     * Xử lý batch customers - PHIÊN BẢN TỐI ƯU
     * Sử dụng upsert để giảm số lượng queries
     *
     * @param array $customers
     * @param bool $insertOnly - Nếu true, chỉ insert (dùng khi đã truncate)
     * @return array
     */
    private function processSyncBatchOptimized(array $customers, bool $insertOnly = false): array
    {
        $results = [
            'created' => 0,
            'updated' => 0,
            'failed' => 0,
            'errors' => []
        ];

        if (empty($customers)) {
            return $results;
        }

        // Lọc và chuẩn bị dữ liệu
        // $insertOnly=true → INSERT (fill null) ; false → upsert (ERP gửi full record nên vẫn fill null)
        $preparedData = [];
        foreach ($customers as $index => $customerData) {
            $filteredData = $this->filterValidFields($customerData, true);

            if (!isset($filteredData['id'])) {
                $results['failed']++;
                $results['errors'][] = "Index {$index}: Missing 'id' field";
                continue;
            }

            $filteredData['sync_at'] = now();
            $preparedData[] = $filteredData;
        }

        if (empty($preparedData)) {
            return $results;
        }

        try {
            if ($insertOnly) {
                // Chỉ insert (đã truncate trước đó) - Batch insert
                DB::table('customers')->insert($preparedData);
                $results['created'] = count($preparedData);
            } else {
                // Sử dụng upsert - 1 query duy nhất cho cả insert và update
                // Cột 'id' là unique key
                $updateColumns = array_diff($this->validFields, ['id']);

                DB::table('customers')->upsert(
                    $preparedData,
                    ['id'], // Unique key để check
                    $updateColumns // Các cột sẽ update nếu đã tồn tại
                );

                // Không thể phân biệt chính xác created vs updated với upsert
                // Nên ghi tổng số processed
                $results['updated'] = count($preparedData);
            }
        } catch (\Exception $e) {
            $results['failed'] = count($preparedData);
            $results['errors'][] = "Batch error: " . $e->getMessage();

            // Fallback: thử insert từng record nếu batch fail
            Log::warning('Batch upsert failed, trying individual inserts', ['error' => $e->getMessage()]);

            foreach ($preparedData as $data) {
                try {
                    DB::table('customers')->updateOrInsert(
                        ['id' => $data['id']],
                        $data
                    );
                    $results['failed']--;
                    $results['updated']++;
                } catch (\Exception $innerE) {
                    // Giữ nguyên failed count
                    $results['errors'][] = "ID {$data['id']}: " . $innerE->getMessage();
                }
            }
        }

        return $results;
    }

    /**
     * Xử lý batch customers - insert hoặc update (PHIÊN BẢN CŨ - backup)
     *
     * @param array $customers
     * @param bool $insertOnly - Nếu true, chỉ insert (dùng khi đã truncate)
     * @return array
     */
    private function processSyncBatch(array $customers, bool $insertOnly = false): array
    {
        $results = [
            'created' => 0,
            'updated' => 0,
            'failed' => 0,
            'errors' => []
        ];

        foreach ($customers as $index => $customerData) {
            try {
                $filteredData = $this->filterValidFields($customerData, true);

                if (!isset($filteredData['id'])) {
                    $results['failed']++;
                    $results['errors'][] = "Index {$index}: Missing 'id' field";
                    continue;
                }

                $id = $filteredData['id'];

                if ($insertOnly) {
                    // Chỉ insert (đã truncate trước đó)
                    DB::table('customers')->insert($filteredData);
                    $results['created']++;
                } else {
                    // Upsert: check exists rồi insert hoặc update
                    $exists = DB::table('customers')->where('id', $id)->exists();

                    if ($exists) {
                        $updateData = $filteredData;
                        unset($updateData['id']);
                        $updateData['sync_at'] = now();

                        DB::table('customers')
                            ->where('id', $id)
                            ->update($updateData);

                        $results['updated']++;
                    } else {
                        $filteredData['sync_at'] = now();
                        DB::table('customers')->insert($filteredData);
                        $results['created']++;
                    }
                }
            } catch (\Exception $e) {
                $results['failed']++;
                $results['errors'][] = "ID " . ($filteredData['id'] ?? 'unknown') . ": " . $e->getMessage();
            }
        }

        return $results;
    }
}
