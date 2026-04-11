<template>
  <div class="mb-6">
    <div class="flex items-center justify-between mb-2">
      <div class="flex items-center gap-2">
        <span class="text-2xl">⭐</span>
        <span class="text-base font-bold text-gray-700">
          {{ currentIndex + 1 }} / {{ totalQuestions }}
        </span>
      </div>
      <span
        class="text-sm font-semibold text-sky-600 bg-sky-50 px-3 py-1 rounded-full"
      >
        {{ percent }}%
      </span>
    </div>
    <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
      <div
        class="bg-gradient-to-r from-sky-400 to-blue-500 h-3 rounded-full transition-all duration-500"
        :style="{ width: `${percent}%` }"
      />
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  currentIndex: {
    type: Number,
    required: true,
  },
  totalQuestions: {
    type: Number,
    required: true,
  },
});

const percent = computed(() => {
  if (!props.totalQuestions || props.totalQuestions <= 0) {
    return 0;
  }

  return Math.round(((props.currentIndex + 1) / props.totalQuestions) * 100);
});
</script>
