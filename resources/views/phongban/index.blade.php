{{--
    Giao diện Danh sách Phòng ban Doanh nghiệp.
    Giữ nguyên bố cục giao diện mẫu, hiển thị thống kê quy mô phòng ban và liên kết sơ đồ tổ chức.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/phongban/index.css')
@endpush

@section('content')
    @php
        $tongPhongBan = $phongBans->count();
        $phongBanHoatDong = $phongBans->filter(fn($pb) => in_array((string)($pb->trang_thai ?? '1'), ['1', 'Đang hoạt động', 'ACTIVE'], true))->count();
        $tyLeHoatDong = $tongPhongBan > 0 ? round(($phongBanHoatDong / $tongPhongBan) * 100) : 100;

        $phongLonNhat = $phongBans->sortByDesc(fn($pb) => $pb->phongBanNhanVien->count())->first();
        $soNvLonNhat = $phongLonNhat ? $phongLonNhat->phongBanNhanVien->count() : 0;
        $tyLeLonNhat = $tongNhanSuToanCongTy > 0 ? round(($soNvLonNhat / $tongNhanSuToanCongTy) * 100, 1) : 0;

        $tongQuanLy = 0;
        foreach ($phongBans as $pb) {
            foreach ($pb->phongBanNhanVien as $nv) {
                $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                if (str_contains($cv, 'trưởng phòng') || str_contains($cv, 'phó phòng') || str_contains($cv, 'giám đốc')) {
                    $tongQuanLy++;
                }
            }
        }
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

            <!-- HEADER BANNER -->
            <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                style="padding: 22px 24px; border: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 16px;">
                
                <div style="display: flex; align-items: center; gap: 16px; min-width: 0;">
                    <div style="width: 56px; height: 56px; flex-shrink: 0; border-radius: 16px; background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%); color: #ffffff; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 12px rgba(15, 41, 74, 0.18);">
                        <span class="material-symbols-outlined" style="font-size: 28px;">apartment</span>
                    </div>

                    <div style="display: flex; flex-direction: column; gap: 3px; min-width: 0;">
                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                            <span style="padding: 2px 10px; border-radius: 999px; background-color: #dbeafe; color: #1e40af; font-size: 11px; font-weight: 800; letter-spacing: 0.04em;">
                                QUẢN LÝ PHÒNG BAN
                            </span>
                            <span style="color: #94a3b8; font-size: 12px;">•</span>
                            <span style="font-size: 13px; color: #64748b; font-weight: 500;">
                                Phân hệ Quản lý Nhân sự &amp; Cơ cấu Tổ chức
                            </span>
                        </div>

                        <h1 class="font-headline-lg text-headline-lg text-primary font-bold tracking-tight" style="margin: 0; line-height: 1.25;">
                            Danh sách Phòng ban Doanh nghiệp
                        </h1>

                        <p class="font-body-sm text-body-sm text-on-surface-variant" style="margin: 0;">
                            Theo dõi cơ cấu <strong>{{ $tongPhongBan }}</strong> phòng ban trực thuộc, trưởng phòng phụ trách và tỷ lệ phân bổ nhân sự toàn doanh nghiệp.
                        </p>
                    </div>
                </div>

                <!-- Nút hành động: Sơ đồ cây + Thêm phòng ban -->
                <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; flex-shrink: 0;">
                    @if($canViewOrgChart)
                        <a href="{{ route('phong_ban.org_chart') }}"
                            style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 16px; border-radius: 12px; background-color: #f1f5f9; color: #0f294a; font-size: 13.5px; font-weight: 700; border: 1px solid #cbd5e1; text-decoration: none; white-space: nowrap;"
                            class="hover:bg-surface-container-high transition-all">
                            <span class="material-symbols-outlined" style="font-size: 20px;">account_tree</span>
                            <span>Sơ đồ cơ cấu tổ chức</span>
                        </a>
                    @endif

                    @if($canManageDepartments)
                        <button type="button" onclick="openModal('modalCreateDept')"
                            style="display: inline-flex; align-items: center; gap: 7px; padding: 10px 18px; border-radius: 12px; background: linear-gradient(135deg, #0f294a 0%, #1d4ed8 100%); color: #ffffff; font-size: 13.5px; font-weight: 700; border: none; box-shadow: 0 4px 10px rgba(29, 78, 216, 0.22); cursor: pointer; white-space: nowrap;"
                            class="hover:opacity-95 transition-all">
                            <span class="material-symbols-outlined" style="font-size: 20px;">add_business</span>
                            <span>Thêm phòng ban</span>
                        </button>
                    @endif
                </div>
            </div>

            <!-- 4 THẺ KPI ĐỒNG ĐỀU CHIỀU CAO -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 18px;">
                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #1d4ed8; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; white-space: nowrap;">
                            Tổng số phòng ban
                        </span>
                        <div style="width: 36px; height: 36px; border-radius: 10px; background-color: #eff6ff; color: #1d4ed8; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">domain</span>
                        </div>
                    </div>
                    <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 10px;">
                        <span style="font-size: 30px; font-weight: 800; color: #0f294a; line-height: 1;">{{ $tongPhongBan }}</span>
                        <span style="font-size: 13px; color: #64748b; font-weight: 500; white-space: nowrap;">Đơn vị trực thuộc</span>
                    </div>
                    <div style="margin-top: 12px; display: flex; align-items: center; gap: 6px; font-size: 12.5px; color: #15803d; font-weight: 700; white-space: nowrap;">
                        <span style="width: 7px; height: 7px; border-radius: 50%; background-color: #16a34a;"></span>
                        <span>{{ $tyLeHoatDong }}% Đang hoạt động ({{ $phongBanHoatDong }}/{{ $tongPhongBan }})</span>
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #0284c7; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; white-space: nowrap;">
                            Tổng quy mô nhân sự
                        </span>
                        <div style="width: 36px; height: 36px; border-radius: 10px; background-color: #e0f2fe; color: #0284c7; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">groups</span>
                        </div>
                    </div>
                    <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 10px;">
                        <span style="font-size: 30px; font-weight: 800; color: #0f294a; line-height: 1;">{{ $tongNhanSuToanCongTy }}</span>
                        <span style="font-size: 13px; color: #64748b; font-weight: 500; white-space: nowrap;">Cán bộ nhân viên</span>
                    </div>
                    <div style="margin-top: 12px; font-size: 12.5px; color: #0369a1; font-weight: 700; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                        Phân bổ tại {{ $tongPhongBan }} phòng
                        @if($nhanSuChuaPhanPhong > 0)
                            <span style="color: #64748b; font-weight: 500;">({{ $nhanSuChuaPhanPhong }} chưa phân phòng)</span>
                        @endif
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #0d9488; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; white-space: nowrap;">
                            Quy mô lớn nhất
                        </span>
                        <div style="width: 36px; height: 36px; border-radius: 10px; background-color: #ccfbf1; color: #0d9488; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">deployed_code</span>
                        </div>
                    </div>
                    <div style="margin-top: 10px;">
                        <span style="font-size: 20px; font-weight: 800; color: #0f294a; line-height: 1.2; display: block; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $phongLonNhat->ten_phong_ban ?? 'Chưa có dữ liệu' }}
                        </span>
                    </div>
                    <div style="margin-top: 12px; font-size: 12.5px; color: #0f766e; font-weight: 700; white-space: nowrap;">
                        {{ $soNvLonNhat }} nhân sự ({{ $tyLeLonNhat }}% toàn công ty)
                    </div>
                </div>

                <div class="bg-surface-container-lowest rounded-2xl shadow-sm"
                    style="padding: 20px; border: 1px solid #e2e8f0; border-top: 3px solid #d97706; display: flex; flex-direction: column; justify-content: space-between; min-height: 142px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                        <span style="font-size: 11px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #64748b; white-space: nowrap;">
                            Cán bộ quản lý
                        </span>
                        <div style="width: 36px; height: 36px; border-radius: 10px; background-color: #fef3c7; color: #d97706; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                            <span class="material-symbols-outlined" style="font-size: 20px;">manage_accounts</span>
                        </div>
                    </div>
                    <div style="display: flex; align-items: baseline; gap: 8px; margin-top: 10px;">
                        <span style="font-size: 30px; font-weight: 800; color: #0f294a; line-height: 1;">{{ $tongQuanLy }}</span>
                        <span style="font-size: 13px; color: #64748b; font-weight: 500; white-space: nowrap;">Lãnh đạo &amp; Quản lý</span>
                    </div>
                    <div style="margin-top: 12px; font-size: 12.5px; color: #b45309; font-weight: 700; white-space: nowrap;">
                        Giám đốc, Trưởng &amp; Phó phòng
                    </div>
                </div>
            </div>

            <!-- THANH TÌM KIẾM NHANH PHÒNG BAN -->
            <form method="GET" action="{{ route('phong_ban.index') }}" class="bg-surface-container-lowest p-space-md rounded-2xl shadow-sm border border-surface-container-low flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-space-md">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-3.5 top-2.5 text-outline text-[20px]">search</span>
                    <input type="text" id="searchDeptInput" name="keyword" value="{{ request('keyword') }}"
                        placeholder="Tìm theo mã (PB_...) hoặc tên phòng ban..."
                        class="w-full pl-10 pr-4 py-2 rounded-xl bg-surface-container-low text-on-surface font-body-md text-body-md placeholder:text-outline focus:outline-none focus:ring-2 focus:ring-primary/30" />
                </div>

                <div class="flex items-center justify-between sm:justify-end gap-3 shrink-0 flex-wrap">
                    <select name="trang_thai" class="px-3 py-2 rounded-xl border border-slate-300 text-sm font-semibold bg-white">
                        <option value="ALL" @selected(request('trang_thai', 'ALL') === 'ALL')>Tất cả trạng thái</option>
                        <option value="1" @selected(request('trang_thai') === '1')>Đang hoạt động</option>
                        <option value="0" @selected(request('trang_thai') === '0')>Tạm đóng</option>
                    </select>
                    <button type="submit" class="px-4 py-2 rounded-xl bg-primary-container text-on-primary text-sm font-bold cursor-pointer">
                        Tìm kiếm
                    </button>
                    <span class="font-label-md text-label-md text-outline">
                        Hiển thị <strong id="visibleDeptCount">{{ $tongPhongBan }}</strong> / {{ $totalDepartments }} phòng ban
                    </span>
                    @if($hasSearch)
                        <a href="{{ route('phong_ban.index') }}" class="font-label-sm text-label-sm text-secondary hover:underline">
                            Đặt lại
                        </a>
                    @endif
                </div>
            </form>

            @if($totalDepartments === 0)
                <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-10 text-center text-on-surface">
                    <div class="font-bold text-base">Chưa có dữ liệu phòng ban</div>
                    <p class="text-sm text-outline mt-1">Hiện chưa có phòng ban nào được khai báo trong hệ thống.</p>
                </div>
            @elseif($phongBans->isEmpty() && $hasSearch)
                <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-10 text-center text-on-surface">
                    <div class="font-bold text-base">Không tìm thấy phòng ban phù hợp</div>
                    <p class="text-sm text-outline mt-1">Không có phòng ban nào khớp với từ khóa "{{ request('keyword') }}".</p>
                </div>
            @endif

            <!-- DANH SÁCH THẺ CÁC PHÒNG BAN (Lưới 2 cột + Nút Xóa phòng ban) -->
            <div id="deptCardsGrid"
                style="display: grid; grid-template-columns: repeat(auto-fit, minmax(460px, 1fr)); gap: 20px;">
                @foreach($phongBans as $pb)
                    @php
                        $tenKhongTienTo = trim(preg_replace('/^Phòng\s+/iu', '', $pb->ten_phong_ban));
                        $tuList = preg_split('/\s+/', $tenKhongTienTo);
                        $maVietTat = collect($tuList)->map(fn($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');
                        if (mb_strlen($maVietTat) > 3) {
                            $maVietTat = mb_substr($maVietTat, 0, 3);
                        }

                        $dsNvPhong = $pb->phongBanNhanVien;
                        $soNvPhong = $dsNvPhong->count();
                        $tyTrongNhanSu = $tongNhanSuToanCongTy > 0 ? round(($soNvPhong / $tongNhanSuToanCongTy) * 100, 1) : 0;

                        $isActive = in_array((string)($pb->trang_thai ?? '1'), ['1', 'Đang hoạt động', 'ACTIVE'], true);
                        $tenTrangThai = $isActive ? 'Đang hoạt động' : 'Tạm đóng';

                        $tp = $pb->truongPhong;
                        if (!$tp) {
                            $tp = $dsNvPhong->first(function ($nv) {
                                $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                                return str_contains($cv, 'trưởng phòng');
                            });
                        }

                        $tpInitials = 'TP';
                        if ($tp) {
                            $parts = preg_split('/\s+/', trim($tp->ho_va_ten));
                            $tpInitials = count($parts) >= 2
                                ? mb_substr($parts[0], 0, 1) . mb_substr(end($parts), 0, 1)
                                : mb_substr($tp->ho_va_ten, 0, 2);
                        }

                        $soPhoPhong = $dsNvPhong->filter(function ($nv) use ($tp) {
                            if ($tp && $nv->ma_nhan_vien === $tp->ma_nhan_vien) return false;
                            $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                            return str_contains($cv, 'phó phòng') || str_contains($cv, 'giám đốc');
                        })->count();

                        $searchDept = mb_strtolower($pb->ma_phong_ban . ' ' . $pb->ten_phong_ban . ' ' . ($tp->ho_va_ten ?? ''));
                    @endphp

                    <div class="dept-card bg-surface-container-lowest rounded-2xl shadow-sm hover:shadow-md transition-all"
                        style="display: flex; flex-direction: column; justify-content: space-between; padding: 22px; border: 1px solid #e2e8f0; border-top: 4px solid {{ $isActive ? '#0f294a' : '#f59e0b' }}; opacity: {{ $isActive ? '1' : '0.88' }};"
                        data-search="{{ $searchDept }}">
                        
                        <div>
                            <!-- Top card: Logo + Tên phòng + Nút Xóa -->
                            <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 12px;">
                                <div style="display: flex; align-items: center; gap: 14px; min-width: 0;">
                                    <div style="width: 52px; height: 52px; flex-shrink: 0; border-radius: 14px; background: linear-gradient(135deg, #e0e7ff 0%, #dbeafe 100%); color: #1e3a8a; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 17px; box-shadow: inset 0 0 0 1px #bfdbfe;">
                                        {{ $maVietTat ?: 'PB' }}
                                    </div>

                                    <div style="min-width: 0;">
                                        <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                            <span class="font-mono" style="font-size: 12px; color: #475569; font-weight: 700; background-color: #f1f5f9; padding: 2px 8px; border-radius: 6px;">
                                                {{ $pb->ma_phong_ban }}
                                            </span>
                                            <span style="display: inline-flex; align-items: center; gap: 5px; padding: 2px 10px; border-radius: 999px; font-size: 11px; font-weight: 700; background-color: {{ $isActive ? '#dcfce7' : '#fef3c7' }}; color: {{ $isActive ? '#15803d' : '#b45309' }};">
                                                <span style="width: 6px; height: 6px; border-radius: 50%; background-color: {{ $isActive ? '#16a34a' : '#d97706' }};"></span>
                                                {{ $tenTrangThai }}
                                            </span>
                                        </div>
                                        <h2 class="font-headline-md text-headline-md text-primary font-bold truncate" style="margin-top: 4px;">
                                            {{ $pb->ten_phong_ban }}
                                        </h2>
                                    </div>
                                </div>

                                <!-- Cụm Badge sĩ số + Nút Xóa phòng -->
                                <div style="display: flex; align-items: center; gap: 6px; flex-shrink: 0;">
                                    <span style="display: inline-flex; align-items: center; gap: 4px; padding: 5px 11px; border-radius: 999px; background-color: #eff6ff; color: #1d4ed8; font-size: 12.5px; font-weight: 800; border: 1px solid #bfdbfe;">
                                        <span class="material-symbols-outlined" style="font-size: 15px;">group</span>
                                        {{ $soNvPhong }} nhân sự
                                    </span>

                                    @if($canManageDepartments)
                                        <form method="POST" action="{{ route('phong_ban.destroy', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                            onsubmit="return confirm('Xác nhận xóa {{ $pb->ten_phong_ban }} ({{ $pb->ma_phong_ban }}) khỏi hệ thống?')"
                                            style="margin: 0;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                style="width: 32px; height: 32px; border-radius: 8px; background-color: #fef2f2; color: #dc2626; border: 1px solid #fecaca; display: inline-flex; align-items: center; justify-content: center; cursor: pointer;"
                                                title="Xóa phòng ban">
                                                <span class="material-symbols-outlined" style="font-size: 17px;">delete</span>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <!-- Mô tả phòng ban -->
                            <p class="font-body-sm text-body-sm text-on-surface-variant"
                                style="margin-top: 12px; line-height: 1.5; min-height: 40px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;">
                                {{ $pb->mo_ta ?? 'Đơn vị chuyên môn trực thuộc hệ thống vận hành doanh nghiệp.' }}
                            </p>

                            <!-- Thanh tỷ trọng nhân sự -->
                            <div style="margin-top: 12px;">
                                <div style="display: flex; justify-content: space-between; font-size: 11px; color: #64748b; margin-bottom: 4px;">
                                    <span>Tỷ trọng biên chế toàn công ty</span>
                                    <strong style="color: #0f294a;">{{ $tyTrongNhanSu }}% ({{ $soNvPhong }}/{{ $tongNhanSuToanCongTy }} NV)</strong>
                                </div>
                                <div style="width: 100%; height: 6px; background-color: #f1f5f9; border-radius: 999px; overflow: hidden;">
                                    <div style="width: {{ max($tyTrongNhanSu, $soNvPhong > 0 ? 4 : 0) }}%; height: 100%; background-color: #2563eb; border-radius: 999px;"></div>
                                </div>
                            </div>
                        </div>

                        <div style="margin-top: 16px; display: flex; flex-direction: column; gap: 14px;">
                            <!-- Khung Trưởng phòng phụ trách -->
                            <div style="padding: 12px 14px; border-radius: 12px; display: flex; align-items: center; justify-content: space-between; gap: 10px; background-color: {{ $tp ? '#fffbeb' : '#f8fafc' }}; border: 1px solid {{ $tp ? '#fde68a' : '#e2e8f0' }};">
                                <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
                                    <div style="width: 38px; height: 38px; flex-shrink: 0; border-radius: 10px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 12px; background-color: {{ $tp ? '#f59e0b' : '#cbd5e1' }}; color: #ffffff;">
                                        {{ mb_strtoupper($tpInitials) }}
                                    </div>
                                    <div style="display: flex; flex-direction: column; min-width: 0;">
                                        <span style="font-size: 11px; font-weight: 600; color: {{ $tp ? '#b45309' : '#64748b' }};">
                                            Trưởng phòng phụ trách
                                        </span>
                                        @if($tp)
                                            <span style="font-size: 13.5px; font-weight: 700; color: #78350f; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                                {{ $tp->ho_va_ten }} <span style="font-weight: 600; font-size: 12px; color: #b45309;">({{ $tp->ma_nhan_vien }})</span>
                                            </span>
                                        @else
                                            <span style="font-size: 13px; font-style: italic; color: #64748b;">
                                                Chưa bổ nhiệm Trưởng phòng
                                            </span>
                                        @endif
                                    </div>
                                </div>

                                @if($soPhoPhong > 0)
                                    <span style="font-size: 11px; font-weight: 700; color: #1d4ed8; background-color: #dbeafe; padding: 3px 8px; border-radius: 999px; white-space: nowrap; flex-shrink: 0;">
                                        +{{ $soPhoPhong }} Quản lý
                                    </span>
                                @endif
                            </div>

                            <!-- Footer nút thao tác -->
                            @php
                                $scopes22 = \App\Http\Middleware\CheckScope::resolveScopesForFunction('NS_022');
                                $canViewThisDept = in_array('PV_CongTy', $scopes22, true)
                                    || in_array('PV_HeThong', $scopes22, true)
                                    || (in_array('PV_PhongBan', $scopes22, true) && $userDepartmentCode === $pb->ma_phong_ban);
                            @endphp
                            <div style="display: flex; align-items: center; justify-content: flex-end; gap: 8px; padding-top: 12px; border-top: 1px solid #f1f5f9;">
                                @if($canViewThisDept)
                                    <a href="{{ route('phong_ban.index_show', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                        style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 14px; border-radius: 10px; background-color: #f1f5f9; color: #0f294a; font-size: 12.5px; font-weight: 700; text-decoration: none;"
                                        class="hover:bg-surface-container-high transition-all">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">info</span>
                                        <span>Chi tiết phòng</span>
                                    </a>
                                    <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                        style="display: inline-flex; align-items: center; gap: 5px; padding: 8px 14px; border-radius: 10px; background-color: #0f294a; color: #ffffff; font-size: 12.5px; font-weight: 700; text-decoration: none;"
                                        class="hover:bg-primary-container transition-all">
                                        <span class="material-symbols-outlined" style="font-size: 16px;">groups</span>
                                        <span>Nhân viên ({{ $soNvPhong }})</span>
                                    </a>
                                @else
                                    <span style="font-size: 12px; color: #94a3b8; font-style: italic;">Ngoài phạm vi quản lý</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>

    <!-- MODAL 1: THÊM PHÒNG BAN MỚI -->
    <div id="modalCreateDept" class="fixed inset-0 hidden items-center justify-center"
        style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(15, 23, 42, 0.6); padding: 16px;">
        <div class="bg-white rounded-2xl shadow-2xl w-full" style="max-width: 500px; overflow: hidden;">
            <div style="padding: 18px 22px; border-bottom: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between;">
                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="width: 38px; height: 38px; border-radius: 10px; background-color: #dbeafe; color: #1d4ed8; display: flex; align-items: center; justify-content: center;">
                        <span class="material-symbols-outlined" style="font-size: 20px;">add_business</span>
                    </div>
                    <h3 style="margin: 0; font-size: 17px; font-weight: 800; color: #0f294a;">Thêm Phòng ban Mới</h3>
                </div>
                <button type="button" onclick="closeModal('modalCreateDept')" style="background: none; border: none; color: #64748b; cursor: pointer;">
                    <span class="material-symbols-outlined" style="font-size: 22px;">close</span>
                </button>
            </div>

            <form method="POST" action="{{ route('phong_ban.store') }}" style="padding: 20px 22px; display: flex; flex-direction: column; gap: 14px;">
                @csrf
                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Mã phòng ban <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="ma_phong_ban" required placeholder="VD: PB_KyThuat, PB_NhanSu..."
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px;" />
                </div>

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Tên phòng ban <span style="color: #dc2626;">*</span>
                    </label>
                    <input type="text" name="ten_phong_ban" required placeholder="VD: Phòng Kỹ thuật Hệ thống"
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px;" />
                </div>

                <input type="hidden" name="trang_thai" value="1" />

                <div>
                    <label style="display: block; font-size: 13px; font-weight: 700; color: #334155; margin-bottom: 5px;">
                        Mô tả chức năng, nhiệm vụ
                    </label>
                    <textarea name="mo_ta" rows="3" placeholder="Nhập mô tả ngắn gọn về nhiệm vụ của phòng ban..."
                        style="width: 100%; padding: 9px 12px; border-radius: 10px; border: 1px solid #cbd5e1; font-size: 13.5px; resize: vertical;"></textarea>
                </div>

                <div style="display: flex; justify-content: flex-end; gap: 10px; padding-top: 8px; border-top: 1px solid #f1f5f9;">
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

    <!-- MODAL 2: SƠ ĐỒ CÂY TỔ CHỨC DOANH NGHIỆP -->
    <div id="modalOrgTree" class="fixed inset-0 hidden items-center justify-center"
        style="position: fixed; inset: 0; z-index: 9999; background-color: rgba(15, 23, 42, 0.65); padding: 16px;">
        
        <div class="bg-surface-container-lowest rounded-2xl shadow-2xl w-full flex flex-col overflow-hidden"
            style="max-width: 1280px; max-height: 90vh; display: flex; flex-direction: column;">
            
            <div class="flex items-center justify-between px-6 py-4 border-b border-surface-container-low bg-surface-container-lowest" style="flex-shrink: 0;">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary text-on-primary flex items-center justify-center shadow-xs">
                        <span class="material-symbols-outlined text-[22px]">account_tree</span>
                    </div>
                    <div>
                        <h3 class="font-headline-md text-headline-md text-primary font-bold">
                            Sơ đồ Cây Cơ cấu Tổ chức Doanh nghiệp
                        </h3>
                        <p class="font-body-sm text-[12px] text-outline">
                            Tổng hợp trực tiếp từ dữ liệu nhân sự: <strong>{{ $tongPhongBan }}</strong> phòng ban • <strong>{{ $tongNhanSuToanCongTy }}</strong> nhân viên
                        </p>
                    </div>
                </div>

                <button type="button" onclick="closeModal('modalOrgTree')"
                    class="w-9 h-9 rounded-xl bg-surface-container hover:bg-error-container hover:text-error flex items-center justify-center text-outline transition-colors cursor-pointer">
                    <span class="material-symbols-outlined text-[20px]">close</span>
                </button>
            </div>

            <div style="flex: 1; min-height: 0; overflow: auto; padding: 28px 24px; background-color: #f8fafc;">
                <div style="min-width: 960px; display: flex; flex-direction: column; align-items: center;">
                    <div class="rounded-2xl shadow-md text-center"
                        style="background: linear-gradient(135deg, #0f294a 0%, #1e40af 100%); color: #ffffff; padding: 18px 28px; min-width: 340px; border: 2px solid #93c5fd;">
                        <div style="font-size: 11px; text-transform: uppercase; letter-spacing: 0.08em; opacity: 0.85; font-weight: 700;">
                            Cơ quan điều hành cao nhất
                        </div>
                        <div style="font-size: 18px; font-weight: 800; margin-top: 2px;">
                            TẬP ĐOÀN / DOANH NGHIỆP LiHKn
                        </div>
                        <div style="margin-top: 8px; display: inline-flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.15); padding: 4px 14px; border-radius: 999px; font-size: 12px; font-weight: 600;">
                            <span>{{ $tongPhongBan }} Phòng ban</span>
                            <span>•</span>
                            <span>{{ $tongNhanSuToanCongTy }} Nhân sự toàn hệ thống</span>
                        </div>

                        @if($banGiamDoc->isNotEmpty())
                            <div style="margin-top: 12px; padding-top: 10px; border-top: 1px solid rgba(255,255,255,0.2); display: flex; flex-wrap: wrap; justify-content: center; gap: 8px;">
                                @foreach($banGiamDoc as $gd)
                                    <span style="background: #ffffff; color: #0f294a; padding: 3px 10px; border-radius: 8px; font-size: 11px; font-weight: 700;">
                                        {{ $gd->chucVu->ten_chuc_vu ?? 'Giám đốc' }}: {{ $gd->ho_va_ten }}
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <div style="width: 2px; height: 28px; background-color: #94a3b8;"></div>

                    @if($tongPhongBan > 1)
                        <div style="width: calc(100% - 220px); height: 2px; background-color: #94a3b8;"></div>
                    @endif

                    <div style="display: grid; grid-template-columns: repeat({{ max($tongPhongBan, 1) }}, minmax(230px, 1fr)); gap: 18px; width: 100%;">
                        @foreach($phongBans as $pb)
                            @php
                                $dsNv = $pb->phongBanNhanVien;
                                $tongNvPb = $dsNv->count();

                                $tpNode = $pb->truongPhong;
                                if (!$tpNode) {
                                    $tpNode = $dsNv->first(function ($nv) {
                                        $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                                        return str_contains($cv, 'trưởng phòng');
                                    });
                                }

                                $soQuanLyPb = $dsNv->filter(function ($nv) {
                                    $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                                    return str_contains($cv, 'trưởng phòng') || str_contains($cv, 'phó phòng') || str_contains($cv, 'giám đốc');
                                })->count();

                                $soNhanVienThuong = max($tongNvPb - $soQuanLyPb, 0);
                                $soDangLam = $dsNv->whereIn('trang_thai_nhan_vien', ['Đang làm việc', 'Chính thức', 'ACTIVE'])->count();
                            @endphp

                            <div style="display: flex; flex-direction: column; align-items: center;">
                                <div style="width: 2px; height: 22px; background-color: #94a3b8;"></div>

                                <div class="bg-white rounded-2xl shadow-sm w-full flex flex-col justify-between"
                                    style="border: 1px solid #cbd5e1; border-top: 4px solid #1d4ed8; padding: 16px; height: 100%;">
                                    
                                    <div>
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="font-mono text-[11px] font-bold px-2 py-0.5 rounded bg-blue-50 text-blue-800">
                                                {{ $pb->ma_phong_ban }}
                                            </span>
                                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                                {{ $tongNvPb }} nhân sự
                                            </span>
                                        </div>

                                        <h4 class="font-bold text-primary text-[15px] mt-2">
                                            {{ $pb->ten_phong_ban }}
                                        </h4>

                                        <div class="mt-3 p-2.5 rounded-xl" style="background-color: #fffbeb; border: 1px solid #fde68a;">
                                            <div style="font-size: 10px; text-transform: uppercase; font-weight: 700; color: #b45309;">
                                                Trưởng phòng phụ trách
                                            </div>
                                            @if($tpNode)
                                                <div style="font-size: 13px; font-weight: 700; color: #78350f; margin-top: 2px;">
                                                    {{ $tpNode->ho_va_ten }}
                                                </div>
                                                <div style="font-size: 11px; color: #92400e;">
                                                    Mã NV: {{ $tpNode->ma_nhan_vien }}
                                                </div>
                                            @else
                                                <div style="font-size: 12px; font-style: italic; color: #64748b; margin-top: 2px;">
                                                    Chưa bổ nhiệm
                                                </div>
                                            @endif
                                        </div>

                                        <div class="mt-3 pt-2.5 border-t border-slate-100 flex flex-col gap-1.5 text-[12px] text-slate-600">
                                            <div class="flex justify-between">
                                                <span>Cán bộ quản lý:</span>
                                                <strong class="text-slate-900">{{ $soQuanLyPb }} người</strong>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Chuyên viên / NV:</span>
                                                <strong class="text-slate-900">{{ $soNhanVienThuong }} người</strong>
                                            </div>
                                            <div class="flex justify-between">
                                                <span>Đang làm việc:</span>
                                                <strong class="text-emerald-700">{{ $soDangLam }} / {{ $tongNvPb }}</strong>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-3 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                                        <a href="{{ route('phong_ban.index_show', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                            class="text-[11px] font-bold text-slate-600 hover:text-primary">
                                            Hồ sơ phòng
                                        </a>
                                        <a href="{{ route('phong_ban.nhan_vien', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                            class="text-[11px] font-bold text-primary hover:underline">
                                            Xem {{ $tongNvPb }} nhân viên →
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    @if($nhanSuChuaPhanPhong > 0)
                        <div class="mt-5 px-4 py-2 rounded-full bg-amber-50 border border-amber-200 text-amber-900 text-xs font-semibold">
                            Lưu ý: Hiện còn <strong>{{ $nhanSuChuaPhanPhong }}</strong> nhân sự chưa được phân vào phòng ban nào.
                        </div>
                    @endif
                </div>
            </div>

            <div class="px-6 py-3 border-t border-surface-container-low bg-surface-container-lowest flex items-center justify-between" style="flex-shrink: 0;">
                <span class="text-xs text-outline">
                    * Số liệu cập nhật tự động theo trạng thái phân bổ nhân sự hiện tại trong cơ sở dữ liệu.
                </span>
                <button type="button" onclick="closeModal('modalOrgTree')"
                    class="px-5 py-2 rounded-xl bg-primary text-on-primary font-label-md text-label-md font-semibold hover:bg-primary-container cursor-pointer">
                    Đóng sơ đồ
                </button>
            </div>
        </div>
    </div>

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

        function filterDeptCards() {
            const kw = (document.getElementById('searchDeptInput')?.value || '').toLowerCase().trim();
            const cards = document.querySelectorAll('.dept-card');
            let count = 0;

            cards.forEach(card => {
                const text = card.getAttribute('data-search') || '';
                if (!kw || text.includes(kw)) {
                    card.style.display = 'flex';
                    count++;
                } else {
                    card.style.display = 'none';
                }
            });

            const countEl = document.getElementById('visibleDeptCount');
            if (countEl) countEl.textContent = count;
        }
    </script>
@endsection