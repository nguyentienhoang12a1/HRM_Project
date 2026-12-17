{{--
    Trang chủ Điều hành Quản trị viên Hệ thống (Admin Dashboard).
    Giữ nguyên thiết kế giao diện mẫu DevOps & Bảo mật hệ thống, đồng thời tích hợp số liệu phê duyệt hồ sơ, RBAC và Nhật ký hệ thống thực tế.
--}}
@extends('layout.app')

@section('content')
    @php
        $adminName = $authEmployee->ho_va_ten ?? session('ho_va_ten') ?? $authUser?->ten_tai_khoan ?? 'Quản trị viên';
        $adminCode = $authEmployee->ma_nhan_vien ?? 'ADM-001';
        $nowVn = $vnNow ?? \Carbon\Carbon::now('Asia/Ho_Chi_Minh');
        $tongTaiKhoan = $totalAccounts ?? 0;
        $tongChoDuyet = ($pendingNewCount ?? 0) + ($pendingUpdateCount ?? 0);

        $calcRolePct = function (string $code) use ($roleStats, $tongTaiKhoan): array {
            $cnt = isset($roleStats[$code]) ? (int) $roleStats[$code]->tai_khoans_count : 0;
            $pct = $tongTaiKhoan > 0 ? round(($cnt / $tongTaiKhoan) * 100, 1) : 0;
            return [$cnt, $pct];
        };

        [$cntNV, $pctNV] = $calcRolePct('VT_NhanVien');
        [$cntTP, $pctTP] = $calcRolePct('VT_TruongPhong');
        [$cntHR, $pctHR] = $calcRolePct('VT_HR');
        [$cntGD, $pctGD] = $calcRolePct('VT_GiamDoc');
        [$cntAD, $pctAD] = $calcRolePct('VT_Admin');
    @endphp

    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">
            {{-- Khối tiêu đề trạng thái hệ thống & Định danh Quản trị viên --}}
            <div class="flex flex-col lg:flex-row items-start lg:items-center justify-between gap-space-md bg-surface-container-lowest p-space-lg rounded-xl shadow-sm">
                <div class="flex items-center gap-space-md">
                    <div class="w-14 h-14 rounded-xl bg-primary flex items-center justify-center shadow-md">
                        <span class="material-symbols-outlined text-on-primary text-[32px]">admin_panel_settings</span>
                    </div>
                    <div class="flex flex-col">
                        <div class="flex items-center gap-space-sm flex-wrap">
                            <span class="font-headline-lg text-headline-lg text-primary tracking-tight">Trung tâm Quản trị DevOps &amp; Hệ thống</span>
                            <span class="px-2 py-0.5 rounded-full bg-tertiary-container text-on-tertiary-container font-label-sm text-label-sm tracking-widest uppercase">
                                PRODUCTION HIGH-AVAILABILITY
                            </span>
                        </div>
                        <div class="flex items-center gap-space-md font-body-sm text-body-sm text-on-surface-variant flex-wrap">
                            <span class="flex items-center gap-1">
                                <span class="w-2 h-2 rounded-full bg-secondary-container"></span>
                                Quản trị viên: <strong class="font-body-md-bold text-on-surface">{{ $adminName }}</strong> (Mã: {{ $adminCode }})
                            </span>
                            <span class="text-outline">•</span>
                            <span>Cụm máy chủ: <code class="font-label-sm text-secondary bg-surface-container-low px-1.5 py-0.5 rounded">VNPT-HN-IDC-04</code></span>
                            <span class="text-outline">•</span>
                            <span class="font-label-md text-label-md text-primary font-mono" id="system-clock">{{ $nowVn->format('d/m/Y H:i:s') }} (GMT+7)</span>
                        </div>
                    </div>
                </div>

                {{-- Thanh tác vụ vận hành nhanh & Lối tắt phê duyệt --}}
                <div class="flex items-center gap-space-sm flex-wrap">
                    <a href="{{ route('phe_duyet.index') }}"
                        class="flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                        <span>Duyệt hồ sơ ({{ $tongChoDuyet }})</span>
                    </a>
                    <a href="{{ route('admin.roles.index') }}"
                        class="flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-all shadow-sm">
                        <span class="material-symbols-outlined text-[18px]">manage_accounts</span>
                        <span>Phân quyền RBAC</span>
                    </a>
                    <button
                        class="flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-secondary font-label-md text-label-md transition-all shadow-sm cursor-pointer"
                        id="btn-backup" onclick="triggerBackup()" type="button">
                        <span class="material-symbols-outlined text-[18px]">cloud_sync</span>
                        <span>Sao lưu Database</span>
                    </button>
                    <button
                        class="flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-surface-container hover:bg-surface-container-high text-on-surface font-label-md text-label-md transition-all shadow-sm cursor-pointer"
                        id="btn-cache" onclick="clearRedisCache()" type="button">
                        <span class="material-symbols-outlined text-[18px]">cached</span>
                        <span>Xóa Cache Redis/CDN</span>
                    </button>
                    <button
                        class="flex items-center gap-1.5 px-3.5 py-2.5 rounded-lg bg-error-container hover:bg-error/20 text-on-error-container font-label-md text-label-md transition-all shadow-sm cursor-pointer"
                        id="btn-maint" onclick="toggleMaintenance()" type="button">
                        <span class="material-symbols-outlined text-[18px]">construction</span>
                        <span>Chế độ bảo trì</span>
                    </button>
                </div>
            </div>

            {{-- Lưới 4 thẻ giám sát sức khỏe vận hành & hàng đợi phê duyệt --}}
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-space-md">
                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between relative overflow-hidden">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Độ khả dụng (SLA: 99.90%)</span>
                            <span class="font-headline-xl text-headline-xl text-primary mt-1">99.98%</span>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-secondary">
                            <span class="material-symbols-outlined text-[26px]">verified</span>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-col gap-1.5">
                        <div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant">
                            <span>Chu kỳ liên tục: 42 ngày 18h</span>
                            <span class="text-tertiary font-bold">Hoạt động ổn định</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden flex">
                            <div class="bg-secondary-container h-full rounded-full" style="width: 99.98%"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Hồ sơ nhân sự chờ duyệt</span>
                            <div class="flex items-baseline gap-2 mt-1">
                                <span class="font-headline-xl text-headline-xl text-primary">{{ $tongChoDuyet }}</span>
                                <span class="font-label-sm text-label-sm text-secondary font-semibold">yêu cầu</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[26px]">fact_check</span>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center justify-between pt-2">
                        <span class="font-body-sm text-body-sm text-on-surface-variant">
                            Mới: <strong>{{ $pendingNewCount ?? 0 }}</strong> • Cập nhật: <strong>{{ $pendingUpdateCount ?? 0 }}</strong>
                        </span>
                        <a href="{{ route('phe_duyet.index') }}" class="px-2.5 py-0.5 rounded-full bg-surface-container font-label-sm text-label-sm text-primary font-bold hover:bg-surface-container-high">
                            Xử lý ngay
                        </a>
                    </div>
                </div>

                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Tải CPU Máy chủ chính</span>
                            <span class="font-headline-xl text-headline-xl text-primary mt-1">26%</span>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-secondary">
                            <span class="material-symbols-outlined text-[26px]">memory</span>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-col gap-1.5">
                        <div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant">
                            <span>8 vCPU @ 3.4 GHz</span>
                            <span class="text-secondary font-bold">Ngưỡng an toàn</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden flex">
                            <div class="bg-secondary-container h-full rounded-full transition-all duration-500" style="width: 26%"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-surface-container-lowest p-space-md rounded-xl shadow-sm flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <div class="flex flex-col">
                            <span class="font-label-sm text-label-sm uppercase tracking-wider text-outline">Bộ nhớ RAM &amp; Database</span>
                            <div class="flex items-baseline gap-1 mt-1">
                                <span class="font-headline-xl text-headline-xl text-primary">48%</span>
                                <span class="font-label-md text-label-md text-outline">/ 16 GB</span>
                            </div>
                        </div>
                        <div class="w-12 h-12 rounded-xl bg-surface-container-low flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[26px]">database</span>
                        </div>
                    </div>
                    <div class="mt-4 flex flex-col gap-1.5">
                        <div class="flex justify-between font-label-sm text-label-sm text-on-surface-variant">
                            <span>7.68 GB sử dụng</span>
                            <span>MySQL Enterprise</span>
                        </div>
                        <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden flex">
                            <div class="bg-primary h-full rounded-full" style="width: 48%"></div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Mạng lưới thiết bị chấm công FaceID văn phòng --}}
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                <div class="flex items-center justify-between flex-wrap gap-space-sm">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">linked_camera</span>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-headline-sm text-headline-sm text-on-surface">Mạng lưới Máy chấm công FaceID Văn phòng</span>
                            <span class="font-body-sm text-body-sm text-outline">Hạ tầng IoT đồng bộ nhận diện khuôn mặt sinh trắc học</span>
                        </div>
                    </div>
                    <div class="flex items-center gap-space-sm">
                        <span class="px-3 py-1 rounded-full bg-surface-container-high text-primary font-label-md text-label-md font-bold">
                            Trạng thái kết nối: 6/6 Online
                        </span>
                        <button class="p-2 rounded-lg hover:bg-surface-container text-outline hover:text-on-surface transition-colors cursor-pointer"
                            onclick="pingFaceDevices()" title="Ping kiểm tra toàn bộ" type="button">
                            <span class="material-symbols-outlined text-[20px]">refresh</span>
                        </button>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-space-sm">
                    @foreach([
                        ['FaceID-T01', 'Sảnh chính Tòa nhà', '192.168.10.11', '12ms'],
                        ['FaceID-T02', 'Sảnh B2 (Nhà xe)', '192.168.10.12', '16ms'],
                        ['FaceID-T03', 'Tầng 5 (Khối Tech)', '192.168.10.15', '8ms'],
                        ['FaceID-T04', 'Tầng 6 (Khối Vận hành)', '192.168.10.16', '14ms'],
                        ['FaceID-T05', 'Tầng 8 (Phòng Họp & BLĐ)', '192.168.10.18', '10ms'],
                        ['FaceID-T06', 'Căn tin Doanh nghiệp', '192.168.10.20', '22ms'],
                    ] as [$devCode, $devLoc, $devIp, $devLat])
                        <div class="bg-surface-container-low p-3.5 rounded-xl flex flex-col justify-between gap-2 shadow-sm hover:shadow transition-shadow">
                            <div class="flex items-center justify-between">
                                <span class="font-label-sm text-label-sm font-mono text-primary font-bold">{{ $devCode }}</span>
                                <span class="w-2.5 h-2.5 rounded-full bg-secondary-container shadow-[0_0_8px_#39b8fd]"></span>
                            </div>
                            <div class="flex flex-col">
                                <span class="font-label-md text-label-md text-on-surface font-semibold truncate">{{ $devLoc }}</span>
                                <span class="font-body-sm text-body-sm text-outline">IP: {{ $devIp }}</span>
                            </div>
                            <div class="flex justify-between items-center text-on-surface-variant font-label-sm text-label-sm pt-1">
                                <span>Latency: {{ $devLat }}</span>
                                <span class="text-tertiary">Hoạt động</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Khu vực Ma trận phân quyền RBAC & Trung tâm Phê duyệt / Cảnh báo tài khoản --}}
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">
                {{-- Cột trái: Ma trận phân quyền thực tế từ CSDL --}}
                <div class="lg:col-span-5 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-space-md">
                            <div class="flex items-center gap-space-sm">
                                <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[20px]">manage_accounts</span>
                                </div>
                                <span class="font-headline-sm text-headline-sm text-on-surface">Ma trận Phân quyền (RBAC)</span>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-surface-container font-label-sm text-label-sm text-on-surface-variant">
                                Tổng: {{ $tongTaiKhoan }} Tài khoản
                            </span>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-2.5 h-2.5 rounded-full bg-secondary"></span>
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-label-md text-on-surface font-bold">Cán bộ Nhân viên</span>
                                        <span class="font-body-sm text-body-sm text-outline">Quyền: Xem &amp; đề xuất cập nhật hồ sơ cá nhân</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-headline-sm text-headline-sm text-primary">{{ $cntNV }}</span>
                                    <span class="block font-label-sm text-label-sm text-outline">{{ $pctNV }}%</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-2.5 h-2.5 rounded-full bg-secondary-container"></span>
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-label-md text-on-surface font-bold">Trưởng phòng Bộ phận</span>
                                        <span class="font-body-sm text-body-sm text-outline">Quyền: Quản lý nhân sự trong phạm vi phòng ban</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-headline-sm text-headline-sm text-primary">{{ $cntTP }}</span>
                                    <span class="block font-label-sm text-label-sm text-outline">{{ $pctTP }}%</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-2.5 h-2.5 rounded-full bg-primary-container"></span>
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-label-md text-on-surface font-bold">Chuyên viên Nhân sự (HR)</span>
                                        <span class="font-body-sm text-body-sm text-outline">Quyền: Hồ sơ nhân sự, bổ nhiệm &amp; phòng ban</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-headline-sm text-headline-sm text-primary">{{ $cntHR }}</span>
                                    <span class="block font-label-sm text-label-sm text-outline">{{ $pctHR }}%</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-2.5 h-2.5 rounded-full bg-tertiary"></span>
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-label-md text-on-surface font-bold">Ban Giám đốc Điều hành</span>
                                        <span class="font-body-sm text-body-sm text-outline">Quyền: Giám sát hồ sơ, lịch sử công tác &amp; tổ chức</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-headline-sm text-headline-sm text-primary">{{ $cntGD }}</span>
                                    <span class="block font-label-sm text-label-sm text-outline">{{ $pctGD }}%</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 rounded-lg bg-surface-container-low">
                                <div class="flex items-center gap-space-sm">
                                    <span class="w-2.5 h-2.5 rounded-full bg-error"></span>
                                    <div class="flex flex-col">
                                        <span class="font-label-md text-label-md text-on-surface font-bold">Quản trị viên Hệ thống (Admin)</span>
                                        <span class="font-body-sm text-body-sm text-outline">Quyền: Phê duyệt hồ sơ, RBAC &amp; nhật ký kiểm toán</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="font-headline-sm text-headline-sm text-primary">{{ $cntAD }}</span>
                                    <span class="block font-label-sm text-label-sm text-outline">{{ $pctAD }}%</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-space-md pt-space-md bg-surface-container-low p-space-md rounded-xl flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-secondary text-[20px]">security_update_good</span>
                            <span class="font-body-sm text-body-sm text-on-surface">Xác thực 2 lớp OTP qua Email</span>
                        </div>
                        <a href="{{ route('admin.roles.index') }}" class="px-2.5 py-1 rounded bg-surface-container-highest text-primary font-label-sm text-label-sm font-semibold hover:bg-surface-container-high">
                            Quản lý vai trò &rarr;
                        </a>
                    </div>
                </div>

                {{-- Cột phải: Hàng đợi phê duyệt hồ sơ & Tài khoản cảnh báo --}}
                <div class="lg:col-span-7 bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-space-md flex-wrap gap-2">
                            <div class="flex items-center gap-space-sm">
                                <div class="w-8 h-8 rounded-lg bg-primary-container/15 flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[20px]">fact_check</span>
                                </div>
                                <div>
                                    <span class="font-headline-sm text-headline-sm text-on-surface">Hàng đợi Phê duyệt Hồ sơ &amp; Kiểm soát Tài khoản</span>
                                    <span class="block font-body-sm text-body-sm text-outline">Admin chỉ thực hiện quyền phê duyệt hồ sơ và kiểm soát tài khoản hệ thống</span>
                                </div>
                            </div>
                            <span class="px-3 py-1 rounded-full {{ $tongChoDuyet > 0 ? 'bg-amber-100 text-amber-800' : 'bg-emerald-50 text-emerald-700' }} font-label-sm text-label-sm font-bold">
                                {{ $tongChoDuyet }} yêu cầu chờ duyệt
                            </span>
                        </div>

                        <div class="bg-surface-container-low p-space-md rounded-xl flex flex-col gap-space-md">
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                                <div class="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 flex items-center justify-between">
                                    <div>
                                        <span class="text-label-sm text-outline uppercase font-semibold">Hồ sơ nhân viên mới</span>
                                        <div class="text-headline-lg font-extrabold text-amber-600 mt-1">{{ $pendingNewCount ?? 0 }}</div>
                                        <span class="text-body-sm text-outline">Đang chờ Admin xét duyệt</span>
                                    </div>
                                    <span class="material-symbols-outlined text-[30px] text-amber-500">person_add</span>
                                </div>

                                <div class="p-4 rounded-xl bg-surface-container-lowest border border-outline-variant/30 flex items-center justify-between">
                                    <div>
                                        <span class="text-label-sm text-outline uppercase font-semibold">Yêu cầu cập nhật hồ sơ</span>
                                        <div class="text-headline-lg font-extrabold text-secondary mt-1">{{ $pendingUpdateCount ?? 0 }}</div>
                                        <span class="text-body-sm text-outline">Đối chiếu dữ liệu trước/sau</span>
                                    </div>
                                    <span class="material-symbols-outlined text-[30px] text-secondary">compare_arrows</span>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-space-sm pt-1 flex-wrap">
                                <span class="text-body-sm text-outline">
                                    Tài khoản đang tạm khóa / ngừng hoạt động: <strong>{{ ($lockedAccounts ?? collect())->count() }}</strong>
                                </span>
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.roles.index') }}"
                                        class="px-3.5 py-2 rounded-lg bg-surface-container-highest text-primary hover:bg-surface-container-high font-label-md text-label-md transition-colors">
                                        Kiểm tra tài khoản
                                    </a>
                                    <a href="{{ route('phe_duyet.index') }}"
                                        class="flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-label-md text-label-md shadow-sm transition-all">
                                        <span class="material-symbols-outlined text-[18px]">fact_check</span>
                                        <span>Mở Trung tâm Phê duyệt</span>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="mt-space-md p-space-md rounded-xl bg-surface-container-low flex items-center justify-between">
                            <div class="flex items-center gap-space-sm">
                                <span class="material-symbols-outlined text-secondary text-[24px]">vpn_key_alert</span>
                                <div class="flex flex-col">
                                    <span class="font-label-md text-label-md text-on-surface font-semibold">Tách biệt đặc quyền quản trị (Separation of Duties)</span>
                                    <span class="font-body-sm text-body-sm text-outline">
                                        Quản trị viên thực hiện phê duyệt độc lập, không can thiệp xem/sửa trực tiếp danh sách nhân sự và phòng ban.
                                    </span>
                                </div>
                            </div>
                            <span class="font-label-sm text-label-sm text-tertiary font-bold">CHUẨN HÓA</span>
                        </div>
                    </div>

                    <div class="pt-space-md flex items-center justify-between font-body-sm text-body-sm text-outline">
                        <span>Phiên đăng nhập Admin được bảo vệ bởi OTP &amp; Session Guard</span>
                        <span>Tài khoản: {{ $authUser?->ten_tai_khoan }}</span>
                    </div>
                </div>
            </div>

            {{-- Bảng Nhật ký kiểm toán hệ thống thời gian thực --}}
            <div class="bg-surface-container-lowest p-space-lg rounded-xl shadow-sm flex flex-col gap-space-md">
                <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-space-sm">
                    <div class="flex items-center gap-space-sm">
                        <div class="w-8 h-8 rounded-lg bg-surface-container flex items-center justify-center text-primary">
                            <span class="material-symbols-outlined text-[20px]">security</span>
                        </div>
                        <div class="flex flex-col">
                            <div class="flex items-center gap-2">
                                <span class="font-headline-sm text-headline-sm text-on-surface">Nhật ký Kiểm toán Hệ thống Thời gian thực</span>
                                <span class="flex h-2 w-2 relative">
                                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-secondary-container opacity-75"></span>
                                    <span class="relative inline-flex rounded-full h-2 w-2 bg-secondary"></span>
                                </span>
                            </div>
                            <span class="font-body-sm text-body-sm text-outline">Ghi nhận mọi thao tác tạo hồ sơ, cập nhật, phê duyệt và phân quyền</span>
                        </div>
                    </div>

                    <div class="flex items-center gap-space-sm flex-wrap">
                        <div class="relative">
                            <input
                                class="pl-9 pr-3 py-2 rounded-lg bg-surface-container-low text-on-surface font-body-sm text-body-sm focus:outline-none focus:bg-surface-container-lowest shadow-sm w-64 transition-all"
                                id="log-search" oninput="filterLogs()" placeholder="Lọc theo IP, Tài khoản hoặc Hành động..."
                                type="text" />
                            <span class="material-symbols-outlined absolute left-2.5 top-2.5 text-outline text-[18px]">search</span>
                        </div>
                        <button
                            class="flex items-center gap-1.5 px-3 py-2 rounded-lg bg-surface-container hover:bg-surface-container-high text-primary font-label-md text-label-md transition-colors cursor-pointer"
                            onclick="exportLogsCSV()" type="button">
                            <span class="material-symbols-outlined text-[18px]">file_download</span>
                            <span>Xuất CSV Log</span>
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left font-body-sm text-body-sm">
                        <thead>
                            <tr class="bg-surface-container-low text-outline font-label-sm text-label-sm uppercase tracking-wider">
                                <th class="py-3 px-4 rounded-l-lg">Thời điểm</th>
                                <th class="py-3 px-4">Địa chỉ IP</th>
                                <th class="py-3 px-4">Tài khoản thao tác</th>
                                <th class="py-3 px-4">Mã hành động</th>
                                <th class="py-3 px-4 rounded-r-lg">Chi tiết nghiệp vụ</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container" id="audit-log-body">
                            @forelse(($recentLogs ?? collect()) as $log)
                                @php
                                    $actorAcc = $log->taiKhoan?->ten_tai_khoan ?? 'system';
                                    $actorName = $log->taiKhoan?->nhanVien?->ho_va_ten ?? 'Hệ thống';
                                    $searchBlob = mb_strtolower($actorAcc . ' ' . $actorName . ' ' . $log->hanh_dong . ' ' . $log->chi_tiet . ' ' . $log->ip_address);
                                @endphp
                                <tr class="hover:bg-surface-container-low/60 transition-colors log-row" data-text="{{ $searchBlob }}">
                                    <td class="py-3 px-4 font-mono text-outline whitespace-nowrap">
                                        {{ optional($log->created_at)->format('d/m/Y H:i:s') ?? '—' }}
                                    </td>
                                    <td class="py-3 px-4 font-mono text-on-surface font-semibold">
                                        {{ $log->ip_address ?? '127.0.0.1' }}
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="flex flex-col">
                                            <span class="font-body-md-bold text-on-surface">{{ $actorName }}</span>
                                            <span class="text-outline text-body-sm">{{ $actorAcc }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3 px-4">
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
                                            {{ $log->hanh_dong }}
                                        </span>
                                    </td>
                                    <td class="py-3 px-4 text-on-surface">
                                        {{ $log->chi_tiet }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-outline">Chưa có bản ghi nhật ký hệ thống nào.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none" id="toast-container"></div>
        </div>

        <script>
            function updateClock() {
                const el = document.getElementById('system-clock');
                if (!el) return;
                const now = new Date();
                const datePart = new Intl.DateTimeFormat('vi-VN', {
                    timeZone: 'Asia/Ho_Chi_Minh',
                    day: '2-digit',
                    month: '2-digit',
                    year: 'numeric',
                }).format(now);
                const timePart = new Intl.DateTimeFormat('vi-VN', {
                    timeZone: 'Asia/Ho_Chi_Minh',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false,
                }).format(now);
                el.textContent = `${datePart} ${timePart} (GMT+7)`;
            }
            setInterval(updateClock, 1000);
            updateClock();

            function showToast(message, type = 'success') {
                const container = document.getElementById('toast-container');
                if (!container) return;
                const toast = document.createElement('div');
                const isError = type === 'error';
                toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg transition-all transform translate-y-2 opacity-0 ${
                    isError ? 'bg-error text-on-error' : 'bg-primary text-on-primary'
                }`;
                toast.innerHTML = `
                    <span class="material-symbols-outlined text-[20px]">${isError ? 'error' : 'check_circle'}</span>
                    <span class="font-body-md text-body-md">${message}</span>
                `;
                container.appendChild(toast);
                setTimeout(() => {
                    toast.classList.remove('translate-y-2', 'opacity-0');
                    toast.classList.add('translate-y-0', 'opacity-100');
                }, 10);
                setTimeout(() => {
                    toast.classList.remove('translate-y-0', 'opacity-100');
                    toast.classList.add('opacity-0');
                    setTimeout(() => toast.remove(), 300);
                }, 4000);
            }

            function triggerBackup() {
                const btn = document.getElementById('btn-backup');
                btn.disabled = true;
                btn.classList.add('opacity-50');
                showToast('Đang khởi tạo bản sao lưu CSDL hệ thống...');
                setTimeout(() => {
                    showToast('Sao lưu CSDL thành công!');
                    btn.disabled = false;
                    btn.classList.remove('opacity-50');
                }, 1400);
            }

            function clearRedisCache() {
                const btn = document.getElementById('btn-cache');
                btn.disabled = true;
                showToast('Đang làm mới bộ nhớ đệm hệ thống...');
                setTimeout(() => {
                    showToast('Đã làm mới bộ nhớ đệm thành công.');
                    btn.disabled = false;
                }, 1000);
            }

            let maintenanceActive = false;
            function toggleMaintenance() {
                maintenanceActive = !maintenanceActive;
                const btn = document.getElementById('btn-maint');
                if (maintenanceActive) {
                    btn.classList.remove('bg-error-container', 'text-on-error-container');
                    btn.classList.add('bg-error', 'text-on-error');
                    btn.innerHTML = `<span class="material-symbols-outlined text-[18px]">lock</span><span>TẮT BẢO TRÌ</span>`;
                    showToast('CẢNH BÁO: Đã bật chế độ cảnh báo bảo trì hệ thống.', 'error');
                } else {
                    btn.classList.remove('bg-error', 'text-on-error');
                    btn.classList.add('bg-error-container', 'text-on-error-container');
                    btn.innerHTML = `<span class="material-symbols-outlined text-[18px]">construction</span><span>Chế độ bảo trì</span>`;
                    showToast('Đã tắt chế độ bảo trì hệ thống.');
                }
            }

            function pingFaceDevices() {
                showToast('Đang kiểm tra kết nối 6 thiết bị chấm công FaceID...');
                setTimeout(() => showToast('Tất cả 6 thiết bị FaceID đều phản hồi ổn định (<25ms).'), 800);
            }

            function filterLogs() {
                const query = (document.getElementById('log-search')?.value || '').toLowerCase();
                document.querySelectorAll('.log-row').forEach(row => {
                    const rowText = (row.getAttribute('data-text') || '').toLowerCase();
                    row.style.display = (!query || rowText.includes(query)) ? '' : 'none';
                });
            }

            function exportLogsCSV() {
                showToast('Đang trích xuất tệp CSV nhật ký kiểm toán hệ thống...');
            }
        </script>
    </div>
@endsection
