<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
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
        // Lấy phạm vi
        $phamViThucThi = $request->attributes->get('user_scopes', []);

        if (empty($phamViThucThi)) {
            abort(403, 'Không có phạm vi thực thi!');
        }

        $query = NhanVien::query();

        if (in_array('PV_HeThong', $phamViThucThi, true)) {

        } elseif (in_array('PV_CongTy', $phamViThucThi, true)) {

            // Điều kiện công ty

        } elseif (in_array('PV_PhongBan', $phamViThucThi, true)) {

            $maNhanVien = session('ma_nhan_vien');

            $maPhongBan = NhanVien::where(
                'ma_nhan_vien', $maNhanVien
            )->value('ma_phong_ban');

            if (!$maPhongBan) {
                abort(403);
            }

            $query->where('ma_phong_ban', $maPhongBan);

        } elseif (in_array('PV_CaNhan', $phamViThucThi, true)) {

            $maNhanVien = session('ma_nhan_vien');

            if (!$maNhanVien) {
                abort(403);
            }

            $query->where('ma_nhan_vien', $maNhanVien);

        } else {
            abort(403);
        }

        return $query;
    }
}
