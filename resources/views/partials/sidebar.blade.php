{{--
    Thanh thực đơn điều hướng bên trái (Sidebar).
    Giữ nguyên bố cục giao diện mẫu LiHKn HRM Enterprise và phân luồng liên kết theo quyền hạn tài khoản.
--}}
@php
    $perms = $authPermissions ?? [];
    $hasPerm = fn(string $code): bool => in_array(strtoupper($code), $perms, true);
    $isRoute = fn(string ...$patterns): bool => request()->routeIs(...$patterns);

    $activeClass = 'bg-primary-container text-on-primary font-body-md-bold shadow-[0_1px_4px_rgba(30,58,138,0.25)]';
    $normalClass =
        'font-body-md text-body-md text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-all';
@endphp
<aside
    class="fixed left-0 top-0 h-screen w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between select-none overflow-y-auto">
    <div class="flex flex-col">
        <div class="h-20 px-space-lg flex items-center justify-between shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-space-sm">
                <div
                    class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center shadow-[0_2px_6px_rgba(0,35,111,0.25)]">
                    <span class="material-symbols-outlined text-on-primary text-[24px]">corporate_fare</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-md text-headline-md tracking-tight text-primary leading-tight">LiHKn
                        HRM</span>
                    <span class="font-label-sm text-label-sm uppercase text-secondary tracking-widest">Enterprise</span>
                </div>
            </a>
            <span class="w-2 h-2 rounded-full bg-secondary-container" title="Hệ thống trực tuyến"></span>
        </div>

        <div class="px-space-md py-space-xs">
            <p class="px-space-sm py-space-xs font-label-sm text-label-sm uppercase tracking-wider text-outline">
                Phân hệ điều hành
            </p>

            <nav class="flex flex-col gap-space-xs">
                <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl {{ $isRoute('pages.*', 'dashboard') ? $activeClass : $normalClass }}"
                    href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined text-[20px]">grid_view</span>
                    <span>Tổng quan Dashboard</span>
                </a>

                <a class="flex items-center justify-between px-space-md py-2.5 rounded-xl {{ $isRoute('phong_ban.*') ? $activeClass : $normalClass }}"
                    href="{{ route('phong_ban.index') }}">
                    <div class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[20px]">domain</span>
                        <span>Cơ cấu Phòng ban</span>
                    </div>
                    <span
                        class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">
                        {{ $departmentCount ?? 0 }}
                    </span>
                </a>

                @if ($hasPerm('NS_012'))
                    <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl {{ $isRoute('nhan_su.index', 'nhan_su.index_show', 'nhan_su.show', 'nhan_su.create', 'nhan_su.review_create', 'nhan_su.edit', 'nhan_su.review_update', 'nhan_su.history') ? $activeClass : $normalClass }}"
                        href="{{ route('nhan_su.index') }}">
                        <span class="material-symbols-outlined text-[20px]">badge</span>
                        <span>Nhân sự &amp; Hồ sơ</span>
                    </a>
                @elseif($hasPerm('NS_013'))
                    <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl {{ $isRoute('nhan_su.*') ? $activeClass : $normalClass }}"
                        href="{{ route('nhan_su.index_show') }}">
                        <span class="material-symbols-outlined text-[20px]">badge</span>
                        <span>Hồ sơ cá nhân</span>
                    </a>
                @endif
                
                
                {{-- Phân quyền: chỉ hiển thị cho Admin --}}
                @if ($hasPerm('NS_018'))
                    <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl {{ $isRoute('admin.roles.*') ? $activeClass : $normalClass }}"
                        href="{{ route('admin.roles.index') }}">
                        <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                        <span>Phân quyền Tài khoản</span>
                    </a>
                @endif

                <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl {{ $isRoute('chamcong.*') ? $activeClass : $normalClass }}"
                    href="{{ route('chamcong.lichsu') }}">
                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                    <span>Chấm công &amp; Ca kíp</span>
                </a>

                @if ($hasPerm('NS_018'))
                    <a class="flex items-center justify-between px-space-md py-3 rounded-xl {{ $isRoute('phe_duyet.*') ? $activeClass : $normalClass }}"
                        href="{{ route('phe_duyet.index') }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">fact_check</span>
                            <span>Phê duyệt &amp; Đơn từ</span>
                        </div>
                        <span
                            class="px-space-xs py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">
                            {{ $pendingApprovalCount ?? 0 }}
                        </span>
                    </a>
                @elseif($hasPerm('NS_011'))
                    <a class="flex items-center justify-between px-space-md py-3 rounded-xl {{ $isRoute('nhan_su.pending') ? $activeClass : $normalClass }}"
                        href="{{ route('nhan_su.pending') }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">fact_check</span>
                            <span>Phê duyệt &amp; Đơn từ</span>
                        </div>
                        <span
                            class="px-space-xs py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">
                            {{ $pendingApprovalCount ?? 0 }}
                        </span>
                    </a>
                @endif

                <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('so_hoa.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ route('so_hoa.index') }}">
                    <span class="material-symbols-outlined text-[20px]">document_scanner</span>
                    <span>Số hóa giấy tờ</span>
                </a>

                <a class="flex items-center justify-between px-space-md py-3 rounded-xl {{ $isRoute('thong_bao.*') ? $activeClass : $normalClass }}"
                    href="{{ route('thong_bao.index') }}">
                    <div class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        <span>Hộp thư Thông báo</span>
                    </div>
                    @if (($unreadNotificationCount ?? 0) > 0)
                        <span
                            class="px-space-xs py-0.5 rounded-full bg-error-container text-on-error-container font-label-sm text-label-sm font-bold">
                            {{ $unreadNotificationCount }}
                        </span>
                    @endif
                </a>

                {{-- Cài đặt hệ thống: tất cả đều chuyển về đổi mật khẩu --}}
                <a class="flex items-center gap-space-sm px-space-md py-3 rounded-xl {{ $isRoute('password.change.*') ? $activeClass : $normalClass }}"
                    href="{{ route('password.change.form') }}">
                    <span class="material-symbols-outlined text-[20px]">settings</span>
                    <span>Cài đặt hệ thống</span>
                </a>
            </nav>
        </div>
    </div>

    <div>
        <div class="p-space-md m-space-md bg-surface-container-low rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-space-sm">
                <span class="material-symbols-outlined text-secondary text-[22px]">domain</span>
                <div class="flex flex-col">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">LiHKn Corp</span>
                    <span class="font-body-sm text-body-sm text-outline">Headquarters VN</span>
                </div>
            </div>
            <span class="material-symbols-outlined text-outline text-[18px]">verified</span>
        </div>

        {{-- Nút đăng xuất khỏi phiên làm việc --}}
        <div class="mt-auto px-4 py-3">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-red-600 hover:bg-red-700 text-white font-title-sm rounded-lg transition duration-200 cursor-pointer">
                    <span class="material-symbols-outlined text-[19px]">logout</span>
                    <span>Đăng xuất</span>
                </button>
            </form>
        </div>
    </div>
</aside>
