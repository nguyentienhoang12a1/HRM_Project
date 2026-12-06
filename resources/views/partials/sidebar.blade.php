@php
    $perms = $authPermissions ?? [];
    $hasPerm = fn (string $code) => in_array(strtoupper($code), $perms, true);
    $isRoute = fn (string ...$patterns) => request()->routeIs(...$patterns);
@endphp
<aside class="fixed left-0 top-0 h-screen w-72 bg-surface-container-lowest shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-50 flex flex-col justify-between select-none overflow-y-auto">
    <div class="flex flex-col">
        <div class="h-20 px-space-lg flex items-center justify-between shrink-0">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-space-sm">
                <div class="w-10 h-10 rounded-xl bg-primary-container flex items-center justify-center shadow-[0_2px_6px_rgba(0,35,111,0.25)]">
                    <span class="material-symbols-outlined text-on-primary text-[24px]">corporate_fare</span>
                </div>
                <div class="flex flex-col">
                    <span class="font-headline-md text-headline-md tracking-tight text-primary leading-tight">LiHKn HRM</span>
                    <span class="font-label-sm text-label-sm uppercase text-secondary tracking-widest">Enterprise</span>
                </div>
            </a>
            <span class="w-2 h-2 rounded-full bg-secondary-container" title="Hệ thống trực tuyến"></span>
        </div>

        <div class="px-space-md py-space-xs">
            <p class="px-space-sm py-space-xs font-label-sm text-label-sm uppercase tracking-wider text-outline">
                Phân hệ điều hành
            </p>

            <nav class="flex flex-col gap-1">
                <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('pages.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ route('dashboard') }}">
                    <span class="material-symbols-outlined text-[20px]">grid_view</span>
                    <span>Tổng quan Dashboard</span>
                </a>

                @if($hasPerm('NS_021'))
                    <a class="flex items-center justify-between px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('phong_ban.index', 'phong_ban.index_show', 'phong_ban.nhan_vien') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('phong_ban.index') }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">domain</span>
                            <span>Quản lý Phòng ban</span>
                        </div>
                        <span class="px-2 py-0.5 rounded-full bg-secondary-container text-on-secondary-container font-label-sm text-label-sm font-bold">{{ $departmentCount ?? 0 }}</span>
                    </a>
                @endif

                @if($hasPerm('NS_025'))
                    <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('phong_ban.org_chart') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('phong_ban.org_chart') }}">
                        <span class="material-symbols-outlined text-[20px]">account_tree</span>
                        <span>Cơ cấu Tổ chức</span>
                    </a>
                @endif

                @if($hasPerm('NS_012'))
                    <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('nhan_su.index', 'nhan_su.index_show', 'nhan_su.show', 'nhan_su.edit', 'nhan_su.review_update', 'nhan_su.history') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('nhan_su.index') }}">
                        <span class="material-symbols-outlined text-[20px]">badge</span>
                        <span>Nhân sự &amp; Hồ sơ</span>
                    </a>
                @elseif($hasPerm('NS_013'))
                    <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('nhan_su.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('nhan_su.index_show') }}">
                        <span class="material-symbols-outlined text-[20px]">badge</span>
                        <span>Hồ sơ cá nhân</span>
                    </a>
                @endif

                @if($hasPerm('NS_011'))
                    <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('nhan_su.create', 'nhan_su.review_create') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('nhan_su.create') }}">
                        <span class="material-symbols-outlined text-[20px]">person_add</span>
                        <span>Thêm hồ sơ mới</span>
                    </a>

                    <a class="flex items-center justify-between px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('nhan_su.pending') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('nhan_su.pending') }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                            <span>Hồ sơ gửi duyệt</span>
                        </div>
                        @if(($pendingApprovalCount ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">{{ $pendingApprovalCount }}</span>
                        @endif
                    </a>
                @endif

                @if($hasPerm('NS_018'))
                    <a class="flex items-center justify-between px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('phe_duyet.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('phe_duyet.index') }}">
                        <div class="flex items-center gap-space-sm">
                            <span class="material-symbols-outlined text-[20px]">fact_check</span>
                            <span>Duyệt hồ sơ nhân viên</span>
                        </div>
                        @if(($pendingApprovalCount ?? 0) > 0)
                            <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container text-xs font-bold">{{ $pendingApprovalCount }}</span>
                        @endif
                    </a>

                    <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('admin.roles.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                        href="{{ route('admin.roles.index') }}">
                        <span class="material-symbols-outlined text-[20px]">admin_panel_settings</span>
                        <span>Phân quyền Tài khoản</span>
                    </a>
                @endif

                <a class="flex items-center gap-space-sm px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('chamcong.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ route('chamcong.lichsu') }}">
                    <span class="material-symbols-outlined text-[20px]">schedule</span>
                    <span>Chấm công &amp; Lịch sử</span>
                </a>

                <a class="flex items-center justify-between px-space-md py-2.5 rounded-xl font-body-md text-body-md transition-all {{ $isRoute('thong_bao.*') ? 'bg-primary-container text-on-primary font-bold shadow-sm' : 'text-on-surface-variant hover:bg-surface-container hover:text-on-surface' }}"
                    href="{{ route('thong_bao.index') }}">
                    <div class="flex items-center gap-space-sm">
                        <span class="material-symbols-outlined text-[20px]">notifications</span>
                        <span>Thông báo</span>
                    </div>
                    @if(($unreadNotificationCount ?? 0) > 0)
                        <span class="px-2 py-0.5 rounded-full bg-error-container text-on-error-container text-xs font-bold">{{ $unreadNotificationCount }}</span>
                    @endif
                </a>
            </nav>
        </div>
    </div>

    <div class="mt-auto">
        <div class="p-space-md m-space-md bg-surface-container-low rounded-xl flex items-center justify-between">
            <div class="flex items-center gap-space-sm">
                <span class="material-symbols-outlined text-secondary text-[22px]">domain</span>
                <div class="flex flex-col">
                    <span class="font-label-md text-label-md text-on-surface font-semibold">VNPT / LiHKn Corp</span>
                    <span class="font-body-sm text-body-sm text-outline">Headquarters VN</span>
                </div>
            </div>
            <span class="material-symbols-outlined text-outline text-[18px]">verified</span>
        </div>

        <div class="px-4 pb-4">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-600 font-semibold text-sm transition cursor-pointer">
                    <span class="material-symbols-outlined text-[18px]">logout</span>
                    <span>Đăng xuất</span>
                </button>
            </form>
        </div>
    </div>
</aside>
