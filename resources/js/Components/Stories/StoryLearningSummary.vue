<template>
  <section
    class="mt-3 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm"
    aria-label="Tổng quan bài học"
  >
    <div
      class="flex flex-col gap-3 border-b border-gray-100 pb-3 sm:flex-row sm:items-start sm:justify-between"
    >
      <div>
        <h2 class="text-sm font-semibold text-gray-900 sm:text-base">
          Tóm tắt bài học
        </h2>
        <p class="text-xs text-gray-500 sm:text-sm">
          Theo dõi tiến độ hiện tại của lesson này và tổng quan cả story.
        </p>
      </div>
      <div
        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
        :class="
          lessonHistory?.is_done
            ? 'bg-emerald-100 text-emerald-700'
            : 'bg-sky-100 text-sky-700'
        "
      >
        {{ completedActivities.length }}/4 hạng mục
      </div>
    </div>

    <div class="mt-4 grid gap-3 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)]">
      <div class="rounded-xl bg-gray-50 p-3">
        <div class="grid gap-3 sm:grid-cols-2">
          <div class="rounded-lg border border-gray-200 bg-white px-3 py-2.5">
            <p
              class="text-xs font-medium uppercase tracking-wide text-gray-500"
            >
              Ngày học bài
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ startedAtLabel }}
            </p>
          </div>
          <div class="rounded-lg border border-gray-200 bg-white px-3 py-2.5">
            <p
              class="text-xs font-medium uppercase tracking-wide text-gray-500"
            >
              Ngày hoàn thành
            </p>
            <p class="mt-1 text-sm font-semibold text-gray-900">
              {{ doneAtLabel }}
            </p>
          </div>
        </div>

        <div class="mt-3 rounded-lg border border-gray-200 bg-white px-3 py-3">
          <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
            Đã hoàn thành những hạng mục nào
          </p>
          <div class="mt-2 flex flex-wrap gap-2">
            <span
              v-for="item in activityItems"
              :key="item.key"
              class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium"
              :class="
                item.done
                  ? 'bg-emerald-100 text-emerald-700'
                  : 'bg-gray-100 text-gray-500'
              "
            >
              <span
                class="inline-flex h-4 w-4 items-center justify-center rounded-full"
                :class="item.done ? 'bg-emerald-200' : 'bg-gray-200'"
              >
                <svg
                  v-if="item.done"
                  class="h-2.5 w-2.5"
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
              {{ item.label }}
            </span>
            <span
              v-if="completedActivities.length === 0"
              class="text-sm text-gray-500"
            >
              Chưa hoàn thành hạng mục nào.
            </span>
          </div>
        </div>
      </div>

      <div
        class="rounded-xl border border-sky-100 bg-gradient-to-br from-sky-50 via-white to-emerald-50 p-4"
      >
        <p class="text-xs font-medium uppercase tracking-wide text-sky-700">
          Overview Story
        </p>
        <div class="mt-2 flex items-end gap-2">
          <span class="text-3xl font-extrabold text-gray-900">
            {{ completedLessonCount }}
          </span>
          <span class="pb-1 text-sm font-medium text-gray-500">
            / {{ totalLessonCount }} bài
          </span>
        </div>
        <p class="mt-2 text-sm text-gray-600">
          Đã hoàn thành {{ overviewPercent }}% tổng số bài học trong story này.
        </p>
        <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/80">
          <div
            class="h-full rounded-full bg-gradient-to-r from-sky-500 to-emerald-500 transition-all"
            :style="{ width: `${overviewPercent}%` }"
          />
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  course: {
    type: Object,
    required: true,
  },
  lesson: {
    type: Object,
    required: true,
  },
});

const lessonHistory = computed(() => props.lesson?.story_history ?? null);

const activityItems = computed(() => {
  const history = lessonHistory.value;

  return [
    { key: 'listening', label: 'Listening', done: Boolean(history?.listening) },
    { key: 'reading', label: 'Reading', done: Boolean(history?.reading) },
    { key: 'quiz', label: 'Quiz', done: Boolean(history?.quiz) },
    {
      key: 'voice_acting',
      label: 'Voice Acting',
      done: Boolean(history?.voice_acting),
    },
  ];
});

const completedActivities = computed(() =>
  activityItems.value.filter(item => item.done)
);

const totalLessonCount = computed(() => {
  const lessons = props.course?.lessons;
  return Array.isArray(lessons) ? lessons.length : 0;
});

const completedLessonCount = computed(() => {
  const lessons = props.course?.lessons;
  if (!Array.isArray(lessons)) {
    return 0;
  }

  return lessons.filter(lesson => Boolean(lesson?.story_history?.is_done))
    .length;
});

const overviewPercent = computed(() => {
  if (totalLessonCount.value === 0) {
    return 0;
  }

  return Math.round(
    (completedLessonCount.value / totalLessonCount.value) * 100
  );
});

function formatDateTime(value) {
  if (!value) {
    return '-';
  }

  const date = new Date(value);
  if (Number.isNaN(date.getTime())) {
    return '-';
  }

  return new Intl.DateTimeFormat('vi-VN', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit',
  }).format(date);
}

const startedAtLabel = computed(() =>
  formatDateTime(lessonHistory.value?.started_at)
);
const doneAtLabel = computed(() =>
  formatDateTime(lessonHistory.value?.done_at)
);
</script>
