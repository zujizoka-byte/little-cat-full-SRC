<template>
  <div class="p-6 sm:p-8">
    <!-- Question Header -->
    <div class="mb-6">
      <div class="flex items-center justify-between mb-2">
        <h2 class="text-lg font-semibold text-gray-900">
          Câu {{ currentIndex + 1 }} / {{ totalQuestions }}
        </h2>
        <span class="text-sm font-medium text-gray-500">
          {{ Math.round(((currentIndex + 1) / totalQuestions) * 100) }}%
        </span>
      </div>
      <div class="w-full bg-gray-200 rounded-full h-2">
        <div
          class="bg-sky-500 h-2 rounded-full transition-all duration-300"
          :style="{ width: `${((currentIndex + 1) / totalQuestions) * 100}%` }"
        />
      </div>
    </div>

    <!-- Question Text -->
    <div class="mb-8">
      <h3 class="text-xl font-semibold text-gray-900 mb-2">
        {{ question.question_text }}
      </h3>
      <p v-if="question.instruction" class="text-sm text-gray-600">
        {{ question.instruction }}
      </p>
    </div>

    <!-- Question Type: image_selection -->
    <div
      v-if="question.question_type === 'image_selection'"
      class="mb-8 relative"
    >
      <!-- Global Loading Overlay -->
      <div
        v-if="isLoadingQuestion"
        class="absolute inset-0 flex items-center justify-center bg-white/90 backdrop-blur-sm rounded-lg z-50"
      >
        <div class="flex flex-col items-center gap-3">
          <svg
            class="h-12 w-12 text-sky-500 animate-spin"
            fill="none"
            viewBox="0 0 24 24"
          >
            <circle
              class="opacity-25"
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              stroke-width="4"
            />
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
          <p class="text-sm font-medium text-gray-700">Đang tải câu hỏi...</p>
        </div>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <button
          v-for="(option, index) in question.question_data?.options ?? []"
          :key="option.id"
          @click="selectAnswer(option.id)"
          class="relative group overflow-hidden rounded-lg border-2 transition-all duration-200 text-left"
          :class="
            selectedAnswer === option.id
              ? 'border-sky-500 ring-2 ring-sky-200'
              : 'border-gray-200 hover:border-sky-300'
          "
        >
          <!-- Canvas Frame Display -->
          <div class="relative bg-black overflow-hidden">
            <canvas
              :ref="el => setCanvasRef(option.id, el)"
              class="aspect-video w-full object-cover"
            />
          </div>

          <!-- Selection Indicator -->
          <div
            v-if="selectedAnswer === option.id"
            class="absolute top-2 right-2 flex items-center justify-center w-6 h-6 bg-sky-500 text-white rounded-full z-10"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M5 13l4 4L19 7"
              />
            </svg>
          </div>
        </button>
      </div>

      <!-- Hidden Video Element - Load once for all options -->
      <video
        v-if="videoUrlForQuestion"
        ref="sharedVideoRef"
        :src="videoUrlForQuestion"
        class="hidden"
        crossorigin="anonymous"
        @loadedmetadata="onVideoMetadataLoaded"
      />
    </div>

    <!-- Navigation Buttons -->
    <div class="flex items-center justify-between gap-4">
      <button
        @click="$emit('previous')"
        :disabled="currentIndex === 0"
        class="flex items-center gap-2 px-4 py-2 rounded-lg font-medium transition-colors duration-200"
        :class="
          currentIndex === 0
            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
            : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
        "
      >
        <svg
          class="w-5 h-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 19l-7-7 7-7"
          />
        </svg>
        <span class="hidden sm:inline">Trước</span>
      </button>

      <button
        @click="$emit('next')"
        :disabled="currentIndex === totalQuestions - 1"
        class="flex items-center gap-2 px-4 py-2 rounded-lg font-medium transition-colors duration-200"
        :class="
          currentIndex === totalQuestions - 1
            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
            : 'bg-sky-500 text-white hover:bg-sky-600'
        "
      >
        <span class="hidden sm:inline">Tiếp theo</span>
        <svg
          class="w-5 h-5"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5l7 7-7 7"
          />
        </svg>
      </button>
    </div>

    <!-- Debug Info (remove in production) -->
    <div
      v-if="false"
      class="mt-8 p-4 bg-gray-100 rounded-lg text-xs text-gray-700"
    >
      <p><strong>Question Type:</strong> {{ question.question_type }}</p>
      <p><strong>Selected:</strong> {{ selectedAnswer }}</p>
      <p>
        <strong>Correct:</strong>
        {{ question.correct_answer?.correct_ids?.join(', ') }}
      </p>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, computed, nextTick } from 'vue';
