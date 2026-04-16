<template>
  <section
    class="mt-4 rounded-2xl border border-gray-200 bg-white p-4 shadow-sm"
    aria-label="Tổng quan story"
  >
    <div
      class="flex flex-col gap-3 border-b border-gray-100 pb-3 sm:flex-row sm:items-start sm:justify-between"
    >
      <div>
        <h2 class="text-sm font-semibold text-gray-900 sm:text-base">
          Tổng quan story
        </h2>
        <p class="text-xs text-gray-500 sm:text-sm">
          Nắm nhanh tiến độ học toàn bộ story trước khi vào từng bài.
        </p>
      </div>
      <div
        class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-semibold"
        :class="
          isStoryDone
            ? 'bg-emerald-100 text-emerald-700'
            : 'bg-sky-100 text-sky-700'
        "
      >
        {{ completedLessonCount }}/{{ totalLessonCount }} bài hoàn thành
      </div>
    </div>

    <div
      class="mt-4 grid gap-3 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]"
    >
      <div class="rounded-xl bg-gray-50 p-3">
        <div class="rounded-lg border border-gray-200 bg-white px-3 py-3">
          <p class="text-xs font-medium uppercase tracking-wide text-gray-500">
            Tiến độ theo hạng mục
          </p>
          <div class="mt-3 grid gap-2 sm:grid-cols-2">
            <div
              v-for="item in activityProgress"
              :key="item.key"
              class="rounded-lg border border-gray-200 px-3 py-2.5"
            >
              <div class="flex items-center justify-between gap-2">
                <span class="text-sm font-medium text-gray-800">
                  {{ item.label }}
                </span>
                <span class="text-xs font-semibold text-gray-500">
                  {{ item.done }}/{{ totalLessonCount }}
                </span>
              </div>
              <div class="mt-2 h-2 overflow-hidden rounded-full bg-gray-100">
                <div
                  class="h-full rounded-full bg-gradient-to-r from-sky-500 to-emerald-500 transition-all"
                  :style="{ width: `${item.percent}%` }"
                />
              </div>
            </div>
          </div>
        </div>
      </div>

      <div
        class="rounded-xl border border-sky-100 bg-gradient-to-br from-sky-50 via-white to-emerald-50 p-4"
      >
        <p class="text-xs font-medium uppercase tracking-wide text-sky-700">
          Overview
        </p>
        <div class="mt-2 flex items-end gap-2">
          <span class="text-3xl font-extrabold text-gray-900">
            {{ overviewPercent }}%
          </span>
          <span class="pb-1 text-sm font-medium text-gray-500">
            hoàn thành
          </span>
        </div>
        <p class="mt-2 text-sm text-gray-600">
          {{ completedLessonCount }} trên {{ totalLessonCount }} bài đã được
          đánh dấu hoàn thành.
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
});

const lessons = computed(() => {
  const list = props.course?.lessons;
  return Array.isArray(list) ? list : [];
});

const totalLessonCount = computed(() => lessons.value.length);

const completedLessonCount = computed(
  () =>
    lessons.value.filter(lesson => Boolean(lesson?.story_history?.is_done))
      .length
);

const isStoryDone = computed(
  () =>
    totalLessonCount.value > 0 &&
    completedLessonCount.value === totalLessonCount.value
);

const overviewPercent = computed(() => {
  if (totalLessonCount.value === 0) {
    return 0;
  }

  return Math.round(
    (completedLessonCount.value / totalLessonCount.value) * 100
  );
});

const activityProgress = computed(() => {
  const keys = [
    { key: 'listening', label: 'Listening' },
    { key: 'reading', label: 'Reading' },
    { key: 'quiz', label: 'Quiz' },
    { key: 'voice_acting', label: 'Voice Acting' },
  ];

  return keys.map(item => {
    const done = lessons.value.filter(lesson =>
      Boolean(lesson?.story_history?.[item.key])
    ).length;
    const percent =
      totalLessonCount.value === 0
        ? 0
        : Math.round((done / totalLessonCount.value) * 100);

    return {
      ...item,
      done,
      percent,
    };
  });
});
</script>
