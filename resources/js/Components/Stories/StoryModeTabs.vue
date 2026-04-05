<template>
  <div
    class="flex min-w-0 flex-1 items-center gap-2 overflow-x-auto pb-0.5 [-ms-overflow-style:none] [scrollbar-width:none] sm:flex-wrap sm:overflow-visible sm:pb-0 [&::-webkit-scrollbar]:hidden"
  >
    <Link
      :href="
        route('stories.listening', { course: course.slug, lesson: lesson.id })
      "
      as="button"
      type="button"
      aria-label="Listening"
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation"
      :class="
        activeTab === 'listening'
          ? 'bg-sky-500 text-white border-sky-500'
          : 'bg-white text-gray-800 border-gray-200 hover:bg-sky-50 hover:border-sky-200'
      "
    >
      <span
        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-8 sm:w-8"
      >
        <svg
          class="h-3.5 w-3.5 sm:h-4 sm:w-4"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M4 12a8 8 0 0116 0v5a2 2 0 01-2 2h-1v-7h1a1 1 0 011 1v4"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M4 12v5a2 2 0 002 2h1v-7H6a1 1 0 00-1 1v4"
          />
        </svg>
      </span>
      <span class="hidden whitespace-nowrap sm:inline">Listening</span>
    </Link>

    <Link
      :href="
        route('stories.reading', { course: course.slug, lesson: lesson.id })
      "
      as="button"
      type="button"
      aria-label="Reading"
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation"
      :class="
        activeTab === 'reading'
          ? 'bg-emerald-500 text-white border-emerald-500'
          : 'bg-white text-gray-800 border-gray-200 hover:bg-emerald-50 hover:border-emerald-200'
      "
    >
      <span
        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-8 sm:w-8"
      >
        <svg
          class="h-3.5 w-3.5 sm:h-4 sm:w-4"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79"
          />
        </svg>
      </span>
      <span class="hidden whitespace-nowrap sm:inline">Reading</span>
    </Link>

    <button
      type="button"
      aria-label="Quiz"
      disabled
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation opacity-50 cursor-not-allowed"
      :class="
        activeTab === 'quiz'
          ? 'bg-violet-500 text-white border-violet-500'
          : 'bg-white text-gray-800 border-gray-200'
      "
    >
      <span
        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-8 sm:w-8"
      >
        <svg
          class="h-3.5 w-3.5 sm:h-4 sm:w-4"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 11h6" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 15h4" />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M8 5h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7a2 2 0 012-2z"
          />
        </svg>
      </span>
      <span class="hidden whitespace-nowrap sm:inline">Quiz</span>
    </button>

    <button
      type="button"
      aria-label="Game"
      disabled
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation opacity-50 cursor-not-allowed"
      :class="
        activeTab === 'game'
          ? 'bg-amber-500 text-white border-amber-500'
          : 'bg-white text-gray-800 border-gray-200'
      "
    >
      <span
        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-8 sm:w-8"
      >
        <svg
          class="h-3.5 w-3.5 sm:h-4 sm:w-4"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M7 12h3l1-2h2l1 2h3"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M7 12v4a2 2 0 002 2h6a2 2 0 002-2v-4"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9 10l-1-2H6l1 2"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15 10l1-2h2l-1 2"
          />
        </svg>
      </span>
      <span class="hidden whitespace-nowrap sm:inline">Game</span>
    </button>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps({
  activeTab: {
    type: String,
    default: 'listening',
  },
  course: {
    type: Object,
    required: true,
  },
  lesson: {
    type: Object,
    required: true,
  },
});
</script>
