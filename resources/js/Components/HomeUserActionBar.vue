<template>
  <section
    v-if="user"
    class="border-b border-sky-100 bg-gradient-to-r from-sky-50 via-white to-indigo-50"
  >
    <div class="mx-auto max-w-7xl py-3">
      <div
        class="flex flex-col gap-3 rounded-2xl border border-sky-100 bg-white/80 px-4 py-4 shadow-sm backdrop-blur sm:flex-row sm:items-center sm:justify-between"
      >
        <div
          class="flex w-full flex-col gap-2 sm:w-auto sm:flex-shrink-0 sm:flex-row sm:justify-end"
        >
          <Link
            :href="route('profile.report')"
            class="inline-flex w-full items-center justify-center rounded-xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 sm:w-auto"
          >
            Xem báo cáo học tập
          </Link>
          <Link
            :href="route('profile.voice-actings')"
            class="inline-flex w-full items-center justify-center rounded-xl border-2 border-sky-600 bg-white px-4 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 sm:w-auto"
          >
            Xem video đã lồng tiếng
          </Link>
          <a
            href="https://www.facebook.com/reel/26396345293400909"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex w-full items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-4 py-2 text-sm font-semibold text-pink-700 transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:ring-offset-2 sm:w-auto"
          >
            📱 HD lồng tiếng điện thoại
          </a>
          <a
            href="https://www.facebook.com/share/v/18kr47FbDR/"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex w-full items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-4 py-2 text-sm font-semibold text-pink-700 transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:ring-offset-2 sm:w-auto"
          >
            📋 HD lồng tiếng iPad
          </a>
          <a
            href="https://www.facebook.com/reel/1004888291991765"
            target="_blank"
            rel="noopener noreferrer"
            class="inline-flex w-full items-center justify-center rounded-xl border border-pink-200 bg-pink-50 px-4 py-2 text-sm font-semibold text-pink-700 transition hover:bg-pink-100 focus:outline-none focus:ring-2 focus:ring-pink-300 focus:ring-offset-2 sm:w-auto"
          >
            💻 HD lồng tiếng máy tính
          </a>
          <Link
            v-if="hasPaidOrder"
            :href="route('profile.orders')"
            class="inline-flex w-full items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 sm:w-auto"
          >
            Đơn hàng của bạn
          </Link>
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
