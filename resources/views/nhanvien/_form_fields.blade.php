@php
    $isEdit = isset($nhanVien) && $nhanVien !== null;
    $val = function (string $field, $default = '') use ($isEdit, $nhanVien) {
        $old = old($field);
        if ($old !== null) {
            return $old;
        }
        if ($isEdit) {
            $raw = $nhanVien->getAttribute($field);
            if ($raw instanceof \DateTimeInterface) {
                return $raw->format('Y-m-d');
            }
            return $raw ?? $default;
        }
        return $default;
    };
    $boolVal = function (string $field, bool $default = false) use ($isEdit, $nhanVien) {
        if (old('_token') !== null) {
            return (bool) old($field, false);
        }
        if ($isEdit) {
            return (bool) $nhanVien->getAttribute($field);
        }
        return $default;
    };
@endphp

@if ($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-sm text-red-700 space-y-1">
        <div class="font-bold flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">error</span>
            <span>Vui lòng kiểm tra lại các trường thông tin sau:</span>
        </div>
        @foreach ($errors->all() as $error)
            <div class="pl-6">• {{ $error }}</div>
        @endforeach
    </div>
@endif

<!-- NHÓM 1: MỤC HIỂN THỊ CƠ BẢN -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h2 class="text-base font-bold text-primary flex items-center gap-2">
            <span class="material-symbols-outlined text-[20px]">badge</span>
            <span>1. Mục hiển thị cơ bản</span>
        </h2>
        @if($isEdit)
            <span class="text-xs px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 font-semibold">STT, Mã NV và Tài khoản đăng nhập bị khóa</span>
        @endif
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">STT (*)</label>
            <input type="number" name="stt" value="{{ $isEdit ? $nhanVien->stt : $val('stt', $stt ?? 1) }}"
                {{ $isEdit ? 'readonly' : 'required' }}
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg {{ $isEdit ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : '' }}">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Mã nhân viên (* - VNPT + 4 số)</label>
            <input type="text" name="ma_nhan_vien" value="{{ $isEdit ? $nhanVien->ma_nhan_vien : $val('ma_nhan_vien', $ma_nhan_vien ?? '') }}"
                {{ $isEdit ? 'readonly' : 'required' }} placeholder="VNPT0001"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg font-bold {{ $isEdit ? 'bg-slate-100 text-slate-500 cursor-not-allowed' : '' }}">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Giới tính (*)</label>
            <select name="gioi_tinh" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn giới tính --</option>
                @foreach($gioiTinhs as $gt)
                    <option value="{{ $gt }}" @selected($val('gioi_tinh') === $gt)>{{ $gt }}</option>
                @endforeach
            </select>
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Họ và tên (*)</label>
            <input type="text" name="ho_va_ten" value="{{ $val('ho_va_ten') }}" required placeholder="Nguyễn Văn An"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Trạng thái nhân viên (*)</label>
            <select name="trang_thai_nhan_vien" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                @foreach($trangThais as $tt)
                    <option value="{{ $tt }}" @selected($val('trang_thai_nhan_vien', 'Đang làm việc') === $tt)>{{ $tt }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Đơn vị (*)</label>
            <select name="ma_don_vi" id="select_don_vi" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn đơn vị --</option>
                @foreach($donVis as $dv)
                    <option value="{{ $dv->ma_don_vi }}" @selected($val('ma_don_vi') === $dv->ma_don_vi)>{{ $dv->ten_don_vi }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Phòng ban (*)</label>
            <select name="ma_phong_ban" id="select_phong_ban" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn phòng ban --</option>
                @foreach($phongBans as $pb)
                    <option value="{{ $pb->ma_phong_ban }}" data-don-vi="{{ $pb->ma_don_vi }}" @selected($val('ma_phong_ban') === $pb->ma_phong_ban)>
                        {{ $pb->ten_phong_ban }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Bộ phận (*)</label>
            <select name="ma_bo_phan" id="select_bo_phan" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn bộ phận --</option>
                @foreach($boPhans as $bp)
                    <option value="{{ $bp->ma_bo_phan }}" data-phong-ban="{{ $bp->ma_phong_ban }}" @selected($val('ma_bo_phan') === $bp->ma_bo_phan)>
                        {{ $bp->ten_bo_phan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Chức vụ (*)</label>
            <select name="ma_chuc_vu" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn chức vụ --</option>
                @foreach($chucVus as $cv)
                    <option value="{{ $cv->ma_chuc_vu }}" @selected($val('ma_chuc_vu') === $cv->ma_chuc_vu)>{{ $cv->ten_chuc_vu }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Chức danh đảm nhiệm (*)</label>
            <input type="text" name="chuc_danh_dam_nhiem" value="{{ $val('chuc_danh_dam_nhiem') }}" required
                placeholder="VD: Chuyên viên Nhân sự" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Vị trí công việc (*)</label>
            <select name="ma_vi_tri_cong_viec" id="select_vi_tri" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn vị trí công việc --</option>
                @foreach($viTriCongViecs as $vt)
                    <option value="{{ $vt->ma_vi_tri_cong_viec }}" data-phong-ban="{{ $vt->ma_phong_ban }}" @selected($val('ma_vi_tri_cong_viec') === $vt->ma_vi_tri_cong_viec)>
                        {{ $vt->ten_vi_tri_cong_viec }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Số di động (*)</label>
            <input type="text" name="so_di_dong" value="{{ $val('so_di_dong') }}" required placeholder="0981234567"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày vào làm việc (*)</label>
            <input type="date" name="ngay_vao_lam_viec" value="{{ $val('ngay_vao_lam_viec') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày cảnh báo (*)</label>
            <input type="date" name="ngay_canh_bao" value="{{ $val('ngay_canh_bao') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
    </div>
</section>

<!-- NHÓM 2: THÔNG TIN CÁ NHÂN VÀ GIA ĐÌNH -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">person</span>
        <span>2. Thông tin cá nhân và gia đình</span>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Họ (*)</label>
            <input type="text" name="ho" value="{{ $val('ho') }}" required placeholder="Nguyễn"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tên (*)</label>
            <input type="text" name="ten" value="{{ $val('ten') }}" required placeholder="Văn An"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày sinh (*)</label>
            <input type="date" name="ngay_sinh" id="input_ngay_sinh" value="{{ $val('ngay_sinh') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tuổi (Tự động)</label>
            <input type="text" id="preview_tuoi" value="{{ $isEdit && $nhanVien->tuoi !== null ? $nhanVien->tuoi . ' tuổi' : '' }}" readonly
                class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-100 text-slate-600 cursor-not-allowed">
        </div>

        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nơi sinh (*)</label>
            <input type="text" name="noi_sinh" value="{{ $val('noi_sinh') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Quê quán (*)</label>
            <input type="text" name="que_quan" value="{{ $val('que_quan') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>

        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tình trạng hôn nhân</label>
            <select name="tinh_trang_hon_nhan" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn --</option>
                @foreach($honNhans as $hn)
                    <option value="{{ $hn }}" @selected($val('tinh_trang_hon_nhan') === $hn)>{{ $hn }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Dân tộc</label>
            <select name="ma_dan_toc" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn --</option>
                @foreach($danTocs as $dt)
                    <option value="{{ $dt }}" @selected($val('ma_dan_toc') === $dt)>{{ $dt }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tôn giáo</label>
            <select name="ma_ton_giao" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn --</option>
                @foreach($tonGiaos as $tg)
                    <option value="{{ $tg }}" @selected($val('ma_ton_giao') === $tg)>{{ $tg }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-2">
        @foreach([
            'la_dang_vien' => 'Đảng viên',
            'la_doan_vien' => 'Đoàn viên',
            'da_tham_gia_quan_doi' => 'Đã tham gia quân đội',
            'la_thuong_binh' => 'Thương binh',
            'gia_dinh_liet_sy' => 'Gia đình liệt sỹ',
        ] as $col => $lbl)
            <label class="flex items-center gap-2 p-2.5 rounded-lg border border-slate-200 hover:bg-slate-50 cursor-pointer text-xs font-medium text-slate-700">
                <input type="hidden" name="{{ $col }}" value="0">
                <input type="checkbox" name="{{ $col }}" value="1" @checked($boolVal($col)) class="rounded border-slate-300 text-primary">
                <span>{{ $lbl }}</span>
            </label>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Thành phần gia đình</label>
            <input type="text" name="thanh_phan_gia_dinh" value="{{ $val('thanh_phan_gia_dinh') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Thành phần bản thân</label>
            <input type="text" name="thanh_phan_ban_than" value="{{ $val('thanh_phan_ban_than') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
    </div>
</section>

<!-- NHÓM 3: ĐỊA CHỈ VÀ LIÊN HỆ -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">location_on</span>
        <span>3. Địa chỉ và liên hệ</span>
    </h2>

    <div>
        <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">A. Hộ khẩu thường trú</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">HKTT - Tỉnh/TP</label>
                <select name="hktt_tinh_tp" id="hktt_tinh_tp" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="">-- Chọn Tỉnh/TP --</option>
                    @foreach(array_keys($diaGioi) as $tinh)
                        <option value="{{ $tinh }}" @selected($val('hktt_tinh_tp') === $tinh)>{{ $tinh }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">HKTT - Phường/Xã</label>
                <select name="hktt_phuong_xa" id="hktt_phuong_xa" data-selected="{{ $val('hktt_phuong_xa') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="">-- Chọn Phường/Xã --</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">HKTT - Địa chỉ chi tiết</label>
                <input type="text" name="hktt_dia_chi" value="{{ $val('hktt_dia_chi') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">B. Nơi ở hiện nay</h3>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nơi ở hiện nay - Tỉnh/TP</label>
                <select name="noi_o_tinh_tp" id="noi_o_tinh_tp" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="">-- Chọn Tỉnh/TP --</option>
                    @foreach(array_keys($diaGioi) as $tinh)
                        <option value="{{ $tinh }}" @selected($val('noi_o_tinh_tp') === $tinh)>{{ $tinh }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nơi ở hiện nay - Phường/Xã</label>
                <select name="noi_o_phuong_xa" id="noi_o_phuong_xa" data-selected="{{ $val('noi_o_phuong_xa') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="">-- Chọn Phường/Xã --</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nơi ở hiện nay - Địa chỉ chi tiết</label>
                <input type="text" name="noi_o_dia_chi" value="{{ $val('noi_o_dia_chi') }}" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">C. Thông tin liên hệ cá nhân</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email (*)</label>
                <input type="email" name="email" value="{{ $val('email') }}" required placeholder="nhanvien@vnpt.vn"
                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Số điện thoại cơ quan</label>
                <input type="text" name="so_dien_thoai_co_quan" value="{{ $val('so_dien_thoai_co_quan') }}" placeholder="02430000001"
                    class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
            </div>
        </div>
    </div>

    <div>
        <h3 class="text-xs font-bold uppercase text-slate-500 mb-2">D. Thông tin liên hệ khẩn cấp</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 mb-3">
            <input type="text" name="lien_he_khan_1_ten" value="{{ $val('lien_he_khan_1_ten') }}" placeholder="Liên hệ khẩn 1 - Tên" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
            <input type="text" name="lien_he_khan_1_dien_thoai" value="{{ $val('lien_he_khan_1_dien_thoai') }}" placeholder="Liên hệ khẩn 1 - SĐT" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
            <input type="text" name="lien_he_khan_1_quan_he" value="{{ $val('lien_he_khan_1_quan_he') }}" placeholder="Quan hệ (Bố/Mẹ/Vợ/Chồng)" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
            <input type="text" name="lien_he_khan_1_dia_chi" value="{{ $val('lien_he_khan_1_dia_chi') }}" placeholder="Địa chỉ liên hệ 1" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text" name="lien_he_khan_2_ten" value="{{ $val('lien_he_khan_2_ten') }}" placeholder="Liên hệ khẩn 2 - Tên" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
            <input type="text" name="lien_he_khan_2_dien_thoai" value="{{ $val('lien_he_khan_2_dien_thoai') }}" placeholder="Liên hệ khẩn 2 - SĐT" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
            <input type="text" name="lien_he_khan_2_quan_he" value="{{ $val('lien_he_khan_2_quan_he') }}" placeholder="Quan hệ" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
            <input type="text" name="lien_he_khan_2_dia_chi" value="{{ $val('lien_he_khan_2_dia_chi') }}" placeholder="Địa chỉ liên hệ 2" class="px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
    </div>
</section>

<!-- NHÓM 4: GIẤY TỜ TÙY THÂN -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">id_card</span>
        <span>4. Giấy tờ tùy thân</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Số CMND/CCCD (*)</label>
            <input type="text" name="so_cccd" value="{{ $val('so_cccd') }}" required placeholder="001095000123"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày cấp CMND/CCCD (*)</label>
            <input type="date" name="ngay_cap_cccd" value="{{ $val('ngay_cap_cccd') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nơi cấp CMND/CCCD (*)</label>
            <input type="text" name="noi_cap_cccd" value="{{ $val('noi_cap_cccd', 'Cục Cảnh sát QLHC về TTXH') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
    </div>
</section>

<!-- NHÓM 5: QUÁ TRÌNH LÀM VIỆC -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">work</span>
        <span>5. Quá trình làm việc</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Nơi làm việc (*)</label>
            <select name="noi_lam_viec" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                @foreach($noiLamViecs as $nlv)
                    <option value="{{ $nlv }}" @selected($val('noi_lam_viec') === $nlv)>{{ $nlv }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Loại lao động (*)</label>
            <select name="ma_loai_lao_dong" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                @foreach($loaiLaoDongs as $code => $label)
                    <option value="{{ $code }}" @selected($val('ma_loai_lao_dong') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày vào công ty (*)</label>
            <input type="date" name="ngay_vao_cong_ty" id="input_ngay_vao_cong_ty" value="{{ $val('ngay_vao_cong_ty') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày vào chính thức (*)</label>
            <input type="date" name="ngay_vao_chinh_thuc" value="{{ $val('ngay_vao_chinh_thuc') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Ngày thôi việc (nếu có)</label>
            <input type="date" name="ngay_thoi_viec" id="input_ngay_thoi_viec" value="{{ $val('ngay_thoi_viec') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Thâm niên (Tự động)</label>
            <input type="text" id="preview_tham_nien" value="{{ $isEdit ? $nhanVien->tham_nien_text : '' }}" readonly
                class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-100 text-slate-600 cursor-not-allowed">
        </div>
    </div>
</section>

<!-- NHÓM 6: TRÌNH ĐỘ HỌC VẤN -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">school</span>
        <span>6. Trình độ học vấn</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Trình độ văn hóa (*)</label>
            <select name="ma_trinh_do_van_hoa" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                @foreach($trinhDoVanHoas as $code => $label)
                    <option value="{{ $code }}" @selected($val('ma_trinh_do_van_hoa') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Bằng cấp (*)</label>
            <input type="text" name="bang_cap" value="{{ $val('bang_cap') }}" required placeholder="Cử nhân / Kỹ sư"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Chuyên ngành (*)</label>
            <input type="text" name="chuyen_nganh" value="{{ $val('chuyen_nganh') }}" required placeholder="Công nghệ thông tin"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Trường tốt nghiệp</label>
            <input type="text" name="truong_tot_nghiep" value="{{ $val('truong_tot_nghiep') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Hình thức đào tạo</label>
            <select name="hinh_thuc_dao_tao" class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                <option value="">-- Chọn --</option>
                @foreach($hinhThucDaoTaos as $ht)
                    <option value="{{ $ht }}" @selected($val('hinh_thuc_dao_tao') === $ht)>{{ $ht }}</option>
                @endforeach
            </select>
        </div>
    </div>
</section>

<!-- NHÓM 7: NGÂN HÀNG, THUẾ & TÀI KHOẢN -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">account_balance</span>
        <span>7. Thông tin ngân hàng, thuế &amp; tài khoản đăng nhập</span>
    </h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Số tài khoản ngân hàng (*)</label>
            <input type="text" name="so_tai_khoan_ngan_hang" value="{{ $val('so_tai_khoan_ngan_hang') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Chủ tài khoản (*)</label>
            <input type="text" name="chu_tai_khoan" value="{{ $val('chu_tai_khoan') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tên ngân hàng (*)</label>
            <select name="ma_ngan_hang" required class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                @foreach($nganHangs as $code => $label)
                    <option value="{{ $code }}" @selected($val('ma_ngan_hang') === $code)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Mã số thuế (*)</label>
            <input type="text" name="ma_so_thue" value="{{ $val('ma_so_thue') }}" required placeholder="0100001234"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Tài khoản đăng nhập (Tự động sinh / Khóa)</label>
            <input type="text" name="{{ $isEdit ? 'tai_khoan_dang_nhap' : '' }}"
                value="{{ $isEdit ? $nhanVien->tai_khoan_dang_nhap : 'Hệ thống tự động sinh từ Họ tên & Mã nhân viên' }}"
                readonly
                class="w-full px-3 py-2 text-sm border border-slate-200 rounded-lg bg-slate-100 text-slate-500 cursor-not-allowed">
        </div>
    </div>
</section>

<!-- NHÓM 8: BẢO HIỂM, SỔ LAO ĐỘNG & THÔNG TIN KHÁC -->
<section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-5">
    <h2 class="text-base font-bold text-primary border-b border-slate-100 pb-3 flex items-center gap-2">
        <span class="material-symbols-outlined text-[20px]">health_and_safety</span>
        <span>8. Bảo hiểm, sổ lao động &amp; thông tin bổ sung</span>
    </h2>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Số sổ lao động (*)</label>
            <input type="text" name="so_so_lao_dong" value="{{ $val('so_so_lao_dong') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Cấp ngày (*)</label>
            <input type="date" name="ngay_cap_so_lao_dong" value="{{ $val('ngay_cap_so_lao_dong') }}" required
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Cấp tại</label>
            <input type="text" name="noi_cap_so_lao_dong" value="{{ $val('noi_cap_so_lao_dong') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @foreach([
            ['tham_gia_bhxh', 'ngay_tham_gia_bhxh', 'Tham gia BHXH (*)'],
            ['tham_gia_bhtn', 'ngay_tham_gia_bhtn', 'Tham gia BHTN (*)'],
            ['tham_gia_bhyt', 'ngay_tham_gia_bhyt', 'Tham gia BHYT (*)'],
        ] as [$flag, $dateCol, $lbl])
            <div class="p-3 rounded-xl border border-slate-200 space-y-2">
                <label class="block text-xs font-semibold text-slate-700">{{ $lbl }}</label>
                <select name="{{ $flag }}" data-date-target="{{ $dateCol }}" class="insurance-select w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
                    <option value="1" @selected($boolVal($flag, true) === true)>Có</option>
                    <option value="0" @selected($boolVal($flag, true) === false)>Không</option>
                </select>
                <div>
                    <label class="block text-[11px] font-medium text-slate-500 mb-1">Ngày tham gia (nếu Có)</label>
                    <input type="date" name="{{ $dateCol }}" id="{{ $dateCol }}" value="{{ $val($dateCol) }}"
                        class="w-full px-3 py-1.5 text-sm border border-slate-300 rounded-lg">
                </div>
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Chiều cao (cm)</label>
            <input type="number" step="0.1" name="chieu_cao" value="{{ $val('chieu_cao') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div>
            <label class="block text-xs font-semibold text-slate-700 mb-1">Cân nặng (kg)</label>
            <input type="number" step="0.1" name="can_nang" value="{{ $val('can_nang') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
        <div class="md:col-span-2">
            <label class="block text-xs font-semibold text-slate-700 mb-1">Thông tin khác</label>
            <input type="text" name="thong_tin_khac" value="{{ $val('thong_tin_khac') }}"
                class="w-full px-3 py-2 text-sm border border-slate-300 rounded-lg">
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const diaGioi = @json($diaGioi);

    function setupAddressCascade(tinhId, xaId) {
        const tinhEl = document.getElementById(tinhId);
        const xaEl = document.getElementById(xaId);
        if (!tinhEl || !xaEl) return;

        function refreshXa() {
            const selectedTinh = tinhEl.value;
            const currentXa = xaEl.dataset.selected || xaEl.value;
            const list = diaGioi[selectedTinh] || [];
            xaEl.innerHTML = '<option value="">-- Chọn Phường/Xã --</option>';
            list.forEach(xa => {
                const opt = document.createElement('option');
                opt.value = xa;
                opt.textContent = xa;
                if (xa === currentXa) opt.selected = true;
                xaEl.appendChild(opt);
            });
            xaEl.dataset.selected = '';
        }

        tinhEl.addEventListener('change', refreshXa);
        refreshXa();
    }

    setupAddressCascade('hktt_tinh_tp', 'hktt_phuong_xa');
    setupAddressCascade('noi_o_tinh_tp', 'noi_o_phuong_xa');

    // Cascading Đơn vị -> Phòng ban -> Bộ phận & Vị trí công việc
    const donViEl = document.getElementById('select_don_vi');
    const phongBanEl = document.getElementById('select_phong_ban');
    const boPhanEl = document.getElementById('select_bo_phan');
    const viTriEl = document.getElementById('select_vi_tri');

    function filterOptions(childEl, attrName, parentVal) {
        if (!childEl) return;
        Array.from(childEl.options).forEach((opt, idx) => {
            if (idx === 0) return;
            const match = !parentVal || !opt.dataset[attrName] || opt.dataset[attrName] === parentVal;
            opt.hidden = !match;
            if (!match && opt.selected) opt.selected = false;
        });
    }

    if (donViEl && phongBanEl) {
        donViEl.addEventListener('change', () => {
            filterOptions(phongBanEl, 'donVi', donViEl.value);
            filterOptions(boPhanEl, 'phongBan', phongBanEl.value);
            filterOptions(viTriEl, 'phongBan', phongBanEl.value);
        });
        filterOptions(phongBanEl, 'donVi', donViEl.value);
    }

    if (phongBanEl) {
        phongBanEl.addEventListener('change', () => {
            filterOptions(boPhanEl, 'phongBan', phongBanEl.value);
            filterOptions(viTriEl, 'phongBan', phongBanEl.value);
        });
        filterOptions(boPhanEl, 'phongBan', phongBanEl.value);
        filterOptions(viTriEl, 'phongBan', phongBanEl.value);
    }

    // Tự động tính tuổi & thâm niên
    const dobEl = document.getElementById('input_ngay_sinh');
    const ageEl = document.getElementById('preview_tuoi');
    function updateAge() {
        if (!dobEl || !ageEl || !dobEl.value) return;
        const dob = new Date(dobEl.value);
        const now = new Date();
        let age = now.getFullYear() - dob.getFullYear();
        const m = now.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < dob.getDate())) age--;
        ageEl.value = (age >= 0 ? age : 0) + ' tuổi';
    }
    dobEl?.addEventListener('change', updateAge);
    updateAge();

    const startEl = document.getElementById('input_ngay_vao_cong_ty');
    const endEl = document.getElementById('input_ngay_thoi_viec');
    const tenureEl = document.getElementById('preview_tham_nien');
    function updateTenure() {
        if (!startEl || !tenureEl || !startEl.value) return;
        const start = new Date(startEl.value);
        const end = endEl?.value ? new Date(endEl.value) : new Date();
        if (end < start) { tenureEl.value = '0 năm 0 tháng'; return; }
        let months = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
        if (end.getDate() < start.getDate()) months--;
        months = Math.max(0, months);
        tenureEl.value = Math.floor(months / 12) + ' năm ' + (months % 12) + ' tháng';
    }
    startEl?.addEventListener('change', updateTenure);
    endEl?.addEventListener('change', updateTenure);
    updateTenure();

    // Điều kiện bắt buộc ngày bảo hiểm
    document.querySelectorAll('.insurance-select').forEach(sel => {
        const target = document.getElementById(sel.dataset.dateTarget);
        const sync = () => {
            if (!target) return;
            const active = sel.value === '1';
            target.disabled = !active;
            target.required = active;
            if (!active) target.value = '';
        };
        sel.addEventListener('change', sync);
        sync();
    });
});
</script>
