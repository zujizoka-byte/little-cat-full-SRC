<template>
  <SeoHead
    title="Stories"
    description="Danh sách khóa học Stories tiếng Anh — đọc, nghe và luyện theo chủ đề, cấp độ."
  />
  <MasterLayout hide-sidebar>
    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <FilterStory class="mb-5 sm:mb-6" />

      <!-- Courses list (similar layout to Dashboard.vue) -->
      <div
        class="grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-6 lg:grid-cols-3 xl:grid-cols-4"
      >
        <div
          v-for="course in filteredCourses"
          :key="course.id"
          class="group cursor-pointer"
          @click="openRead(course)"
        >
          <div
            class="group/card bg-white rounded-xl border border-gray-100 transition-colors duration-300 hover:border-gray-200 overflow-hidden touch-manipulation"
          >
            <div
              class="relative h-40 sm:h-48 overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-100"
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
                  class="inline-flex shrink-0 items-center rounded-md bg-red-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm ring-1 ring-red-700/30 sm:text-sm"
                >
                  {{ tag.name }}
                </span>
              </div>
            </div>
            <div class="p-3 sm:p-4">
              <h3
                class="text-gray-900 text-lg sm:text-xl mb-2 line-clamp-2 group-hover/card:text-blue-600 transition-colors duration-200"
              >
                {{ course.name }} ({{ lessonCount(course) }})
              </h3>

              <div
                class="mt-3 flex items-stretch justify-center gap-2 sm:gap-4"
                @click.stop
              >
                <button
                  type="button"
                  class="inline-flex min-h-[44px] min-w-0 flex-1 max-w-[3.25rem] items-center justify-center rounded-xl border border-sky-200 bg-sky-50 p-2 text-sky-900 transition active:bg-sky-100 active:scale-[0.98] disabled:pointer-events-none disabled:opacity-40 touch-manipulation"
                  :disabled="!firstLessonId(course)"
                  :title="
                    firstLessonId(course) ? 'Nghe bài' : 'Chưa có bài để nghe'
                  "
                  aria-label="Nghe"
                  @click="openListening(course)"
                >
                  <svg
                    class="h-5 w-5 text-sky-600 sm:h-6 sm:w-6"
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
                  class="inline-flex min-h-[44px] min-w-0 flex-1 max-w-[3.25rem] items-center justify-center rounded-xl border border-emerald-200 bg-emerald-50 p-2 text-emerald-900 transition active:bg-emerald-100 active:scale-[0.98] touch-manipulation"
                  title="Đọc / xem khóa học"
                  aria-label="Đọc"
                  @click="openRead(course)"
                >
                  <svg
                    class="h-5 w-5 text-emerald-600 sm:h-6 sm:w-6"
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
                  class="inline-flex min-h-[44px] min-w-0 flex-1 max-w-[3.25rem] items-center justify-center rounded-xl border border-violet-200 bg-violet-50 p-2 text-violet-900 transition active:bg-violet-100 active:scale-[0.98] touch-manipulation"
                  title="Luyện tập"
                  aria-label="Luyện tập"
                  @click="openQuiz"
                >
                  <svg
                    class="h-5 w-5 text-violet-600 sm:h-6 sm:w-6"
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
                class="mt-4"
              >
                <span class="text-sm font-semibold text-blue-700">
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
