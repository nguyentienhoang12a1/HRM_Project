<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Mã xác thực OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
    <div style="max-width: 500px; margin: 0 auto; background: #ffffff; padding: 25px; border-radius: 12px; border: 1px solid #dee2e6;">
        <h3 style="color: #1d4ed8; margin-top: 0;">Xin chào {{ $employeeName }},</h3>
        <p>Hệ thống Quản lý Nhân sự vừa nhận yêu cầu xác thực tài khoản của bạn lúc <strong>{{ \Carbon\Carbon::now('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y') }} (Giờ Việt Nam - GMT+7)</strong>. Mã OTP của bạn là:</p>
        <div style="font-size: 30px; font-weight: bold; color: #1d4ed8; letter-spacing: 8px; text-align: center; padding: 15px; background: #eff6ff; border-radius: 8px; margin: 20px 0;">
            {{ $otpCode }}
        </div>
        <p><strong>Thời gian hiệu lực:</strong> 5 phút kể từ thời điểm cấp mã.</p>
        <p style="color: #dc3545; font-weight: bold; font-size: 13px;">
            Cảnh báo bảo mật: Tuyệt đối không chia sẻ mã OTP này cho bất kỳ ai.
        </p>
    </div>
</body>
</html>
