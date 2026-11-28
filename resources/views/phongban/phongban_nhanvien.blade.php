@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')
    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">

            <!-- BREADCRUMB & BACK NAVIGATION -->
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                <div class="flex items-center gap-space-xs text-body-sm text-outline">
                    <a href="#" class="hover:text-primary transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px]">domain</span>
                        <span>Cơ cấu tổ chức</span>
                    </a>
                    <span>/</span>
                    <a href="#" class="hover:text-primary transition-colors">Danh sách phòng ban (NS-021)</a>
                    <span>/</span>
                    <span class="text-on-surface font-medium" id="breadcrumbDeptCurrent">Danh sách nhân viên: Phòng Giải pháp
                        1 (PB-GP1)</span>
                </div>

                <!-- Quick Action Links -->
                <div class="flex items-center gap-space-xs">
                    <button onclick="goToDeptDetail()"
                        class="flex items-center gap-1 px-3 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">info</span>
                        <span>Xem chi tiết phòng ban (NS-022)</span>
                    </button>
                    <button onclick="exportStaffList()"
                        class="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px] text-secondary">download</span>
                        <span>Xuất danh sách Excel</span>
                    </button>
                </div>
            </div>

            <!-- DEPARTMENT SELECTOR HEADER & METRICS BANNER -->
            <div
                class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg">
                <div class="flex items-center gap-space-md">
                    <div class="w-14 h-14 rounded-2xl bg-tertiary-fixed text-tertiary flex items-center justify-center font-extrabold text-xl shadow-sm"
                        id="bannerDeptBadge">
                        GP1
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-space-xs flex-wrap">
                            <span
                                class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold uppercase">Use
                                Case NS-023</span>
                            <span class="text-outline font-body-sm">•</span>
                            <span class="font-body-sm text-outline">Phân bổ nhân sự trực thuộc</span>
                        </div>
                        <!-- Department Switcher Dropdown (Mã phòng ban hoặc ID phòng ban được lựa chọn) -->
                        <div class="flex items-center gap-space-sm mt-1">
                            <h1 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight">Danh sách
                                nhân viên:</h1>
                            <select id="activeDeptSelect" onchange="changeActiveDepartment(this.value)"
                                class="bg-surface-container-low border border-surface-variant font-headline-md text-headline-md text-primary font-bold px-3 py-1 rounded-xl focus:outline-none focus:ring-2 focus:ring-secondary cursor-pointer">
                                <option value="PB-GP1" selected>Phòng Giải pháp 1 (PB-GP1)</option>
                                <option value="PB-GP2">Phòng Giải pháp 2 (PB-GP2)</option>
                                <option value="PB-KD">Phòng Kinh doanh (PB-KD)</option>
                                <option value="PB-TH">Phòng Tổng hợp (PB-TH)</option>
                            </select>
                        </div>
                        <p class="font-body-sm text-body-sm text-on-surface-variant mt-0.5" id="bannerDeptDesc">
                            Theo dõi danh sách 112 nhân viên, tình trạng làm việc, 5 cấp bậc chức vụ và vị trí công việc kỹ
                            sư phần mềm.
                        </p>
                    </div>
                </div>

                <!-- Roster Stats Strip -->
                <div class="flex items-center gap-space-sm self-start lg:self-center flex-wrap">
                    <div
                        class="px-space-md py-2.5 rounded-xl bg-surface-container-low flex flex-col text-center min-w-[100px]">
                        <span class="font-label-sm text-label-sm text-outline">Tổng nhân viên</span>
                        <span class="font-headline-md text-headline-md text-primary font-bold" id="metricTotal">112</span>
                    </div>
                    <div
                        class="px-space-md py-2.5 rounded-xl bg-surface-container-low flex flex-col text-center min-w-[100px]">
                        <span class="font-label-sm text-label-sm text-outline">Đang làm việc</span>
                        <span class="font-headline-md text-headline-md text-tertiary font-bold" id="metricActive">108</span>
                    </div>
                    <div
                        class="px-space-md py-2.5 rounded-xl bg-surface-container-low flex flex-col text-center min-w-[100px]">
                        <span class="font-label-sm text-label-sm text-outline">Thử việc</span>
                        <span class="font-headline-md text-headline-md text-secondary font-bold"
                            id="metricProbation">3</span>
                    </div>
                    <div
                        class="px-space-md py-2.5 rounded-xl bg-surface-container-low flex flex-col text-center min-w-[100px]">
                        <span class="font-label-sm text-label-sm text-outline">Nghỉ phép</span>
                        <span class="font-headline-md text-headline-md text-error font-bold" id="metricLeave">1</span>
                    </div>
                </div>
            </div>

            <!-- SEARCH & ADVANCED FILTER BAR (Dữ liệu đầu vào: Mã NV, Họ tên, Chức vụ, Trạng thái) -->
            <div
                class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-space-md">

                <div class="flex items-center gap-space-sm flex-wrap flex-1">
                    <!-- Input: Từ khóa tìm kiếm nhân viên (mã nhân viên, họ tên) -->
                    <div class="relative flex-1 min-w-[240px]">
                        <span
                            class="material-symbols-outlined absolute left-3 top-2.5 text-outline text-[20px]">search</span>
                        <input id="staffSearchKeyword" oninput="filterEmployeeTable()" type="text"
                            placeholder="Tìm theo mã NV (LHK-001...), họ tên nhân viên..."
                            class="w-full pl-10 pr-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:ring-2 focus:ring-secondary transition-all" />
                    </div>

                    <!-- Input: Lọc theo 5 Chức vụ (Giám đốc, Phó giám đốc, Trưởng phòng, Phó phòng, Nhân viên) -->
                    <div class="flex items-center bg-surface-container-low px-2 py-1 rounded-xl">
                        <span class="material-symbols-outlined text-outline text-[18px] mr-1">military_tech</span>
                        <select id="staffRoleFilter" onchange="filterEmployeeTable()"
                            class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer">
                            <option value="ALL">Tất cả chức vụ (5 chức vụ)</option>
                            <option value="Giám đốc">Giám đốc</option>
                            <option value="Phó giám đốc">Phó giám đốc</option>
                            <option value="Trưởng phòng">Trưởng phòng</option>
                            <option value="Phó phòng">Phó phòng</option>
                            <option value="Nhân viên">Nhân viên</option>
                        </select>
                    </div>

                    <!-- Input: Lọc theo Vị trí công việc cụ thể -->
                    <div class="flex items-center bg-surface-container-low px-2 py-1 rounded-xl">
                        <span class="material-symbols-outlined text-outline text-[18px] mr-1">badge</span>
                        <select id="staffPositionFilter" onchange="filterEmployeeTable()"
                            class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer">
                            <option value="ALL">Tất cả vị trí công việc</option>
                            <!-- Options are populated dynamically based on department -->
                        </select>
                    </div>

                    <!-- Input: Trạng thái làm việc -->
                    <div class="flex items-center bg-surface-container-low px-2 py-1 rounded-xl">
                        <span class="material-symbols-outlined text-outline text-[18px] mr-1">timer</span>
                        <select id="staffStatusFilter" onchange="filterEmployeeTable()"
                            class="bg-transparent font-label-md text-label-md text-on-surface focus:outline-none cursor-pointer">
                            <option value="ALL">Tất cả trạng thái</option>
                            <option value="ACTIVE" selected>Chính thức (Active)</option>
                            <option value="PROBATION">Thử việc (Probation)</option>
                            <option value="LEAVE">Nghỉ phép / Nghỉ ốm</option>
                        </select>
                    </div>
                </div>

                <!-- Counter & Reset Filter -->
                <div class="flex items-center justify-between lg:justify-end gap-space-sm shrink-0">
                    <span id="filteredStaffCount" class="font-label-md text-label-md text-outline">Hiển thị
                        <strong>8</strong> nhân sự</span>
                    <button onclick="resetStaffFilters()"
                        class="font-label-sm text-label-sm text-secondary hover:underline">Đặt lại lọc</button>
                </div>
            </div>

            <!-- EXCEPTION STATE E4: TRƯỞNG PHÒNG TRUY CẬP PHÒNG BAN KHÔNG THUỘC QUẢN LÝ -->
            <div id="unauthorizedDeptBanner"
                class="hidden p-space-lg rounded-xl bg-error-container text-on-error-container flex items-center gap-space-md shadow-sm">
                <span class="material-symbols-outlined text-[32px] text-error">gavel</span>
                <div class="flex flex-col">
                    <h3 class="font-headline-sm text-headline-sm font-bold">E4 – Không có quyền truy cập phạm vi phòng ban
                        này!</h3>
                    <p class="font-body-md text-body-md">Trưởng phòng chỉ được xem danh sách nhân viên thuộc phòng ban mình
                        phụ trách. Bạn không có quyền truy cập dữ liệu nhân sự của phòng ban được chọn.</p>
                </div>
            </div>

            <!-- EXCEPTION STATE E3: KHÔNG TÌM THẤY NHÂN VIÊN PHÙ HỢP VỚI ĐIỀU KIỆN TÌM KIẾM -->
            <div id="staffEmptySearch"
                class="hidden py-16 flex-col items-center justify-center text-center bg-surface-container-lowest rounded-xl shadow-sm">
                <div
                    class="w-14 h-14 rounded-full bg-surface-container flex items-center justify-center text-outline mb-2">
                    <span class="material-symbols-outlined text-[28px]">person_search</span>
                </div>
                <h3 class="font-headline-sm text-headline-sm text-on-surface font-bold">E3 – Không tìm thấy nhân viên phù
                    hợp!</h3>
                <p class="font-body-sm text-body-sm text-outline max-w-md mt-1">Không có nhân viên nào thỏa mãn tiêu chí
                    tìm kiếm hoặc bộ lọc chức vụ trong phòng ban này.</p>
                <button onclick="resetStaffFilters()"
                    class="mt-4 px-4 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md shadow-sm">Làm
                    mới bộ lọc</button>
            </div>

            <!-- MAIN EMPLOYEE DATA TABLE (Luồng sự kiện chính NS-023: Mã NV, Họ tên, Chức vụ, SĐT, Email, Trạng thái) -->
            <div id="staffTableWrapper"
                class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-surface-container-low text-outline font-label-sm text-label-sm uppercase tracking-wider">
                                <th class="py-3.5 px-space-md rounded-l-xl">Mã NV &amp; Họ và tên</th>
                                <th class="py-3.5 px-space-md">Chức vụ (5 cấp)</th>
                                <th class="py-3.5 px-space-md">Vị trí công việc</th>
                                <th class="py-3.5 px-space-md">Số điện thoại</th>
                                <th class="py-3.5 px-space-md">Email doanh nghiệp</th>
                                <th class="py-3.5 px-space-md">Trạng thái làm việc</th>
                                <th class="py-3.5 px-space-md text-right rounded-r-xl">Hành động</th>
                            </tr>
                        </thead>
                        <tbody id="staffTableBody"
                            class="divide-y divide-surface-container-low text-on-surface font-body-sm text-body-sm">
                            <!-- Dynamic rows will be injected by JavaScript -->
                        </tbody>
                    </table>
                </div>

                <!-- Table Pagination & Audit Note -->
                <div
                    class="flex flex-col sm:flex-row items-center justify-between pt-space-xs text-outline font-body-sm text-body-sm border-t border-surface-container-low">
                    <div class="flex items-center gap-space-xs">
                        <span class="material-symbols-outlined text-[16px] text-tertiary">verified</span>
                        <span>Dữ liệu nhân viên được đồng bộ từ hồ sơ nhân sự chính thức (Read-only view).</span>
                    </div>
                    <div class="flex items-center gap-1 mt-2 sm:mt-0">
                        <button
                            class="px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high">Trước</button>
                        <span class="px-2 font-label-sm text-label-sm text-primary font-bold">Trang 1 / 1</span>
                        <button
                            class="px-2.5 py-1 rounded-lg bg-surface-container text-on-surface font-label-sm text-label-sm hover:bg-surface-container-high">Tiếp
                            theo</button>
                    </div>
                </div>

            </div>

            <!-- FOOTER AUDIT -->
            <div
                class="flex flex-col sm:flex-row items-center justify-between text-outline font-body-sm text-body-sm pb-space-lg">
                <span>Mã use case: NS-023 (Xem danh sách nhân viên thuộc từng phòng ban)</span>
                <span>Bảo mật: Phân quyền Trưởng phòng chỉ xem phạm vi quản lý</span>
            </div>

        </div>
        <script>
            // Master Database of Employees per Department mapped accurately to user's requirements
            const staffDatabase = {
                "PB-GP1": {
                    name: "Phòng Giải pháp 1",
                    badge: "GP1",
                    desc: "Theo dõi danh sách 112 nhân viên, tình trạng làm việc, 5 cấp bậc chức vụ và vị trí công việc kỹ sư phần mềm.",
                    positions: [
                        "Phó, trưởng giám đốc phòng",
                        "Kỹ sư lập trình (Đào tạo mức kỹ sư)"
                    ],
                    staffList: [{
                            id: "LHK-TECH-002",
                            name: "Trần Thị Bích",
                            role: "Trưởng phòng",
                            position: "Phó, trưởng giám đốc phòng",
                            phone: "(+84) 912 345 802",
                            email: "bich.tran@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TB"
                        },
                        {
                            id: "LHK-TECH-014",
                            name: "Võ Hoài Nam",
                            role: "Phó phòng",
                            position: "Phó, trưởng giám đốc phòng",
                            phone: "(+84) 983 221 814",
                            email: "nam.vo@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "VN"
                        },
                        {
                            id: "LHK-TECH-089",
                            name: "Nguyễn Văn An",
                            role: "Nhân viên",
                            position: "Kỹ sư lập trình (Đào tạo mức kỹ sư)",
                            phone: "(+84) 977 112 089",
                            email: "an.nguyen@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "NA"
                        },
                        {
                            id: "LHK-TECH-104",
                            name: "Lê Văn Tuấn",
                            role: "Nhân viên",
                            position: "Kỹ sư lập trình (Đào tạo mức kỹ sư)",
                            phone: "(+84) 904 556 104",
                            email: "tuan.le@lihkn.vn",
                            status: "LEAVE",
                            statusLabel: "Nghỉ ốm (1 ngày)",
                            avatar: "LT"
                        },
                        {
                            id: "LHK-TECH-115",
                            name: "Nguyễn Quốc Huy",
                            role: "Nhân viên",
                            position: "Kỹ sư lập trình (Đào tạo mức kỹ sư)",
                            phone: "(+84) 936 889 115",
                            email: "huy.nguyen@lihkn.vn",
                            status: "PROBATION",
                            statusLabel: "Thử việc (Kỳ 2)",
                            avatar: "QH"
                        },
                        {
                            id: "LHK-TECH-122",
                            name: "Trần Đình Khang",
                            role: "Nhân viên",
                            position: "Kỹ sư lập trình (Đào tạo mức kỹ sư)",
                            phone: "(+84) 918 334 122",
                            email: "khang.tran@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TK"
                        },
                        {
                            id: "LHK-TECH-130",
                            name: "Đỗ Thùy Trang",
                            role: "Nhân viên",
                            position: "Kỹ sư lập trình (Đào tạo mức kỹ sư)",
                            phone: "(+84) 962 445 130",
                            email: "trang.do@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TT"
                        },
                        {
                            id: "LHK-TECH-001",
                            name: "Lê Văn Thắng",
                            role: "Phó giám đốc",
                            position: "Phó, trưởng giám đốc phòng",
                            phone: "(+84) 903 445 001",
                            email: "thang.le@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "LT"
                        }
                    ]
                },

                "PB-GP2": {
                    name: "Phòng Giải pháp 2",
                    badge: "GP2",
                    desc: "Danh sách 50 nhân viên phụ trách hạ tầng máy chủ, an ninh mạng, cơ sở dữ liệu và tích hợp.",
                    positions: [
                        "Phó, giám đốc phòng",
                        "Kỹ sư quản trị hệ thống",
                        "Kỹ sư cơ sở dữ liệu",
                        "Kỹ sư an toàn thông tin",
                        "Chuyên viên tư vấn giải pháp",
                        "Chuyên viên tích hợp",
                        "Chuyên viên hỗ trợ phát triển"
                    ],
                    staffList: [{
                            id: "LHK-INF-001",
                            name: "Đặng Quốc Hưng",
                            role: "Trưởng phòng",
                            position: "Phó, giám đốc phòng",
                            phone: "(+84) 913 224 001",
                            email: "hung.dang@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "QH"
                        },
                        {
                            id: "LHK-INF-012",
                            name: "Hoàng Minh",
                            role: "Nhân viên",
                            position: "Kỹ sư quản trị hệ thống",
                            phone: "(+84) 988 554 012",
                            email: "minh.hoang@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "HM"
                        },
                        {
                            id: "LHK-INF-018",
                            name: "Đặng Tiến Dũng",
                            role: "Nhân viên",
                            position: "Kỹ sư cơ sở dữ liệu",
                            phone: "(+84) 932 119 018",
                            email: "dung.dang@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TD"
                        },
                        {
                            id: "LHK-INF-024",
                            name: "Vũ Minh Đức",
                            role: "Phó phòng",
                            position: "Kỹ sư an toàn thông tin",
                            phone: "(+84) 902 887 024",
                            email: "duc.vu@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "MD"
                        },
                        {
                            id: "LHK-INF-031",
                            name: "Phạm Quốc Toàn",
                            role: "Nhân viên",
                            position: "Chuyên viên tư vấn giải pháp",
                            phone: "(+84) 973 445 031",
                            email: "toan.pham@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "PT"
                        },
                        {
                            id: "LHK-INF-038",
                            name: "Ngô Kiến Huy",
                            role: "Nhân viên",
                            position: "Chuyên viên tích hợp",
                            phone: "(+84) 945 667 038",
                            email: "huy.ngo@lihkn.vn",
                            status: "PROBATION",
                            statusLabel: "Thử việc",
                            avatar: "KH"
                        }
                    ]
                },

                "PB-KD": {
                    name: "Phòng Kinh doanh",
                    badge: "KD",
                    desc: "Danh sách 45 nhân viên phụ trách phát triển thị trường giải pháp phần mềm B2B và chăm sóc đối tác.",
                    positions: [
                        "Phó, giám đốc phòng",
                        "Chuyên viên kinh doanh",
                        "Chuyên viên hỗ trợ dự án"
                    ],
                    staffList: [{
                            id: "LHK-SALES-001",
                            name: "Trần Tuấn Anh",
                            role: "Trưởng phòng",
                            position: "Phó, giám đốc phòng",
                            phone: "(+84) 909 332 001",
                            email: "anh.tran@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TA"
                        },
                        {
                            id: "LHK-SALES-015",
                            name: "Lê Hải Anh",
                            role: "Phó phòng",
                            position: "Phó, giám đốc phòng",
                            phone: "(+84) 914 556 015",
                            email: "haianh.le@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "HA"
                        },
                        {
                            id: "LHK-SALES-022",
                            name: "Trần Thùy Linh",
                            role: "Nhân viên",
                            position: "Chuyên viên kinh doanh",
                            phone: "(+84) 987 665 022",
                            email: "linh.tran@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TL"
                        },
                        {
                            id: "LHK-SALES-029",
                            name: "Phạm Hải Đăng",
                            role: "Nhân viên",
                            position: "Chuyên viên hỗ trợ dự án",
                            phone: "(+84) 933 221 029",
                            email: "dang.pham@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "HD"
                        }
                    ]
                },

                "PB-TH": {
                    name: "Phòng Tổng hợp",
                    badge: "TH",
                    desc: "Danh sách 38 nhân viên phụ trách Nhân sự (HR), Kế toán tài chính, hành chính và vận tải.",
                    positions: [
                        "Phó, giám đốc phòng",
                        "Nhân viên tổng hợp (HR)",
                        "Nhân viên kế toán",
                        "Nhân viên Lái xe"
                    ],
                    staffList: [{
                            id: "LHK-GEN-001",
                            name: "Lê Hoàng Mai",
                            role: "Trưởng phòng",
                            position: "Phó, giám đốc phòng",
                            phone: "(+84) 915 223 001",
                            email: "mai.le@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "HM"
                        },
                        {
                            id: "LHK-GEN-008",
                            name: "Phạm Mai Lan",
                            role: "Phó phòng",
                            position: "Nhân viên tổng hợp (HR)",
                            phone: "(+84) 908 112 008",
                            email: "lan.pham@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "ML"
                        },
                        {
                            id: "LHK-GEN-014",
                            name: "Nguyễn Thị Mai",
                            role: "Nhân viên",
                            position: "Nhân viên tổng hợp (HR)",
                            phone: "(+84) 972 334 014",
                            email: "mai.nguyen@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "TM"
                        },
                        {
                            id: "LHK-GEN-020",
                            name: "Trần Đình Huy",
                            role: "Nhân viên",
                            position: "Nhân viên kế toán",
                            phone: "(+84) 938 445 020",
                            email: "huy.tran@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "DH"
                        },
                        {
                            id: "LHK-GEN-031",
                            name: "Vũ Văn Lộc",
                            role: "Nhân viên",
                            position: "Nhân viên Lái xe",
                            phone: "(+84) 903 778 031",
                            email: "loc.vu@lihkn.vn",
                            status: "ACTIVE",
                            statusLabel: "Chính thức",
                            avatar: "VL"
                        }
                    ]
                }
            };

            let currentDeptKey = "PB-GP1";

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

            function populatePositionDropdown(positions) {
                const select = document.getElementById('staffPositionFilter');
                if (!select) return;
                select.innerHTML = '<option value="ALL">Tất cả vị trí công việc</option>' +
                    positions.map(p => `<option value="${p}">${p}</option>`).join('');
            }

            function renderStaffTable() {
                const data = staffDatabase[currentDeptKey];
                if (!data) return;

                document.getElementById('breadcrumbDeptCurrent').innerText =
                    `Danh sách nhân viên: ${data.name} (${currentDeptKey})`;
                document.getElementById('bannerDeptBadge').innerText = data.badge;
                document.getElementById('bannerDeptDesc').innerText = data.desc;
                populatePositionDropdown(data.positions);

                filterEmployeeTable();
            }

            function filterEmployeeTable() {
                const data = staffDatabase[currentDeptKey];
                if (!data) return;

                const keyword = (document.getElementById('staffSearchKeyword')?.value || document.getElementById(
                    'fastSearchInput')?.value || '').toLowerCase().trim();
                const roleFilter = document.getElementById('staffRoleFilter')?.value || 'ALL';
                const posFilter = document.getElementById('staffPositionFilter')?.value || 'ALL';
                const statusFilter = document.getElementById('staffStatusFilter')?.value || 'ALL';

                const tbody = document.getElementById('staffTableBody');
                const emptyBox = document.getElementById('staffEmptySearch');
                const tableWrapper = document.getElementById('staffTableWrapper');

                let matchCount = 0;
                let html = '';

                data.staffList.forEach(emp => {
                    const matchKeyword = !keyword || emp.id.toLowerCase().includes(keyword) || emp.name.toLowerCase()
                        .includes(keyword) || emp.email.toLowerCase().includes(keyword);
                    const matchRole = (roleFilter === 'ALL') || (emp.role === roleFilter);
                    const matchPos = (posFilter === 'ALL') || (emp.position === posFilter);
                    const matchStatus = (statusFilter === 'ALL') || (emp.status === statusFilter);

                    if (matchKeyword && matchRole && matchPos && matchStatus) {
                        matchCount++;
                        let statusBadge = '';
                        if (emp.status === 'ACTIVE') {
                            statusBadge =
                                `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-secondary"></span> Chính thức</span>`;
                        } else if (emp.status === 'PROBATION') {
                            statusBadge =
                                `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-secondary font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-secondary-container"></span> Thử việc</span>`;
                        } else {
                            statusBadge =
                                `<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-semibold"><span class="w-1.5 h-1.5 rounded-full bg-error"></span> ${emp.statusLabel}</span>`;
                        }

                        let roleBadge = '';
                        if (emp.role === 'Trưởng phòng' || emp.role === 'Giám đốc') {
                            roleBadge =
                                `<span class="px-2 py-0.5 rounded bg-primary-fixed text-primary font-label-sm text-label-sm font-bold">${emp.role}</span>`;
                        } else if (emp.role === 'Phó phòng' || emp.role === 'Phó giám đốc') {
                            roleBadge =
                                `<span class="px-2 py-0.5 rounded bg-secondary-fixed text-secondary font-label-sm text-label-sm font-semibold">${emp.role}</span>`;
                        } else {
                            roleBadge =
                                `<span class="px-2 py-0.5 rounded bg-surface-container text-on-surface font-label-sm text-label-sm">${emp.role}</span>`;
                        }

                        html += `
            <tr class="hover:bg-surface-container-low/50 transition-colors">
              <td class="py-3 px-space-md">
                <div class="flex items-center gap-space-sm">
                  <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-on-primary font-bold text-xs shadow-xs">
                    ${emp.avatar}
                  </div>
                  <div class="flex flex-col">
                    <span class="font-body-md-bold text-body-md-bold text-on-surface">${emp.name}</span>
                    <span class="font-mono text-outline font-body-sm text-[12px]">${emp.id}</span>
                  </div>
                </div>
              </td>
              <td class="py-3 px-space-md">
                ${roleBadge}
              </td>
              <td class="py-3 px-space-md">
                <span class="font-body-sm text-body-sm font-medium text-on-surface-variant">${emp.position}</span>
              </td>
              <td class="py-3 px-space-md">
                <span class="font-mono font-body-sm text-body-sm text-outline">${emp.phone}</span>
              </td>
              <td class="py-3 px-space-md">
                <span class="font-body-sm text-body-sm text-secondary hover:underline cursor-pointer">${emp.email}</span>
              </td>
              <td class="py-3 px-space-md">
                ${statusBadge}
              </td>
              <td class="py-3 px-space-md text-right">
                <div class="flex items-center justify-end gap-1">
                  <button onclick="viewEmployeeDetail('${emp.id}', '${emp.name}')" class="p-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary" title="Xem hồ sơ nhân sự">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                  </button>
                  <button onclick="openMailClient('${emp.email}')" class="p-1.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-secondary" title="Gửi thư công vụ">
                    <span class="material-symbols-outlined text-[18px]">mail</span>
                  </button>
                </div>
              </td>
            </tr>
          `;
                    }
                });

                tbody.innerHTML = html;
                document.getElementById('filteredStaffCount').innerHTML = `Hiển thị <strong>${matchCount}</strong> nhân sự`;

                if (matchCount === 0) {
                    emptyBox.classList.remove('hidden');
                    emptyBox.classList.add('flex');
                    tableWrapper.classList.add('hidden');
                } else {
                    emptyBox.classList.add('hidden');
                    emptyBox.classList.remove('flex');
                    tableWrapper.classList.remove('hidden');
                }
            }

            function changeActiveDepartment(deptCode) {
                currentDeptKey = deptCode;
                renderStaffTable();
                showToast(`Đã nạp danh sách nhân viên của ${staffDatabase[deptCode].name}`);
            }

            function resetStaffFilters() {
                const s1 = document.getElementById('staffSearchKeyword');
                const s2 = document.getElementById('fastSearchInput');
                const rf = document.getElementById('staffRoleFilter');
                const pf = document.getElementById('staffPositionFilter');
                const sf = document.getElementById('staffStatusFilter');
                if (s1) s1.value = '';
                if (s2) s2.value = '';
                if (rf) rf.value = 'ALL';
                if (pf) pf.value = 'ALL';
                if (sf) sf.value = 'ALL';
                filterEmployeeTable();
                showToast('Đã đặt lại toàn bộ tiêu chí tìm kiếm nhân viên');
            }

            function switchAuthScope(role) {
                const unauthBanner = document.getElementById('unauthorizedDeptBanner');
                const tableWrapper = document.getElementById('staffTableWrapper');
                const searchBox = document.getElementById('staffEmptySearch');

                if (role === 'unauthorized') {
                    // E4: Trưởng phòng lựa chọn phòng ban không thuộc phạm vi quản lý
                    unauthBanner.classList.remove('hidden');
                    tableWrapper.classList.add('hidden');
                    searchBox.classList.add('hidden');
                    showToast('E4: Trưởng phòng chỉ xem được nhân sự thuộc phòng mình quản lý!', true);
                } else {
                    unauthBanner.classList.add('hidden');
                    tableWrapper.classList.remove('hidden');
                    if (role === 'head_gp1') {
                        // Khóa cố định phòng ban GP1
                        document.getElementById('activeDeptSelect').value = 'PB-GP1';
                        changeActiveDepartment('PB-GP1');
                        showToast('Đã giới hạn thẩm quyền: Trưởng phòng GP1');
                    } else {
                        showToast('Đã áp dụng thẩm quyền quản lý toàn bộ phòng ban');
                    }
                }
            }

            function goToDeptDetail() {
                showToast(`Đang mở màn hình NS-022: Chi tiết thông tin ${currentDeptKey}...`);
            }

            function exportStaffList() {
                showToast(`Đang xuất danh bạ nhân sự ${currentDeptKey} ra file Excel (.xlsx)...`);
            }

            function viewEmployeeDetail(empId, name) {
                showToast(`Đang tải hồ sơ cán bộ: ${name} (${empId})...`);
            }

            function openMailClient(email) {
                showToast(`Mở soạn thảo email gửi tới ${email}...`);
            }

            // Initialize on page load
            window.addEventListener('DOMContentLoaded', () => {
                renderStaffTable();
            });
        </script>
    </div>
@endsection
