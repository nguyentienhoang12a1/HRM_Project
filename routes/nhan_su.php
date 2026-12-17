<?php

/**
 * Định tuyến phân hệ Quản lý Hồ sơ Nhân sự, Phê duyệt Hồ sơ & Số hóa Tài liệu.
 *
 * Mọi tuyến đường đều được bảo vệ bởi chuỗi middleware xác thực phiên (`auth`),
 * kiểm tra trạng thái tài khoản / phạm vi (`permission.scope`), quyền chức năng (`CheckPermission`)
 * và phạm vi dữ liệu (`CheckScope`) theo đúng ma trận phân quyền RBAC.
 */

use App\Http\Controllers\NhanSuController;
use App\Http\Controllers\PheDuyetController;
use App\Http\Controllers\SoHoaTaiLieuController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'permission.scope'])->group(function () {
    // NS-012 (+ NS-016 tìm kiếm, NS-017 lọc): Danh sách nhân viên
    Route::get('/nhan-su', [NhanSuController::class, 'index'])
        ->middleware(['CheckPermission:NS_012', 'CheckScope:NS_012'])
        ->name('nhan_su.index');

    // NS-011: Thêm hồ sơ nhân viên mới (Form -> Review -> Submit chờ duyệt)
    Route::get('/nhan-su/them-moi', [NhanSuController::class, 'create'])
        ->middleware(['CheckPermission:NS_011', 'CheckScope:NS_011'])
        ->name('nhan_su.create');

    Route::post('/nhan-su/xem-lai', [NhanSuController::class, 'reviewCreate'])
        ->middleware(['CheckPermission:NS_011', 'CheckScope:NS_011'])
        ->name('nhan_su.review_create');

    Route::post('/nhan-su', [NhanSuController::class, 'store'])
        ->middleware(['CheckPermission:NS_011', 'CheckScope:NS_011'])
        ->name('nhan_su.store');

    Route::get('/nhan-su/cho-phe-duyet', [NhanSuController::class, 'pendingList'])
        ->middleware(['CheckPermission:NS_011', 'CheckScope:NS_011'])
        ->name('nhan_su.pending');

    // NS-013: Xem chi tiết hồ sơ nhân viên
    Route::get('/nhan-su-index-show/{ma_nhan_vien?}', [NhanSuController::class, 'show'])
        ->middleware(['CheckPermission:NS_013', 'CheckScope:NS_013'])
        ->name('nhan_su.index_show');

    Route::get('/nhan-su/{ma_nhan_vien}/chi-tiet', [NhanSuController::class, 'show'])
        ->middleware(['CheckPermission:NS_013', 'CheckScope:NS_013'])
        ->name('nhan_su.show');

    // NS-014: Cập nhật thông tin nhân viên (Form -> Đối chiếu trước/sau -> Gửi Admin duyệt)
    Route::get('/nhan-su/{ma_nhan_vien}/cap-nhat', [NhanSuController::class, 'edit'])
        ->middleware(['CheckPermission:NS_014', 'CheckScope:NS_014'])
        ->name('nhan_su.edit');

    Route::post('/nhan-su/{ma_nhan_vien}/doi-chieu', [NhanSuController::class, 'reviewUpdate'])
        ->middleware(['CheckPermission:NS_014', 'CheckScope:NS_014'])
        ->name('nhan_su.review_update');

    Route::put('/nhan-su/{ma_nhan_vien}', [NhanSuController::class, 'update'])
        ->middleware(['CheckPermission:NS_014', 'CheckScope:NS_014'])
        ->name('nhan_su.update');

    // NS-015: Xóa hoặc chuyển hồ sơ sang trạng thái ngừng hoạt động (HR)
    Route::post('/nhan-su/{ma_nhan_vien}/ngung-hoat-dong', [NhanSuController::class, 'deactivate'])
        ->middleware(['CheckPermission:NS_015', 'CheckScope:NS_015'])
        ->name('nhan_su.deactivate');

    Route::delete('/nhan-su/{ma_nhan_vien}', [NhanSuController::class, 'destroy'])
        ->middleware(['CheckPermission:NS_015', 'CheckScope:NS_015'])
        ->name('nhan_su.destroy');

    // NS-019: Lịch sử công tác & thay đổi hồ sơ (HR, Giám đốc)
    Route::get('/nhan-su/{ma_nhan_vien}/lich-su-cong-tac', [NhanSuController::class, 'history'])
        ->middleware(['CheckPermission:NS_019', 'CheckScope:NS_019'])
        ->name('nhan_su.history');

    // Alias giữ tương thích tên route nhan_su.so-hoa nếu view/code đang gọi
    Route::get('/nhan-su/so-hoa', [SoHoaTaiLieuController::class, 'index'])
        ->name('nhan_su.so-hoa');

    // NS-018: Duyệt hồ sơ nhân viên mới & yêu cầu cập nhật (Chỉ Admin)
    Route::prefix('phe-duyet')
        ->name('phe_duyet.')
        ->middleware(['CheckPermission:NS_018', 'CheckScope:NS_018'])
        ->group(function () {
            Route::get('/', [PheDuyetController::class, 'index'])->name('index');
            Route::get('/ho-so-moi/{id}', [PheDuyetController::class, 'showNewEmployee'])->name('ho_so.show');
            Route::post('/ho-so-moi/{id}/duyet', [PheDuyetController::class, 'approveNewEmployee'])->name('ho_so.approve');
            Route::post('/ho-so-moi/{id}/tu-choi', [PheDuyetController::class, 'rejectNewEmployee'])->name('ho_so.reject');

            Route::get('/cap-nhat/{id}', [PheDuyetController::class, 'showUpdateRequest'])->name('cap_nhat.show');
            Route::post('/cap-nhat/{id}/duyet', [PheDuyetController::class, 'approveUpdateRequest'])->name('cap_nhat.approve');
            Route::post('/cap-nhat/{id}/tu-choi', [PheDuyetController::class, 'rejectUpdateRequest'])->name('cap_nhat.reject');
        });

    // Số hóa tài liệu hồ sơ nhân sự
    Route::prefix('so-hoa-tai-lieu')
        ->name('so_hoa.')
        ->group(function () {
            Route::get('/', [SoHoaTaiLieuController::class, 'index'])->name('index');
            Route::post('/trich-xuat', [SoHoaTaiLieuController::class, 'extract'])->name('extract');
            Route::post('/luu-ho-so', [SoHoaTaiLieuController::class, 'apply'])->name('apply');
        });
});
