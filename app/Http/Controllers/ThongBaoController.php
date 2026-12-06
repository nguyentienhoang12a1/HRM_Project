<?php

namespace App\Http\Controllers;

use App\Models\NguoiNhanThongBao;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ThongBaoController extends Controller
{
    public function index(): View
    {
        $maNhanVien = Auth::user()?->ma_nhan_vien ?? session('ma_nhan_vien');

        $thongBaos = NguoiNhanThongBao::with('thongBao')
            ->where('ma_nhan_vien', $maNhanVien)
            ->orderByDesc('id')
            ->paginate(20);

        return view('thongbao.index', compact('thongBaos'));
    }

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
