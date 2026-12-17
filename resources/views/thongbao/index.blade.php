{{--
    Giao diện Hộp thư Thông báo nội bộ.
    Hiển thị các thông báo gửi duyệt, kết quả phê duyệt hồ sơ và biến động nhân sự theo thời gian thực.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1160px] mx-auto p-space-lg flex flex-col gap-space-lg">

    {{-- Khối tiêu đề Hộp thư thông báo --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">notifications_active</span>
            </div>
            <div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight">
                    Hộp thư Thông báo
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Theo dõi các thông báo phê duyệt hồ sơ, yêu cầu cập nhật thông tin và biến động nhân sự.
                </p>
            </div>
        </div>

        <form action="{{ route('thong_bao.mark_all_read') }}" method="POST">
            @csrf
            <button type="submit"
                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-surface-container-lowest hover:bg-surface-container-low border border-outline-variant/40 text-on-surface font-label-md text-label-md font-semibold transition-colors cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">done_all</span>
                <span>Đánh dấu tất cả đã đọc</span>
            </button>
        </form>
    </div>

    {{-- Danh sách thông báo của người dùng --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs divide-y divide-outline-variant/20 overflow-hidden">
        @forelse($thongBaos as $item)
            <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 transition-colors {{ $item->da_doc ? 'opacity-80 hover:bg-surface-container-low/40' : 'bg-secondary-fixed/20 hover:bg-secondary-fixed/30' }}">
                <div class="flex items-start gap-3.5 min-w-0">
                    <div class="w-10 h-10 rounded-xl {{ $item->da_doc ? 'bg-surface-container text-outline' : 'bg-primary-container text-on-primary' }} flex items-center justify-center shrink-0 mt-0.5">
                        <span class="material-symbols-outlined text-[20px]">
                            {{ $item->da_doc ? 'drafts' : 'mark_email_unread' }}
                        </span>
                    </div>
                    <div class="space-y-1 min-w-0">
                        <div class="flex items-center gap-2 flex-wrap">
                            @if(!$item->da_doc)
                                <span class="px-2 py-0.5 rounded-full bg-secondary text-on-secondary text-label-sm font-label-sm font-bold">
                                    Mới
                                </span>
                            @endif
                            <span class="text-label-sm font-label-sm font-bold text-outline uppercase tracking-wider">
                                {{ $item->thongBao->loai_thong_bao ?? 'THONG_BAO' }}
                            </span>
                            <span class="text-label-sm text-outline font-data-mono">
                                • {{ optional($item->thongBao?->ngay_tao)->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        <h3 class="font-title-sm text-title-sm font-bold text-on-surface">
                            {{ $item->thongBao->ten_thong_bao ?? 'Thông báo hệ thống' }}
                        </h3>
                        <p class="text-body-md text-on-surface-variant leading-relaxed">
                            {{ $item->thongBao->noi_dung ?? '' }}
                        </p>
                    </div>
                </div>

                <form action="{{ route('thong_bao.mark_read', $item->id) }}" method="POST" class="shrink-0 self-end sm:self-center">
                    @csrf
                    <button type="submit"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-primary-container hover:bg-primary text-on-primary text-label-sm font-label-sm font-bold shadow-2xs transition-all cursor-pointer">
                        <span>{{ $item->thongBao?->lien_ket ? 'Mở chi tiết' : 'Đánh dấu đã đọc' }}</span>
                        <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                    </button>
                </form>
            </div>
        @empty
            <div class="py-12 px-6 text-center">
                <span class="material-symbols-outlined text-[40px] text-outline/50">notifications_off</span>
                <p class="text-title-sm font-bold text-on-surface mt-2">Chưa có thông báo mới</p>
                <p class="text-body-sm text-outline mt-1">Hộp thư thông báo của bạn hiện đang trống.</p>
            </div>
        @endforelse
    </div>

    @if($thongBaos->hasPages())
        <div>{{ $thongBaos->links() }}</div>
    @endif
</div>
@endsection
