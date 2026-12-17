{{--
    Giao diện Quản lý Phân quyền Tài khoản & Nhật ký Hệ thống dành cho Quản trị viên (Admin).
    Cho phép gán vai trò (RBAC), khóa/mở khóa tài khoản đăng nhập và tra cứu nhật ký kiểm toán.
--}}
@extends('layout.app')

@section('content')
<div class="max-w-[1440px] mx-auto p-space-lg flex flex-col gap-space-lg">

    {{-- Khối tiêu đề trang Quản lý Phân quyền --}}
    <div class="bg-surface-container-lowest p-space-lg rounded-2xl border border-outline-variant/30 shadow-xs flex flex-wrap items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-xl bg-primary-container text-on-primary flex items-center justify-center shadow-xs shrink-0">
                <span class="material-symbols-outlined text-[24px]">admin_panel_settings</span>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-primary font-label-sm text-label-sm uppercase tracking-wider font-bold">
                        Bảo mật &amp; Phân quyền RBAC
                    </span>
                </div>
                <h1 class="text-headline-lg font-headline-lg text-primary tracking-tight mt-0.5">
                    Quản lý Phân quyền Tài khoản
                </h1>
                <p class="text-body-sm font-body-sm text-outline">
                    Thiết lập vai trò nghiệp vụ và kiểm soát trạng thái kích hoạt tài khoản đăng nhập hệ thống.
                </p>
            </div>
        </div>

        <a href="{{ route('phe_duyet.index') }}"
            class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-primary-container hover:bg-primary text-on-primary font-label-md text-label-md font-bold shadow-xs transition-all">
            <span class="material-symbols-outlined text-[18px]">fact_check</span>
            <span>Trung tâm Phê duyệt Hồ sơ</span>
        </a>
    </div>

    {{-- Thông báo phản hồi --}}
    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-secondary-fixed/40 border border-secondary/30 text-on-secondary-fixed text-body-md font-semibold flex items-center justify-between gap-3">
            <div class="flex items-center gap-2.5">
                <span class="material-symbols-outlined text-secondary text-[20px]">check_circle</span>
                <span>{{ session('success_message') }}</span>
            </div>
            <button type="button" onclick="this.parentElement.remove()" class="text-outline hover:text-on-surface cursor-pointer">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-error-container/50 border border-error/30 text-on-error-container text-body-md space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    {{-- Khai báo form ẩn cho từng dòng tài khoản để chuẩn HTML5 --}}
    @foreach ($accounts as $acc)
        <form id="role-form-{{ $acc->id }}" action="{{ route('admin.roles.update', $acc->id) }}" method="POST" class="hidden">
            @csrf
            @method('PUT')
        </form>
    @endforeach

    {{-- Bảng danh sách tài khoản hệ thống --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-4 bg-surface-container-low border-b border-outline-variant/25 flex items-center justify-between">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">manage_accounts</span>
                <h2 class="font-title-sm text-title-sm font-bold text-on-surface">Danh sách tài khoản đăng nhập hệ thống</h2>
            </div>
            <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-primary font-label-sm text-label-sm font-bold">
                {{ $accounts->count() }} tài khoản
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-surface border-b border-outline-variant/25 text-outline font-label-sm text-label-sm uppercase tracking-wider">
                        <th class="py-3.5 px-4 font-semibold">Mã NV</th>
                        <th class="py-3.5 px-4 font-semibold">Tài khoản &amp; Nhân sự</th>
                        <th class="py-3.5 px-4 font-semibold">Đơn vị / Phòng ban</th>
                        <th class="py-3.5 px-4 font-semibold">Vai trò hệ thống</th>
                        <th class="py-3.5 px-4 font-semibold">Trạng thái TK</th>
                        <th class="py-3.5 px-4 font-semibold text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/15 text-body-md text-on-surface">
                    @foreach ($accounts as $acc)
                        @php $currentRole = optional($acc->vaiTros->first())->ma_vai_tro; @endphp
                        <tr class="hover:bg-surface-container-low/50 transition-colors">
                            <td class="py-3.5 px-4 font-data-mono text-data-mono font-bold text-primary">
                                <span class="px-2 py-0.5 rounded bg-surface-container-high">{{ $acc->ma_nhan_vien }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-data-mono text-label-md font-bold text-secondary">{{ $acc->ten_tai_khoan }}</div>
                                <div class="font-title-sm text-title-sm font-semibold text-on-surface">{{ optional($acc->nhanVien)->ho_va_ten }}</div>
                                <div class="text-label-sm text-outline">{{ optional($acc->nhanVien)->email }}</div>
                            </td>
                            <td class="py-3.5 px-4 text-on-surface-variant">
                                <div class="font-medium text-on-surface">{{ optional(optional($acc->nhanVien)->phongBan)->ten_phong_ban ?? 'Chưa phân phòng' }}</div>
                                <div class="text-label-sm text-outline">{{ optional(optional($acc->nhanVien)->chucVu)->ten_chuc_vu }}</div>
                            </td>
                            <td class="py-3.5 px-4">
                                <select name="ma_vai_tro" form="role-form-{{ $acc->id }}"
                                    class="w-full px-3 py-2 text-body-sm font-semibold border border-outline-variant/50 rounded-xl bg-surface-container-lowest focus:outline-none focus:border-primary cursor-pointer">
                                    @foreach ($vaiTros as $vt)
                                        <option value="{{ $vt->ma_vai_tro }}" @selected($currentRole === $vt->ma_vai_tro)>
                                            {{ $vt->ten_vai_tro }} ({{ $vt->ma_vai_tro }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-3.5 px-4">
                                <select name="trang_thai" form="role-form-{{ $acc->id }}"
                                    class="w-full px-3 py-2 text-body-sm font-semibold border border-outline-variant/50 rounded-xl bg-surface-container-lowest focus:outline-none focus:border-primary cursor-pointer">
                                    <option value="1" @selected((bool)$acc->trang_thai === true)>Đang hoạt động</option>
                                    <option value="0" @selected((bool)$acc->trang_thai === false)>Tạm khóa</option>
                                </select>
                            </td>
                            <td class="py-3.5 px-4 text-center">
                                <button type="submit" form="role-form-{{ $acc->id }}"
                                    class="inline-flex items-center gap-1 px-3.5 py-2 bg-primary-container hover:bg-primary text-on-primary text-label-sm font-label-sm font-bold rounded-xl shadow-2xs transition-all cursor-pointer">
                                    <span class="material-symbols-outlined text-[16px]">save</span>
                                    <span>Lưu thay đổi</span>
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Nhật ký hệ thống gần đây --}}
    <div class="bg-surface-container-lowest rounded-2xl border border-outline-variant/30 shadow-xs overflow-hidden">
        <div class="px-5 py-4 bg-surface-container-low border-b border-outline-variant/25 flex items-center gap-2">
            <span class="material-symbols-outlined text-secondary text-[20px]">policy</span>
            <h2 class="font-title-sm text-title-sm font-bold text-on-surface">Nhật ký kiểm toán hệ thống gần đây</h2>
        </div>

        <div class="divide-y divide-outline-variant/15">
            @forelse ($auditLogs as $log)
                <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-4 text-body-sm hover:bg-surface-container-low/40 transition-colors">
                    <div class="flex items-center gap-2.5 flex-wrap">
                        <span class="px-2.5 py-0.5 rounded-md bg-surface-container-high font-data-mono text-label-sm font-bold text-primary">
                            {{ $log->hanh_dong }}
                        </span>
                        <span class="text-on-surface">{{ $log->chi_tiet }}</span>
                    </div>
                    <div class="font-data-mono text-label-sm text-outline shrink-0">
                        {{ optional($log->created_at)->format('d/m/Y H:i:s') }}
                    </div>
                </div>
            @empty
                <div class="px-5 py-8 text-center text-body-sm text-outline">
                    Chưa có nhật ký hệ thống nào được ghi nhận.
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
