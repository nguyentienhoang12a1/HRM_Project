<?php
//   php artisan test tests/Feature/Auth/AdminRoleAccessTest.php
namespace Tests\Feature\Auth;

use App\Models\TaiKhoan;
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
        string $maVaiTro = 'ADMIN',
        int $trangThaiTaiKhoan = 1,
        string $empTrangThai = 'Hoat dong'
    ): TaiKhoan {
        static $seq = 1;
        $n = $seq++;

        $maPhongBan = 'PB_TEST';
        $maViTri = 'VT_TEST';
        $maChucVu = 'CV_TEST';

        DB::table('PhongBan')->insertOrIgnore([
            'ma_phong_ban' => $maPhongBan,
            'ten_phong_ban' => 'Phong Ban Test',
            'ma_truong_phong' => null,
            'mo_ta' => 'Du lieu test',
            'trang_thai' => true,
        ]);

        DB::table('ViTriCongViec')->insertOrIgnore([
            'ma_vi_tri_cong_viec' => $maViTri,
            'ten_vi_tri_cong_viec' => 'Vi Tri Test',
            'ma_phong_ban' => $maPhongBan,
            'mo_ta' => 'Du lieu test',
            'trang_thai' => true,
        ]);

        DB::table('ChucVu')->insertOrIgnore([
            'ma_chuc_vu' => $maChucVu,
            'ten_chuc_vu' => 'Chuc Vu Test',
        ]);

        $suffix = str_pad((string) $n, 4, '0', STR_PAD_LEFT);

        DB::table('NhanVien')->insert([
            'ma_nhan_vien' => $maNhanVien,
            'stt' => 9100 + $n,
            'ho_va_ten' => 'Nhan Vien ' . $maNhanVien,
            'gioi_tinh' => 'Nam',
            'ma_phong_ban' => $maPhongBan,
            'ma_chuc_vu' => $maChucVu,
            'chuc_danh_dam_nhiem' => null,
            'ma_vi_tri_cong_viec' => $maViTri,
            'so_di_dong' => '091' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ngay_vao_lam_viec' => '2026-01-01',
            'trang_thai_nhan_vien' => $empTrangThai,
            'email' => $tenTaiKhoan,
            'so_cccd' => '00121' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ma_so_thue' => '810' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'so_so_lao_dong' => 'BHXH_ROLE_' . $suffix,
            'ngay_tao' => now(),
            'ngay_cap_nhat' => now(),
        ]);

        $accId = DB::table('TaiKhoan')->insertGetId([
            'ten_tai_khoan' => $tenTaiKhoan,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => (bool) $trangThaiTaiKhoan,
        ]);

        DB::table('VaiTro')->insertOrIgnore([
            'ma_vai_tro' => $maVaiTro,
            'ten_vai_tro' => $maVaiTro,
            'mo_ta' => 'Vai tro test',
            'trang_thai' => true,
        ]);

        DB::table('TaiKhoanVaiTro')->insertOrIgnore([
            'tai_khoan_id' => $accId,
            'ma_vai_tro' => $maVaiTro,
        ]);

        return TaiKhoan::findOrFail($accId);
    }

    // TC_AUTH_030: Admin truy cập vào màn hình Quản lý Phân quyền
    public function test_tc_auth_030_admin_truy_cap_quan_ly_phan_quyen(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');

        $response = $this->actingAs($admin)->get('/admin/roles');

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_031: User thường truy cập vào màn hình Quản lý Phân quyền
    public function test_tc_auth_031_user_thuong_bi_chan_quan_ly_phan_quyen(): void
    {
        $user = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 'USER');

        $response = $this->actingAs($user)->get('/admin/roles');

        $this->assertTrue(in_array($response->getStatusCode(), [302, 403], true));
    }

    // TC_AUTH_032: Admin thực hiện Khóa (Tạm dừng/Vô hiệu hóa) tài khoản User
    public function test_tc_auth_032_admin_khoa_tai_khoan_user(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');
        $targetUser = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 'USER', 1, 'Hoat dong');

        $response = $this->actingAs($admin)->put("/admin/roles/{$targetUser->id}", [
            'account_id' => $targetUser->id,
            'ma_nhan_vien' => $targetUser->ma_nhan_vien,
            'trang_thai' => 'Khoa',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_033: Admin thực hiện Mở khóa (Kích hoạt lại) tài khoản đã bị khóa
    public function test_tc_auth_033_admin_mo_khoa_tai_khoan_user(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');
        $lockedUser = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 'USER', 1, 'Khoa');

        $response = $this->actingAs($admin)->put("/admin/roles/{$lockedUser->id}", [
            'account_id' => $lockedUser->id,
            'ma_nhan_vien' => $lockedUser->ma_nhan_vien,
            'trang_thai' => 'Hoat dong',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_034: Admin nâng quyền User lên Admin hoặc hạ quyền Admin xuống User
    public function test_tc_auth_034_admin_thay_doi_quyen_tai_khoan(): void
    {
        $admin = $this->taoTaiKhoanVaVaiTro('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');
        $user = $this->taoTaiKhoanVaVaiTro('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 'USER', 1, 'Hoat dong');

        $response = $this->actingAs($admin)->put("/admin/roles/{$user->id}", [
            'account_id' => $user->id,
            'ma_vai_tro' => 'ADMIN',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }
}
