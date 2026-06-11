<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <title>Mã xác thực Little Cat</title>
</head>
<body style="font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background:#f8fafc; padding: 24px;">
    <div style="max-width: 480px; margin: 0 auto; background:#ffffff; border:1px solid #e2e8f0; border-radius: 16px; padding: 24px;">
        <h1 style="margin: 0 0 8px; font-size: 20px; color:#0f172a;">Xác thực tài khoản</h1>
        <p style="margin: 0 0 16px; color:#475569;">
            Đây là mã OTP của bạn để xác thực truy cập mục Little Cat:
        </p>

        <div style="text-align: center; margin: 24px 0;">
            <span style="display:inline-block; font-size: 32px; letter-spacing: 12px; font-weight: 800; color:#1d4ed8; padding: 12px 16px; background:#eff6ff; border:1px dashed #93c5fd; border-radius: 12px;">
                {{ $code }}
            </span>
        </div>

        @php
            $ttlLabel = $expiresInMinutes > 0 && $expiresInMinutes % 60 === 0
                ? ($expiresInMinutes / 60).' giờ'
                : $expiresInMinutes.' phút';
        @endphp
        <p style="margin: 0 0 8px; color:#475569;">
            Mã có hiệu lực trong <strong>{{ $ttlLabel }}</strong>. Vui lòng không chia sẻ mã này cho bất kỳ ai.
        </p>

        @if (!empty($defaultPassword))
            <div style="margin: 20px 0; padding: 12px 14px; background:#fef3c7; border:1px solid #fde68a; border-radius: 10px;">
                <p style="margin: 0 0 6px; font-weight: 600; color:#92400e;">
                    Mật khẩu đăng nhập
                </p>
                <p style="margin: 0 0 6px; color:#78350f; font-size: 14px;">
                    Tài khoản của bạn (đăng nhập bằng Google/Zalo) chưa có mật khẩu. Chúng tôi đã đặt mật khẩu mặc định để bạn có thể đăng nhập bằng email + mật khẩu:
                </p>
                <p style="margin: 0 0 6px; font-size: 16px; color:#78350f;">
                    Mật khẩu: <strong style="font-family: monospace; background:#ffffff; padding: 2px 6px; border-radius: 4px;">{{ $defaultPassword }}</strong>
                </p>
                <p style="margin: 0; color:#92400e; font-size: 12px;">
                    Vui lòng đổi mật khẩu sau khi đăng nhập để đảm bảo an toàn.
                </p>
            </div>
        @endif

        <p style="margin: 0; color:#94a3b8; font-size: 12px;">
            Nếu bạn không yêu cầu mã, vui lòng bỏ qua email này.
        </p>
    </div>
</body>
</html>
