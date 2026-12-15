@extends('layout.app')

@section('content')
<div class="max-w-[1440px] mx-auto p-space-lg space-y-6">
    @if(session('success'))
        <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-bold flex items-center justify-between">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="text-emerald-700 cursor-pointer">✕</button>
        </div>
    @endif

    <!-- Header -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="px-2.5 py-0.5 rounded-full bg-blue-50 text-blue-700 text-xs font-bold">
                {{ $canDigitizeAll ? 'AI OCR • SỐ HÓA HỒ SƠ NHÂN SỰ' : 'TỰ CẬP NHẬT HỒ SƠ CÁ NHÂN' }}
            </span>
            <h1 class="text-xl font-extrabold text-slate-900 mt-1">
                {{ $canDigitizeAll ? 'Số hóa Tài liệu & Cập nhật Hồ sơ Nhân viên' : 'Số hóa Giấy tờ & Cập nhật Thông tin Cá nhân' }}
            </h1>
            <p class="text-xs text-slate-500 mt-0.5">
                Tải lên ảnh chụp hoặc file PDF (CCCD, Sơ yếu lý lịch, Bằng cấp...) để hệ thống tự động đọc và điền thông tin.
            </p>
        </div>
        <a href="{{ url()->previous() }}" class="px-4 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-sm font-bold">
            ← Quay lại
        </a>
    </div>

    <!-- Khung Tải lên -->
    <div class="bg-white rounded-2xl border border-slate-200 p-6">
        <form id="uploadExtractForm" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Loại giấy tờ / tài liệu</label>
                <select name="loai_tai_lieu" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold bg-white">
                    <option value="CCCD">Căn cước công dân (CCCD)</option>
                    <option value="SO_YEU_LY_LICH">Sơ yếu lý lịch</option>
                    <option value="BANG_CAP">Bằng cấp / Chứng chỉ</option>
                    @if($canDigitizeAll)
                        <option value="HOP_DONG">Hợp đồng lao động</option>
                    @endif
                    <option value="KHAC">Giấy tờ cá nhân khác</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Chọn ảnh chụp (JPG, PNG) hoặc PDF (Tối đa 10MB)</label>
                <input type="file" name="tai_lieu" id="fileInput" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                    class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-slate-50" />
            </div>

            <div>
                <button type="submit" id="btnExtract"
                    class="w-full py-2.5 px-4 rounded-xl bg-slate-900 hover:bg-blue-800 text-white text-sm font-bold cursor-pointer">
                    Đọc &amp; Trích xuất dữ liệu
                </button>
            </div>
        </form>
        <div id="extractStatus" class="hidden mt-3 text-sm font-semibold"></div>
    </div>

    <!-- Khu vực Đối chiếu 2 cột -->
    <div id="verifySection" class="hidden grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Cột trái: Xem trước file gốc -->
        <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200 p-4 flex flex-col">
            <div class="text-xs font-extrabold uppercase text-slate-500 mb-3">Tài liệu gốc đã tải lên</div>
            <div id="previewContainer" class="flex-1 min-h-[480px] rounded-xl bg-slate-100 flex items-center justify-center overflow-hidden"></div>
        </div>

        <!-- Cột phải: Form dữ liệu trích xuất -->
        <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200 p-6">
            <div class="border-b border-slate-100 pb-3 mb-4">
                <h2 class="text-base font-extrabold text-slate-900">Thông tin trích xuất (Vui lòng đối chiếu trước khi lưu)</h2>
                <p class="text-xs text-slate-500">Bạn có thể chỉnh sửa trực tiếp vào các ô bên dưới nếu ảnh chụp bị mờ hoặc nhận diện chưa chuẩn.</p>
            </div>

            <form method="POST" action="{{ route('so_hoa.apply') }}" class="space-y-4">
                @csrf
                <input type="hidden" name="stored_path" id="f_stored_path" />

                @if($canDigitizeAll)
                    <div>
                        <label class="block text-xs font-bold text-blue-700 mb-1">Nhân viên cần cập nhật hồ sơ *</label>
                        <select name="ma_nhan_vien" id="f_ma_nhan_vien" required
                            class="w-full px-3.5 py-2.5 rounded-xl border-2 border-blue-200 bg-blue-50/40 text-sm font-bold text-slate-900">
                            <option value="">-- Chọn nhân viên áp dụng --</option>
                            @foreach($nhanViens as $nv)
                                <option value="{{ $nv->ma_nhan_vien }}" @selected($selectedMaNv === $nv->ma_nhan_vien)>
                                    {{ $nv->ho_va_ten }} ({{ $nv->ma_nhan_vien }}) — {{ $nv->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="ma_nhan_vien" id="f_ma_nhan_vien" value="{{ $currentEmployee?->ma_nhan_vien }}" />
                    <div class="p-3.5 rounded-xl bg-blue-50 border border-blue-200 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] font-bold uppercase text-blue-700">Hồ sơ áp dụng</div>
                            <div class="text-sm font-extrabold text-slate-900">
                                {{ $currentEmployee?->ho_va_ten }} ({{ $currentEmployee?->ma_nhan_vien }})
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-lg bg-white text-xs font-bold text-slate-600 border border-blue-100">
                            {{ $currentEmployee?->phongBan?->ten_phong_ban ?? 'Nhân viên' }}
                        </span>
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Họ và tên</label>
                        <input type="text" name="ho_va_ten" id="f_ho_va_ten" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Số CCCD</label>
                        <input type="text" name="so_cccd" id="f_so_cccd" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm font-mono" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ngày sinh</label>
                        <input type="date" name="ngay_sinh" id="f_ngay_sinh" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Giới tính</label>
                        <select name="gioi_tinh" id="f_gioi_tinh" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm bg-white">
                            <option value="">-- Không thay đổi --</option>
                            <option value="Nam">Nam</option>
                            <option value="Nữ">Nữ</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ngày cấp CCCD</label>
                        <input type="date" name="ngay_cap_cccd" id="f_ngay_cap_cccd" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nơi cấp CCCD</label>
                        <input type="text" name="noi_cap_cccd" id="f_noi_cap_cccd" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Số điện thoại</label>
                        <input type="text" name="so_di_dong" id="f_so_di_dong" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Email</label>
                        <input type="email" name="email" id="f_email" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-600 mb-1">Địa chỉ thường trú</label>
                        <input type="text" name="dia_chi_thuong_tru" id="f_dia_chi_thuong_tru" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Trình độ học vấn</label>
                        <input type="text" name="trinh_do_hoc_van" id="f_trinh_do_hoc_van" class="w-full px-3 py-2 rounded-xl border border-slate-300 text-sm" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Ghi chú nhận diện thêm</label>
                        <input type="text" id="f_ghi_chu_bo_sung" readonly class="w-full px-3 py-2 rounded-xl border border-slate-200 bg-slate-50 text-xs text-slate-600" />
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 flex justify-end gap-3">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-bold cursor-pointer">
                        Xác nhận cập nhật thông tin
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.getElementById('uploadExtractForm').addEventListener('submit', async function (e) {
        e.preventDefault();
        const btn = document.getElementById('btnExtract');
        const status = document.getElementById('extractStatus');
        const formData = new FormData(this);

        btn.disabled = true;
        btn.textContent = 'Đang đọc giấy tờ...';
        status.className = 'mt-3 text-sm font-semibold text-blue-700';
        status.textContent = 'Hệ thống đang trích xuất thông tin từ ảnh/PDF, vui lòng chờ vài giây...';

        try {
            const res = await fetch("{{ route('so_hoa.extract') }}", {
                method: 'POST',
                headers: { 'Accept': 'application/json' },
                body: formData
            });
            const data = await res.json();

            if (!res.ok || !data.success) {
                throw new Error(data.message || 'Lỗi trích xuất dữ liệu.');
            }

            const preview = document.getElementById('previewContainer');
            if (data.mime_type === 'application/pdf') {
                preview.innerHTML = `<iframe src="${data.file_url}" class="w-full h-[540px] border-0"></iframe>`;
            } else {
                preview.innerHTML = `<img src="${data.file_url}" alt="Tài liệu" class="max-h-[540px] w-auto object-contain" />`;
            }

            document.getElementById('f_stored_path').value = data.stored_path || '';
            const ext = data.extracted || {};
            ['ho_va_ten', 'so_cccd', 'ngay_sinh', 'gioi_tinh', 'ngay_cap_cccd', 'noi_cap_cccd', 'so_di_dong', 'email', 'dia_chi_thuong_tru', 'trinh_do_hoc_van', 'ghi_chu_bo_sung']
                .forEach(key => {
                    const el = document.getElementById('f_' + key);
                    if (el) el.value = ext[key] || '';
                });

            const selectNv = document.getElementById('f_ma_nhan_vien');
            if (selectNv && selectNv.tagName === 'SELECT' && data.matched_ma_nhan_vien && !selectNv.value) {
                selectNv.value = data.matched_ma_nhan_vien;
            }

            document.getElementById('verifySection').classList.remove('hidden');
            status.className = 'mt-3 text-sm font-semibold text-emerald-700';
            status.textContent = 'Đã đọc xong! Vui lòng kiểm tra lại thông tin bên dưới trước khi bấm lưu.';
        } catch (err) {
            status.className = 'mt-3 text-sm font-semibold text-rose-600';
            status.textContent = err.message;
        } finally {
            btn.disabled = false;
            btn.textContent = 'Đọc & Trích xuất dữ liệu';
        }
    });
</script>
@endsection