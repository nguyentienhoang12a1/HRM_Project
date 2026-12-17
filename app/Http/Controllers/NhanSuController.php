<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckPermission;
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
use App\Services\AuditService;
use App\Services\CatalogService;
use App\Services\EmployeeProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

/**
 * Controller quản lý Hồ sơ Nhân sự doanh nghiệp.
 *
 * Đảm nhiệm các luồng nghiệp vụ:
 * - Danh sách, tìm kiếm từ khóa và lọc đa điều kiện theo phạm vi quyền (Toàn công ty / Phòng ban / Cá nhân)
 * - Khởi tạo hồ sơ nhân sự mới theo 8 nhóm nghiệp vụ -> Xem lại -> Gửi Admin xét duyệt
 * - Xem chi tiết hồ sơ (Dossier) và cảnh báo trường thông tin còn thiếu
 * - Gửi yêu cầu cập nhật hồ sơ -> Đối chiếu trước/sau -> Gửi Admin xét duyệt
 * - Chuyển trạng thái ngừng hoạt động (khóa đồng bộ tài khoản) & tra cứu lịch sử công tác
 */
class NhanSuController extends Controller
{
    public function __construct(
        private readonly EmployeeProfileService $profileService,
        private readonly AuditService $auditService
    ) {}

    /**
     * NS-012 / NS-016 / NS-017: Xem danh sách, tìm kiếm và lọc nhân viên theo phạm vi quyền.
     */
    public function index(Request $request): View
    {
        $scopes = $request->attributes->get('user_scopes', []);
        if (empty($scopes)) {
            abort(403, 'Không có phạm vi thực thi!');
        }

        $permissions = CheckPermission::resolvePermissions($request);
        $baseQuery = NhanVien::with(['donVi', 'phongBan', 'boPhan', 'chucVu', 'viTriCongViec']);
        $userDepartmentCode = null;

        if (in_array('PV_HeThong', $scopes, true) || in_array('PV_CongTy', $scopes, true)) {
            // Toàn công ty
        } elseif (in_array('PV_PhongBan', $scopes, true)) {
            $maNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
            $userDepartmentCode = NhanVien::where('ma_nhan_vien', $maNV)->value('ma_phong_ban');
            if (!$userDepartmentCode) {
                abort(403, 'Tài khoản chưa được phân công phòng ban.');
            }
            $baseQuery->where('ma_phong_ban', $userDepartmentCode);
        } elseif (in_array('PV_CaNhan', $scopes, true)) {
            $maNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
            if (!$maNV) {
                abort(403);
            }
            $baseQuery->where('ma_nhan_vien', $maNV);
        } else {
            abort(403);
        }

        $totalInScope = (clone $baseQuery)->count();
        $kpi = [
            'tong' => $totalInScope,
            'dang_lam_viec' => (clone $baseQuery)->where('trang_thai_nhan_vien', 'Đang làm việc')->count(),
            'moi_thang_nay' => (clone $baseQuery)
                ->whereYear('ngay_vao_lam_viec', now()->year)
                ->whereMonth('ngay_vao_lam_viec', now()->month)
                ->count(),
            'nghi_hoac_tam_nghi' => (clone $baseQuery)
                ->whereIn('trang_thai_nhan_vien', ['Nghỉ phép', 'Tạm nghỉ', 'Ngừng hoạt động'])
                ->count(),
            'tam_nghi' => (clone $baseQuery)
                ->whereIn('trang_thai_nhan_vien', ['Nghỉ phép', 'Tạm nghỉ'])
                ->count(),
            'canh_bao' => (clone $baseQuery)
                ->whereNotNull('ngay_canh_bao')
                ->whereDate('ngay_canh_bao', '>=', now()->toDateString())
                ->whereDate('ngay_canh_bao', '<=', now()->addDays(30)->toDateString())
                ->count(),
            'tham_nien_5' => (clone $baseQuery)
                ->whereDate('ngay_vao_lam_viec', '<=', now()->subYears(5)->toDateString())
                ->count(),
        ];

        $query = clone $baseQuery;
        $hasSearchOrFilter = false;

        if ($request->filled('keyword') && in_array('NS_016', $permissions, true)) {
            $hasSearchOrFilter = true;
            $kw = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('ma_nhan_vien', 'like', "%{$kw}%")
                    ->orWhere('ho_va_ten', 'like', "%{$kw}%")
                    ->orWhere('so_di_dong', 'like', "%{$kw}%")
                    ->orWhere('email', 'like', "%{$kw}%");
            });
        }

        if (in_array('NS_017', $permissions, true)) {
            if ($request->filled('ma_phong_ban') && $request->input('ma_phong_ban') !== 'ALL' && !$userDepartmentCode) {
                $hasSearchOrFilter = true;
                $query->where('ma_phong_ban', $request->input('ma_phong_ban'));
            }
            if ($request->filled('ma_chuc_vu') && $request->input('ma_chuc_vu') !== 'ALL') {
                $hasSearchOrFilter = true;
                $query->where('ma_chuc_vu', $request->input('ma_chuc_vu'));
            }
            if ($request->filled('trang_thai_nhan_vien') && $request->input('trang_thai_nhan_vien') !== 'ALL') {
                $hasSearchOrFilter = true;
                $query->where('trang_thai_nhan_vien', $request->input('trang_thai_nhan_vien'));
            }
            if ($request->filled('quick_filter')) {
                $hasSearchOrFilter = true;
                match ($request->input('quick_filter')) {
                    'canh_bao' => $query->whereNotNull('ngay_canh_bao')
                        ->whereDate('ngay_canh_bao', '>=', now()->toDateString())
                        ->whereDate('ngay_canh_bao', '<=', now()->addDays(30)->toDateString()),
                    'tam_nghi' => $query->whereIn('trang_thai_nhan_vien', ['Nghỉ phép', 'Tạm nghỉ']),
                    'tham_nien_5' => $query->whereDate('ngay_vao_lam_viec', '<=', now()->subYears(5)->toDateString()),
                    default => null,
                };
            }
        }

        $perPage = (int) $request->input('per_page', 15);
        if (!in_array($perPage, [10, 15, 25, 50], true)) {
            $perPage = 15;
        }

        $nhanViens = $query->orderBy('stt', 'asc')->paginate($perPage)->withQueryString();

        $phongBans = $userDepartmentCode
            ? PhongBan::where('ma_phong_ban', $userDepartmentCode)->get()
            : PhongBan::orderBy('ten_phong_ban')->get();
        $chucVus = ChucVu::orderBy('ten_chuc_vu')->get();
        $trangThais = CatalogService::trangThaiNhanVienOptions();
        $pendingCount = HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET)->count()
            + YeuCauCapNhatNhanVien::where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)->count();

        // Nạp danh mục cho hộp thoại (Modal) thêm mới nhân sự ngay trên màn hình danh sách nếu có quyền thêm mới
        $modalData = [];
        if (in_array('NS_011', $permissions, true)) {
            $identifiers = $this->profileService->generateNextIdentifiers();
            $catalogs = $this->loadFormCatalogs();
            $modalData = array_merge($identifiers, $catalogs, [
                'allPhongBans' => $catalogs['phongBans'],
            ]);
            unset($modalData['phongBans'], $modalData['chucVus'], $modalData['trangThais']);
        }

        return view('nhanvien.index', array_merge($modalData, compact(
            'nhanViens',
            'kpi',
            'phongBans',
            'chucVus',
            'trangThais',
            'totalInScope',
            'hasSearchOrFilter',
            'userDepartmentCode',
            'permissions',
            'pendingCount',
            'perPage'
        )));
    }

    /**
     * NS-011: Hiển thị biểu mẫu thêm hồ sơ nhân viên mới (8 nhóm nghiệp vụ).
     */
    public function create(): View
    {
        $identifiers = $this->profileService->generateNextIdentifiers();
        $catalogs = $this->loadFormCatalogs();

        return view('nhanvien.create', array_merge($identifiers, $catalogs));
    }

    /**
     * NS-011 (Bước 13-16): Kiểm tra dữ liệu 8 nhóm và hiển thị màn hình xem lại hồ sơ.
     */
    public function reviewCreate(Request $request): View|RedirectResponse
    {
        $validated = $this->profileService->validateEmployeeData($request->all());

        $tuoi = $this->profileService->calculateAge($validated['ngay_sinh'] ?? null);
        $thamNien = $this->profileService->calculateTenure(
            $validated['ngay_vao_cong_ty'] ?? null,
            $validated['ngay_thoi_viec'] ?? null
        );
        $taiKhoanPreview = $this->profileService->generateLoginUsername(
            $validated['ho_va_ten'],
            $validated['ma_nhan_vien']
        );

        $request->session()->put('hrm_pending_create_payload', $validated);

        $meta = $this->resolveCatalogNames($validated);
        $fieldLabels = $this->profileService->fieldLabels();

        return view('nhanvien.review_create', compact(
            'validated',
            'tuoi',
            'thamNien',
            'taiKhoanPreview',
            'meta',
            'fieldLabels'
        ));
    }

    /**
     * NS-011 (Bước 17-20): Lưu hồ sơ chờ phê duyệt và gửi thông báo đến Admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $payload = $request->boolean('from_review')
            ? $request->session()->get('hrm_pending_create_payload')
            : null;

        $input = is_array($payload) && !empty($payload) ? $payload : $request->all();
        $validated = $this->profileService->validateEmployeeData($input);

        try {
            $hoSo = $this->profileService->submitNewEmployeeForApproval($validated);
            $request->session()->forget('hrm_pending_create_payload');

            return redirect()
                ->route('nhan_su.pending')
                ->with('success_message', "Đã lưu hồ sơ nhân viên [{$hoSo->ma_nhan_vien}] ở trạng thái Chờ phê duyệt và gửi thông báo tới Admin.");
        } catch (Throwable $e) {
            Log::error('Lỗi lưu hồ sơ chờ phê duyệt: ' . $e->getMessage());
            return back()->withInput()->withErrors(['system_error' => 'Lỗi hệ thống (E10): Không thể lưu hồ sơ chờ phê duyệt.']);
        }
    }

    /**
     * Danh sách hồ sơ/yêu cầu do HR gửi để theo dõi trạng thái phê duyệt hoặc từ chối.
     */
    public function pendingList(): View
    {
        $hoSoMois = HoSoChoPheDuyet::with(['nguoiTao.nhanVien', 'nguoiDuyet.nhanVien'])
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'hoso_page');

        $yeuCauCapNhats = YeuCauCapNhatNhanVien::with(['nhanVien', 'nguoiTao.nhanVien', 'nguoiDuyet.nhanVien'])
            ->orderByDesc('id')
            ->paginate(15, ['*'], 'update_page');

        return view('nhanvien.pending', compact('hoSoMois', 'yeuCauCapNhats'));
    }

    /**
     * NS-013: Xem chi tiết hồ sơ nhân viên theo phân quyền & phạm vi.
     */
    public function show(Request $request, ?string $ma_nhan_vien = null): View
    {
        $currentEmployeeCode = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        $targetCode = $ma_nhan_vien ?: $currentEmployeeCode;

        $nhanVien = NhanVien::with([
            'donVi',
            'phongBan',
            'boPhan',
            'chucVu',
            'viTriCongViec',
            'taiKhoan.vaiTros',
            'hopDongs',
        ])->where('ma_nhan_vien', $targetCode)->first();

        abort_if(!$nhanVien, 404, 'Hồ sơ nhân viên không tồn tại hoặc đã bị xóa.');

        $this->authorizeEmployeeScope($request, $nhanVien);

        $permissions = CheckPermission::resolvePermissions($request);
        $canViewHistory = in_array('NS_019', $permissions, true);
        $canEdit = $this->canEditEmployee($request, $nhanVien, $permissions);
        $canDeactivate = in_array('NS_015', $permissions, true);

        $lichSuThayDois = $canViewHistory
            ? LichSuThayDoiNhanVien::with(['nguoiThucHien.nhanVien', 'nguoiPheDuyet.nhanVien'])
                ->where('ma_nhan_vien', $nhanVien->ma_nhan_vien)
                ->orderByDesc('thoi_gian')
                ->get()
            : collect();

        $pendingUpdate = YeuCauCapNhatNhanVien::where('ma_nhan_vien', $nhanVien->ma_nhan_vien)
            ->where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)
            ->latest('id')
            ->first();

        $missingOptionalFields = $this->profileService->getIncompleteOptionalFields($nhanVien);
        $catalogLabels = [
            'loai_lao_dong' => CatalogService::loaiLaoDongOptions()[$nhanVien->ma_loai_lao_dong] ?? $nhanVien->ma_loai_lao_dong,
            'trinh_do_van_hoa' => CatalogService::trinhDoVanHoaOptions()[$nhanVien->ma_trinh_do_van_hoa] ?? $nhanVien->ma_trinh_do_van_hoa,
            'ngan_hang' => CatalogService::nganHangOptions()[$nhanVien->ma_ngan_hang] ?? $nhanVien->ma_ngan_hang,
        ];

        return view('nhanvien.index_show', compact(
            'nhanVien',
            'lichSuThayDois',
            'pendingUpdate',
            'missingOptionalFields',
            'catalogLabels',
            'canViewHistory',
            'canEdit',
            'canDeactivate'
        ));
    }

    /**
     * NS-014: Hiển thị biểu mẫu cập nhật thông tin nhân viên.
     */
    public function edit(Request $request, string $ma_nhan_vien): View
    {
        $nhanVien = NhanVien::with(['donVi', 'phongBan', 'boPhan', 'chucVu', 'viTriCongViec'])
            ->where('ma_nhan_vien', $ma_nhan_vien)
            ->firstOrFail();

        $this->authorizeEmployeeScope($request, $nhanVien);

        $pendingUpdate = YeuCauCapNhatNhanVien::where('ma_nhan_vien', $nhanVien->ma_nhan_vien)
            ->where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)
            ->latest('id')
            ->first();

        $catalogs = $this->loadFormCatalogs();

        return view('nhanvien.edit', array_merge(compact('nhanVien', 'pendingUpdate'), $catalogs));
    }

    /**
     * NS-014 (Bước 14-18): Kiểm tra dữ liệu, phát hiện thay đổi & hiển thị bảng đối chiếu trước/sau.
     */
    public function reviewUpdate(Request $request, string $ma_nhan_vien): View|RedirectResponse
    {
        $nhanVien = NhanVien::where('ma_nhan_vien', $ma_nhan_vien)->firstOrFail();
        $this->authorizeEmployeeScope($request, $nhanVien);

        // E8: Kiểm tra yêu cầu đang chờ duyệt
        if ($this->hasPendingUpdateRequest($nhanVien->ma_nhan_vien)) {
            return back()
                ->withInput()
                ->withErrors(['pending_error' => 'Hồ sơ này đang có yêu cầu cập nhật chờ Admin phê duyệt (E8). Vui lòng đợi xử lý xong.']);
        }

        $validated = $this->profileService->validateEmployeeData($request->all(), $nhanVien);
        $changes = $this->profileService->computeDiff($nhanVien, $validated);

        // E7: Không phát hiện thay đổi
        if (empty($changes)) {
            return back()
                ->withInput()
                ->withErrors(['no_change_error' => 'Không phát hiện thông tin thay đổi so với hồ sơ hiện tại (E7).']);
        }

        $request->session()->put("hrm_pending_update_{$nhanVien->ma_nhan_vien}", [
            'validated' => $validated,
            'changes' => $changes,
        ]);

        $tuoiMoi = $this->profileService->calculateAge($validated['ngay_sinh'] ?? null);
        $thamNienMoi = $this->profileService->calculateTenure(
            $validated['ngay_vao_cong_ty'] ?? null,
            $validated['ngay_thoi_viec'] ?? null
        );

        return view('nhanvien.review_update', compact('nhanVien', 'validated', 'changes', 'tuoiMoi', 'thamNienMoi'));
    }

    /**
     * NS-014 (Bước 19-22): Lưu yêu cầu cập nhật chờ phê duyệt và gửi thông báo tới Admin.
     */
    public function update(Request $request, string $ma_nhan_vien): RedirectResponse
    {
        $nhanVien = NhanVien::where('ma_nhan_vien', $ma_nhan_vien)->firstOrFail();
        $this->authorizeEmployeeScope($request, $nhanVien);

        if ($this->hasPendingUpdateRequest($nhanVien->ma_nhan_vien)) {
            return redirect()
                ->route('nhan_su.edit', $nhanVien->ma_nhan_vien)
                ->withErrors(['pending_error' => 'Đã tồn tại yêu cầu cập nhật đang chờ Admin phê duyệt (E8).']);
        }

        $sessionDraft = $request->boolean('from_review')
            ? $request->session()->get("hrm_pending_update_{$nhanVien->ma_nhan_vien}")
            : null;

        $input = is_array($sessionDraft['validated'] ?? null) ? $sessionDraft['validated'] : $request->all();
        $validated = $this->profileService->validateEmployeeData($input, $nhanVien);
        $changes = $this->profileService->computeDiff($nhanVien, $validated);

        if (empty($changes)) {
            return back()
                ->withInput()
                ->withErrors(['no_change_error' => 'Không phát hiện thông tin thay đổi (E7).']);
        }

        try {
            $this->profileService->submitUpdateForApproval($nhanVien, $validated, $changes);
            $request->session()->forget("hrm_pending_update_{$nhanVien->ma_nhan_vien}");

            return redirect()
                ->route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien])
                ->with('success_message', "Đã gửi yêu cầu cập nhật hồ sơ [{$nhanVien->ma_nhan_vien}] tới Admin phê duyệt. Dữ liệu chính thức được giữ nguyên trong thời gian chờ duyệt.");
        } catch (Throwable $e) {
            Log::error('Lỗi tạo yêu cầu cập nhật nhân viên: ' . $e->getMessage());
            return back()->withInput()->withErrors(['system_error' => 'Không thể gửi yêu cầu cập nhật (E10). Vui lòng thử lại.']);
        }
    }

    /**
     * NS-015: Chuyển hồ sơ sang trạng thái Ngừng hoạt động.
     */
    public function deactivate(Request $request, string $ma_nhan_vien): RedirectResponse
    {
        $nhanVien = NhanVien::where('ma_nhan_vien', $ma_nhan_vien)->firstOrFail();
        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');

        if ($nhanVien->ma_nhan_vien === $currentMaNV) {
            return back()->withErrors(['system_error' => 'Không thể tự chuyển trạng thái ngừng hoạt động cho chính mình.']);
        }

        DB::transaction(function () use ($nhanVien) {
            $oldStatus = $nhanVien->trang_thai_nhan_vien;
            $ngayThoiViec = $nhanVien->ngay_thoi_viec ?? now()->toDateString();

            $nhanVien->update([
                'trang_thai_nhan_vien' => 'Ngừng hoạt động',
                'ngay_thoi_viec' => $ngayThoiViec,
                'ngay_cap_nhat' => now(),
            ]);

            TaiKhoan::where('ma_nhan_vien', $nhanVien->ma_nhan_vien)->update(['trang_thai' => false]);
            PhongBan::where('ma_truong_phong', $nhanVien->ma_nhan_vien)->update(['ma_truong_phong' => null]);

            LichSuThayDoiNhanVien::create([
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'loai_thay_doi' => 'NGUNG_HOAT_DONG',
                'du_lieu_truoc' => ['trang_thai_nhan_vien' => $oldStatus],
                'du_lieu_sau' => ['trang_thai_nhan_vien' => 'Ngừng hoạt động', 'ngay_thoi_viec' => $ngayThoiViec],
                'noi_dung_thay_doi' => "Chuyển hồ sơ nhân viên [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}] sang trạng thái Ngừng hoạt động và khóa tài khoản đăng nhập.",
                'nguoi_thuc_hien_id' => Auth::id(),
                'thoi_gian' => now(),
            ]);

            $this->auditService->log(
                'NGUNG_HOAT_DONG_NV',
                "HR chuyển nhân viên [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}] sang trạng thái Ngừng hoạt động."
            );
        });

        return redirect()
            ->route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien])
            ->with('success_message', "Đã chuyển hồ sơ [{$nhanVien->ho_va_ten}] sang trạng thái Ngừng hoạt động.");
    }

    /**
     * NS-015: Xóa hồ sơ nhân viên (nếu chưa phát sinh ràng buộc nghiệp vụ).
     */
    public function destroy(string $ma_nhan_vien): RedirectResponse
    {
        $nhanVien = NhanVien::withCount(['hopDongs', 'chamCongs', 'thongTinLuongs', 'donNghiPheps'])
            ->where('ma_nhan_vien', $ma_nhan_vien)
            ->firstOrFail();

        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        if ($nhanVien->ma_nhan_vien === $currentMaNV) {
            return back()->withErrors(['system_error' => 'Không thể xóa hồ sơ của tài khoản đang đăng nhập.']);
        }

        if ($nhanVien->hop_dongs_count > 0 || $nhanVien->cham_congs_count > 0 || $nhanVien->thong_tin_luongs_count > 0 || $nhanVien->don_nghi_pheps_count > 0) {
            return back()->withErrors([
                'system_error' => "Nhân viên [{$nhanVien->ho_va_ten}] đã có dữ liệu hợp đồng/chấm công/lương liên quan. Vui lòng sử dụng chức năng 'Ngừng hoạt động' thay vì xóa vĩnh viễn.",
            ]);
        }

        DB::transaction(function () use ($nhanVien) {
            PhongBan::where('ma_truong_phong', $nhanVien->ma_nhan_vien)->update(['ma_truong_phong' => null]);
            $name = $nhanVien->ho_va_ten;
            $code = $nhanVien->ma_nhan_vien;
            $nhanVien->delete();

            $this->auditService->log(
                'XOA_HO_SO_NV',
                "HR xóa hồ sơ nhân viên [{$code} - {$name}]."
            );
        });

        return redirect()
            ->route('nhan_su.index')
            ->with('success_message', 'Đã xóa hồ sơ nhân viên khỏi hệ thống.');
    }

    /**
     * NS-019: Hiển thị lịch sử công tác & thay đổi hồ sơ nhân viên.
     */
    public function history(string $ma_nhan_vien): View
    {
        $nhanVien = NhanVien::with(['donVi', 'phongBan', 'boPhan', 'chucVu'])
            ->where('ma_nhan_vien', $ma_nhan_vien)
            ->firstOrFail();

        $lichSu = LichSuThayDoiNhanVien::with(['nguoiThucHien.nhanVien', 'nguoiPheDuyet.nhanVien'])
            ->where('ma_nhan_vien', $nhanVien->ma_nhan_vien)
            ->orderByDesc('thoi_gian')
            ->paginate(20);

        return view('nhanvien.history', compact('nhanVien', 'lichSu'));
    }

    private function authorizeEmployeeScope(Request $request, NhanVien $target): void
    {
        $scopes = $request->attributes->get('user_scopes', []);
        if (in_array('PV_HeThong', $scopes, true) || in_array('PV_CongTy', $scopes, true)) {
            return;
        }

        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        if (in_array('PV_PhongBan', $scopes, true)) {
            $currentPhongBan = NhanVien::where('ma_nhan_vien', $currentMaNV)->value('ma_phong_ban');
            if ($currentPhongBan && $target->ma_phong_ban === $currentPhongBan) {
                return;
            }
        }

        if (in_array('PV_CaNhan', $scopes, true) && $currentMaNV && $target->ma_nhan_vien === $currentMaNV) {
            return;
        }

        abort(403, 'Bạn không có quyền truy cập hồ sơ nhân viên ngoài phạm vi quản lý.');
    }

    private function canEditEmployee(Request $request, NhanVien $target, array $permissions): bool
    {
        if (!in_array('NS_014', $permissions, true)) {
            return false;
        }

        $scopes = \App\Http\Middleware\CheckScope::resolveScopesForFunction('NS_014');
        if (in_array('PV_CongTy', $scopes, true) || in_array('PV_HeThong', $scopes, true)) {
            return true;
        }

        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        return in_array('PV_CaNhan', $scopes, true) && $target->ma_nhan_vien === $currentMaNV;
    }

    private function hasPendingUpdateRequest(string $maNhanVien): bool
    {
        return YeuCauCapNhatNhanVien::where('ma_nhan_vien', $maNhanVien)
            ->where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)
            ->exists();
    }

    private function loadFormCatalogs(): array
    {
        return [
            'donVis' => DonVi::where('trang_thai', true)->orderBy('ten_don_vi')->get(),
            'phongBans' => PhongBan::where('trang_thai', true)->orderBy('ten_phong_ban')->get(),
            'boPhans' => BoPhan::where('trang_thai', true)->orderBy('ten_bo_phan')->get(),
            'chucVus' => ChucVu::orderBy('ten_chuc_vu')->get(),
            'viTriCongViecs' => ViTriCongViec::where('trang_thai', true)->orderBy('ten_vi_tri_cong_viec')->get(),
            'gioiTinhs' => CatalogService::gioiTinhOptions(),
            'trangThais' => CatalogService::trangThaiNhanVienOptions(),
            'honNhans' => CatalogService::tinhTrangHonNhanOptions(),
            'danTocs' => CatalogService::danTocOptions(),
            'tonGiaos' => CatalogService::tonGiaoOptions(),
            'noiLamViecs' => CatalogService::noiLamViecOptions(),
            'loaiLaoDongs' => CatalogService::loaiLaoDongOptions(),
            'trinhDoVanHoas' => CatalogService::trinhDoVanHoaOptions(),
            'hinhThucDaoTaos' => CatalogService::hinhThucDaoTaoOptions(),
            'nganHangs' => CatalogService::nganHangOptions(),
            'diaGioi' => CatalogService::diaGioiHanhChinh(),
            'quanHeKhanCaps' => CatalogService::quanHeKhanCapOptions(),
        ];
    }

    private function resolveCatalogNames(array $data): array
    {
        return [
            'don_vi' => DonVi::where('ma_don_vi', $data['ma_don_vi'] ?? '')->value('ten_don_vi'),
            'phong_ban' => PhongBan::where('ma_phong_ban', $data['ma_phong_ban'] ?? '')->value('ten_phong_ban'),
            'bo_phan' => BoPhan::where('ma_bo_phan', $data['ma_bo_phan'] ?? '')->value('ten_bo_phan'),
            'chuc_vu' => ChucVu::where('ma_chuc_vu', $data['ma_chuc_vu'] ?? '')->value('ten_chuc_vu'),
            'vi_tri' => ViTriCongViec::where('ma_vi_tri_cong_viec', $data['ma_vi_tri_cong_viec'] ?? '')->value('ten_vi_tri_cong_viec'),
            'loai_lao_dong' => CatalogService::loaiLaoDongOptions()[$data['ma_loai_lao_dong'] ?? ''] ?? ($data['ma_loai_lao_dong'] ?? ''),
            'trinh_do_van_hoa' => CatalogService::trinhDoVanHoaOptions()[$data['ma_trinh_do_van_hoa'] ?? ''] ?? ($data['ma_trinh_do_van_hoa'] ?? ''),
            'ngan_hang' => CatalogService::nganHangOptions()[$data['ma_ngan_hang'] ?? ''] ?? ($data['ma_ngan_hang'] ?? ''),
        ];
    }
}
