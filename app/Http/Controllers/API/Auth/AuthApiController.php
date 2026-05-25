<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\DeviceToken;

class AuthApiController extends Controller
{
    /**
     * Đăng nhập bằng số điện thoại + mật khẩu
     * Username trong bảng users chính là số điện thoại
     */
    public function login(Request $request)
    {
        $request->validate([
            'phone'    => 'required|string',
            'password' => 'required|string|min:6',
            'device_token' => 'nullable|string', // FCM token
            'device_type' => 'nullable|string|in:ios,android',
            'device_name' => 'nullable|string',
            'device_id' => 'nullable|string',
            'app_version' => 'nullable|string',
        ]);

        // Chuẩn hóa số điện thoại (bỏ khoảng trắng)
        $phone = preg_replace('/\s+/', '', $request->phone);

        // Tìm user theo username (username = phone)
        $user = User::where('username', $phone)
            ->where('type', 2) // Chỉ cho phép customer login
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Số điện thoại không tồn tại'
            ], 401);
        }

        // Kiểm tra trạng thái user (0 = khóa, 1 = active)
        if ($user->status == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản đang bị khóa'
            ], 403);
        }

        // Kiểm tra mật khẩu
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu không đúng'
            ], 401);
        }

        // Lấy thông tin customer Customers.id = users.id_customer
        $customer = null;
        if ($user->id_customer) {
            $customer = DB::table('customers')
                ->where('id', $user->id_customer)
                ->first();
        }

        // Tạo token bằng Sanctum - cho phép đăng nhập nhiều thiết bị
        $token = $user->createToken('customer-app')->plainTextToken;

        // Lưu device token nếu có
        if ($request->device_token) {
            $this->saveDeviceToken($user->id, $request);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'data' => [
                'token' => $token,
                'user' => [
                    'id'       => $user->id,
                    'username' => $user->username,
                    'type'     => $user->type,
                    'status'   => $user->status,
                    'id_customer'   => $user->id_customer,
                ],
                'customer' => $customer ? (array) $customer : null
            ]
        ]);
    }

    /**
     * Đăng ký tài khoản khách hàng
     */

    public function register(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
            'name' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:255',
            'sale_code' => 'nullable|string|max:50',
            'email' => 'nullable|email|max:255',
        ]);

        $phone = $this->normalizePhone($request->phone);

        if ($phone === '') {
            return response()->json([
                'success' => false,
                'message' => 'Số điện thoại không hợp lệ'
            ], 422);
        }

        if (User::where('username', $phone)->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Số điện thoại đã tồn tại'
            ], 422);
        }

        $result = DB::transaction(function () use ($request, $phone) {
            $customerId = DB::table('customers')->insertGetId([
                'name' => $request->name,
                'address' => $request->address,
                'address_new' => $request->address,
                'account_phone' => $phone,
                'account_email' => $request->email,
                'account_password' => Hash::make($request->password),
                'account_created_at' => now(),
                'account_updated_at' => now(),
                'phone' => $phone,
                'group_name' => 'customer',
                'sale_code' => $request->sale_code,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $userId = DB::table('users')->insertGetId([
                'username' => $phone,
                'password' => Hash::make($request->password),
                'type' => 2,
                'status' => 1,
                'id_customer' => $customerId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return [
                'user_id' => $userId,
                'customer_id' => $customerId,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký thành công. Vui lòng đăng nhập.',
            'data' => [
                'user_id' => $result['user_id'],
                'customer_id' => $result['customer_id'],
                'username' => $phone,
            ]
        ]);
    }

    /**
     * Đăng xuất
     */
    public function logout(Request $request)
    {
        // Xóa device token nếu có gửi lên
        if ($request->has('device_token')) {
            DeviceToken::where('user_id', $request->user()->id)
                ->where('device_token', $request->device_token)
                ->delete();
        }

        // Xóa token hiện tại (chỉ thiết bị này)
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đăng xuất thành công'
        ]);
    }


    /**
     * Lấy thông tin user hiện tại
     */
    public function me(Request $request)
    {
        $user = $request->user();

        // ✅ CHECK STATUS NGAY SAU KHI LẤY USER
        if ($user->status == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản đã bị khóa'
            ], 403);
        }

        $customer = null;
        if ($user->id_customer) {
            $customer = DB::table('customers')
                ->where('id', $user->id_customer)
                ->first();
        }

        return response()->json([
            'success' => true,
            'data' => [
                'user' => [
                    'id'       => $user->id,
                    'username' => $user->username,
                    'type'     => $user->type,
                    'status'   => $user->status,
                ],
                'customer' => $customer ? (array) $customer : null
            ]
        ]);
    }

    /**
     * Đổi mật khẩu
     */
    public function changePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password'     => 'required|string|min:6|confirmed',
        ]);

        $user = $request->user();

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu hiện tại không đúng'
            ], 400);
        }

        // Cập nhật mật khẩu mới
        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'password' => Hash::make($request->new_password),
                'updated_at' => now()
            ]);

        // Xóa tất cả token để bắt đăng nhập lại trên tất cả thiết bị
        $user->tokens()->delete();

        // Xóa tất cả device tokens
        DeviceToken::where('user_id', $user->id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại'
        ]);
    }

    /**
     * Đăng nhập bằng username (method backup)
     */
    public function loginByUsername(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string|min:6',
            'device_token' => 'nullable|string',
            'device_type' => 'nullable|string|in:ios,android',
            'device_name' => 'nullable|string',
            'device_id' => 'nullable|string',
            'app_version' => 'nullable|string',
        ]);

        // Tìm user theo username
        $user = User::where('username', $request->username)
            ->where('type', 2)
            ->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Username không tồn tại'
            ], 401);
        }

        // Kiểm tra mật khẩu
        if (!Hash::check($request->password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu không đúng'
            ], 401);
        }

        // Kiểm tra trạng thái (0 = khóa, 1 = active)
        if ($user->status == 0) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản đang bị khóa'
            ], 403);
        }

        // Lấy thông tin customer Customers.id = users.id_customer
        $customer = null;
        if ($user->id_customer) {
            $customer = DB::table('customers')
                ->where('id', $user->id_customer)
                ->first();
        }

        // Tạo token bằng Sanctum
        $token = $user->createToken('customer-app')->plainTextToken;

        // Lưu device token nếu có
        if ($request->device_token) {
            $this->saveDeviceToken($user->id, $request);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'data' => [
                'token' => $token,
                'user' => [
                    'id'       => $user->id,
                    'username' => $user->username,
                    'type'     => $user->type,
                ],
                'customer' => $customer ? (array) $customer : null
            ]
        ]);
    }

    /**
     * Đăng xuất tất cả thiết bị
     */
    public function logoutAll(Request $request)
    {
        $userId = $request->user()->id;

        // Xóa tất cả token của user
        $request->user()->tokens()->delete();

        // Xóa tất cả device tokens
        DeviceToken::where('user_id', $userId)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã đăng xuất khỏi tất cả thiết bị'
        ]);
    }

    /**
     * Xem danh sách thiết bị đang đăng nhập
     */
    public function devices(Request $request)
    {
        $tokens = $request->user()->tokens()->get();

        $devices = $tokens->map(function ($token) {
            return [
                'id' => $token->id,
                'name' => $token->name,
                'last_used_at' => $token->last_used_at,
                'created_at' => $token->created_at,
                'expires_at' => $token->expires_at,
            ];
        });

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $tokens->count(),
                'devices' => $devices
            ]
        ]);
    }

    /**
     * Xóa token của một thiết bị cụ thể
     */
    public function revokeDevice(Request $request)
    {
        $request->validate([
            'token_id' => 'required|integer'
        ]);

        $deleted = $request->user()->tokens()
            ->where('id', $request->token_id)
            ->delete();

        if ($deleted) {
            return response()->json([
                'success' => true,
                'message' => 'Đã xóa thiết bị thành công'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Không tìm thấy thiết bị'
        ], 404);
    }

    /**
     * Lưu hoặc cập nhật device token (FCM)
     */
    private function saveDeviceToken($userId, $request)
    {
        $deviceToken = $request->device_token;
        $deviceId = $request->device_id;

        // Nếu có device_id, tìm theo device_id để update
        if ($deviceId) {
            $existing = DeviceToken::where('user_id', $userId)
                ->where('device_id', $deviceId)
                ->first();

            if ($existing) {
                // Update token cũ
                $existing->update([
                    'device_token' => $deviceToken,
                    'device_type' => $request->device_type,
                    'device_name' => $request->device_name,
                    'app_version' => $request->app_version,
                    'last_used_at' => now(),
                ]);
                return;
            }
        }

        // Nếu không có device_id hoặc không tìm thấy, kiểm tra theo device_token
        $existing = DeviceToken::where('device_token', $deviceToken)->first();

        if ($existing) {
            // Update user_id và thông tin khác
            $existing->update([
                'user_id' => $userId,
                'device_type' => $request->device_type,
                'device_name' => $request->device_name,
                'device_id' => $deviceId,
                'app_version' => $request->app_version,
                'last_used_at' => now(),
            ]);
        } else {
            // Tạo mới
            DeviceToken::create([
                'user_id' => $userId,
                'device_token' => $deviceToken,
                'device_type' => $request->device_type,
                'device_name' => $request->device_name,
                'device_id' => $deviceId,
                'app_version' => $request->app_version,
                'last_used_at' => now(),
            ]);
        }
    }

    /**
     * Cập nhật device token (cho trường hợp token FCM thay đổi)
     */
    public function updateDeviceToken(Request $request)
    {
        $request->validate([
            'device_token' => 'required|string',
            'device_type' => 'nullable|string|in:ios,android',
            'device_name' => 'nullable|string',
            'device_id' => 'nullable|string',
            'app_version' => 'nullable|string',
        ]);

        $this->saveDeviceToken($request->user()->id, $request);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật device token thành công'
        ]);
    }

    /**
     * Xóa device token khi logout
     */
    public function removeDeviceToken(Request $request)
    {
        $request->validate([
            'device_token' => 'required|string'
        ]);

        DeviceToken::where('user_id', $request->user()->id)
            ->where('device_token', $request->device_token)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa device token'
        ]);
    }

    /**
     * Lấy danh sách device tokens của user (FCM tokens)
     */
    public function getDeviceTokens(Request $request)
    {
        $devices = DeviceToken::where('user_id', $request->user()->id)
            ->orderBy('last_used_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $devices->count(),
                'devices' => $devices
            ]
        ]);
    }

    private function normalizePhone(string $phone): string
    {
        $normalized = preg_replace('/\s+/', '', $phone);
        $normalized = preg_replace('/[^0-9+]/', '', $normalized);

        return $normalized;
    }

}
