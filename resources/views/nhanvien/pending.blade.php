@extends('layout.app')

@section('content')
<div class="max-w-[1300px] mx-auto p-space-lg space-y-6">
    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
            {{ session('success_message') }}
        </div>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Theo dõi Hồ sơ &amp; Yêu cầu gửi Admin phê duyệt</h1>
            <p class="text-sm text-outline">Danh sách hồ sơ nhân viên mới và yêu cầu cập nhật đang chờ duyệt hoặc đã xử lý.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="{{ route('nhan_su.create') }}" class="px-4 py-2 rounded-xl bg-primary-container text-on-primary text-sm font-bold">+ Thêm nhân viên mới</a>
            <a href="{{ route('nhan_su.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700">Danh sách nhân viên</a>
        </div>
    </div>

    <!-- Bảng 1: Hồ sơ mới -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-bold text-slate-800 text-sm">
            1. Hồ sơ nhân viên mới chờ phê duyệt
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="border-b border-slate-200 text-slate-500 text-xs uppercase">
                        <th class="py-3 px-4">Mã NV</th>
                        <th class="py-3 px-4">Họ và tên</th>
                        <th class="py-3 px-4">Email</th>
                        <th class="py-3 px-4">Ngày gửi</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4">Ghi chú / Lý do từ chối</th>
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
                            <td class="py-3 px-4 text-slate-500">{{ $hs->du_lieu_ho_so['email'] ?? '—' }}</td>
                            <td class="py-3 px-4 text-slate-500">{{ optional($hs->ngay_tao)->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-rose-700">{{ $hs->ly_do_tu_choi ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Chưa có hồ sơ nhân viên mới nào được gửi duyệt.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $hoSoMois->links() }}</div>
    </div>

    <!-- Bảng 2: Yêu cầu cập nhật -->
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
                        <th class="py-3 px-4">Trường thay đổi</th>
                        <th class="py-3 px-4">Ngày gửi</th>
                        <th class="py-3 px-4">Trạng thái</th>
                        <th class="py-3 px-4">Lý do từ chối</th>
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
                            <td class="py-3 px-4 text-xs text-slate-600">
                                {{ collect($yc->danh_sach_thay_doi ?? [])->pluck('label')->implode(', ') }}
                            </td>
                            <td class="py-3 px-4 text-slate-500">{{ optional($yc->ngay_tao)->format('d/m/Y H:i') }}</td>
                            <td class="py-3 px-4">
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $badge[0] }}">{{ $badge[1] }}</span>
                            </td>
                            <td class="py-3 px-4 text-xs text-rose-700">{{ $yc->ly_do_tu_choi ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="py-8 text-center text-slate-400">Chưa có yêu cầu cập nhật nào.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-3">{{ $yeuCauCapNhats->links() }}</div>
    </div>
</div>
@endsection
