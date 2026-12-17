<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckPermission;
use App\Models\ChucVu;
use App\Models\DonVi;
use App\Models\LichSuThayDoiNhanVien;
use App\Models\NhanVien;
use App\Models\PhongBan;
use App\Services\AuditService;
use App\Services\NotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Controller quản lý Cơ cấu Phòng ban & Nhân sự trực thuộc đơn vị.
 *
 * Đảm nhiệm các luồng nghiệp vụ:
 * - Tra cứu danh sách phòng ban, quy mô biên chế và tỷ trọng nhân sự
 * - Xem chi tiết phòng ban & danh sách nhân sự thuộc từng phòng (giới hạn phạm vi đối với Trưởng phòng)
 * - Bổ nhiệm Trưởng phòng, điều chuyển nhân sự giữa các phòng ban và hiển thị Sơ đồ cơ cấu tổ chức
 */
class PhongBanController extends Controller
{
    public function __construct(
        private readonly AuditService $auditService,
        private readonly NotificationService $notificationService
    ) {}

    /**
     * NS-021: Danh sách phòng ban (tìm kiếm theo mã, tên; hỗ trợ dữ liệu cơ cấu tổ chức).
     */
    public function index(Request $request): View
    {
        $permissions = CheckPermission::resolvePermissions($request);
        $totalDepartments = PhongBan::count();

        $query = PhongBan::with([
            'donVi',
            'boPhans',
            'phongBanNhanVien.chucVu',
            'phongBanNhanVien.viTriCongViec',
            'truongPhong.chucVu',
            'viTriCongViecs',
        ]);

        $hasSearch = false;
        if ($request->filled('keyword')) {
            $hasSearch = true;
            $kw = trim((string) $request->input('keyword'));
            $query->where(function ($q) use ($kw) {
                $q->where('ma_phong_ban', 'like', "%{$kw}%")
                    ->orWhere('ten_phong_ban', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('trang_thai') && $request->input('trang_thai') !== 'ALL') {
            $hasSearch = true;
            $query->where('trang_thai', (int) $request->input('trang_thai'));
        }

        $phongBans = $query->orderBy('ten_phong_ban')->get();
        $donVis = DonVi::with(['phongBans.truongPhong', 'phongBans.boPhans', 'phongBans.phongBanNhanVien'])->get();

        $tongNhanSuToanCongTy = NhanVien::count();
        $nhanSuChuaPhanPhong = NhanVien::whereNull('ma_phong_ban')->count();

        $banGiamDoc = NhanVien::with(['chucVu', 'phongBan'])
            ->whereHas('chucVu', function ($q) {
                $q->where('ten_chuc_vu', 'like', '%Giám đốc%');
            })
            ->orderByRaw("CASE WHEN ma_chuc_vu LIKE '%GD%' AND ma_chuc_vu NOT LIKE '%PGD%' THEN 0 ELSE 1 END")
            ->get();

        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        $userDepartmentCode = NhanVien::where('ma_nhan_vien', $currentMaNV)->value('ma_phong_ban');
        $canManageDepartments = in_array('NS_024', $permissions, true);
        $canViewOrgChart = in_array('NS_025', $permissions, true);

        return view('phongban.index', compact(
            'phongBans',
            'donVis',
            'totalDepartments',
            'hasSearch',
            'tongNhanSuToanCongTy',
            'nhanSuChuaPhanPhong',
            'banGiamDoc',
            'userDepartmentCode',
            'canManageDepartments',
            'canViewOrgChart',
            'permissions'
        ));
    }

    /**
     * NS-022: Chi tiết từng phòng ban (kiểm tra phạm vi PV_PhongBan cho Trưởng phòng).
     */
    public function show(Request $request, ?string $ma_phong_ban = null): View
    {
        $scopes = $request->attributes->get('user_scopes', []);
        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        $userDept = NhanVien::where('ma_nhan_vien', $currentMaNV)->value('ma_phong_ban');

        $targetCode = $ma_phong_ban;
        if (!$targetCode) {
            $targetCode = in_array('PV_PhongBan', $scopes, true) && !in_array('PV_CongTy', $scopes, true)
                ? $userDept
                : PhongBan::orderBy('ten_phong_ban')->value('ma_phong_ban');
        }

        $phongBan = PhongBan::with([
            'donVi',
            'boPhans',
            'phongBanChucVus.chucVu',
            'phongBanNhanVien.chucVu',
            'phongBanNhanVien.viTriCongViec',
            'truongPhong.chucVu',
            'truongPhong.viTriCongViec',
        ])->where('ma_phong_ban', $targetCode)->first();

        abort_if(!$phongBan, 404, 'Không tìm thấy phòng ban.');

        if (
            in_array('PV_PhongBan', $scopes, true)
            && !in_array('PV_CongTy', $scopes, true)
            && !in_array('PV_HeThong', $scopes, true)
        ) {
            if (!$userDept || $phongBan->ma_phong_ban !== $userDept) {
                abort(403, 'Trưởng phòng chỉ được xem chi tiết phòng ban thuộc phạm vi quản lý.');
            }
        }

        $maPhongBan = $phongBan->ma_phong_ban;
        $permissions = CheckPermission::resolvePermissions($request);
        $canManageDepartments = in_array('NS_024', $permissions, true);

        $missingFields = [];
        if (empty($phongBan->mo_ta)) {
            $missingFields[] = 'Mô tả chức năng, nhiệm vụ';
        }
        if (empty($phongBan->ma_truong_phong)) {
            $missingFields[] = 'Trưởng phòng phụ trách';
        }
        if (empty($phongBan->ngay_thanh_lap)) {
            $missingFields[] = 'Ngày thành lập';
        }

        return view('phongban.index_show', compact(
            'phongBan',
            'maPhongBan',
            'canManageDepartments',
            'missingFields'
        ));
    }

    /**
     * NS-023: Danh sách nhân viên thuộc từng phòng ban (kiểm tra phạm vi & lọc theo chức vụ, trạng thái).
     */
    public function nhanVien(Request $request, ?string $ma_phong_ban = null): View
    {
        $scopes = $request->attributes->get('user_scopes', []);
        $permissions = CheckPermission::resolvePermissions($request);
        $currentMaNV = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');
        $userDept = NhanVien::where('ma_nhan_vien', $currentMaNV)->value('ma_phong_ban');

        $isDepartmentScopedOnly = in_array('PV_PhongBan', $scopes, true)
            && !in_array('PV_CongTy', $scopes, true)
            && !in_array('PV_HeThong', $scopes, true);

        $danhSachPhongBan = $isDepartmentScopedOnly
            ? PhongBan::where('ma_phong_ban', $userDept)->orderBy('ten_phong_ban')->get()
            : PhongBan::orderBy('ten_phong_ban')->get();

        $targetCode = $ma_phong_ban ?: ($isDepartmentScopedOnly ? $userDept : optional($danhSachPhongBan->first())->ma_phong_ban);
        $phongBan = PhongBan::with('truongPhong')->where('ma_phong_ban', $targetCode)->first();

        abort_if(!$phongBan, 404, 'Không tìm thấy phòng ban.');

        if ($isDepartmentScopedOnly && (!$userDept || $phongBan->ma_phong_ban !== $userDept)) {
            abort(403, 'Trưởng phòng chỉ được xem nhân viên thuộc phòng ban mình quản lý.');
        }

        $truongPhongHienTai = $phongBan->truongPhong;
        if (!$truongPhongHienTai) {
            $truongPhongHienTai = NhanVien::with('chucVu')
                ->where('ma_phong_ban', $phongBan->ma_phong_ban)
                ->whereHas('chucVu', fn ($q) => $q->where('ten_chuc_vu', 'like', '%Trưởng phòng%'))
                ->first();
        }

        $query = NhanVien::query()
            ->leftJoin('ChucVu', 'NhanVien.ma_chuc_vu', '=', 'ChucVu.ma_chuc_vu')
            ->select('NhanVien.*')
            ->with(['chucVu', 'viTriCongViec', 'boPhan'])
            ->where('NhanVien.ma_phong_ban', $phongBan->ma_phong_ban);

        $hasSearch = false;
        if ($request->filled('keyword')) {
            $hasSearch = true;
            $kw = '%' . trim((string) $request->keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('NhanVien.ma_nhan_vien', 'like', $kw)
                    ->orWhere('NhanVien.ho_va_ten', 'like', $kw)
                    ->orWhere('NhanVien.so_di_dong', 'like', $kw)
                    ->orWhere('NhanVien.email', 'like', $kw);
            });
        }

        if ($request->filled('ma_chuc_vu') && $request->ma_chuc_vu !== 'ALL') {
            $hasSearch = true;
            $query->where('NhanVien.ma_chuc_vu', $request->ma_chuc_vu);
        }

        if ($request->filled('trang_thai') && $request->trang_thai !== 'ALL') {
            $hasSearch = true;
            $query->where('NhanVien.trang_thai_nhan_vien', $request->trang_thai);
        }

        $maTp = $truongPhongHienTai->ma_nhan_vien ?? '';
        $nhanViens = $query
            ->orderByRaw('CASE WHEN NhanVien.ma_nhan_vien = ? THEN 0 ELSE 1 END', [$maTp])
            ->orderByRaw("CASE 
                WHEN ChucVu.ten_chuc_vu LIKE '%Giám đốc%' OR NhanVien.chuc_danh_dam_nhiem LIKE '%Giám đốc%' THEN 1
                WHEN ChucVu.ten_chuc_vu LIKE '%Trưởng phòng%' OR NhanVien.chuc_danh_dam_nhiem LIKE '%Trưởng phòng%' THEN 2
                WHEN ChucVu.ten_chuc_vu LIKE '%Phó phòng%' OR NhanVien.chuc_danh_dam_nhiem LIKE '%Phó phòng%' THEN 3
                ELSE 4 END")
            ->orderBy('NhanVien.ho_va_ten')
            ->paginate(15)
            ->withQueryString();

        $allInDept = NhanVien::where('ma_phong_ban', $phongBan->ma_phong_ban)->get();
        $thongKe = [
            'tong' => $allInDept->count(),
            'chinhThuc' => $allInDept->where('trang_thai_nhan_vien', 'Đang làm việc')->count(),
            'thuViec' => $allInDept->where('trang_thai_nhan_vien', 'Thử việc')->count(),
            'nghiPhep' => $allInDept->where('trang_thai_nhan_vien', 'Nghỉ phép')->count(),
        ];

        $canManageMembers = in_array('NS_024', $permissions, true);
        $nhanVienKhaDung = $canManageMembers
            ? NhanVien::with(['phongBan', 'chucVu'])
                ->where(function ($q) use ($phongBan) {
                    $q->whereNull('ma_phong_ban')
                        ->orWhere('ma_phong_ban', '!=', $phongBan->ma_phong_ban);
                })
                ->orderBy('ho_va_ten')
                ->get()
            : collect();

        $chucVus = ChucVu::orderBy('ten_chuc_vu')->get();

        return view('phongban.phongban_nhanvien', compact(
            'phongBan',
            'danhSachPhongBan',
            'nhanViens',
            'thongKe',
            'nhanVienKhaDung',
            'truongPhongHienTai',
            'chucVus',
            'hasSearch',
            'canManageMembers'
        ));
    }

    /**
     * NS-025: Hiển thị cơ cấu tổ chức của công ty.
     */
    public function orgChart(): View
    {
        $donVis = DonVi::with([
            'phongBans' => fn ($q) => $q->orderBy('ten_phong_ban'),
            'phongBans.truongPhong.chucVu',
            'phongBans.boPhans',
            'phongBans.phongBanNhanVien.chucVu',
        ])->get();

        $banGiamDoc = NhanVien::with(['chucVu', 'phongBan'])
            ->whereHas('chucVu', fn ($q) => $q->where('ten_chuc_vu', 'like', '%Giám đốc%'))
            ->get();

        $tongNhanSu = NhanVien::count();
        $tongPhongBan = PhongBan::count();
        $tongDonVi = DonVi::count();

        return view('phongban.org_chart', compact(
            'donVis',
            'banGiamDoc',
            'tongNhanSu',
            'tongPhongBan',
            'tongDonVi'
        ));
    }

    /**
     * Thêm hoặc điều chuyển nhân viên vào phòng ban (HR - NS_024).
     */
    public function themNhanVien(Request $request, string $ma_phong_ban): RedirectResponse
    {
        $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
        ], [
            'ma_nhan_vien.required' => 'Vui lòng chọn nhân viên cần thêm.',
        ]);

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $request->ma_nhan_vien)->firstOrFail();

        DB::transaction(function () use ($phongBan, $nhanVien, $ma_phong_ban) {
            $oldPhongBan = $nhanVien->ma_phong_ban;
            if ($oldPhongBan && $oldPhongBan !== $ma_phong_ban) {
                PhongBan::where('ma_phong_ban', $oldPhongBan)
                    ->where('ma_truong_phong', $nhanVien->ma_nhan_vien)
                    ->update(['ma_truong_phong' => null]);
            }

            $nhanVien->update([
                'ma_don_vi' => $phongBan->ma_don_vi ?? $nhanVien->ma_don_vi,
                'ma_phong_ban' => $phongBan->ma_phong_ban,
                'ngay_cap_nhat' => now(),
            ]);

            LichSuThayDoiNhanVien::create([
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'loai_thay_doi' => 'DIEU_CHUYEN_PHONG_BAN',
                'du_lieu_truoc' => ['ma_phong_ban' => $oldPhongBan],
                'du_lieu_sau' => ['ma_phong_ban' => $phongBan->ma_phong_ban],
                'noi_dung_thay_doi' => "Điều chuyển [{$nhanVien->ho_va_ten}] vào {$phongBan->ten_phong_ban} ({$phongBan->ma_phong_ban}).",
                'nguoi_thuc_hien_id' => Auth::id(),
                'thoi_gian' => now(),
            ]);

            $this->auditService->log(
                'DIEU_CHUYEN_PHONG_BAN',
                "HR điều chuyển [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}] vào {$phongBan->ten_phong_ban}."
            );
        });

        return back()->with('success', "Đã thêm {$nhanVien->ho_va_ten} vào {$phongBan->ten_phong_ban}.");
    }

