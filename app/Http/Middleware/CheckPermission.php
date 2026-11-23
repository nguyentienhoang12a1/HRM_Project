<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckPermission
{
    public function handle(
        Request $request,
        Closure $next,
        string $maChucNang
    ): Response {

        // Lấy danh sách chức năng được phép thực hiện từ Session
        $permissions = session('user_permissions', []);

        // Kiểm tra quyền thực thi chức năng
        if (!in_array($maChucNang, $permissions, true)) {

            abort(403, 'Bạn không có quyền thực thi chức năng này!');
        }

        // Có quyền thì chuyển sang Middleware tiếp theo
        return $next($request);
    }
}
