<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckPermission;
use App\Http\Middleware\CheckScope;
use App\Models\ChucVu;
use App\Models\NhanVien;
use App\Models\PhongBan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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
    /**
     * Xác định quyền quản trị toàn hệ thống hay chỉ xem phòng ban của bản thân
     */
    private function resolveUserAccess(): array
    {
        /** @var \App\Models\TaiKhoan|null $user */
        $user = Auth::user();
        $user?->loadMissing('nhanVien', 'vaiTros');

        $isAdmin = CheckPermission::isAdminUser();

        $isHrRole = $user && $user->vaiTros->contains(function ($vt) {
            $ma = mb_strtoupper(trim((string) ($vt->ma_vai_tro ?? '')));
            $ten = mb_strtoupper(trim((string) ($vt->ten_vai_tro ?? '')));
            return str_contains($ma, 'HR')
                || str_contains($ten, 'HR')
                || str_contains($ten, 'NHÂN SỰ');
        });

        // Kiểm tra xem tài khoản có phải chỉ mang vai trò Nhân viên thường hay không
        $isOnlyNormalStaff = !$isAdmin && !$isHrRole && $user && $user->vaiTros->isNotEmpty() && $user->vaiTros->every(function ($vt) {
            $ma = mb_strtoupper(trim((string) ($vt->ma_vai_tro ?? '')));
            $ten = mb_strtoupper(trim((string) ($vt->ten_vai_tro ?? '')));
            return str_contains($ma, 'NHAN_VIEN')
                || str_contains($ma, 'NV')
                || $ten === 'NHÂN VIÊN';
        });

        $userPermissions = CheckPermission::resolvePermissions(request());
        $canManage = $isAdmin || $isHrRole || (!$isOnlyNormalStaff && in_array('NS_024', $userPermissions, true));
        $canViewEmployeeDetail = $isAdmin || $isHrRole || (!$isOnlyNormalStaff && (in_array('NS_012', $userPermissions, true) || in_array('NS_024', $userPermissions, true)));

        $scopes21 = CheckScope::resolveScopesForFunction('NS_021');
        $scopes22 = CheckScope::resolveScopesForFunction('NS_022');

        $isCompanyWide = $canManage
            || in_array('PV_CongTy', $scopes21, true)
            || in_array('PV_HeThong', $scopes21, true)
            || in_array('PV_CongTy', $scopes22, true)
            || in_array('PV_HeThong', $scopes22, true);

        $userDepartmentCode = $user?->nhanVien?->ma_phong_ban;

        return [
            'isAdmin' => $isAdmin,
            'isCompanyWide' => $isCompanyWide,
            'userDepartmentCode' => $userDepartmentCode,
            'canManageDepartments' => $canManage,
            'canManageMembers' => $canManage,
            'canViewEmployeeDetail' => $canViewEmployeeDetail,
            'canViewOrgChart' => $isCompanyWide || in_array('NS_025', $userPermissions, true),
        ];
    }

    // NS-021: Danh sách phòng ban
    public function index(Request $request)
    {
        $access = $this->resolveUserAccess();
        $baseQuery = PhongBan::with([
            'phongBanNhanVien.chucVu',
            'phongBanNhanVien.viTriCongViec',
            'truongPhong.chucVu',
            'viTriCongViecs',
        ]);

        // Nhân viên thường chỉ thấy đúng phòng ban của mình
        if (!$access['isCompanyWide']) {
            if (!$access['userDepartmentCode']) {
                abort(403, 'Tài khoản của bạn hiện chưa được phân công vào phòng ban nào.');
            }
            $baseQuery->where('ma_phong_ban', $access['userDepartmentCode']);
        }

        $totalDepartments = (clone $baseQuery)->count();

        $hasSearch = $request->filled('keyword') || ($request->filled('trang_thai') && $request->trang_thai !== 'ALL');

        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->keyword) . '%';
            $baseQuery->where(function ($q) use ($kw) {
                $q->where('ma_phong_ban', 'like', $kw)
                    ->orWhere('ten_phong_ban', 'like', $kw);
            });
        }

        if ($request->filled('trang_thai') && $request->trang_thai !== 'ALL') {
            $baseQuery->where('trang_thai', (int) $request->trang_thai);
        }

        $phongBans = $baseQuery->orderBy('ten_phong_ban')->get();

        $tongNhanSuToanCongTy = $access['isCompanyWide']
            ? NhanVien::count()
            : NhanVien::where('ma_phong_ban', $access['userDepartmentCode'])->count();

        $nhanSuChuaPhanPhong = $access['isCompanyWide']
            ? NhanVien::whereNull('ma_phong_ban')->count()
            : 0;

        $banGiamDoc = NhanVien::with(['chucVu', 'phongBan'])
            ->whereHas('chucVu', fn($q) => $q->where('ten_chuc_vu', 'like', '%Giám đốc%'))
            ->orderByRaw("CASE WHEN ma_chuc_vu LIKE '%GD%' AND ma_chuc_vu NOT LIKE '%PGD%' THEN 0 ELSE 1 END")
            ->get();

        // Dữ liệu Cây Cơ cấu Tổ chức cho Modal NS-025
        $donVis = class_exists(\App\Models\DonVi::class)
            ? \App\Models\DonVi::with([
                'phongBans' => fn($q) => $q->orderBy('ten_phong_ban'),
                'phongBans.truongPhong',
                'phongBans.phongBanNhanVien.chucVu',
                'phongBans.boPhans',
            ])->orderBy('ten_don_vi')->get()
            : collect();

        $phongBanChuaGanDonVi = PhongBan::with([
            'truongPhong',
            'phongBanNhanVien.chucVu',
            'boPhans',
        ])->whereNull('ma_don_vi')->orderBy('ten_phong_ban')->get();

        if ($phongBanChuaGanDonVi->isNotEmpty()) {
            $donViMacDinh = new \stdClass();
            $donViMacDinh->ma_don_vi = 'DV_CHUNG';
            $donViMacDinh->ten_don_vi = 'Khối Phòng ban Trực thuộc';
            $donViMacDinh->mo_ta = 'Các phòng ban chức năng trực thuộc Ban Giám đốc';
            $donViMacDinh->phongBans = $phongBanChuaGanDonVi;
            $donVis->push($donViMacDinh);
        }

        return view('phongban.index', [
            'phongBans' => $phongBans,
            'donVis' => $donVis,
            'tongNhanSuToanCongTy' => $tongNhanSuToanCongTy,
            'nhanSuChuaPhanPhong' => $nhanSuChuaPhanPhong,
            'banGiamDoc' => $banGiamDoc,
            'totalDepartments' => $totalDepartments,
            'hasSearch' => $hasSearch,
            'canViewOrgChart' => $access['canViewOrgChart'],
            'canManageDepartments' => $access['canManageDepartments'],
            'userDepartmentCode' => $access['userDepartmentCode'],
        ]);
    }

    // NS-025: Sơ đồ cơ cấu tổ chức toàn công ty (Interactive Org Chart)
    public function orgChart()
    {
        $access = $this->resolveUserAccess();
        abort_unless($access['canViewOrgChart'], 403, 'Bạn không có quyền xem sơ đồ cơ cấu tổ chức.');

        $donVis = class_exists(\App\Models\DonVi::class)
            ? \App\Models\DonVi::with([
                'phongBans' => fn($q) => $q->orderBy('ten_phong_ban'),
                'phongBans.truongPhong.chucVu',
                'phongBans.phongBanNhanVien.chucVu',
                'phongBans.phongBanNhanVien.viTriCongViec',
                'phongBans.boPhans',
            ])->orderBy('ten_don_vi')->get()
            : collect();

        $phongBanChuaGanDonVi = PhongBan::with([
            'truongPhong.chucVu',
            'phongBanNhanVien.chucVu',
            'phongBanNhanVien.viTriCongViec',
            'boPhans',
        ])->whereNull('ma_don_vi')->orderBy('ten_phong_ban')->get();

        if ($phongBanChuaGanDonVi->isNotEmpty()) {
            $donViMacDinh = new \stdClass();
            $donViMacDinh->ma_don_vi = 'DV_CHUNG';
            $donViMacDinh->ten_don_vi = 'Khối Phòng ban Trực thuộc Công ty';
            $donViMacDinh->mo_ta = 'Các phòng ban chức năng trực thuộc Ban Giám đốc';
            $donViMacDinh->phongBans = $phongBanChuaGanDonVi;
            $donVis->push($donViMacDinh);
        }

        $banGiamDoc = NhanVien::with(['chucVu', 'phongBan'])
            ->whereHas('chucVu', fn($q) => $q->where('ten_chuc_vu', 'like', '%Giám đốc%'))
            ->orderByRaw("CASE WHEN ma_chuc_vu LIKE '%GD%' AND ma_chuc_vu NOT LIKE '%PGD%' THEN 0 ELSE 1 END")
            ->get();

        $nhanSuChuaPhanPhong = NhanVien::with(['chucVu', 'viTriCongViec'])
            ->whereNull('ma_phong_ban')
            ->orderBy('ho_va_ten')
            ->get();

        $allPhongBans = PhongBan::with(['truongPhong', 'phongBanNhanVien.chucVu'])->get();
        $phongKhuyetTruongPhong = $allPhongBans->filter(function ($pb) {
            $hasTpByRole = $pb->phongBanNhanVien->contains(function ($nv) {
                $cv = mb_strtolower($nv->chucVu->ten_chuc_vu ?? $nv->chuc_danh_dam_nhiem ?? '');
                return str_contains($cv, 'trưởng phòng');
            });
            $hasTpByCol = $pb->truongPhong && $pb->truongPhong->ma_phong_ban === $pb->ma_phong_ban;
            return !$hasTpByRole && !$hasTpByCol;
        })->count();

        return view('phongban.org_chart', [
            'donVis' => $donVis,
            'banGiamDoc' => $banGiamDoc,
            'nhanSuChuaPhanPhong' => $nhanSuChuaPhanPhong,
            'tongDonVi' => $donVis->count(),
            'tongPhongBan' => $allPhongBans->count(),
            'tongNhanSu' => NhanVien::count(),
            'phongKhuyetTruongPhong' => $phongKhuyetTruongPhong,
            'canManageDepartments' => $access['canManageDepartments'],
            'canViewEmployeeDetail' => $access['canViewEmployeeDetail'],
        ]);
    }

    // NS-022: Chi tiết từng phòng ban
    public function show(string $ma_phong_ban = null)
    {
        $access = $this->resolveUserAccess();
        $targetCode = $ma_phong_ban ?: $access['userDepartmentCode'];

        if (!$access['isCompanyWide'] && $targetCode !== $access['userDepartmentCode']) {
            abort(403, 'Bạn chỉ được phép xem thông tin phòng ban của chính mình.');
        }

        $phongBan = PhongBan::with([
            'phongBanNhanVien.chucVu',
            'phongBanNhanVien.viTriCongViec',
            'truongPhong.chucVu',
            'truongPhong.viTriCongViec',
        ])->where('ma_phong_ban', $targetCode)->first();

        abort_if(!$phongBan, 404, 'Không tìm thấy phòng ban.');

        $maPhongBan = $phongBan->ma_phong_ban;

        return view('phongban.index_show', [
            'phongBan' => $phongBan,
            'maPhongBan' => $maPhongBan,
            'canManageDepartments' => $access['canManageDepartments'],
            'missingFields' => [],
        ]);
    }

    // NS-023: Danh sách nhân viên phòng ban
    public function nhanVien(Request $request, string $ma_phong_ban = null)
    {
        $access = $this->resolveUserAccess();
        $targetCode = $ma_phong_ban ?: $access['userDepartmentCode'];

        if (!$access['isCompanyWide'] && $targetCode !== $access['userDepartmentCode']) {
            abort(403, 'Bạn chỉ được phép xem danh sách nhân viên thuộc phòng ban của mình.');
        }

        $danhSachPhongBan = $access['isCompanyWide']
            ? PhongBan::orderBy('ten_phong_ban')->get()
            : PhongBan::where('ma_phong_ban', $access['userDepartmentCode'])->get();

        $phongBan = PhongBan::with('truongPhong')->where('ma_phong_ban', $targetCode)->first();
        abort_if(!$phongBan, 404, 'Không tìm thấy phòng ban.');

        $truongPhongHienTai = NhanVien::with('chucVu')
            ->where('ma_phong_ban', $phongBan->ma_phong_ban)
            ->whereHas('chucVu', fn($q) => $q->where('ten_chuc_vu', 'like', '%Trưởng phòng%'))
            ->first();

        if (!$truongPhongHienTai && $phongBan->truongPhong && $phongBan->truongPhong->ma_phong_ban === $phongBan->ma_phong_ban) {
            $truongPhongHienTai = $phongBan->truongPhong;
        }

        $query = NhanVien::query()
            ->leftJoin('ChucVu', 'NhanVien.ma_chuc_vu', '=', 'ChucVu.ma_chuc_vu')
            ->select('NhanVien.*')
            ->with(['chucVu', 'viTriCongViec'])
            ->where('NhanVien.ma_phong_ban', $phongBan->ma_phong_ban);

        if ($request->filled('keyword')) {
            $kw = '%' . trim($request->keyword) . '%';
            $query->where(function ($q) use ($kw) {
                $q->where('NhanVien.ma_nhan_vien', 'like', $kw)
                    ->orWhere('NhanVien.ho_va_ten', 'like', $kw)
                    ->orWhere('NhanVien.so_di_dong', 'like', $kw)
                    ->orWhere('NhanVien.email', 'like', $kw);
            });
        }

        if ($request->filled('ma_chuc_vu') && $request->ma_chuc_vu !== 'ALL') {
            $query->where('NhanVien.ma_chuc_vu', $request->ma_chuc_vu);
        }

        if ($request->filled('trang_thai') && $request->trang_thai !== 'ALL') {
            $query->where('NhanVien.trang_thai_nhan_vien', $request->trang_thai);
        }

        $maTp = $truongPhongHienTai->ma_nhan_vien ?? '';
        $nhanViens = $query
            ->orderByRaw("CASE WHEN NhanVien.ma_nhan_vien = ? THEN 0 ELSE 1 END", [$maTp])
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

        $nhanVienKhaDung = $access['canManageMembers']
            ? NhanVien::with(['phongBan', 'chucVu'])
            ->where(function ($q) use ($phongBan) {
                $q->whereNull('ma_phong_ban')
                    ->orWhere('ma_phong_ban', '!=', $phongBan->ma_phong_ban);
            })
            ->orderBy('ho_va_ten')
            ->get()
            : collect();

        $chucVus = ChucVu::orderBy('ten_chuc_vu')->get();

        return view('phongban.phongban_nhanvien', [
            'phongBan' => $phongBan,
            'danhSachPhongBan' => $danhSachPhongBan,
            'nhanViens' => $nhanViens,
            'thongKe' => $thongKe,
            'nhanVienKhaDung' => $nhanVienKhaDung,
            'truongPhongHienTai' => $truongPhongHienTai,
            'chucVus' => $chucVus,
            'canManageMembers' => $access['canManageMembers'],
            'canViewEmployeeDetail' => $access['canViewEmployeeDetail'],
        ]);
    }

    // Thêm hoặc điều chuyển nhân viên vào phòng ban (Chỉ Admin / HR NS_024)
    public function themNhanVien(Request $request, string $ma_phong_ban)
    {
        abort_unless($this->resolveUserAccess()['canManageMembers'], 403, 'Bạn không có quyền điều chuyển nhân sự.');

        $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
        ], [
            'ma_nhan_vien.required' => 'Vui lòng chọn nhân viên cần thêm.',
        ]);

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $request->ma_nhan_vien)->firstOrFail();

        if ($nhanVien->ma_phong_ban && $nhanVien->ma_phong_ban !== $ma_phong_ban) {
            PhongBan::where('ma_phong_ban', $nhanVien->ma_phong_ban)
                ->where('ma_truong_phong', $nhanVien->ma_nhan_vien)
                ->update(['ma_truong_phong' => null]);
        }

        $nhanVien->update([
            'ma_phong_ban' => $phongBan->ma_phong_ban,
        ]);

        return back()->with('success', "Đã thêm {$nhanVien->ho_va_ten} vào {$phongBan->ten_phong_ban}.");
    }

    // Bổ nhiệm Trưởng phòng (Chỉ Admin / HR NS_024)
    public function boNhiemTruongPhong(Request $request, string $ma_phong_ban)
    {
        abort_unless($this->resolveUserAccess()['canManageMembers'], 403, 'Bạn không có quyền bổ nhiệm Trưởng phòng.');

        $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
        ]);

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $request->ma_nhan_vien)->firstOrFail();

        DB::transaction(function () use ($phongBan, $nhanVien) {
            $chucVuTruongPhong = ChucVu::where('ten_chuc_vu', 'like', '%Trưởng phòng%')->first();
            $chucVuNhanVien = ChucVu::where('ten_chuc_vu', 'like', '%Nhân viên%')->first();

            if ($phongBan->ma_truong_phong && $phongBan->ma_truong_phong !== $nhanVien->ma_nhan_vien && $chucVuNhanVien) {
                NhanVien::where('ma_nhan_vien', $phongBan->ma_truong_phong)
                    ->update(['ma_chuc_vu' => $chucVuNhanVien->ma_chuc_vu]);
            }

            $phongBan->update(['ma_truong_phong' => $nhanVien->ma_nhan_vien]);

            $updateData = ['ma_phong_ban' => $phongBan->ma_phong_ban];
            if ($chucVuTruongPhong) {
                $updateData['ma_chuc_vu'] = $chucVuTruongPhong->ma_chuc_vu;
            }
            $nhanVien->update($updateData);
        });

        return back()->with('success', "Đã bổ nhiệm {$nhanVien->ho_va_ten} làm Trưởng phòng {$phongBan->ten_phong_ban}.");
    }

    // Xóa nhân viên khỏi phòng ban (Chỉ Admin / HR NS_024)
    public function xoaNhanVien(string $ma_phong_ban, string $ma_nhan_vien)
    {
        abort_unless($this->resolveUserAccess()['canManageMembers'], 403, 'Bạn không có quyền gỡ nhân viên khỏi phòng.');

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $ma_nhan_vien)
            ->where('ma_phong_ban', $ma_phong_ban)
            ->firstOrFail();

        if ($phongBan->ma_truong_phong === $nhanVien->ma_nhan_vien) {
            $phongBan->update(['ma_truong_phong' => null]);
        }

        $nhanVien->update(['ma_phong_ban' => null]);

        return back()->with('success', "Đã gỡ {$nhanVien->ho_va_ten} khỏi {$phongBan->ten_phong_ban}.");
    }

    // Thêm mới phòng ban (Chỉ Admin / HR NS_024)
    public function store(Request $request)
    {
        abort_unless($this->resolveUserAccess()['canManageDepartments'], 403, 'Bạn không có quyền tạo phòng ban.');

        $validated = $request->validate([
            'ma_phong_ban' => 'required|string|max:50|unique:PhongBan,ma_phong_ban',
            'ten_phong_ban' => 'required|string|max:150',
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
            'mo_ta' => $validated['mo_ta'] ?? null,
            'trang_thai' => (int) $validated['trang_thai'],
        ]);

        return redirect()
            ->route('phong_ban.index')
            ->with('success', "Đã tạo mới {$validated['ten_phong_ban']} ({$validated['ma_phong_ban']}) thành công.");
    }

    // Cập nhật thông tin phòng ban (Chỉ Admin / HR NS_024)
    public function update(Request $request, string $ma_phong_ban)
    {
        abort_unless($this->resolveUserAccess()['canManageDepartments'], 403, 'Bạn không có quyền chỉnh sửa phòng ban.');

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();

        $validated = $request->validate([
            'ten_phong_ban' => 'required|string|max:150',
            'mo_ta' => 'nullable|string|max:500',
            'trang_thai' => 'required|in:1,0',
        ], [
            'ten_phong_ban.required' => 'Vui lòng nhập tên phòng ban.',
        ]);

        $phongBan->update([
            'ten_phong_ban' => trim($validated['ten_phong_ban']),
            'mo_ta' => $validated['mo_ta'] ?? null,
            'trang_thai' => (int) $validated['trang_thai'],
        ]);

        $thongBao = (int)$validated['trang_thai'] === 0
            ? "Đã chuyển {$phongBan->ten_phong_ban} sang trạng thái Tạm đóng."
            : "Đã cập nhật thông tin {$phongBan->ten_phong_ban}.";

        return redirect()
            ->route('phong_ban.index_show', ['ma_phong_ban' => $phongBan->ma_phong_ban])
            ->with('success', $thongBao);
    }

    // Xóa phòng ban (Chỉ Admin / HR NS_024)
    public function destroy(string $ma_phong_ban)
    {
        abort_unless($this->resolveUserAccess()['canManageDepartments'], 403, 'Bạn không có quyền xóa phòng ban.');

        $phongBan = PhongBan::withCount('phongBanNhanVien')
            ->where('ma_phong_ban', $ma_phong_ban)
            ->firstOrFail();

        if ($phongBan->phong_ban_nhan_vien_count > 0) {
            return back()->withErrors([
                "Không thể xóa {$phongBan->ten_phong_ban} vì đang có {$phongBan->phong_ban_nhan_vien_count} nhân viên trực thuộc. Vui lòng điều chuyển hoặc gỡ nhân viên trước."
            ]);
        }

        $tenPhong = $phongBan->ten_phong_ban;
        $phongBan->delete();

        return redirect()
            ->route('phong_ban.index')
            ->with('success', "Đã xóa {$tenPhong} khỏi hệ thống.");
    }
}
