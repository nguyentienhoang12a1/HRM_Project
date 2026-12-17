<?php

namespace Tests\Feature;

use App\Models\HoSoChoPheDuyet;
use App\Models\LichSuThayDoiNhanVien;
use App\Models\NguoiNhanThongBao;
use App\Models\NhanVien;
use App\Models\NhatKyHeThong;
use App\Models\PhongBan;
use App\Models\TaiKhoan;
use App\Models\YeuCauCapNhatNhanVien;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Bộ kiểm thử tích hợp (Feature Test) xác minh toàn bộ ma trận phân quyền RBAC,
 * quy trình thêm mới/cập nhật nhân sự có phê duyệt 2 bước và quản trị phòng ban.
 */
class HrmWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function userWithUsername(string $username): TaiKhoan
    {
        return TaiKhoan::with(['nhanVien', 'vaiTros.chucNangs'])
            ->where('ten_tai_khoan', $username)
            ->firstOrFail();
    }

    private function validNewEmployeePayload(array $overrides = []): array
    {
        return array_merge([
            'stt' => 99,
            'ma_nhan_vien' => 'VNPT0099',
            'ho_va_ten' => 'Nguyễn Văn Kiểm Thử',
            'gioi_tinh' => 'Nam',
            'ma_don_vi' => 'DV_VNPT_IT',
            'ma_phong_ban' => 'PB_GiaiPhap1',
            'ma_bo_phan' => 'BP_PhatTrienPhanMem',
            'ma_chuc_vu' => 'CV_NhanVien',
            'chuc_danh_dam_nhiem' => 'Kỹ sư Phần mềm',
            'ma_vi_tri_cong_viec' => 'VT_KySuLapTrinh',
            'so_di_dong' => '0989999099',
            'ngay_vao_lam_viec' => '2025-01-15',
            'ngay_canh_bao' => '2026-01-15',
            'trang_thai_nhan_vien' => 'Đang làm việc',

            'ho' => 'Nguyễn',
            'ten' => 'Văn Kiểm Thử',
            'ngay_sinh' => '1996-05-20',
            'noi_sinh' => 'Hà Nội',
            'que_quan' => 'Hà Nội',
            'tinh_trang_hon_nhan' => 'Độc thân',
            'ma_dan_toc' => 'Kinh',
            'ma_ton_giao' => 'Không',
            'la_dang_vien' => '0',
            'la_doan_vien' => '1',
            'da_tham_gia_quan_doi' => '0',
            'la_thuong_binh' => '0',
            'gia_dinh_liet_sy' => '0',
            'thanh_phan_gia_dinh' => 'Công chức',
            'thanh_phan_ban_than' => 'Nhân viên',

            'hktt_tinh_tp' => 'Hà Nội',
            'hktt_phuong_xa' => 'Phường Cầu Giấy',
            'hktt_dia_chi' => 'Số 10 Xuân Thủy',
            'noi_o_tinh_tp' => 'Hà Nội',
            'noi_o_phuong_xa' => 'Phường Dịch Vọng',
            'noi_o_dia_chi' => 'Số 20 Trần Thái Tông',
            'so_dien_thoai_co_quan' => '02438889999',
            'email' => 'kiemthu.vnpt0099@vnpt.vn',
            'lien_he_khan_1_ten' => 'Nguyễn Văn Bố',
            'lien_he_khan_1_dien_thoai' => '0912345678',
            'lien_he_khan_1_quan_he' => 'Bố/Mẹ',
            'lien_he_khan_1_dia_chi' => 'Hà Nội',

            'so_cccd' => '001096009999',
            'ngay_cap_cccd' => '2022-04-10',
            'noi_cap_cccd' => 'Cục Cảnh sát QLHC về TTXH',

            'noi_lam_viec' => 'Trụ sở chính VNPT Hà Nội',
            'ma_loai_lao_dong' => 'ChinhThuc',
            'ngay_vao_cong_ty' => '2025-01-15',
            'ngay_vao_chinh_thuc' => '2025-03-15',
            'ngay_thoi_viec' => '',

            'ma_trinh_do_van_hoa' => 'DaiHoc',
            'bang_cap' => 'Kỹ sư CNTT',
            'chuyen_nganh' => 'Kỹ thuật phần mềm',
            'truong_tot_nghiep' => 'ĐH Bách Khoa Hà Nội',
            'hinh_thuc_dao_tao' => 'Chính quy',

            'so_tai_khoan_ngan_hang' => '102938475601',
            'chu_tai_khoan' => 'NGUYEN VAN KIEM THU',
            'ma_ngan_hang' => 'VCB',
            'ma_so_thue' => '8100009999',

            'so_so_lao_dong' => 'SLD009999',
            'ngay_cap_so_lao_dong' => '2025-01-15',
            'noi_cap_so_lao_dong' => 'Hà Nội',
            'tham_gia_bhxh' => '1',
            'ngay_tham_gia_bhxh' => '2025-03-15',
            'tham_gia_bhtn' => '1',
            'ngay_tham_gia_bhtn' => '2025-03-15',
            'tham_gia_bhyt' => '1',
            'ngay_tham_gia_bhyt' => '2025-03-15',
            'chieu_cao' => '172',
            'can_nang' => '68',
            'thong_tin_khac' => 'Nhân sự mới',
        ], $overrides);
    }

    public function test_permission_matrix_enforced_strictly_for_all_roles(): void
    {
        $admin = $this->userWithUsername('hoangadmin@vnpt.vn');
        $hr = $this->userWithUsername('hoanghr@vnpt.vn');
        $giamDoc = $this->userWithUsername('hoanggiamdoc@vnpt.vn');
        $truongPhongTongHop = $this->userWithUsername('hoangtruongphong@vnpt.vn');
        $nhanVien = $this->userWithUsername('hoangnhanvien@vnpt.vn');

        // Admin: ONLY NS_018, NO view/edit on employees or departments
        $this->actingAs($admin)->get(route('phe_duyet.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.roles.index'))->assertOk();
        $this->actingAs($admin)->get(route('nhan_su.index'))->assertForbidden();
        $this->actingAs($admin)->get(route('nhan_su.create'))->assertForbidden();
        $this->actingAs($admin)->get(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0005']))->assertForbidden();
        $this->actingAs($admin)->get(route('nhan_su.edit', 'VNPT0005'))->assertForbidden();
        $this->actingAs($admin)->get(route('phong_ban.index'))->assertForbidden();

        // HR: full access to NS_011..017, 019, 021..025, forbidden on NS_018
        $this->actingAs($hr)->get(route('nhan_su.index'))->assertOk();
        $this->actingAs($hr)->get(route('nhan_su.create'))->assertOk();
        $this->actingAs($hr)->get(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0005']))->assertOk();
        $this->actingAs($hr)->get(route('nhan_su.edit', 'VNPT0005'))->assertOk();
        $this->actingAs($hr)->get(route('nhan_su.history', 'VNPT0005'))->assertOk();
        $this->actingAs($hr)->get(route('phong_ban.index'))->assertOk();
        $this->actingAs($hr)->get(route('phong_ban.org_chart'))->assertOk();
        $this->actingAs($hr)->get(route('phe_duyet.index'))->assertForbidden();

        // Giám đốc: view all, update ONLY self (PV_CaNhan), forbidden on create/deactivate/approve/assign head
        $this->actingAs($giamDoc)->get(route('nhan_su.index'))->assertOk();
        $this->actingAs($giamDoc)->get(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0010']))->assertOk();
        $this->actingAs($giamDoc)->get(route('nhan_su.edit', $giamDoc->ma_nhan_vien))->assertOk();
        $this->actingAs($giamDoc)->get(route('nhan_su.edit', 'VNPT0005'))->assertForbidden();
        $this->actingAs($giamDoc)->get(route('nhan_su.create'))->assertForbidden();
        $this->actingAs($giamDoc)->get(route('phe_duyet.index'))->assertForbidden();
        $this->actingAs($giamDoc)->post(route('phong_ban.bo_nhiem_truong_phong', 'PB_TongHop'), ['ma_nhan_vien' => 'VNPT0005'])->assertForbidden();

        // Trưởng phòng (PB_TongHop): scoped to PB_TongHop for employees & department details/members
        $this->actingAs($truongPhongTongHop)->get(route('nhan_su.index'))->assertOk();
        $this->actingAs($truongPhongTongHop)->get(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0005']))->assertOk(); // Same dept PB_TongHop
        $this->actingAs($truongPhongTongHop)->get(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0010']))->assertForbidden(); // PB_KinhDoanh
        $this->actingAs($truongPhongTongHop)->get(route('phong_ban.index'))->assertOk();
        $this->actingAs($truongPhongTongHop)->get(route('phong_ban.org_chart'))->assertOk();
        $this->actingAs($truongPhongTongHop)->get(route('phong_ban.index_show', 'PB_TongHop'))->assertOk();
        $this->actingAs($truongPhongTongHop)->get(route('phong_ban.index_show', 'PB_KinhDoanh'))->assertForbidden();
        $this->actingAs($truongPhongTongHop)->get(route('phong_ban.nhan_vien', 'PB_TongHop'))->assertOk();
        $this->actingAs($truongPhongTongHop)->get(route('phong_ban.nhan_vien', 'PB_KinhDoanh'))->assertForbidden();

        // Nhân viên: ONLY own detail & own update request
        $this->actingAs($nhanVien)->get(route('nhan_su.index'))->assertForbidden();
        $this->actingAs($nhanVien)->get(route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien]))->assertOk();
        $this->actingAs($nhanVien)->get(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0001']))->assertForbidden();
        $this->actingAs($nhanVien)->get(route('nhan_su.edit', $nhanVien->ma_nhan_vien))->assertOk();
        $this->actingAs($nhanVien)->get(route('nhan_su.edit', 'VNPT0001'))->assertForbidden();
        $this->actingAs($nhanVien)->get(route('phong_ban.index'))->assertForbidden();
    }

    public function test_ns011_and_ns018_create_review_approve_and_reject_new_employee(): void
    {
        $hr = $this->userWithUsername('hoanghr@vnpt.vn');
        $admin = $this->userWithUsername('hoangadmin@vnpt.vn');

        // Validation E2/E6: wrong code format, invalid hierarchy, ward not in province, missing insurance date
        $badPayload = $this->validNewEmployeePayload([
            'ma_nhan_vien' => 'BADCODE',
            'ma_bo_phan' => 'BP_NhanSu', // belongs to PB_TongHop, not PB_GiaiPhap1
            'hktt_phuong_xa' => 'Phường Bến Nghé', // belongs to HCM, not Hà Nội
            'ngay_tham_gia_bhxh' => '',
        ]);
        $this->actingAs($hr)
            ->post(route('nhan_su.review_create'), $badPayload)
            ->assertSessionHasErrors(['ma_nhan_vien', 'ma_bo_phan', 'hktt_phuong_xa', 'ngay_tham_gia_bhxh']);

        // Valid review -> store pending
        $goodPayload = $this->validNewEmployeePayload();
        $this->actingAs($hr)
            ->post(route('nhan_su.review_create'), $goodPayload)
            ->assertOk()
            ->assertSee('VNPT0099');

        $this->actingAs($hr)
            ->post(route('nhan_su.store'), ['from_review' => 1])
            ->assertRedirect(route('nhan_su.pending'));

        $this->assertDatabaseHas('HoSoChoPheDuyet', [
            'ma_nhan_vien' => 'VNPT0099',
            'trang_thai' => HoSoChoPheDuyet::TRANG_THAI_CHO_DUYET,
        ]);
        $this->assertDatabaseMissing('NhanVien', ['ma_nhan_vien' => 'VNPT0099']);
        $this->assertDatabaseHas('NhatKyHeThong', ['hanh_dong' => 'TAO_HO_SO_CHO_DUYET']);
        $this->assertTrue(NguoiNhanThongBao::where('ma_nhan_vien', $admin->ma_nhan_vien)->exists());

        $hoSo = HoSoChoPheDuyet::where('ma_nhan_vien', 'VNPT0099')->firstOrFail();

        // Admin approves -> creates NhanVien, TaiKhoan, LichSu, Notif to HR
        $this->actingAs($admin)
            ->post(route('phe_duyet.ho_so.approve', $hoSo->id))
            ->assertRedirect(route('phe_duyet.index'));

        $this->assertDatabaseHas('NhanVien', [
            'ma_nhan_vien' => 'VNPT0099',
            'ho_va_ten' => 'Nguyễn Văn Kiểm Thử',
            'trang_thai_phe_duyet' => 1,
        ]);
        $this->assertDatabaseHas('TaiKhoan', ['ma_nhan_vien' => 'VNPT0099']);
        $this->assertDatabaseHas('HoSoChoPheDuyet', [
            'id' => $hoSo->id,
            'trang_thai' => HoSoChoPheDuyet::TRANG_THAI_DA_DUYET,
        ]);
        $this->assertDatabaseHas('LichSuThayDoiNhanVien', [
            'ma_nhan_vien' => 'VNPT0099',
            'loai_thay_doi' => 'TAO_MOI',
        ]);

        // Second dossier rejected by Admin (E9)
        $rejectPayload = $this->validNewEmployeePayload([
            'stt' => 100,
            'ma_nhan_vien' => 'VNPT0100',
            'email' => 'kiemthu.vnpt0100@vnpt.vn',
            'so_cccd' => '001096010000',
            'ma_so_thue' => '8100010000',
            'so_so_lao_dong' => 'SLD010000',
        ]);
        $this->actingAs($hr)->post(route('nhan_su.store'), $rejectPayload)->assertRedirect(route('nhan_su.pending'));
        $hoSo2 = HoSoChoPheDuyet::where('ma_nhan_vien', 'VNPT0100')->firstOrFail();

        $this->actingAs($admin)
            ->post(route('phe_duyet.ho_so.reject', $hoSo2->id), ['ly_do_tu_choi' => 'Thiếu ảnh scan CCCD đối chiếu'])
            ->assertRedirect(route('phe_duyet.index'));

        $this->assertDatabaseHas('HoSoChoPheDuyet', [
            'id' => $hoSo2->id,
            'trang_thai' => HoSoChoPheDuyet::TRANG_THAI_BI_TU_CHOI,
            'ly_do_tu_choi' => 'Thiếu ảnh scan CCCD đối chiếu',
        ]);
        $this->assertDatabaseMissing('NhanVien', ['ma_nhan_vien' => 'VNPT0100']);
    }

    public function test_ns014_and_ns018_update_diff_locked_fields_duplicate_guard_and_approval(): void
    {
        $hr = $this->userWithUsername('hoanghr@vnpt.vn');
        $admin = $this->userWithUsername('hoangadmin@vnpt.vn');
        $target = NhanVien::where('ma_nhan_vien', 'VNPT0005')->firstOrFail();

        $baseUpdate = [
            'ma_nhan_vien' => $target->ma_nhan_vien,
            'stt' => $target->stt,
            'tai_khoan_dang_nhap' => $target->tai_khoan_dang_nhap,
            'ho_va_ten' => $target->ho_va_ten,
            'gioi_tinh' => $target->gioi_tinh,
            'ma_don_vi' => $target->ma_don_vi,
            'ma_phong_ban' => $target->ma_phong_ban,
            'ma_bo_phan' => $target->ma_bo_phan,
            'ma_chuc_vu' => $target->ma_chuc_vu,
            'chuc_danh_dam_nhiem' => $target->chuc_danh_dam_nhiem,
            'ma_vi_tri_cong_viec' => $target->ma_vi_tri_cong_viec,
            'so_di_dong' => $target->so_di_dong,
            'ngay_vao_lam_viec' => $target->ngay_vao_lam_viec->format('Y-m-d'),
            'ngay_canh_bao' => $target->ngay_canh_bao ? $target->ngay_canh_bao->format('Y-m-d') : '2026-12-31',
            'trang_thai_nhan_vien' => $target->trang_thai_nhan_vien,
            'ho' => $target->ho,
            'ten' => $target->ten,
            'ngay_sinh' => $target->ngay_sinh->format('Y-m-d'),
            'noi_sinh' => $target->noi_sinh,
            'que_quan' => $target->que_quan,
            'tinh_trang_hon_nhan' => $target->tinh_trang_hon_nhan,
            'ma_dan_toc' => $target->ma_dan_toc,
            'ma_ton_giao' => $target->ma_ton_giao,
            'la_dang_vien' => $target->la_dang_vien ? '1' : '0',
            'la_doan_vien' => $target->la_doan_vien ? '1' : '0',
            'da_tham_gia_quan_doi' => $target->da_tham_gia_quan_doi ? '1' : '0',
            'la_thuong_binh' => $target->la_thuong_binh ? '1' : '0',
            'gia_dinh_liet_sy' => $target->gia_dinh_liet_sy ? '1' : '0',
            'thanh_phan_gia_dinh' => $target->thanh_phan_gia_dinh,
            'thanh_phan_ban_than' => $target->thanh_phan_ban_than,
            'hktt_tinh_tp' => $target->hktt_tinh_tp,
            'hktt_phuong_xa' => $target->hktt_phuong_xa,
            'hktt_dia_chi' => $target->hktt_dia_chi,
            'noi_o_tinh_tp' => $target->noi_o_tinh_tp,
            'noi_o_phuong_xa' => $target->noi_o_phuong_xa,
            'noi_o_dia_chi' => $target->noi_o_dia_chi,
            'so_dien_thoai_co_quan' => $target->so_dien_thoai_co_quan,
            'email' => 'unique.vnpt0005@vnpt.vn',
            'lien_he_khan_1_ten' => $target->lien_he_khan_1_ten,
            'lien_he_khan_1_dien_thoai' => $target->lien_he_khan_1_dien_thoai,
            'lien_he_khan_1_quan_he' => $target->lien_he_khan_1_quan_he,
            'lien_he_khan_1_dia_chi' => $target->lien_he_khan_1_dia_chi,
            'so_cccd' => $target->so_cccd,
            'ngay_cap_cccd' => $target->ngay_cap_cccd->format('Y-m-d'),
            'noi_cap_cccd' => $target->noi_cap_cccd,
            'noi_lam_viec' => $target->noi_lam_viec,
            'ma_loai_lao_dong' => $target->ma_loai_lao_dong,
            'ngay_vao_cong_ty' => $target->ngay_vao_cong_ty->format('Y-m-d'),
            'ngay_vao_chinh_thuc' => $target->ngay_vao_chinh_thuc->format('Y-m-d'),
            'ngay_thoi_viec' => $target->ngay_thoi_viec ? $target->ngay_thoi_viec->format('Y-m-d') : '',
            'ma_trinh_do_van_hoa' => $target->ma_trinh_do_van_hoa,
            'bang_cap' => $target->bang_cap,
            'chuyen_nganh' => $target->chuyen_nganh,
            'truong_tot_nghiep' => $target->truong_tot_nghiep,
            'hinh_thuc_dao_tao' => $target->hinh_thuc_dao_tao,
            'so_tai_khoan_ngan_hang' => $target->so_tai_khoan_ngan_hang,
            'chu_tai_khoan' => $target->chu_tai_khoan,
            'ma_ngan_hang' => $target->ma_ngan_hang,
            'ma_so_thue' => $target->ma_so_thue,
            'so_so_lao_dong' => $target->so_so_lao_dong,
            'ngay_cap_so_lao_dong' => $target->ngay_cap_so_lao_dong->format('Y-m-d'),
            'noi_cap_so_lao_dong' => $target->noi_cap_so_lao_dong,
            'tham_gia_bhxh' => $target->tham_gia_bhxh ? '1' : '0',
            'ngay_tham_gia_bhxh' => $target->ngay_tham_gia_bhxh->format('Y-m-d'),
            'tham_gia_bhtn' => $target->tham_gia_bhtn ? '1' : '0',
            'ngay_tham_gia_bhtn' => $target->ngay_tham_gia_bhtn->format('Y-m-d'),
            'tham_gia_bhyt' => $target->tham_gia_bhyt ? '1' : '0',
            'ngay_tham_gia_bhyt' => $target->ngay_tham_gia_bhyt->format('Y-m-d'),
            'chieu_cao' => (string) $target->chieu_cao,
            'can_nang' => (string) $target->can_nang,
            'thong_tin_khac' => $target->thong_tin_khac,
        ];

        // E6: Tampering locked field ma_nhan_vien fails
        $tampered = $baseUpdate;
        $tampered['ma_nhan_vien'] = 'VNPT9999';
        $this->actingAs($hr)
            ->post(route('nhan_su.review_update', 'VNPT0005'), $tampered)
            ->assertSessionHasErrors('ma_nhan_vien');

        // E7: Không có thay đổi nào so với hồ sơ gốc thì hệ thống từ chối tạo yêu cầu cập nhật
        $noChange = $baseUpdate;
        $noChange['email'] = $target->email;
        $noChange['ngay_canh_bao'] = $target->ngay_canh_bao ? $target->ngay_canh_bao->format('Y-m-d') : '';
        $this->actingAs($hr)
            ->post(route('nhan_su.review_update', 'VNPT0005'), $noChange)
            ->assertSessionHasErrors('no_change_error');

        // Valid change -> Comparison screen -> Submit pending update request
        $changed = $baseUpdate;
        $changed['chuc_danh_dam_nhiem'] = 'Chuyên viên Nhân sự Cao cấp';
        $this->actingAs($hr)
            ->post(route('nhan_su.review_update', 'VNPT0005'), $changed)
            ->assertOk()
            ->assertSee('Chuyên viên Nhân sự Cao cấp');

        $this->actingAs($hr)
            ->put(route('nhan_su.update', 'VNPT0005'), ['from_review' => 1])
            ->assertRedirect(route('nhan_su.index_show', ['ma_nhan_vien' => 'VNPT0005']));

        // Official NhanVien unchanged before approval
        $this->assertEquals('Nhân viên', $target->fresh()->chuc_danh_dam_nhiem);

        // E8: Duplicate pending request blocked
        $this->actingAs($hr)
            ->post(route('nhan_su.review_update', 'VNPT0005'), $changed)
            ->assertSessionHasErrors('pending_error');

        $yc = YeuCauCapNhatNhanVien::where('ma_nhan_vien', 'VNPT0005')
            ->where('trang_thai', YeuCauCapNhatNhanVien::TRANG_THAI_CHO_DUYET)
            ->firstOrFail();

        // Admin approves -> updates official record & writes LichSuThayDoiNhanVien
        $this->actingAs($admin)
            ->post(route('phe_duyet.cap_nhat.approve', $yc->id))
            ->assertRedirect(route('phe_duyet.index'));

        $this->assertEquals('Chuyên viên Nhân sự Cao cấp', $target->fresh()->chuc_danh_dam_nhiem);
        $this->assertDatabaseHas('LichSuThayDoiNhanVien', [
            'ma_nhan_vien' => 'VNPT0005',
            'yeu_cau_id' => $yc->id,
            'loai_thay_doi' => 'CAP_NHAT_HO_SO',
        ]);
    }

    public function test_ns015_ns016_ns017_ns021_to_ns025_workflows(): void
    {
        $hr = $this->userWithUsername('hoanghr@vnpt.vn');
        $tp = $this->userWithUsername('hoangtruongphong@vnpt.vn');

        // NS-016 / NS-017: Search & filter scoped
        $this->actingAs($tp)
            ->get(route('nhan_su.index', ['keyword' => 'VNPT0010'])) // VNPT0010 is in PB_KinhDoanh
            ->assertOk()
            ->assertSee('Không tìm thấy nhân viên phù hợp');

        $this->actingAs($hr)
            ->get(route('nhan_su.index', ['keyword' => 'VNPT0010']))
            ->assertOk()
            ->assertSee('VNPT0010');

        // NS-021 Search departments
        $this->actingAs($hr)
            ->get(route('phong_ban.index', ['keyword' => 'PB_GiaiPhap1']))
            ->assertOk()
            ->assertSee('Phòng Giải pháp 1');

        // NS-024 Appoint department head (HR only)
        $this->actingAs($hr)
            ->post(route('phong_ban.bo_nhiem_truong_phong', 'PB_GiaiPhap2'), ['ma_nhan_vien' => 'VNPT0015'])
            ->assertRedirect();

        $this->assertDatabaseHas('PhongBan', [
            'ma_phong_ban' => 'PB_GiaiPhap2',
            'ma_truong_phong' => 'VNPT0015',
        ]);

        // NS-015 Deactivate employee
        $this->actingAs($hr)
            ->post(route('nhan_su.deactivate', 'VNPT0005'))
            ->assertRedirect();

        $this->assertDatabaseHas('NhanVien', [
            'ma_nhan_vien' => 'VNPT0005',
            'trang_thai_nhan_vien' => 'Ngừng hoạt động',
        ]);
        $this->assertDatabaseHas('TaiKhoan', [
            'ma_nhan_vien' => 'VNPT0005',
            'trang_thai' => 0,
        ]);
    }
}
