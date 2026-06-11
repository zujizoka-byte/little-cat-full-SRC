<template>
  <div class="p-4 sm:p-8">
    <div class="mb-6 text-left">
      <div class="flex items-center gap-2 flex-wrap">
        <QuizLessonVideoAudio
          ref="videoAudioRef"
          :question="question"
          :video-src="videoSrc"
          :video-id="videoId"
          :fallback-narrations="question?.narrations ?? []"
        />
        <span
          v-if="question.instruction"
          class="text-lg sm:text-xl font-bold text-emerald-800"
        >
          {{ question.instruction }}
        </span>
      </div>
    </div>

    <!-- Sentence with blank slots -->
    <div
      class="mb-6 min-h-24 rounded-3xl border-2 p-5 transition-all duration-300 flex flex-wrap gap-2 items-center justify-center"
      :class="
        resultState === 'correct'
          ? 'bg-emerald-50 border-emerald-400'
          : resultState === 'wrong'
            ? 'bg-red-50 border-red-300'
            : filledCount > 0
              ? 'bg-emerald-50 border-emerald-300'
              : 'bg-gray-50 border-dashed border-gray-300'
      "
    >
      <template v-for="(part, index) in questionParts" :key="index">
        <span
          v-if="part.type === 'text'"
          class="text-xl sm:text-2xl font-bold text-gray-800 leading-relaxed"
          v-html="part.content"
        />
        <button
          v-else
          type="button"
          :disabled="isAnswerLocked"
          @click="clearBlank(part.index)"
          class="inline-flex min-w-[5rem] items-center justify-center rounded-2xl border-2 px-4 py-2.5 text-xl sm:text-2xl font-extrabold transition-all duration-150 active:scale-95 disabled:cursor-not-allowed"
          :class="
            blankAnswers[part.index]
              ? resultState === 'correct'
                ? 'bg-white border-emerald-500 text-emerald-800 shadow-md ring-2 ring-emerald-200'
                : resultState === 'wrong'
                  ? 'bg-red-400 border-red-500 text-white shadow-red-200 shadow-md'
                  : 'bg-white border-emerald-400 text-emerald-800 shadow-md'
              : 'bg-white border-dashed border-gray-300 text-gray-300 min-h-[3rem]'
          "
        >
          {{ blankAnswers[part.index] || '?' }}
        </button>
      </template>
    </div>

    <!-- Feedback -->
    <div class="mb-5 flex flex-col items-center justify-center min-h-10 gap-2">
      <div
        v-if="resultState === 'correct'"
        class="inline-flex items-center gap-2 rounded-2xl bg-green-50 border border-green-200 px-4 py-2 text-green-700 font-bold text-lg"
      >
        <QuizLessonIcon name="success" size="sm" class="text-green-600" />
        <span>Great job!</span>
      </div>
      <div
        v-else-if="resultState === 'wrong'"
        class="inline-flex items-center gap-2 rounded-2xl bg-red-50 border border-red-200 px-4 py-2 text-red-600 font-bold"
      >
        <QuizLessonIcon name="wrong" size="sm" class="text-red-500" />
        <span>Not correct</span>
      </div>
    </div>

    <!-- Word bank -->
    <div class="mb-8">
      <div class="flex flex-wrap justify-center gap-3">
        <button
          v-for="(word, index) in wordBank"
          :key="`${word}-${index}`"
          type="button"
          @click="selectWord(word)"
          :disabled="isAnswerLocked"
          class="px-5 py-3 rounded-2xl font-bold text-lg sm:text-xl transition-all duration-150 active:scale-95 shadow-md"
          :class="
            isAnswerLocked
              ? 'bg-gray-100 text-gray-300 cursor-not-allowed'
              : 'bg-white text-gray-800 border-2 border-emerald-300 hover:bg-emerald-50 hover:border-emerald-400 hover:shadow-emerald-100'
          "
        >
          {{ word }}
        </button>
      </div>
    </div>

    <!-- Navigation -->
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
            : 'bg-gradient-to-r from-emerald-500 to-green-600 text-white shadow-md shadow-emerald-200 hover:shadow-emerald-300 active:scale-95'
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

const blankAnswers = ref([]);
const activeBlankIndex = ref(0);
const selectedAnswer = ref(null);
const videoAudioRef = ref(null);
const { playAnswerSound } = useAnswerSound();

const stopAllAudio = () => {
  videoAudioRef.value?.stopAllAudio();
};

const blankCount = computed(() => {
  const text = props.question?.question_text ?? '';
  return (text.match(/___/g) || []).length;
});

