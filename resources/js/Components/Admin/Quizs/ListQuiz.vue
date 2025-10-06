<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý bài thi
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Tạo, chỉnh sửa và quản lý danh sách bài thi
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.quizzes.create')"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2"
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
                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
              ></path>
            </svg>
            <span class="hidden sm:block">Tạo bài thi mới</span>
            <span class="sm:hidden">Tạo mới</span>
          </Link>
        </div>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="sm:col-span-1">
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Nhập tiêu đề, mô tả hoặc chủ đề..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Môn học</label
          >
          <select
            v-model="filtersLocal.subject_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả môn học</option>
            <option
              v-for="subject in subjects"
              :key="subject.id"
              :value="subject.id"
            >
              {{ subject.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Khối lớp</label
          >
          <select
            v-model="filtersLocal.grade_level"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả khối</option>
            <option
              v-for="(label, value) in gradeLevels"
              :key="value"
              :value="value"
            >
              {{ label }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Độ khó</label
          >
          <select
            v-model="filtersLocal.difficulty"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option
              v-for="(label, value) in difficulties"
              :key="value"
              :value="value"
            >
              {{ label }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Trạng thái</label
          >
          <select
            v-model="filtersLocal.is_active"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option :value="true">Đang hoạt động</option>
            <option :value="false">Ngừng hoạt động</option>
          </select>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-medium text-gray-900">
            Danh sách bài thi ({{ quizzes.total }} bài thi)
          </h3>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Tiêu đề
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell"
              >
                Môn học
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell"
              >
                Khối
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Độ khó
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Câu hỏi
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Cập nhật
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
              v-for="quiz in quizzes.data"
              :key="quiz.id"
              class="hover:bg-gray-50"
            >
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ quiz.title }}
                </div>
                <div class="text-xs text-gray-500 sm:hidden">
                  {{ quiz.subject?.name || '—' }} •
                  {{ getGradeLabel(quiz.grade_level) }}
                </div>
                <div class="text-xs text-gray-500 sm:hidden">
                  {{ getDifficultyLabel(quiz.difficulty) }} •
                  {{ quiz.total_questions }} câu
                </div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-sm text-gray-900"
              >
                {{ quiz.subject?.name || '—' }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-sm text-gray-900"
              >
                {{ getGradeLabel(quiz.grade_level) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                {{ getDifficultyLabel(quiz.difficulty) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                {{ quiz.total_questions }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                {{ formatDate(quiz.updated_at) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
              >
                <div class="flex justify-end space-x-1 sm:space-x-2">
                  <Link
                    :href="route('admin.quizzes.edit', quiz.id)"
                    class="text-blue-600 hover:text-blue-700 p-1.5 sm:p-1 rounded hover:bg-blue-50"
                    title="Chỉnh sửa"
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
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                      ></path>
                    </svg>
                  </Link>
                  <button
                    @click="confirmDelete(quiz)"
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
          :links="quizzes.links"
          :pagination="{
            from: quizzes.from,
            to: quizzes.to,
            total: quizzes.total,
            current_page: quizzes.current_page,
            per_page: quizzes.per_page,
          }"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  quizzes: { type: Object, required: true },
  subjects: { type: Array, default: () => [] },
  gradeLevels: { type: Object, default: () => ({}) },
  difficulties: { type: Object, default: () => ({}) },
  filters: { type: Object, default: () => ({}) },
});

const filtersLocal = ref({
  search: props.filters.search || '',
  subject_id: props.filters.subject_id || '',
  grade_level: props.filters.grade_level || '',
  difficulty: props.filters.difficulty || '',
  is_active: props.filters.is_active ?? '',
});

const handleSearch = debounce(() => {
  router.get(
    route('admin.quizzes.index'),
    normalizeFilters(filtersLocal.value),
    {
      preserveState: true,
      preserveScroll: true,
    }
  );
}, 500);

const handleFilter = () => {
  router.get(
    route('admin.quizzes.index'),
    normalizeFilters(filtersLocal.value),
    {
      preserveState: true,
      preserveScroll: true,
    }
  );
};

function getGradeLabel(value) {
  return props.gradeLevels?.[value] || '—';
}

function getDifficultyLabel(value) {
  return props.difficulties?.[value] || '—';
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString('vi-VN');
}

function confirmDelete(quiz) {
  if (confirm(`Bạn có chắc chắn muốn xóa bài thi "${quiz.title}"?`)) {
    router.delete(route('admin.quizzes.destroy', quiz.id));
  }
}

function normalizeFilters(f) {
  return {
    search: f.search || undefined,
    subject_id: f.subject_id || undefined,
    grade_level: f.grade_level || undefined,
    difficulty: f.difficulty || undefined,
    is_active: f.is_active === '' ? undefined : f.is_active,
  };
}

function debounce(func, wait) {
  let timeout;
  return function (...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func.apply(this, args), wait);
  };
}
</script>
