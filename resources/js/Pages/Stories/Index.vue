<template>
  <SeoHead
    title="Stories"
    description="Danh sách khóa học Stories tiếng Anh — đọc, nghe và luyện theo chủ đề, cấp độ."
  />
  <MasterLayout hide-sidebar>
    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <FilterStory class="mb-2 sm:mb-2.5" />

      <StoriesMathTrialPromo class="mb-2 sm:mb-2.5" :default-expanded="true" />

      <!-- Courses list (similar layout to Dashboard.vue) -->
      <div
        class="grid grid-cols-2 gap-2.5 sm:gap-4 md:grid-cols-3 md:gap-5 lg:gap-6 xl:grid-cols-4"
      >
        <div
          v-for="course in filteredCourses"
          :key="course.id"
          class="group flex h-full cursor-pointer"
          @click="openRead(course)"
        >
          <div
            class="group/card flex h-full min-h-0 flex-col bg-white rounded-lg border border-gray-100 transition-colors duration-300 hover:border-gray-200 overflow-hidden touch-manipulation sm:rounded-xl"
          >
            <div
              class="relative h-32 sm:h-40 lg:h-48 overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-100"
            >
              <img
                v-if="course.image_url"
                :src="course.image_url"
                :alt="course.name"
                class="h-full w-full object-cover object-center"
              />
              <div
                class="pointer-events-none absolute inset-0 bg-black opacity-0 transition-opacity duration-300 group-hover:opacity-10"
              ></div>
              <div
                v-if="levelTagsForCourse(course).length"
                class="pointer-events-none absolute bottom-2 left-2 z-10 flex max-w-[calc(100%-1rem)] flex-wrap gap-1"
              >
                <span
                  v-for="tag in levelTagsForCourse(course)"
                  :key="tag.id"
                  class="inline-flex shrink-0 items-center rounded-md bg-red-600 px-1.5 py-0.5 text-[10px] font-semibold text-white shadow-sm ring-1 ring-red-700/30 sm:px-2 sm:py-1 sm:text-xs lg:text-sm"
                >
                  {{ tag.name }}
                </span>
              </div>
            </div>
            <div class="flex min-h-0 flex-1 flex-col p-2 sm:p-3 lg:p-4">
              <h3
                class="text-gray-900 text-sm leading-snug sm:text-xl mb-1.5 sm:mb-2 line-clamp-2 group-hover/card:text-blue-600 transition-colors duration-200"
              >
                {{ course.name }} ({{ lessonCount(course) }})
              </h3>

              <div
                class="mt-auto flex items-stretch justify-center gap-1 sm:gap-2 lg:gap-4 pt-2 sm:pt-3"
                @click.stop
              >
                <button
                  type="button"
                  class="inline-flex min-h-[40px] min-w-0 flex-1 max-w-[2.875rem] items-center justify-center rounded-lg border border-sky-200 bg-sky-50 p-1.5 text-sky-900 transition active:bg-sky-100 active:scale-[0.98] disabled:pointer-events-none disabled:opacity-40 touch-manipulation sm:min-h-[44px] sm:max-w-[3.25rem] sm:rounded-xl sm:p-2 lg:min-h-[44px]"
                  :disabled="!firstLessonId(course)"
                  :title="
                    firstLessonId(course) ? 'Nghe bài' : 'Chưa có bài để nghe'
                  "
                  aria-label="Nghe"
                  @click="openListening(course)"
                >
                  <svg
                    class="h-4 w-4 text-sky-600 sm:h-5 sm:w-5 lg:h-6 lg:w-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 13a9 9 0 0118 0v6a2 2 0 01-2 2h-2v-6h2v-2a7 7 0 10-14 0v2h2v6H5a2 2 0 01-2-2v-6z"
                    />
                  </svg>
                </button>
                <button
                  type="button"
                  class="inline-flex min-h-[40px] min-w-0 flex-1 max-w-[2.875rem] items-center justify-center rounded-lg border border-emerald-200 bg-emerald-50 p-1.5 text-emerald-900 transition active:bg-emerald-100 active:scale-[0.98] touch-manipulation sm:min-h-[44px] sm:max-w-[3.25rem] sm:rounded-xl sm:p-2 lg:min-h-[44px]"
                  title="Đọc / xem khóa học"
                  aria-label="Đọc"
                  @click="openRead(course)"
                >
                  <svg
                    class="h-4 w-4 text-emerald-600 sm:h-5 sm:w-5 lg:h-6 lg:w-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M4 5a2 2 0 012-2h12a2 2 0 012 2v14a1 1 0 01-1.447.894L12 16.618l-6.553 3.276A1 1 0 014 19V5z"
                    />
                  </svg>
                </button>
                <button
                  type="button"
                  class="inline-flex min-h-[40px] min-w-0 flex-1 max-w-[2.875rem] items-center justify-center rounded-lg border border-violet-200 bg-violet-50 p-1.5 text-violet-900 transition active:bg-violet-100 active:scale-[0.98] touch-manipulation sm:min-h-[44px] sm:max-w-[3.25rem] sm:rounded-xl sm:p-2 lg:min-h-[44px]"
                  title="Luyện tập"
                  aria-label="Luyện tập"
                  @click="openQuiz"
                >
                  <svg
                    class="h-4 w-4 text-violet-600 sm:h-5 sm:w-5 lg:h-6 lg:w-6"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 18h.01M9.09 9a3 3 0 115.82 1c0 2-3 2-3 4m0 8a10 10 0 100-20 10 10 0 000 20z"
                    />
                  </svg>
                </button>
              </div>

              <div
                v-if="course.price !== null && course.price !== undefined"
                class="mt-2 sm:mt-3 lg:mt-4"
              >
                <span class="text-xs font-semibold text-blue-700 sm:text-sm">
                  {{ formatPrice(course.price) }}
                </span>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div
        v-if="filteredCourses.length === 0"
        class="text-center py-12 sm:py-20"
      >
        <div
          class="bg-white rounded-2xl border border-gray-100 px-4 py-10 sm:p-12 max-w-md mx-auto"
        >
          <div
            class="w-24 h-24 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6"
          >
            <span class="text-4xl">📚</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">
            Không tìm thấy stories nào phù hợp
          </h3>
          <p class="text-gray-600">Hãy quay lại sau để xem stories mới nhé!</p>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import FilterStory from '@/Components/Stories/FilterStory.vue';
