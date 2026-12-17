{{--
    Giao diện Yêu cầu Khôi phục Mật khẩu (Quên mật khẩu).
    Đồng bộ màu sắc thương hiệu LiHKh với trang Đăng nhập, gửi mã OTP 6 số theo giờ chuẩn Việt Nam.
--}}
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Quên mật khẩu - Hệ thống quản lí nhân viên LiHKh</title>

    <script src="https://cdn.tailwindcss.com"></script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/login.css', 'resources/js/login.js'])
    @endif
</head>
<body class="min-h-screen bg-[#ebf3fd] flex items-center justify-center p-4 font-sans antialiased">

    <div class="w-full max-w-md bg-white rounded-3xl shadow-[0_15px_45px_-10px_rgba(30,64,175,0.12)] border border-blue-50 overflow-hidden">
        {{-- Khối tiêu đề thương hiệu --}}
        <div class="bg-gradient-to-r from-blue-700 to-blue-600 px-6 py-6 text-center text-white">
            <div class="w-12 h-12 rounded-2xl bg-white/15 mx-auto mb-3 flex items-center justify-center">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
                </svg>
            </div>
            <h1 class="text-xl font-extrabold tracking-tight">Khôi Phục Mật Khẩu</h1>
            <p class="text-xs text-blue-100 mt-1">Nhận mã xác thực OTP 6 chữ số qua Email công vụ</p>
        </div>

        <div class="p-6 sm:p-8">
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

            <p class="text-sm text-slate-600 mb-5 leading-relaxed">
                Nhập <strong>Tên đăng nhập</strong>, <strong>Mã nhân viên</strong> hoặc <strong>Email công vụ</strong> của bạn. Hệ thống sẽ tạo mã OTP gồm 6 chữ số (hiệu lực 5 phút theo giờ Việt Nam) gửi về hộp thư của bạn.
            </p>

            <form action="{{ route('password.email') }}" method="POST" class="space-y-5" novalidate>
                @csrf

                <div>
                    <label for="login_identifier" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tên đăng nhập / Mã NV / Email
                    </label>
                    <input type="text"
                           name="login_identifier"
                           id="login_identifier"
                           value="{{ old('login_identifier') }}"
                           placeholder="VD: hoanghr@vnpt.vn hoặc VNPT0002..."
                           required
                           autofocus
                           class="w-full px-4 py-3 text-sm text-slate-800 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600 transition">
                </div>

                <button type="submit"
                        class="w-full py-3 px-4 bg-blue-600 hover:bg-blue-700 active:bg-blue-800 text-white text-sm font-semibold rounded-xl shadow-md transition cursor-pointer">
                    Gửi mã xác thực OTP
                </button>
            </form>
        </div>

        <div class="bg-slate-50 px-6 py-4 border-t border-slate-100 flex items-center justify-between text-xs">
            <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-700 hover:underline">
                &larr; Quay lại Đăng nhập
            </a>
            <span class="text-slate-400">© {{ now('Asia/Ho_Chi_Minh')->format('Y') }} LiHKh</span>
        </div>
    </div>

</body>
</html>
