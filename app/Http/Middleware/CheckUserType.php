<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckUserType
{
    public function handle(Request $request, Closure $next, ...$types)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // ÉP KIỂU CẢ 2 BÊN SANG INTEGER
        $userType = (int) Auth::user()->type;
        $types = array_map('intval', $types);

        Log::info('User type check', [
            'user_id' => Auth::id(),
            'user_type' => $userType,
            'user_type_type' => gettype($userType),
            'required_types' => $types,
            'in_array_result' => in_array($userType, $types, true)
        ]);

        if (!in_array($userType, $types, true)) {
            Log::warning('Access denied', [
                'user_id' => Auth::id(),
                'user_type' => $userType,
                'required_types' => $types,
                'url' => $request->url()
            ]);

            abort(403, 'Bạn không có quyền truy cập trang này.');
        }

        return $next($request);
    }
}
