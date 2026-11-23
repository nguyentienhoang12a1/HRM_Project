@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')

    <div class="max-w-[1440px] mx-auto p-space-lg">
        

        <div class="flex flex-col w-full gap-space-lg">
                <!-- TOP ACTION BAR: BACK BUTTON & PRIMARY ACTIONS -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <!-- Back button & Page headline -->
                    <div class="flex items-center gap-3">
                        <a class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-lowest border border-outline-variant/50 rounded-lg text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low transition-colors shadow-xs"
                            href="#">
                            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                            <span>Danh sách nhân viên</span>
                        </a>
                        <div class="h-7 w-px bg-outline-variant/40 mx-1"></div>
                        <div>
                            <h1 class="text-headline-md font-headline-md text-on-surface tracking-tight">Hồ sơ chi tiết
                                nhân viên</h1>
                            <p class="text-body-sm font-body-sm text-outline">Mã số định danh toàn hệ thống: <span
                                    class="font-title-sm text-primary">NV001</span></p>
                        </div>
                    </div>
                    <!-- Action buttons row -->
                    <div class="flex items-center gap-2.5">
                        <button
                            class="inline-flex items-center gap-2 px-3.5 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low transition-colors shadow-xs cursor-pointer">
                            <span class="material-symbols-outlined text-[18px] text-outline">print</span>
                            <span>In hồ sơ / PDF</span>
                        </button>
                        <button
                            class="inline-flex items-center gap-2 px-3.5 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low transition-colors shadow-xs cursor-pointer">
                            <span class="material-symbols-outlined text-[18px] text-outline">sync</span>
                            <span>Cập nhật hồ sơ</span>
                        </button>
                        <button
                            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-container text-white rounded-lg text-title-sm font-title-sm hover:bg-primary transition-all shadow-sm cursor-pointer active:scale-95">
                            <span class="material-symbols-outlined text-[18px]">edit_square</span>
                            <span>Chỉnh sửa thông tin</span>
                        </button>
                    </div>
                </div>
                <!-- SECTION 1: HEADER CARD - EMPLOYEE IDENTITY & QUICK METRICS -->
                <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-6 shadow-xs">
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <!-- Identity block: Avatar + Essential bio -->
                        <div class="flex items-start sm:items-center gap-5">
                            <div class="relative shrink-0">
                                <img alt="Ảnh chân dung Nguyễn Thị Mai"
                                    class="w-24 h-24 rounded-xl object-cover ring-2 ring-primary/10 shadow-sm"
                                    data-alt="Professional corporate portrait of a confident young Vietnamese female executive with gentle smile, wearing high quality tailored corporate navy suit, brightly lit contemporary banking headquarters office background, high-definition sharp detail"
                                    src="https://lh3.googleusercontent.com/aida-public/AB6AXuAcGCXUB6Fgi7ltO0WN1tm9kRSlJo7PF-qdovrWovyAhX7slTCe2u4Wqb5gQAZrcAcc-wf9PdnLNpzL81e_2OrL7BEwFCVRa4ZgKHQVl7hrJbOlt0WLuuXqdLd9DJG7oQ1ApPxXrWByPyDcjVYh0SgLzJToOlPF7rIBBbXlqjuZumyE_24wFlXkUfpoR5T83gOpCTI5rZGuCXvPrRqD7uZ0kewQpVyO2tQMyX71L21t" />
                                <span
                                    class="absolute bottom-1 right-1 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full"
                                    title="Đang trực tuyến"></span>
                            </div>
                            <div class="space-y-2">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <h2 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">Nguyễn
                                        Thị Mai</h2>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                    <span
                                        class="px-2 py-0.5 rounded-md text-label-sm font-label-sm bg-surface-container-high text-primary font-semibold">
                                        Mã: NV001
                                    </span>
                                </div>
                                <!-- Roles and Division -->
                                <div
                                    class="flex flex-wrap items-center gap-2 text-body-sm font-body-sm text-on-surface">
                                    <span class="inline-flex items-center gap-1.5 font-semibold text-primary">
                                        <span class="material-symbols-outlined text-[16px]">work</span>
                                        Trưởng phòng
                                    </span>
                                    <span class="text-outline-variant">|</span>
                                    <span class="text-outline font-medium">Quản lý kinh doanh cấp cao</span>
                                    <span class="text-outline-variant">|</span>
                                    <span class="inline-flex items-center gap-1 text-on-surface-variant font-medium">
                                        <span
                                            class="material-symbols-outlined text-[16px] text-outline">apartment</span>
                                        Khối Kinh doanh - Bán lẻ
                                    </span>
                                </div>
                                <!-- Contact Pills -->
                                <div class="flex flex-wrap items-center gap-3 pt-1 text-body-sm font-body-sm">
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface text-on-surface border border-outline-variant/40">
                                        <span class="material-symbols-outlined text-[16px] text-primary">call</span>
                                        0987 123 456
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface text-on-surface border border-outline-variant/40">
                                        <span class="material-symbols-outlined text-[16px] text-primary">mail</span>
                                        mai.nt@vib.com.vn
                                    </span>
                                    <span
                                        class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface text-outline border border-outline-variant/40">
                                        <span class="material-symbols-outlined text-[16px]">cake</span>
                                        15/03/1999 (26 tuổi)
                                    </span>
                                </div>
                            </div>
                        </div>
                        <!-- Quick Metrics Stat Wells (Right side) -->
                        <div
                            class="flex items-center gap-3 self-stretch lg:self-auto border-t lg:border-t-0 lg:border-l border-outline-variant/30 pt-4 lg:pt-0 lg:pl-6">
                            <!-- Metric 1: Tenure -->
                            <div
                                class="flex-1 lg:w-48 p-3.5 rounded-xl bg-surface border border-outline-variant/30 flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-blue-100/70 text-primary flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[22px]">workspace_premium</span>
                                </div>
                                <div>
                                    <p class="text-label-sm font-label-sm text-outline">Thâm niên công tác</p>
                                    <p class="text-title-md font-title-md text-on-surface font-bold leading-tight">5
                                        năm 3 tháng</p>
                                    <span
                                        class="inline-block mt-1 text-[11px] font-semibold text-emerald-700 bg-emerald-100/60 px-1.5 py-0.5 rounded">Cống
                                        hiến xuất sắc</span>
                                </div>
                            </div>
                            <!-- Metric 2: Start Date -->
                            <div
                                class="flex-1 lg:w-48 p-3.5 rounded-xl bg-surface border border-outline-variant/30 flex items-start gap-3">
                                <div
                                    class="w-10 h-10 rounded-lg bg-indigo-100/70 text-indigo-700 flex items-center justify-center shrink-0">
                                    <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                                </div>
                                <div>
                                    <p class="text-label-sm font-label-sm text-outline">Ngày vào làm</p>
                                    <p class="text-title-md font-title-md text-on-surface font-bold leading-tight">
                                        01/06/2020</p>
                                    <p class="text-label-sm font-label-sm text-outline mt-1">Hợp đồng chính thức</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <!-- SECTION 2: EXPANDABLE INFORMATION GROUPS (Collapsible Accordion matching the second blueprint) -->
                <section class="space-y-4">
                    <!-- Section Header with Expand / Collapse Controls -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-1">
                        <div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[20px]">account_tree</span>
                                <h3 class="text-headline-sm font-headline-sm text-on-surface">Các nhóm thông tin chi
                                    tiết</h3>
                                <span
                                    class="px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-blue-50 text-primary font-bold border border-blue-200">
                                    8 nhóm dữ liệu chuẩn
                                </span>
                            </div>
                            <p class="text-body-sm font-body-sm text-outline mt-0.5">Dữ liệu đồng bộ theo hệ thống Quản
                                lý Nhân sự VIB / LiHKh Core HRM</p>
                        </div>
                        <div class="flex items-center gap-2 text-body-sm font-body-sm">
                            <button
                                class="text-primary hover:underline font-semibold flex items-center gap-1 cursor-pointer"
                                id="btn-expand-all">
                                <span class="material-symbols-outlined text-[16px]">unfold_more</span>
                                Mở rộng tất cả
                            </button>
                            <span class="text-outline-variant">|</span>
                            <button
                                class="text-outline hover:text-on-surface hover:underline font-medium flex items-center gap-1 cursor-pointer"
                                id="btn-collapse-all">
                                <span class="material-symbols-outlined text-[16px]">unfold_less</span>
                                Thu gọn tất cả
                            </button>
                        </div>
                    </div>
                    <!-- ACCORDION CONTAINER -->
                    
                    <div class="space-y-3" id="accordion-container">

                        <!-- 01: CÁ NHÂN VÀ GIA ĐÌNH -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="true"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">01</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Cá nhân và gia đình
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-primary bg-blue-50 rounded-full border border-blue-100">Nhóm chi tiết có thể mở</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Tình trạng hôn nhân, dân tộc, chính sách, quân đội, thương binh, gia đình liệt sĩ, thành phần gia đình và thành phần bản thân...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200 rotate-180">expand_more</span>
                            </button>

                            <div class="accordion-content border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Họ và tên khai sinh</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Nguyễn Thị Mai</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Ngày sinh</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">15/03/1999</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Giới tính</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Nữ</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Tình trạng hôn nhân</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Độc thân</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Dân tộc</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Kinh</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Chính sách</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Không thuộc diện chính sách</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Tình trạng quân đội</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Chưa tham gia</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Thương binh</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Không</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Gia đình liệt sĩ</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Không</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Thành phần gia đình</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Công chức, viên chức</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Thành phần bản thân</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Lao động trí thức</span>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 02: ĐỊA CHỈ VÀ LIÊN HỆ -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">02</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Địa chỉ và liên hệ
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Hộ khẩu thường trú, nơi ở hiện nay, thông tin liên hệ khẩn cấp...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Hộ khẩu thường trú</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Số 88 Phố Huế, Phường Hàng Bài, Quận Hoàn Kiếm, Hà Nội</span>
                                    </div>

                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Nơi ở hiện nay</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Căn hộ 12B04, Tòa Park 2, Times City, Hà Nội</span>
                                    </div>

                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Người liên hệ khẩn cấp</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Nguyễn Văn Bình (Bố đẻ)</span>
                                    </div>

                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Số điện thoại liên hệ khẩn cấp</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">0912 345 678</span>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 03: GIẤY TỜ TÙY THÂN -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">03</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Giấy tờ tùy thân
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Số CCCD, ngày cấp, nơi cấp...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Số CCCD</span>
                                        <span class="text-title-sm text-primary font-bold mt-1 block">001199012345</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Ngày cấp</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">12/04/2021</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Nơi cấp</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Cục Cảnh sát QLHC về TTXH</span>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 04: QUÁ TRÌNH LÀM VIỆC -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">04</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Quá trình làm việc
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Ngày vào công ty, ngày chính thức, ngày thôi việc, thâm niên...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Ngày vào công ty</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">01/06/2020</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Ngày chính thức</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">01/08/2020</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Ngày thôi việc</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Chưa thôi việc</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Thâm niên</span>
                                        <span class="text-title-sm text-primary font-bold mt-1 block">6 năm 5 tháng</span>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 05: TRÌNH ĐỘ HỌC VẤN -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">05</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Trình độ học vấn
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Trình độ văn hóa, bằng cấp, chuyên ngành...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Trình độ văn hóa</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">12/12</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Bằng cấp cao nhất</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Thạc sĩ</span>
                                    </div>

                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Chuyên ngành</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">Tài chính - Ngân hàng</span>
                                    </div>

                                </div>
                            </div>
                        </div>


                        <!-- 06: HỢP ĐỒNG VÀ THỬ VIỆC -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">06</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Hợp đồng và thử việc
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-primary bg-blue-50 rounded-full border border-blue-100">Liên kết chức năng</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Truy cập chức năng Quản lý hợp đồng để xem và quản lý thông tin hợp đồng, thử việc...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="p-5 bg-surface rounded-xl border border-outline-variant/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary text-2xl">description</span>
                                        </div>
                                        <div>
                                            <h5 class="text-title-sm font-semibold text-on-surface">Quản lý hợp đồng lao động</h5>
                                            <p class="text-body-sm text-outline mt-1">Quản lý hợp đồng, phụ lục hợp đồng, thời gian thử việc và lịch sử ký kết.</p>
                                        </div>
                                    </div>

                                    <a href="/contracts"
                                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg bg-primary text-white text-sm font-semibold hover:opacity-90 transition-opacity shrink-0">
                                        Quản lý hợp đồng
                                        <span class="material-symbols-outlined text-lg">arrow_forward</span>
                                    </a>
                                </div>
                            </div>
                        </div>


                        <!-- 07: LIÊN HỆ VÀ NGÂN HÀNG -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">07</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Liên hệ và ngân hàng
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Phân quyền truy cập</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            Số điện thoại, email, tài khoản ngân hàng...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest space-y-5">

                                <!-- Nhóm thông tin liên hệ -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">contact_phone</span>
                                            Thông tin liên hệ
                                        </h5>
                                        <span class="text-xs text-outline">Quyền: Nhân sự được phép xem</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Số điện thoại</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">0987 654 321</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Email</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">mai.nguyen1503@gmail.com</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-outline-variant/30"></div>

                                <!-- Nhóm thông tin ngân hàng -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">account_balance</span>
                                            Thông tin ngân hàng
                                        </h5>
                                        <span class="text-xs text-outline">Quyền: Nhân sự / Kế toán tiền lương</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Số tài khoản</span>
                                            <span class="text-title-sm text-primary font-bold mt-1 block">002704068888888</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Ngân hàng</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Ngân hàng Quốc Tế VIB</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Chi nhánh</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">VIB Chi nhánh Hoàn Kiếm</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>


                        <!-- 08: BẢO HIỂM VÀ THUẾ -->
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">08</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Bảo hiểm và thuế
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Phân quyền truy cập</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                            BHXH, BHTN, BHYT, mã số thuế cá nhân...
                                        </p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest space-y-5">

                                <!-- Nhóm BHXH -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">verified_user</span>
                                            Bảo hiểm xã hội (BHXH)
                                        </h5>
                                        <span class="text-xs text-outline">Quyền: Nhân sự / Bảo hiểm</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Mã số BHXH</span>
                                            <span class="text-title-sm text-primary font-bold mt-1 block">0120938472</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Trạng thái BHXH</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Đang tham gia</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-outline-variant/30"></div>

                                <!-- Nhóm BHTN -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">work_history</span>
                                            Bảo hiểm thất nghiệp (BHTN)
                                        </h5>
                                        <span class="text-xs text-outline">Quyền: Nhân sự / Bảo hiểm</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Trạng thái BHTN</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Đang tham gia</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Thời gian tham gia</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Từ 01/08/2020</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-outline-variant/30"></div>

                                <!-- Nhóm BHYT -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">local_hospital</span>
                                            Bảo hiểm y tế (BHYT)
                                        </h5>
                                        <span class="text-xs text-outline">Quyền: Nhân sự / Bảo hiểm</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Nơi đăng ký khám chữa bệnh</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Bệnh viện Bạch Mai</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Trạng thái BHYT</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Đang sử dụng</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="border-t border-outline-variant/30"></div>

                                <!-- Nhóm thuế -->
                                <div>
                                    <div class="flex items-center justify-between mb-3">
                                        <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2">
                                            <span class="material-symbols-outlined text-primary">receipt_long</span>
                                            Thông tin thuế
                                        </h5>
                                        <span class="text-xs text-outline">Quyền: Nhân sự / Kế toán</span>
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Mã số thuế cá nhân</span>
                                            <span class="text-title-sm text-primary font-bold mt-1 block">8549102847</span>
                                        </div>

                                        <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                            <span class="text-label-sm text-outline block">Tình trạng mã số thuế</span>
                                            <span class="text-title-sm text-on-surface mt-1 block">Đã đăng ký</span>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>

                    </div>

                </section>
                <!-- SYSTEM LOG & METADATA FOOTNOTE WELL -->
                <div
                    class="p-4 rounded-xl bg-surface-container-low/60 border border-outline-variant/30 flex flex-wrap items-center justify-between gap-4 text-label-sm font-label-sm text-outline">
                    <div class="flex items-center gap-4">
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">history</span>
                            Ngày tạo: <strong>01/07/2020 08:30:00</strong>
                        </span>
                        <span class="text-outline-variant">|</span>
                        <span class="flex items-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">update</span>
                            Lần cập nhật cuối: <strong>14/11/2024 16:45:00</strong> (bởi Nguyễn Thị Linh)
                        </span>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px] text-emerald-600">verified_user</span>
                        <span>Phân quyền xem: Trưởng bộ phận, Quản trị HR cấp cao</span>
                    </div>
                </div>
            

        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const items = document.querySelectorAll('.accordion-item');
                const expandAllBtn = document.getElementById('btn-expand-all');
                const collapseAllBtn = document.getElementById('btn-collapse-all');

                items.forEach(item => {
                    const toggle = item.querySelector('.accordion-toggle');
                    const content = item.querySelector('.accordion-content');
                    const chevron = item.querySelector('.chevron-icon');

                    toggle.addEventListener('click', () => {
                        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';

                        if (isExpanded) {
                            content.classList.add('hidden');
                            toggle.setAttribute('aria-expanded', 'false');
                            chevron.classList.remove('rotate-180');
                        } else {
                            content.classList.remove('hidden');
                            toggle.setAttribute('aria-expanded', 'true');
                            chevron.classList.add('rotate-180');
                        }
                    });
                });

                expandAllBtn?.addEventListener('click', () => {
                    items.forEach(item => {
                        const toggle = item.querySelector('.accordion-toggle');
                        const content = item.querySelector('.accordion-content');
                        const chevron = item.querySelector('.chevron-icon');
                        content.classList.remove('hidden');
                        toggle.setAttribute('aria-expanded', 'true');
                        chevron.classList.add('rotate-180');
                    });
                });

                collapseAllBtn?.addEventListener('click', () => {
                    items.forEach(item => {
                        const toggle = item.querySelector('.accordion-toggle');
                        const content = item.querySelector('.accordion-content');
                        const chevron = item.querySelector('.chevron-icon');
                        content.classList.add('hidden');
                        toggle.setAttribute('aria-expanded', 'false');
                        chevron.classList.remove('rotate-180');
                    });
                });
            });
        </script>
    </div>



@endsection


