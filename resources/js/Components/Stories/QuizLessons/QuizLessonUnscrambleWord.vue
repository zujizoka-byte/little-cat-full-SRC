<template>
  <div class="p-4 sm:p-8">
    <!-- Instruction -->
    <div class="mb-6 text-left">
      <div class="flex items-center gap-2 flex-wrap">
        <QuizLessonVideoAudio
          ref="videoAudioRef"
          :question="question"
          :video-src="videoSrc"
          :video-id="videoId"
          :fallback-narrations="speakNarrations"
        />
        <span class="text-lg sm:text-xl font-bold text-blue-800">{{
          question.question_text
        }}</span>
      </div>
    </div>

    <!-- Answer Drop Zone -->
    <div class="mb-5">
      <div
        class="min-h-20 p-4 rounded-2xl border-2 transition-all duration-300 flex flex-wrap gap-2 items-center justify-center"
        :class="
          checkAttempt && isCorrect
            ? 'bg-green-50 border-green-400'
            : checkAttempt && !isCorrect
              ? 'bg-red-50 border-red-300'
              : selectedIndices.length > 0
                ? 'bg-blue-50 border-blue-300'
                : 'bg-gray-50 border-dashed border-gray-300'
        "
      >
        <!-- Placeholder -->
        <div
          v-if="selectedIndices.length === 0"
          class="w-full flex items-center justify-center gap-1.5 text-gray-400 text-sm py-2 select-none"
        >
          <QuizLessonIcon name="hint" size="xs" class="text-gray-400" />
          Tap the words below to make a sentence.
        </div>

        <!-- Show plain sentence when correct -->
        <div
          v-if="checkAttempt && isCorrect"
          class="w-full text-center text-xl sm:text-2xl font-bold text-green-700 leading-relaxed"
        >
          {{ selectedSentence }}
        </div>

        <!-- Selected word chips for in-progress / wrong answer -->
        <TransitionGroup
          v-else
          name="word-pop"
          tag="div"
          class="flex flex-wrap gap-2 justify-center"
        >
          <button
            v-for="(itemIndex, position) in selectedIndices"
            :key="`sel-${position}-${itemIndex}`"
            @click="removeWord(position)"
            :disabled="isAnswerLocked"
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-bold text-base sm:text-lg shadow-sm transition-all duration-150 active:scale-95 disabled:cursor-not-allowed"
            :class="
              checkAttempt && !isCorrect
                ? 'bg-red-400 text-white shadow-red-200'
                : 'bg-white text-blue-800 border-2 border-blue-300 hover:bg-red-50 hover:border-red-300 hover:text-red-600'
            "
            type="button"
          >
            {{ getWordByIndex(itemIndex) }}
          </button>
        </TransitionGroup>
      </div>

      <!-- Feedback row -->
      <div class="mt-3 flex items-center justify-between min-h-8 gap-3">
        <Transition name="fade" mode="out-in">
          <div
            v-if="checkAttempt && !isCorrect"
            key="wrong"
            class="flex items-center gap-2"
          >
            <QuizLessonIcon name="wrong" size="sm" class="text-red-500" />
            <span class="text-sm font-bold text-red-500">Not correct</span>
          </div>
          <div
            v-else-if="!checkAttempt"
            key="hint"
            class="text-xs text-gray-400"
          >
            Tap the word again to remove it
          </div>
          <div v-else key="empty" class="h-5"></div>
        </Transition>

        <Transition name="fade">
          <button
            v-if="selectedIndices.length > 0 && !isAnswerLocked"
            @click="clearSelection"
            class="flex-shrink-0 flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-red-50 border border-red-200 text-red-500 text-xs font-semibold hover:bg-red-100 hover:border-red-300 active:scale-95 transition-all duration-150"
          >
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
                d="M4 4l16 16M4 20L20 4"
              />
            </svg>
            Chọn lại
          </button>
        </Transition>
      </div>
    </div>

    <!-- Word Bank -->
    <div class="mb-8">
      <div class="flex flex-wrap justify-center gap-3">
        <button
          v-for="(item, index) in question.question_data?.scrambled_items ?? []"
          :key="item.id"
          @click="selectWord(index)"
          :disabled="isWordSelected(index) || isAnswerLocked"
          class="px-5 py-3 rounded-2xl font-bold text-lg sm:text-xl transition-all duration-150 select-none"
          :class="
            isWordSelected(index)
              ? 'bg-gray-100 text-gray-300 border-2 border-dashed border-gray-200 cursor-not-allowed scale-95'
              : 'bg-white text-gray-800 border-2 border-amber-300 shadow-md shadow-amber-100 hover:bg-amber-50 hover:border-amber-400 hover:shadow-amber-200 active:scale-95 active:shadow-sm'
          "
          type="button"
        >
          {{
            isWordSelected(index)
              ? '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;'
              : item.content
          }}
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
            : 'bg-gradient-to-r from-sky-500 to-blue-600 text-white shadow-md shadow-sky-200 hover:shadow-sky-300 hover:from-sky-400 hover:to-blue-500 active:scale-95'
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

