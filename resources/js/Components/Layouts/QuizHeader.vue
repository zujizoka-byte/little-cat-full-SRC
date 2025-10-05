<template>
  <!-- Quiz Header -->
  <header class="sticky top-0 z-40 bg-white shadow-sm border-b border-gray-200">
    <!-- Mobile Layout (sm and below) -->
    <div class="block sm:hidden">
      <!-- Top row: Logo and User -->
      <div class="flex items-center justify-between h-12 px-4">
        <!-- Logo -->
        <div class="flex items-center">
          <img
            :src="logoImage"
            alt="Little Cat | Nền tảng thi trực tuyến"
            class="h-6 w-auto"
          />
        </div>

        <!-- User Info -->
        <div v-if="user" class="flex items-center space-x-2">
          <div class="h-6 w-6 rounded-full overflow-hidden">
            <img
              :src="userAvatar"
              :alt="user.name"
              class="h-6 w-6 object-contain"
            />
          </div>
          <span class="text-xs font-medium text-gray-900 truncate max-w-20">{{
            user.name
          }}</span>
        </div>
        <div v-else>
          <a
            :href="route('login')"
            class="text-xs px-2 py-1 bg-blue-600 text-white rounded"
            >Đăng nhập</a
          >
        </div>
      </div>

      <!-- Bottom row: Back button, Quiz info, and Status -->
      <div
        class="flex items-center justify-between h-12 px-4 border-t border-gray-100"
      >
        <!-- Left: Back Button -->
        <button
          @click="goBack"
          class="flex items-center px-2 py-1 text-xs font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded transition-colors"
          title="Quay lại"
        >
          <svg
            class="w-4 h-4 mr-1"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M10 19l-7-7m0 0l7-7m-7 7h18"
            />
          </svg>
          <span class="hidden xs:inline">Quay lại</span>
        </button>

        <!-- Center: Quiz Title -->
        <div class="flex-1 mx-2 min-w-0">
          <h1 class="text-normal font-semibold text-gray-900 truncate">
            {{ quiz.title }}
          </h1>
        </div>

        <!-- Right: Status Tags -->
        <div class="flex items-center space-x-1">
          <!-- Timer Tag -->
          <div
            class="flex items-center px-2 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium"
          >
            <svg
              class="w-3 h-3 mr-1"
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
            <span class="hidden xs:inline">{{ quiz.time_limit_label }}</span>
            <span class="xs:hidden">{{ quiz.time_limit_label }}</span>
          </div>

          <!-- Status Tag -->
          <div
            class="flex items-center px-2 py-1 bg-green-100 text-green-800 rounded-full text-xs font-medium"
          >
            <svg
              class="w-3 h-3 mr-1"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            <span class="hidden xs:inline">Đang làm bài</span>
            <span class="xs:hidden">Làm bài</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Desktop Layout (sm and above) -->
    <div class="hidden sm:block">
      <!-- Logo - Outside container, aligned to left edge -->
      <div class="absolute left-0 top-0 h-16 flex items-center pl-4">
        <div class="h-8 flex items-center justify-center">
          <img
            :src="logoImage"
            alt="Little Cat | Nền tảng thi trực tuyến"
            class="h-8 w-auto ml-4"
          />
        </div>
      </div>

      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <!-- Left: Back Button and Quiz Info -->
          <div class="flex items-center space-x-4">
            <!-- Back Button -->
            <button
              @click="goBack"
              class="flex items-center px-3 py-2 text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors"
              title="Quay lại"
            >
              <svg
                class="w-5 h-5 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M10 19l-7-7m0 0l7-7m-7 7h18"
                />
              </svg>
              Quay lại
            </button>

            <!-- Divider -->
            <div class="h-6 w-px bg-gray-300"></div>

            <!-- Quiz Info -->
            <div class="flex items-center space-x-3">
              <!-- Quiz Title -->
              <div>
                <h1
                  class="text-lg font-semibold text-gray-900 truncate max-w-md lg:max-w-lg xl:max-w-xl"
                >
                  {{ quiz.title }}
                </h1>
                <p
                  class="text-normal text-gray-500 truncate max-w-md lg:max-w-lg xl:max-w-xl"
                >
                  {{ quiz.subject?.name }}
                  Đề thi trạng nguyên tiếng việt năm 2025 - 2026
                </p>
              </div>
            </div>
          </div>

          <!-- Center: Info Tags (hidden on small screens, shown on medium+) -->
          <div class="hidden md:flex items-center space-x-3">
            <!-- Timer Tag -->
            <div
              class="flex items-center px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-medium"
            >
              <svg
                class="w-4 h-4 mr-1"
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
              Thời gian: {{ quiz.time_limit_label }}
            </div>

            <!-- Status Tag -->
            <div
              class="flex items-center px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium"
            >
              <svg
                class="w-4 h-4 mr-1"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              Đang làm bài
            </div>
          </div>

          <!-- Right: User Info -->
          <div class="flex items-center space-x-6">
            <!-- User Info -->
            <div v-if="user" class="flex items-center space-x-2">
              <div class="text-sm text-gray-600 font-medium hidden lg:block">
                Người thi:
              </div>
              <div class="flex items-center space-x-2">
                <div class="h-6 w-6 rounded-full overflow-hidden">
                  <img
                    :src="userAvatar"
                    :alt="user.name"
                    class="h-8 w-8 object-contain"
                  />
                </div>
                <span
                  class="text-sm font-medium text-gray-900 pr-5 truncate max-w-32 lg:max-w-none"
                  >{{ user.name }}</span
                >
              </div>
            </div>

            <!-- Guest User - Login Button -->
            <div v-else class="flex items-center space-x-3">
              <a :href="route('login')" class="btn-primary-custom">
                Đăng nhập
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Exit Confirmation Modal -->
  <Modal
    :is-open="showExitModal"
    title="Xác nhận thoát"
    message="Bạn có chắc chắn muốn thoát? Tiến trình làm bài sẽ bị mất."
    confirm-text="Thoát"
    cancel-text="Hủy"
    icon="warning"
    confirm-class="bg-red-600 hover:bg-red-700 text-white"
    @confirm="handleExitConfirm"
    @cancel="handleExitCancel"
    @close="handleExitCancel"
  />
</template>

<script setup>
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import logoImage from '@/assets/img/logo.png';
import avatarDefault from '@/assets/img/avatar-default.png';
import Modal from '@/Components/Common/Modal.vue';

defineProps({
  quiz: {
    type: Object,
    required: true,
  },
});

// Get auth data from Inertia
const page = usePage();
const user = page.props.auth?.user || null;

// Modal state
const showExitModal = ref(false);

// Computed property for user avatar
const userAvatar = computed(() => {
  if (user?.avatar) {
    return user.avatar;
  }
  return avatarDefault;
});

const goBack = () => {
  showExitModal.value = true;
};

const handleExitConfirm = () => {
  showExitModal.value = false;
  router.visit('/');
};

const handleExitCancel = () => {
  showExitModal.value = false;
};
</script>
