<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class NotificationController extends Controller
{
    /**
     * Lấy danh sách notifications của user (cho web)
     */
    public function index(Request $request)
    {
        $perPage = $request->get('per_page', 15);

        $notifications = Notification::where('customer_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        return response()->json([
            'success' => true,
            'data' => $notifications
        ]);
    }

    /**
     * Lấy số lượng thông báo chưa đọc (cho web)
     */
    public function unreadCount()
    {
        $count = Notification::where('customer_id', Auth::id())
            ->where('is_read', false)
            ->count();

        return response()->json([
            'success' => true,
            'count' => $count
        ]);
    }

    /**
     * Đánh dấu notification đã đọc
     */
    public function markAsRead($id)
    {
        $notification = Notification::where('customer_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        $notification->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as read'
        ]);
    }

    /**
     * Đánh dấu notification chưa đọc
     */
    public function markAsUnread($id)
    {
        $notification = Notification::where('customer_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        $notification->update(['is_read' => false]);

        return response()->json([
            'success' => true,
            'message' => 'Notification marked as unread'
        ]);
    }

    /**
     * Đánh dấu tất cả notifications đã đọc
     */
    public function markAllAsRead()
    {
        Notification::where('customer_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json([
            'success' => true,
            'message' => 'All notifications marked as read'
        ]);
    }

    /**
     * Xóa notification
     */
    public function destroy($id)
    {
        $notification = Notification::where('customer_id', Auth::id())
            ->where('id', $id)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Notification not found'
            ], 404);
        }

        $notification->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notification deleted'
        ]);
    }

    /**
     * Xóa tất cả notifications đã đọc
     */
    public function deleteAllRead()
    {
        $deleted = Notification::where('customer_id', Auth::id())
            ->where('is_read', true)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'All read notifications deleted',
            'deleted_count' => $deleted
        ]);
    }

    /**
     * Hiển thị trang quản lý thông báo
     */
    public function page()
    {
        return view('customer.notifications.index');
    }
}
