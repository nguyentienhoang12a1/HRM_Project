<?php

use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\OTPController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\ChamCongController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ThongBaoController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\HoSoChoPheDuyet;
use App\Models\NhanVien;
use App\Models\NhatKyHeThong;
use App\Models\PhongBan;
use App\Models\YeuCauCapNhatNhanVien;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

require __DIR__ . '/nhan_su.php';
require __DIR__ . '/phong_ban.php';
// Điều hướng trang gốc '/'
Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Nhóm Route Khách (Chưa đăng nhập - Guest)
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    // 1. Đăng nhập (UC-AUTH-01)
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    // 2. Xác thực mã OTP 6 chữ số qua Email (Hiệu lực 5 phút)
    Route::get('/verify-otp', [OTPController::class, 'showVerifyForm'])->name('otp.form');
    Route::post('/verify-otp', [OTPController::class, 'verifyOtp'])->name('otp.verify');
    Route::post('/resend-otp', [OTPController::class, 'resendOtp'])->name('otp.resend');

    // 3. Quên mật khẩu & Đặt lại mật khẩu bằng mã OTP
    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/reset-password', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset.form');
    Route::post('/reset-password', [ForgotPasswordController::class, 'resetPassword'])->name('password.update');
    Route::post('/reset-password/resend-otp', [ForgotPasswordController::class, 'resendResetOtp'])->name('password.otp.resend');
});


