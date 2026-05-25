<?php

namespace App\Http\Controllers\API\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class NotificationSettingApiController extends Controller
{
    /**
     * Lấy cài đặt thông báo
     */
    public function index(Request $request)
    {
        $customer = $request->user();

        // Query trực tiếp vào bảng
        $settings = DB::table('notification_settings')
            ->where('customer_id', $customer->id)
            ->first();

        // Nếu chưa có, tạo mặc định
        if (!$settings) {
            $settings = $this->createDefaultSettings($customer->id);
        }

        return response()->json([
            'success' => true,
            'data' => $settings
        ]);
    }

    /**
     * Cập nhật cài đặt
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'push_enabled' => 'sometimes|boolean',
            'order_updates' => 'sometimes|boolean',
            'delivery_updates' => 'sometimes|boolean',
            'promotion_updates' => 'sometimes|boolean',
            'system_updates' => 'sometimes|boolean',
        ]);

        $customer = $request->user();

        // Kiểm tra đã tồn tại chưa
        $exists = DB::table('notification_settings')
            ->where('customer_id', $customer->id)
            ->exists();

        if ($exists) {
            // Update
            DB::table('notification_settings')
                ->where('customer_id', $customer->id)
                ->update(array_merge($validated, [
                    'updated_at' => now()
                ]));
        } else {
            // Insert
            DB::table('notification_settings')->insert(array_merge([
                'customer_id' => $customer->id,
                'push_enabled' => true,
                'order_updates' => true,
                'delivery_updates' => true,
                'promotion_updates' => true,
                'system_updates' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ], $validated));
        }

        // Lấy lại data
        $settings = DB::table('notification_settings')
            ->where('customer_id', $customer->id)
            ->first();

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật cài đặt thành công',
            'data' => $settings
        ]);
    }

    /**
     * Toggle bật/tắt
     */
    public function togglePush(Request $request)
    {
        $customer = $request->user();

        // Lấy giá trị hiện tại
        $current = DB::table('notification_settings')
            ->where('customer_id', $customer->id)
            ->first();

        if (!$current) {
            // Tạo mới với push_enabled = false (vì user đang muốn tắt)
            DB::table('notification_settings')->insert([
                'customer_id' => $customer->id,
                'push_enabled' => false,
                'order_updates' => true,
                'delivery_updates' => true,
                'promotion_updates' => true,
                'system_updates' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $newValue = false;
        } else {
            // Toggle
            $newValue = !$current->push_enabled;
            DB::table('notification_settings')
                ->where('customer_id', $customer->id)
                ->update([
                    'push_enabled' => $newValue,
                    'updated_at' => now()
                ]);
        }

        return response()->json([
            'success' => true,
            'message' => $newValue
                ? 'Đã bật thông báo đẩy'
                : 'Đã tắt thông báo đẩy',
            'push_enabled' => $newValue
        ]);
    }

    /**
     * Helper: Tạo settings mặc định
     */
    private function createDefaultSettings($customerId)
    {
        DB::table('notification_settings')->insert([
            'customer_id' => $customerId,
            'push_enabled' => true,
            'order_updates' => true,
            'delivery_updates' => true,
            'promotion_updates' => true,
            'system_updates' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('notification_settings')
            ->where('customer_id', $customerId)
            ->first();
    }
}
