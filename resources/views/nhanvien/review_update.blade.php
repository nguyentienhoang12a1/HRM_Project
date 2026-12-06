@extends('layout.app')

@section('content')
<div class="max-w-[1100px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">Đối chiếu dữ liệu trước &amp; sau cập nhật</span>
            <h1 class="text-2xl font-bold text-on-surface mt-2">Bảng đối chiếu thay đổi hồ sơ: {{ $nhanVien->ho_va_ten }}</h1>
            <p class="text-sm text-outline">Dữ liệu chính thức sẽ được giữ nguyên cho đến khi Admin phê duyệt yêu cầu này.</p>
        </div>
        <a href="{{ route('nhan_su.edit', $nhanVien->ma_nhan_vien) }}" class="px-4 py-2 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Quay lại chỉnh sửa
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-slate-500">Tuổi (tính lại tự động)</div>
            <div class="text-base font-bold text-slate-800 mt-1">{{ $tuoiMoi ?? '—' }} tuổi</div>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl p-4">
            <div class="text-xs font-semibold text-slate-500">Thâm niên (tính lại tự động)</div>
            <div class="text-base font-bold text-slate-800 mt-1">{{ $thamNienMoi['text'] }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <th class="py-3 px-4 w-1/3">Trường thông tin thay đổi</th>
                    <th class="py-3 px-4 w-1/3">Giá trị hiện tại (Chính thức)</th>
                    <th class="py-3 px-4 w-1/3">Giá trị mới (Đề xuất)</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($changes as $item)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $item['label'] }}</td>
                        <td class="py-3 px-4 text-red-600 bg-red-50/40">{{ $item['old'] !== '' ? $item['old'] : '(Trống)' }}</td>
                        <td class="py-3 px-4 text-emerald-700 font-semibold bg-emerald-50/40">{{ $item['new'] !== '' ? $item['new'] : '(Trống)' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <form action="{{ route('nhan_su.update', $nhanVien->ma_nhan_vien) }}" method="POST" class="flex items-center justify-end gap-3">
        @csrf
        @method('PUT')
        <input type="hidden" name="from_review" value="1">
        <a href="javascript:history.back()" class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            Quay lại chỉnh sửa
        </a>
        <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold shadow-sm cursor-pointer">
            <span class="material-symbols-outlined text-[19px]">send</span>
            <span>Xác nhận gửi yêu cầu cập nhật</span>
        </button>
    </form>
</div>
@endsection
