<?php

namespace App\Services;

use App\Models\BoPhan;
use App\Models\ChucVu;
use App\Models\DonVi;
use App\Models\HoSoChoPheDuyet;
use App\Models\LichSuThayDoiNhanVien;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Models\TaiKhoan;
use App\Models\ViTriCongViec;
use App\Models\YeuCauCapNhatNhanVien;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

/**
 * Dịch vụ nghiệp vụ trung tâm xử lý vòng đời Hồ sơ Nhân sự & Quy trình Phê duyệt 2 bước.
 *
 * Bao gồm:
 * - Tự động sinh số thứ tự (STT), Mã nhân viên định dạng `VNPTxxxx` và Tên tài khoản đăng nhập không trùng
 * - Kiểm tra tính hợp lệ (Validation) 8 nhóm dữ liệu hồ sơ, phân cấp Đơn vị -> Phòng ban -> Bộ phận và Địa giới hành chính
 * - Tính toán tự động Tuổi và Thâm niên công tác
 * - Trích xuất bảng đối chiếu thay đổi (Diff) giữa hồ sơ hiện tại và yêu cầu cập nhật
 * - Xử lý giao dịch (DB Transaction) khi Quản trị viên phê duyệt hoặc từ chối hồ sơ mới / yêu cầu chỉnh sửa
 */
