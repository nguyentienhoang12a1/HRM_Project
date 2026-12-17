<?php

namespace App\Http\Controllers;

use App\Models\NguoiNhanThongBao;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Controller quản lý hộp thư thông báo nội bộ của người dùng đang đăng nhập.
 */
class ThongBaoController extends Controller
{
    /**
     * Hiển thị danh sách thông báo phân trang của nhân sự hiện tại.
     *
     * @return View
     */
    public function index(): View
    {
        $maNhanVien = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');

        $thongBaos = NguoiNhanThongBao::with('thongBao')
            ->where('ma_nhan_vien', $maNhanVien)
            ->orderByDesc('id')
            ->paginate(20);

        return view('thongbao.index', compact('thongBaos'));
    }

    /**
     * Đánh dấu một thông báo là đã đọc và tự động chuyển hướng tới đường dẫn đích (nếu có).
     *
     * @param  int  $id  ID bản ghi NguoiNhanThongBao
     * @return RedirectResponse
     */
    public function markRead(int $id): RedirectResponse
    {
        $maNhanVien = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');

        $record = NguoiNhanThongBao::with('thongBao')
            ->where('id', $id)
            ->where('ma_nhan_vien', $maNhanVien)
            ->firstOrFail();

        if (!$record->da_doc) {
            $record->update([
                'da_doc' => true,
                'ngay_doc' => now(),
            ]);
        }

        if ($record->thongBao?->lien_ket) {
            return redirect($record->thongBao->lien_ket);
        }

        return back()->with('success_message', 'Đã đánh dấu đã đọc thông báo.');
    }

    /**
     * Đánh dấu toàn bộ thông báo chưa đọc của người dùng thành đã đọc.
     *
     * @return RedirectResponse
     */
    public function markAllRead(): RedirectResponse
    {
        $maNhanVien = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');

        NguoiNhanThongBao::where('ma_nhan_vien', $maNhanVien)
            ->where('da_doc', false)
            ->update([
                'da_doc' => true,
                'ngay_doc' => now(),
            ]);

        return back()->with('success_message', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }
}
