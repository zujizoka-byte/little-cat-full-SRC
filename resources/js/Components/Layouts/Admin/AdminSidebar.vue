<template>
  <aside
    :class="[
      'w-72 bg-white shadow-lg border-r border-gray-200 transition-transform duration-300 z-30 min-h-screen',
      'fixed top-18px left-0 h-screen',
      { '-translate-x-full lg:translate-x-0': !isSidebarOpen },
      { 'translate-x-0': isSidebarOpen },
    ]"
  >
    <div class="flex flex-col h-full sidebar_inner">
      <!-- Navigation Menu -->
      <nav class="flex-1 px-6 py-6 space-y-2 overflow-y-auto">
        <!-- MOD: chỉ hiện Quản lý sách -->
        <template v-if="isMod">
          <SidebarItem
            :href="route('admin.books.index')"
            :active="route().current('admin.books.*')"
            label="Quản lý sách"
            :icon="BookmarkSquareIcon"
          />
          <SidebarItem
            v-if="canViewBugReports"
            :href="route('admin.bug-reports.index')"
            :active="route().current('admin.bug-reports.*')"
            label="Báo lỗi Stories"
            :icon="BugAntIcon"
          />
        </template>

        <!-- ADMIN: toàn bộ menu -->
        <template v-else>
          <!-- Dashboard -->
          <SidebarItem
            :href="route('admin.dashboard')"
            :active="route().current('admin.dashboard')"
            label="Tổng quan"
            :icon="HomeIcon"
          />

          <!-- Content Management Section -->
          <div class="pt-6">
            <h3
              class="px-2 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3"
            >
              Quản lý nội dung
            </h3>

            <div class="space-y-1">
              <SidebarItem
                :href="route('admin.topics.index')"
                :active="route().current('admin.topics.*')"
                label="Quản lý chủ đề"
                :badge="topicCount"
                :icon="TagIcon"
              />

              <SidebarItem
                :href="route('admin.stories.index')"
                :active="route().current('admin.stories.*')"
                label="Quản lý Stories"
                :icon="FilmIcon"
              />

              <SidebarItem
                :href="route('admin.tags.index')"
                :active="route().current('admin.tags.*')"
                label="Quản lý tag"
                :icon="HashtagIcon"
              />

              <SidebarItem
                :href="route('admin.categories.index')"
                :active="route().current('admin.categories.*')"
                label="Quản lý categories"
                :icon="RectangleStackIcon"
              />

              <SidebarItem
                :href="route('admin.subjects.index')"
                :active="route().current('admin.subjects.*')"
                label="Quản lý môn học"
                :badge="subjectCount"
                :icon="BookOpenIcon"
              />

              <SidebarItem
                :href="route('admin.quizzes.index')"
                :active="route().current('admin.quizzes.*')"
                label="Quản lý bài thi"
                :badge="quizCount"
                :icon="AcademicCapIcon"
              />

              <SidebarItem
                :href="route('admin.questions.index')"
                :active="route().current('admin.questions.*')"
                label="Quản lý câu hỏi"
                :badge="questionCount"
                :icon="QuestionMarkCircleIcon"
              />

              <SidebarItem
                :href="route('admin.books.index')"
                :active="route().current('admin.books.*')"
                label="Quản lý sách"
                :icon="BookmarkSquareIcon"
              />
            </div>
          </div>

          <!-- User Management Section -->
          <div class="pt-6">
            <h3
              class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3"
            >
              Quản lý người dùng
            </h3>

            <div class="space-y-1">
              <SidebarItem
                :href="route('admin.users.index')"
                :active="route().current('admin.users.*')"
                label="Quản lý người dùng"
                :badge="userCount"
                :icon="UsersIcon"
              />

              <SidebarItem
                :href="route('admin.story-access.verified-otps.index')"
                :active="route().current('admin.story-access.verified-otps.*')"
                label="Email xác thực Stories"
                :icon="ShieldCheckIcon"
              />

              <SidebarItem
                :href="route('admin.orders.index')"
                :active="route().current('admin.orders.*')"
                label="Đơn hàng"
                :icon="ClipboardDocumentListIcon"
              />

              <SidebarItem
                v-if="canViewBugReports"
                :href="route('admin.bug-reports.index')"
                :active="route().current('admin.bug-reports.*')"
                label="Báo lỗi Stories"
                :icon="BugAntIcon"
              />

              <SidebarItem
                :href="route('admin.exam-results.index')"
                :active="route().current('admin.exam-results.*')"
                label="Lịch sử làm bài"
                :icon="ChartBarIcon"
              />
            </div>
          </div>

          <!-- System Section -->
          <div class="pt-6">
            <h3
              class="px-4 text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3"
            >
              Hệ thống
            </h3>

            <div class="space-y-1">
              <SidebarItem
                :href="route('admin.settings.index')"
                :active="route().current('admin.settings.index')"
                label="Cài đặt"
                :icon="CogIcon"
              />
            </div>
          </div>
        </template>
      </nav>

      <!-- Sidebar Footer -->
      <div class="px-6 py-4 border-t border-gray-200">
        <div class="text-xs text-gray-500">
          <div class="font-semibold">Admin Panel</div>
          <div class="mt-1">Version 1.0.0</div>
        </div>
      </div>
    </div>
  </aside>
</template>

<script setup>
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';
import { usePage } from '@inertiajs/vue3';
import SidebarItem from '../SidebarItem.vue';
import {
  HomeIcon,
  BookOpenIcon,
  BookmarkSquareIcon,
  AcademicCapIcon,
  QuestionMarkCircleIcon,
  UsersIcon,
  ChartBarIcon,
  CogIcon,
  TagIcon,
  HashtagIcon,
  RectangleStackIcon,
  FilmIcon,
  ClipboardDocumentListIcon,
  ShieldCheckIcon,
  BugAntIcon,
} from '@heroicons/vue/24/outline';

const userType = computed(() => usePage().props.auth?.user?.type ?? null);

const isMod = computed(() => userType.value === 4);

const canViewBugReports = computed(
  () => userType.value === 3 || userType.value === 4
);

// Props for counts (would come from backend)
defineProps({
  questionCount: {
    type: [Number, String],
    default: null,
  },
  subjectCount: {
    type: [Number, String],
    default: null,
  },
  quizCount: {
    type: [Number, String],
    default: null,
  },
  userCount: {
    type: [Number, String],
    default: null,
  },
  topicCount: {
    type: [Number, String],
    default: null,
  },
});

// Sidebar state
const isSidebarOpen = ref(false);
</script>

<style scoped>
/* Custom scrollbar for sidebar */
.overflow-y-auto::-webkit-scrollbar {
  width: 4px;
}

.overflow-y-auto::-webkit-scrollbar-track {
  background: transparent;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
  background: #e5e7eb;
  border-radius: 4px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
  background: #d1d5db;
}

.sidebar_inner {
  width: 300px;
  height: 100vh;
  overflow-y: auto;
}
</style>
