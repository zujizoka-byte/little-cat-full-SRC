<template>
  <ImpersonationBanner />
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
                  class="h-6 w-auto sm:h-10"
                />
              </div>
            </Link>
          </div>
        </div>

        <!-- Navigation Menu -->
        <nav class="hidden md:flex items-center space-x-8">
          <Link
            :href="route('stories.index')"
            title="Stories"
            class="flex items-center gap-2 text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 18v-6a9 9 0 0118 0v6"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"
              />
            </svg>
            Stories
          </Link>
          <Link
            :href="route('books.index')"
            title="Books"
            class="flex items-center gap-2 text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 shrink-0"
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
            Books
          </Link>
          <Link
            :href="route('exams.index')"
            title="Quizs"
            class="flex items-center gap-2 text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
              />
            </svg>
            Quizs
          </Link>
          <Link
            :href="route('maths.index')"
            title="Maths"
            class="flex items-center gap-2 text-gray-700 hover:text-orange-600 font-medium transition-colors"
          >
            <svg
              class="w-4 h-4 shrink-0"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 00-1 1v1a2 2 0 11-4 0v-1a1 1 0 00-1-1H7a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"
              />
            </svg>
            Học toán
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
                <svg
                  class="mr-3 h-4 w-4"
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
                Thông tin cá nhân
              </Link>
              <Link
                :href="route('password.setting.show')"
                class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100"
              >
                <svg
                  class="mr-3 h-4 w-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M10.325 4.317a1 1 0 011.35-.936l.674.27a1 1 0 00.866 0l.674-.27a1 1 0 011.35.936l.04.731a1 1 0 00.538.84l.622.36a1 1 0 01.365 1.366l-.366.634a1 1 0 000 .866l.366.634a1 1 0 01-.365 1.366l-.622.36a1 1 0 00-.538.84l-.04.731a1 1 0 01-1.35.936l-.674-.27a1 1 0 00-.866 0l-.674.27a1 1 0 01-1.35-.936l-.04-.731a1 1 0 00-.538-.84l-.622-.36a1 1 0 01-.365-1.366l.366-.634a1 1 0 000-.866l-.366-.634a1 1 0 01.365-1.366l.622-.36a1 1 0 00.538-.84l.04-.731z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 9a3 3 0 100 6 3 3 0 000-6z"
                  />
                </svg>
                Đổi mật khẩu
              </Link>
              <hr class="my-1" />
              <a
                href="#"
                @click.prevent="logout"
                class="flex items-center px-4 py-2 text-sm text-gray-500 hover:text-gray-600 hover:bg-gray-50"
              >
                <svg
                  class="mr-3 h-4 w-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M17 16l4-4m0 0l-4-4m4 4H7"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M3 5h8a2 2 0 012 2v2m0 6v2a2 2 0 01-2 2H3"
                  />
                </svg>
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

  <!-- ===== MOBILE BOTTOM NAV ===== -->
  <nav
    class="fixed bottom-0 left-0 right-0 z-50 bg-white border-t border-gray-200 shadow-[0_-2px_12px_rgba(0,0,0,0.08)] flex md:hidden"
  >
    <Link :href="route('stories.index')" class="mobile-nav-tab">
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
          d="M3 18v-6a9 9 0 0118 0v6"
        />
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M21 19a2 2 0 01-2 2h-1a2 2 0 01-2-2v-3a2 2 0 012-2h3zM3 19a2 2 0 002 2h1a2 2 0 002-2v-3a2 2 0 00-2-2H3z"
        />
      </svg>
      <span>Stories</span>
    </Link>
    <Link :href="route('books.index')" class="mobile-nav-tab">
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
          d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
        />
      </svg>
      <span>Books</span>
    </Link>
    <Link :href="route('exams.index')" class="mobile-nav-tab">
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
          d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
        />
      </svg>
      <span>Quizs</span>
    </Link>
    <Link :href="route('maths.index')" class="mobile-nav-tab">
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
          d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 00-1 1v1a2 2 0 11-4 0v-1a1 1 0 00-1-1H7a1 1 0 01-1-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"
        />
      </svg>
      <span>Học toán</span>
    </Link>
  </nav>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import ImpersonationBanner from '@/Components/ImpersonationBanner.vue';
import logoImage from '@/assets/img/logo.png';
import avatarDefault from '@/assets/img/avatar-default.png';

// Get auth data from Inertia
const page = usePage();
const user = page.props.auth?.user || null;

// Computed property for user avatar
const userAvatar = computed(() => {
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

<style scoped>
.mobile-nav-tab {
  flex: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 3px;
  padding: 8px 4px;
  font-size: 11px;
  font-weight: 600;
  color: #6b7280;
  text-decoration: none;
  cursor: pointer;
  background: none;
  border: none;
  transition:
    color 0.15s,
    background 0.15s;
  min-width: 0;
  height: 64px;
  position: relative;
}
.mobile-nav-tab:active {
  background: rgba(234, 88, 12, 0.06);
  color: #ea580c;
}
.mobile-nav-tab:hover {
  color: #ea580c;
}
</style>
