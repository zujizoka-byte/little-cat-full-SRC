<template>
  <MasterLayout>
    <div class="pb-12">
      <!-- Filter Section -->
      <FilterForm
        v-model:filters="filters"
        @apply-filters="applyFilters"
        @clear-filters="clearFilters"
      />

      <!-- Quiz list -->
      <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6"
      >
        <div
          v-for="quiz in filteredQuizzes"
          :key="quiz.id"
          @click="startQuiz(quiz)"
          class="group cursor-pointer"
        >
          <div
            class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-gray-200 overflow-hidden group-hover:scale-105"
          >
            <div
              class="relative h-48 bg-gradient-to-br from-blue-50 to-indigo-100"
            >
              <div
                class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300"
              ></div>
              <img
                v-if="quiz.feature_image"
                :src="quiz.feature_image"
                :alt="quiz.title"
                class="w-full h-full object-cover"
              />
            </div>
            <div class="p-4">
              <h3
                class="font-semibold text-gray-900 text-lg mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200"
              >
                {{ quiz.title }}
              </h3>
              <div
                class="flex items-center gap-3 text-sm text-gray-600 mb-3 flex-wrap"
              >
                <span class="flex items-center gap-1">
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
                      d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                    ></path>
                  </svg>
                  {{ quiz.time_limit }} phút
                </span>
                <span class="flex items-center gap-1">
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
                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                    ></path>
                  </svg>
                  {{ quiz.total_questions }} câu hỏi
                </span>
                <span class="flex items-center gap-1">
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
                    ></path>
                  </svg>
                  Lớp {{ quiz.grade || '1' }}
                </span>
              </div>
              <div class="flex items-center justify-between">
                <div
                  class="flex items-center text-blue-600 text-sm font-medium group-hover:text-blue-700"
                >
                  Vào thi
                  <svg
                    class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform duration-200"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                      clip-rule="evenodd"
                    ></path>
                  </svg>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="filteredQuizzes.length === 0" class="text-center py-20">
        <div
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 max-w-md mx-auto"
        >
          <div
            class="w-24 h-24 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6"
          >
            <span class="text-4xl">📚</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">
            Chưa có bài quiz nào
          </h3>
          <p class="text-gray-600">
            Hãy quay lại sau để xem các bài quiz mới nhé!
          </p>
        </div>
      </div>

      <!-- Pagination -->
      <div v-if="filteredQuizzes.length > 0" class="flex justify-center mt-12">
        <nav class="flex items-center space-x-1">
          <button
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200"
          >
            Trước
          </button>
          <button
            class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded"
          >
            1
          </button>
          <button
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200"
          >
            2
          </button>
          <button
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200"
          >
            3
          </button>
          <span class="px-3 py-2 text-sm text-gray-500">...</span>
          <button
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200"
          >
            12
          </button>
          <button
            class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200"
          >
            Sau
          </button>
        </nav>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import FilterForm from '@/Components/FilterForm.vue';

const props = defineProps({
  auth: Object,
  quizzes: Array,
});

// Filter state
const filters = ref({
  classLevel: '',
  subject: '',
  examType: '',
  keyword: '',
});

// Computed property for filtered quizzes
const filteredQuizzes = computed(() => {
  let result = props.quizzes;

  if (filters.value.classLevel) {
    result = result.filter(
      quiz => quiz.class_level === filters.value.classLevel
    );
  }

  if (filters.value.subject) {
    result = result.filter(quiz => quiz.subject === filters.value.subject);
  }

  if (filters.value.examType) {
    result = result.filter(quiz => quiz.exam_type === filters.value.examType);
  }

  if (filters.value.keyword) {
    const keyword = filters.value.keyword.toLowerCase();
    result = result.filter(
      quiz =>
        quiz.title.toLowerCase().includes(keyword) ||
        quiz.description?.toLowerCase().includes(keyword)
    );
  }

  return result;
});

const startQuiz = quiz => {
  router.visit(route('quizzes.show', quiz.id));
};

const applyFilters = () => {
  // Filter logic is handled by computed property
  console.log('Filters applied:', filters.value);
};

const clearFilters = () => {
  filters.value = {
    classLevel: '',
    subject: '',
    examType: '',
    keyword: '',
  };
};
</script>

<style scoped>
/* Enhanced animations for Tailwind 4.1.13 */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

.group:hover .group-hover\:translate-x-1 {
  transform: translateX(0.25rem);
}

/* Smooth transitions for better UX */
.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

/* Custom line clamp for better text truncation */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Enhanced focus states for accessibility */
button:focus,
a:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Improved hover effects */
.group:hover {
  transform: translateY(-2px);
}

/* Better shadow transitions */
.shadow-sm {
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.hover\:shadow-lg:hover {
  box-shadow:
    0 10px 15px -3px rgba(0, 0, 0, 0.1),
    0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
</style>
