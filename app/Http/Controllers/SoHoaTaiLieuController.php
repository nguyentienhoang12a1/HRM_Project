<?php

namespace App\Http\Controllers;

use App\Http\Middleware\CheckPermission;
use App\Models\NhanVien;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class SoHoaTaiLieuController extends Controller
{
    /**
     * Phân quyền:
     * - Admin / HR: được số hóa và cập nhật cho toàn bộ nhân viên công ty.
     * - Nhân viên thường: chỉ được số hóa giấy tờ để cập nhật hồ sơ của chính mình.
     */
    private function resolveDigitizeAccess(): array
    {
        /** @var \App\Models\TaiKhoan|null $user */
        $user = Auth::user();$user?->loadMissing('nhanVien.phongBan', 'nhanVien.chucVu', 'vaiTros');

        $isAdmin = CheckPermission::isAdminUser();
        $isHr =$user && $user->vaiTros->contains(function ($vt) {
            $ma = mb_strtoupper(trim((string) ($vt->ma_vai_tro ?? '')));
            $ten = mb_strtoupper(trim((string) ($vt->ten_vai_tro ?? '')));
            return str_contains($ma, 'HR') || str_contains($ten, 'HR') || str_contains($ten, 'NHÂN SỰ');
        });

        $isOnlyNormalStaff = !$isAdmin && !$isHr && $user &&$user->vaiTros->isNotEmpty() && $user->vaiTros->every(function ($vt) {
            $ma = mb_strtoupper(trim((string) ($vt->ma_vai_tro ?? '')));
            $ten = mb_strtoupper(trim((string) ($vt->ten_vai_tro ?? '')));
            return str_contains($ma, 'NHAN_VIEN') || str_contains($ma, 'NV') || $ten === 'NHÂN VIÊN';
        });

        $perms = CheckPermission::resolvePermissions(request());
        $canDigitizeAll =$isAdmin || $isHr || (!$isOnlyNormalStaff && (in_array('NS_012', $perms, true) || in_array('NS_024',$perms, true)));

        $currentEmployee =$user?->nhanVien;
        abort_if(!$canDigitizeAll && !$currentEmployee, 403, 'Tài khoản của bạn chưa liên kết với hồ sơ nhân viên.');

        return [
            'canDigitizeAll' => $canDigitizeAll,
            'currentEmployee' => $currentEmployee,
        ];
    }

    public function index(Request $request)
    {
        $access =$this->resolveDigitizeAccess();

        $nhanViens =$access['canDigitizeAll']
            ? NhanVien::with('phongBan', 'chucVu')->orderBy('ho_va_ten')->get()
            : collect([$access['currentEmployee']])->filter();

        $selectedMaNv =$access['canDigitizeAll']
            ? $request->query('ma_nhan_vien')
            : $access['currentEmployee']?->ma_nhan_vien;

        return view('nhanvien.so_hoa_tai_lieu', [
            'nhanViens' => $nhanViens,
            'selectedMaNv' => $selectedMaNv,
            'canDigitizeAll' => $access['canDigitizeAll'],
            'currentEmployee' => $access['currentEmployee'],
        ]);
    }

    /**
     * Đọc file Ảnh / PDF -> Trích xuất JSON -> Trả về màn hình đối chiếu
     */
    public function extract(Request $request)
    {
        $access =$this->resolveDigitizeAccess();

        $request->validate([
            'tai_lieu' => 'required|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'loai_tai_lieu' => 'required|string|in:CCCD,SO_YEU_LY_LICH,BANG_CAP,HOP_DONG,KHAC',
        ], [
            'tai_lieu.required' => 'Vui lòng chọn file ảnh hoặc PDF cần số hóa.',
            'tai_lieu.mimes' => 'Chỉ hỗ trợ định dạng JPG, PNG, WEBP hoặc PDF.',
            'tai_lieu.max' => 'Dung lượng file không được vượt quá 10MB.',
        ]);

        $file =$request->file('tai_lieu');
        $storedPath =$file->store('so-hoa-tam', 'public');
        $mimeType =$file->getMimeType();
        $base64Data = base64_encode(file_get_contents($file->getRealPath()));

        $apiKey = trim((string) config('services.gemini.key'));$model = trim((string) config('services.gemini.model', 'gemini-3.5-flash-lite'));

        if ($apiKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Chưa cấu hình GEMINI_API_KEY trong file .env.',
            ], 500);
        }

        if ($model === '') {$model = 'gemini-3.5-flash-lite';
        }

        $endpoint = sprintf(
            'https://generativelanguage.googleapis.com/v1beta/models/%s:generateContent?key=%s',
            rawurlencode($model),
            urlencode($apiKey)
        );

        $prompt = <<<PROMPT
