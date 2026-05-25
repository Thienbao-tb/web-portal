<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class VerifyWarehouseToken
{
    public function handle(Request $request, Closure $next)
    {
        // Lấy token từ header Authorization: Bearer <token>
        $incoming = $request->bearerToken(); // lấy token (không kèm "Bearer ")

        $expected = env('WAREHOUSE_TOKEN');

        // Nếu bạn muốn chấp nhận cả header X-Warehouse-Token, có thể thêm:
        if (empty($incoming)) {
            $incoming = $request->header('X-Warehouse-Token');
        }

        if (empty($expected) || !is_string($expected) || !is_string($incoming)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Dùng hash_equals để tránh timing attack
        if (!hash_equals($expected, $incoming)) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        // Nếu cần, có thể set một attribute cho request để controller biết
        $request->attributes->set('warehouse_authenticated', true);

        return $next($request);
    }
}
