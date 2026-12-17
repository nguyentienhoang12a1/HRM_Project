<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder thiết lập ma trận phân quyền RBAC giữa Vai trò, Chức năng và Phạm vi dữ liệu.
 */
class VaiTroChucNangSeeder extends Seeder
{
    public function run(): void
    {
        $vaiTros = DB::table('VaiTro')->pluck('ma_vai_tro');
        $chucNangs = DB::table('ChucNang')->pluck('ma_chuc_nang');
        $phamVis = DB::table('PhamViQuyen')->pluck('ma_pham_vi');

        /**
         * Ma trận phân quyền chuẩn theo Mục II tài liệu Google Docs:
         * - Admin: Chỉ có quyền duyệt (NS_018), không có quyền xem/sửa hồ sơ hay phòng ban.
         * - HR: Thực hiện đầy đủ (X -> PV_CongTy) toàn bộ nghiệp vụ nhân sự & phòng ban.
         * - Giám đốc: Xem & tra cứu toàn công ty (PV_CongTy), cập nhật thông tin cá nhân (NS_014 -> PV_CaNhan).
         * - Trưởng phòng: Quản lý trong phạm vi phòng ban (PV_PhongBan), xem danh sách phòng ban & cơ cấu tổ chức (PV_CongTy), cập nhật cá nhân (PV_CaNhan).
         * - Nhân viên: Xem chi tiết & gửi yêu cầu cập nhật hồ sơ cá nhân (PV_CaNhan).
         */
        $quyenDuocThucHien = [
            'VT_Admin' => [
                'NS_018' => 'PV_HeThong',
            ],

            'VT_HR' => [
                'NS_011' => 'PV_CongTy',
                'NS_012' => 'PV_CongTy',
                'NS_013' => 'PV_CongTy',
                'NS_014' => 'PV_CongTy',
                'NS_015' => 'PV_CongTy',
                'NS_016' => 'PV_CongTy',
                'NS_017' => 'PV_CongTy',
                'NS_019' => 'PV_CongTy',
                'NS_021' => 'PV_CongTy',
                'NS_022' => 'PV_CongTy',
                'NS_023' => 'PV_CongTy',
                'NS_024' => 'PV_CongTy',
                'NS_025' => 'PV_CongTy',
            ],

            'VT_GiamDoc' => [
                'NS_012' => 'PV_CongTy',
                'NS_013' => 'PV_CongTy',
                'NS_014' => 'PV_CaNhan',
                'NS_016' => 'PV_CongTy',
                'NS_017' => 'PV_CongTy',
                'NS_019' => 'PV_CongTy',
                'NS_021' => 'PV_CongTy',
                'NS_022' => 'PV_CongTy',
                'NS_023' => 'PV_CongTy',
                'NS_025' => 'PV_CongTy',
            ],

            'VT_TruongPhong' => [
                'NS_012' => 'PV_PhongBan',
                'NS_013' => 'PV_PhongBan',
                'NS_014' => 'PV_CaNhan',
                'NS_016' => 'PV_PhongBan',
                'NS_017' => 'PV_PhongBan',
                'NS_021' => 'PV_CongTy',
                'NS_022' => 'PV_PhongBan',
                'NS_023' => 'PV_PhongBan',
                'NS_025' => 'PV_CongTy',
            ],

            'VT_NhanVien' => [
                'NS_013' => 'PV_CaNhan',
                'NS_014' => 'PV_CaNhan',
            ],
        ];

        foreach ($vaiTros as $vaiTro) {
            foreach ($chucNangs as $chucNang) {
                foreach ($phamVis as $phamVi) {
                    $duocThucHien = isset($quyenDuocThucHien[$vaiTro][$chucNang])
                        && $quyenDuocThucHien[$vaiTro][$chucNang] === $phamVi;

                    DB::table('VaiTroChucNang')->updateOrInsert(
                        [
                            'ma_vai_tro' => $vaiTro,
                            'ma_chuc_nang' => $chucNang,
                            'ma_pham_vi' => $phamVi,
                        ],
                        [
                            'duoc_thuc_hien' => $duocThucHien,
                        ]
                    );
                }
            }
        }
    }
}
