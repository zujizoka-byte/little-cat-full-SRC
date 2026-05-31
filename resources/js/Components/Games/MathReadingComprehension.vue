<template>
  <div class="flex w-full flex-col items-center">
    <!-- Question card -->
    <div
      class="relative flex w-full flex-col items-start overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white py-8 pl-[15px] pr-7 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:py-12 sm:pr-10 md:pr-12 max-md:landscape:py-6"
    >
      <p
        class="w-full text-left text-xl font-bold leading-snug text-slate-800 sm:text-2xl md:text-3xl"
      >
        {{ currentQuestion?.question_text }}
      </p>

      <div
        v-if="showHints && currentQuestion?.instruction"
        class="mt-5 w-full border-t border-orange-100 pt-5 sm:mt-6 sm:pt-6"
      >
        <p
          class="reading-instruction w-full text-left text-lg leading-relaxed text-slate-600 sm:text-xl md:text-2xl"
        >
          {{ currentQuestion.instruction }}
        </p>
      </div>

      <Transition name="tm-pop">
        <div
          v-if="feedback"
          class="absolute inset-x-0 -bottom-6 z-50 flex justify-center sm:-bottom-8"
        >
          <div class="text-7xl drop-shadow-2xl sm:text-8xl">
            {{ feedbackEmoji }}
          </div>
        </div>
      </Transition>
    </div>

    <!-- Answer options — numeric keypad (most reading levels) -->
    <div
      v-if="!feedback && currentQuestion && !isTextAnswerStyle"
      class="mt-10 grid w-full max-w-md grid-cols-6 gap-1 px-1 sm:max-w-lg sm:gap-1.5 sm:px-2 md:max-w-xl md:gap-2"
    >
      <button
        v-for="(opt, idx) in answerOptions"
        :key="`${questionIndex}-${opt.id ?? idx}-${opt.content}`"
        type="button"
        :class="[numericOptionBtnClass(opt.content), optionColumnClass(idx)]"
        @click="pickOption(opt.content)"
      >
        {{ opt.content }}
      </button>
    </div>

    <!-- Answer options — text choices (e.g. So sánh có lời văn) -->
    <div
      v-else-if="!feedback && currentQuestion && isTextAnswerStyle"
      :class="textAnswerOptionsGridClass"
    >
      <button
        v-for="(opt, idx) in answerOptions"
        :key="`${questionIndex}-${opt.id ?? idx}-${opt.content}`"
        type="button"
        :class="textOptionBtnClass(opt.content)"
        @click="pickOption(opt.content)"
      >
        {{ opt.content }}
      </button>
    </div>

    <!-- Controls -->
    <div class="mt-10 flex min-h-0 items-center gap-3 sm:gap-4">
      <template v-if="!feedback">
        <button
          type="button"
          class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white bg-yellow-400 shadow-xl transition-transform hover:scale-110 active:scale-90 disabled:opacity-70 md:h-20 md:w-20"
          aria-label="Play question audio"
          :disabled="questionAudioLoading"
          @click="playQuestionAudio"
        >
          <ArrowPathIcon
            v-if="questionAudioLoading"
            class="h-9 w-9 animate-spin text-white md:h-10 md:w-10"
            aria-hidden="true"
          />
          <SpeakerWaveIcon v-else class="h-9 w-9 text-white md:h-10 md:w-10" />
        </button>
        <button
          type="button"
          :disabled="!userAnswer"
          class="inline-flex h-16 min-w-[7.5rem] items-center justify-center rounded-full bg-gradient-to-b from-green-400 to-green-600 px-6 text-xl font-black text-white shadow-[0_6px_0_rgb(22,101,52)] transition-all hover:scale-[1.02] disabled:grayscale sm:min-w-[8.5rem] sm:px-8 active:translate-y-[3px] active:shadow-none md:h-20"
          @click="checkAnswer"
        >
          CHECK!
        </button>
      </template>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import { ArrowPathIcon, SpeakerWaveIcon } from '@heroicons/vue/24/solid';
import {
  burstMathConfetti,
  mathFeedbackEmojiFromValue,
} from './mathGameFeedback';
import { numToEnglishWord, useSpeech } from './MathematicsOfQuantity/utils';

