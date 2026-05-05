<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <div
          class="mb-5 flex min-h-[5rem] flex-wrap items-center justify-center gap-2 px-3 py-4"
        >
          <span
            v-for="i in problem.count"
            :key="i"
            class="tq-pop-in inline-block text-6xl sm:text-7xl"
            :style="{ animationDelay: i * 0.07 + 's' }"
          >
            {{ problem.emoji }}
          </span>
        </div>

        <Transition name="tq-pop">
          <div
            v-if="feedback"
            class="pointer-events-none absolute inset-x-0 -bottom-7 z-50 flex justify-center"
          >
            <div class="text-6xl drop-shadow-2xl">
              {{ feedback === 'CORRECT' ? '😍' : '😢' }}
            </div>
          </div>
        </Transition>
      </div>

      <template v-if="!feedback">
        <div
          class="mt-10 grid w-full max-w-md grid-cols-6 gap-1 px-1 sm:max-w-lg sm:gap-1.5 sm:px-2 md:max-w-xl md:gap-2"
        >
          <button
            v-for="opt in problem.choices"
            :key="opt"
            type="button"
            :class="countOptionBtnClass(opt)"
            @click="pickCount(opt)"
          >
            {{ opt }}
          </button>
        </div>

        <div class="mt-10 flex min-h-0 items-center gap-3 sm:gap-4">
          <button
            type="button"
            class="flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white bg-yellow-400 shadow-xl transition-transform hover:scale-110 active:scale-90 md:h-20 md:w-20"
            aria-label="Repeat question"
            @click="speakQuestion"
          >
            <svg
              class="h-7 w-7 text-white"
              fill="currentColor"
              viewBox="0 0 24 24"
            >
              <path d="M11 5L6 9H3v6h3l5 4V5z" />
              <path
                stroke="currentColor"
                stroke-width="2"
                fill="none"
                stroke-linecap="round"
                d="M15.5 8.5a5 5 0 010 7M18.5 6a9 9 0 010 12"
              />
            </svg>
          </button>

          <button
            type="button"
            :disabled="countSelected === null"
            class="inline-flex h-16 min-w-[7.5rem] flex-1 items-center justify-center rounded-full bg-gradient-to-b from-green-400 to-green-600 px-6 text-xl font-black text-white shadow-[0_6px_0_rgb(22,101,52)] transition-all hover:brightness-105 active:translate-y-1 active:shadow-none disabled:cursor-not-allowed disabled:opacity-40 sm:h-[4.5rem] sm:text-2xl"
            @click="checkCount"
          >
            CHECK!
          </button>
        </div>
      </template>
    </div>
  </Transition>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import confetti from 'canvas-confetti';
import { useAnswerSound } from '@/composables/useAnswerSound';
import {
  EMOJI_SETS,
  EMOJI_NAMES,
  genChoices6,
  pluralize,
  rnd,
  shuf,
  useSpeech,
} from './utils';

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const problem = ref(null);
const feedback = ref(null); // 'CORRECT' | 'WRONG' | null
const locked = ref(false);
const answerState = reactive({});
const countSelected = ref(null);
let advanceTimer = null;

const MAX_ROUNDS = 20;
const roundNo = ref(0);
let emojiDeck = [];

function resetSession() {
  roundNo.value = 0;
  emojiDeck = shuf([...new Set(EMOJI_SETS.flat())]);
}

function drawEmoji() {
  if (emojiDeck.length === 0) {
    emojiDeck = shuf([...new Set(EMOJI_SETS.flat())]);
  }
  return emojiDeck.pop();
}

function resetRound() {
  feedback.value = null;
  locked.value = false;
  Object.keys(answerState).forEach(k => delete answerState[k]);
  countSelected.value = null;
  if (advanceTimer) {
    clearTimeout(advanceTimer);
    advanceTimer = null;
  }
}

function getQuestionText() {
  if (!problem.value) return '';
  const name = EMOJI_NAMES[problem.value.emoji] ?? 'item';
  return `How many ${pluralize(name)} can you see?`;
}

const questionText = ref('');

function speakQuestion() {
  speak(questionText.value);
}

function buildCount() {
  if (roundNo.value >= MAX_ROUNDS) {
    resetSession();
  }
  roundNo.value++;
  const count = rnd(1, 9);
  const emoji = drawEmoji();
  problem.value = { count, emoji, choices: genChoices6(count, 1, 9) };
  questionText.value = getQuestionText();
  setTimeout(() => speak(questionText.value), 500);
}

function onCorrect() {
  feedback.value = 'CORRECT';
  locked.value = true;
  emit('correct');
  const startedAt = performance.now();
  confetti({
    particleCount: 100,
    spread: 70,
    origin: { y: 0.6 },
    colors: ['#FF69B4', '#87CEEB', '#98FB98'],
  });
  speak('Great job!', {
    onEnd: async () => {
      await playAnswerSoundAsync(true);
      const elapsed = performance.now() - startedAt;
      const remain = Math.max(0, 1300 - elapsed);
      advanceTimer = setTimeout(() => {
        feedback.value = null;
        emit('next');
        resetRound();
        buildCount();
      }, remain);
    },
  });
}

function pickCount(opt) {
  if (locked.value) return;
  speak(String(opt));
  countSelected.value = opt;
}

async function checkCount() {
  if (locked.value || countSelected.value === null) return;
  const opt = countSelected.value;
  if (opt === problem.value.count) {
    answerState[opt] = 'correct';
    onCorrect();
  } else {
    answerState[opt] = 'wrong';
    feedback.value = 'WRONG';
    locked.value = true;
    emit('wrong');
    const startedAt = performance.now();
    await playAnswerSoundAsync(false);
    const elapsed = performance.now() - startedAt;
    const remain = Math.max(0, 1300 - elapsed);
    advanceTimer = setTimeout(() => {
      feedback.value = null;
      emit('next');
      resetRound();
      buildCount();
    }, remain);
  }
}

function countOptionBtnClass(opt) {
  const sel = countSelected.value === opt;
  const wrong = answerState[opt] === 'wrong';
  const base =
    'flex h-12 w-full min-w-0 max-w-full items-center justify-center rounded-2xl border-[5px] bg-white px-0.5 text-lg font-black leading-none text-blue-800 shadow-lg transition-all hover:scale-[1.04] active:scale-95 sm:h-14 sm:rounded-[1.65rem] sm:text-2xl md:h-[3.75rem] md:rounded-[2rem] md:text-3xl md:border-[6px]';
  if (wrong) return `${base} border-red-400 bg-red-50 text-red-700 tq-shake`;
  if (sel)
    return `${base} z-[1] scale-105 -translate-y-1 border-yellow-400 bg-yellow-50 shadow-[0_8px_0_rgb(234,179,8)] sm:scale-105`;
  return `${base} border-blue-50 shadow-[0_6px_0_rgba(0,0,0,0.05)]`;
}

onMounted(() => {
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  resetSession();
  resetRound();
  buildCount();
});
</script>
