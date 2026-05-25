<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PermissionMiddleware
{

    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::user()) {
            toastr('Vui lòng đăng nhập!', 'error', 'Lỗi!');
            return redirect()->route('logout');
        } else {
            $flag = false;
//            dd($roles);
            foreach ($roles as $role) {
//                dd($role,Auth::user()->user_permission);
                if ($role == in_array($role, Auth::user()->user_permission)) {
                    $flag = true;
                }
            }
//            dd($flag);
            if ($flag) {
                return $next($request);
            } else {
                toastr('Không có quyền truy cập!', 'error', 'Lỗi!');
                return back();
            }
        }
    }

}
