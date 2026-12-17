<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model lưu vết lịch sử công tác và toàn bộ biến động hồ sơ nhân sự qua thời gian.
 *
 * Ghi nhận dữ liệu trước/sau thay đổi, người đề xuất, người phê duyệt và thời điểm hiệu lực.
 */
class LichSuThayDoiNhanVien extends Model
{
    protected $table = 'LichSuThayDoiNhanVien';
    protected $primaryKey = 'id';
    public $incrementing = true;
    public $timestamps = false;

    protected $fillable = [
        'ma_nhan_vien',
        'yeu_cau_id',
        'loai_thay_doi',
        'du_lieu_truoc',
        'du_lieu_sau',
        'noi_dung_thay_doi',
        'nguoi_thuc_hien_id',
        'nguoi_phe_duyet_id',
        'thoi_gian',
    ];

    protected function casts(): array
    {
        return [
            'du_lieu_truoc' => 'array',
            'du_lieu_sau' => 'array',
            'thoi_gian' => 'datetime',
        ];
    }

    /**
     * Nhân sự có phát sinh biến động lịch sử hồ sơ.
     */
    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'ma_nhan_vien', 'ma_nhan_vien');
    }

    /**
     * Yêu cầu cập nhật gốc (nếu bản ghi lịch sử sinh ra từ luồng phê duyệt cập nhật).
     */
    public function yeuCau(): BelongsTo
    {
        return $this->belongsTo(YeuCauCapNhatNhanVien::class, 'yeu_cau_id', 'id');
    }

    /**
     * Tài khoản người khởi tạo hoặc thực hiện nghiệp vụ thay đổi.
     */
    public function nguoiThucHien(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_thuc_hien_id', 'id');
    }

    /**
     * Tài khoản Quản trị viên phê duyệt thay đổi (nếu có).
     */
    public function nguoiPheDuyet(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_phe_duyet_id', 'id');
    }
}
