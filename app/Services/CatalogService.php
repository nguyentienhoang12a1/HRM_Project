<?php

namespace App\Services;

class CatalogService
{
    public static function gioiTinhOptions(): array
    {
        return ['Nam', 'Nữ', 'Khác'];
    }

    public static function trangThaiNhanVienOptions(): array
    {
        return [
            'Đang làm việc',
            'Thử việc',
            'Nghỉ phép',
            'Tạm nghỉ',
            'Ngừng hoạt động',
        ];
    }

    public static function tinhTrangHonNhanOptions(): array
    {
        return [
            'Độc thân',
            'Đã kết hôn',
            'Ly hôn',
            'Góa',
        ];
    }

    public static function danTocOptions(): array
    {
        return [
            'Kinh',
            'Tày',
            'Thái',
            'Hoa',
            'Khơ-me',
            'Mường',
            'Nùng',
            'HMông',
            'Dao',
            'Khác',
        ];
    }

    public static function tonGiaoOptions(): array
    {
        return [
            'Không',
            'Phật giáo',
            'Công giáo',
            'Tin Lành',
            'Cao Đài',
            'Hòa Hảo',
            'Khác',
        ];
    }

    public static function noiLamViecOptions(): array
    {
        return [
            'Trụ sở chính VNPT Hà Nội',
            'Chi nhánh TP. Hồ Chí Minh',
            'Chi nhánh Đà Nẵng',
            'Trung tâm Điều hành Miền Bắc',
            'Trung tâm Giải pháp Phần mềm',
        ];
    }

    public static function loaiLaoDongOptions(): array
    {
        return [
            'ChinhThuc' => 'Lao động chính thức',
            'ThuViec' => 'Lao động thử việc',
            'HopDongThoiVu' => 'Hợp đồng thời vụ',
            'CongTacVien' => 'Cộng tác viên',
        ];
    }

    public static function trinhDoVanHoaOptions(): array
    {
        return [
            '12/12' => '12/12 (THPT)',
            'TrungCap' => 'Trung cấp',
            'CaoDang' => 'Cao đẳng',
            'DaiHoc' => 'Đại học',
            'ThacSi' => 'Thạc sĩ',
            'TienSi' => 'Tiến sĩ',
        ];
    }

    public static function hinhThucDaoTaoOptions(): array
    {
        return [
            'Chính quy',
            'Liên thông',
            'Tại chức',
            'Từ xa',
            'Vừa làm vừa học',
        ];
    }

    public static function nganHangOptions(): array
    {
        return [
            'VCB' => 'Vietcombank (VCB)',
            'BIDV' => 'BIDV',
            'CTG' => 'VietinBank (CTG)',
            'TCB' => 'Techcombank (TCB)',
            'MB' => 'MB Bank',
            'ACB' => 'ACB',
            'VIB' => 'VIB',
            'VPB' => 'VPBank',
            'AGR' => 'Agribank',
        ];
    }

    public static function diaGioiHanhChinh(): array
    {
        return [
            'Hà Nội' => [
                'Phường Cầu Giấy',
                'Phường Dịch Vọng',
                'Phường Láng Hạ',
                'Phường Tràng Tiền',
                'Phường Bách Khoa',
                'Phường Mỹ Đình 1',
                'Xã Đông Anh',
            ],
            'TP. Hồ Chí Minh' => [
                'Phường Bến Nghé',
                'Phường Bến Thành',
                'Phường Đa Kao',
                'Phường Võ Thị Sáu',
                'Phường Thảo Điền',
                'Phường Tân Phú',
            ],
            'Đà Nẵng' => [
                'Phường Hải Châu 1',
                'Phường Thạch Thang',
                'Phường An Hải Bắc',
                'Phường Khuê Trung',
            ],
            'Hải Phòng' => [
                'Phường Minh Khai',
                'Phường Hoàng Văn Thụ',
                'Phường Đằng Giang',
            ],
            'Cần Thơ' => [
                'Phường Tân An',
                'Phường An Hòa',
                'Phường Xuân Khánh',
            ],
        ];
    }

    public static function quanHeKhanCapOptions(): array
    {
        return [
            'Bố/Mẹ',
            'Vợ/Chồng',
            'Anh/Chị/Em',
            'Con',
            'Người thân khác',
        ];
    }
}
