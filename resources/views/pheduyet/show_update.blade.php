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
            <h1 class="text-2xl font-bold text-on-surface">Xét duyệt yêu cầu cập nhật #{{ $yeuCau->id }} ({{ $yeuCau->ma_nhan_vien }})</h1>
            <p class="text-sm text-outline">
                Nhân viên: <strong>{{ optional($yeuCau->nhanVien)->ho_va_ten }}</strong> ·
                Người gửi: <strong>{{ $yeuCau->nguoiTao?->nhanVien?->ho_va_ten ?? $yeuCau->nguoiTao?->ten_tai_khoan }}</strong> ·
                Ngày gửi: {{ optional($yeuCau->ngay_tao)->format('d/m/Y H:i') }}
            </p>
        </div>
        <a href="{{ route('phe_duyet.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700">
            &larr; Quay lại hàng đợi
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <table class="w-full text-left border-collapse text-sm">
            <thead>
                <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                    <th class="py-3 px-4 w-1/3">Trường thông tin</th>
                    <th class="py-3 px-4 w-1/3">Giá trị hiện tại</th>
                    <th class="py-3 px-4 w-1/3">Giá trị đề xuất cập nhật</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach(($yeuCau->danh_sach_thay_doi ?? []) as $item)
                    <tr>
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $item['label'] ?? $item['field'] }}</td>
                        <td class="py-3 px-4 text-red-600 bg-red-50/40">{{ ($item['old'] ?? '') !== '' ? $item['old'] : '(Trống)' }}</td>
                        <td class="py-3 px-4 text-emerald-700 font-semibold bg-emerald-50/40">{{ ($item['new'] ?? '') !== '' ? $item['new'] : '(Trống)' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($yeuCau->trang_thai === 'CHO_PHE_DUYET')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <form action="{{ route('phe_duyet.cap_nhat.approve', $yeuCau->id) }}" method="POST"
                class="bg-emerald-50 border border-emerald-200 rounded-2xl p-5 flex flex-col justify-between gap-4">
                @csrf
                <div>
                    <h3 class="font-bold text-emerald-900">Phê duyệt cập nhật hồ sơ</h3>
                    <p class="text-xs text-emerald-700 mt-1">Áp dụng dữ liệu mới vào hồ sơ chính thức và lưu lịch sử thay đổi (LichSuThayDoiNhanVien).</p>
                </div>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                    Xác nhận Phê duyệt
                </button>
            </form>

            <form action="{{ route('phe_duyet.cap_nhat.reject', $yeuCau->id) }}" method="POST"
                class="bg-rose-50 border border-rose-200 rounded-2xl p-5 space-y-3">
                @csrf
                <h3 class="font-bold text-rose-900">Từ chối cập nhật</h3>
                <textarea name="ly_do_tu_choi" rows="2" required placeholder="Nhập lý do từ chối cập nhật..."
                    class="w-full px-3 py-2 text-sm border border-rose-300 rounded-xl bg-white"></textarea>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-sm font-bold cursor-pointer">
                    Từ chối yêu cầu
                </button>
            </form>
        </div>
    @else
        <div class="p-4 rounded-xl bg-slate-100 text-sm text-slate-700">
            Trạng thái hiện tại: <strong>{{ $yeuCau->trang_thai }}</strong>
            @if($yeuCau->ly_do_tu_choi) · Lý do từ chối: <strong>{{ $yeuCau->ly_do_tu_choi }}</strong> @endif
        </div>
    @endif
</div>
@endsection