const props = defineProps({
  questions: {
    type: Array,
    required: true,
  },
  showHints: {
    type: Boolean,
    default: true,
  },
  gameSlug: {
    type: String,
    default: '',
  },
});

const emit = defineEmits(['correct', 'wrong', 'next']);

const { speak } = useSpeech();

const questionIndex = ref(0);
const userAnswer = ref('');
/** @type {import('vue').Ref<'CORRECT'|'WRONG'|null>} */
const feedback = ref(null);
const questionAudioLoading = ref(false);

let advanceTimerId = null;
/** @type {HTMLAudioElement|null} */
let questionAudioEl = null;

const currentQuestion = computed(
  () => props.questions[questionIndex.value] ?? null
);

const answerOptions = computed(() => {
  const options = currentQuestion.value?.options;
  if (!Array.isArray(options)) {
    return [];
  }
  return options;
});

/** Text choices (names, "Both the same", …) vs numeric keypad. */
const isTextAnswerStyle = computed(() => {
  const q = currentQuestion.value;
  if (q?.answer_type === 'text') {
    return true;
  }
  if (q?.answer_type === 'number') {
    return false;
  }
  return answerOptions.value.some(
    opt => !/^\d+$/.test(String(opt.content ?? '').trim())
  );
});

/** Phone: stack; iPad/desktop (sm+): one row — 3 opts for rd5 comparison. */
const textAnswerOptionsGridClass = computed(() => {
  const count = answerOptions.value.length;
  const rowCols =
    count >= 4
      ? 'sm:grid-cols-4'
      : count === 3
        ? 'sm:grid-cols-3'
        : count === 2
          ? 'sm:grid-cols-2'
          : 'sm:grid-cols-1';

  return [
    'mt-10 grid w-full max-w-2xl grid-cols-1 gap-3 px-2',
    'sm:max-w-5xl sm:gap-3',
    rowCols,
    'md:max-w-6xl md:gap-4',
  ];
});

const OPTION_COL_START = {
  1: 'col-start-1',
  2: 'col-start-2',
  3: 'col-start-3',
};

/** Center fewer than 6 keys in the same 6-col grid as Toán về lượng. */
function optionColumnClass(index) {
  const total = answerOptions.value.length;
  if (total >= 6 || index !== 0) {
    return '';
  }
  const start = Math.floor((6 - total) / 2) + 1;
  return OPTION_COL_START[start] ?? '';
}

const feedbackEmoji = computed(() =>
  mathFeedbackEmojiFromValue(feedback.value)
);

function clearAdvanceTimer() {
  if (advanceTimerId !== null) {
    window.clearTimeout(advanceTimerId);
    advanceTimerId = null;
  }
}

function stopQuestionAudio() {
  if (questionAudioEl) {
    questionAudioEl.pause();
    questionAudioEl.currentTime = 0;
    questionAudioEl = null;
  }
}

function playMp3(url) {
  questionAudioEl = new Audio(url);
  questionAudioEl.play().catch(() => {});
}

async function ensureQuestionAudioUrl(question) {
  if (question.question_audio) {
    return question.question_audio;
  }

  const slug = props.gameSlug?.trim();
  if (
    !slug ||
    !question.id ||
    typeof window === 'undefined' ||
    !window.axios?.post
  ) {
    return null;
  }

  const { data } = await window.axios.post(
    `/games/${encodeURIComponent(slug)}/reading-questions/${question.id}/audio`
  );

  const audioUrl = data?.question_audio ?? null;
  if (audioUrl) {
    question.question_audio = audioUrl;
  }

  return audioUrl;
}

async function playQuestionAudio() {
  const q = currentQuestion.value;
  if (!q || questionAudioLoading.value) {
    return;
  }

  stopQuestionAudio();

  if (q.question_audio) {
    playMp3(q.question_audio);
    return;
  }

  questionAudioLoading.value = true;
  try {
    const audioUrl = await ensureQuestionAudioUrl(q);
    if (audioUrl) {
      playMp3(audioUrl);
    }
  } catch {
    // Reading comprehension uses server TTS only — no Web Speech fallback.
  } finally {
    questionAudioLoading.value = false;
  }
}