const questionParts = computed(() => {
  const text = props.question?.question_text ?? '';
  if (!text) return [];

  const parts = [];
  const segments = text.split(/___/);
  let inputIndex = 0;

  for (let i = 0; i < segments.length; i++) {
    if (segments[i]) {
      parts.push({ type: 'text', content: segments[i] });
    }
    if (i < segments.length - 1) {
      parts.push({ type: 'input', index: inputIndex });
      inputIndex++;
    }
  }

  return parts;
});

const normalizeWord = word => {
  return String(word ?? '')
    .trim()
    .toLowerCase()
    .replace(/^['"“”‘’]+|['"“”‘’.,!?;:]+$/g, '');
};

const correctAnswers = computed(() => {
  const options = props.question?.options ?? [];
  if (options.length > 0) {
    const correctOptions = options.filter(option => option.is_correct === true);
    if (correctOptions.length > 0) {
      return correctOptions.map(option => normalizeWord(option.content));
    }

    return options
      .slice()
      .sort((a, b) => (a.order_index ?? 0) - (b.order_index ?? 0))
      .map(option => normalizeWord(option.content));
  }

  const value = props.question?.correct_answer?.value;
  if (Array.isArray(value)) {
    return value.map(v => String(v).trim().toLowerCase());
  }
  if (value) {
    return [String(value).trim().toLowerCase()];
  }

  return [];
});

const wordBank = computed(() => {
  const options = props.question?.options ?? [];
  if (options.length > 0) {
    return options.map(option => option.content).filter(Boolean);
  }

  const correct = props.question?.correct_answer?.value;
  if (Array.isArray(correct)) {
    return correct;
  }
  if (correct) {
    return [correct];
  }

  return [];
});

const filledCount = computed(() => {
  return blankAnswers.value.filter(answer => Boolean(answer)).length;
});

const isCorrect = computed(() => {
  if (blankCount.value === 0) {
    return false;
  }

  const userAnswers = blankAnswers.value.map(answer => normalizeWord(answer));

  if (userAnswers.length !== blankCount.value) {
    return false;
  }

  if (correctAnswers.value.length === blankCount.value) {
    return userAnswers.every(
      (answer, index) => answer === correctAnswers.value[index]
    );
  }

  if (correctAnswers.value.length === 1 && blankCount.value === 1) {
    return userAnswers[0] === correctAnswers.value[0];
  }

  return false;
});

const resultState = computed(() => {
  if (!selectedAnswer.value) {
    return null;
  }
  return isCorrect.value ? 'correct' : 'wrong';
});

const isAnswerLocked = computed(() => selectedAnswer.value !== null);

const initBlankAnswers = () => {
  const saved = props.savedAnswer?.answerData?.blankAnswers;
  blankAnswers.value = Array.from({ length: blankCount.value }, (_, index) => {
    return saved?.[index] ?? '';
  });
  activeBlankIndex.value = blankAnswers.value.findIndex(answer => !answer);
  if (activeBlankIndex.value === -1) {
    activeBlankIndex.value = 0;
  }
  selectedAnswer.value = props.savedAnswer?.answerData?.selectedAnswer ?? null;
};

const selectWord = word => {
  if (isAnswerLocked.value) {
    return;
  }

  const targetIndex = activeBlankIndex.value >= 0 ? activeBlankIndex.value : 0;
  blankAnswers.value[targetIndex] = word;

  const nextEmpty = blankAnswers.value.findIndex(answer => !answer);
  activeBlankIndex.value = nextEmpty;

  if (nextEmpty === -1) {
    checkAnswer();
  }
};

const clearBlank = index => {
  if (isAnswerLocked.value) {
    return;
  }

  blankAnswers.value[index] = '';
  activeBlankIndex.value = index;
};

const checkAnswer = () => {
  selectedAnswer.value = true;
  const correct = isCorrect.value;
  playAnswerSound(correct);

  emit('answered', {
    questionId: props.question?.id ?? null,
    index: props.currentIndex,
    isCorrect: correct,
    answerData: {
      blankAnswers: [...blankAnswers.value],
      selectedAnswer: true,
    },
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

watch(
  () => props.currentIndex,
  () => {
    stopAllAudio();
    initBlankAnswers();
  },
  { flush: 'post' }
);

watch(
  () => props.savedAnswer,
  () => {
    initBlankAnswers();
  },
  { immediate: true }
);

watch(
  () => props.question?.id,
  () => {
    initBlankAnswers();
  }
);
</script>
