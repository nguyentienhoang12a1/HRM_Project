@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/phongban/index.css')
@endpush

@section('content')
    @php
        $tongPhongBan = $phongBans->count();
        $isStaffSingleDeptView = !$canManageDepartments && $tongPhongBan === 1;

        $phongBanHoatDong = $phongBans
            ->filter(fn($pb) => in_array((string) ($pb->trang_thai ?? '1'), ['1', 'Đang hoạt động', 'ACTIVE'], true))
            ->count();
        $tyLeHoatDong = $tongPhongBan > 0 ? round(($phongBanHoatDong / $tongPhongBan) * 100) : 100;

        $phongLonNhat = $phongBans->sortByDesc(fn($pb) => $pb->phongBanNhanVien->count())->first();
        $soNvLonNhat = $phongLonNhat ? $phongLonNhat->phongBanNhanVien->count() : 0;
        $tyLeLonNhat = $tongNhanSuToanCongTy > 0 ? round(($soNvLonNhat / $tongNhanSuToanCongTy) * 100, 1) : 0;

        $tongQuanLy = 0;
        foreach ($phongBans as $pb) {
            foreach ($pb->phongBanNhanVien as $nv) {
                $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? ($nv->chuc_danh_dam_nhiem ?? ''));
                if (str_contains($cv, 'trưởng phòng') || str_contains($cv, 'phó phòng')) {
                    $tongQuanLy++;
                }
            }
        }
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

            @if ($isStaffSingleDeptView)
                {{-- ===================================================================== --}}
                {{-- GIAO DIỆN DÀNH RIÊNG CHO NHÂN VIÊN: GỌN GÀNG, TRỰC QUAN 1 PHÒNG BAN  --}}
                {{-- ===================================================================== --}}
                @php
                    $myDept = $phongBans->first();
                    $myMembers = $myDept->phongBanNhanVien->sortBy(function ($nv) {
                        $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? ($nv->chuc_danh_dam_nhiem ?? ''));
                        if (str_contains($cv, 'trưởng phòng')) {
                            return 1;
                        }
                        if (str_contains($cv, 'phó phòng')) {
                            return 2;
                        }
                        if (str_contains($cv, 'giám đốc')) {
                            return 3;
                        }
                        return 4;
                    });

                    $myTp =
                        $myMembers->first(
                            fn($nv) => str_contains(mb_strtolower($nv->chucVu->ten_chuc_vu ?? ''), 'trưởng phòng'),
                        ) ??
                        ($myDept->truongPhong && $myDept->truongPhong->ma_phong_ban === $myDept->ma_phong_ban
                            ? $myDept->truongPhong
                            : null);

                    $isMyDeptActive = in_array(
                        (string) ($myDept->trang_thai ?? '1'),
                        ['1', 'Đang hoạt động', 'ACTIVE'],
                        true,
                    );
                @endphp

                <!-- Header đơn vị của tôi -->
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 22px 24px; border: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
                    <div style="display: flex; align-items: center; gap: 16px;">
                        <div
                            style="width: 54px; height: 54px; flex-shrink: 0; border-radius: 16px; background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%); color: #ffffff; display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="font-size: 26px;">apartment</span>
                        </div>
                        <div>
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span
                                    style="padding: 2px 10px; border-radius: 999px; background-color: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 800;">
                                    PHÒNG BAN CỦA TÔI
                                </span>
                                <span class="font-mono"
                                    style="font-size: 12px; font-weight: 700; color: #475569; background-color: #f1f5f9; padding: 2px 8px; border-radius: 6px;">
                                    {{ $myDept->ma_phong_ban }}
                                </span>
                                <span
                                    style="display: inline-flex; align-items: center; gap: 5px; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; background-color: {{ $isMyDeptActive ? '#dcfce7' : '#fef3c7' }}; color: {{ $isMyDeptActive ? '#15803d' : '#b45309' }};">
                                    <span
                                        style="width: 6px; height: 6px; border-radius: 50%; background-color: {{ $isMyDeptActive ? '#16a34a' : '#d97706' }};"></span>
                                    {{ $isMyDeptActive ? 'Đang hoạt động' : 'Tạm đóng' }}
                                </span>
                            </div>
                            <h1 class="font-headline-lg text-headline-lg text-primary font-bold"
                                style="margin: 4px 0 2px 0;">
                                {{ $myDept->ten_phong_ban }}
                            </h1>
                            <p style="margin: 0; font-size: 13.5px; color: #64748b;">
                                {{ $myDept->mo_ta ?? 'Đơn vị chuyên môn trực thuộc cơ cấu vận hành công ty.' }}
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                        @if ($canViewOrgChart)
                            <button type="button" onclick="openOrgChartModal()"
                                style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 15px; border-radius: 11px; background-color: #f1f5f9; color: #0f294a; font-size: 13px; font-weight: 700; border: 1px solid #cbd5e1; cursor: pointer;">
                                <span class="material-symbols-outlined" style="font-size: 18px;">account_tree</span>
                                <span>Sơ đồ công ty</span>
                            </button>
                        @endif

                        <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $myDept->ma_phong_ban]) }}"
                            style="display: inline-flex; align-items: center; gap: 6px; padding: 9px 16px; border-radius: 11px; background-color: #0f294a; color: #ffffff; font-size: 13px; font-weight: 700; text-decoration: none;">
                            <span class="material-symbols-outlined" style="font-size: 18px;">groups</span>
                            <span>Danh sách đầy đủ ({{ $myMembers->count() }})</span>
                        </a>
                    </div>
                </div>

                <!-- Bố cục 2 cột: Trái (Thông tin & Trưởng phòng) - Phải (Danh bạ đồng nghiệp trong phòng) -->
                <div
                    style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px; align-items: start;">

                    <!-- Cột trái: Thông tin quản lý & Tổng quan -->
                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                        style="padding: 22px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 16px;">
                        <h2
                            style="margin: 0; font-size: 15px; font-weight: 800; color: #0f294a; display: flex; align-items: center; gap: 8px;">
                            <span class="material-symbols-outlined" style="font-size: 20px; color: #1d4ed8;">badge</span>
                            <span>Thông tin điều hành đơn vị</span>
                        </h2>

                        <!-- Trưởng phòng phụ trách -->
                        <div
                            style="padding: 14px 16px; border-radius: 14px; background-color: {{ $myTp ? '#fffbeb' : '#f8fafc' }}; border: 1px solid {{ $myTp ? '#fde68a' : '#e2e8f0' }}; display: flex; align-items: center; gap: 12px;">
                            <div
                                style="width: 44px; height: 44px; border-radius: 12px; background-color: {{ $myTp ? '#f59e0b' : '#cbd5e1' }}; color: #ffffff; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <span class="material-symbols-outlined" style="font-size: 22px;">stars</span>
                            </div>
                            <div>
                                <div
                                    style="font-size: 11px; font-weight: 800; text-transform: uppercase; color: {{ $myTp ? '#b45309' : '#64748b' }};">
                                    Trưởng phòng phụ trách
                                </div>
                                @if ($myTp)
                                    <div style="font-size: 15px; font-weight: 800; color: #78350f; margin-top: 2px;">
                                        {{ $myTp->ho_va_ten }}
                                    </div>
                                    <div style="font-size: 12px; color: #92400e; margin-top: 2px;">
                                        {{ $myTp->ma_nhan_vien }} {{ $myTp->email ? '• ' . $myTp->email : '' }}
                                    </div>
                                @else
                                    <div style="font-size: 13.5px; font-style: italic; color: #64748b; margin-top: 2px;">
                                        Chưa bổ nhiệm Trưởng phòng
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Thông số tóm tắt gọn -->
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
                            <div
                                style="padding: 14px; border-radius: 12px; background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">
                                    Quy mô phòng</div>
                                <div style="font-size: 24px; font-weight: 800; color: #0f294a; margin-top: 4px;">
                                    {{ $myMembers->count() }} <span
                                        style="font-size: 13px; font-weight: 500; color: #64748b;">nhân sự</span></div>
                            </div>
                            <div
                                style="padding: 14px; border-radius: 12px; background-color: #f8fafc; border: 1px solid #e2e8f0;">
                                <div style="font-size: 11px; font-weight: 700; color: #64748b; text-transform: uppercase;">
                                    Đang làm việc</div>
                                <div style="font-size: 24px; font-weight: 800; color: #15803d; margin-top: 4px;">
                                    {{ $myMembers->where('trang_thai_nhan_vien', 'Đang làm việc')->count() }}
                                    <span style="font-size: 13px; font-weight: 500; color: #64748b;">người</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Cột phải: Danh bạ thành viên cùng phòng -->
                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                        style="padding: 22px; border: 1px solid #e2e8f0; display: flex; flex-direction: column; gap: 14px;">
                        <div style="display: flex; align-items: center; justify-content: space-between;">
                            <h2
                                style="margin: 0; font-size: 15px; font-weight: 800; color: #0f294a; display: flex; align-items: center; gap: 8px;">
                                <span class="material-symbols-outlined"
                                    style="font-size: 20px; color: #1d4ed8;">contact_phone</span>
                                <span>Thành viên cùng phòng ({{ $myMembers->count() }})</span>
                            </h2>
                            <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $myDept->ma_phong_ban]) }}"
                                style="font-size: 12.5px; font-weight: 700; color: #1d4ed8; text-decoration: none;">
                                Tìm kiếm &amp; lọc →
                            </a>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 10px;">
                            @foreach ($myMembers as $member)
                                @php
                                    $memberCv =
                                        $member->chucVu->ten_chuc_vu ?? ($member->chuc_danh_dam_nhiem ?? 'Nhân viên');
                                    $isLeadMember =
                                        ($myTp && $member->ma_nhan_vien === $myTp->ma_nhan_vien) ||
                                        str_contains(mb_strtolower($memberCv), 'trưởng phòng');
                                @endphp
                                <div
                                    style="padding: 12px 14px; border-radius: 12px; border: 1px solid {{ $isLeadMember ? '#fde68a' : '#e2e8f0' }}; background-color: {{ $isLeadMember ? '#fffbeb' : '#f8fafc' }}; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px;">
                                    <div>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <span
                                                style="font-size: 14px; font-weight: 700; color: #0f294a;">{{ $member->ho_va_ten }}</span>
                                            <span
                                                style="padding: 2px 8px; border-radius: 6px; font-size: 11px; font-weight: 700; background-color: {{ $isLeadMember ? '#f59e0b' : '#e2e8f0' }}; color: {{ $isLeadMember ? '#ffffff' : '#334155' }};">
                                                {{ $memberCv }}
                                            </span>
                                        </div>
                                        <div style="font-size: 12px; color: #64748b; margin-top: 3px;">
                                            {{ $member->viTriCongViec->ten_vi_tri ?? 'Chuyên viên' }} •
                                            {{ $member->ma_nhan_vien }}
                                        </div>
                                    </div>

                                    <div style="text-align: right; font-size: 12px; color: #475569;">
                                        @if ($member->so_di_dong)
                                            <div class="font-mono" style="font-weight: 600;">{{ $member->so_di_dong }}
                                            </div>
                                        @endif
                                        @if ($member->email)
                                            <div style="color: #1d4ed8;">{{ $member->email }}</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                </div>
            @else
                {{-- ===================================================================== --}}
                {{-- GIAO DIỆN QUẢN TRỊ CHO ADMIN / HR (ĐẦY ĐỦ KPI & DANH SÁCH ĐA PHÒNG)   --}}
                {{-- ===================================================================== --}}

                <!-- HEADER BANNER -->
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 22px 24px; border: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">

                    <div style="display: flex; align-items: center; gap: 16px; min-width: 0;">
                        <div
                            style="width: 56px; height: 56px; flex-shrink: 0; border-radius: 16px; background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%); color: #ffffff; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(15, 41, 74, 0.18);">
                            <span class="material-symbols-outlined" style="font-size: 28px;">apartment</span>
                        </div>

                        <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                <span style="font-size: 13px; color: #64748b; font-weight: 500;">
                                    Phân hệ Quản lý Nhân sự &amp; Cơ cấu Tổ chức
                                </span>
                            </div>

                            <h1 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight"
                                style="margin: 0; line-height: 1.25;">
                                Danh sách Phòng ban Doanh nghiệp
                            </h1>

                            <p class="font-body-sm text-body-sm text-on-surface-variant" style="margin: 0;">
                                Theo dõi cơ cấu <strong>{{ $tongPhongBan }}</strong> phòng ban trực thuộc, trưởng phòng phụ
                                trách và tỷ lệ phân bổ nhân sự toàn doanh nghiệp.
                            </p>
                        </div>
                    </div>

                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex-shrink: 0;">
                        @if ($canViewOrgChart)
                            <button type="button" onclick="openOrgChartModal()"
                                style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 12px; background-color: #f1f5f9; color: #0f294a; font-size: 13.5px; font-weight: 700; border: 1px solid #cbd5e1; cursor: pointer; white-space: nowrap;"
                                class="hover:bg-surface-container-high transition-all">
                                <span class="material-symbols-outlined" style="font-size: 20px;">account_tree</span>
                                <span>Cơ cấu tổ chức</span>
                            </button>
                        @endif

                        @if ($canManageDepartments)
                            <button type="button" onclick="openModal('modalCreateDept')"
                                style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 12px; background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%); color: #ffffff; font-size: 13.5px; font-weight: 700; border: none; box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22); cursor: pointer; white-space: nowrap;"
                                class="hover:opacity-95 transition-all">
                                <span class="material-symbols-outlined" style="font-size: 20px;">add_business</span>
                                <span>Thêm phòng ban</span>
                            </button>
                        @endif
                    </div>
                </div>

                <!-- 4 THẺ KPI -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                        style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #1d4ed8; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                            <span
                                style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Tổng
                                số phòng ban</span>
                            <div
                                style="width: 36px; height: 36px; border-radius: 10px; background-color: #eff6ff; color: #1d4ed8; display: flex; align-items: center; justify-content: center;">
                                <span class="material-symbols-outlined" style="font-size: 20px;">domain</span>
                            </div>
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 10px;">
                            <span
                                style="font-size: 30px; font-weight: 800; color: #0f294a; line-height: 1;">{{ $tongPhongBan }}</span>
                            <span style="font-size: 13px; color: #64748b; font-weight: 500;">Đơn vị</span>
                        </div>
                        <div
                            style="margin-top: 12px; display: flex; align-items: center; gap: 6px; font-size: 12.5px; color: #15803d; font-weight: 700;">
                            <span style="width: 7px; height: 7px; border-radius: 50%; background-color: #16a34a;"></span>
                            <span>{{ $tyLeHoatDong }}% Đang hoạt động
                                ({{ $phongBanHoatDong }}/{{ $tongPhongBan }})</span>
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                        style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                            <span
                                style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Quy
                                mô nhân sự</span>
                            <div
                                style="width: 36px; height: 36px; border-radius: 10px; background-color: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center;">
                                <span class="material-symbols-outlined" style="font-size: 20px;">groups</span>
                            </div>
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 10px;">
                            <span
                                style="font-size: 30px; font-weight: 800; color: #0f294a; line-height: 1;">{{ $tongNhanSuToanCongTy }}</span>
                            <span style="font-size: 13px; color: #64748b; font-weight: 500;">Cán bộ nhân viên</span>
                        </div>
                        <div style="margin-top: 12px; font-size: 12.5px; color: #0369a1; font-weight: 700;">
                            Phân bổ tại {{ $tongPhongBan }} phòng
                            @if ($nhanSuChuaPhanPhong > 0)
                                <span style="color: #64748b; font-weight: 500;">({{ $nhanSuChuaPhanPhong }} chưa phân
                                    phòng)</span>
                            @endif
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                        style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #0d9488; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                            <span
                                style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Đơn
                                vị tiêu biểu</span>
                            <div
                                style="width: 36px; height: 36px; border-radius: 10px; background-color: #ccfbf1; color: #0d9488; display: flex; align-items: center; justify-content: center;">
                                <span class="material-symbols-outlined" style="font-size: 20px;">deployed_code</span>
                            </div>
                        </div>
                        <div style="margin-top: 10px;">
                            <span
                                style="font-size: 20px; font-weight: 800; color: #0f294a; line-height: 1.2; display: block;">
                                {{ $phongLonNhat->ten_phong_ban ?? 'Chưa có dữ liệu' }}
                            </span>
                        </div>
                        <div style="margin-top: 12px; font-size: 12.5px; color: #0f766e; font-weight: 700;">
                            {{ $soNvLonNhat }} nhân sự ({{ $tyLeLonNhat }}%)
                        </div>
                    </div>

                    <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                        style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #d97706; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                            <span
                                style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b;">Cán
                                bộ quản lý</span>
                            <div
                                style="width: 36px; height: 36px; border-radius: 10px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center;">
                                <span class="material-symbols-outlined" style="font-size: 20px;">manage_accounts</span>
                            </div>
                        </div>
                        <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 10px;">
                            <span
                                style="font-size: 30px; font-weight: 800; color: #0f294a; line-height: 1;">{{ $tongQuanLy }}</span>
                            <span style="font-size: 13px; color: #64748b; font-weight: 500;">Trưởng &amp; Phó phòng</span>
                        </div>
                        <div style="margin-top: 12px; font-size: 12.5px; color: #b45309; font-weight: 700;">
                            Lãnh đạo trực tiếp các đơn vị
                        </div>
                    </div>
                </div>

                <!-- THANH TÌM KIẾM PHÒNG BAN -->
                @if ($totalDepartments > 1)
                    <form method="GET" action="{{ route('phong_ban.index') }}"
                        class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm border border-surface-container-low flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
                        <div class="relative flex-1">
                            <span
                                class="material-symbols-outlined absolute left-3.5 top-2.5 text-outline text-[20px]">search</span>
                            <input type="text" name="keyword" value="{{ request('keyword') }}"
                                placeholder="Tìm theo mã (PB_...) hoặc tên phòng ban..."
                                class="w-full pl-10 pr-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/30" />
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 flex-wrap">
                            <select name="trang_thai"
                                class="px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold bg-white">
                                <option value="ALL" @selected(request('trang_thai', 'ALL') === 'ALL')>Tất cả trạng thái</option>
                                <option value="1" @selected(request('trang_thai') === '1')>Đang hoạt động</option>
                                <option value="0" @selected(request('trang_thai') === '0')>Tạm đóng</option>
                            </select>
                            <button type="submit"
                                class="px-4 py-2 rounded-xl bg-primary-container text-on-primary text-sm font-bold cursor-pointer">
                                Tìm kiếm
                            </button>
                            <span class="font-label-md text-label-md text-outline">
                                Hiển thị <strong>{{ $tongPhongBan }}</strong> / {{ $totalDepartments }} phòng ban
                            </span>
                            @if ($hasSearch)
                                <a href="{{ route('phong_ban.index') }}"
                                    class="font-label-sm text-label-sm text-secondary hover:underline">
                                    Đặt lại
                                </a>
                            @endif
                        </div>
                    </form>
                @endif

                <!-- DANH SÁCH THẺ CÁC PHÒNG BAN -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap: 20px;">
                    @foreach ($phongBans as $pb)
                        @php
                            $tenKhongTienTo = trim(preg_replace('/^Phòng\s+/iu', '', $pb->ten_phong_ban));
                            $tuList = preg_split('/\s+/', $tenKhongTienTo);
                            $maVietTat = collect($tuList)
                                ->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))
                                ->implode('');
                            if (mb_strlen($maVietTat) > 3) {
                                $maVietTat = mb_substr($maVietTat, 0, 3);
                            }

                            $dsNvPhong = $pb->phongBanNhanVien;
                            $soNvPhong = $dsNvPhong->count();
                            $tyTrongNhanSu =
                                $tongNhanSuToanCongTy > 0 ? round(($soNvPhong / $tongNhanSuToanCongTy) * 100, 1) : 0;

                            $isActive = in_array(
                                (string) ($pb->trang_thai ?? '1'),
                                ['1', 'Đang hoạt động', 'ACTIVE'],
                                true,
                            );
                            $tp =
                                $dsNvPhong->first(
                                    fn($nv) => str_contains(
                                        mb_strtolower($nv->chucVu->ten_chuc_vu ?? ''),
                                        'trưởng phòng',
                                    ),
                                ) ??
                                ($pb->truongPhong && $pb->truongPhong->ma_phong_ban === $pb->ma_phong_ban
                                    ? $pb->truongPhong
                                    : null);

                            $tpInitials = 'TP';
                            if ($tp) {
                                $parts = preg_split('/\s+/', trim($tp->ho_va_ten));
                                $tpInitials =
                                    count($parts) >= 2
                                        ? mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1)
                                        : mb_substr($tp->ho_va_ten, 0, 2);
                            }
                        @endphp

                        <div class="bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all"
                            style="display: flex; flex-direction: column; justify-content: space-between; padding: 22px; border: 1px solid #e2e8f0; border-top: 4px solid {{ $isActive ? '#0f294a' : '#f59e0b' }};">
                            <div>
                                <div
                                    style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
                                    <div style="display: flex; align-items: center; gap: 14px; min-width: 0;">
                                        <div
                                            style="width: 52px; height: 52px; flex-shrink: 0; border-radius: 14px; background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%); color: #1e3a8a; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 17px;">
                                            {{ $maVietTat ?: 'PB' }}
                                        </div>
                                        <div style="min-width: 0;">
                                            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                <span class="font-mono"
                                                    style="font-size: 12px; color: #475569; font-weight: 700; background-color: #f1f5f9; padding: 2px 8px; border-radius: 6px;">
                                                    {{ $pb->ma_phong_ban }}
                                                </span>
                                                <span
                                                    style="display: inline-flex; align-items: center; gap: 5px; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; background-color: {{ $isActive ? '#dcfce7' : '#fef3c7' }}; color: {{ $isActive ? '#15803d' : '#b45309' }};">
                                                    <span
                                                        style="width: 6px; height: 6px; border-radius: 50%; background-color: {{ $isActive ? '#16a34a' : '#d97706' }};"></span>
                                                    {{ $isActive ? 'Đang hoạt động' : 'Tạm đóng' }}
                                                </span>
                                            </div>
                                            <h2 class="font-headline-md text-headline-md text-primary font-bold truncate"
                                                style="margin-top: 4px;">
                                                {{ $pb->ten_phong_ban }}
                                            </h2>
                                        </div>
                                    </div>

                                    <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                                        <span
                                            style="display: inline-flex; align-items: center; gap: 4px; padding: 5px 11px; border-radius: 999px; background-color: #eff6ff; color: #1d4ed8; font-size: 12.5px; font-weight: 800; border: 1px solid #bfdbfe;">
                                            <span class="material-symbols-outlined" style="font-size: 15px;">group</span>
                                            {{ $soNvPhong }} nhân sự
                                        </span>
                                        @if ($canManageDepartments)
                                            <form method="POST"
                                                action="{{ route('phong_ban.destroy', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                                onsubmit="return confirm('Xác nhận xóa {{ $pb->ten_phong_ban }} ({{ $pb->ma_phong_ban }}) khỏi hệ thống?')"
                                                style="margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    style="width: 32px; height: 32px; border-radius: 8px; background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;"
                                                    title="Xóa phòng ban">
                                                    <span class="material-symbols-outlined"
                                                        style="font-size: 17px;">delete</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>

                                <p class="font-body-sm text-body-sm text-on-surface-variant"
                                    style="margin-top: 12px; line-height: 1.5; min-height: 40px;">
                                    {{ $pb->mo_ta ?? 'Đơn vị chuyên môn trực thuộc hệ thống vận hành doanh nghiệp.' }}
                                </p>

                                <div style="margin-top: 12px;">
                                    <div
                                        style="display: flex; justify-content: space-between; font-size: 11px; color: #64748b; margin-bottom: 4px;">
                                        <span>Tỷ trọng biên chế</span>
                                        <strong style="color: #0f294a;">{{ $tyTrongNhanSu }}%
                                            ({{ $soNvPhong }}/{{ $tongNhanSuToanCongTy }} NV)</strong>
                                    </div>
                                    <div
                                        style="width: 100%; height: 6px; background-color: #f1f5f9; border-radius: 999px; overflow: hidden;">
                                        <div
                                            style="width: {{ max($tyTrongNhanSu, $soNvPhong > 0 ? 4 : 0) }}%; height: 100%; background-color: #2563eb; border-radius: 999px;">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div style="margin-top: 16px; display: flex; flex-direction: column; gap: 14px;">
                                <div
                                    style="padding: 12px 14px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; background-color: {{ $tp ? '#fffbeb' : '#f8fafc' }}; border: 1px solid {{ $tp ? '#fde68a' : '#e2e8f0' }};">
                                    <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                                        <div
                                            style="width: 38px; height: 38px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px; background-color: {{ $tp ? '#f59e0b' : '#cbd5e1' }}; color: #ffffff;">
                                            {{ mb_strtoupper($tpInitials) }}
                                        </div>
                                        <div style="display: flex; flex-direction: column; min-width: 0;">
                                            <span
                                                style="font-size: 11px; font-weight: 600; color: {{ $tp ? '#b45309' : '#64748b' }};">Trưởng
                                                phòng phụ trách</span>
                                            @if ($tp)
                                                <span
                                                    style="font-size: 13.5px; font-weight: 700; color: #78350f;">{{ $tp->ho_va_ten }}
                                                    ({{ $tp->ma_nhan_vien }})</span>
                                            @else
                                                <span style="font-size: 13px; font-style: italic; color: #64748b;">Chưa bổ
                                                    nhiệm Trưởng phòng</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <div
                                    style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding-top: 12px; border-top: 1px solid #f1f5f9;">
                                    <a href="{{ route('phong_ban.index_show', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                        style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 14px; border-radius: 10px; background-color: #f1f5f9; color: #0f294a; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">info</span>
                                        <span>Chi tiết phòng</span>
                                    </a>
                                    <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                        style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 14px; border-radius: 10px; background-color: #0f294a; color: #ffffff; font-size: 12.5px; font-weight: 700; text-decoration: none;">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">groups</span>
                                        <span>Nhân viên ({{ $soNvPhong }})</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>

    <!-- MODAL THÊM PHÒNG BAN MỚI (Chỉ render khi có quyền quản trị) -->
    @if ($canManageDepartments)
        <div id="modalCreateDept" class="fixed inset-0 hidden items-center justify-center"
            style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(15, 23, 42, 0.6); padding: 16px;">
            <div class="bg-white rounded-2xl shadow-2xl w-full" style="max-width: 500px; overflow: hidden;">
                <div
                    style="padding: 18px 22px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div
                            style="width: 38px; height: 38px; border-radius: 10px; background-color: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">add_business</span>
                        </div>
                        <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0f294a;">Thêm Phòng ban Mới</h3>
                    </div>
                    <button type="button" onclick="closeModal('modalCreateDept')"
                        style="background: none; border: none; color: #64748b; cursor: pointer;">
                        <span class="material-symbols-outlined" style="font-size: 22px;">close</span>
                    </button>
                </div>

                <form method="POST" action="{{ route('phong_ban.store') }}"
                    style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
                    @csrf
                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                            Mã phòng ban <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="text" name="ma_phong_ban" required placeholder="VD: PB_KyThuat, PB_NhanSu..."
                            style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px;" />
                    </div>

                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                            Tên phòng ban <span style="color: #dc2626;">*</span>
                        </label>
                        <input type="text" name="ten_phong_ban" required placeholder="VD: Phòng Kỹ thuật Hệ thống"
                            style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px;" />
                    </div>

                    <input type="hidden" name="trang_thai" value="1" />

                    <div>
                        <label
                            style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                            Mô tả chức năng, nhiệm vụ
                        </label>
                        <textarea name="mo_ta" rows="3" placeholder="Nhập mô tả ngắn gọn về nhiệm vụ của phòng ban..."
                            style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px; resize: vertical;"></textarea>
                    </div>

                    <div
                        style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
                        <button type="button" onclick="closeModal('modalCreateDept')"
                            style="padding: 9px 16px; border-radius: 10px; background-color: #f1f5f9; color: #334155; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                            Hủy
                        </button>
                        <button type="submit"
                            style="padding: 9px 18px; border-radius: 10px; background-color: #0f294a; color: #ffffff; font-size: 13px; font-weight: 700; border: none; cursor: pointer;">
                            Tạo phòng ban
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('flex');
                modal.classList.add('hidden');
            }
        }
    </script>

    {{-- Khung cơ cấu tổ chức (Render trực tiếp, không qua AJAX) --}}
    @include('phongban.org_chart', [
        'asModal' => true,
        'donVis' => $donVis,
        'banGiamDoc' => $banGiamDoc,
        'tongDonVi' => $donVis->count(),
        'tongPhongBan' => \App\Models\PhongBan::count(),
        'tongNhanSu' => \App\Models\NhanVien::count(),
    ])
@endsection