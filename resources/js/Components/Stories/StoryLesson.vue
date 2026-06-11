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
        <div v-if="activeLessonId" class="min-w-0 flex-1">
          <p
            class="min-w-0 truncate text-xs font-bold leading-snug text-gray-900 sm:text-sm"
          >
            {{ course?.name }}
          </p>
        </div>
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
      v-if="activeLessonId && storyTotalLessons > 0"
      class="mb-4"
      :title="`Tiến độ: ${storyDoneLessons}/${storyTotalLessons} lesson`"
    >
      <div class="flex items-center justify-between gap-2">
        <span class="text-[11px] font-medium text-gray-500">
          {{ storyDoneLessons }}/{{ storyTotalLessons }}
        </span>
        <span class="text-[11px] font-medium text-gray-500">
          {{ storyProgressPercent }}%
        </span>
      </div>
      <div class="mt-1 h-1.5 overflow-hidden rounded-full bg-gray-100">
        <div
          class="h-full rounded-full bg-emerald-500 transition-[width]"
          :style="{ width: `${storyProgressPercent}%` }"
        />
      </div>
    </div>

    <div
      ref="lessonListScrollEl"
      class="min-h-0 flex-1 overflow-y-auto overscroll-y-contain pr-0.5 [-webkit-overflow-scrolling:touch]"
    >
      <VueDraggable
        v-model="localLessons"
        :disabled="!canReorderLessons"
        :animation="150"
        :delay="reorderTouchDelayMs"
        :delay-on-touch-only="true"
        handle=".lesson-drag-handle"
        ghost-class="story-lesson-drag-ghost"
        class="space-y-2"
        @end="persistLessonOrder"
      >
        <div
          v-for="(lesson, lessonIndex) in localLessons"
          :key="lesson.id"
          class="flex min-h-[48px] items-stretch overflow-hidden rounded-md border transition-colors sm:min-h-0"
          :class="
            isActiveLesson(lesson)
              ? [
                  'border-blue-200 bg-blue-50',
                  isLessonDone(lesson) ? 'border-b-2 border-b-emerald-500' : '',
                ]
              : [
                  'border-gray-200 bg-white hover:bg-gray-50 hover:border-gray-300',
                  isLessonDone(lesson) ? 'border-b-2 border-b-emerald-500' : '',
                ]
          "
        >
          <button
            v-if="canReorderLessons"
            type="button"
            class="lesson-drag-handle flex w-8 flex-shrink-0 touch-none items-center justify-center border-r border-gray-200/80 bg-gray-50 text-gray-400 hover:bg-gray-100 hover:text-gray-600 active:cursor-grabbing sm:w-7"
            aria-label="Kéo để sắp xếp bài (chỉ lưu cho tài khoản của bạn)"
            title="Kéo để sắp xếp (chỉ bạn thấy)"
            @click.prevent.stop
          >
            <svg
              class="h-5 w-5"
              viewBox="0 0 24 24"
              fill="currentColor"
              aria-hidden="true"
            >
              <circle cx="9" cy="6" r="1.25" />
              <circle cx="15" cy="6" r="1.25" />
              <circle cx="9" cy="12" r="1.25" />
              <circle cx="15" cy="12" r="1.25" />
              <circle cx="9" cy="18" r="1.25" />
              <circle cx="15" cy="18" r="1.25" />
            </svg>
          </button>
          <Link
            :ref="el => setLessonLinkRef(el, lesson.id)"
            :href="
              route('stories.listening', {
                course: course.slug,
                lesson: lesson.id,
              })
            "
            class="group/lesson block min-w-0 flex-1 px-3 py-2.5 sm:py-2"
            @click="stopAndResetAllVideos"
          >
            <div class="flex min-w-0 items-center gap-3">
              <span
                class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full border-2 text-sm font-extrabold tabular-nums transition-colors"
                :class="
                  isActiveLesson(lesson)
                    ? 'border-blue-500 bg-blue-500 text-white shadow-sm ring-2 ring-blue-200'
                    : 'border-gray-200 bg-gray-50 text-gray-700'
                "
              >
                {{ lessonIndex + 1 }}
              </span>
              <div
                class="line-clamp-2 text-sm leading-snug text-gray-900 sm:text-base"
              >
                {{ lesson.name }}
              </div>
              <div class="relative ml-auto shrink-0 text-right">
                <span
                  v-if="lesson.story_history?.is_done"
                  class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-100 text-emerald-700 transition-opacity group-hover/lesson:opacity-0"
                  aria-label="Done"
                  title="Done"
                >
                  <svg
                    class="h-3.5 w-3.5"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415.005l-3.2-3.15a1 1 0 111.402-1.43l2.492 2.454 6.5-6.5a1 1 0 011.421 0z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </span>
                <span
                  v-else
                  class="inline-flex items-center rounded-full bg-sky-100 px-2 py-0.5 text-[11px] font-medium text-sky-700 transition-opacity group-hover/lesson:opacity-0"
                >
                  {{ lessonProgressSummary(lesson) }}
                </span>
                <button
                  v-if="lesson.story_history?.is_done"
                  type="button"
                  class="absolute right-0 top-0 inline-flex h-6 w-6 items-center justify-center rounded-full border border-emerald-300 bg-white text-emerald-600 opacity-0 shadow-sm transition-opacity group-hover/lesson:opacity-100 hover:border-red-300 hover:text-red-500"
                  aria-label="Bỏ hoàn thành bài này"
                  title="Bỏ hoàn thành bài này"
                  @click.prevent.stop="setLessonDoneStatus(lesson, false)"
                >
                  <svg
                    class="h-3.5 w-3.5"
                    viewBox="0 0 20 20"
                    fill="currentColor"
                    aria-hidden="true"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M16.704 5.29a1 1 0 010 1.42l-7.2 7.2a1 1 0 01-1.415.005l-3.2-3.15a1 1 0 111.402-1.43l2.492 2.454 6.5-6.5a1 1 0 011.421 0z"
                      clip-rule="evenodd"
                    />
                  </svg>
                </button>
                <button
                  v-else
                  type="button"
                  class="absolute right-0 top-0 inline-flex h-6 w-6 items-center justify-center rounded-full border border-gray-300 bg-white text-gray-500 opacity-0 shadow-sm transition-opacity group-hover/lesson:opacity-100 hover:border-emerald-300 hover:text-emerald-600"
                  aria-label="Hoàn thành bài này"
                  title="Hoàn thành bài này"
                  @click.prevent.stop="setLessonDoneStatus(lesson, true)"
                >
                  <svg
                    class="h-3.5 w-3.5"
                    viewBox="0 0 20 20"
                    fill="none"
                    aria-hidden="true"
                  >
                    <rect
                      x="3.5"
                      y="3.5"
                      width="13"
                      height="13"
                      rx="2"
                      stroke="currentColor"
                      stroke-width="1.5"
                    />
                  </svg>
                </button>
                <span
                  class="pointer-events-none absolute right-8 top-1/2 -translate-y-1/2 whitespace-nowrap rounded-md bg-gray-900 px-2 py-1 text-[11px] font-medium text-white opacity-0 shadow-sm transition-opacity group-hover/lesson:opacity-100"
                >
                  {{
                    lesson.story_history?.is_done
                      ? 'Bỏ hoàn thành bài này'
                      : 'Hoàn thành bài này'
                  }}
                </span>
              </div>
            </div>
          </Link>
        </div>
      </VueDraggable>

      <div v-if="!localLessons.length" class="text-sm text-gray-500">
        Chưa có lesson nào.
      </div>
    </div>
  </div>
