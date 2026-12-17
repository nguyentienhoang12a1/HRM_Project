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
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

/**
 * Controller xử lý luồng Quên mật khẩu & Đặt lại mật khẩu mới qua mã xác thực Email OTP (6 chữ số, hạn 5 phút).
 * Tuân thủ múi giờ chuẩn Việt Nam (Asia/Ho_Chi_Minh) và chính sách mật khẩu mạnh của doanh nghiệp.
 */
class ForgotPasswordController extends Controller
{
    /**
     * Hiển thị giao diện yêu cầu khôi phục mật khẩu (nhập Tên tài khoản, Mã nhân viên hoặc Email).
     *
     * @return View
     */
    public function showLinkRequestForm(): View
    {
        return view('auth.forgot-password');
    }

    /**
     * Xác minh thông tin tài khoản, khởi tạo mã OTP 6 chữ số theo giờ Việt Nam và gửi tới Email nhân sự.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function sendResetOtp(Request $request): RedirectResponse
    {
        $validator = Validator::make($request->all(), [
            'login_identifier' => ['required', 'string', 'max:150'],
        ], [
            'login_identifier.required' => 'Vui lòng nhập Tên đăng nhập, Mã nhân viên hoặc địa chỉ Email công vụ.',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $identifier = trim((string) $request->input('login_identifier'));

        // Tra cứu tài khoản theo ten_tai_khoan, ma_nhan_vien hoặc email trong bảng NhanVien
        $taiKhoan = TaiKhoan::with('nhanVien')
            ->where(function ($query) use ($identifier) {
                $query->where('ten_tai_khoan', $identifier)
                    ->orWhere('ma_nhan_vien', mb_strtoupper($identifier))
                    ->orWhereHas('nhanVien', function ($q) use ($identifier) {
                        $q->where('email', $identifier);
                    });
            })
            ->first();

        if (!$taiKhoan) {
            return back()
                ->withInput()
                ->withErrors(['forgot_error' => 'Không tìm thấy tài khoản nào khớp với Tên đăng nhập / Mã NV / Email bạn vừa nhập.']);
        }

        if (!$taiKhoan->trang_thai) {
            return back()
                ->withInput()
                ->withErrors(['forgot_error' => 'Tài khoản này hiện đang bị tạm khóa, không thể tự đặt lại mật khẩu. Vui lòng liên hệ Quản trị viên.']);
        }

        $nhanVien = $taiKhoan->nhanVien;
        $trangThaiNV = mb_strtolower(trim((string) optional($nhanVien)->trang_thai_nhan_vien));
        if (in_array($trangThaiNV, ['nghi viec', 'nghỉ việc', 'đã nghỉ việc', 'ngừng hoạt động', 'ngung hoat dong'], true)) {
            return back()
                ->withInput()
                ->withErrors(['forgot_error' => 'Hồ sơ nhân sự gắn với tài khoản này đã ngừng hoạt động.']);
        }

        $email = $nhanVien ? trim((string) $nhanVien->email) : '';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return back()
                ->withInput()
                ->withErrors(['forgot_error' => 'Hồ sơ nhân sự chưa có địa chỉ Email hợp lệ để nhận mã xác thực OTP.']);
        }

        // Hủy hiệu lực các mã OTP cũ chưa sử dụng của tài khoản này
        MaOTP::where('tai_khoan_id', $taiKhoan->id)
            ->where('da_su_dung', false)
            ->update(['da_su_dung' => true]);

        // Sinh mã OTP 6 chữ số có hiệu lực 5 phút theo giờ chuẩn Việt Nam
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
            'password_reset_tai_khoan_id' => $taiKhoan->id,
            'password_reset_masked_email' => OTPController::maskEmail($email),
            'password_reset_expires_at' => $expiresAt->format('H:i:s d/m/Y'),
        ]);

        try {
            Mail::to($email)->send(new OtpMail($otpCode, $nhanVien->ho_va_ten));

            return redirect()->route('password.reset.form')
                ->with('success_message', 'Mã xác thực OTP 6 chữ số đã được gửi tới Email của bạn.');
        } catch (Throwable $e) {
            Log::error('Lỗi gửi Email OTP khôi phục mật khẩu: ' . $e->getMessage());

            return redirect()->route('password.reset.form')
                ->withErrors(['otp_error' => 'Không thể gửi mã OTP qua Email lúc này. Vui lòng thử lại sau.']);
        }
    }

    /**
     * Hiển thị giao diện nhập mã OTP và thiết lập mật khẩu mới.
     *
     * @param  Request  $request
     * @return View|RedirectResponse
     */
    public function showResetForm(Request $request): View|RedirectResponse
    {
        if (!$request->session()->has('password_reset_tai_khoan_id')) {
            return redirect()->route('password.request');
        }

        $maskedEmail = $request->session()->get('password_reset_masked_email', '');
        $expiresAt = $request->session()->get('password_reset_expires_at', '');

        return view('auth.reset-password', compact('maskedEmail', 'expiresAt'));
    }

