<template>
  <SeoHead :title="pageTitle" :description="metaDescription" />
  <MasterLayout hide-sidebar>
    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <div>
        <!-- Ảnh luôn cùng hàng với khối tên + level + link (căn đỉnh) -->
        <div class="flex flex-row items-start gap-3 sm:gap-5">
          <div
            class="h-16 w-16 shrink-0 overflow-hidden rounded-xl border border-gray-200 bg-gray-100 shadow-sm sm:h-20 sm:w-20 md:h-24 md:w-24"
          >
            <img
              v-if="course.image_url"
              :src="course.image_url"
              :alt="course.name"
              class="h-full w-full object-cover object-center"
            />
            <div
              v-else
              class="flex h-full w-full items-center justify-center text-xl font-bold text-gray-400 sm:text-2xl"
            >
              {{ course.name?.charAt(0) ?? '?' }}
            </div>
          </div>
          <div class="min-w-0 flex-1 text-left">
            <h1
              class="text-lg font-extrabold leading-snug text-gray-900 sm:text-xl md:text-2xl"
            >
              {{ course.name }}
              <span class="font-bold text-gray-800">
                ({{ lessonCount }} Stories)
              </span>
            </h1>
            <div
              v-if="courseTags.length"
              class="mt-1.5 flex flex-wrap items-center gap-1.5"
            >
              <span
                v-for="tag in courseTags"
                :key="tag.id ?? tag.slug ?? tag.name"
                class="inline-flex shrink-0 items-center rounded-md bg-red-600 px-2.5 py-0.5 text-xs font-semibold text-white ring-1 ring-red-700/30 sm:text-sm"
              >
                {{ tag.name }}
              </span>
            </div>
            <div class="mt-1.5 flex justify-start">
              <Link
                :href="route('stories.index')"
                class="inline-flex items-center gap-1.5 text-sm font-medium text-sky-700 underline decoration-sky-700/40 underline-offset-2 hover:text-sky-900 hover:decoration-sky-900 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 focus-visible:ring-offset-2"
              >
                <svg
                  class="h-4 w-4 shrink-0 text-sky-700"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                  aria-hidden="true"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15 19l-7-7 7-7"
                  />
                </svg>
                <span>Danh sách Stories</span>
              </Link>
            </div>
          </div>
        </div>

        <!-- Danh sách bài: số tăng theo chiều dọc từng cột (1→2→3 cột 1, rồi cột 2...) -->
        <div v-if="lessons.length">
          <div
            class="lesson-grid-colflow gap-px overflow-hidden rounded-lg border border-gray-200 bg-gray-200 mt-3"
            :style="lessonGridStyle"
          >
            <Link
              v-for="(lesson, idx) in lessons"
              :key="lesson.id"
              :href="
                route('stories.listening', {
                  course: course.slug,
                  lesson: lesson.id,
                })
              "
              class="flex min-h-[44px] items-start bg-white px-3 py-2.5 text-left text-sm leading-snug text-gray-900 transition-colors hover:bg-sky-50/80 focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 focus-visible:ring-offset-2 sm:px-3.5 sm:py-3 sm:text-[0.9375rem]"
            >
              <span class="shrink-0 tabular-nums font-medium text-gray-700">
                {{ displayLessonNumber(lesson, idx) }}.
              </span>
              <span class="min-w-0 pl-1.5">{{ lesson.name }}</span>
            </Link>
          </div>
        </div>

        <div
          v-else
          class="rounded-xl border border-dashed border-gray-200 bg-gray-50/80 px-4 py-8 text-center text-sm text-gray-600 sm:text-left"
        >
          Chưa có lesson nào trong khóa học này.
        </div>

        <p
          v-if="course.description"
          class="mt-6 text-sm leading-relaxed text-gray-700 sm:mt-8 sm:text-base sm:leading-relaxed"
        >
          {{ course.description }}
        </p>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import {
  courseDocumentTitle,
  courseMetaDescription,
} from '@/composables/seo.js';

const props = defineProps({
  course: Object,
});

const pageTitle = computed(() => courseDocumentTitle(props.course));
const metaDescription = computed(() => courseMetaDescription(props.course));

const lessons = computed(() => {
  const list = props.course?.lessons;
  return Array.isArray(list) ? list : [];
});

const lessonCount = computed(() => lessons.value.length);

/**
 * Tags từ Inertia: thường là mảng; đôi khi object (key số) — chuẩn hóa để luôn render được.
 */
const courseTags = computed(() => {
  const raw = props.course?.tags;

  if (raw == null) {
    return [];
  }
  if (Array.isArray(raw)) {
    return raw.filter(Boolean);
  }
  if (typeof raw === 'object') {
    return Object.values(raw).filter(Boolean);
  }
  return [];
});

/** Số hàng mỗi breakpoint để grid-auto-flow: column điền theo cột dọc */
const lessonGridStyle = computed(() => {
  const n = lessons.value.length;
  const r1 = Math.max(1, n);
  const r2 = Math.max(1, Math.ceil(n / 2));
  const r3 = Math.max(1, Math.ceil(n / 3));
  return {
    '--lesson-rows-1': String(r1),
    '--lesson-rows-2': String(r2),
    '--lesson-rows-3': String(r3),
  };
});

function displayLessonNumber(lesson, index) {
  const n = lesson?.order_number;
  if (typeof n === 'number' && n > 0) {
    return n;
  }
  return index + 1;
}
</script>

<style scoped>
/* Điền theo cột: cột 1 đủ số hàng → cột 2 → cột 3 (đọc trái→phải: 1|6|11, 2|7|12, …) */
.lesson-grid-colflow {
  display: grid;
  grid-auto-flow: column;
  grid-template-columns: repeat(1, minmax(0, 1fr));
  grid-template-rows: repeat(var(--lesson-rows-1), minmax(0, auto));
}

@media (min-width: 640px) {
  .lesson-grid-colflow {
    grid-template-columns: repeat(2, minmax(0, 1fr));
    grid-template-rows: repeat(var(--lesson-rows-2), minmax(0, auto));
  }
}

@media (min-width: 1024px) {
  .lesson-grid-colflow {
    grid-template-columns: repeat(3, minmax(0, 1fr));
    grid-template-rows: repeat(var(--lesson-rows-3), minmax(0, auto));
  }
}
</style>
