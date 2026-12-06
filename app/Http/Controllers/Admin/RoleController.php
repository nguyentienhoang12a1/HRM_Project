<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NhatKyHeThong;
use App\Models\TaiKhoan;
use App\Models\VaiTro;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Throwable;

class RoleController extends Controller
{
    public function index(): View
    {
        $accounts = TaiKhoan::with(['nhanVien.chucVu', 'nhanVien.phongBan', 'vaiTros'])
            ->orderBy('id', 'asc')
            ->get();
        $vaiTros = VaiTro::orderBy('ma_vai_tro', 'asc')->get();
        $auditLogs = NhatKyHeThong::with('taiKhoan.nhanVien')->latest('id')->take(20)->get();

        return view('admin.roles.index', compact('accounts', 'vaiTros', 'auditLogs'));
    }

    public function update(Request $request, int $id, AuditService $auditService): RedirectResponse
    {
        /** @var TaiKhoan $admin */
        $admin = TaiKhoan::with('vaiTros')->findOrFail(Auth::id());

        if (!$admin->isAdmin()) {
            return back()->withErrors(['role_error' => 'Từ chối truy cập: Bạn không có quyền quản lý phân quyền.']);
        }

        $validator = Validator::make($request->all(), [
            'ma_vai_tro' => ['required', 'string', 'exists:VaiTro,ma_vai_tro'],
            'trang_thai' => ['required', 'boolean'],
        ]);

        if ($validator->fails()) {
            return back()->withErrors(['role_error' => 'Dữ liệu vai trò hoặc trạng thái không hợp lệ.']);
        }

        DB::beginTransaction();
        try {
            $account = TaiKhoan::with('nhanVien')->findOrFail($id);
            $maVaiTro = $request->input('ma_vai_tro');
            $trangThai = (bool) $request->input('trang_thai');

            $account->update(['trang_thai' => $trangThai]);
            $account->vaiTros()->sync([$maVaiTro]);

            $vaiTro = VaiTro::find($maVaiTro);
            $auditService->log(
                'CAP_NHAT_PHAN_QUYEN',
                sprintf(
                    'Cập nhật tài khoản [%s - Mã NV: %s] -> Vai trò: %s | Trạng thái TK: %s',
                    $account->ten_tai_khoan,
                    $account->ma_nhan_vien,
                    optional($vaiTro)->ten_vai_tro ?? $maVaiTro,
                    $trangThai ? 'Hoạt động' : 'Khóa'
                ),
                $admin->id,
                $request->ip()
            );

            DB::commit();

            return back()->with('success_message', "Cập nhật phân quyền cho tài khoản [{$account->ten_tai_khoan}] thành công!");
        } catch (Throwable $e) {
            DB::rollBack();
            Log::error('Lỗi cập nhật phân quyền: ' . $e->getMessage());
            return back()->withErrors(['role_error' => 'Không thể lưu thay đổi. Vui lòng thử lại.']);
        }
    }
}
