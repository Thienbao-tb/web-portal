<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use App\Http\Controllers\Controller;
use App\Models\CustomerFeedback;
use Jenssegers\Agent\Agent;

class FeedbackController extends Controller
{
    public function index()
    {
        return view('customer.feedback.index');
    }

    public function store(Request $request)
    {
        try {
            // Validation với giới hạn rõ ràng
            $request->validate([
                'topic' => 'required|string|max:100',
                'content' => 'required|string|max:5000',
            ], [
                'topic.required' => 'Vui lòng chọn chủ đề góp ý',
                'topic.max' => 'Chủ đề không được vượt quá 100 ký tự',
                'content.required' => 'Vui lòng nhập nội dung góp ý',
                'content.max' => 'Nội dung không được vượt quá 5000 ký tự',
            ]);

            $customerId = Auth::id();

            // Rate limiting - Chống spam (10 feedback/giờ)
            if (!$this->checkRateLimit($customerId)) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', 'Bạn đã gửi quá nhiều góp ý. Vui lòng thử lại sau.');
            }

            // Sanitize input để tránh XSS
            $topic = strip_tags($request->topic);
            $content = strip_tags($request->content);

            // Lấy thông tin từ web và parse user agent
            $agent = new Agent();
            $agent->setUserAgent($request->header('User-Agent'));

            // Xác định device type
            $deviceType = 'desktop';
            if ($agent->isMobile()) {
                $deviceType = 'mobile';
            } elseif ($agent->isTablet()) {
                $deviceType = 'tablet';
            }

            // Tạo device info JSON
            $deviceInfo = json_encode([
                'browser' => $agent->browser(),
                'browser_version' => $agent->version($agent->browser()),
                'os' => $agent->platform(),
                'os_version' => $agent->version($agent->platform()),
                'architecture' => $agent->is64BitArch() ? 'x64' : 'x86',
                'device_type' => $deviceType
            ], JSON_UNESCAPED_UNICODE);

            $ipAddress = $request->ip();

            // Sử dụng DB transaction để đảm bảo tính toàn vẹn
            $feedback = DB::transaction(function () use ($customerId, $topic, $content, $deviceInfo, $ipAddress) {
                return CustomerFeedback::create([
                    'customer_id' => $customerId,
                    'subject' => $topic,
                    'content' => $content,
                    'is_anonymous' => false,
                    'source' => 'web', // Đánh dấu nguồn từ web
                    'device_info' => $deviceInfo,
                    'ip_address' => $ipAddress,
                    'status' => 'new'
                ]);
            });

            // Log thành công
            Log::info('Feedback created from web', [
                'feedback_id' => $feedback->id,
                'customer_id' => $customerId,
                'source' => 'web'
            ]);

            return redirect()->back()
                ->with('success', 'Gửi góp ý thành công. Cảm ơn bạn đã đóng góp!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            // Log lỗi nhưng KHÔNG trả về chi tiết cho user (bảo mật)
            Log::error('Feedback store error from web', [
                'customer_id' => Auth::id(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->back()
                ->withInput()
                ->with('error', 'Có lỗi xảy ra khi gửi góp ý. Vui lòng thử lại sau.');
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
}
