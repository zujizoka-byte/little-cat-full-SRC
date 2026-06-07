<template>
  <div class="p-4 sm:p-8">
    <!-- Question Text -->
    <div class="mb-6 text-left">
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 min-w-0">
          <SpeakButton :narrations="question?.narrations ?? []" />
          <span class="text-lg sm:text-xl font-bold text-blue-800 truncate">
            {{ question.question_text }}
          </span>
        </div>
        <button
          type="button"
          @click="reloadQuestionFrames"
          :disabled="isLoadingQuestion"
          class="hidden sm:inline-flex items-center gap-1.5 rounded-md border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-500 transition hover:bg-gray-50 hover:text-gray-600 disabled:cursor-not-allowed disabled:opacity-50"
          aria-label="Reload video frames"
          title="Reload video frames"
        >
          <svg
            class="h-4 w-4"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.2"
              d="M20 12a8 8 0 11-2.34-5.66M20 12V6.8m0 5.2h-5.2"
            />
          </svg>
          <span>load lại ảnh</span>
        </button>
      </div>
      <p v-if="question.instruction" class="text-sm text-gray-600">
        {{ question.instruction }}
      </p>
    </div>
    <!-- Image Selection Questions -->
    <div class="relative">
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
          v-for="option in question.question_data?.options ?? []"
          :key="option.id"
          @click="selectAnswer(option.id)"
          :disabled="selectedAnswer !== null"
          class="relative group overflow-hidden rounded-2xl border-2 transition-all duration-200 text-left active:scale-[0.99]"
          :class="
            selectedAnswer === option.id
              ? isCorrectOption(option.id)
                ? 'border-green-500 ring-4 ring-green-200 shadow-lg shadow-green-100'
                : 'border-red-500 ring-4 ring-red-200 shadow-lg shadow-red-100'
              : selectedAnswer !== null
                ? 'border-gray-200 opacity-80 cursor-not-allowed'
                : 'border-gray-200 hover:border-sky-300 hover:shadow-md hover:shadow-sky-100'
          "
        >
          <div class="relative bg-black overflow-hidden">
            <canvas
              :ref="el => setCanvasRef(option.id, el)"
              class="aspect-video w-full object-cover"
            />
          </div>

          <!-- Selection Indicator -->
          <div
            v-if="selectedAnswer === option.id"
            class="absolute top-2 right-2 flex items-center justify-center w-8 h-8 text-white rounded-full z-10"
            :class="isCorrectOption(option.id) ? 'bg-green-500' : 'bg-red-500'"
          >
            <svg
              v-if="isCorrectOption(option.id)"
              class="w-5 h-5"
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
            <svg
              v-else
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2.5"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </div>
        </button>
      </div>

      <video
        v-if="sharedVideoUrl"
        ref="sharedVideoRef"
        :key="sharedVideoUrl"
        :src="sharedVideoUrl"
        class="hidden"
        playsinline
        muted
        preload="auto"
        crossorigin="anonymous"
        @loadedmetadata="onSharedVideoMetadataLoaded"
      />

      <div v-if="resultState" class="mt-4 flex justify-center">
        <div
          v-if="resultState === 'correct'"
          class="inline-flex items-center gap-2 rounded-xl bg-green-50 border border-green-200 px-3 py-2 text-green-700 font-semibold"
        >
          <QuizLessonIcon name="success" size="sm" class="text-green-600" />
          <span>Great job!</span>
        </div>
        <div
          v-else
          class="inline-flex items-center gap-2 rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-red-700 font-semibold"
        >
          <QuizLessonIcon name="wrong" size="sm" class="text-red-500" />
          <span>Not correct</span>
        </div>
      </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="mt-6 sm:mt-8 flex items-center justify-between gap-4">
      <button
        @click="onPrevious"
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
        type="button"
        @click="reloadQuestionFrames"
        :disabled="isLoadingQuestion"
        class="inline-flex sm:hidden items-center gap-1 rounded-md border border-gray-200 bg-white px-2 py-1.5 text-xs font-medium text-gray-500 transition hover:bg-gray-50 hover:text-gray-600 disabled:cursor-not-allowed disabled:opacity-50"
        aria-label="Reload video frames"
        title="Reload video frames"
      >
        <svg
          class="h-4 w-4"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2.2"
            d="M20 12a8 8 0 11-2.34-5.66M20 12V6.8m0 5.2h-5.2"
          />
        </svg>
        <span>load lại ảnh</span>
      </button>

      <button
        @click="onNext"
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

    <!-- Tip for saving progress -->
    <div class="mt-6 px-3 py-2">
      <p
        class="inline-flex items-start justify-center gap-1.5 text-sm text-gray-500 text-center"
      >
        <QuizLessonIcon
          name="tip"
          size="xs"
          class="text-amber-500 mt-0.5 shrink-0"
        />
        <span>
          Hãy lưu kết quả làm bài để so sánh sự tiến bộ của bạn ở những lần tiếp
          theo
        </span>
      </p>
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
import { useAnswerSound } from '@/composables/useAnswerSound';
import { useNarrationAudio } from '@/composables/useNarrationAudio';
import SpeakButton from './SpeakButton.vue';
import QuizLessonIcon from './QuizLessonIcon.vue';

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  savedAnswer: {
    type: Object,
    default: null,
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

const emit = defineEmits(['next', 'previous', 'answered']);

const selectedAnswer = ref(null);
const canvasRefs = ref({});
const sharedVideoRef = ref(null);
const isLoadingQuestion = ref(true);
const loadedOptionIds = ref({});
const { playAnswerSound } = useAnswerSound();
const { stopAudio } = useNarrationAudio();

const correctIds = computed(() => {
  const ids = props.question?.correct_answer?.correct_ids ?? [];
  return Array.isArray(ids) ? ids : [];
});

const questionOptions = computed(
  () => props.question?.question_data?.options ?? []
);

const sharedVideoUrl = computed(() => {
  const videoId =
    props.question?.question_data?.video_id ??
    questionOptions.value.find(option => option?.video_id)?.video_id;

  return videoId ? route('media.video', { video: videoId }) : null;
});

const resultState = computed(() => {
  if (!selectedAnswer.value) {
    return null;
  }

  return correctIds.value.includes(selectedAnswer.value) ? 'correct' : 'wrong';
});

const setCanvasRef = (optionId, el) => {
  if (el) {
    canvasRefs.value[optionId] = el;
  }
};

const resetFrameLoadingState = () => {
  loadedOptionIds.value = {};
  const totalOptions = questionOptions.value.length;
  isLoadingQuestion.value = totalOptions > 0;
};

const markOptionLoaded = optionId => {
  if (loadedOptionIds.value[optionId]) {
    return;
  }

  loadedOptionIds.value[optionId] = true;
  checkAllOptionsLoaded();
};

const checkAllOptionsLoaded = () => {
  const totalOptions = questionOptions.value.length;
  if (totalOptions === 0) {
    isLoadingQuestion.value = false;
    return;
  }

  if (Object.keys(loadedOptionIds.value).length >= totalOptions) {
    isLoadingQuestion.value = false;
  }
};

const onSharedVideoMetadataLoaded = () => {
  void scheduleVideoFrameCapture();
};

const scheduleVideoFrameCapture = async () => {
  const options = questionOptions.value;
  if (options.length === 0) {
    checkAllOptionsLoaded();
    return;
  }

  await nextTick();

  const video = sharedVideoRef.value;
  if (!video || video.readyState < 1) {
    return;
  }

  await beginVideoFrameCapture();
};

const beginVideoFrameCapture = async () => {
  const options = questionOptions.value;
  if (options.length === 0) {
    checkAllOptionsLoaded();
    return;
  }

  isLoadingQuestion.value = true;
  await nextTick();
  captureFramesSequentially(options, 0);
};

const captureFramesSequentially = (options, index) => {
  if (index >= options.length) {
    return;
  }

  const option = options[index];
  captureFrame(option.id, option.start_time, () => {
    setTimeout(() => {
      captureFramesSequentially(options, index + 1);
    }, 50);
  });
};

const captureFrame = (optionId, timeStr, callback) => {
  const video = sharedVideoRef.value;
  const canvas = canvasRefs.value[optionId];

  if (!video || !canvas) {
    callback?.();
    return;
  }

  const onSeeked = () => {
    video.removeEventListener('seeked', onSeeked);

    try {
      const ctx = canvas.getContext('2d');
      if (ctx && video.videoWidth > 0 && video.videoHeight > 0) {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
      }
    } catch (error) {
      console.error('Error capturing frame:', error);
    }

    markOptionLoaded(optionId);
    callback?.();
  };

  video.addEventListener('seeked', onSeeked);
  video.currentTime = parseToSeconds(timeStr);
};

const reloadQuestionFrames = () => {
  resetFrameLoadingState();

  const video = sharedVideoRef.value;
  if (!video) {
    return;
  }

  if (video.readyState >= 1) {
    void scheduleVideoFrameCapture();
    return;
  }

  video.load();
};

const onPrevious = () => {
  stopAudio();
  emit('previous');
};

const onNext = () => {
  stopAudio();
  emit('next');
};

const selectAnswer = optionId => {
  if (selectedAnswer.value !== null) {
    return;
  }

  selectedAnswer.value = optionId;

  const isCorrect = correctIds.value.includes(optionId);
  playAnswerSound(isCorrect);

  emit('answered', {
    questionId: props.question?.id ?? null,
    index: props.currentIndex,
    isCorrect,
    answerData: {
      selectedAnswer: optionId,
    },
  });
};

const isCorrectOption = optionId => {
  return correctIds.value.includes(optionId);
};

const resetQuestionState = () => {
  selectedAnswer.value = props.savedAnswer?.answerData?.selectedAnswer ?? null;
  canvasRefs.value = {};
  resetFrameLoadingState();
  void scheduleVideoFrameCapture();
};

watch(
  () => props.currentIndex,
  () => {
    resetQuestionState();
  },
  { flush: 'post' }
);

watch(
  () => props.question?.id,
  () => {
    resetQuestionState();
  },
  { flush: 'post' }
);

watch(
  () => props.savedAnswer,
  savedAnswer => {
    selectedAnswer.value = savedAnswer?.answerData?.selectedAnswer ?? null;
  },
  { immediate: true }
);

// If question has no options, skip loading state
watch(
  () => props.question?.question_data?.options,
  options => {
    resetFrameLoadingState();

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
