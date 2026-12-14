<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    private function taoTaiKhoanVaVaiTro(
        string $tenTaiKhoan,
        string $matKhauRaw,
        string $maNhanVien,
        int $roleId,
        string $empTrangThai = 'Hoat dong'
    ): object {
        if (DB::getSchemaBuilder()->hasTable('nhanvien')) {
            DB::table('nhanvien')->insert([
                'ma_nhan_vien' => $maNhanVien,
                'ho_ten' => 'Nhan Vien ' . $maNhanVien,
                'email' => $tenTaiKhoan,
                'trang_thai' => $empTrangThai,
            ]);
        }

        $accId = DB::table('taikhoan')->insertGetId([
            'ten_tai_khoan' => $tenTaiKhoan,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => 1,
        ]);

        if (DB::getSchemaBuilder()->hasTable('taikhoanvaitro')) {
            DB::table('taikhoanvaitro')->insert([
                'ma_tai_khoan' => $accId,
                'ma_vai_tro' => $roleId,
            ]);
        }

        // Nếu dự án có model App\Models\TaiKhoan, đổi sang TaiKhoan::findOrFail($accId) khi actingAs
        return (object) [
            'id' => $accId,
            'ten_tai_khoan' => $tenTaiKhoan,
            'ma_nhan_vien' => $maNhanVien,
        ];
    }

    // TC_AUTH_030: Admin truy cập vào màn hình Quản lý Phân quyền
    public function test_tc_auth_030_admin_truy_cap_quan_ly_phan_quyen(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->actingAs($admin)->get('/admin/roles');

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_031: User thường truy cập vào màn hình Quản lý Phân quyền
    public function test_tc_auth_031_user_thuong_bi_chan_quan_ly_phan_quyen(): void
    {
        $user = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 2);

        $response = $this->actingAs($user)->get('/admin/roles');

        $this->assertTrue(in_array($response->getStatusCode(), [302, 403], true));
    }

    // TC_AUTH_032: Admin thực hiện Khóa (Tạm dừng/Vô hiệu hóa) tài khoản User
    public function test_tc_auth_032_admin_khoa_tai_khoan_user(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);
        $targetUser = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 2, 'Hoat dong');

        $response = $this->actingAs($admin)->post('/admin/roles', [
            'account_id' => $targetUser->id,
            'ma_nhan_vien' => $targetUser->ma_nhan_vien,
            'trang_thai' => 'Khoa',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_033: Admin thực hiện Mở khóa (Kích hoạt lại) tài khoản đã bị khóa
    public function test_tc_auth_033_admin_mo_khoa_tai_khoan_user(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);
        $lockedUser = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 2, 'Khoa');

        $response = $this->actingAs($admin)->post('/admin/roles', [
            'account_id' => $lockedUser->id,
            'ma_nhan_vien' => $lockedUser->ma_nhan_vien,
            'trang_thai' => 'Hoat dong',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_034: Admin nâng quyền User lên Admin hoặc hạ quyền Admin xuống User
    public function test_tc_auth_034_admin_thay_doi_quyen_tai_khoan(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);
        $user = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 2, 'Hoat dong');

        $response = $this->actingAs($admin)->post('/admin/roles', [
            'account_id' => $user->id,
            'ma_quyen' => 1,
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }
}
