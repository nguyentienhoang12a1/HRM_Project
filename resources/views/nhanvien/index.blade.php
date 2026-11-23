@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index.css')
@endpush

@section('content')

    <div class="max-w-[1440px] mx-auto p-space-lg">
        

        <div class="flex flex-col w-full gap-space-lg">
            <!-- Top Action & Title Banner -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-3">
                        <h1 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">QUẢN LÝ NHÂN VIÊN
                        </h1>
                        <span
                            class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Đang hoạt động
                        </span>
                    </div>
                    <p class="text-body-md text-outline mt-1">Cơ sở dữ liệu nhân sự chính thống tích hợp cổng ngân hàng
                        VIB / LiHKh Core HRM</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-surface-container-lowest border border-outline-variant text-on-surface hover:bg-surface-container-high font-title-sm text-title-sm transition-all shadow-sm"
                        type="button">
                        <span class="material-symbols-outlined text-[19px] text-outline">download</span>
                        <span>Xuất Excel / Báo cáo</span>
                    </button>
                    <button
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-title-sm text-title-sm transition-all shadow-sm active:scale-95"
                        id="btn-open-add-modal" type="button">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        <span>+ Thêm nhân viên mới</span>
                    </button>
                </div>
            </div>
            <!-- KPI Summary Cards (As per Hình 3 & Hình 1 requirements) -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <!-- Card 1: Tổng nhân viên -->
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-outline font-medium">Tổng nhân viên</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-display font-display text-on-surface">128</span>
                            <span class="text-label-sm font-label-sm text-outline">nhân sự</span>
                        </div>
                    </div>
                    <div
                        class="w-12 h-12 rounded-xl bg-surface-container-high flex items-center justify-center text-primary">
                        <span class="material-symbols-outlined text-[28px]">groups</span>
                    </div>
                </div>
                <!-- Card 2: Đang làm việc -->
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-outline font-medium">Đang làm việc</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-display font-display text-emerald-600 font-bold">116</span>
                            <span
                                class="inline-flex items-center text-label-sm font-label-sm text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded font-semibold">+3
                                mới</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">how_to_reg</span>
                    </div>
                </div>
                <!-- Card 3: Đã nghỉ việc / Tạm nghỉ -->
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-outline font-medium">Đã nghỉ việc / Tạm nghỉ</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-display font-display text-outline font-bold">12</span>
                            <span class="text-label-sm font-label-sm text-outline">nhân sự</span>
                        </div>
                    </div>
                    <div
                        class="w-12 h-12 rounded-xl bg-surface-container flex items-center justify-center text-outline">
                        <span class="material-symbols-outlined text-[28px]">person_off</span>
                    </div>
                </div>
                <!-- Card 4: Cảnh báo sắp hết hạn (Hình 1 yêu cầu) -->
                <div
                    class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm flex items-center justify-between">
                    <div>
                        <p class="text-label-md font-label-md text-amber-700 font-medium">Sắp hết hạn HĐ / Nghỉ</p>
                        <div class="flex items-baseline gap-2 mt-1">
                            <span class="text-display font-display text-amber-600 font-bold">5</span>
                            <span
                                class="inline-flex items-center text-label-sm font-label-sm text-amber-800 bg-amber-50 px-1.5 py-0.5 rounded font-semibold">Cần
                                xử lý</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-[28px]">notification_important</span>
                    </div>
                </div>
            </div>
            <!-- Filter Panel (Bento Search & Criteria Toolbar) -->
            <div
                class="bg-surface-container-lowest p-4 rounded-xl border border-outline-variant/30 shadow-sm space-y-3">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-center">
                    <!-- Large Search input -->
                    <div class="lg:col-span-4 relative">
                        <span
                            class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-outline text-[19px]">search</span>
                        <input
                            class="w-full h-10 pl-9 pr-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none placeholder:text-outline"
                            placeholder="Tìm theo mã NV, họ tên, số điện thoại..." type="text" />
                    </div>
                    <!-- Select: Phòng ban -->
                    <div class="lg:col-span-2">
                        <select
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-on-surface">
                            <option value="">Phòng ban: Tất cả</option>
                            <option value="kinh-doanh">Khối Kinh doanh - Bán lẻ</option>
                            <option value="cntt">Ban Công nghệ thông tin</option>
                            <option value="nhan-su">Phòng Nhân sự &amp; Đào tạo</option>
                            <option value="tai-chinh">Khối Quản trị Tài chính</option>
                        </select>
                    </div>
                    <!-- Select: Chức vụ -->
                    <div class="lg:col-span-2">
                        <select
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-on-surface">
                            <option value="">Chức vụ: Tất cả</option>
                            <option value="truong-phong">Trưởng phòng</option>
                            <option value="pho-phong">Phó phòng</option>
                            <option value="chuyen-vien">Chuyên viên cao cấp</option>
                            <option value="nhan-vien">Nhân viên chính thức</option>
                        </select>
                    </div>
                    <!-- Select: Trạng thái -->
                    <div class="lg:col-span-2">
                        <select
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-on-surface">
                            <option value="">Trạng thái: Tất cả</option>
                            <option value="active">Đang làm việc</option>
                            <option value="leave">Tạm nghỉ</option>
                            <option value="resigned">Đã nghỉ việc</option>
                        </select>
                    </div>
                    <!-- Action buttons -->
                    <div class="lg:col-span-2 flex items-center gap-2">
                        <button
                            class="flex-1 h-10 inline-flex items-center justify-center gap-1.5 px-3 rounded-lg bg-secondary text-on-secondary font-title-sm text-title-sm hover:bg-primary transition-colors"
                            type="button">
                            <span class="material-symbols-outlined text-[18px]">filter_list</span>
                            <span>Lọc dữ liệu</span>
                        </button>
                        <button
                            class="h-10 px-3 inline-flex items-center justify-center text-outline hover:text-on-surface rounded-lg border border-outline-variant/50 hover:bg-surface-container-high transition-colors"
                            title="Đặt lại bộ lọc" type="button">
                            <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                        </button>
                    </div>
                </div>
                <!-- Filter Tags row -->
                <div
                    class="flex flex-wrap items-center gap-2 pt-2 border-t border-outline-variant/20 text-label-sm font-label-sm text-outline">
                    <span>Lọc nhanh:</span>
                    <button
                        class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-surface-variant text-primary font-medium border border-outline-variant/20 transition-colors"
                        type="button">Sắp hết hạn hợp đồng (3)</button>
                    <button
                        class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-surface-variant text-primary font-medium border border-outline-variant/20 transition-colors"
                        type="button">Sắp hết hạn nghỉ thai sản / phép (2)</button>
                    <button
                        class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-surface-variant text-primary font-medium border border-outline-variant/20 transition-colors"
                        type="button">Khối Kinh doanh (48)</button>
                    <button
                        class="px-2.5 py-1 rounded-full bg-surface-container-high hover:bg-surface-variant text-primary font-medium border border-outline-variant/20 transition-colors"
                        type="button">Thâm niên &gt; 5 năm</button>
                </div>
            </div>
            <!-- Main Data Table Container -->
            <div
                class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 shadow-sm overflow-visible flex flex-col">
                <!-- Table Title & Meta Status Header with Column Customization Popover Button -->
                <div
                    class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-outline-variant/20 bg-surface-container-lowest">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-secondary text-[22px]">format_list_bulleted</span>
                        <h2 class="text-headline-sm font-headline-sm text-on-surface">Danh sách nhân viên</h2>
                        <span
                            class="px-2 py-0.5 rounded-full text-label-sm font-label-sm font-bold bg-secondary-fixed text-primary">Hiển
                            thị 8/128 nhân sự</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="text-label-sm font-label-sm text-outline hidden md:flex items-center gap-2">
                            <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                            <span>Dữ liệu đồng bộ VIB/LiHKh</span>
                        </div>
                        <!-- ========================================== -->
                        <!-- Column Customization Dropdown Popover Anchor -->
                        <!-- ========================================== -->
                        <div class="relative">
                            <button
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-outline-variant/60 bg-surface text-on-surface hover:bg-surface-container text-body-md font-title-sm transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-primary/20"
                                id="btn-toggle-columns" type="button">
                                <span class="material-symbols-outlined text-[19px] text-secondary">view_column</span>
                                <span>Tùy chỉnh cột</span>
                                <span
                                    class="ml-1 px-1.5 py-0.2 rounded-full bg-surface-container-high text-label-sm font-semibold text-primary"
                                    id="col-count-badge">10/10</span>
                                <span class="material-symbols-outlined text-[16px] text-outline">expand_more</span>
                            </button>
                            <!-- Dropdown Menu / Popover Panel -->
                            <div class="hidden absolute right-0 mt-2 w-72 bg-surface-container-lowest rounded-xl border border-outline-variant/40 shadow-xl z-50 p-3 space-y-3"
                                id="col-custom-menu">
                                <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                                    <div class="flex items-center gap-1.5">
                                        <span class="material-symbols-outlined text-[18px] text-secondary">tune</span>
                                        <span class="font-title-sm text-title-sm text-on-surface font-semibold">Tùy
                                            biến cột hiển thị</span>
                                    </div>
                                    <span class="text-label-sm text-outline font-normal">Kéo/Chọn cột</span>
                                </div>
                                <!-- Checkbox list of customizable columns -->
                                <div class="space-y-1.5 max-h-64 overflow-y-auto pr-1">
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-stt" type="checkbox" />
                                            <span class="text-on-surface font-medium">STT (Số thứ tự)</span>
                                        </div>
                                        <span class="text-label-sm text-outline">#</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-code" type="checkbox" />
                                            <span class="text-on-surface font-medium">Mã nhân viên</span>
                                        </div>
                                        <span class="text-label-sm text-outline">NV***</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-name" type="checkbox" />
                                            <span class="text-on-surface font-medium">Họ và tên</span>
                                        </div>
                                        <span class="text-label-sm text-outline">Tên/Avatar</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-gender" type="checkbox" />
                                            <span class="text-on-surface font-medium">Giới tính</span>
                                        </div>
                                        <span class="text-label-sm text-outline">Nam/Nữ</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-dept" type="checkbox" />
                                            <span class="text-on-surface font-medium">Phòng ban</span>
                                        </div>
                                        <span class="text-label-sm text-outline">Khối/Ban</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-role" type="checkbox" />
                                            <span class="text-on-surface font-medium">Chức vụ</span>
                                        </div>
                                        <span class="text-label-sm text-outline">Level</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-job" type="checkbox" />
                                            <span class="text-on-surface font-medium">Vị trí công việc</span>
                                        </div>
                                        <span class="text-label-sm text-outline">Title</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-phone" type="checkbox" />
                                            <span class="text-on-surface font-medium">Số điện thoại</span>
                                        </div>
                                        <span class="text-label-sm text-outline">SĐT</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-tenure" type="checkbox" />
                                            <span class="text-on-surface font-medium">Ngày vào làm / Thâm niên</span>
                                        </div>
                                        <span class="text-label-sm text-outline">Ngày/Năm</span>
                                    </label>
                                    <label
                                        class="flex items-center justify-between p-1.5 rounded-md hover:bg-surface-container transition-colors cursor-pointer text-body-md">
                                        <div class="flex items-center gap-2">
                                            <input checked=""
                                                class="col-checkbox rounded border-outline-variant/60 text-secondary focus:ring-primary h-4 w-4"
                                                data-col="col-warning" type="checkbox" />
                                            <span class="text-on-surface font-medium">Ngày cảnh báo</span>
                                        </div>
                                        <span class="text-label-sm text-outline">HĐ/Nghỉ</span>
                                    </label>
                                </div>
                                <!-- Footer quick actions inside popover -->
                                <div
                                    class="pt-2 border-t border-outline-variant/20 flex items-center justify-between text-label-sm font-label-sm">
                                    <button class="text-primary hover:underline font-semibold" id="btn-col-select-all"
                                        type="button">Chọn tất cả</button>
                                    <button class="text-outline hover:text-on-surface transition-colors"
                                        id="btn-col-reset" type="button">Đặt lại mặc định</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Responsive Table Canvas (Full 12 columns strictly mapped to Hình 1 requirements) -->
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr
                                class="bg-surface border-b border-outline-variant/30 text-label-sm font-label-sm text-outline uppercase tracking-wider select-none">
                                <th class="col-stt py-3.5 px-3 text-center w-12 font-semibold" scope="col">STT</th>
                                <th class="col-code py-3.5 px-3 font-semibold" scope="col">Mã NV</th>
                                <th class="col-name py-3.5 px-4 font-semibold min-w-[200px]" scope="col">Họ và tên
                                </th>
                                <th class="col-gender py-3.5 px-2 text-center font-semibold" scope="col">Giới tính
                                </th>
                                <th class="col-dept py-3.5 px-3 font-semibold min-w-[170px]" scope="col">Phòng ban
                                </th>
                                <th class="col-role py-3.5 px-3 font-semibold" scope="col">Chức vụ</th>
                                <th class="col-job py-3.5 px-3 font-semibold min-w-[160px]" scope="col">Vị trí công
                                    việc</th>
                                <th class="col-phone py-3.5 px-3 font-semibold" scope="col">Số điện thoại</th>
                                <th class="col-tenure py-3.5 px-3 font-semibold min-w-[130px]" scope="col">Ngày vào
                                    làm / Thâm niên</th>
                                <th class="col-warning py-3.5 px-3 font-semibold min-w-[140px]" scope="col">Ngày
                                    cảnh báo</th>
                                <th class="col-status py-3.5 px-3 text-center font-semibold" scope="col">Trạng thái
                                </th>
                                <th class="col-action py-3.5 px-4 text-center font-semibold w-28" scope="col">
                                    Thao tác
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant/15 text-body-md text-on-surface">
                            <!-- ROW 1 (Exact match with Hình 2 data: Nguyễn Thị Mai - NV001) -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">1</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV001</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Corporate headshot of an energetic Vietnamese businesswoman wearing dark blue corporate blazer and silk white top in clean bank environment."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuAK9jVKD7etEUJ5GRwSB9VL6UeFQ7XRFTzEOOwiOhWB-nQEhx7nCbCHIYJgfv70LxkBs20EwNnQRll1TzxT0WssohEA1sCYi39mnVDhwDl15Q9_rcW2mxVCi0Xne_20BN61T6hqm8yYD0wvViAqUxAmgSc-_luhUwZxwPz1j5R71Syocck59DQJTsSq1aMocSM-n_awPfR0MX13hQJjY5VJmR1UMJklCNNTcwMjm4qx" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Nguyễn Thị Mai</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">mai.nt@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nữ</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Khối Kinh doanh - Bán lẻ
                                </td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Trưởng
                                        phòng</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Quản lý kinh doanh cấp cao</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0987 123 456
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">01/07/2020</div>
                                    <div class="text-label-sm text-emerald-700 font-medium">5 năm 3 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span class="text-outline text-label-sm">Bình thường</span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <a href="{{ route('nhan_su.index_show')}}"
                                        class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors inline-flex"
                                        title="Xem chi tiết">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </a>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 2: Trần Văn Hùng (Cảnh báo hết hạn hợp đồng) -->
                            <tr class="hover:bg-surface-container-low transition-colors group bg-amber-500/[0.02]">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">2</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV002</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Confident Asian male software architect in casual white shirt with glasses smiling in high-tech computer workstation office."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDAAEqzpSknRAaW_MTA6IcWbZQETv9KJRRbJzd4dkH3c76J4GS7vxyTzAsgl2oS-zExeO1sCVVCulerBPtl8l2a7vrOh_cy1UaMLgucSuWzqY8vRYEpXgqJ-aGbl6AkXlvWriPjacDqwWVKHhGvq4n5zYxVwmA_-Bszjj3-wJJxXYgHDiEe4yxLXxqyzCs6jvE9xYgIXqteR95AbFUdLJBcQ-Mi6Te0KhdOktiBIWPL" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Trần Văn Hùng</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">hung.tv@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nam</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Ban Công nghệ thông tin</td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Chuyên
                                        viên</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Kỹ sư hệ thống Core Banking</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0912 345 678
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">15/03/2022</div>
                                    <div class="text-label-sm text-outline font-medium">2 năm 9 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-amber-100 text-amber-800 border border-amber-300">
                                        <span class="material-symbols-outlined text-[13px]">warning</span>
                                        Hết hạn HĐ: 15/12/2024
                                    </span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 3: Lê Hoàng Nam (Phó phòng) -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">3</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV003</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Vietnamese male corporate executive in tailored charcoal gray suit with confident professional smile in corporate glass-walled boardroom."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuChIAe_VAewGnFl3nJQ8zfIzP4jskeSbENY4x0Ij7qndTBEigLXHmQzYWhfQ9TN-9swmGE2rQ0x45wTPTw3vyRevInEafS1s9h1JsTjd_TPlUTsZbd75f0YNrkxq0OVmOCNGjbh9g5wcfJAs6NBAd0vx1SX3UepGvdoCI6znLHg9kbEJIWHVrCfRmS6gSC3sS_sn4O-1bpE1vjX6lK94CtcnGmxMGy9AXTfv1raz_eX" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Lê Hoàng Nam</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">nam.lh@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nam</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Khối Quản trị Tài chính</td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Phó
                                        phòng</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Kiểm toán viên nội bộ cấp cao</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0903 889 900
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">10/01/2019</div>
                                    <div class="text-label-sm text-emerald-700 font-medium">5 năm 11 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span class="text-outline text-label-sm">Bình thường</span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 4: Phạm Thu Trang (Tạm nghỉ thai sản - Cảnh báo hết hạn nghỉ) -->
                            <tr class="hover:bg-surface-container-low transition-colors group bg-orange-500/[0.02]">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">4</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV004</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Portrait of young Vietnamese woman professional in light cream business attire against softly blurred administrative office interior."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6FOTxpK0flXhdPXCjGfPLgRLxguO1hIpnWXu89TqSsKotQZUgx5lneAURH34IiBO94F-wuNjFba6L46mmELVBsqCPsG7iE2pTFKIm77V6K-O6wn3m6XXd7zXf8otPWWvgSwErznu_wJ2IqECu3DOnPDktDtQvuwy0NnSvUisq_pZBLkqUizUd2Kchl2qB7QnaOD9hmMOAQKT3-aVdB9Uv-ETBozMDWOJ60AWajZvc" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Phạm Thu Trang</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">trang.pt@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nữ</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Phòng Nhân sự &amp; Đào tạo
                                </td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Chuyên
                                        viên</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Chuyên viên Tuyển dụng &amp; Đãi ngộ</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0934 567 890
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">20/05/2021</div>
                                    <div class="text-label-sm text-outline font-medium">3 năm 7 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span
                                        class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-orange-100 text-orange-800 border border-orange-300">
                                        <span class="material-symbols-outlined text-[13px]">alarm</span>
                                        Hết hạn nghỉ: 28/11/2024
                                    </span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-amber-50 text-amber-800 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Tạm nghỉ
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 5: Đỗ Minh Tuấn -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">5</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV005</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Portrait of experienced Vietnamese male business banker wearing dark navy suit with subtle striped tie and friendly professional demeanor."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuD6194xScaIqIyUlr4yXM6ImhMhLMPhbMkA0MQ_A1lp3QuapTBM4uqR6_HhVKBG8FiIhTsGnZo139upmw_PcLIhSQ3drhSeFDIJkxfkYr0nQAWzldc6tgMCrLYSUKallmFiUUPyXKbIriW3FSSZLsJr7tPuBgFWSfBlboAcTkPtHut9HKrbm5YKMWoveyJ1J-c-JHJI90BJeFeu1VByMFf5_SxvvSemQuyBAAxPhQiE" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Đỗ Minh Tuấn</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">tuan.dm@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nam</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Khối Kinh doanh - Bán lẻ
                                </td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Chuyên
                                        viên</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Chuyên viên Tín dụng cá nhân</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0978 221 334
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">02/03/2023</div>
                                    <div class="text-label-sm text-outline font-medium">1 năm 9 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span class="text-outline text-label-sm">Bình thường</span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 6: Vũ Thị Bích Liên (Trạng thái Nghỉ việc) -->
                            <tr class="hover:bg-surface-container-low transition-colors group opacity-85">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">6</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-outline">
                                    <span class="px-2 py-0.5 rounded bg-surface-container text-outline">NV006</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0 grayscale"
                                            data-alt="Professional Vietnamese female banking consultant in formal work attire with pleasant smile in modern corporate bank branch."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuDm9HtNH5gljG7aoX-5znKIUO1FPUp8NRI2N6KnkWLdXx6n-hvKyGiNC5BLlY6Afe9s94W80ZNwb-lqD1AXh-hKgT6N_cAR3thwkz9UrrjaSi4FpGKPgLXEOJeas5sGnFV8NkRNrdqArzW_20cUj0kPWXmrFRlLkuFFvPSJp99yoGJfJAy9TRYvAWfwJvldx6KHLWdvahKPa78vl9BrGS3GowDFmjRv4eZ2b-W09Bgy" />
                                        <div>
                                            <span
                                                class="font-title-sm text-title-sm text-outline line-through block">Vũ
                                                Thị Bích Liên</span>
                                            <span
                                                class="text-label-sm font-label-sm text-outline/70">lien.vtb@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nữ</td>
                                <td class="col-dept py-3 px-3 text-outline">Ban Công nghệ thông tin</td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm bg-surface-container text-outline">Nhân
                                        viên</span>
                                </td>
                                <td class="col-job py-3 px-3 text-outline">Tester kiểm thử ứng dụng</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0945 112 233
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm text-outline font-semibold">12/08/2021</div>
                                    <div class="text-label-sm text-outline">Nghỉ 10/2024</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span class="text-outline text-label-sm">-</span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-surface-container text-outline border border-outline-variant/30">
                                        <span class="w-1.5 h-1.5 rounded-full bg-outline"></span>
                                        Đã nghỉ việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-outline hover:bg-surface-container rounded-lg transition-colors"
                                            title="Lưu trữ hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">archive</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 7: Hoàng Quốc Bảo -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">7</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV007</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Confident young Vietnamese male technology developer with smart glasses wearing simple collar shirt in sleek tech office space."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuB4oCVrN9KfxXqhoKUqZQ5jKERTBcd9b24Yfpd_49q7GsJOSVPaek3X3EzOS-HZEix8hSvg3VCVVbBDScDlaaE9mem7fng60WJQfHzGWZ0USDSJVGbnXVmeLe3GkR1rsFdliGboJlUrVBNVvhWi6A-RQKymr0WqYLWVuREqoJFxHuDpI2Zikrces2DVgL31kmzoCvEhFiER_Cp7hhgpm9jX_4lTX4u3PaCY-Or3hIlz" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Hoàng Quốc Bảo</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">bao.hq@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nam</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Ban Công nghệ thông tin</td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Chuyên
                                        viên</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Lập trình viên Backend API</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0966 778 899
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">01/06/2022</div>
                                    <div class="text-label-sm text-outline font-medium">2 năm 6 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span class="text-outline text-label-sm">Bình thường</span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <!-- ROW 8: Chu Kim Oanh -->
                            <tr class="hover:bg-surface-container-low transition-colors group">
                                <td class="col-stt py-3 px-3 text-center text-outline text-label-md">8</td>
                                <td class="col-code py-3 px-3 font-data-mono text-data-mono font-bold text-secondary">
                                    <span
                                        class="px-2 py-0.5 rounded bg-surface-container-high text-primary">NV008</span>
                                </td>
                                <td class="col-name py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <img class="w-8 h-8 rounded-full object-cover border border-outline-variant/40 flex-shrink-0"
                                            data-alt="Smiling Vietnamese businesswoman with stylish glasses wearing corporate blue jacket and scarf standing in brightly lit modern banking lounge."
                                            src="https://lh3.googleusercontent.com/aida-public/AB6AXuCAgsI7B7h-RRtj30nO1dKa7nqRVOVNTcyFQ1HMpDINRt29prYe-jZt8ByAFzKbaJcmURAm-_ejd9iLZwcyhaRyPO0UfL--2Ko69rNIQrNU5_mZ1Qp_XteLvA5iA4_iPPV8l6IjWeYk20kI-KeEOv7n2qmnnkEff4Hf2xMq8fWxfaocePUnk-pfrZwYfiliAxiVghBFRi3FNRDv95OHKK_RIALSdc62ZD1UmL5rwg13" />
                                        <div>
                                            <a class="font-title-sm text-title-sm text-on-surface hover:text-primary transition-colors block"
                                                href="#">Chu Kim Oanh</a>
                                            <span
                                                class="text-label-sm font-label-sm text-outline">oanh.ck@vib.com.vn</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-gender py-3 px-2 text-center text-outline">Nữ</td>
                                <td class="col-dept py-3 px-3 text-on-surface font-medium">Khối Quản trị Tài chính</td>
                                <td class="col-role py-3 px-3">
                                    <span
                                        class="inline-flex items-center px-2 py-0.5 rounded text-label-sm font-label-sm font-semibold bg-surface-container text-primary">Nhân
                                        viên</span>
                                </td>
                                <td class="col-job py-3 px-3 text-on-surface">Kế toán thanh toán &amp; thuế</td>
                                <td class="col-phone py-3 px-3 font-data-mono text-data-mono text-outline">0981 990 011
                                </td>
                                <td class="col-tenure py-3 px-3">
                                    <div class="text-title-sm font-semibold text-on-surface">15/09/2023</div>
                                    <div class="text-label-sm text-outline font-medium">1 năm 3 tháng</div>
                                </td>
                                <td class="col-warning py-3 px-3">
                                    <span class="text-outline text-label-sm">Bình thường</span>
                                </td>
                                <td class="col-status py-3 px-3 text-center">
                                    <span
                                        class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                        Đang làm việc
                                    </span>
                                </td>
                                <td class="col-action py-3 px-4 text-center">
                                    <div class="flex items-center justify-center gap-1 text-outline">
                                        <button
                                            class="p-1.5 hover:text-primary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Xem chi tiết nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-secondary hover:bg-surface-container rounded-lg transition-colors"
                                            title="Chỉnh sửa hồ sơ" type="button">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </button>
                                        <button
                                            class="p-1.5 hover:text-error hover:bg-error-container/30 rounded-lg transition-colors"
                                            title="Ngừng hoạt động nhân viên" type="button">
                                            <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <!-- Table Footer / Pagination Controls -->
                <div
                    class="px-5 py-3.5 bg-surface border-t border-outline-variant/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-body-md text-outline">
                    <div class="flex items-center gap-2">
                        <span>Hiển thị</span>
                        <select
                            class="h-8 px-2 text-label-md rounded border border-outline-variant/50 bg-surface-container-lowest focus:border-primary">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                        </select>
                        <span>bản ghi mỗi trang (Tổng số <strong>128</strong> nhân viên)</span>
                    </div>
                    <div class="flex items-center gap-1">
                        <button
                            class="p-1.5 rounded border border-outline-variant/30 text-outline hover:bg-surface-container-lowest hover:text-on-surface disabled:opacity-40"
                            disabled="" title="Trang trước" type="button">
                            <span class="material-symbols-outlined text-[18px]">chevron_left</span>
                        </button>
                        <button class="px-3 py-1 rounded text-label-md font-bold bg-primary text-on-primary"
                            type="button">1</button>
                        <button
                            class="px-3 py-1 rounded text-label-md hover:bg-surface-container-lowest hover:text-on-surface border border-outline-variant/20"
                            type="button">2</button>
                        <button
                            class="px-3 py-1 rounded text-label-md hover:bg-surface-container-lowest hover:text-on-surface border border-outline-variant/20"
                            type="button">3</button>
                        <span class="px-1 text-outline">...</span>
                        <button
                            class="px-3 py-1 rounded text-label-md hover:bg-surface-container-lowest hover:text-on-surface border border-outline-variant/20"
                            type="button">13</button>
                        <button
                            class="p-1.5 rounded border border-outline-variant/30 text-outline hover:bg-surface-container-lowest hover:text-on-surface"
                            title="Trang sau" type="button">
                            <span class="material-symbols-outlined text-[18px]">chevron_right</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="fixed inset-0 z-50 bg-[#131b2e]/60 backdrop-blur-sm flex items-center justify-center p-4 sm:p-6 overflow-y-auto transition-all animate-fadeIn hidden fixed inset-0 z-50"
            id="modal-add-employee" >
            <div
                class="relative w-full max-w-5xl bg-surface-container-lowest rounded-2xl shadow-2xl border border-outline-variant/30 flex flex-col max-h-[92vh] overflow-hidden my-auto">
                <div
                    class="px-6 py-4 border-b border-outline-variant/20 bg-surface-container-lowest flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-11 h-11 rounded-xl bg-primary-container/10 border border-primary/20 flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[26px]">person_add</span></div>
                        <div>
                            <div class="flex items-center gap-2.5">
                                <h2 class="text-headline-md font-headline-md text-on-surface tracking-tight font-bold">Thêm
                                    mới hồ sơ nhân sự</h2><span
                                    class="px-2 py-0.5 rounded-full text-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">LiHKh
                                    Core HCM</span>
                            </div>
                            <p class="text-body-sm text-outline mt-0.5">Nhập thông tin định danh, công việc và các trường
                                dữ liệu mở rộng cho nhân sự mới</p>
                        </div>
                    </div><button
                        class="p-2 text-outline hover:text-on-surface hover:bg-surface-container rounded-lg transition-colors"
                        id="btn-close-modal-x" title="Đóng hộp thoại" type="button"><span
                            class="material-symbols-outlined text-[22px]">close</span></button>
                </div>
                <div
                    class="px-6 pt-2 pb-0 bg-surface border-b border-outline-variant/20 shrink-0 flex items-center gap-2 overflow-x-auto select-none">
                    <button
                        class="modal-tab-btn active px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-primary text-primary font-bold inline-flex items-center gap-2 transition-colors shrink-0"
                        data-tab="tab-nhom-a" type="button">
                        <span class="material-symbols-outlined text-[19px]">badge</span>
                        <span>A. Thông tin cơ bản</span>
                    </button>
                    <button
                        class="modal-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0"
                        data-tab="tab-nhom-bc" type="button">
                        <span class="material-symbols-outlined text-[19px]">family_restroom</span>
                        <span>B &amp; C. Cá nhân, Gia đình &amp; Địa chỉ</span>
                    </button>
                    <button
                        class="modal-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0"
                        data-tab="tab-nhom-de" type="button">
                        <span class="material-symbols-outlined text-[19px]">history_edu</span>
                        <span>D &amp; E. Giấy tờ &amp; Quá trình làm việc</span>
                    </button>
                    <button
                        class="modal-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0"
                        data-tab="tab-nhom-fg" type="button">
                        <span class="material-symbols-outlined text-[19px]">school</span>
                        <span>F &amp; G. Trình độ &amp; Hợp đồng</span>
                    </button>
                    <button
                        class="modal-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0"
                        data-tab="tab-nhom-h" type="button">
                        <span class="material-symbols-outlined text-[19px]">account_balance</span>
                        <span>H. Liên hệ, Ngân hàng &amp; Bảo hiểm</span>
                    </button>
                </div>
                <div class="flex-1 overflow-y-auto p-6 space-y-6 bg-surface-bright">
                    <!-- TAB 1: NHÓM A - THÔNG TIN CƠ BẢN & CÔNG VIỆC (Hiển thị ngay trên trang chi tiết) -->
                    <div class="modal-tab-pane space-y-5" id="tab-nhom-a">
                        <!-- Profile Image Upload Banner -->
                        <div
                            class="p-4 rounded-xl bg-surface border border-outline-variant/30 flex flex-col sm:flex-row items-center gap-5">
                            <div class="relative group shrink-0">
                                <div
                                    class="w-24 h-24 rounded-2xl border-2 border-dashed border-outline-variant/60 bg-surface-container flex flex-col items-center justify-center text-outline group-hover:border-primary group-hover:text-primary transition-all cursor-pointer">
                                    <span class="material-symbols-outlined text-[32px]">add_a_photo</span>
                                    <span class="text-[11px] font-semibold mt-1">Tải ảnh thẻ</span>
                                </div>
                                <input accept="image/*" class="absolute inset-0 opacity-0 cursor-pointer"
                                    type="file" />
                            </div>
                            <div class="flex-1 text-center sm:text-left">
                                <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                                    <h4 class="text-title-md font-title-md text-on-surface font-bold">Ảnh chân dung nhân sự
                                    </h4>
                                    <span class="text-label-sm text-outline font-normal">(Kích thước 3x4 hoặc 4x6, tối đa
                                        5MB)</span>
                                    <span
                                        class="px-2 py-0.5 rounded text-label-sm bg-primary/10 text-primary font-semibold">Nhóm
                                        A</span>
                                </div>
                                <p class="text-body-sm text-outline mt-1">Ảnh sẽ được tự động đồng bộ hóa vào thẻ nhân viên
                                    điện tử, email và hệ thống chấm công nhận diện khuôn mặt VIB FaceID.</p>
                                <div class="flex items-center justify-center sm:justify-start gap-2 mt-2.5">
                                    <button
                                        class="px-3 py-1.5 text-label-md font-semibold rounded-lg bg-surface-container-high hover:bg-surface-variant text-primary border border-outline-variant/30 transition-colors"
                                        type="button">Chọn từ máy tính</button>
                                    <button
                                        class="px-3 py-1.5 text-label-md font-medium text-outline hover:text-error transition-colors"
                                        type="button">Xóa ảnh</button>
                                </div>
                            </div>
                        </div>
                        <!-- Group A Main Identification Fields: Mã NV, Họ tên, Giới tính, Ngày sinh -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Mã
                                    nhân viên (Hệ thống) <span class="text-error">*</span></label>
                                <div class="relative">
                                    <input
                                        class="w-full h-10 pl-3.5 pr-20 text-data-mono font-data-mono font-bold text-secondary rounded-lg bg-surface-container-high border border-outline-variant/50 focus:outline-none"
                                        readonly="" type="text" value="NV013" />
                                    <span
                                        class="absolute right-2 top-1/2 -translate-y-1/2 text-label-sm font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Gợi
                                        ý mới</span>
                                </div>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Họ và
                                    tên nhân viên <span class="text-error">*</span></label>
                                <input
                                    class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-medium"
                                    placeholder="VD: Trương Ngọc Ánh" type="text" value="Trương Ngọc Ánh" />
                            </div>
                            <div>
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Giới
                                    tính <span class="text-error">*</span></label>
                                <select
                                    class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                    <option selected="" value="nu">Nữ</option>
                                    <option value="nam">Nam</option>
                                    <option value="khac">Khác</option>
                                </select>
                            </div>
                        </div>
                        <!-- Group A Date of birth & Organization units: Ngày sinh, Đơn vị, Phòng ban, Bộ phận -->
                        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                            <div>
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Ngày
                                    sinh <span class="text-error">*</span></label>
                                <input
                                    class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                    type="date" value="1996-08-14" />
                            </div>
                            <div>
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Đơn
                                    vị / Khối trực thuộc <span class="text-error">*</span></label>
                                <select
                                    class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                    <option selected="" value="kinh-doanh">Khối Kinh doanh - Bán lẻ</option>
                                    <option value="cntt">Ban Công nghệ thông tin</option>
                                    <option value="nhan-su">Khối Quản trị Nguồn nhân lực</option>
                                    <option value="tai-chinh">Khối Tài chính &amp; Kế toán</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Phòng
                                    ban <span class="text-error">*</span></label>
                                <input
                                    class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                    placeholder="Phòng Phát triển khách hàng" type="text"
                                    value="Phòng Phát triển Khách hàng" />
                            </div>
                            <div>
                                <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Bộ
                                    phận trực thuộc <span class="text-error">*</span></label>
                                <input
                                    class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                    placeholder="Bộ phận KH Ưu tiên" type="text" value="Bộ phận Khách hàng Ưu tiên" />
                            </div>
                        </div>
                        <!-- Group A Position & Job Role: Chức vụ, Chức danh, Vị trí công việc -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <h4
                                class="text-title-sm font-title-sm text-primary font-bold flex items-center justify-between">
                                <span class="flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">corporate_fare</span>
                                    Chức vụ, Chức danh &amp; Vị trí công việc
                                </span>
                                <span class="text-label-sm text-outline font-normal">Chi tiết Nhóm A</span>
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Chức
                                        vụ <span class="text-error">*</span></label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="chuyen-vien">Chuyên viên</option>
                                        <option value="pho-phong">Phó phòng</option>
                                        <option value="truong-phong">Trưởng phòng</option>
                                        <option value="giam-doc">Giám đốc bộ phận</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Chức
                                        danh <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="VD: Quản lý kinh doanh cấp cao" type="text"
                                        value="Quản lý kinh doanh cấp cao" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Vị
                                        trí đảm nhiệm <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="VD: Chuyên viên QHKH Ưu tiên" type="text"
                                        value="Chuyên viên Quan hệ Khách hàng Ưu tiên" />
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-1">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Loại
                                        lao động <span class="text-error">*</span></label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="toan-thoi-gian">Toàn thời gian (Full-time)</option>
                                        <option value="ban-thoi-gian">Bán thời gian (Part-time)</option>
                                        <option value="thoi-vu">Hợp đồng thời vụ</option>
                                        <option value="thuc-tap">Thực tập sinh</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Ngày
                                        vào làm <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        type="date" value="2024-11-01" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Trạng
                                        thái làm việc <span class="text-error">*</span></label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-medium text-emerald-700">
                                        <option selected="" value="active">🟢 Đang làm việc (Chính thức)</option>
                                        <option value="probation">🟡 Thử việc / Đào tạo ban đầu</option>
                                        <option value="leave">🟠 Tạm hoãn hợp đồng</option>
                                        <option value="resigned">⚪ Đã nghỉ việc</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TAB 2: NHÓM B & NHÓM C - CÁ NHÂN, GIA ĐÌNH & ĐỊA CHỈ -->
                    <div class="modal-tab-pane hidden space-y-5" id="tab-nhom-bc">
                        <!-- Nhóm B: Cá nhân và gia đình -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">diversity_1</span>
                                    B. Cá nhân và gia đình (Nhóm chi tiết có thể mở)
                                </h4>
                                <span
                                    class="text-label-sm px-2 py-0.5 rounded bg-surface-container text-secondary font-semibold">Theo
                                    cấu trúc Hình 2</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Tình
                                        trạng hôn nhân</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="doc-than">Độc thân</option>
                                        <option value="da-ket-hon">Đã kết hôn</option>
                                        <option value="khac">Khác</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Dân
                                        tộc</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        type="text" value="Kinh" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Chính
                                        sách</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="khong">Không thuộc diện chính sách</option>
                                        <option value="chinh-sach-xa-hoi">Diện chính sách xã hội</option>
                                        <option value="ho-ngheo">Hộ nghèo / cận nghèo</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Quân
                                        đội (Nghĩa vụ)</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="khong">Chưa tham gia quân ngũ</option>
                                        <option value="da-hoan-thanh">Đã xuất ngũ</option>
                                        <option value="si-quan-du-bi">Sĩ quan dự bị</option>
                                    </select>
                                </div>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thương
                                        binh</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="khong">Không</option>
                                        <option value="hang-4">Hạng 4/4</option>
                                        <option value="hang-3">Hạng 3/4</option>
                                        <option value="hang-2">Hạng 2/4</option>
                                        <option value="hang-1">Hạng 1/4</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Gia
                                        đình liệt sỹ</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="khong">Không</option>
                                        <option value="con-liet-sy">Con liệt sỹ</option>
                                        <option value="chau-liet-sy">Cháu liệt sỹ</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thành
                                        phần gia đình</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="VD: Cán bộ công chức" type="text" value="Cán bộ công chức" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thành
                                        phần bản thân</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="VD: Nhân viên văn phòng" type="text"
                                        value="Nhân viên văn phòng" />
                                </div>
                            </div>
                        </div>
                        <!-- Nhóm C: Địa chỉ và liên hệ -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">home_pin</span>
                                C. Địa chỉ và liên hệ (HKTT, nơi ở hiện nay, liên hệ khẩn cấp)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Hộ
                                        khẩu thường trú (HKTT) <span class="text-error">*</span></label>
                                    <textarea
                                        class="w-full p-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="Số nhà, tên đường, phường/xã, quận/huyện, tỉnh/thành phố..." rows="2">Số 45 ngõ 12 Đặng Thai Mai, Phường Quảng An, Quận Tây Hồ, TP. Hà Nội</textarea>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Nơi
                                        ở hiện nay <span class="text-error">*</span></label>
                                    <textarea
                                        class="w-full p-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="Địa chỉ cư trú thực tế hiện tại..." rows="2">P1208 Tòa S2 Vinhomes Skylake, Phạm Hùng, Mỹ Đình 1, Nam Từ Liêm, Hà Nội</textarea>
                                </div>
                            </div>
                            <div
                                class="p-3.5 rounded-lg bg-surface-container-low border border-outline-variant/20 space-y-3">
                                <h5
                                    class="text-label-md font-label-md font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-[17px] text-amber-600">emergency</span>
                                    Thông tin liên hệ khẩn cấp
                                </h5>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                                    <div>
                                        <label class="block text-label-sm font-semibold text-on-surface mb-1">Họ tên người
                                            liên hệ</label>
                                        <input
                                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none"
                                            placeholder="Trương Văn Hòa" type="text" value="Trương Văn Hòa" />
                                    </div>
                                    <div>
                                        <label class="block text-label-sm font-semibold text-on-surface mb-1">Mối quan
                                            hệ</label>
                                        <input
                                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none"
                                            placeholder="Bố ruột" type="text" value="Bố ruột" />
                                    </div>
                                    <div>
                                        <label class="block text-label-sm font-semibold text-on-surface mb-1">Số điện thoại
                                            khẩn cấp</label>
                                        <input
                                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono"
                                            placeholder="0912 334 556" type="tel" value="0912 334 556" />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TAB 3: NHÓM D & NHÓM E - GIẤY TỜ TÙY THÂN & QUÁ TRÌNH LÀM VIỆC -->
                    <div class="modal-tab-pane hidden space-y-5" id="tab-nhom-de">
                        <!-- Nhóm D: Giấy tờ tùy thân -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">id_card</span>
                                    D. Giấy tờ tùy thân (Số CCCD, ngày cấp, nơi cấp)
                                </h4>
                                <span
                                    class="text-label-sm px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Đã
                                    xác thực CCCD gắn chip</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Số
                                        CCCD / Hộ chiếu <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono font-bold text-on-surface"
                                        placeholder="001196024889" type="text" value="001196024889" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Ngày
                                        cấp <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        type="date" value="2021-05-10" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Nơi
                                        cấp <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="Cục Cảnh sát QLHC về TTXH" type="text"
                                        value="Cục Cảnh sát QLHC về TTXH" />
                                </div>
                            </div>
                        </div>
                        <!-- Nhóm E: Quá trình làm việc -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <div class="flex items-center justify-between">
                                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                    <span class="material-symbols-outlined text-[18px]">work_history</span>
                                    E. Quá trình làm việc (Ngày vào công ty, ngày chính thức, ngày thôi việc, thâm niên)
                                </h4>
                                <span class="text-label-sm text-outline font-normal">Tự động tính thâm niên</span>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Ngày
                                        vào công ty <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        type="date" value="2024-11-01" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Ngày
                                        chính thức <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        type="date" value="2025-01-01" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Ngày
                                        thôi việc</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-outline"
                                        type="date" value="" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thâm
                                        niên hiện tại</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-high border border-outline-variant/50 focus:outline-none font-semibold text-primary"
                                        readonly="" type="text" value="0 năm 2 tháng (Mới gia nhập)" />
                                </div>
                            </div>
                            <div
                                class="p-3 bg-surface-container-low rounded-lg border border-outline-variant/20 text-body-sm text-outline flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px] text-secondary">info</span>
                                <span>Hệ thống LiHKh Core sẽ tự động gửi thông báo nhắc lịch đánh giá sau thử việc trước 15
                                    ngày làm việc chính thức.</span>
                            </div>
                        </div>
                    </div>
                    <!-- TAB 4: NHÓM F & NHÓM G - TRÌNH ĐỘ HỌC VẤN & HỢP ĐỒNG -->
                    <div class="modal-tab-pane hidden space-y-5" id="tab-nhom-fg">
                        <!-- Nhóm F: Trình độ học vấn -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">school</span>
                                F. Trình độ học vấn (Trình độ văn hóa, bằng cấp, chuyên ngành)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Trình
                                        độ văn hóa</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="12/12">12/12 (Tốt nghiệp THPT)</option>
                                        <option value="9/12">9/12 (Tốt nghiệp THCS)</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Bằng
                                        cấp cao nhất</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="cu-nhan">Cử nhân Đại học</option>
                                        <option value="thac-si">Thạc sĩ</option>
                                        <option value="tien-si">Tiến sĩ</option>
                                        <option value="cao-dang">Cao đẳng chuyên nghiệp</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Chuyên
                                        ngành đào tạo</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="Tài chính - Ngân hàng" type="text"
                                        value="Tài chính - Ngân hàng (ĐH Kinh Tế Quốc Dân)" />
                                </div>
                            </div>
                        </div>
                        <!-- Nhóm G: Hợp đồng và thử việc -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[18px]">assignment</span>
                                        G. Hợp đồng và thử việc
                                    </h4>
                                    <p class="text-body-sm text-outline mt-0.5">Thiết lập hợp đồng ban đầu hoặc liên kết
                                        sang phân hệ Quản lý hợp đồng</p>
                                </div>
                                <a class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-secondary-fixed text-primary font-semibold text-label-md hover:bg-secondary-fixed-dim transition-colors"
                                    href="#">
                                    <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                                    <span>Dẫn đến Quản lý hợp đồng</span>
                                </a>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Loại
                                        hợp đồng thử việc / chính thức</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option value="thu-viec">Hợp đồng thử việc (2 tháng)</option>
                                        <option selected="" value="xac-dinh-12">HĐLĐ xác định thời hạn (12 tháng)
                                        </option>
                                        <option value="xac-dinh-36">HĐLĐ xác định thời hạn (36 tháng)</option>
                                        <option value="vo-thoi-han">HĐLĐ không xác định thời hạn</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thời
                                        hạn hợp đồng</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        placeholder="VD: 12 tháng từ 01/11/2024" type="text"
                                        value="12 tháng (01/11/2024 - 31/10/2025)" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Mã
                                        số hợp đồng lưu trữ</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono"
                                        placeholder="HD-2024-VIB/013" type="text" value="HD-2024-VIB/013" />
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- TAB 5: NHÓM H - LIÊN HỆ, NGÂN HÀNG VÀ BẢO HIỂM (Chia thành các nhóm riêng, có phân quyền) -->
                    <div class="modal-tab-pane hidden space-y-5" id="tab-nhom-h">
                        <div
                            class="p-3 bg-secondary-fixed/50 border border-primary/20 rounded-xl flex items-center justify-between text-body-sm text-primary">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[20px]">verified_user</span>
                                <span><strong>Phân quyền bảo mật Nhóm H:</strong> Các trường dữ liệu tài chính, thuế và bảo
                                    hiểm được mã hóa và chỉ mở cho Quản trị viên HR &amp; Kế toán tiền lương.</span>
                            </div>
                            <span class="px-2 py-0.5 rounded text-label-sm font-bold bg-primary text-on-primary">Access
                                Level: HR-Admin</span>
                        </div>
                        <!-- H1: Kênh liên hệ cá nhân & công ty -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">contact_phone</span>
                                1. Thông tin liên hệ điện thoại &amp; Email
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Số
                                        điện thoại chính <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono font-bold"
                                        type="tel" value="0918 892 233" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Email
                                        công ty (@vib.com.vn) <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono"
                                        type="email" value="anh.tn@vib.com.vn" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Email
                                        cá nhân</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono"
                                        type="email" value="truongngocanh1996@gmail.com" />
                                </div>
                            </div>
                        </div>
                        <!-- H2: Tài khoản ngân hàng VIB -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">credit_card</span>
                                2. Tài khoản Ngân hàng VIB (Tích hợp chi trả lương tự động)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Số
                                        tài khoản VIB <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono font-bold text-secondary"
                                        type="text" value="025704060199688" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Tên
                                        chủ tài khoản (In hoa) <span class="text-error">*</span></label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none uppercase font-semibold"
                                        type="text" value="TRUONG NGOC ANH" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Chi
                                        nhánh ngân hàng VIB</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none"
                                        type="text" value="VIB Hội sở chính - Hà Nội" />
                                </div>
                            </div>
                        </div>
                        <!-- H3: Bảo hiểm & Mã số thuế (BHXH, BHTN, BHYT, Mã số thuế) -->
                        <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                            <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                                <span class="material-symbols-outlined text-[18px]">health_and_safety</span>
                                3. Chế độ Bảo hiểm &amp; Nghĩa vụ Thuế (BHXH, BHTN, BHYT, Mã số thuế)
                            </h4>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Mã
                                        số thuế TNCN</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono font-bold"
                                        placeholder="8354921008" type="text" value="8354921008" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Mã
                                        số BHXH</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-data-mono font-bold"
                                        placeholder="0124896570" type="text" value="0124896570" />
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Trạng
                                        thái tham gia BHTN</label>
                                    <select
                                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                                        <option selected="" value="co">Có tham gia đóng BHTN</option>
                                        <option value="khong">Không thuộc đối tượng BHTN</option>
                                    </select>
                                </div>
                                <div>
                                    <label
                                        class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Nơi
                                        ĐK khám BHYT ban đầu</label>
                                    <input
                                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none text-[13px]"
                                        type="text" value="Bệnh viện E Hà Nội (Mã: 01-014)" />
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="px-6 py-4 border-t border-outline-variant/20 bg-surface-container-lowest flex items-center justify-between shrink-0">
                    <button
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg border border-outline-variant text-outline hover:text-on-surface hover:bg-surface-container font-title-sm transition-colors"
                        type="button"><span class="material-symbols-outlined text-[18px]">save_as</span><span>Lưu bản
                            nháp</span></button>
                    <div class="flex items-center gap-3"><button
                            class="px-4 py-2 rounded-lg border border-outline-variant/60 text-outline hover:text-on-surface hover:bg-surface-container font-title-sm transition-colors"
                            id="btn-cancel-modal" type="button">Hủy bỏ</button><button
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-secondary hover:bg-primary text-on-secondary font-title-sm font-bold shadow-md hover:shadow-lg transition-all active:scale-95"
                            id="btn-submit-modal" type="button"><span
                                class="material-symbols-outlined text-[19px]">check_circle</span><span>Xác nhận &amp; Thêm
                                nhân viên</span></button></div>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const btnToggle = document.getElementById('btn-toggle-columns');
                const colMenu = document.getElementById('col-custom-menu');
                const checkboxes = document.querySelectorAll('.col-checkbox');
                const badge = document.getElementById('col-count-badge');
                const btnSelectAll = document.getElementById('btn-col-select-all');
                const btnReset = document.getElementById('btn-col-reset');

                // Toggle popover dropdown visibility
                btnToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    colMenu.classList.toggle('hidden');
                });

                // Close menu when clicking outside
                document.addEventListener('click', (e) => {
                    if (!colMenu.contains(e.target) && !btnToggle.contains(e.target)) {
                        colMenu.classList.add('hidden');
                    }
                });

                // Update column visibility based on checked state
                function updateColumn(colClass, isVisible) {
                    const elements = document.querySelectorAll(`.${colClass}`);
                    elements.forEach(el => {
                        if (isVisible) {
                            el.classList.remove('hidden');
                        } else {
                            el.classList.add('hidden');
                        }
                    });
                }

                // Refresh badge count of visible columns
                function updateBadge() {
                    const total = checkboxes.length;
                    const checkedCount = Array.from(checkboxes).filter(cb => cb.checked).length;
                    badge.textContent = `${checkedCount}/${total}`;
                }

                // Handle individual checkbox change
                checkboxes.forEach(cb => {
                    cb.addEventListener('change', () => {
                        const colClass = cb.getAttribute('data-col');
                        updateColumn(colClass, cb.checked);
                        updateBadge();
                    });
                });

                // Select all columns
                btnSelectAll.addEventListener('click', () => {
                    checkboxes.forEach(cb => {
                        cb.checked = true;
                        const colClass = cb.getAttribute('data-col');
                        updateColumn(colClass, true);
                    });
                    updateBadge();
                });

                // Reset to default (all visible)
                btnReset.addEventListener('click', () => {
                    checkboxes.forEach(cb => {
                        cb.checked = true;
                        const colClass = cb.getAttribute('data-col');
                        updateColumn(colClass, true);
                    });
                    updateBadge();
                });
            });
            (function() {
                const modal = document.getElementById('modal-add-employee');
                const btnOpen = document.getElementById('btn-open-add-modal');
                const btnCloseX = document.getElementById('btn-close-modal-x');
                const btnCancel = document.getElementById('btn-cancel-modal');
                const btnSubmit = document.getElementById('btn-submit-modal');
                const tabButtons = document.querySelectorAll('.modal-tab-btn');
                const tabPanes = document.querySelectorAll('.modal-tab-pane');

                function openModal() {
                    if (modal) modal.classList.remove('hidden');
                }

                function closeModal() {
                    if (modal) modal.classList.add('hidden');
                }

                if (btnOpen) {
                    btnOpen.addEventListener('click', openModal);
                }

                if (btnCloseX) btnCloseX.addEventListener('click', closeModal);
                if (btnCancel) btnCancel.addEventListener('click', closeModal);

                if (modal) {
                    modal.addEventListener('click', (e) => {
                        if (e.target === modal) closeModal();
                    });
                }

                if (btnSubmit) {
                    btnSubmit.addEventListener('click', () => {
                        alert('Thêm nhân sự mới thành công! Dữ liệu đã đồng bộ vào LiHKh Core HRM & VIB Banking.');
                        closeModal();
                    });
                }

                // Tabs switching
                tabButtons.forEach(btn => {
                    btn.addEventListener('click', () => {
                        const targetTabId = btn.getAttribute('data-tab');
                        tabButtons.forEach(b => {
                            b.classList.remove('active', 'border-primary', 'text-primary',
                                'font-bold');
                            b.classList.add('border-transparent', 'text-outline');
                        });
                        btn.classList.add('active', 'border-primary', 'text-primary', 'font-bold');
                        btn.classList.remove('border-transparent', 'text-outline');

                        tabPanes.forEach(pane => {
                            if (pane.id === targetTabId) {
                                pane.classList.remove('hidden');
                            } else {
                                pane.classList.add('hidden');
                            }
                        });
                    });
                });
            })();
        </script>

    </div>

@endsection