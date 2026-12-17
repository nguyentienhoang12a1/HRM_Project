{{--
    Giao diện Cập nhật thông tin hồ sơ nhân viên.
    Sử dụng thiết kế 5 phân trang nghiệp vụ chuẩn và khóa các trường định danh tự động.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index.css')
@endpush

@section('content')
<div class="max-w-[1280px] mx-auto p-space-lg space-y-5">
    @if ($pendingUpdate)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-300 text-amber-800 text-body-sm flex items-start gap-3">
            <span class="material-symbols-outlined text-[22px]">hourglass_top</span>
            <div>
                <div class="font-bold">Hồ sơ đang có yêu cầu cập nhật #{{ $pendingUpdate->id }} chờ Quản trị viên phê duyệt</div>
                <p class="mt-0.5">
                    Yêu cầu được gửi lúc {{ optional($pendingUpdate->ngay_tao)->format('d/m/Y H:i') }}. Vui lòng đợi Quản trị viên xử lý trước khi tạo yêu cầu cập nhật mới.
                </p>
            </div>
        </div>
    @endif

    <form action="{{ route('nhan_su.review_update', $nhanVien->ma_nhan_vien) }}" method="POST"
        class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden flex flex-col">
        @csrf

        <div class="px-6 py-4 border-b border-outline-variant/20 bg-surface-container-lowest flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-primary-container/10 border border-primary/20 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[26px]">edit_square</span>
                </div>
                <div>
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <h1 class="text-headline-md font-headline-md text-on-surface tracking-tight font-bold">Cập nhật hồ sơ nhân sự</h1>
                        <span class="px-2.5 py-0.5 rounded-full text-label-sm font-bold bg-secondary-fixed text-primary">
                            {{ $nhanVien->ma_nhan_vien }} — {{ $nhanVien->ho_va_ten }}
                        </span>
                    </div>
                    <p class="text-body-sm text-outline mt-0.5">
                        Chỉnh sửa thông tin thay đổi. Hệ thống sẽ đối chiếu trước và sau cập nhật trước khi gửi Quản trị viên phê duyệt.
                    </p>
                </div>
            </div>

            <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]) }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface border border-outline-variant/60 text-on-surface hover:bg-surface-container font-title-sm text-title-sm transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Quay lại hồ sơ</span>
            </a>
        </div>

        @include('nhanvien._form_fields', ['nhanVien' => $nhanVien, 'prefix' => 'page_edit_'])

        <div class="px-6 py-4 border-t border-outline-variant/20 bg-surface-container-lowest flex items-center justify-end gap-3">
            <a href="{{ route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]) }}"
                class="px-4 py-2 rounded-lg border border-outline-variant/60 text-outline hover:text-on-surface hover:bg-surface-container font-title-sm transition-colors">
                Hủy bỏ
            </a>
            <button type="submit" {{ $pendingUpdate ? 'disabled' : '' }}
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg {{ $pendingUpdate ? 'bg-surface-container text-outline cursor-not-allowed' : 'bg-secondary hover:bg-primary text-on-secondary cursor-pointer' }} font-title-sm font-bold shadow-md transition-all">
                <span class="material-symbols-outlined text-[19px]">compare_arrows</span>
                <span>Đối chiếu thay đổi</span>
            </button>
        </div>
    </form>
</div>
@endsection
