<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $maChucNang
    ): Response {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Chưa đăng nhập!'], 401);
            }
            return redirect()->route('login');
        }

        // 1. Cho phép tài khoản có vai trò Admin bỏ qua kiểm tra quyền
        $userRoles = array_map(
            fn($r) => mb_strtoupper(trim((string) $r)),
            is_array(session('user_roles')) ? session('user_roles') : []
        );

        if (in_array('VT_ADMIN', $userRoles, true) || in_array('ADMIN', $userRoles, true)) {
            return $next($request);
        }

        // 2. Lấy danh sách chức năng từ Session và chuẩn hóa chữ in hoa
        $permissions = array_map(
            fn($p) => mb_strtoupper(trim((string) $p)),
            is_array(session('user_permissions')) ? session('user_permissions') : []
        );

        $targetPermission = mb_strtoupper(trim($maChucNang));

        // 3. Kiểm tra quyền thực thi chức năng
        if (!in_array($targetPermission, $permissions, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Bạn không có quyền thực thi chức năng này!'], 403);
            }
            abort(403, 'Bạn không có quyền thực thi chức năng này!');
        }

        return $next($request);
    }
}
