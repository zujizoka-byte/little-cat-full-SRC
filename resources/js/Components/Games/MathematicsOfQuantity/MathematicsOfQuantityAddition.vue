<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <!-- Emoji hint row -->
        <Transition name="tq-fade">
          <div
            v-if="showHints"
            class="grid grid-cols-[1fr_auto_1fr_auto_1fr] items-start gap-2 sm:gap-4"
          >
            <div class="flex flex-col items-center gap-2">
              <div
                class="w-full rounded-2xl border-2 border-blue-200 bg-blue-50 px-2 py-3"
              >
                <div
                  class="flex min-h-[4.5rem] flex-wrap content-center justify-center gap-1"
                >
                  <span
                    v-for="j in problem.num1"
                    :key="'a' + j"
                    class="tq-pop-in text-3xl sm:text-4xl"
                    :style="{ animationDelay: j * 0.05 + 's' }"
                    >{{ problem.emoji }}</span
                  >
                </div>
              </div>
            </div>

            <div
              class="self-start pt-6 text-center text-4xl font-black text-pink-500 sm:text-5xl"
            >
              +
            </div>

            <div class="flex flex-col items-center gap-2">
              <div
                class="w-full rounded-2xl border-2 border-blue-200 bg-blue-50 px-2 py-3"
              >
                <div
                  class="flex min-h-[4.5rem] flex-wrap content-center justify-center gap-1"
                >
                  <span
                    v-for="j in problem.num2"
                    :key="'b' + j"
                    class="tq-pop-in text-3xl sm:text-4xl"
                    :style="{ animationDelay: j * 0.05 + 's' }"
                    >{{ problem.emoji }}</span
                  >
                </div>
              </div>
            </div>

            <div
              class="self-start pt-6 text-center text-4xl font-black text-blue-300 sm:text-5xl"
            >
              =
            </div>

            <div class="flex flex-col items-center gap-2">
              <div
                class="w-full rounded-2xl border-2 border-orange-200 bg-orange-50 px-2 py-3"
              >
                <div
                  class="flex min-h-[4.5rem] flex-wrap content-center justify-center gap-1"
                >
                  <span
                    v-for="j in problem.result"
                    :key="'r' + j"
                    class="tq-pop-in text-3xl sm:text-4xl"
                    :style="{ animationDelay: j * 0.05 + 's' }"
                    >{{ problem.emoji }}</span
                  >
                </div>
              </div>
            </div>
          </div>
        </Transition>

        <!-- Equation row -->
        <div
          class="mt-4 grid grid-cols-[1fr_auto_1fr_auto_1fr] items-center gap-2 sm:gap-4"
        >
          <div class="flex justify-center">
            <span class="text-7xl font-black text-blue-700 sm:text-8xl">{{
              problem.num1
            }}</span>
          </div>
          <div
            class="text-center text-5xl font-black text-pink-500 sm:text-6xl"
          >
            +
          </div>
          <div class="flex justify-center">
            <span class="text-7xl font-black text-blue-700 sm:text-8xl">{{
              problem.num2
            }}</span>
          </div>
          <div
            class="text-center text-5xl font-black text-blue-300 sm:text-6xl"
          >
            =
          </div>
          <div class="flex justify-center">
            <div
              class="flex h-20 w-20 items-center justify-center rounded-2xl border-2 border-dashed border-orange-300 bg-orange-50 text-7xl font-black text-orange-500 shadow-sm sm:h-24 sm:w-24 sm:text-8xl"
            >
              {{ selected ?? '?' }}
            </div>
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

      <div
        v-if="!feedback"
        class="mt-10 grid w-full max-w-md grid-cols-6 gap-1 px-1 sm:max-w-lg sm:gap-1.5 sm:px-2 md:max-w-xl md:gap-2"
      >
        <button
          v-for="opt in ANSWER_OPTIONS"
          :key="opt"
          type="button"
          :class="optionBtnClass(opt)"
          @click="pickAnswer(opt)"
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
import { useAnswerSound } from '@/composables/useAnswerSound';
import {
  armQuantityCorrectAdvance,
  burstQuantityConfetti,
  rnd,
  rndEmoji,
  useSpeech,
} from './utils';

