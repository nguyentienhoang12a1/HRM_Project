<?php

namespace Database\Seeders;

use App\Models\PhongBan;
use Illuminate\Database\Seeder;

class PhongBanSeeder extends Seeder
{
    public function run(): void
    {
        $phongBans = [
            [
                'ma_phong_ban' => 'PB_TongHop',
                'ten_phong_ban' => 'Phòng Tổng hợp',
                'ma_don_vi' => 'DV_VNPT_VH',
                'ma_truong_phong' => null,
                'mo_ta' => 'Phụ trách công tác nhân sự, kế toán và hành chính tổng hợp.',
                'ngay_thanh_lap' => '2020-01-15',
                'trang_thai' => 1,
            ],
            [
                'ma_phong_ban' => 'PB_KinhDoanh',
                'ten_phong_ban' => 'Phòng Kinh doanh',
                'ma_don_vi' => 'DV_VNPT_VH',
                'ma_truong_phong' => null,
                'mo_ta' => 'Phụ trách hoạt động kinh doanh và hỗ trợ dự án.',
                'ngay_thanh_lap' => '2020-03-01',
                'trang_thai' => 1,
            ],
            [
                'ma_phong_ban' => 'PB_GiaiPhap1',
                'ten_phong_ban' => 'Phòng Giải pháp 1',
                'ma_don_vi' => 'DV_VNPT_IT',
                'ma_truong_phong' => null,
                'mo_ta' => 'Phụ trách phát triển các giải pháp phần mềm.',
                'ngay_thanh_lap' => '2021-05-10',
                'trang_thai' => 1,
            ],
            [
                'ma_phong_ban' => 'PB_GiaiPhap2',
                'ten_phong_ban' => 'Phòng Giải pháp 2',
                'ma_don_vi' => 'DV_VNPT_IT',
                'ma_truong_phong' => null,
                'mo_ta' => 'Phụ trách quản trị hệ thống, cơ sở dữ liệu, an toàn thông tin và tích hợp giải pháp.',
                'ngay_thanh_lap' => '2021-08-20',
                'trang_thai' => 1,
            ],
        ];

        foreach ($phongBans as $phongBan) {
            PhongBan::updateOrCreate(
                ['ma_phong_ban' => $phongBan['ma_phong_ban']],
                $phongBan
            );
        }
    }
}
