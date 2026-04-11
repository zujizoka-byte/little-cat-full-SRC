<template>
  <div class="p-4 sm:p-8">
    <QuizLessonStatusBar
      :current-index="currentIndex"
      :total-questions="totalQuestions"
    />

    <!-- Instruction -->
    <div class="mb-6 text-left">
      <div class="flex items-center gap-2">
        <button
          type="button"
          class="inline-flex items-center justify-center text-sky-600 hover:text-sky-700 transition-colors focus:outline-none"
          aria-label="Play sentence"
        >
          <svg
            class="h-6 w-6"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
            aria-hidden="true"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M11 5L6 9H3v6h3l5 4V5z"
            />
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15.5 9.5a3.5 3.5 0 010 5"
            />
          </svg>
        </button>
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
          class="w-full text-center text-gray-400 text-sm py-2 select-none"
        >
          👆 Nhấn vào các từ bên dưới để xếp câu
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
            class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl font-bold text-base sm:text-lg shadow-sm transition-all duration-150 active:scale-95"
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
            <span class="text-xl">😅</span>
            <span class="text-sm font-bold text-red-500"
              >Chưa đúng, thử lại nhé!</span
            >
          </div>
          <div
            v-else-if="!checkAttempt"
            key="hint"
            class="text-xs text-gray-400"
          >
            Nhấn vào từ đã chọn để bỏ ra
          </div>
          <div v-else key="empty" class="h-5"></div>
        </Transition>

        <Transition name="fade">
          <button
            v-if="selectedIndices.length > 0 && !(checkAttempt && isCorrect)"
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
      <p
        class="text-xs font-semibold text-gray-400 uppercase tracking-wider mb-3 text-center"
      >
        Các từ cần sắp xếp
      </p>
      <div class="flex flex-wrap justify-center gap-3">
        <button
          v-for="(item, index) in question.question_data?.scrambled_items ?? []"
          :key="item.id"
          @click="selectWord(index)"
          :disabled="isWordSelected(index)"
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
import { useFireworks } from '@/composables/useFireworks';
import QuizLessonStatusBar from '@/Components/Stories/QuizLessons/QuizLessonStatusBar.vue';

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

const selectedIndices = ref([]);
const checkAttempt = ref(false);
const fireworks = useFireworks();

const getWordByIndex = index => {
  const items = props.question?.question_data?.scrambled_items ?? [];
  return items[index]?.content ?? '';
};

const isWordSelected = index => selectedIndices.value.includes(index);

const selectWord = index => {
  if (!isWordSelected(index)) {
    selectedIndices.value.push(index);
    checkAttempt.value = false;
  }
};

const removeWord = position => {
  selectedIndices.value.splice(position, 1);
  checkAttempt.value = false;
};

const clearSelection = () => {
  selectedIndices.value = [];
  checkAttempt.value = false;
};

const onPrevious = () => {
  emit('previous');
};

const onNext = () => {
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

// Auto-check when all words are placed
watch(
  () => selectedIndices.value.length,
  len => {
    const correctOrder = props.question?.correct_answer?.correct_order ?? [];
    if (len === correctOrder.length) {
      checkAttempt.value = true;
    }
  }
);

watch(isCorrect, (isNowCorrect, wasCorrect) => {
  if (isNowCorrect && !wasCorrect) {
    // Burst from the center of the screen with a short double-pop effect.
    fireworks.burstAtCenter({
      particles: 36,
      minDistance: 70,
      maxDistance: 280,
    });
    window.setTimeout(() => {
      fireworks.burstAtCenter({
        particles: 24,
        minDistance: 50,
        maxDistance: 220,
      });
    }, 180);
  }
});

watch(
  () => props.currentIndex,
  () => {
    selectedIndices.value = [];
    checkAttempt.value = false;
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
