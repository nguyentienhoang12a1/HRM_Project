{{--
    Giao diện Thêm mới hồ sơ nhân viên (Chế độ toàn trang).
    Sử dụng chung thành phần 5 phân trang nghiệp vụ theo giao diện mẫu.
--}}
@extends('layout.app')

@push('styles')
    @vite('resources/css/pages/index.css')
@endpush

@section('content')
<div class="max-w-[1280px] mx-auto p-space-lg">
    <form action="{{ route('nhan_su.review_create') }}" method="POST"
        class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden flex flex-col">
        @csrf

        <div class="px-6 py-4 border-b border-outline-variant/20 bg-surface-container-lowest flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-11 h-11 rounded-xl bg-primary-container/10 border border-primary/20 flex items-center justify-center text-primary">
                    <span class="material-symbols-outlined text-[26px]">person_add</span>
                </div>
                <div>
                    <div class="flex items-center gap-2.5">
                        <h1 class="text-headline-md font-headline-md text-on-surface tracking-tight font-bold">Thêm mới hồ sơ nhân sự</h1>
                        <span class="px-2 py-0.5 rounded-full text-label-sm font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">LiHKn Core HCM</span>
                    </div>
                    <p class="text-body-sm text-outline mt-0.5">
                        Nhập đầy đủ thông tin theo từng nhóm nghiệp vụ. Hồ sơ sẽ được đối chiếu và chuyển sang trạng thái chờ phê duyệt.
                    </p>
                </div>
            </div>

            <a href="{{ route('nhan_su.index') }}"
                class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-surface border border-outline-variant/60 text-on-surface hover:bg-surface-container font-title-sm text-title-sm transition-colors">
                <span class="material-symbols-outlined text-[18px]">arrow_back</span>
                <span>Quay lại danh sách</span>
            </a>
        </div>

        @include('nhanvien._form_fields', ['nhanVien' => null, 'prefix' => 'page_add_'])

        <div class="px-6 py-4 border-t border-outline-variant/20 bg-surface-container-lowest flex items-center justify-end gap-3">
            <a href="{{ route('nhan_su.index') }}"
                class="px-4 py-2 rounded-lg border border-outline-variant/60 text-outline hover:text-on-surface hover:bg-surface-container font-title-sm transition-colors">
                Hủy bỏ
            </a>
            <button type="submit"
                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg bg-secondary hover:bg-primary text-on-secondary font-title-sm font-bold shadow-md hover:shadow-lg transition-all active:scale-95 cursor-pointer">
                <span class="material-symbols-outlined text-[19px]">check_circle</span>
                <span>Kiểm tra &amp; Xem lại hồ sơ</span>
            </button>
        </div>
    </form>
</div>
@endsection
