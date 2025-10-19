<template>
  <AdminLayout>
    <!-- Page Header -->
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý câu hỏi
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Tạo, chỉnh sửa và quản lý ngân hàng câu hỏi
          </p>
        </div>
        <div class="flex space-x-2">
          <!-- Dropdown for Create Question -->
          <div class="relative" ref="dropdownRef">
            <button
              @click="toggleDropdown"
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
              <span class="hidden sm:block">Tạo câu hỏi mới</span>
              <span class="sm:hidden">Tạo mới</span>
              <svg
                class="w-4 h-4 ml-1"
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

            <!-- Dropdown Menu -->
            <div
              v-if="showDropdown"
              class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 z-50"
            >
              <div class="py-1">
                <Link
                  :href="route('admin.questions.create')"
                  class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                  @click="closeDropdown"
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
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                    ></path>
                  </svg>
                  Câu hỏi thông thường
                </Link>
                <Link
                  :href="route('admin.questions.create.matched_group')"
                  class="flex items-center px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 transition-colors"
                  @click="closeDropdown"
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
                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                    ></path>
                  </svg>
                  Câu hỏi phân nhóm từ
                </Link>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

    <!-- Filters and Search -->
    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <!-- Search -->
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Tìm kiếm
          </label>
          <input
            v-model="filters.search"
            type="text"
            placeholder="Nhập từ khóa tìm kiếm..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>

        <!-- Quiz Filter -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Đề thi
          </label>
          <select
            v-model="filters.quiz_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả đề thi</option>
            <option v-for="quiz in quizzes" :key="quiz.id" :value="quiz.id">
              {{ quiz.title }}
            </option>
          </select>
        </div>

        <!-- Subject Filter -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Môn học
          </label>
          <select
            v-model="filters.subject_id"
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

        <!-- Grade Filter -->
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Khối lớp
          </label>
          <select
            v-model="filters.grade_level"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả khối</option>
            <option v-for="grade in grades" :key="grade" :value="grade">
              Khối {{ grade }}
            </option>
          </select>
        </div>
      </div>
    </div>

    <!-- Questions Table -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <!-- Table Header -->
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-medium text-gray-900">
            Danh sách câu hỏi ({{ questions.total }} câu hỏi)
          </h3>
        </div>
      </div>

      <!-- Table Content -->
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <!-- Mobile responsive table header -->
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Câu hỏi
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell"
              >
                Môn học
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell"
              >
                Khối lớp
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Loại câu hỏi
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
              v-for="question in questions.data"
              :key="question.id"
              class="hover:bg-gray-50"
            >
              <td class="px-3 sm:px-6 py-4">
                <div class="max-w-2xl">
                  <div class="flex items-start space-x-3">
                    <!-- Question Image -->
                    <div
                      v-if="question.content_type === 'image'"
                      class="flex-shrink-0"
                    >
                      <img
                        :src="question.feature_image"
                        :alt="question.question_text"
                        class="w-16 h-16 object-cover rounded-lg border border-gray-200"
                      />
                    </div>

                    <!-- Question Content -->
                    <div class="flex-1 min-w-0">
                      <p
                        class="text-sm font-medium text-gray-900 question_content"
                        v-if="question.content_type !== 'image'"
                        v-html="question.question_text"
                      ></p>
                      <div
                        class="sm:hidden text-xs text-gray-500 space-y-1 mt-1"
                      >
                        <span
                          class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 mr-1"
                        >
                          {{ question.subject?.name || 'N/A' }}
                        </span>
                        <span
                          class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-gray-100 text-gray-800"
                        >
                          Khối {{ question.grade_level }}
                        </span>
                      </div>
                    </div>
                  </div>
                  <p class="text-xs text-gray-500 mt-1">
                    ID: {{ question.id }}
                  </p>
                </div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell"
              >
                <span
                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800"
                >
                  {{ question.subject?.name || 'N/A' }}
                </span>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900 hidden md:table-cell"
              >
                Khối {{ question.grade_level }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell"
              >
                <span
                  class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800"
                >
                  {{ getQuestionTypeLabel(question.question_type) }}
                </span>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500 hidden lg:table-cell"
              >
                {{ formatDate(question.updated_at) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
              >
                <div class="flex justify-end space-x-1 sm:space-x-2">
                  <Link
                    :href="getEditRoute(question)"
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
                    @click="confirmDelete(question)"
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

      <!-- Pagination -->
      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <Pagination
          :links="questions.links"
          :pagination="{
            from: questions.from,
            to: questions.to,
            total: questions.total,
            current_page: questions.current_page,
            per_page: questions.per_page,
          }"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted, onUnmounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  questions: {
    type: Object,
    required: true,
  },
  subjects: {
    type: Array,
    default: () => [],
  },
  quizzes: {
    type: Array,
    default: () => [],
  },
  grades: {
    type: Array,
    default: () => [1, 2, 3, 4, 5, 6, 7, 8, 9, 10, 11, 12],
  },
  filters: {
    type: Object,
    default: () => ({}),
  },
});

// Reactive data
const filters = ref({
  search: props.filters.search || '',
  quiz_id: props.filters.quiz_id || '',
  subject_id: props.filters.subject_id || '',
  grade_level: props.filters.grade_level || '',
});

// Dropdown state
const showDropdown = ref(false);
const dropdownRef = ref(null);

// Initialize useAlert
const { confirm } = useAlert();

// Methods

// Dropdown methods
const toggleDropdown = () => {
  showDropdown.value = !showDropdown.value;
};

const closeDropdown = () => {
  showDropdown.value = false;
};

// Click outside to close dropdown
const handleClickOutside = event => {
  if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
    closeDropdown();
  }
};

const handleSearch = debounce(() => {
  router.get(route('admin.questions.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  });
}, 500);

const handleFilter = () => {
  router.get(route('admin.questions.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  });
};

const getQuestionTypeLabel = type => {
  const labels = {
    multiple_choice: 'Trắc nghiệm',
    true_false: 'Đúng/Sai',
    fill_blank: 'Điền chỗ trống',
    matching: 'Ghép cặp',
    select_number: 'Chọn số',
    sort_numbers: 'Sắp xếp số',
    comparison: 'So sánh',
    fill_sequence: 'Điền dãy số',
    drag_drop: 'Kéo thả',
    image_selection: 'Chọn hình ảnh',
    clock_interactive: 'Đồng hồ tương tác',
    ordering: 'Sắp xếp',
    calculation: 'Tính toán',
    word_problem: 'Bài toán có lời văn',
    interactive_coloring: 'Tô màu tương tác',
    matched_group: 'Phân nhóm từ',
  };
  return labels[type] || 'Khác';
};

const getEditRoute = question => {
  // For matched_group questions, use the specific matched group edit route
  if (question.question_type === 'matched_group') {
    return route('admin.questions.edit.matched_group', question.id);
  }

  // For other question types, use the generic edit route
  return route('admin.questions.edit', question.id);
};

const formatDate = dateString => {
  return new Date(dateString).toLocaleDateString('vi-VN');
};

const confirmDelete = async question => {
  const confirmed = await confirm(
    'Xác nhận xóa câu hỏi',
    `Bạn có chắc chắn muốn xóa câu hỏi "${question.question_text}"?`,
    'Xóa',
    'Hủy'
  );

  if (confirmed) {
    router.delete(route('admin.questions.destroy', question.id));
  }
};

// Lifecycle hooks
onMounted(() => {
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener('click', handleClickOutside);
});

// Utility function
function debounce(func, wait) {
  let timeout;
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}
</script>

<style>
.question_content img {
  max-width: 90px !important;
}
</style>
