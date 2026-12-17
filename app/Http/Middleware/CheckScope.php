<?php

namespace App\Http\Middleware;

use App\Models\TaiKhoan;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Middleware xác định phạm vi dữ liệu (Scope) được phép thao tác của một chức năng.
 *
 * Các cấp phạm vi chuẩn:
 * - PV_HeThong / PV_CongTy: Toàn hệ thống hoặc toàn công ty
 * - PV_PhongBan: Chỉ dữ liệu thuộc phòng ban của người dùng
 * - PV_CaNhan: Chỉ hồ sơ cá nhân của chính người dùng đang đăng nhập
 */
class CheckScope
{
    /**
     * Giải quyết phạm vi dữ liệu của chức năng và gắn vào thuộc tính Request (`user_scopes`).
     *
     * @param  Request  $request
     * @param  Closure  $next
     * @param  string   $maChucNang  Mã chức năng cần lấy phạm vi dữ liệu
     * @return Response
     */
    public function handle(
        Request $request,
        Closure $next,
        string $maChucNang
    ): Response {
        // Cấp phạm vi toàn công ty/hệ thống nếu tài khoản là Admin
        if (CheckPermission::isAdminUser()) {
            $request->attributes->set('user_scopes', ['PV_HeThong', 'PV_CongTy']);
            return $next($request);
        }

        $targetFunction = mb_strtoupper(trim($maChucNang));
        $scopes = self::resolveScopesForFunction($targetFunction);

        if (empty($scopes)) {
            $message = 'Không tìm thấy phạm vi thực thi!';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            if (view()->exists('errors.403')) {
                return response()->view('errors.403', ['message' => $message], 403);
            }
            abort(403, $message);
        }

        $request->attributes->set('user_scopes', $scopes);

        return $next($request);
    }

    /**
     * Lấy danh sách mã phạm vi dữ liệu được gán cho tài khoản đối với một chức năng cụ thể.
     *
     * @param  string  $targetFunction  Mã chức năng (ví dụ: NS_012, NS_022)
     * @return array<int, string>
     */
    public static function resolveScopesForFunction(string $targetFunction): array
    {
        if (CheckPermission::isAdminUser()) {
            return ['PV_HeThong', 'PV_CongTy'];
        }

        $targetFunction = mb_strtoupper(trim($targetFunction));
        $sessionScopes = session('user_scope');

        if (is_array($sessionScopes) && !empty($sessionScopes) && (int) session('tai_khoan_id') === (int) Auth::id()) {
            return collect($sessionScopes)
                ->filter(fn($item) => mb_strtoupper(trim((string) (((array) $item)['ma_chuc_nang'] ?? ''))) === $targetFunction)
                ->map(fn($item) => trim((string) (((array) $item)['ma_pham_vi'] ?? '')))
                ->filter(fn($val) => $val !== '')
                ->unique()
                ->values()
                ->all();
        }

        /** @var TaiKhoan|null $user */
        $user = Auth::user();
        if (!$user) {
            return [];
        }

        $user->loadMissing('vaiTros.chucNangs');

        return $user->vaiTros
            ->flatMap(fn($vt) => $vt->chucNangs)
            ->filter(fn($cn) => (bool) ($cn->pivot->duoc_thuc_hien ?? false)
                && mb_strtoupper(trim((string) $cn->ma_chuc_nang)) === $targetFunction)
            ->map(fn($cn) => trim((string) ($cn->pivot->ma_pham_vi ?? '')))
            ->filter(fn($val) => $val !== '')
            ->unique()
            ->values()
            ->all();
    }
}
