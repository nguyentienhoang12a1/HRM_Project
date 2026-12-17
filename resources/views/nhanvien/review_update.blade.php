{{--
    Màn hình đối chiếu dữ liệu trước và sau cập nhật hồ sơ nhân viên.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-800 border border-amber-200 text-label-sm font-bold">
                Đối chiếu dữ liệu trước và sau cập nhật
            </span>
            <h1 class="text-headline-lg font-headline-lg text-on-surface mt-2">
                Bảng đối chiếu thay đổi hồ sơ: {{ $nhanVien->ho_va_ten }} ({{ $nhanVien->ma_nhan_vien }})
            </h1>
            <p class="text-body-sm text-outline">
                Dữ liệu chính thức trên hệ thống sẽ được giữ nguyên cho tới khi Quản trị viên phê duyệt yêu cầu này.
            </p>
        </div>
        <a href="{{ route('nhan_su.edit', $nhanVien->ma_nhan_vien) }}"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant/60 text-title-sm font-semibold text-on-surface hover:bg-surface-container-low">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Quay lại chỉnh sửa</span>
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 shadow-xs">
            <div class="text-label-sm font-semibold text-outline">Tuổi (Tính lại tự động)</div>
            <div class="text-title-md font-bold text-on-surface mt-1">{{ $tuoiMoi ?? '—' }} tuổi</div>
        </div>
        <div class="bg-surface-container-lowest border border-outline-variant/30 rounded-xl p-4 shadow-xs">
            <div class="text-label-sm font-semibold text-outline">Thâm niên (Tính lại tự động)</div>
            <div class="text-title-md font-bold text-on-surface mt-1">{{ $thamNienMoi['text'] }}</div>
        </div>
    </div>

    <div class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <table class="w-full text-left border-collapse text-body-md">
            <thead>
                <tr class="bg-surface border-b border-outline-variant/30 text-outline text-label-sm uppercase tracking-wider font-semibold">
                    <th class="py-3.5 px-4 w-1/3">Trường thông tin thay đổi</th>
                    <th class="py-3.5 px-4 w-1/3">Giá trị hiện tại (Chính thức)</th>
                    <th class="py-3.5 px-4 w-1/3">Giá trị mới (Đề xuất)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant/15">
                @foreach($changes as $item)
                    <tr class="hover:bg-surface-container-low">
                        <td class="py-3 px-4 font-semibold text-on-surface">{{ $item['label'] }}</td>
                        <td class="py-3 px-4 text-error bg-error-container/15">{{ $item['old'] !== '' ? $item['old'] : '(Trống)' }}</td>
                        <td class="py-3 px-4 text-emerald-700 font-semibold bg-emerald-50/50">{{ $item['new'] !== '' ? $item['new'] : '(Trống)' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form action="{{ route('nhan_su.update', $nhanVien->ma_nhan_vien) }}" method="POST" class="flex items-center justify-end gap-3">
        @csrf
        @method('PUT')
        <input type="hidden" name="from_review" value="1">
        <a href="javascript:history.back()"
            class="px-5 py-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/60 text-title-sm font-semibold text-on-surface hover:bg-surface-container">
            Quay lại chỉnh sửa
        </a>
        <button type="submit"
            class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary text-title-sm font-bold shadow-sm cursor-pointer">
            <span class="material-symbols-outlined text-[19px]">send</span>
            <span>Xác nhận gửi yêu cầu cập nhật</span>
        </button>
    </form>
</div>
@endsection
