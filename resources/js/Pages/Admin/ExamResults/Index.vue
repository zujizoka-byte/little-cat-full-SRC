<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Lịch sử làm bài
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Quản lý và xem lịch sử làm bài của học viên
          </p>
        </div>
        <div class="flex space-x-2">
          <button
            @click="exportData"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-green-600 text-white text-sm sm:text-base rounded-lg hover:bg-green-700 transition-colors flex items-center space-x-2"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
              ></path>
            </svg>
            <span class="hidden sm:block">Xuất dữ liệu</span>
            <span class="sm:hidden">Xuất</span>
          </button>
        </div>
      </div>
    </template>

    <!-- Filters -->
    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Tên học viên, email hoặc bài thi..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Học viên</label
          >
          <select
            v-model="filtersLocal.user_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả học viên</option>
            <option v-for="user in users" :key="user.id" :value="user.id">
              {{ user.name }} ({{ user.email }})
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Bài thi</label
          >
          <select
            v-model="filtersLocal.quiz_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả bài thi</option>
            <option v-for="quiz in quizzes" :key="quiz.id" :value="quiz.id">
              {{ quiz.title }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Điểm số</label
          >
          <div class="flex space-x-2">
            <input
              v-model="filtersLocal.min_score"
              type="number"
              placeholder="Từ"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              @input="handleFilter"
            />
            <input
              v-model="filtersLocal.max_score"
              type="number"
              placeholder="Đến"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              @input="handleFilter"
            />
          </div>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Từ ngày</label
          >
          <input
            v-model="filtersLocal.date_from"
            type="date"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Đến ngày</label
          >
          <input
            v-model="filtersLocal.date_to"
            type="date"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          />
        </div>
      </div>
    </div>

    <!-- Results Table -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-medium text-gray-900">
            Danh sách lịch sử làm bài ({{ attempts.total }} kết quả)
          </h3>
          <div class="flex items-center space-x-2">
            <button
              v-if="selectedAttempts.length > 0"
              @click="bulkDelete"
              class="px-3 py-1 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition-colors"
            >
              Xóa đã chọn ({{ selectedAttempts.length }})
            </button>
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left">
                <input
                  type="checkbox"
                  :checked="allSelected"
                  @change="toggleSelectAll"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Học viên
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell"
              >
                Bài thi
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell"
              >
                Điểm số
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Kết quả
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Thời gian
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Ngày thi
              </th>
              <th
                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr
              v-for="attempt in attempts.data"
              :key="attempt.id"
              class="hover:bg-gray-50"
            >
              <td class="px-6 py-4 whitespace-nowrap">
                <input
                  type="checkbox"
                  :value="attempt.id"
                  v-model="selectedAttempts"
                  class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
              </td>
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <img
                      v-if="attempt.user.avatar"
                      class="h-10 w-10 rounded-full object-cover"
                      :src="attempt.user.avatar"
                      :alt="attempt.user.name"
                    />
                    <div
                      v-else
                      class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center"
                    >
                      <svg
                        class="h-6 w-6 text-gray-600"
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
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">
                      {{ attempt.user.name }}
                    </div>
                    <div class="text-xs text-gray-500 sm:hidden">
                      {{ attempt.quiz.title }}
                    </div>
                    <div class="text-xs text-gray-500 sm:hidden">
                      {{ attempt.score }}/{{ attempt.total_questions }} điểm
                    </div>
                  </div>
                </div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-sm text-gray-900"
              >
                {{ attempt.quiz.title }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-sm text-gray-900"
              >
                <div class="flex items-center space-x-2">
                  <span class="font-medium"
                    >{{ attempt.score }}/{{ attempt.total_questions }}</span
                  >
                  <span
                    :class="getScoreColor(attempt.percentage)"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                  >
                    {{ attempt.percentage }}%
                  </span>
                </div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                <div class="text-xs">
                  <div class="text-green-600">
                    ✓ {{ attempt.correct_answers }} đúng
                  </div>
                  <div class="text-red-600">
                    ✗ {{ attempt.wrong_answers }} sai
                  </div>
                </div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                {{ formatTime(attempt.time_taken) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                {{ formatDate(attempt.completed_at) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
              >
                <div class="flex justify-end space-x-1 sm:space-x-2">
                  <Link
                    :href="route('admin.exam-results.show', attempt.id)"
                    class="text-blue-600 hover:text-blue-700 p-1.5 sm:p-1 rounded hover:bg-blue-50"
                    title="Xem chi tiết"
                  >
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                      ></path>
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                      ></path>
                    </svg>
                  </Link>
                  <button
                    @click="confirmDelete(attempt)"
                    class="text-red-600 hover:text-red-700 p-1.5 sm:p-1 rounded hover:bg-red-50"
                    title="Xóa"
                  >
                    <svg
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                      ></path>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <Pagination
          :links="attempts.links"
          :pagination="{
            from: attempts.from,
            to: attempts.to,
            total: attempts.total,
            current_page: attempts.current_page,
            per_page: attempts.per_page,
          }"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  attempts: { type: Object, required: true },
  users: { type: Array, default: () => [] },
  quizzes: { type: Array, default: () => [] },
  filters: { type: Object, default: () => ({}) },
});

const filtersLocal = ref({
  search: props.filters.search || '',
  user_id: props.filters.user_id || '',
  quiz_id: props.filters.quiz_id || '',
  date_from: props.filters.date_from || '',
  date_to: props.filters.date_to || '',
  min_score: props.filters.min_score || '',
  max_score: props.filters.max_score || '',
});

const selectedAttempts = ref([]);

const allSelected = computed(() => {
  return (
    props.attempts.data.length > 0 &&
    selectedAttempts.value.length === props.attempts.data.length
  );
});

const handleSearch = debounce(() => {
  router.get(
    route('admin.exam-results.index'),
    normalizeFilters(filtersLocal.value),
    {
      preserveState: true,
      preserveScroll: true,
    }
  );
}, 500);

const handleFilter = () => {
  router.get(
    route('admin.exam-results.index'),
    normalizeFilters(filtersLocal.value),
    {
      preserveState: true,
      preserveScroll: true,
    }
  );
};

const toggleSelectAll = () => {
  if (allSelected.value) {
    selectedAttempts.value = [];
  } else {
    selectedAttempts.value = props.attempts.data.map(attempt => attempt.id);
  }
};

const getScoreColor = percentage => {
  if (percentage >= 80) return 'bg-green-100 text-green-800';
  if (percentage >= 60) return 'bg-yellow-100 text-yellow-800';
  return 'bg-red-100 text-red-800';
};

const formatDate = dateString => {
  return new Date(dateString).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatTime = seconds => {
  if (!seconds) return '0 phút';
  const minutes = Math.floor(seconds / 60);
  const remainingSeconds = seconds % 60;
  return `${minutes} phút ${remainingSeconds} giây`;
};

const confirmDelete = attempt => {
  if (
    confirm(`Bạn có chắc chắn muốn xóa lịch sử thi của "${attempt.user.name}"?`)
  ) {
    router.delete(route('admin.exam-results.destroy', attempt.id));
  }
};

const bulkDelete = () => {
  if (
    confirm(
      `Bạn có chắc chắn muốn xóa ${selectedAttempts.value.length} lịch sử thi đã chọn?`
    )
  ) {
    router.post(route('admin.exam-results.bulk-delete'), {
      attempt_ids: selectedAttempts.value,
    });
  }
};

const exportData = () => {
  router.post(
    route('admin.exam-results.export'),
    normalizeFilters(filtersLocal.value)
  );
};

const normalizeFilters = f => {
  return {
    search: f.search || undefined,
    user_id: f.user_id || undefined,
    quiz_id: f.quiz_id || undefined,
    date_from: f.date_from || undefined,
    date_to: f.date_to || undefined,
    min_score: f.min_score || undefined,
    max_score: f.max_score || undefined,
  };
};

function debounce(func, wait) {
  let timeout;
  return function (...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func.apply(this, args), wait);
  };
}
</script>
