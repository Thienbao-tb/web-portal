<?php

namespace App\Http\Controllers\API\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\User;
use App\Models\DeviceToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class CustomerAccountWebhookController extends Controller
{
    /**
     * Handle customer account webhook từ ERP
     * 
     * Request đã được validate bởi ValidateErpWebhookSignature middleware
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handle(Request $request)
    {
        // Lấy payload
        $payload = $request->all();
        
        // Validate payload structure
        $validator = Validator::make($payload, [
            'op' => 'required|in:create,update,delete',
            'customer_id' => 'required|integer',
            'sent_at' => 'required',
            'source' => 'required|url',
        ]);
        
        if ($validator->fails()) {
            Log::error('[WEBHOOK] Invalid payload structure', [
                'errors' => $validator->errors()->toArray(),
                'payload' => $payload,
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid payload structure',
                'errors' => $validator->errors(),
            ], 400);
        }
        
        // Idempotency check với X-Delivery-Id
        $deliveryId = $request->header('X-Delivery-Id');
        if ($deliveryId) {
            $cacheKey = "webhook_delivered:{$deliveryId}";
            if (Cache::has($cacheKey)) {
                Log::info('[WEBHOOK] Duplicate delivery detected (idempotent)', [
                    'delivery_id' => $deliveryId,
                    'customer_id' => $payload['customer_id'],
                ]);
                
                return response()->json([
                    'status' => 'ok',
                    'message' => 'Already processed (idempotent)',
                    'customer_id' => $payload['customer_id'],
                    'delivery_id' => $deliveryId,
                ], 200);
            }
        }
        
        // Xử lý theo operation
        $op = $payload['op'];
        $customerId = $payload['customer_id'];
        
        try {
            DB::beginTransaction();
            
            switch ($op) {
                case 'create':
                    $result = $this->handleCreate($payload);
                    break;
                    
                case 'update':
                    $result = $this->handleUpdate($payload);
                    break;
                    
                case 'delete':
                    $result = $this->handleDelete($payload);
                    break;
                    
                default:
                    throw new \Exception("Invalid operation: {$op}");
            }
            
            DB::commit();
            
            // Lưu delivery_id để prevent duplicate (TTL 24 hours)
            if ($deliveryId) {
                Cache::put("webhook_delivered:{$deliveryId}", true, 86400);
            }
            
            Log::info('[WEBHOOK] Customer account processed successfully', [
                'op' => $op,
                'customer_id' => $customerId,
                'delivery_id' => $deliveryId,
                'result' => $result,
            ]);
            
            return response()->json([
                'status' => 'ok',
                'message' => 'Webhook processed successfully',
                'customer_id' => $customerId,
                'op' => $op,
                'delivery_id' => $deliveryId,
                'result' => $result,
            ], $op === 'create' ? 201 : 200);
            
        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('[WEBHOOK] Processing failed', [
                'op' => $op,
                'customer_id' => $customerId,
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            
            return response()->json([
                'status' => 'error',
                'message' => 'Internal server error',
                'customer_id' => $customerId,
            ], 500);
        }
    }
    
    /**
     * Xử lý CREATE operation - Tạo tài khoản customer mới
     * 
     * @param array $payload
     * @return array
     * @throws \Exception
     */
    private function handleCreate(array $payload): array
    {
        $customerId = $payload['customer_id'];
        $customerData = $payload['customer_data'] ?? [];
        $accountPhone = $payload['account_phone'];
        $accountEmail = $payload['account_email'] ?? null;
        $plainPassword = $payload['plain_password'];
        $accountActive = (int)($payload['account_active'] ?? 1);
        
        // Validate required fields for create
        if (empty($accountPhone)) {
            throw new \Exception("account_phone is required for create operation");
        }
        
        if (empty($plainPassword)) {
            throw new \Exception("plain_password is required for create operation");
        }
        
        // 1. Tạo/Update Customer record (business data)
        $customer = Customer::updateOrCreate(
            ['id' => $customerId],
            [
                'customer_code' => $customerData['customer_code'] ?? null,
                'name' => $customerData['name'] ?? 'Unknown',
                'phone' => $customerData['phone'] ?? $accountPhone,
                'email_reset' => $accountEmail,
                'address' => $customerData['address'] ?? null,
                'warehouse_id' => $customerData['warehouse_id'] ?? null,
                'company' => $customerData['company'] ?? null,
                'city_id' => $customerData['city_id'] ?? null,
                'contact' => $customerData['contact'] ?? null,
                'tax_number' => $customerData['vat_no'] ?? null,
                'bank_account' => $customerData['bank_account'] ?? null,
                'name_buy_vat' => $customerData['name_buy_vat'] ?? null,
                'address_new' => $customerData['address_new'] ?? null,
                'note' => $customerData['ghichu'] ?? null,
                'group_name' => $customerData['group_name'] ?? '',
            ]
        );
        
        // 2. Chuẩn hóa số điện thoại (username)
        $username = $this->normalizePhone($accountPhone);
        
        // 3. Kiểm tra username đã tồn tại cho customer khác chưa
        $existingUser = User::where('username', $username)
            ->where('id_customer', '!=', $customerId)
            ->first();
            
        if ($existingUser) {
            throw new \Exception("Username {$username} already exists for another customer (user_id: {$existingUser->id})");
        }
        
        // 4. Tạo/Update User account
        $user = User::updateOrCreate(
            ['id_customer' => $customerId],
            [
                'username' => $username,
                'password' => Hash::make($plainPassword),
                'type' => 2, // Customer type
                'status' => $accountActive,
            ]
        );
        
        Log::info('[WEBHOOK] Customer account created', [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'username' => $user->username,
            'status' => $user->status,
        ]);
        
        return [
            'customer_id' => $customer->id,
            'user_id' => $user->id,
            'username' => $user->username,
            'status' => $user->status,
            'action' => 'created',
        ];
    }
    
    /**
     * Xử lý UPDATE operation - Cập nhật thông tin tài khoản
     * 
     * @param array $payload
     * @return array
     * @throws \Exception
     */
    private function handleUpdate(array $payload): array
    {
        $customerId = $payload['customer_id'];
        $customerData = $payload['customer_data'] ?? [];
        $accountPhone = $payload['account_phone'] ?? null;
        $accountEmail = $payload['account_email'] ?? null;
        $plainPassword = $payload['plain_password'] ?? null; // Chỉ có khi đổi password
        $accountActive = $payload['account_active'] ?? null;
        
        // 1. Tìm hoặc tạo Customer
        $customer = Customer::find($customerId);
        if (!$customer) {
            // Customer chưa tồn tại → Tạo mới từ customer_data
            Log::info('[WEBHOOK] Customer not found, creating new customer', [
                'customer_id' => $customerId,
            ]);
            
            $customer = Customer::create([
                'id' => $customerId,
                'customer_code' => $customerData['customer_code'] ?? null,
                'name' => $customerData['name'] ?? 'Unknown',
                'phone' => $customerData['phone'] ?? $accountPhone,
                'email_reset' => $accountEmail,
                'address' => $customerData['address'] ?? null,
                'warehouse_id' => $customerData['warehouse_id'] ?? null,
                'company' => $customerData['company'] ?? null,
                'city_id' => $customerData['city_id'] ?? null,
                'contact' => $customerData['contact'] ?? null,
                'tax_number' => $customerData['vat_no'] ?? null,
                'bank_account' => $customerData['bank_account'] ?? null,
                'name_buy_vat' => $customerData['name_buy_vat'] ?? null,
                'address_new' => $customerData['address_new'] ?? null,
                'note' => $customerData['ghichu'] ?? null,
                'group_name' => $customerData['group_name'] ?? '',
                'email' => $accountEmail, // Đồng bộ email chính vào cột email
            ]);
        }
        
        // 2. Tìm hoặc tạo User
        $user = User::where('id_customer', $customerId)->first();
        if (!$user) {
            // User chưa tồn tại → Tạo mới
            Log::info('[WEBHOOK] User not found, creating new user', [
                'customer_id' => $customerId,
            ]);
            
            // Cần phone và password để tạo user
            if (!$accountPhone) {
                throw new \Exception("account_phone is required to create user for customer {$customerId}");
            }
            if (!$plainPassword) {
                throw new \Exception("plain_password is required to create user for customer {$customerId}");
            }
            
            $username = $this->normalizePhone($accountPhone);
            
            // Check username không trùng
            $existingUser = User::where('username', $username)
                ->where('id_customer', '!=', $customerId)
                ->first();
            if ($existingUser) {
                throw new \Exception("Username {$username} already exists for another customer");
            }
            
            $user = User::create([
                'username' => $username,
                'password' => Hash::make($plainPassword),
                'type' => 2,
                'status' => $accountActive ?? 1,
                'id_customer' => $customerId,
            ]);
        }
        
        $changes = [];
        
        // 3. Update Customer data nếu có
        if (!empty($customerData)) {
            $updateData = [];
            
            if (isset($customerData['name'])) $updateData['name'] = $customerData['name'];
            if (isset($customerData['phone'])) $updateData['phone'] = $customerData['phone'];
            if (isset($customerData['address'])) $updateData['address'] = $customerData['address'];
            if (isset($customerData['warehouse_id'])) $updateData['warehouse_id'] = $customerData['warehouse_id'];
            if (isset($customerData['company'])) $updateData['company'] = $customerData['company'];
            if (isset($customerData['city_id'])) $updateData['city_id'] = $customerData['city_id'];
            if (isset($customerData['group_name'])) $updateData['group_name'] = $customerData['group_name'];
            
            if (!empty($updateData)) {
                $customer->update($updateData);
                $changes[] = 'customer_data';
            }
        }
        
        // 4. Update email_reset nếu có
        if ($accountEmail && $customer->email_reset !== $accountEmail) {
            $customer->email_reset = $accountEmail;
            $customer->save();
            $changes[] = 'email_reset';
        }
        
        // 5. Update password nếu có (password changed)
        if ($plainPassword) {
            $user->password = Hash::make($plainPassword);
            $user->save();
            
            // Revoke tất cả tokens để force re-login
            $user->tokens()->delete();
            DeviceToken::where('user_id', $user->id)->delete();
            
            $changes[] = 'password';
            
            Log::info('[WEBHOOK] Password changed, tokens revoked', [
                'user_id' => $user->id,
                'customer_id' => $customerId,
            ]);
        }
        
        // 6. Update account status nếu có
        if ($accountActive !== null && (int)$user->status !== (int)$accountActive) {
            $user->status = (int)$accountActive;
            $user->save();
            
            // Nếu deactivate (status = 0), revoke tất cả tokens
            if ($accountActive == 0) {
                $user->tokens()->delete();
                DeviceToken::where('user_id', $user->id)->delete();
                
                Log::info('[WEBHOOK] Account deactivated, tokens revoked', [
                    'user_id' => $user->id,
                    'customer_id' => $customerId,
                ]);
            }
            
            $changes[] = $accountActive == 1 ? 'activated' : 'deactivated';
        }
        
        // 7. Update phone/username nếu có
        if ($accountPhone) {
            $newUsername = $this->normalizePhone($accountPhone);
            
            if ($user->username !== $newUsername) {
                // Kiểm tra username mới có bị trùng không
                $existingUser = User::where('username', $newUsername)
                    ->where('id', '!=', $user->id)
                    ->first();
                    
                if ($existingUser) {
                    throw new \Exception("Username {$newUsername} already exists for another user");
                }
                
                $user->username = $newUsername;
                $user->save();
                
                // Revoke tokens khi đổi username
                $user->tokens()->delete();
                
                $changes[] = 'username';
                
                Log::info('[WEBHOOK] Username changed, tokens revoked', [
                    'user_id' => $user->id,
                    'old_username' => $user->username,
                    'new_username' => $newUsername,
                ]);
            }
        }
        
        Log::info('[WEBHOOK] Customer account updated', [
            'customer_id' => $customerId,
            'user_id' => $user->id,
            'changes' => $changes,
        ]);
        
        return [
            'customer_id' => $customerId,
            'user_id' => $user->id,
            'changes' => $changes,
            'action' => 'updated',
        ];
    }
    
    /**
     * Xử lý DELETE operation - Vô hiệu hóa tài khoản (soft delete)
     * 
     * @param array $payload
     * @return array
     */
    private function handleDelete(array $payload): array
    {
        $customerId = $payload['customer_id'];
        
        // 1. Tìm User
        $user = User::where('id_customer', $customerId)->first();
        
        if (!$user) {
            // Đã xóa rồi, return success (idempotent)
            Log::info('[WEBHOOK] User already deleted or not found', [
                'customer_id' => $customerId,
            ]);
            
            return [
                'customer_id' => $customerId,
                'action' => 'already_deleted',
            ];
        }
        
        // 2. Deactivate user (không xóa thật để giữ referential integrity)
        $user->status = 0;
        $user->save();
        
        // 3. Revoke tất cả authentication
        $user->tokens()->delete();
        DeviceToken::where('user_id', $user->id)->delete();
        
        Log::info('[WEBHOOK] Customer account deactivated (soft delete)', [
            'customer_id' => $customerId,
            'user_id' => $user->id,
        ]);
        
        return [
            'customer_id' => $customerId,
            'user_id' => $user->id,
            'action' => 'deactivated',
        ];
    }
    
    /**
     * Chuẩn hóa số điện thoại thành username
     * 
     * @param string $phone
     * @return string
     */
    private function normalizePhone(string $phone): string
    {
        // Bỏ khoảng trắng
        $normalized = preg_replace('/\s+/', '', $phone);
        
        // Chỉ giữ số và dấu +
        $normalized = preg_replace('/[^0-9+]/', '', $normalized);
        
        return $normalized;
    }
}
