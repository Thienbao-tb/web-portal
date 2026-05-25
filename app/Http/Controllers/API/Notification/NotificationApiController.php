<?php

namespace App\Http\Controllers\API\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Notification\FCMService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class NotificationApiController extends Controller
{
    /**
     * Lấy danh sách thông báo của user
     */
    public function index(Request $request)
    {
        $customerId = Auth::user()->id;

        $perPage = $request->input('per_page', 20);

        $notifications = DB::table('notifications')
            ->where('customer_id', $customerId)
            ->where('is_deleted', 0)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        // Decode JSON fields
        $notifications->getCollection()->transform(function ($item) {
            $item->data = json_decode($item->data);
            $item->action_data = json_decode($item->action_data);
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $notifications->items(),
            'current_page' => $notifications->currentPage(),
            'per_page' => $notifications->perPage(),
            'total' => $notifications->total(),
            'last_page' => $notifications->lastPage(),
        ]);
    }

    /**
     * Lấy chi tiết một thông báo
     */
    public function show($id, Request $request)
    {
        $customerId = Auth::user()->id;

        $notification = DB::table('notifications')
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->where('is_deleted', 0)
            ->first();

        if (!$notification) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông báo'
            ], 404);
        }

        // Decode JSON
        $notification->data = json_decode($notification->data);
        $notification->action_data = json_decode($notification->action_data);

        return response()->json([
            'success' => true,
            'data' => $notification
        ]);
    }

    /**
     * Đánh dấu đã đọc một thông báo
     */
    public function markAsRead($id, Request $request)
    {
        $customerId = Auth::user()->id;

        $updated = DB::table('notifications')
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->where('is_deleted', 0)
            ->update([
                'is_read' => 1,
                'read_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông báo'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu đã đọc'
        ]);
    }

    /**
     * Đánh dấu đã đọc tất cả thông báo
     */
    public function markAllAsRead(Request $request)
    {
        $customerId = Auth::user()->id;

        DB::table('notifications')
            ->where('customer_id', $customerId)
            ->where('is_deleted', 0)
            ->where('is_read', 0)
            ->update([
                'is_read' => 1,
                'read_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã đánh dấu tất cả là đã đọc'
        ]);
    }

    /**
     * Đếm số thông báo chưa đọc
     */
    public function countUnread(Request $request)
    {
        $customerId = Auth::user()->id;

        $count = DB::table('notifications')
            ->where('customer_id', $customerId)
            ->where('is_deleted', 0)
            ->where('is_read', 0)
            ->count();

        return response()->json([
            'success' => true,
            'unread_count' => $count
        ]);
    }

    /**
     * Xóa mềm một thông báo
     */
    public function delete($id, Request $request)
    {
        $customerId = Auth::user()->id;

        $updated = DB::table('notifications')
            ->where('id', $id)
            ->where('customer_id', $customerId)
            ->update([
                'is_deleted' => 1,
                'deleted_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông báo'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa thông báo'
        ]);
    }

    /**
     * Xóa tất cả thông báo đã đọc
     */
    public function deleteAllRead(Request $request)
    {
        $customerId = Auth::user()->id;

        DB::table('notifications')
            ->where('customer_id', $customerId)
            ->where('is_read', 1)
            ->where('is_deleted', 0)
            ->update([
                'is_deleted' => 1,
                'deleted_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa tất cả thông báo đã đọc'
        ]);
    }

    /**
     * Tạo thông báo mới (dành cho admin)
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'customer_id' => 'required|integer',
            'type' => 'required|string|max:50',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
            'data' => 'nullable|array',
            'image_url' => 'nullable|url|max:500',
            'action_type' => 'nullable|string|max:50',
            'action_data' => 'nullable|array',
            'target_type' => 'nullable|string|max:50',
            'scheduled_at' => 'nullable|date',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $notificationId = DB::table('notifications')->insertGetId([
            'customer_id' => $request->customer_id,
            'type' => $request->type,
            'title' => $request->title,
            'body' => $request->body,
            'data' => $request->data ? json_encode($request->data) : null,
            'image_url' => $request->image_url,
            'action_type' => $request->action_type,
            'action_data' => $request->action_data ? json_encode($request->action_data) : null,
            'target_type' => $request->target_type,
            'scheduled_at' => $request->scheduled_at,
            'status' => $request->scheduled_at ? 'pending' : 'sent',
            'sent_at' => $request->scheduled_at ? null : Carbon::now(),
            'created_by' => Auth::user()->id_customer,
            'is_read' => 0,
            'is_deleted' => 0,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Tạo thông báo thành công',
            'notification_id' => $notificationId
        ], 201);
    }

    /**
     * Lọc thông báo theo type
     */
    public function filterByType($type, Request $request)
    {
        $customerId = Auth::user()->id;
        $perPage = $request->input('per_page', 20);

        $notifications = DB::table('notifications')
            ->where('customer_id', $customerId)
            ->where('type', $type)
            ->where('is_deleted', 0)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $notifications->getCollection()->transform(function ($item) {
            $item->data = json_decode($item->data);
            $item->action_data = json_decode($item->action_data);
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $notifications->items(),
            'current_page' => $notifications->currentPage(),
            'per_page' => $notifications->perPage(),
            'total' => $notifications->total(),
            'last_page' => $notifications->lastPage(),
        ]);
    }

    /**
     * Lấy thông báo chưa đọc
     */
    public function getUnread(Request $request)
    {
        $customerId = Auth::user()->id;
        $perPage = $request->input('per_page', 20);

        $notifications = DB::table('notifications')
            ->where('customer_id', $customerId)
            ->where('is_read', 0)
            ->where('is_deleted', 0)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage);

        $notifications->getCollection()->transform(function ($item) {
            $item->data = json_decode($item->data);
            $item->action_data = json_decode($item->action_data);
            return $item;
        });

        return response()->json([
            'success' => true,
            'data' => $notifications->items(),
            'current_page' => $notifications->currentPage(),
            'per_page' => $notifications->perPage(),
            'total' => $notifications->total(),
            'last_page' => $notifications->lastPage(),
        ]);
    }
}