import { route } from 'ziggy-js';
import { parseToSeconds } from '@/utils/time.js';

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  currentIndex: {
    type: Number,
    required: true,
  },
  totalQuestions: {
    type: Number,
    required: true,
  },
});

const emit = defineEmits(['next', 'previous']);

const selectedAnswer = ref(null);
const canvasRefs = ref({});
const sharedVideoRef = ref(null);
const isLoadingQuestion = ref(false);
const loadedFramesCount = ref(0);

// Get video URL from first option's video_id
const videoUrlForQuestion = computed(() => {
  const firstOption = props.question?.question_data?.options?.[0];
  return firstOption
    ? route('media.video', { video: firstOption.video_id })
    : null;
});

const setCanvasRef = (optionId, el) => {
  if (el) canvasRefs.value[optionId] = el;
};

const onVideoMetadataLoaded = async () => {
  // Start loading state
  const options = props.question?.question_data?.options ?? [];
  loadedFramesCount.value = 0;
  isLoadingQuestion.value = true;

  // Wait for canvas elements to be mounted
  await nextTick();

  // Capture frames sequentially to avoid overlapping seek events
  captureFramesSequentially(options, 0);
};

const captureFramesSequentially = (options, index) => {
  if (index >= options.length) return;

  const option = options[index];
  captureFrame(option.id, option.start_time, () => {
    // Small delay before capturing next frame
    setTimeout(() => {
      captureFramesSequentially(options, index + 1);
    }, 100);
  });
};

const captureFrame = (optionId, timeStr, callback) => {
  if (!sharedVideoRef.value) {
    callback && callback();
    return;
  }

  const video = sharedVideoRef.value;
  const canvas = canvasRefs.value[optionId];
  if (!canvas) {
    callback && callback();
    return;
  }

  // Parse time string to seconds
  const startTime = parseToSeconds(timeStr);
  const targetTime = startTime + 1.5;

  // Seek to target time
  video.currentTime = targetTime;

  // Wait for video to seek
  const onSeeked = () => {
    try {
      const ctx = canvas.getContext('2d');
      if (!ctx) {
        callback && callback();
        video.removeEventListener('seeked', onSeeked);
        checkIfAllFramesLoaded();
        return;
      }

      canvas.width = video.videoWidth;
      canvas.height = video.videoHeight;
      ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
    } catch (error) {
      console.error('Error capturing frame:', error);
    }
    video.removeEventListener('seeked', onSeeked);

    // Increment loaded frames counter
    loadedFramesCount.value++;
    checkIfAllFramesLoaded();

    callback && callback();
  };

  video.addEventListener('seeked', onSeeked);
};

const checkIfAllFramesLoaded = () => {
  const totalFrames = props.question?.question_data?.options?.length ?? 0;
  if (loadedFramesCount.value >= totalFrames && totalFrames > 0) {
    isLoadingQuestion.value = false;
  }
};

const selectAnswer = optionId => {
  selectedAnswer.value = optionId;
};

// Reset selected answer when question changes
watch(
  () => props.currentIndex,
  () => {
    selectedAnswer.value = null;
    canvasRefs.value = {};
    isLoadingQuestion.value = false;
    loadedFramesCount.value = 0;
  }
);

// Initialize loading state when options change
watch(
  () => props.question?.question_data?.options,
  options => {
    if (!options || options.length === 0) {
      isLoadingQuestion.value = false;
    }
  },
  { immediate: true }
);
</script>

<style scoped>
.aspect-video {
  aspect-ratio: 16 / 9;
}
</style>
