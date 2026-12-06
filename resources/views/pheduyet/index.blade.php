@extends('layout.app')

@section('content')
<div class="max-w-[1360px] mx-auto p-space-lg space-y-6">
    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
            {{ session('success_message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Trung tâm Phê duyệt Hồ sơ Nhân sự</h1>
            <p class="text-sm text-outline">Admin xem xét và phê duyệt hoặc từ chối hồ sơ nhân viên mới và yêu cầu cập nhật.</p>
        </div>
        <form action="{{ route('phe_duyet.index') }}" method="GET" class="flex items-center gap-2">
            <select name="trang_thai" onchange="this.form.submit()" class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm font-semibold bg-white">
                <option value="CHO_PHE_DUYET" @selected($statusFilter === 'CHO_PHE_DUYET')>Chờ phê duyệt</option>
                <option value="DA_PHE_DUYET" @selected($statusFilter === 'DA_PHE_DUYET')>Đã phê duyệt</option>
                <option value="BI_TU_CHOI" @selected($statusFilter === 'BI_TU_CHOI')>Bị từ chối</option>
                <option value="ALL" @selected($statusFilter === 'ALL')>Tất cả trạng thái</option>
            </select>
        </form>
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Hồ sơ mới chờ duyệt</div>
            <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $counts['ho_so_cho_duyet'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Yêu cầu cập nhật chờ duyệt</div>
            <div class="text-2xl font-extrabold text-blue-600 mt-1">{{ $counts['cap_nhat_cho_duyet'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Đã phê duyệt</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $counts['da_duyet'] }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Đã từ chối</div>
            <div class="text-2xl font-extrabold text-rose-600 mt-1">{{ $counts['bi_tu_choi'] }}</div>
        </div>
    </div>

    <!-- Danh sách 1: Hồ sơ mới -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-bold text-slate-800 text-sm">
            1. Hồ sơ nhân viên mới 
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                        <th class="py-3 px-4">Mã NV</th>
                        <th class="py-3 px-4">Họ và tên</th>
                        <th class="py-3 px-4">Người tạo (HR)</th>
                        <th class="py-3 px-4">Ngày gửi</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($hoSoMois as $hs)
                        @php
                            $badge = match($hs->trang_thai) {
                                'DA_PHE_DUYET' => ['bg-emerald-50 text-emerald-700', 'Đã phê duyệt'],
                                'BI_TU_CHOI' => ['bg-rose-50 text-rose-700', 'Bị từ chối'],
                                default => ['bg-amber-50 text-amber-700', 'Chờ phê duyệt'],
                            };
                        @endphp
                        <tr>
                            <td class="py-3 px-4 font-bold text-primary">{{ $hs->ma_nhan_vien }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $hs->du_lieu_ho_so['ho_va_ten'] ?? '—' }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ $hs->nguoiTao?->nhanVien?->ho_va_ten ?? $hs->nguoiTao?->ten_tai_khoan ?? 'HR' }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ optional($hs->ngay_tao)->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('phe_duyet.ho_so.show', $hs->id) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-primary-container text-on-primary text-xs font-bold hover:bg-primary">
                                    Xem &amp; Xử lý
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Không có hồ sơ nhân viên mới nào trong mục này.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $hoSoMois->links() }}</div>
    </div>

    <!-- Danh sách 2: Yêu cầu cập nhật -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-bold text-slate-800 text-sm">
            2. Yêu cầu cập nhật thông tin nhân viên 
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                        <th class="py-3 px-4">Mã YC</th>
                        <th class="py-3 px-4">Nhân viên</th>
                        <th class="py-3 px-4">Số trường đổi</th>
                        <th class="py-3 px-4">Người gửi</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4 text-right">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($yeuCauCapNhats as $yc)
                        @php
                            $badge = match($yc->trang_thai) {
                                'DA_PHE_DUYET' => ['bg-emerald-50 text-emerald-700', 'Đã phê duyệt'],
                                'BI_TU_CHOI' => ['bg-rose-50 text-rose-700', 'Bị từ chối'],
                                default => ['bg-amber-50 text-amber-700', 'Chờ phê duyệt'],
                            };
                        @endphp
                        <tr>
                            <td class="py-3 px-4 font-bold">#{{ $yc->id }}</td>
                            <td class="py-3 px-4 font-semibold">{{ $yc->ma_nhan_vien }} - {{ optional($yc->nhanVien)->ho_va_ten }}</td>
                            <td class="py-3 px-4 text-slate-600">{{ count($yc->danh_sach_thay_doi ?? []) }} trường</td>
                            <td class="py-3 px-4 text-slate-600">{{ $yc->nguoiTao?->nhanVien?->ho_va_ten ?? $yc->nguoiTao?->ten_tai_khoan ?? '—' }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                            </td>
                            <td class="py-3 px-4 text-right">
                                <a href="{{ route('phe_duyet.cap_nhat.show', $yc->id) }}"
                                    class="inline-flex items-center px-3 py-1.5 rounded-lg bg-primary-container text-on-primary text-xs font-bold hover:bg-primary">
                                    Đối chiếu &amp; Duyệt
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Không có yêu cầu cập nhật nào trong mục này.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $yeuCauCapNhats->links() }}</div>
    </div>
</div>
@endsection
