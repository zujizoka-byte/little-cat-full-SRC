<template>
  <div
    class="flex min-w-0 flex-1 items-center gap-2 overflow-x-auto pb-0.5 [-ms-overflow-style:none] [scrollbar-width:none] sm:flex-wrap sm:overflow-visible sm:pb-0 [&::-webkit-scrollbar]:hidden"
  >
    <button
      type="button"
      class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-2xl border border-gray-200 bg-white text-gray-700 shadow-sm transition-colors hover:bg-gray-50 active:bg-gray-100 sm:hidden"
      title="Mở danh sách bài học"
      aria-label="Mở danh sách bài học"
      @click="openMobileSidebar"
    >
      <svg
        class="h-4 w-4"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
        stroke-width="2"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M4 6h16M4 12h16M4 18h16"
        />
      </svg>
    </button>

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
      <span class="hidden whitespace-nowrap sm:inline">Nghe</span>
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
          ? 'bg-sky-500 text-white border-sky-500'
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
      <span class="hidden whitespace-nowrap sm:inline">Đọc</span>
    </Link>

    <Link
      v-if="hasVoiceActingVideo"
      :href="
        route('stories.voice-acting', {
          course: course.slug,
          lesson: lesson.id,
        })
      "
      as="button"
      type="button"
      aria-label="Voice Acting"
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation"
      :class="
        activeTab === 'voice-acting'
          ? 'bg-sky-500 text-white border-sky-500'
          : 'bg-white text-gray-800 border-gray-200 hover:bg-rose-50 hover:border-rose-200'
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
            d="M12 14a3 3 0 003-3V7a3 3 0 10-6 0v4a3 3 0 003 3z"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M19 11a7 7 0 01-14 0"
          />
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 18v4" />
          <path stroke-linecap="round" stroke-linejoin="round" d="M8 22h8" />
        </svg>
      </span>
      <span class="hidden whitespace-nowrap sm:inline">Lồng tiếng</span>
    </Link>

    <Link
      v-if="hasQuiz"
      :href="route('stories.quiz', { course: course.slug, lesson: lesson.id })"
      as="button"
      type="button"
      aria-label="Quiz"
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation"
      :class="
        activeTab === 'quiz'
          ? 'bg-sky-500 text-white border-sky-500'
          : 'bg-white text-gray-800 border-gray-200 hover:bg-yellow-50 hover:border-yellow-200'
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
    </Link>

    <button
      v-else
      type="button"
      aria-label="Quiz"
      disabled
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation opacity-50 cursor-not-allowed bg-white text-gray-800 border-gray-200"
      title="Bài học này chưa có quiz"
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

    <Link
      :href="mathTabHref"
      as="button"
      type="button"
      aria-label="Học toán"
      class="shrink-0 rounded-2xl border px-2 py-1 text-xs font-extrabold transition-colors sm:px-2.5 sm:text-sm md:text-base flex items-center justify-center gap-1 sm:gap-1.5 touch-manipulation"
      :class="
        activeTab === 'math'
          ? 'bg-pink-500 text-white border-pink-500'
          : 'bg-white text-gray-800 border-gray-200 hover:bg-pink-50 hover:border-pink-200'
      "
    >
      <span
        class="flex h-7 w-7 shrink-0 items-center justify-center rounded-2xl sm:h-8 sm:w-8"
        :class="
          activeTab === 'math'
            ? 'bg-white/25 ring-1 ring-white/30'
            : 'bg-gradient-to-br from-pink-100 to-orange-100 text-pink-600 ring-1 ring-pink-200/80'
        "
      >
        <svg
          class="h-4 w-4 sm:h-[1.125rem] sm:w-[1.125rem]"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.75"
          stroke-linecap="round"
          stroke-linejoin="round"
          aria-hidden="true"
        >
          <path d="M4 7h6M7 4v6" />
          <path d="M14 7h6" />
          <path d="M4 17l5-5M4 12l5 5" />
          <circle
            cx="17"
            cy="12.5"
            r="1.35"
            fill="currentColor"
            stroke="none"
          />
          <circle
            cx="17"
            cy="17.5"
            r="1.35"
            fill="currentColor"
            stroke="none"
          />
          <path d="M13.5 15h7" />
        </svg>
      </span>
      <span class="hidden whitespace-nowrap sm:inline">Học toán</span>
    </Link>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

const props = defineProps({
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

const mathTabHref = computed(() => {
  const slug = page.props.mathGameSlug;
  if (page.props.isAccessMath && slug) {
    return route('maths.show', slug);
  }

  return route('stories.math', {
    course: props.course.slug,
    lesson: props.lesson.id,
  });
});

const hasVoiceActingVideo = computed(() => {
  const voiceActingFile = props.lesson?.video?.voice_acting_file;
  return typeof voiceActingFile === 'string' && voiceActingFile.trim() !== '';
});

const hasQuiz = computed(() => {
  return props.lesson?.quiz_id !== null && props.lesson?.quiz_id !== undefined;
});

const openMobileSidebar = () => {
  if (typeof window === 'undefined') {
    return;
  }

  window.dispatchEvent(new Event('app:open-mobile-sidebar'));
};
</script>
