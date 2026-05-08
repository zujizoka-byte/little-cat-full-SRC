@php
    /**
     * Lấy số giây cần đợi từ header Retry-After (do middleware ThrottleRequests set).
     * Có thể là số giây hoặc một HTTP-date — chỉ xử lý case số giây phổ biến.
     */
    $retryAfter = 60;
    if (isset($exception) && method_exists($exception, 'getHeaders')) {
        $headers = $exception->getHeaders();
        if (isset($headers['Retry-After']) && is_numeric($headers['Retry-After'])) {
            $retryAfter = max(1, (int) $headers['Retry-After']);
        }
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="app-env" content="{{ config('app.env') }}" />
    <title>Bạn thao tác hơi nhanh — Little Cat</title>

    <link rel="icon" href="{{ asset('favicon.png') }}" />

    @if (!request()->routeIs('admin.*'))
      <link
        href="https://unpkg.com/tailwindcss@4.1.13/dist/tailwind.min.css"
        rel="stylesheet"
      />
    @endif

    <style>
      @keyframes pulseRing {
        0%, 100% { transform: scale(1); opacity: 0.55; }
        50%      { transform: scale(1.08); opacity: 0.85; }
      }
      .pulse-ring { animation: pulseRing 2.4s ease-in-out infinite; }

      @keyframes spinSlow {
        to { transform: rotate(360deg); }
      }
      .spin-slow { animation: spinSlow 8s linear infinite; }

      .ring-progress {
        transition: stroke-dashoffset 1s linear;
      }
    </style>

    @routes
    @vite('resources/js/app.js')
  </head>
  <body
    class="min-h-screen bg-gradient-to-br from-amber-50 via-white to-rose-50 antialiased"
  >
    <main class="mx-auto flex min-h-screen max-w-3xl items-center px-6 py-16">
      <div class="w-full">
        <div
          class="relative overflow-hidden rounded-3xl border border-amber-100 bg-white/80 p-8 shadow-sm backdrop-blur sm:p-10"
        >
          <div
            aria-hidden="true"
            class="pulse-ring absolute -right-20 -top-20 h-56 w-56 rounded-full bg-amber-100/50 blur-2xl"
          ></div>

          <div class="relative mb-6 flex items-center justify-center">
            <img
              src="{{ asset('images/logo.png') }}"
              alt="Little Cat"
              class="h-10 w-auto sm:h-12"
              decoding="async"
              loading="eager"
            />
          </div>

          <div class="relative flex flex-col items-center text-center">
            <div class="relative mb-6 flex h-32 w-32 items-center justify-center">
              <svg
                class="absolute inset-0 h-full w-full -rotate-90"
                viewBox="0 0 120 120"
              >
                <circle
                  cx="60"
                  cy="60"
                  r="54"
                  fill="none"
                  stroke="#fde68a"
                  stroke-width="6"
                />
                <circle
                  id="retry-ring"
                  cx="60"
                  cy="60"
                  r="54"
                  fill="none"
                  stroke="#f59e0b"
                  stroke-width="6"
                  stroke-linecap="round"
                  stroke-dasharray="339.292"
                  stroke-dashoffset="0"
                  class="ring-progress"
                />
              </svg>
              <div class="flex flex-col items-center justify-center">
                <span
                  id="retry-countdown"
                  class="text-3xl font-extrabold tracking-tight text-amber-700 tabular-nums"
                >
                  {{ sprintf('%02d:%02d', intdiv($retryAfter, 60), $retryAfter % 60) }}
                </span>
                <span class="mt-0.5 text-[11px] font-medium uppercase tracking-wider text-amber-600">
                  Còn lại
                </span>
              </div>
            </div>

            <p class="text-sm font-semibold text-amber-700">Tạm hạn chế thao tác</p>
            <h1
              class="mt-2 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl"
            >
              Bạn thao tác hơi nhanh rồi
            </h1>
            <p class="mt-3 max-w-lg text-base leading-relaxed text-gray-600">
              Để bảo vệ tài khoản và tránh spam, hệ thống đang tạm thời giới hạn
              thao tác này. Vui lòng đợi bộ đếm về 0 rồi thử lại — bạn không
              cần làm gì thêm.
            </p>

            <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
              <button
                type="button"
                id="retry-button"
                onclick="window.history.length > 1 ? window.history.back() : (window.location.href = '{{ route('stories-access.verify.show') }}')"
                disabled
                class="inline-flex items-center justify-center gap-2 rounded-2xl bg-amber-500 px-5 py-3 text-sm font-bold text-white shadow-sm transition enabled:hover:bg-amber-600 disabled:cursor-not-allowed disabled:opacity-60 focus:outline-none focus:ring-2 focus:ring-amber-300"
              >
                <svg
                  id="retry-button-icon"
                  class="h-4 w-4 spin-slow"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                  stroke-width="2"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M4 4v5h.582M20 20v-5h-.581M5.232 9A7.962 7.962 0 0112 5c2.21 0 4.21.896 5.657 2.343M18.768 15A7.962 7.962 0 0112 19a7.962 7.962 0 01-5.657-2.343"
                  />
                </svg>
                <span id="retry-button-label">Vui lòng đợi…</span>
              </button>

              <a
                href="{{ route('stories-access.verify.show') }}"
                class="inline-flex items-center justify-center rounded-2xl border border-gray-200 bg-white px-5 py-3 text-sm font-bold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-amber-200"
              >
                Đóng lại
              </a>
            </div>

            <p class="mt-6 text-xs text-gray-500">
              Nếu bạn cần hỗ trợ ngay, chat với chúng tôi qua
              <a
                href="https://www.facebook.com/littlecat.vn"
                target="_blank"
                rel="noopener noreferrer"
                class="font-semibold text-amber-700 underline-offset-2 hover:underline"
              >
                facebook.com/littlecat.vn
              </a>
            </p>
          </div>
        </div>

        <p class="mt-6 text-center text-xs text-gray-500">
          © {{ date('Y') }} Little Cat — Mã lỗi 429
        </p>
      </div>
    </main>

    <script>
      (function () {
        var total = {{ $retryAfter }};
        var remaining = total;
        var countdownEl = document.getElementById('retry-countdown');
        var ringEl = document.getElementById('retry-ring');
        var btnEl = document.getElementById('retry-button');
        var btnLabel = document.getElementById('retry-button-label');
        var btnIcon = document.getElementById('retry-button-icon');
        var circumference = 2 * Math.PI * 54; // ≈ 339.292

        function pad(n) {
          return n < 10 ? '0' + n : '' + n;
        }

        function format(s) {
          var m = Math.floor(s / 60);
          var sec = s % 60;
          return pad(m) + ':' + pad(sec);
        }

        function render() {
          countdownEl.textContent = format(remaining);
          var offset = circumference * (1 - remaining / total);
          ringEl.setAttribute('stroke-dashoffset', String(offset));
        }

        function enableRetry() {
          btnEl.disabled = false;
          btnLabel.textContent = 'Thử lại ngay';
          if (btnIcon) btnIcon.classList.remove('spin-slow');
          countdownEl.textContent = '00:00';
          countdownEl.classList.remove('text-amber-700');
          countdownEl.classList.add('text-emerald-600');
          ringEl.setAttribute('stroke', '#10b981');
          ringEl.setAttribute('stroke-dashoffset', '0');
        }

        render();

        var iv = setInterval(function () {
          remaining -= 1;
          if (remaining <= 0) {
            clearInterval(iv);
            enableRetry();
            return;
          }
          render();
        }, 1000);
      })();
    </script>
  </body>
</html>
