<?php

namespace App\Http\Middleware;

use App\Models\TaiKhoan;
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

        // Bỏ qua kiểm tra quyền nếu tài khoản là Admin
        if (self::isAdminUser()) {
            return $next($request);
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

    public static function isAdminUser(): bool
    {
        /** @var TaiKhoan|null $user */
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        $user->loadMissing('vaiTros');

        $hasAdminRole = $user->vaiTros->contains(function ($vt) {
            $ma = mb_strtoupper(trim((string) ($vt->ma_vai_tro ?? '')));
            $ten = mb_strtoupper(trim((string) ($vt->ten_vai_tro ?? '')));
            return str_contains($ma, 'ADMIN')
                || str_contains($ten, 'ADMIN')
                || str_contains($ten, 'QUẢN TRỊ');
        });

        if ($hasAdminRole) {
            return true;
        }

        $sessionRole = mb_strtoupper(trim((string) session('user_role', '')));
        return str_contains($sessionRole, 'ADMIN') || str_contains($sessionRole, 'QUẢN TRỊ');
    }

    public static function resolvePermissions(Request $request): array
    {
        $sessionPerms = session('user_permissions');
        if (is_array($sessionPerms) && !empty($sessionPerms)) {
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
