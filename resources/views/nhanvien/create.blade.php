@extends('layout.app')

@section('content')
<div class="max-w-[1200px] mx-auto p-space-lg space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-on-surface">Thêm hồ sơ nhân viên mới (NS-011)</h1>
            <p class="text-sm text-outline">Nhập đầy đủ 8 nhóm thông tin nghiệp vụ. Hồ sơ sẽ được kiểm tra và gửi Admin phê duyệt trước khi ghi nhận chính thức.</p>
        </div>
        <a href="{{ route('nhan_su.index') }}" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-sm font-semibold text-slate-700 hover:bg-slate-50">
            &larr; Quay lại danh sách
        </a>
    </div>

    <form action="{{ route('nhan_su.review_create') }}" method="POST" class="space-y-6">
        @csrf
        @include('nhanvien._form_fields', ['nhanVien' => null])

        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="{{ route('nhan_su.index') }}" class="px-5 py-2.5 rounded-xl bg-white border border-slate-300 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                Hủy bỏ
            </a>
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl bg-primary-container hover:bg-primary text-on-primary text-sm font-bold shadow-sm cursor-pointer">
                <span class="material-symbols-outlined text-[19px]">preview</span>
                <span>Kiểm tra &amp; Xem lại hồ sơ</span>
            </button>
        </div>
    </form>
</div>
@endsection
