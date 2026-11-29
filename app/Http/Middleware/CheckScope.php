<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckScope
{
    public function handle(
        Request $request,
        Closure $next,
        string $maChucNang
    ): Response {
        // 1. Nếu là Admin -> mặc định cấp phạm vi toàn hệ thống (PV_HeThong)
        $userRoles = array_map(
            fn($r) => mb_strtoupper(trim((string) $r)),
            is_array(session('user_roles')) ? session('user_roles') : []
        );

        if (in_array('VT_ADMIN', $userRoles, true) || in_array('ADMIN', $userRoles, true)) {
            $request->attributes->set('user_scopes', ['PV_HeThong']);
            return $next($request);
        }

        // 2. Lấy phạm vi thực thi theo mã chức năng
        $targetFunction = mb_strtoupper(trim($maChucNang));

        $scopes = collect(session('user_scope', []))
            ->filter(function ($item) use ($targetFunction) {
                $item = (array) $item;
                $funcCode = mb_strtoupper(trim((string) ($item['ma_chuc_nang'] ?? '')));
                return $funcCode === $targetFunction;
            })
            ->map(function ($item) {
                $item = (array) $item;
                return trim((string) ($item['ma_pham_vi'] ?? ''));
            })
            ->filter(fn($val) => $val !== '')
            ->unique()
            ->values()
            ->all();

        if (empty($scopes)) {
            $message = 'Không tìm thấy phạm vi thực thi!';
            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }
            abort(403, $message);
        }

        $request->attributes->set('user_scopes', $scopes);

        return $next($request);
    }
}
