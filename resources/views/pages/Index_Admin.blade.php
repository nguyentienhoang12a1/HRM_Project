@extends('layout.app')

@section('content')
<div class="max-w-[1360px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 bg-white p-6 rounded-2xl border border-slate-200 shadow-xs">
        <div class="flex items-center gap-4">
            <div class="w-14 h-14 rounded-xl bg-primary flex items-center justify-center shadow-sm">
                <span class="material-symbols-outlined text-on-primary text-[30px]">admin_panel_settings</span>
            </div>
            <div>
                <h1 class="text-2xl font-bold text-primary">Trung tâm Điều hành Quản trị viên (Admin)</h1>
                <p class="text-sm text-slate-500">
                    Theo phân quyền hệ thống, Admin thực hiện phê duyệt hồ sơ nhân sự (NS-018) và quản trị tài khoản/nhật ký.
                </p>
            </div>
        </div>
        <div class="flex items-center gap-3 flex-wrap">
            <a href="{{ route('phe_duyet.index') }}" class="px-4 py-2.5 rounded-xl bg-primary-container hover:bg-primary text-on-primary text-sm font-bold shadow-xs">
                Mở Hàng đợi Phê duyệt ({{ ($pendingNewCount ?? 0) + ($pendingUpdateCount ?? 0) }})
            </a>
            <a href="{{ route('admin.roles.index') }}" class="px-4 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Phân quyền Tài khoản
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <div class="text-xs font-semibold text-slate-500 uppercase">Hồ sơ nhân viên mới chờ duyệt</div>
            <div class="text-3xl font-extrabold text-amber-600 mt-2">{{ $pendingNewCount ?? 0 }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <div class="text-xs font-semibold text-slate-500 uppercase">Yêu cầu cập nhật chờ duyệt</div>
            <div class="text-3xl font-extrabold text-blue-600 mt-2">{{ $pendingUpdateCount ?? 0 }}</div>
        </div>
        <div class="bg-white p-5 rounded-2xl border border-slate-200">
            <div class="text-xs font-semibold text-slate-500 uppercase">Quyền hạn Admin</div>
            <div class="text-sm font-bold text-slate-800 mt-2">Chỉ duyệt hồ sơ (NS-018), không xem/sửa danh sách nhân sự &amp; phòng ban.</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-bold text-slate-800 text-sm">
            Nhật ký hoạt động hệ thống gần đây
        </div>
        <div class="divide-y divide-slate-100">
            @forelse(($recentLogs ?? collect()) as $log)
                <div class="px-5 py-3 flex items-center justify-between gap-4 text-sm">
                    <div>
                        <span class="px-2 py-0.5 rounded bg-slate-100 text-xs font-bold text-slate-700 mr-2">{{ $log->hanh_dong }}</span>
                        <span class="text-slate-700">{{ $log->chi_tiet }}</span>
                    </div>
                    <span class="text-xs text-slate-400 shrink-0">{{ optional($log->created_at)->format('d/m/Y H:i:s') }}</span>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-sm text-slate-400">Chưa có nhật ký hoạt động nào.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
