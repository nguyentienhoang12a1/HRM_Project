@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/phongban/index.css')
@endpush

@section('content')

    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">

            <!-- USE CASE BANNER & BREADCRUMB -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
                <div class="flex items-center gap-space-md">
                <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-md">
                    <span class="material-symbols-outlined text-[28px]">apartment</span>
                </div>
                <div class="flex flex-col">
                    <div class="flex items-center gap-space-xs flex-wrap">
                    <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold uppercase">Use Case NS-021</span>
                    <span class="text-outline font-body-sm">•</span>
                    <span class="font-body-sm text-outline">Phân hệ Quản lý Nhân sự &amp; Cơ cấu Tổ chức</span>
                    </div>
                    <h1 class="font-headline-lg text-headline-lg text-primary tracking-tight font-bold">Danh sách Phòng ban Doanh nghiệp</h1>
                    <p class="font-body-sm text-body-sm text-on-surface-variant">
                    Theo dõi cơ cấu 4 phòng ban trọng yếu, trưởng phòng phụ trách và tỷ lệ phân bổ nhân sự toàn tập đoàn.
                    </p>
                </div>
                </div>

                <!-- Header Quick Stats / Actions -->
                <div class="flex items-center gap-space-sm flex-wrap">
                <button onclick="exportDepartmentList()" class="flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-all shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Xuất danh sách</span>
                </button>
                <button class="flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary text-on-primary font-body-md-bold text-body-md hover:bg-primary-container transition-all shadow-sm">
                    <span class="material-symbols-outlined text-[18px]">account_tree</span>
                    <span>Sơ đồ cây tổ chức</span>
                </button>
                </div>
            </div>

            <!-- SUMMARY KPI CARDS (4 cards) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-space-md">
                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Tổng số phòng ban</span>
                    <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[20px]">corporate_fare</span>
                    </div>
                </div>
                <div class="my-space-xs">
                    <span class="font-headline-xl text-headline-xl font-bold text-primary">4</span>
                    <span class="font-label-md text-label-md text-on-surface-variant font-medium ml-1">Đơn vị trực thuộc</span>
                </div>
                <span class="font-label-sm text-label-sm text-tertiary font-semibold flex items-center gap-1">
                    <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span> 100% Đang hoạt động
                </span>
                </div>

                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Tổng quy mô nhân sự</span>
                    <div class="w-9 h-9 rounded-lg bg-secondary-fixed flex items-center justify-center text-secondary">
                    <span class="material-symbols-outlined text-[20px]">groups</span>
                    </div>
                </div>
                <div class="my-space-xs">
                    <span class="font-headline-xl text-headline-xl font-bold text-on-surface">245</span>
                    <span class="font-label-md text-label-md text-outline ml-1">Cán bộ nhân viên</span>
                </div>
                <span class="font-label-sm text-label-sm text-secondary font-semibold">
                    Phân bổ đủ 4 phòng ban
                </span>
                </div>

                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Quy mô lớn nhất</span>
                    <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-tertiary">
                    <span class="material-symbols-outlined text-[20px]">deployed_code</span>
                    </div>
                </div>
                <div class="my-space-xs">
                    <span class="font-headline-md text-headline-md font-bold text-primary truncate block">Phòng Giải pháp 1</span>
                    <span class="font-body-sm text-body-sm text-outline">112 Kỹ sư lập trình (45.7%)</span>
                </div>
                <span class="font-label-sm text-label-sm text-outline">Khối R&amp;D trọng tâm</span>
                </div>

                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                <div class="flex items-center justify-between">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Cán bộ Quản lý</span>
                    <div class="w-9 h-9 rounded-lg bg-surface-container-low flex items-center justify-center text-primary-container">
                    <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
                    </div>
                </div>
                <div class="my-space-xs">
                    <span class="font-headline-xl text-headline-xl font-bold text-primary">12</span>
                    <span class="font-label-md text-label-md text-outline ml-1">Lãnh đạo phòng</span>
                </div>
                <span class="font-label-sm text-label-sm text-tertiary font-semibold">
                    Đủ Trưởng &amp; Phó phòng
                </span>
                </div>
            </div>

            <!-- SEARCH & FILTER TOOLBAR (Use Case Inputs) -->
            <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col md:flex-row items-stretch md:items-center justify-between gap-space-md">
                <!-- Search by Code or Name -->
                <div class="flex items-center gap-space-sm flex-1">
                <div class="relative w-full max-w-md">
                    <span class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-[20px]">search</span>
                    <input id="deptSearchInput" type="text" placeholder="Tìm theo mã (PB-TH, PB-KD...) hoặc tên phòng..." oninput="applyFilters()" class="w-full pl-10 pr-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all"/>
                </div>

                <!-- Filter by Status -->
                <select id="statusFilter" onchange="applyFilters()" class="px-3 py-2 rounded-xl bg-surface-container-low text-on-surface font-label-md text-label-md focus:outline-none cursor-pointer">
                    <option value="ALL">Tất cả trạng thái</option>
                    <option value="ACTIVE" selected>Đang hoạt động</option>
                    <option value="SUSPENDED">Tạm ngưng</option>
                </select>

                <!-- View Mode Toggle: Grid Cards vs Table -->
                <div class="flex items-center bg-surface-container-low p-1 rounded-xl">
                    <button id="viewGridBtn" onclick="toggleViewMode('grid')" class="p-1.5 rounded-lg bg-surface-container-lowest text-primary shadow-xs" title="Xem dạng thẻ lưới">
                    <span class="material-symbols-outlined text-[20px]">grid_view</span>
                    </button>
                    <button id="viewTableBtn" onclick="toggleViewMode('table')" class="p-1.5 rounded-lg text-outline hover:text-on-surface" title="Xem dạng bảng chi tiết">
                    <span class="material-symbols-outlined text-[20px]">table_rows</span>
                    </button>
                </div>
                </div>

                <!-- Results Counter & Reset -->
                <div class="flex items-center justify-between md:justify-end gap-space-sm">
                <span id="resultsCount" class="font-label-md text-label-md text-outline">Hiển thị <strong>4</strong> / 4 phòng ban</span>
                <button onclick="resetFilters()" class="font-label-sm text-label-sm text-secondary hover:underline">Đặt lại bộ lọc</button>
                </div>
            </div>

            <!-- ACCESS DENIED BANNER (Use case E3 Exception test state, hidden by default) -->
            <div id="accessDeniedBanner" class="hidden p-space-lg rounded-xl bg-error-container text-on-error-container flex items-center gap-space-md shadow-sm">
                <span class="material-symbols-outlined text-[32px] text-error">lock</span>
                <div class="flex flex-col">
                <h3 class="font-headline-sm text-headline-sm font-bold">E3: Truy cập bị từ chối (Không đủ thẩm quyền)</h3>
                <p class="font-body-md text-body-md">Vai trò hiện tại không có quyền truy cập danh mục cơ cấu tổ chức tập đoàn. Vui lòng liên hệ Admin hoặc chuyển quyền HR/Giám đốc ở thanh công cụ phía trên.</p>
                </div>
            </div>

            <!-- EMPTY STATE BANNER (Use Case E1 & E2 Exception) -->
            <div id="emptyStateBox" class="hidden py-16 flex-col items-center justify-center text-center bg-surface-container-lowest rounded-xl shadow-sm">
                <div class="w-16 h-16 rounded-full bg-surface-container flex items-center justify-center text-outline mb-3">
                <span class="material-symbols-outlined text-[32px]">search_off</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">E2 – Không tìm thấy phòng ban phù hợp!</h3>
                <p class="font-body-sm text-body-sm text-outline max-w-md mt-1">Không có phòng ban nào khớp với từ khóa tìm kiếm hoặc bộ lọc hiện tại. Vui lòng kiểm tra lại từ khóa hoặc xóa lọc.</p>
                <button onclick="resetFilters()" class="mt-4 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md shadow-sm">Xóa bộ lọc tìm kiếm</button>
            </div>

            <!-- GRID VIEW: 4 PHÒNG BAN THEO ĐÚNG YÊU CẦU DỮ LIỆU ĐẦU BÀI -->
            <div id="departmentsGrid" class="grid grid-cols-1 md:grid-cols-2 gap-space-lg">
                
                <!-- PHÒNG 1: PHÒNG TỔNG HỢP -->
                <div class="dept-card bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-all border border-transparent hover:border-secondary-container/50 flex flex-col justify-between"
                    data-code="PB-TH" data-name="Phòng Tổng hợp" data-status="ACTIVE" data-staff="38">
                <div>
                    <div class="flex items-start justify-between gap-space-md mb-space-sm">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-12 h-12 rounded-xl bg-primary-fixed flex items-center justify-center text-primary font-bold text-lg shadow-xs">
                        TH
                        </div>
                        <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-outline font-label-sm text-label-sm">Mã: PB-TH</span>
                            <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md text-primary font-bold">Phòng Tổng hợp</h2>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-xl bg-surface-container font-headline-sm text-headline-sm text-primary font-extrabold">
                        38 <span class="font-body-sm text-body-sm text-outline font-normal">nhân sự</span>
                    </span>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                    Chịu trách nhiệm quản trị vận hành nhân sự (HR), quản trị tài chính kế toán, hành chính văn phòng và đội ngũ vận chuyển hậu cần doanh nghiệp.
                    </p>

                    <!-- Key Leadership (Trưởng / Phó phòng) -->
                    <div class="mt-space-md p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary font-bold shadow-xs">
                        <span>LM</span>
                        </div>
                        <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-outline">Trưởng phòng phụ trách:</span>
                        <span class="font-body-md-bold text-body-md-bold text-on-surface">Lê Hoàng Mai (Trưởng phòng)</span>
                        </div>
                    </div>
                    <span class="font-body-sm text-body-sm text-secondary font-medium">1 Phó phòng hỗ trợ</span>
                    </div>

                    <!-- Position Tags according to user request -->
                    <div class="mt-space-md">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline block mb-1.5 font-semibold">Vị trí công việc trực thuộc:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">Phó, giám đốc phòng</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-primary font-medium">Nhân viên tổng hợp (HR)</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-secondary font-medium">Nhân viên kế toán</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-outline font-medium">Nhân viên Lái xe</span>
                    </div>
                    </div>
                </div>

                <!-- Action Links (Navigate to NS-022 and NS-023) -->
                <div class="mt-space-lg pt-space-md border-t border-surface-container-low flex items-center justify-between">
                    <span class="font-body-sm text-body-sm text-outline">Ngày thành lập: 15/01/2021</span>
                    <div class="flex items-center gap-space-xs">
                    <a href="#view-detail-pb-th" onclick="openDetailModal('PB-TH')" class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        <span>Chi tiết (NS-022)</span>
                    </a>
                    <a href="#view-staff-pb-th" onclick="openStaffModal('PB-TH', 'Phòng Tổng hợp')" class="px-3.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all flex items-center gap-1 shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">groups</span>
                        <span>DS Nhân viên (NS-023)</span>
                    </a>
                    </div>
                </div>
                </div>

                <!-- PHÒNG 2: PHÒNG KINH DOANH -->
                <div class="dept-card bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-all border border-transparent hover:border-secondary-container/50 flex flex-col justify-between"
                    data-code="PB-KD" data-name="Phòng Kinh doanh" data-status="ACTIVE" data-staff="45">
                <div>
                    <div class="flex items-start justify-between gap-space-md mb-space-sm">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-12 h-12 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary font-bold text-lg shadow-xs">
                        KD
                        </div>
                        <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-outline font-label-sm text-label-sm">Mã: PB-KD</span>
                            <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md text-primary font-bold">Phòng Kinh doanh</h2>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-xl bg-surface-container font-headline-sm text-headline-sm text-secondary font-extrabold">
                        45 <span class="font-body-sm text-body-sm text-outline font-normal">nhân sự</span>
                    </span>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                    Đẩy mạnh phát triển thị trường giải pháp phần mềm, quản lý quan hệ khách hàng doanh nghiệp B2B, phát triển dự án và xúc tiến hợp đồng.
                    </p>

                    <!-- Key Leadership -->
                    <div class="mt-space-md p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary font-bold shadow-xs">
                        <span>TA</span>
                        </div>
                        <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-outline">Trưởng phòng phụ trách:</span>
                        <span class="font-body-md-bold text-body-md-bold text-on-surface">Trần Tuấn Anh (Trưởng phòng)</span>
                        </div>
                    </div>
                    <span class="font-body-sm text-body-sm text-secondary font-medium">2 Phó phòng hỗ trợ</span>
                    </div>

                    <!-- Position Tags -->
                    <div class="mt-space-md">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline block mb-1.5 font-semibold">Vị trí công việc trực thuộc:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">Phó, giám đốc phòng</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-secondary font-medium">Chuyên viên kinh doanh</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-primary font-medium">Chuyên viên hỗ trợ dự án</span>
                    </div>
                    </div>
                </div>

                <!-- Action Links -->
                <div class="mt-space-lg pt-space-md border-t border-surface-container-low flex items-center justify-between">
                    <span class="font-body-sm text-body-sm text-outline">Ngày thành lập: 15/01/2021</span>
                    <div class="flex items-center gap-space-xs">
                    <a href="#view-detail-pb-kd" onclick="openDetailModal('PB-KD')" class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        <span>Chi tiết (NS-022)</span>
                    </a>
                    <a href="#view-staff-pb-kd" onclick="openStaffModal('PB-KD', 'Phòng Kinh doanh')" class="px-3.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all flex items-center gap-1 shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">groups</span>
                        <span>DS Nhân viên (NS-023)</span>
                    </a>
                    </div>
                </div>
                </div>

                <!-- PHÒNG 3: PHÒNG GIẢI PHÁP 1 -->
                <div class="dept-card bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-all border border-transparent hover:border-secondary-container/50 flex flex-col justify-between"
                    data-code="PB-GP1" data-name="Phòng Giải pháp 1" data-status="ACTIVE" data-staff="112">
                <div>
                    <div class="flex items-start justify-between gap-space-md mb-space-sm">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-12 h-12 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary font-bold text-lg shadow-xs">
                        GP1
                        </div>
                        <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-outline font-label-sm text-label-sm">Mã: PB-GP1</span>
                            <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md text-primary font-bold">Phòng Giải pháp 1</h2>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-xl bg-surface-container font-headline-sm text-headline-sm text-primary font-extrabold">
                        112 <span class="font-body-sm text-body-sm text-outline font-normal">nhân sự</span>
                    </span>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                    Nghiên cứu &amp; phát triển sản phẩm lõi SaaS, ứng dụng di động HRM và các nền tảng kiến trúc phần mềm phân tán cho khách hàng doanh nghiệp.
                    </p>

                    <!-- Key Leadership -->
                    <div class="mt-space-md p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary font-bold shadow-xs">
                        <span>TB</span>
                        </div>
                        <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-outline">Trưởng phòng phụ trách:</span>
                        <span class="font-body-md-bold text-body-md-bold text-on-surface">Trần Thị Bích (Trưởng phòng)</span>
                        </div>
                    </div>
                    <span class="font-body-sm text-body-sm text-secondary font-medium">2 Phó phòng kỹ thuật</span>
                    </div>

                    <!-- Position Tags -->
                    <div class="mt-space-md">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline block mb-1.5 font-semibold">Vị trí công việc trực thuộc:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">Phó, trưởng giám đốc phòng</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-primary font-bold">Kỹ sư lập trình (Đào tạo mức Kỹ sư)</span>
                    </div>
                    </div>
                </div>

                <!-- Action Links -->
                <div class="mt-space-lg pt-space-md border-t border-surface-container-low flex items-center justify-between">
                    <span class="font-body-sm text-body-sm text-outline">Ngày thành lập: 01/03/2021</span>
                    <div class="flex items-center gap-space-xs">
                    <a href="#view-detail-pb-gp1" onclick="openDetailModal('PB-GP1')" class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        <span>Chi tiết (NS-022)</span>
                    </a>
                    <a href="#view-staff-pb-gp1" onclick="openStaffModal('PB-GP1', 'Phòng Giải pháp 1')" class="px-3.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all flex items-center gap-1 shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">groups</span>
                        <span>DS Nhân viên (NS-023)</span>
                    </a>
                    </div>
                </div>
                </div>

                <!-- PHÒNG 4: PHÒNG GIẢI PHÁP 2 -->
                <div class="dept-card bg-surface-container-lowest p-space-lg rounded-xl shadow-sm hover:shadow-md transition-all border border-transparent hover:border-secondary-container/50 flex flex-col justify-between"
                    data-code="PB-GP2" data-name="Phòng Giải pháp 2" data-status="ACTIVE" data-staff="50">
                <div>
                    <div class="flex items-start justify-between gap-space-md mb-space-sm">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-12 h-12 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary font-bold text-lg shadow-xs">
                        GP2
                        </div>
                        <div class="flex flex-col">
                        <div class="flex items-center gap-2">
                            <span class="font-mono text-outline font-label-sm text-label-sm">Mã: PB-GP2</span>
                            <span class="px-2 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                        </div>
                        <h2 class="font-headline-md text-headline-md text-primary font-bold">Phòng Giải pháp 2</h2>
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-xl bg-surface-container font-headline-sm text-headline-sm text-primary font-extrabold">
                        50 <span class="font-body-sm text-body-sm text-outline font-normal">nhân sự</span>
                    </span>
                    </div>

                    <p class="font-body-sm text-body-sm text-on-surface-variant line-clamp-2 mt-1">
                    Đảm bảo hạ tầng máy chủ Cloud, cơ sở dữ liệu lớn, an ninh mạng bảo mật thông tin, triển khai tích hợp và tư vấn giải pháp chuyển đổi số cho doanh nghiệp.
                    </p>

                    <!-- Key Leadership -->
                    <div class="mt-space-md p-space-sm rounded-xl bg-surface-container-low flex items-center justify-between">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-9 h-9 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary font-bold shadow-xs">
                        <span>QH</span>
                        </div>
                        <div class="flex flex-col">
                        <span class="font-label-sm text-label-sm text-outline">Trưởng phòng phụ trách:</span>
                        <span class="font-body-md-bold text-body-md-bold text-on-surface">Đặng Quốc Hưng (Trưởng phòng)</span>
                        </div>
                    </div>
                    <span class="font-body-sm text-body-sm text-secondary font-medium">1 Phó phòng phụ trách</span>
                    </div>

                    <!-- Position Tags (7 vị trí cụ thể từ yêu cầu bài toán) -->
                    <div class="mt-space-md">
                    <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline block mb-1.5 font-semibold">Vị trí công việc trực thuộc:</span>
                    <div class="flex flex-wrap gap-1.5">
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-on-surface-variant">Phó, giám đốc phòng</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-secondary font-medium">Kỹ sư quản trị hệ thống</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-secondary font-medium">Kỹ sư cơ sở dữ liệu</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-error font-medium">Kỹ sư an toàn thông tin</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-primary font-medium">Chuyên viên tư vấn giải pháp</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-outline font-medium">Chuyên viên tích hợp</span>
                        <span class="px-2 py-1 rounded-lg bg-surface-container font-label-sm text-label-sm text-outline font-medium">Chuyên viên hỗ trợ phát triển</span>
                    </div>
                    </div>
                </div>

                <!-- Action Links -->
                <div class="mt-space-lg pt-space-md border-t border-surface-container-low flex items-center justify-between">
                    <span class="font-body-sm text-body-sm text-outline">Ngày thành lập: 10/06/2021</span>
                    <div class="flex items-center gap-space-xs">
                    <a href="#view-detail-pb-gp2" onclick="openDetailModal('PB-GP2')" class="px-3 py-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[16px]">visibility</span>
                        <span>Chi tiết (NS-022)</span>
                    </a>
                    <a href="#view-staff-pb-gp2" onclick="openStaffModal('PB-GP2', 'Phòng Giải pháp 2')" class="px-3.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all flex items-center gap-1 shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">groups</span>
                        <span>DS Nhân viên (NS-023)</span>
                    </a>
                    </div>
                </div>
                </div>

            </div>

            <!-- TABLE VIEW (Ẩn mặc định, hiển thị khi chuyển chế độ Table) -->
            <div id="departmentsTableWrapper" class="hidden bg-surface-container-lowest p-space-lg rounded-xl shadow-sm overflow-x-auto">
                <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface-container-low text-outline font-label-sm text-label-sm uppercase tracking-wider">
                    <th class="py-3 px-space-md rounded-l-xl">Mã &amp; Tên phòng ban</th>
                    <th class="py-3 px-space-md">Trưởng phòng phụ trách</th>
                    <th class="py-3 px-space-md">Số lượng nhân viên</th>
                    <th class="py-3 px-space-md">Vị trí công việc chính</th>
                    <th class="py-3 px-space-md">Trạng thái</th>
                    <th class="py-3 px-space-md text-right rounded-r-xl">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-surface-container-low text-on-surface">
                    <!-- Row 1 -->
                    <tr class="hover:bg-surface-container-low/50 transition-colors dept-table-row" data-code="PB-TH" data-name="Phòng Tổng hợp">
                    <td class="py-space-md px-space-md">
                        <div class="flex items-center gap-space-sm">
                        <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-primary font-bold">TH</div>
                        <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Phòng Tổng hợp</span>
                            <span class="font-mono font-body-sm text-body-sm text-outline">PB-TH</span>
                        </div>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-on-surface font-semibold">Lê Hoàng Mai</span>
                        <span class="font-body-sm text-body-sm text-outline">Trưởng phòng</span>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-headline-sm text-headline-sm text-primary font-bold">38</span>
                        <span class="font-body-sm text-body-sm text-outline">NV</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">HR, Kế toán, Lái xe, Phó/Giám đốc</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                    </td>
                    <td class="py-space-md px-space-md text-right">
                        <div class="flex items-center justify-end gap-1">
                        <button onclick="openDetailModal('PB-TH')" class="px-2.5 py-1.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm hover:bg-surface-container-high">Chi tiết</button>
                        <button onclick="openStaffModal('PB-TH', 'Phòng Tổng hợp')" class="px-2.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-primary">Nhân viên</button>
                        </div>
                    </td>
                    </tr>
                    <!-- Row 2 -->
                    <tr class="hover:bg-surface-container-low/50 transition-colors dept-table-row" data-code="PB-KD" data-name="Phòng Kinh doanh">
                    <td class="py-space-md px-space-md">
                        <div class="flex items-center gap-space-sm">
                        <div class="w-10 h-10 rounded-xl bg-secondary-fixed flex items-center justify-center text-secondary font-bold">KD</div>
                        <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Phòng Kinh doanh</span>
                            <span class="font-mono font-body-sm text-body-sm text-outline">PB-KD</span>
                        </div>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-on-surface font-semibold">Trần Tuấn Anh</span>
                        <span class="font-body-sm text-body-sm text-outline">Trưởng phòng</span>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-headline-sm text-headline-sm text-secondary font-bold">45</span>
                        <span class="font-body-sm text-body-sm text-outline">NV</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Kinh doanh, Hỗ trợ dự án, Quản lý phòng</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                    </td>
                    <td class="py-space-md px-space-md text-right">
                        <div class="flex items-center justify-end gap-1">
                        <button onclick="openDetailModal('PB-KD')" class="px-2.5 py-1.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm hover:bg-surface-container-high">Chi tiết</button>
                        <button onclick="openStaffModal('PB-KD', 'Phòng Kinh doanh')" class="px-2.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-primary">Nhân viên</button>
                        </div>
                    </td>
                    </tr>
                    <!-- Row 3 -->
                    <tr class="hover:bg-surface-container-low/50 transition-colors dept-table-row" data-code="PB-GP1" data-name="Phòng Giải pháp 1">
                    <td class="py-space-md px-space-md">
                        <div class="flex items-center gap-space-sm">
                        <div class="w-10 h-10 rounded-xl bg-tertiary-fixed flex items-center justify-center text-tertiary font-bold">GP1</div>
                        <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Phòng Giải pháp 1</span>
                            <span class="font-mono font-body-sm text-body-sm text-outline">PB-GP1</span>
                        </div>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-on-surface font-semibold">Trần Thị Bích</span>
                        <span class="font-body-sm text-body-sm text-outline">Trưởng phòng</span>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-headline-sm text-headline-sm text-primary font-bold">112</span>
                        <span class="font-body-sm text-body-sm text-outline">NV</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Kỹ sư lập trình, Ban giám đốc phòng</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                    </td>
                    <td class="py-space-md px-space-md text-right">
                        <div class="flex items-center justify-end gap-1">
                        <button onclick="openDetailModal('PB-GP1')" class="px-2.5 py-1.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm hover:bg-surface-container-high">Chi tiết</button>
                        <button onclick="openStaffModal('PB-GP1', 'Phòng Giải pháp 1')" class="px-2.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-primary">Nhân viên</button>
                        </div>
                    </td>
                    </tr>
                    <!-- Row 4 -->
                    <tr class="hover:bg-surface-container-low/50 transition-colors dept-table-row" data-code="PB-GP2" data-name="Phòng Giải pháp 2">
                    <td class="py-space-md px-space-md">
                        <div class="flex items-center gap-space-sm">
                        <div class="w-10 h-10 rounded-xl bg-surface-container-highest flex items-center justify-center text-primary font-bold">GP2</div>
                        <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Phòng Giải pháp 2</span>
                            <span class="font-mono font-body-sm text-body-sm text-outline">PB-GP2</span>
                        </div>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <div class="flex flex-col">
                        <span class="font-label-md text-label-md text-on-surface font-semibold">Đặng Quốc Hưng</span>
                        <span class="font-body-sm text-body-sm text-outline">Trưởng phòng</span>
                        </div>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-headline-sm text-headline-sm text-primary font-bold">50</span>
                        <span class="font-body-sm text-body-sm text-outline">NV</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">Sysadmin, DBA, CyberSec, Tích hợp &amp; Tư vấn</span>
                    </td>
                    <td class="py-space-md px-space-md">
                        <span class="px-2.5 py-1 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold">Đang hoạt động</span>
                    </td>
                    <td class="py-space-md px-space-md text-right">
                        <div class="flex items-center justify-end gap-1">
                        <button onclick="openDetailModal('PB-GP2')" class="px-2.5 py-1.5 rounded-lg bg-surface-container text-primary font-label-sm text-label-sm hover:bg-surface-container-high">Chi tiết</button>
                        <button onclick="openStaffModal('PB-GP2', 'Phòng Giải pháp 2')" class="px-2.5 py-1.5 rounded-lg bg-primary-container text-on-primary font-label-sm text-label-sm hover:bg-primary">Nhân viên</button>
                        </div>
                    </td>
                    </tr>
                </tbody>
                </table>
            </div>

            <!-- FOOTER AUDIT -->
            <div class="flex flex-col sm:flex-row items-center justify-between text-outline font-body-sm text-body-sm pb-space-lg">
                <span class="flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px] text-tertiary">verified_user</span>
                Quyền hạn: Xem danh mục phòng ban không làm thay đổi dữ liệu cơ sở (Read-only guarantee).
                </span>
                <span>Mã định danh hệ thống HRM: ORG-STRUCT-2025-V1</span>
            </div>

        </div>

        <script>
            function showToast(msg, isError = false) {
            const toast = document.getElementById('toastMessage');
            const text = document.getElementById('toastText');
            const icon = document.getElementById('toastIcon');
            if (!toast || !text) return;
            text.innerText = msg;
            icon.innerText = isError ? 'error' : 'check_circle';
            toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
            toast.classList.add('translate-y-0', 'opacity-100');
            setTimeout(() => {
                toast.classList.remove('translate-y-0', 'opacity-100');
                toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
            }, 3000);
            }

            function toggleViewMode(mode) {
            const grid = document.getElementById('departmentsGrid');
            const table = document.getElementById('departmentsTableWrapper');
            const gridBtn = document.getElementById('viewGridBtn');
            const tableBtn = document.getElementById('viewTableBtn');

            if (mode === 'grid') {
                grid.classList.remove('hidden');
                table.classList.add('hidden');
                gridBtn.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
                gridBtn.classList.remove('text-outline');
                tableBtn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
                tableBtn.classList.add('text-outline');
            } else {
                grid.classList.add('hidden');
                table.classList.remove('hidden');
                tableBtn.classList.add('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
                tableBtn.classList.remove('text-outline');
                gridBtn.classList.remove('bg-surface-container-lowest', 'text-primary', 'shadow-xs');
                gridBtn.classList.add('text-outline');
            }
            }

            function applyFilters() {
            const keyword = (document.getElementById('deptSearchInput')?.value || document.getElementById('globalSearchInput')?.value || '').toLowerCase().trim();
            const status = document.getElementById('statusFilter')?.value || 'ALL';
            const cards = document.querySelectorAll('.dept-card');
            const tableRows = document.querySelectorAll('.dept-table-row');
            let visibleCount = 0;

            cards.forEach(card => {
                const code = (card.getAttribute('data-code') || '').toLowerCase();
                const name = (card.getAttribute('data-name') || '').toLowerCase();
                const cardStatus = card.getAttribute('data-status');

                const matchKeyword = !keyword || code.includes(keyword) || name.includes(keyword);
                const matchStatus = (status === 'ALL') || (status === cardStatus);

                if (matchKeyword && matchStatus) {
                card.style.display = 'flex';
                visibleCount++;
                } else {
                card.style.display = 'none';
                }
            });

            tableRows.forEach(row => {
                const code = (row.getAttribute('data-code') || '').toLowerCase();
                const name = (row.getAttribute('data-name') || '').toLowerCase();
                const matchKeyword = !keyword || code.includes(keyword) || name.includes(keyword);
                row.style.display = matchKeyword ? '' : 'none';
            });

            const countEl = document.getElementById('resultsCount');
            if (countEl) countEl.innerHTML = `Hiển thị <strong>${visibleCount}</strong> / 4 phòng ban`;

            const emptyBox = document.getElementById('emptyStateBox');
            if (emptyBox) {
                if (visibleCount === 0) {
                emptyBox.classList.remove('hidden');
                emptyBox.classList.add('flex');
                } else {
                emptyBox.classList.add('hidden');
                emptyBox.classList.remove('flex');
                }
            }
            }

            function resetFilters() {
            const s1 = document.getElementById('deptSearchInput');
            const s2 = document.getElementById('globalSearchInput');
            const st = document.getElementById('statusFilter');
            if (s1) s1.value = '';
            if (s2) s2.value = '';
            if (st) st.value = 'ALL';
            applyFilters();
            showToast('Đã làm mới bộ lọc danh sách phòng ban');
            }

            function changeRoleContext(role) {
            const nameEl = document.getElementById('currentUserName');
            const roleEl = document.getElementById('currentUserRole');
            const deniedBanner = document.getElementById('accessDeniedBanner');
            const grid = document.getElementById('departmentsGrid');
            const table = document.getElementById('departmentsTableWrapper');

            if (role === 'employee') {
                // E3: Phân quyền từ chối
                if (deniedBanner) deniedBanner.classList.remove('hidden');
                if (grid) grid.classList.add('hidden');
                if (table) table.classList.add('hidden');
                nameEl.innerText = 'Nguyễn Văn An';
                roleEl.innerText = 'Nhân viên kỹ thuật · Khối R&D';
                showToast('E3: Bạn không có quyền truy cập cơ cấu tổ chức tập đoàn', true);
            } else {
                if (deniedBanner) deniedBanner.classList.add('hidden');
                toggleViewMode('grid');
                if (role === 'hr') {
                nameEl.innerText = 'Phạm Mai Lan';
                roleEl.innerText = 'HR Manager · LiHKn Corp';
                showToast('Đã chuyển quyền: HR (Xem toàn bộ phòng ban)');
                } else if (role === 'director') {
                nameEl.innerText = 'Đặng Quốc Hưng';
                roleEl.innerText = 'Tổng Giám Đốc C-Suite';
                showToast('Đã chuyển quyền: Giám Đốc');
                } else if (role === 'lead') {
                nameEl.innerText = 'Trần Thị Bích';
                roleEl.innerText = 'Trưởng phòng GP1';
                showToast('Đã chuyển quyền: Trưởng phòng Giải pháp 1');
                }
            }
            }

            function exportDepartmentList() {
            showToast('Đang kết xuất danh sách 4 phòng ban ra định dạng Excel (.xlsx)...');
            }

            function openDetailModal(deptCode) {
            showToast('Đang chuyển hướng xem chi tiết phòng ban ' + deptCode + ' (NS-022)...');
            }

            function openStaffModal(deptCode, deptName) {
            showToast('Đang tải danh sách nhân viên thuộc ' + deptName + ' (NS-023)...');
            }
        </script>
    </div>


@endsection