@php
    $isModalContent = request()->boolean('modal');
    $isModalShell = !empty($asModal) && !$isModalContent;
@endphp

@if($isModalShell)
    {{-- ===================================================================== --}}
    {{-- CHẾ ĐỘ 1: VỎ KHUNG MODAL + SCRIPT (Nhúng vào cuối phongban/index)     --}}
    {{-- ===================================================================== --}}
    <div id="orgChartModal"
        style="display: none; position: fixed; inset: 0; z-index: 999999; background-color: rgba(15, 23, 42, 0.6); backdrop-filter: blur(6px); align-items: center; justify-content: center; padding: 96px 24px 20px 312px;">
        
        <div style="background-color: #ffffff; width: 100%; max-width: 1040px; max-height: calc(100vh - 116px); border-radius: 24px; box-shadow: 0 25px 60px -15px rgba(15, 23, 42, 0.4); display: flex; flex-direction: column; overflow: hidden;">
            
            <!-- Thanh tiêu đề hợp nhất -->
            <div style="padding: 16px 24px; background: linear-gradient(to right, #ffffff, #f8fafc); border-bottom: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 14px; flex-shrink: 0;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <div style="width: 42px; height: 42px; border-radius: 13px; background: linear-gradient(135deg, #0f294a 0%, #2563eb 100%); color: #ffffff; display: flex; align-items: center; justify-content: center;">
                        <span class="material-symbols-outlined" style="font-size: 22px;">account_tree</span>
                    </div>
                    <div>
                        <div style="display: flex; align-items: center; gap: 8px; padding-top: 2px;">
                            <h3 style="margin: 0; font-size: 16.5px; font-weight: 800; color: #0f172a; line-height: 1.4;">Sơ đồ Cây Cơ cấu Tổ chức</h3>
                        </div>
                        <p style="margin: 2px 0 0 0; font-size: 12px; color: #64748b; line-height: 1.4;">Hệ thống phân cấp Ban điều hành, Đơn vị và Phòng ban trực thuộc</p>
                    </div>
                </div>

                <div style="display: flex; align-items: center; gap: 10px;">
                    <div style="position: relative; width: 250px;">
                        <span class="material-symbols-outlined" style="position: absolute; left: 11px; top: 50%; transform: translateY(-50%); font-size: 18px; color: #94a3b8;">search</span>
                        <input type="text" oninput="filterTree(this.value)" placeholder="Tìm phòng ban, trưởng phòng..."
                            style="width: 100%; padding: 8px 12px 8px 34px; border-radius: 11px; border: 1px solid #cbd5e1; background-color: #f8fafc; font-size: 12.5px; color: #0f172a; outline: none;" />
                    </div>

                    <button type="button" onclick="closeOrgChartModal()"
                        style="width: 36px; height: 36px; border-radius: 11px; background-color: #f1f5f9; color: #475569; border: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 15px; cursor: pointer;"
                        title="Đóng (ESC)">
                        ✕
                    </button>
                </div>
            </div>

            <!-- Vùng hiển thị nội dung sơ đồ -->
            <div id="orgChartBody" style="flex: 1; overflow: auto; min-height: 280px; background-color: #f8fafc;">
                <div style="padding: 72px 20px; text-align: center; font-size: 13.5px; font-weight: 600; color: #64748b;">
                    Đang tải dữ liệu sơ đồ tổ chức...
                </div>
            </div>

            <!-- Chân khung -->
            <div style="padding: 10px 24px; background-color: #ffffff; border-top: 1px solid #e2e8f0; display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 10px; font-size: 11.5px; color: #64748b; flex-shrink: 0;">
                <div style="display: flex; align-items: center; gap: 16px;">
                    <span style="display: inline-flex; align-items: center; gap: 6px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #0f294a;"></span>
                        Phòng đang hoạt động
                    </span>
                    <span style="display: inline-flex; align-items: center; gap: 6px;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background-color: #f59e0b;"></span>
                        Phòng tạm ngưng
                    </span>
                    <span style="color: #94a3b8;">• Bấm vào tên phòng ban để xem chi tiết nhân sự</span>
                </div>
                <button type="button" onclick="closeOrgChartModal()"
                    style="padding: 5px 14px; border-radius: 8px; background-color: #f1f5f9; color: #334155; font-weight: 700; border: none; cursor: pointer;">
                    Đóng cửa sổ
                </button>
            </div>
        </div>
    </div>

    <script>
        let orgChartLoaded = false;

        async function openOrgChartModal() {
            const modal = document.getElementById('orgChartModal');
            const body = document.getElementById('orgChartBody');

            if (modal.parentElement !== document.body) {
                document.body.appendChild(modal);
            }

            modal.style.paddingLeft = window.innerWidth >= 1024 ? '312px' : '16px';
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';

            if (!orgChartLoaded) {
                try {
                    const res = await fetch("{{ route('phong_ban.org_chart') }}?modal=1", {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' }
                    });
                    const html = await res.text();
                    body.innerHTML = html;
                    orgChartLoaded = true;
                } catch (e) {
                    body.innerHTML = '<div style="padding: 64px 20px; text-align: center; font-size: 14px; font-weight: 700; color: #e11d48;">Không thể tải sơ đồ cơ cấu tổ chức.</div>';
                }
            }
        }

        function closeOrgChartModal() {
            const modal = document.getElementById('orgChartModal');
            modal.style.display = 'none';
            document.body.style.overflow = '';
        }

        function filterTree(q) {
            const kw = q.toLowerCase().trim();
            document.querySelectorAll('#orgChartBody .tree-node, .tree-node').forEach(el => {
                const match = !kw || el.dataset.key.includes(kw);
                el.style.opacity = match ? '1' : '0.22';
                el.style.transform = (kw && match) ? 'translateY(-3px)' : 'none';
            });
        }

        document.getElementById('orgChartModal')?.addEventListener('click', function (e) {
            if (e.target === this) closeOrgChartModal();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') closeOrgChartModal();
        });
    </script>

@else
    {{-- ===================================================================== --}}
    {{-- CHẾ ĐỘ 2: NỘI DUNG SƠ ĐỒ CÂY (Cho cả AJAX Modal lẫn trang độc lập)    --}}
    {{-- ===================================================================== --}}
    @if(!$isModalContent)
        @extends('layout.app')
        @section('content')
    @endif

    <style>
        .org-tree ul { padding-top: 24px; position: relative; display: flex; justify-content: center; gap: 16px; margin: 0; padding-left: 0; list-style: none; }
        .org-tree li { position: relative; padding: 24px 4px 0; display: flex; flex-direction: column; align-items: center; text-align: center; }
        .org-tree li::before, .org-tree li::after { content: ''; position: absolute; top: 0; right: 50%; border-top: 2px solid #cbd5e1; width: 50%; height: 24px; }
        .org-tree li::after { right: auto; left: 50%; border-left: 2px solid #cbd5e1; }
        .org-tree li:only-child::before, .org-tree li:only-child::after { display: none; }
        .org-tree li:only-child { padding-top: 0; }
        .org-tree li:first-child::before, .org-tree li:last-child::after { border: none; }
        .org-tree li:last-child::before { border-right: 2px solid #cbd5e1; border-radius: 0 10px 0 0; }
        .org-tree li:first-child::after { border-radius: 10px 0 0 0; }
        .org-tree ul ul::before { content: ''; position: absolute; top: 0; left: 50%; border-left: 2px solid #cbd5e1; height: 24px; }
    </style>

    <div class="{{ $isModalContent ? '' : 'max-w-[1440px] mx-auto p-space-lg space-y-5' }}">
        @if(!$isModalContent)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 text-xs font-bold text-blue-700">
                        <span class="px-2.5 py-0.5 rounded-full bg-blue-50">NS-025</span>
                        <span>• {{ $tongDonVi }} Đơn vị • {{ $tongPhongBan }} Phòng ban • {{ $tongNhanSu }} Nhân sự</span>
                    </div>
                    <h1 class="text-xl font-extrabold text-slate-900 mt-1">Sơ đồ Cây Cơ cấu Tổ chức</h1>
                </div>

                <div class="flex items-center gap-2">
                    <input type="text" oninput="filterTree(this.value)" placeholder="Tìm phòng ban, trưởng phòng..."
                        class="px-3.5 py-2 rounded-xl border border-slate-300 text-sm bg-slate-50 w-64 focus:outline-none focus:border-blue-600" />
                    <a href="{{ route('phong_ban.index') }}"
                        class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-bold">
                        ← Danh sách phòng
                    </a>
                </div>
            </div>
        @endif

        <div class="{{ $isModalContent ? '' : 'bg-white rounded-2xl border border-slate-200' }} overflow-x-auto"
            style="padding: {{ $isModalContent ? '22px 24px 32px' : '32px' }}; background-color: #f8fafc; background-image: radial-gradient(#cbd5e1 1px, transparent 1px); background-size: 20px 20px;">
            
            @if($isModalContent)
                <div style="display: flex; justify-content: center; margin-bottom: 20px;">
                    <div style="display: inline-flex; align-items: center; gap: 14px; padding: 6px 18px; border-radius: 999px; background-color: #ffffff; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04); font-size: 12px; font-weight: 700; color: #334155;">
                        <span style="display: inline-flex; align-items: center; gap: 5px; color: #1d4ed8;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">corporate_fare</span>
                            {{ $tongDonVi }} Đơn vị
                        </span>
                        <span style="color: #cbd5e1;">|</span>
                        <span style="display: inline-flex; align-items: center; gap: 5px; color: #0f766e;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">domain</span>
                            {{ $tongPhongBan }} Phòng ban
                        </span>
                        <span style="color: #cbd5e1;">|</span>
                        <span style="display: inline-flex; align-items: center; gap: 5px; color: #b45309;">
                            <span class="material-symbols-outlined" style="font-size: 16px;">groups</span>
                            {{ $tongNhanSu }} Nhân sự
                        </span>
                    </div>
                </div>
            @endif

            <div class="org-tree min-w-max mx-auto flex justify-center">
                <ul style="padding-top: 0;">
                    <li style="padding-top: 0;">
                        <!-- Cấp 1: Ban Giám đốc -->
                        <div style="padding: 16px 26px; border-radius: 18px; background: linear-gradient(135deg, #0b132b 0%, #1c2541 55%, #1e3a8a 100%); color: #ffffff; box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.32); border: 1px solid rgba(96, 165, 250, 0.45); min-width: 310px;">
                            <div style="display: inline-flex; align-items: center; gap: 5px; padding: 2px 10px; border-radius: 999px; background-color: rgba(59, 130, 246, 0.2); border: 1px solid rgba(147, 197, 253, 0.3); font-size: 10px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.08em; color: #93c5fd;">
                                <span class="material-symbols-outlined" style="font-size: 13px;">stars</span>
                                Ban Điều Hành
                            </div>
                            <div style="font-size: 16px; font-weight: 800; margin-top: 6px; letter-spacing: 0.02em;">BAN GIÁM ĐỐC CÔNG TY</div>
                            @if($banGiamDoc->isNotEmpty())
                                <div style="margin-top: 12px; display: flex; flex-wrap: wrap; justify-content: center; gap: 7px;">
                                    @foreach($banGiamDoc as $gd)
                                        <span style="padding: 5px 11px; border-radius: 9px; background-color: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.14); font-size: 11.5px; font-weight: 600; color: #f8fafc;">
                                            {{ $gd->ho_va_ten }} <span style="color: #93c5fd;">({{ $gd->chucVu->ten_chuc_vu ?? 'GĐ' }})</span>
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        <!-- Cấp 2: Đơn vị -->
                        @if($donVis->isNotEmpty())
                            <ul>
                                @foreach($donVis as $dv)
                                    <li>
                                        <div style="padding: 12px 20px; border-radius: 14px; background-color: #ffffff; border: 1.5px solid #3b82f6; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.08); min-width: 220px;">
                                            <span class="font-mono" style="font-size: 10.5px; font-weight: 800; color: #1d4ed8; background-color: #eff6ff; padding: 2px 9px; border-radius: 6px; border: 1px solid #dbeafe;">{{ $dv->ma_don_vi }}</span>
                                            <div style="font-size: 13.5px; font-weight: 800; color: #0f172a; margin-top: 6px;">{{ $dv->ten_don_vi }}</div>
                                        </div>

                                        <!-- Cấp 3: Phòng ban -->
                                        @if($dv->phongBans->isNotEmpty())
                                            <ul>
                                                @foreach($dv->phongBans as $pb)
                                                    @php
                                                        $tp = null;
                                                        foreach ($pb->phongBanNhanVien as $nvItem) {
                                                            $cvName = mb_strtolower($nvItem->chucVu->ten_chuc_vu ?? '');
                                                            if (str_contains($cvName, 'trưởng phòng')) {
                                                                $tp = $nvItem;
                                                                break;
                                                            }
                                                        }
                                                        if (!$tp) {
                                                            $tp = $pb->truongPhong;
                                                        }
                                                        $searchKey = mb_strtolower($pb->ma_phong_ban . ' ' . $pb->ten_phong_ban . ' ' . ($tp->ho_va_ten ?? ''));
                                                    @endphp
                                                    <li>
                                                        <div class="tree-node"
                                                            data-key="{{ $searchKey }}"
                                                            style="width: 220px; padding: 14px; border-radius: 15px; background-color: #ffffff; border: 1px solid #e2e8f0; border-top: 4px solid {{ $pb->trang_thai ? '#0f294a' : '#f59e0b' }}; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.05); text-align: left; transition: all 0.2s ease;">
                                                            
                                                            <div style="display: flex; align-items: center; justify-content: space-between; font-size: 10.5px;">
                                                                <span class="font-mono" style="font-weight: 700; color: #64748b; background-color: #f8fafc; padding: 1px 6px; border-radius: 4px;">{{ $pb->ma_phong_ban }}</span>
                                                                <span style="font-weight: 800; color: #1d4ed8; background-color: #eff6ff; padding: 2px 8px; border-radius: 999px; border: 1px solid #dbeafe;">{{ $pb->phongBanNhanVien->count() }} NV</span>
                                                            </div>

                                                            <a href="{{ route('phong_ban.index_show', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                                                style="display: block; font-size: 13.5px; font-weight: 800; color: #0f172a; text-decoration: none; margin-top: 7px; line-height: 1.3;">
                                                                {{ $pb->ten_phong_ban }}
                                                            </a>

                                                            <div style="margin-top: 9px; padding-top: 8px; border-top: 1px dashed #e2e8f0; font-size: 11px; color: #475569; display: flex; align-items: flex-start; gap: 4px;">
                                                                <span style="color: #94a3b8; font-weight: 600; flex-shrink: 0;">TP:</span>
                                                                <strong style="color: {{ $tp ? '#b45309' : '#94a3b8' }}; font-style: {{ $tp ? 'normal' : 'italic' }}; line-height: 1.35;">{{ $tp->ho_va_ten ?? 'Chưa bổ nhiệm' }}</strong>
                                                            </div>

                                                            @if($pb->boPhans->isNotEmpty())
                                                                <div style="margin-top: 8px; display: flex; flex-wrap: wrap; gap: 4px;">
                                                                    @foreach($pb->boPhans as $bp)
                                                                        <span style="padding: 2px 7px; border-radius: 6px; background-color: #f1f5f9; border: 1px solid #e2e8f0; font-size: 10px; font-weight: 600; color: #475569;">{{ $bp->ten_bo_phan }}</span>
                                                                    @endforeach
                                                                </div>
                                                            @endif
                                                        </div>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                </ul>
            </div>
        </div>
    </div>

    @if(!$isModalContent)
        <script>
            function filterTree(q) {
                const kw = q.toLowerCase().trim();
                document.querySelectorAll('.tree-node').forEach(el => {
                    const match = !kw || el.dataset.key.includes(kw);
                    el.style.opacity = match ? '1' : '0.25';
                    el.style.outline = (kw && match) ? '2px solid #2563eb' : 'none';
                });
            }
        </script>
        @endsection
    @endif
@endif