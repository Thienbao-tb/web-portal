<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ErpWebhookMiddleware
{
    /**
     * Handle an incoming request.
     * Kiểm tra secret key từ ERP webhook
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ============================================================
        // TODO: Bật lại security check sau khi test xong
        // Uncomment đoạn code bên dưới và thêm ERP_WEBHOOK_SECRET vào .env
        // ============================================================
        
        // // Lấy secret từ header hoặc query param
        // $secret = $request->header('X-ERP-Webhook-Secret') 
        //           ?? $request->header('X-Webhook-Secret')
        //           ?? $request->input('webhook_secret');
        // 
        // // Lấy secret hợp lệ từ config
        // $validSecret = config('services.erp.webhook_secret');
        // 
        // // Nếu chưa cấu hình secret
        // if (empty($validSecret)) {
        //     // Chỉ cho phép từ whitelist IP (ERP server)
        //     $allowedIps = config('services.erp.allowed_ips', []);
        //     
        //     if (!empty($allowedIps) && !in_array($request->ip(), $allowedIps)) {
        //         return response()->json([
        //             'success' => false,
        //             'message' => 'Unauthorized - IP not allowed'
        //         ], 401);
        //     }
        //     
        //     // Nếu không có whitelist, cho phép (development mode)
        //     return $next($request);
        // }
        // 
        // // Kiểm tra secret
        // if ($secret !== $validSecret) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Unauthorized - Invalid webhook secret'
        //     ], 401);
        // }
        
        // BYPASS: Cho phép tất cả request (CHỈ DÙNG KHI TEST)
        return $next($request);
    }
}
