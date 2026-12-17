{{--
    Màn hình xem lại hồ sơ nhân viên mới trước khi gửi Quản trị viên phê duyệt.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-primary text-label-sm font-bold">
                Bước kiểm tra hồ sơ trước khi gửi phê duyệt
            </span>
            <h1 class="text-headline-lg font-headline-lg text-on-surface mt-2">Xem lại hồ sơ nhân viên mới</h1>
            <p class="text-body-sm text-outline">
                Vui lòng kiểm tra toàn bộ thông tin đã nhập cùng các trường tự động tính toán trước khi xác nhận gửi duyệt.
            </p>
        </div>
        <a href="javascript:history.back()"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/60 text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Quay lại chỉnh sửa</span>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 shadow-xs">
            <div class="text-label-sm font-semibold text-outline">Mã nhân viên hệ thống</div>
            <div class="text-headline-sm font-extrabold text-primary mt-1 font-data-mono">{{ $validated['ma_nhan_vien'] }}</div>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 shadow-xs">
            <div class="text-label-sm font-semibold text-outline">Tài khoản đăng nhập dự kiến</div>
            <div class="text-title-sm font-bold text-emerald-700 mt-1.5 font-data-mono">{{ $taiKhoanPreview }}</div>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 shadow-xs">
            <div class="text-label-sm font-semibold text-outline">Tuổi (Tự động tính)</div>
            <div class="text-headline-sm font-bold text-on-surface mt-1">{{ $tuoi ?? '—' }} tuổi</div>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 shadow-xs">
            <div class="text-label-sm font-semibold text-outline">Thâm niên (Tự động tính)</div>
            <div class="text-headline-sm font-bold text-on-surface mt-1">{{ $thamNien['text'] }}</div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-surface border-b border-outline-variant/20 font-bold text-on-surface text-title-md">
            Chi tiết toàn bộ dữ liệu hồ sơ đã khai báo
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2.5 text-body-md">
            @foreach($validated as $key => $value)
                @php
                    $display = match(true) {
                        is_bool($value) => $value ? 'Có' : 'Không',
                        $key === 'ma_don_vi' => $meta['don_vi'] ?? $value,
                        $key === 'ma_phong_ban' => $meta['phong_ban'] ?? $value,
                        $key === 'ma_bo_phan' => $meta['bo_phan'] ?? $value,
                        $key === 'ma_chuc_vu' => $meta['chuc_vu'] ?? $value,
                        $key === 'ma_vi_tri_cong_viec' => $meta['vi_tri'] ?? $value,
                        $key === 'ma_loai_lao_dong' => $meta['loai_lao_dong'] ?? $value,
                        $key === 'ma_trinh_do_van_hoa' => $meta['trinh_do_van_hoa'] ?? $value,
                        $key === 'ma_ngan_hang' => $meta['ngan_hang'] ?? $value,
                        default => ($value === null || $value === '') ? '—' : $value,
                    };
                @endphp
                <div class="flex justify-between gap-4 py-1.5 border-b border-outline-variant/15">
                    <span class="text-outline font-medium">{{ $fieldLabels[$key] ?? $key }}</span>
                    <span class="font-semibold text-on-surface text-right">{{ $display }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <form action="{{ route('nhan_su.store') }}" method="POST" class="flex items-center justify-end gap-3">
        @csrf
        <input type="hidden" name="from_review" value="1">
        <a href="javascript:history.back()"
            class="px-5 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/60 text-title-sm font-semibold text-on-surface hover:bg-surface-container">
            Quay lại chỉnh sửa
        </a>
        <button type="submit"
            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary text-title-sm font-bold shadow-sm cursor-pointer">
            <span class="material-symbols-outlined text-[19px]">send</span>
            <span>Xác nhận gửi phê duyệt</span>
        </button>
    </form>
</div>
@endsection
