<?php

namespace App\Http\Controllers\API\Feedback;

use App\Models\CustomerFeedback;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class FeedbackApiController extends Controller
{
    /**
     * Danh sách góp ý của khách hàng (riêng tư)
     */
    public function index(Request $request)
    {
        try {
            $customerId = Auth::id();

            $feedbacks = CustomerFeedback::where('customer_id', $customerId)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
            return response()->json([
                'success' => true,
                'message' => 'Lấy danh sách góp ý thành công',
                'data' => $feedbacks
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Tạo góp ý mới
     */
    public function store(Request $request)
    {
        try {
            // Validation với giới hạn rõ ràng
            $validator = Validator::make($request->all(), [
                'subject' => 'required|string|max:100',
                'content' => 'required|string|max:5000', // Thêm giới hạn để tránh spam
                'is_anonymous' => 'boolean',
                'app_version' => 'nullable|string|max:20',
                'device_info' => 'nullable|string|max:255',
            ], [
                'subject.required' => 'Vui lòng chọn chủ đề góp ý',
                'subject.max' => 'Chủ đề không được vượt quá 100 ký tự',
                'content.required' => 'Vui lòng nhập nội dung góp ý',
                'content.max' => 'Nội dung không được vượt quá 5000 ký tự',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Dữ liệu không hợp lệ',
                    'errors' => $validator->errors()
                ], 422);
            }

            $isAnonymous = $request->input('is_anonymous', false);
            $customerId = $isAnonymous ? null : Auth::id();

            // Rate limiting - Chống spam (10 feedback/giờ)
            if ($customerId && !$this->checkRateLimit($customerId)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn đã gửi quá nhiều góp ý. Vui lòng thử lại sau.',
                ], 429);
            }

            // Sanitize input để tránh XSS
            $subject = strip_tags($request->subject);
            $content = strip_tags($request->content);

            // Sử dụng DB transaction để đảm bảo tính toàn vẹn
            $feedback = DB::transaction(function () use ($customerId, $subject, $content, $isAnonymous, $request) {
                return CustomerFeedback::create([
                    'customer_id' => $customerId,
                    'subject' => $subject,
                    'content' => $content,
                    'is_anonymous' => $isAnonymous,
                    'app_version' => $request->app_version,
                    'device_info' => $request->device_info,
                    'status' => 'new'
                ]);
            });

            // Log thành công (không bắt buộc, tùy nhu cầu)
            Log::info('Feedback created', [
                'feedback_id' => $feedback->id,
                'customer_id' => $customerId
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Gửi góp ý thành công. Cảm ơn bạn đã đóng góp!',
                'data' => $feedback
            ], 201);
        } catch (\Exception $e) {
            // Log lỗi nhưng KHÔNG trả về chi tiết cho user (bảo mật)
            Log::error('Feedback store error', [
                'customer_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi gửi góp ý. Vui lòng thử lại sau.',
            ], 500);
        }
    }

    /**
     * Rate limiting - Chống spam
     */
    private function checkRateLimit($customerId): bool
    {
        $cacheKey = "feedback:rate_limit:{$customerId}";
        $maxAttempts = 10; // 10 feedback per hour
        $decayMinutes = 60; // 1 hour

        // Đếm số lần gửi trong 1 giờ
        $attempts = Cache::get($cacheKey, 0);

        if ($attempts >= $maxAttempts) {
            return false; // Đã vượt giới hạn
        }

        // Tăng counter
        Cache::put($cacheKey, $attempts + 1, now()->addMinutes($decayMinutes));

        return true;
    }

    /**
     * Chi tiết một góp ý
     */
    public function show($id)
    {
        try {
            $customerId = Auth::id();

            $feedback = CustomerFeedback::where('id', $id)
                ->where('customer_id', $customerId)
                ->first();

            if (!$feedback) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy góp ý'
                ], 404);
            }

            return response()->json([
                'success' => true,
                'message' => 'Lấy thông tin góp ý thành công',
                'data' => $feedback
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Lấy danh sách chủ đề góp ý
     */
    public function getSubjects()
    {
        $subjects = [
            'Báo lỗi ứng dụng',
            'Đề xuất tính năng mới',
            'Phản hồi về dịch vụ',
            'Phản hồi về sản phẩm',
            'Góp ý cải thiện',
            'Khác'
        ];

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách chủ đề thành công',
            'data' => $subjects
        ], 200);
    }

    /**
     * Lấy danh sách trạng thái
     */
    public function getStatuses()
    {
        $statuses = [
            'new' => 'Mới',
            'in_progress' => 'Đang xử lý',
            'resolved' => 'Đã giải quyết',
            'closed' => 'Đã đóng'
        ];

        return response()->json([
            'success' => true,
            'message' => 'Lấy danh sách trạng thái thành công',
            'data' => $statuses
        ], 200);
    }

    /**
     * Xóa góp ý (chỉ khi status = 'new')
     */
    public function destroy($id)
    {
        try {
            $customerId = Auth::id();

            $feedback = CustomerFeedback::where('id', $id)
                ->where('customer_id', $customerId)
                ->first();

            if (!$feedback) {
                return response()->json([
                    'success' => false,
                    'message' => 'Không tìm thấy góp ý'
                ], 404);
            }

            if ($feedback->status !== 'new') {
                return response()->json([
                    'success' => false,
                    'message' => 'Chỉ có thể xóa góp ý ở trạng thái mới'
                ], 403);
            }

            $feedback->delete();

            return response()->json([
                'success' => true,
                'message' => 'Xóa góp ý thành công'
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Có lỗi xảy ra khi xóa góp ý',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
