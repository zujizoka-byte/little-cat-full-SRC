<template>
  <section
    class="border-b border-sky-100 bg-gradient-to-r from-sky-50 via-white to-indigo-50"
  >
    <div class="mx-auto max-w-7xl px-4 py-3">
      <div
        class="rounded-2xl border border-sky-100 bg-white/80 px-4 py-4 shadow-sm backdrop-blur"
      >
        <!-- Button group: wraps nicely on all screen sizes -->
        <div class="flex flex-wrap items-center justify-start gap-2">
          <!-- Chỉ hiển thị khi đã đăng nhập -->
          <template v-if="user">
            <Link
              :href="route('profile.report')"
              class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 sm:px-4 sm:text-sm"
            >
              Xem báo cáo học tập
            </Link>
            <Link
              :href="route('profile.voice-actings')"
              class="inline-flex items-center justify-center rounded-xl border-2 border-sky-600 bg-white px-3 py-2 text-xs font-semibold text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 sm:px-4 sm:text-sm"
            >
              Xem video đã lồng tiếng
            </Link>
            <Link
              v-if="hasPaidOrder"
              :href="route('profile.orders')"
              class="inline-flex items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-900 transition hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 sm:px-4 sm:text-sm"
            >
              Đơn hàng của bạn
            </Link>
          </template>

          <!-- Luôn hiển thị — kể cả khi chưa đăng nhập -->
          <a
            href="https://www.facebook.com/reel/26396345293400909"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-3 py-2 text-xs font-semibold text-pink-700 transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:ring-offset-2 sm:px-4 sm:text-sm"
          >
            📱 HD lồng tiếng điện thoại
          </a>
          <a
            href="https://www.facebook.com/share/v/18kr47FbDR/"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-3 py-2 text-xs font-semibold text-pink-700 transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:ring-offset-2 sm:px-4 sm:text-sm"
          >
            📋 HD lồng tiếng iPad
          </a>
          <a
            href="https://www.facebook.com/reel/1004888291991765"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-3 py-2 text-xs font-semibold text-pink-700 transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:ring-offset-2 sm:px-4 sm:text-sm"
          >
            💻 HD lồng tiếng máy tính
          </a>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();
const user = page.props.auth?.user || null;
const hasPaidOrder = Boolean(page.props?.hasPaidOrder);
</script>
