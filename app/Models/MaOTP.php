<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Model quản lý mã xác thực một lần (OTP 6 chữ số) phục vụ đăng nhập 2 lớp và khôi phục mật khẩu.
 */
class MaOTP extends Model
{
    use HasFactory;

    protected $table = 'MaOTP';

    protected $fillable = [
        'tai_khoan_id',
        'ma_otp',
        'thoi_gian_tao',
        'thoi_gian_het_han',
        'da_su_dung',
    ];

    protected function casts(): array
    {
        return [
            'thoi_gian_tao' => 'datetime',
            'thoi_gian_het_han' => 'datetime',
            'da_su_dung' => 'boolean',
        ];
    }

    /**
     * Tài khoản gắn với mã xác thực OTP này.
     */
    public function taiKhoan(): BelongsTo
    {
        return $this->belongsTo(TaiKhoan::class, 'tai_khoan_id');
    }

    /**
     * Kiểm tra mã OTP đã quá thời hạn 5 phút theo giờ chuẩn Việt Nam (Asia/Ho_Chi_Minh) hay chưa.
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        return Carbon::now('Asia/Ho_Chi_Minh')->greaterThan($this->thoi_gian_het_han);
    }
}
