<template>
  <div class="p-4 sm:p-8">
    <div class="mb-4 font-semibold text-gray-600">
      Câu {{ currentIndex + 1 }} / {{ totalQuestions }}
    </div>

    <!-- Question Text -->
    <div class="mb-6 text-left">
      <div class="flex items-center gap-2">
        <SpeakButton :narrations="question?.narrations ?? []" />
        <span class="text-lg sm:text-xl font-bold text-blue-800">
          {{ question.question_text }}
        </span>
      </div>
      <p v-if="question.instruction" class="text-sm text-gray-600">
        {{ question.instruction }}
      </p>
    </div>
    <!-- Image Selection Questions -->
    <div class="mb-8 relative">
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
          class="relative group overflow-hidden rounded-2xl border-2 transition-all duration-200 text-left active:scale-[0.99]"
          :class="
            selectedAnswer === option.id
              ? isCorrectOption(option.id)
                ? 'border-green-500 ring-4 ring-green-200 shadow-lg shadow-green-100'
                : 'border-red-500 ring-4 ring-red-200 shadow-lg shadow-red-100'
              : 'border-gray-200 hover:border-sky-300 hover:shadow-md hover:shadow-sky-100'
          "
        >
          <!-- Video Frame Display -->
          <div class="relative bg-black overflow-hidden">
            <video
              :ref="el => setVideoRef(option.id, el)"
              :src="getVideoUrlForOption(option)"
              class="aspect-video w-full object-cover"
              playsinline
              muted
              preload="metadata"
              crossorigin="anonymous"
              @loadedmetadata="onOptionVideoLoaded(option)"
              @seeked="onOptionVideoSeeked"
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

      <div class="mt-4 min-h-8">
        <div
          v-if="resultState === 'correct'"
          class="inline-flex items-center gap-2 rounded-xl bg-green-50 border border-green-200 px-3 py-2 text-green-700 font-semibold"
        >
          <span>🎉</span>
          <span>Great job!</span>
        </div>
        <div
          v-else-if="resultState === 'wrong'"
          class="inline-flex items-center gap-2 rounded-xl bg-red-50 border border-red-200 px-3 py-2 text-red-700 font-semibold"
        >
          <span>🤔</span>
          <span>Try again!</span>
        </div>
      </div>
    </div>

    <!-- Navigation Buttons -->
    <div class="flex items-center justify-between gap-4">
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
import { ref, watch, computed } from 'vue';
import { route } from 'ziggy-js';
import { parseToSeconds } from '@/utils/time.js';
import { useFireworks } from '@/composables/useFireworks';
import { useAnswerSound } from '@/composables/useAnswerSound';
import { useNarrationAudio } from '@/composables/useNarrationAudio';
import SpeakButton from './SpeakButton.vue';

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
const videoRefs = ref({});
const isLoadingQuestion = ref(true);
const loadedVideosCount = ref(0);
const fireworks = useFireworks();
const { playAnswerSound } = useAnswerSound();
const { stopAudio } = useNarrationAudio();
const hasCelebrated = ref(false);

const correctIds = computed(() => {
  const ids = props.question?.correct_answer?.correct_ids ?? [];
  return Array.isArray(ids) ? ids : [];
});

const narrationText = computed(() => {
  const narrations = props.question?.narrations ?? [];
  const questionId = props.question?.id;
  const matched = narrations.find(n => n.pivot?.narratable_id === questionId);
  return matched?.text ?? narrations[0]?.text ?? '';
});

const resultState = computed(() => {
  if (!selectedAnswer.value) {
    return null;
  }

  return correctIds.value.includes(selectedAnswer.value) ? 'correct' : 'wrong';
});

const getVideoUrlForOption = option => {
  const startTime = parseToSeconds(option.start_time);
  return route('media.video', { video: option.video_id }) + '#t=' + startTime;
};

const setVideoRef = (optionId, el) => {
  if (el) videoRefs.value[optionId] = el;
};

// Called when each option's video metadata is ready — seek to the exact start_time
const onOptionVideoLoaded = option => {
  const video = videoRefs.value[option.id];
  if (!video) return;
  video.currentTime = parseToSeconds(option.start_time);
};

// Called when seek completes — track how many options have their frame ready
const onOptionVideoSeeked = () => {
  loadedVideosCount.value++;
  const totalOptions = props.question?.question_data?.options?.length ?? 0;
  if (loadedVideosCount.value >= totalOptions && totalOptions > 0) {
    isLoadingQuestion.value = false;
  }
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
  if (selectedAnswer.value === optionId) {
    return;
  }

  selectedAnswer.value = optionId;

  const isCorrect = correctIds.value.includes(optionId);
  playAnswerSound(isCorrect);

  if (isCorrect && !hasCelebrated.value) {
    hasCelebrated.value = true;
    fireworks.burstAtCenter({
      particles: 34,
      minDistance: 65,
      maxDistance: 260,
    });
    window.setTimeout(() => {
      fireworks.burstAtCenter({
        particles: 20,
        minDistance: 40,
        maxDistance: 200,
      });
    }, 160);
  }
};

const isCorrectOption = optionId => {
  return correctIds.value.includes(optionId);
};

// Reset when navigating to a new question
watch(
  () => props.currentIndex,
  () => {
    selectedAnswer.value = null;
    videoRefs.value = {};
    loadedVideosCount.value = 0;
    isLoadingQuestion.value = true;
    hasCelebrated.value = false;
  },
  { flush: 'post' }
);

// If question has no options, skip loading state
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
