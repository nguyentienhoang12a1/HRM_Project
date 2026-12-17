<?php

namespace App\Services;

/**
 * Dịch vụ cung cấp danh mục dữ liệu chuẩn (Master Data Catalogs) cho toàn hệ thống HRM.
 *
 * Tập trung hóa các tùy chọn cố định của hồ sơ nhân sự (giới tính, trạng thái làm việc,
 * dân tộc, tôn giáo, trình độ văn hóa, ngân hàng, địa giới hành chính...) nhằm đảm bảo
 * tính nhất quán giữa giao diện nhập liệu và bộ quy tắc kiểm tra dữ liệu (Validation).
 */
class CatalogService
{
    /** @return array<int, string> Danh mục giới tính */
    public static function gioiTinhOptions(): array
    {
        return ['Nam', 'Nữ', 'Khác'];
    }

    /** @return array<int, string> Danh mục trạng thái làm việc của nhân sự */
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

    /** @return array<int, string> Danh mục tình trạng hôn nhân */
    public static function tinhTrangHonNhanOptions(): array
    {
        return [
            'Độc thân',
            'Đã kết hôn',
            'Ly hôn',
            'Góa',
        ];
    }

    /** @return array<int, string> Danh mục dân tộc phổ biến */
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

    /** @return array<int, string> Danh mục tôn giáo */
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

    /** @return array<int, string> Danh mục địa điểm làm việc thuộc doanh nghiệp */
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

    /** @return array<string, string> Danh mục phân loại hợp đồng / loại hình lao động */
    public static function loaiLaoDongOptions(): array
    {
        return [
            'ChinhThuc' => 'Lao động chính thức',
            'ThuViec' => 'Lao động thử việc',
            'HopDongThoiVu' => 'Hợp đồng thời vụ',
            'CongTacVien' => 'Cộng tác viên',
        ];
    }

    /** @return array<string, string> Danh mục trình độ văn hóa / học vấn */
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

    /** @return array<int, string> Danh mục hình thức đào tạo chuyên môn */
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

    /** @return array<string, string> Danh mục ngân hàng thanh toán lương */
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

    /** @return array<string, array<int, string>> Danh mục Tỉnh/Thành phố và Phường/Xã trực thuộc */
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

    /** @return array<int, string> Danh mục mối quan hệ liên hệ khẩn cấp */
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
