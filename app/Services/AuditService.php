<?php

namespace App\Services;

use App\Models\NhatKyHeThong;
use Illuminate\Support\Facades\Auth;

class AuditService
{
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
