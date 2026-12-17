{{--
    Giao diện Chi tiết xét duyệt hồ sơ nhân viên mới dành cho Quản trị viên (Admin).
    Hiển thị đầy đủ các trường thông tin đã chuẩn hóa và biểu mẫu Phê duyệt / Từ chối.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg flex flex-col gap-space-lg">

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-error-container/50 border border-error/30 text-on-error-container text-body-md font-medium flex items-center gap-2.5">
            <span class="material-symbols-outlined text-error text-[20px]">error</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Khối tiêu đề hồ sơ xét duyệt --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">person_check</span>
            </div>
            <div>
                <div class="flex items-center gap-2 flex-wrap">
                    <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-data-mono text-label-sm font-bold">
                        {{ $hoSo->ma_nhan_vien }}
                    </span>
                    <span class="text-label-sm font-label-sm text-outline">
                        Người gửi: <strong class="text-on-surface">{{ $hoSo->nguoiTao?->nhanVien?->ho_va_ten ?? $hoSo->nguoiTao?->ten_tai_khoan }}</strong>
                        • Thời gian gửi: {{ optional($hoSo->ngay_tao)->format('d/m/Y H:i') }}
                    </span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Xét duyệt Hồ sơ Nhân viên Mới
                </h1>
            </div>
        </div>

        <a href="{{ route('phe_duyet.index') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold transition-colors">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Quay lại hàng đợi</span>
        </a>
    </div>

    {{-- Bảng thông tin chi tiết hồ sơ nhân viên mới --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-3.5 bg-surface-container-low border-b border-outline-variant/25 flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]">description</span>
            <h2 class="font-title-sm text-title-sm font-bold text-on-surface">Chi tiết dữ liệu hồ sơ đề xuất khởi tạo</h2>
        </div>

        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-2.5 text-body-md">
            @foreach($data as $key => $value)
                @php
                    $display = match(true) {
                        is_bool($value) => $value ? 'Có' : 'Không',
                        $key === 'ma_don_vi' => $meta['don_vi'] ?? $value,
                        $key === 'ma_phong_ban' => $meta['phong_ban'] ?? $value,
                        $key === 'ma_bo_phan' => $meta['bo_phan'] ?? $value,
                        $key === 'ma_chuc_vu' => $meta['chuc_vu'] ?? $value,
                        $key === 'ma_vi_tri_cong_viec' => $meta['vi_tri'] ?? $value,
                        $key === 'ma_loai_lao_dong' => $meta['loai_lao_dong'] ?? $value,
                        $key === 'ma_trinh_do_van_hoa' => $meta['trinh_do_van_hoa'] ?? $value,
                        $key === 'ma_ngan_hang' => $meta['ngan_hang'] ?? $value,
                        default => ($value === null || $value === '') ? '—' : $value,
                    };
                @endphp
                <div class="flex items-baseline justify-between gap-4 py-2 border-b border-outline-variant/20">
                    <span class="text-outline text-body-sm">{{ $fieldLabels[$key] ?? $key }}</span>
                    <span class="font-semibold text-on-surface text-right">{{ $display }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Khu vực ra quyết định Phê duyệt hoặc Từ chối --}}
    @if($hoSo->trang_thai === 'CHO_PHE_DUYET')
        <div class="grid grid-cols-1 md:grid-cols-2 gap-space-md">
            <form action="{{ route('phe_duyet.ho_so.approve', $hoSo->id) }}" method="POST"
                class="bg-surface-container-lowest border border-emerald-300 rounded-2xl p-6 shadow-xs flex flex-col justify-between gap-4">
                @csrf
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-700 flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[22px]">verified</span>
                    </div>
                    <div>
                        <h3 class="font-title-md text-title-md font-bold text-on-surface">Phê duyệt hồ sơ nhân viên mới</h3>
                        <p class="text-body-sm text-outline mt-1">
                            Ghi nhận hồ sơ chính thức vào cơ sở dữ liệu nhân sự, đồng thời tự động cấp phát tài khoản đăng nhập hệ thống và thông báo cho bộ phận Nhân sự.
                        </p>
                    </div>
                </div>
                <button type="submit"
                    class="w-full py-2.5 px-5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-label-md text-label-md font-bold shadow-xs transition-colors cursor-pointer flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">check_circle</span>
                    <span>Xác nhận Phê duyệt Hồ sơ</span>
                </button>
            </form>

            <form action="{{ route('phe_duyet.ho_so.reject', $hoSo->id) }}" method="POST"
                class="bg-surface-container-lowest border border-error/30 rounded-2xl p-6 shadow-xs flex flex-col justify-between gap-3">
                @csrf
                <div class="space-y-2.5">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-error-container text-error flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[22px]">cancel</span>
                        </div>
                        <div>
                            <h3 class="font-title-md text-title-md font-bold text-on-surface">Từ chối phê duyệt hồ sơ</h3>
                            <p class="text-body-sm text-outline">Yêu cầu nhập rõ lý do để chuyên viên Nhân sự rà soát và bổ sung.</p>
                        </div>
                    </div>
                    <textarea name="ly_do_tu_choi" rows="2" required placeholder="Nhập lý do từ chối phê duyệt hồ sơ..."
                        class="w-full px-3.5 py-2.5 text-body-md border border-outline-variant/60 rounded-xl bg-surface-container-low focus:bg-surface-container-lowest focus:outline-none focus:border-error"></textarea>
                </div>
                <button type="submit"
                    class="w-full py-2.5 px-5 rounded-xl bg-error hover:opacity-95 text-on-error font-label-md text-label-md font-bold shadow-xs transition-opacity cursor-pointer flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">block</span>
                    <span>Từ chối Hồ sơ</span>
                </button>
            </form>
        </div>
    @else
        <div class="p-5 rounded-2xl bg-surface-container-low border border-outline-variant/30 text-body-md text-on-surface flex items-center gap-3">
            <span class="material-symbols-outlined text-primary text-[22px]">info</span>
            <div>
                Trạng thái xử lý hồ sơ: <strong>{{ $hoSo->trang_thai }}</strong>
                @if($hoSo->ly_do_tu_choi)
                    <span class="mx-1.5">•</span> Lý do từ chối: <strong class="text-error">{{ $hoSo->ly_do_tu_choi }}</strong>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection
