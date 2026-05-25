<?php

namespace App\Jobs;

use App\Models\Notification;
use App\Models\User;
use App\Services\Notification\NotificationService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendOrderNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $notification;
    public $userId;

    /**
     * Số lần retry nếu job fail
     */
    public $tries = 3;

    /**
     * Timeout (seconds)
     */
    public $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(Notification $notification, int $userId)
    {
        $this->notification = $notification;
        $this->userId = $userId;

        Log::info('🔵 [Job] Tạo SendOrderNotificationJob mới', [
            'notification_id' => $notification->id,
            'user_id' => $userId,
        ]);
    }

    /**
     * Execute the job.
     */
    public function handle(NotificationService $notificationService): void
    {
        try {
            Log::info('⚙️ [Job] Bắt đầu xử lý SendOrderNotificationJob', [
                'notification_id' => $this->notification->id,
                'user_id' => $this->userId,
                'type' => $this->notification->type->value,
            ]);

            // Lấy user
            Log::info('🔍 [Job] Đang tìm user...', ['user_id' => $this->userId]);
            $user = User::find($this->userId);

            if (!$user) {
                Log::error('❌ [Job] KHÔNG TÌM THẤY USER!', [
                    'user_id' => $this->userId,
                    'notification_id' => $this->notification->id,
                ]);
                return;
            }

            Log::info('✅ [Job] Đã tìm thấy user', [
                'user_id' => $user->id,
                'user_name' => $user->name ?? 'N/A',
            ]);

            // Gửi notification (service sẽ tự kiểm tra settings)
            Log::info('📤 [Job] Đang gửi notification qua service...', [
                'notification_id' => $this->notification->id,
                'user_id' => $user->id,
            ]);

            $result = $notificationService->sendToUser($this->notification, $user);

            Log::info('📊 [Job] Kết quả từ NotificationService:', [
                'result' => $result,
                'notification_id' => $this->notification->id,
            ]);

            // Nếu bị chặn bởi settings, không cần log success/failure
            if (isset($result['blocked_by_settings']) && $result['blocked_by_settings']) {
                Log::warning('⚠️ [Job] BỊ CHẶN BỞI CÀI ĐẶT NGƯỜI DÙNG - Không gửi notification', [
                    'notification_id' => $this->notification->id,
                    'user_id' => $this->userId,
                    'type' => $this->notification->type->value,
                    'reason' => 'User đã tắt loại thông báo này',
                ]);
                return;
            }

            Log::info('✅ [Job] HOÀN THÀNH SendOrderNotificationJob', [
                'notification_id' => $this->notification->id,
                'user_id' => $this->userId,
                'success_count' => $result['success_count'] ?? 0,
                'failure_count' => $result['failure_count'] ?? 0,
                'tổng_kênh_gửi' => ($result['success_count'] ?? 0) + ($result['failure_count'] ?? 0),
            ]);
        } catch (\Exception $e) {
            Log::error('💥 [Job] LỖI KHI XỬ LÝ SendOrderNotificationJob', [
                'notification_id' => $this->notification->id,
                'user_id' => $this->userId,
                'error_message' => $e->getMessage(),
                'error_file' => $e->getFile(),
                'error_line' => $e->getLine(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e; // Re-throw để Laravel retry
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('🔴 [Job] JOB THẤT BẠI VĨNH VIỄN (sau ' . $this->tries . ' lần thử)', [
            'notification_id' => $this->notification->id,
            'user_id' => $this->userId,
            'error' => $exception->getMessage(),
            'error_file' => $exception->getFile(),
            'error_line' => $exception->getLine(),
        ]);

        // Mark notification as failed
        try {
            $this->notification->markAsFailed();
            Log::info('✅ [Job] Đã đánh dấu notification là failed trong DB');
        } catch (\Exception $e) {
            Log::error('❌ [Job] LỖI khi đánh dấu notification failed', [
                'error' => $e->getMessage(),
            ]);
        }
    }
}
