@extends('layout.app')

@section('content')
<div class="max-w-[1100px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">Bước xem lại trước khi gửi duyệt</span>
            <h1 class="text-2xl font-bold text-on-surface mt-2">Xem lại hồ sơ nhân viên mới</h1>
            <p class="text-sm text-outline">Kiểm tra toàn bộ thông tin đã nhập, tuổi/thâm niên tự động tính và tài khoản đăng nhập sẽ được cấp.</p>
        </div>
        <a href="javascript:history.back()" class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Quay lại chỉnh sửa
        </a>
    </div>

    <!-- Thông tin tự động sinh -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-blue-700">Mã nhân viên</div>
            <div class="text-lg font-extrabold text-blue-900 mt-1">{{ $validated['ma_nhan_vien'] }}</div>
        </div>
        <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-emerald-700">Tài khoản đăng nhập dự kiến</div>
            <div class="text-sm font-extrabold text-emerald-900 mt-1">{{ $taiKhoanPreview }}</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-slate-500">Tuổi (tự động)</div>
            <div class="text-lg font-bold text-slate-800 mt-1">{{ $tuoi ?? '—' }} tuổi</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-slate-500">Thâm niên (tự động)</div>
            <div class="text-lg font-bold text-slate-800 mt-1">{{ $thamNien['text'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-bold text-slate-800 text-sm">
            Chi tiết toàn bộ dữ liệu hồ sơ
        </div>
        <div class="p-5 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-3 text-sm">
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
                <div class="flex justify-between gap-4 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500 font-medium">{{ $fieldLabels[$key] ?? $key }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $display }}</span>
                </div>
            @endforeach
        </div>
    </div>

    <form action="{{ route('nhan_su.store') }}" method="POST" class="flex items-center justify-end gap-3">
        @csrf
        <input type="hidden" name="from_review" value="1">
        <a href="javascript:history.back()" class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Quay lại chỉnh sửa
        </a>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm cursor-pointer">
            <span class="material-symbols-outlined text-[19px]">send</span>
            <span>Xác nhận gửi Admin phê duyệt</span>
        </button>
    </form>
</div>
@endsection
