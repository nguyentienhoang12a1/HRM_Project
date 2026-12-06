@extends('layout.app')

@section('content')
<div class="max-w-[1100px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Hộp thư Thông báo</h1>
            <p class="text-sm text-outline">Theo dõi các thông báo phê duyệt hồ sơ, yêu cầu cập nhật và biến động nhân sự.</p>
        </div>
        <form action="{{ route('thong_bao.mark_all_read') }}" method="POST">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl bg-surface-container-lowest border border-outline-variant text-sm font-semibold text-on-surface hover:bg-surface-container cursor-pointer">
                Đánh dấu tất cả đã đọc
            </button>
        </form>
    </div>

    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/40 shadow-sm divide-y divide-outline-variant/30">
        @forelse($thongBaos as $item)
            <div class="p-4 flex items-start justify-between gap-4 {{ $item->da_doc ? 'opacity-75' : 'bg-blue-50/40' }}">
                <div class="space-y-1">
                    <div class="flex items-center gap-2">
                        @if(!$item->da_doc)
                            <span class="px-2 py-0.5 rounded-full bg-blue-600 text-white text-[11px] font-bold">Mới</span>
                        @endif
                        <span class="text-xs font-semibold text-outline uppercase">{{ $item->thongBao->loai_thong_bao ?? 'THONG_BAO' }}</span>
                        <span class="text-xs text-outline">• {{ optional($item->thongBao?->ngay_tao)->format('d/m/Y H:i') }}</span>
                    </div>
                    <h3 class="text-sm font-bold text-on-surface">{{ $item->thongBao->ten_thong_bao ?? 'Thông báo hệ thống' }}</h3>
                    <p class="text-sm text-on-surface-variant">{{ $item->thongBao->noi_dung ?? '' }}</p>
                </div>
                <form action="{{ route('thong_bao.mark_read', $item->id) }}" method="POST" class="shrink-0">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 rounded-lg bg-primary-container text-on-primary text-xs font-semibold hover:bg-primary cursor-pointer">
                        {{ $item->thongBao?->lien_ket ? 'Mở chi tiết' : 'Đánh dấu đã đọc' }}
                    </button>
                </form>
            </div>
        @empty
            <div class="p-10 text-center text-sm text-outline">Bạn chưa có thông báo nào.</div>
        @endforelse
    </div>

    <div>{{ $thongBaos->links() }}</div>
</div>
@endsection
