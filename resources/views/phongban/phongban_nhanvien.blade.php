@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/phongban/phongban_nhanvien.css')
@endpush

@section('content')
    @php
        $allowManage = !empty($canManageMembers);
        $allowViewDetail = !empty($canViewEmployeeDetail) || $allowManage;
        $showActionColumn = $allowManage || $allowViewDetail;
    @endphp

    <div class="max-w-[1440px] mx-auto p-space-lg">
        <div class="flex flex-col w-full gap-space-lg">

            <!-- THÔNG BÁO KẾT QUẢ THAO TÁC -->
            @if (session('success'))
                <div
                    style="padding: 14px 18px; border-radius: 14px; background-color: #dcfce7; color: #166534; border: 1px solid #bbf7d0; display: flex; align-items: center; justify-content: space-between; font-size: 13.5px; font-weight: 600;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">check_circle</span>
                        <span>{{ session('success') }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()"
                        style="background: none; border: none; color: #166534; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                    </button>
                </div>
            @endif

            @if ($errors->any())
                <div
                    style="padding: 14px 18px; border-radius: 14px; background-color: #fee2e2; color: #991b1b; border: 1px solid #fecaca; display: flex; align-items: center; justify-content: space-between; font-size: 13.5px; font-weight: 600;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">error</span>
                        <span>{{ $errors->first() }}</span>
                    </div>
                    <button type="button" onclick="this.parentElement.remove()"
                        style="background: none; border: none; color: #991b1b; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 18px;">close</span>
                    </button>
                </div>
            @endif

            <!-- THANH ĐIỀU HƯỚNG & HÀNH ĐỘNG ĐỒNG BỘ -->
            <div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px;">
                <nav
                    style="display: flex; align-items: center; gap: 6px; font-size: 13px; color: #64748b; flex-wrap: wrap;">
                    <a href="{{ route('phong_ban.index') }}"
                        style="display: inline-flex; align-items: center; gap: 4px; color: #64748b; text-decoration: none; white-space: nowrap;"
                        class="hover:text-primary transition-colors">
                        <span class="material-symbols-outlined" style="font-size: 18px;">domain</span>
                        <span>Cơ cấu tổ chức</span>
                    </a>
                    <span>/</span>
                    <a href="{{ route('phong_ban.index') }}"
                        style="color: #64748b; text-decoration: none; white-space: nowrap;"
                        class="hover:text-primary transition-colors">
                        Danh sách phòng ban
                    </a>
                    <span>/</span>
                    <span style="color: #0f294a; font-weight: 700; white-space: nowrap;">
                        Nhân sự {{ $phongBan->ten_phong_ban }} ({{ $phongBan->ma_phong_ban }})
                    </span>
                </nav>

                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap; flex-shrink: 0;">
                    <a href="{{ route('phong_ban.index') }}"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #f1f5f9; color: #0f294a; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; border: 1px solid #e2e8f0;"
                        class="hover:bg-surface-container-high transition-all">
                        <span class="material-symbols-outlined" style="font-size: 18px;">arrow_back</span>
                        <span>Quay lại danh sách</span>
                    </a>

                    <a href="{{ route('phong_ban.index_show', ['ma_phong_ban' => $phongBan->ma_phong_ban]) }}"
                        style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #eff6ff; color: #1d4ed8; font-size: 13px; font-weight: 700; text-decoration: none; white-space: nowrap; border: 1px solid #bfdbfe;"
                        class="hover:bg-blue-100 transition-all">
                        <span class="material-symbols-outlined" style="font-size: 18px;">info</span>
                        <span>Chi tiết phòng</span>
                    </a>

                    @if ($allowManage)
                        <button type="button" onclick="openBoNhiemModal()"
                            style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 14px; border-radius: 10px; background-color: #fffbeb; color: #b45309; font-size: 13px; font-weight: 700; border: 1px solid #fde68a; cursor: pointer; white-space: nowrap;"
                            class="hover:bg-amber-100 transition-all">
                            <span class="material-symbols-outlined" style="font-size: 18px;">workspace_premium</span>
                            <span>Bổ nhiệm Trưởng phòng</span>
                        </button>

                        <button type="button" onclick="openThemNhanVienModal()"
                            style="display: inline-flex; align-items: center; gap: 6px; padding: 8px 16px; border-radius: 10px; background-color: #0f294a; color: #ffffff; font-size: 13px; font-weight: 700; border: none; cursor: pointer; white-space: nowrap;"
                            class="hover:bg-primary-container transition-all">
                            <span class="material-symbols-outlined" style="font-size: 18px;">person_add</span>
                            <span>Thêm nhân viên</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- BANNER THÔNG TIN PHÒNG BAN & CHỌN CHUYỂN PHÒNG NHANH -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                style="padding: 20px 24px; border: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">

                <div style="display: flex; align-items: center; gap: 16px; min-width: 0;">
                    <div
                        style="width: 54px; height: 54px; flex-shrink: 0; border-radius: 16px; background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%); color: #ffffff; display: flex; align-items: center; justify-content: center;">
                        <span class="material-symbols-outlined" style="font-size: 26px;">groups</span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 3px;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span class="font-mono"
                                style="font-size: 12px; font-weight: 700; color: #475569; background-color: #f1f5f9; padding: 2px 8px; border-radius: 6px;">
                                {{ $phongBan->ma_phong_ban }}
                            </span>
                        </div>

                        <h1 class="font-headline-lg text-headline-lg text-primary font-bold" style="margin: 0;">
                            Danh sách Nhân viên — {{ $phongBan->ten_phong_ban }}
                        </h1>

                        <p class="font-body-sm text-body-sm text-on-surface-variant" style="margin: 0;">
                            {{ $allowManage ? 'Quản lý biên chế trực thuộc, phân công chức vụ và điều chuyển nhân sự phòng ban.' : 'Danh sách cán bộ nhân viên đang công tác tại đơn vị.' }}
                        </p>
                    </div>
                </div>

                @if ($danhSachPhongBan->count() > 1)
                    <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                        <label style="font-size: 12.5px; font-weight: 700; color: #64748b; white-space: nowrap;">
                            Chuyển phòng:
                        </label>
                        <select onchange="if(this.value) window.location.href=this.value"
                            style="padding: 9px 14px; border-radius: 11px; border: 1px solid #cbd5e1; background-color: #f8fafc; color: #0f294a; font-size: 13px; font-weight: 700; cursor: pointer;">
                            @foreach ($danhSachPhongBan as $pbItem)
                                <option
                                    value="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $pbItem->ma_phong_ban]) }}"
                                    {{ $pbItem->ma_phong_ban === $phongBan->ma_phong_ban ? 'selected' : '' }}>
                                    {{ $pbItem->ten_phong_ban }} ({{ $pbItem->ma_phong_ban }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif
            </div>

            <!-- 4 THẺ KPI THỐNG KÊ NHÂN SỰ PHÒNG -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px;">
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 18px 20px; border: 1px solid #e2e8f0; border-top: 3px solid #0f294a;">
                    <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #64748b;">Tổng nhân sự
                        phòng</span>
                    <div style="font-size: 28px; font-weight: 800; color: #0f294a; margin-top: 6px;">
                        {{ $thongKe['tong'] ?? $nhanViens->total() }}</div>
                    <span style="font-size: 12px; color: #64748b;">Biên chế hiện tại</span>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 18px 20px; border: 1px solid #e2e8f0; border-top: 3px solid #16a34a;">
                    <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #64748b;">Đang làm
                        việc</span>
                    <div style="font-size: 28px; font-weight: 800; color: #15803d; margin-top: 6px;">
                        {{ $thongKe['chinhThuc'] ?? 0 }}</div>
                    <span style="font-size: 12px; color: #15803d; font-weight: 600;">Nhân sự chính thức</span>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 18px 20px; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7;">
                    <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #64748b;">Thử
                        việc</span>
                    <div style="font-size: 28px; font-weight: 800; color: #0369a1; margin-top: 6px;">
                        {{ $thongKe['thuViec'] ?? 0 }}</div>
                    <span style="font-size: 12px; color: #0369a1; font-weight: 600;">Đang trong kỳ đánh giá</span>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 18px 20px; border: 1px solid #e2e8f0; border-top: 3px solid #d97706;">
                    <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: #64748b;">Nghỉ phép /
                        Tạm vắng</span>
                    <div style="font-size: 28px; font-weight: 800; color: #b45309; margin-top: 6px;">
                        {{ $thongKe['nghiPhep'] ?? 0 }}</div>
                    <span style="font-size: 12px; color: #b45309; font-weight: 600;">Theo dõi chấm công</span>
                </div>
            </div>

            <!-- KHUNG TRƯỞNG PHÒNG ĐƯƠNG NHIỆM -->
            <div
                style="padding: 16px 20px; border-radius: 16px; background-color: {{ $truongPhongHienTai ? '#fffbeb' : '#f8fafc' }}; border: 1px solid {{ $truongPhongHienTai ? '#fde68a' : '#e2e8f0' }}; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div
                        style="width: 44px; height: 44px; border-radius: 12px; background-color: {{ $truongPhongHienTai ? '#f59e0b' : '#cbd5e1' }}; color: #ffffff; display: flex; align-items: center; justify-content: center;">
                        <span class="material-symbols-outlined" style="font-size: 24px;">stars</span>
                    </div>
                    <div>
                        <span
                            style="font-size: 11.5px; font-weight: 700; text-transform: uppercase; color: {{ $truongPhongHienTai ? '#b45309' : '#64748b' }};">
                            Trưởng phòng phụ trách đơn vị
                        </span>
                        @if ($truongPhongHienTai)
                            <div style="font-size: 15px; font-weight: 800; color: #78350f; margin-top: 2px;">
                                {{ $truongPhongHienTai->ho_va_ten }}
                                <span
                                    style="font-size: 12.5px; font-weight: 600; color: #b45309;">({{ $truongPhongHienTai->ma_nhan_vien }})</span>
                            </div>
                        @else
                            <div style="font-size: 14px; font-style: italic; color: #64748b; margin-top: 2px;">
                                Đơn vị này hiện chưa bổ nhiệm Trưởng phòng
                            </div>
                        @endif
                    </div>
                </div>

                @if ($allowManage)
                    <button type="button" onclick="openBoNhiemModal()"
                        style="padding: 8px 14px; border-radius: 10px; background-color: #ffffff; color: #b45309; border: 1px solid #fcd34d; font-size: 12.5px; font-weight: 700; cursor: pointer;">
                        {{ $truongPhongHienTai ? 'Thay đổi Trưởng phòng' : 'Bổ nhiệm ngay' }}
                    </button>
                @endif
            </div>

            <!-- THANH TÌM KIẾM & LỌC TRẠNG THÁI -->
            <form method="GET" action="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $phongBan->ma_phong_ban]) }}"
                class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm border border-surface-container-low flex flex-col md:flex-row items-stretch md:items-center justify-between gap-3">

                <div class="relative flex-1">
                    <span
                        class="material-symbols-outlined absolute left-3.5 top-2.5 text-outline text-[20px]">search</span>
                    <input type="text" name="keyword" value="{{ request('keyword') }}"
                        placeholder="Tìm theo mã NV, họ tên, SĐT, email..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/30" />
                </div>

                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                    @if (isset($chucVus) && $chucVus->isNotEmpty())
                        <select name="ma_chuc_vu"
                            style="padding: 8px 14px; border-radius: 11px; border: 1px solid #cbd5e1; background-color: #ffffff; font-size: 13px; font-weight: 600; color: #334155;">
                            <option value="ALL" {{ request('ma_chuc_vu', 'ALL') === 'ALL' ? 'selected' : '' }}>Tất cả
                                chức vụ</option>
                            @foreach ($chucVus as $cv)
                                <option value="{{ $cv->ma_chuc_vu }}"
                                    {{ request('ma_chuc_vu') === $cv->ma_chuc_vu ? 'selected' : '' }}>
                                    {{ $cv->ten_chuc_vu }}
                                </option>
                            @endforeach
                        </select>
                    @endif

                    <select name="trang_thai"
                        style="padding: 8px 14px; border-radius: 11px; border: 1px solid #cbd5e1; background-color: #ffffff; font-size: 13px; font-weight: 600; color: #334155;">
                        <option value="ALL" {{ request('trang_thai', 'ALL') === 'ALL' ? 'selected' : '' }}>Tất cả trạng
                            thái</option>
                        <option value="Đang làm việc" {{ request('trang_thai') === 'Đang làm việc' ? 'selected' : '' }}>
                            Đang làm việc</option>
                        <option value="Thử việc" {{ request('trang_thai') === 'Thử việc' ? 'selected' : '' }}>Thử việc
                        </option>
                        <option value="Nghỉ phép" {{ request('trang_thai') === 'Nghỉ phép' ? 'selected' : '' }}>Nghỉ phép
                        </option>
                    </select>

                    <button type="submit"
                        style="padding: 8px 18px; border-radius: 11px; background-color: #0f294a; color: #ffffff; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        Tìm kiếm
                    </button>

                    <span style="font-size: 12.5px; color: #64748b; white-space: nowrap;">
                        Hiển thị <strong>{{ $nhanViens->count() }}</strong> / {{ $nhanViens->total() }} nhân sự
                    </span>

                    @if (request()->filled('keyword') ||
                            (request()->filled('trang_thai') && request('trang_thai') !== 'ALL') ||
                            (request()->filled('ma_chuc_vu') && request('ma_chuc_vu') !== 'ALL'))
                        <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $phongBan->ma_phong_ban]) }}"
                            style="font-size: 12.5px; color: #1d4ed8; font-weight: 700; text-decoration: none; white-space: nowrap;">
                            Đặt lại lọc
                        </a>
                    @endif
                </div>
            </form>

            <!-- BẢNG DANH SÁCH NHÂN VIÊN PHÒNG BAN -->
            <div
                class="bg-surface-container-lowest rounded-2xl shadow-sm border border-surface-container-low overflow-hidden">
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left;">
                        <thead>
                            <tr
                                style="background-color: #f8fafc; border-bottom: 1px solid #e2e8f0; font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">
                                <th style="padding: 14px 20px;">Mã NV &amp; Họ và tên</th>
                                <th style="padding: 14px 16px;">Chức vụ</th>
                                <th style="padding: 14px 16px;">Vị trí công việc</th>
                                <th style="padding: 14px 16px;">Số điện thoại</th>
                                <th style="padding: 14px 16px;">Email doanh nghiệp</th>
                                <th style="padding: 14px 16px;">Trạng thái</th>
                                @if ($showActionColumn)
                                    <th style="padding: 14px 20px; text-align: right;">Thao tác</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($nhanViens as $nv)
                                @php
                                    $tenChucVu = $nv->chucVu->ten_chuc_vu ?? ($nv->chuc_danh_dam_nhiem ?? 'Nhân viên');
                                    $isTruongPhong =
                                        ($truongPhongHienTai &&
                                            $nv->ma_nhan_vien === $truongPhongHienTai->ma_nhan_vien) ||
                                        str_contains(mb_strtolower($tenChucVu), 'trưởng phòng');
                                    $isGiamDoc = str_contains(mb_strtolower($tenChucVu), 'giám đốc');

                                    $parts = preg_split('/\s+/', trim($nv->ho_va_ten));
                                    $initials =
                                        count($parts) >= 2
                                            ? mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1)
                                            : mb_substr($nv->ho_va_ten, 0, 2);

                                    $trangThaiNv = $nv->trang_thai_nhan_vien ?? 'Đang làm việc';
                                    $isWorking = in_array(
                                        $trangThaiNv,
                                        ['Đang làm việc', 'Chính thức', 'ACTIVE'],
                                        true,
                                    );
                                @endphp

                                <tr
                                    style="border-bottom: 1px solid #f1f5f9; background-color: {{ $isTruongPhong ? '#fffbeb' : '#ffffff' }}; border-left: 4px solid {{ $isTruongPhong ? '#f59e0b' : ($isGiamDoc ? '#4f46e5' : 'transparent') }};">
                                    <!-- Cột 1: Avatar + Tên + Mã NV -->
                                    <td style="padding: 14px 20px;">
                                        <div style="display: flex; align-items: center; gap: 12px;">
                                            <div
                                                style="width: 40px; height: 40px; flex-shrink: 0; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 13px; background-color: {{ $isTruongPhong ? '#f59e0b' : ($isGiamDoc ? '#4f46e5' : '#0f294a') }}; color: #ffffff;">
                                                @if ($isTruongPhong)
                                                    <span class="material-symbols-outlined"
                                                        style="font-size: 20px;">stars</span>
                                                @else
                                                    {{ mb_strtoupper($initials) }}
                                                @endif
                                            </div>
                                            <div>
                                                <div
                                                    style="font-size: 13.5px; font-weight: 700; color: {{ $isTruongPhong ? '#78350f' : '#0f294a' }};">
                                                    {{ $nv->ho_va_ten }}
                                                </div>
                                                <div class="font-mono"
                                                    style="font-size: 11.5px; color: #64748b; margin-top: 1px;">
                                                    {{ $nv->ma_nhan_vien }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>

                                    <!-- Cột 2: Chức vụ -->
                                    <td style="padding: 14px 16px; white-space: nowrap;">
                                        @if ($isTruongPhong)
                                            <span
                                                style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 8px; background-color: #f59e0b; color: #ffffff; font-size: 12px; font-weight: 800;">
                                                <span class="material-symbols-outlined"
                                                    style="font-size: 15px;">workspace_premium</span>
                                                {{ $tenChucVu }}
                                            </span>
                                        @elseif($isGiamDoc)
                                            <span
                                                style="display: inline-flex; align-items: center; gap: 5px; padding: 4px 12px; border-radius: 8px; background-color: #eef2ff; color: #3730a3; border: 1px solid #c7d2fe; font-size: 12px; font-weight: 800;">
                                                <span class="material-symbols-outlined"
                                                    style="font-size: 15px;">verified_user</span>
                                                {{ $tenChucVu }}
                                            </span>
                                        @else
                                            <span
                                                style="display: inline-block; padding: 4px 11px; border-radius: 8px; background-color: #f1f5f9; color: #334155; font-size: 12px; font-weight: 700;">
                                                {{ $tenChucVu }}
                                            </span>
                                        @endif
                                    </td>

                                    <!-- Cột 3: Vị trí công việc -->
                                    <td style="padding: 14px 16px; font-size: 13px; color: #334155; font-weight: 500;">
                                        {{ $nv->viTriCongViec->ten_vi_tri ?? ($nv->viTriCongViec->ten_vi_tri_cong_viec ?? 'Chuyên viên nghiệp vụ') }}
                                    </td>

                                    <!-- Cột 4: Số điện thoại -->
                                    <td class="font-mono"
                                        style="padding: 14px 16px; font-size: 13px; color: #475569; white-space: nowrap;">
                                        {{ $nv->so_di_dong ?? '—' }}
                                    </td>

                                    <!-- Cột 5: Email -->
                                    <td style="padding: 14px 16px; font-size: 13px; color: #1d4ed8;">
                                        {{ $nv->email ?? '—' }}
                                    </td>

                                    <!-- Cột 6: Trạng thái -->
                                    <td style="padding: 14px 16px; white-space: nowrap;">
                                        <span
                                            style="display: inline-flex; align-items: center; gap: 6px; padding: 4px 11px; border-radius: 999px; font-size: 12px; font-weight: 700; background-color: {{ $isWorking ? '#dbeafe' : '#fef3c7' }}; color: {{ $isWorking ? '#1e40af' : '#b45309' }};">
                                            <span
                                                style="width: 6px; height: 6px; border-radius: 50%; background-color: {{ $isWorking ? '#2563eb' : '#d97706' }};"></span>
                                            {{ $trangThaiNv }}
                                        </span>
                                    </td>

                                    <!-- Cột 7: Thao tác (Chỉ hiển thị cho Admin / HR) -->
                                    @if ($showActionColumn)
                                        <td style="padding: 14px 20px; text-align: right; white-space: nowrap;">
                                            <div
                                                style="display: inline-flex; align-items: center; justify-content: flex-end; gap: 8px;">
                                                @if ($allowViewDetail)
                                                    <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nv->ma_nhan_vien]) }}"
                                                        style="display: inline-flex; align-items: center; gap: 4px; padding: 6px 11px; border-radius: 9px; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; font-size: 12px; font-weight: 700; text-decoration: none;"
                                                        title="Xem thông tin chi tiết nhân viên">
                                                        <span class="material-symbols-outlined"
                                                            style="font-size: 16px;">visibility</span>
                                                        <span>Xem thông tin</span>
                                                    </a>
                                                @endif

                                                @if ($allowManage)
                                                    <form method="POST"
                                                        action="{{ route('phong_ban.xoa_nhan_vien', ['ma_phong_ban' => $phongBan->ma_phong_ban, 'ma_nhan_vien' => $nv->ma_nhan_vien]) }}"
                                                        onsubmit="return confirm('Gỡ {{ $nv->ho_va_ten }} khỏi {{ $phongBan->ten_phong_ban }}?')"
                                                        style="margin: 0;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit"
                                                            style="width: 34px; height: 34px; border-radius: 9px; background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;"
                                                            title="Gỡ khỏi phòng ban">
                                                            <span class="material-symbols-outlined"
                                                                style="font-size: 18px;">person_remove</span>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $showActionColumn ? 7 : 6 }}"
                                        style="padding: 36px 20px; text-align: center; color: #64748b; font-size: 14px;">
                                        @if (($thongKe['tong'] ?? 0) === 0)
                                            Phòng ban hiện chưa có nhân viên (E2).
                                        @else
                                            Không có nhân viên phù hợp với điều kiện tìm kiếm (E3).
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($nhanViens->hasPages())
                    <div style="padding: 14px 20px; border-top: 1px solid #f1f5f9;">
                        {{ $nhanViens->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>

    <!-- CÁC MODAL QUẢN TRỊ (Chỉ render khi có quyền quản trị) -->
    @if ($allowManage)
        <!-- MODAL 1: BỔ NHIỆM TRƯỞNG PHÒNG -->
        <div id="modalBoNhiemTruongPhong" class="fixed inset-0 hidden items-center justify-center"
            style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(15, 23, 42, 0.6); padding: 16px;">
            <div class="bg-white rounded-2xl shadow-2xl w-full" style="max-width: 480px; overflow: hidden;">
                <div
                    style="padding: 18px 22px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div
                            style="width: 38px; height: 38px; border-radius: 10px; background-color: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">workspace_premium</span>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #0f294a;">Bổ nhiệm Trưởng phòng
                            </h3>
                            <p style="margin: 0; font-size: 12px; color: #64748b;">{{ $phongBan->ten_phong_ban }}</p>
                        </div>
                    </div>
                    <button type="button" onclick="closeBoNhiemModal()"
                        style="background: none; border: none; color: #64748b; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 22px;">close</span>
                    </button>
                </div>

                <form method="POST"
                    action="{{ route('phong_ban.bo_nhiem_truong_phong', ['ma_phong_ban' => $phongBan->ma_phong_ban]) }}"
                    style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
                    @csrf
                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 6px;">
                            Chọn nhân sự đảm nhiệm Trưởng phòng <span style="color: #dc2626;">*</span>
                        </label>
                        <select name="ma_nhan_vien" required
                            style="width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px; background-color: #ffffff;">
                            <option value="">-- Chọn nhân viên trong phòng --</option>
                            @foreach ($nhanViens as $nv)
                                <option value="{{ $nv->ma_nhan_vien }}"
                                    {{ $truongPhongHienTai && $truongPhongHienTai->ma_nhan_vien === $nv->ma_nhan_vien ? 'selected' : '' }}>
                                    {{ $nv->ho_va_ten }} ({{ $nv->ma_nhan_vien }}) -
                                    {{ $nv->chucVu->ten_chuc_vu ?? 'Nhân viên' }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div
                        style="padding: 10px 12px; border-radius: 10px; background-color: #fffbeb; border: 1px solid #fde68a; font-size: 12px; color: #92400e;">
                        Lưu ý: Trưởng phòng đương nhiệm (nếu có) sẽ tự động chuyển chức vụ về Nhân viên.
                    </div>

                    <div
                        style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                        <button type="button" onclick="closeBoNhiemModal()"
                            style="padding: 9px 16px; border-radius: 10px; background-color: #f1f5f9; color: #334155; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                            Hủy
                        </button>
                        <button type="submit"
                            style="padding: 9px 18px; border-radius: 10px; background-color: #d97706; color: #ffffff; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                            Xác nhận bổ nhiệm
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- MODAL 2: THÊM HOẶC ĐIỀU CHUYỂN NHÂN VIÊN VÀO PHÒNG -->
        @php
            $soChuaCoPhong = $nhanVienKhaDung->whereNull('ma_phong_ban')->count();
            $soDaCoPhong = $nhanVienKhaDung->whereNotNull('ma_phong_ban')->count();
        @endphp

        <div id="modalThemNhanVien" class="fixed inset-0 hidden items-center justify-center"
            style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(15, 23, 42, 0.6); padding: 16px;">
            <div class="bg-white rounded-2xl shadow-2xl w-full"
                style="max-width: 620px; max-height: 85vh; display: flex; flex-direction: column; overflow: hidden;">

                <div
                    style="padding: 18px 22px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; flex-shrink: 0;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div
                            style="width: 38px; height: 38px; border-radius: 10px; background-color: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">person_add</span>
                        </div>
                        <div>
                            <h3 style="margin: 0; font-size: 16px; font-weight: 800; color: #0f294a;">Thêm / Điều chuyển
                                Nhân sự vào Phòng</h3>
                            <p style="margin: 0; font-size: 12px; color: #64748b;">Đích đến:
                                <strong>{{ $phongBan->ten_phong_ban }}</strong></p>
                        </div>
                    </div>
                    <button type="button" onclick="closeThemNhanVienModal()"
                        style="background: none; border: none; color: #64748b; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 22px;">close</span>
                    </button>
                </div>

                <div
                    style="padding: 12px 22px; border-bottom: 1px solid #e2e8f0; background-color: #f8fafc; display: flex; flex-direction: column; gap: 10px; flex-shrink: 0;">
                    <input type="text" id="searchAvailableStaffInput" oninput="filterAvailableStaff()"
                        placeholder="Gõ tên hoặc mã nhân viên để lọc nhanh..."
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13px; background-color: #ffffff;" />

                    <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                        <button type="button" id="btnFilterAll" onclick="setStaffFilterType('ALL')"
                            style="padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; cursor: pointer; border: 1px solid #0f294a; background-color: #0f294a; color: #ffffff;">
                            Tất cả ({{ $nhanVienKhaDung->count() }})
                        </button>

                        <button type="button" id="btnFilterUnassigned" onclick="setStaffFilterType('UNASSIGNED')"
                            style="padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; cursor: pointer; border: 1px solid #cbd5e1; background-color: #ffffff; color: #334155;">
                            Chưa có phòng ({{ $soChuaCoPhong }})
                        </button>

                        <button type="button" id="btnFilterAssigned" onclick="setStaffFilterType('ASSIGNED')"
                            style="padding: 6px 12px; border-radius: 999px; font-size: 12px; font-weight: 700; cursor: pointer; border: 1px solid #cbd5e1; background-color: #ffffff; color: #334155;">
                            Đã có phòng ({{ $soDaCoPhong }})
                        </button>
                    </div>
                </div>

                <div
                    style="flex: 1; min-height: 0; overflow-y: auto; padding: 14px 22px; display: flex; flex-direction: column; gap: 10px;">
                    @forelse($nhanVienKhaDung as $nvKd)
                        @php
                            $hasDept = !empty($nvKd->ma_phong_ban);
                        @endphp
                        <div class="available-staff-item" data-type="{{ $hasDept ? 'ASSIGNED' : 'UNASSIGNED' }}"
                            data-search="{{ mb_strtolower($nvKd->ma_nhan_vien . ' ' . $nvKd->ho_va_ten . ' ' . ($nvKd->phongBan->ten_phong_ban ?? 'chưa phân phòng')) }}"
                            style="padding: 12px 14px; border-radius: 12px; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; gap: 12px;">

                            <div style="min-width: 0;">
                                <div style="font-size: 13.5px; font-weight: 700; color: #0f294a;">
                                    {{ $nvKd->ho_va_ten }} <span class="font-mono"
                                        style="font-size: 12px; color: #64748b;">({{ $nvKd->ma_nhan_vien }})</span>
                                </div>
                                <div style="font-size: 12px; color: #64748b; margin-top: 2px;">
                                    {{ $nvKd->chucVu->ten_chuc_vu ?? 'Nhân viên' }} •
                                    @if ($hasDept)
                                        <span style="color: #b45309; font-weight: 600;">Đang ở:
                                            {{ $nvKd->phongBan->ten_phong_ban ?? $nvKd->ma_phong_ban }}</span>
                                    @else
                                        <span style="color: #15803d; font-weight: 600;">Chưa phân phòng</span>
                                    @endif
                                </div>
                            </div>

                            <form method="POST"
                                action="{{ route('phong_ban.them_nhan_vien', ['ma_phong_ban' => $phongBan->ma_phong_ban]) }}"
                                style="margin: 0; flex-shrink: 0;">
                                @csrf
                                <input type="hidden" name="ma_nhan_vien" value="{{ $nvKd->ma_nhan_vien }}">
                                <button type="submit"
                                    style="padding: 7px 14px; border-radius: 9px; background-color: {{ $hasDept ? '#0f294a' : '#15803d' }}; color: #ffffff; font-size: 12px; font-weight: 700; border: none; cursor: pointer;">
                                    {{ $hasDept ? 'Điều chuyển' : 'Thêm vào phòng' }}
                                </button>
                            </form>
                        </div>
                    @empty
                        <div style="padding: 24px; text-align: center; color: #64748b; font-size: 13.5px;">
                            Tất cả nhân viên trong công ty đã thuộc phòng ban này.
                        </div>
                    @endforelse

                    <div id="emptyFilteredStaffMsg"
                        style="display: none; padding: 24px; text-align: center; color: #64748b; font-size: 13.5px;">
                        Không có nhân viên nào phù hợp với điều kiện lọc hiện tại.
                    </div>
                </div>

                <div
                    style="padding: 12px 22px; border-top: 1px solid #e2e8f0; display: flex; justify-content: flex-end; flex-shrink: 0;">
                    <button type="button" onclick="closeThemNhanVienModal()"
                        style="padding: 8px 18px; border-radius: 10px; background-color: #f1f5f9; color: #334155; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                        Đóng
                    </button>
                </div>
            </div>
        </div>
    @endif

    <script>
        function openBoNhiemModal() {
            const modal = document.getElementById('modalBoNhiemTruongPhong');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeBoNhiemModal() {
            const modal = document.getElementById('modalBoNhiemTruongPhong');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        function openThemNhanVienModal() {
            const modal = document.getElementById('modalThemNhanVien');
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeThemNhanVienModal() {
            const modal = document.getElementById('modalThemNhanVien');
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }

        let currentStaffFilterType = 'ALL';

        function setStaffFilterType(type) {
            currentStaffFilterType = type;

            const tabs = {
                ALL: document.getElementById('btnFilterAll'),
                UNASSIGNED: document.getElementById('btnFilterUnassigned'),
                ASSIGNED: document.getElementById('btnFilterAssigned'),
            };

            Object.entries(tabs).forEach(([key, btn]) => {
                if (!btn) return;
                if (key === type) {
                    btn.style.backgroundColor = '#0f294a';
                    btn.style.color = '#ffffff';
                    btn.style.borderColor = '#0f294a';
                } else {
                    btn.style.backgroundColor = '#ffffff';
                    btn.style.color = '#334155';
                    btn.style.borderColor = '#cbd5e1';
                }
            });

            filterAvailableStaff();
        }

        function filterAvailableStaff() {
            const kw = (document.getElementById('searchAvailableStaffInput')?.value || '').toLowerCase().trim();
            const items = document.querySelectorAll('.available-staff-item');
            let visibleCount = 0;

            items.forEach(item => {
                const text = item.getAttribute('data-search') || '';
                const itemType = item.getAttribute('data-type') || 'ALL';

                const matchKeyword = !kw || text.includes(kw);
                const matchType = (currentStaffFilterType === 'ALL') || (itemType === currentStaffFilterType);

                if (matchKeyword && matchType) {
                    item.style.display = 'flex';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            const emptyMsg = document.getElementById('emptyFilteredStaffMsg');
            if (emptyMsg && items.length > 0) {
                emptyMsg.style.display = visibleCount === 0 ? 'block' : 'none';
            }
        }
    </script>
@endsection
