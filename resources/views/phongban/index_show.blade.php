@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')

    <div class="max-w-[1440px] mx-auto p-space-lg">
        

        <div class="flex flex-col w-full gap-space-lg">
                
            <div class="max-w-[1440px] mx-auto p-space-lg">
                <div class="flex flex-col w-full gap-space-lg">

                <!-- BREADCRUMB & BACK ACTION -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-space-sm">
                    <div class="flex items-center gap-space-xs text-body-sm text-outline">
                    <a href="#" class="hover:text-primary transition-colors flex items-center gap-1">
                        <span class="material-symbols-outlined text-[18px]">domain</span>
                        <span>Cơ cấu tổ chức</span>
                    </a>
                    <span>/</span>
                    <a href="#" class="hover:text-primary transition-colors">Danh sách phòng ban (NS-021)</a>
                    <span>/</span>
                    <span class="text-on-surface font-medium" id="breadcrumbDeptName">Chi tiết Phòng Giải pháp 1 (PB-GP1)</span>
                    </div>

                    <!-- Return back button as required by NS-022 luồng chính -->
                    <div class="flex items-center gap-space-xs">
                    <button onclick="historyBack()" class="flex items-center gap-1 px-3.5 py-2 rounded-xl bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-all shadow-xs">
                        <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                        <span>Quay lại danh sách phòng ban (NS-021)</span>
                    </button>
                    <button onclick="goToStaffList()" class="flex items-center gap-1.5 px-4 py-2 rounded-xl bg-primary-container text-on-primary font-label-md text-label-md hover:bg-primary transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">group</span>
                        <span>Xem danh sách nhân viên phòng (NS-023)</span>
                    </button>
                    </div>
                </div>

                <!-- TOP HERO DEPARTMENT DOSSIER -->
                <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col lg:flex-row lg:items-center justify-between gap-space-lg relative overflow-hidden">
                    <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-secondary-container/10 blur-3xl pointer-events-none"></div>

                    <div class="flex items-start gap-space-md z-10">
                    <div class="w-16 h-16 rounded-2xl bg-tertiary-fixed text-tertiary flex items-center justify-center font-extrabold text-2xl shadow-sm shrink-0" id="deptLogoBadge">
                        GP1
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-space-xs flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-mono font-label-sm text-label-sm font-bold uppercase tracking-wider" id="deptHeroCode">MÃ: PB-GP1</span>
                        <span class="px-2.5 py-0.5 rounded-full bg-tertiary-fixed text-on-tertiary-fixed font-label-sm text-label-sm font-semibold flex items-center gap-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-tertiary"></span>
                            <span id="deptHeroStatus">Đang hoạt động</span>
                        </span>
                        <span class="text-outline font-body-sm">•</span>
                        <span class="font-body-sm text-outline" id="deptHeroEst">Thành lập: 01/03/2021 (4 năm hoạt động)</span>
                        </div>
                        <h1 class="font-headline-xl text-headline-xl text-primary font-bold tracking-tight mt-1" id="deptHeroTitle">
                        Phòng Giải pháp 1
                        </h1>
                        <p class="font-body-md text-body-md text-on-surface-variant max-w-3xl mt-1" id="deptHeroDesc">
                        Chịu trách nhiệm nghiên cứu kiến trúc hệ thống, phát triển các giải pháp phần mềm lõi SaaS Enterprise, ứng dụng HRM trên nền tảng Cloud và xây dựng chuẩn kỹ thuật phần mềm toàn tập đoàn LiHKn.
                        </p>
                    </div>
                    </div>

                    <!-- Quick Metrics Strip -->
                    <div class="flex items-center gap-space-md z-10 self-start lg:self-center shrink-0">
                    <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col text-center min-w-[110px]">
                        <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Quy mô</span>
                        <span class="font-headline-lg text-headline-lg text-primary font-extrabold" id="deptHeroCount">112</span>
                        <span class="font-label-sm text-label-sm text-secondary font-medium">Nhân sự</span>
                    </div>
                    <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col text-center min-w-[110px]">
                        <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Trực thuộc</span>
                        <span class="font-headline-lg text-headline-lg text-tertiary font-extrabold">Khối R&amp;D</span>
                        <span class="font-label-sm text-label-sm text-outline">Trụ sở HN &amp; HCM</span>
                    </div>
                    </div>
                </div>

                <!-- 2 COLUMNS LAYOUT: LEFT DETAILS & RIGHT HIERARCHY -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
                    
                    <!-- LEFT 7 COLS: ADMINISTRATIVE & FUNCTIONAL DOSSIER -->
                    <div class="lg:col-span-7 flex flex-col gap-space-lg">

                    <!-- CARD 1: THÔNG TIN HÀNH CHÍNH & MÔ TẢ NHIỆM VỤ (Theo Use Case NS-022) -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary text-[22px]">assignment</span>
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Chức năng &amp; Nhiệm vụ cốt lõi</h2>
                        </div>
                        <span class="px-2 py-0.5 rounded bg-surface-container font-label-sm text-label-sm text-outline">Chuẩn ISO 9001:2015</span>
                        </div>

                        <div class="space-y-space-sm text-on-surface-variant font-body-md text-body-md">
                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-start gap-space-sm">
                            <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5">terminal</span>
                            <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Phát triển phần mềm cốt lõi (Core SaaS Development)</span>
                            <p class="font-body-sm text-body-sm text-outline mt-0.5">Nghiên cứu kiến trúc Microservices, xây dựng Backend Golang/Java và Frontend Vue/React phục vụ nền tảng LiHKn HRM và hệ thống đối tác.</p>
                            </div>
                        </div>

                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-start gap-space-sm">
                            <span class="material-symbols-outlined text-tertiary text-[20px] mt-0.5">verified</span>
                            <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Đào tạo chuẩn năng lực &amp; Tay nghề kỹ sư</span>
                            <p class="font-body-sm text-body-sm text-outline mt-0.5">Đặc thù: Nhân sự lập trình không chỉ yêu cầu bằng cấp mà được đào tạo thực chiến đạt chuẩn chức danh Kỹ sư phần mềm của tập đoàn.</p>
                            </div>
                        </div>

                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-start gap-space-sm">
                            <span class="material-symbols-outlined text-primary text-[20px] mt-0.5">code_blocks</span>
                            <div class="flex flex-col">
                            <span class="font-body-md-bold text-body-md-bold text-on-surface">Kiểm thử tự động &amp; CI/CD Pipeline</span>
                            <p class="font-body-sm text-body-sm text-outline mt-0.5">Thực hiện kiểm thử đơn vị, tự động hóa quy trình triển khai phần mềm liên tục và duy trì tính toàn vẹn phiên bản Release.</p>
                            </div>
                        </div>
                        </div>

                        <!-- Department Info Table Grid -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-space-sm pt-space-xs">
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center justify-between">
                            <span class="text-outline font-body-sm text-body-sm">Mã định danh nội bộ:</span>
                            <span class="font-mono font-body-md-bold text-on-surface" id="detailDeptCode">PB-GP1</span>
                        </div>
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center justify-between">
                            <span class="text-outline font-body-sm text-body-sm">Ngày thành lập:</span>
                            <span class="font-body-md-bold text-on-surface">01/03/2021</span>
                        </div>
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center justify-between">
                            <span class="text-outline font-body-sm text-body-sm">Địa điểm làm việc:</span>
                            <span class="font-body-md-bold text-on-surface">Tầng 5, Tòa nhà LiHKn Hub</span>
                        </div>
                        <div class="p-space-sm rounded-lg bg-surface-container-low flex items-center justify-between">
                            <span class="text-outline font-body-sm text-body-sm">Chỉ tiêu SLA vận hành:</span>
                            <span class="font-body-md-bold text-tertiary">99.8% Tiến độ Sprint</span>
                        </div>
                        </div>
                    </div>

                    <!-- CARD 2: BAN LÃNH ĐẠO PHÒNG BAN & TRÁCH NHIỆM PHÊ DUYỆT -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-secondary text-[22px]">badge</span>
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Lãnh đạo phụ trách phòng</h2>
                        </div>
                        <span class="font-label-sm text-label-sm text-secondary font-semibold">Theo hồ sơ phân quyền</span>
                        </div>

                        <!-- Leader 1: Trưởng phòng (Head of Department) -->
                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
                        <div class="flex items-center gap-space-md">
                            <div class="w-12 h-12 rounded-xl bg-primary text-on-primary flex items-center justify-center font-bold text-lg shadow-sm">
                            TB
                            </div>
                            <div class="flex flex-col">
                            <div class="flex items-center gap-2">
                                <span class="font-headline-sm text-headline-sm text-on-surface font-bold" id="leaderName">Trần Thị Bích</span>
                                <span class="px-2 py-0.5 rounded bg-primary-fixed text-primary font-label-sm text-label-sm font-bold uppercase">Trưởng phòng</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-outline mt-0.5">Mã NV: LHK-TECH-002 • Chuyên môn: Kiến trúc giải pháp (Solutions Architect)</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-[16px] text-secondary">mail</span> bich.tran@lihkn.vn • 
                                <span class="material-symbols-outlined text-[16px] text-secondary">phone</span> Ext: 8402
                            </span>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold hidden sm:inline-block">Toàn quyền phê duyệt</span>
                        </div>

                        <!-- Leader 2: Phó phòng (Deputy Head) -->
                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
                        <div class="flex items-center gap-space-md">
                            <div class="w-12 h-12 rounded-xl bg-secondary-fixed text-secondary flex items-center justify-center font-bold text-lg shadow-sm">
                            VN
                            </div>
                            <div class="flex flex-col">
                            <div class="flex items-center gap-2">
                                <span class="font-headline-sm text-headline-sm text-on-surface font-bold">Võ Hoài Nam</span>
                                <span class="px-2 py-0.5 rounded bg-surface-container-highest text-on-surface font-label-sm text-label-sm font-semibold uppercase">Phó phòng kỹ thuật</span>
                            </div>
                            <span class="font-body-sm text-body-sm text-outline mt-0.5">Mã NV: LHK-TECH-014 • Phụ trách kỹ thuật &amp; Ca trực On-call 24/7</span>
                            <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-1 mt-1">
                                <span class="material-symbols-outlined text-[16px] text-secondary">mail</span> nam.vo@lihkn.vn • 
                                <span class="material-symbols-outlined text-[16px] text-secondary">phone</span> Ext: 8412
                            </span>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-outline font-medium hidden sm:inline-block">Duyệt ca &amp; Đơn phép</span>
                        </div>
                    </div>

                    </div>

                    <!-- RIGHT 5 COLS: POSITION ROSTER & ORG TREE HIERARCHY -->
                    <div class="lg:col-span-5 flex flex-col gap-space-lg">

                    <!-- CARD 3: VỊ TRÍ CÔNG VIỆC THEO QUY CHUẨN ĐẦU BÀI -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-primary text-[22px]">work</span>
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Vị trí công việc trực thuộc</h2>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">Theo quy định</span>
                        </div>

                        <p class="font-body-sm text-body-sm text-outline">
                        Danh sách vị trí công việc được thiết lập cho <strong class="text-primary font-semibold" id="positionsDeptLabel">Phòng Giải pháp 1</strong>:
                        </p>

                        <!-- Dynamic Position Cards for GP1 -->
                        <div id="positionListContainer" class="flex flex-col gap-space-sm">
                        <!-- Position 1 -->
                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
                            <div class="flex items-center gap-space-sm">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary font-bold shadow-xs">
                                <span class="material-symbols-outlined text-[20px]">military_tech</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-body-md-bold text-body-md-bold text-on-surface">Phó, trưởng giám đốc phòng</span>
                                <span class="font-body-sm text-body-sm text-outline">Khung chức vụ: Trưởng / Phó phòng (3 nhân sự)</span>
                            </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-bold">Level 4-5</span>
                        </div>

                        <!-- Position 2: Kỹ sư lập trình (Đào tạo mức kỹ sư) -->
                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between border-l-4 border-primary">
                            <div class="flex items-center gap-space-sm">
                            <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-secondary font-bold shadow-xs">
                                <span class="material-symbols-outlined text-[20px]">code</span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-body-md-bold text-body-md-bold text-on-surface">Kỹ sư lập trình</span>
                                <span class="font-body-sm text-body-sm text-primary font-medium">Được đào tạo ở mức kỹ sư (109 nhân sự)</span>
                            </div>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-bold">Core Dev</span>
                        </div>
                        </div>

                        <!-- Position Requirement Note -->
                        <div class="p-space-sm rounded-lg bg-primary-fixed/30 border border-primary-fixed flex items-start gap-space-xs text-body-sm">
                        <span class="material-symbols-outlined text-primary text-[18px] mt-0.5">info</span>
                        <span class="text-on-surface-variant font-body-sm">
                            Ghi chú nghiệp vụ: Vị trí Kỹ sư lập trình tại Phòng Giải pháp 1 không bắt buộc có bằng kỹ sư đại học chính quy nhưng bắt buộc vượt qua chương trình thẩm định năng lực thực hành mức kỹ sư của tập đoàn.
                        </span>
                        </div>
                    </div>

                    <!-- CARD 4: CƠ CẤU CHỨC VỤ 5 CẤP BẬC TẠI PHÒNG (Bảng Chức vụ) -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                        <div class="flex items-center gap-space-xs">
                            <span class="material-symbols-outlined text-tertiary text-[22px]">stairs</span>
                            <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Phân bổ 5 Cấp bậc Chức vụ</h2>
                        </div>
                        <span class="font-label-sm text-label-sm text-outline">Tổng: 112 NV</span>
                        </div>

                        <!-- 5 Chức vụ theo đúng đề bài: Giám đốc, Phó giám đốc, Trưởng phòng, Phó phòng, Nhân viên -->
                        <div class="space-y-2.5">
                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-1">
                            <span class="text-on-surface font-semibold">1. Giám đốc / Phó Giám đốc khối phụ trách</span>
                            <span class="text-primary font-bold">1 người (0.9%)</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                            <div class="bg-primary h-full rounded-full" style="width: 2%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-1">
                            <span class="text-on-surface font-semibold">2. Trưởng phòng</span>
                            <span class="text-primary font-bold">1 người (0.9%)</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                            <div class="bg-primary-container h-full rounded-full" style="width: 2%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-1">
                            <span class="text-on-surface font-semibold">3. Phó phòng</span>
                            <span class="text-secondary font-bold">2 người (1.8%)</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                            <div class="bg-secondary h-full rounded-full" style="width: 3.5%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-1">
                            <span class="text-on-surface font-semibold">4. Kỹ sư / Chuyên viên chính (Senior)</span>
                            <span class="text-secondary font-bold">28 người (25.0%)</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                            <div class="bg-secondary-container h-full rounded-full" style="width: 25%"></div>
                            </div>
                        </div>

                        <div>
                            <div class="flex justify-between font-label-md text-label-md mb-1">
                            <span class="text-on-surface font-semibold">5. Nhân viên Kỹ thuật (Đào tạo mức Kỹ sư)</span>
                            <span class="text-tertiary font-bold">80 người (71.4%)</span>
                            </div>
                            <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                            <div class="bg-tertiary-fixed-dim h-full rounded-full" style="width: 71.4%"></div>
                            </div>
                        </div>
                        </div>

                        <div class="pt-space-xs">
                        <button onclick="goToStaffList()" class="w-full py-2.5 px-space-md rounded-xl bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md flex items-center justify-center gap-space-xs transition-colors">
                            <span class="material-symbols-outlined text-[18px]">list_alt</span>
                            <span>Xem toàn bộ 112 nhân viên trong NS-023</span>
                        </button>
                        </div>
                    </div>

                    </div>

                </div>

                <!-- FOOTER AUDIT -->
                <div class="flex flex-col sm:flex-row items-center justify-between text-outline font-body-sm text-body-sm pb-space-lg">
                    <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px] text-tertiary">lock</span>
                    Quy định NS-022: Chức năng xem chi tiết không làm thay đổi dữ liệu cấu hình phòng ban.
                    </span>
                    <span>Mã hồ sơ: NS-022-ORG-DETAIL-2025</span>
                </div>

                </div>
            </div>
            

        </div>

            <script>
                const deptDatabase = {
                "PB-GP1": {
                    code: "PB-GP1",
                    name: "Phòng Giải pháp 1",
                    status: "Đang hoạt động",
                    est: "01/03/2021",
                    staff: 112,
                    logo: "GP1",
                    logoBg: "bg-tertiary-fixed text-tertiary",
                    leader: "Trần Thị Bích",
                    desc: "Chịu trách nhiệm nghiên cứu kiến trúc hệ thống, phát triển các giải pháp phần mềm lõi SaaS Enterprise, ứng dụng HRM trên nền tảng Cloud và xây dựng chuẩn kỹ thuật phần mềm toàn tập đoàn LiHKn.",
                    positions: [
                    { title: "Phó, trưởng giám đốc phòng", meta: "Khung chức vụ: Trưởng / Phó phòng (3 nhân sự)", badge: "Level 4-5" },
                    { title: "Kỹ sư lập trình", meta: "Được đào tạo ở mức kỹ sư (109 nhân sự)", badge: "Core Dev", highlight: true }
                    ]
                },
                "PB-GP2": {
                    code: "PB-GP2",
                    name: "Phòng Giải pháp 2",
                    status: "Đang hoạt động",
                    est: "10/06/2021",
                    staff: 50,
                    logo: "GP2",
                    logoBg: "bg-surface-container-highest text-primary",
                    leader: "Đặng Quốc Hưng",
                    desc: "Đảm bảo hạ tầng máy chủ Cloud, cơ sở dữ liệu lớn, an ninh mạng bảo mật thông tin, triển khai tích hợp và tư vấn giải pháp chuyển đổi số cho doanh nghiệp.",
                    positions: [
                    { title: "Phó, giám đốc phòng", meta: "Quản lý điều hành phòng hạ tầng & an ninh", badge: "Level 4-5" },
                    { title: "Kỹ sư quản trị hệ thống (Sysadmin)", meta: "Vận hành máy chủ Linux/Cloud & Cluster", badge: "Infrastructure" },
                    { title: "Kỹ sư cơ sở dữ liệu (DBA)", meta: "Tối ưu hóa PostgreSQL, Redis và sao lưu DB", badge: "Data" },
                    { title: "Kỹ sư an toàn thông tin (CyberSec)", meta: "Giám sát WAF, phòng chống xâm nhập & SOC", badge: "Security" },
                    { title: "Chuyên viên tư vấn giải pháp", meta: "Tư vấn kiến trúc chuyển đổi số doanh nghiệp", badge: "Consulting" },
                    { title: "Chuyên viên tích hợp", meta: "Tích hợp API ERP, SSO và đối tác thanh toán", badge: "Integration" },
                    { title: "Chuyên viên hỗ trợ phát triển", meta: "DevOps & Hỗ trợ môi trường Staging/Prod", badge: "Support" }
                    ]
                },
                "PB-KD": {
                    code: "PB-KD",
                    name: "Phòng Kinh doanh",
                    status: "Đang hoạt động",
                    est: "15/01/2021",
                    staff: 45,
                    logo: "KD",
                    logoBg: "bg-secondary-fixed text-secondary",
                    leader: "Trần Tuấn Anh",
                    desc: "Đẩy mạnh phát triển thị trường giải pháp phần mềm, quản lý quan hệ khách hàng doanh nghiệp B2B, phát triển dự án và xúc tiến hợp đồng kinh tế.",
                    positions: [
                    { title: "Phó, giám đốc phòng", meta: "Điều hành chiến lược kinh doanh doanh nghiệp", badge: "Level 4-5" },
                    { title: "Chuyên viên kinh doanh (Sales B2B)", meta: "Phát triển thị trường & Chăm sóc khách hàng", badge: "Sales" },
                    { title: "Chuyên viên hỗ trợ dự án", meta: "Điều phối hồ sơ thầu & Nghiệm thu hợp đồng", badge: "Project" }
                    ]
                },
                "PB-TH": {
                    code: "PB-TH",
                    name: "Phòng Tổng hợp",
                    status: "Đang hoạt động",
                    est: "15/01/2021",
                    staff: 38,
                    logo: "TH",
                    logoBg: "bg-primary-fixed text-primary",
                    leader: "Lê Hoàng Mai",
                    desc: "Chịu trách nhiệm quản trị vận hành nhân sự (HR), quản trị tài chính kế toán, hành chính văn phòng và đội ngũ vận chuyển hậu cần doanh nghiệp.",
                    positions: [
                    { title: "Phó, giám đốc phòng", meta: "Điều hành khối hành chính - tài chính - HR", badge: "Level 4-5" },
                    { title: "Nhân viên tổng hợp (HR)", meta: "Tuyển dụng, đào tạo, C&B và chấm công", badge: "HR & Ops" },
                    { title: "Nhân viên kế toán", meta: "Kế toán tổng hợp, tiền lương & hóa đơn thuế", badge: "Finance" },
                    { title: "Nhân viên Lái xe", meta: "Đội xe công vụ & Hậu cần di chuyển", badge: "Logistics" }
                    ]
                }
                };

                function showToast(msg) {
                const toast = document.getElementById('toastMessage');
                const text = document.getElementById('toastText');
                if (!toast || !text) return;
                text.innerText = msg;
                toast.classList.remove('translate-y-24', 'opacity-0', 'pointer-events-none');
                toast.classList.add('translate-y-0', 'opacity-100');
                setTimeout(() => {
                    toast.classList.remove('translate-y-0', 'opacity-100');
                    toast.classList.add('translate-y-24', 'opacity-0', 'pointer-events-none');
                }, 3000);
                }

                function switchDepartmentView(deptCode) {
                const data = deptDatabase[deptCode];
                if (!data) return;

                document.getElementById('breadcrumbDeptName').innerText = `Chi tiết ${data.name} (${data.code})`;
                document.getElementById('deptHeroTitle').innerText = data.name;
                document.getElementById('deptHeroCode').innerText = `MÃ: ${data.code}`;
                document.getElementById('deptHeroDesc').innerText = data.desc;
                document.getElementById('deptHeroCount').innerText = data.staff;
                document.getElementById('deptHeroEst').innerText = `Thành lập: ${data.est}`;
                document.getElementById('deptLogoBadge').innerText = data.logo;
                document.getElementById('detailDeptCode').innerText = data.code;
                document.getElementById('positionsDeptLabel').innerText = data.name;
                document.getElementById('leaderName').innerText = data.leader;

                // Render positions list
                const container = document.getElementById('positionListContainer');
                container.innerHTML = data.positions.map(p => `
                    <div class="p-space-md rounded-xl bg-surface-container-low flex items-center justify-between ${p.highlight ? 'border-l-4 border-primary' : ''}">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-10 h-10 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary font-bold shadow-xs">
                        <span class="material-symbols-outlined text-[20px]">${p.highlight ? 'code' : 'work'}</span>
                        </div>
                        <div class="flex flex-col">
                        <span class="font-body-md-bold text-body-md-bold text-on-surface">${p.title}</span>
                        <span class="font-body-sm text-body-sm ${p.highlight ? 'text-primary font-medium' : 'text-outline'}">${p.meta}</span>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-bold">${p.badge}</span>
                    </div>
                `).join('');

                showToast(`Đã chuyển thông tin sang ${data.name}`);
                }

                function historyBack() {
                showToast('Đang điều hướng quay lại NS-021: Danh sách phòng ban...');
                }

                function goToStaffList() {
                const sel = document.getElementById('switchDeptSelect');
                const val = sel ? sel.value : 'PB-GP1';
                showToast(`Đang chuyển hướng xem Danh sách nhân viên thuộc ${val} (NS-023)...`);
                }
            </script>
    </div>



@endsection


