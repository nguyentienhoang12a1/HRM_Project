<?php

namespace App\Http\Controllers;

use App\Models\NhanVien;
use App\Models\TaiKhoan;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\CellAlignment;
use OpenSpout\Common\Entity\Style\Color;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Writer;

class ChamCongController extends Controller
{
    /**
     * 1. Giao diện Máy Chấm Công riêng biệt.
     * Thu hồi ngay quyền Admin Kiosk và chặn cache trình duyệt khi bấm nút Back.
     */
    public function index()
    {
        session()->forget(['kiosk_admin_id', 'kiosk_admin_expires_at']);
        session()->save();

        return response()
            ->view('chamcong.cham_cong')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * Kiểm tra tài khoản có thuộc nhóm Admin hoặc HR không.
     */
    private function canManageFaceId(?TaiKhoan $taiKhoan): bool
    {
        if (!$taiKhoan) {
            return false;
        }

        if (method_exists($taiKhoan, 'isAdmin') && $taiKhoan->isAdmin()) {
            return true;
        }

        if (method_exists($taiKhoan, 'vaiTros')) {
            $roles = $taiKhoan->vaiTros()->pluck('VaiTro.ma_vai_tro')->toArray();
            return !empty(array_intersect($roles, ['VT_Admin', 'VT_HR']));
        }

        return false;
    }

    /**
     * Lấy tài khoản hợp lệ đang truy cập trang quản trị:
     * - Ưu tiên tài khoản đã đăng nhập bằng mật khẩu trên PC (Auth::check).
     * - Nếu mở từ Kiosk điện thoại: chỉ cho phép khi còn trong hạn 5 giây quét mặt.
     */
    private function getAuthenticatedAdminAccount(): ?TaiKhoan
    {
        if (Auth::check()) {
            return Auth::user();
        }

        $kioskAdminId = session('kiosk_admin_id');
        $expiresAt    = (int) session('kiosk_admin_expires_at', 0);

        if ($kioskAdminId && $expiresAt > 0 && now()->timestamp <= $expiresAt) {
            // Đang thao tác hợp lệ bên trong trang quản trị -> gia hạn ngắn 60 giây
            session(['kiosk_admin_expires_at' => now()->addSeconds(60)->timestamp]);
            session()->save();
            return TaiKhoan::find($kioskAdminId);
        }

        session()->forget(['kiosk_admin_id', 'kiosk_admin_expires_at']);
        session()->save();
        return null;
    }

    /**
     * Quét mặt Admin/HR -> cấp phiên tạm thời 5 giây (không dùng Auth::login).
     */
    public function verifyAdminByFace(Request $request)
    {
        $request->validate([
            'ma_nhan_vien' => 'required|string|exists:nhanvien,ma_nhan_vien',
        ]);

        $taiKhoan = $this->findTaiKhoanByMaNhanVien($request->input('ma_nhan_vien'));

        if (!$this->canManageFaceId($taiKhoan)) {
            session()->forget(['kiosk_admin_id', 'kiosk_admin_expires_at']);
            session()->save();

            return response()->json([
                'success'  => true,
                'is_admin' => false,
                'message'  => 'Khuôn mặt này không thuộc tài khoản Admin hoặc HR.',
            ]);
        }

        // Chỉ cấp đúng 5 giây (+1s bù độ trễ mạng) để bấm vào nút quản trị
        session([
            'kiosk_admin_id'         => $taiKhoan->getKey(),
            'kiosk_admin_expires_at' => now()->addSeconds(6)->timestamp,
        ]);
        session()->save();

        $roles = method_exists($taiKhoan, 'vaiTros')
            ? $taiKhoan->vaiTros()->pluck('VaiTro.ma_vai_tro')->toArray()
            : [];
        $roleLabel = in_array('VT_Admin', $roles, true) ? 'Admin' : 'HR';

        return response()->json([
            'success'      => true,
            'is_admin'     => true,
            'role_label'   => $roleLabel,
            'message'      => "Xác thực {$roleLabel} thành công!",
            'redirect_url' => route('chamcong.face.register.form'),
        ]);
    }

    /**
     * Tìm TaiKhoan tương ứng với ma_nhan_vien.
     */
    private function findTaiKhoanByMaNhanVien(string $maNhanVien): ?TaiKhoan
    {
        if (Schema::hasColumn('TaiKhoan', 'ma_nhan_vien')) {
            $tk = TaiKhoan::where('ma_nhan_vien', $maNhanVien)->first();
            if ($tk) {
                return $tk;
            }
        }

        $nhanVien = NhanVien::where('ma_nhan_vien', $maNhanVien)->first();
        if (!$nhanVien) {
            return null;
        }

        foreach (['id_tai_khoan', 'tai_khoan_id', 'user_id'] as $col) {
            if (!empty($nhanVien->{$col})) {
                return TaiKhoan::find($nhanVien->{$col});
            }
        }

        if (method_exists($nhanVien, 'taiKhoan')) {
            return $nhanVien->taiKhoan;
        }

        return null;
    }

    /**
     * 2. Hiển thị trang Đăng ký FaceID (Chỉ Admin/HR đăng nhập PC hoặc còn trong 5s quét mặt Kiosk).
     */
    public function showFaceRegister(Request $request)
    {
        $adminAccount = $this->getAuthenticatedAdminAccount();
        if (!$this->canManageFaceId($adminAccount)) {
            return redirect()->route('chamcong.index')
                ->with('error', 'Hết 5 giây xác thực. Vui lòng quét lại khuôn mặt Admin/HR!');
        }

        $danhSachNhanVien = NhanVien::orderBy('ma_nhan_vien', 'asc')->get();
        $maNhanVien       = $request->query('ma_nhan_vien');
        $nhanVien         = $maNhanVien
            ? $danhSachNhanVien->firstWhere('ma_nhan_vien', $maNhanVien)
            : null;

        $viewName = view()->exists('nhanvien.dang_ky_faceid')
            ? 'nhanvien.dang_ky_faceid'
            : 'chamcong.cham_cong';

        return response()
            ->view($viewName, [
                'danhSachNhanVien' => $danhSachNhanVien,
                'nhanViens'        => $danhSachNhanVien,
                'nhanVien'         => $nhanVien,
            ])
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * 3. Trả về danh sách Vector khuôn mặt để nạp vào JS.
     */
    public function getFaceDatabase()
    {
        return response()->json(
            NhanVien::whereNotNull('face_vector')
                ->select('ma_nhan_vien', 'ho_va_ten as ho_ten', 'face_vector')
                ->get()
                ->map(function ($emp) {
                    return [
                        'ma_nhan_vien' => $emp->ma_nhan_vien,
                        'ho_ten'       => $emp->ho_ten,
                        'face_vector'  => json_decode($emp->face_vector),
                    ];
                })
        );
    }

    /**
     * 4. Chỉ Admin hoặc HR mới được đăng ký / lưu FaceID cho nhân viên.
     */
    public function saveFaceVector(Request $request)
    {
        $adminAccount = $this->getAuthenticatedAdminAccount();

        if (!$this->canManageFaceId($adminAccount)) {
            return response()->json([
                'success' => false,
                'message' => 'Phiên xác thực Admin/HR đã hết hạn!',
            ], 403);
        }

        $validated = $request->validate([
            'ma_nhan_vien' => 'required|string|exists:nhanvien,ma_nhan_vien',
            'face_vector'  => 'required',
        ]);

        $vectorJson = is_string($validated['face_vector'])
            ? $validated['face_vector']
            : json_encode($validated['face_vector']);

        NhanVien::where('ma_nhan_vien', $validated['ma_nhan_vien'])
            ->update(['face_vector' => $vectorJson]);

        return response()->json([
            'success' => true,
            'message' => 'Đăng ký FaceID thành công!',
        ]);
    }

    /**
     * 5. Nhận request từ JS và lưu nhật ký chấm công (Hỗ trợ cả Ca chính & Tăng ca).
     */
    public function storeCheckin(Request $request)
    {
        $request->validate([
            'ma_nhan_vien'   => 'required|string',
            'loai_cham_cong' => 'nullable|in:in,out',
        ]);

        $nhanVien = DB::table('nhanvien')
            ->where('ma_nhan_vien', $request->ma_nhan_vien)
            ->first();

        if (!$nhanVien) {
            return response()->json([
                'success' => false,
                'message' => 'Không tìm thấy thông tin nhân viên!',
            ], 404);
        }

        $today      = Carbon::today('Asia/Ho_Chi_Minh');
        $now        = Carbon::now('Asia/Ho_Chi_Minh');
        $loaiButton = $request->input('loai_cham_cong');

        $luotCuoiHomNay = DB::table('chamcong')
            ->where('ma_nhan_vien', $nhanVien->ma_nhan_vien)
            ->whereDate('created_at', $today)
            ->orderBy('id', 'desc')
            ->first();

        // TRƯỜNG HỢP 1: CHECK-IN (VÀO)
        if ($loaiButton === 'in' || (!$luotCuoiHomNay && !$loaiButton)) {
            if ($luotCuoiHomNay && is_null($luotCuoiHomNay->thoi_gian_ra)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn đã Check-in rồi! Vui lòng Check-out ca trước khi tạo ca mới.',
                ]);
            }

            $isTangCa = (bool) $luotCuoiHomNay;

            DB::table('chamcong')->insert([
                'ma_nhan_vien'  => $nhanVien->ma_nhan_vien,
                'thoi_gian_vao' => $now,
                'trang_thai'    => $isTangCa ? 'Tăng ca' : 'Thành công',
                'created_at'    => $now,
                'updated_at'    => $now,
            ]);

            $type = $isTangCa ? 'Check-in Tăng ca' : 'Check-in (Vào)';
        }
        // TRƯỜNG HỢP 2: CHECK-OUT (RA)
        else {
            if (!$luotCuoiHomNay || !is_null($luotCuoiHomNay->thoi_gian_ra)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Bạn chưa Check-in ca nào để thực hiện Check-out!',
                ]);
            }

