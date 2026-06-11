<template>
  <section class="mt-2" aria-label="Tóm tắt bài học">
    <div
      class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between"
    >
      <div class="flex flex-wrap items-center gap-2">
        <span
          class="inline-flex items-center rounded-full bg-gray-50 px-2.5 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-200"
        >
          Ngày học: {{ startedAtLabel }}
        </span>
        <span
          class="inline-flex items-center rounded-full bg-gray-50 px-2.5 py-1 text-xs font-semibold text-gray-700 ring-1 ring-gray-200"
        >
          Ngày hoàn thành: {{ doneAtLabel }}
        </span>
      </div>

      <div class="flex flex-wrap gap-2">
        <span
          v-for="item in activityItems"
          :key="item.key"
          class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-semibold ring-1"
          :class="
            item.done
              ? 'bg-emerald-50 text-emerald-700 ring-emerald-100'
              : 'bg-gray-50 text-gray-500 ring-gray-200'
          "
        >
          <svg
            v-if="item.done"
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
          {{ item.label }}
        </span>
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
