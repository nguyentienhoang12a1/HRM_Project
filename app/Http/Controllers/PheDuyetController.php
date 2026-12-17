<?php

namespace App\Http\Controllers;

use App\Models\BoPhan;
use App\Models\ChucVu;
use App\Models\DonVi;
use App\Models\HoSoChoPheDuyet;
use App\Models\PhongBan;
use App\Models\ViTriCongViec;
use App\Models\YeuCauCapNhatNhanVien;
use App\Services\CatalogService;
use App\Services\EmployeeProfileService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Throwable;

/**
 * Controller Trung tâm Phê duyệt Hồ sơ Nhân sự dành riêng cho Quản trị viên (Admin).
 *
 * Thực thi nguyên tắc phân tách nhiệm vụ: Admin tiếp nhận các hồ sơ nhân viên mới
 * và yêu cầu cập nhật thông tin từ bộ phận Nhân sự / Cán bộ nhân viên để phê duyệt hoặc từ chối.
 */
class PheDuyetController extends Controller
{
    /**
     * Khởi tạo controller với dịch vụ nghiệp vụ hồ sơ nhân sự.
     */
    public function __construct(
        private readonly EmployeeProfileService $profileService
    ) {}

    /**
     * NS-018: Danh sách hồ sơ nhân viên mới & yêu cầu cập nhật chờ Admin phê duyệt.
     */
    public function index(Request $request): View
    {
        $statusFilter = $request->input('trang_thai', 'CHO_PHE_DUYET');

        $hoSoQuery = HoSoChoPheDuyet::with(['nguoiTao.nhanVien', 'nguoiDuyet.nhanVien'])->orderByDesc('id');
        $yeuCauQuery = YeuCauCapNhatNhanVien::with(['nhanVien', 'nguoiTao.nhanVien', 'nguoiDuyet.nhanVien'])->orderByDesc('id');

        if ($statusFilter !== 'ALL') {
            $hoSoQuery->where('trang_thai', $statusFilter);
            $yeuCauQuery->where('trang_thai', $statusFilter);
        }

        $hoSoMois = $hoSoQuery->paginate(10, ['*'], 'hoso_page')->withQueryString();
        $yeuCauCapNhats = $yeuCauQuery->paginate(10, ['*'], 'update_page')->withQueryString();

        $counts = [
            'ho_so_cho_duyet' => HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET)->count(),
            'cap_nhat_cho_duyet' => YeuCauCapNhatNhanVien::where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)->count(),
            'da_duyet' => HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_DA_DUYET)->count()
                + YeuCauCapNhatNhanVien::where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_DA_DUYET)->count(),
            'bi_tu_choi' => HoSoChoPheDuyet::where('trang_thai', HoSoChoPheDuyet::TRANG_THAI_BI_TU_CHOI)->count()
                + YeuCauCapNhatNhanVien::where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_BI_TU_CHOI)->count(),
        ];

        return view('pheduyet.index', compact('hoSoMois', 'yeuCauCapNhats', 'statusFilter', 'counts'));
    }

    /**
     * NS-018 / NS-011: Xem chi tiết hồ sơ nhân viên mới chờ duyệt.
     */
    public function showNewEmployee(int $id): View
    {
        $hoSo = HoSoChoPheDuyet::with(['nguoiTao.nhanVien', 'nguoiDuyet.nhanVien'])->findOrFail($id);
        $data = $hoSo->du_lieu_ho_so ?? [];
        $fieldLabels = $this->profileService->fieldLabels();

        $meta = [
            'don_vi' => DonVi::where('ma_don_vi', $data['ma_don_vi'] ?? '')->value('ten_don_vi'),
            'phong_ban' => PhongBan::where('ma_phong_ban', $data['ma_phong_ban'] ?? '')->value('ten_phong_ban'),
            'bo_phan' => BoPhan::where('ma_bo_phan', $data['ma_bo_phan'] ?? '')->value('ten_bo_phan'),
            'chuc_vu' => ChucVu::where('ma_chuc_vu', $data['ma_chuc_vu'] ?? '')->value('ten_chuc_vu'),
            'vi_tri' => ViTriCongViec::where('ma_vi_tri_cong_viec', $data['ma_vi_tri_cong_viec'] ?? '')->value('ten_vi_tri_cong_viec'),
            'loai_lao_dong' => CatalogService::loaiLaoDongOptions()[$data['ma_loai_lao_dong'] ?? ''] ?? ($data['ma_loai_lao_dong'] ?? ''),
            'trinh_do_van_hoa' => CatalogService::trinhDoVanHoaOptions()[$data['ma_trinh_do_van_hoa'] ?? ''] ?? ($data['ma_trinh_do_van_hoa'] ?? ''),
            'ngan_hang' => CatalogService::nganHangOptions()[$data['ma_ngan_hang'] ?? ''] ?? ($data['ma_ngan_hang'] ?? ''),
        ];

        return view('pheduyet.show_new', compact('hoSo', 'data', 'meta', 'fieldLabels'));
    }

    /**
     * Phê duyệt hồ sơ nhân viên mới: ghi vào bảng NhanVien chính thức, tạo tài khoản và gửi thông báo.
     *
     * @param  int  $id  ID bản ghi HoSoChoPheDuyet
     * @return RedirectResponse
     */
    public function approveNewEmployee(int $id): RedirectResponse
    {
        $hoSo = HoSoChoPheDuyet::findOrFail($id);
        if ($hoSo->trang_thai !== HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET) {
            return back()->withErrors(['approval_error' => 'Hồ sơ này đã được xử lý trước đó.']);
        }

        try {
            $nv = $this->profileService->approveNewEmployee($hoSo, (int) Auth::id());
            return redirect()
                ->route('phe_duyet.index')
                ->with('success_message', "Đã phê duyệt hồ sơ nhân viên [{$nv->ma_nhan_vien} - {$nv->ho_va_ten}] và cấp tài khoản đăng nhập thành công.");
        } catch (Throwable $e) {
            Log::error('Lỗi phê duyệt hồ sơ mới: ' . $e->getMessage());
            return back()->withErrors(['approval_error' => 'Không thể phê duyệt hồ sơ: ' . $e->getMessage()]);
        }
    }

    /**
     * Từ chối hồ sơ nhân viên mới kèm lý do bắt buộc và phản hồi thông báo cho người tạo hồ sơ.
     *
     * @param  Request  $request
     * @param  int      $id       ID bản ghi HoSoChoPheDuyet
     * @return RedirectResponse
     */
    public function rejectNewEmployee(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'ly_do_tu_choi' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'ly_do_tu_choi.required' => 'Vui lòng nhập lý do từ chối phê duyệt.',
            'ly_do_tu_choi.min' => 'Lý do từ chối phải có ít nhất 3 ký tự.',
        ]);

        $hoSo = HoSoChoPheDuyet::findOrFail($id);
        if ($hoSo->trang_thai !== HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET) {
            return back()->withErrors(['approval_error' => 'Hồ sơ này đã được xử lý trước đó.']);
        }

        $this->profileService->rejectNewEmployee($hoSo, (int) Auth::id(), trim((string) $request->input('ly_do_tu_choi')));

        return redirect()
            ->route('phe_duyet.index')
            ->with('success_message', "Đã từ chối hồ sơ [{$hoSo->ma_nhan_vien}] và gửi thông báo cho HR.");
    }

    /**
     * NS-018 / NS-014: Xem bảng đối chiếu dữ liệu trước/sau của yêu cầu cập nhật.
     */
    public function showUpdateRequest(int $id): View
    {
        $yeuCau = YeuCauCapNhatNhanVien::with(['nhanVien', 'nguoiTao.nhanVien', 'nguoiDuyet.nhanVien'])
            ->findOrFail($id);

        return view('pheduyet.show_update', compact('yeuCau'));
    }

    /**
     * Phê duyệt yêu cầu cập nhật hồ sơ: áp dụng dữ liệu mới, lưu vết lịch sử thay đổi và gửi thông báo.
     *
     * @param  int  $id  ID bản ghi YeuCauCapNhatNhanVien
     * @return RedirectResponse
     */
    public function approveUpdateRequest(int $id): RedirectResponse
    {
        $yeuCau = YeuCauCapNhatNhanVien::findOrFail($id);
        if ($yeuCau->trang_thai !== YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET) {
            return back()->withErrors(['approval_error' => 'Yêu cầu cập nhật này đã được xử lý trước đó.']);
        }

        try {
            $nv = $this->profileService->approveUpdateRequest($yeuCau, (int) Auth::id());
            return redirect()
                ->route('phe_duyet.index')
                ->with('success_message', "Đã phê duyệt yêu cầu cập nhật hồ sơ [{$nv->ma_nhan_vien} - {$nv->ho_va_ten}] và lưu lịch sử thay đổi.");
        } catch (Throwable $e) {
            Log::error('Lỗi phê duyệt yêu cầu cập nhật: ' . $e->getMessage());
            return back()->withErrors(['approval_error' => 'Không thể phê duyệt yêu cầu cập nhật: ' . $e->getMessage()]);
        }
    }

    /**
     * Từ chối yêu cầu cập nhật thông tin nhân viên, giữ nguyên hồ sơ hiện tại và thông báo lý do.
     *
     * @param  Request  $request
     * @param  int      $id       ID bản ghi YeuCauCapNhatNhanVien
     * @return RedirectResponse
     */
    public function rejectUpdateRequest(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'ly_do_tu_choi' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'ly_do_tu_choi.required' => 'Vui lòng nhập lý do từ chối cập nhật.',
            'ly_do_tu_choi.min' => 'Lý do từ chối phải có ít nhất 3 ký tự.',
        ]);

        $yeuCau = YeuCauCapNhatNhanVien::findOrFail($id);
        if ($yeuCau->trang_thai !== YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET) {
            return back()->withErrors(['approval_error' => 'Yêu cầu cập nhật này đã được xử lý trước đó.']);
        }

        $this->profileService->rejectUpdateRequest($yeuCau, (int) Auth::id(), trim((string) $request->input('ly_do_tu_choi')));

        return redirect()
            ->route('phe_duyet.index')
            ->with('success_message', "Đã từ chối yêu cầu cập nhật #{$yeuCau->id} ({$yeuCau->ma_nhan_vien}) và giữ nguyên dữ liệu cũ.");
    }
}
