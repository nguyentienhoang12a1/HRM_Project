<?php

/**
 * Định tuyến phân hệ Quản lý Phòng ban & Sơ đồ Cơ cấu Tổ chức.
 *
 * Kiểm soát chặt chẽ quyền truy cập theo vai trò và phạm vi dữ liệu
 * (Toàn công ty đối với HR/Giám đốc, theo Phòng ban trực thuộc đối với Trưởng phòng).
 */

use App\Http\Controllers\PhongBanController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission.scope'])->group(function () {
    // NS-021: Danh sách phòng ban
    Route::get('/phong-ban', [PhongBanController::class, 'index'])
        ->middleware(['CheckPermission:NS_021', 'CheckScope:NS_021'])
        ->name('phong_ban.index');

    // NS-025: Cơ cấu tổ chức của công ty
    Route::get('/co-cau-to-chuc', [PhongBanController::class, 'orgChart'])
        ->middleware(['CheckPermission:NS_025', 'CheckScope:NS_025'])
        ->name('phong_ban.org_chart');

    // NS-022: Chi tiết từng phòng ban
    Route::get('/phong-ban-index-show/{ma_phong_ban?}', [PhongBanController::class, 'show'])
        ->middleware(['CheckPermission:NS_022', 'CheckScope:NS_022'])
        ->name('phong_ban.index_show');

    // NS-023: Danh sách nhân viên từng phòng ban
    Route::get('/phong-ban-nhan-vien/{ma_phong_ban?}', [PhongBanController::class, 'nhanVien'])
        ->middleware(['CheckPermission:NS_023', 'CheckScope:NS_023'])
        ->name('phong_ban.nhan_vien');

    // NS-024: Gán trưởng phòng & quản trị phòng ban (Chỉ HR)
    Route::post('/phong-ban/{ma_phong_ban}/bo-nhiem-truong-phong', [PhongBanController::class, 'boNhiemTruongPhong'])
        ->middleware(['CheckPermission:NS_024', 'CheckScope:NS_024'])
        ->name('phong_ban.bo_nhiem_truong_phong');

    Route::post('/phong-ban/{ma_phong_ban}/them-nhan-vien', [PhongBanController::class, 'themNhanVien'])
        ->middleware(['CheckPermission:NS_024', 'CheckScope:NS_024'])
        ->name('phong_ban.them_nhan_vien');

    Route::delete('/phong-ban/{ma_phong_ban}/xoa-nhan-vien/{ma_nhan_vien}', [PhongBanController::class, 'xoaNhanVien'])
        ->middleware(['CheckPermission:NS_024', 'CheckScope:NS_024'])
        ->name('phong_ban.xoa_nhan_vien');

    Route::post('/phong-ban', [PhongBanController::class, 'store'])
        ->middleware(['CheckPermission:NS_024', 'CheckScope:NS_024'])
        ->name('phong_ban.store');

    Route::put('/phong-ban/{ma_phong_ban}', [PhongBanController::class, 'update'])
        ->middleware(['CheckPermission:NS_024', 'CheckScope:NS_024'])
        ->name('phong_ban.update');

    Route::delete('/phong-ban/{ma_phong_ban}', [PhongBanController::class, 'destroy'])
        ->middleware(['CheckPermission:NS_024', 'CheckScope:NS_024'])
        ->name('phong_ban.destroy');
});
