<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <!-- Equation display -->
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <div
          class="mx-auto flex w-full items-center justify-center gap-2 sm:gap-3 md:gap-4"
        >
          <!-- num1 -->
          <div class="relative flex items-center justify-center">
            <div v-if="problem.missingPart === 0" :class="answerBoxClass">
              {{ userAnswer || '?' }}
            </div>
            <span
              v-else
              class="font-black text-blue-600 text-[clamp(2.75rem,9vw,5rem)] md:text-8xl"
            >
              {{ problem.num1 }}
            </span>
          </div>

          <!-- operator -->
          <span
            class="font-black text-pink-500 text-[clamp(2rem,7vw,3.5rem)] md:text-6xl"
          >
            {{ problem.operator }}
          </span>

          <!-- num2 -->
          <div class="relative flex items-center justify-center">
            <div v-if="problem.missingPart === 1" :class="answerBoxClass">
              {{ userAnswer || '?' }}
            </div>
            <span
              v-else
              class="font-black text-green-600 text-[clamp(2.75rem,9vw,5rem)] md:text-8xl"
            >
              {{ problem.num2 }}
            </span>
          </div>

          <!-- equals -->
          <span
            class="font-black text-blue-500 text-[clamp(2rem,7vw,3.5rem)] md:text-6xl"
            >=</span
          >

          <!-- result -->
          <span
            class="font-black text-blue-700 text-[clamp(2.75rem,9vw,5rem)] md:text-8xl"
          >
            {{ problem.result }}
          </span>
        </div>

        <!-- Feedback emoji -->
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

      <!-- Answer options -->
      <div
        v-if="!feedback"
        class="mt-10 grid w-full max-w-md grid-cols-6 gap-1 px-1 sm:max-w-lg sm:gap-1.5 sm:px-2 md:max-w-xl md:gap-2"
      >
        <button
          v-for="opt in problem.options"
          :key="opt"
          type="button"
          :class="optionBtnClass(opt)"
          @click="pickOption(opt)"
        >
          {{ opt }}
        </button>
      </div>

      <!-- Action buttons -->
      <div class="mt-10 flex min-h-0 items-center gap-3 sm:gap-4">
        <template v-if="!feedback">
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
                stroke-linecap="round"
                d="M15.54 8.46a5 5 0 0 1 0 7.07M19.07 4.93a10 10 0 0 1 0 14.14"
                fill="none"
              />
            </svg>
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
  </Transition>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { useAnswerSound } from '@/composables/useAnswerSound';
import {
  rnd,
  useSpeech,
  armQuantityCorrectAdvance,
  burstQuantityConfetti,
} from './utils';

const props = defineProps({
  min: { type: Number, default: 1 },
  max: { type: Number, default: 10 },
});

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const problem = ref(null);
const userAnswer = ref('');
const feedback = ref(null);
const usedFingerprints = ref(new Set());
let advanceTimer = null;
let correctAdvanceArm = null;

// ── Computed ──────────────────────────────────────────────────────────────────

const answerBoxClass = computed(() =>
  [
    'flex items-center justify-center border-8 border-dashed border-blue-400 shadow-inner font-black rounded-[28px] sm:rounded-[40px]',
    'h-20 w-20 text-4xl sm:h-28 sm:w-28 sm:text-6xl md:h-36 md:w-36 md:text-7xl',
    userAnswer.value
      ? 'bg-white/60 text-blue-600'
      : 'bg-white/20 text-blue-300',
  ].join(' ')
);

// ── Helpers ───────────────────────────────────────────────────────────────────

function genOptions6(correct, lo, hi) {
  const opts = new Set([correct]);
  let attempts = 0;
  while (opts.size < 6 && attempts < 300) {
    opts.add(rnd(Math.max(lo, correct - 4), Math.min(hi, correct + 4)));
    attempts++;
  }
  for (let i = lo; opts.size < 6 && i <= hi; i++) opts.add(i);
  for (let i = hi; opts.size < 6 && i >= lo; i--) opts.add(i);
  return [...opts].sort((a, b) => a - b);
}

