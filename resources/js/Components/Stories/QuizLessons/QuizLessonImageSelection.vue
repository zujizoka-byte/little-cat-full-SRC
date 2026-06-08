<template>
  <div class="p-4 sm:p-8">
    <!-- Question Text -->
    <div class="mb-6 text-left">
      <div class="flex items-center justify-between gap-3">
        <div class="flex items-center gap-2 min-w-0">
          <QuizLessonVideoAudio
            ref="videoAudioRef"
            :question="question"
            :video-src="videoSrc"
            :video-id="videoId"
            :segment="correctAnswerSegment"
            :fallback-narrations="question?.narrations ?? []"
          />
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
        v-for="option in questionOptions"
        :key="`capture-${question?.id ?? 'q'}-${option.id}`"
        :ref="el => setCaptureVideoRef(option.id, el)"
        :src="resolveOptionVideoUrl(option)"
        class="hidden"
        playsinline
        webkit-playsinline
        muted
        preload="auto"
        crossorigin="anonymous"
        @loadeddata="onOptionVideoReady(option.id)"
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
import { captureVideoFrameAt } from '@/utils/captureVideoFrame.js';
import { getQuizFrameTime } from '@/utils/quizFrameTime.js';
import { useAnswerSound } from '@/composables/useAnswerSound';
import QuizLessonVideoAudio from './QuizLessonVideoAudio.vue';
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
  videoSrc: {
    type: String,
    default: '',
  },
  videoId: {
    type: [String, Number],
    default: null,
  },
});

const emit = defineEmits(['next', 'previous', 'answered']);

const selectedAnswer = ref(null);
const videoAudioRef = ref(null);
const canvasRefs = ref({});
const captureVideoRefs = ref({});
const readyCaptureVideoIds = ref({});
const isLoadingQuestion = ref(true);
const loadedOptionIds = ref({});
let captureGeneration = 0;
let videoReadyScheduled = false;
let shouldAutoPlayAudio = true;
const { playAnswerSound } = useAnswerSound();

const delay = ms => new Promise(resolve => setTimeout(resolve, ms));

const isMobileLikeDevice = () => {
  if (typeof window === 'undefined') {
    return false;
  }

  const ua = navigator.userAgent || '';
  return (
    /iPad|iPhone|iPod|Android/i.test(ua) ||
    (navigator.maxTouchPoints > 1 && window.innerWidth < 1280)
  );
};

const seekTimeoutMs = () => (isMobileLikeDevice() ? 4000 : 2500);

const correctIds = computed(() => {
  const ids = props.question?.correct_answer?.correct_ids ?? [];
  return Array.isArray(ids) ? ids : [];
});

const questionOptions = computed(
  () => props.question?.question_data?.options ?? []
);

const correctAnswerOption = computed(() => {
  const ids = correctIds.value;
  if (ids.length === 0) {
    return null;
  }

  return questionOptions.value.find(option => ids.includes(option.id)) ?? null;
});

const correctAnswerSegment = computed(() => {
  const option = correctAnswerOption.value;
  if (!option?.start_time || !option?.end_time) {
    return null;
  }

  return {
    startTime: option.start_time,
    endTime: option.end_time,
  };
});

const sharedVideoUrl = computed(() => {
  const videoId =
    props.question?.question_data?.video_id ??
    questionOptions.value.find(option => option?.video_id)?.video_id;

  return videoId ? route('media.video', { video: videoId }) : null;
});

const resolveOptionVideoUrl = option => {
  if (sharedVideoUrl.value) {
    return sharedVideoUrl.value;
  }

  const videoId = option?.video_id;
  return videoId ? route('media.video', { video: videoId }) : '';
};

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

const setCaptureVideoRef = (optionId, el) => {
  if (el) {
    captureVideoRefs.value[optionId] = el;
  }
};

const areAllCaptureVideosReady = () => {
  const options = questionOptions.value;
  if (options.length === 0) {
    return false;
  }

  return options.every(option => {
    const video = captureVideoRefs.value[option.id];
    return video && video.readyState >= 2;
  });
};

const maybeStartFrameCapture = () => {
  if (videoReadyScheduled || !areAllCaptureVideosReady()) {
    return;
  }

  videoReadyScheduled = true;
  void scheduleVideoFrameCapture();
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

    if (shouldAutoPlayAudio && correctAnswerSegment.value) {
      shouldAutoPlayAudio = false;
      void videoAudioRef.value?.speakFromVideo();
    }
  }
};

const stopAllAudio = () => {
  videoAudioRef.value?.stopAllAudio();
};

const abortActiveCapture = () => {
  captureGeneration += 1;
  videoReadyScheduled = false;
};

const seekAndCaptureFrame = (optionId, timeStr, attempt, generation) => {
  const video = captureVideoRefs.value[optionId];
  const canvas = canvasRefs.value[optionId];

  return captureVideoFrameAt(video, canvas, timeStr, {
    attempt,
    seekTimeoutMs: seekTimeoutMs(),
    postSeekDelayMs: isMobileLikeDevice() ? 120 : 80,
    isCanceled: () => generation !== captureGeneration,
  });
};

const captureOptionFrame = async (option, generation) => {
  if (generation !== captureGeneration) {
    return;
  }

  const frameTime = getQuizFrameTime(option);
  let captured = false;

  for (let attempt = 0; attempt < 4 && !captured; attempt += 1) {
    captured = await seekAndCaptureFrame(
      option.id,
      frameTime,
      attempt,
      generation
    );

    if (!captured && attempt < 3) {
      await delay(isMobileLikeDevice() ? 220 : 120);
    }
  }

  markOptionLoaded(option.id);
};

const captureAllOptionFrames = async (options, generation) => {
  await Promise.all(
    options.map(option => captureOptionFrame(option, generation))
  );
};

const onOptionVideoReady = optionId => {
  const video = captureVideoRefs.value[optionId];
  if (!video || video.readyState < 2) {
    return;
  }

  readyCaptureVideoIds.value[optionId] = true;
  maybeStartFrameCapture();
};

const scheduleVideoFrameCapture = async () => {
  const options = questionOptions.value;
  if (options.length === 0) {
    checkAllOptionsLoaded();
    return;
  }

  await nextTick();

  if (!areAllCaptureVideosReady()) {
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

  abortActiveCapture();
  const generation = captureGeneration;

  isLoadingQuestion.value = true;
  await nextTick();
  await captureAllOptionFrames(options, generation);
};

const reloadQuestionFrames = () => {
  shouldAutoPlayAudio = false;
  abortActiveCapture();
  resetFrameLoadingState();
  videoReadyScheduled = false;
  readyCaptureVideoIds.value = {};

  if (areAllCaptureVideosReady()) {
    videoReadyScheduled = true;
    void scheduleVideoFrameCapture();
    return;
  }

  questionOptions.value.forEach(option => {
    captureVideoRefs.value[option.id]?.load();
  });
};

const onPrevious = () => {
  stopAllAudio();
  emit('previous');
};

const onNext = () => {
  stopAllAudio();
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
  shouldAutoPlayAudio = true;
  abortActiveCapture();
  stopAllAudio();
  selectedAnswer.value = props.savedAnswer?.answerData?.selectedAnswer ?? null;
  canvasRefs.value = {};
  captureVideoRefs.value = {};
  readyCaptureVideoIds.value = {};
  resetFrameLoadingState();
  videoReadyScheduled = false;

  nextTick(() => {
    if (areAllCaptureVideosReady()) {
      maybeStartFrameCapture();
    }
  });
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
