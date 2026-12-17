<?php

/**
 * Migration khởi tạo bảng Đơn vị (`DonVi`), Bộ phận (`BoPhan`) và mở rộng khóa ngoại phân cấp
 * cho bảng `PhongBan`, `NhanVien` cùng trường liên kết điều hướng cho `ThongBao`.
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('DonVi')) {
            Schema::create('DonVi', function (Blueprint $table) {
                $table->string('ma_don_vi', 50)->primary();
                $table->string('ten_don_vi', 150);
                $table->text('mo_ta')->nullable();
                $table->boolean('trang_thai')->default(true);
            });
        }

        if (!Schema::hasTable('BoPhan')) {
            Schema::create('BoPhan', function (Blueprint $table) {
                $table->string('ma_bo_phan', 50)->primary();
                $table->string('ten_bo_phan', 150);
                $table->string('ma_phong_ban', 50);
                $table->text('mo_ta')->nullable();
                $table->boolean('trang_thai')->default(true);

                $table->foreign('ma_phong_ban')
                    ->references('ma_phong_ban')
                    ->on('PhongBan')
                    ->cascadeOnUpdate()
                    ->restrictOnDelete();
            });
        }

        Schema::table('PhongBan', function (Blueprint $table) {
            if (!Schema::hasColumn('PhongBan', 'ma_don_vi')) {
                $table->string('ma_don_vi', 50)->nullable()->after('ten_phong_ban');
                $table->foreign('ma_don_vi')
                    ->references('ma_don_vi')
                    ->on('DonVi')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('PhongBan', 'ngay_thanh_lap')) {
                $table->date('ngay_thanh_lap')->nullable()->after('mo_ta');
            }
        });

        Schema::table('NhanVien', function (Blueprint $table) {
            if (!Schema::hasColumn('NhanVien', 'ma_don_vi')) {
                $table->string('ma_don_vi', 50)->nullable()->after('gioi_tinh');
                $table->foreign('ma_don_vi')
                    ->references('ma_don_vi')
                    ->on('DonVi')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('NhanVien', 'ma_bo_phan')) {
                $table->string('ma_bo_phan', 50)->nullable()->after('ma_phong_ban');
                $table->foreign('ma_bo_phan')
                    ->references('ma_bo_phan')
                    ->on('BoPhan')
                    ->cascadeOnUpdate()
                    ->nullOnDelete();
            }
            if (!Schema::hasColumn('NhanVien', 'ma_dan_toc')) {
                $table->string('ma_dan_toc', 50)->nullable()->after('tinh_trang_hon_nhan');
            }
            if (!Schema::hasColumn('NhanVien', 'ma_ton_giao')) {
                $table->string('ma_ton_giao', 50)->nullable()->after('ma_dan_toc');
            }
        });

        Schema::table('ThongBao', function (Blueprint $table) {
            if (!Schema::hasColumn('ThongBao', 'lien_ket')) {
                $table->string('lien_ket', 255)->nullable()->after('noi_dung');
            }
        });
    }

    public function down(): void
    {
        Schema::table('ThongBao', function (Blueprint $table) {
            if (Schema::hasColumn('ThongBao', 'lien_ket')) {
                $table->dropColumn('lien_ket');
            }
        });

        Schema::table('NhanVien', function (Blueprint $table) {
            if (Schema::hasColumn('NhanVien', 'ma_bo_phan')) {
                $table->dropForeign(['ma_bo_phan']);
                $table->dropColumn('ma_bo_phan');
            }
            if (Schema::hasColumn('NhanVien', 'ma_don_vi')) {
                $table->dropForeign(['ma_don_vi']);
                $table->dropColumn('ma_don_vi');
            }
            if (Schema::hasColumn('NhanVien', 'ma_dan_toc')) {
                $table->dropColumn('ma_dan_toc');
            }
            if (Schema::hasColumn('NhanVien', 'ma_ton_giao')) {
                $table->dropColumn('ma_ton_giao');
            }
        });

        Schema::table('PhongBan', function (Blueprint $table) {
            if (Schema::hasColumn('PhongBan', 'ma_don_vi')) {
                $table->dropForeign(['ma_don_vi']);
                $table->dropColumn('ma_don_vi');
            }
            if (Schema::hasColumn('PhongBan', 'ngay_thanh_lap')) {
                $table->dropColumn('ngay_thanh_lap');
            }
        });

        Schema::dropIfExists('BoPhan');
        Schema::dropIfExists('DonVi');
    }
};
