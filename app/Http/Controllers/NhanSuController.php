<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\NhanVien;

class NhanSuController extends Controller
{
    public function index(Request $request)
    {
        // BƯỚC 1: LẤY PHẠM VI THỰC THI
        // Phải thực hiện đầu tiên trước khi xử lý nghiệp vụ
        $phamViThucThi = $request->attributes->get('user_scopes', []);

        // BƯỚC 2: KIỂM TRA PHẠM VI
        if (empty($phamViThucThi)) {
            abort(403, 'Không có phạm vi thực thi!');
        }

        // BƯỚC 3: KHỞI TẠO TRUY VẤN
        $query = NhanVien::query();

        // BƯỚC 4: XỬ LÝ THEO PHẠM VI

        // Toàn hệ thống
        if (in_array('PV_HeThong', $phamViThucThi, true)) {

            // Xem toàn bộ nhân viên

        }

        // Toàn công ty
        elseif (in_array('PV_CongTy', $phamViThucThi, true)) {

            // Xem toàn bộ nhân viên trong công ty

        }

        // Phòng ban
        elseif (in_array('PV_PhongBan', $phamViThucThi, true)) {

            // Lấy mã nhân viên từ Session
            $maNhanVien = session('ma_nhan_vien');

            // Lấy mã phòng ban của nhân viên đang đăng nhập
            $maPhongBan = NhanVien::where(
                'ma_nhan_vien',
                $maNhanVien
            )->value('ma_phong_ban');

            if (!$maPhongBan) {
                abort(403, 'Không xác định được phòng ban!');
            }

            $query->where('ma_phong_ban', $maPhongBan);
        }

        // Cá nhân
        elseif (in_array('PV_CaNhan', $phamViThucThi, true)) {

            $maNhanVien = session('ma_nhan_vien');

            if (!$maNhanVien) {
                abort(403, 'Không xác định được nhân viên!');
            }

            $query->where('ma_nhan_vien', $maNhanVien);
        }

        else {
            abort(403, 'Phạm vi thực thi không hợp lệ!');
        }

        // BƯỚC 5: PHÂN TRANG
        $nhanViens = $query->paginate(15);

        // BƯỚC 6: TRẢ VỀ VIEW
        return view('nhanvien.index', compact('nhanViens'));
    }
}