    /**
     * Xác thực mã OTP, kiểm tra chính sách bảo mật mật khẩu mới và cập nhật vào cơ sở dữ liệu.
     *
     * @param  Request       $request
     * @param  AuditService  $auditService
     * @return RedirectResponse
     */
    public function resetPassword(Request $request, AuditService $auditService): RedirectResponse
    {
        $taiKhoanId = $request->session()->get('password_reset_tai_khoan_id');
        if (!$taiKhoanId) {
            return redirect()->route('password.request');
        }

        $otpValidator = Validator::make($request->all(), [
            'ma_otp' => ['required', 'regex:/^[0-9]{6}$/'],
        ]);

        if ($otpValidator->fails()) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['otp_error' => 'Vui lòng nhập mã OTP hợp lệ gồm đúng 6 chữ số.']);
        }

        if (!$request->filled('new_password') || !$request->filled('new_password_confirmation')) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['password_error' => 'Vui lòng nhập đầy đủ mật khẩu mới và xác nhận mật khẩu mới.']);
        }

        $otpRecord = MaOTP::where('tai_khoan_id', $taiKhoanId)
            ->where('ma_otp', trim((string) $request->input('ma_otp')))
            ->latest('id')
            ->first();

        if (!$otpRecord) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['otp_error' => 'Mã OTP không chính xác, vui lòng kiểm tra lại.']);
        }

        if ($otpRecord->da_su_dung) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['otp_error' => 'Mã OTP này đã được sử dụng hoặc đã bị thay thế.']);
        }

        if ($otpRecord->isExpired()) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['otp_error' => 'Mã OTP này đã hết hạn sử dụng (quá 5 phút). Vui lòng gửi lại mã mới.']);
        }

        $newPassword = (string) $request->input('new_password');
        $policyPattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/';

        if (!preg_match($policyPattern, $newPassword)) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['password_error' => 'Mật khẩu mới phải từ 8 ký tự trở lên, bao gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.']);
        }

        if ($newPassword !== (string) $request->input('new_password_confirmation')) {
            return back()->withInput($request->only('ma_otp'))
                ->withErrors(['password_error' => 'Mật khẩu xác nhận không trùng khớp với mật khẩu mới.']);
        }

        try {
            $taiKhoan = TaiKhoan::findOrFail($taiKhoanId);

            $otpRecord->update(['da_su_dung' => true]);
            $updatePayload = ['mat_khau' => Hash::make($newPassword)];
            if (Schema::hasColumn('TaiKhoan', 'remember_token')) {
                $updatePayload['remember_token'] = Str::random(60);
            }
            $taiKhoan->update($updatePayload);

            $auditService->log(
                'KHOI_PHUC_MAT_KHAU',
                "Tài khoản [{$taiKhoan->ten_tai_khoan}] đã đặt lại mật khẩu mới thành công qua xác thực Email OTP.",
                $taiKhoan->id,
                $request->ip()
            );

            $request->session()->forget([
                'password_reset_tai_khoan_id',
                'password_reset_masked_email',
                'password_reset_expires_at',
            ]);

            return redirect()->route('login')
                ->with('status', 'Đặt lại mật khẩu thành công! Vui lòng đăng nhập bằng mật khẩu mới.');
        } catch (Throwable $e) {
            Log::error('Lỗi đặt lại mật khẩu: ' . $e->getMessage());

            return back()->withErrors(['password_error' => 'Không thể đặt lại mật khẩu do lỗi hệ thống. Vui lòng thử lại.']);
        }
    }

    /**
     * Gửi lại mã OTP khôi phục mật khẩu mới vào Email của nhân sự.
     *
     * @param  Request  $request
     * @return RedirectResponse
     */
    public function resendResetOtp(Request $request): RedirectResponse
    {
        $taiKhoanId = $request->session()->get('password_reset_tai_khoan_id');
        if (!$taiKhoanId) {
            return redirect()->route('password.request');
        }

        $taiKhoan = TaiKhoan::with('nhanVien')->findOrFail($taiKhoanId);
        $request->merge(['login_identifier' => $taiKhoan->ten_tai_khoan]);

        return $this->sendResetOtp($request);
    }
}
