<template>
  <AdminLayout>
    <!-- Main Content -->
    <div class="space-y-6">
      <!-- Statistics Cards -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Users -->
        <StatCard
          title="Tổng người dùng"
          :value="statistics.totalUsers"
          icon="users"
          color="blue"
          :trend="{ value: 12, direction: 'up' }"
        />

        <!-- Total Questions -->
        <StatCard
          title="Tổng câu hỏi"
          :value="statistics.totalQuestions"
          icon="question-mark-circle"
          color="green"
          :trend="{ value: 8, direction: 'up' }"
        />

        <!-- Total Quizzes -->
        <StatCard
          title="Tổng bài thi"
          :value="statistics.totalQuizzes"
          icon="clipboard-document-list"
          color="yellow"
          :trend="{ value: 5, direction: 'up' }"
        />

        <!-- Total Attempts -->
        <StatCard
          title="Lượt thi"
          :value="statistics.totalAttempts"
          icon="chart-bar"
          color="purple"
          :trend="{ value: 3, direction: 'down' }"
        />
      </div>

      <!-- Quick Actions -->
      <div class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6">
        <h2 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">
          Thao tác nhanh
        </h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
          <Link
            :href="route('admin.questions.create')"
            class="p-4 border border-gray-200 rounded-lg hover:border-blue-300 hover:shadow-md transition-all"
          >
            <div class="flex items-center space-x-2 sm:space-x-3">
              <div
                class="w-8 h-8 sm:w-10 sm:h-10 bg-blue-100 rounded-lg flex items-center justify-center"
              >
                <svg
                  class="w-4 h-4 sm:w-6 sm:h-6 text-blue-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                  ></path>
                </svg>
              </div>
              <div>
                <h3 class="text-sm sm:text-base font-medium text-gray-900">
                  Tạo câu hỏi mới
                </h3>
                <p class="text-xs sm:text-sm text-gray-500">
                  Thêm câu hỏi vào ngân hàng
                </p>
              </div>
            </div>
          </Link>

          <Link
            :href="route('admin.quizzes.create')"
            class="p-4 border border-gray-200 rounded-lg hover:border-green-300 hover:shadow-md transition-all"
          >
            <div class="flex items-center space-x-2 sm:space-x-3">
              <div
                class="w-8 h-8 sm:w-10 sm:h-10 bg-green-100 rounded-lg flex items-center justify-center"
              >
                <svg
                  class="w-4 h-4 sm:w-6 sm:h-6 text-green-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                  ></path>
                </svg>
              </div>
              <div>
                <h3 class="text-sm sm:text-base font-medium text-gray-900">
                  Tạo bài thi mới
                </h3>
                <p class="text-xs sm:text-sm text-gray-500">Tạo bài kiểm tra</p>
              </div>
            </div>
          </Link>

          <Link
            :href="route('admin.users.index')"
            class="p-4 border border-gray-200 rounded-lg hover:border-purple-300 hover:shadow-md transition-all"
          >
            <div class="flex items-center space-x-2 sm:space-x-3">
              <div
                class="w-8 h-8 sm:w-10 sm:h-10 bg-purple-100 rounded-lg flex items-center justify-center"
              >
                <svg
                  class="w-4 h-4 sm:w-6 sm:h-6 text-purple-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"
                  ></path>
                </svg>
              </div>
              <div>
                <h3 class="text-sm sm:text-base font-medium text-gray-900">
                  Quản lý người dùng
                </h3>
                <p class="text-xs sm:text-sm text-gray-500">
                  Xem và quản lý users
                </p>
              </div>
            </div>
          </Link>
        </div>
      </div>

      <!-- Recent Activity -->
      <div class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6">
        <h2 class="text-base sm:text-lg font-semibold text-gray-900 mb-4">
          Hoạt động gần đây
        </h2>
        <div class="space-y-4">
          <div
            v-for="activity in recentActivities"
            :key="activity.id"
            class="flex items-center space-x-4"
          >
            <div class="w-2 h-2 bg-blue-500 rounded-full"></div>
            <div class="flex-1">
              <p class="text-sm text-gray-900">{{ activity.description }}</p>
              <p class="text-xs text-gray-500">{{ activity.time }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import StatCard from '@/Components/Admin/StatCard.vue';

// Props from backend
defineProps({
  statistics: {
    type: Object,
    required: true,
  },
  recentActivities: {
    type: Array,
    default: () => [],
  },
});
</script>
