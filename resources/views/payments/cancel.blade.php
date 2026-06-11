<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Đã hủy thanh toán</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; min-height: 100vh; display: grid; place-items: center; background: #fffbeb; color: #78350f; }
        .card { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 10px 40px rgba(146,64,14,.08); max-width: 28rem; text-align: center; }
        h1 { font-size: 1.25rem; margin: 0 0 .5rem; }
        p { margin: 0; color: #b45309; font-size: .95rem; }
        .actions { margin-top: 1.25rem; display: flex; flex-direction: column; gap: 0.75rem; align-items: center; }
        a { display: inline-block; color: #2563eb; font-weight: 600; text-decoration: none; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    @php
        $nextRaw = request()->query('next');
        $returnToRaw = request()->query('return_to');
        $appUrl = rtrim((string) config('app.url'), '/');
        $nextOk = is_string($nextRaw)
            && str_starts_with($nextRaw, $appUrl)
            && filter_var($nextRaw, FILTER_VALIDATE_URL);
        $returnToOk = is_string($returnToRaw)
            && str_starts_with($returnToRaw, $appUrl)
            && filter_var($returnToRaw, FILTER_VALIDATE_URL);
    @endphp
    <div class="card">
        <h1>Đã hủy thanh toán</h1>
        <p>Bạn đã hủy giao dịch. Không có khoản phí nào bị trừ.</p>
        <div class="actions">
            @if ($nextOk)
                <a href="{{ $nextRaw }}">Quay lại game</a>
            @endif
            @if ($returnToOk)
                <a href="{{ $returnToRaw }}">Quay lại trang thanh toán</a>
            @endif
            <a href="{{ url('/') }}">Về trang chủ</a>
        </div>
    </div>
</body>
</html>
