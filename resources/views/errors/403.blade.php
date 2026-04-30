<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="app-env" content="{{ config('app.env') }}">
    <title>403 — Không có quyền truy cập</title>

    <link rel="icon" href="{{ asset('favicon.png') }}">

    @if (!request()->routeIs('admin.*'))
      <!-- Tailwind CSS -->
      <link href="https://unpkg.com/tailwindcss@4.1.13/dist/tailwind.min.css" rel="stylesheet">
    @endif

    @routes
    @vite('resources/js/app.js')
  </head>
  <body class="min-h-screen bg-gradient-to-br from-sky-50 via-white to-indigo-50">
    <main class="mx-auto flex min-h-screen max-w-3xl items-center px-6 py-16">
      <div class="w-full">
        <div
          class="rounded-3xl border border-sky-100 bg-white/80 p-8 shadow-sm backdrop-blur sm:p-10"
        >
          <div class="mb-6 flex items-center justify-center">
            <img
              src="{{ asset('images/logo.png') }}"
              alt="Little Cat"
              class="h-10 w-auto sm:h-12"
              decoding="async"
              loading="eager"
            />
          </div>

          <div class="flex items-start gap-4">
            <div
              class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-50 text-rose-600"
              aria-hidden="true"
            >
              <svg
                class="h-6 w-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
                stroke-width="2"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 9v3m0 4h.01M5.5 10.5L12 4l6.5 6.5V20a1 1 0 01-1 1h-11a1 1 0 01-1-1v-9.5z"
                />
              </svg>
            </div>

            <div class="min-w-0 flex-1">
              <p class="text-sm font-semibold text-rose-700">Truy cập bị từ chối</p>
              <h1 class="mt-2 text-2xl font-extrabold tracking-tight text-gray-900 sm:text-3xl">
                Bạn không có quyền access vào trang này
              </h1>
              <p class="mt-3 text-base leading-relaxed text-gray-600">
                Nếu bạn nghĩ đây là nhầm lẫn, vui lòng liên hệ hỗ trợ. Bạn có thể quay về trang chủ để
                tiếp tục sử dụng Little Cat.
              </p>

              <div class="mt-6 flex flex-wrap gap-3">
                <a
                  href="{{ route('home.page') }}"
                  class="inline-flex items-center justify-center rounded-2xl bg-sky-600 px-5 py-3 text-sm font-bold text-white shadow-sm transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-300"
                >
                  Về trang chủ
                </a>

                <button
                  type="button"
                  onclick="window.history.back()"
                  class="inline-flex items-center justify-center rounded-2xl border border-gray-200 bg-white px-5 py-3 text-sm font-bold text-gray-800 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-sky-200"
                >
                  Quay lại
                </button>
              </div>
            </div>
          </div>
        </div>

        <p class="mt-6 text-center text-xs text-gray-500">
          © {{ date('Y') }} Little Cat
        </p>
      </div>
    </main>
  </body>
</html>

