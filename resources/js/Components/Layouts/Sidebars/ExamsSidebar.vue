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
        <ion-icon name="compass" class="mr-3 h-5 w-5"></ion-icon>
        Tất cả
      </Link>
      <Link
        :href="route('exams.index')"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <ion-icon name="play-circle" class="mr-3 h-5 w-5"></ion-icon>
        Lớp 1
      </Link>
      <Link
        :href="route('quiz.results.index')"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <ion-icon name="albums" class="mr-3 h-5 w-5"></ion-icon>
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
        <ion-icon name="card-outline" class="mr-3 h-5 w-5"></ion-icon>
        Môn toán
      </a>
      <a
        href="/page-faq"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <ion-icon name="albums-outline" class="mr-3 h-5 w-5"></ion-icon>
        Tiếng Việt
      </a>
      <a
        href="/pages-cart"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <ion-icon name="receipt-outline" class="mr-3 h-5 w-5"></ion-icon>
        Tiếng Anh
      </a>
      <a
        href="/pages-payment-info"
        class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-100 hover:text-gray-900 rounded-md transition-colors"
      >
        <ion-icon name="wallet-outline" class="mr-3 h-5 w-5"></ion-icon>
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
