<template>
  <!-- Sidebar: ẩn trên mobile/tablet, hiện từ lg trở lên -->
  <div class="hidden lg:block lg:w-64 flex-shrink-0">
    <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
      <h3 class="text-base sm:text-lg font-semibold text-gray-900 mb-2 sm:mb-6">
        Trang cá nhân
      </h3>
      <nav class="space-y-1 sm:space-y-2">
        <Link
          :href="route('profile.report')"
          :class="getMenuClasses('profile.report')"
        >
          <svg
            class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"
            />
          </svg>
          Báo cáo / Thống kê
        </Link>
        <Link
          :href="route('profile.voice-actings')"
          :class="getMenuClasses('profile.voice-actings')"
        >
          <svg
            class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
            />
          </svg>
          Danh sách lồng tiếng
        </Link>
        <Link
          :href="route('profile.show')"
          :class="getMenuClasses('profile.show')"
        >
          <svg
            class="w-5 h-5 mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
            />
          </svg>
          Thông tin của bạn
        </Link>
        <Link
          :href="route('profile.orders')"
          :class="getMenuClasses('profile.orders')"
        >
          <svg
            class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M9 5h6m-6 4h6m-7 4h8m-9 8h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
            />
          </svg>
          Đơn hàng của bạn
        </Link>
        <Link
          :href="route('password.setting.show')"
          :class="getMenuClasses('password.setting.show')"
        >
          <svg
            class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
            />
          </svg>
          Đổi mật khẩu
        </Link>
        <a
          href="#"
          class="flex items-center px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors"
        >
          <svg
            class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
            />
          </svg>
          Lịch sử thi
        </a>
        <a
          href="#"
          class="flex items-center px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors"
        >
          <svg
            class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
            />
          </svg>
          Lịch sử tải tài liệu
        </a>
        <div class="border-t border-gray-200 pt-4 mt-4">
          <button
            @click="handleLogout"
            class="flex items-center w-full px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm font-medium text-gray-500 hover:text-gray-500 hover:bg-gray-100 rounded-lg transition-colors"
          >
            <svg
              class="w-4 h-4 sm:w-5 sm:h-5 mr-2 sm:mr-3"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
              />
            </svg>
            Đăng xuất
          </button>
        </div>
      </nav>
    </div>
  </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

// Determine if a menu item is active based on current route
const isActive = routeName => {
  const currentRoute = page.url;

  if (routeName === 'profile.show') {
    return (
      currentRoute.startsWith('/profile') &&
      !currentRoute.startsWith('/profile/voice-actings') &&
      !currentRoute.startsWith('/profile/orders') &&
      !currentRoute.includes('/password-setting') &&
      !currentRoute.includes('/profile-report')
    );
  }

  if (routeName === 'profile.voice-actings') {
    return currentRoute.startsWith('/profile/voice-actings');
  }

  if (routeName === 'password.setting.show') {
    return currentRoute.includes('/password-setting');
  }

  if (routeName === 'profile.report') {
    return currentRoute.includes('/profile-report');
  }

  if (routeName === 'profile.orders') {
    return currentRoute.startsWith('/profile/orders');
  }

  return false;
};

// Get active classes for menu items
const getMenuClasses = routeName => {
  const active = isActive(routeName);

  if (active) {
    return 'flex items-center px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm font-medium text-blue-600 bg-blue-50 rounded-lg';
  }

  return 'flex items-center px-3 sm:px-4 py-2 sm:py-3 text-xs sm:text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-50 rounded-lg transition-colors';
};

// Handle logout
const handleLogout = () => {
  if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
    // You can implement logout logic here
    // For now, we'll redirect to login page
    window.location.href = route('login');
  }
};
</script>
