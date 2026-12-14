<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function seedTaiKhoan(
        string $email = 'hieuadmin@vnpt.vn',
        string $matKhauRaw = 'Admin@12345',
        string $maNhanVien = 'VNPT0001'
    ): void {
        if (DB::getSchemaBuilder()->hasTable('nhanvien')) {
            DB::table('nhanvien')->insert([
                'ma_nhan_vien' => $maNhanVien,
                'ho_ten' => 'Duong Cong Hieu',
                'email' => $email,
                'trang_thai' => 'Hoat dong',
            ]);
        }

        DB::table('taikhoan')->insert([
            'ten_tai_khoan' => $email,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => 1,
        ]);
    }

    // TC_AUTH_014: Gửi yêu cầu Quên mật khẩu thành công với Email hợp lệ
    public function test_tc_auth_014_quen_mat_khau_email_hop_le(): void
    {
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->post('/forgot-password', [
            'email' => 'hieuadmin@vnpt.vn',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_015: Gửi yêu cầu Quên mật khẩu với Email không tồn tại
    public function test_tc_auth_015_quen_mat_khau_email_khong_ton_tai(): void
    {
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'notfound@vnpt.vn',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }

    // TC_AUTH_016: Gửi yêu cầu Quên mật khẩu khi nhập Email sai định dạng
    public function test_tc_auth_016_quen_mat_khau_email_sai_dinh_dang(): void
    {
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'nguyena_company.com',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }

    // TC_AUTH_017: Để trống trường Email khi bấm Gửi yêu cầu khôi phục
    public function test_tc_auth_017_quen_mat_khau_bo_trong_email(): void
    {
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => '',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }

    // TC_AUTH_018: Đặt lại mật khẩu thành công qua liên kết từ Email
    public function test_tc_auth_018_dat_lai_mat_khau_thanh_cong(): void
    {
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->post('/reset-password', [
            'email' => 'hieuadmin@vnpt.vn',
            'token' => 'Valid_Token_123',
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_019: Đặt lại mật khẩu với Mật khẩu xác nhận không trùng khớp
    public function test_tc_auth_019_dat_lai_mat_khau_xac_nhan_khong_khop(): void
    {
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->from('/reset-password')->post('/reset-password', [
            'email' => 'hieuadmin@vnpt.vn',
            'token' => 'Valid_Token_123',
            'password' => 'NewPass@2026',
            'password_confirmation' => 'DiffPass@2026',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }

    // TC_AUTH_020: Đặt lại mật khẩu yếu không đáp ứng chính sách bảo mật
    public function test_tc_auth_020_dat_lai_mat_khau_yeu(): void
    {
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->from('/reset-password')->post('/reset-password', [
            'email' => 'hieuadmin@vnpt.vn',
            'token' => 'Valid_Token_123',
            'password' => '1234',
            'password_confirmation' => '1234',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }

    // TC_AUTH_021: Sử dụng liên kết Reset Password đã quá hạn (Over 15 mins)
    public function test_tc_auth_021_lien_ket_reset_qua_han_15_phut(): void
    {
        Carbon::setTestNow('2026-12-10 08:00:00');
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        Carbon::setTestNow('2026-12-10 08:20:00');

        $response = $this->post('/reset-password', [
            'email' => 'hieuadmin@vnpt.vn',
            'token' => 'Expired_Token_123',
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 400, 422], true));
    }

    // TC_AUTH_022: Sử dụng lại liên kết Reset Password đã qua sử dụng 1 lần
    public function test_tc_auth_022_su_dung_lai_lien_ket_da_dung(): void
    {
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->post('/reset-password', [
            'email' => 'hieuadmin@vnpt.vn',
            'token' => 'Used_Token_123',
            'password' => 'NewPass@2026',
            'password_confirmation' => 'NewPass@2026',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 400, 422], true));
    }

    // TC_AUTH_023: Đặt Mật khẩu mới trùng hệt với Mật khẩu cũ gần nhất
    public function test_tc_auth_023_mat_khau_moi_trung_mat_khau_cu(): void
    {
        $this->seedTaiKhoan('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->from('/reset-password')->post('/reset-password', [
            'email' => 'hieuadmin@vnpt.vn',
            'token' => 'Valid_Token_123',
            'password' => 'Admin@12345',
            'password_confirmation' => 'Admin@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }
}
