<template>
  <section v-if="summary" class="mb-6" aria-label="Tổng quan học tập">
    <div
      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6"
    >
      <article
        v-for="card in metricCards"
        :key="card.label"
        class="rounded-xl bg-white p-4 sm:p-6 shadow-lg"
      >
        <div class="flex items-center">
          <div :class="['p-3 rounded-lg', card.iconBgClass]">
            <svg
              class="w-6 h-6"
              :class="card.iconTextClass"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                :d="card.iconPath"
              />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">{{ card.label }}</p>
            <p class="text-2xl font-bold text-gray-900">{{ card.value }}</p>
          </div>
        </div>
      </article>
    </div>

    <div
      class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6"
    >
      <article
        v-for="item in activityItems"
        :key="item.key"
        class="rounded-xl bg-white p-4 sm:p-6 shadow-lg"
      >
        <div class="flex items-center">
          <div :class="['p-3 rounded-lg', item.iconBgClass]">
            <svg
              class="w-6 h-6"
              :class="item.iconTextClass"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                :d="item.iconPath"
              />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">{{ item.label }}</p>
            <p class="text-2xl font-bold text-gray-900">{{ item.value }}</p>
          </div>
        </div>
      </article>
    </div>

    <section class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
      <div class="flex items-center justify-between gap-3">
        <div>
          <h3 class="text-lg font-bold text-gray-900">Lịch sử bài học</h3>
          <p class="text-sm text-gray-600">Các lesson học gần nhất của bạn.</p>
        </div>
      </div>

      <div v-if="summary.recent_lessons.length" class="mt-4 space-y-3">
        <Link
          v-for="item in summary.recent_lessons"
          :key="`${item.course?.slug}-${item.lesson?.id}`"
          :href="
            route('stories.listening', {
              course: item.course?.slug,
              lesson: item.lesson?.id,
            })
          "
          class="flex items-center gap-3 rounded-xl border border-gray-200 px-3 py-3 transition hover:border-sky-200 hover:bg-sky-50/60"
        >
          <div
            class="flex h-12 w-12 shrink-0 items-center justify-center overflow-hidden rounded-xl bg-gray-100"
          >
            <img
              v-if="item.course?.image_url"
              :src="item.course.image_url"
              :alt="item.course?.name"
              class="h-full w-full object-cover"
            />
            <span v-else class="text-sm font-bold text-gray-400">
              {{ item.course?.name?.charAt(0) ?? '?' }}
            </span>
          </div>

          <div class="min-w-0 flex-1">
            <p class="truncate text-sm font-semibold text-gray-900">
              {{ item.lesson?.name ?? 'Bài học' }}
            </p>
            <p class="truncate text-xs text-gray-500">
              {{ item.course?.name ?? 'Story' }} •
              {{ progressLabel(item.story_history) }}
            </p>
          </div>

          <div class="shrink-0 text-right">
            <p class="text-xs font-medium text-gray-500">
              {{ formatDateTime(item.updated_at) }}
            </p>
          </div>
        </Link>
      </div>

      <div
        v-else
        class="mt-4 rounded-xl border border-dashed border-gray-200 bg-gray-50 px-4 py-6 text-sm text-gray-500"
      >
        Bạn chưa có lesson nào học gần đây.
      </div>
    </section>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const props = defineProps({
  summary: {
    type: Object,
    default: null,
  },
});

const metricCards = computed(() => {
  if (!props.summary) {
    return [];
  }

  return [
    {
      label: 'Story đang học',
      value: props.summary.metrics.stories_in_progress,
      iconBgClass: 'bg-blue-100',
      iconTextClass: 'text-blue-600',
      iconPath:
        'M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79',
    },
    {
      label: 'Bài học hoàn thành',
      value: props.summary.metrics.completed_lessons,
      iconBgClass: 'bg-green-100',
      iconTextClass: 'text-green-600',
      iconPath: 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
    },
    {
      label: 'Story hoàn thành',
      value: props.summary.metrics.completed_stories,
      iconBgClass: 'bg-yellow-100',
      iconTextClass: 'text-yellow-600',
      iconPath: 'M5 13l4 4L19 7',
    },
    {
      label: 'Tỷ lệ hoàn thành',
      value: `${props.summary.metrics.completion_rate}%`,
      iconBgClass: 'bg-purple-100',
      iconTextClass: 'text-purple-600',
      iconPath: 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
    },
  ];
});

const activityItems = computed(() => {
  if (!props.summary) {
    return [];
  }

  return [
    {
      key: 'listening',
      label: 'Listening',
      value: props.summary.activity_totals.listening,
      iconBgClass: 'bg-sky-100',
      iconTextClass: 'text-sky-600',
      iconPath:
        'M12 3a9 9 0 00-9 9v3a3 3 0 003 3h1v-6H6a1 1 0 00-1 1v2a7 7 0 0114 0v-2a1 1 0 00-1-1h-1v6h1a3 3 0 003-3v-3a9 9 0 00-9-9z',
    },
    {
      key: 'reading',
      label: 'Reading',
      value: props.summary.activity_totals.reading,
      iconBgClass: 'bg-emerald-100',
      iconTextClass: 'text-emerald-600',
      iconPath:
        'M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79',
    },
    {
      key: 'quiz',
      label: 'Quiz',
      value: props.summary.activity_totals.quiz,
      iconBgClass: 'bg-amber-100',
      iconTextClass: 'text-amber-600',
      iconPath:
        'M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
    },
    {
      key: 'voice_acting',
      label: 'Lồng tiếng',
      value: props.summary.activity_totals.voice_acting,
      iconBgClass: 'bg-rose-100',
      iconTextClass: 'text-rose-600',
      iconPath:
        'M12 14a3 3 0 003-3V7a3 3 0 10-6 0v4a3 3 0 003 3zM19 11a7 7 0 01-14 0M12 18v4M8 22h8',
    },
  ];
});

function progressLabel(history) {
  if (!history) {
    return '0/4 hạng mục';
  }

  const count = [
    history.listening,
    history.reading,
    history.quiz,
    history.voice_acting,
  ].filter(Boolean).length;

  return history.is_done ? 'Đã hoàn thành bài' : `${count}/4 hạng mục`;
}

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
</script>
