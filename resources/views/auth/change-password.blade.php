{{--
    Giao diện Đổi mật khẩu cá nhân sau khi đăng nhập.
    Đồng bộ token giao diện mẫu Material 3 và tích hợp nút Xem / Ẩn mật khẩu cho cả 3 trường.
--}}
@extends('layout.app')

@section('content')
<div class="p-space-lg max-w-xl mx-auto">
    <div class="bg-surface-container-lowest rounded-2xl shadow-xs border border-outline-variant/30 overflow-hidden">
        <div class="bg-primary-container px-6 py-4 flex items-center gap-3 text-on-primary">
            <span class="material-symbols-outlined text-[22px]">lock_reset</span>
            <div>
                <h1 class="font-title-md text-title-md font-bold">Đổi mật khẩu cá nhân</h1>
                <p class="text-label-sm text-primary-fixed">Cập nhật mật khẩu bảo mật định kỳ cho tài khoản của bạn</p>
            </div>
        </div>

        <div class="p-6 space-y-5">
            @if (session('success_message'))
                <div class="p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-body-sm font-semibold">
                    {{ session('success_message') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="p-3.5 rounded-xl bg-error-container/50 border border-error/30 text-on-error-container text-body-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <div>• {{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('password.change.submit') }}" method="POST" class="space-y-4" novalidate>
                @csrf
                <div>
                    <label for="current_password" class="block text-label-md font-semibold text-on-surface mb-1.5">Mật khẩu hiện tại</label>
                    <div class="relative">
                        <input type="password" id="current_password" name="current_password" required
                               class="w-full pl-3.5 pr-10 py-2.5 text-body-md border border-outline-variant/50 rounded-xl bg-surface-container-low focus:bg-surface-container-lowest focus:outline-none focus:border-primary">
                        <button type="button" onclick="toggleChangePwd('current_password', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-primary cursor-pointer" title="Hiện mật khẩu">
                            <span class="material-symbols-outlined text-[19px]">visibility_off</span>
                        </button>
                    </div>
                </div>

                <div>
                    <label for="change_new_password" class="block text-label-md font-semibold text-on-surface mb-1.5">Mật khẩu mới</label>
                    <div class="relative">
                        <input type="password" id="change_new_password" name="new_password" required
                               class="w-full pl-3.5 pr-10 py-2.5 text-body-md border border-outline-variant/50 rounded-xl bg-surface-container-low focus:bg-surface-container-lowest focus:outline-none focus:border-primary">
                        <button type="button" onclick="toggleChangePwd('change_new_password', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-primary cursor-pointer" title="Hiện mật khẩu">
                            <span class="material-symbols-outlined text-[19px]">visibility_off</span>
                        </button>
                    </div>
                    <p class="text-label-sm text-outline mt-1">Tối thiểu 8 ký tự, gồm chữ hoa, chữ thường, chữ số và ký tự đặc biệt.</p>
                </div>

                <div>
                    <label for="change_new_password_confirmation" class="block text-label-md font-semibold text-on-surface mb-1.5">Xác nhận mật khẩu mới</label>
                    <div class="relative">
                        <input type="password" id="change_new_password_confirmation" name="new_password_confirmation" required
                               class="w-full pl-3.5 pr-10 py-2.5 text-body-md border border-outline-variant/50 rounded-xl bg-surface-container-low focus:bg-surface-container-lowest focus:outline-none focus:border-primary">
                        <button type="button" onclick="toggleChangePwd('change_new_password_confirmation', this)"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-outline hover:text-primary cursor-pointer" title="Hiện mật khẩu">
                            <span class="material-symbols-outlined text-[19px]">visibility_off</span>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full py-2.5 px-4 bg-primary-container hover:bg-primary text-on-primary text-label-md font-bold rounded-xl shadow-xs transition cursor-pointer">
                    Xác nhận đổi mật khẩu
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleChangePwd(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const icon = btn.querySelector('.material-symbols-outlined');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        if (icon) icon.textContent = show ? 'visibility' : 'visibility_off';
        btn.title = show ? 'Ẩn mật khẩu' : 'Hiện mật khẩu';
    }
</script>
@endsection
