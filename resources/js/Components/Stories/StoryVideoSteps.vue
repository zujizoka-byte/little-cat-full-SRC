<template>
  <div v-if="steps && steps.length > 0" class="mt-4 space-y-3">
    <!-- Header with Edit Toggle -->
    <div class="flex items-center justify-between px-1">
      <h3 class="text-sm font-semibold text-gray-700 flex items-center gap-2">
        <svg
          class="w-4 h-4 text-sky-500"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
          />
        </svg>
        Reading Practice
      </h3>
      <button
        v-if="
          $page.props.auth.user?.type === 3 || $page.props.auth.user?.type === 4
        "
        @click="toggleEdit"
        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all duration-200"
        :class="
          isEditing
            ? 'bg-amber-100 text-amber-700 hover:bg-amber-200'
            : 'bg-sky-100 text-sky-700 hover:bg-sky-200'
        "
      >
        <template v-if="isEditing">
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
          Thoát sửa
        </template>
        <template v-else>
          <svg
            class="w-3.5 h-3.5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
            />
          </svg>
          Edit step
        </template>
      </button>
    </div>

    <!-- View Mode: Button Grid -->
    <div
      v-if="!isEditing"
      class="rounded-2xl border border-sky-100 bg-gradient-to-r from-white to-sky-50/80 p-2.5 shadow-sm sm:p-3"
    >
      <div class="flex flex-wrap items-center gap-2.5">
        <template v-for="step in steps" :key="step.id">
          <button
            @click="playStep(step)"
            class="relative flex h-7 w-7 shrink-0 cursor-pointer touch-manipulation items-center justify-center rounded-full text-[11px] font-semibold transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-2 sm:h-8 sm:w-8 sm:text-xs"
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

    <!-- Edit Mode: Separated Component (Full-Screen Modal) -->
    <StoryVideoStepsEdit
      v-else
      :video-id="videoId"
      :steps="steps"
      :video-src="videoSrc"
      :subtitle-src="subtitleSrc"
      @save="saveChanges"
      @close="toggleEdit"
    />
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';
import StoryVideoStepsEdit from '@/Components/Stories/StoryVideoStepsEdit.vue';

import { parseToSeconds } from '@/utils/time.js';

const props = defineProps({
  videoId: {
    type: String,
    required: true,
  },
  steps: {
    type: Array,
    required: true,
  },
  videoSrc: {
    type: String,
    required: true,
  },
  subtitleSrc: {
    type: String,
    default: '',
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

// Edit Mode State
const isEditing = ref(false);

const toggleEdit = () => {
  isEditing.value = !isEditing.value;
};

const saveChanges = updatedSteps => {
  // Logic for saving is now handled by the child via axios
  // We just sync the local steps pool here to keep the main UI updated
  Object.assign(props.steps, updatedSteps);
};

const previewStep = step => {
  const startSec = parseToSeconds(step.start_time);
  const endSec = parseToSeconds(step.end_time);

  activeStepId.value = step.id;
  currentStepEndSec.value = endSec;
  isStepSegmentPlaying.value = true;

  emit('seekAndPlay', startSec);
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
