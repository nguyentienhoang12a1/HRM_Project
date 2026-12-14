<?php

namespace Tests\Feature\Auth;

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
        string $maNhanVien = 'VNPT0005'
    ): array {
        if (DB::getSchemaBuilder()->hasTable('nhanvien')) {
            DB::table('nhanvien')->insert([
                'ma_nhan_vien' => $maNhanVien,
                'ho_ten' => 'Nhan Vien VNPT',
                'email' => $tenTaiKhoan,
                'trang_thai' => 'Hoat dong',
            ]);
        }

        $accId = DB::table('taikhoan')->insertGetId([
            'ten_tai_khoan' => $tenTaiKhoan,
            'mat_khau' => Hash::make($matKhauRaw),
            'ma_nhan_vien' => $maNhanVien,
            'trang_thai' => 1,
        ]);

        return [
            'id' => $accId,
            'ten_tai_khoan' => $tenTaiKhoan,
            'ma_nhan_vien' => $maNhanVien,
        ];
    }

    // TC_AUTH_024: Đăng xuất tài khoản thành công khỏi hệ thống
    public function test_tc_auth_024_dang_xuat_thanh_cong(): void
    {
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        $response = $this->post('/logout');

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
        $this->assertGuest();
    }

    // TC_AUTH_025: Truy cập URL nội bộ trực tiếp khi chưa đăng nhập (Unauthorized)
    public function test_tc_auth_025_truy_cap_url_noi_bo_khi_chua_dang_nhap(): void
    {
        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_026: Sau 10 phút không sử dụng hệ thống tự đăng xuất
    public function test_tc_auth_026_tu_dang_xuat_sau_10_phut_khong_su_dung(): void
    {
        Carbon::setTestNow('2026-12-10 08:00:00');
        $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $this->post('/login', [
            'ten_tai_khoan' => 'hieuadmin@vnpt.vn',
            'mat_khau' => 'Admin@12345',
        ]);

        Carbon::setTestNow('2026-12-10 08:15:00');

        $response = $this->get('/admin/dashboard');
        $this->assertTrue(in_array($response->getStatusCode(), [302, 401, 419], true));
    }

    // TC_AUTH_027: Truy cập lại trang nội bộ sau khi đã Đăng xuất
    public function test_tc_auth_027_truy_cap_lai_trang_noi_bo_sau_khi_dang_xuat(): void
    {
        $this->post('/logout');

        $response = $this->get('/admin/dashboard');

        $response->assertRedirect('/login');
        $this->assertGuest();
    }

    // TC_AUTH_028: Kiểm thử Đăng nhập đồng thời 1 tài khoản trên 2 phiên
    public function test_tc_auth_028_dang_nhap_dong_thoi_tren_2_phien(): void
    {
        $this->taoTaiKhoanSeed('hieunhanvien@vnpt.vn', 'Nhanvien@12345', 'VNPT0005');

        $this->post('/login', [
            'ten_tai_khoan' => 'hieunhanvien@vnpt.vn',
            'mat_khau' => 'Nhanvien@12345',
        ]);

        $responseSecond = $this->post('/login', [
            'ten_tai_khoan' => 'hieunhanvien@vnpt.vn',
            'mat_khau' => 'Nhanvien@12345',
        ]);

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