const selectedIndices = ref([]);
const checkAttempt = ref(false);
const hasEmittedAnswer = ref(false);
const videoAudioRef = ref(null);
const { playAnswerSound } = useAnswerSound();

const getWordByIndex = index => {
  const items = props.question?.question_data?.scrambled_items ?? [];
  return items[index]?.content ?? '';
};

const isWordSelected = index => selectedIndices.value.includes(index);

const isAnswerLocked = computed(() => checkAttempt.value);

const correctSentenceText = computed(() => {
  const questionData = props.question?.question_data ?? {};
  return (questionData.sentence ?? questionData.correct_content ?? '').trim();
});

const speakNarrations = computed(() => {
  const narrations = props.question?.narrations ?? [];
  const questionId = props.question?.id;
  const sentenceText = correctSentenceText.value;

  const matched = narrations.find(narration => {
    if (questionId && narration.pivot?.narratable_id === questionId) {
      return true;
    }

    if (sentenceText && narration.text === sentenceText) {
      return true;
    }

    return false;
  });

  if (sentenceText) {
    if (matched?.text === sentenceText && matched.narration_path) {
      return [matched];
    }

    if (matched) {
      return [{ ...matched, text: sentenceText, narration_path: '' }];
    }

    return [{ id: null, text: sentenceText, narration_path: '' }];
  }

  if (matched) {
    return [matched];
  }

  return narrations.length > 0 ? [narrations[0]] : [];
});

const stopAllAudio = () => {
  videoAudioRef.value?.stopAllAudio();
};

const selectWord = index => {
  if (isAnswerLocked.value || isWordSelected(index)) {
    return;
  }

  selectedIndices.value.push(index);
};

const removeWord = position => {
  if (isAnswerLocked.value) {
    return;
  }

  selectedIndices.value.splice(position, 1);
};

const clearSelection = () => {
  if (isAnswerLocked.value) {
    return;
  }

  selectedIndices.value = [];
};

const onPrevious = () => {
  stopAllAudio();
  emit('previous');
};

const onNext = () => {
  stopAllAudio();
  emit('next');
};

const isCorrect = computed(() => {
  const correctOrder = props.question?.correct_answer?.correct_order ?? [];
  if (selectedIndices.value.length !== correctOrder.length) return false;
  return JSON.stringify(selectedIndices.value) === JSON.stringify(correctOrder);
});

const selectedSentence = computed(() => {
  return selectedIndices.value
    .map(index => getWordByIndex(index))
    .join(' ')
    .trim();
});

const emitAnswered = () => {
  if (hasEmittedAnswer.value) {
    return;
  }

  hasEmittedAnswer.value = true;
  emit('answered', {
    questionId: props.question?.id ?? null,
    index: props.currentIndex,
    isCorrect: isCorrect.value,
    answerData: {
      selectedIndices: [...selectedIndices.value],
      checkAttempt: true,
    },
  });
};

watch(
  () => selectedIndices.value.length,
  len => {
    const correctOrder = props.question?.correct_answer?.correct_order ?? [];
    if (len === correctOrder.length) {
      checkAttempt.value = true;
      playAnswerSound(isCorrect.value);
      emitAnswered();
    }
  }
);

const restoreSavedAnswer = () => {
  const savedIndices = props.savedAnswer?.answerData?.selectedIndices;
  selectedIndices.value = Array.isArray(savedIndices) ? [...savedIndices] : [];
  checkAttempt.value = Boolean(props.savedAnswer?.answerData?.checkAttempt);
  hasEmittedAnswer.value = Boolean(props.savedAnswer);
};

watch(
  () => props.currentIndex,
  () => {
    stopAllAudio();
    restoreSavedAnswer();
    if (!props.savedAnswer) {
      hasEmittedAnswer.value = false;
    }
  },
  { flush: 'post' }
);

watch(
  () => props.savedAnswer,
  () => {
    restoreSavedAnswer();
  },
  { immediate: true }
);

watch(
  () => props.question?.id,
  () => {
    stopAllAudio();
    restoreSavedAnswer();
    if (!props.savedAnswer) {
      hasEmittedAnswer.value = false;
    }
  },
  { flush: 'post' }
);
</script>

<style scoped>
.word-pop-enter-active {
  animation: pop-in 0.2s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}
.word-pop-leave-active {
  animation: pop-out 0.15s ease-in forwards;
}
@keyframes pop-in {
  from {
    opacity: 0;
    transform: scale(0.6);
  }
  to {
    opacity: 1;
    transform: scale(1);
  }
}
@keyframes pop-out {
  from {
    opacity: 1;
    transform: scale(1);
  }
  to {
    opacity: 0;
    transform: scale(0.6);
  }
}

.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.2s;
}
.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}

button:disabled {
  pointer-events: none;
}
</style>
