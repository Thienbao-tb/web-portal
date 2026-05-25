<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiKeyMiddleware
{
    /**
     * Handle an incoming request.
     * Kiểm tra API key cho internal routes (cronjob, scheduler)
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // ============================================================
        // TODO: Bật lại security check sau khi test xong
        // Uncomment đoạn code bên dưới và thêm INTERNAL_API_KEY vào .env
        // ============================================================
        
        // $apiKey = $request->header('X-Internal-Api-Key') 
        //           ?? $request->header('Authorization');
        // 
        // // Lấy API key từ config
        // $validKey = config('services.internal.api_key');
        // 
        // // Nếu không có key hoặc key không đúng
        // if (empty($validKey)) {
        //     // Nếu chưa cấu hình key, chỉ cho phép từ localhost
        //     if (!$this->isLocalRequest($request)) {
        //         return response()->json([
        //             'success' => false,
        //             'message' => 'Unauthorized - Internal API key not configured'
        //         ], 401);
        //     }
        // } elseif ($apiKey !== $validKey && $apiKey !== 'Bearer ' . $validKey) {
        //     return response()->json([
        //         'success' => false,
        //         'message' => 'Unauthorized - Invalid API key'
        //     ], 401);
        // }
        
        // BYPASS: Cho phép tất cả request (CHỈ DÙNG KHI TEST)
        return $next($request);
    }
    
    /**
     * Kiểm tra request có phải từ localhost không
     */
    private function isLocalRequest(Request $request): bool
    {
        $ip = $request->ip();
        return in_array($ip, ['127.0.0.1', '::1', 'localhost']);
    }
}
