<template>
  <header
    class="bg-white shadow-sm border-b border-gray-200 fixed top-0 left-0 right-0 z-40"
  >
    <div class="px-3 sm:px-4 lg:px-6 py-3 lg:py-2">
      <div class="flex items-center justify-between w-full">
        <!-- Left side: Logo and Admin title -->
        <div class="flex items-center space-x-4">
          <!-- Logo -->
          <Link
            :href="route('admin.dashboard')"
            class="flex items-center space-x-2 sm:space-x-3"
          >
            <div
              class="w-7 h-7 sm:w-8 sm:h-8 bg-blue-600 rounded-lg flex items-center justify-center"
            >
              <svg
                class="w-4 h-4 sm:w-5 sm:h-5 text-white"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                ></path>
              </svg>
            </div>
            <span
              class="text-lg sm:text-xl font-bold text-gray-800 hidden sm:block lg:block"
              >Admin Panel</span
            >
            <span class="text-sm font-bold text-gray-800 sm:hidden">Admin</span>
          </Link>
        </div>

        <!-- Right side: User menu and actions -->
        <div class="flex items-center space-x-1 sm:space-x-2 lg:space-x-4">
          <!-- Back to Site -->
          <Link
            :href="route('dashboard')"
            class="px-2 py-1.5 sm:px-3 sm:py-2 text-xs sm:text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors hidden lg:block"
          >
            ← Xem trang
          </Link>

          <!-- Mobile Back Button -->
          <Link
            :href="route('dashboard')"
            class="p-1.5 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors lg:hidden"
            title="Về trang chính"
          >
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              ></path>
            </svg>
          </Link>

          <!-- Admin User Dropdown -->
          <div class="relative" ref="dropdownRef">
            <button
              @click="toggleDropdown"
              class="flex items-center space-x-1 sm:space-x-2 lg:space-x-3 px-2 py-1.5 sm:px-3 sm:py-2 text-gray-700 hover:bg-gray-100 rounded-lg transition-colors"
            >
              <div
                class="w-7 h-7 sm:w-8 sm:h-8 bg-blue-600 rounded-full flex items-center justify-center"
              >
                <span class="text-white font-semibold text-xs sm:text-sm">
                  {{ user?.name?.charAt(0)?.toUpperCase() || 'A' }}
                </span>
              </div>
              <div class="text-left hidden md:block">
                <div class="font-medium text-sm">
                  {{ user?.name || 'Admin' }}
                </div>
                <div class="text-xs text-gray-500">
                  {{ getUserTypeLabel() }}
                </div>
              </div>
              <svg
                class="w-4 h-4 text-gray-500 hidden sm:block"
                :class="{ 'rotate-180': isDropdownOpen }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 9l-7 7-7-7"
                ></path>
              </svg>
            </button>

            <!-- Dropdown menu -->
            <div
              v-show="isDropdownOpen"
              class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-1 z-50"
            >
              <div class="px-4 py-2 border-b border-gray-200">
                <p class="text-sm font-medium text-gray-900">
                  {{ user?.name || 'Admin' }}
                </p>
                <p class="text-xs text-gray-500">
                  {{ user?.email || 'admin@example.com' }}
                </p>
              </div>

              <Link
                :href="route('profile.show')"
                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
              >
                <svg
                  class="w-4 h-4 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                  ></path>
                </svg>
                Thông tin cá nhân
              </Link>

              <Link
                :href="route('admin.settings.index')"
                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
              >
                <svg
                  class="w-4 h-4 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"
                  ></path>
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                  ></path>
                </svg>
                Cài đặt hệ thống
              </Link>

              <hr class="my-1" />

              <button
                @click="logout"
                class="flex items-center w-full px-4 py-2 text-sm text-red-600 hover:bg-red-50 transition-colors"
              >
                <svg
                  class="w-4 h-4 mr-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"
                  ></path>
                </svg>
                Đăng xuất
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

// Get auth data from Inertia
const page = usePage();
const user = page.props.auth?.user || null;

// Dropdown state
const isDropdownOpen = ref(false);
const dropdownRef = ref(null);

// Sidebar toggle (for mobile)
const toggleSidebar = () => {
  // This would emit an event to toggle sidebar visibility
  // Implementation depends on your sidebar component
  window.dispatchEvent(new CustomEvent('toggle-admin-sidebar'));
};

// Toggle dropdown
const toggleDropdown = () => {
  isDropdownOpen.value = !isDropdownOpen.value;
};

// Close dropdown when clicking outside
const handleClickOutside = event => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    isDropdownOpen.value = false;
  }
};

// Get user type label
const getUserTypeLabel = () => {
  if (!user?.type) return 'Administrator';

  const typeLabels = {
    1: 'Member',
    2: 'Parent',
    3: 'Administrator',
  };

  return typeLabels[user.type] || 'Administrator';
};

// Logout function
const logout = () => {
  router.post(route('logout'));
};

// Add/remove event listener
onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});
</script>

<style scoped>
/* Additional styles if needed */
</style>
