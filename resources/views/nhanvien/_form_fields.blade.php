{{--
    Thành phần biểu mẫu dùng chung cho chức năng Thêm mới và Cập nhật hồ sơ nhân viên.
    Thiết kế chuẩn 5 phân trang nghiệp vụ (Nhóm A -> Nhóm H) theo giao diện mẫu hệ thống.
--}}
@php
    $isEdit = isset($nhanVien) && $nhanVien !== null;
    $formPrefix = $prefix ?? ($isEdit ? 'edit_' : 'add_');
    $phongBanList = $allPhongBans ?? ($phongBans ?? collect());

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

<div class="employee-tabbed-form" data-form-prefix="{{ $formPrefix }}">
    {{-- Thanh điều hướng 5 nhóm phân trang nghiệp vụ theo giao diện mẫu --}}
    <div class="px-6 pt-2 pb-0 bg-surface border-b border-outline-variant/20 shrink-0 flex items-center gap-2 overflow-x-auto select-none">
        <button
            class="emp-tab-btn active px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-primary text-primary font-bold inline-flex items-center gap-2 transition-colors shrink-0 cursor-pointer"
            data-tab="{{ $formPrefix }}tab-nhom-a" type="button">
            <span class="material-symbols-outlined text-[19px]">badge</span>
            <span>A. Thông tin cơ bản</span>
        </button>
        <button
            class="emp-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0 cursor-pointer"
            data-tab="{{ $formPrefix }}tab-nhom-bc" type="button">
            <span class="material-symbols-outlined text-[19px]">family_restroom</span>
            <span>B &amp; C. Cá nhân, Gia đình &amp; Địa chỉ</span>
        </button>
        <button
            class="emp-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0 cursor-pointer"
            data-tab="{{ $formPrefix }}tab-nhom-de" type="button">
            <span class="material-symbols-outlined text-[19px]">history_edu</span>
            <span>D &amp; E. Giấy tờ &amp; Quá trình làm việc</span>
        </button>
        <button
            class="emp-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0 cursor-pointer"
            data-tab="{{ $formPrefix }}tab-nhom-fg" type="button">
            <span class="material-symbols-outlined text-[19px]">school</span>
            <span>F &amp; G. Trình độ &amp; Hợp đồng</span>
        </button>
        <button
            class="emp-tab-btn px-3.5 py-3 font-title-sm text-title-sm border-b-2 border-transparent text-outline hover:text-on-surface font-medium inline-flex items-center gap-2 transition-colors shrink-0 cursor-pointer"
            data-tab="{{ $formPrefix }}tab-nhom-h" type="button">
            <span class="material-symbols-outlined text-[19px]">account_balance</span>
            <span>H. Liên hệ, Ngân hàng &amp; Bảo hiểm</span>
        </button>
    </div>

    <div class="p-6 space-y-6 bg-surface-bright">
        {{-- Hiển thị danh sách lỗi kiểm tra dữ liệu đầu vào (nếu có) --}}
        @if ($errors->any())
            <div class="p-4 rounded-xl bg-error-container/25 border border-error/30 text-body-sm text-error space-y-1">
                <div class="font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">error</span>
                    <span>Dữ liệu hồ sơ chưa hợp lệ, vui lòng kiểm tra lại các thông tin sau:</span>
                </div>
                @foreach ($errors->all() as $error)
                    <div class="pl-6">• {{ $error }}</div>
                @endforeach
            </div>
        @endif

        {{-- TAB 1: NHÓM A - THÔNG TIN CƠ BẢN & TỔ CHỨC --}}
        <div class="emp-tab-pane space-y-5" id="{{ $formPrefix }}tab-nhom-a">
            {{-- Khung tải ảnh chân dung nhân sự theo giao diện mẫu --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 flex flex-col sm:flex-row items-center gap-5">
                <div class="relative group shrink-0">
                    <div class="w-24 h-24 rounded-2xl border-2 border-dashed border-outline-variant/60 bg-surface-container flex flex-col items-center justify-center text-outline group-hover:border-primary group-hover:text-primary transition-all">
                        <span class="material-symbols-outlined text-[32px]">add_a_photo</span>
                        <span class="text-[11px] font-semibold mt-1">Ảnh hồ sơ</span>
                    </div>
                </div>
                <div class="flex-1 text-center sm:text-left">
                    <div class="flex flex-wrap items-center justify-center sm:justify-start gap-2">
                        <h4 class="text-title-md font-title-md text-on-surface font-bold">Ảnh chân dung nhân sự</h4>
                        <span class="text-label-sm text-outline font-normal">(Kích thước 3x4 hoặc 4x6, tối đa 5MB)</span>
                        <span class="px-2 py-0.5 rounded text-label-sm bg-primary/10 text-primary font-semibold">Nhóm A</span>
                    </div>
                    <p class="text-body-sm text-outline mt-1">
                        Hồ sơ định danh được đồng bộ hóa với thẻ nhân viên điện tử, tài khoản đăng nhập và phân hệ chấm công nhận diện khuôn mặt FaceID.
                    </p>
                    @if($isEdit)
                        <p class="text-label-sm text-amber-700 font-semibold mt-2">
                            Lưu ý: Các trường Mã nhân viên, Số thứ tự, Tuổi, Thâm niên và Tài khoản đăng nhập được hệ thống khóa bảo vệ tự động.
                        </p>
                    @endif
                </div>
            </div>

            {{-- Hàng 1: STT, Mã nhân viên, Họ và tên, Giới tính --}}
            <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        STT <span class="text-error">*</span>
                    </label>
                    <input type="number" name="stt"
                        value="{{ $isEdit ? $nhanVien->stt : $val('stt', $stt ?? 1) }}"
                        {{ $isEdit ? 'readonly' : 'required' }}
                        class="w-full h-10 px-3 text-data-mono font-data-mono font-bold rounded-lg border border-outline-variant/50 focus:outline-none {{ $isEdit ? 'bg-surface-container-high text-outline cursor-not-allowed' : 'bg-surface-container-lowest text-on-surface focus:border-primary' }}" />
                </div>

                <div class="md:col-span-3">
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Mã nhân viên (Hệ thống) <span class="text-error">*</span>
                    </label>
                    <div class="relative">
                        <input type="text" name="ma_nhan_vien"
                            value="{{ $isEdit ? $nhanVien->ma_nhan_vien : $val('ma_nhan_vien', $ma_nhan_vien ?? '') }}"
                            {{ $isEdit ? 'readonly' : 'required' }}
                            class="w-full h-10 pl-3.5 pr-20 text-data-mono font-data-mono font-bold text-secondary rounded-lg bg-surface-container-high border border-outline-variant/50 focus:outline-none {{ $isEdit ? 'cursor-not-allowed' : '' }}" />
                        <span class="absolute right-2 top-1/2 -translate-y-1/2 text-label-sm font-semibold {{ $isEdit ? 'text-outline bg-surface-container' : 'text-emerald-700 bg-emerald-50' }} px-2 py-0.5 rounded">
                            {{ $isEdit ? 'Đã khóa' : 'Tự động' }}
                        </span>
                    </div>
                </div>

                <div class="md:col-span-5">
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Họ và tên nhân viên <span class="text-error">*</span>
                    </label>
                    <input type="text" name="ho_va_ten" id="{{ $formPrefix }}ho_va_ten"
                        value="{{ $val('ho_va_ten') }}" required placeholder="VD: Nguyễn Thị Mai"
                        class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-medium" />
                </div>

                <div class="md:col-span-2">
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Giới tính <span class="text-error">*</span>
                    </label>
                    <select name="gioi_tinh" required
                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">-- Chọn --</option>
                        @foreach($gioiTinhs as $gt)
                            <option value="{{ $gt }}" @selected($val('gioi_tinh', 'Nam') === $gt)>{{ $gt }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Hàng 2: Ngày sinh, Tuổi tự động, Đơn vị, Phòng ban, Bộ phận --}}
            <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Ngày sinh <span class="text-error">*</span>
                    </label>
                    <input type="date" name="ngay_sinh" id="{{ $formPrefix }}ngay_sinh"
                        value="{{ $val('ngay_sinh') }}" required
                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none" />
                </div>

                <div>
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Tuổi (Tự động)
                    </label>
                    <input type="text" id="{{ $formPrefix }}preview_tuoi"
                        value="{{ $isEdit && $nhanVien->tuoi !== null ? $nhanVien->tuoi . ' tuổi' : '' }}" readonly
                        placeholder="Tự tính từ ngày sinh"
                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-high border border-outline-variant/50 text-primary font-semibold focus:outline-none cursor-not-allowed" />
                </div>

                <div>
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Đơn vị / Khối <span class="text-error">*</span>
                    </label>
                    <select name="ma_don_vi" id="{{ $formPrefix }}select_don_vi" required
                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">-- Chọn đơn vị --</option>
                        @foreach($donVis as $dv)
                            <option value="{{ $dv->ma_don_vi }}" @selected($val('ma_don_vi') === $dv->ma_don_vi)>{{ $dv->ten_don_vi }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Phòng ban <span class="text-error">*</span>
                    </label>
                    <select name="ma_phong_ban" id="{{ $formPrefix }}select_phong_ban" required
                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">-- Chọn phòng ban --</option>
                        @foreach($phongBanList as $pb)
                            <option value="{{ $pb->ma_phong_ban }}" data-don-vi="{{ $pb->ma_don_vi }}" @selected($val('ma_phong_ban') === $pb->ma_phong_ban)>
                                {{ $pb->ten_phong_ban }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                        Bộ phận trực thuộc <span class="text-error">*</span>
                    </label>
                    <select name="ma_bo_phan" id="{{ $formPrefix }}select_bo_phan" required
                        class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                        <option value="">-- Chọn bộ phận --</option>
                        @foreach($boPhans as $bp)
                            <option value="{{ $bp->ma_bo_phan }}" data-phong-ban="{{ $bp->ma_phong_ban }}" @selected($val('ma_bo_phan') === $bp->ma_bo_phan)>
                                {{ $bp->ten_bo_phan }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Khối Chức vụ, Chức danh, Vị trí công việc & Trạng thái --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center justify-between">
                    <span class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">corporate_fare</span>
                        Chức vụ, Chức danh &amp; Vị trí công việc
                    </span>
                    <span class="text-label-sm text-outline font-normal">Chi tiết Nhóm A</span>
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Chức vụ <span class="text-error">*</span>
                        </label>
                        <select name="ma_chuc_vu" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            <option value="">-- Chọn chức vụ --</option>
                            @foreach($chucVus as $cv)
                                <option value="{{ $cv->ma_chuc_vu }}" @selected($val('ma_chuc_vu') === $cv->ma_chuc_vu)>{{ $cv->ten_chuc_vu }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Chức danh đảm nhiệm <span class="text-error">*</span>
                        </label>
                        <input type="text" name="chuc_danh_dam_nhiem" value="{{ $val('chuc_danh_dam_nhiem') }}" required
                            placeholder="VD: Chuyên viên Nhân sự cao cấp"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Vị trí công việc <span class="text-error">*</span>
                        </label>
                        <select name="ma_vi_tri_cong_viec" id="{{ $formPrefix }}select_vi_tri" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            <option value="">-- Chọn vị trí công việc --</option>
                            @foreach($viTriCongViecs as $vt)
                                <option value="{{ $vt->ma_vi_tri_cong_viec }}" data-phong-ban="{{ $vt->ma_phong_ban }}" @selected($val('ma_vi_tri_cong_viec') === $vt->ma_vi_tri_cong_viec)>
                                    {{ $vt->ten_vi_tri_cong_viec }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 pt-1">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Loại lao động <span class="text-error">*</span>
                        </label>
                        <select name="ma_loai_lao_dong" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none">
                            @foreach($loaiLaoDongs as $code => $label)
                                <option value="{{ $code }}" @selected($val('ma_loai_lao_dong', 'ChinhThuc') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày vào làm việc <span class="text-error">*</span>
                        </label>
                        <input type="date" name="ngay_vao_lam_viec" id="{{ $formPrefix }}ngay_vao_lam_viec"
                            value="{{ $val('ngay_vao_lam_viec', now()->toDateString()) }}" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày cảnh báo <span class="text-error">*</span>
                        </label>
                        <input type="date" name="ngay_canh_bao"
                            value="{{ $val('ngay_canh_bao', now()->addYear()->toDateString()) }}" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none" />
                    </div>

                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Trạng thái nhân viên <span class="text-error">*</span>
                        </label>
                        <select name="trang_thai_nhan_vien" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:ring-1 focus:ring-primary focus:outline-none font-medium text-emerald-700">
                            @foreach($trangThais as $tt)
                                <option value="{{ $tt }}" @selected($val('trang_thai_nhan_vien', 'Đang làm việc') === $tt)>{{ $tt }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 2: NHÓM B & C - CÁ NHÂN, GIA ĐÌNH & ĐỊA CHỈ --}}
        <div class="emp-tab-pane hidden space-y-5" id="{{ $formPrefix }}tab-nhom-bc">
            {{-- Nhóm B: Cá nhân và gia đình --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">diversity_1</span>
                        B. Thông tin cá nhân và gia đình
                    </h4>
                    <span class="text-label-sm px-2 py-0.5 rounded bg-surface-container text-secondary font-semibold">Nhóm dữ liệu chi tiết</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Họ <span class="text-error">*</span>
                        </label>
                        <input type="text" name="ho" id="{{ $formPrefix }}ho" value="{{ $val('ho') }}" required placeholder="Nguyễn"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Tên đệm &amp; Tên <span class="text-error">*</span>
                        </label>
                        <input type="text" name="ten" id="{{ $formPrefix }}ten" value="{{ $val('ten') }}" required placeholder="Thị Mai"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Nơi sinh <span class="text-error">*</span>
                        </label>
                        <input type="text" name="noi_sinh" value="{{ $val('noi_sinh', 'Hà Nội') }}" required
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Quê quán <span class="text-error">*</span>
                        </label>
                        <input type="text" name="que_quan" value="{{ $val('que_quan', 'Hà Nội') }}" required
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Tình trạng hôn nhân</label>
                        <select name="tinh_trang_hon_nhan"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn --</option>
                            @foreach($honNhans as $hn)
                                <option value="{{ $hn }}" @selected($val('tinh_trang_hon_nhan', 'Độc thân') === $hn)>{{ $hn }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Dân tộc</label>
                        <select name="ma_dan_toc"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn --</option>
                            @foreach($danTocs as $dt)
                                <option value="{{ $dt }}" @selected($val('ma_dan_toc', 'Kinh') === $dt)>{{ $dt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Tôn giáo</label>
                        <select name="ma_ton_giao"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn --</option>
                            @foreach($tonGiaos as $tg)
                                <option value="{{ $tg }}" @selected($val('ma_ton_giao', 'Không') === $tg)>{{ $tg }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thành phần gia đình</label>
                        <input type="text" name="thanh_phan_gia_dinh" value="{{ $val('thanh_phan_gia_dinh') }}"
                            placeholder="VD: Cán bộ công chức"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thành phần bản thân</label>
                        <input type="text" name="thanh_phan_ban_than" value="{{ $val('thanh_phan_ban_than') }}"
                            placeholder="VD: Nhân viên văn phòng"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 pt-1">
                    @foreach([
                        'la_dang_vien' => 'Đảng viên',
                        'la_doan_vien' => 'Đoàn viên',
                        'da_tham_gia_quan_doi' => 'Đã tham gia quân đội',
                        'la_thuong_binh' => 'Thương binh',
                        'gia_dinh_liet_sy' => 'Gia đình liệt sỹ',
                    ] as $col => $lbl)
                        <label class="flex items-center gap-2 p-2.5 rounded-lg bg-surface-container-lowest border border-outline-variant/40 hover:bg-surface-container-low cursor-pointer text-label-md font-medium text-on-surface">
                            <input type="hidden" name="{{ $col }}" value="0">
                            <input type="checkbox" name="{{ $col }}" value="1" @checked($boolVal($col)) class="rounded border-outline-variant text-primary focus:ring-primary">
                            <span>{{ $lbl }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            {{-- Nhóm C: Địa chỉ và liên hệ khẩn cấp --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">home_pin</span>
                    C. Địa chỉ thường trú, nơi ở hiện nay &amp; liên hệ khẩn cấp
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">HKTT - Tỉnh/TP</label>
                        <select name="hktt_tinh_tp" id="{{ $formPrefix }}hktt_tinh_tp"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn Tỉnh/TP --</option>
                            @foreach(array_keys($diaGioi) as $tinh)
                                <option value="{{ $tinh }}" @selected($val('hktt_tinh_tp') === $tinh)>{{ $tinh }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">HKTT - Phường/Xã</label>
                        <select name="hktt_phuong_xa" id="{{ $formPrefix }}hktt_phuong_xa" data-selected="{{ $val('hktt_phuong_xa') }}"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn Phường/Xã --</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">HKTT - Địa chỉ chi tiết</label>
                        <input type="text" name="hktt_dia_chi" value="{{ $val('hktt_dia_chi') }}"
                            placeholder="Số nhà, đường/phố..."
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Nơi ở hiện nay - Tỉnh/TP</label>
                        <select name="noi_o_tinh_tp" id="{{ $formPrefix }}noi_o_tinh_tp"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn Tỉnh/TP --</option>
                            @foreach(array_keys($diaGioi) as $tinh)
                                <option value="{{ $tinh }}" @selected($val('noi_o_tinh_tp') === $tinh)>{{ $tinh }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Nơi ở hiện nay - Phường/Xã</label>
                        <select name="noi_o_phuong_xa" id="{{ $formPrefix }}noi_o_phuong_xa" data-selected="{{ $val('noi_o_phuong_xa') }}"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn Phường/Xã --</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Nơi ở hiện nay - Địa chỉ chi tiết</label>
                        <input type="text" name="noi_o_dia_chi" value="{{ $val('noi_o_dia_chi') }}"
                            placeholder="Địa chỉ cư trú hiện tại..."
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>

                <div class="p-3.5 rounded-lg bg-surface-container-low border border-outline-variant/20 space-y-3">
                    <h5 class="text-label-md font-label-md font-bold text-on-surface flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[17px] text-amber-600">emergency</span>
                        Thông tin người liên hệ khẩn cấp
                    </h5>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <input type="text" name="lien_he_khan_1_ten" value="{{ $val('lien_he_khan_1_ten') }}" placeholder="Liên hệ 1 - Họ và tên"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                        <input type="text" name="lien_he_khan_1_quan_he" value="{{ $val('lien_he_khan_1_quan_he') }}" placeholder="Quan hệ (Bố/Mẹ/Vợ/Chồng)"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                        <input type="tel" name="lien_he_khan_1_dien_thoai" value="{{ $val('lien_he_khan_1_dien_thoai') }}" placeholder="Số điện thoại khẩn 1"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono" />
                        <input type="text" name="lien_he_khan_1_dia_chi" value="{{ $val('lien_he_khan_1_dia_chi') }}" placeholder="Địa chỉ liên hệ 1"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                        <input type="text" name="lien_he_khan_2_ten" value="{{ $val('lien_he_khan_2_ten') }}" placeholder="Liên hệ 2 - Họ và tên (nếu có)"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                        <input type="text" name="lien_he_khan_2_quan_he" value="{{ $val('lien_he_khan_2_quan_he') }}" placeholder="Quan hệ"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                        <input type="tel" name="lien_he_khan_2_dien_thoai" value="{{ $val('lien_he_khan_2_dien_thoai') }}" placeholder="Số điện thoại khẩn 2"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono" />
                        <input type="text" name="lien_he_khan_2_dia_chi" value="{{ $val('lien_he_khan_2_dia_chi') }}" placeholder="Địa chỉ liên hệ 2"
                            class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 3: NHÓM D & E - GIẤY TỜ TÙY THÂN & QUÁ TRÌNH LÀM VIỆC --}}
        <div class="emp-tab-pane hidden space-y-5" id="{{ $formPrefix }}tab-nhom-de">
            {{-- Nhóm D: Giấy tờ tùy thân --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">id_card</span>
                        D. Giấy tờ tùy thân (Số CMND/CCCD, ngày cấp, nơi cấp)
                    </h4>
                    <span class="text-label-sm px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-semibold border border-emerald-200">Kiểm tra định danh duy nhất</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Số CMND / CCCD <span class="text-error">*</span>
                        </label>
                        <input type="text" name="so_cccd" value="{{ $val('so_cccd') }}" required placeholder="001095000123"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono font-bold text-on-surface" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày cấp <span class="text-error">*</span>
                        </label>
                        <input type="date" name="ngay_cap_cccd" value="{{ $val('ngay_cap_cccd') }}" required
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Nơi cấp <span class="text-error">*</span>
                        </label>
                        <input type="text" name="noi_cap_cccd" value="{{ $val('noi_cap_cccd', 'Cục Cảnh sát QLHC về TTXH') }}" required
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>
            </div>

            {{-- Nhóm E: Quá trình làm việc --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <div class="flex items-center justify-between">
                    <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">work_history</span>
                        E. Quá trình làm việc &amp; Thâm niên công tác
                    </h4>
                    <span class="text-label-sm text-outline font-normal">Tự động tính thâm niên</span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Nơi làm việc <span class="text-error">*</span>
                        </label>
                        <select name="noi_lam_viec" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            @foreach($noiLamViecs as $nlv)
                                <option value="{{ $nlv }}" @selected($val('noi_lam_viec') === $nlv)>{{ $nlv }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày vào công ty <span class="text-error">*</span>
                        </label>
                        <input type="date" name="ngay_vao_cong_ty" id="{{ $formPrefix }}ngay_vao_cong_ty"
                            value="{{ $val('ngay_vao_cong_ty', now()->toDateString()) }}" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày vào chính thức <span class="text-error">*</span>
                        </label>
                        <input type="date" name="ngay_vao_chinh_thuc"
                            value="{{ $val('ngay_vao_chinh_thuc', now()->toDateString()) }}" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày thôi việc
                        </label>
                        <input type="date" name="ngay_thoi_viec" id="{{ $formPrefix }}ngay_thoi_viec"
                            value="{{ $val('ngay_thoi_viec') }}"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none text-outline" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 items-center">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thâm niên hiện tại (Tự động tính)</label>
                        <input type="text" id="{{ $formPrefix }}preview_tham_nien"
                            value="{{ $isEdit ? $nhanVien->tham_nien_text : '' }}" readonly
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-high border border-outline-variant/50 focus:outline-none font-semibold text-primary cursor-not-allowed" />
                    </div>
                    <div class="p-3 bg-surface-container-low rounded-lg border border-outline-variant/20 text-body-sm text-outline flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px] text-secondary">info</span>
                        <span>Ngày vào chính thức và ngày thôi việc (nếu có) không được nhỏ hơn ngày vào công ty.</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- TAB 4: NHÓM F & G - TRÌNH ĐỘ HỌC VẤN & HỢP ĐỒNG --}}
        <div class="emp-tab-pane hidden space-y-5" id="{{ $formPrefix }}tab-nhom-fg">
            {{-- Nhóm F: Trình độ học vấn --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">school</span>
                    F. Trình độ học vấn (Trình độ văn hóa, bằng cấp, chuyên ngành, nơi đào tạo)
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Trình độ văn hóa <span class="text-error">*</span>
                        </label>
                        <select name="ma_trinh_do_van_hoa" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            @foreach($trinhDoVanHoas as $code => $label)
                                <option value="{{ $code }}" @selected($val('ma_trinh_do_van_hoa', 'DaiHoc') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Bằng cấp cao nhất <span class="text-error">*</span>
                        </label>
                        <input type="text" name="bang_cap" value="{{ $val('bang_cap', 'Đại học') }}" required
                            placeholder="VD: Cử nhân / Kỹ sư / Thạc sĩ"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Chuyên ngành đào tạo <span class="text-error">*</span>
                        </label>
                        <input type="text" name="chuyen_nganh" value="{{ $val('chuyen_nganh') }}" required
                            placeholder="VD: Công nghệ thông tin / Quản trị nhân lực"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Trường tốt nghiệp</label>
                        <input type="text" name="truong_tot_nghiep" value="{{ $val('truong_tot_nghiep') }}"
                            placeholder="Nhập tên trường đào tạo..."
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Hình thức đào tạo</label>
                        <select name="hinh_thuc_dao_tao"
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            <option value="">-- Chọn hình thức --</option>
                            @foreach($hinhThucDaoTaos as $ht)
                                <option value="{{ $ht }}" @selected($val('hinh_thuc_dao_tao', 'Chính quy') === $ht)>{{ $ht }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- Nhóm G: Hợp đồng và thử việc (Quản lý độc lập theo quy định kịch bản) --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-secondary-fixed/60 text-primary flex items-center justify-center shrink-0">
                        <span class="material-symbols-outlined text-[20px]">assignment</span>
                    </div>
                    <div>
                        <h4 class="text-title-sm font-title-sm text-primary font-bold">G. Thông tin Hợp đồng lao động &amp; Thử việc</h4>
                        <p class="text-body-sm text-outline mt-0.5">
                            Theo quy định nghiệp vụ, dữ liệu hợp đồng lao động và quá trình thử việc được quản lý chuyên biệt tại phân hệ Quản lý hợp đồng lao động sau khi hồ sơ nhân sự được phê duyệt chính thức.
                        </p>
                    </div>
                </div>
                <span class="px-3 py-1.5 rounded-lg bg-secondary-fixed text-primary font-semibold text-label-sm shrink-0">
                    Liên kết phân hệ Hợp đồng
                </span>
            </div>
        </div>

        {{-- TAB 5: NHÓM H - LIÊN HỆ, NGÂN HÀNG, THUẾ & BẢO HIỂM --}}
        <div class="emp-tab-pane hidden space-y-5" id="{{ $formPrefix }}tab-nhom-h">
            <div class="p-3 bg-secondary-fixed/50 border border-primary/20 rounded-xl flex items-center justify-between text-body-sm text-primary">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">verified_user</span>
                    <span><strong>Phân quyền bảo mật Nhóm H:</strong> Dữ liệu liên hệ, tài khoản ngân hàng, mã số thuế và sổ bảo hiểm được kiểm soát trùng lặp toàn hệ thống.</span>
                </div>
                <span class="px-2 py-0.5 rounded text-label-sm font-bold bg-primary text-on-primary">Bảo mật HR</span>
            </div>

            {{-- H1: Kênh liên hệ & Tài khoản đăng nhập --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">contact_phone</span>
                    1. Thông tin liên hệ điện thoại, Email &amp; Tài khoản hệ thống
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Số di động chính <span class="text-error">*</span>
                        </label>
                        <input type="tel" name="so_di_dong" value="{{ $val('so_di_dong') }}" required placeholder="0981234567"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono font-bold" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Số điện thoại cơ quan
                        </label>
                        <input type="tel" name="so_dien_thoai_co_quan" value="{{ $val('so_dien_thoai_co_quan') }}" placeholder="02438889999"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Email định danh <span class="text-error">*</span>
                        </label>
                        <input type="email" name="email" value="{{ $val('email') }}" required placeholder="nhanvien@vnpt.vn"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Tài khoản đăng nhập
                        </label>
                        <input type="text" name="{{ $isEdit ? 'tai_khoan_dang_nhap' : '' }}"
                            value="{{ $isEdit ? $nhanVien->tai_khoan_dang_nhap : 'Tự động sinh khi lưu hồ sơ' }}" readonly
                            class="w-full h-10 px-3 text-body-sm rounded-lg bg-surface-container-high border border-outline-variant/50 text-outline font-data-mono focus:outline-none cursor-not-allowed" />
                    </div>
                </div>
            </div>

            {{-- H2: Tài khoản ngân hàng & Mã số thuế --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">credit_card</span>
                    2. Tài khoản Ngân hàng &amp; Mã số thuế thu nhập cá nhân
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Số tài khoản ngân hàng <span class="text-error">*</span>
                        </label>
                        <input type="text" name="so_tai_khoan_ngan_hang" value="{{ $val('so_tai_khoan_ngan_hang') }}" required placeholder="102938475601"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono font-bold text-secondary" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Chủ tài khoản <span class="text-error">*</span>
                        </label>
                        <input type="text" name="chu_tai_khoan" value="{{ $val('chu_tai_khoan') }}" required placeholder="NGUYEN THI MAI"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none uppercase font-semibold" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngân hàng thụ hưởng <span class="text-error">*</span>
                        </label>
                        <select name="ma_ngan_hang" required
                            class="w-full h-10 px-3 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none">
                            @foreach($nganHangs as $code => $label)
                                <option value="{{ $code }}" @selected($val('ma_ngan_hang', 'VCB') === $code)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Mã số thuế cá nhân <span class="text-error">*</span>
                        </label>
                        <input type="text" name="ma_so_thue" value="{{ $val('ma_so_thue') }}" required placeholder="8100001234"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono font-bold" />
                    </div>
                </div>
            </div>

            {{-- H3: Sổ lao động, Bảo hiểm & Thông tin bổ sung --}}
            <div class="p-4 rounded-xl bg-surface border border-outline-variant/30 space-y-4">
                <h4 class="text-title-sm font-title-sm text-primary font-bold flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px]">health_and_safety</span>
                    3. Sổ lao động, Chế độ Bảo hiểm (BHXH, BHTN, BHYT) &amp; Thông tin bổ sung
                </h4>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Số sổ lao động <span class="text-error">*</span>
                        </label>
                        <input type="text" name="so_so_lao_dong" value="{{ $val('so_so_lao_dong') }}" required placeholder="SLD000123"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none font-data-mono font-bold" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Ngày cấp sổ lao động <span class="text-error">*</span>
                        </label>
                        <input type="date" name="ngay_cap_so_lao_dong" value="{{ $val('ngay_cap_so_lao_dong', now()->toDateString()) }}" required
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">
                            Nơi cấp sổ lao động
                        </label>
                        <input type="text" name="noi_cap_so_lao_dong" value="{{ $val('noi_cap_so_lao_dong', 'Hà Nội') }}"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    @foreach([
                        ['tham_gia_bhxh', 'ngay_tham_gia_bhxh', 'Tham gia BHXH'],
                        ['tham_gia_bhtn', 'ngay_tham_gia_bhtn', 'Tham gia BHTN'],
                        ['tham_gia_bhyt', 'ngay_tham_gia_bhyt', 'Tham gia BHYT'],
                    ] as [$flag, $dateCol, $lbl])
                        <div class="p-3 rounded-xl bg-surface-container-lowest border border-outline-variant/40 space-y-2">
                            <label class="block text-label-md font-semibold text-on-surface">{{ $lbl }} <span class="text-error">*</span></label>
                            <select name="{{ $flag }}" data-date-target="{{ $formPrefix . $dateCol }}"
                                class="emp-insurance-select w-full h-9 px-3 text-body-sm rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:outline-none">
                                <option value="1" @selected($boolVal($flag, true) === true)>Có tham gia</option>
                                <option value="0" @selected($boolVal($flag, true) === false)>Không tham gia</option>
                            </select>
                            <div>
                                <label class="block text-label-sm text-outline mb-1">Ngày tham gia (bắt buộc nếu Có)</label>
                                <input type="date" name="{{ $dateCol }}" id="{{ $formPrefix . $dateCol }}"
                                    value="{{ $val($dateCol, now()->toDateString()) }}"
                                    class="w-full h-9 px-3 text-body-sm rounded-lg bg-surface border border-outline-variant/50 focus:border-primary focus:outline-none" />
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Chiều cao (cm)</label>
                        <input type="number" step="0.1" name="chieu_cao" value="{{ $val('chieu_cao') }}" placeholder="170"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div>
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Cân nặng (kg)</label>
                        <input type="number" step="0.1" name="can_nang" value="{{ $val('can_nang') }}" placeholder="65"
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-label-md font-label-md font-semibold text-on-surface mb-1.5">Thông tin bổ sung khác</label>
                        <input type="text" name="thong_tin_khac" value="{{ $val('thong_tin_khac') }}" placeholder="Ghi chú thêm nếu có..."
                            class="w-full h-10 px-3.5 text-body-md rounded-lg bg-surface-container-lowest border border-outline-variant/50 focus:border-primary focus:outline-none" />
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const prefix = @json($formPrefix);
    const diaGioi = @json($diaGioi);
    const container = document.querySelector(`.employee-tabbed-form[data-form-prefix="${prefix}"]`);
    if (!container) return;

    const tabBtns = container.querySelectorAll('.emp-tab-btn');
    const tabPanes = container.querySelectorAll('.emp-tab-pane');

    function activateTab(tabId) {
        tabBtns.forEach(b => {
            const isActive = b.getAttribute('data-tab') === tabId;
            b.classList.toggle('active', isActive);
            b.classList.toggle('border-primary', isActive);
            b.classList.toggle('text-primary', isActive);
            b.classList.toggle('font-bold', isActive);
            b.classList.toggle('border-transparent', !isActive);
            b.classList.toggle('text-outline', !isActive);
        });
        tabPanes.forEach(p => p.classList.toggle('hidden', p.id !== tabId));
    }

    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => activateTab(btn.getAttribute('data-tab')));
    });

    // Tự động chuyển đến phân trang chứa trường nhập liệu chưa hợp lệ khi gửi biểu mẫu
    const parentForm = container.closest('form');
    parentForm?.addEventListener('invalid', (e) => {
        const pane = e.target.closest('.emp-tab-pane');
        if (pane && pane.classList.contains('hidden')) {
            activateTab(pane.id);
        }
    }, true);

    // Tự động tách Họ và Tên khi nhập Họ và tên đầy đủ (nếu ô Họ/Tên còn trống)
    const fullNameEl = document.getElementById(prefix + 'ho_va_ten');
    const hoEl = document.getElementById(prefix + 'ho');
    const tenEl = document.getElementById(prefix + 'ten');
    fullNameEl?.addEventListener('blur', () => {
        const val = fullNameEl.value.trim();
        if (!val || (hoEl.value.trim() && tenEl.value.trim())) return;
        const parts = val.split(/\s+/);
        if (parts.length >= 2) {
            if (!hoEl.value.trim()) hoEl.value = parts[0];
            if (!tenEl.value.trim()) tenEl.value = parts.slice(1).join(' ');
        }
    });

    // Liên kết danh mục địa giới Tỉnh/TP -> Phường/Xã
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

    setupAddressCascade(prefix + 'hktt_tinh_tp', prefix + 'hktt_phuong_xa');
    setupAddressCascade(prefix + 'noi_o_tinh_tp', prefix + 'noi_o_phuong_xa');

    // Liên kết phân cấp Đơn vị -> Phòng ban -> Bộ phận & Vị trí công việc
    const donViEl = document.getElementById(prefix + 'select_don_vi');
    const phongBanEl = document.getElementById(prefix + 'select_phong_ban');
    const boPhanEl = document.getElementById(prefix + 'select_bo_phan');
    const viTriEl = document.getElementById(prefix + 'select_vi_tri');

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

    // Lấy thời điểm hiện tại theo múi giờ chuẩn Việt Nam (Asia/Ho_Chi_Minh)
    function getVnCurrentDate() {
        return new Date(new Date().toLocaleString('en-US', { timeZone: 'Asia/Ho_Chi_Minh' }));
    }

    // Tự động tính tuổi từ ngày sinh theo giờ chuẩn Việt Nam
    const dobEl = document.getElementById(prefix + 'ngay_sinh');
    const ageEl = document.getElementById(prefix + 'preview_tuoi');
    function updateAge() {
        if (!dobEl || !ageEl || !dobEl.value) return;
        const dob = new Date(dobEl.value);
        const now = getVnCurrentDate();
        let age = now.getFullYear() - dob.getFullYear();
        const m = now.getMonth() - dob.getMonth();
        if (m < 0 || (m === 0 && now.getDate() < dob.getDate())) age--;
        ageEl.value = (age >= 0 ? age : 0) + ' tuổi';
    }
    dobEl?.addEventListener('change', updateAge);
    updateAge();

    // Tự động tính thâm niên từ ngày vào công ty theo giờ chuẩn Việt Nam
    const startEl = document.getElementById(prefix + 'ngay_vao_cong_ty');
    const endEl = document.getElementById(prefix + 'ngay_thoi_viec');
    const tenureEl = document.getElementById(prefix + 'preview_tham_nien');
    function updateTenure() {
        if (!startEl || !tenureEl || !startEl.value) return;
        const start = new Date(startEl.value);
        const end = endEl?.value ? new Date(endEl.value) : getVnCurrentDate();
        if (end < start) {
            tenureEl.value = '0 năm 0 tháng';
            return;
        }
        let months = (end.getFullYear() - start.getFullYear()) * 12 + (end.getMonth() - start.getMonth());
        if (end.getDate() < start.getDate()) months--;
        months = Math.max(0, months);
        tenureEl.value = Math.floor(months / 12) + ' năm ' + (months % 12) + ' tháng';
    }
    startEl?.addEventListener('change', updateTenure);
    endEl?.addEventListener('change', updateTenure);
    updateTenure();

    // Ràng buộc ngày tham gia bảo hiểm theo trạng thái Có/Không
    container.querySelectorAll('.emp-insurance-select').forEach(sel => {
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
