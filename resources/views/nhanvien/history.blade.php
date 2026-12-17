{{--
    Giao diện Lịch sử công tác & Thay đổi hồ sơ nhân viên.
    Hiển thị dòng thời gian các thay đổi đã được phê duyệt, điều chuyển phòng ban và trạng thái.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg flex flex-col gap-space-lg">

    {{-- Thanh tiêu đề & Thông tin tóm tắt nhân sự --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">history</span>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-data-mono text-label-sm font-bold">
                        {{ $nhanVien->ma_nhan_vien }}
                    </span>
                    <span class="text-label-sm font-label-sm text-outline">
                        {{ $nhanVien->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }}
                        @if($nhanVien->chucVu?->ten_chuc_vu)
                            • {{ $nhanVien->chucVu->ten_chuc_vu }}
                        @endif
                    </span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Lịch sử Công tác &amp; Thay đổi Hồ sơ
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Nhân sự: <strong class="text-on-surface">{{ $nhanVien->ho_va_ten }}</strong> — Nhật ký lưu vết toàn bộ biến động hồ sơ đã qua xét duyệt.
                </p>
            </div>
        </div>

        <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]) }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Quay lại hồ sơ chi tiết</span>
        </a>
    </div>

    {{-- Danh sách dòng thời gian lịch sử thay đổi --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs divide-y divide-outline-variant/20 overflow-hidden">
        @forelse($lichSu as $item)
            @php
                $typeBadge = match($item->loai_thay_doi) {
                    'TAO_MOI' => ['bg-emerald-50 text-emerald-700 border border-emerald-200', 'Khởi tạo hồ sơ'],
                    'CAP_NHAT_HO_SO' => ['bg-secondary-fixed text-on-secondary-fixed', 'Cập nhật hồ sơ'],
                    'BO_NHIEM_TRUONG_PHONG' => ['bg-amber-50 text-amber-800 border border-amber-200', 'Bổ nhiệm quản lý'],
                    'DIEU_CHUYEN_PHONG_BAN' => ['bg-primary-fixed text-primary', 'Điều chuyển đơn vị'],
                    'NGUNG_HOAT_DONG' => ['bg-error-container text-on-error-container', 'Ngừng hoạt động'],
                    default => ['bg-surface-container-high text-primary', $item->loai_thay_doi],
                };
            @endphp
            <div class="p-5 hover:bg-surface-container-low/50 transition-colors flex flex-col gap-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-bold {{ $typeBadge[0] }}">
                            {{ $typeBadge[1] }}
                        </span>
                        <span class="text-label-md text-outline">
                            Thực hiện bởi:
                            <strong class="text-on-surface">
                                {{ $item->nguoiThucHien?->nhanVien?->ho_va_ten ?? $item->nguoiThucHien?->ten_tai_khoan ?? 'Hệ thống' }}
                            </strong>
                            @if($item->nguoiPheDuyet)
                                <span class="mx-1">•</span>
                                Phê duyệt bởi:
                                <strong class="text-primary">
                                    {{ $item->nguoiPheDuyet?->nhanVien?->ho_va_ten ?? $item->nguoiPheDuyet?->ten_tai_khoan }}
                                </strong>
                            @endif
                        </span>
                    </div>
                    <span class="font-data-mono text-label-sm text-outline">
                        {{ optional($item->thoi_gian)->format('d/m/Y H:i:s') }}
                    </span>
                </div>

                <p class="text-body-md text-on-surface leading-relaxed">
                    {{ $item->noi_dung_thay_doi }}
                </p>
            </div>
        @empty
            <div class="py-12 px-6 text-center">
                <span class="material-symbols-outlined text-[40px] text-outline/50">manage_history</span>
                <p class="text-title-sm font-bold text-on-surface mt-2">Chưa có lịch sử biến động</p>
                <p class="text-body-sm text-outline mt-1">Chưa có bản ghi lịch sử công tác hoặc thay đổi hồ sơ nào cho nhân sự này.</p>
            </div>
        @endforelse
    </div>

    @if($lichSu->hasPages())
        <div>{{ $lichSu->links() }}</div>
    @endif
</div>
@endsection
