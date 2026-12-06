@extends('layout.app')

@section('content')
<div class="max-w-[1440px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Sơ đồ Cơ cấu Tổ chức Công ty</h1>
            <p class="text-sm text-outline">Phân cấp Ban Giám đốc, Đơn vị, Phòng ban, Bộ phận và nhân sự phụ trách.</p>
        </div>
        <a href="{{ route('phong_ban.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Danh sách phòng ban
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Tổng Đơn vị</div>
            <div class="text-2xl font-extrabold text-primary mt-1">{{ $tongDonVi }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Tổng Phòng ban</div>
            <div class="text-2xl font-extrabold text-primary mt-1">{{ $tongPhongBan }}</div>
        </div>
        <div class="bg-white p-4 rounded-xl border border-slate-200">
            <div class="text-xs text-slate-500 font-semibold">Tổng Nhân sự</div>
            <div class="text-2xl font-extrabold text-emerald-600 mt-1">{{ $tongNhanSu }}</div>
        </div>
    </div>

    <!-- Ban Giám đốc -->
    <div class="bg-primary-container text-on-primary rounded-2xl p-5 shadow-sm">
        <div class="text-xs uppercase tracking-widest opacity-80 font-bold">Cấp điều hành cao nhất</div>
        <h2 class="text-lg font-extrabold mt-0.5">Ban Giám đốc Công ty</h2>
        <div class="mt-3 flex flex-wrap gap-3">
            @forelse($banGiamDoc as $gd)
                <div class="px-4 py-2.5 rounded-xl bg-white/10 backdrop-blur-sm text-sm">
                    <div class="font-bold">{{ $gd->ho_va_ten }}</div>
                    <div class="text-xs opacity-80">{{ $gd->chucVu->ten_chuc_vu ?? 'Giám đốc' }} ({{ $gd->ma_nhan_vien }})</div>
                </div>
            @empty
                <div class="text-sm opacity-80">Chưa cập nhật thành viên Ban Giám đốc.</div>
            @endforelse
        </div>
    </div>

    <!-- Cây Đơn vị -> Phòng ban -> Bộ phận -->
    <div class="space-y-6">
        @foreach($donVis as $dv)
            <div class="bg-white rounded-2xl border border-slate-200 shadow-xs p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-xs font-bold text-blue-600 uppercase">{{ $dv->ma_don_vi }}</span>
                        <h3 class="text-lg font-bold text-slate-900">{{ $dv->ten_don_vi }}</h3>
                        <p class="text-xs text-slate-500">{{ $dv->mo_ta }}</p>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                        {{ $dv->phongBans->count() }} phòng ban
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($dv->phongBans as $pb)
                        <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-3">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <span class="text-xs font-bold text-slate-400">{{ $pb->ma_phong_ban }}</span>
                                    <h4 class="font-bold text-slate-900">{{ $pb->ten_phong_ban }}</h4>
                                </div>
                                <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $pb->trang_thai ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' }}">
                                    {{ $pb->trang_thai ? 'Hoạt động' : 'Tạm đóng' }}
                                </span>
                            </div>

                            <div class="text-xs text-slate-600 space-y-1">
                                <div>Trưởng phòng: <strong>{{ $pb->truongPhong?->ho_va_ten ?? 'Chưa bổ nhiệm' }}</strong></div>
                                <div>Số lượng nhân sự: <strong>{{ $pb->phongBanNhanVien->count() }}</strong></div>
                            </div>

                            @if($pb->boPhans->isNotEmpty())
                                <div class="pt-2 border-t border-slate-200/70">
                                    <div class="text-[11px] font-bold uppercase text-slate-400 mb-1.5">Bộ phận trực thuộc</div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($pb->boPhans as $bp)
                                            <span class="px-2.5 py-1 rounded-lg bg-white border border-slate-200 text-xs font-medium text-slate-700">
                                                {{ $bp->ten_bo_phan }}
                                            </span>
                                        @endforeach
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
