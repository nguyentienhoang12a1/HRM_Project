<?php

/**
 * Migration bổ sung cột `remember_token` vào bảng `TaiKhoan`
 * phục vụ chức năng Ghi nhớ đăng nhập (Remember Me) của Laravel Authentication.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Thực thi cập nhật cấu trúc bảng TaiKhoan.
     */
    public function up(): void
    {
        if (Schema::hasTable('TaiKhoan') && !Schema::hasColumn('TaiKhoan', 'remember_token')) {
            Schema::table('TaiKhoan', function (Blueprint $table) {
                $table->rememberToken()->after('trang_thai');
            });
        }
    }

    /**
     * Hoàn tác thay đổi cấu trúc bảng TaiKhoan.
     */
    public function down(): void
    {
        if (Schema::hasTable('TaiKhoan') && Schema::hasColumn('TaiKhoan', 'remember_token')) {
            Schema::table('TaiKhoan', function (Blueprint $table) {
                $table->dropRememberToken();
            });
        }
    }
};
