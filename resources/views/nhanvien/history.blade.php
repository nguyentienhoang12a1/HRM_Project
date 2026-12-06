@extends('layout.app')

@section('content')
<div class="max-w-[1150px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Lịch sử công tác &amp; thay đổi hồ sơ </h1>
            <p class="text-sm text-outline">
                Nhân viên: <strong class="text-primary">{{ $nhanVien->ho_va_ten }} ({{ $nhanVien->ma_nhan_vien }})</strong> ·
                {{ $nhanVien->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }} ·
                {{ $nhanVien->chucVu->ten_chuc_vu ?? '' }}
            </p>
        </div>
        <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]) }}"
            class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Quay lại hồ sơ
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs divide-y divide-slate-100">
        @forelse($lichSu as $item)
            <div class="p-5 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold">{{ $item->loai_thay_doi }}</span>
                        <span class="text-xs text-slate-500">
                            Thực hiện: <strong>{{ $item->nguoiThucHien?->nhanVien?->ho_va_ten ?? $item->nguoiThucHien?->ten_tai_khoan ?? 'Hệ thống' }}</strong>
                            @if($item->nguoiPheDuyet)
                                · Phê duyệt: <strong>{{ $item->nguoiPheDuyet?->nhanVien?->ho_va_ten ?? $item->nguoiPheDuyet?->ten_tai_khoan }}</strong>
                            @endif
                        </span>
                    </div>
                    <span class="text-xs font-medium text-slate-400">{{ optional($item->thoi_gian)->format('d/m/Y H:i:s') }}</span>
                </div>
                <p class="text-sm text-slate-800">{{ $item->noi_dung_thay_doi }}</p>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-slate-400">Chưa có lịch sử công tác / thay đổi nào được ghi nhận cho nhân viên này.</div>
        @endforelse
    </div>

    <div>{{ $lichSu->links() }}</div>
</div>
@endsection
