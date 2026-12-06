@php
    $displayName = $authEmployee->ho_va_ten ?? session('ho_va_ten') ?? $authUser?->ten_tai_khoan ?? 'Người dùng';
    $displayRole = $authRoleNames ?: 'Thành viên';
    $displayDept = $authEmployee?->phongBan?->ten_phong_ban ?? 'LiHKn Corp';
    $canSearchEmployees = in_array('NS_012', $authPermissions ?? [], true);
@endphp
<header class="fixed top-0 left-72 right-0 h-20 bg-surface-container-lowest/90 backdrop-blur-xl shadow-[0_1px_8px_rgba(0,0,0,0.04)] z-40 flex items-center justify-between px-space-lg">
    <div class="flex items-center gap-space-md w-full max-w-xl">
        @if($canSearchEmployees)
            <form action="{{ route('nhan_su.index') }}" method="GET" class="relative w-full flex items-center">
                <span class="material-symbols-outlined absolute left-space-md text-outline text-[20px]">search</span>
                <input
                    name="keyword"
                    value="{{ request('keyword') }}"
                    class="w-full pl-11 pr-24 py-2.5 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:bg-surface-container-lowest focus:shadow-[0_0_0_2px_#39b8fd] transition-all"
                    placeholder="Tìm nhanh nhân viên theo mã hoặc họ tên..."
                    type="text" />
                <button type="submit" class="absolute right-space-sm px-2.5 py-1 rounded-lg bg-surface text-primary font-label-sm text-label-sm shadow-[0_1px_2px_rgba(0,0,0,0.06)] hover:bg-surface-container">
                    Tìm
                </button>
            </form>
        @else
            <div class="flex items-center gap-2 text-sm text-outline">
                <span class="material-symbols-outlined text-[20px] text-primary">verified_user</span>
                <span>Hệ thống Quản trị Nhân sự <strong>LiHKn HRM</strong></span>
            </div>
        @endif
    </div>

    <div class="flex items-center gap-space-md">
        <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-surface-container">
            <span class="w-2 h-2 rounded-full bg-tertiary-container animate-pulse"></span>
            <span class="font-label-sm text-label-sm text-tertiary font-semibold uppercase tracking-wider">{{ $displayRole }}</span>
        </div>

        <!-- Notification Dropdown -->
        <div class="relative">
            <button type="button"
                onclick="document.getElementById('header-notif-menu').classList.toggle('hidden')"
                class="relative p-2.5 rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors cursor-pointer"
                title="Thông báo">
                <span class="material-symbols-outlined text-[22px]">notifications</span>
                @if(($unreadNotificationCount ?? 0) > 0)
                    <span class="absolute -top-0.5 -right-0.5 min-w-[18px] h-[18px] px-1 rounded-full bg-error text-on-error text-[11px] font-bold flex items-center justify-center">
                        {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                    </span>
                @endif
            </button>

            <div id="header-notif-menu" class="hidden absolute right-0 mt-2 w-80 bg-white rounded-2xl shadow-xl border border-slate-200 overflow-hidden z-50">
                <div class="px-4 py-3 bg-slate-50 border-b border-slate-200 flex items-center justify-between">
                    <span class="text-sm font-bold text-slate-800">Thông báo ({{ $unreadNotificationCount ?? 0 }} chưa đọc)</span>
                    <a href="{{ route('thong_bao.index') }}" class="text-xs font-semibold text-blue-600 hover:underline">Xem tất cả</a>
                </div>
                <div class="max-h-72 overflow-y-auto divide-y divide-slate-100">
                    @forelse(($recentNotifications ?? collect()) as $item)
                        <form action="{{ route('thong_bao.mark_read', $item->id) }}" method="POST">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-3 hover:bg-slate-50 transition flex flex-col gap-0.5 {{ $item->da_doc ? 'opacity-70' : 'bg-blue-50/40' }}">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-slate-800">{{ $item->thongBao->ten_thong_bao ?? 'Thông báo' }}</span>
                                    @if(!$item->da_doc)
                                        <span class="w-2 h-2 rounded-full bg-blue-600 shrink-0"></span>
                                    @endif
                                </div>
                                <span class="text-xs text-slate-600 line-clamp-2">{{ $item->thongBao->noi_dung ?? '' }}</span>
                                <span class="text-[11px] text-slate-400">{{ optional($item->thongBao?->ngay_tao)->format('d/m/Y H:i') }}</span>
                            </button>
                        </form>
                    @empty
                        <div class="px-4 py-6 text-center text-xs text-slate-500">Chưa có thông báo nào.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <a href="{{ route('password.change.form') }}"
            class="p-2.5 rounded-xl text-on-surface-variant hover:bg-surface-container hover:text-on-surface transition-colors"
            title="Đổi mật khẩu">
            <span class="material-symbols-outlined text-[22px]">key</span>
        </a>

        <div class="h-7 w-px bg-surface-variant"></div>

        <div class="flex items-center gap-space-sm">
            <div class="flex flex-col text-right">
                <span class="font-label-md text-label-md text-on-surface font-bold">{{ $displayName }}</span>
                <span class="font-body-sm text-body-sm text-outline">{{ $authEmployee?->ma_nhan_vien ?? '' }} · {{ $displayDept }}</span>
            </div>
            <div class="w-9 h-9 rounded-full bg-primary flex items-center justify-center shadow-[0_2px_4px_rgba(0,35,111,0.2)]">
                <span class="material-symbols-outlined text-on-primary text-[18px]">person</span>
            </div>
        </div>
    </div>
</header>
