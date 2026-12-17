<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware tổng hợp xác thực phiên đăng nhập (HTTP 401), kiểm tra trạng thái tài khoản/nhân sự,
 * đồng thời kiểm tra quyền chức năng & phạm vi dữ liệu (HTTP 403).
 */
class CheckPermissionAndScope
{
    /** @var array<int, string> Danh sách tên route chấm công FaceID công khai không yêu cầu đăng nhập */
    private array $publicRouteNames = [
        'chamcong.index',
        'chamcong.facedata',
        'chamcong.face.database',
        'chamcong.checkin',
        'chamcong.luu',
        'chamcong.verify.admin.face',
    ];

    /** @var array<int, string> Danh sách đường dẫn URI chấm công công khai */
    private array $publicPaths = [
        'cham-cong',
        'cham-cong/face-data',
        'cham-cong/face-database',
        'cham-cong/checkin',
        'cham-cong/luu',
        'cham-cong/kiem-tra-admin-faceid',
    ];

    /**
     * Kiểm tra phiên đăng nhập hợp lệ, trạng thái hoạt động của tài khoản và quyền hạn RBAC.
     *
     * @param  Request      $request
     * @param  Closure      $next
     * @param  string|null  $requiredPermission  Mã quyền chức năng bắt buộc (nếu có)
     * @return Response
     */
    public function handle(Request $request, Closure $next, ?string $requiredPermission = null): Response
    {
        if ($this->isPublicChamCongRequest($request)) {
            return $next($request);
        }

        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Mã lỗi 401: Chưa đăng nhập hoặc phiên không hợp lệ.'], 401);
            }
            return redirect()->route('login')
                ->withErrors(['auth_error' => 'Phiên đăng nhập không hợp lệ (401). Vui lòng đăng nhập lại.']);
        }

        /** @var \App\Models\TaiKhoan $user */
        $user = Auth::user();
        $user->loadMissing('nhanVien', 'vaiTros.chucNangs');

        // Đồng bộ ngữ cảnh phân quyền vào Session khi khôi phục qua Cookie Ghi nhớ đăng nhập hoặc khi đổi tài khoản
        if (!$request->session()->has('user_roles') || (int) $request->session()->get('tai_khoan_id') !== (int) $user->id) {
            $user->hydrateSessionContext($request);
        }

        if (!$user->trang_thai) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['auth_error' => 'Tài khoản đã bị khóa hoặc ngừng hoạt động.']);
        }

        $trangThaiNV = mb_strtolower(trim((string) optional($user->nhanVien)->trang_thai_nhan_vien));
        if (in_array($trangThaiNV, ['nghi viec', 'nghỉ việc', 'ngừng hoạt động', 'ngung hoat dong', 'khoa', 'khóa', 'locked', 'disabled'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Tài khoản đã bị khóa hoặc nhân viên đã ngừng hoạt động.'], 401);
            }

            return redirect()->route('login')
                ->withErrors(['auth_error' => 'Tài khoản không được phép đăng nhập (Nhân viên đã nghỉ việc hoặc ngừng hoạt động).']);
        }

        if ($requiredPermission !== null) {
            // Bỏ qua kiểm tra quyền nếu tài khoản là Admin
            if (CheckPermission::isAdminUser()) {
                $request->attributes->set('user_scopes', ['PV_HeThong', 'PV_CongTy']);
                return $next($request);
            }

            $userPermissions = CheckPermission::resolvePermissions($request);
            $targetPermission = mb_strtoupper(trim($requiredPermission));

            if (!in_array($targetPermission, $userPermissions, true)) {
                $message = 'Mã lỗi 403: Bạn không có quyền thực hiện thao tác hoặc truy cập chức năng này.';

                if ($request->expectsJson()) {
                    return response()->json(['message' => $message], 403);
                }

                if (view()->exists('errors.403')) {
                    return response()->view('errors.403', ['message' => $message], 403);
                }

                abort(403, $message);
            }

            $scopes = CheckScope::resolveScopesForFunction($targetPermission);
            $request->attributes->set('user_scopes', $scopes);
        }

        return $next($request);
    }

    /**
     * Kiểm tra yêu cầu hiện tại có thuộc phân hệ Kiosk Chấm công FaceID công khai hay không.
     *
     * @param  Request  $request
     * @return bool
     */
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
