<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Page Header -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div
          class="flex flex-col sm:flex-row sm:justify-between sm:items-center py-4 space-y-3 sm:space-y-0"
        >
          <div>
            <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
              Danh sách câu hỏi của tôi
            </h1>
          </div>
          <Link
            :href="route('bank-questions.create')"
            class="px-4 py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors flex items-center justify-center space-x-2"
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
              />
            </svg>
            <span>Tạo câu hỏi mới</span>
          </Link>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Filters and Search -->
      <div
        class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
      >
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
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

          <!-- Question Type Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">
              Loại câu hỏi
            </label>
            <select
              v-model="filters.question_type"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              @change="handleFilter"
            >
              <option value="">Tất cả loại</option>
              <option value="multiple_choice">Trắc nghiệm</option>
              <option value="true_false">Đúng/Sai</option>
              <option value="fill_blank">Điền chỗ trống</option>
              <option value="matching">Ghép cặp</option>
              <option value="matched_group">Phân nhóm từ</option>
              <option value="unscramble_word">Sắp xếp chữ cái</option>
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
                          class="text-sm font-medium text-gray-900"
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
                  class="px-3 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell"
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
                      :href="route('bank-questions.test', question.id)"
                      class="text-green-600 hover:text-green-700 p-1.5 sm:p-1 rounded hover:bg-green-50"
                      title="Xem trước / Test"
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
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"
                        />
                      </svg>
                    </Link>
                    <Link
                      :href="route('bank-questions.edit', question.id)"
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
                        />
                      </svg>
                    </Link>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Empty State -->
        <div
          v-if="questions.data.length === 0"
          class="text-center py-12 text-gray-500"
        >
          <p class="text-lg mb-2">Chưa có câu hỏi nào</p>
          <Link
            :href="route('bank-questions.create')"
            class="text-blue-600 hover:text-blue-700 underline"
          >
            Tạo câu hỏi đầu tiên
          </Link>
        </div>

        <!-- Pagination -->
        <div
          v-if="questions.data.length > 0"
          class="px-6 py-4 bg-gray-50 border-t border-gray-200"
        >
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
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  questions: {
    type: Object,
    required: true,
  },
});

// Reactive data
const filters = ref({
  search: '',
  question_type: '',
});

// Methods
const handleSearch = debounce(() => {
  router.get(route('bank-questions.index'), filters.value, {
    preserveState: true,
    preserveScroll: true,
  });
}, 500);

const handleFilter = () => {
  router.get(route('bank-questions.index'), filters.value, {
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
    unscramble_word: 'Sắp xếp chữ cái',
  };
  return labels[type] || 'Khác';
};

const formatDate = dateString => {
  return new Date(dateString).toLocaleDateString('vi-VN');
};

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

// Initialize filters from URL params
onMounted(() => {
  const urlParams = new URLSearchParams(window.location.search);
  filters.value.search = urlParams.get('search') || '';
  filters.value.question_type = urlParams.get('question_type') || '';
});
</script>

<style scoped>
.question_content {
  max-height: 3rem;
  overflow: hidden;
  text-overflow: ellipsis;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
}
</style>
