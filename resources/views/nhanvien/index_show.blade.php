{{--
    Giao diện Hồ sơ chi tiết nhân viên.
    Giữ nguyên thiết kế giao diện mẫu Accordion 8 nhóm dữ liệu chuẩn và nạp dữ liệu thực từ hệ thống.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')
    @php
        $nameParts = preg_split('/\s+/', trim($nhanVien->ho_va_ten)) ?: [];
        $initials = count($nameParts) >= 2
            ? mb_strtoupper(mb_substr($nameParts[0], 0, 1) . mb_substr(end($nameParts), 0, 1))
            : mb_strtoupper(mb_substr($nhanVien->ho_va_ten, 0, 2));

        $isInactive = in_array($nhanVien->trang_thai_nhan_vien, ['Ngừng hoạt động', 'Đã nghỉ việc'], true);
        $hkttFull = collect([$nhanVien->hktt_dia_chi, $nhanVien->hktt_phuong_xa, $nhanVien->hktt_tinh_tp])->filter()->implode(', ');
        $noiOFull = collect([$nhanVien->noi_o_dia_chi, $nhanVien->noi_o_phuong_xa, $nhanVien->noi_o_tinh_tp])->filter()->implode(', ');
        $dienChinhSach = collect([
            $nhanVien->la_dang_vien ? 'Đảng viên' : null,
            $nhanVien->la_doan_vien ? 'Đoàn viên' : null,
            $nhanVien->da_tham_gia_quan_doi ? 'Đã tham gia quân đội' : null,
            $nhanVien->la_thuong_binh ? 'Thương binh' : null,
            $nhanVien->gia_dinh_liet_sy ? 'Gia đình liệt sỹ' : null,
        ])->filter()->implode(', ');
    @endphp

    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">

            {{-- Thông báo kết quả thao tác --}}
            @if (session('success_message'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-body-md font-medium flex items-center justify-between">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        <span>{{ session('success_message') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 cursor-pointer">&times;</button>
                </div>
            @endif

            {{-- Thanh điều hướng trên cùng & các nút hành động chính --}}
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="flex items-center gap-3">
                    @if(in_array('NS_012', $authPermissions ?? [], true))
                        <a class="inline-flex items-center gap-2 px-3 py-2 bg-surface-container-lowest border border-outline-variant/50 rounded-lg text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low transition-colors shadow-xs"
                            href="{{ route('nhan_su.index') }}">
                            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                            <span>Danh sách nhân viên</span>
                        </a>
                        <div class="h-7 w-px bg-outline-variant/40 mx-1"></div>
                    @endif
                    <div>
                        <h1 class="text-headline-md font-headline-md text-on-surface tracking-tight">Hồ sơ chi tiết nhân viên</h1>
                        <p class="text-body-sm font-body-sm text-outline">
                            Mã số định danh toàn hệ thống: <span class="font-title-sm text-primary">{{ $nhanVien->ma_nhan_vien }}</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-2.5 flex-wrap">
                    <button onclick="window.print()" type="button"
                        class="inline-flex items-center gap-2 px-3.5 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low transition-colors shadow-xs cursor-pointer">
                        <span class="material-symbols-outlined text-[18px] text-outline">print</span>
                        <span>In hồ sơ / PDF</span>
                    </button>

                    @if($canViewHistory)
                        <a href="{{ route('nhan_su.history', $nhanVien->ma_nhan_vien) }}"
                            class="inline-flex items-center gap-2 px-3.5 py-2 bg-surface-container-lowest border border-outline-variant/60 rounded-lg text-title-sm font-title-sm text-on-surface hover:bg-surface-container-low transition-colors shadow-xs">
                            <span class="material-symbols-outlined text-[18px] text-outline">history</span>
                            <span>Lịch sử công tác</span>
                        </a>
                    @endif

                    @if($canEdit)
                        <a href="{{ route('nhan_su.edit', $nhanVien->ma_nhan_vien) }}"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-primary-container text-white rounded-lg text-title-sm font-title-sm hover:bg-primary transition-all shadow-sm active:scale-95">
                            <span class="material-symbols-outlined text-[18px]">edit_square</span>
                            <span>Chỉnh sửa thông tin</span>
                        </a>
                    @endif

                    @if($canDeactivate && !$isInactive)
                        <form action="{{ route('nhan_su.deactivate', $nhanVien->ma_nhan_vien) }}" method="POST" class="inline"
                            onsubmit="return confirm('Xác nhận chuyển nhân viên {{ $nhanVien->ho_va_ten }} sang trạng thái Ngừng hoạt động?')">
                            @csrf
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-3.5 py-2 bg-error-container/30 border border-error/30 text-error rounded-lg text-title-sm font-title-sm hover:bg-error-container/50 transition-colors cursor-pointer">
                                <span class="material-symbols-outlined text-[18px]">lock_person</span>
                                <span>Ngừng hoạt động</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Cảnh báo khi hồ sơ có trường thông tin tùy chọn chưa cập nhật đầy đủ --}}
            @if(!empty($missingOptionalFields))
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-body-sm flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    <div>
                        <strong>Dữ liệu hồ sơ chưa được cập nhật đầy đủ:</strong>
                        Một số thông tin bổ sung còn trống ({{ implode(', ', $missingOptionalFields) }}).
                    </div>
                </div>
            @endif

            @if($pendingUpdate)
                <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-body-sm flex items-center gap-2.5">
                    <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                    <span>Hồ sơ này đang có yêu cầu cập nhật #{{ $pendingUpdate->id }} chờ Quản trị viên phê duyệt (gửi lúc {{ optional($pendingUpdate->ngay_tao)->format('d/m/Y H:i') }}).</span>
                </div>
            @endif

            {{-- KHỐI 1: THẺ ĐỊNH DANH NHÂN VIÊN & CHỈ SỐ NHANH --}}
            <section class="bg-surface-container-lowest rounded-xl border border-outline-variant/30 p-6 shadow-xs">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                    <div class="flex items-start sm:items-center gap-5">
                        <div class="relative shrink-0">
                            <div class="w-24 h-24 rounded-xl bg-primary-container text-on-primary flex items-center justify-center text-3xl font-extrabold ring-2 ring-primary/10 shadow-sm">
                                {{ $initials }}
                            </div>
                            <span class="absolute bottom-1 right-1 w-4 h-4 {{ $isInactive ? 'bg-outline' : 'bg-emerald-500' }} border-2 border-white rounded-full"
                                title="{{ $nhanVien->trang_thai_nhan_vien }}"></span>
                        </div>

                        <div class="space-y-2">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <h2 class="text-headline-lg font-headline-lg text-on-surface tracking-tight">{{ $nhanVien->ho_va_ten }}</h2>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-label-sm font-label-sm {{ $isInactive ? 'bg-surface-container text-outline border-outline-variant/40' : 'bg-emerald-50 text-emerald-700 border-emerald-200' }} border">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isInactive ? 'bg-outline' : 'bg-emerald-600' }}"></span>
                                    {{ $nhanVien->trang_thai_nhan_vien ?? 'Đang làm việc' }}
                                </span>
                                <span class="px-2 py-0.5 rounded-md text-label-sm font-label-sm bg-surface-container-high text-primary font-semibold">
                                    Mã: {{ $nhanVien->ma_nhan_vien }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-2 text-body-sm font-body-sm text-on-surface">
                                <span class="inline-flex items-center gap-1.5 font-semibold text-primary">
                                    <span class="material-symbols-outlined text-[16px]">work</span>
                                    {{ $nhanVien->chucVu->ten_chuc_vu ?? 'Nhân viên' }}
                                </span>
                                <span class="text-outline-variant">|</span>
                                <span class="text-outline font-medium">{{ $nhanVien->viTriCongViec->ten_vi_tri_cong_viec ?? $nhanVien->chuc_danh_dam_nhiem ?? '—' }}</span>
                                <span class="text-outline-variant">|</span>
                                <span class="inline-flex items-center gap-1 text-on-surface-variant font-medium">
                                    <span class="material-symbols-outlined text-[16px] text-outline">apartment</span>
                                    {{ $nhanVien->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }}
                                </span>
                            </div>

                            <div class="flex flex-wrap items-center gap-3 pt-1 text-body-sm font-body-sm">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface text-on-surface border border-outline-variant/40">
                                    <span class="material-symbols-outlined text-[16px] text-primary">call</span>
                                    {{ $nhanVien->so_di_dong ?: '—' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface text-on-surface border border-outline-variant/40">
                                    <span class="material-symbols-outlined text-[16px] text-primary">mail</span>
                                    {{ $nhanVien->email ?: '—' }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-surface text-outline border border-outline-variant/40">
                                    <span class="material-symbols-outlined text-[16px]">cake</span>
                                    {{ optional($nhanVien->ngay_sinh)->format('d/m/Y') ?? '—' }}
                                    @if($nhanVien->tuoi !== null) ({{ $nhanVien->tuoi }} tuổi) @endif
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 self-stretch lg:self-auto border-t lg:border-t-0 lg:border-l border-outline-variant/30 pt-4 lg:pt-0 lg:pl-6">
                        <div class="flex-1 lg:w-48 p-3.5 rounded-xl bg-surface border border-outline-variant/30 flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-blue-100/70 text-primary flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">workspace_premium</span>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-outline">Thâm niên công tác</p>
                                <p class="text-title-md font-title-md text-on-surface font-bold leading-tight">{{ $nhanVien->tham_nien_text }}</p>
                                <span class="inline-block mt-1 text-[11px] font-semibold text-emerald-700 bg-emerald-100/60 px-1.5 py-0.5 rounded">
                                    {{ $catalogLabels['loai_lao_dong'] ?? 'Chính thức' }}
                                </span>
                            </div>
                        </div>

                        <div class="flex-1 lg:w-48 p-3.5 rounded-xl bg-surface border border-outline-variant/30 flex items-start gap-3">
                            <div class="w-10 h-10 rounded-lg bg-indigo-100/70 text-indigo-700 flex items-center justify-center shrink-0">
                                <span class="material-symbols-outlined text-[22px]">calendar_month</span>
                            </div>
                            <div>
                                <p class="text-label-sm font-label-sm text-outline">Ngày vào làm</p>
                                <p class="text-title-md font-title-md text-on-surface font-bold leading-tight">
                                    {{ optional($nhanVien->ngay_vao_lam_viec)->format('d/m/Y') ?? '—' }}
                                </p>
                                <p class="text-label-sm font-label-sm text-outline mt-1">{{ $nhanVien->donVi->ten_don_vi ?? 'LiHKn Corp' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            {{-- KHỐI 2: CÁC NHÓM THÔNG TIN CHI TIẾT DẠNG ACCORDION MỞ RỘNG --}}
            <section class="space-y-4">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-1">
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-primary text-[20px]">account_tree</span>
                            <h3 class="text-headline-sm font-headline-sm text-on-surface">Các nhóm thông tin chi tiết</h3>
                            <span class="px-2.5 py-0.5 rounded-full text-label-sm font-label-sm bg-blue-50 text-primary font-bold border border-blue-200">
                                8 nhóm dữ liệu chuẩn
                            </span>
                        </div>
                        <p class="text-body-sm font-body-sm text-outline mt-0.5">Dữ liệu đồng bộ theo hệ thống Quản lý Nhân sự LiHKn Core HRM</p>
                    </div>
                    <div class="flex items-center gap-2 text-body-sm font-body-sm">
                        <button class="text-primary hover:underline font-semibold flex items-center gap-1 cursor-pointer" id="btn-expand-all" type="button">
                            <span class="material-symbols-outlined text-[16px]">unfold_more</span>
                            Mở rộng tất cả
                        </button>
                        <span class="text-outline-variant">|</span>
                        <button class="text-outline hover:text-on-surface hover:underline font-medium flex items-center gap-1 cursor-pointer" id="btn-collapse-all" type="button">
                            <span class="material-symbols-outlined text-[16px]">unfold_less</span>
                            Thu gọn tất cả
                        </button>
                    </div>
                </div>

                <div class="space-y-3" id="accordion-container">
                    {{-- 01: CÁ NHÂN VÀ GIA ĐÌNH --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="true" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">01</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Cá nhân và gia đình
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-primary bg-blue-50 rounded-full border border-blue-100">Nhóm chi tiết có thể mở</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                        Họ tên, ngày sinh, quê quán, tình trạng hôn nhân, dân tộc, tôn giáo, chính sách và thành phần xuất thân...
                                    </p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200 rotate-180">expand_more</span>
                        </button>

                        <div class="accordion-content border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                                @foreach([
                                    'Họ và tên khai sinh' => $nhanVien->ho_va_ten,
                                    'Ngày sinh' => (optional($nhanVien->ngay_sinh)->format('d/m/Y') ?? '—') . ($nhanVien->tuoi ? " ({$nhanVien->tuoi} tuổi)" : ''),
                                    'Giới tính' => $nhanVien->gioi_tinh ?: '—',
                                    'Nơi sinh' => $nhanVien->noi_sinh ?: '—',
                                    'Quê quán' => $nhanVien->que_quan ?: '—',
                                    'Tình trạng hôn nhân' => $nhanVien->tinh_trang_hon_nhan ?: 'Chưa cập nhật',
                                    'Dân tộc' => $nhanVien->ma_dan_toc ?: 'Chưa cập nhật',
                                    'Tôn giáo' => $nhanVien->ma_ton_giao ?: 'Không',
                                    'Chính sách & Đoàn thể' => $dienChinhSach ?: 'Không thuộc diện chính sách',
                                    'Tình trạng quân đội' => $nhanVien->da_tham_gia_quan_doi ? 'Đã tham gia' : 'Chưa tham gia',
                                    'Thành phần gia đình' => $nhanVien->thanh_phan_gia_dinh ?: 'Chưa cập nhật',
                                    'Thành phần bản thân' => $nhanVien->thanh_phan_ban_than ?: 'Chưa cập nhật',
                                ] as $lbl => $val)
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">{{ $lbl }}</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">{{ $val }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- 02: ĐỊA CHỈ VÀ LIÊN HỆ --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">02</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Địa chỉ và liên hệ
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">
                                        Hộ khẩu thường trú, nơi ở hiện nay, thông tin người liên hệ khẩn cấp...
                                    </p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Hộ khẩu thường trú</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $hkttFull ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Nơi ở hiện nay</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $noiOFull ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Người liên hệ khẩn cấp 1</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ collect([$nhanVien->lien_he_khan_1_ten, $nhanVien->lien_he_khan_1_quan_he, $nhanVien->lien_he_khan_1_dien_thoai])->filter()->implode(' · ') ?: 'Chưa cập nhật' }}
                                    </span>
                                </div>
                                <div class="p-3.5 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Người liên hệ khẩn cấp 2</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ collect([$nhanVien->lien_he_khan_2_ten, $nhanVien->lien_he_khan_2_quan_he, $nhanVien->lien_he_khan_2_dien_thoai])->filter()->implode(' · ') ?: 'Chưa cập nhật' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 03: GIẤY TỜ TÙY THÂN --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">03</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Giấy tờ tùy thân
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">Số CMND/CCCD, ngày cấp, nơi cấp...</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Số CMND/CCCD</span>
                                    <span class="text-title-sm text-primary font-bold mt-1 block">{{ $nhanVien->so_cccd ?: '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Ngày cấp</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ optional($nhanVien->ngay_cap_cccd)->format('d/m/Y') ?? '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Nơi cấp</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->noi_cap_cccd ?: '—' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 04: QUÁ TRÌNH LÀM VIỆC --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">04</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Quá trình làm việc
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">Đơn vị, phòng ban, bộ phận, ngày vào công ty, ngày chính thức, thâm niên...</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                @foreach([
                                    'Đơn vị' => $nhanVien->donVi->ten_don_vi ?? $nhanVien->ma_don_vi ?? '—',
                                    'Phòng ban' => $nhanVien->phongBan->ten_phong_ban ?? 'Chưa phân phòng',
                                    'Bộ phận' => $nhanVien->boPhan->ten_bo_phan ?? $nhanVien->ma_bo_phan ?? '—',
                                    'Nơi làm việc' => $nhanVien->noi_lam_viec ?: '—',
                                    'Ngày vào công ty' => optional($nhanVien->ngay_vao_cong_ty)->format('d/m/Y') ?? '—',
                                    'Ngày chính thức' => optional($nhanVien->ngay_vao_chinh_thuc)->format('d/m/Y') ?? '—',
                                    'Ngày thôi việc' => optional($nhanVien->ngay_thoi_viec)->format('d/m/Y') ?? 'Chưa thôi việc',
                                    'Thâm niên' => $nhanVien->tham_nien_text,
                                ] as $lbl => $val)
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">{{ $lbl }}</span>
                                        <span class="text-title-sm {{ $lbl === 'Thâm niên' ? 'text-primary font-bold' : 'text-on-surface' }} mt-1 block">{{ $val }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- 05: TRÌNH ĐỘ HỌC VẤN --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">05</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Trình độ học vấn
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Nhóm chi tiết có thể mở</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">Trình độ văn hóa, bằng cấp, chuyên ngành, trường tốt nghiệp...</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Trình độ văn hóa</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $catalogLabels['trinh_do_van_hoa'] ?? '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Bằng cấp cao nhất</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->bang_cap ?: '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Chuyên ngành</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->chuyen_nganh ?: '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30 md:col-span-2">
                                    <span class="text-label-sm text-outline block">Trường tốt nghiệp</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->truong_tot_nghiep ?: 'Chưa cập nhật' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Hình thức đào tạo</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->hinh_thuc_dao_tao ?: 'Chưa cập nhật' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 06: HỢP ĐỒNG VÀ THỬ VIỆC --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">06</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Hợp đồng và thử việc
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-primary bg-blue-50 rounded-full border border-blue-100">Liên kết chức năng</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">Danh sách hợp đồng lao động và thời gian hiệu lực...</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest space-y-3">
                            @forelse($nhanVien->hopDongs as $hd)
                                <div class="p-4 bg-surface rounded-xl border border-outline-variant/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-11 h-11 rounded-lg bg-blue-50 flex items-center justify-center shrink-0">
                                            <span class="material-symbols-outlined text-primary text-2xl">description</span>
                                        </div>
                                        <div>
                                            <h5 class="text-title-sm font-semibold text-on-surface">{{ $hd->ma_hop_dong }} — {{ $hd->loai_hop_dong }}</h5>
                                            <p class="text-body-sm text-outline mt-0.5">
                                                Hiệu lực: {{ optional($hd->ngay_bat_dau)->format('d/m/Y') }} - {{ optional($hd->ngay_ket_thuc)->format('d/m/Y') ?? 'Không xác định thời hạn' }}
                                            </p>
                                        </div>
                                    </div>
                                    <span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-label-sm font-semibold">
                                        Đang hiệu lực
                                    </span>
                                </div>
                            @empty
                                <div class="p-4 bg-surface rounded-xl border border-outline-variant/30 text-body-sm text-outline">
                                    Chưa có dữ liệu hợp đồng lao động cho nhân sự này.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    {{-- 07: LIÊN HỆ VÀ NGÂN HÀNG --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">07</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Liên hệ và ngân hàng
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Phân quyền truy cập</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">Số điện thoại, email, tài khoản hệ thống và tài khoản ngân hàng...</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest space-y-5">
                            <div>
                                <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2 mb-3">
                                    <span class="material-symbols-outlined text-primary">contact_phone</span>
                                    Thông tin liên hệ &amp; Tài khoản
                                </h5>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Số di động</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->so_di_dong ?: '—' }}</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Email</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->email ?: '—' }}</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Tài khoản đăng nhập</span>
                                        <span class="text-title-sm text-primary font-bold mt-1 block">{{ $nhanVien->tai_khoan_dang_nhap ?? optional($nhanVien->taiKhoan)->ten_tai_khoan ?? '—' }}</span>
                                    </div>
                                </div>
                            </div>

                            <div class="border-t border-outline-variant/30"></div>

                            <div>
                                <h5 class="text-title-sm font-semibold text-on-surface flex items-center gap-2 mb-3">
                                    <span class="material-symbols-outlined text-primary">account_balance</span>
                                    Thông tin ngân hàng
                                </h5>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Số tài khoản</span>
                                        <span class="text-title-sm text-primary font-bold mt-1 block">{{ $nhanVien->so_tai_khoan_ngan_hang ?: '—' }}</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Chủ tài khoản</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->chu_tai_khoan ?: '—' }}</span>
                                    </div>
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                        <span class="text-label-sm text-outline block">Ngân hàng</span>
                                        <span class="text-title-sm text-on-surface mt-1 block">{{ $catalogLabels['ngan_hang'] ?? '—' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 08: BẢO HIỂM VÀ THUẾ --}}
                    <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                        <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                            <div class="flex items-center gap-3.5">
                                <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">08</span>
                                <div>
                                    <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                        Bảo hiểm, sổ lao động và thuế
                                        <span class="px-2 py-0.5 text-[11px] font-semibold text-outline bg-surface rounded-full border border-outline-variant/40">Phân quyền truy cập</span>
                                    </h4>
                                    <p class="text-label-sm font-label-sm text-outline mt-0.5">Sổ lao động, BHXH, BHTN, BHYT, mã số thuế cá nhân và thông tin bổ sung...</p>
                                </div>
                            </div>
                            <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                        </button>

                        <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest">
                            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Mã số thuế cá nhân</span>
                                    <span class="text-title-sm text-primary font-bold mt-1 block">{{ $nhanVien->ma_so_thue ?: '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Số sổ lao động</span>
                                    <span class="text-title-sm text-primary font-bold mt-1 block">{{ $nhanVien->so_so_lao_dong ?: '—' }}</span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Ngày / Nơi cấp sổ LĐ</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ optional($nhanVien->ngay_cap_so_lao_dong)->format('d/m/Y') ?? '—' }} · {{ $nhanVien->noi_cap_so_lao_dong ?: '—' }}
                                    </span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Chiều cao / Cân nặng</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ $nhanVien->chieu_cao ? $nhanVien->chieu_cao . ' cm' : '—' }} / {{ $nhanVien->can_nang ? $nhanVien->can_nang . ' kg' : '—' }}
                                    </span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Bảo hiểm xã hội (BHXH)</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ $nhanVien->tham_gia_bhxh ? 'Đang tham gia (' . (optional($nhanVien->ngay_tham_gia_bhxh)->format('d/m/Y') ?? '') . ')' : 'Không tham gia' }}
                                    </span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Bảo hiểm thất nghiệp (BHTN)</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ $nhanVien->tham_gia_bhtn ? 'Đang tham gia (' . (optional($nhanVien->ngay_tham_gia_bhtn)->format('d/m/Y') ?? '') . ')' : 'Không tham gia' }}
                                    </span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Bảo hiểm y tế (BHYT)</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">
                                        {{ $nhanVien->tham_gia_bhyt ? 'Đang tham gia (' . (optional($nhanVien->ngay_tham_gia_bhyt)->format('d/m/Y') ?? '') . ')' : 'Không tham gia' }}
                                    </span>
                                </div>
                                <div class="p-3 bg-surface rounded-lg border border-outline-variant/30">
                                    <span class="text-label-sm text-outline block">Ghi chú bổ sung</span>
                                    <span class="text-title-sm text-on-surface mt-1 block">{{ $nhanVien->thong_tin_khac ?: '—' }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- 09: LỊCH SỬ CÔNG TÁC & THAY ĐỔI HỒ SƠ (Hiển thị theo phân quyền) --}}
                    @if($canViewHistory)
                        <div class="accordion-item bg-surface-container-lowest rounded-xl border border-outline-variant/30 overflow-hidden transition-all shadow-xs">
                            <button aria-expanded="false" class="accordion-toggle w-full p-4.5 px-5 flex items-center justify-between hover:bg-surface-container-low/40 transition-colors text-left cursor-pointer" type="button">
                                <div class="flex items-center gap-3.5">
                                    <span class="w-8 h-8 rounded-lg bg-surface-container font-data-mono text-label-md text-primary font-bold flex items-center justify-center shrink-0">09</span>
                                    <div>
                                        <h4 class="text-title-md font-title-md text-on-surface flex items-center gap-2">
                                            Lịch sử công tác và thay đổi hồ sơ
                                            <span class="px-2 py-0.5 text-[11px] font-semibold text-primary bg-blue-50 rounded-full border border-blue-100">{{ $lichSuThayDois->count() }} bản ghi</span>
                                        </h4>
                                        <p class="text-label-sm font-label-sm text-outline mt-0.5">Nhật ký khởi tạo, điều chuyển phòng ban, bổ nhiệm và cập nhật hồ sơ...</p>
                                    </div>
                                </div>
                                <span class="material-symbols-outlined text-outline chevron-icon text-[22px] transition-transform duration-200">expand_more</span>
                            </button>

                            <div class="accordion-content hidden border-t border-outline-variant/20 p-5 bg-surface-container-lowest space-y-2.5">
                                @forelse($lichSuThayDois->take(8) as $ls)
                                    <div class="p-3 bg-surface rounded-lg border border-outline-variant/30 flex items-start justify-between gap-4">
                                        <div>
                                            <span class="px-2 py-0.5 rounded bg-secondary-fixed text-primary text-label-sm font-bold mr-2">{{ $ls->loai_thay_doi }}</span>
                                            <span class="text-body-sm text-on-surface">{{ $ls->noi_dung_thay_doi }}</span>
                                        </div>
                                        <span class="text-label-sm text-outline shrink-0">{{ optional($ls->thoi_gian)->format('d/m/Y H:i') }}</span>
                                    </div>
                                @empty
                                    <p class="text-body-sm text-outline">Chưa phát sinh lịch sử thay đổi cho hồ sơ này.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif
                </div>
            </section>

            {{-- CHÂN TRANG METADATA HỒ SƠ --}}
            <div class="p-4 rounded-xl bg-surface-container-low/60 border border-outline-variant/30 flex flex-wrap items-center justify-between gap-4 text-label-sm font-label-sm text-outline">
                <div class="flex items-center gap-4 flex-wrap">
                    <span class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">history</span>
                        Ngày tạo: <strong>{{ optional($nhanVien->ngay_tao)->format('d/m/Y H:i:s') ?? '—' }}</strong>
                    </span>
                    <span class="text-outline-variant">|</span>
                    <span class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[16px]">update</span>
                        Lần cập nhật cuối: <strong>{{ optional($nhanVien->ngay_cap_nhat)->format('d/m/Y H:i:s') ?? '—' }}</strong>
                    </span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[16px] text-emerald-600">verified_user</span>
                    <span>Phân quyền bảo mật theo vai trò: {{ $authRoleNames ?: 'Thành viên hệ thống' }}</span>
                </div>
            </div>
        </div>

        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const items = document.querySelectorAll('.accordion-item');
                const expandAllBtn = document.getElementById('btn-expand-all');
                const collapseAllBtn = document.getElementById('btn-collapse-all');

                items.forEach(item => {
                    const toggle = item.querySelector('.accordion-toggle');
                    const content = item.querySelector('.accordion-content');
                    const chevron = item.querySelector('.chevron-icon');

                    toggle?.addEventListener('click', () => {
                        const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
                        content?.classList.toggle('hidden', isExpanded);
                        toggle.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                        chevron?.classList.toggle('rotate-180', !isExpanded);
                    });
                });

                expandAllBtn?.addEventListener('click', () => {
                    items.forEach(item => {
                        item.querySelector('.accordion-content')?.classList.remove('hidden');
                        item.querySelector('.accordion-toggle')?.setAttribute('aria-expanded', 'true');
                        item.querySelector('.chevron-icon')?.classList.add('rotate-180');
                    });
                });

                collapseAllBtn?.addEventListener('click', () => {
                    items.forEach(item => {
                        item.querySelector('.accordion-content')?.classList.add('hidden');
                        item.querySelector('.accordion-toggle')?.setAttribute('aria-expanded', 'false');
                        item.querySelector('.chevron-icon')?.classList.remove('rotate-180');
                    });
                });
            });
        </script>
    </div>
@endsection
