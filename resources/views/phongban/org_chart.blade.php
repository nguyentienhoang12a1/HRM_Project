{{--
    Giao diện Sơ đồ Cơ cấu Tổ chức Doanh nghiệp.
    Trực quan hóa phân cấp Ban Giám đốc -> Đơn vị -> Phòng ban -> Bộ phận trực thuộc.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1440px] mx-auto p-space-lg flex flex-col gap-space-lg">

    {{-- Khối tiêu đề Sơ đồ cơ cấu tổ chức --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">account_tree</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm uppercase tracking-wider font-bold">
                        Cơ cấu tổ chức doanh nghiệp
                    </span>
                    <span class="text-outline text-label-sm">•</span>
                    <span class="text-label-sm font-label-sm text-outline">Phân cấp quản trị nhân lực</span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Sơ đồ Cơ cấu Tổ chức Công ty
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Phân cấp Ban Giám đốc, Đơn vị thành viên, Phòng ban chuyên môn, Bộ phận trực thuộc và nhân sự quản lý.
                </p>
            </div>
        </div>

        <a href="{{ route('phong_ban.index') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Danh sách phòng ban</span>
        </a>
    </div>

    {{-- 3 thẻ KPI quy mô tổ chức --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-space-md">
        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Tổng Đơn vị trực thuộc</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-primary mt-1">{{ $tongDonVi }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-primary-fixed text-primary flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">corporate_fare</span>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Tổng Phòng ban</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-secondary mt-1">{{ $tongPhongBan }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">domain</span>
            </div>
        </div>

        <div class="bg-surface-container-lowest p-5 rounded-2xl border border-outline-variant/30 shadow-xs flex items-center justify-between">
            <div>
                <div class="text-label-sm font-label-sm uppercase tracking-wider text-outline font-semibold">Tổng Nhân sự toàn hệ thống</div>
                <div class="text-headline-xl font-headline-xl font-extrabold text-emerald-600 mt-1">{{ $tongNhanSu }}</div>
            </div>
            <div class="w-11 h-11 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                <span class="material-symbols-outlined text-[22px]">groups</span>
            </div>
        </div>
    </div>

    {{-- Khối cấp điều hành cao nhất: Ban Giám đốc --}}
    <div class="bg-gradient-to-r from-primary to-primary-container text-on-primary rounded-2xl p-6 shadow-md relative overflow-hidden">
        <div class="absolute -right-12 -top-12 w-52 h-52 rounded-full bg-secondary-container/15 blur-2xl pointer-events-none"></div>
        <div class="relative z-10">
            <div class="text-label-sm font-label-sm uppercase tracking-widest text-secondary-fixed font-bold">
                Cấp điều hành cao nhất
            </div>
            <h2 class="text-headline-md font-headline-md font-extrabold mt-0.5">
                Ban Giám đốc Công ty
            </h2>

            <div class="mt-4 flex flex-wrap gap-3">
                @forelse($banGiamDoc as $gd)
                    <div class="px-4 py-3 rounded-xl bg-surface-container-lowest/12 backdrop-blur-sm border border-white/15 flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg bg-secondary-fixed text-primary font-bold text-label-md flex items-center justify-center">
                            <span class="material-symbols-outlined text-[20px]">workspace_premium</span>
                        </div>
                        <div>
                            <div class="font-title-sm text-title-sm font-bold text-white">{{ $gd->ho_va_ten }}</div>
                            <div class="text-label-sm text-primary-fixed">
                                {{ $gd->chucVu->ten_chuc_vu ?? 'Giám đốc' }} • <span class="font-data-mono">{{ $gd->ma_nhan_vien }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-body-sm text-primary-fixed">Chưa cập nhật thành viên Ban Giám đốc.</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Phân cấp Đơn vị -> Phòng ban -> Bộ phận --}}
    <div class="flex flex-col gap-space-lg">
        @foreach($donVis as $dv)
            <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs p-6 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-outline-variant/25 pb-4">
                    <div class="flex items-start gap-3">
                        <div class="w-10 h-10 rounded-xl bg-primary-fixed text-primary flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-[22px]">apartment</span>
                        </div>
                        <div>
                            <span class="font-data-mono text-label-sm font-bold text-secondary uppercase">{{ $dv->ma_don_vi }}</span>
                            <h3 class="text-headline-sm font-headline-sm font-bold text-primary">{{ $dv->ten_don_vi }}</h3>
                            @if($dv->mo_ta)
                                <p class="text-body-sm text-outline mt-0.5">{{ $dv->mo_ta }}</p>
                            @endif
                        </div>
                    </div>
                    <span class="px-3 py-1 rounded-full bg-surface-container-high text-primary text-label-sm font-label-sm font-bold">
                        {{ $dv->phongBans->count() }} phòng ban trực thuộc
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($dv->phongBans as $pb)
                        <div class="rounded-xl border border-outline-variant/30 bg-surface-container-low/60 p-4 flex flex-col justify-between gap-3 hover:bg-surface-container-low transition-colors">
                            <div class="space-y-2.5">
                                <div class="flex items-start justify-between gap-2">
                                    <div>
                                        <span class="font-data-mono text-label-sm font-bold text-outline">{{ $pb->ma_phong_ban }}</span>
                                        <h4 class="font-title-md text-title-md font-bold text-on-surface">{{ $pb->ten_phong_ban }}</h4>
                                    </div>
                                    <span class="px-2.5 py-0.5 rounded-full text-label-sm font-label-sm font-bold {{ $pb->trang_thai ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                        {{ $pb->trang_thai ? 'Đang hoạt động' : 'Tạm đóng' }}
                                    </span>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-body-sm text-on-surface-variant bg-surface-container-lowest p-3 rounded-xl border border-outline-variant/20">
                                    <div>
                                        <span class="text-outline text-label-sm block">Trưởng phòng phụ trách</span>
                                        <strong class="text-on-surface">{{ $pb->truongPhong?->ho_va_ten ?? 'Chưa bổ nhiệm' }}</strong>
                                    </div>
                                    <div>
                                        <span class="text-outline text-label-sm block">Biên chế hiện tại</span>
                                        <strong class="text-primary">{{ $pb->phongBanNhanVien->count() }} nhân sự</strong>
                                    </div>
                                </div>
                            </div>

                            @if($pb->boPhans->isNotEmpty())
                                <div class="pt-2.5 border-t border-outline-variant/25">
                                    <div class="text-label-sm font-label-sm font-bold uppercase tracking-wider text-outline mb-1.5">
                                        Bộ phận chuyên môn trực thuộc
                                    </div>
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($pb->boPhans as $bp)
                                            <span class="px-2.5 py-1 rounded-lg bg-surface-container-lowest border border-outline-variant/30 text-label-md font-medium text-on-surface">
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
