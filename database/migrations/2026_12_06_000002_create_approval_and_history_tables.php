<?php

/**
 * Migration khởi tạo các bảng phục vụ quy trình kiểm soát phê duyệt 2 bước và lưu vết lịch sử:
 * - `HoSoChoPheDuyet`: Hồ sơ nhân viên mới chờ Quản trị viên phê duyệt
 * - `YeuCauCapNhatNhanVien`: Yêu cầu chỉnh sửa hồ sơ nhân sự chờ phê duyệt
 * - `LichSuThayDoiNhanVien`: Nhật ký lịch sử công tác và biến động hồ sơ nhân sự
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('HoSoChoPheDuyet')) {
            Schema::create('HoSoChoPheDuyet', function (Blueprint $table) {
                $table->id();
                $table->string('ma_nhan_vien', 20)->unique();
                $table->integer('stt');
                $table->json('du_lieu_ho_so');
                $table->string('trang_thai', 30)->default('CHO_PHE_DUYET');
                $table->unsignedBigInteger('nguoi_tao_id')->nullable();
                $table->unsignedBigInteger('nguoi_duyet_id')->nullable();
                $table->text('ly_do_tu_choi')->nullable();
                $table->dateTime('ngay_tao');
                $table->dateTime('ngay_duyet')->nullable();

                $table->foreign('nguoi_tao_id')
                    ->references('id')
                    ->on('TaiKhoan')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('nguoi_duyet_id')
                    ->references('id')
                    ->on('TaiKhoan')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->index('trang_thai');
            });
        }

        if (!Schema::hasTable('YeuCauCapNhatNhanVien')) {
            Schema::create('YeuCauCapNhatNhanVien', function (Blueprint $table) {
                $table->id();
                $table->string('ma_nhan_vien', 20);
                $table->json('du_lieu_cu');
                $table->json('du_lieu_moi');
                $table->json('danh_sach_thay_doi');
                $table->string('trang_thai', 30)->default('CHO_PHE_DUYET');
                $table->unsignedBigInteger('nguoi_tao_id')->nullable();
                $table->unsignedBigInteger('nguoi_duyet_id')->nullable();
                $table->text('ly_do_tu_choi')->nullable();
                $table->dateTime('ngay_tao');
                $table->dateTime('ngay_duyet')->nullable();

                $table->foreign('ma_nhan_vien')
                    ->references('ma_nhan_vien')
                    ->on('NhanVien')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();

                $table->foreign('nguoi_tao_id')
                    ->references('id')
                    ->on('TaiKhoan')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('nguoi_duyet_id')
                    ->references('id')
                    ->on('TaiKhoan')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->index(['ma_nhan_vien', 'trang_thai']);
            });
        }

        if (!Schema::hasTable('LichSuThayDoiNhanVien')) {
            Schema::create('LichSuThayDoiNhanVien', function (Blueprint $table) {
                $table->id();
                $table->string('ma_nhan_vien', 20);
                $table->unsignedBigInteger('yeu_cau_id')->nullable();
                $table->string('loai_thay_doi', 50);
                $table->json('du_lieu_truoc')->nullable();
                $table->json('du_lieu_sau')->nullable();
                $table->text('noi_dung_thay_doi');
                $table->unsignedBigInteger('nguoi_thuc_hien_id')->nullable();
                $table->unsignedBigInteger('nguoi_phe_duyet_id')->nullable();
                $table->dateTime('thoi_gian');

                $table->foreign('ma_nhan_vien')
                    ->references('ma_nhan_vien')
                    ->on('NhanVien')
                    ->cascadeOnUpdate()
                    ->cascadeOnDelete();

                $table->foreign('yeu_cau_id')
                    ->references('id')
                    ->on('YeuCauCapNhatNhanVien')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('nguoi_thuc_hien_id')
                    ->references('id')
                    ->on('TaiKhoan')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->foreign('nguoi_phe_duyet_id')
                    ->references('id')
                    ->on('TaiKhoan')
                    ->nullOnDelete()
                    ->cascadeOnUpdate();

                $table->index('ma_nhan_vien');
                $table->index('thoi_gian');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('LichSuThayDoiNhanVien');
        Schema::dropIfExists('YeuCauCapNhatNhanVien');
        Schema::dropIfExists('HoSoChoPheDuyet');
    }
};
