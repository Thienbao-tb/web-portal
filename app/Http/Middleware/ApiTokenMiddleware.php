<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiTokenMiddleware
{
    /**
     * Xác thực token từ Server A
     */
    public function handle(Request $request, Closure $next)
    {
        $token = $request->header('X-API-Token');
        $expectedToken = env('ERP_TOKEN', 'your-secret-token');

        if (!$token || $token !== $expectedToken) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized'
            ], 401);
        }

        return $next($request);
    }
}

/**
 * Đăng ký middleware trong app/Http/Kernel.php:
 *
 * protected $middlewareAliases = [
 *     ...
 *     'api.token' => \App\Http\Middleware\ApiTokenMiddleware::class,
 * ];
 *
 * Thêm vào .env:
 * SERVER_A_API_TOKEN=your-secret-token-here
 */
