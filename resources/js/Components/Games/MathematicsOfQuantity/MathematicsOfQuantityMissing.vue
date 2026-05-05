<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <div class="flex flex-wrap items-center justify-center gap-2">
          <template v-for="(v, i) in problem.seq" :key="i">
            <span v-if="i > 0" class="text-base font-black text-slate-300"
              >→</span
            >
            <div :class="seqNumClass(v, i)">
              {{ i === problem.blankIdx ? (selected ?? '?') : v }}
            </div>
          </template>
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

      <!-- keypad: separate row, max 6 numbers -->
      <div
        class="mt-10 grid w-full max-w-md grid-cols-6 gap-1 px-1 sm:max-w-lg sm:gap-1.5 sm:px-2 md:max-w-xl md:gap-2"
      >
        <button
          v-for="opt in problem.choices"
          :key="opt"
          type="button"
          :class="keyBtnClass(opt)"
          @click="pickNumber(opt)"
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
          :disabled="!checkEnabled"
          class="inline-flex h-16 min-w-[7.5rem] flex-1 items-center justify-center rounded-full bg-gradient-to-b from-green-400 to-green-600 px-6 text-xl font-black text-white shadow-[0_6px_0_rgb(22,101,52)] transition-all hover:brightness-105 active:translate-y-1 active:shadow-none disabled:cursor-not-allowed disabled:opacity-40 sm:h-[4.5rem] sm:text-2xl"
          @click="checkAnswer"
        >
          CHECK!
        </button>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import confetti from 'canvas-confetti';
import { useAnswerSound } from '@/composables/useAnswerSound';
import { genChoices6, rnd, useSpeech } from './utils';

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const MAX_ROUNDS = 20;
const roundNo = ref(0);
const usedSignatures = new Set();

const problem = ref(null);
const feedback = ref(null);
const locked = ref(false);
const selected = ref(null);
const wrongSelected = ref(null);
let advanceTimer = null;

const checkEnabled = computed(
  () => !locked.value && !feedback.value && selected.value !== null
);

function resetRound() {
  feedback.value = null;
  locked.value = false;
  selected.value = null;
  wrongSelected.value = null;
  if (advanceTimer) {
    clearTimeout(advanceTimer);
    advanceTimer = null;
  }
}

function resetSession() {
  roundNo.value = 0;
  usedSignatures.clear();
}

function buildProblem() {
  resetRound();
  if (roundNo.value >= MAX_ROUNDS) resetSession();

  // Unique 20 questions: (start, blankIdx) is enough (7 * 4 = 28 combos)
  let start, blankIdx, sig;
  for (let t = 0; t < 200; t++) {
    start = rnd(0, 6);
    blankIdx = rnd(0, 3);
    sig = `${start}|${blankIdx}`;
    if (!usedSignatures.has(sig)) break;
  }
  usedSignatures.add(sig);
  roundNo.value++;

  const seq = [start, start + 1, start + 2, start + 3];
  const ans = seq[blankIdx];
  problem.value = { seq, blankIdx, ans, choices: genChoices6(ans, 0, 9) };

  // Speak the question once on load
  setTimeout(() => speakQuestion(), 400);
}

function speakQuestion() {
  speak('Which number is missing?');
}

function pickNumber(n) {
  if (locked.value) return;
  selected.value = n;
  wrongSelected.value = null;
  speak(String(n));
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
        buildProblem();
      }, remain);
    },
  });
}

async function checkAnswer() {
  if (!checkEnabled.value) return;
  if (selected.value === problem.value.ans) {
    onCorrect();
    return;
  }

  wrongSelected.value = selected.value;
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
    buildProblem();
  }, remain);
}

function keyBtnClass(n) {
  const base =
    'flex h-14 w-full min-w-0 max-w-full items-center justify-center rounded-[1.65rem] border-[6px] bg-white px-0.5 text-2xl font-black leading-none text-blue-800 shadow-lg transition-all hover:scale-[1.04] active:scale-95 sm:h-16 sm:rounded-[2rem] sm:text-3xl md:h-20 md:rounded-[2.25rem] md:text-4xl md:border-[7px]';
  if (wrongSelected.value === n)
    return `${base} border-red-400 bg-red-50 text-red-700 tq-shake`;
  if (selected.value === n) return `${base} border-yellow-400 bg-yellow-50`;
  if (locked.value)
    return `${base} border-slate-200 opacity-50 pointer-events-none`;
  return `${base} border-blue-100 hover:scale-105`;
}

function seqNumClass(n, i) {
  const base =
    'flex h-14 w-14 items-center justify-center rounded-2xl text-3xl font-black sm:h-16 sm:w-16 sm:text-4xl';
  if (i === problem.value?.blankIdx) {
    if (selected.value !== null) {
      return `${base} border-2 border-yellow-400 bg-yellow-50 text-yellow-700 shadow-sm`;
    }
    return `${base} border-2 border-dashed border-orange-400 bg-orange-50 text-orange-500`;
  }
  return `${base} bg-blue-50 border-2 border-blue-200 text-blue-800`;
}

onMounted(() => {
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  resetSession();
  buildProblem();
});
</script>
