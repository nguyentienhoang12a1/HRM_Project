<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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

    public function nhanVien(): BelongsTo
    {
        return $this->belongsTo(NhanVien::class, 'ma_nhan_vien', 'ma_nhan_vien');
    }

    public function yeuCau(): BelongsTo
    {
        return $this->belongsTo(YeuCauCapNhatNhanVien::class, 'yeu_cau_id', 'id');
    }

    public function nguoiThucHien(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_thuc_hien_id', 'id');
    }

    public function nguoiPheDuyet(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'nguoi_phe_duyet_id', 'id');
    }
}