/*
|--------------------------------------------------------------------------
| Nhóm Route Đã Xác Thực OTP + Phân Quyền Hệ Thống
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'permission.scope'])->group(function () {

    // Đăng xuất
    Route::post('/logout', [LoginController::class, 'logout'])
        ->name('logout');

    // Điều hướng Dashboard theo vai trò
    Route::get('/dashboard', function () {
        $roleKeys = session('user_roles', []);

        return match (true) {
            in_array('VT_Admin', $roleKeys, true) =>
            redirect()->route('pages.admin'),

            in_array('VT_GiamDoc', $roleKeys, true) =>
            redirect()->route('pages.giamdoc'),

            in_array('VT_HR', $roleKeys, true) =>
            redirect()->route('pages.hr'),

            in_array('VT_TruongPhong', $roleKeys, true) =>
            redirect()->route('pages.truongphong'),

            in_array('VT_NhanVien', $roleKeys, true) =>
            redirect()->route('pages.nhanvien'),

            default => abort(403, 'Tài khoản chưa được phân công vai trò.')
        };
    })->name('dashboard');

    // 5 Trang chủ theo vai trò
    Route::get('/admin/home', function () {
        $user = Auth::user();
        abort_unless(
            in_array('VT_Admin', session('user_roles', []), true)
                || ($user && method_exists($user, 'hasRole') && $user->hasRole('VT_Admin')),
            403
        );
        $pendingNewCount = HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET)->count();
        $pendingUpdateCount = YeuCauCapNhatNhanVien::where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)->count();
        $recentLogs = NhatKyHeThong::with('taiKhoan.nhanVien')->latest('id')->take(8)->get();

        return view('pages.Index_Admin', compact('pendingNewCount', 'pendingUpdateCount', 'recentLogs'));
    })->name('pages.admin');

    Route::get('/giam-doc/home', function () {
        $user = Auth::user();
        abort_unless(
            in_array('VT_GiamDoc', session('user_roles', []), true)
                || ($user && method_exists($user, 'hasRole') && $user->hasRole('VT_GiamDoc')),
            403
        );
        return view('pages.Index_GiamDoc');
    })->name('pages.giamdoc');

    Route::get('/hr/home', function () {
        $user = Auth::user();
        abort_unless(
            in_array('VT_HR', session('user_roles', []), true)
                || ($user && method_exists($user, 'hasRole') && $user->hasRole('VT_HR')),
            403
        );
        return view('pages.Index_HR');
    })->name('pages.hr');

    Route::get('/truong-phong/home', function () {
        $user = Auth::user();
        abort_unless(
            in_array('VT_TruongPhong', session('user_roles', []), true)
                || ($user && method_exists($user, 'hasRole') && $user->hasRole('VT_TruongPhong')),
            403
        );
        return view('pages.Index_TruongPhong');
    })->name('pages.truongphong');

    Route::get('/nhan-vien/home', function () {
        $user = Auth::user();
        abort_unless(
            in_array('VT_NhanVien', session('user_roles', []), true)
                || ($user && method_exists($user, 'hasRole') && $user->hasRole('VT_NhanVien')),
            403
        );
        return view('pages.Index_NhanVien');
    })->name('pages.nhanvien');

    // Đổi mật khẩu cá nhân (UC-AUTH-03)
    Route::get('/change-password', [PasswordController::class, 'showChangePasswordForm'])->name('password.change.form');
    Route::post('/change-password', [PasswordController::class, 'updatePassword'])->name('password.change.submit');

    // Thông báo cá nhân
    Route::get('/thong-bao', [ThongBaoController::class, 'index'])->name('thong_bao.index');
    Route::post('/thong-bao/{id}/da-doc', [ThongBaoController::class, 'markRead'])->name('thong_bao.mark_read');
    Route::post('/thong-bao/doc-tat-ca', [ThongBaoController::class, 'markAllRead'])->name('thong_bao.mark_all_read');

    // Quản lý phân quyền truy cập (Dành cho Admin - NS_018)
    Route::prefix('admin')
        ->name('admin.')
        ->middleware(['CheckPermission:NS_018', 'CheckScope:NS_018'])
        ->group(function () {
            Route::get('/roles', [RoleController::class, 'index'])
                ->name('roles.index');

            Route::put('/roles/{id}', [RoleController::class, 'update'])
                ->name('roles.update');
        });
});
/*
|--------------------------------------------------------------------------
| Nhóm Route quản lý chấm công
|--------------------------------------------------------------------------
*/
//Máy Chấm Công Độc Lập - KHÔNG Cần Đăng Nhập
Route::get('/cham-cong', [ChamCongController::class, 'index'])->name('chamcong.index');
Route::get('/cham-cong/face-database', [ChamCongController::class, 'getFaceDatabase'])->name('chamcong.face_database');
Route::post('/cham-cong/checkin', [ChamCongController::class, 'storeCheckin'])->name('chamcong.checkin');
Route::post('/cham-cong/verify-admin', [ChamCongController::class, 'verifyAdminByFace'])->name('chamcong.verify_admin');
// Quét mặt kiểm tra có phải Admin, HR để hiện nút mở trang đăng ký FaceID
Route::post('/cham-cong/kiem-tra-admin-faceid', [ChamCongController::class, 'verifyAdminByFace'])
    ->name('chamcong.verify.admin.face');

//Lịch Sử Chấm Công - Đăng Nhập Hệ Thống Mới Xem Được

Route::middleware(['auth'])->group(function () {
    Route::get('/cham-cong/lich-su', [ChamCongController::class, 'lichSuChamCong'])->name('chamcong.lichsu');
});

// Đăng Ký FaceID - Chỉ Admin, HR Mới Được Truy Cập & Lưu

Route::middleware(['auth', EnsureUserIsAdmin::class])->group(function () {
    Route::get('/cham-cong/dang-ky-faceid', [ChamCongController::class, 'showFaceRegister'])->name('chamcong.face.register.form');
    Route::post('/cham-cong/dang-ky-faceid', [ChamCongController::class, 'saveFaceVector'])->name('chamcong.face.register');
    Route::post('/nhan-vien/save-face', [ChamCongController::class, 'saveFaceVector'])->name('nhanvien.save_face');

    Route::get('/lich-su-cham-cong', [ChamCongController::class, 'lichSuChamCong'])->name('chamcong.lich_su');
    Route::get('/lich-su-cham-cong/xuat-excel', [ChamCongController::class, 'xuatExcel'])->name('chamcong.xuat_excel');
    Route::put('/lich-su-cham-cong/{id}', [ChamCongController::class, 'capNhatChamCong'])->name('chamcong.cap_nhat');
});
