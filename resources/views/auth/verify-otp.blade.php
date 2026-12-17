{{--
    Giao diện Xác thực Mã OTP Đăng nhập 2 Lớp qua Email.
    Hiển thị địa chỉ Email nhận mã và thời điểm hết hạn theo giờ chuẩn Việt Nam (GMT+7).
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Xác thực mã OTP - Hệ thống quản lí nhân viên LiHKh</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#ebf3fd] min-h-screen flex items-center justify-center p-4 font-sans antialiased">
    <div class="w-full max-w-md bg-white rounded-3xl shadow-[0_15px_45px_-10px_rgba(30,64,175,0.12)] border border-blue-50 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-6 text-center text-white">
            <h2 class="text-xl font-extrabold tracking-tight">Xác Thực Mã OTP Qua Email</h2>
            @if(!empty($maskedEmail))
                <p class="text-xs text-blue-100 mt-1">Đã gửi tới hộp thư: <strong>{{ $maskedEmail }}</strong></p>
            @endif
            @if(!empty($expiresAt))
                <p class="text-[11px] text-blue-200 mt-0.5">Hiệu lực đến: {{ $expiresAt }} (GMT+7)</p>
            @endif
        </div>

        <div class="p-6 sm:p-8">
            @if (session('success_message'))
                <div class="mb-4 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
                    {{ session('success_message') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 p-3.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <p class="text-sm text-slate-600 mb-5 leading-relaxed">
                Vui lòng nhập mã xác thực gồm <strong>6 chữ số</strong> đã được gửi đến Email của bạn. Mã có hiệu lực trong vòng <strong>5 phút</strong>.
            </p>

            <form action="{{ route('otp.verify') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="ma_otp" class="block text-sm font-semibold text-slate-700 mb-1.5">Mã xác thực OTP</label>
                    <input type="text" name="ma_otp" id="ma_otp" maxlength="6" inputmode="numeric" required autofocus
                           placeholder="000000"
                           class="w-full px-4 py-3 text-center text-2xl font-bold tracking-[0.5em] bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl shadow-md transition cursor-pointer">
                    Xác nhận &amp; Đăng nhập
                </button>
            </form>

            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <a href="{{ route('login') }}" class="text-slate-500 hover:text-slate-800 font-medium">&larr; Quay lại</a>
                <form action="{{ route('otp.resend') }}" method="POST">
                    @csrf
                    <button type="submit" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline cursor-pointer">
                        Gửi lại mã OTP mới
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
