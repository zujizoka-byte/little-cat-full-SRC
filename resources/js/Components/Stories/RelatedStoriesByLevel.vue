<template>
  <section
    v-if="courses.length"
    class="mt-6 border-t border-gray-100 pt-6 sm:mt-8 sm:pt-8"
  >
    <h2 class="font-extrabold tracking-tight text-gray-900 text-xl">
      {{ title }}
    </h2>
    <div class="mt-3 grid grid-cols-2 gap-4 sm:gap-6 lg:grid-cols-4">
      <article v-for="rc in courses" :key="rc.id" class="min-w-0">
        <Link
          :href="relatedHref(rc)"
          class="group block focus:outline-none focus-visible:ring-2 focus-visible:ring-sky-400 focus-visible:ring-offset-2"
          :aria-label="relatedAriaLabel(rc)"
          @click="stopAndResetAllVideos"
        >
          <div
            class="group/card bg-white rounded-xl border border-gray-100 transition-colors duration-300 hover:border-gray-200 overflow-hidden touch-manipulation"
          >
            <div
              class="relative h-40 sm:h-48 overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-100"
            >
              <img
                v-if="rc.image_url"
                :src="rc.image_url"
                :alt="rc.name"
                class="h-full w-full object-cover object-center"
              />
              <div
                v-else
                class="flex h-full w-full items-center justify-center text-2xl font-bold text-gray-400 sm:text-3xl"
              >
                {{ rc.name?.charAt(0) ?? '?' }}
              </div>
              <div
                class="pointer-events-none absolute inset-0 bg-black opacity-0 transition-opacity duration-300 group-hover:opacity-10"
              ></div>
              <div
                v-if="levelTagsForCourse(rc).length"
                class="pointer-events-none absolute bottom-2 left-2 z-10 flex max-w-[calc(100%-1rem)] flex-wrap gap-1"
              >
                <span
                  v-for="tag in levelTagsForCourse(rc)"
                  :key="tag.id"
                  class="inline-flex shrink-0 items-center rounded-md bg-red-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm ring-1 ring-red-700/30 sm:text-sm"
                >
                  {{ tag.name }}
                </span>
              </div>
              <div
                v-if="firstLessonId(rc)"
                class="pointer-events-none absolute inset-0 z-20 flex items-center justify-center bg-black/0 transition-colors duration-200 group-hover:bg-black/40 group-focus-visible:bg-black/40"
              >
                <span
                  class="flex h-12 w-12 items-center justify-center rounded-full bg-white/95 text-sky-600 opacity-0 shadow-lg ring-2 ring-white/90 transition-all duration-200 scale-90 group-hover:opacity-100 group-hover:scale-100 group-focus-visible:opacity-100 group-focus-visible:scale-100 sm:h-16 sm:w-16"
                  aria-hidden="true"
                >
                  <svg
                    class="h-7 w-7 translate-x-0.5 sm:h-9 sm:w-9"
                    fill="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path d="M8 5v14l11-7z" />
                  </svg>
                </span>
              </div>
            </div>
            <div class="p-3 sm:p-4">
              <h3
                class="text-gray-900 text-lg sm:text-xl mb-2 line-clamp-2 group-hover/card:text-blue-600 transition-colors duration-200"
              >
                {{ rc.name }} ({{ lessonCount(rc) }})
              </h3>
            </div>
          </div>
        </Link>
      </article>
    </div>
  </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { stopAndResetAllVideos } from '@/composables/useStoryExclusiveVideo';

defineProps({
  courses: {
    type: Array,
    default: () => [],
  },
  title: {
    type: String,
    default: 'Các stories cùng level',
  },
});

function firstLessonId(courseLike) {
  return courseLike?.lessons?.[0]?.id ?? null;
}

function lessonCount(course) {
  const n = course?.lessons_count;
  if (typeof n === 'number' && !Number.isNaN(n)) {
    return n;
  }
  const list = course?.lessons;
  return Array.isArray(list) ? list.length : 0;
}

function relatedHref(rc) {
  const lid = firstLessonId(rc);
  if (lid) {
    return route('stories.listening', {
      course: rc.slug,
      lesson: lid,
    });
  }
  return route('stories.show', rc.slug);
}

function relatedAriaLabel(rc) {
  return firstLessonId(rc)
    ? `Nghe story — ${rc.name}`
    : `Xem story — ${rc.name}`;
}

function levelTagsForCourse(rc) {
  const tags = rc?.tags;
  if (!Array.isArray(tags) || tags.length === 0) {
    return [];
  }
  return tags;
}
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
