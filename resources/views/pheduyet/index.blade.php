{{--
    Giao diện Trung tâm Phê duyệt Hồ sơ Nhân sự dành riêng cho Quản trị viên (Admin).
    Tuân thủ nguyên tắc phân tách nhiệm vụ: Admin chỉ xét duyệt hồ sơ mới & yêu cầu cập nhật.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1440px] mx-auto p-space-lg flex flex-col gap-space-lg">

    {{-- Thông báo kết quả xử lý phê duyệt / từ chối --}}
    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-secondary-fixed/40 border border-secondary/30 text-on-secondary-fixed text-body-md font-semibold flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-secondary text-[20px]">verified</span>
                <span>{{ session('success_message') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-outline hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-error-container/50 border border-error/30 text-on-error-container text-body-md font-medium flex items-center gap-2.5">
            <span class="material-symbols-outlined text-error text-[20px]">error</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Header Trung tâm phê duyệt & Bộ lọc trạng thái --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">fact_check</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider font-bold">
                        Thẩm quyền Quản trị viên
                    </span>
                    <span class="text-outline text-label-sm">•</span>
                    <span class="text-label-sm font-label-sm text-outline">Kiểm soát dữ liệu nhân sự</span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Trung tâm Phê duyệt Hồ sơ Nhân sự
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Xem xét, đối chiếu và phê duyệt hoặc từ chối hồ sơ nhân viên mới cùng các yêu cầu chỉnh sửa thông tin.
                </p>
            </div>
        </div>

        <form action="{{ route('phe_duyet.index') }}" method="GET" class="flex items-center gap-2.5">
            <label for="filter-trang-thai" class="text-label-md font-semibold text-outline">Trạng thái:</label>
            <select id="filter-trang-thai" name="trang_thai" onchange="this.form.submit()"
                class="px-3.5 py-2 rounded-xl border border-outline-variant/50 bg-surface-container-lowest text-body-md font-semibold text-on-surface focus:outline-none focus:border-primary cursor-pointer">
                <option value="CHO_PHE_DUYET" @selected($statusFilter === 'CHO_PHE_DUYET')>Chờ phê duyệt</option>
                <option value="DA_PHE_DUYET" @selected($statusFilter === 'DA_PHE_DUYET')>Đã phê duyệt</option>
                <option value="BI_TU_CHOI" @selected($statusFilter === 'BI_TU_CHOI')>Bị từ chối</option>
                <option value="ALL" @selected($statusFilter === 'ALL')>Tất cả trạng thái</option>
            </select>
        </form>
    </div>

    {{-- Dải 4 thẻ KPI tổng quan hàng đợi phê duyệt --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-space-md">
        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Hồ sơ mới chờ duyệt</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-amber-600 mt-1">{{ $counts['ho_so_cho_duyet'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">person_add</span>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Yêu cầu cập nhật chờ duyệt</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-secondary mt-1">{{ $counts['cap_nhat_cho_duyet'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-secondary-fixed/60 text-secondary flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">published_with_changes</span>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Đã phê duyệt</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-emerald-600 mt-1">{{ $counts['da_duyet'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">task_alt</span>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Đã từ chối</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-error mt-1">{{ $counts['bi_tu_choi'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-error-container/60 text-error flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">cancel</span>
            </div>
        </div>
    </div>

    {{-- Bảng 1: Hồ sơ nhân viên mới --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-4 bg-surface-container-low border-b border-outline-variant/25 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">how_to_reg</span>
                <h2 class="font-title-sm text-title-sm font-bold text-on-surface">
                    1. Hồ sơ nhân viên mới chờ xét duyệt
                </h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold">
                {{ $hoSoMois->total() }} bản ghi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface border-b border-outline-variant/25 text-outline font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">Mã NV</th>
                        <th class="py-3.5 px-4 font-semibold">Họ và tên</th>
                        <th class="py-3.5 px-4 font-semibold">Người lập hồ sơ</th>
                        <th class="py-3.5 px-4 font-semibold">Thời gian gửi</th>
                        <th class="py-3.5 px-4 font-semibold">Trạng thái</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Thao tác</th>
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
                            <td class="py-3.5 px-4 text-on-surface-variant">
                                {{ $hs->nguoiTao?->nhanVien?->ho_va_ten ?? $hs->nguoiTao?->ten_tai_khoan ?? 'Chuyên viên Nhân sự' }}
                            </td>
                            <td class="py-3.5 px-4 font-data-mono text-label-md text-outline">
                                {{ optional($hs->ngay_tao)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-bold {{ $badge[0] }}">
                                    {{ $badge[1] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('phe_duyet.ho_so.show', $hs->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-primary-container hover:bg-primary text-on-primary text-label-sm font-label-sm font-bold shadow-2xs transition-all">
                                    <span class="material-symbols-outlined text-[16px]">visibility</span>
                                    <span>Xem &amp; Xử lý</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-outline text-body-md">
                                Không có hồ sơ nhân viên mới nào trong danh sách lọc hiện tại.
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
        <div class="px-5 py-4 bg-surface-container-low border-b border-outline-variant/25 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-secondary text-[20px]">difference</span>
                <h2 class="font-title-sm text-title-sm font-bold text-on-surface">
                    2. Yêu cầu cập nhật thông tin nhân viên
                </h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">
                {{ $yeuCauCapNhats->total() }} bản ghi
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface border-b border-outline-variant/25 text-outline font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">Mã YC</th>
                        <th class="py-3.5 px-4 font-semibold">Nhân viên</th>
                        <th class="py-3.5 px-4 font-semibold">Quy mô thay đổi</th>
                        <th class="py-3.5 px-4 font-semibold">Người đề xuất</th>
                        <th class="py-3.5 px-4 font-semibold">Trạng thái</th>
                        <th class="py-3.5 px-4 font-semibold text-right">Thao tác</th>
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
                            <td class="py-3.5 px-4 text-on-surface-variant">
                                <span class="px-2 py-0.5 rounded bg-surface-container text-label-sm font-bold text-primary">
                                    {{ count($yc->danh_sach_thay_doi ?? []) }} trường thông tin
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-on-surface-variant">
                                {{ $yc->nguoiTao?->nhanVien?->ho_va_ten ?? $yc->nguoiTao?->ten_tai_khoan ?? '—' }}
                            </td>
                            <td class="py-3.5 px-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-bold {{ $badge[0] }}">
                                    {{ $badge[1] }}
                                </span>
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('phe_duyet.cap_nhat.show', $yc->id) }}"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-primary-container hover:bg-primary text-on-primary text-label-sm font-label-sm font-bold shadow-2xs transition-all">
                                    <span class="material-symbols-outlined text-[16px]">compare_arrows</span>
                                    <span>Đối chiếu &amp; Duyệt</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-outline text-body-md">
                                Không có yêu cầu cập nhật thông tin nào trong danh sách lọc hiện tại.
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