function numWord(n) {
  const ONES = [
    'zero',
    'one',
    'two',
    'three',
    'four',
    'five',
    'six',
    'seven',
    'eight',
    'nine',
    'ten',
  ];
  return n <= 10 ? ONES[n] : String(n);
}

function speechPrompt(p) {
  const a = numWord(p.num1),
    b = numWord(p.num2),
    r = numWord(p.result);
  const op = p.operator === '+' ? 'plus' : 'minus';
  if (p.missingPart === 0) return `What ${op} ${b} equals ${r}?`;
  return `${a[0].toUpperCase() + a.slice(1)} ${op} what equals ${r}?`;
}

// ── Game logic ────────────────────────────────────────────────────────────────

function buildProblem() {
  feedback.value = null;
  userAnswer.value = '';

  let num1, num2, result, operator, missingPart, fingerprint;
  const maxAttempts = 200;
  let attempts = 0;

  do {
    operator = Math.random() > 0.5 ? '+' : '-';
    if (operator === '+') {
      result = rnd(props.min, props.max);
      num1 = rnd(0, result - 1);
      num2 = result - num1;
    } else {
      num1 = rnd(props.min, props.max);
      num2 = rnd(0, num1 - 1);
      result = num1 - num2;
    }
    missingPart = Math.random() > 0.5 ? 0 : 1; // only hide operands, never result
    fingerprint = `${operator}:${num1}:${num2}:${missingPart}`;
    attempts++;
  } while (usedFingerprints.value.has(fingerprint) && attempts < maxAttempts);

  if (attempts >= maxAttempts) usedFingerprints.value.clear();
  usedFingerprints.value.add(fingerprint);

  const targetValue = missingPart === 0 ? num1 : num2;
  const options = genOptions6(targetValue, 0, props.max);

  problem.value = {
    num1,
    num2,
    operator,
    result,
    missingPart,
    targetValue,
    options,
  };
  setTimeout(() => speakQuestion(), 400);
}

function speakQuestion() {
  if (!problem.value) return;
  speak(speechPrompt(problem.value));
}

function pickOption(opt) {
  if (feedback.value) return;
  userAnswer.value = String(opt);
  speak(numWord(opt));
}

function checkAnswer() {
  if (!problem.value || feedback.value || !userAnswer.value) return;
  const answered = parseInt(userAnswer.value, 10);

  if (answered === problem.value.targetValue) {
    feedback.value = 'CORRECT';
    emit('correct');
    burstQuantityConfetti();
    correctAdvanceArm?.cancel();
    correctAdvanceArm = armQuantityCorrectAdvance(speak, () => {
      feedback.value = null;
      emit('next');
      buildProblem();
    });
  } else {
    feedback.value = 'WRONG';
    emit('wrong');
    const startedAt = performance.now();
    playAnswerSoundAsync(false).finally(() => {
      const remain = Math.max(0, 400 - (performance.now() - startedAt));
      advanceTimer = setTimeout(() => {
        feedback.value = null;
        emit('next');
        buildProblem();
      }, remain);
    });
  }
}

function optionBtnClass(opt) {
  const sel = userAnswer.value === String(opt);
  return [
    'flex h-14 w-full min-w-0 max-w-full items-center justify-center rounded-[1.65rem] border-[6px] bg-white px-0.5 text-2xl font-black leading-none text-blue-800 shadow-lg transition-all hover:scale-[1.04] active:scale-95 sm:h-16 sm:rounded-[2rem] sm:text-3xl md:h-20 md:rounded-[2.25rem] md:text-4xl md:border-[7px]',
    sel
      ? 'z-[1] scale-105 -translate-y-1 border-yellow-400 bg-yellow-50 shadow-[0_8px_0_rgb(234,179,8)]'
      : 'border-blue-50 shadow-[0_6px_0_rgba(0,0,0,0.05)]',
  ].join(' ');
}

onMounted(() => buildProblem());
</script>

<style scoped>
.tq-fade-enter-active,
.tq-fade-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}
.tq-fade-enter-from,
.tq-fade-leave-to {
  opacity: 0;
  transform: scale(0.97);
}
.tq-pop-enter-active,
.tq-pop-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.tq-pop-enter-from,
.tq-pop-leave-to {
  opacity: 0;
  transform: scale(0.5);
}
</style>
