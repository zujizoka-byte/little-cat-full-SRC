<template>
  <div v-if="steps && steps.length > 0" class="mt-4">
    <div
      class="rounded-2xl border border-sky-100 bg-gradient-to-r from-white to-sky-50/80 p-3 shadow-sm sm:p-4"
    >
      <div class="flex flex-wrap items-center gap-2.5">
        <template v-for="step in steps" :key="step.id">
          <button
            @click="playStep(step)"
            class="relative flex h-8 w-8 shrink-0 cursor-pointer touch-manipulation items-center justify-center rounded-full text-[11px] font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 sm:h-9 sm:w-9 sm:text-xs"
            :title="step.content"
            :class="
              activeStepId === step.id
                ? 'scale-105 border-2 border-sky-300 bg-sky-500 text-white shadow-xl shadow-sky-500/30 ring-2 ring-sky-200 !font-bold'
                : 'border border-gray-200 bg-white text-gray-700 shadow-sm hover:-translate-y-0.5 hover:border-sky-300 hover:bg-sky-50 hover:text-sky-700 hover:shadow-md'
            "
          >
            {{ step.step }}
          </button>
        </template>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  steps: {
    type: Array,
    required: true,
  },
  currentTimeSec: {
    type: Number,
    required: true,
  },
});

const emit = defineEmits(['seekAndPlay', 'pause']);

const activeStepId = ref(null);
const currentStepEndSec = ref(0);
const isStepSegmentPlaying = ref(false);

const parseToSeconds = timeStr => {
  if (!timeStr) return 0;
  const parts = timeStr.split(':');
  let seconds = 0;
  if (parts.length === 3) {
    seconds += parseInt(parts[0], 10) * 3600;
    seconds += parseInt(parts[1], 10) * 60;
    seconds += parseFloat(parts[2]);
  } else if (parts.length === 2) {
    seconds += parseInt(parts[0], 10) * 60;
    seconds += parseFloat(parts[1]);
  }
  return seconds;
};

const playStep = step => {
  const startSec = parseToSeconds(step.start_time);
  const endSec = parseToSeconds(step.end_time);

  activeStepId.value = step.id;
  currentStepEndSec.value = endSec;
  isStepSegmentPlaying.value = true;

  emit('seekAndPlay', startSec);
};

// Monitor current time from parent video player
watch(
  () => props.currentTimeSec,
  newTime => {
    // 1. Auto-pause logic if we are playing a specific step segment
    if (isStepSegmentPlaying.value && newTime >= currentStepEndSec.value) {
      emit('pause');
      isStepSegmentPlaying.value = false; // Done playing the specific segment
      // Note: We DO NOT reset activeStepId here so it stays highlighted "after click"
    }

    // 2. Synchronize activeStepId with playback time if not playing a specific segment
    // (or even if playing, it helps keep it in sync)
    const currentStep = props.steps.find(step => {
      const s = parseToSeconds(step.start_time);
      const e = parseToSeconds(step.end_time);
      return newTime >= s && newTime < e;
    });

    if (currentStep) {
      activeStepId.value = currentStep.id;
    }
  }
);
</script>
