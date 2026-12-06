<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            Schema::table('NhanVien', function (Blueprint $table) {
                $table->string('ma_phong_ban', 50)->nullable()->change();
            });
            return;
        }

        Schema::table('NhanVien', function (Blueprint $table) {
            // 1. Gỡ ràng buộc khóa ngoại cũ
            $table->dropForeign('nhanvien_ma_phong_ban_foreign');
        });

        Schema::table('NhanVien', function (Blueprint $table) {
            // 2. Sửa cột ma_phong_ban cho phép NULL
            $table->string('ma_phong_ban', 50)->nullable()->change();

            // 3. Tạo lại khóa ngoại trỏ về bảng PhongBan (tự set NULL nếu phòng ban bị xóa)
            $table->foreign('ma_phong_ban', 'nhanvien_ma_phong_ban_foreign')
                ->references('ma_phong_ban')
                ->on('PhongBan')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('NhanVien', function (Blueprint $table) {
            $table->dropForeign('nhanvien_ma_phong_ban_foreign');
        });

        Schema::table('NhanVien', function (Blueprint $table) {
            $table->string('ma_phong_ban', 50)->nullable(false)->change();

            $table->foreign('ma_phong_ban', 'nhanvien_ma_phong_ban_foreign')
                ->references('ma_phong_ban')
                ->on('PhongBan');
        });
    }
};
