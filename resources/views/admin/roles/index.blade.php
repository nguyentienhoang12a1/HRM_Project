@extends('layout.app')

@section('content')
<div class="p-6 max-w-7xl mx-auto space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Quản lý Phân quyền Tài khoản</h1>
            <p class="text-sm text-slate-500">Phân công vai trò và trạng thái hoạt động tài khoản đăng nhập hệ thống.</p>
        </div>
        <a href="{{ route('phe_duyet.index') }}" class="px-4 py-2 text-sm font-semibold text-white bg-primary-container rounded-xl hover:bg-primary transition">
            Hàng đợi Phê duyệt Hồ sơ
        </a>
    </div>

    @if (session('success_message'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm font-medium">
            {{ session('success_message') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-600 text-sm space-y-1">
            @foreach ($errors->all() as $error)
                <div>• {{ $error }}</div>
            @endforeach
        </div>
    @endif

    @foreach ($accounts as $acc)
        <form id="role-form-{{ $acc->id }}" action="{{ route('admin.roles.update', $acc->id) }}" method="POST">
            @csrf
            @method('PUT')
        </form>
    @endforeach

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600 font-semibold">
                        <th class="py-3 px-4">Mã NV</th>
                        <th class="py-3 px-4">Tài khoản &amp; Nhân viên</th>
                        <th class="py-3 px-4">Đơn vị / Phòng ban</th>
                        <th class="py-3 px-4">Vai trò hệ thống</th>
                        <th class="py-3 px-4">Trạng thái TK</th>
                        <th class="py-3 px-4 text-center">Thao tác</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @foreach ($accounts as $acc)
                        @php $currentRole = optional($acc->vaiTros->first())->ma_vai_tro; @endphp
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3 px-4 font-bold text-slate-700">{{ $acc->ma_nhan_vien }}</td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-blue-600">{{ $acc->ten_tai_khoan }}</div>
                                <div class="text-slate-800">{{ optional($acc->nhanVien)->ho_va_ten }}</div>
                                <div class="text-xs text-slate-400">{{ optional($acc->nhanVien)->email }}</div>
                            </td>
                            <td class="py-3 px-4 text-slate-600">
                                <div>{{ optional(optional($acc->nhanVien)->phongBan)->ten_phong_ban ?? 'Chưa phân phòng' }}</div>
                                <div class="text-xs text-slate-400">{{ optional(optional($acc->nhanVien)->chucVu)->ten_chuc_vu }}</div>
                            </td>
                            <td class="py-3 px-4">
                                <select name="ma_vai_tro" form="role-form-{{ $acc->id }}" class="w-full px-2.5 py-1.5 text-sm border border-slate-300 rounded-lg">
                                    @foreach ($vaiTros as $vt)
                                        <option value="{{ $vt->ma_vai_tro }}" @selected($currentRole === $vt->ma_vai_tro)>
                                            {{ $vt->ten_vai_tro }} ({{ $vt->ma_vai_tro }})
                                        </option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-3 px-4">
                                <select name="trang_thai" form="role-form-{{ $acc->id }}" class="w-full px-2.5 py-1.5 text-sm border border-slate-300 rounded-lg">
                                    <option value="1" @selected((bool)$acc->trang_thai === true)>Đang hoạt động</option>
                                    <option value="0" @selected((bool)$acc->trang_thai === false)>Tạm khóa</option>
                                </select>
                            </td>
                            <td class="py-3 px-4 text-center">
                                <button type="submit" form="role-form-{{ $acc->id }}"
                                        class="px-3.5 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold rounded-lg transition cursor-pointer">
                                    Lưu thay đổi
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="px-5 py-3.5 bg-slate-50 border-b border-slate-200 font-bold text-slate-700 text-sm">
            Nhật ký hệ thống gần đây
        </div>
        <div class="divide-y divide-slate-100">
            @forelse ($auditLogs as $log)
                <div class="px-5 py-3 flex items-center justify-between gap-4 text-xs">
                    <div>
                        <span class="px-2 py-0.5 rounded bg-slate-100 font-semibold text-slate-700 mr-2">{{ $log->hanh_dong }}</span>
                        <span class="text-slate-700">{{ $log->chi_tiet }}</span>
                    </div>
                    <div class="text-slate-400 shrink-0">
                        {{ optional($log->created_at)->format('d/m/Y H:i:s') }}
                    </div>
                </div>
            @empty
                <div class="px-5 py-6 text-center text-xs text-slate-500">Chưa có nhật ký hệ thống.</div>
            @endforelse
        </div>
    </div>
</div>
@endsection
