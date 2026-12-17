{{--
    Giao diện Đặt lại Mật khẩu Mới bằng mã OTP 6 chữ số.
    Tích hợp nút Xem / Ẩn mật khẩu trực tiếp cho cả hai ô Mật khẩu mới & Xác nhận mật khẩu.
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đặt lại mật khẩu mới - Hệ thống quản lí nhân viên LiHKh</title>

    <script src="https://cdn.tailwindcss.com"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/login.css', 'resources/js/login.js'])
    @endif
</head>
<body class="min-h-screen bg-[#ebf3fd] flex items-center justify-center p-4 font-sans antialiased">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-[0_15px_45px_-10px_rgba(30,64,175,0.12)] border border-blue-50 overflow-hidden">
        <div class="bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-6 text-center text-white">
            <h1 class="text-xl font-extrabold tracking-tight">Đặt Lại Mật Khẩu Mới</h1>
            <p class="text-xs text-blue-100 mt-1">
                Xác thực mã OTP
                @if(!empty($maskedEmail))
                    gửi tới <strong>{{ $maskedEmail }}</strong>
                @endif
            </p>
            @if(!empty($expiresAt))
                <p class="text-[11px] text-blue-200 mt-0.5">Hiệu lực đến: {{ $expiresAt }} (GMT+7)</p>
            @endif
        </div>

        <div class="p-6 sm:p-8">
            @if (session('success_message'))
                <div class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 p-3.5 text-sm text-emerald-700 font-medium">
                    {{ session('success_message') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-sm text-rose-700 space-y-1">
                    @foreach ($errors->all() as $error)
                        <div class="flex items-start gap-2">
                            <span class="font-bold">•</span>
                            <span>{{ $error }}</span>
                        </div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.update') }}" method="POST" class="space-y-4" novalidate>
                @csrf

                {{-- Mã OTP 6 chữ số --}}
                <div>
                    <label for="ma_otp" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Mã xác thực OTP (6 chữ số)
                    </label>
                    <input type="text"
                           name="ma_otp"
                           id="ma_otp"
                           value="{{ old('ma_otp') }}"
                           maxlength="6"
                           inputmode="numeric"
                           placeholder="000000"
                           required
                           autofocus
                           class="w-full px-4 py-2.5 text-center text-xl font-bold tracking-[0.4em] text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                </div>

                {{-- Mật khẩu mới kèm nút Xem/Ẩn --}}
                <div>
                    <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Mật khẩu mới
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="new_password"
                               id="new_password"
                               placeholder="Nhập mật khẩu mới..."
                               required
                               class="w-full pl-4 pr-11 py-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        <button type="button" data-toggle-password="new_password" title="Hiện mật khẩu"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-blue-600 cursor-pointer">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                    <p class="text-xs text-slate-400 mt-1">
                        Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.
                    </p>
                </div>

                {{-- Xác nhận mật khẩu mới kèm nút Xem/Ẩn --}}
                <div>
                    <label for="new_password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Xác nhận mật khẩu mới
                    </label>
                    <div class="relative">
                        <input type="password"
                               name="new_password_confirmation"
                               id="new_password_confirmation"
                               placeholder="Nhập lại mật khẩu mới..."
                               required
                               class="w-full pl-4 pr-11 py-2.5 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                        <button type="button" data-toggle-password="new_password_confirmation" title="Hiện mật khẩu"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-blue-600 cursor-pointer">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold rounded-xl shadow-md transition cursor-pointer">
                    Xác nhận Đặt lại mật khẩu
                </button>
            </form>

            {{-- Gửi lại mã OTP mới --}}
            <div class="mt-5 pt-4 border-t border-slate-100 flex items-center justify-between text-xs">
                <span class="text-slate-500">Chưa nhận được mã hoặc mã hết hạn?</span>
                <form action="{{ route('password.otp.resend') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline cursor-pointer">
                        Gửi lại mã OTP
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-slate-50 px-6 py-3.5 border-t border-slate-100 text-center">
            <a href="{{ route('login') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900">
                &larr; Hủy và quay lại Đăng nhập
            </a>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const openEye = '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>';
            const closedEye = '<svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/></svg>';

            document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
                if (btn.dataset.toggleBound === '1') return;
                btn.dataset.toggleBound = '1';
                const input = document.getElementById(btn.getAttribute('data-toggle-password'));
                if (!input) return;
                btn.addEventListener('click', function () {
                    const show = input.type === 'password';
                    input.type = show ? 'text' : 'password';
                    btn.innerHTML = show ? openEye : closedEye;
                });
            });
        });
    </script>
</body>
</html>