            DB::table('chamcong')
                ->where('id', $luotCuoiHomNay->id)
                ->update([
                    'thoi_gian_ra' => $now,
                    'updated_at'   => $now,
                ]);

            $type = ($luotCuoiHomNay->trang_thai === 'Tăng ca') ? 'Check-out Tăng ca' : 'Check-out (Ra)';
        }

        return response()->json([
            'success'   => true,
            'ho_ten'    => $nhanVien->ho_va_ten ?? $nhanVien->ho_ten ?? '',
            'loai'      => $type,
            'thoi_gian' => $now->format('H:i:s d/m/Y'),
        ]);
    }

    /**
     * Hàm dùng chung: Áp dụng phạm vi dữ liệu (Admin/HR vs Nhân viên) & bộ lọc Tháng/Năm.
     */
    private function buildAttendanceQuery(Request $request, ?TaiKhoan $user): array
    {
        $isAdminOrHr = $this->canManageFaceId($user);

        $currentMaNv = null;
        if ($user) {
            $currentMaNv = $user->ma_nhan_vien ?? null;
            if (!$currentMaNv && method_exists($user, 'nhanVien') && $user->nhanVien) {
                $currentMaNv = $user->nhanVien->ma_nhan_vien;
            }
        }

        $now   = Carbon::now('Asia/Ho_Chi_Minh');
        $thang = $request->has('thang') ? $request->input('thang') : $now->month;
        $nam   = $request->has('nam') ? $request->input('nam') : $now->year;

        $query = DB::table('chamcong')
            ->join('nhanvien', 'chamcong.ma_nhan_vien', '=', 'nhanvien.ma_nhan_vien')
            ->select('chamcong.*', 'nhanvien.ho_va_ten as ho_ten');

        if (!$isAdminOrHr) {
            if ($currentMaNv) {
                $query->where('chamcong.ma_nhan_vien', $currentMaNv);
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($request->filled('keyword')) {
            $kw = trim($request->keyword);
            $query->where(function ($q) use ($kw) {
                $q->where('nhanvien.ma_nhan_vien', 'like', "%{$kw}%")
                    ->orWhere('nhanvien.ho_va_ten', 'like', "%{$kw}%");
            });
        }

        if ($request->filled('tu_ngay') || $request->filled('den_ngay')) {
            if ($request->filled('tu_ngay')) {
                $query->whereDate('chamcong.thoi_gian_vao', '>=', $request->tu_ngay);
            }
            if ($request->filled('den_ngay')) {
                $query->whereDate('chamcong.thoi_gian_vao', '<=', $request->den_ngay);
            }
        } else {
            if (!empty($thang) && $thang !== 'all') {
                $query->whereMonth('chamcong.thoi_gian_vao', (int) $thang);
            }
            if (!empty($nam) && $nam !== 'all') {
                $query->whereYear('chamcong.thoi_gian_vao', (int) $nam);
            }
        }

        if ($request->filled('trang_thai')) {
            if ($request->trang_thai === 'chua_checkout') {
                $query->whereNull('chamcong.thoi_gian_ra');
            } else {
                $query->where('chamcong.trang_thai', $request->trang_thai);
            }
        }

        return [
            'query'       => $query,
            'isAdminOrHr' => $isAdminOrHr,
            'thang'       => $thang,
            'nam'         => $nam,
        ];
    }

    /**
     * 6. Trang danh sách lịch sử chấm công (Kiểm soát cả PC đăng nhập & Kiosk 5 giây).
     */
    public function lichSuChamCong(Request $request)
    {
        $user = $this->getAuthenticatedAdminAccount();
        if (!$user) {
            return redirect()->route('chamcong.index')
                ->with('error', 'Hết 5 giây xác thực. Vui lòng quét lại khuôn mặt Admin/HR!');
        }

        $built       = $this->buildAttendanceQuery($request, $user);
        $baseQuery   = $built['query'];
        $isAdminOrHr = $built['isAdminOrHr'];
        $thang       = $built['thang'];
        $nam         = $built['nam'];

        $allFiltered = (clone $baseQuery)->get();

        $tongPhutLam = 0;
        $ngayCongSet = [];
        foreach ($allFiltered as $item) {
            if ($item->thoi_gian_vao) {
                $vao = Carbon::parse($item->thoi_gian_vao);
                $ngayCongSet[$item->ma_nhan_vien . '_' . $vao->toDateString()] = true;

                if ($item->thoi_gian_ra) {
                    $tongPhutLam += $vao->diffInMinutes(Carbon::parse($item->thoi_gian_ra));
                }
            }
        }

        $thongKe = [
            'tong_luot'     => $allFiltered->count(),
            'so_ngay_cong'  => count($ngayCongSet),
            'dang_lam_viec' => $allFiltered->whereNull('thoi_gian_ra')->count(),
            'luot_tang_ca'  => $allFiltered->where('trang_thai', 'Tăng ca')->count(),
            'tong_gio_lam'  => floor($tongPhutLam / 60) . 'g ' . ($tongPhutLam % 60) . 'p',
        ];

        $danhSachNam = DB::table('chamcong')
            ->selectRaw('DISTINCT YEAR(thoi_gian_vao) as nam')
            ->whereNotNull('thoi_gian_vao')
            ->orderBy('nam', 'desc')
            ->pluck('nam')
            ->toArray();

        $currentYear = Carbon::now('Asia/Ho_Chi_Minh')->year;
        if (!in_array($currentYear, $danhSachNam)) {
            array_unshift($danhSachNam, $currentYear);
        }

        $lichSu = $baseQuery->orderBy('chamcong.thoi_gian_vao', 'desc')
            ->paginate(15)
            ->withQueryString();

        return response()
            ->view('chamcong.lich_su', compact(
                'lichSu',
                'thongKe',
                'isAdminOrHr',
                'thang',
                'nam',
                'danhSachNam'
            ))
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    /**
     * 7. Cập nhật giờ vào/ra thủ công (Chỉ Admin/HR được phép thực hiện).
     */
    public function capNhatChamCong(Request $request, $id)
    {
        $adminAccount = $this->getAuthenticatedAdminAccount();
        if (!$this->canManageFaceId($adminAccount)) {
            abort(403, 'Phiên xác thực Admin/HR đã hết hạn hoặc bạn không có quyền chỉnh sửa.');
        }

        $request->validate([
            'thoi_gian_vao' => 'required|date',
            'thoi_gian_ra'  => 'nullable|date|after_or_equal:thoi_gian_vao',
            'trang_thai'    => 'required|string|max:50',
        ], [
            'thoi_gian_ra.after_or_equal' => 'Thời gian ra phải sau hoặc bằng thời gian vào.',
        ]);

        DB::table('chamcong')->where('id', $id)->update([
            'thoi_gian_vao' => Carbon::parse($request->thoi_gian_vao),
            'thoi_gian_ra'  => $request->thoi_gian_ra ? Carbon::parse($request->thoi_gian_ra) : null,
            'trang_thai'    => $request->trang_thai,
            'updated_at'    => Carbon::now('Asia/Ho_Chi_Minh'),
        ]);

        return back()->with('success_message', 'Đã cập nhật bản ghi chấm công thành công!');
    }

    /**
     * 8. Xuất file Excel chuẩn (.xlsx) bằng OpenSpout (Giữ nguyên quyền & bộ lọc tháng/năm).
     */
    public function xuatExcel(Request $request)
    {
        $user = $this->getAuthenticatedAdminAccount();
        if (!$user) {
            return redirect()->route('chamcong.index')
                ->with('error', 'Phiên xác thực đã hết hạn!');
        }

        $built   = $this->buildAttendanceQuery($request, $user);
        $records = $built['query']->orderBy('chamcong.thoi_gian_vao', 'desc')->get();

        $suffixThang = ($built['thang'] && $built['thang'] !== 'all') ? '_T' . str_pad($built['thang'], 2, '0', STR_PAD_LEFT) : '';
        $suffixNam   = ($built['nam'] && $built['nam'] !== 'all') ? '_' . $built['nam'] : '';
        $fileName    = 'lich_su_cham_cong' . $suffixThang . $suffixNam . '_' . date('His') . '.xlsx';

        return response()->streamDownload(function () use ($records) {
            $writer = new Writer();
            $writer->openToFile('php://output');

            $headerStyle = (new Style())
                ->withFontBold(true)
                ->withFontColor(Color::WHITE)
                ->withBackgroundColor('1E40AF')
                ->withCellAlignment(CellAlignment::CENTER);

            $headerCells = array_map(fn($value) => Cell::fromValue($value, $headerStyle), [
                'STT',
                'Mã nhân viên',
                'Họ và tên',
                'Ngày chấm công',
                'Thời gian vào',
                'Thời gian ra',
                'Tổng thời gian làm',
                'Trạng thái',
            ]);

            $writer->addRow(new Row($headerCells));

            foreach ($records as $index => $row) {
                $vao = $row->thoi_gian_vao ? Carbon::parse($row->thoi_gian_vao) : null;
                $ra  = $row->thoi_gian_ra ? Carbon::parse($row->thoi_gian_ra) : null;

                $tongGio = 'Chưa Check-out';
                if ($vao && $ra) {
                    $tongPhut = $vao->diffInMinutes($ra);
                    $tongGio  = floor($tongPhut / 60) . ' giờ ' . ($tongPhut % 60) . ' phút';
                }

                $writer->addRow(Row::fromValues([
                    $index + 1,
                    $row->ma_nhan_vien,
                    $row->ho_ten,
                    $vao ? $vao->format('d/m/Y') : '---',
                    $vao ? $vao->format('H:i:s') : '---',
                    $ra ? $ra->format('H:i:s') : 'Đang làm việc',
                    $tongGio,
                    $row->trang_thai,
                ]));
            }

            $writer->close();
        }, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }
}
