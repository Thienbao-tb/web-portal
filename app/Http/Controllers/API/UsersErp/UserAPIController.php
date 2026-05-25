<?php

namespace App\Http\Controllers\API\UsersErp;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Warehouse;
use App\Models\CustomerType;
use App\Models\AdminProfile;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class UserAPIController extends Controller
{
    /**
     * Đồng bộ dữ liệu người dùng từ ERP
     * KHÔNG dùng transaction vì SET IDENTITY_INSERT conflict với transaction
     */
    public function storeCustomerFromErp(Request $request)
    {
        try {
            Log::info('===== [ERP SYNC START] Nhận request đồng bộ người dùng =====', [
                'time' => now()->toDateTimeString(),
                'ip' => $request->ip(),
                'payload_size' => strlen($request->getContent()),
            ]);

            $jsonData = json_decode($request->getContent(), true);

            if (!$jsonData) {

                return $this->error([], 'JSON không hợp lệ!');
            }

            /**
             * 1️⃣ Xử lý Roles trước
             */
            if (!empty($jsonData['groups']) && is_array($jsonData['groups'])) {


                foreach ($jsonData['groups'] as $group) {
                    if (empty($group['id']) || empty($group['name'])) continue;

                    $this->syncRole($group);
                }
            }

            /**
             * 2️⃣ Xử lý Warehouses
             */
            if (!empty($jsonData['warehouses']) && is_array($jsonData['warehouses'])) {


                foreach ($jsonData['warehouses'] as $wh) {
                    if (empty($wh['id'])) continue;

                    $this->syncWarehouse($wh);
                }
            }

            /**
             * 3️⃣ Xử lý Customer Groups
             */
            if (!empty($jsonData['customer_groups']) && is_array($jsonData['customer_groups'])) {


                foreach ($jsonData['customer_groups'] as $ct) {
                    if (empty($ct['id'])) continue;

                    $this->syncCustomerGroup($ct);
                }
            }

            /**
             * 4️⃣ Xử lý user_data_change (single user update)
             */
            if (!empty($jsonData['user_data_change']) && is_array($jsonData['user_data_change'])) {

                $data = $jsonData['user_data_change'];
                $insertPassword = $jsonData['insert_password'] ?? null;
                $operation = $jsonData['op'] ?? 'unknown';

                if (!empty($data['id'])) {
                    $this->syncSingleUser($data, $insertPassword, $operation);
                }
            }

            /**
             * 5️⃣ Xử lý danh sách users (bulk sync)
             */
            if (!empty($jsonData['users']) && is_array($jsonData['users'])) {


                foreach ($jsonData['users'] as $u) {
                    if (empty($u['id'])) continue;

                    $this->syncSingleUser($u, null, 'bulk_sync');
                }
            }



            return $this->success([], 'Đã xử lý và cập nhật người dùng từ JSON thành công!');
        } catch (\Exception $e) {
            Log::error('[ERP SYNC ERROR]', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);
            return $this->error([], 'Lỗi khi xử lý JSON: ' . $e->getMessage());
        }
    }

    /**
     * Đồng bộ Role (không cần IDENTITY_INSERT vì đã tắt auto-increment)
     */
    private function syncRole(array $group)
    {
        try {
            $roleId = (int)$group['id'];

            Role::updateOrCreate(
                ['id' => $roleId],
                [
                    'name' => $group['name'],
                    'display_name' => $group['description'] ?? $group['name'],
                    'description' => $group['description'] ?? null,
                ]
            );
        } catch (\Exception $e) {
            Log::error('[ERP SYNC] Lỗi khi đồng bộ Role', [
                'role_id' => $group['id'] ?? null,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Đồng bộ Warehouse (không cần IDENTITY_INSERT vì đã tắt auto-increment)
     */
    private function syncWarehouse(array $wh)
    {
        try {
            $warehouseId = (int)$wh['id']; // ID từ ERP
            $externalId = $wh['external_id'] ?? null; // ID nội bộ

            Warehouse::updateOrCreate(
                ['id' => $warehouseId],
                [
                    'code' => $wh['code'] ?? null,
                    'name' => $wh['name'] ?? null,
                    'external_id' => $externalId,
                ]
            );
        } catch (\Exception $e) {
            Log::error('[ERP SYNC] Lỗi khi đồng bộ Warehouse', [
                'warehouse_id' => $wh['id'] ?? null,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Đồng bộ Customer Group (có thể cần IDENTITY_INSERT nếu vẫn bật)
     */
    private function syncCustomerGroup(array $ct)
    {
        try {
            $customerGroupId = (int)$ct['id'];
            $existingCustomerGroup = CustomerType::find($customerGroupId);

            if ($existingCustomerGroup) {
                // Update existing
                $existingCustomerGroup->update([
                    'name' => $ct['name'] ?? null,
                    'external_id' => $ct['external_id'] ?? null,
                ]);
            } else {
                // Kiểm tra xem bảng có IDENTITY không
                try {
                    // Thử insert với IDENTITY_INSERT
                    DB::statement("SET IDENTITY_INSERT customer_groups ON");

                    DB::table('customer_groups')->insert([
                        'id' => $customerGroupId,
                        'name' => $ct['name'] ?? null,
                        'external_id' => $ct['external_id'] ?? null,
                    ]);

                    DB::statement("SET IDENTITY_INSERT customer_groups OFF");
                } catch (\Exception $identityError) {
                    // Nếu lỗi IDENTITY, thử insert bình thường
                    CustomerType::create([
                        'id' => $customerGroupId,
                        'name' => $ct['name'] ?? null,
                        'external_id' => $ct['external_id'] ?? null,
                    ]);
                }
            }
        } catch (\Exception $e) {
            Log::error('[ERP SYNC] Lỗi khi đồng bộ Customer Group', [
                'customer_group_id' => $ct['id'] ?? null,
                'error' => $e->getMessage(),
            ]);
            throw $e;
        }
    }

    /**
     * Đồng bộ một user đơn lẻ (tạo mới hoặc cập nhật)
     */
    private function syncSingleUser(array $userData, $insertPassword = null, $operation = 'sync')
    {
        try {
            $erpUserId = (int)$userData['id']; // ID từ ERP

            // 1. Tìm user theo id_users_erp (thay vì id)
            $existingUser = User::where('id_users_erp', $erpUserId)->first();

            $userFields = [
                'username' => $userData['username'] ?? null,
                'type' => $userData['type'] ?? '1',
                'status' => $userData['status'] ?? 1,
                'id_users_erp' => $erpUserId, // Lưu ID từ ERP
                'id_customer' => null, // Set null như yêu cầu
            ];

            // Chỉ set password khi:
            // - User mới hoặc
            // - Có insert_password từ ERP
            if (!$existingUser) {
                $userFields['password'] = !empty($insertPassword)
                    ? Hash::make($insertPassword)
                    : Hash::make('12345678aA'); // Mặc định
            } elseif (!empty($insertPassword)) {
                $userFields['password'] = Hash::make($insertPassword);
            }

            if ($existingUser) {
                // Update existing user
                $existingUser->update($userFields);
                $userId = $existingUser->id; // ID tự tăng trong database
            } else {
                // Tạo user mới (id sẽ tự tăng)
                $newUser = User::create($userFields);
                $userId = $newUser->id; // ID tự tăng trong database
            }

            // 2. Tạo/cập nhật Admin Profile (dùng $userId tự tăng)
            $profileData = [
                'email' => $userData['email'] ?? null,
                'first_name' => $userData['first_name'] ?? null,
                'last_name' => $userData['last_name'] ?? null,
                'phone' => $userData['phone'] ?? null,
                'company' => $userData['company'] ?? null,
                'gender' => $userData['gender'] ?? null,
                'group_id' => $userData['group_id'] ?? null,
                'group_name' => $userData['group_name'] ?? null,
                'warehouse_id' => $userData['warehouse_id'] ?? null,
                'warehouse_ids' => $userData['warehouse_ids'] ?? null,
                'manager_id' => $userData['manager_id'] ?? null,
                'customer_groups_ids' => $userData['customer_groups_ids'] ?? null,
                'dieuphoi_truong' => $userData['dieuphoi_truong'] ?? 0,
            ];

            AdminProfile::updateOrCreate(
                ['user_id' => $userId], // Dùng ID tự tăng
                $profileData
            );

            // 3. Cập nhật user_role (pivot table)
            if (!empty($userData['group_id'])) {
                DB::table('user_role')->updateOrInsert(
                    ['user_id' => $userId], // Dùng ID tự tăng
                    ['role_id' => $userData['group_id']]
                );
            }
        } catch (\Exception $e) {
            Log::error('[ERP SYNC] Lỗi khi đồng bộ user', [
                'erp_user_id' => $userData['id'] ?? null,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Success response helper
     */
    protected function success($data = [], $message = 'Success')
    {
        return response()->json([
            'success' => true,
            'message' => $message,
            'data' => $data,
        ], 200);
    }

    /**
     * Error response helper
     */
    protected function error($data = [], $message = 'Error')
    {
        return response()->json([
            'success' => false,
            'message' => $message,
            'data' => $data,
        ], 400);
    }
}
