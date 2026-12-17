{{--
    Giao diện Theo dõi Hồ sơ mới & Yêu cầu cập nhật nhân sự gửi Admin phê duyệt.
    Đồng bộ theo hệ thống thiết kế mẫu (Material 3 Surface & Typography Tokens).
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1440px] mx-auto p-space-lg flex flex-col gap-space-lg">

    {{-- Thông báo thao tác thành công --}}
    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-secondary-fixed/40 border border-secondary/30 text-on-secondary-fixed text-body-md font-semibold flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
                <span>{{ session('success_message') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-outline hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    {{-- Khối tiêu đề trang & Nút điều hướng nhanh --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">pending_actions</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
                        Luồng kiểm soát phê duyệt
                    </span>
                    <span class="text-outline text-label-sm">•</span>
                    <span class="text-label-sm font-label-sm text-outline">Quản lý hồ sơ nhân sự</span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Theo dõi Hồ sơ &amp; Yêu cầu gửi Phê duyệt
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Danh sách hồ sơ nhân viên mới và yêu cầu cập nhật thông tin đã gửi lên Quản trị viên xét duyệt.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            <a href="{{ route('nhan_su.index') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Danh sách nhân viên</span>
            </a>
            <a href="{{ route('nhan_su.create') }}"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-bold shadow-xs transition-all">
                <span class="material-symbols-outlined text-[18px]">person_add</span>
                <span>Thêm nhân viên mới</span>
            </a>
        </div>
    </div>

    {{-- Bảng 1: Hồ sơ nhân viên mới chờ phê duyệt --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-4 bg-surface-container-low border-b border-outline-variant/25 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">badge</span>
                <h2 class="font-title-sm text-title-sm font-bold text-on-surface">
                    1. Hồ sơ nhân viên mới gửi phê duyệt
                </h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold">
                Tổng: {{ $hoSoMois->total() }} hồ sơ
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface border-b border-outline-variant/25 text-outline font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">Mã NV</th>
                        <th class="py-3.5 px-4 font-semibold">Họ và tên</th>
                        <th class="py-3.5 px-4 font-semibold">Email công vụ</th>
                        <th class="py-3.5 px-4 font-semibold">Thời gian gửi</th>
                        <th class="py-3.5 px-4 font-semibold">Trạng thái</th>
                        <th class="py-3.5 px-4 font-semibold">Ghi chú / Lý do từ chối</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 text-body-md text-on-surface">
                    @forelse($hoSoMois as $hs)
                        @php
                            $badge = match($hs->trang_thai) {
                                'DA_PHE_DUYET' => ['bg-emerald-50 text-emerald-700 border border-emerald-200', 'Đã phê duyệt'],
                                'BI_TU_CHOI' => ['bg-error-container text-on-error-container', 'Bị từ chối'],
                                default => ['bg-amber-50 text-amber-800 border border-amber-200', 'Chờ phê duyệt'],
                            };
                        @endphp
                        <tr class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="py-3.5 px-4 font-data-mono text-data-mono font-bold text-primary">
                                <span class="px-2 py-0.5 rounded bg-surface-container-high">{{ $hs->ma_nhan_vien }}</span>
                            </td>
                            <td class="py-3.5 px-4 font-title-sm text-title-sm font-semibold text-on-surface">
                                {{ $hs->du_lieu_ho_so['ho_va_ten'] ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 text-outline">
                                {{ $hs->du_lieu_ho_so['email'] ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4 font-data-mono text-label-md text-outline">
                                {{ optional($hs->ngay_tao)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-bold {{ $badge[0] }}">
                                    {{ $badge[1] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-body-sm {{ $hs->ly_do_tu_choi ? 'text-error font-medium' : 'text-outline' }}">
                                {{ $hs->ly_do_tu_choi ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-outline text-body-md">
                                Chưa có hồ sơ nhân viên mới nào được gửi phê duyệt.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($hoSoMois->hasPages())
            <div class="px-5 py-3 bg-surface border-t border-outline-variant/20">
                {{ $hoSoMois->links() }}
            </div>
        @endif
    </div>

    {{-- Bảng 2: Yêu cầu cập nhật thông tin nhân viên --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-4 bg-surface-container-low border-b border-outline-variant/25 flex items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-[20px]">edit_document</span>
                <h2 class="font-title-sm text-title-sm font-bold text-on-surface">
                    2. Yêu cầu cập nhật thông tin nhân viên
                </h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">
                Tổng: {{ $yeuCauCapNhats->total() }} yêu cầu
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface border-b border-outline-variant/25 text-outline font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">Mã YC</th>
                        <th class="py-3.5 px-4 font-semibold">Nhân viên</th>
                        <th class="py-3.5 px-4 font-semibold">Các trường đề xuất thay đổi</th>
                        <th class="py-3.5 px-4 font-semibold">Thời gian gửi</th>
                        <th class="py-3.5 px-4 font-semibold">Trạng thái</th>
                        <th class="py-3.5 px-4 font-semibold">Lý do từ chối</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 text-body-md text-on-surface">
                    @forelse($yeuCauCapNhats as $yc)
                        @php
                            $badge = match($yc->trang_thai) {
                                'DA_PHE_DUYET' => ['bg-emerald-50 text-emerald-700 border border-emerald-200', 'Đã phê duyệt'],
                                'BI_TU_CHOI' => ['bg-error-container text-on-error-container', 'Bị từ chối'],
                                default => ['bg-amber-50 text-amber-800 border border-amber-200', 'Chờ phê duyệt'],
                            };
                        @endphp
                        <tr class="hover:bg-surface-container-low/60 transition-colors">
                            <td class="py-3.5 px-4 font-data-mono text-data-mono font-bold text-primary">
                                #{{ $yc->id }}
                            </td>
                            <td class="py-3.5 px-4 font-title-sm text-title-sm font-semibold text-on-surface">
                                <span class="font-data-mono text-secondary">{{ $yc->ma_nhan_vien }}</span>
                                — {{ optional($yc->nhanVien)->ho_va_ten }}
                            </td>
                            <td class="py-3.5 px-4 text-body-sm text-on-surface-variant max-w-md">
                                {{ collect($yc->danh_sach_thay_doi ?? [])->pluck('label')->implode(', ') ?: '—' }}
                            </td>
                            <td class="py-3.5 px-4 font-data-mono text-label-md text-outline">
                                {{ optional($yc->ngay_tao)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-bold {{ $badge[0] }}">
                                    {{ $badge[1] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-body-sm {{ $yc->ly_do_tu_choi ? 'text-error font-medium' : 'text-outline' }}">
                                {{ $yc->ly_do_tu_choi ?? '—' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-outline text-body-md">
                                Chưa có yêu cầu cập nhật hồ sơ nhân sự nào.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($yeuCauCapNhats->hasPages())
            <div class="px-5 py-3 bg-surface border-t border-outline-variant/20">
                {{ $yeuCauCapNhats->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
