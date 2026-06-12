<template>
  <SeoHead
    title="Luyện thi"
    description="Danh sách bài quiz trắc nghiệm — chọn đề, làm bài và theo dõi kết quả."
  />
  <MasterLayout hide-sidebar>
    <div class="pb-12">
      <StoriesMathTrialPromo class="mb-5 sm:mb-6" />

      <!-- Quiz Result Report -->
      <QuizResultReport
        v-if="auth.user && reportData"
        :total-attempts="reportData.totalAttempts"
        :completed-quizzes="reportData.completedQuizzes"
        :average-score="reportData.averageScore"
        :current-rank="reportData.currentRank"
      />

      <div class="mb-6 flex flex-wrap items-center gap-2">
        <button
          v-for="segment in segments"
          :key="segment.value"
          type="button"
          class="rounded-full border px-4 py-1.5 text-sm font-medium transition-colors"
          :class="
            currentSegmentValue === segment.value
              ? 'border-blue-500 bg-blue-50 text-blue-700'
              : 'border-gray-200 bg-white text-gray-600 hover:border-gray-300 hover:text-gray-800'
          "
          @click="changeSegment(segment.value)"
        >
          {{ segment.label }}
        </button>
      </div>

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
                class="w-full h-full object-cover object-center"
              />
            </div>
            <div class="p-4">
              <h3
                class="text-gray-900 text-xl mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200"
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

              <div class="flex items-center justify-end mt-3">
                <div
                  class="flex items-center text-default-color group-hover:text-blue-700"
                >
                  Làm bài ngay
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

      <div v-if="props.quizzes?.links?.length" class="mt-8">
        <Pagination
          :links="props.quizzes.links"
          :pagination="{
            from: props.quizzes.from,
            to: props.quizzes.to,
            total: props.quizzes.total,
            current_page: props.quizzes.current_page,
            per_page: props.quizzes.per_page,
          }"
        />
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoriesMathTrialPromo from '@/Components/Stories/StoriesMathTrialPromo.vue';
import Pagination from '@/Components/Pagination.vue';
import SeoHead from '@/Components/SeoHead.vue';
import QuizResultReport from '@/Components/QuizResultReport.vue';

const props = defineProps({
  auth: Object,
  quizzes: Object,
  segments: {
    type: Array,
    default: () => [],
  },
  currentSegment: {
    type: String,
    default: 'all',
  },
  reportData: Object,
});

const currentSegmentValue = computed(() => props.currentSegment || 'all');

const filteredQuizzes = computed(() => {
  return props.quizzes?.data ?? [];
});

const changeSegment = segment => {
  if (segment === currentSegmentValue.value) {
    return;
  }

  router.get(
    route('exams.index'),
    { segment },
    {
      preserveState: true,
      preserveScroll: true,
      replace: true,
    }
  );
};

const startQuiz = quiz => {
  if (quiz?.type === 'littlefox') {
    const lesson = quiz?.lessons?.[0];
    const courseSlug = lesson?.course?.slug;

    if (courseSlug && lesson?.id) {
      router.visit(
        route('stories.quiz', { course: courseSlug, lesson: lesson.id })
      );
      return;
    }
  }

  router.visit(route('quizzes.show', quiz.id));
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
</style>
