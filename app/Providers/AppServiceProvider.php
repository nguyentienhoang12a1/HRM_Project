<?php

namespace App\Providers;

use App\Http\Middleware\CheckPermission;
use App\Models\HoSoChoPheDuyet;
use App\Models\PhongBan;
use App\Models\YeuCauCapNhatNhanVien;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(['partials.header', 'partials.sidebar', 'layout.app'], function ($view) {
            if (!Auth::check()) {
                return;
            }

            $user = Auth::user();
            /** @var \Illuminate\Database\Eloquent\Model $user */
            $user->loadMissing('nhanVien.chucVu', 'nhanVien.phongBan', 'vaiTros');

            $maNV = $user->ma_nhan_vien ?? session('ma_nhan_vien');
            $notifService = app(NotificationService::class);

            $unreadCount = 0;
            $recentNotifications = collect();
            $pendingApprovalCount = 0;
            $departmentCount = 0;

            try {
                if (Schema::hasTable('NguoiNhanThongBao')) {
                    $unreadCount = $notifService->unreadCountFor($maNV);
                    $recentNotifications = $notifService->getNotificationsFor($maNV, 6);
                }
                if (Schema::hasTable('HoSoChoPheDuyet') && Schema::hasTable('YeuCauCapNhatNhanVien')) {
                    $pendingApprovalCount = HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET)->count()
                        + YeuCauCapNhatNhanVien::where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)->count();
                }
                if (Schema::hasTable('PhongBan')) {
                    $departmentCount = PhongBan::count();
                }
            } catch (\Throwable) {
                // Ignore during fresh migrations
            }

            $permissions = CheckPermission::resolvePermissions(request());

            $view->with([
                'authUser' => $user,
                'authEmployee' => $user->nhanVien,
                'authRoleNames' => $user->vaiTros->pluck('ten_vai_tro')->implode(', '),
                'authPermissions' => $permissions,
                'unreadNotificationCount' => $unreadCount,
                'recentNotifications' => $recentNotifications,
                'pendingApprovalCount' => $pendingApprovalCount,
                'departmentCount' => $departmentCount,
            ]);
        });
    }
}
