<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <p
          v-if="questionText"
          class="mb-5 text-center text-[1.05rem] font-black leading-snug text-blue-700 sm:text-xl"
        >
          {{ questionText }}
        </p>

        <!-- 3 boxes: left group - operator - right group -->
        <div class="grid grid-cols-[1fr_auto_1fr] items-start gap-3">
          <!-- Left group -->
          <div class="relative pb-10 sm:pb-12">
            <div :class="groupBoxClass">
              <!-- Emoji hint — ẩn/hiện theo showHints -->
              <Transition name="tq-fade" mode="out-in">
                <div
                  v-if="showHints"
                  class="flex flex-wrap justify-center gap-1 px-2 py-2"
                >
                  <span
                    v-for="j in problem.a"
                    :key="'a' + j"
                    class="tq-pop-in"
                    :class="emojiSizeClass(problem.a)"
                    :style="{ animationDelay: j * 0.06 + 's' }"
                    >{{ problem.emoji }}</span
                  >
                </div>
                <!-- No-hint: chỉ hiện số lớn trong box -->
                <div
                  v-else
                  class="flex min-h-[5rem] items-center justify-center px-2 py-2"
                >
                  <span class="text-6xl font-black text-blue-600 sm:text-7xl">{{
                    problem.a
                  }}</span>
                </div>
              </Transition>
            </div>
            <!-- Number badge bên dưới — chỉ hiện khi có hint -->
            <Transition name="tq-fade">
              <div
                v-if="showHints"
                class="pointer-events-none absolute -bottom-2 left-1/2 -translate-x-1/2 select-none rounded-2xl bg-white px-4 py-1 text-4xl font-black text-blue-700 shadow-sm sm:-bottom-3 sm:text-5xl"
              >
                {{ problem.a }}
              </div>
            </Transition>
          </div>

          <!-- Operator box -->
          <div class="relative pb-10 sm:pb-12">
            <div :class="opBoxClass">
              <span :class="opTextClass">
                {{ selectedOp ?? '?' }}
              </span>
            </div>
          </div>

          <!-- Right group -->
          <div class="relative pb-10 sm:pb-12">
            <div :class="groupBoxClass">
              <Transition name="tq-fade" mode="out-in">
                <div
                  v-if="showHints"
                  class="flex flex-wrap justify-center gap-1 px-2 py-2"
                >
                  <span
                    v-for="j in problem.b"
                    :key="'b' + j"
                    class="tq-pop-in"
                    :class="emojiSizeClass(problem.b)"
                    :style="{ animationDelay: j * 0.06 + 's' }"
                    >{{ problem.emoji }}</span
                  >
                </div>
                <div
                  v-else
                  class="flex min-h-[5rem] items-center justify-center px-2 py-2"
                >
                  <span class="text-6xl font-black text-blue-600 sm:text-7xl">{{
                    problem.b
                  }}</span>
                </div>
              </Transition>
            </div>
            <Transition name="tq-fade">
              <div
                v-if="showHints"
                class="pointer-events-none absolute -bottom-2 left-1/2 -translate-x-1/2 select-none rounded-2xl bg-white px-4 py-1 text-4xl font-black text-blue-700 shadow-sm sm:-bottom-3 sm:text-5xl"
              >
                {{ problem.b }}
              </div>
            </Transition>
          </div>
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

        <div class="grid grid-cols-3 gap-2">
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
  rndEmoji,
  useSpeech,
} from './utils';

const props = defineProps({
  showHints: { type: Boolean, default: true },
});

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const MAX_ROUNDS = 20;
const roundNo = ref(0);
const usedSignatures = new Set();

const problem = ref(null);
const feedback = ref(null);
const locked = ref(false);
const selectedOp = ref(null);
const wrongOp = ref(null);
const questionText = ref('');
let advanceTimer = null;
let correctAdvanceArm = null;

const OPS = ['<', '=', '>'];
const checkEnabled = computed(
  () => !locked.value && !feedback.value && selectedOp.value !== null
);

const groupBoxClass =
  'min-h-[6.25rem] rounded-2xl border-2 border-blue-200 bg-blue-50 p-2 transition-all';
const opBoxClass =
  'flex min-h-[6.25rem] w-20 items-center justify-center rounded-2xl border-2 border-dashed border-slate-300 bg-white p-2 sm:w-24';
const opTextClass = 'select-none text-5xl font-black text-blue-700 sm:text-6xl';

function emojiSizeClass(count) {
  // Match sizing logic from Matching mode
  if (count <= 3) return 'text-5xl sm:text-6xl';
  if (count <= 6) return 'text-4xl sm:text-5xl';
  return 'text-3xl sm:text-4xl';
}

function resetRound() {
  correctAdvanceArm?.cancel();
  correctAdvanceArm = null;
  feedback.value = null;
  locked.value = false;
  selectedOp.value = null;
  wrongOp.value = null;
  if (advanceTimer) {
    clearTimeout(advanceTimer);
    advanceTimer = null;
  }
}

function resetSession() {
  roundNo.value = 0;
  usedSignatures.clear();
}

function buildCompare() {
  resetRound();
  if (roundNo.value >= MAX_ROUNDS) {
    resetSession();
  }

  // Ensure unique questions in a 20-round session.
  // Signature includes (a,b,emoji) so the visual prompt won't repeat.
  let a, b, emoji, sig;
  for (let t = 0; t < 500; t++) {
    a = rnd(1, 9);
    b = rnd(1, 9);
    emoji = rndEmoji();
    sig = `${a}|${b}|${emoji}`;
    if (!usedSignatures.has(sig)) break;
  }
  usedSignatures.add(sig);
  roundNo.value++;

  const correctOp = a < b ? '<' : a > b ? '>' : '=';
  problem.value = { a, b, emoji, correctOp };

  // No question text (requested)
  questionText.value = '';
}

function speakQuestion() {
  speak('Choose the correct answer');
}

function onCorrect() {
  feedback.value = 'CORRECT';
  locked.value = true;
  emit('correct');
  burstQuantityConfetti();
  correctAdvanceArm?.cancel();
  correctAdvanceArm = armQuantityCorrectAdvance(speak, () => {
    feedback.value = null;
    emit('next');
    buildCompare();
  });
}

function pickOp(op) {
  if (locked.value) return;
  selectedOp.value = op;
  speakSign(op);
}

function speakSign(op) {
  // Teach pronunciation for the comparison signs
  if (op === '<') speak('less than');
  else if (op === '>') speak('greater than');
  else speak('equals');
}

function checkAnswer() {
  if (!checkEnabled.value) return;
  const op = selectedOp.value;

  if (op === problem.value.correctOp) {
    onCorrect();
    return;
  }

  wrongOp.value = op;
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
      buildCompare();
    }, remain);
  });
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
  resetSession();
  buildCompare();
});
</script>
