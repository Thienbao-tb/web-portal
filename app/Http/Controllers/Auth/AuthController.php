<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\DeviceToken;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use App\Mail\ResetPasswordMail;

class AuthController extends Controller
{


    /**
     * Show login form
     */

    public function showLoginForm()
    {
        // Nếu đã đăng nhập, redirect về trang tương ứng
        if (Auth::check()) {
            return $this->redirectBasedOnUserType(Auth::user());
        }

        return view('admin.auth.login');
    }

    /**
     * Show forgot password form
     */
    public function showForgotPasswordForm(Request $request)
    {
        // Nếu là API request, trả về thông tin
        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Forgot password endpoint',
                'instructions' => 'POST email to /api/forgot-password to receive reset link'
            ]);
        }

        // Nếu đã đăng nhập, redirect về trang tương ứng
        if (Auth::check()) {
            return $this->redirectBasedOnUserType(Auth::user());
        }

        return view('public.forgot-password');
    }

    /**
     * Send password reset link
     */
    public function sendPasswordResetLink(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ], [
            'email.required' => 'Vui lòng nhập địa chỉ email',
            'email.email' => 'Email không hợp lệ',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        $customer = Customer::where('account_email', $request->email)->first();

        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Email này không tồn tại trong hệ thống',
                'error_code' => 'EMAIL_NOT_FOUND'
            ], 404);
        }

        $user = User::where('id_customer', $customer->id)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản liên kết với email này',
                'error_code' => 'USER_NOT_FOUND'
            ], 404);
        }

        if ($user->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ điều phối viên',
                'error_code' => 'ACCOUNT_LOCKED'
            ], 403);
        }

        // Tạo token
        $token = Str::random(64);

        // Xóa token cũ nếu có (chưa sử dụng)
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('is_used', 0)
            ->delete();

        // Lưu token mới
        DB::table('password_reset_tokens')->insert([
            'user_id' => $user->id,
            'email' => $request->email,
            'token' => Hash::make($token),
            'expires_at' => Carbon::now()->addMinutes(10),
            'is_used' => 0,
            'created_at' => Carbon::now()
        ]);

        // Gửi email
        try {
            Mail::to($request->email)->send(new ResetPasswordMail($token, $request->email, $user->username));
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể gửi email. Vui lòng thử lại sau',
                'error_code' => 'EMAIL_SEND_FAILED'
            ], 500);
        }

        return response()->json([
            'success' => true,
            'message' => 'Chúng tôi đã gửi link đặt lại mật khẩu đến email của bạn. Vui lòng kiểm tra hộp thư',
            'data' => [
                'email' => $customer->account_email,
                'username' => $user->username
            ]
        ], 200);
    }

    /**
     * Show reset password form
     */
    public function showResetPasswordForm(Request $request)
    {
        $token = $request->query('token');
        $email = $request->query('email');

        if (!$token || !$email) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Link không hợp lệ',
                    'error_code' => 'INVALID_LINK'
                ], 400);
            }
            return view('public.reset-password-error', [
                'message' => 'Link không hợp lệ'
            ]);
        }

        // Kiểm tra token có tồn tại không (lấy token mới nhất)
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $email)
            ->where('is_used', 0)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$resetRecord) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Link đã hết hạn hoặc không hợp lệ',
                    'error_code' => 'INVALID_TOKEN'
                ], 404);
            }
            return view('public.reset-password-error', [
                'message' => 'Link đã hết hạn hoặc không hợp lệ'
            ]);
        }

        // Kiểm tra token đã hết hạn chưa
        if (Carbon::parse($resetRecord->expires_at)->isPast()) {
            DB::table('password_reset_tokens')->where('id', $resetRecord->id)->delete();
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'success' => false,
                    'message' => 'Link đã hết hạn. Vui lòng yêu cầu link mới',
                    'error_code' => 'TOKEN_EXPIRED'
                ], 410);
            }
            return view('public.reset-password-error', [
                'message' => 'Link đã hết hạn. Vui lòng yêu cầu link mới'
            ]);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => true,
                'message' => 'Token hợp lệ',
                'data' => [
                    'email' => $email,
                    'token' => $token
                ]
            ]);
        }

        return view('public.reset-password', [
            'token' => $token,
            'email' => $email
        ]);
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'token' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.required' => 'Email là bắt buộc',
            'email.email' => 'Email không hợp lệ',
            'token.required' => 'Token là bắt buộc',
            'password.required' => 'Mật khẩu là bắt buộc',
            'password.min' => 'Mật khẩu phải có ít nhất 6 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        // Tìm token trong database (lấy token mới nhất)
        $resetRecord = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->where('is_used', 0)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$resetRecord) {
            return response()->json([
                'success' => false,
                'message' => 'Link đã hết hạn hoặc không hợp lệ',
                'error_code' => 'INVALID_TOKEN'
            ], 404);
        }

        // Kiểm tra token có khớp không
        if (!Hash::check($request->token, $resetRecord->token)) {
            return response()->json([
                'success' => false,
                'message' => 'Link đã hết hạn hoặc không hợp lệ',
                'error_code' => 'INVALID_TOKEN'
            ], 400);
        }

        // Kiểm tra token đã hết hạn chưa
        if (Carbon::parse($resetRecord->expires_at)->isPast()) {
            DB::table('password_reset_tokens')->where('id', $resetRecord->id)->delete();
            return response()->json([
                'success' => false,
                'message' => 'Link đã hết hạn. Vui lòng yêu cầu link mới',
                'error_code' => 'TOKEN_EXPIRED'
            ], 410);
        }

        // Tìm customer và user
        $customer = Customer::where('account_email', $request->email)->first();
        if (!$customer) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản',
                'error_code' => 'USER_NOT_FOUND'
            ], 404);
        }

        $user = User::where('id_customer', $customer->id)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy tài khoản',
                'error_code' => 'USER_NOT_FOUND'
            ], 404);
        }

        // Cập nhật mật khẩu
        $user->password = Hash::make($request->password);
        $user->save();

        // Đánh dấu token đã sử dụng
        DB::table('password_reset_tokens')
            ->where('id', $resetRecord->id)
            ->update(['is_used' => 1]);

        return response()->json([
            'success' => true,
            'message' => 'Đặt lại mật khẩu thành công. Bạn có thể đăng nhập bằng mật khẩu mới',
            'data' => [
                'username' => $user->username
            ]
        ], 200);
    }

    /**
     * Handle login request
     */

    public function login(Request $request)
    {
        // Validate input
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Vui lòng nhập tên đăng nhập',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        $credentials = $request->only('username', 'password');
        $remember = $request->has('remember');

        // Tìm user theo username
        $user = User::where('username', $credentials['username'])->first();


        // Kiểm tra user có tồn tại không
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Tên đăng nhập không tồn tại'
            ], 401);
        }

        // Kiểm tra trạng thái tài khoản
        if ($user->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.'
            ], 403);
        }

        // Kiểm tra mật khẩu
        if (!Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu không chính xác'
            ], 401);
        }

        // Đăng nhập thành công
        Auth::login($user, $remember);




        // Redirect dựa trên type của user
        $redirectUrl = $this->getRedirectUrl($user);

        return response()->json([
            'success' => true,
            'message' => 'Đăng nhập thành công',
            'redirect' => $redirectUrl
        ]);
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Đăng xuất thành công');
    }

    /**
     * Get redirect URL based on user type
     */
    private function getRedirectUrl($user)
    {
        switch ($user->type) {
            case 1: // Admin
                return route('admin.dashboard');
            case 2: // Customer
                return route('customer.dashboard');
            default:
                return route('home');
        }
    }

    /**
     * Redirect based on user type
     */
    private function redirectBasedOnUserType($user)
    {
        $url = $this->getRedirectUrl($user);
        return redirect($url);
    }

    /**
     * Lưu hoặc cập nhật device token (FCM) cho web
     */
    private function saveDeviceToken($userId, $request)
    {
        $deviceToken = $request->device_token;
        $deviceId = $request->device_id;

        // Nếu có device_id, tìm theo device_id để update
        if ($deviceId) {
            $existing = DeviceToken::where('user_id', $userId)
                ->where('device_id', $deviceId)
                ->first();

            if ($existing) {
                // Update token cũ
                $existing->update([
                    'device_token' => $deviceToken,
                    'device_type' => $request->device_type ?? 'web',
                    'device_name' => $request->device_name,
                    'app_version' => $request->app_version,
                    'last_used_at' => now(),
                ]);
                return;
            }
        }

        // Nếu không có device_id hoặc không tìm thấy, kiểm tra theo device_token
        $existing = DeviceToken::where('device_token', $deviceToken)->first();

        if ($existing) {
            // Update user_id và thông tin khác
            $existing->update([
                'user_id' => $userId,
                'device_type' => $request->device_type ?? 'web',
                'device_name' => $request->device_name,
                'device_id' => $deviceId,
                'app_version' => $request->app_version,
                'last_used_at' => now(),
            ]);
        } else {
            // Tạo mới
            DeviceToken::create([
                'user_id' => $userId,
                'device_token' => $deviceToken,
                'device_type' => $request->device_type ?? 'web',
                'device_name' => $request->device_name,
                'device_id' => $deviceId,
                'app_version' => $request->app_version,
                'last_used_at' => now(),
            ]);
        }
    }

    /**
     * Cập nhật device token (cho trường hợp token FCM thay đổi)
     */
    public function updateDeviceToken(Request $request)
    {
        $request->validate([
            'device_token' => 'required|string',
            'device_type' => 'nullable|string',
            'device_name' => 'nullable|string',
            'device_id' => 'nullable|string',
            'app_version' => 'nullable|string',
        ]);

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập'
            ], 401);
        }

        $this->saveDeviceToken(Auth::id(), $request);

        return response()->json([
            'success' => true,
            'message' => 'Cập nhật device token thành công'
        ]);
    }

    /**
     * Xóa device token khi logout hoặc từ chối quyền
     */
    public function removeDeviceToken(Request $request)
    {
        $request->validate([
            'device_token' => 'required|string'
        ]);

        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập'
            ], 401);
        }

        DeviceToken::where('user_id', Auth::id())
            ->where('device_token', $request->device_token)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Đã xóa device token'
        ]);
    }

    /**
     * Lấy danh sách device tokens của user (FCM tokens)
     */
    public function getDeviceTokens(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập'
            ], 401);
        }

        $devices = DeviceToken::where('user_id', Auth::id())
            ->orderBy('last_used_at', 'desc')
            ->get();

        return response()->json([
            'success' => true,
            'data' => [
                'total' => $devices->count(),
                'devices' => $devices
            ]
        ]);
    }

    /**
     * Change password for authenticated user
     */
    public function changePassword(Request $request)
    {
        if (!Auth::check()) {
            return response()->json([
                'success' => false,
                'message' => 'Chưa đăng nhập'
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại',
            'new_password.required' => 'Vui lòng nhập mật khẩu mới',
            'new_password.min' => 'Mật khẩu mới phải có ít nhất 6 ký tự',
            'new_password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu không hợp lệ',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        // Kiểm tra mật khẩu hiện tại
        if (!Hash::check($request->current_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu hiện tại không đúng',
                'errors' => [
                    'current_password' => ['Mật khẩu hiện tại không đúng']
                ]
            ], 422);
        }

        // Kiểm tra mật khẩu mới không trùng với mật khẩu cũ
        if (Hash::check($request->new_password, $user->password)) {
            return response()->json([
                'success' => false,
                'message' => 'Mật khẩu mới phải khác mật khẩu hiện tại',
                'errors' => [
                    'new_password' => ['Mật khẩu mới phải khác mật khẩu hiện tại']
                ]
            ], 422);
        }

        // Lấy User model để có thể dùng tokens() method
        $userModel = User::find($user->id);

        // Cập nhật mật khẩu
        DB::table('users')
            ->where('id', $user->id)
            ->update([
                'password' => Hash::make($request->new_password),
                'updated_at' => now()
            ]);

        // Xóa tất cả tokens Sanctum để logout khỏi tất cả thiết bị (giống AuthApiController)
        if ($userModel) {
            $userModel->tokens()->delete();
        }

        // Xóa tất cả device tokens
        DeviceToken::where('user_id', $user->id)->delete();

        // Logout session (nhưng KHÔNG invalidate và regenerate token để tránh lỗi 419)
        Auth::logout();

        return response()->json([
            'success' => true,
            'message' => 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại với mật khẩu mới',
            'should_logout' => true,
            'data' => [
                'username' => $user->username
            ]
        ], 200);
    }
}
