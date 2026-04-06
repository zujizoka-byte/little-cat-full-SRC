<template>
  <div class="p-4">
    <div class="space-y-2 mb-8">
      <h3
        class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4"
      >
        Lớp học
      </h3>
      <Link
        :href="route('exams.index')"
        class="flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors"
        :class="
          isExamsIndex
            ? 'bg-blue-50 text-blue-700'
            : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900'
        "
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 2l3 7 7 3-7 3-3 7-3-7-7-3 7-3 3-7z"
          />
        </svg>
        Tất cả
      </Link>
      <Link
        :href="route('exams.index')"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <circle cx="12" cy="12" r="9" stroke-width="2" />
          <path d="M10 9l5 3-5 3V9z" stroke-width="2" stroke-linejoin="round" />
        </svg>
        Lớp 1
      </Link>
      <Link
        :href="route('quiz.results.index')"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <rect x="4" y="6" width="12" height="12" rx="2" stroke-width="2" />
          <rect x="8" y="4" width="12" height="12" rx="2" stroke-width="2" />
        </svg>
        Lớp 2
      </Link>
    </div>

    <div class="space-y-2">
      <h3
        class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-4"
      >
        Chủ đề
      </h3>
      <a
        href="/page-pricing"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <rect x="3" y="5" width="18" height="14" rx="2" stroke-width="2" />
          <path d="M3 10h18" stroke-width="2" stroke-linecap="round" />
        </svg>
        Môn toán
      </a>
      <a
        href="/page-faq"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <rect x="4" y="6" width="12" height="12" rx="2" stroke-width="2" />
          <rect x="8" y="4" width="12" height="12" rx="2" stroke-width="2" />
        </svg>
        Tiếng Việt
      </a>
      <a
        href="/pages-cart"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M7 3h10v18l-2-1.5L13 21l-2-1.5L9 21l-2-1.5L5 21V3h2zm2 5h6m-6 4h6"
          />
        </svg>
        Tiếng Anh
      </a>
      <a
        href="/pages-payment-info"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <svg
          class="mr-3 h-5 w-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M3 7a2 2 0 012-2h14a2 2 0 012 2v2H3V7zm0 4h18v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6zm13 2h3"
          />
        </svg>
        Trạng nguyên tiếng việt
      </a>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

const isExamsIndex = computed(() => page.url.startsWith('/exams'));
</script>
