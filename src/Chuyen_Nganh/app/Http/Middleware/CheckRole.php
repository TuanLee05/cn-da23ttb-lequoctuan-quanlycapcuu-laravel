<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        // 1. Kiểm tra người dùng đã đăng nhập
        if (!Auth::check()) {

            return redirect()->route('login');

        }

        $taiKhoan = Auth::user();

        // 2. Kiểm tra trạng thái tài khoản
        if ($taiKhoan->trang_thai_tai_khoan !== 'HOAT_DONG') {

            Auth::logout();

            $request->session()->invalidate();

            $request->session()->regenerateToken();

            return redirect()
                ->route('login')
                ->withErrors([
                    'ten_dang_nhap' =>
                        'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ quản trị viên.'
                ]);

        }

        // 3. Kiểm tra quyền truy cập theo vai trò
        if (!in_array($taiKhoan->vai_tro, $roles, true)) {

            abort(
                403,
                'Bạn không có quyền truy cập chức năng này.'
            );

        }

        // 4. Cho phép tiếp tục xử lý yêu cầu
        return $next($request);
    }
}