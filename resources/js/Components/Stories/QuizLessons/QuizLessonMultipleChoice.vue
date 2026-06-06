<template>
  <div class="p-4 sm:p-8">
    <div class="mb-6 text-left">
      <div class="flex items-center gap-2 min-w-0 flex-wrap">
        <QuizLessonVideoAudio
          ref="videoAudioRef"
          :question="question"
          :video-src="videoSrc"
          :video-id="videoId"
          :fallback-narrations="question?.narrations ?? []"
        />
        <span class="text-lg sm:text-xl font-bold text-purple-800">
          {{ displayQuestionText }}
        </span>
      </div>
      <p v-if="question.instruction" class="mt-2 text-sm text-gray-600">
        {{ question.instruction }}
      </p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
      <button
        v-for="option in options"
        :key="option.id"
        type="button"
        @click="selectAnswer(option.id)"
        :disabled="selectedAnswer !== null"
        class="relative overflow-hidden rounded-2xl border-2 p-4 sm:p-5 text-left transition-all duration-200 active:scale-[0.98]"
        :class="
          selectedAnswer === option.id
            ? isCorrectOption(option.id)
              ? 'border-green-500 ring-4 ring-green-200 bg-green-50 shadow-lg shadow-green-100'
              : 'border-red-500 ring-4 ring-red-200 bg-red-50 shadow-lg shadow-red-100'
            : selectedAnswer !== null
              ? 'border-gray-200 opacity-70 cursor-not-allowed'
              : 'border-gray-200 bg-white hover:border-purple-300 hover:shadow-md hover:shadow-purple-100'
        "
      >
        <div class="flex items-center gap-3">
          <div v-if="isImageOption(option)" class="w-full">
            <img
              :src="resolveImageUrl(option.content)"
              alt="option"
              class="w-full max-h-32 object-contain rounded-xl"
            />
          </div>
          <span
            v-else
            class="text-lg sm:text-xl font-bold text-gray-800 leading-snug"
            v-html="option.content"
          />
        </div>

        <div
          v-if="selectedAnswer === option.id"
          class="absolute top-2 right-2 flex items-center justify-center w-8 h-8 text-white rounded-full"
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

    <div v-if="resultState" class="mb-6 flex justify-center">
      <div
        v-if="resultState === 'correct'"
        class="inline-flex items-center gap-2 rounded-2xl bg-green-50 border border-green-200 px-4 py-2 text-green-700 font-bold text-lg"
      >
        <QuizLessonIcon name="success" size="sm" class="text-green-600" />
        <span>Great job!</span>
      </div>
      <div
        v-else
        class="inline-flex items-center gap-2 rounded-2xl bg-red-50 border border-red-200 px-4 py-2 text-red-600 font-bold"
      >
        <QuizLessonIcon name="wrong" size="sm" class="text-red-500" />
        <span>Not correct</span>
      </div>
    </div>

    <div class="flex items-center justify-between gap-4">
      <button
        @click="onPrevious"
        :disabled="currentIndex === 0"
        class="flex items-center gap-2 px-5 py-3 rounded-xl font-bold transition-all duration-200"
        :class="
          currentIndex === 0
            ? 'bg-gray-100 text-gray-300 cursor-not-allowed'
            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 active:scale-95'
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
            stroke-width="2.5"
            d="M15 19l-7-7 7-7"
          />
        </svg>
        <span class="hidden sm:inline">Trước</span>
      </button>

      <button
        @click="onNext"
        :disabled="currentIndex === totalQuestions - 1"
        class="flex items-center gap-2 px-5 py-3 rounded-xl font-bold transition-all duration-200"
        :class="
          currentIndex === totalQuestions - 1
            ? 'bg-gray-100 text-gray-300 cursor-not-allowed'
            : 'bg-gradient-to-r from-purple-500 to-violet-600 text-white shadow-md shadow-purple-200 hover:shadow-purple-300 active:scale-95'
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
            stroke-width="2.5"
            d="M9 5l7 7-7 7"
          />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, computed } from 'vue';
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
const { playAnswerSound } = useAnswerSound();

const stopAllAudio = () => {
  videoAudioRef.value?.stopAllAudio();
};

const options = computed(() => {
  if (props.question?.options?.length > 0) {
    return props.question.options;
  }
  return props.question?.question_data?.options ?? [];
});

const correctIds = computed(() => {
  const fromAnswer = props.question?.correct_answer?.correct_ids;
  if (Array.isArray(fromAnswer) && fromAnswer.length > 0) {
    return fromAnswer;
  }

  return options.value
    .filter(option => option.is_correct === true)
    .map(option => option.id);
});

const displayQuestionText = computed(() => {
  if (props.question?.content_type === 'image') {
    return props.question?.instruction || 'Chọn đáp án đúng';
  }
  return props.question?.question_text ?? '';
});

const resultState = computed(() => {
  if (!selectedAnswer.value) {
    return null;
  }
  return correctIds.value.includes(selectedAnswer.value) ? 'correct' : 'wrong';
});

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

const isCorrectOption = optionId => correctIds.value.includes(optionId);

const isImageOption = option =>
  option.option_type === 'image' || props.question?.content_type === 'image';

const resolveImageUrl = path => {
  if (!path) return '';
  if (/^https?:\/\//.test(path)) return path;
  return `/storage/${path}`;
};

const onPrevious = () => {
  stopAllAudio();
  emit('previous');
};

const onNext = () => {
  stopAllAudio();
  emit('next');
};

watch(
  () => props.currentIndex,
  () => {
    stopAllAudio();
    selectedAnswer.value =
      props.savedAnswer?.answerData?.selectedAnswer ?? null;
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

watch(
  () => props.question?.id,
  () => {
    stopAllAudio();
    selectedAnswer.value =
      props.savedAnswer?.answerData?.selectedAnswer ?? null;
  },
  { flush: 'post' }
);
</script>
