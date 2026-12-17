<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model lưu trữ yêu cầu cập nhật thông tin hồ sơ nhân viên chờ Quản trị viên xét duyệt.
 *
 * Bảo toàn dữ liệu cũ (`du_lieu_cu`), dữ liệu đề xuất mới (`du_lieu_moi`) và danh sách
 * đối chiếu chi tiết từng trường thay đổi (`danh_sach_thay_doi`).
 */
class YeuCauCapNhatNhanVien extends Model
{
    public const TRANG_THAI_CHO_DUYET = 'CHO_PHE_DUYET';
    public const TRANG_THAI_DA_DUYET = 'DA_PHE_DUYET';
    public const TRANG_THAI_BI_TU_CHOI = 'BI_TU_CHOI';

    protected $table = 'YeuCauCapNhatNhanVien';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ma_nhan_vien',
        'du_lieu_cu',
        'du_lieu_moi',
        'danh_sach_thay_doi',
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
            'du_lieu_cu' => 'array',
            'du_lieu_moi' => 'array',
            'danh_sach_thay_doi' => 'array',
            'ngay_tao' => 'datetime',
            'ngay_duyet' => 'datetime',
        ];
    }

    /**
     * Hồ sơ nhân viên chính thức gắn với yêu cầu cập nhật này.
     */
    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'ma_nhan_vien', 'ma_nhan_vien');
    }

    /**
     * Tài khoản người gửi yêu cầu chỉnh sửa (HR hoặc chính nhân sự).
     */
    public function nguoiTao(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_tao_id', 'id');
    }

    /**
     * Tài khoản Quản trị viên xét duyệt yêu cầu cập nhật.
     */
    public function nguoiDuyet(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_duyet_id', 'id');
    }
}