function speechForOption(opt) {
  const s = String(opt).trim();
  const n = parseInt(s, 10);
  if (Number.isFinite(n) && String(n) === s) {
    return numToEnglishWord(n);
  }
  return s;
}

function numericOptionBtnClass(opt) {
  const base =
    'flex h-14 w-full min-w-0 max-w-full items-center justify-center rounded-[1.65rem] border-[6px] bg-white px-0.5 text-2xl font-black leading-none text-blue-800 shadow-lg transition-all hover:scale-[1.04] active:scale-95 sm:h-16 sm:rounded-[2rem] sm:text-3xl md:h-20 md:rounded-[2.25rem] md:text-4xl md:border-[7px]';
  const s = String(opt);
  if (userAnswer.value === s) {
    return `${base} border-yellow-400 bg-yellow-50`;
  }
  return `${base} border-blue-100 hover:scale-105`;
}

function textOptionBtnClass(opt) {
  const base =
    'flex min-h-[4.5rem] min-w-0 w-full items-center justify-center rounded-[1.65rem] border-[6px] bg-white px-4 py-4 text-center text-lg font-bold leading-snug text-blue-800 shadow-lg transition-all hover:scale-[1.02] active:scale-[0.98] sm:min-h-[4.25rem] sm:px-3 sm:py-3 sm:text-base md:min-h-[5rem] md:rounded-[2rem] md:px-4 md:text-lg lg:min-h-[5.5rem] lg:rounded-[2.25rem] lg:text-xl md:border-[7px]';
  const s = String(opt);
  if (userAnswer.value === s) {
    return `${base} border-yellow-400 bg-yellow-50`;
  }
  return `${base} border-blue-100 hover:border-blue-200`;
}

function pickOption(opt) {
  if (feedback.value) {
    return;
  }
  stopQuestionAudio();
  userAnswer.value = String(opt);
  speak(speechForOption(opt));
}

function questionSnapshot() {
  const q = currentQuestion.value;
  if (!q) {
    return {};
  }
  return {
    type: 'reading_comprehension',
    id: q.id,
    question_text: q.question_text,
    instruction: q.instruction,
    answer_type: q.answer_type ?? (isTextAnswerStyle.value ? 'text' : 'number'),
    options: answerOptions.value.map(o => o.content),
    correct_answer: q.correct_answer,
  };
}

function scheduleNext(delayMs) {
  clearAdvanceTimer();
  advanceTimerId = window.setTimeout(() => {
    advanceTimerId = null;
    emit('next');

    questionIndex.value += 1;
    feedback.value = null;
    userAnswer.value = '';

    if (questionIndex.value < props.questions.length) {
      advanceTimerId = window.setTimeout(() => {
        advanceTimerId = null;
        playQuestionAudio();
      }, 400);
    }
  }, delayMs);
}

function checkAnswer() {
  const q = currentQuestion.value;
  if (!q || feedback.value || !userAnswer.value) {
    return;
  }

  const isCorrect = String(userAnswer.value) === String(q.correct_answer ?? '');

  if (isCorrect) {
    feedback.value = 'CORRECT';
    emit('correct', questionSnapshot());
    burstMathConfetti();
    scheduleNext(1500);
    return;
  }

  feedback.value = 'WRONG';
  emit('wrong', questionSnapshot(), userAnswer.value);
  scheduleNext(2500);
}

watch(
  () => props.questions,
  () => {
    questionIndex.value = 0;
    userAnswer.value = '';
    feedback.value = null;
    clearAdvanceTimer();
    stopQuestionAudio();
    if (props.questions.length > 0) {
      advanceTimerId = window.setTimeout(() => {
        advanceTimerId = null;
        playQuestionAudio();
      }, 600);
    }
  },
  { immediate: true }
);

onBeforeUnmount(() => {
  clearAdvanceTimer();
  stopQuestionAudio();
});
</script>

<style scoped>
.reading-instruction {
  font-weight: 400;
}

.reading-instruction :deep(strong),
.reading-instruction :deep(b) {
  font-weight: 400;
}

.tm-pop-enter-active,
.tm-pop-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}
.tm-pop-enter-from,
.tm-pop-leave-to {
  opacity: 0;
  transform: scale(0.5);
}
</style>
