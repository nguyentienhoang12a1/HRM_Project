@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index_show.css')
@endpush

@section('content')
<div class="max-w-[1360px] mx-auto p-space-lg space-y-6">
    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
            {{ session('success_message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm">
            {{ $errors->first() }}
        </div>
    @endif

    <!-- Top bar -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3">
            @if(in_array('NS_012', $authPermissions ?? [], true))
                <a href="{{ route('nhan_su.index') }}"
                    class="inline-flex items-center gap-2 px-3 py-2 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                    <span>Danh sách nhân viên</span>
                </a>
            @endif
            <div>
                <h1 class="text-xl font-bold text-on-surface">Hồ sơ chi tiết nhân viên (NS-013)</h1>
                <p class="text-xs text-outline">Mã định danh: <strong class="text-primary">{{ $nhanVien->ma_nhan_vien }}</strong> · STT: {{ $nhanVien->stt }}</p>
            </div>
        </div>

        <div class="flex items-center gap-2.5 flex-wrap">
            @if($canViewHistory)
                <a href="{{ route('nhan_su.history', $nhanVien->ma_nhan_vien) }}"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-white border border-slate-200 rounded-xl text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    <span class="material-symbols-outlined text-[18px]">history</span>
                    <span>Lịch sử công tác</span>
                </a>
            @endif

            @if($canEdit)
                <a href="{{ route('nhan_su.edit', $nhanVien->ma_nhan_vien) }}"
                    class="inline-flex items-center gap-1.5 px-4 py-2 bg-primary-container hover:bg-primary text-on-primary rounded-xl text-sm font-bold shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">edit_square</span>
                    <span>Cập nhật hồ sơ</span>
                </a>
            @endif

            @if($canDeactivate && $nhanVien->trang_thai_nhan_vien !== 'Ngừng hoạt động')
                <form action="{{ route('nhan_su.deactivate', $nhanVien->ma_nhan_vien) }}" method="POST"
                    onsubmit="return confirm('Xác nhận chuyển nhân viên {{ $nhanVien->ho_va_ten }} sang trạng thái Ngừng hoạt động?')">
                    @csrf
                    <button type="submit" class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 rounded-xl text-sm font-semibold cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">person_off</span>
                        <span>Ngừng hoạt động</span>
                    </button>
                </form>
            @endif
        </div>
    </div>

    <!-- E3: Cảnh báo hồ sơ chưa đầy đủ -->
    @if(!empty($missingOptionalFields))
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-[20px]">info</span>
            <div>
                <span class="font-bold">Dữ liệu hồ sơ chưa được cập nhật đầy đủ (E3):</span>
                Các trường còn thiếu: {{ implode(', ', $missingOptionalFields) }}.
            </div>
        </div>
    @endif

    @if($pendingUpdate)
        <div class="p-4 rounded-xl bg-blue-50 border border-blue-200 text-blue-800 text-sm flex items-center gap-3">
            <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
            <span>Hồ sơ đang có yêu cầu cập nhật #{{ $pendingUpdate->id }} chờ Admin phê duyệt (gửi lúc {{ optional($pendingUpdate->ngay_tao)->format('d/m/Y H:i') }}).</span>
        </div>
    @endif

    <!-- Overview Card -->
    <section class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-4">
            <div class="w-16 h-16 rounded-2xl bg-primary-container text-on-primary flex items-center justify-center text-2xl font-extrabold">
                {{ mb_strtoupper(mb_substr($nhanVien->ten ?: $nhanVien->ho_va_ten, 0, 1)) }}
            </div>
            <div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $nhanVien->ho_va_ten }}</h2>
                    <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                        {{ $nhanVien->trang_thai_nhan_vien ?? 'Đang làm việc' }}
                    </span>
                </div>
                <p class="text-sm text-slate-600 mt-0.5">
                    {{ $nhanVien->chucVu->ten_chuc_vu ?? $nhanVien->chuc_danh_dam_nhiem }} ·
                    {{ $nhanVien->phongBan->ten_phong_ban ?? 'Chưa phân phòng' }}
                    @if($nhanVien->boPhan) · {{ $nhanVien->boPhan->ten_bo_phan }} @endif
                </p>
                <p class="text-xs text-slate-400 mt-1">
                    Tài khoản: <strong>{{ $nhanVien->tai_khoan_dang_nhap ?? optional($nhanVien->taiKhoan)->ten_tai_khoan }}</strong> ·
                    Tuổi: <strong>{{ $nhanVien->tuoi ?? '—' }}</strong> ·
                    Thâm niên: <strong>{{ $nhanVien->tham_nien_text }}</strong>
                </p>
            </div>
        </div>
    </section>

    <!-- 8 Information Groups -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 text-sm">
        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5">
            <h3 class="font-bold text-primary border-b pb-2">1. Thông tin cơ bản &amp; Tổ chức</h3>
            @foreach([
                'Mã nhân viên' => $nhanVien->ma_nhan_vien,
                'STT' => $nhanVien->stt,
                'Giới tính' => $nhanVien->gioi_tinh,
                'Đơn vị' => $nhanVien->donVi->ten_don_vi ?? $nhanVien->ma_don_vi,
                'Phòng ban' => $nhanVien->phongBan->ten_phong_ban ?? $nhanVien->ma_phong_ban,
                'Bộ phận' => $nhanVien->boPhan->ten_bo_phan ?? $nhanVien->ma_bo_phan,
                'Chức vụ' => $nhanVien->chucVu->ten_chuc_vu ?? $nhanVien->ma_chuc_vu,
                'Chức danh đảm nhiệm' => $nhanVien->chuc_danh_dam_nhiem,
                'Vị trí công việc' => $nhanVien->viTriCongViec->ten_vi_tri_cong_viec ?? $nhanVien->ma_vi_tri_cong_viec,
                'Ngày vào làm việc' => optional($nhanVien->ngay_vao_lam_viec)->format('d/m/Y'),
                'Ngày cảnh báo' => optional($nhanVien->ngay_canh_bao)->format('d/m/Y'),
            ] as $lbl => $val)
                <div class="flex justify-between gap-4 py-1 border-b border-slate-50">
                    <span class="text-slate-500">{{ $lbl }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $val ?: '—' }}</span>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5">
            <h3 class="font-bold text-primary border-b pb-2">2. Thông tin cá nhân &amp; gia đình</h3>
            @foreach([
                'Họ và tên' => trim(($nhanVien->ho ?? '') . ' ' . ($nhanVien->ten ?? '')) ?: $nhanVien->ho_va_ten,
                'Ngày sinh' => optional($nhanVien->ngay_sinh)->format('d/m/Y') . ($nhanVien->tuoi ? " ({$nhanVien->tuoi} tuổi)" : ''),
                'Nơi sinh' => $nhanVien->noi_sinh,
                'Quê quán' => $nhanVien->que_quan,
                'Tình trạng hôn nhân' => $nhanVien->tinh_trang_hon_nhan,
                'Dân tộc' => $nhanVien->ma_dan_toc,
                'Tôn giáo' => $nhanVien->ma_ton_giao,
                'Đảng viên / Đoàn viên' => ($nhanVien->la_dang_vien ? 'Đảng viên' : 'Không') . ' / ' . ($nhanVien->la_doan_vien ? 'Đoàn viên' : 'Không'),
                'Diện chính sách' => collect([
                    $nhanVien->da_tham_gia_quan_doi ? 'Quân đội' : null,
                    $nhanVien->la_thuong_binh ? 'Thương binh' : null,
                    $nhanVien->gia_dinh_liet_sy ? 'Gia đình liệt sỹ' : null,
                ])->filter()->implode(', ') ?: 'Không',
                'Thành phần gia đình' => $nhanVien->thanh_phan_gia_dinh,
                'Thành phần bản thân' => $nhanVien->thanh_phan_ban_than,
            ] as $lbl => $val)
                <div class="flex justify-between gap-4 py-1 border-b border-slate-50">
                    <span class="text-slate-500">{{ $lbl }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $val ?: '—' }}</span>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5">
            <h3 class="font-bold text-primary border-b pb-2">3. Địa chỉ &amp; Liên hệ</h3>
            @foreach([
                'Hộ khẩu thường trú' => collect([$nhanVien->hktt_dia_chi, $nhanVien->hktt_phuong_xa, $nhanVien->hktt_tinh_tp])->filter()->implode(', '),
                'Nơi ở hiện nay' => collect([$nhanVien->noi_o_dia_chi, $nhanVien->noi_o_phuong_xa, $nhanVien->noi_o_tinh_tp])->filter()->implode(', '),
                'Số di động' => $nhanVien->so_di_dong,
                'Điện thoại cơ quan' => $nhanVien->so_dien_thoai_co_quan,
                'Email' => $nhanVien->email,
                'Liên hệ khẩn 1' => collect([$nhanVien->lien_he_khan_1_ten, $nhanVien->lien_he_khan_1_quan_he, $nhanVien->lien_he_khan_1_dien_thoai])->filter()->implode(' - '),
                'Liên hệ khẩn 2' => collect([$nhanVien->lien_he_khan_2_ten, $nhanVien->lien_he_khan_2_quan_he, $nhanVien->lien_he_khan_2_dien_thoai])->filter()->implode(' - '),
            ] as $lbl => $val)
                <div class="flex justify-between gap-4 py-1 border-b border-slate-50">
                    <span class="text-slate-500">{{ $lbl }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $val ?: '—' }}</span>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5">
            <h3 class="font-bold text-primary border-b pb-2">4. Giấy tờ tùy thân &amp; Trình độ học vấn</h3>
            @foreach([
                'Số CMND/CCCD' => $nhanVien->so_cccd,
                'Ngày cấp / Nơi cấp' => trim((optional($nhanVien->ngay_cap_cccd)->format('d/m/Y') ?? '—') . ' · ' . ($nhanVien->noi_cap_cccd ?? '')),
                'Trình độ văn hóa' => $catalogLabels['trinh_do_van_hoa'] ?? $nhanVien->ma_trinh_do_van_hoa,
                'Bằng cấp' => $nhanVien->bang_cap,
                'Chuyên ngành' => $nhanVien->chuyen_nganh,
                'Trường tốt nghiệp' => $nhanVien->truong_tot_nghiep,
                'Hình thức đào tạo' => $nhanVien->hinh_thuc_dao_tao,
            ] as $lbl => $val)
                <div class="flex justify-between gap-4 py-1 border-b border-slate-50">
                    <span class="text-slate-500">{{ $lbl }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $val ?: '—' }}</span>
                </div>
            @endforeach
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5">
            <h3 class="font-bold text-primary border-b pb-2">5. Quá trình làm việc &amp; Hợp đồng</h3>
            @foreach([
                'Nơi làm việc' => $nhanVien->noi_lam_viec,
                'Loại lao động' => $catalogLabels['loai_lao_dong'] ?? $nhanVien->ma_loai_lao_dong,
                'Ngày vào công ty' => optional($nhanVien->ngay_vao_cong_ty)->format('d/m/Y'),
                'Ngày vào chính thức' => optional($nhanVien->ngay_vao_chinh_thuc)->format('d/m/Y'),
                'Ngày thôi việc' => optional($nhanVien->ngay_thoi_viec)->format('d/m/Y'),
                'Thâm niên' => $nhanVien->tham_nien_text,
            ] as $lbl => $val)
                <div class="flex justify-between gap-4 py-1 border-b border-slate-50">
                    <span class="text-slate-500">{{ $lbl }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $val ?: '—' }}</span>
                </div>
            @endforeach

            @if($nhanVien->hopDongs->isNotEmpty())
                <div class="pt-2">
                    <div class="text-xs font-bold uppercase text-slate-500 mb-1.5">Hợp đồng lao động</div>
                    @foreach($nhanVien->hopDongs as $hd)
                        <div class="p-2.5 rounded-lg bg-slate-50 border border-slate-100 text-xs flex justify-between">
                            <span><strong>{{ $hd->ma_hop_dong }}</strong> · {{ $hd->loai_hop_dong }}</span>
                            <span>{{ optional($hd->ngay_bat_dau)->format('d/m/Y') }} - {{ optional($hd->ngay_ket_thuc)->format('d/m/Y') ?? 'Vô thời hạn' }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2.5">
            <h3 class="font-bold text-primary border-b pb-2">6. Ngân hàng, Thuế &amp; Bảo hiểm</h3>
            @foreach([
                'Số tài khoản ngân hàng' => $nhanVien->so_tai_khoan_ngan_hang,
                'Chủ tài khoản' => $nhanVien->chu_tai_khoan,
                'Ngân hàng' => $catalogLabels['ngan_hang'] ?? $nhanVien->ma_ngan_hang,
                'Mã số thuế' => $nhanVien->ma_so_thue,
                'Số sổ lao động' => $nhanVien->so_so_lao_dong . ' (Cấp: ' . (optional($nhanVien->ngay_cap_so_lao_dong)->format('d/m/Y') ?? '—') . ')',
                'BHXH' => $nhanVien->tham_gia_bhxh ? 'Có (' . (optional($nhanVien->ngay_tham_gia_bhxh)->format('d/m/Y') ?? '') . ')' : 'Không',
                'BHTN' => $nhanVien->tham_gia_bhtn ? 'Có (' . (optional($nhanVien->ngay_tham_gia_bhtn)->format('d/m/Y') ?? '') . ')' : 'Không',
                'BHYT' => $nhanVien->tham_gia_bhyt ? 'Có (' . (optional($nhanVien->ngay_tham_gia_bhyt)->format('d/m/Y') ?? '') . ')' : 'Không',
                'Chiều cao / Cân nặng' => ($nhanVien->chieu_cao ? $nhanVien->chieu_cao . ' cm' : '—') . ' / ' . ($nhanVien->can_nang ? $nhanVien->can_nang . ' kg' : '—'),
                'Thông tin khác' => $nhanVien->thong_tin_khac,
            ] as $lbl => $val)
                <div class="flex justify-between gap-4 py-1 border-b border-slate-50">
                    <span class="text-slate-500">{{ $lbl }}</span>
                    <span class="font-semibold text-slate-800 text-right">{{ $val ?: '—' }}</span>
                </div>
            @endforeach
        </div>
    </div>

    @if($canViewHistory && $lichSuThayDois->isNotEmpty())
        <section class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
            <h3 class="font-bold text-primary border-b pb-2">Lịch sử công tác &amp; thay đổi gần đây (NS-019)</h3>
            <div class="divide-y divide-slate-100 text-sm">
                @foreach($lichSuThayDois->take(5) as $ls)
                    <div class="py-2.5 flex items-start justify-between gap-4">
                        <div>
                            <span class="px-2 py-0.5 rounded bg-indigo-50 text-indigo-700 text-xs font-bold mr-2">{{ $ls->loai_thay_doi }}</span>
                            <span class="text-slate-800">{{ $ls->noi_dung_thay_doi }}</span>
                        </div>
                        <span class="text-xs text-slate-400 shrink-0">{{ optional($ls->thoi_gian)->format('d/m/Y H:i') }}</span>
                    </div>
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
