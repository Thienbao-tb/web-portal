<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySyncApiKey
{
    /**
     * Handle an incoming request.
     * Xác thực API key cho các routes đồng bộ dữ liệu (sync).
     * Client phải truyền header: X-Sync-Api-Key: <key>
     */
    public function handle(Request $request, Closure $next): Response
    {
        $validKey = config('services.sync.api_key');

        if (empty($validKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Sync API key chưa được cấu hình trên server.'
            ], 500);
        }

        $providedKey = $request->header('X-Sync-Api-Key');

        if (!$providedKey || !hash_equals($validKey, $providedKey)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized - Invalid or missing sync API key.'
            ], 401);
        }

        return $next($request);
    }
}
