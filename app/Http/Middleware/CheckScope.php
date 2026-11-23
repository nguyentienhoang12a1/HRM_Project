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

        // Lấy phạm vi thực thi theo mã chức năng
        $scopes = collect(session('user_scope', []))
            ->where('ma_chuc_nang', $maChucNang)
            ->pluck('ma_pham_vi')
            ->unique()
            ->values()
            ->all();

        // Không tìm thấy phạm vi thực thi
        if (empty($scopes)) {
            abort(403, 'Không tìm thấy phạm vi thực thi!');
        }

        // Lưu phạm vi thực thi vào Request
        $request->attributes->set('user_scopes', $scopes);

        return $next($request);
    }
}
