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
                        <!-- ACCORDION 01: Thông tin cá nhân và gia đình (EXPANDED BY DEFAULT) -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <!-- Accordion Header Button -->
                            <button aria-expanded="true"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        01
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Thông tin cá nhân và gia đình
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-primary bg-blue-50 rounded-full border border-blue-100">6
                                                trường</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Ngày sinh, giới
                                            tính, dân tộc, tôn giáo, tình trạng hôn nhân, người phụ thuộc...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200 rotate-180">expand_more</span>
                                </div>
                            </button>
                            <!-- Accordion Body (Open) -->
                            <div
                                class="accordion-content border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Họ và tên khai
                                            sinh</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Nguyễn Thị
                                            Mai</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Ngày sinh</span>
                                        <span
                                            class="text-title-sm font-title-sm text-on-surface mt-1 block">15/03/1999</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Giới tính</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Nữ</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Dân tộc / Quốc
                                            tịch</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Kinh /
                                            Việt Nam</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Tình trạng hôn
                                            nhân</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Độc
                                            thân</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Số người phụ thuộc
                                            (giảm trừ)</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">0
                                            người</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Tôn giáo</span>
                                        <span
                                            class="text-title-sm font-title-sm text-on-surface mt-1 block">Không</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Nhóm máu / Tình
                                            trạng sức khỏe</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">O+ (Loại 1
                                            - Tốt)</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 02: Địa chỉ và liên hệ -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        02
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Địa chỉ và liên hệ
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">5
                                                trường</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Hộ khẩu thường trú,
                                            nơi ở hiện nay, liên hệ khẩn cấp, người liên hệ khi cần...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Hộ khẩu thường
                                            trú</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Số 88 Phố
                                            Huế, Phường Hàng Bài, Quận Hoàn Kiếm, TP. Hà Nội</span>
                                    </div>
                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Nơi ở hiện nay
                                            (Tạm trú)</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Căn hộ
                                            12B04, Tòa Park 2, Times City, 458 Minh Khai, Hà Nội</span>
                                    </div>
                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Người liên hệ khẩn
                                            cấp</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Nguyễn Văn
                                            Bình (Bố đẻ) - 0912 345 678</span>
                                    </div>
                                    <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Email cá
                                            nhân</span>
                                        <span
                                            class="text-title-sm font-title-sm text-on-surface mt-1 block">mai.nguyen1503@gmail.com</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 03: Giấy tờ tùy thân -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        03
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Giấy tờ tùy thân
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">5
                                                trường</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">CCCD/Hộ chiếu, ngày
                                            cấp, nơi cấp, ngày hết hạn, mã định danh cá nhân...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Loại giấy
                                            tờ</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Căn cước
                                            công dân gắn chip</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Số định danh /
                                            CCCD</span>
                                        <span
                                            class="text-title-sm font-title-sm text-primary font-bold mt-1 block">001199012345</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Ngày cấp</span>
                                        <span
                                            class="text-title-sm font-title-sm text-on-surface mt-1 block">12/04/2021</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Nơi cấp</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Cục Cảnh
                                            sát QLHC về TTXH</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Số hộ chiếu
                                            (Passport)</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">P01984218
                                            (Còn hạn đến 2032)</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Mã số thuế cá
                                            nhân</span>
                                        <span
                                            class="text-title-sm font-title-sm text-on-surface mt-1 block">8549102847</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 04: Quá trình làm việc -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        04
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Quá trình làm việc
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Lịch
                                                sử điều chuyển</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Ngày vào làm, ngày
                                            chính thức, thăng chức, luân chuyển công tác, lịch sử chức vụ...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <!-- Timeline component -->
                                <div
                                    class="relative pl-6 space-y-5 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-outline-variant/40">
                                    <div class="relative">
                                        <span
                                            class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-primary ring-4 ring-blue-100"></span>
                                        <span class="text-label-sm font-label-sm text-primary font-bold">01/01/2023 -
                                            Nay</span>
                                        <h5 class="text-title-sm font-title-sm text-on-surface">Thăng chức: Trưởng
                                            phòng Quản lý Kinh doanh Bán lẻ</h5>
                                        <p class="text-body-sm font-body-sm text-outline mt-0.5">Quyết định bổ nhiệm số
                                            142/QĐ-VIB-TGĐ ký ngày 28/12/2022.</p>
                                    </div>
                                    <div class="relative">
                                        <span
                                            class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-outline-variant ring-4 ring-surface"></span>
                                        <span class="text-label-sm font-label-sm text-outline font-medium">01/08/2021 -
                                            31/12/2022</span>
                                        <h5 class="text-title-sm font-title-sm text-on-surface">Chuyên viên Cao cấp
                                            Phát triển Khách hàng Doanh nghiệp</h5>
                                        <p class="text-body-sm font-body-sm text-outline mt-0.5">Hoàn thành vượt 140%
                                            KPI doanh số năm 2021 và 2022.</p>
                                    </div>
                                    <div class="relative">
                                        <span
                                            class="absolute -left-[27px] top-1.5 w-3 h-3 rounded-full bg-outline-variant ring-4 ring-surface"></span>
                                        <span class="text-label-sm font-label-sm text-outline font-medium">01/06/2020 -
                                            31/07/2021</span>
                                        <h5 class="text-title-sm font-title-sm text-on-surface">Chuyên viên Quan hệ
                                            Khách hàng (Chính thức)</h5>
                                        <p class="text-body-sm font-body-sm text-outline mt-0.5">Ký hợp đồng lao động
                                            xác định thời hạn 1 năm sau thời gian thử việc xuất sắc.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 05: Trình độ học vấn & Kỹ năng -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        05
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Trình độ học vấn &amp; Kỹ năng
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">4
                                                văn bằng</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Trình độ văn hóa,
                                            bằng cấp, chuyên ngành, chứng chỉ nghề nghiệp ngân hàng, ngoại ngữ...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Trình độ cao
                                            nhất</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Thạc sĩ
                                            Tài chính - Ngân hàng</span>
                                        <p class="text-label-sm text-outline mt-1">Đại học Kinh tế Quốc dân (Hạng Giỏi)
                                        </p>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Ngoại ngữ</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">IELTS 7.5
                                            Academic</span>
                                        <p class="text-label-sm text-outline mt-1">Cấp bởi British Council (2022)</p>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Chứng chỉ nghiệp
                                            vụ</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">CFA Level
                                            1 &amp; Chứng chỉ VIB Credit</span>
                                        <p class="text-label-sm text-outline mt-1">Chứng chỉ thẩm định tín dụng nâng
                                            cao</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 06: Thông tin hợp đồng và thử việc -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        06
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Thông tin hợp đồng và thử việc
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-emerald-700 bg-emerald-50 rounded-full border border-emerald-200">Không
                                                thời hạn</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Chuyển sang chức
                                            năng Quản lý hợp đồng lao động, loại HĐ, thời hạn HĐ, mức lương thỏa
                                            thuận...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Số hợp đồng hiện
                                            hành</span>
                                        <span
                                            class="text-title-sm font-title-sm text-primary font-bold mt-1 block">HDLD-2023-VIB/0921</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Loại hợp
                                            đồng</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Không xác
                                            định thời hạn</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Ngày ký kết</span>
                                        <span
                                            class="text-title-sm font-title-sm text-on-surface mt-1 block">01/06/2023</span>
                                    </div>
                                    <div
                                        class="p-3 bg-surface rounded-lg border border-outline-variant/30 flex items-center justify-between">
                                        <div>
                                            <span class="text-label-sm font-label-sm text-outline block">Hồ sơ đính
                                                kèm</span>
                                            <span
                                                class="text-title-sm font-title-sm text-primary underline cursor-pointer mt-1 block">Xem
                                                file scan HĐ (.PDF)</span>
                                        </div>
                                        <span
                                            class="material-symbols-outlined text-outline text-[20px]">picture_as_pdf</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 07: Thông tin liên hệ và ngân hàng -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        07
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Thông tin liên hệ và ngân hàng
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Tài
                                                khoản thụ hưởng</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Số điện thoại, email
                                            nội bộ/cá nhân, tài khoản ngân hàng thụ hưởng VIB, chi nhánh mở...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Số tài khoản thanh
                                            toán lương</span>
                                        <span
                                            class="text-title-sm font-title-sm text-primary font-bold mt-1 block">002704068888888</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Ngân hàng thụ
                                            hưởng</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Ngân hàng
                                            Quốc Tế VIB</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Chi nhánh / Phòng
                                            giao dịch</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">VIB Chi
                                            nhánh Hoàn Kiếm, HN</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- ACCORDION 08: Bảo hiểm và thông tin khác -->
                        <div
                            class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false"
                                class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer"
                                type="button">
                                <div class="flex items-center gap-3.5">
                                    <span
                                        class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">
                                        08
                                    </span>
                                    <div>
                                        <h4
                                            class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Bảo hiểm và thông tin khác
                                            <span
                                                class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">BHXH,
                                                BHTN, BHYT</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">BHXH, BHTN, BHYT, mã
                                            số thuế cá nhân, hồ sơ sức khỏe, ghi chú quản lý...</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span
                                        class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                                </div>
                            </button>
                            <div
                                class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Mã số Bảo hiểm xã
                                            hội (BHXH)</span>
                                        <span
                                            class="text-title-sm font-title-sm text-primary font-bold mt-1 block">0120938472</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">BHYT - Bệnh viện
                                            đăng ký KCB</span>
                                        <span class="text-title-sm font-title-sm text-on-surface mt-1 block">Bệnh viện
                                            Hữu nghị Việt Tiệp / BV Bạch Mai</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm font-label-sm text-outline block">Gói Bảo hiểm sức
                                            khỏe VIB Care</span>
                                        <span
                                            class="text-title-sm font-title-sm text-emerald-700 font-semibold mt-1 block">Hạng
                                            Kim Cương (Bảo Việt)</span>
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