</template>

<script setup>
import axios from 'axios';
import { computed, nextTick, onMounted, ref, watch } from 'vue';
import { Link } from '@inertiajs/vue3';
import { VueDraggable } from 'vue-draggable-plus';
import { route } from 'ziggy-js';
import { useAlert } from '@/composables/useAlert';
import { useStoryLessonOrder } from '@/composables/useStoryLessonOrder';
import { stopAndResetAllVideos } from '@/composables/useStoryExclusiveVideo';
import { useStoryVideoAutoNextLesson } from '@/composables/useStoryVideoAutoNextLesson';

/** Tránh coi vuốt dọc trên mobile là kéo sắp xếp (Sortable). */
const reorderTouchDelayMs = 140;

const props = defineProps({
  course: {
    type: Object,
    required: true,
  },
  activeLessonId: {
    type: [String, Number],
    default: null,
  },
});

const { autoNextLessonEnabled, toggleAutoNextLesson } =
  useStoryVideoAutoNextLesson();
const { notice, error } = useAlert();

const {
  localLessons,
  canReorderLessons,
  lessonOrderSyncKey,
  persistLessonOrder,
} = useStoryLessonOrder(() => props.course);

function isActiveLesson(lesson) {
  if (props.activeLessonId == null || lesson == null) {
    return false;
  }
  return String(lesson.id) === String(props.activeLessonId);
}

const storyTotalLessons = computed(() => {
  const lessons = props.course?.lessons;
  return Array.isArray(lessons) ? lessons.length : 0;
});

const storyDoneLessons = computed(() => {
  const lessons = props.course?.lessons;
  if (!Array.isArray(lessons)) {
    return 0;
  }

  return lessons.filter(lesson => Boolean(lesson?.story_history?.is_done))
    .length;
});

const storyProgressPercent = computed(() => {
  if (storyTotalLessons.value === 0) {
    return 0;
  }

  return Math.round((storyDoneLessons.value / storyTotalLessons.value) * 100);
});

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

function lessonProgressSummary(lesson) {
  const history = lesson?.story_history;
  if (!history) {
    return '0/4';
  }

  const count = [
    history.listening,
    history.reading,
    history.quiz,
    history.voice_acting,
  ].filter(Boolean).length;

  return `${count}/4`;
}

function isLessonDone(lesson) {
  const history = lesson?.story_history;
  if (!history) {
    return false;
  }

  return Boolean(history.is_done);
}

async function setLessonDoneStatus(lesson, isDone) {
  const history = lesson?.story_history ?? {};

  try {
    const response = await axios.put(
      route('stories.history.update', {
        course: props.course.slug,
        lesson: lesson.id,
      }),
      {
        listening: Boolean(history.listening),
        reading: Boolean(history.reading),
        quiz: Boolean(history.quiz),
        voice_acting: Boolean(history.voice_acting),
        is_done: isDone,
      }
    );

    lesson.story_history = response.data?.history ?? {
      listening: Boolean(history.listening),
      reading: Boolean(history.reading),
      quiz: Boolean(history.quiz),
      voice_acting: Boolean(history.voice_acting),
      is_done: isDone,
      started_at: history.started_at ?? null,
      done_at: isDone ? (history.done_at ?? new Date().toISOString()) : null,
    };

    notice(
      isDone
        ? 'Bạn vừa xác nhận hoàn thành bài này.'
        : 'Bạn vừa xác nhận chưa hoàn thành bài này.'
    );
  } catch (_err) {
    error('Không thể cập nhật tiến độ', 'Vui lòng thử lại.');
  }
}

watch(
  () => [props.activeLessonId, lessonOrderSyncKey.value],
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

:deep(.story-lesson-drag-ghost) {
  opacity: 0.65;
}
</style>
