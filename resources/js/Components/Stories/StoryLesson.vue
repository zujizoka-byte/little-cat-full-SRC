<template>
  <div class="p-4">
    <div class="mb-4">
      <Link
        v-if="activeLessonId"
        :href="route('stories.show', { course: course.slug })"
        class="inline-block font-bold text-gray-900 leading-snug rounded hover:text-blue-600 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-1"
      >
        {{ course?.name }}
      </Link>
      <p
        v-else
        class="text-xs font-semibold text-gray-500 uppercase tracking-wider"
      >
        Lessons
      </p>
    </div>

    <div class="space-y-2">
      <Link
        v-for="lesson in course?.lessons || []"
        :key="lesson.id"
        :href="
          route('stories.listening', { course: course.slug, lesson: lesson.id })
        "
        class="block px-3 py-2 rounded-md border transition-colors"
        :class="
          lesson.id === activeLessonId
            ? 'border-blue-200 bg-blue-50'
            : 'border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300'
        "
      >
        <div class="flex items-center gap-3 min-w-0">
          <svg
            class="w-8 h-8 flex-shrink-0"
            :class="
              lesson.id === activeLessonId
                ? 'text-green-600 animate-pulse'
                : 'text-blue-600'
            "
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <circle cx="12" cy="12" r="9" />
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M10 8l6 4-6 4V8z"
            />
          </svg>
          <div class="text-base text-gray-900 line-clamp-2">
            {{ lesson.name }}
          </div>
        </div>
      </Link>

      <div
        v-if="!course?.lessons || course.lessons.length === 0"
        class="text-sm text-gray-500"
      >
        Chưa có lesson nào.
      </div>
    </div>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps({
  course: {
    type: Object,
    required: true,
  },
  activeLessonId: {
    type: String,
    default: null,
  },
  isPlaying: {
    type: Boolean,
    default: false,
  },
});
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
