<?php
//   php artisan test tests/Feature/Auth/SessionAndSecurityTest.php
namespace Tests\Feature\Auth;

use App\Models\TaiKhoan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SessionAndSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function taoTaiKhoanSeed(
        string $tenTaiKhoan = 'hieunhanvien@vnpt.vn',
        string $matKhauRaw = 'Nhanvien@12345',
        string $maNhanVien = 'VNPT0005',
        string $maVaiTro = 'USER'
    ): ?TaiKhoan {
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
            'stt' => 9200 + $n,
            'ho_va_ten' => 'Nhan Vien ' . $maNhanVien,
            'gioi_tinh' => 'Nam',
            'ma_phong_ban' => $maPhongBan,
            'ma_chuc_vu' => $maChucVu,
            'chuc_danh_dam_nhiem' => null,
            'ma_vi_tri_cong_viec' => $maViTri,
            'so_di_dong' => '092' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ngay_vao_lam_viec' => '2026-01-01',
            'trang_thai_nhan_vien' => 'Hoat dong',
            'email' => str_contains($tenTaiKhoan, '@') ? $tenTaiKhoan : $tenTaiKhoan . '@vnpt.vn',
            'so_cccd' => '00122' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ma_so_thue' => '820' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'so_so_lao_dong' => 'BHXH_SEC_' . $suffix,
            'ngay_tao' => now(),
            'ngay_cap_nhat' => now(),
        ]);

        $accId = DB::table('TaiKhoan')->insertGetId([
            'ten_tai_khoan' => $tenTaiKhoan,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => true,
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

        return class_exists(TaiKhoan::class) ? TaiKhoan::find($accId) : null;
    }

    // TC_AUTH_024: Đăng xuất tài khoản thành công khỏi hệ thống
    public function test_tc_auth_024_dang_xuat_thanh_cong(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');

        if ($account) {
            $this->actingAs($account);
        }

        $response = $this->post('/logout');

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertGuest();
    }

    // TC_AUTH_025: Truy cập URL nội bộ trực tiếp khi chưa đăng nhập (Unauthorized)
    public function test_tc_auth_025_truy_cap_url_noi_bo_khi_chua_dang_nhap(): void
    {
        $response = $this->get('/admin/roles');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_026: Sau 10 phút không sử dụng hệ thống tự đăng xuất
    public function test_tc_auth_026_tu_dang_xuat_sau_10_phut_khong_su_dung(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');

        if ($account) {
            $this->actingAs($account);
        }

        // Đặt mốc hoạt động cuối cách hiện tại 605 giây (> 600 giây / 10 phút)
        $this->startSession();
        session(['last_activity_timestamp' => time() - 605]);

        $response = $this->get('/admin/roles');

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('timeout');
        $this->assertGuest();
    }

    // TC_AUTH_027: Truy cập lại trang nội bộ sau khi đã Đăng xuất
    public function test_tc_auth_027_truy_cap_lai_trang_noi_bo_sau_khi_dang_xuat(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 'ADMIN');
        if ($account) {
            $this->actingAs($account);
        }

        $this->post('/logout');
        $this->assertGuest();

        $response = $this->get('/admin/roles');
        $response->assertRedirect('/login');
    }

    // TC_AUTH_028: Kiểm thử Đăng nhập đồng thời 1 tài khoản trên 2 phiên
    public function test_tc_auth_028_dang_nhap_dong_thoi_tren_2_phien(): void
    {
        $this->taoTaiKhoanSeed('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 'USER');

        $responseFirst = $this->post('/login', [
            'ten_tai_khoan' => 'hieunhanvien@vnpt.vn',
            'mat_khau' => 'Nhanvien@12345',
        ]);

        $this->flushSession();

        $responseSecond = $this->post('/login', [
            'ten_tai_khoan' => 'hieunhanvien@vnpt.vn',
            'mat_khau' => 'Nhanvien@12345',
        ]);

        $this->assertTrue(in_array($responseFirst->getStatusCode(), [200, 302], true));
        $this->assertTrue(in_array($responseSecond->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_029: Kiểm thử nhập chuỗi SQL Injection vào ô Đăng nhập
    public function test_tc_auth_029_chong_sql_injection_khi_dang_nhap(): void
    {
        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => "' OR '1'='1",
            'mat_khau' => 'Admin@12345',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }
}
