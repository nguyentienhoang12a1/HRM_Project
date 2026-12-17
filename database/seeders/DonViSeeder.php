<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Seeder khởi tạo danh mục Đơn vị thành viên trực thuộc doanh nghiệp.
 */
class DonViSeeder extends Seeder
{
    public function run(): void
    {
        $donVis = [
            [
                'ma_don_vi' => 'DV_VNPT_IT',
                'ten_don_vi' => 'Trung tâm Công nghệ Thông tin VNPT',
                'mo_ta' => 'Khối phát triển phần mềm, giải pháp CNTT và quản trị hạ tầng.',
                'trang_thai' => 1,
            ],
            [
                'ma_don_vi' => 'DV_VNPT_VH',
                'ten_don_vi' => 'Khối Vận hành & Kinh doanh VNPT',
                'mo_ta' => 'Khối tổng hợp nhân sự, hành chính, tài chính và kinh doanh.',
                'trang_thai' => 1,
            ],
        ];

        foreach ($donVis as $dv) {
            DB::table('DonVi')->updateOrInsert(
                ['ma_don_vi' => $dv['ma_don_vi']],
                $dv
            );
        }
    }
}
