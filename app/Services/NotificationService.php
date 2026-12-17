<?php

namespace App\Services;

use App\Models\NguoiNhanThongBao;
use App\Models\TaiKhoan;
use App\Models\ThongBao;
use Illuminate\Support\Collection;

/**
 * Dịch vụ quản lý và phân phối thông báo nội bộ theo thời gian thực.
 *
 * Hỗ trợ gửi thông báo theo nhóm vai trò (ví dụ: gửi tới tất cả Admin khi có hồ sơ chờ duyệt)
 * hoặc gửi đích danh tới từng nhân sự cụ thể.
 */
class NotificationService
{
    /**
     * Gửi thông báo tới toàn bộ tài khoản đang hoạt động thuộc một vai trò chỉ định.
     *
     * @param  string       $maVaiTro      Mã vai trò nhận thông báo (ví dụ: VT_Admin, VT_HR)
     * @param  string       $loaiThongBao  Phân loại thông báo nghiệp vụ
     * @param  string       $tenThongBao   Tiêu đề thông báo
     * @param  string       $noiDung       Nội dung chi tiết thông báo
     * @param  string|null  $lienKet       Đường dẫn điều hướng nhanh khi mở thông báo
     * @return ThongBao
     */
    public function notifyRole(
        string $maVaiTro,
        string $loaiThongBao,
        string $tenThongBao,
        string $noiDung,
        ?string $lienKet = null
    ): ThongBao {
        $maNhanViens = TaiKhoan::whereHas('vaiTros', function ($q) use ($maVaiTro) {
            $q->where('VaiTro.ma_vai_tro', $maVaiTro);
        })
            ->where('trang_thai', true)
            ->whereNotNull('ma_nhan_vien')
            ->pluck('ma_nhan_vien')
            ->unique()
            ->values()
            ->all();

        return $this->notifyEmployees($maNhanViens, $loaiThongBao, $tenThongBao, $noiDung, $lienKet);
    }

    /**
     * Gửi thông báo tới một nhân viên cụ thể theo mã nhân viên.
     *
     * @param  string|null  $maNhanVien
     * @param  string       $loaiThongBao
     * @param  string       $tenThongBao
     * @param  string       $noiDung
     * @param  string|null  $lienKet
     * @return ThongBao|null
     */
    public function notifyEmployee(
        ?string $maNhanVien,
        string $loaiThongBao,
        string $tenThongBao,
        string $noiDung,
        ?string $lienKet = null
    ): ?ThongBao {
        if (!$maNhanVien) {
            return null;
        }

        return $this->notifyEmployees([$maNhanVien], $loaiThongBao, $tenThongBao, $noiDung, $lienKet);
    }

    /**
     * Khởi tạo bản ghi thông báo gốc và phân phối tới danh sách mã nhân viên người nhận.
     *
     * @param  array<int, string|null>  $maNhanViens
     * @param  string                   $loaiThongBao
     * @param  string                   $tenThongBao
     * @param  string                   $noiDung
     * @param  string|null              $lienKet
     * @return ThongBao
     */
    public function notifyEmployees(
        array $maNhanViens,
        string $loaiThongBao,
        string $tenThongBao,
        string $noiDung,
        ?string $lienKet = null
    ): ThongBao {
        $thongBao = ThongBao::create([
            'loai_thong_bao' => $loaiThongBao,
            'ten_thong_bao' => $tenThongBao,
            'noi_dung' => $noiDung,
            'lien_ket' => $lienKet,
            'ngay_tao' => now(),
        ]);

        foreach (array_unique(array_filter($maNhanViens)) as $maNV) {
            NguoiNhanThongBao::updateOrCreate(
                [
                    'id_thong_bao' => $thongBao->id,
                    'ma_nhan_vien' => $maNV,
                ],
                [
                    'da_doc' => false,
                    'ngay_doc' => null,
                ]
            );
        }

        return $thongBao;
    }

    /**
     * Truy vấn danh sách thông báo gần nhất của một nhân viên để hiển thị trên Header / Hộp thư.
     *
     * @param  string|null  $maNhanVien
     * @param  int          $limit
     * @return Collection<int, NguoiNhanThongBao>
     */
    public function getNotificationsFor(?string $maNhanVien, int $limit = 10): Collection
    {
        if (!$maNhanVien) {
            return collect();
        }

        return NguoiNhanThongBao::with('thongBao')
            ->where('ma_nhan_vien', $maNhanVien)
            ->orderByDesc('id')
            ->limit($limit)
            ->get();
    }

    /**
     * Đếm số lượng thông báo chưa đọc của nhân viên.
     *
     * @param  string|null  $maNhanVien
     * @return int
     */
    public function unreadCountFor(?string $maNhanVien): int
    {
        if (!$maNhanVien) {
            return 0;
        }

        return NguoiNhanThongBao::where('ma_nhan_vien', $maNhanVien)
            ->where('da_doc', false)
            ->count();
    }
}
