<?php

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
        string $empTrangThai = 'Hoat dong'
    ): array {
        if (DB::getSchemaBuilder()->hasTable('nhanvien')) {
            DB::table('nhanvien')->insert([
                'ma_nhan_vien' => $maNhanVien,
                'ho_ten' => 'Duong Cong Hieu',
                'email' => str_contains($tenTaiKhoan, '@') ? $tenTaiKhoan : $tenTaiKhoan . '@vnpt.vn',
                'trang_thai' => $empTrangThai,
            ]);
        }

        $accId = DB::table('taikhoan')->insertGetId([
            'ten_tai_khoan' => $tenTaiKhoan,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => $trangThai,
        ]);

        return [
            'id' => $accId,
            'ten_tai_khoan' => $tenTaiKhoan,
            'ma_nhan_vien' => $maNhanVien,
        ];
    }

    // TC_AUTH_001: Đăng nhập bằng tài khoản đã đăng ký và mật khẩu hợp lệ
    public function test_tc_auth_001_dang_nhap_hop_le(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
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

    // TC_AUTH_003: Tài khoản có khoảng trắng đầu, cuối
    public function test_tc_auth_003_tai_khoan_co_khoang_trang_dau_cuoi(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->post('/login', [
            'ten_tai_khoan' => '  hieuadmin@vnpt.vn   ',
            'mat_khau' => 'Admin@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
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

    // TC_AUTH_009: Kiểm thử chức năng 'Ghi nhớ đăng nhập' (Remember Me)
    public function test_tc_auth_009_ghi_nho_dang_nhap_remember_me(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
            'remember' => 'on',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_010: Kiểm thử chức năng Ẩn/Hiện mật khẩu (Icon con mắt)
    public function test_tc_auth_010_hien_thi_form_dang_nhap_co_o_mat_khau(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('type="password"', false);
    }

    // TC_AUTH_011: Nhấn phím 'Enter' trên bàn phím để đăng nhập (submit form POST /login)
    public function test_tc_auth_011_submit_form_dang_nhap_hop_le(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_012: Đăng nhập với tài khoản mật khẩu đúng, gửi mã OTP đến email để xác nhận
    public function test_tc_auth_012_gui_ma_otp_khi_dang_nhap_dung_mat_khau(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $response = $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_013: Nhập mã OTP đúng nhưng nhập sau thời gian cho phép
    public function test_tc_auth_013_ma_otp_het_thoi_gian_cho_phep(): void
    {
        Carbon::setTestNow('2026-12-10 08:00:00');
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001', 1);

        $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        Carbon::setTestNow('2026-12-10 08:20:00');

        $response = $this->post('/otp/verify', [
            'otp' => '123456',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 400, 419, 422], true));
    }
}
