{{--
    Thanh điều hướng trên cùng (Top Header).
    Giữ nguyên cấu trúc giao diện mẫu và tích hợp tìm kiếm nhanh, thông báo thời gian thực cùng định danh người dùng.
--}}
@php
    $displayName = $authEmployee->ho_va_ten ?? session('ho_va_ten') ?? $authUser?->ten_tai_khoan ?? 'Người dùng';
    $displayRole = $authRoleNames ?: 'Thành viên';
    $displayDept = $authEmployee?->phongBan?->ten_phong_ban ?? 'LiHKn Corp';
    $canSearchEmployees = in_array('NS_012', $authPermissions ?? [], true);
    $headerNow = $vnNow ?? \Carbon\Carbon::now('Asia/Ho_Chi_Minh');
@endphp
<header class="fixed top-0 left-72 right-0 h-20 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg">
    <div class="flex items-center gap-space-md w-full max-w-xl">
        @if($canSearchEmployees)
            <form action="{{ route('nhan_su.index') }}" method="GET" class="relative w-full flex items-center">
                <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px]">search</span>
                <input name="keyword" value="{{ request('keyword') }}"
                    class="w-full pl-11 pr-24 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#39b8fd] transition-all"
                    placeholder="Tìm kiếm nhân viên theo mã, họ tên, số điện thoại (Ctrl + K)..." type="text" />
                <div class="absolute right-space-sm flex items-center gap-space-xs">
                    <kbd class="px-1.5 py-0.5 rounded bg-surface text-outline font-label-sm text-label-sm shadow-[0_1px_2px_rgba(0,0,0,0.06)]">⌘K</kbd>
                </div>
            </form>
        @else
            <div class="relative w-full flex items-center">
                <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px]">verified_user</span>
                <input readonly
                    value="Cổng Quản trị Nhân sự Doanh nghiệp LiHKn Core HRM"
                    class="w-full pl-11 pr-16 py-2.5 rounded-xl bg-surface-container-low text-outline font-body-md text-body-md focus:outline-none"
                    type="text" />
                <div class="absolute right-space-sm flex items-center gap-space-xs">
                    <kbd class="px-1.5 py-0.5 rounded bg-surface text-outline font-label-sm text-label-sm shadow-[0_1px_2px_rgba(0,0,0,0.06)]">HRM</kbd>
                </div>
            </div>
        @endif
    </div>

    <div class="flex items-center gap-space-md">
        <div class="hidden xl:flex items-center bg-surface-container-low px-3 py-1.5 rounded-xl gap-1.5" title="Giờ chuẩn Việt Nam (GMT+7)">
            <span class="material-symbols-outlined text-secondary text-[17px]">schedule</span>
            <span class="font-data-mono text-label-sm text-on-surface font-semibold" id="header-vn-clock">
                {{ $headerNow->format('d/m/Y • H:i:s') }}
            </span>
        </div>

        <div class="flex items-center bg-surface-container-low px-3 py-1.5 rounded-xl gap-1.5">
            <span class="material-symbols-outlined text-outline text-[18px]">badge</span>
            <span class="font-label-md text-label-md text-on-surface font-semibold">{{ $displayRole }}</span>
        </div>

        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container">
            <span class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></span>
            <span class="font-label-sm text-label-sm text-tertiary font-semibold uppercase tracking-wider">Online</span>
        </div>

        {{-- Nút chuông thông báo kèm danh sách xem nhanh --}}
        <div class="relative">
            <button type="button"
                onclick="document.getElementById('header-notif-menu')?.classList.toggle('hidden')"
                class="relative p-2.5 rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors cursor-pointer"
                title="Thông báo hệ thống">
                <span class="material-symbols-outlined text-[22px]">notifications</span>
                @if(($unreadNotificationCount ?? 0) > 0)
                    <span class="absolute top-1.5 right-1.5 min-w-[16px] h-[16px] px-1 rounded-full bg-error text-on-error text-[10px] font-bold flex items-center justify-center">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>
                @endif
            </button>

            <div id="header-notif-menu" class="hidden absolute right-0 mt-2 w-80 bg-surface-container-lowest rounded-2xl shadow-xl border border-outline-variant/40 overflow-hidden z-50">
                <div class="px-4 py-3 bg-surface border-b border-outline-variant/20 flex items-center justify-between">
                    <span class="text-title-sm font-bold text-on-surface">Thông báo ({{ $unreadNotificationCount ?? 0 }} mới)</span>
                    <a href="{{ route('thong_bao.index') }}" class="text-label-sm font-semibold text-primary hover:underline">Xem tất cả</a>
                </div>
                <div class="max-h-72 overflow-y-auto divide-y divide-outline-variant/15">
                    @forelse(($recentNotifications ?? collect()) as $item)
                        <form action="{{ route('thong_bao.mark_read', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 hover:bg-surface-container-low transition flex flex-col gap-0.5 cursor-pointer {{ $item->da_doc ? 'opacity-70' : 'bg-secondary-fixed/20' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-label-md font-bold text-on-surface">{{ $item->thongBao->ten_thong_bao ?? 'Thông báo' }}</span>
                                    @if(!$item->da_doc)
                                        <span class="w-2 h-2 rounded-full bg-secondary shrink-0"></span>
                                    @endif
                                </div>
                                <span class="text-body-sm text-on-surface-variant line-clamp-2">{{ $item->thongBao->noi_dung ?? '' }}</span>
                                <span class="text-label-sm text-outline">{{ optional($item->thongBao?->ngay_tao)?->timezone('Asia/Ho_Chi_Minh')?->format('d/m/Y H:i') }}</span>
                            </button>
                        </form>
                    @empty
                        <div class="px-4 py-6 text-center text-body-sm text-outline">Chưa có thông báo mới.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <a href="{{ route('password.change.form') }}"
            class="p-2.5 rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"
            title="Đổi mật khẩu cá nhân">
            <span class="material-symbols-outlined text-[22px]">help_outline</span>
        </a>

        <div class="h-7 w-px bg-surface-variant"></div>

        <div class="flex items-center gap-space-sm">
            <div class="flex flex-col text-right">
                <span class="font-label-md text-label-md text-on-surface font-bold">{{ $displayName }}</span>
                <span class="font-body-sm text-body-sm text-outline">{{ $displayRole }} · {{ $displayDept }}</span>
            </div>
            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center shadow-[0_2px_4px_rgba(0,35,111,0.2)]">
                <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
            </div>
        </div>
    </div>
</header>
<script>
    (function () {
        const el = document.getElementById('header-vn-clock');
        if (!el) return;
        const tick = () => {
            const now = new Date();
            const d = new Intl.DateTimeFormat('vi-VN', {
                timeZone: 'Asia/Ho_Chi_Minh',
                day: '2-digit',
                month: '2-digit',
                year: 'numeric',
            }).format(now);
            const t = new Intl.DateTimeFormat('vi-VN', {
                timeZone: 'Asia/Ho_Chi_Minh',
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit',
                hour12: false,
            }).format(now);
            el.textContent = `${d} • ${t}`;
        };
        tick();
        setInterval(tick, 1000);
    })();
</script>
