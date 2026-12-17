{{--
    Giao diện Đối chiếu & Xét duyệt yêu cầu cập nhật thông tin nhân viên dành cho Quản trị viên (Admin).
    Hiển thị bảng so sánh trực quan Giá trị hiện tại vs Giá trị đề xuất cập nhật.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg flex flex-col gap-space-lg">

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-error-container/50 border border-error/30 text-on-error-container text-body-md font-medium flex items-center gap-2.5">
            <span class="material-symbols-outlined text-error text-[20px]">error</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Khối tiêu đề yêu cầu cập nhật --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">compare_arrows</span>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-data-mono text-label-sm font-bold">
                        Yêu cầu #{{ $yeuCau->id }} • {{ $yeuCau->ma_nhan_vien }}
                    </span>
                    <span class="text-label-sm font-label-sm text-outline">
                        Người gửi: <strong class="text-on-surface">{{ $yeuCau->nguoiTao?->nhanVien?->ho_va_ten ?? $yeuCau->nguoiTao?->ten_tai_khoan }}</strong>
                        • {{ optional($yeuCau->ngay_tao)->format('d/m/Y H:i') }}
                    </span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Đối chiếu &amp; Xét duyệt Cập nhật Hồ sơ
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Nhân sự được đề xuất thay đổi: <strong class="text-on-surface">{{ optional($yeuCau->nhanVien)->ho_va_ten }}</strong>
                </p>
            </div>
        </div>

        <a href="{{ route('phe_duyet.index') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Quay lại hàng đợi</span>
        </a>
    </div>

    {{-- Bảng so sánh Giá trị cũ vs Giá trị mới --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-surface-container-low border-b border-outline-variant/25 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-[20px]">difference</span>
                <h2 class="font-title-sm text-title-sm font-bold text-on-surface">Bảng đối chiếu chi tiết các trường thay đổi</h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">
                {{ count($yeuCau->danh_sach_thay_doi ?? []) }} trường thay đổi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface border-b border-outline-variant/25 text-outline font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-5 w-1/3 font-semibold">Trường thông tin</th>
                        <th class="py-3.5 px-5 w-1/3 font-semibold">Giá trị hiện tại</th>
                        <th class="py-3.5 px-5 w-1/3 font-semibold">Giá trị đề xuất mới</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 text-body-md">
                    @foreach(($yeuCau->danh_sach_thay_doi ?? []) as $item)
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-3.5 px-5 font-title-sm text-title-sm font-semibold text-on-surface">
                                {{ $item['label'] ?? $item['field'] }}
                            </td>
                            <td class="py-3.5 px-5 text-error bg-error-container/15 font-medium">
                                {{ ($item['old'] ?? '') !== '' ? $item['old'] : '(Trống)' }}
                            </td>
                            <td class="py-3.5 px-5 text-emerald-700 bg-emerald-50/50 font-semibold">
                                {{ ($item['new'] ?? '') !== '' ? $item['new'] : '(Trống)' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Khu vực ra quyết định Phê duyệt hoặc Từ chối --}}
    @if($yeuCau->trang_thai === 'CHO_PHE_DUYET')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <form action="{{ route('phe_duyet.cap_nhat.approve', $yeuCau->id) }}" method="POST"
                class="bg-surface-container-lowest border border-emerald-300 rounded-2xl p-6 shadow-xs flex flex-col justify-between gap-4">
                @csrf
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">verified</span>
                    </div>
                    <div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Phê duyệt cập nhật hồ sơ</h3>
                        <p class="text-body-sm text-outline mt-1">
                            Áp dụng các giá trị mới vào hồ sơ nhân sự chính thức, đồng thời ghi vết vào bảng lịch sử thay đổi nhân viên và gửi thông báo phản hồi.
                        </p>
                    </div>
                </div>
                <button type="submit"
                    class="w-full py-2.5 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-label-md text-label-md font-bold shadow-xs transition-colors cursor-pointer flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    <span>Xác nhận Phê duyệt Cập nhật</span>
                </button>
            </form>

            <form action="{{ route('phe_duyet.cap_nhat.reject', $yeuCau->id) }}" method="POST"
                class="bg-surface-container-lowest border border-error/30 rounded-2xl p-6 shadow-xs flex flex-col justify-between gap-3">
                @csrf
                <div class="space-y-2.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">cancel</span>
                        </div>
                        <div>
                            <h3 class="font-title-md text-title-md font-bold text-on-surface">Từ chối yêu cầu cập nhật</h3>
                            <p class="text-body-sm text-outline">Giữ nguyên hồ sơ gốc và phản hồi lý do từ chối cho người gửi yêu cầu.</p>
                        </div>
                    </div>
                    <textarea name="ly_do_tu_choi" rows="2" required placeholder="Nhập lý do từ chối cập nhật..."
                        class="w-full px-3.5 py-2.5 text-body-md border border-outline-variant/60 rounded-xl bg-surface-container-low focus:bg-surface-container-lowest focus:outline-none focus:border-error"></textarea>
                </div>
                <button type="submit"
                    class="w-full py-2.5 px-5 rounded-xl bg-error hover:opacity-95 text-on-error font-label-md text-label-md font-bold shadow-xs transition-opacity cursor-pointer flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">block</span>
                    <span>Từ chối Yêu cầu</span>
                </button>
            </form>
        </div>
    @else
        <div class="p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-body-md text-on-surface flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-[22px]">info</span>
            <div>
                Trạng thái xử lý yêu cầu: <strong>{{ $yeuCau->trang_thai }}</strong>
                @if($yeuCau->ly_do_tu_choi)
                    <span class="mx-1.5">•</span> Lý do từ chối: <strong class="text-error">{{ $yeuCau->ly_do_tu_choi }}</strong>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
