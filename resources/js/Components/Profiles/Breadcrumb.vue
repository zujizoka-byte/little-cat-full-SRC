<template>
  <!-- Breadcrumb -->
  <div ref="breadcrumbRef" class="bg-white border-b relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
      <div class="flex items-center justify-between">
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

        <!-- Nút menu sidebar — chỉ hiện trên mobile/tablet -->
        <button
          type="button"
          class="lg:hidden flex items-center justify-center w-9 h-9 rounded-lg text-gray-500 hover:bg-gray-100 transition-colors"
          aria-label="Menu trang cá nhân"
          @click.stop="toggleMenu"
        >
          <!-- Hamburger khi đóng -->
          <svg
            v-if="!menuOpen"
            class="w-5 h-5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M4 6h16M4 12h16M4 18h16"
            />
          </svg>
          <!-- X khi mở -->
          <svg
            v-else
            class="w-5 h-5"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>
    </div>

    <!-- Dropdown menu sidebar (mobile/tablet only) -->
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0 -translate-y-1"
      enter-to-class="opacity-100 translate-y-0"
      leave-active-class="transition duration-100 ease-in"
      leave-from-class="opacity-100 translate-y-0"
      leave-to-class="opacity-0 -translate-y-1"
    >
      <div
        v-if="menuOpen"
        class="lg:hidden absolute left-0 right-0 top-full z-50 bg-white border-b border-gray-200 shadow-lg px-4 py-3"
      >
        <nav class="space-y-1">
          <Link
            :href="route('profile.report')"
            :class="getMobileMenuClass('profile.report')"
            @click="menuOpen = false"
          >
            <svg
              class="w-5 h-5 mr-3 shrink-0"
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
            :class="getMobileMenuClass('profile.voice-actings')"
            @click="menuOpen = false"
          >
            <svg
              class="w-5 h-5 mr-3 shrink-0"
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
            :class="getMobileMenuClass('profile.show')"
            @click="menuOpen = false"
          >
            <svg
              class="w-5 h-5 mr-3 shrink-0"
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
            :class="getMobileMenuClass('profile.orders')"
            @click="menuOpen = false"
          >
            <svg
              class="w-5 h-5 mr-3 shrink-0"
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
            :class="getMobileMenuClass('password.setting.show')"
            @click="menuOpen = false"
          >
            <svg
              class="w-5 h-5 mr-3 shrink-0"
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
          <div class="border-t border-gray-100 pt-2 mt-2">
            <button
              type="button"
              class="flex items-center w-full px-4 py-2.5 text-sm font-medium text-gray-500 hover:bg-gray-50 rounded-lg transition-colors"
              @click="handleLogout"
            >
              <svg
                class="w-5 h-5 mr-3 shrink-0"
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
    </Transition>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();
const menuOpen = ref(false);
const breadcrumbRef = ref(null);

const toggleMenu = () => {
  menuOpen.value = !menuOpen.value;
};

const handleClickOutside = e => {
  if (
    menuOpen.value &&
    breadcrumbRef.value &&
    !breadcrumbRef.value.contains(e.target)
  ) {
    menuOpen.value = false;
  }
};

onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onBeforeUnmount(() => {
  document.removeEventListener('click', handleClickOutside);
});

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
  if (routeName === 'profile.voice-actings')
    return currentRoute.startsWith('/profile/voice-actings');
  if (routeName === 'password.setting.show')
    return currentRoute.includes('/password-setting');
  if (routeName === 'profile.report')
    return currentRoute.includes('/profile-report');
  if (routeName === 'profile.orders')
    return currentRoute.startsWith('/profile/orders');
  return false;
};

const getMobileMenuClass = routeName => {
  const base =
    'flex items-center px-4 py-2.5 text-sm font-medium rounded-lg transition-colors';
  return isActive(routeName)
    ? `${base} text-blue-600 bg-blue-50`
    : `${base} text-gray-700 hover:text-gray-900 hover:bg-gray-50`;
};

const handleLogout = () => {
  if (confirm('Bạn có chắc chắn muốn đăng xuất?')) {
    window.location.href = route('login');
  }
};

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
