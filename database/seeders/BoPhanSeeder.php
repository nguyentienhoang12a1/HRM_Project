<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder khởi tạo danh mục Bộ phận chuyên môn trực thuộc từng Phòng ban.
 */
class BoPhanSeeder extends Seeder
{
    public function run(): void
    {
        $boPhans = [
            // Phòng Tổng hợp
            [
                'ma_bo_phan' => 'BP_NhanSu',
                'ten_bo_phan' => 'Bộ phận Nhân sự (HR)',
                'ma_phong_ban' => 'PB_TongHop',
                'mo_ta' => 'Quản lý hồ sơ nhân sự, tuyển dụng và chế độ chính sách.',
                'trang_thai' => 1,
            ],
            [
                'ma_bo_phan' => 'BP_HanhChinhKeToan',
                'ten_bo_phan' => 'Bộ phận Hành chính - Kế toán',
                'ma_phong_ban' => 'PB_TongHop',
                'mo_ta' => 'Quản lý hành chính văn phòng và tài chính kế toán.',
                'trang_thai' => 1,
            ],
            // Phòng Kinh doanh
            [
                'ma_bo_phan' => 'BP_PhatTrienThiTruong',
                'ten_bo_phan' => 'Bộ phận Phát triển thị trường',
                'ma_phong_ban' => 'PB_KinhDoanh',
                'mo_ta' => 'Tìm kiếm và chăm sóc khách hàng doanh nghiệp.',
                'trang_thai' => 1,
            ],
            [
                'ma_bo_phan' => 'BP_HoTroDuAn',
                'ten_bo_phan' => 'Bộ phận Hỗ trợ dự án',
                'ma_phong_ban' => 'PB_KinhDoanh',
                'mo_ta' => 'Điều phối hồ sơ thầu và triển khai hợp đồng.',
                'trang_thai' => 1,
            ],
            // Phòng Giải pháp 1
            [
                'ma_bo_phan' => 'BP_PhatTrienPhanMem',
                'ten_bo_phan' => 'Bộ phận Phát triển phần mềm',
                'ma_phong_ban' => 'PB_GiaiPhap1',
                'mo_ta' => 'Thiết kế và lập trình các hệ thống ứng dụng.',
                'trang_thai' => 1,
            ],
            [
                'ma_bo_phan' => 'BP_KiemThuChatLuong',
                'ten_bo_phan' => 'Bộ phận Kiểm thử (QA/QC)',
                'ma_phong_ban' => 'PB_GiaiPhap1',
                'mo_ta' => 'Kiểm thử chất lượng phần mềm trước khi bàn giao.',
                'trang_thai' => 1,
            ],
            // Phòng Giải pháp 2
            [
                'ma_bo_phan' => 'BP_HaTangHeThong',
                'ten_bo_phan' => 'Bộ phận Hạ tầng & CSDL',
                'ma_phong_ban' => 'PB_GiaiPhap2',
                'mo_ta' => 'Vận hành hệ thống máy chủ và cơ sở dữ liệu.',
                'trang_thai' => 1,
            ],
            [
                'ma_bo_phan' => 'BP_AnToanThongTin',
                'ten_bo_phan' => 'Bộ phận An toàn thông tin',
                'ma_phong_ban' => 'PB_GiaiPhap2',
                'mo_ta' => 'Giám sát bảo mật và tích hợp giải pháp.',
                'trang_thai' => 1,
            ],
        ];

        foreach ($boPhans as $bp) {
            DB::table('BoPhan')->updateOrInsert(
                ['ma_bo_phan' => $bp['ma_bo_phan']],
                $bp
            );
        }
    }
}
