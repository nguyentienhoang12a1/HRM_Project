<?php

namespace App\Services;

use App\Models\NguoiNhanThongBao;
use App\Models\TaiKhoan;
use App\Models\ThongBao;
use Illuminate\Support\Collection;

class NotificationService
{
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
