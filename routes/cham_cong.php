<?php

use App\Http\Controllers\ChamCongController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Nhóm Route Quản Lý Chấm Công & FaceID Kiosk
|--------------------------------------------------------------------------
*/

// 1. Máy Chấm Công Độc Lập - KHÔNG Cần Đăng Nhập
Route::get('/cham-cong', [ChamCongController::class, 'index'])->name('chamcong.index');
Route::get('/cham-cong/face-database', [ChamCongController::class, 'getFaceDatabase'])->name('chamcong.face_database');
Route::post('/cham-cong/checkin', [ChamCongController::class, 'storeCheckin'])->name('chamcong.checkin');

// Xác thực khuôn mặt Admin/HR (Cấp phiên truy cập tạm thời 5 giây trên Kiosk)
Route::post('/cham-cong/verify-admin', [ChamCongController::class, 'verifyAdminByFace'])->name('chamcong.verify_admin');
Route::post('/cham-cong/kiem-tra-admin-faceid', [ChamCongController::class, 'verifyAdminByFace'])
    ->name('chamcong.verify.admin.face');

// 2. Lịch Sử Chấm Công & Đăng Ký FaceID
// Kiểm soát quyền bằng ChamCongController::getAuthenticatedAdminAccount()
// (Hỗ trợ cả đăng nhập tài khoản trên PC lẫn phiên quét mặt 5 giây trên Kiosk Mobile)
Route::get('/cham-cong/lich-su', [ChamCongController::class, 'lichSuChamCong'])->name('chamcong.lichsu');
Route::get('/lich-su-cham-cong', [ChamCongController::class, 'lichSuChamCong'])->name('chamcong.lich_su');
Route::get('/lich-su-cham-cong/xuat-excel', [ChamCongController::class, 'xuatExcel'])->name('chamcong.xuat_excel');
Route::put('/lich-su-cham-cong/{id}', [ChamCongController::class, 'capNhatChamCong'])->name('chamcong.cap_nhat');

// Đăng Ký FaceID
Route::get('/cham-cong/dang-ky-faceid', [ChamCongController::class, 'showFaceRegister'])->name('chamcong.face.register.form');
Route::post('/cham-cong/dang-ky-faceid', [ChamCongController::class, 'saveFaceVector'])->name('chamcong.face.register');
Route::post('/nhan-vien/save-face', [ChamCongController::class, 'saveFaceVector'])->name('nhanvien.save_face');
