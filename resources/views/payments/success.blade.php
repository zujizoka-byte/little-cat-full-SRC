<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Thanh toán thành công</title>
    <style>
        body { font-family: system-ui, sans-serif; margin: 0; min-height: 100vh; display: grid; place-items: center; background: #f8fafc; color: #0f172a; }
        .card { background: #fff; padding: 2rem; border-radius: 1rem; box-shadow: 0 10px 40px rgba(15,23,42,.08); max-width: 28rem; text-align: center; }
        h1 { font-size: 1.25rem; margin: 0 0 .5rem; }
        p { margin: 0; color: #64748b; font-size: .95rem; }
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
        <h1>Thanh toán thành công</h1>
        <p>Cảm ơn bạn. Giao dịch đã được ghi nhận.</p>
        <div class="actions">
            @if ($nextOk)
                <a href="{{ $nextRaw }}">Bắt đầu học bài</a>
            @endif
            @if ($returnToOk)
                <a href="{{ $returnToRaw }}">Quay lại trang thanh toán</a>
            @endif
            <a href="{{ url('/') }}">Về trang chủ</a>
        </div>
    </div>
</body>
</html>
