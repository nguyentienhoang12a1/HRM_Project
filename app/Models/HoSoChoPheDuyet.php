<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model lưu trữ hồ sơ nhân viên mới đang chờ Quản trị viên (Admin) xét duyệt.
 *
 * Khi được phê duyệt, dữ liệu JSON `du_lieu_ho_so` sẽ được chuyển hóa thành bản ghi
 * chính thức trong bảng `NhanVien` và tự động sinh `TaiKhoan` đăng nhập.
 */
class HoSoChoPheDuyet extends Model
{
    public const TRANG_THAI_CHO_DUYET = 'CHO_PHE_DUYET';
    public const TRANG_THAI_DA_DUYET = 'DA_PHE_DUYET';
    public const TRANG_THAI_BI_TU_CHOI = 'BI_TU_CHOI';

    protected $table = 'HoSoChoPheDuyet';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ma_nhan_vien',
        'stt',
        'du_lieu_ho_so',
        'trang_thai',
        'nguoi_tao_id',
        'nguoi_duyet_id',
        'ly_do_tu_choi',
        'ngay_tao',
        'ngay_duyet',
    ];

    protected function casts(): array
    {
        return [
            'stt' => 'integer',
            'du_lieu_ho_so' => 'array',
            'ngay_tao' => 'datetime',
            'ngay_duyet' => 'datetime',
        ];
    }

    /**
     * Tài khoản chuyên viên Nhân sự khởi tạo hồ sơ.
     */
    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_tao_id', 'id');
    }

    /**
     * Tài khoản Quản trị viên thực hiện phê duyệt hoặc từ chối hồ sơ.
     */
    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_duyet_id', 'id');
    }
}