    /**
     * NS-024: Gán / bổ nhiệm Trưởng phòng cho phòng ban (Chỉ HR).
     */
    public function boNhiemTruongPhong(Request $request, string $ma_phong_ban): RedirectResponse
    {
        $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
        ]);

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $request->ma_nhan_vien)->firstOrFail();

        DB::transaction(function () use ($phongBan, $nhanVien) {
            $chucVuTruongPhong = ChucVu::where('ten_chuc_vu', 'like', '%Trưởng phòng%')->first();
            $chucVuNhanVien = ChucVu::where('ten_chuc_vu', 'like', '%Nhân viên%')->first();

            $oldTruongPhong = $phongBan->ma_truong_phong;
            if ($oldTruongPhong && $oldTruongPhong !== $nhanVien->ma_nhan_vien && $chucVuNhanVien) {
                NhanVien::where('ma_nhan_vien', $oldTruongPhong)
                    ->update(['ma_chuc_vu' => $chucVuNhanVien->ma_chuc_vu]);
            }

            // Nếu nhân viên từng là trưởng phòng của phòng ban khác -> gỡ khỏi phòng cũ
            PhongBan::where('ma_truong_phong', $nhanVien->ma_nhan_vien)
                ->where('ma_phong_ban', '!=', $phongBan->ma_phong_ban)
                ->update(['ma_truong_phong' => null]);

            $phongBan->update(['ma_truong_phong' => $nhanVien->ma_nhan_vien]);

            $updateData = [
                'ma_don_vi' => $phongBan->ma_don_vi ?? $nhanVien->ma_don_vi,
                'ma_phong_ban' => $phongBan->ma_phong_ban,
                'ngay_cap_nhat' => now(),
            ];
            if ($chucVuTruongPhong) {
                $updateData['ma_chuc_vu'] = $chucVuTruongPhong->ma_chuc_vu;
            }
            $nhanVien->update($updateData);

            LichSuThayDoiNhanVien::create([
                'ma_nhan_vien' => $nhanVien->ma_nhan_vien,
                'loai_thay_doi' => 'BO_NHIEM_TRUONG_PHONG',
                'du_lieu_truoc' => ['ma_truong_phong' => $oldTruongPhong],
                'du_lieu_sau' => ['ma_truong_phong' => $nhanVien->ma_nhan_vien, 'ma_phong_ban' => $phongBan->ma_phong_ban],
                'noi_dung_thay_doi' => "Bổ nhiệm [{$nhanVien->ho_va_ten}] làm Trưởng phòng {$phongBan->ten_phong_ban}.",
                'nguoi_thuc_hien_id' => Auth::id(),
                'thoi_gian' => now(),
            ]);

            $this->auditService->log(
                'BO_NHIEM_TRUONG_PHONG',
                "HR bổ nhiệm [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}] làm Trưởng phòng {$phongBan->ten_phong_ban}."
            );

            $this->notificationService->notifyEmployee(
                $nhanVien->ma_nhan_vien,
                'BO_NHIEM_CHUC_VU',
                'Quyết định bổ nhiệm Trưởng phòng',
                "Bạn đã được bổ nhiệm làm Trưởng phòng {$phongBan->ten_phong_ban}.",
                route('phong_ban.index_show', ['ma_phong_ban' => $phongBan->ma_phong_ban])
            );
        });

        return back()->with('success', "Đã bổ nhiệm {$nhanVien->ho_va_ten} làm Trưởng phòng {$phongBan->ten_phong_ban}.");
    }

    public function xoaNhanVien(string $ma_phong_ban, string $ma_nhan_vien): RedirectResponse
    {
        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $ma_nhan_vien)
            ->where('ma_phong_ban', $ma_phong_ban)
            ->firstOrFail();

        if ($phongBan->ma_truong_phong === $nhanVien->ma_nhan_vien) {
            $phongBan->update(['ma_truong_phong' => null]);
        }

        $nhanVien->update(['ma_phong_ban' => null, 'ngay_cap_nhat' => now()]);

        $this->auditService->log(
            'GO_NHAN_VIEN_PHONG_BAN',
            "HR gỡ [{$nhanVien->ma_nhan_vien} - {$nhanVien->ho_va_ten}] khỏi {$phongBan->ten_phong_ban}."
        );

        return back()->with('success', "Đã gỡ {$nhanVien->ho_va_ten} khỏi {$phongBan->ten_phong_ban}.");
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'ma_phong_ban' => 'required|string|max:50|unique:PhongBan,ma_phong_ban',
            'ten_phong_ban' => 'required|string|max:150',
            'ma_don_vi' => 'nullable|string|exists:DonVi,ma_don_vi',
            'ngay_thanh_lap' => 'nullable|date',
            'mo_ta' => 'nullable|string|max:500',
            'trang_thai' => 'required|in:1,0',
        ], [
            'ma_phong_ban.required' => 'Vui lòng nhập mã phòng ban.',
            'ma_phong_ban.unique' => 'Mã phòng ban này đã tồn tại trong hệ thống.',
            'ten_phong_ban.required' => 'Vui lòng nhập tên phòng ban.',
        ]);

        PhongBan::create([
            'ma_phong_ban' => trim($validated['ma_phong_ban']),
            'ten_phong_ban' => trim($validated['ten_phong_ban']),
            'ma_don_vi' => $validated['ma_don_vi'] ?? 'DV_VNPT_IT',
            'ngay_thanh_lap' => $validated['ngay_thanh_lap'] ?? now()->toDateString(),
            'mo_ta' => $validated['mo_ta'] ?? null,
            'trang_thai' => (int) $validated['trang_thai'],
        ]);

        $this->auditService->log(
            'TAO_PHONG_BAN',
            "HR tạo mới phòng ban [{$validated['ma_phong_ban']} - {$validated['ten_phong_ban']}]."
        );

        return redirect()
            ->route('phong_ban.index')
            ->with('success', "Đã tạo mới {$validated['ten_phong_ban']} ({$validated['ma_phong_ban']}) thành công.");
    }

    public function update(Request $request, string $ma_phong_ban): RedirectResponse
    {
        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();

        $validated = $request->validate([
            'ten_phong_ban' => 'required|string|max:150',
            'ma_don_vi' => 'nullable|string|exists:DonVi,ma_don_vi',
            'ngay_thanh_lap' => 'nullable|date',
            'mo_ta' => 'nullable|string|max:500',
            'trang_thai' => 'required|in:1,0',
        ], [
            'ten_phong_ban.required' => 'Vui lòng nhập tên phòng ban.',
        ]);

        $phongBan->update([
            'ten_phong_ban' => trim($validated['ten_phong_ban']),
            'ma_don_vi' => $validated['ma_don_vi'] ?? $phongBan->ma_don_vi,
            'ngay_thanh_lap' => $validated['ngay_thanh_lap'] ?? $phongBan->ngay_thanh_lap,
            'mo_ta' => $validated['mo_ta'] ?? null,
            'trang_thai' => (int) $validated['trang_thai'],
        ]);

        $this->auditService->log(
            'CAP_NHAT_PHONG_BAN',
            "HR cập nhật phòng ban [{$phongBan->ma_phong_ban} - {$phongBan->ten_phong_ban}]."
        );

        $thongBao = (int) $validated['trang_thai'] === 0
            ? "Đã chuyển {$phongBan->ten_phong_ban} sang trạng thái Tạm đóng."
            : "Đã cập nhật thông tin {$phongBan->ten_phong_ban}.";

        return redirect()
            ->route('phong_ban.index_show', ['ma_phong_ban' => $phongBan->ma_phong_ban])
            ->with('success', $thongBao);
    }

    public function destroy(string $ma_phong_ban): RedirectResponse
    {
        $phongBan = PhongBan::withCount('phongBanNhanVien')
            ->where('ma_phong_ban', $ma_phong_ban)
            ->firstOrFail();

        if ($phongBan->phong_ban_nhan_vien_count > 0) {
            return back()->withErrors([
                "Không thể xóa {$phongBan->ten_phong_ban} vì đang có {$phongBan->phong_ban_nhan_vien_count} nhân viên trực thuộc. Vui lòng điều chuyển hoặc gỡ nhân viên trước.",
            ]);
        }

        $tenPhong = $phongBan->ten_phong_ban;
        $phongBan->delete();

        $this->auditService->log(
            'XOA_PHONG_BAN',
            "HR xóa phòng ban [{$ma_phong_ban} - {$tenPhong}]."
        );

        return redirect()
            ->route('phong_ban.index')
            ->with('success', "Đã xóa {$tenPhong} khỏi hệ thống.");
    }
}
