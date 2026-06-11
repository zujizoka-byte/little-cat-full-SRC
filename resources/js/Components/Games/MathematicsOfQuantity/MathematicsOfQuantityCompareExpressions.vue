<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <!-- Equation card -->
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <div
          class="mx-auto flex w-full items-center justify-center gap-1 sm:gap-2 md:gap-3"
        >
          <!-- Left expression: num1 op1 num2 -->
          <span
            class="font-black text-blue-600 text-[clamp(2rem,7vw,4rem)] md:text-7xl"
          >
            {{ problem.left.a }}
          </span>
          <span
            class="font-black text-pink-500 text-[clamp(1.5rem,5vw,3rem)] md:text-5xl"
          >
            {{ problem.left.op }}
          </span>
          <span
            class="font-black text-blue-600 text-[clamp(2rem,7vw,4rem)] md:text-7xl"
          >
            {{ problem.left.b }}
          </span>

          <!-- Comparison box -->
          <div
            class="mx-1 flex shrink-0 items-center justify-center rounded-2xl border-2 border-dashed font-black text-[clamp(1.75rem,5vw,2.75rem)] transition-all sm:mx-2 sm:rounded-[2rem] md:text-5xl"
            :class="
              selectedOp
                ? 'border-yellow-400 bg-yellow-50 text-blue-700 w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20'
                : 'border-slate-300 bg-white text-slate-300 w-14 h-14 sm:w-16 sm:h-16 md:w-20 md:h-20'
            "
          >
            {{ selectedOp ?? '?' }}
          </div>

          <!-- Right expression: num3 op2 num4 -->
          <span
            class="font-black text-green-600 text-[clamp(2rem,7vw,4rem)] md:text-7xl"
          >
            {{ problem.right.a }}
          </span>
          <span
            class="font-black text-pink-500 text-[clamp(1.5rem,5vw,3rem)] md:text-5xl"
          >
            {{ problem.right.op }}
          </span>
          <span
            class="font-black text-green-600 text-[clamp(2rem,7vw,4rem)] md:text-7xl"
          >
            {{ problem.right.b }}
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

      <!-- Buttons row -->
      <div class="mt-10 flex min-h-0 items-center gap-3 sm:gap-4">
        <!-- Speaker -->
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

        <!-- <  =  > buttons -->
        <div class="flex gap-2 sm:gap-3">
          <button
            v-for="op in OPS"
            :key="op"
            type="button"
            :class="opBtnClass(op)"
            @click="pickOp(op)"
          >
            {{ op }}
          </button>
        </div>

        <!-- CHECK -->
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
import { useAnswerSound } from '@/composables/useAnswerSound';
import {
  armQuantityCorrectAdvance,
  burstQuantityConfetti,
  rnd,
  useSpeech,
} from './utils';

const props = defineProps({
  min: { type: Number, default: 0 },
  max: { type: Number, default: 5 },
});

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const OPS = ['<', '=', '>'];

const problem = ref(null);
const feedback = ref(null);
const locked = ref(false);
const selectedOp = ref(null);
const wrongOp = ref(null);
const usedFingerprints = ref(new Set());
let advanceTimer = null;
let correctAdvanceArm = null;

// ── Computed ──────────────────────────────────────────────────────────────────

const checkEnabled = computed(
  () => !locked.value && !feedback.value && selectedOp.value !== null
);

// ── Helpers ───────────────────────────────────────────────────────────────────

function evalExpr(a, op, b) {
  return op === '+' ? a + b : a - b;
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

function buildExpr() {
  const op = Math.random() > 0.5 ? '+' : '-';
  const a = rnd(op === '-' ? 1 : props.min, props.max);
  const b = op === '-' ? rnd(0, a) : rnd(0, props.max - a);
  return { a, op, b, val: evalExpr(a, op, b) };
}

// ── Game logic ────────────────────────────────────────────────────────────────

function buildProblem() {
  feedback.value = null;
  locked.value = false;
  selectedOp.value = null;
  wrongOp.value = null;

  let left, right, correctOp, fingerprint;
  const maxAttempts = 300;
  let attempts = 0;
  let found = false;

  while (attempts < maxAttempts) {
    attempts++;
    left = buildExpr();
    right = buildExpr();

    // Avoid trivially identical expressions (same visual)
    if (left.a === right.a && left.op === right.op && left.b === right.b)
      continue;

    correctOp = left.val < right.val ? '<' : left.val > right.val ? '>' : '=';
    fingerprint = `${left.a}${left.op}${left.b}:${right.a}${right.op}${right.b}`;

    if (!usedFingerprints.value.has(fingerprint)) {
      found = true;
      break;
    }
  }

  if (!found) usedFingerprints.value.clear();
  usedFingerprints.value.add(fingerprint);

  problem.value = { left, right, correctOp };
  setTimeout(() => speakQuestion(), 400);
}

function speakQuestion() {
  if (!problem.value) return;
  const { left, right } = problem.value;
  const l = `${numWord(left.a)} ${left.op === '+' ? 'plus' : 'minus'} ${numWord(left.b)}`;
  const r = `${numWord(right.a)} ${right.op === '+' ? 'plus' : 'minus'} ${numWord(right.b)}`;
  speak(`Is ${l} less than, equal to, or greater than ${r}?`);
}

function pickOp(op) {
  if (locked.value) return;
  selectedOp.value = op;
  if (op === '<') speak('less than');
  else if (op === '>') speak('greater than');
  else speak('equal');
}

function checkAnswer() {
  if (!checkEnabled.value) return;

  if (selectedOp.value === problem.value.correctOp) {
    feedback.value = 'CORRECT';
    locked.value = true;
    emit('correct');
    burstQuantityConfetti();
    correctAdvanceArm?.cancel();
    correctAdvanceArm = armQuantityCorrectAdvance(speak, () => {
      feedback.value = null;
      emit('next');
      buildProblem();
    });
  } else {
    wrongOp.value = selectedOp.value;
    feedback.value = 'WRONG';
    locked.value = true;
    emit('wrong');
    const startedAt = performance.now();
    Promise.race([
      playAnswerSoundAsync(false),
      new Promise(resolve => setTimeout(resolve, 720)),
    ]).then(() => {
      const elapsed = performance.now() - startedAt;
      const remain = Math.max(0, 400 - elapsed);
      advanceTimer = setTimeout(() => {
        feedback.value = null;
        emit('next');
        buildProblem();
      }, remain);
    });
  }
}

function opBtnClass(op) {
  const base =
    'flex h-16 w-16 items-center justify-center rounded-2xl border-[6px] bg-white text-4xl font-black text-blue-800 shadow-[0_6px_0_rgba(0,0,0,0.06)] transition-all active:translate-y-1 active:shadow-none sm:h-20 sm:w-20 sm:text-5xl';
  if (wrongOp.value === op)
    return `${base} border-red-400 bg-red-50 text-red-700 tq-shake`;
  if (selectedOp.value === op) return `${base} border-yellow-400 bg-yellow-50`;
  if (locked.value)
    return `${base} border-slate-200 opacity-50 pointer-events-none`;
  return `${base} border-blue-100 hover:scale-105`;
}

onMounted(() => {
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  buildProblem();
});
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
