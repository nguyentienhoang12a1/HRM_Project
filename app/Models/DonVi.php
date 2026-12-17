<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model Đơn vị thành viên / Khối trực thuộc doanh nghiệp (cấp cha của Phòng ban).
 */
class DonVi extends Model
{
    protected $table = 'DonVi';
    protected $primaryKey = 'ma_don_vi';
    public $incrementing = false;
    protected $keyType = 'string';
    public $timestamps = false;

    protected $fillable = [
        'ma_don_vi',
        'ten_don_vi',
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
     * Danh sách các phòng ban trực thuộc đơn vị.
     */
    public function phongBans(): HasMany
    {
        return $this->hasMany(PhongBan::class, 'ma_don_vi', 'ma_don_vi');
    }

    /**
     * Danh sách nhân sự thuộc biên chế đơn vị.
     */
    public function nhanViens(): HasMany
    {
        return $this->hasMany(NhanVien::class, 'ma_don_vi', 'ma_don_vi');
    }
}
