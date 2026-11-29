<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Models\PhongBanChucVu;
use App\Models\ChucVu;
use App\Models\ViTriCongViec;

class PhongBanController extends Controller
{
    public function index(Request $request)
    {
        $nhanViens = $this->queryNhanVienTheoPhamVi($request)
            ->paginate(15);

        return view('phongban.index', compact('nhanViens'));
    }

    public function show()
    {
        return view('phongban.index_show');
    }

    private function queryNhanVienTheoPhamVi(Request $request)
    {
        $phamViThucThi = $request->attributes->get('user_scopes', []);

        if (empty($phamViThucThi)) {
            abort(403, 'Không có phạm vi thực thi!');
        }

        $query = NhanVien::query();

        // Lấy mã nhân viên từ session hoặc fallback từ tài khoản đang đăng nhập
        $maNhanVien = session('ma_nhan_vien') ?? optional(Auth::user())->ma_nhan_vien;

        if (in_array('PV_HeThong', $phamViThucThi, true) || in_array('TOAN_BO', $phamViThucThi, true)) {
            // Toàn hệ thống: không giới hạn điều kiện
        } elseif (in_array('PV_CongTy', $phamViThucThi, true)) {
            // Điều kiện công ty
        } elseif (in_array('PV_PhongBan', $phamViThucThi, true)) {
            if (!$maNhanVien) {
                abort(403, 'Không xác định được mã nhân viên.');
            }

            $maPhongBan = NhanVien::where('ma_nhan_vien', $maNhanVien)->value('ma_phong_ban');

            if (!$maPhongBan) {
                abort(403, 'Nhân viên chưa thuộc phòng ban nào.');
            }

            $query->where('ma_phong_ban', $maPhongBan);
        } elseif (in_array('PV_CaNhan', $phamViThucThi, true)) {
            if (!$maNhanVien) {
                abort(403, 'Không xác định được mã nhân viên.');
            }

            $query->where('ma_nhan_vien', $maNhanVien);
        } else {
            abort(403, 'Phạm vi thực thi không hợp lệ.');
        }

        return $query;
    }
}