class EmployeeProfileService
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly NotificationService $notificationService
    ) {}

    /**
     * Sinh tự động STT tiếp theo và Mã nhân viên chuẩn `VNPT` + 4 chữ số không trùng lặp
     * trên cả bảng nhân viên chính thức lẫn hàng đợi hồ sơ chờ phê duyệt.
     *
     * @return array{stt: int, ma_nhan_vien: string}
     */
    public function generateNextIdentifiers(): array
    {
        $maxNvStt = (int) (NhanVien::max('stt') ?? 0);
        $maxPendingStt = (int) (HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET)->max('stt') ?? 0);
        $nextStt = max($maxNvStt, $maxPendingStt) + 1;

        $maNhanVien = 'VNPT' . str_pad((string) $nextStt, 4, '0', STR_PAD_LEFT);
        while (
            NhanVien::where('ma_nhan_vien', $maNhanVien)->exists() ||
            HoSoChoPheDuyet::where('ma_nhan_vien', $maNhanVien)->exists()
        ) {
            $nextStt++;
            $maNhanVien = 'VNPT' . str_pad((string) $nextStt, 4, '0', STR_PAD_LEFT);
        }

        return [
            'stt' => $nextStt,
            'ma_nhan_vien' => $maNhanVien,
        ];
    }

    /**
     * Sinh tên tài khoản đăng nhập chuẩn viết liền không dấu từ họ tên (ví dụ: Nguyễn Văn An -> annv),
     * tự động gắn hậu tố số nếu phát hiện trùng lặp trong bảng TaiKhoan hoặc NhanVien.
     *
     * @param  string  $hoVaTen
     * @param  string  $maNhanVien
     * @return string
     */
    public function generateLoginUsername(string $hoVaTen, string $maNhanVien): string
    {
        $ascii = Str::lower(Str::ascii(trim($hoVaTen)));
        $parts = array_values(array_filter(preg_split('/[^a-z0-9]+/', $ascii) ?: []));

        if (count($parts) >= 2) {
            $ten = array_pop($parts);
            $initials = implode('', array_map(fn ($p) => substr($p, 0, 1), $parts));
            $base = $ten . $initials;
        } elseif (count($parts) === 1) {
            $base = $parts[0];
        } else {
            $base = Str::lower($maNhanVien);
        }

        $candidate = $base . '@vnpt.vn';
        $suffix = 1;
        while (
            TaiKhoan::where('ten_tai_khoan', $candidate)->exists() ||
            NhanVien::where('tai_khoan_dang_nhap', $candidate)->exists()
        ) {
            $candidate = $base . $suffix . '@vnpt.vn';
            $suffix++;
        }

        return $candidate;
    }

    public function calculateAge(?string $ngaySinh): ?int
    {
        if (!$ngaySinh) {
            return null;
        }
        try {
            $dob = Carbon::parse($ngaySinh);
            return $dob->isFuture() ? 0 : $dob->age;
        } catch (\Throwable) {
            return null;
        }
    }

    public function calculateTenure(?string $ngayVaoCongTy, ?string $ngayThoiViec = null): array
    {
        if (!$ngayVaoCongTy) {
            return ['nam' => 0, 'thang' => 0, 'text' => '0 năm 0 tháng'];
        }
        try {
            $start = Carbon::parse($ngayVaoCongTy);
            $end = $ngayThoiViec ? Carbon::parse($ngayThoiViec) : now();
            if ($start->gt($end)) {
                return ['nam' => 0, 'thang' => 0, 'text' => '0 năm 0 tháng'];
            }
            $diff = $start->diff($end);
            return [
                'nam' => (int) $diff->y,
                'thang' => (int) $diff->m,
                'text' => "{$diff->y} năm {$diff->m} tháng",
            ];
        } catch (\Throwable) {
            return ['nam' => 0, 'thang' => 0, 'text' => '0 năm 0 tháng'];
        }
    }

    /**
     * Validate toàn bộ 8 nhóm dữ liệu theo kịch bản NS-011 / NS-014.
     *
     * @throws ValidationException
     */
    public function validateEmployeeData(array $input, ?NhanVien $existingNhanVien = null): array
    {
        $isUpdate = $existingNhanVien !== null;
        $ignoreMaNV = $existingNhanVien?->ma_nhan_vien;

        // E6 (NS-014): Chống chỉnh sửa các trường tự động/khóa
        if ($isUpdate) {
            $lockedTamperErrors = [];
            if (array_key_exists('ma_nhan_vien', $input) && trim((string) $input['ma_nhan_vien']) !== $existingNhanVien->ma_nhan_vien) {
                $lockedTamperErrors['ma_nhan_vien'] = 'Trường Mã nhân viên bị khóa, không được phép chỉnh sửa (E6).';
            }
            if (array_key_exists('stt', $input) && (int) $input['stt'] !== (int) $existingNhanVien->stt) {
                $lockedTamperErrors['stt'] = 'Trường STT bị khóa, không được phép chỉnh sửa (E6).';
            }
            if (
                array_key_exists('tai_khoan_dang_nhap', $input)
                && trim((string) $input['tai_khoan_dang_nhap']) !== (string) $existingNhanVien->tai_khoan_dang_nhap
            ) {
                $lockedTamperErrors['tai_khoan_dang_nhap'] = 'Trường Tài khoản đăng nhập tự động sinh bị khóa, không được phép chỉnh sửa (E6).';
            }
            if (!empty($lockedTamperErrors)) {
                throw ValidationException::withMessages($lockedTamperErrors);
            }
        }

        $nameRegex = '/^[\p{L}\s.\'-]+$/u';
        $phoneRegex = '/^(0|\+84)[0-9]{8,10}$/';

        $emailRules = ['required', 'email', 'max:100'];
        if (!$isUpdate || trim((string) ($input['email'] ?? '')) !== trim((string) $existingNhanVien->email)) {
            $emailRules[] = Rule::unique('NhanVien', 'email')->ignore($ignoreMaNV, 'ma_nhan_vien');
        }

        $rules = [
            // Nhóm 1: Mục hiển thị cơ bản
            'stt' => $isUpdate
                ? ['sometimes', 'integer']
                : ['required', 'integer', 'min:1', Rule::unique('NhanVien', 'stt')],
            'ma_nhan_vien' => $isUpdate
                ? ['sometimes', 'string']
                : ['required', 'string', 'max:20', 'regex:/^VNPT\d{4}$/', Rule::unique('NhanVien', 'ma_nhan_vien')],
            'ho_va_ten' => ['required', 'string', 'max:100', "regex:{$nameRegex}"],
            'gioi_tinh' => ['required', Rule::in(CatalogService::gioiTinhOptions())],
            'ma_don_vi' => ['required', 'string', 'exists:DonVi,ma_don_vi'],
            'ma_phong_ban' => ['required', 'string', 'exists:PhongBan,ma_phong_ban'],
            'ma_bo_phan' => ['required', 'string', 'exists:BoPhan,ma_bo_phan'],
            'ma_chuc_vu' => ['required', 'string', 'exists:ChucVu,ma_chuc_vu'],
            'chuc_danh_dam_nhiem' => ['required', 'string', 'max:255'],
            'ma_vi_tri_cong_viec' => ['required', 'string', 'exists:ViTriCongViec,ma_vi_tri_cong_viec'],
            'so_di_dong' => ['required', 'string', 'max:15', "regex:{$phoneRegex}"],
            'ngay_vao_lam_viec' => ['required', 'date'],
            'ngay_canh_bao' => ['required', 'date'],
            'trang_thai_nhan_vien' => ['required', Rule::in(CatalogService::trangThaiNhanVienOptions())],

            // Nhóm 2: Thông tin cá nhân và gia đình
            'ho' => ['required', 'string', 'max:50', "regex:{$nameRegex}"],
            'ten' => ['required', 'string', 'max:50', "regex:{$nameRegex}"],
            'ngay_sinh' => ['required', 'date', 'before_or_equal:today'],
            'noi_sinh' => ['required', 'string', 'max:255'],
            'que_quan' => ['required', 'string', 'max:255'],
            'tinh_trang_hon_nhan' => ['nullable', Rule::in(CatalogService::tinhTrangHonNhanOptions())],
            'ma_dan_toc' => ['nullable', Rule::in(CatalogService::danTocOptions())],
            'ma_ton_giao' => ['nullable', Rule::in(CatalogService::tonGiaoOptions())],
            'la_dang_vien' => ['nullable', 'boolean'],
            'la_doan_vien' => ['nullable', 'boolean'],
            'da_tham_gia_quan_doi' => ['nullable', 'boolean'],
            'la_thuong_binh' => ['nullable', 'boolean'],
            'gia_dinh_liet_sy' => ['nullable', 'boolean'],
            'thanh_phan_gia_dinh' => ['nullable', 'string', 'max:1000'],
            'thanh_phan_ban_than' => ['nullable', 'string', 'max:1000'],

            // Nhóm 3: Địa chỉ và liên hệ
            'hktt_tinh_tp' => ['nullable', 'string', 'max:150', Rule::in(array_keys(CatalogService::diaGioiHanhChinh()))],
            'hktt_phuong_xa' => ['nullable', 'string', 'max:150'],
            'hktt_dia_chi' => ['nullable', 'string', 'max:255'],
            'noi_o_tinh_tp' => ['nullable', 'string', 'max:150', Rule::in(array_keys(CatalogService::diaGioiHanhChinh()))],
            'noi_o_phuong_xa' => ['nullable', 'string', 'max:150'],
            'noi_o_dia_chi' => ['nullable', 'string', 'max:500'],
            'so_dien_thoai_co_quan' => ['nullable', 'string', 'max:20', "regex:{$phoneRegex}"],
            'email' => $emailRules,
            'lien_he_khan_1_ten' => ['nullable', 'string', 'max:255'],
            'lien_he_khan_1_dien_thoai' => ['nullable', 'string', 'max:20', "regex:{$phoneRegex}"],
            'lien_he_khan_1_quan_he' => ['nullable', 'string', 'max:100'],
            'lien_he_khan_1_dia_chi' => ['nullable', 'string', 'max:500'],
            'lien_he_khan_2_ten' => ['nullable', 'string', 'max:255'],
            'lien_he_khan_2_dien_thoai' => ['nullable', 'string', 'max:20', "regex:{$phoneRegex}"],
            'lien_he_khan_2_quan_he' => ['nullable', 'string', 'max:100'],
            'lien_he_khan_2_dia_chi' => ['nullable', 'string', 'max:500'],

            // Nhóm 4: Giấy tờ tùy thân
            'so_cccd' => [
                'required',
                'string',
                'regex:/^(\d{9}|\d{12})$/',
                Rule::unique('NhanVien', 'so_cccd')->ignore($ignoreMaNV, 'ma_nhan_vien'),
            ],
            'ngay_cap_cccd' => ['required', 'date', 'before_or_equal:today'],
            'noi_cap_cccd' => ['required', 'string', 'max:255'],

            // Nhóm 5: Quá trình làm việc
            'noi_lam_viec' => ['required', 'string', 'max:255'],
            'ma_loai_lao_dong' => ['required', Rule::in(array_keys(CatalogService::loaiLaoDongOptions()))],
            'ngay_vao_cong_ty' => ['required', 'date'],
            'ngay_vao_chinh_thuc' => ['required', 'date'],
            'ngay_thoi_viec' => ['nullable', 'date'],

            // Nhóm 6: Trình độ học vấn
            'ma_trinh_do_van_hoa' => ['required', Rule::in(array_keys(CatalogService::trinhDoVanHoaOptions()))],
            'bang_cap' => ['required', 'string', 'max:255'],
            'chuyen_nganh' => ['required', 'string', 'max:255'],
            'truong_tot_nghiep' => ['nullable', 'string', 'max:255'],
            'hinh_thuc_dao_tao' => ['nullable', Rule::in(CatalogService::hinhThucDaoTaoOptions())],

            // Nhóm 7: Ngân hàng & Thuế
            'so_tai_khoan_ngan_hang' => ['required', 'string', 'regex:/^[A-Za-z0-9]{6,25}$/'],
            'chu_tai_khoan' => ['required', 'string', 'max:255'],
            'ma_ngan_hang' => ['required', Rule::in(array_keys(CatalogService::nganHangOptions()))],
            'ma_so_thue' => [
                'required',
                'string',
                'regex:/^(\d{10}|\d{13}|\d{10}-\d{3})$/',
                Rule::unique('NhanVien', 'ma_so_thue')->ignore($ignoreMaNV, 'ma_nhan_vien'),
            ],

            // Nhóm 8: Sổ lao động, Bảo hiểm & Bổ sung
            'so_so_lao_dong' => [
                'required',
                'string',
                'max:30',
                Rule::unique('NhanVien', 'so_so_lao_dong')->ignore($ignoreMaNV, 'ma_nhan_vien'),
            ],
            'ngay_cap_so_lao_dong' => ['required', 'date', 'before_or_equal:today'],
            'noi_cap_so_lao_dong' => ['nullable', 'string', 'max:255'],

            'tham_gia_bhxh' => ['required', 'boolean'],
            'ngay_tham_gia_bhxh' => ['nullable', 'required_if:tham_gia_bhxh,1', 'date'],
            'tham_gia_bhtn' => ['required', 'boolean'],
            'ngay_tham_gia_bhtn' => ['nullable', 'required_if:tham_gia_bhtn,1', 'date'],
            'tham_gia_bhyt' => ['required', 'boolean'],
            'ngay_tham_gia_bhyt' => ['nullable', 'required_if:tham_gia_bhyt,1', 'date'],

            'chieu_cao' => ['nullable', 'numeric', 'gt:0', 'max:300'],
            'can_nang' => ['nullable', 'numeric', 'gt:0', 'max:300'],
            'thong_tin_khac' => ['nullable', 'string', 'max:2000'],
        ];

        $messages = [
            'required' => 'Trường :attribute không được để trống.',
            'required_if' => 'Vui lòng nhập :attribute khi đã chọn tham gia bảo hiểm.',
            'ma_nhan_vien.regex' => 'Mã nhân viên phải đúng định dạng VNPT + 4 chữ số (VD: VNPT0123).',
            'ma_nhan_vien.unique' => 'Mã nhân viên đã tồn tại trong hệ thống.',
            'stt.unique' => 'Số thứ tự (STT) đã tồn tại trong phạm vi quản lý.',
            'ho_va_ten.regex' => 'Họ và tên chỉ được chứa ký tự chữ cái hợp lệ.',
            'ho.regex' => 'Họ chỉ được chứa ký tự chữ cái hợp lệ.',
            'ten.regex' => 'Tên chỉ được chứa ký tự chữ cái hợp lệ.',
            'so_di_dong.regex' => 'Số di động không đúng định dạng số điện thoại Việt Nam.',
            'so_dien_thoai_co_quan.regex' => 'Số điện thoại cơ quan không đúng định dạng.',
            'lien_he_khan_1_dien_thoai.regex' => 'Số điện thoại liên hệ khẩn 1 không đúng định dạng.',
            'lien_he_khan_2_dien_thoai.regex' => 'Số điện thoại liên hệ khẩn 2 không đúng định dạng.',
            'email.email' => 'Email không đúng định dạng.',
            'email.unique' => 'Email đã tồn tại trong hồ sơ nhân viên khác.',
            'so_cccd.regex' => 'Số CMND/CCCD phải gồm 9 hoặc 12 chữ số.',
            'so_cccd.unique' => 'Số CMND/CCCD đã được sử dụng trong hồ sơ khác.',
            'ma_so_thue.regex' => 'Mã số thuế phải gồm 10 hoặc 13 chữ số.',
            'ma_so_thue.unique' => 'Mã số thuế đã tồn tại trong hồ sơ khác.',
            'so_so_lao_dong.unique' => 'Số sổ lao động đã tồn tại trong hồ sơ khác.',
            'so_tai_khoan_ngan_hang.regex' => 'Số tài khoản ngân hàng không hợp lệ (6-25 ký tự chữ/số).',
            'before_or_equal' => ':attribute không được lớn hơn ngày hiện tại.',
            'chieu_cao.gt' => 'Chiều cao phải là số dương (cm).',
            'can_nang.gt' => 'Cân nặng phải là số dương (kg).',
        ];

        $validator = Validator::make($input, $rules, $messages, $this->fieldLabels());

        // Kiểm tra tính nhất quán & trùng lặp với hồ sơ đang chờ duyệt (E3-E7)
        $validator->after(function ($v) use ($input, $isUpdate) {
            // 1. Phòng ban phải thuộc đơn vị đã chọn
            $maDonVi = $input['ma_don_vi'] ?? null;
            $maPhongBan = $input['ma_phong_ban'] ?? null;
            $maBoPhan = $input['ma_bo_phan'] ?? null;
            $maViTri = $input['ma_vi_tri_cong_viec'] ?? null;

            if ($maDonVi && $maPhongBan) {
                $pb = PhongBan::find($maPhongBan);
                if ($pb && $pb->ma_don_vi && $pb->ma_don_vi !== $maDonVi) {
                    $v->errors()->add('ma_phong_ban', 'Phòng ban không thuộc Đơn vị đã chọn.');
                }
            }

            // 2. Bộ phận phải thuộc phòng ban đã chọn
            if ($maPhongBan && $maBoPhan) {
                $bp = BoPhan::find($maBoPhan);
                if ($bp && $bp->ma_phong_ban !== $maPhongBan) {
                    $v->errors()->add('ma_bo_phan', 'Bộ phận không thuộc Phòng ban đã chọn.');
                }
            }

            // 3. Vị trí công việc phải thuộc phòng ban đã chọn
            if ($maPhongBan && $maViTri) {
                $vt = ViTriCongViec::find($maViTri);
                if ($vt && $vt->ma_phong_ban !== $maPhongBan) {
                    $v->errors()->add('ma_vi_tri_cong_viec', 'Vị trí công việc không thuộc Phòng ban đã chọn.');
                }
            }

            // 4. Địa giới hành chính: Phường/Xã thuộc Tỉnh/TP
            $diaGioi = CatalogService::diaGioiHanhChinh();
            if (!empty($input['hktt_phuong_xa'])) {
                $tinh = $input['hktt_tinh_tp'] ?? null;
                if (!$tinh || !in_array($input['hktt_phuong_xa'], $diaGioi[$tinh] ?? [], true)) {
                    $v->errors()->add('hktt_phuong_xa', 'HKTT - Phường/Xã không thuộc Tỉnh/TP đã chọn.');
                }
            }
            if (!empty($input['noi_o_phuong_xa'])) {
                $tinh = $input['noi_o_tinh_tp'] ?? null;
                if (!$tinh || !in_array($input['noi_o_phuong_xa'], $diaGioi[$tinh] ?? [], true)) {
                    $v->errors()->add('noi_o_phuong_xa', 'Nơi ở hiện nay - Phường/Xã không thuộc Tỉnh/TP đã chọn.');
                }
            }

            // 5. Tính nhất quán ngày tháng
            $ngayVaoLam = $input['ngay_vao_lam_viec'] ?? null;
            $ngayCanhBao = $input['ngay_canh_bao'] ?? null;
            $ngayVaoCongTy = $input['ngay_vao_cong_ty'] ?? null;
            $ngayChinhThuc = $input['ngay_vao_chinh_thuc'] ?? null;
            $ngayThoiViec = $input['ngay_thoi_viec'] ?? null;

            if ($ngayVaoLam && $ngayCanhBao && Carbon::parse($ngayCanhBao)->lt(Carbon::parse($ngayVaoLam))) {
                $v->errors()->add('ngay_canh_bao', 'Ngày cảnh báo không được trước ngày vào làm việc.');
            }
            if ($ngayVaoCongTy && $ngayChinhThuc && Carbon::parse($ngayChinhThuc)->lt(Carbon::parse($ngayVaoCongTy))) {
                $v->errors()->add('ngay_vao_chinh_thuc', 'Ngày vào chính thức không được trước ngày vào công ty.');
            }
            if ($ngayVaoCongTy && $ngayThoiViec && Carbon::parse($ngayThoiViec)->lt(Carbon::parse($ngayVaoCongTy))) {
                $v->errors()->add('ngay_thoi_viec', 'Ngày thôi việc không được trước ngày vào công ty.');
            }

            // 6. Kiểm tra trùng với HoSoChoPheDuyet đang chờ duyệt (khi thêm mới)
            if (!$isUpdate) {
                $pendingList = HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET)->get();
                foreach ($pendingList as $pending) {
                    $payload = $pending->du_lieu_ho_so ?? [];
                    if ($pending->ma_nhan_vien === ($input['ma_nhan_vien'] ?? '')) {
                        $v->errors()->add('ma_nhan_vien', 'Mã nhân viên đang nằm trong một hồ sơ chờ phê duyệt.');
                    }
                    if ((int) $pending->stt === (int) ($input['stt'] ?? 0)) {
                        $v->errors()->add('stt', 'STT đang nằm trong một hồ sơ chờ phê duyệt.');
                    }
                    if (!empty($input['email']) && ($payload['email'] ?? '') === $input['email']) {
                        $v->errors()->add('email', 'Email đã được sử dụng trong hồ sơ đang chờ phê duyệt.');
                    }
                    if (!empty($input['so_cccd']) && ($payload['so_cccd'] ?? '') === $input['so_cccd']) {
                        $v->errors()->add('so_cccd', 'Số CMND/CCCD đã được sử dụng trong hồ sơ đang chờ phê duyệt.');
                    }
                    if (!empty($input['ma_so_thue']) && ($payload['ma_so_thue'] ?? '') === $input['ma_so_thue']) {
                        $v->errors()->add('ma_so_thue', 'Mã số thuế đã được sử dụng trong hồ sơ đang chờ phê duyệt.');
                    }
                    if (!empty($input['so_so_lao_dong']) && ($payload['so_so_lao_dong'] ?? '') === $input['so_so_lao_dong']) {
                        $v->errors()->add('so_so_lao_dong', 'Số sổ lao động đã được sử dụng trong hồ sơ đang chờ phê duyệt.');
                    }
                }
            }
        });

        $validated = $validator->validate();

        // Chuẩn hóa boolean
        foreach ([
            'la_dang_vien',
            'la_doan_vien',
            'da_tham_gia_quan_doi',
            'la_thuong_binh',
            'gia_dinh_liet_sy',
            'tham_gia_bhxh',
            'tham_gia_bhtn',
            'tham_gia_bhyt',
        ] as $boolField) {
            $validated[$boolField] = (bool) ($input[$boolField] ?? false);
        }

        if (!$validated['tham_gia_bhxh']) {
            $validated['ngay_tham_gia_bhxh'] = null;
        }
        if (!$validated['tham_gia_bhtn']) {
            $validated['ngay_tham_gia_bhtn'] = null;
        }
        if (!$validated['tham_gia_bhyt']) {
            $validated['ngay_tham_gia_bhyt'] = null;
        }

        return $validated;
    }

    /**
     * Lưu hồ sơ mới vào bảng HoSoChoPheDuyet (NS-011).
     */
    public function submitNewEmployeeForApproval(array $validated): HoSoChoPheDuyet
    {
        $taiKhoanDangNhap = $this->generateLoginUsername($validated['ho_va_ten'], $validated['ma_nhan_vien']);
        $validated['tai_khoan_dang_nhap'] = $taiKhoanDangNhap;

        return DB::transaction(function () use ($validated) {
            $hoSo = HoSoChoPheDuyet::create([
                'ma_nhan_vien' => $validated['ma_nhan_vien'],
                'stt' => (int) $validated['stt'],
                'du_lieu_ho_so' => $validated,
                'trang_thai' => HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET,
                'nguoi_tao_id' => Auth::id(),
                'ngay_tao' => now(),
            ]);

            $this->auditService->log(
                'TAO_HO_SO_CHO_DUYET',
                "HR gửi hồ sơ nhân viên mới [{$validated['ma_nhan_vien']} - {$validated['ho_va_ten']}] chờ Admin phê duyệt."
            );

            $this->notificationService->notifyRole(
                'VT_Admin',
                'PHE_DUYET_HO_SO_MOI',
                'Hồ sơ nhân viên mới chờ duyệt',
                "HR vừa tạo hồ sơ nhân viên {$validated['ho_va_ten']} ({$validated['ma_nhan_vien']}) cần Admin phê duyệt.",
                route('phe_duyet.ho_so.show', $hoSo->id)
            );

            return $hoSo;
        });
    }

    /**
     * Tính toán sự khác biệt giữa dữ liệu hiện tại và dữ liệu mới (NS-014).
     */
    public function computeDiff(NhanVien $nhanVien, array $newData): array
    {
        $labels = $this->fieldLabels();
        $changes = [];

        foreach ($newData as $field => $newVal) {
            if (in_array($field, ['ma_nhan_vien', 'stt', 'tai_khoan_dang_nhap'], true)) {
                continue;
            }

            $oldRaw = $nhanVien->getAttribute($field);
            $oldNormalized = $this->normalizeValueForCompare($field, $oldRaw);
            $newNormalized = $this->normalizeValueForCompare($field, $newVal);

            if ($oldNormalized !== $newNormalized) {
                $changes[$field] = [
                    'field' => $field,
                    'label' => $labels[$field] ?? $field,
                    'old' => $oldNormalized,
                    'new' => $newNormalized,
                ];
            }
        }

        return $changes;
    }

    /**
     * Tạo yêu cầu cập nhật thông tin nhân viên (NS-014).
     */
    public function submitUpdateForApproval(NhanVien $nhanVien, array $validated, array $changes): YeuCauCapNhatNhanVien
    {
        $oldSnapshot = [];
        foreach (array_keys($validated) as $field) {
            $oldSnapshot[$field] = $this->normalizeValueForCompare($field, $nhanVien->getAttribute($field));
        }

        return DB::transaction(function () use ($nhanVien, $oldSnapshot, $validated, $changes) {
            $yeuCau = YeuCauCapNhatNhanVien::create([
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'du_lieu_cu' => $oldSnapshot,
                'du_lieu_moi' => $validated,
                'danh_sach_thay_doi' => $changes,
                'trang_thai' => YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET,
                'nguoi_tao_id' => Auth::id(),
                'ngay_tao' => now(),
            ]);

            $changedFieldsText = collect($changes)->pluck('label')->implode(', ');
            $this->auditService->log(
                'TAO_YEU_CAU_CAP_NHAT_NV',
                "Gửi yêu cầu cập nhật hồ sơ [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}]. Trường thay đổi: {$changedFieldsText}."
            );

            $this->notificationService->notifyRole(
                'VT_Admin',
                'PHE_DUYET_CAP_NHAT',
                'Yêu cầu cập nhật hồ sơ chờ duyệt',
                "Có yêu cầu cập nhật thông tin nhân viên {$nhanVien->ho_va_ten} ({$nhanVien->ma_nhan_vien}) cần phê duyệt.",
                route('phe_duyet.cap_nhat.show', $yeuCau->id)
            );

            return $yeuCau;
        });
    }

    /**
     * Admin phê duyệt hồ sơ nhân viên mới (NS-011 / NS-018).
     */
    public function approveNewEmployee(HoSoChoPheDuyet $hoSo, int $adminId): NhanVien
    {
        return DB::transaction(function () use ($hoSo, $adminId) {
            $data = $hoSo->du_lieu_ho_so;
            $now = now();

            $payload = $this->mapPayloadToNhanVienColumns($data);
            $payload['ma_nhan_vien'] = $hoSo->ma_nhan_vien;
            $payload['stt'] = $hoSo->stt;
            $payload['ngay_tao'] = $hoSo->ngay_tao ?? $now;
            $payload['ngay_cap_nhat'] = $now;
            $payload['trang_thai_phe_duyet'] = true;
            $payload['ly_do_tu_choi'] = null;

            $nhanVien = NhanVien::create($payload);

            // Tạo tài khoản đăng nhập tương ứng
            $username = $data['tai_khoan_dang_nhap'] ?? $this->generateLoginUsername($nhanVien->ho_va_ten, $nhanVien->ma_nhan_vien);
            $taiKhoan = TaiKhoan::create([
                'ten_tai_khoan' => $username,
                'mat_khau' => Hash::make('Vnpt@12345'),
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'trang_thai' => true,
            ]);

            $taiKhoan->vaiTros()->syncWithoutDetaching(['VT_NhanVien']);

            $hoSo->update([
                'trang_thai' => HoSoChoPheDuyet::TRANG_THAI_DA_DUYET,
                'nguoi_duyet_id' => $adminId,
                'ngay_duyet' => $now,
                'ly_do_tu_choi' => null,
            ]);

            LichSuThayDoiNhanVien::create([
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'yeu_cau_id' => null,
                'loai_thay_doi' => 'TAO_MOI',
                'du_lieu_truoc' => null,
                'du_lieu_sau' => $data,
                'noi_dung_thay_doi' => "Khởi tạo hồ sơ nhân viên chính thức {$nhanVien->ho_va_ten} ({$nhanVien->ma_nhan_vien}) và cấp tài khoản {$username}.",
                'nguoi_thuc_hien_id' => $hoSo->nguoi_tao_id,
                'nguoi_phe_duyet_id' => $adminId,
                'thoi_gian' => $now,
            ]);

            $this->auditService->log(
                'PHE_DUYET_HO_SO_MOI',
                "Admin phê duyệt hồ sơ nhân viên mới [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}].",
                $adminId
            );

            $creatorEmployee = optional($hoSo->nguoiTao)->ma_nhan_vien;
            if ($creatorEmployee) {
                $this->notificationService->notifyEmployee(
                    $creatorEmployee,
                    'KET_QUA_PHE_DUYET',
                    'Hồ sơ nhân viên mới đã được phê duyệt',
                    "Hồ sơ {$nhanVien->ho_va_ten} ({$nhanVien->ma_nhan_vien}) đã được Admin phê duyệt và ghi nhận chính thức.",
                    route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien])
                );
            }

            return $nhanVien;
        });
    }

    /**
     * Admin từ chối hồ sơ nhân viên mới (NS-011 / NS-018).
     */
    public function rejectNewEmployee(HoSoChoPheDuyet $hoSo, int $adminId, string $lyDo): void
    {
        DB::transaction(function () use ($hoSo, $adminId, $lyDo) {
            $hoSo->update([
                'trang_thai' => HoSoChoPheDuyet::TRANG_THAI_BI_TU_CHOI,
                'nguoi_duyet_id' => $adminId,
                'ngay_duyet' => now(),
                'ly_do_tu_choi' => $lyDo,
            ]);

            $ten = $hoSo->du_lieu_ho_so['ho_va_ten'] ?? $hoSo->ma_nhan_vien;
            $this->auditService->log(
                'TU_CHOI_HO_SO_MOI',
                "Admin từ chối hồ sơ nhân viên mới [{$hoSo->ma_nhan_vien} - {$ten}]. Lý do: {$lyDo}",
                $adminId
            );

            $creatorEmployee = optional($hoSo->nguoiTao)->ma_nhan_vien;
            if ($creatorEmployee) {
                $this->notificationService->notifyEmployee(
                    $creatorEmployee,
                    'KET_QUA_PHE_DUYET',
                    'Hồ sơ nhân viên mới bị từ chối',
                    "Hồ sơ {$ten} ({$hoSo->ma_nhan_vien}) đã bị Admin từ chối. Lý do: {$lyDo}",
                    route('nhan_su.pending')
                );
            }
        });
    }

    /**
     * Admin phê duyệt yêu cầu cập nhật hồ sơ nhân viên (NS-014 / NS-018).
     */
    public function approveUpdateRequest(YeuCauCapNhatNhanVien $yeuCau, int $adminId): NhanVien
    {
        return DB::transaction(function () use ($yeuCau, $adminId) {
            $nhanVien = NhanVien::where('ma_nhan_vien', $yeuCau->ma_nhan_vien)->firstOrFail();
            $now = now();

            $newPayload = $this->mapPayloadToNhanVienColumns($yeuCau->du_lieu_moi);
            unset($newPayload['ma_nhan_vien'], $newPayload['stt'], $newPayload['tai_khoan_dang_nhap']);
            $newPayload['ngay_cap_nhat'] = $now;

            $nhanVien->update($newPayload);

            // Nếu chuyển sang Ngừng hoạt động -> khóa tài khoản tương ứng
            if (($newPayload['trang_thai_nhan_vien'] ?? '') === 'Ngừng hoạt động') {
                TaiKhoan::where('ma_nhan_vien', $nhanVien->ma_nhan_vien)->update(['trang_thai' => false]);
            }

            $yeuCau->update([
                'trang_thai' => YeuCauCapNhatNhanVien::TRANG_THAI_DA_DUYET,
                'nguoi_duyet_id' => $adminId,
                'ngay_duyet' => $now,
                'ly_do_tu_choi' => null,
            ]);

            $changedSummary = collect($yeuCau->danh_sach_thay_doi ?? [])
                ->map(fn ($item) => "{$item['label']}: '{$item['old']}' → '{$item['new']}'")
                ->implode('; ');

            LichSuThayDoiNhanVien::create([
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'yeu_cau_id' => $yeuCau->id,
                'loai_thay_doi' => 'CAP_NHAT_HO_SO',
                'du_lieu_truoc' => $yeuCau->du_lieu_cu,
                'du_lieu_sau' => $yeuCau->du_lieu_moi,
                'noi_dung_thay_doi' => $changedSummary ?: 'Cập nhật hồ sơ nhân viên.',
                'nguoi_thuc_hien_id' => $yeuCau->nguoi_tao_id,
                'nguoi_phe_duyet_id' => $adminId,
                'thoi_gian' => $now,
            ]);

            $this->auditService->log(
                'PHE_DUYET_CAP_NHAT_NV',
                "Admin phê duyệt yêu cầu cập nhật #{$yeuCau->id} cho [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}].",
                $adminId
            );

            $creatorEmployee = optional($yeuCau->nguoiTao)->ma_nhan_vien;
            if ($creatorEmployee) {
                $this->notificationService->notifyEmployee(
                    $creatorEmployee,
                    'KET_QUA_PHE_DUYET',
                    'Yêu cầu cập nhật hồ sơ đã được duyệt',
                    "Yêu cầu cập nhật hồ sơ {$nhanVien->ho_va_ten} ({$nhanVien->ma_nhan_vien}) đã được Admin phê duyệt.",
                    route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien])
                );
            }

            return $nhanVien->fresh();
        });
    }

    /**
     * Admin từ chối yêu cầu cập nhật hồ sơ nhân viên (NS-014 / NS-018).
     */
    public function rejectUpdateRequest(YeuCauCapNhatNhanVien $yeuCau, int $adminId, string $lyDo): void
    {
        DB::transaction(function () use ($yeuCau, $adminId, $lyDo) {
            $yeuCau->update([
                'trang_thai' => YeuCauCapNhatNhanVien::TRANG_THAI_BI_TU_CHOI,
                'nguoi_duyet_id' => $adminId,
                'ngay_duyet' => now(),
                'ly_do_tu_choi' => $lyDo,
            ]);

            $this->auditService->log(
                'TU_CHOI_CAP_NHAT_NV',
                "Admin từ chối yêu cầu cập nhật #{$yeuCau->id} cho [{$yeuCau->ma_nhan_vien}]. Lý do: {$lyDo}",
                $adminId
            );

            $creatorEmployee = optional($yeuCau->nguoiTao)->ma_nhan_vien;
            if ($creatorEmployee) {
                $this->notificationService->notifyEmployee(
                    $creatorEmployee,
                    'KET_QUA_PHE_DUYET',
                    'Yêu cầu cập nhật hồ sơ bị từ chối',
                    "Yêu cầu cập nhật hồ sơ {$yeuCau->ma_nhan_vien} bị Admin từ chối. Lý do: {$lyDo}",
                    route('nhan_su.index_show', ['ma_nhan_vien' => $yeuCau->ma_nhan_vien])
                );
            }
        });
    }

    /**
     * Kiểm tra các trường thông tin tùy chọn còn thiếu để cảnh báo ở NS-013 (E3).
     */
    public function getIncompleteOptionalFields(NhanVien $nv): array
    {
        $check = [
            'hktt_dia_chi' => 'Hộ khẩu thường trú',
            'noi_o_dia_chi' => 'Nơi ở hiện nay',
            'lien_he_khan_1_ten' => 'Người liên hệ khẩn cấp 1',
            'truong_tot_nghiep' => 'Trường tốt nghiệp',
            'hinh_thuc_dao_tao' => 'Hình thức đào tạo',
            'ma_dan_toc' => 'Dân tộc',
            'ma_ton_giao' => 'Tôn giáo',
        ];

        $missing = [];
        foreach ($check as $col => $label) {
            if (empty($nv->{$col})) {
                $missing[] = $label;
            }
        }
        return $missing;
    }

    public function fieldLabels(): array
    {
        return [
            'stt' => 'STT',
            'ma_nhan_vien' => 'Mã nhân viên',
            'ho_va_ten' => 'Họ và tên',
            'gioi_tinh' => 'Giới tính',
            'ma_don_vi' => 'Đơn vị',
            'ma_phong_ban' => 'Phòng ban',
            'ma_bo_phan' => 'Bộ phận',
            'ma_chuc_vu' => 'Chức vụ',
            'chuc_danh_dam_nhiem' => 'Chức danh đảm nhiệm',
            'ma_vi_tri_cong_viec' => 'Vị trí công việc',
            'so_di_dong' => 'Số di động',
            'ngay_vao_lam_viec' => 'Ngày vào làm việc',
            'ngay_canh_bao' => 'Ngày cảnh báo',
            'trang_thai_nhan_vien' => 'Trạng thái nhân viên',
            'ho' => 'Họ',
            'ten' => 'Tên',
            'ngay_sinh' => 'Ngày sinh',
            'noi_sinh' => 'Nơi sinh',
            'que_quan' => 'Quê quán',
            'tinh_trang_hon_nhan' => 'Tình trạng hôn nhân',
            'ma_dan_toc' => 'Dân tộc',
            'ma_ton_giao' => 'Tôn giáo',
            'la_dang_vien' => 'Đảng viên',
            'la_doan_vien' => 'Đoàn viên',
            'da_tham_gia_quan_doi' => 'Đã tham gia quân đội',
            'la_thuong_binh' => 'Thương binh',
            'gia_dinh_liet_sy' => 'Gia đình liệt sỹ',
            'thanh_phan_gia_dinh' => 'Thành phần gia đình',
            'thanh_phan_ban_than' => 'Thành phần bản thân',
            'hktt_tinh_tp' => 'HKTT - Tỉnh/TP',
            'hktt_phuong_xa' => 'HKTT - Phường/Xã',
            'hktt_dia_chi' => 'HKTT - Địa chỉ',
            'noi_o_tinh_tp' => 'Nơi ở hiện nay - Tỉnh/TP',
            'noi_o_phuong_xa' => 'Nơi ở hiện nay - Phường/Xã',
            'noi_o_dia_chi' => 'Nơi ở hiện nay - Địa chỉ',
            'so_dien_thoai_co_quan' => 'Số điện thoại cơ quan',
            'email' => 'Email',
            'lien_he_khan_1_ten' => 'Liên hệ khẩn 1 - Tên',
            'lien_he_khan_1_dien_thoai' => 'Liên hệ khẩn 1 - Điện thoại',
            'lien_he_khan_1_quan_he' => 'Liên hệ khẩn 1 - Quan hệ',
            'lien_he_khan_1_dia_chi' => 'Liên hệ khẩn 1 - Địa chỉ',
            'lien_he_khan_2_ten' => 'Liên hệ khẩn 2 - Tên',
            'lien_he_khan_2_dien_thoai' => 'Liên hệ khẩn 2 - Điện thoại',
            'lien_he_khan_2_quan_he' => 'Liên hệ khẩn 2 - Quan hệ',
            'lien_he_khan_2_dia_chi' => 'Liên hệ khẩn 2 - Địa chỉ',
            'so_cccd' => 'Số CMND/CCCD',
            'ngay_cap_cccd' => 'Ngày cấp CMND/CCCD',
            'noi_cap_cccd' => 'Nơi cấp CMND/CCCD',
            'noi_lam_viec' => 'Nơi làm việc',
            'ma_loai_lao_dong' => 'Loại lao động',
            'ngay_vao_cong_ty' => 'Ngày vào công ty',
            'ngay_vao_chinh_thuc' => 'Ngày vào chính thức',
            'ngay_thoi_viec' => 'Ngày thôi việc',
            'ma_trinh_do_van_hoa' => 'Trình độ văn hóa',
            'bang_cap' => 'Bằng cấp',
            'chuyen_nganh' => 'Chuyên ngành',
            'truong_tot_nghiep' => 'Trường tốt nghiệp',
            'hinh_thuc_dao_tao' => 'Hình thức đào tạo',
            'so_tai_khoan_ngan_hang' => 'Số tài khoản ngân hàng',
            'chu_tai_khoan' => 'Chủ tài khoản',
            'ma_ngan_hang' => 'Tên ngân hàng',
            'ma_so_thue' => 'Mã số thuế',
            'tai_khoan_dang_nhap' => 'Tài khoản đăng nhập',
            'so_so_lao_dong' => 'Số sổ lao động',
            'ngay_cap_so_lao_dong' => 'Ngày cấp sổ lao động',
            'noi_cap_so_lao_dong' => 'Nơi cấp sổ lao động',
            'tham_gia_bhxh' => 'Tham gia BHXH',
            'ngay_tham_gia_bhxh' => 'Ngày tham gia BHXH',
            'tham_gia_bhtn' => 'Tham gia BHTN',
            'ngay_tham_gia_bhtn' => 'Ngày tham gia BHTN',
            'tham_gia_bhyt' => 'Tham gia BHYT',
            'ngay_tham_gia_bhyt' => 'Ngày tham gia BHYT',
            'chieu_cao' => 'Chiều cao (cm)',
            'can_nang' => 'Cân nặng (kg)',
            'thong_tin_khac' => 'Thông tin khác',
        ];
    }

    private function mapPayloadToNhanVienColumns(array $data): array
    {
        $payload = $data;
        if (array_key_exists('ma_dan_toc', $payload)) {
            $payload['dan_toc'] = !empty($payload['ma_dan_toc']) && $payload['ma_dan_toc'] !== 'Không';
        }
        if (array_key_exists('ma_ton_giao', $payload)) {
            $payload['ton_giao'] = !empty($payload['ma_ton_giao']) && $payload['ma_ton_giao'] !== 'Không';
        }
        return $payload;
    }

    private function normalizeValueForCompare(string $field, mixed $value): string
    {
        if ($value === null || $value === '') {
            return '';
        }
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }
        if (is_bool($value)) {
            return $value ? '1' : '0';
        }
        if (in_array($field, ['la_dang_vien', 'la_doan_vien', 'da_tham_gia_quan_doi', 'la_thuong_binh', 'gia_dinh_liet_sy', 'tham_gia_bhxh', 'tham_gia_bhtn', 'tham_gia_bhyt'], true)) {
            return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
        }
        if (in_array($field, ['chieu_cao', 'can_nang'], true) && is_numeric($value)) {
            return number_format((float) $value, 2, '.', '');
        }
        return trim((string) $value);
    }
}
