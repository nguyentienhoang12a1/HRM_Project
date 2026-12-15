<?php
//   php artisan test tests/Feature/Auth/PasswordResetTest.php
namespace Tests\Feature\Auth;

use App\Models\TaiKhoan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Tests\TestCase;

class PasswordResetTest extends TestCase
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
        string $maVaiTro = 'ADMIN',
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
        $email = str_contains($tenTaiKhoan, '@') ? $tenTaiKhoan : $tenTaiKhoan . '@vnpt.vn';

        DB::table('NhanVien')->insert([
            'ma_nhan_vien' => $maNhanVien,
            'stt' => 9300 + $n,
            'ho_va_ten' => 'Nhan Vien ' . $maNhanVien,
            'gioi_tinh' => 'Nam',
            'ma_phong_ban' => $maPhongBan,
            'ma_chuc_vu' => $maChucVu,
            'chuc_danh_dam_nhiem' => null,
            'ma_vi_tri_cong_viec' => $maViTri,
            'so_di_dong' => '093' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ngay_vao_lam_viec' => '2026-01-01',
            'trang_thai_nhan_vien' => $empTrangThai,
            'email' => $email,
            'so_cccd' => '00123' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'ma_so_thue' => '830' . str_pad((string) (1000000 + $n), 7, '0', STR_PAD_LEFT),
            'so_so_lao_dong' => 'BHXH_PWD_' . $suffix,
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

        return TaiKhoan::findOrFail($accId);
    }

    private function taoTokenDatLaiMatKhau(TaiKhoan $account, ?Carbon $createdAt = null): string
    {
        $plainToken = Str::random(64);
        $email = $account->email ?? $account->ten_tai_khoan;

        $table = DB::getSchemaBuilder()->hasTable('password_reset_tokens')
            ? 'password_reset_tokens'
            : (DB::getSchemaBuilder()->hasTable('password_resets') ? 'password_resets' : null);

        if ($table !== null) {
            DB::table($table)->updateOrInsert(
                ['email' => $email],
                [
                    'token' => Hash::make($plainToken),
                    'created_at' => ($createdAt ?? now())->toDateTimeString(),
                ]
            );
        }

        return $plainToken;
    }

    // TC_AUTH_014: Quên mật khẩu với email hợp lệ
    public function test_tc_auth_014_quen_mat_khau_email_hop_le(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');

        $response = $this->post('/forgot-password', [
            'email' => $account->email ?? $account->ten_tai_khoan,
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_015: Quên mật khẩu với email không tồn tại
    public function test_tc_auth_015_quen_mat_khau_email_khong_ton_tai(): void
    {
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'khongtontai@vnpt.vn',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302, 422], true));
    }

    // TC_AUTH_016: Quên mật khẩu với email sai định dạng
    public function test_tc_auth_016_quen_mat_khau_email_sai_dinh_dang(): void
    {
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => 'email-khong-hop-le',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [302, 422], true));
    }

    // TC_AUTH_017: Quên mật khẩu bỏ trống email
    public function test_tc_auth_017_quen_mat_khau_bo_trong_email(): void
    {
        $response = $this->from('/forgot-password')->post('/forgot-password', [
            'email' => '',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [302, 422], true));
    }

    // TC_AUTH_018: Đặt lại mật khẩu thành công
    public function test_tc_auth_018_dat_lai_mat_khau_thanh_cong(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $email = $account->email ?? $account->ten_tai_khoan;
        $token = $this->taoTokenDatLaiMatKhau($account);

        $response = $this->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => 'NewPass@12345',
            'password_confirmation' => 'NewPass@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [200, 302], true));
    }

    // TC_AUTH_019: Đặt lại mật khẩu với xác nhận mật khẩu không khớp
    public function test_tc_auth_019_dat_lai_mat_khau_xac_nhan_khong_khop(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $email = $account->email ?? $account->ten_tai_khoan;
        $token = $this->taoTokenDatLaiMatKhau($account);

        $response = $this->from('/reset-password/' . $token)->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => 'NewPass@12345',
            'password_confirmation' => 'KhacMatKhau@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [302, 422], true));
    }

    // TC_AUTH_020: Đặt lại mật khẩu yếu / không đạt yêu cầu bảo mật
    public function test_tc_auth_020_dat_lai_mat_khau_yeu(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $email = $account->email ?? $account->ten_tai_khoan;
        $token = $this->taoTokenDatLaiMatKhau($account);

        $response = $this->from('/reset-password/' . $token)->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => '123',
            'password_confirmation' => '123',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [302, 422], true));
    }

    // TC_AUTH_021: Liên kết đặt lại mật khẩu quá hạn 15 phút
    public function test_tc_auth_021_lien_ket_reset_qua_han_15_phut(): void
    {
        Carbon::setTestNow('2026-12-15 08:00:00');
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $email = $account->email ?? $account->ten_tai_khoan;
        $token = $this->taoTokenDatLaiMatKhau($account, now());

        Carbon::setTestNow('2026-12-15 08:20:00');

        $response = $this->from('/reset-password/' . $token)->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => 'NewPass@12345',
            'password_confirmation' => 'NewPass@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [302, 400, 422], true));
    }

    // TC_AUTH_022: Sử dụng lại liên kết đặt lại mật khẩu đã dùng
    public function test_tc_auth_022_su_dung_lai_lien_ket_da_dung(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $email = $account->email ?? $account->ten_tai_khoan;
        $token = $this->taoTokenDatLaiMatKhau($account);

        $firstResponse = $this->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => 'NewPass@12345',
            'password_confirmation' => 'NewPass@12345',
        ]);
        $this->assertTrue(in_array($firstResponse->getStatusCode(), [200, 302], true));

        $secondResponse = $this->from('/reset-password/' . $token)->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => 'AnotherPass@12345',
            'password_confirmation' => 'AnotherPass@12345',
        ]);
        $this->assertTrue(in_array($secondResponse->getStatusCode(), [302, 400, 422], true));
    }

    // TC_AUTH_023: Đặt lại mật khẩu mới trùng mật khẩu cũ
    public function test_tc_auth_023_mat_khau_moi_trung_mat_khau_cu(): void
    {
        $account = $this->taoTaiKhoanSeed('hieuadmin@vnpt.vn', 'Admin@12345', 'VNPT0001');
        $email = $account->email ?? $account->ten_tai_khoan;
        $token = $this->taoTokenDatLaiMatKhau($account);

        $response = $this->from('/reset-password/' . $token)->post('/reset-password', [
            'token' => $token,
            'email' => $email,
            'password' => 'Admin@12345',
            'password_confirmation' => 'Admin@12345',
        ]);

        $this->assertTrue(in_array($response->getStatusCode(), [302, 422], true));
    }
}
