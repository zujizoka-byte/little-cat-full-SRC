<template>
  <div class="mt-2 flex min-h-0 flex-1 flex-col overflow-hidden p-3 sm:p-4">
    <div class="mb-4 flex min-w-0 shrink-0 items-center justify-between gap-2">
      <div class="flex min-w-0 flex-1 items-center gap-2">
        <Link
          v-if="activeLessonId"
          :href="route('stories.show', { course: course.slug })"
          class="inline-flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-md text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-1"
          aria-label="Về trang khóa học"
          @click="stopAndResetAllVideos"
        >
          <svg
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M15 18l-6-6 6-6"
            />
          </svg>
        </Link>
        <Link
          v-else
          :href="route('stories.index')"
          class="inline-flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-md text-gray-600 hover:bg-gray-100 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-300 focus:ring-offset-1"
          aria-label="Về danh sách stories"
          @click="stopAndResetAllVideos"
        >
          <svg
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M15 18l-6-6 6-6"
            />
          </svg>
        </Link>
        <p
          v-if="activeLessonId"
          class="min-w-0 truncate text-xs font-bold leading-snug text-gray-900 sm:text-sm"
        >
          {{ course?.name }}
        </p>
        <p
          v-else
          class="text-xs font-semibold uppercase tracking-wider text-gray-500"
        >
          Lessons
        </p>
      </div>

      <div
        v-if="course?.lessons?.length"
        class="flex shrink-0 items-center gap-2 mr-2"
      >
        <span class="hidden text-xs font-medium text-gray-600 sm:inline"
          >Auto next</span
        >
        <button
          type="button"
          role="switch"
          :aria-checked="autoNextLessonEnabled"
          :aria-label="
            autoNextLessonEnabled
              ? 'Tắt tự chuyển sang bài tiếp khi hết video'
              : 'Bật tự chuyển sang bài tiếp khi hết video'
          "
          class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer items-center rounded-full border-2 border-transparent transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1"
          :class="autoNextLessonEnabled ? 'bg-blue-600' : 'bg-gray-300'"
          @click="toggleAutoNextLesson"
        >
          <span
            class="pointer-events-none inline-block h-5 w-5 rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
            :class="
              autoNextLessonEnabled
                ? 'translate-x-[1.375rem]'
                : 'translate-x-0.5'
            "
          />
        </button>
      </div>
    </div>

    <div
      ref="lessonListScrollEl"
      class="min-h-0 flex-1 space-y-2 overflow-y-auto overscroll-y-contain pr-0.5 [-webkit-overflow-scrolling:touch]"
    >
      <Link
        v-for="(lesson, lessonIndex) in course?.lessons || []"
        :key="lesson.id"
        :ref="el => setLessonLinkRef(el, lesson.id)"
        :href="
          route('stories.listening', { course: course.slug, lesson: lesson.id })
        "
        class="block min-h-[48px] rounded-md border px-3 py-2.5 transition-colors sm:min-h-0 sm:py-2"
        @click="stopAndResetAllVideos"
        :class="
          lesson.id === activeLessonId
            ? 'border-blue-200 bg-blue-50'
            : 'border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300'
        "
      >
        <div class="flex items-center gap-3 min-w-0">
          <span
            class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full text-sm font-extrabold tabular-nums border-2 transition-colors"
            :class="
              lesson.id === activeLessonId
                ? 'border-blue-500 bg-blue-500 text-white shadow-sm ring-2 ring-blue-200'
                : 'border-gray-200 bg-gray-50 text-gray-700'
            "
          >
            {{
              lesson.order_number > 0 ? lesson.order_number : lessonIndex + 1
            }}
          </span>
          <div
            class="text-sm leading-snug text-gray-900 line-clamp-2 sm:text-base"
          >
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
import { nextTick, onMounted, ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { stopAndResetAllVideos } from '@/composables/useStoryExclusiveVideo';
import { useStoryVideoAutoNextLesson } from '@/composables/useStoryVideoAutoNextLesson';

const props = defineProps({
  course: {
    type: Object,
    required: true,
  },
  activeLessonId: {
    type: String,
    default: null,
  },
});

const { autoNextLessonEnabled, toggleAutoNextLesson } =
  useStoryVideoAutoNextLesson();

const lessonListScrollEl = ref(null);
const lessonLinkRefs = new Map();

function setLessonLinkRef(el, lessonId) {
  const key = String(lessonId);
  if (el) {
    lessonLinkRefs.set(key, el.$el ?? el);
  } else {
    lessonLinkRefs.delete(key);
  }
}

function scrollActiveLessonIntoView() {
  if (!props.activeLessonId) {
    return;
  }
  const container = lessonListScrollEl.value;
  const el = lessonLinkRefs.get(String(props.activeLessonId));
  if (!container || !el || !container.contains(el)) {
    return;
  }
  const cr = container.getBoundingClientRect();
  const er = el.getBoundingClientRect();
  const topWithinContent = container.scrollTop + (er.top - cr.top);
  const targetTop =
    topWithinContent - container.clientHeight / 2 + er.height / 2;
  const maxScroll = Math.max(
    0,
    container.scrollHeight - container.clientHeight
  );
  const clamped = Math.max(0, Math.min(targetTop, maxScroll));
  container.scrollTo({ top: clamped, behavior: 'smooth' });
}

watch(
  () => [props.activeLessonId, props.course?.lessons?.length],
  () => {
    nextTick(() => {
      scrollActiveLessonIntoView();
      requestAnimationFrame(() => {
        scrollActiveLessonIntoView();
      });
    });
  },
  { flush: 'post', immediate: true }
);

onMounted(() => {
  nextTick(() => {
    scrollActiveLessonIntoView();
  });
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
