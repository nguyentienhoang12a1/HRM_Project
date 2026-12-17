<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\MaOTP;
use App\Models\TaiKhoan;
use App\Services\AuditService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

/**
 * Controller xử lý xác thực 2 lớp bằng mã OTP 6 chữ số qua Email (hiệu lực 5 phút theo giờ chuẩn Việt Nam).
 * Hoàn tất phiên đăng nhập, kích hoạt Cookie Ghi nhớ đăng nhập (nếu được chọn) và điều hướng theo vai trò.
 */
class OTPController extends Controller
{
    /**
     * Khởi tạo mã OTP 6 chữ số theo múi giờ Việt Nam (Asia/Ho_Chi_Minh) và gửi tới Email công vụ của nhân sự.
     *
     * @param  Request   $request
     * @param  TaiKhoan  $taiKhoan
     * @return RedirectResponse
     */
    public function sendOtp(Request $request, TaiKhoan $taiKhoan): RedirectResponse
    {
        $nhanVien = $taiKhoan->nhanVien;
        $email = $nhanVien ? trim((string) $nhanVien->email) : '';

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $request->session()->forget([
                'otp_pending_tai_khoan_id',
                'otp_pending_remember',
                'otp_pending_login_input',
            ]);

            return redirect()->route('login')
                ->withErrors(['otp_error' => 'Không tìm thấy địa chỉ Email hợp lệ của nhân sự để gửi mã OTP.']);
        }

        // Vô hiệu hóa các mã OTP cũ chưa sử dụng của tài khoản này trước khi cấp mã mới
        MaOTP::where('tai_khoan_id', $taiKhoan->id)
            ->where('da_su_dung', false)
            ->update(['da_su_dung' => true]);

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $now = Carbon::now('Asia/Ho_Chi_Minh');
        $expiresAt = $now->copy()->addMinutes(5);

        MaOTP::create([
            'tai_khoan_id' => $taiKhoan->id,
            'ma_otp' => $otpCode,
            'thoi_gian_tao' => $now,
            'thoi_gian_het_han' => $expiresAt,
            'da_su_dung' => false,
        ]);

        $request->session()->put([
            'otp_masked_email' => self::maskEmail($email),
            'otp_expires_at' => $expiresAt->format('H:i:s d/m/Y'),
        ]);

