<?php

namespace App\Services;

use App\Models\NhatKyHeThong;
use Illuminate\Support\Facades\Auth;

/**
 * Dịch vụ ghi nhận nhật ký kiểm toán hệ thống (Audit Trail).
 *
 * Lưu vết mọi thao tác quan trọng (đăng nhập, tạo hồ sơ, phê duyệt, từ chối, phân quyền...)
 * kèm theo tài khoản thực hiện và địa chỉ IP máy trạm.
 */
class AuditService
{
    /**
     * Ghi một bản ghi nhật ký thao tác mới vào bảng `NhatKyHeThong`.
     *
     * @param  string       $hanhDong          Mã định danh hành động (ví dụ: PHE_DUYET_HO_SO_MOI)
     * @param  string       $chiTiet           Mô tả chi tiết nội dung nghiệp vụ đã thực hiện
     * @param  int|null     $nguoiThucHienId   ID tài khoản thực hiện (mặc định lấy Auth::id())
     * @param  string|null  $ipAddress         Địa chỉ IP của client (mặc định lấy từ Request hiện tại)
     * @return NhatKyHeThong
     */
    public function log(
        string $hanhDong,
        string $chiTiet,
        ?int $nguoiThucHienId = null,
        ?string $ipAddress = null
    ): NhatKyHeThong {
        return NhatKyHeThong::create([
            'nguoi_thuc_hien_id' => $nguoiThucHienId ?? Auth::id(),
            'hanh_dong' => $hanhDong,
            'chi_tiet' => $chiTiet,
            'ip_address' => $ipAddress ?? request()?->ip(),
        ]);
    }
}
