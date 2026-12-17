<?php

namespace App\Providers;

use App\Http\Middleware\CheckPermission;
use App\Models\HoSoChoPheDuyet;
use App\Models\PhongBan;
use App\Models\YeuCauCapNhatNhanVien;
use App\Services\NotificationService;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

/**
 * Nhà cung cấp dịch vụ trung tâm của ứng dụng.
 * Chia sẻ ngữ cảnh xác thực, phân quyền và thông báo tới toàn bộ tầng giao diện Blade.
 */
class AppServiceProvider extends ServiceProvider
{
    /**
     * Đăng ký các dịch vụ cấp ứng dụng vào Service Container.
     */
    public function register(): void
    {
        //
    }

    /**
     * Khởi tạo cấu hình chung và đăng ký View Composer chia sẻ dữ liệu người dùng đăng nhập.
     */
    public function boot(): void
    {
        // Thiết lập cố định múi giờ chuẩn Việt Nam (UTC+7) và ngôn ngữ tiếng Việt cho toàn bộ ứng dụng
        date_default_timezone_set('Asia/Ho_Chi_Minh');
        Carbon::setLocale('vi');

        View::composer('*', function ($view): void {
            static $cachedAuthId = null;
            static $sharedContext = null;

            $vnNow = Carbon::now('Asia/Ho_Chi_Minh');

            if (!Auth::check()) {
                $view->with([
                    'vnNow' => $vnNow,
                    'authUser' => null,
                    'authEmployee' => null,
                    'authRoleNames' => '',
                    'authPermissions' => [],
                    'unreadNotificationCount' => 0,
                    'recentNotifications' => collect(),
                    'pendingApprovalCount' => 0,
                    'departmentCount' => 0,
                ]);
                return;
            }

            $currentId = Auth::id();

            // Ghi nhớ tạm trong phạm vi một HTTP Request nhằm tránh truy vấn lặp lại trên nhiều partial view
            if ($sharedContext === null || $cachedAuthId !== $currentId) {
                $cachedAuthId = $currentId;

                /** @var \App\Models\TaiKhoan $user */
                $user = Auth::user();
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
                } catch (Throwable) {
                    // Bỏ qua ngoại lệ truy vấn khi CSDL đang trong quá trình khởi tạo migration
                }

                $sharedContext = [
                    'vnNow' => $vnNow,
                    'authUser' => $user,
                    'authEmployee' => $user->nhanVien,
                    'authRoleNames' => $user->vaiTros->pluck('ten_vai_tro')->implode(', '),
                    'authPermissions' => CheckPermission::resolvePermissions(request()),
                    'unreadNotificationCount' => $unreadCount,
                    'recentNotifications' => $recentNotifications,
                    'pendingApprovalCount' => $pendingApprovalCount,
                    'departmentCount' => $departmentCount,
                ];
            }

            $view->with($sharedContext);
        });
    }
}
