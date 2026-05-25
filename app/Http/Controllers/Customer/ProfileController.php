<?php

namespace App\Http\Controllers\Customer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $customerId = $user->id_customer ?? null;

        // Lấy thông tin hồ sơ khách hàng từ bảng customers
        $customerProfile = DB::table('customers')
            ->where('id', $customerId)
            ->first();

        return view('customer.profile.index', [
            'user' => $user,
            'customerProfile' => $customerProfile,
        ]);
    }
}
