<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Bộ phận chuyên môn trực thuộc một Phòng ban cụ thể.
 */
class BoPhan extends Model
{
    protected $table = 'BoPhan';
    protected $primaryKey = 'ma_bo_phan';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ma_bo_phan',
        'ten_bo_phan',
        'ma_phong_ban',
        'mo_ta',
        'trang_thai',
    ];

    protected function casts(): array
    {
        return [
            'trang_thai' => 'boolean',
        ];
    }

    /**
     * Phòng ban chủ quản của bộ phận này.
     */
    public function phongBan(): BelongsTo
    {
        return $this->belongsTo(PhongBan::class, 'ma_phong_ban', 'ma_phong_ban');
    }

    /**
     * Danh sách nhân viên thuộc bộ phận chuyên môn.
     */
    public function nhanViens(): HasMany
    {
        return $this->hasMany(NhanVien::class, 'ma_bo_phan', 'ma_bo_phan');
    }
}
