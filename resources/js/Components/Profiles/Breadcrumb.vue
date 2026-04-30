<template>
  <!-- Breadcrumb -->
  <div class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
      <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 sm:space-x-4 overflow-x-auto">
          <li>
            <Link
              :href="route('dashboard')"
              class="text-gray-400 hover:text-gray-500"
            >
              <svg
                class="flex-shrink-0 h-5 w-5"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"
                />
              </svg>
              <span class="sr-only">Trang chủ</span>
            </Link>
          </li>
          <li>
            <div class="flex items-center">
              <svg
                class="flex-shrink-0 h-5 w-5 text-gray-300"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                  clip-rule="evenodd"
                />
              </svg>
              <span
                class="ml-2 sm:ml-4 text-xs sm:text-sm font-medium text-gray-500"
                >Trang cá nhân</span
              >
            </div>
          </li>
          <li>
            <div class="flex items-center">
              <svg
                class="flex-shrink-0 h-5 w-5 text-gray-300"
                fill="currentColor"
                viewBox="0 0 20 20"
              >
                <path
                  fill-rule="evenodd"
                  d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                  clip-rule="evenodd"
                />
              </svg>
              <span
                class="ml-2 sm:ml-4 text-xs sm:text-sm font-medium text-gray-900"
                >{{ currentPageTitle }}</span
              >
            </div>
          </li>
        </ol>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

// Determine current page title based on route
const currentPageTitle = computed(() => {
  const currentRoute = page.url;

  if (currentRoute.includes('/password-setting')) {
    return 'Đổi mật khẩu';
  }

  if (currentRoute.includes('/profile-report')) {
    return 'Báo cáo / Thống kê';
  }

  if (currentRoute.includes('/profile/voice-actings')) {
    return 'Danh sách lồng tiếng';
  }

  if (currentRoute.includes('/profile/orders')) {
    return 'Đơn hàng của bạn';
  }

  if (
    currentRoute.startsWith('/profile') &&
    !currentRoute.startsWith('/profile/voice-actings')
  ) {
    return 'Thông tin của bạn';
  }

  // Default fallback
  return 'Thông tin của bạn';
});
</script>
