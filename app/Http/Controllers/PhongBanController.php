<?php

namespace App\Http\Controllers;

use App\Models\ChucVu;
use App\Models\NhanVien;
use App\Models\PhongBan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PhongBanController extends Controller
{
    // NS-021: Danh sách phòng ban & Dữ liệu Sơ đồ cây tổ chức
    public function index(Request $request)
    {
        $phongBans = PhongBan::with([
            'phongBanNhanVien.chucVu',
            'phongBanNhanVien.viTriCongViec',
            'truongPhong.chucVu',
            'viTriCongViecs',
        ])->get();

        $tongNhanSuToanCongTy = NhanVien::count();
        $nhanSuChuaPhanPhong = NhanVien::whereNull('ma_phong_ban')->count();

        $banGiamDoc = NhanVien::with(['chucVu', 'phongBan'])
            ->whereHas('chucVu', function ($q) {
                $q->where('ten_chuc_vu', 'like', '%Giám đốc%');
            })
            ->orderByRaw("CASE WHEN ma_chuc_vu LIKE '%GD%' AND ma_chuc_vu NOT LIKE '%PGD%' THEN 0 ELSE 1 END")
            ->get();

        return view('phongban.index', compact(
            'phongBans',
            'tongNhanSuToanCongTy',
            'nhanSuChuaPhanPhong',
            'banGiamDoc'
        ));
    }

    // NS-022: Chi tiết từng phòng ban
    public function show(string $ma_phong_ban = null)
    {
        $phongBan = $ma_phong_ban
            ? PhongBan::with([
                'phongBanNhanVien.chucVu',
                'phongBanNhanVien.viTriCongViec',
                'truongPhong.chucVu',
                'truongPhong.viTriCongViec',
            ])->where('ma_phong_ban', $ma_phong_ban)->first()
            : PhongBan::with([
                'phongBanNhanVien.chucVu',
                'phongBanNhanVien.viTriCongViec',
                'truongPhong.chucVu',
                'truongPhong.viTriCongViec',
            ])->first();

        abort_if(!$phongBan, 404, 'Không tìm thấy phòng ban.');

        $maPhongBan = $phongBan->ma_phong_ban;

        return view('phongban.index_show', compact('phongBan', 'maPhongBan'));
    }

    // NS-023: Danh sách nhân viên từng phòng ban (Sắp xếp theo cấp bậc: Trưởng phòng -> Giám đốc -> Phó phòng -> Nhân viên)
    public function nhanVien(Request $request, string $ma_phong_ban = null)
    {
        $danhSachPhongBan = PhongBan::orderBy('ten_phong_ban')->get();
        $phongBan = $ma_phong_ban
            ? PhongBan::with('truongPhong')->where('ma_phong_ban', $ma_phong_ban)->first()
            : $danhSachPhongBan->first();

        abort_if(!$phongBan, 404, 'Không tìm thấy phòng ban.');

        // Xác định Trưởng phòng hiện tại
        $truongPhongHienTai = $phongBan->truongPhong;
        if (!$truongPhongHienTai) {
            $truongPhongHienTai = NhanVien::with('chucVu')
                ->where('ma_phong_ban', $phongBan->ma_phong_ban)
                ->whereHas('chucVu', fn($q) => $q->where('ten_chuc_vu', 'like', '%Trưởng phòng%'))
                ->first();
        }

        // Join bảng ChucVu để sắp xếp chính xác theo tên chức vụ thực tế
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

        if ($request->filled('trang_thai') && $request->trang_thai !== 'ALL') {
            $query->where('NhanVien.trang_thai_nhan_vien', $request->trang_thai);
        }

        // Sắp xếp chuẩn theo cấp bậc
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

        // Thống kê nhanh nhân sự phòng ban
        $allInDept = NhanVien::where('ma_phong_ban', $phongBan->ma_phong_ban)->get();
        $thongKe = [
            'tong' => $allInDept->count(),
            'chinhThuc' => $allInDept->where('trang_thai_nhan_vien', 'Đang làm việc')->count(),
            'thuViec' => $allInDept->where('trang_thai_nhan_vien', 'Thử việc')->count(),
            'nghiPhep' => $allInDept->where('trang_thai_nhan_vien', 'Nghỉ phép')->count(),
        ];

        // Nhân viên khả dụng (Chưa phân phòng hoặc thuộc phòng ban khác)
        $nhanVienKhaDung = NhanVien::with(['phongBan', 'chucVu'])
            ->where(function ($q) use ($phongBan) {
                $q->whereNull('ma_phong_ban')
                    ->orWhere('ma_phong_ban', '!=', $phongBan->ma_phong_ban);
            })
            ->orderBy('ho_va_ten')
            ->get();

        return view('phongban.phongban_nhanvien', compact(
            'phongBan',
            'danhSachPhongBan',
            'nhanViens',
            'thongKe',
            'nhanVienKhaDung',
            'truongPhongHienTai'
        ));
    }

    // Thêm hoặc điều chuyển nhân viên vào phòng ban
    public function themNhanVien(Request $request, string $ma_phong_ban)
    {
        $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
        ], [
            'ma_nhan_vien.required' => 'Vui lòng chọn nhân viên cần thêm.',
        ]);

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $request->ma_nhan_vien)->firstOrFail();

        // Nếu nhân viên này từng là Trưởng phòng của phòng cũ thì gỡ chức danh Trưởng phòng cũ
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

    // Bổ nhiệm Trưởng phòng
    public function boNhiemTruongPhong(Request $request, string $ma_phong_ban)
    {
        $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
        ]);

        $phongBan = PhongBan::where('ma_phong_ban', $ma_phong_ban)->firstOrFail();
        $nhanVien = NhanVien::where('ma_nhan_vien', $request->ma_nhan_vien)->firstOrFail();

        DB::transaction(function () use ($phongBan, $nhanVien) {
            $chucVuTruongPhong = ChucVu::where('ten_chuc_vu', 'like', '%Trưởng phòng%')->first();
            $chucVuNhanVien = ChucVu::where('ten_chuc_vu', 'like', '%Nhân viên%')->first();

            // Hạ chức Trưởng phòng cũ (nếu có) về Nhân viên
            if ($phongBan->ma_truong_phong && $phongBan->ma_truong_phong !== $nhanVien->ma_nhan_vien && $chucVuNhanVien) {
                NhanVien::where('ma_nhan_vien', $phongBan->ma_truong_phong)
                    ->update(['ma_chuc_vu' => $chucVuNhanVien->ma_chuc_vu]);
            }

            // Cập nhật Trưởng phòng mới
            $phongBan->update(['ma_truong_phong' => $nhanVien->ma_nhan_vien]);

            $updateData = ['ma_phong_ban' => $phongBan->ma_phong_ban];
            if ($chucVuTruongPhong) {
                $updateData['ma_chuc_vu'] = $chucVuTruongPhong->ma_chuc_vu;
            }
            $nhanVien->update($updateData);
        });

        return back()->with('success', "Đã bổ nhiệm {$nhanVien->ho_va_ten} làm Trưởng phòng {$phongBan->ten_phong_ban}.");
    }

    // Xóa nhân viên khỏi phòng ban (Đưa về trạng thái Chưa phân phòng)
    public function xoaNhanVien(string $ma_phong_ban, string $ma_nhan_vien)
    {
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

    // Thêm mới phòng ban
    public function store(Request $request)
    {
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

    // Cập nhật thông tin hoặc Tạm đóng / Mở lại phòng ban (Từ trang Chi tiết NS-022)
    public function update(Request $request, string $ma_phong_ban)
    {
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

        $thongBao = (int) $validated['trang_thai'] === 0
            ? "Đã chuyển {$phongBan->ten_phong_ban} sang trạng thái Tạm đóng."
            : "Đã cập nhật thông tin {$phongBan->ten_phong_ban}.";

        return redirect()
            ->route('phong_ban.index_show', ['ma_phong_ban' => $phongBan->ma_phong_ban])
            ->with('success', $thongBao);
    }

    // Xóa phòng ban
    public function destroy(string $ma_phong_ban)
    {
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