const props = defineProps({
  max: { type: Number, default: 5 },
  showHints: { type: Boolean, default: true },
});

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const problem = ref(null);
const feedback = ref(null);
const selected = ref(null);
const wrongSelected = ref(null);
const locked = ref(false);

const ANSWER_OPTIONS = computed(() => {
  if (!problem.value) return [];
  const correct = problem.value.result;
  const opts = new Set([correct]);
  let attempts = 0;
  while (opts.size < 6 && attempts < 300) {
    const candidate = rnd(
      Math.max(0, correct - 4),
      Math.min(props.max, correct + 4)
    );
    opts.add(candidate);
    attempts++;
  }
  // Fallback: điền thêm số tuần tự nếu range quá hẹp
  for (let i = 0; opts.size < 6 && i <= props.max; i++) opts.add(i);
  for (let i = props.max; opts.size < 6 && i >= 0; i--) opts.add(i);
  return [...opts].sort((a, b) => a - b);
});
const usedProblems = ref(new Set());
let advanceTimer = null;
let correctAdvanceArm = null;

const checkEnabled = computed(
  () => !locked.value && !feedback.value && selected.value !== null
);

function resetRound() {
  correctAdvanceArm?.cancel();
  correctAdvanceArm = null;
  feedback.value = null;
  selected.value = null;
  wrongSelected.value = null;
  locked.value = false;
  if (advanceTimer) {
    clearTimeout(advanceTimer);
    advanceTimer = null;
  }
}

function buildProblem() {
  resetRound();
  let num1, num2, result;
  let fingerprint;
  const maxAttempts = 100;
  let attempts = 0;

  do {
    num1 = rnd(0, props.max);
    num2 = rnd(0, props.max - num1);
    result = num1 + num2;
    fingerprint = `${num1}+${num2}`;

    // Skip meaningless operations (0 + 0) and duplicates
    if (num1 === 0 && num2 === 0) continue;
    if (usedProblems.value.has(fingerprint)) continue;

    // Found valid problem
    break;
  } while (++attempts < maxAttempts);

  // If we've seen all possible problems, reset to allow repeats
  if (attempts >= maxAttempts) {
    usedProblems.value.clear();
  }

  usedProblems.value.add(fingerprint);
  problem.value = {
    num1,
    num2,
    result,
    emoji: rndEmoji(),
  };
  setTimeout(() => speakQuestion(), 350);
}

function speakQuestion() {
  if (!problem.value) return;
  const p = problem.value;
  speak(`${p.num1} plus ${p.num2} equals what?`);
}

function pickAnswer(opt) {
  if (locked.value) return;
  selected.value = opt;
  wrongSelected.value = null;
  speak(String(opt));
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
    buildProblem();
  });
}

async function checkAnswer() {
  if (!checkEnabled.value) return;
  if (selected.value === problem.value.result) {
    onCorrect();
    return;
  }

  wrongSelected.value = selected.value;
  feedback.value = 'WRONG';
  locked.value = true;
  emit('wrong');
  const startedAt = performance.now();
  await Promise.race([
    playAnswerSoundAsync(false),
    new Promise(resolve => setTimeout(resolve, 720)),
  ]);
  const elapsed = performance.now() - startedAt;
  const remain = Math.max(0, 400 - elapsed);
  advanceTimer = setTimeout(() => {
    feedback.value = null;
    emit('next');
    buildProblem();
  }, remain);
}

function optionBtnClass(opt) {
  const base =
    'flex h-14 w-full min-w-0 max-w-full items-center justify-center rounded-[1.65rem] border-[6px] bg-white px-0.5 text-2xl font-black leading-none text-blue-800 shadow-lg transition-all hover:scale-[1.04] active:scale-95 sm:h-16 sm:rounded-[2rem] sm:text-3xl md:h-20 md:rounded-[2.25rem] md:text-4xl md:border-[7px]';
  if (wrongSelected.value === opt)
    return `${base} border-red-400 bg-red-50 text-red-700 tq-shake`;
  if (selected.value === opt) return `${base} border-yellow-400 bg-yellow-50`;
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
