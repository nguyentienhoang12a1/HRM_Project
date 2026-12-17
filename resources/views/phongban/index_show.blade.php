{{--
    Giao diện Hồ sơ Chi tiết Phòng ban Doanh nghiệp.
    Hiển thị thông tin hành chính, lãnh đạo phụ trách và cơ cấu phân bổ vị trí công việc.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/phongban/index_show.css')
@endpush

@section('content')
    @php
        $tenPhong = $phongBan->ten_phong_ban ?? 'Phòng ban';
        $maPhong = $phongBan->ma_phong_ban ?? $maPhongBan;

        $isActive = in_array((string)($phongBan->trang_thai ?? '1'), ['1', 'Đang hoạt động', 'ACTIVE'], true);
        $tenTrangThai = $isActive ? 'Đang hoạt động' : 'Tạm đóng';

        // Mã viết tắt gọn 2-3 ký tự cho logo badge
        $tenKhongTienTo = trim(preg_replace('/^Phòng\s+/iu', '', $tenPhong));
        $tuList = preg_split('/\s+/', $tenKhongTienTo);
        $maVietTat = collect($tuList)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
        if (mb_strlen($maVietTat) > 3) {
            $maVietTat = mb_substr($maVietTat, 0, 3);
        }

        // Danh sách nhân viên thực tế của phòng ban
        $dsNhanVien = $phongBan ? $phongBan->phongBanNhanVien : collect();
        $tongNhanSu = $dsNhanVien->count();

        // Tìm Trưởng phòng
        $truongPhong = $phongBan?->truongPhong;
        if (!$truongPhong) {
            $truongPhong = $dsNhanVien->first(function ($nv) {
                $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                return str_contains($cv, 'trưởng phòng');
            });
        }

        // Tìm Phó phòng / Giám đốc phụ trách
        $lanhDaoKhac = $dsNhanVien->filter(function ($nv) use ($truongPhong) {
            if ($truongPhong && $nv->ma_nhan_vien === $truongPhong->ma_nhan_vien) {
                return false;
            }
            $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
            return str_contains($cv, 'giám đốc') || str_contains($cv, 'phó phòng');
        });

        // Thống kê phân bổ theo chức vụ thực tế
        $thongKeChucVu = $dsNhanVien->groupBy(function ($nv) {
            return $nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? 'Nhân viên';
        })->map->count();

        // Thống kê theo vị trí công việc thực tế
        $thongKeViTri = $dsNhanVien->groupBy(function ($nv) {
            return $nv->viTriCongViec->ten_vi_tri
                ?? $nv->viTriCongViec->ten_vi_tri_cong_viec
                ?? 'Chuyên viên nghiệp vụ';
        })->map->count();
    @endphp

    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">

            <!-- THÔNG BÁO KẾT QUẢ THAO TÁC -->
            @if(session('success'))
                <div style="padding: 14px 18px; border-radius: 14px; background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; display: flex; align-items: center; justify-content: space-between; font-size: 13.5px; font-weight: 600;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #166534; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                    </button>
                </div>
            @endif

            @if($errors->any())
                <div style="padding: 14px 18px; border-radius: 14px; background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; display: flex; align-items: center; justify-content: space-between; font-size: 13.5px; font-weight: 600;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()" style="background: none; border: none; color: #991b1b; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                    </button>
                </div>
            @endif

            @if(!empty($missingFields))
                <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm flex items-start gap-2.5">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    <div>
                        <strong>Thông tin phòng ban chưa được cập nhật đầy đủ:</strong>
                        Còn thiếu: {{ implode(', ', $missingFields) }}.
                    </div>
                </div>
            @endif

            <!-- BREADCRUMB & QUICK ACTIONS -->
            <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-space-sm">
                <nav class="flex items-center gap-1.5 text-body-sm text-outline flex-wrap">
                    <a href="{{ route('phong_ban.index') }}"
                        class="hover:text-primary transition-colors inline-flex items-center gap-1 whitespace-nowrap">
                        <span class="material-symbols-outlined text-[18px]">domain</span>
                        <span>Cơ cấu tổ chức</span>
                    </a>
                    <span>/</span>
                    <a href="{{ route('phong_ban.index') }}"
                        class="hover:text-primary transition-colors whitespace-nowrap">
                        Danh sách phòng ban 
                    </a>
                    <span>/</span>
                    <span class="text-on-surface font-semibold whitespace-nowrap">
                        Chi tiết {{ $tenPhong }} ({{ $maPhong }})
                    </span>
                </nav>

                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; flex-shrink: 0;">
                    <a href="{{ route('phong_ban.index') }}"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #f1f5f9; color: #0f294a; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
                        <span>Quay lại danh sách</span>
                    </a>

                    @if($canManageDepartments)
                        <!-- Nút Sửa thông tin phòng ban -->
                        <button type="button" onclick="openEditDeptModal()"
                            style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">edit_square</span>
                            <span>Sửa thông tin</span>
                        </button>

                        <!-- Nút Tạm đóng / Mở lại phòng ban -->
                        <form method="POST" action="{{ route('phong_ban.update', ['ma_phong_ban' => $maPhong]) }}"
                            onsubmit="return confirm('{{ $isActive ? 'Xác nhận tạm đóng ' . $tenPhong . '?' : 'Xác nhận kích hoạt hoạt động lại cho ' . $tenPhong . '?' }}')"
                            style="margin: 0;">
                            @csrf
                            @method('PUT')
                            <input type="hidden" name="ten_phong_ban" value="{{ $tenPhong }}">
                            <input type="hidden" name="mo_ta" value="{{ $phongBan->mo_ta ?? '' }}">
                            <input type="hidden" name="trang_thai" value="{{ $isActive ? 0 : 1 }}">

                            @if($isActive)
                                <button type="submit"
                                    style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">pause_circle</span>
                                    <span>Tạm đóng phòng</span>
                                </button>
                            @else
                                <button type="submit"
                                    style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; font-size: 13px; font-weight: 700; cursor: pointer; white-space: nowrap;">
                                    <span class="material-symbols-outlined" style="font-size: 18px;">play_circle</span>
                                    <span>Mở lại hoạt động</span>
                                </button>
                            @endif
                        </form>
                    @endif

                    <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $maPhong]) }}"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; background-color: #0f294a; color: #ffffff; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">groups</span>
                        <span>Danh sách nhân viên </span>
                    </a>
                </div>
            </div>

            <!-- TOP HERO DEPARTMENT DOSSIER -->
            <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col xl:flex-row xl:items-center justify-between gap-space-lg relative overflow-hidden">
                <div class="absolute -right-20 -top-20 w-80 h-80 rounded-full bg-secondary-container/10 blur-3xl pointer-events-none"></div>

                <div class="flex items-start sm:items-center gap-space-md z-10 min-w-0">
                    <div class="w-16 h-16 shrink-0 rounded-2xl bg-tertiary-fixed text-tertiary flex items-center justify-center font-extrabold text-xl tracking-tight shadow-xs">
                        {{ $maVietTat ?: 'PB' }}
                    </div>

                    <div class="flex flex-col gap-1.5 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            <span class="px-2.5 py-0.5 rounded-md bg-primary-fixed text-primary font-mono text-[12px] font-bold uppercase tracking-wider whitespace-nowrap">
                                MÃ: {{ $maPhong }}
                            </span>
                            <span style="display: inline-flex; align-items: center; gap: 6px; padding: 2px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; background-color: {{ $isActive ? '#dcfce7' : '#fef3c7' }}; color: {{ $isActive ? '#15803d' : '#b45309' }}; white-space: nowrap;">
                                <span style="width: 7px; height: 7px; border-radius: 50%; background-color: {{ $isActive ? '#16a34a' : '#d97706' }};"></span>
                                <span>{{ $tenTrangThai }}</span>
                            </span>
                            <span class="font-body-sm text-outline whitespace-nowrap">
                                 • Hồ sơ đơn vị
                            </span>
                        </div>

                        <h1 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight">
                            {{ $tenPhong }}
                        </h1>

                        <p class="font-body-sm text-body-sm text-on-surface-variant max-w-3xl leading-relaxed">
                            {{ $phongBan->mo_ta ?? 'Chịu trách nhiệm thực hiện các nhiệm vụ chuyên môn, vận hành hoạt động và quản lý nhân sự trực thuộc đơn vị.' }}
                        </p>
                    </div>
                </div>

                <!-- Quick Metrics Strip -->
                <div class="grid grid-cols-2 gap-3 z-10 shrink-0 self-stretch xl:self-center">
                    <div class="px-5 py-3.5 rounded-2xl bg-surface-container-low border border-surface-container flex flex-col items-center justify-center text-center min-w-[130px]">
                        <span class="font-label-sm text-[11px] font-bold uppercase tracking-wider text-outline whitespace-nowrap">Quy mô</span>
                        <span class="font-headline-md text-headline-md text-primary font-extrabold mt-1">{{ $tongNhanSu }}</span>
                        <span class="font-label-sm text-[12px] text-secondary font-semibold mt-0.5 whitespace-nowrap">Nhân sự</span>
                    </div>
                    <div class="px-5 py-3.5 rounded-2xl bg-surface-container-low border border-surface-container flex flex-col items-center justify-center text-center min-w-[150px]">
                        <span class="font-label-sm text-[11px] font-bold uppercase tracking-wider text-outline whitespace-nowrap">Ngày thành lập</span>
                        <span class="font-headline-sm text-headline-sm text-tertiary font-extrabold mt-1 whitespace-nowrap">{{ optional($phongBan->ngay_thanh_lap)->format('d/m/Y') ?? 'Chưa cập nhật' }}</span>
                        <span class="font-label-sm text-[12px] text-outline mt-0.5 whitespace-nowrap">{{ $phongBan->donVi->ten_don_vi ?? 'Tập đoàn VNPT' }}</span>
                    </div>
                </div>
            </div>

            <!-- 2 COLUMNS LAYOUT: LEFT DETAILS & RIGHT HIERARCHY -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-space-lg">

                <!-- LEFT 7 COLS: THÔNG TIN HÀNH CHÍNH & BAN LÃNH ĐẠO -->
                <div class="lg:col-span-7 flex flex-col gap-space-lg">

                    <!-- CARD 1: THÔNG TIN HÀNH CHÍNH & MÔ TẢ NHIỆM VỤ -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[22px]">assignment</span>
                                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Chức năng &amp; Nhiệm vụ cốt lõi</h2>
                            </div>
                            @if($canManageDepartments)
                                <button type="button" onclick="openEditDeptModal()"
                                    class="text-xs font-bold text-primary hover:underline cursor-pointer">
                                    Chỉnh sửa nội dung
                                </button>
                            @endif
                        </div>

                        <div class="p-space-md rounded-xl bg-surface-container-low flex items-start gap-3">
                            <span class="material-symbols-outlined text-secondary text-[22px] mt-0.5 shrink-0">description</span>
                            <div class="flex flex-col">
                                <span class="font-body-md-bold text-body-md-bold text-on-surface">Phạm vi hoạt động &amp; Trách nhiệm</span>
                                <p class="font-body-sm text-body-sm text-on-surface-variant mt-1 leading-relaxed">
                                    {{ $phongBan->mo_ta ?? 'Tổ chức triển khai kế hoạch công tác, phối hợp với các phòng ban liên quan và báo cáo định kỳ lên Ban Giám đốc.' }}
                                </p>
                            </div>
                        </div>

                        <!-- Bảng thông tin định danh -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between gap-2">
                                <span class="text-outline font-body-sm text-body-sm whitespace-nowrap">Mã phòng ban:</span>
                                <span class="font-mono font-body-md-bold text-primary">{{ $maPhong }}</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between gap-2">
                                <span class="text-outline font-body-sm text-body-sm whitespace-nowrap">Tổng biên chế hiện tại:</span>
                                <span class="font-body-md-bold text-on-surface">{{ $tongNhanSu }} nhân sự</span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between gap-2">
                                <span class="text-outline font-body-sm text-body-sm whitespace-nowrap">Trạng thái vận hành:</span>
                                <span class="font-body-md-bold" style="color: {{ $isActive ? '#15803d' : '#b45309' }};">
                                    {{ $tenTrangThai }}
                                </span>
                            </div>
                            <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between gap-2">
                                <span class="text-outline font-body-sm text-body-sm whitespace-nowrap">Đầu mối quản lý:</span>
                                <span class="font-body-md-bold text-on-surface truncate">{{ $truongPhong->ho_va_ten ?? 'Chưa bổ nhiệm' }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 2: LÃNH ĐẠO PHỤ TRÁCH PHÒNG -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-secondary text-[22px]">badge</span>
                                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Lãnh đạo phụ trách phòng</h2>
                            </div>
                            <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $maPhong]) }}"
                                class="font-label-sm text-label-sm text-secondary hover:underline font-semibold">
                                Thay đổi / Bổ nhiệm →
                            </a>
                        </div>

                        @if($truongPhong)
                            @php
                                $tpParts = preg_split('/\s+/', trim($truongPhong->ho_va_ten));
                                $tpInitials = count($tpParts) >= 2
                                    ? mb_substr($tpParts[0], 0, 1) . mb_substr(end($tpParts), 0, 1)
                                    : mb_substr($truongPhong->ho_va_ten, 0, 2);
                            @endphp
                            <div class="p-space-md rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3"
                                style="background-color: #fffbeb; border: 1px solid #fde68a; border-left: 4px solid #f59e0b;">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 shrink-0 rounded-xl flex items-center justify-center font-bold text-base shadow-xs"
                                        style="background-color: #f59e0b; color: #ffffff;">
                                        {{ mb_strtoupper($tpInitials) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-headline-sm text-headline-sm font-bold" style="color: #78350f;">
                                                {{ $truongPhong->ho_va_ten }}
                                            </span>
                                            <span class="px-2.5 py-0.5 rounded-md font-label-sm text-[11px] font-bold uppercase"
                                                style="background-color: #f59e0b; color: #ffffff;">
                                                Trưởng phòng
                                            </span>
                                        </div>
                                        <span class="font-body-sm text-body-sm text-outline mt-0.5">
                                            Mã NV: <strong>{{ $truongPhong->ma_nhan_vien }}</strong>
                                            • Vị trí: {{ $truongPhong->viTriCongViec->ten_vi_tri ?? 'Trưởng phòng' }}
                                        </span>
                                        <span class="font-body-sm text-body-sm text-on-surface-variant flex items-center gap-3 flex-wrap mt-1">
                                            <span class="inline-flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[15px] text-secondary">mail</span>
                                                {{ $truongPhong->email ?? 'Chưa cập nhật' }}
                                            </span>
                                            <span class="inline-flex items-center gap-1">
                                                <span class="material-symbols-outlined text-[15px] text-secondary">phone</span>
                                                {{ $truongPhong->so_di_dong ?? 'Chưa cập nhật' }}
                                            </span>
                                        </span>
                                    </div>
                                </div>
                                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-900 font-label-sm text-label-sm font-bold self-start sm:self-center whitespace-nowrap">
                                    Quản lý trực tiếp
                                </span>
                            </div>
                        @else
                            <div class="p-space-md rounded-xl bg-surface-container-low text-outline font-body-sm flex items-center justify-between">
                                <span>Phòng ban hiện chưa bổ nhiệm Trưởng phòng.</span>
                                <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $maPhong]) }}"
                                    class="px-3 py-1.5 rounded-lg bg-amber-100 text-amber-900 font-semibold text-xs">
                                    Bổ nhiệm ngay
                                </a>
                            </div>
                        @endif

                        @foreach($lanhDaoKhac as $ld)
                            @php
                                $ldParts = preg_split('/\s+/', trim($ld->ho_va_ten));
                                $ldInitials = count($ldParts) >= 2
                                    ? mb_substr($ldParts[0], 0, 1) . mb_substr(end($ldParts), 0, 1)
                                    : mb_substr($ld->ho_va_ten, 0, 2);
                            @endphp
                            <div class="p-space-md rounded-xl bg-surface-container-low flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div class="flex items-center gap-3.5">
                                    <div class="w-12 h-12 shrink-0 rounded-xl bg-indigo-600 text-white flex items-center justify-center font-bold text-base shadow-xs">
                                        {{ mb_strtoupper($ldInitials) }}
                                    </div>
                                    <div class="flex flex-col">
                                        <div class="flex items-center gap-2 flex-wrap">
                                            <span class="font-headline-sm text-headline-sm text-on-surface font-bold">
                                                {{ $ld->ho_va_ten }}
                                            </span>
                                            <span class="px-2.5 py-0.5 rounded-md bg-indigo-100 text-indigo-900 font-label-sm text-[11px] font-bold uppercase">
                                                {{ $ld->chucVu->ten_chuc_vu ?? 'Quản lý' }}
                                            </span>
                                        </div>
                                        <span class="font-body-sm text-body-sm text-outline mt-0.5">
                                            Mã NV: <strong>{{ $ld->ma_nhan_vien }}</strong>
                                            • {{ $ld->email ?? '' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                </div>

                <!-- RIGHT 5 COLS: VỊ TRÍ CÔNG VIỆC & PHÂN BỔ CHỨC VỤ THỰC TẾ -->
                <div class="lg:col-span-5 flex flex-col gap-space-lg">

                    <!-- CARD 3: VỊ TRÍ CÔNG VIỆC TRỰC THUỘC -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[22px]">work</span>
                                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Vị trí công việc</h2>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full bg-secondary-fixed text-on-secondary-fixed font-label-sm text-label-sm font-semibold">
                                {{ $thongKeViTri->count() }} nhóm vị trí
                            </span>
                        </div>

                        <div class="flex flex-col gap-2.5">
                            @forelse($thongKeViTri as $tenViTri => $soLuong)
                                <div class="p-3.5 rounded-xl bg-surface-container-low flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <div class="w-10 h-10 shrink-0 rounded-lg bg-surface-container-lowest flex items-center justify-center text-primary shadow-2xs">
                                            <span class="material-symbols-outlined text-[20px]">badge</span>
                                        </div>
                                        <div class="flex flex-col min-w-0">
                                            <span class="font-body-md-bold text-body-md-bold text-on-surface truncate">
                                                {{ $tenViTri }}
                                            </span>
                                            <span class="font-body-sm text-[12px] text-outline">
                                                Biên chế hiện tại: {{ $soLuong }} nhân sự
                                            </span>
                                        </div>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm font-bold whitespace-nowrap shrink-0">
                                        {{ $soLuong }} NV
                                    </span>
                                </div>
                            @empty
                                <div class="py-6 text-center text-outline font-body-sm">
                                    Chưa có dữ liệu vị trí công việc trong phòng này.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <!-- CARD 4: PHÂN BỔ THEO CHỨC VỤ -->
                    <div class="bg-surface-container-lowest p-space-lg rounded-2xl shadow-sm border border-surface-container-low flex flex-col gap-space-md">
                        <div class="flex items-center justify-between pb-space-xs border-b border-surface-container-low">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-tertiary text-[22px]">stairs</span>
                                <h2 class="font-headline-md text-headline-md text-on-surface font-bold">Phân bổ theo Chức vụ</h2>
                            </div>
                            <span class="font-label-sm text-label-sm text-outline font-semibold">Tổng: {{ $tongNhanSu }} NV</span>
                        </div>

                        <div class="flex flex-col gap-3">
                            @forelse($thongKeChucVu as $tenCv => $slCv)
                                @php
                                    $tyLe = $tongNhanSu > 0 ? round(($slCv / $tongNhanSu) * 100, 1) : 0;
                                @endphp
                                <div>
                                    <div class="flex justify-between font-label-md text-label-md mb-1">
                                        <span class="text-on-surface font-semibold">{{ $tenCv }}</span>
                                        <span class="text-primary font-bold">{{ $slCv }} người ({{ $tyLe }}%)</span>
                                    </div>
                                    <div class="w-full bg-surface-container h-2 rounded-full overflow-hidden">
                                        <div class="bg-primary h-full rounded-full" style="width: {{ max($tyLe, 3) }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <div class="py-4 text-center text-outline font-body-sm">
                                    Chưa có nhân sự trong phòng ban.
                                </div>
                            @endforelse
                        </div>

                        <div class="pt-2">
                            <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $maPhong]) }}"
                                class="w-full py-2.5 px-space-md rounded-xl bg-primary text-on-primary hover:bg-primary-container font-label-md text-label-md font-semibold flex items-center justify-center gap-2 transition-colors shadow-xs">
                                <span class="material-symbols-outlined text-[18px]">groups</span>
                                <span>Quản lý danh sách nhân viên ({{ $tongNhanSu }})</span>
                            </a>
                        </div>
                    </div>

                </div>
            </div>

        </div>
    </div>

    <!-- MODAL CHỈNH SỬA THÔNG TIN & TRẠNG THÁI PHÒNG BAN -->
    <div id="modalEditDeptShow" class="fixed inset-0 hidden items-center justify-center"
        style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(15, 23, 42, 0.6); padding: 16px;">
        <div class="bg-white rounded-2xl shadow-2xl w-full" style="max-width: 520px; overflow: hidden;">
            <div style="padding: 18px 22px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background-color: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">edit_square</span>
                    </div>
                    <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0f294a;">Chỉnh sửa thông tin Phòng ban</h3>
                </div>
                <button type="button" onclick="closeEditDeptModal()" style="background: none; border: none; color: #64748b; cursor: pointer;">
                    <span class="material-symbols-outlined" style="font-size: 22px;">close</span>
                </button>
            </div>

            <form method="POST" action="{{ route('phong_ban.update', ['ma_phong_ban' => $maPhong]) }}"
                style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
                @csrf
                @method('PUT')

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Mã phòng ban
                    </label>
                    <input type="text" value="{{ $maPhong }}" disabled
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #e2e8f0; background-color: #f8fafc; color: #64748b; font-size: 13.5px; font-family: monospace;" />
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Tên phòng ban <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="ten_phong_ban" value="{{ $tenPhong }}" required
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px;" />
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Trạng thái hoạt động
                    </label>
                    <select name="trang_thai" style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px;">
                        <option value="1" {{ $isActive ? 'selected' : '' }}>Đang hoạt động</option>
                        <option value="0" {{ !$isActive ? 'selected' : '' }}>Tạm đóng phòng</option>
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Mô tả chức năng, nhiệm vụ
                    </label>
                    <textarea name="mo_ta" rows="4"
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px; resize: vertical;">{{ $phongBan->mo_ta ?? '' }}</textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                    <button type="button" onclick="closeEditDeptModal()"
                        style="padding: 9px 16px; border-radius: 10px; background-color: #f1f5f9; color: #334155; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        Hủy
                    </button>
                    <button type="submit"
                        style="padding: 9px 18px; border-radius: 10px; background-color: #0f294a; color: #ffffff; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        Lưu thay đổi
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditDeptModal() {
            const modal = document.getElementById('modalEditDeptShow');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeEditDeptModal() {
            const modal = document.getElementById('modalEditDeptShow');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    </script>
@endsection