import StoriesMathTrialPromo from '@/Components/Stories/StoriesMathTrialPromo.vue';

const props = defineProps({
  auth: Object,
  courses: Array,
});

const filteredCourses = computed(() => props.courses || []);

const firstLessonId = course => course.lessons?.[0]?.id ?? null;

/** Tổng bài (lessons) — từ withCount trên server, fallback nếu thiếu. */
const lessonCount = course => {
  const n = course?.lessons_count;
  if (typeof n === 'number' && !Number.isNaN(n)) {
    return n;
  }
  const list = course?.lessons;
  return Array.isArray(list) ? list.length : 0;
};

/** Nhãn level Little Fox (tags slug level-1 … level-5) */
const levelTagsForCourse = course => {
  const tags = course.tags;
  if (!Array.isArray(tags) || tags.length === 0) {
    return [];
  }
  return tags;
};

const openRead = course => {
  router.visit(route('stories.show', course.slug));
};

const openListening = course => {
  const lessonId = firstLessonId(course);
  if (!lessonId) {
    return;
  }
  router.visit(
    route('stories.listening', {
      course: course.slug,
      lesson: lessonId,
    })
  );
};

const openQuiz = () => {
  router.visit(route('exams.index'));
};

const formatPrice = price => {
  const number = typeof price === 'string' ? Number(price) : price;
  if (!number || Number.isNaN(number)) return '';
  return new Intl.NumberFormat('vi-VN', {
    style: 'currency',
    currency: 'VND',
  }).format(number);
};
</script>

<style scoped>
@media (hover: hover) and (pointer: fine) {
  .group:hover .group-hover\:scale-105 {
    transform: scale(1.05);
  }

  .group:hover {
    transform: translateY(-2px);
  }
}

.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

button:focus-visible,
a:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}
</style>
