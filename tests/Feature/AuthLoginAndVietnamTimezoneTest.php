<?php

namespace Tests\Feature;

use App\Models\MaOTP;
use App\Models\TaiKhoan;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Bộ kiểm thử chức năng Đăng nhập, Xem mật khẩu, Ghi nhớ đăng nhập, Quên mật khẩu
 * và đồng bộ múi giờ chuẩn Việt Nam (Asia/Ho_Chi_Minh - GMT+7).
 */
class AuthLoginAndVietnamTimezoneTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_login_page_displays_password_toggle_remember_me_forgot_password_and_vietnam_time(): void
    {
        $vnYear = Carbon::now('Asia/Ho_Chi_Minh')->format('Y');

        $this->assertEquals('Asia/Ho_Chi_Minh', config('app.timezone'));
        $this->assertEquals('Asia/Ho_Chi_Minh', date_default_timezone_get());

        $response = $this->get(route('login'));
        $response->assertOk()
            ->assertSee('id="togglePassword"', false)
            ->assertSee('name="remember"', false)
            ->assertSee(route('password.request'), false)
            ->assertSee('Quên mật khẩu?')
            ->assertSee('Ghi nhớ đăng nhập')
            ->assertSee('GMT+7')
            ->assertSee("© {$vnYear} LiHKh");
    }

    public function test_remember_me_sets_remember_token_cookie_and_restores_session_roles(): void
    {
        $hr = TaiKhoan::where('ten_tai_khoan', 'hoanghr@vnpt.vn')->firstOrFail();

        $this->post(route('login.submit'), [
            'username' => 'hoanghr@vnpt.vn',
            'password' => 'Hr@12345',
            'remember' => '1',
        ])->assertRedirect(route('otp.form'));

        $otp = MaOTP::where('tai_khoan_id', $hr->id)
            ->where('da_su_dung', false)
            ->latest('id')
            ->firstOrFail();

        $verifyResponse = $this->post(route('otp.verify'), [
            'ma_otp' => $otp->ma_otp,
        ]);

        $verifyResponse->assertRedirect(route('pages.hr'))
            ->assertCookie('hrm_remember_username', 'hoanghr@vnpt.vn');

        $this->assertNotNull($hr->fresh()->remember_token);
        $this->assertDatabaseHas('NhatKyHeThong', [
            'nguoi_thuc_hien_id' => $hr->id,
            'hanh_dong' => 'DANG_NHAP_THANH_CONG',
        ]);

        // Giả lập phiên mới chỉ có Auth::actingAs (như khi khôi phục qua Remember-Me Cookie) -> tự động nạp user_roles
        $this->flushSession();
        $this->actingAs($hr->fresh())
            ->get(route('dashboard'))
            ->assertRedirect(route('pages.hr'));
    }

    public function test_forgot_password_otp_and_reset_password_flow_works_end_to_end(): void
    {
        $user = TaiKhoan::where('ten_tai_khoan', 'hoangnhanvien@vnpt.vn')->firstOrFail();

        $this->get(route('password.request'))->assertOk()->assertSee('Khôi Phục Mật Khẩu');

        // Bước 1: Yêu cầu gửi OTP khôi phục mật khẩu
        $this->post(route('password.email'), [
            'login_identifier' => 'hoangnhanvien@vnpt.vn',
        ])->assertRedirect(route('password.reset.form'));

        $otpRecord = MaOTP::where('tai_khoan_id', $user->id)
            ->where('da_su_dung', false)
            ->latest('id')
            ->firstOrFail();

        $this->get(route('password.reset.form'))
            ->assertOk()
            ->assertSee('data-toggle-password="new_password"', false)
            ->assertSee('GMT+7');

        // Bước 2: Đặt mật khẩu mới không đủ mạnh -> báo lỗi chính sách
        $this->post(route('password.update'), [
            'ma_otp' => $otpRecord->ma_otp,
            'new_password' => 'weak123',
            'new_password_confirmation' => 'weak123',
        ])->assertSessionHasErrors('password_error');

        // Bước 3: Đặt lại mật khẩu mới hợp lệ
        $newStrongPwd = 'Vnpt@2026#Secure';
        $this->post(route('password.update'), [
            'ma_otp' => $otpRecord->ma_otp,
            'new_password' => $newStrongPwd,
            'new_password_confirmation' => $newStrongPwd,
        ])->assertRedirect(route('login'));

        $this->assertTrue((bool) $otpRecord->fresh()->da_su_dung);
        $this->assertTrue(Hash::check($newStrongPwd, $user->fresh()->mat_khau));
        $this->assertDatabaseHas('NhatKyHeThong', [
            'nguoi_thuc_hien_id' => $user->id,
            'hanh_dong' => 'KHOI_PHUC_MAT_KHAU',
        ]);
    }
}
