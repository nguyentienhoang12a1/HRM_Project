@extends('layout.app')

@section('content')
    <style>
        .org-tree ul { padding-top: 22px; position: relative; display: flex; justify-content: center; gap: 18px; margin: 0; padding-left: 0; list-style: none; }
        .org-tree li { position: relative; padding: 22px 6px 0; display: flex; flex-direction: column; align-items: center; text-align: center; }
        .org-tree li::before, .org-tree li::after { content: ''; position: absolute; top: 0; right: 50%; border-top: 2px solid #cbd5e1; width: 50%; height: 22px; }
        .org-tree li::after { right: auto; left: 50%; border-left: 2px solid #cbd5e1; }
        .org-tree li:only-child::before, .org-tree li:only-child::after { display: none; }
        .org-tree li:only-child { padding-top: 0; }
        .org-tree li:first-child::before, .org-tree li:last-child::after { border: none; }
        .org-tree li:last-child::before { border-right: 2px solid #cbd5e1; border-radius: 0 8px 0 0; }
        .org-tree li:first-child::after { border-radius: 8px 0 0 0; }
        .org-tree ul ul::before { content: ''; position: absolute; top: 0; left: 50%; border-left: 2px solid #cbd5e1; height: 22px; }
    </style>

    <div class="max-w-[1440px] mx-auto p-space-lg space-y-5">
        <!-- Header gọn -->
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

        <!-- Khung Cây Sơ đồ -->
        <div class="bg-white rounded-2xl border border-slate-200 p-8 overflow-x-auto"
            style="background-image: radial-gradient(#e2e8f0 1px, transparent 1px); background-size: 20px 20px;">
            <div class="org-tree min-w-max mx-auto flex justify-center">
                <ul style="padding-top: 0;">
                    <li style="padding-top: 0;">
                        <!-- Cấp 1: Ban Giám đốc -->
                        <div class="px-6 py-4 rounded-2xl bg-slate-900 text-white shadow-md border-2 border-blue-500 min-w-[300px]">
                            <div class="text-[11px] font-bold uppercase tracking-wider text-blue-300">Ban Điều Hành</div>
                            <div class="text-base font-extrabold mt-0.5">BAN GIÁM ĐỐC CÔNG TY</div>
                            @if($banGiamDoc->isNotEmpty())
                                <div class="mt-2.5 flex flex-wrap justify-center gap-1.5">
                                    @foreach($banGiamDoc as $gd)
                                        <span class="px-2.5 py-1 rounded-lg bg-white/10 text-xs font-medium">
                                            {{ $gd->ho_va_ten }} ({{ $gd->chucVu->ten_chuc_vu ?? 'GĐ' }})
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
                                        <div class="px-4 py-3 rounded-xl bg-white border-2 border-blue-600 shadow-xs min-w-[220px]">
                                            <span class="text-[11px] font-mono font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">{{ $dv->ma_don_vi }}</span>
                                            <div class="text-sm font-extrabold text-slate-900 mt-1">{{ $dv->ten_don_vi }}</div>
                                        </div>

                                        <!-- Cấp 3: Phòng ban -->
                                        @if($dv->phongBans->isNotEmpty())
                                            <ul>
                                                @foreach($dv->phongBans as $pb)
                                                    @php
                                                        $tp = $pb->phongBanNhanVien->first(fn($nv) => str_contains(mb_strtolower($nv->chucVu->ten_chuc_vu ?? ''), 'trưởng phòng')) ?? $pb->truongPhong;
                                                        $searchKey = mb_strtolower($pb->ma_phong_ban . ' ' . $pb->ten_phong_ban . ' ' . ($tp->ho_va_ten ?? ''));
                                                    @endphp
                                                    <li>
                                                        <div class="tree-node w-60 p-3.5 rounded-xl bg-white border border-slate-200 border-t-4 {{ $pb->trang_thai ? 'border-t-slate-900' : 'border-t-amber-500' }} shadow-xs text-left transition-opacity"
                                                            data-key="{{ $searchKey }}">
                                                            <div class="flex items-center justify-between text-[11px]">
                                                                <span class="font-mono font-bold text-slate-500">{{ $pb->ma_phong_ban }}</span>
                                                                <span class="font-bold text-blue-700">{{ $pb->phongBanNhanVien->count() }} NV</span>
                                                            </div>

                                                            <a href="{{ route('phong_ban.index_show', ['ma_phong_ban' => $pb->ma_phong_ban]) }}"
                                                                class="block text-sm font-extrabold text-slate-900 hover:text-blue-700 mt-1">
                                                                {{ $pb->ten_phong_ban }}
                                                            </a>

                                                            <div class="mt-2 pt-2 border-t border-slate-100 text-xs text-slate-600">
                                                                TP: <strong class="{{ $tp ? 'text-amber-700' : 'text-slate-400 italic' }}">{{ $tp->ho_va_ten ?? 'Chưa bổ nhiệm' }}</strong>
                                                            </div>

                                                            @if($pb->boPhans->isNotEmpty())
                                                                <div class="mt-2 flex flex-wrap gap-1">
                                                                    @foreach($pb->boPhans as $bp)
                                                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-[11px] font-medium text-slate-700">{{ $bp->ten_bo_phan }}</span>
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