<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\OTPController;
use App\Models\TaiKhoan;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

/**
 * Controller xử lý Đăng nhập, Ghi nhớ đăng nhập và Đăng xuất hệ thống.
 * Kết hợp xác thực mật khẩu bước 1 với xác thực mã OTP 6 chữ số qua Email ở bước 2.
 */
class LoginController extends Controller
{
    /**
     * Hiển thị giao diện đăng nhập và tự động điền tên đăng nhập nếu người dùng đã chọn Ghi nhớ đăng nhập.
     *
     * @param  Request  $request
     * @return View
     */
    public function showLoginForm(Request $request): View
    {
        $rememberedUsername = (string) $request->cookie('hrm_remember_username', '');

        return view('pages.login', compact('rememberedUsername'));
    }

    /**
     * Xử lý thông tin đăng nhập, lưu tùy chọn Ghi nhớ đăng nhập và kích hoạt gửi mã OTP qua Email.
     *
     * @param  Request        $request
     * @param  OTPController  $otpController
     * @return RedirectResponse
     */
    public function login(Request $request, OTPController $otpController): RedirectResponse
    {
        $loginInput = trim((string) ($request->input('ten_tai_khoan')
            ?? $request->input('ten_dang_nhap')
            ?? $request->input('username')
            ?? $request->input('email')));

        $passwordInput = (string) ($request->input('mat_khau')
            ?? $request->input('password'));

        $remember = $request->boolean('remember');

        // Kiểm tra dữ liệu đầu vào bắt buộc
        if ($loginInput === '' || $passwordInput === '') {
            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['login_error' => 'Dữ liệu không hợp lệ: Vui lòng nhập đầy đủ tài khoản và mật khẩu.']);
        }

        try {
            // Cho phép đăng nhập bằng Tên tài khoản, Mã nhân viên hoặc Email công vụ
            $taiKhoan = TaiKhoan::with(['nhanVien', 'vaiTros'])
                ->where(function ($query) use ($loginInput) {
                    $query->where('ten_tai_khoan', $loginInput)
                        ->orWhere('ma_nhan_vien', mb_strtoupper($loginInput))
                        ->orWhereHas('nhanVien', function ($q) use ($loginInput) {
                            $q->where('email', $loginInput);
                        });
                })
                ->first();

            if ($taiKhoan && !$taiKhoan->trang_thai) {
                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->withErrors(['login_error' => 'Tài khoản của bạn hiện đang bị tạm khóa. Vui lòng liên hệ Quản trị viên.']);
            }

            // Đối chiếu mật khẩu băm (hỗ trợ tương thích ngược nếu dữ liệu cũ chưa băm)
            $isPasswordValid = false;
            if ($taiKhoan) {
                $isPasswordValid = Hash::check($passwordInput, $taiKhoan->mat_khau)
                    || $passwordInput === $taiKhoan->mat_khau;
            }

            if (!$taiKhoan || !$isPasswordValid) {
                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->withErrors(['login_error' => 'Đăng nhập không thành công: Tên tài khoản hoặc mật khẩu không chính xác.']);
            }

            // Kiểm tra trạng thái làm việc của nhân sự gắn với tài khoản
            $trangThaiNV = mb_strtolower(trim(optional($taiKhoan->nhanVien)->trang_thai_nhan_vien ?? ''));
            if (in_array($trangThaiNV, ['nghi viec', 'nghỉ việc', 'đã nghỉ việc', 'ngừng hoạt động', 'ngung hoat dong', 'khoa', 'khóa', 'locked', 'disabled'], true)) {
                return back()
                    ->withInput($request->only('username', 'remember'))
                    ->withErrors(['login_error' => 'Tài khoản không được phép đăng nhập (Nhân sự đã nghỉ việc hoặc ngừng hoạt động).']);
            }

            // Lưu thông tin chờ xác thực OTP và trạng thái Ghi nhớ đăng nhập vào Session
            $request->session()->put([
                'otp_pending_tai_khoan_id' => $taiKhoan->id,
                'otp_pending_remember' => $remember,
                'otp_pending_login_input' => $loginInput,
            ]);

            return $otpController->sendOtp($request, $taiKhoan);
        } catch (Throwable $e) {
            Log::error('Lỗi đăng nhập hệ thống: ' . $e->getMessage());

            return back()
                ->withInput($request->only('username', 'remember'))
                ->withErrors(['login_error' => 'Không thể xử lý yêu cầu đăng nhập lúc này. Vui lòng thử lại.']);
        }
    }

    /**
     * Đăng xuất tài khoản, ghi nhận nhật ký hệ thống và hủy phiên làm việc hiện tại.
     *
     * @param  Request       $request
     * @param  AuditService  $auditService
     * @return RedirectResponse
     */
    public function logout(Request $request, AuditService $auditService): RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            $auditService->log(
                'DANG_XUAT',
                "Tài khoản [{$user->ten_tai_khoan}] đăng xuất khỏi hệ thống.",
                $user->id,
                $request->ip()
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Đã đăng xuất khỏi hệ thống an toàn.');
    }
}
