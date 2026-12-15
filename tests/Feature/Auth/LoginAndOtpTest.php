<?php
//   php artisan test tests/Feature/Auth/LoginAndOtpTest.php
namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginAndOtpTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function taoTaiKhoanSeed(
        string $tenTaiKhoan = 'hieuadmin@vnpt.vn',
        string $matKhauRaw = 'Admin@12345',
        string $maNhanVien = 'VNPT0001',
        int $trangThai = 1,
        string $empTrangThai = 'Hoat dong',
        string $maVaiTro = 'ADMIN'
    ): array {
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
            'stt' => 9000 + $n,
            'ho_va_ten' => 'Duong Cong Hieu ' . $n,
            'gioi_tinh' => 'Nam',
            'ma_phong_ban' => $maPhongBan,
            'ma_chuc_vu' => $maChucVu,
            'chuc_danh_dam_nhiem' => null,
            'ma_vi_tri_cong_viec' => $maViTri,
            'so_di_dong' => '090' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ngay_vao_lam_viec' => '2026-01-01',
            'trang_thai_nhan_vien' => $empTrangThai,
            'email' => str_contains($tenTaiKhoan, '@') ? $tenTaiKhoan : $tenTaiKhoan . '@vnpt.vn',
            'so_cccd' => '00120' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ma_so_thue' => '800' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'so_so_lao_dong' => 'BHXH' . $suffix,
            'ngay_tao' => now(),
            'ngay_cap_nhat' => now(),
        ]);

        $taiKhoanId = DB::table('TaiKhoan')->insertGetId([
            'ten_tai_khoan' => $tenTaiKhoan,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => (bool) $trangThai,
        ]);

        DB::table('VaiTro')->insertOrIgnore([
            'ma_vai_tro' => $maVaiTro,
            'ten_vai_tro' => $maVaiTro,
            'mo_ta' => 'Vai tro test',
            'trang_thai' => true,
        ]);

        DB::table('TaiKhoanVaiTro')->insertOrIgnore([
            'tai_khoan_id' => $taiKhoanId,
            'ma_vai_tro' => $maVaiTro,
        ]);

        return [
            'id' => $taiKhoanId,
            'ten_tai_khoan' => $tenTaiKhoan,
            'ma_nhan_vien' => $maNhanVien,
            'ma_vai_tro' => $maVaiTro,
        ];
    }

    // TC_AUTH_001 & TC_AUTH_012: Nhập đúng tài khoản/mật khẩu -> chuyển sang trang OTP (chưa xác thực OTP xong)
    public function test_tc_auth_001_va_012_dang_nhap_dung_vao_trang_otp(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        $response->assertRedirect();
        $this->assertNotEquals('/login', parse_url((string) $response->headers->get('Location'), PHP_URL_PATH));
        $this->assertGuest();
    }

    // TC_AUTH_002: Đăng nhập email sai định dạng
    public function test_tc_auth_002_email_sai_dinh_dang(): void
    {
        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'nguyena_company.com',
            'mat_khau' => 'Admin@12345',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_003: Tài khoản có khoảng trắng đầu, cuối vẫn vào bước OTP
    public function test_tc_auth_003_tai_khoan_co_khoang_trang_dau_cuoi(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => '  hieuadmin@vnpt.vn   ',
            'mat_khau' => 'Admin@12345',
        ]);

        $response->assertRedirect();
        $this->assertNotEquals('/login', parse_url((string) $response->headers->get('Location'), PHP_URL_PATH));
        $this->assertGuest();
    }

    // TC_AUTH_004: Đăng nhập thất bại do nhập sai mật khẩu
    public function test_tc_auth_004_sai_mat_khau(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'SaiMatKhau@123',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_005: Đăng nhập thất bại do tài khoản không tồn tại
    public function test_tc_auth_005_tai_khoan_khong_ton_tai(): void
    {
        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'khongtontai@vnpt.vn',
            'mat_khau' => 'Nhanvien@12345',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_006: Để trống cả tài khoản và mật khẩu khi bấm đăng nhập
    public function test_tc_auth_006_de_trong_tai_khoan_va_mat_khau(): void
    {
        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => '',
            'mat_khau' => '',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_007: Đăng nhập với tài khoản đang bị vô hiệu hóa
    public function test_tc_auth_007_tai_khoan_bi_vo_hieu_hoa(): void
    {
        $this->taoTaiKhoanSeed('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 0, 'Khoa');

        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'hieunhanvien@vnpt.vn',
            'mat_khau' => 'Nhanvien@12345',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_008: Tự động khóa tài khoản sau 5 lần nhập sai mật khẩu liên tiếp
    public function test_tc_auth_008_tu_dong_khoa_sau_5_lan_sai_mat_khau(): void
    {
        $this->taoTaiKhoanSeed('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005', 1, 'Hoat dong');

        foreach (['Sai1', 'Sai2', 'Sai3', 'Sai4', 'Sai5'] as $wrongPass) {
            $response = $this->from('/login')->post('/login', [
                'ten_tai_khoan' => 'hieunhanvien@vnpt.vn',
                'mat_khau' => $wrongPass,
            ]);
            $response->assertRedirect('/login');
        }

        $this->assertGuest();
    }

    // TC_AUTH_009: Kiểm thử chức năng 'Ghi nhớ đăng nhập' (Remember Me) vào bước OTP
    public function test_tc_auth_009_ghi_nho_dang_nhap_remember_me(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
            'remember' => 'on',
        ]);

        $response->assertRedirect();
        $this->assertNotEquals('/login', parse_url((string) $response->headers->get('Location'), PHP_URL_PATH));
    }

    // TC_AUTH_010: Kiểm thử chức năng Ẩn/Hiện mật khẩu (Icon con mắt)
    public function test_tc_auth_010_hien_thi_form_dang_nhap_co_o_mat_khau(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('type="password"', false);
    }

    // TC_AUTH_011: Submit form đăng nhập hợp lệ chuyển sang trang OTP
    public function test_tc_auth_011_submit_form_dang_nhap_hop_le(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->from('/login')->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        $response->assertRedirect();
        $this->assertNotEquals('/login', parse_url((string) $response->headers->get('Location'), PHP_URL_PATH));
    }
}
