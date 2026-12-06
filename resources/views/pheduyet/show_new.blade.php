@extends('layout.app')

@section('content')
<div class="max-w-[1150px] mx-auto p-space-lg space-y-6">
    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Xét duyệt hồ sơ nhân viên mới: {{ $hoSo->ma_nhan_vien }}</h1>
            <p class="text-sm text-outline">
                Người gửi: <strong>{{ $hoSo->nguoiTao?->nhanVien?->ho_va_ten ?? $hoSo->nguoiTao?->ten_tai_khoan }}</strong> ·
                Ngày gửi: {{ optional($hoSo->ngay_tao)->format('d/m/Y H:i') }}
            </p>
        </div>
        <a href="{{ route('phe_duyet.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700">
            &larr; Quay lại hàng đợi
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-5 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2.5 text-sm">
        @foreach($data as $key => $value)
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
                <span class="text-slate-500">{{ $fieldLabels[$key] ?? $key }}</span>
                <span class="font-semibold text-slate-800 text-right">{{ $display }}</span>
            </div>
        @endforeach
    </div>

    @if($hoSo->trang_thai === 'CHO_PHE_DUYET')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <form action="{{ route('phe_duyet.ho_so.approve', $hoSo->id) }}" method="POST"
                class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col justify-between gap-4">
                @csrf
                <div>
                    <h3 class="font-bold text-emerald-900">Phê duyệt hồ sơ nhân viên mới</h3>
                    <p class="text-xs text-emerald-700 mt-1">Ghi nhận hồ sơ chính thức vào hệ thống và tự động tạo tài khoản đăng nhập cho nhân viên.</p>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                    Xác nhận Phê duyệt
                </button>
            </form>

            <form action="{{ route('phe_duyet.ho_so.reject', $hoSo->id) }}" method="POST"
                class="bg-rose-50 border border-rose-200 rounded-2xl p-5 space-y-3">
                @csrf
                <h3 class="font-bold text-rose-900">Từ chối phê duyệt</h3>
                <textarea name="ly_do_tu_choi" rows="2" required placeholder="Nhập lý do từ chối để thông báo lại cho HR..."
                    class="w-full px-3 py-2 text-sm border border-rose-300 rounded-xl bg-white"></textarea>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold cursor-pointer">
                    Từ chối hồ sơ
                </button>
            </form>
        </div>
    @else
        <div class="p-4 rounded-xl bg-slate-100 text-sm text-slate-700">
            Trạng thái hiện tại: <strong>{{ $hoSo->trang_thai }}</strong>
            @if($hoSo->ly_do_tu_choi) · Lý do từ chối: <strong>{{ $hoSo->ly_do_tu_choi }}</strong> @endif
        </div>
    @endif
</div>
@endsection
