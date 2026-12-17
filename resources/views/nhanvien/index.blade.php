{{--
    Giao diện Danh sách & Quản lý hồ sơ nhân viên.
    Giữ nguyên thiết kế giao diện mẫu Bento HRM và tích hợp dữ liệu động theo phạm vi phân quyền.
--}}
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
        $isHrRole = in_array('VT_HR', session('user_roles', []), true) || ($authUser && $authUser->hasRole('VT_HR'));
    @endphp

    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">

            {{-- Thông báo phản hồi thao tác hệ thống --}}
            @if (session('success_message'))
                <div
                    class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-body-md font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span>{{ session('success_message') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()"
                        class="text-emerald-700 hover:opacity-75 cursor-pointer">&times;</button>
                </div>
            @endif

            @if ($errors->has('system_error'))
                <div class="p-4 rounded-xl bg-error-container/25 border border-error/30 text-error text-body-md font-medium">
                    {{ $errors->first('system_error') }}
                </div>
            @endif

            {{-- Khối tiêu đề trang & Thanh công cụ thao tác chính --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">QUẢN LÝ NHÂN VIÊN</h1>
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Đang hoạt động
                        </span>
                    </div>
                    <p class="text-body-md text-outline mt-1">
                        Cơ sở dữ liệu nhân sự chính thống tích hợp hệ thống quản trị doanh nghiệp LiHKn Core HRM
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @if ($canCreate)
                        <a href="{{ route('nhan_su.pending') }}"
                            class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-high font-title-sm text-title-sm transition-all shadow-sm">
                            <span class="material-symbols-outlined text-[19px] text-amber-600">hourglass_top</span>
                            <span>Hồ sơ gửi duyệt</span>
                            @if (($pendingCount ?? 0) > 0)
                                <span
                                    class="px-1.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-label-sm font-bold">{{ $pendingCount }}</span>
                            @endif
                        </a>
                    @endif

                    <button onclick="window.print()"
                        class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-high font-title-sm text-title-sm transition-all shadow-sm cursor-pointer"
                        type="button">
                        <span class="material-symbols-outlined text-[19px] text-outline">download</span>
                        <span>Xuất Excel / Báo cáo</span>
                    </button>

                    
                    <a href="{{ route('chamcong.face.register.form') }}"
                        class="w-full inline-flex items-center justify-center gap-2 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-on-surface hover:bg-slate-50 text-sm font-semibold shadow-xs">
                        <span class="material-symbols-outlined text-[19px] text-blue-600">face</span>
                        <span>Đăng ký Face-id</span>
                        @if (($pendingCount ?? 0) > 0)
                            <span
                                class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $pendingCount }}</span>
                        @endif
                    </a>
                    
                    @if ($canCreate)
                        <button
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-title-sm text-title-sm transition-all shadow-sm active:scale-95 cursor-pointer"
                            id="btn-open-add-modal" type="button">
                            <span class="material-symbols-outlined text-[20px]">person_add</span>
                            <span>+ Thêm nhân viên mới</span>
                        </button>
                    @endif
                </div>
            </div>

            {{-- 4 Thẻ thống kê chỉ số nhân sự (KPI Summary Cards) --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                {{-- Thẻ 1: Tổng nhân viên --}}
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-outline font-medium">Tổng nhân viên</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-display font-display text-on-surface">{{ $kpi['tong'] }}</span>
                            <span class="text-label-sm font-label-sm text-outline">nhân sự</span>
                        </div>
                    </div>
                    <div
                        class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[28px]">groups</span>
                    </div>
                </div>

                {{-- Thẻ 2: Đang làm việc --}}
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-outline font-medium">Đang làm việc</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span
                                class="text-display font-display text-emerald-600 font-bold">{{ $kpi['dang_lam_viec'] }}</span>
                            <span
                                class="inline-flex items-center text-label-sm font-label-sm text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-semibold">
                                +{{ $kpi['moi_thang_nay'] ?? 0 }} mới
                            </span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">how_to_reg</span>
                    </div>
                </div>

                {{-- Thẻ 3: Đã nghỉ việc / Tạm nghỉ --}}
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-outline font-medium">Đã nghỉ việc / Tạm nghỉ</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span
                                class="text-display font-display text-outline font-bold">{{ $kpi['nghi_hoac_tam_nghi'] }}</span>
                            <span class="text-label-sm font-label-sm text-outline">nhân sự</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-outline">
                        <span class="material-symbols-outlined text-[28px]">person_off</span>
                    </div>
                </div>

                {{-- Thẻ 4: Cảnh báo sắp hết hạn --}}
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-amber-700 font-medium">Sắp hết hạn HĐ / Nghỉ</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-display font-display text-amber-600 font-bold">{{ $kpi['canh_bao'] }}</span>
                            <span
                                class="inline-flex items-center text-label-sm font-label-sm text-amber-800 bg-amber-50 px-1.5 py-0.5 rounded font-semibold">
                                Cần xử lý
                            </span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">notification_important</span>
                    </div>
                </div>
            </div>

            {{-- Thanh tìm kiếm & bộ lọc tiêu chí (Bento Search & Criteria Toolbar) --}}
            @if ($canSearch || $canFilter)
                <form action="{{ route('nhan_su.index') }}" method="GET"
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm space-y-3">
                    <input type="hidden" name="per_page" value="{{ $perPage ?? 15 }}">

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
                        {{-- Ô nhập từ khóa tìm kiếm --}}
                        <div class="lg:col-span-4 relative">
                            <span
                                class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[19px]">search</span>
                            <input name="keyword" value="{{ request('keyword') }}" {{ $canSearch ? '' : 'disabled' }}
                                class="w-full h-10 pl-9 pr-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none placeholder:text-outline"
                                placeholder="Tìm theo mã NV, họ tên, số điện thoại..." type="text" />
                        </div>

                        {{-- Lọc theo Phòng ban --}}
                        <div class="lg:col-span-2">
                            <select name="ma_phong_ban" {{ $userDepartmentCode || !$canFilter ? 'disabled' : '' }}
                                class="w-full h-10 px-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-on-surface">
                                @if (!$userDepartmentCode)
                                    <option value="ALL">Phòng ban: Tất cả</option>
                                @endif
                                @foreach ($phongBans as $pb)
                                    <option value="{{ $pb->ma_phong_ban }}" @selected(request('ma_phong_ban', $userDepartmentCode) === $pb->ma_phong_ban)>
                                        {{ $pb->ten_phong_ban }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Lọc theo Chức vụ --}}
                        <div class="lg:col-span-2">
                            <select name="ma_chuc_vu" {{ !$canFilter ? 'disabled' : '' }}
                                class="w-full h-10 px-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-on-surface">
                                <option value="ALL">Chức vụ: Tất cả</option>
                                @foreach ($chucVus as $cv)
                                    <option value="{{ $cv->ma_chuc_vu }}" @selected(request('ma_chuc_vu') === $cv->ma_chuc_vu)>
                                        {{ $cv->ten_chuc_vu }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Lọc theo Trạng thái làm việc --}}
                        <div class="lg:col-span-2">
                            <select name="trang_thai_nhan_vien" {{ !$canFilter ? 'disabled' : '' }}
                                class="w-full h-10 px-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-on-surface">
                                <option value="ALL">Trạng thái: Tất cả</option>
                                @foreach ($trangThais as $tt)
                                    <option value="{{ $tt }}" @selected(request('trang_thai_nhan_vien') === $tt)>{{ $tt }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Cụm nút thực thi & đặt lại bộ lọc --}}
                        <div class="lg:col-span-2 flex items-center gap-2">
                            <button
                                class="flex-1 h-10 inline-flex items-center justify-center gap-1.5 px-3 rounded-lg bg-secondary text-on-secondary font-title-sm text-title-sm hover:bg-primary transition-colors cursor-pointer"
                                type="submit">
                                <span class="material-symbols-outlined text-[18px]">filter_list</span>
                                <span>Lọc dữ liệu</span>
                            </button>
                            <a href="{{ route('nhan_su.index') }}"
                                class="h-10 px-3 inline-flex items-center justify-center text-outline hover:text-on-surface rounded-lg border border-outline-variant/50 hover:bg-surface-container-high transition-colors"
                                title="Đặt lại bộ lọc">
                                <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                            </a>
                        </div>
                    </div>

                    {{-- Hàng thẻ lọc nhanh (Filter Tags Row) --}}
                    @if ($canFilter)
                        <div
                            class="flex flex-wrap items-center gap-2 pt-2 border-t border-outline-variant/20 text-label-sm font-label-sm text-outline">
                            <span>Lọc nhanh:</span>
                            <a href="{{ route('nhan_su.index', ['quick_filter' => 'canh_bao']) }}"
                                class="px-2.5 py-1 rounded-full {{ request('quick_filter') === 'canh_bao' ? 'bg-primary text-on-primary' : 'bg-surface-container-high hover:bg-surface-variant text-primary' }} font-medium border border-outline-variant/20 transition-colors">
                                Sắp đến ngày cảnh báo ({{ $kpi['canh_bao'] }})
                            </a>
                            <a href="{{ route('nhan_su.index', ['quick_filter' => 'tam_nghi']) }}"
                                class="px-2.5 py-1 rounded-full {{ request('quick_filter') === 'tam_nghi' ? 'bg-primary text-on-primary' : 'bg-surface-container-high hover:bg-surface-variant text-primary' }} font-medium border border-outline-variant/20 transition-colors">
                                Đang nghỉ phép / Tạm nghỉ ({{ $kpi['tam_nghi'] ?? 0 }})
                            </a>
                            @if (!$userDepartmentCode && $phongBans->first())
                                <a href="{{ route('nhan_su.index', ['ma_phong_ban' => $phongBans->first()->ma_phong_ban]) }}"
                                    class="px-2.5 py-1 rounded-full {{ request('ma_phong_ban') === $phongBans->first()->ma_phong_ban ? 'bg-primary text-on-primary' : 'bg-surface-container-high hover:bg-surface-variant text-primary' }} font-medium border border-outline-variant/20 transition-colors">
                                    {{ $phongBans->first()->ten_phong_ban }}
                                </a>
                            @endif
                            <a href="{{ route('nhan_su.index', ['quick_filter' => 'tham_nien_5']) }}"
                                class="px-2.5 py-1 rounded-full {{ request('quick_filter') === 'tham_nien_5' ? 'bg-primary text-on-primary' : 'bg-surface-container-high hover:bg-surface-variant text-primary' }} font-medium border border-outline-variant/20 transition-colors">
                                Thâm niên &ge; 5 năm ({{ $kpi['tham_nien_5'] ?? 0 }})
                            </a>
                        </div>
                    @endif
                </form>
            @endif

            {{-- Khối bảng dữ liệu danh sách nhân viên chính --}}
            <div
                class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-visible flex flex-col">
                {{-- Thanh tiêu đề bảng & Tùy chỉnh ẩn/hiện cột --}}
                <div
                    class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-outline-variant/20 bg-surface-container-lowest">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-secondary text-[22px]">format_list_bulleted</span>
                        <h2 class="text-headline-sm font-headline-sm text-on-surface">Danh sách nhân viên</h2>
                        <span
                            class="px-2 py-0.5 rounded-full text-label-sm font-label-sm font-bold bg-secondary-fixed text-primary">
                            Hiển thị {{ $nhanViens->count() }}/{{ $nhanViens->total() }} nhân sự
                        </span>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="text-label-sm font-label-sm text-outline hidden md:flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>{{ $userDepartmentCode ? 'Phạm vi Phòng ban' : 'Đồng bộ LiHKn Core HRM' }}</span>
                        </div>

                        {{-- Nút bật hộp thoại tùy chỉnh cột hiển thị --}}
                        <div class="relative">
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant/60 bg-surface text-on-surface hover:bg-surface-container text-body-md font-title-sm transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20 cursor-pointer"
                                id="btn-toggle-columns" type="button">
                                <span class="material-symbols-outlined text-[19px] text-secondary">view_column</span>
                                <span>Tùy chỉnh cột</span>
                                <span
                                    class="ml-1 px-1.5 py-0.2 rounded-full bg-surface-container-high text-label-sm font-semibold text-primary"
                                    id="col-count-badge">10/10</span>
                                <span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
                            </button>

                            <div class="hidden absolute right-0 mt-2 w-72 bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-xl z-50 p-3 space-y-3"
                                id="col-custom-menu">
                                <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[18px] text-secondary">tune</span>
                                        <span class="font-title-sm text-title-sm text-on-surface font-semibold">Tùy biến
                                            cột hiển thị</span>
                                    </div>
                                    <span class="text-label-sm text-outline font-normal">Chọn cột</span>
                                </div>

                                <div class="space-y-1.5 max-h-64 overflow-y-auto pr-1">
                                    @foreach ([['col-stt', 'STT (Số thứ tự)', '#'], ['col-code', 'Mã nhân viên', 'Mã NV'], ['col-name', 'Họ và tên', 'Tên/Email'], ['col-gender', 'Giới tính', 'Nam/Nữ'], ['col-dept', 'Phòng ban', 'Khối/Ban'], ['col-role', 'Chức vụ', 'Cấp bậc'], ['col-job', 'Vị trí công việc', 'Chuyên môn'], ['col-phone', 'Số điện thoại', 'SĐT'], ['col-tenure', 'Ngày vào làm / Thâm niên', 'Ngày/Năm'], ['col-warning', 'Ngày cảnh báo', 'Hạn báo']] as [$colKey, $colLabel, $colHint])
                                        <label
                                            class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                            <div class="flex items-center gap-2">
                                                <input checked
                                                    class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                    data-col="{{ $colKey }}" type="checkbox" />
                                                <span class="text-on-surface font-medium">{{ $colLabel }}</span>
                                            </div>
                                            <span class="text-label-sm text-outline">{{ $colHint }}</span>
                                        </label>
                                    @endforeach
                                </div>

                                <div
                                    class="pt-2 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm">
                                    <button class="text-primary hover:underline font-semibold cursor-pointer"
                                        id="btn-col-select-all" type="button">Chọn tất cả</button>
                                    <button class="text-outline hover:text-on-surface transition-colors cursor-pointer"
                                        id="btn-col-reset" type="button">Đặt lại mặc định</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Vùng hiển thị bảng 12 cột chuẩn --}}
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-surface border-b border-outline-variant/30 text-label-sm font-label-sm text-outline uppercase tracking-wider select-none">
                                <th class="col-stt py-3.5 px-3 text-center w-12 font-semibold" scope="col">STT</th>
                                <th class="col-code py-3.5 px-3 font-semibold" scope="col">Mã NV</th>
                                <th class="col-name py-3.5 px-4 font-semibold min-w-[210px]" scope="col">Họ và tên</th>
                                <th class="col-gender py-3.5 px-2 text-center font-semibold" scope="col">Giới tính</th>
                                <th class="col-dept py-3.5 px-3 font-semibold min-w-[170px]" scope="col">Phòng ban</th>
                                <th class="col-role py-3.5 px-3 font-semibold" scope="col">Chức vụ</th>
                                <th class="col-job py-3.5 px-3 font-semibold min-w-[160px]" scope="col">Vị trí công
                                    việc</th>
                                <th class="col-phone py-3.5 px-3 font-semibold" scope="col">Số điện thoại</th>
                                <th class="col-tenure py-3.5 px-3 font-semibold min-w-[130px]" scope="col">Ngày vào làm
                                    / Thâm niên</th>
                                <th class="col-warning py-3.5 px-3 font-semibold min-w-[140px]" scope="col">Ngày cảnh
                                    báo</th>
                                <th class="col-status py-3.5 px-3 text-center font-semibold" scope="col">Trạng thái
                                </th>
                                <th class="col-action py-3.5 px-4 text-center font-semibold w-32" scope="col">Thao tác
                                </th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-outline-variant/15 text-body-md text-on-surface">
                            @if ($totalInScope === 0)
                                <tr>
                                    <td colspan="12" class="py-12 px-4 text-center">
                                        <span
                                            class="material-symbols-outlined text-[42px] text-outline/50">group_off</span>
                                        <p class="text-title-md font-bold text-on-surface mt-2">Chưa có nhân viên trong hệ
                                            thống</p>
                                        <p class="text-body-sm text-outline mt-1">Hiện chưa có dữ liệu nhân sự thuộc phạm
                                            vi được phân quyền.</p>
                                    </td>
                                </tr>
                            @elseif($nhanViens->isEmpty() && $hasSearchOrFilter)
                                <tr>
                                    <td colspan="12" class="py-12 px-4 text-center">
                                        <span
                                            class="material-symbols-outlined text-[42px] text-outline/50">search_off</span>
                                        <p class="text-title-md font-bold text-on-surface mt-2">Không tìm thấy nhân viên
                                            phù hợp</p>
                                        <p class="text-body-sm text-outline mt-1">Không có hồ sơ nhân sự nào khớp với từ
                                            khóa hoặc điều kiện lọc đã chọn.</p>
                                    </td>
                                </tr>
                            @else
                                @foreach ($nhanViens as $nv)
                                    @php
                                        $isInactive = in_array(
                                            $nv->trang_thai_nhan_vien,
                                            ['Ngừng hoạt động', 'Đã nghỉ việc'],
                                            true,
                                        );
                                        $isLeave = in_array($nv->trang_thai_nhan_vien, ['Nghỉ phép', 'Tạm nghỉ'], true);
                                        $isWarningSoon =
                                            $nv->ngay_canh_bao &&
                                            $nv->ngay_canh_bao->gte(now()->startOfDay()) &&
                                            $nv->ngay_canh_bao->lte(now()->addDays(30)->endOfDay());

                                        $nameParts = preg_split('/\s+/', trim($nv->ho_va_ten)) ?: [];
                                        $initials =
                                            count($nameParts) >= 2
                                                ? mb_strtoupper(
                                                    mb_substr($nameParts[0], 0, 1) . mb_substr(end($nameParts), 0, 1),
                                                )
                                                : mb_strtoupper(mb_substr($nv->ho_va_ten, 0, 2));

                                        $canEditRow =
                                            $canEdit &&
                                            ($isHrRole ||
                                                ($authEmployee && $authEmployee->ma_nhan_vien === $nv->ma_nhan_vien));
                                    @endphp

                                    <tr
                                        class="hover:bg-surface-container-low transition-colors group {{ $isInactive ? 'opacity-80' : ($isWarningSoon ? 'bg-amber-500/[0.02]' : '') }}">
                                        <td class="col-stt py-3 px-3 text-center text-outline text-label-md">
                                            {{ $nv->stt }}</td>

                                        <td
                                            class="col-code py-3 px-3 font-data-mono text-data-mono font-bold {{ $isInactive ? 'text-outline' : 'text-secondary' }}">
                                            <span
                                                class="px-2 py-0.5 rounded {{ $isInactive ? 'bg-surface-container text-outline' : 'bg-surface-container-high text-primary' }}">
                                                {{ $nv->ma_nhan_vien }}
                                            </span>
                                        </td>

                                        <td class="col-name py-3 px-4">
                                            <div class="flex items-center gap-3">
                                                <div
                                                    class="w-8 h-8 rounded-full {{ $isInactive ? 'bg-surface-container text-outline' : 'bg-primary-container text-on-primary' }} border border-outline-variant/40 flex items-center justify-center text-label-sm font-bold flex-shrink-0">
                                                    {{ $initials }}
                                                </div>
                                                <div>
                                                    @if ($canViewDetail)
                                                        <a class="font-title-sm text-title-sm {{ $isInactive ? 'text-outline line-through' : 'text-on-surface hover:text-primary' }} transition-colors block"
                                                            href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nv->ma_nhan_vien]) }}">
                                                            {{ $nv->ho_va_ten }}
                                                        </a>
                                                    @else
                                                        <span
                                                            class="font-title-sm text-title-sm text-on-surface block">{{ $nv->ho_va_ten }}</span>
                                                    @endif
                                                    <span
                                                        class="text-label-sm font-label-sm text-outline">{{ $nv->email }}</span>
                                                </div>
                                            </div>
                                        </td>

                                        <td class="col-gender py-3 px-2 text-center text-outline">{{ $nv->gioi_tinh }}
                                        </td>

                                        <td
                                            class="col-dept py-3 px-3 {{ $isInactive ? 'text-outline' : 'text-on-surface font-medium' }}">
                                            {{ $nv->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }}
                                        </td>

                                        <td class="col-role py-3 px-3">
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container {{ $isInactive ? 'text-outline' : 'text-primary' }}">
                                                {{ $nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem }}
                                            </span>
                                        </td>

                                        <td
                                            class="col-job py-3 px-3 {{ $isInactive ? 'text-outline' : 'text-on-surface' }}">
                                            {{ $nv->viTriCongViec->ten_vi_tri_cong_viec ?? ($nv->chuc_danh_dam_nhiem ?? '—') }}
                                        </td>

                                        <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">
                                            {{ $nv->so_di_dong }}
                                        </td>

                                        <td class="col-tenure py-3 px-3">
                                            <div
                                                class="text-title-sm font-semibold {{ $isInactive ? 'text-outline' : 'text-on-surface' }}">
                                                {{ optional($nv->ngay_vao_lam_viec)->format('d/m/Y') ?? '—' }}
                                            </div>
                                            <div
                                                class="text-label-sm {{ $isInactive ? 'text-outline' : 'text-emerald-700' }} font-medium">
                                                {{ $nv->tham_nien_text }}
                                            </div>
                                        </td>

                                        <td class="col-warning py-3 px-3">
                                            @if ($isWarningSoon)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                                                    <span class="material-symbols-outlined text-[13px]">warning</span>
                                                    {{ $nv->ngay_canh_bao->format('d/m/Y') }}
                                                </span>
                                            @elseif($nv->ngay_canh_bao)
                                                <span
                                                    class="text-outline text-label-sm">{{ $nv->ngay_canh_bao->format('d/m/Y') }}</span>
                                            @else
                                                <span class="text-outline text-label-sm">Bình thường</span>
                                            @endif
                                        </td>

                                        <td class="col-status py-3 px-3 text-center whitespace-nowrap">
                                            @if ($isInactive)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-surface-container text-outline border border-outline-variant/30">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                                                    {{ $nv->trang_thai_nhan_vien }}
                                                </span>
                                            @elseif($isLeave)
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                                    {{ $nv->trang_thai_nhan_vien }}
                                                </span>
                                            @else
                                                <span
                                                    class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                                    {{ $nv->trang_thai_nhan_vien ?? 'Đang làm việc' }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="col-action py-3 px-4 text-center">
                                            <div class="flex items-center justify-center gap-1 text-outline">
                                                @if ($canViewDetail)
                                                    <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nv->ma_nhan_vien]) }}"
                                                        class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex"
                                                        title="Xem chi tiết nhân viên">
                                                        <span
                                                            class="material-symbols-outlined text-[18px]">visibility</span>
                                                    </a>
                                                @endif

                                                @if ($canEditRow)
                                                    <a href="{{ route('nhan_su.edit', $nv->ma_nhan_vien) }}"
                                                        class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors inline-flex"
                                                        title="Chỉnh sửa hồ sơ">
                                                        <span class="material-symbols-outlined text-[18px]">edit</span>
                                                    </a>
                                                @endif

                                                @if ($canHistory)
                                                    <a href="{{ route('nhan_su.history', $nv->ma_nhan_vien) }}"
                                                        class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors inline-flex"
                                                        title="Lịch sử công tác">
                                                        <span class="material-symbols-outlined text-[18px]">history</span>
                                                    </a>
                                                @endif

                                                @if ($canDeactivate && !$isInactive)
                                                    <form action="{{ route('nhan_su.deactivate', $nv->ma_nhan_vien) }}"
                                                        method="POST" class="inline"
                                                        onsubmit="return confirm('Xác nhận chuyển nhân viên {{ $nv->ho_va_ten }} sang trạng thái Ngừng hoạt động?')">
                                                        @csrf
                                                        <button type="submit"
                                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors cursor-pointer"
                                                            title="Ngừng hoạt động nhân viên">
                                                            <span
                                                                class="material-symbols-outlined text-[18px]">lock_person</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

                {{-- Chân bảng dữ liệu & Điều hướng phân trang theo giao diện mẫu --}}
                <div
                    class="px-5 py-3.5 bg-surface border-t border-outline-variant/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-body-md text-outline">
                    <div class="flex items-center gap-2">
                        <span>Hiển thị</span>
                        <select
                            onchange="const u = new URL(window.location.href); u.searchParams.set('per_page', this.value); u.searchParams.set('page', 1); window.location.href = u.toString();"
                            class="h-8 px-2 text-label-md rounded border border-outline-variant/50 bg-surface-container-lowest focus:border-primary cursor-pointer">
                            @foreach ([10, 15, 25, 50] as $size)
                                <option value="{{ $size }}" @selected(($perPage ?? 15) === $size)>{{ $size }}
                                </option>
                            @endforeach
                        </select>
                        <span>bản ghi mỗi trang (Tổng số <strong>{{ $nhanViens->total() }}</strong> nhân viên)</span>
                    </div>

                    <div class="flex items-center gap-1">
                        @if ($nhanViens->onFirstPage())
                            <button class="p-1.5 rounded border border-outline-variant/30 text-outline opacity-40" disabled
                                title="Trang trước" type="button">
                                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                            </button>
                        @else
                            <a href="{{ $nhanViens->previousPageUrl() }}"
                                class="p-1.5 rounded border border-outline-variant/30 text-outline hover:bg-surface-container-lowest hover:text-on-surface"
                                title="Trang trước">
                                <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                            </a>
                        @endif

                        @for ($page = max(1, $nhanViens->currentPage() - 2); $page <= min($nhanViens->lastPage(), $nhanViens->currentPage() + 2); $page++)
                            @if ($page === $nhanViens->currentPage())
                                <span
                                    class="px-3 py-1 rounded text-label-md font-bold bg-primary text-on-primary">{{ $page }}</span>
                            @else
                                <a href="{{ $nhanViens->url($page) }}"
                                    class="px-3 py-1 rounded text-label-md hover:bg-surface-container-lowest hover:text-on-surface border border-outline-variant/20">{{ $page }}</a>
                            @endif
                        @endfor

                        @if ($nhanViens->hasMorePages())
                            <a href="{{ $nhanViens->nextPageUrl() }}"
                                class="p-1.5 rounded border border-outline-variant/30 text-outline hover:bg-surface-container-lowest hover:text-on-surface"
                                title="Trang sau">
                                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </a>
                        @else
                            <button class="p-1.5 rounded border border-outline-variant/30 text-outline opacity-40" disabled
                                title="Trang sau" type="button">
                                <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Hộp thoại (Modal) Thêm mới hồ sơ nhân sự theo đúng giao diện mẫu 5 phân trang --}}
        @if ($canCreate && isset($donVis))
            <div class="fixed inset-0 z-50 bg-[#131b2e]/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 overflow-y-auto transition-all {{ $errors->any() && !$errors->has('system_error') ? '' : 'hidden' }}"
                id="modal-add-employee">
                <form action="{{ route('nhan_su.review_create') }}" method="POST"
                    class="relative w-full max-w-5xl bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/30 flex flex-col max-h-[92vh] overflow-hidden my-auto">
                    @csrf

                    <div
                        class="px-6 py-4 border-b border-outline-variant/20 bg-surface-container-lowest flex items-center justify-between shrink-0">
                        <div class="flex items-center gap-3">
                            <div
                                class="w-11 h-11 rounded-xl bg-primary-container/10 border border-primary/20 flex items-center justify-center text-primary">
                                <span class="material-symbols-outlined text-[26px]">person_add</span>
                            </div>
                            <div>
                                <div class="flex items-center gap-2.5">
                                    <h2 class="text-headline-md font-headline-md text-on-surface tracking-tight font-bold">
                                        Thêm mới hồ sơ nhân sự</h2>
                                    <span
                                        class="px-2 py-0.5 rounded-full text-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">LiHKn
                                        Core HCM</span>
                                </div>
                                <p class="text-body-sm text-outline mt-0.5">
                                    Nhập thông tin định danh, công việc và các nhóm dữ liệu chi tiết để gửi Quản trị viên
                                    phê duyệt
                                </p>
                            </div>
                        </div>
                        <button
                            class="p-2 text-outline hover:text-on-surface hover:bg-surface-container rounded-lg transition-colors cursor-pointer"
                            id="btn-close-modal-x" title="Đóng hộp thoại" type="button">
                            <span class="material-symbols-outlined text-[22px]">close</span>
                        </button>
                    </div>

                    <div class="flex-1 overflow-y-auto">
                        @include('nhanvien._form_fields', ['nhanVien' => null, 'prefix' => 'modal_add_'])
                    </div>

                    <div
                        class="px-6 py-4 border-t border-outline-variant/20 bg-surface-container-lowest flex items-center justify-between shrink-0">
                        <a href="{{ route('nhan_su.create') }}"
                            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-outline-variant text-outline hover:text-on-surface hover:bg-surface-container font-title-sm transition-colors">
                            <span class="material-symbols-outlined text-[18px]">open_in_full</span>
                            <span>Mở chế độ toàn trang</span>
                        </a>
                        <div class="flex items-center gap-3">
                            <button
                                class="px-4 py-2 rounded-lg border border-outline-variant/60 text-outline hover:text-on-surface hover:bg-surface-container font-title-sm transition-colors cursor-pointer"
                                id="btn-cancel-modal" type="button">Hủy bỏ</button>
                            <button
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-secondary hover:bg-primary text-on-secondary font-title-sm font-bold shadow-md hover:shadow-lg transition-all active:scale-95 cursor-pointer"
                                type="submit">
                                <span class="material-symbols-outlined text-[19px]">check_circle</span>
                                <span>Kiểm tra &amp; Xem lại hồ sơ</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        @endif

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                // Xử lý hộp thoại tùy chỉnh ẩn/hiện cột bảng danh sách nhân sự
                const btnToggle = document.getElementById('btn-toggle-columns');
                const colMenu = document.getElementById('col-custom-menu');
                const checkboxes = document.querySelectorAll('.col-checkbox');
                const badge = document.getElementById('col-count-badge');
                const btnSelectAll = document.getElementById('btn-col-select-all');
                const btnReset = document.getElementById('btn-col-reset');

                btnToggle?.addEventListener('click', (e) => {
                    e.stopPropagation();
                    colMenu?.classList.toggle('hidden');
                });

                document.addEventListener('click', (e) => {
                    if (colMenu && btnToggle && !colMenu.contains(e.target) && !btnToggle.contains(e.target)) {
                        colMenu.classList.add('hidden');
                    }
                });

                function updateColumn(colClass, isVisible) {
                    document.querySelectorAll(`.${colClass}`).forEach(el => {
                        el.classList.toggle('hidden', !isVisible);
                    });
                }

                function updateBadge() {
                    if (!badge) return;
                    const total = checkboxes.length;
                    const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
                    badge.textContent = `${checkedCount}/${total}`;
                }

                checkboxes.forEach(cb => {
                    cb.addEventListener('change', () => {
                        updateColumn(cb.getAttribute('data-col'), cb.checked);
                        updateBadge();
                    });
                });

                const selectAllCols = () => {
                    checkboxes.forEach(cb => {
                        cb.checked = true;
                        updateColumn(cb.getAttribute('data-col'), true);
                    });
                    updateBadge();
                };

                btnSelectAll?.addEventListener('click', selectAllCols);
                btnReset?.addEventListener('click', selectAllCols);

                // Điều khiển đóng/mở hộp thoại thêm mới nhân sự
                const modal = document.getElementById('modal-add-employee');
                const btnOpen = document.getElementById('btn-open-add-modal');
                const btnCloseX = document.getElementById('btn-close-modal-x');
                const btnCancel = document.getElementById('btn-cancel-modal');

                const openModal = () => modal?.classList.remove('hidden');
                const closeModal = () => modal?.classList.add('hidden');

                btnOpen?.addEventListener('click', openModal);
                btnCloseX?.addEventListener('click', closeModal);
                btnCancel?.addEventListener('click', closeModal);
                modal?.addEventListener('click', (e) => {
                    if (e.target === modal) closeModal();
                });
            });
        </script>
    </div>
@endsection
