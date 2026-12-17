<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử chấm công - HRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-slate-50 text-slate-800 min-h-screen">

    @php
        // Tính toán tháng trước / tháng sau để chuyển kỳ nhanh
        $currentThangInt = $thang && $thang !== 'all' ? (int) $thang : now()->month;
        $currentNamInt = $nam && $nam !== 'all' ? (int) $nam : now()->year;

        $prevDate = \Carbon\Carbon::create($currentNamInt, $currentThangInt, 1)->subMonth();
        $nextDate = \Carbon\Carbon::create($currentNamInt, $currentThangInt, 1)->addMonth();

        // Xác định URL quay lại trang chủ Admin / HR / Nhân viên
        $roles = session('user_roles', []);
        $homeUrl = url('/dashboard');
        if (in_array('VT_Admin', $roles, true) && \Illuminate\Support\Facades\Route::has('admin.dashboard')) {
            $homeUrl = route('admin.dashboard');
        } elseif (in_array('VT_HR', $roles, true) && \Illuminate\Support\Facades\Route::has('hr.dashboard')) {
            $homeUrl = route('hr.dashboard');
        } elseif (\Illuminate\Support\Facades\Route::has('dashboard')) {
            $homeUrl = route('dashboard');
        } elseif (\Illuminate\Support\Facades\Route::has('nhanvien.index')) {
            $homeUrl = route('nhanvien.index');
        }
    @endphp

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        <!-- HEADER & NÚT ĐIỀU HƯỚNG -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <div class="flex items-center gap-2.5">
                    <h1 class="text-2xl font-bold text-slate-900 tracking-tight">
                        {{ $isAdminOrHr ? 'Quản lý lịch sử chấm công' : 'Lịch sử chấm công cá nhân' }}
                    </h1>
                    <span
                        class="px-2.5 py-0.5 text-xs font-semibold rounded-full {{ $isAdminOrHr ? 'bg-indigo-100 text-indigo-700' : 'bg-blue-100 text-blue-700' }}">
                        {{ $isAdminOrHr ? 'Toàn công ty (Admin / HR)' : 'Cá nhân' }}
                    </span>
                </div>
                <p class="text-sm text-slate-500 mt-1">
                    Đang hiển thị dữ liệu kỳ:
                    <strong class="text-slate-700">
                        {{ $thang === 'all' || !$thang ? 'Tất cả các tháng' : 'Tháng ' . $thang }}
                        /
                        {{ $nam === 'all' || !$nam ? 'Tất cả các năm' : 'Năm ' . $nam }}
                    </strong>
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <!-- Nút chuyển tháng nhanh -->
                <div class="inline-flex rounded-xl bg-white border border-slate-300 shadow-sm overflow-hidden">
                    <a href="{{ route('chamcong.lich_su', array_merge(request()->except(['page', 'tu_ngay', 'den_ngay']), ['thang' => $prevDate->month, 'nam' => $prevDate->year])) }}"
                        class="px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 border-r border-slate-200 transition"
                        title="Xem tháng trước">
                        ◀ T{{ $prevDate->month }}/{{ $prevDate->year }}
                    </a>
                    <a href="{{ route('chamcong.lich_su', array_merge(request()->except(['page', 'tu_ngay', 'den_ngay']), ['thang' => now()->month, 'nam' => now()->year])) }}"
                        class="px-3 py-2 text-xs font-semibold text-blue-600 hover:bg-blue-50 border-r border-slate-200 transition">
                        Tháng này
                    </a>
                    <a href="{{ route('chamcong.lich_su', array_merge(request()->except(['page', 'tu_ngay', 'den_ngay']), ['thang' => $nextDate->month, 'nam' => $nextDate->year])) }}"
                        class="px-3 py-2 text-xs font-semibold text-slate-600 hover:bg-slate-100 transition"
                        title="Xem tháng sau">
                        T{{ $nextDate->month }}/{{ $nextDate->year }} ▶
                    </a>
                </div>

                <a href="{{ route('chamcong.xuat_excel', request()->query()) }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <span>📊</span> Xuất Excel
                </a>

                <a href="{{ route('chamcong.index') }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-slate-800 hover:bg-slate-700 text-white text-sm font-semibold rounded-xl shadow-sm transition">
                    <span>📷</span> Máy chấm công
                </a>

                <a href="{{ $homeUrl }}"
                    class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 text-sm font-semibold rounded-xl shadow-sm transition">
                    <span>🏠</span> Trang chủ
                </a>
            </div>
        </div>

        <!-- THÔNG BÁO KẾT QUẢ / LỖI -->
        @if (session('success_message'))
            <div
                class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium flex items-center justify-between">
                <span>✅ {{ session('success_message') }}</span>
                <button onclick="this.parentElement.remove()"
                    class="text-emerald-500 hover:text-emerald-700 font-bold">✕</button>
            </div>
        @endif

        @if ($errors->any())
            <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm font-medium">
                ❌ {{ $errors->first() }}
            </div>
        @endif

        <!-- 4 THẺ THỐNG KÊ THEO KỲ THÁNG / NĂM -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    {{ $isAdminOrHr ? 'Tổng lượt chấm trong kỳ' : 'Số ngày đi làm trong kỳ' }}
                </p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold text-slate-900">
                        {{ $isAdminOrHr ? $thongKe['tong_luot'] : $thongKe['so_ngay_cong'] }}
                    </span>
                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-600">
                        {{ $isAdminOrHr ? $thongKe['so_ngay_cong'] . ' ngày công' : $thongKe['tong_luot'] . ' lượt quét' }}
                    </span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Tổng giờ làm tích lũy</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ $thongKe['tong_gio_lam'] }}</span>
                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-600">Đã
                        Check-out</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ca tăng ca (OT)</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold text-purple-600">{{ $thongKe['luot_tang_ca'] }}</span>
                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-purple-50 text-purple-600">Lượt
                        OT</span>
                </div>
            </div>

            <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Đang làm / Chưa Check-out</p>
                <div class="mt-2 flex items-baseline justify-between">
                    <span class="text-3xl font-extrabold text-amber-600">{{ $thongKe['dang_lam_viec'] }}</span>
                    <span class="text-xs font-medium px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-600">Cần lưu
                        ý</span>
                </div>
            </div>
        </div>

        <!-- THANH TÌM KIẾM & CHỌN THÁNG / NĂM -->
        <div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm">
            <form method="GET" action="{{ route('chamcong.lich_su') }}"
                class="grid grid-cols-1 sm:grid-cols-2 {{ $isAdminOrHr ? 'lg:grid-cols-6' : 'lg:grid-cols-5' }} gap-4 items-end">

                @if ($isAdminOrHr)
                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1.5">Nhân viên</label>
                        <input type="text" name="keyword" value="{{ request('keyword') }}"
                            placeholder="Mã hoặc tên NV..."
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Chọn Tháng</label>
                    <select name="thang"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="all" {{ $thang === 'all' ? 'selected' : '' }}>-- Tất cả các tháng --</option>
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}"
                                {{ (string) $thang === (string) $m ? 'selected' : '' }}>
                                Tháng {{ $m }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Chọn Năm</label>
                    <select name="nam"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="all" {{ $nam === 'all' ? 'selected' : '' }}>-- Tất cả các năm --</option>
                        @foreach ($danhSachNam as $y)
                            <option value="{{ $y }}" {{ (string) $nam === (string) $y ? 'selected' : '' }}>
                                Năm {{ $y }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-600 mb-1.5">Trạng thái</label>
                    <select name="trang_thai"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 outline-none">
                        <option value="">-- Tất cả trạng thái --</option>
                        <option value="Thành công" {{ request('trang_thai') === 'Thành công' ? 'selected' : '' }}>Ca
                            chính (Thành công)</option>
                        <option value="Tăng ca" {{ request('trang_thai') === 'Tăng ca' ? 'selected' : '' }}>Tăng ca
                            (OT)</option>
                        <option value="chua_checkout"
                            {{ request('trang_thai') === 'chua_checkout' ? 'selected' : '' }}>Chưa Check-out</option>
                    </select>
                </div>

                <div class="sm:col-span-2 lg:col-span-2 flex gap-2">
                    <button type="submit"
                        class="flex-1 py-2 px-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold rounded-xl transition">
                        Xem dữ liệu
                    </button>
                    <a href="{{ route('chamcong.lich_su') }}"
                        class="py-2 px-3.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold rounded-xl transition"
                        title="Về tháng hiện tại">
                        ↺ Tháng này
                    </a>
                </div>
            </form>
        </div>

        <!-- BẢNG DỮ LIỆU CHẤM CÔNG -->
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-100/80 border-b border-slate-200 text-xs font-bold uppercase tracking-wider text-slate-600">
                            <th class="py-3.5 px-4 w-12 text-center">#</th>
                            <th class="py-3.5 px-4">Nhân viên</th>
                            <th class="py-3.5 px-4">Thời gian vào</th>
                            <th class="py-3.5 px-4">Thời gian ra</th>
                            <th class="py-3.5 px-4">Thời gian làm</th>
                            <th class="py-3.5 px-4">Trạng thái</th>
                            @if ($isAdminOrHr)
                                <th class="py-3.5 px-4 text-right">Thao tác</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse($lichSu as $index => $item)
                            @php
                                $vao = $item->thoi_gian_vao ? \Carbon\Carbon::parse($item->thoi_gian_vao) : null;
                                $ra = $item->thoi_gian_ra ? \Carbon\Carbon::parse($item->thoi_gian_ra) : null;
                                $thoiGianLam = null;
                                if ($vao && $ra) {
                                    $tongPhut = $vao->diffInMinutes($ra);
                                    $thoiGianLam = floor($tongPhut / 60) . ' giờ ' . $tongPhut % 60 . ' phút';
                                }
                            @endphp
                            <tr class="hover:bg-blue-50/40 transition">
                                <td class="py-3.5 px-4 text-center text-slate-400 font-medium">
                                    {{ $lichSu->firstItem() + $index }}
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-semibold text-slate-900">{{ $item->ho_ten }}</div>
                                    <div class="text-xs font-mono text-blue-600">{{ $item->ma_nhan_vien }}</div>
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($vao)
                                        <span class="font-semibold text-slate-800">{{ $vao->format('H:i:s') }}</span>
                                        <span class="block text-xs text-slate-400">{{ $vao->format('d/m/Y') }}</span>
                                    @else
                                        <span class="text-slate-400">---</span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($ra)
                                        <span class="font-semibold text-slate-800">{{ $ra->format('H:i:s') }}</span>
                                        <span class="block text-xs text-slate-400">{{ $ra->format('d/m/Y') }}</span>
                                    @else
                                        <span
                                            class="inline-flex items-center gap-1.5 text-xs font-medium text-amber-600 bg-amber-50 px-2.5 py-1 rounded-full">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                            Đang làm việc
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 font-medium text-slate-700">
                                    {{ $thoiGianLam ?? '---' }}
                                </td>
                                <td class="py-3.5 px-4">
                                    @if ($item->trang_thai === 'Tăng ca')
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">
                                            ⚡ Tăng ca
                                        </span>
                                    @else
                                        <span
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                            ✓ {{ $item->trang_thai }}
                                        </span>
                                    @endif
                                </td>

                                @if ($isAdminOrHr)
                                    <td class="py-3.5 px-4 text-right">
                                        <button type="button"
                                            onclick="openEditModal({{ $item->id }}, '{{ addslashes($item->ho_ten) }}', '{{ $vao ? $vao->format('Y-m-d\TH:i') : '' }}', '{{ $ra ? $ra->format('Y-m-d\TH:i') : '' }}', '{{ $item->trang_thai }}')"
                                            class="px-3 py-1.5 text-xs font-semibold text-blue-600 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                                            ✏️ Chỉnh sửa
                                        </button>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $isAdminOrHr ? 7 : 6 }}" class="py-12 text-center">
                                    <div class="text-slate-400 text-base font-medium">Chưa có dữ liệu chấm công trong
                                        kỳ này</div>
                                    <p class="text-xs text-slate-400 mt-1">Bạn có thể chọn Tháng / Năm khác ở thanh lọc
                                        phía trên để xem lại dữ liệu cũ.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- PHÂN TRANG -->
            @if ($lichSu->hasPages())
                <div class="px-5 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $lichSu->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL CHỈNH SỬA GIỜ CHẤM CÔNG THỦ CÔNG (CHỈ HIỂN THỊ CHO ADMIN / HR) -->
    @if ($isAdminOrHr)
        <div id="edit-modal"
            class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-6 space-y-5">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-lg font-bold text-slate-900">Chỉnh sửa bản ghi chấm công</h3>
                    <button onclick="closeEditModal()"
                        class="text-slate-400 hover:text-slate-600 font-bold">✕</button>
                </div>

                <form id="edit-form" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-semibold text-slate-500 mb-1">Nhân viên</label>
                        <input type="text" id="modal-ten-nv" disabled
                            class="w-full rounded-xl bg-slate-100 border border-slate-200 px-3.5 py-2 text-sm font-semibold text-slate-700">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Thời gian vào</label>
                        <input type="datetime-local" id="modal-vao" name="thoi_gian_vao" required
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Thời gian ra (Để trống nếu chưa
                            Check-out)</label>
                        <input type="datetime-local" id="modal-ra" name="thoi_gian_ra"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Loại ca / Trạng thái</label>
                        <select id="modal-trang-thai" name="trang_thai"
                            class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-blue-500 outline-none">
                            <option value="Thành công">Thành công (Ca chính)</option>
                            <option value="Tăng ca">Tăng ca (OT)</option>
                        </select>
                    </div>

                    <div class="flex justify-end gap-2 pt-2">
                        <button type="button" onclick="closeEditModal()"
                            class="px-4 py-2 text-sm font-semibold text-slate-600 bg-slate-100 hover:bg-slate-200 rounded-xl">
                            Hủy
                        </button>
                        <button type="submit"
                            class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 rounded-xl shadow-sm">
                            Lưu thay đổi
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            const editModal = document.getElementById('edit-modal');
            const editForm = document.getElementById('edit-form');

            function openEditModal(id, hoTen, thoiGianVao, thoiGianRa, trangThai) {
                editForm.action = `{{ url('/lich-su-cham-cong') }}/${id}`;
                document.getElementById('modal-ten-nv').value = hoTen;
                document.getElementById('modal-vao').value = thoiGianVao;
                document.getElementById('modal-ra').value = thoiGianRa;
                document.getElementById('modal-trang-thai').value = trangThai;
                editModal.classList.remove('hidden');
            }

            function closeEditModal() {
                editModal.classList.add('hidden');
            }
        </script>
    @endif
</body>

</html>