        try {
            Mail::to($email)->send(new OtpMail($otpCode, $nhanVien->ho_va_ten));

            return redirect()->route('otp.form')
                ->with('success_message', 'Mã OTP 6 chữ số đã được gửi đến Email của bạn.');
        } catch (Throwable $e) {
            Log::error('Lỗi gửi Email OTP đăng nhập: ' . $e->getMessage());

            return redirect()->route('otp.form')
                ->withErrors(['otp_error' => 'Không thể gửi mã OTP qua Email lúc này. Vui lòng thử lại sau.']);
        }
    }

    /**
     * Hiển thị giao diện nhập mã OTP xác thực đăng nhập.
     *
     * @param  Request  $request
     * @return View|RedirectResponse
     */
    public function showVerifyForm(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('otp_pending_tai_khoan_id')) {
            return redirect()->route('login');
        }

        $maskedEmail = $request->session()->get('otp_masked_email', '');
        $expiresAt = $request->session()->get('otp_expires_at', '');

        return view('auth.verify-otp', compact('maskedEmail', 'expiresAt'));
    }

    /**
     * Kiểm tra mã OTP, thiết lập phiên đăng nhập kèm Cookie Ghi nhớ đăng nhập và điều hướng theo vai trò.
     *
     * @param  Request       $request
     * @param  AuditService  $auditService
     * @return RedirectResponse
     */
    public function verifyOtp(Request $request, AuditService $auditService): RedirectResponse
    {
        $taiKhoanId = $request->session()->get('otp_pending_tai_khoan_id');
        if (!$taiKhoanId) {
            return redirect()->route('login');
        }

        $validator = Validator::make($request->all(), [
            'ma_otp' => ['required', 'regex:/^[0-9]{6}$/'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors(['otp_error' => 'Vui lòng nhập mã OTP hợp lệ gồm đúng 6 chữ số.']);
        }

        $otpRecord = MaOTP::where('tai_khoan_id', $taiKhoanId)
            ->where('ma_otp', trim((string) $request->input('ma_otp')))
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return back()->withErrors(['otp_error' => 'Mã OTP không chính xác, vui lòng kiểm tra và thử lại.']);
        }

        if ($otpRecord->da_su_dung) {
            return back()->withErrors(['otp_error' => 'Mã OTP này đã được sử dụng hoặc đã bị thay thế.']);
        }

        if ($otpRecord->isExpired()) {
            return back()->withErrors(['otp_error' => 'Mã OTP này đã hết thời hạn 5 phút. Vui lòng bấm gửi lại mã mới.']);
        }

        $otpRecord->update(['da_su_dung' => true]);

        $remember = (bool) $request->session()->pull('otp_pending_remember', false);
        $rememberedLogin = (string) $request->session()->pull('otp_pending_login_input', '');

        $taiKhoan = TaiKhoan::with(['vaiTros.chucNangs', 'nhanVien'])->findOrFail($taiKhoanId);

        // Thiết lập phiên xác thực Laravel kèm Remember Token bền vững nếu CSDL đã có cột remember_token
        $canPersistRememberToken = $remember && Schema::hasColumn('TaiKhoan', 'remember_token');
        Auth::login($taiKhoan, $canPersistRememberToken);

        $request->session()->forget([
            'otp_pending_tai_khoan_id',
            'otp_masked_email',
            'otp_expires_at',
        ]);
        $request->session()->regenerate();

        // Nạp toàn bộ ngữ cảnh vai trò, quyền hạn và phạm vi dữ liệu vào Session
        $taiKhoan->hydrateSessionContext($request);

        // Lưu hoặc xóa Cookie ghi nhớ tên đăng nhập (hiệu lực 30 ngày)
        if ($remember) {
            Cookie::queue('hrm_remember_username', $rememberedLogin !== '' ? $rememberedLogin : $taiKhoan->ten_tai_khoan, 60 * 24 * 30);
        } else {
            Cookie::queue(Cookie::forget('hrm_remember_username'));
        }

        $auditService->log(
            'DANG_NHAP_THANH_CONG',
            sprintf(
                'Tài khoản [%s] đăng nhập thành công qua xác thực OTP%s.',
                $taiKhoan->ten_tai_khoan,
                $remember ? ' (Có ghi nhớ đăng nhập)' : ''
            ),
            $taiKhoan->id,
            $request->ip()
        );

        $roleKeys = session('user_roles', []);

        return match (true) {
            in_array('VT_Admin', $roleKeys, true) => redirect()->route('pages.admin')
                ->with('status', 'Đăng nhập Quản trị viên thành công!'),

            in_array('VT_GiamDoc', $roleKeys, true) => redirect()->route('pages.giamdoc')
                ->with('status', 'Chào mừng Ban Giám Đốc!'),

            in_array('VT_HR', $roleKeys, true) => redirect()->route('pages.hr')
                ->with('status', 'Chào mừng bộ phận Nhân sự!'),

            in_array('VT_TruongPhong', $roleKeys, true) => redirect()->route('pages.truongphong')
                ->with('status', 'Chào mừng Trưởng phòng!'),

            default => redirect()->route('pages.nhanvien')
                ->with('status', 'Đăng nhập hệ thống thành công!'),
        };
    }

    /**
     * Gửi lại mã OTP xác thực đăng nhập mới.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function resendOtp(Request $request): RedirectResponse
    {
        $taiKhoanId = $request->session()->get('otp_pending_tai_khoan_id');
        if (!$taiKhoanId) {
            return redirect()->route('login');
        }

        $taiKhoan = TaiKhoan::with('nhanVien')->findOrFail($taiKhoanId);

        return $this->sendOtp($request, $taiKhoan);
    }

    /**
     * Ẩn một phần địa chỉ Email để hiển thị an toàn trên giao diện xác thực.
     *
     * @param  string  $email
     * @return string
     */
    public static function maskEmail(string $email): string
    {
        if (!str_contains($email, '@')) {
            return $email;
        }

        [$local, $domain] = explode('@', $email, 2);
        $len = mb_strlen($local);
        if ($len <= 2) {
            return mb_substr($local, 0, 1) . '***@' . $domain;
        }

        return mb_substr($local, 0, 2) . str_repeat('*', min(5, $len - 2)) . mb_substr($local, -1) . '@' . $domain;
    }
}
