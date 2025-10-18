<template>
  <!-- Header -->
  <header class="sticky top-0 z-50 bg-white shadow-sm border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-1">
      <div class="flex justify-between items-center h-16">
        <div class="flex items-center">
          <!-- Logo -->
          <div class="flex-shrink-0">
            <Link href="/" class="flex items-center">
              <div class="h-10 flex items-center justify-center">
                <img
                  :src="logoImage"
                  alt="Little Cat | Nền tảng thi trực tuyến"
                  class="h-10 w-auto"
                />
              </div>
            </Link>
          </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="hidden md:flex items-center space-x-8">
          <Link
            href="/"
            title="Luyện thi"
            class="flex items-center text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
              />
            </svg>
            Luyện thi
          </Link>
          <Link
            href="/"
            title="Tài liệu"
            class="flex items-center text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
              />
            </svg>
            Tài liệu
          </Link>
          <Link
            href="/"
            title="Môn học"
            class="flex items-center text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
              />
            </svg>
            Môn học
          </Link>
          <Link
            href="/"
            title="Bảng xếp hạng"
            class="flex items-center text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
              />
            </svg>
            Bảng xếp hạng
          </Link>
          <Link
            :href="route('profile.report')"
            title="Quản lý học tập"
            class="flex items-center text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
              />
            </svg>
            Quản lý học tập
          </Link>
        </nav>

        <div class="flex items-center space-x-4">
          <!-- Authenticated User Profile -->
          <div v-if="user" class="relative">
            <button
              @click="toggleProfileDropdown"
              class="flex items-center space-x-2 text-sm font-medium text-gray-700 hover:text-gray-900 transition-colors"
            >
              <span>{{ user.name }}</span>
              <div class="h-8 w-8 rounded-full overflow-hidden">
                <img
                  :src="userAvatar"
                  :alt="user.name"
                  class="h-8 w-8 object-contain"
                />
              </div>
            </button>

            <!-- Profile Dropdown -->
            <div
              v-if="showProfileDropdown"
              class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50 border border-gray-200"
            >
              <Link
                href="/profile"
                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
              >
                <ion-icon
                  name="person-circle-outline"
                  class="mr-3 h-4 w-4"
                ></ion-icon>
                Thông tin cá nhân
              </Link>
              <Link
                :href="route('password.setting.show')"
                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
              >
                <ion-icon
                  name="settings-outline"
                  class="mr-3 h-4 w-4"
                ></ion-icon>
                Đổi mật khẩu
              </Link>
              <hr class="my-1" />
              <a
                href="#"
                @click.prevent="logout"
                class="flex items-center px-4 py-2 text-sm text-gray-500 hover:text-gray-600 hover:bg-gray-50"
              >
                <ion-icon
                  name="log-out-outline"
                  class="mr-3 h-4 w-4"
                ></ion-icon>
                Đăng xuất
              </a>
            </div>
          </div>

          <!-- Guest User - Login/Register Buttons -->
          <div v-else class="flex items-center space-x-3">
            <Link
              :href="route('login')"
              class="btn-primary-custom flex items-center"
            >
              <svg
                class="w-4 h-4 mr-2"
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
              Đăng nhập
            </Link>
          </div>
        </div>
      </div>
    </div>
  </header>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import logoImage from '@/assets/img/logo.png';
import avatarDefault from '@/assets/img/avatar-default.png';

// Get auth data from Inertia
const page = usePage();
const user = page.props.auth?.user || null;

// Computed property for user avatar
const userAvatar = computed(() => {
  console.log('User profile', user);

  if (user?.avatar) {
    return user.avatar;
  }
  return avatarDefault;
});

// Profile dropdown state
const showProfileDropdown = ref(false);

// Toggle profile dropdown
const toggleProfileDropdown = () => {
  showProfileDropdown.value = !showProfileDropdown.value;
};

// Close dropdown when clicking outside
const closeDropdown = event => {
  if (!event.target.closest('.relative')) {
    showProfileDropdown.value = false;
  }
};

// Logout function
const logout = () => {
  router.post(route('logout'));
};

// Add event listeners
onMounted(() => {
  document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdown);
});
</script>
