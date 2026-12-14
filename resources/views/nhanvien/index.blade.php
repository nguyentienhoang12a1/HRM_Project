@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index.css')
@endpush

@section('content')
@php
    $canCreate = in_array('NS_011', $permissions ?? [], true);
    $canSearch = in_array('NS_016', $permissions ?? [], true);
    $canFilter = in_array('NS_017', $permissions ?? [], true);
    $canViewDetail = in_array('NS_013', $permissions ?? [], true);
    $canEdit = in_array('NS_014', $permissions ?? [], true);
    $canDeactivate = in_array('NS_015', $permissions ?? [], true);
    $canHistory = in_array('NS_019', $permissions ?? [], true);
@endphp

<div class="max-w-[1440px] mx-auto p-space-lg space-y-6">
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

    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">QUẢN LÝ NHÂN VIÊN</h1>
                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                    {{ $userDepartmentCode ? 'Phạm vi Phòng ban' : 'Toàn công ty' }}
                </span>
            </div>
            <p class="text-body-md text-outline mt-1">Tra cứu, theo dõi hồ sơ nhân sự chính thức theo phân quyền.</p>
        </div>

        @if($canCreate)          
            <div class="flex items-center gap-3 flex-wrap">
                <a href="{{ route('chamcong.face.register.form') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-on-surface hover:bg-slate-50 text-sm font-semibold shadow-xs">
                    <span class="material-symbols-outlined text-[19px] text-amber-600">hourglass_top</span>
                    <span>Đăng ký Face-id</span>
                    @if(($pendingCount ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('nhan_su.pending') }}"
                    class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-on-surface hover:bg-slate-50 text-sm font-semibold shadow-xs">
                    <span class="material-symbols-outlined text-[19px] text-amber-600">hourglass_top</span>
                    <span>Hồ sơ chờ duyệt</span>
                    @if(($pendingCount ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $pendingCount }}</span>
                    @endif
                </a>
                <a href="{{ route('nhan_su.create') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-primary-container hover:bg-primary text-on-primary text-sm font-bold shadow-sm transition-all">
                    <span class="material-symbols-outlined text-[20px]">person_add</span>
                    <span>+ Thêm nhân viên mới</span>
                </a>
            </div>
        @endif
    </div>

    <!-- KPI Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-outline font-semibold">Tổng nhân viên trong phạm vi</p>
                <div class="text-2xl font-extrabold text-on-surface mt-1">{{ $kpi['tong'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-surface-container-high flex items-center justify-center text-primary">
                <span class="material-symbols-outlined text-[26px]">groups</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-outline font-semibold">Đang làm việc</p>
                <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $kpi['dang_lam_viec'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">how_to_reg</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-outline font-semibold">Nghỉ phép / Tạm nghỉ / Ngừng</p>
                <div class="text-2xl font-extrabold text-slate-600 mt-1">{{ $kpi['nghi_hoac_tam_nghi'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-slate-100 text-slate-500 flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">person_off</span>
            </div>
        </div>
        <div class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <p class="text-xs text-amber-700 font-semibold">Sắp đến hạn cảnh báo (30 ngày)</p>
                <div class="text-2xl font-extrabold text-amber-600 mt-1">{{ $kpi['canh_bao'] }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[26px]">notification_important</span>
            </div>
        </div>
    </div>

    <!-- Search & Filter Toolbar (NS-016 & NS-017) -->
    @if($canSearch || $canFilter)
        <form action="{{ route('nhan_su.index') }}" method="GET" class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-xs">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
                @if($canSearch)
                    <div class="lg:col-span-4 relative">
                        <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[19px]">search</span>
                        <input name="keyword" value="{{ request('keyword') }}"
                            class="w-full h-10 pl-9 pr-3 text-sm rounded-lg bg-surface border border-outline-variant/60 focus:border-primary focus:outline-none"
                            placeholder="Tìm theo mã NV, họ tên, SĐT, email..." type="text" />
                    </div>
                @endif

                @if($canFilter)
                    <div class="lg:col-span-2">
                        <select name="ma_phong_ban" class="w-full h-10 px-3 text-sm rounded-lg bg-surface border border-outline-variant/60" {{ $userDepartmentCode ? 'disabled' : '' }}>
                            @if(!$userDepartmentCode)
                                <option value="ALL">-- Tất cả phòng ban --</option>
                            @endif
                            @foreach($phongBans as $pb)
                                <option value="{{ $pb->ma_phong_ban }}" @selected(request('ma_phong_ban', $userDepartmentCode) === $pb->ma_phong_ban)>
                                    {{ $pb->ten_phong_ban }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <select name="ma_chuc_vu" class="w-full h-10 px-3 text-sm rounded-lg bg-surface border border-outline-variant/60">
                            <option value="ALL">-- Tất cả chức vụ --</option>
                            @foreach($chucVus as $cv)
                                <option value="{{ $cv->ma_chuc_vu }}" @selected(request('ma_chuc_vu') === $cv->ma_chuc_vu)>
                                    {{ $cv->ten_chuc_vu }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="lg:col-span-2">
                        <select name="trang_thai_nhan_vien" class="w-full h-10 px-3 text-sm rounded-lg bg-surface border border-outline-variant/60">
                            <option value="ALL">-- Trạng thái --</option>
                            @foreach($trangThais as $tt)
                                <option value="{{ $tt }}" @selected(request('trang_thai_nhan_vien') === $tt)>{{ $tt }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="lg:col-span-2 flex items-center gap-2">
                    <button type="submit" class="flex-1 h-10 px-4 rounded-lg bg-primary-container hover:bg-primary text-on-primary text-sm font-semibold cursor-pointer">
                        Lọc
                    </button>
                    <a href="{{ route('nhan_su.index') }}" class="h-10 px-3 rounded-lg border border-outline-variant/60 flex items-center justify-center text-sm text-outline hover:bg-slate-50">
                        Đặt lại
                    </a>
                </div>
            </div>
        </form>
    @endif

    <!-- Employee Table -->
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        @if($totalInScope === 0)
            <div class="p-12 text-center space-y-2">
                <span class="material-symbols-outlined text-[42px] text-slate-300">group_off</span>
                <p class="text-base font-bold text-slate-700">Chưa có nhân viên trong hệ thống</p>
                <p class="text-sm text-slate-500">Hiện chưa có hồ sơ nhân viên nào thuộc phạm vi quản lý của bạn.</p>
            </div>
        @elseif($nhanViens->isEmpty() && $hasSearchOrFilter)
            <div class="p-12 text-center space-y-2">
                <span class="material-symbols-outlined text-[42px] text-slate-300">search_off</span>
                <p class="text-base font-bold text-slate-700">Không tìm thấy nhân viên phù hợp</p>
                <p class="text-sm text-slate-500">Không có kết quả nào khớp với từ khóa hoặc bộ lọc đã chọn.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                            <th class="py-3 px-4">Mã NV</th>
                            <th class="py-3 px-4">Họ và tên</th>
                            <th class="py-3 px-4">Phòng ban / Bộ phận</th>
                            <th class="py-3 px-4">Chức vụ &amp; Vị trí</th>
                            <th class="py-3 px-4">Liên hệ</th>
                            <th class="py-3 px-4">Trạng thái</th>
                            <th class="py-3 px-4 text-right">Thao tác</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($nhanViens as $nv)
                            @php
                                $badgeClass = match($nv->trang_thai_nhan_vien) {
                                    'Đang làm việc' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                    'Thử việc' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    'Nghỉ phép', 'Tạm nghỉ' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    default => 'bg-rose-50 text-rose-700 border-rose-200',
                                };
                            @endphp
                            <tr class="hover:bg-slate-50/70">
                                <td class="py-3 px-4 font-bold text-primary">{{ $nv->ma_nhan_vien }}</td>
                                <td class="py-3 px-4">
                                    <div class="font-bold text-slate-800">{{ $nv->ho_va_ten }}</div>
                                    <div class="text-xs text-slate-400">{{ $nv->gioi_tinh }} · {{ $nv->tuoi ? $nv->tuoi . ' tuổi' : '' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-medium text-slate-700">{{ $nv->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }}</div>
                                    <div class="text-xs text-slate-400">{{ $nv->boPhan->ten_bo_phan ?? '' }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-medium text-slate-700">{{ $nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem }}</div>
                                    <div class="text-xs text-slate-400">{{ $nv->viTriCongViec->ten_vi_tri_cong_viec ?? '' }}</div>
                                </td>
                                <td class="py-3 px-4 text-xs text-slate-600">
                                    <div>{{ $nv->so_di_dong }}</div>
                                    <div class="text-slate-400">{{ $nv->email }}</div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $badgeClass }}">
                                        {{ $nv->trang_thai_nhan_vien }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right whitespace-nowrap space-x-1">
                                    @if($canViewDetail)
                                        <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nv->ma_nhan_vien]) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                                            Chi tiết
                                        </a>
                                    @endif
                                    @if($canEdit && (!$userDepartmentCode || ($authEmployee?->ma_nhan_vien === $nv->ma_nhan_vien) || in_array('VT_HR', session('user_roles', []), true) || $authUser?->hasRole('VT_HR')))
                                        <a href="{{ route('nhan_su.edit', $nv->ma_nhan_vien) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 text-xs font-semibold">
                                            Cập nhật
                                        </a>
                                    @endif
                                    @if($canHistory)
                                        <a href="{{ route('nhan_su.history', $nv->ma_nhan_vien) }}"
                                            class="inline-flex items-center px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-semibold">
                                            Lịch sử
                                        </a>
                                    @endif
                                    @if($canDeactivate && $nv->trang_thai_nhan_vien !== 'Ngừng hoạt động')
                                        <form action="{{ route('nhan_su.deactivate', $nv->ma_nhan_vien) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Chuyển nhân viên {{ $nv->ho_va_ten }} sang trạng thái Ngừng hoạt động?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-semibold cursor-pointer">
                                                Ngừng HĐ
                                            </button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $nhanViens->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
</div>