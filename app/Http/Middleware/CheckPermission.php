<?php

namespace App\Http\Middleware;

use App\Models\TaiKhoan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware kiểm tra quyền thực thi chức năng theo mô hình phân quyền RBAC.
 *
 * Tuân thủ nghiêm ngặt ma trận phân quyền: không bỏ qua kiểm tra cho bất kỳ vai trò nào
 * (kể cả Admin chỉ có quyền phê duyệt hồ sơ, không tự động có quyền xem/sửa nhân sự).
 */
class CheckPermission
{
    /**
     * Xử lý yêu cầu HTTP và đối chiếu mã chức năng với danh sách quyền của người dùng.
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string   $maChucNang  Mã chức năng cần kiểm tra (ví dụ: NS_011, NS_018)
     * @return Response
     */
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

        $permissions = self::resolvePermissions($request);
        $targetPermission = mb_strtoupper(trim($maChucNang));

        if (!in_array($targetPermission, $permissions, true)) {
            $message = 'Bạn không có quyền thực thi chức năng này!';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            if (view()->exists('errors.403')) {
                return response()->view('errors.403', ['message' => $message], 403);
            }
            abort(403, $message);
        }

        return $next($request);
    }

    /**
     * Kiểm tra tài khoản hiện tại có thuộc vai trò quản trị hệ thống (VT_Admin) hay không.
     *
     * @param  Request|null  $request
     * @return bool
     */
    public static function isAdminUser(?Request $request = null): bool
    {
        if (!Auth::check()) {
            return false;
        }

        $sessionRoles = session('user_roles');
        if (
            is_array($sessionRoles)
            && !empty($sessionRoles)
            && (int) session('tai_khoan_id') === (int) Auth::id()
        ) {
            $roles = array_map(
                fn($r) => mb_strtoupper(trim((string) $r)),
                $sessionRoles
            );

            return in_array('VT_ADMIN', $roles, true) || in_array('ADMIN', $roles, true);
        }

        /** @var TaiKhoan|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        $user->loadMissing('vaiTros');

        return $user->vaiTros->contains(function ($vt) {
            $code = mb_strtoupper(trim((string) ($vt->ma_vai_tro ?? $vt->ten_vai_tro ?? '')));
            return in_array($code, ['VT_ADMIN', 'ADMIN'], true);
        });
    }

    /**
     * Trích xuất danh sách mã chức năng được cấp quyền thực thi của tài khoản hiện tại.
     * Ưu tiên đọc từ phiên làm việc (Session), nếu chưa có sẽ truy vấn trực tiếp từ CSDL.
     *
     * @param  Request  $request
     * @return array<int, string>
     */
    public static function resolvePermissions(Request $request): array
    {
        $sessionPerms = session('user_permissions');
        if (
            is_array($sessionPerms)
            && !empty($sessionPerms)
            && (int) session('tai_khoan_id') === (int) Auth::id()
        ) {
            return array_values(array_unique(array_map(
                fn($p) => mb_strtoupper(trim((string) $p)),
                $sessionPerms
            )));
        }

        /** @var TaiKhoan|null $user */
        $user = Auth::user();
        if (!$user) {
            return [];
        }

        $user->loadMissing('vaiTros.chucNangs');

        return $user->vaiTros
            ->flatMap(fn($vt) => $vt->chucNangs)
            ->filter(fn($cn) => (bool) ($cn->pivot->duoc_thuc_hien ?? false))
            ->map(fn($cn) => mb_strtoupper(trim((string) $cn->ma_chuc_nang)))
            ->unique()
            ->values()
            ->all();
    }
}