Bạn là chuyên viên số hóa hồ sơ nhân sự (HRM) tại Việt Nam.
Hãy đọc kỹ hình ảnh/tài liệu PDF đính kèm (Loại tài liệu: {$request->loai_tai_lieu}) và trích xuất chính xác thông tin cá nhân sang định dạng JSON.
Quy tắc bắt buộc:
- Chỉ trả về đối tượng JSON thuần túy, không kèm markdown ```json.
- Trường nào không có trong tài liệu thì để giá trị null (tuyệt đối không tự suy diễn).
- Ngày tháng định dạng chuẩn YYYY-MM-DD.
- Giới tính chuẩn hóa thành "Nam" hoặc "Nữ".
- Họ và tên viết hoa chữ cái đầu mỗi từ (VD: Nguyễn Văn An).

Cấu trúc JSON yêu cầu:
{
  "ho_va_ten": "string|null",
  "ngay_sinh": "YYYY-MM-DD|null",
  "gioi_tinh": "Nam|Nữ|null",
  "so_cccd": "string|null",
  "ngay_cap_cccd": "YYYY-MM-DD|null",
  "noi_cap_cccd": "string|null",
  "so_di_dong": "string|null",
  "email": "string|null",
  "dia_chi_thuong_tru": "string|null",
  "trinh_do_hoc_van": "string|null",
  "ghi_chu_bo_sung": "string|null"
}
PROMPT;

        $response = Http::withoutVerifying()->timeout(45)->post(
            $endpoint,
            [
                'contents' => [[
                    'parts' => [
                        ['text' => $prompt],
                        [
                            'inline_data' => [
                                'mime_type' => $mimeType,
                                'data' => $base64Data,
                            ],
                        ],
                    ],
                ]],
                'generationConfig' => [
                    'temperature' => 0.1,
                    'responseMimeType' => 'application/json',
                ],
            ]
        );

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'message' => 'Không thể kết nối dịch vụ đọc tài liệu: ' . ($response->json('error.message') ?? $response->status()),
            ], 502);
        }

        $rawText = data_get($response->json(), 'candidates.0.content.parts.0.text', '{}');
        $extracted = json_decode($rawText, true) ?: [];

        $matchedMaNv = $access['currentEmployee']?->ma_nhan_vien;
        if ($access['canDigitizeAll']) {
            $matchedNv = null;
            if (!empty($extracted['so_cccd'])) {
                $matchedNv = NhanVien::where('so_cccd', $extracted['so_cccd'])->first();
            }
            if (!$matchedNv && !empty($extracted['ho_va_ten'])) {
                $matchedNv = NhanVien::where('ho_va_ten', 'like', '%' . trim($extracted['ho_va_ten']) . '%')->first();
            }
            $matchedMaNv = $matchedNv?->ma_nhan_vien;
        }

        return response()->json([
            'success' => true,
            'file_url' => Storage::url($storedPath),
            'stored_path' => $storedPath,
            'mime_type' => $mimeType,
            'extracted' => $extracted,
            'matched_ma_nhan_vien' => $matchedMaNv,
        ]);
    }

    /**
     * Lưu dữ liệu đã kiểm duyệt vào bảng NhanVien
     */
    public function apply(Request $request)
    {
        $access = $this->resolveDigitizeAccess();

        $validated = $request->validate([
            'ma_nhan_vien' => 'required|exists:NhanVien,ma_nhan_vien',
            'ho_va_ten' => 'nullable|string|max:150',
            'ngay_sinh' => 'nullable|date',
            'gioi_tinh' => 'nullable|string|max:20',
            'so_cccd' => 'nullable|string|max:30',
            'ngay_cap_cccd' => 'nullable|date',
            'noi_cap_cccd' => 'nullable|string|max:200',
            'so_di_dong' => 'nullable|string|max:20',
            'email' => 'nullable|email|max:150',
            'dia_chi_thuong_tru' => 'nullable|string|max:255',
            'trinh_do_hoc_van' => 'nullable|string|max:100',
            'stored_path' => 'nullable|string',
        ]);

        // Bảo mật: Nhân viên thường bắt buộc chỉ được lưu vào đúng mã nhân viên của mình
        $targetMaNv = $access['canDigitizeAll']
            ? $validated['ma_nhan_vien']
            : $access['currentEmployee']?->ma_nhan_vien;

        abort_unless(
            $targetMaNv && $validated['ma_nhan_vien'] === $targetMaNv,
            403,
            'Bạn chỉ được phép cập nhật thông tin hồ sơ của chính mình.'
        );

        $nhanVien = NhanVien::where('ma_nhan_vien', $targetMaNv)->firstOrFail();

        $allowedPersonalFields = [
            'ho_va_ten',
            'ngay_sinh',
            'gioi_tinh',
            'so_cccd',
            'ngay_cap_cccd',
            'noi_cap_cccd',
            'so_di_dong',
            'email',
            'dia_chi_thuong_tru',
            'trinh_do_hoc_van',
        ];

        $existingColumns = $nhanVien->getConnection()
            ->getSchemaBuilder()
            ->getColumnListing($nhanVien->getTable());

        $updateData = [];
        foreach ($allowedPersonalFields as $field) {
            $value = $validated[$field] ?? null;
            if ($value !== null && trim((string) $value) !== '' && in_array($field, $existingColumns, true)) {
                $updateData[$field] = trim((string) $value);
            }
        }

        if (!empty($updateData)) {
            $nhanVien->update($updateData);
        }

        if (!empty($validated['stored_path']) && Storage::disk('public')->exists($validated['stored_path'])) {
            $ext = pathinfo($validated['stored_path'], PATHINFO_EXTENSION);
            $newPath = "ho-so-nhan-vien/{$nhanVien->ma_nhan_vien}/" . now()->format('Ymd_His') . ".{$ext}";
            Storage::disk('public')->move($validated['stored_path'], $newPath);
        }

        if ($access['canDigitizeAll']) {
            return redirect()
                ->route('nhan_su.index_show', ['ma_nhan_vien' => $nhanVien->ma_nhan_vien])
                ->with('success', "Đã số hóa tài liệu và cập nhật hồ sơ cho {$nhanVien->ho_va_ten} ({$nhanVien->ma_nhan_vien}).");
        }

        return redirect()
            ->route('so_hoa.index')
            ->with('success', 'Đã cập nhật thông tin cá nhân của bạn từ tài liệu số hóa thành công!');
    }
}