<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware xác thực phiên đăng nhập (401) và kiểm tra quyền thao tác + phạm vi dữ liệu (403).
 * Ánh xạ trực tiếp Phần B của biểu đồ UC-ROLE-01.
 */
class CheckPermissionAndScope
{
    private array $publicRouteNames = [
        'chamcong.index',
        'chamcong.facedata',
        'chamcong.face.database',
        'chamcong.checkin',
        'chamcong.luu',
        'chamcong.verify.admin.face',
    ];

    private array $publicPaths = [
        'cham-cong',
        'cham-cong/face-data',
        'cham-cong/face-database',
        'cham-cong/checkin',
        'cham-cong/luu',
        'cham-cong/kiem-tra-admin-faceid',
    ];

    public function handle(Request $request, Closure $next, ?string $requiredPermission = null): Response
    {
        // Cho phép luồng máy chấm công công khai chạy mà không yêu cầu đăng nhập
        if ($this->isPublicChamCongRequest($request)) {
            return $next($request);
        }

        // Trả về lỗi 401 nếu chưa đăng nhập
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Mã lỗi 401: Chưa đăng nhập hoặc phiên không hợp lệ.'], 401);
            }
            return redirect()->route('login')
                ->withErrors(['auth_error' => 'Phiên đăng nhập không hợp lệ (401). Vui lòng đăng nhập lại.']);
        }

        /** @var \App\Models\TaiKhoan $user */
        $user = Auth::user();

        // Kiểm tra trạng thái từ bảng NhanVien thông qua relationship
        $trangThaiNV = mb_strtolower(trim(optional($user->nhanVien)->trang_thai ?? ''));
        if (in_array($trangThaiNV, ['nghi viec', 'nghỉ việc', 'khoa', 'khóa', 'locked', 'disabled'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tài khoản đã bị khóa hoặc nhân viên đã nghỉ việc.'], 401);
            }

            return redirect()->route('login')
                ->withErrors(['auth_error' => 'Tài khoản không được phép đăng nhập (Nhân viên đã nghỉ việc hoặc bị khóa).']);
        }

        // Lấy danh sách vai trò và chức năng, chuẩn hóa về chữ in hoa để so sánh chính xác
        $rawRoles = is_array(session('user_roles')) ? session('user_roles') : [];
        $rawPermissions = is_array(session('user_permissions')) ? session('user_permissions') : [];

        $userRoles = array_map(fn($r) => mb_strtoupper(trim((string) $r)), $rawRoles);
        $userPermissions = array_map(fn($p) => mb_strtoupper(trim((string) $p)), $rawPermissions);

        // Nếu là Admin -> toàn quyền truy cập với phạm vi PV_HeThong
        if (in_array('VT_ADMIN', $userRoles, true) || in_array('ADMIN', $userRoles, true)) {
            $request->attributes->set('user_scopes', ['PV_HeThong']);
            return $next($request);
        }

        // Kiểm tra quyền truy cập chức năng cho các vai trò khác
        if ($requiredPermission !== null) {
            $validRoles = [
                'VT_ADMIN',
                'VT_HR',
                'VT_GIAMDOC',
                'VT_NHANVIEN',
                'VT_TRUONGPHONG',
            ];

            $hasValidRole = !empty(array_intersect($userRoles, $validRoles));
            $targetPermission = mb_strtoupper(trim($requiredPermission));
            $hasPermission = in_array($targetPermission, $userPermissions, true);

            if (!$hasValidRole || !$hasPermission) {
                $message = 'Mã lỗi 403: Bạn không có quyền thực hiện thao tác hoặc truy cập chức năng này.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 403);
                }

                if (view()->exists('errors.403')) {
                    return response()->view('errors.403', ['message' => $message], 403);
                }

                abort(403, $message);
            }
        }

        return $next($request);
    }

    private function isPublicChamCongRequest(Request $request): bool
    {
        $routeName = $request->route()?->getName();
        if ($routeName && in_array($routeName, $this->publicRouteNames, true)) {
            return true;
        }

        $path = trim($request->path(), '/');
        return in_array($path, $this->publicPaths, true);
    }
}
