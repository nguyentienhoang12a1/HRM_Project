@extends('layout.app')

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Cập nhật hồ sơ nhân viên (NS-014)</h1>
            <p class="text-sm text-outline">
                Nhân viên: <strong class="text-primary">{{ $nhanVien->ho_va_ten }} ({{ $nhanVien->ma_nhan_vien }})</strong>. Thay đổi sẽ được đối chiếu và gửi Admin phê duyệt.
            </p>
        </div>
        <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]) }}"
            class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Quay lại chi tiết
        </a>
    </div>

    @if ($pendingUpdate)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-800 text-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-[22px]">hourglass_top</span>
            <div>
                <div class="font-bold">Hồ sơ đang có yêu cầu cập nhật #{{ $pendingUpdate->id }} chờ Admin phê duyệt (E8)</div>
                <p class="mt-0.5">Gửi lúc {{ optional($pendingUpdate->ngay_tao)->format('d/m/Y H:i') }}. Hệ thống không cho phép tạo thêm yêu cầu cập nhật trùng lặp cho tới khi Admin xử lý xong.</p>
            </div>
        </div>
    @endif

    <form action="{{ route('nhan_su.review_update', $nhanVien->ma_nhan_vien) }}" method="POST" class="space-y-6">
        @csrf
        @include('nhanvien._form_fields', ['nhanVien' => $nhanVien])

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]) }}"
                class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Hủy bỏ
            </a>
            <button type="submit" {{ $pendingUpdate ? 'disabled' : '' }}
                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl {{ $pendingUpdate ? 'bg-slate-300 text-slate-500 cursor-not-allowed' : 'bg-primary-container hover:bg-primary text-on-primary cursor-pointer' }} text-sm font-bold shadow-sm">
                <span class="material-symbols-outlined text-[19px]">compare_arrows</span>
                <span>Đối chiếu thay đổi</span>
            </button>
        </div>
    </form>
</div>
@endsection
