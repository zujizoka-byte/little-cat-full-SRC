<template>
  <div
    v-if="!isPrintMode && problem"
    class="min-h-screen bg-sky-50 p-4 font-sans text-slate-800 sm:p-8"
  >
    <div class="mx-auto flex w-full max-w-2xl flex-col items-center">
      <header
        class="mb-8 flex w-full flex-col items-center justify-between gap-4 sm:flex-row"
      >
        <div class="flex items-center gap-3">
          <div
            class="rounded-2xl border-2 border-sky-200 bg-white p-3 shadow-sm"
          >
            <span class="text-2xl">⭐</span>
          </div>
          <div>
            <h1 class="text-2xl font-bold tracking-tight text-sky-900">
              Toán Tách Gộp
            </h1>
            <p class="text-sm font-medium text-sky-600">Bé học vui mỗi ngày!</p>
          </div>
        </div>

        <div
          class="flex items-center gap-4 rounded-full border-2 border-sky-100 bg-white px-6 py-3 shadow-sm"
        >
          <div class="flex flex-col items-center">
            <span
              class="text-[10px] font-bold uppercase tracking-wider text-slate-400"
              >Điểm số</span
            >
            <span class="text-xl font-black text-sky-600">{{ score }}</span>
          </div>
          <div class="h-8 w-px bg-sky-100" />
          <div class="flex flex-col items-center">
            <span
              class="text-[10px] font-bold uppercase tracking-wider text-slate-400"
              >Chuỗi</span
            >
            <span class="text-xl font-black text-orange-500"
              >{{ streak }} 🔥</span
            >
          </div>
        </div>

        <button
          type="button"
          class="rounded-full border-2 border-sky-100 bg-white px-4 py-3 font-bold text-sky-600 shadow-sm transition-colors hover:bg-sky-50"
          title="In bài tập"
          @click="generatePrintProblems"
        >
          🖨️ In
        </button>
      </header>

      <div class="mb-8 flex w-full flex-wrap justify-center gap-3">
        <div
          class="flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm"
        >
          <button
            v-for="d in difficulties"
            :key="d.value"
            type="button"
            class="rounded-lg px-4 py-2 text-sm font-bold transition-all"
            :class="
              difficulty === d.value
                ? 'bg-sky-500 text-white shadow-md'
                : 'text-slate-500 hover:bg-slate-50'
            "
            @click="difficulty = d.value"
          >
            {{ d.label }}
          </button>
        </div>

        <div
          class="flex rounded-xl border border-slate-200 bg-white p-1 shadow-sm"
        >
          <button
            type="button"
            class="rounded-lg px-4 py-2 text-sm font-bold transition-all"
            :class="
              mode === 'decompose'
                ? 'bg-orange-500 text-white shadow-md'
                : 'text-slate-500 hover:bg-slate-50'
            "
            @click="mode = 'decompose'"
          >
            Tách Số
          </button>
          <button
            type="button"
            class="rounded-lg px-4 py-2 text-sm font-bold transition-all"
            :class="
              mode === 'compose'
                ? 'bg-green-500 text-white shadow-md'
                : 'text-slate-500 hover:bg-slate-50'
            "
            @click="mode = 'compose'"
          >
            Gộp Số
          </button>
        </div>
      </div>

      <main class="flex w-full max-w-2xl flex-col items-center">
        <div ref="problemAreaRef" class="relative w-full py-4">
          <svg
            class="pointer-events-none absolute inset-0 z-0 h-full w-full overflow-visible"
          >
            <line
              v-for="(line, index) in triangleLines"
              :key="index"
              :x1="line.x1"
              :y1="line.y1"
              :x2="line.x2"
              :y2="line.y2"
              stroke="#cad5e2"
              stroke-linecap="round"
              stroke-width="3"
            />
          </svg>

          <div class="relative z-10 flex flex-col items-center gap-12">
            <div class="flex flex-col items-center">
              <div class="relative z-20 -mb-6">
                <div
                  ref="totalBoxRef"
                  class="flex h-16 w-16 items-center justify-center rounded-xl border-4 text-3xl font-black shadow-lg transition-all sm:h-20 sm:w-20 sm:text-4xl"
                  :class="
                    problem.missing === 'total'
                      ? 'border-yellow-400 bg-yellow-50 text-yellow-600'
                      : 'border-sky-400 bg-white text-sky-600'
                  "
                >
                  {{
                    problem.missing === 'total'
                      ? userInput || '?'
                      : problem.total
                  }}
                </div>
              </div>

              <div
                class="relative z-10 flex h-fit min-h-[128px] w-fit min-w-[256px] items-center justify-center rounded-2xl border-2 border-slate-300 bg-white p-4 shadow-sm transition-all duration-300 sm:min-h-[160px] sm:min-w-[320px]"
              >
                <div
                  class="fruit-wrap"
                  :class="maxWidthClass(problem.total, false)"
                >
                  <span
                    v-for="i in problem.total"
                    :key="`total-${i}`"
                    class="fruit-item"
                    :class="[fruitType.color, iconClass(problem.total, false)]"
                    :style="{ animationDelay: (i - 1) * 0.02 + 's' }"
                  >
                    {{ fruitType.emoji }}
                  </span>
                </div>
              </div>
            </div>

            <div class="flex w-full justify-center gap-8 sm:gap-16">
              <div class="flex flex-col items-center">
                <div
                  class="relative z-10 flex h-fit min-h-[128px] w-fit min-w-[128px] items-center justify-center rounded-2xl border-2 border-slate-300 bg-white p-3 shadow-sm transition-all duration-300 sm:min-h-[160px] sm:min-w-[160px]"
                >
                  <div
                    class="fruit-wrap"
                    :class="maxWidthClass(problem.part1, false)"
                  >
                    <span
                      v-for="i in problem.part1"
                      :key="`part1-${i}`"
                      class="fruit-item"
                      :class="[
                        fruitType.color,
                        iconClass(problem.part1, false),
                      ]"
                      :style="{ animationDelay: (i - 1) * 0.02 + 's' }"
                    >
                      {{ fruitType.emoji }}
                    </span>
                  </div>
                </div>
                <div class="relative z-20 -mt-6">
                  <div
                    ref="part1BoxRef"
                    class="flex h-14 w-14 items-center justify-center rounded-xl border-4 text-2xl font-black shadow-lg transition-all sm:h-[72px] sm:w-[72px] sm:text-3xl"
                    :class="
                      problem.missing === 'part1'
                        ? 'border-yellow-400 bg-yellow-50 text-yellow-600'
                        : 'border-orange-400 bg-white text-orange-600'
                    "
                  >
                    {{
                      problem.missing === 'part1'
                        ? userInput || '?'
                        : problem.part1
                    }}
                  </div>
                </div>
              </div>

              <div class="flex flex-col items-center">
                <div
                  class="relative z-10 flex h-fit min-h-[128px] w-fit min-w-[128px] items-center justify-center rounded-2xl border-2 border-slate-300 bg-white p-3 shadow-sm transition-all duration-300 sm:min-h-[160px] sm:min-w-[160px]"
                >
                  <div
                    class="fruit-wrap"
                    :class="maxWidthClass(problem.part2, false)"
                  >
                    <span
                      v-for="i in problem.part2"
                      :key="`part2-${i}`"
                      class="fruit-item"
                      :class="[
                        fruitType.color,
                        iconClass(problem.part2, false),
                      ]"
                      :style="{ animationDelay: (i - 1) * 0.02 + 's' }"
                    >
                      {{ fruitType.emoji }}
                    </span>
                  </div>
                </div>
                <div class="relative z-20 -mt-6">
                  <div
                    ref="part2BoxRef"
                    class="flex h-14 w-14 items-center justify-center rounded-xl border-4 text-2xl font-black shadow-lg transition-all sm:h-[72px] sm:w-[72px] sm:text-3xl"
                    :class="
                      problem.missing === 'part2'
                        ? 'border-yellow-400 bg-yellow-50 text-yellow-600'
                        : 'border-green-400 bg-white text-green-600'
                    "
                  >
                    {{
                      problem.missing === 'part2'
                        ? userInput || '?'
                        : problem.part2
                    }}
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="flex w-full max-w-sm flex-col gap-4">
          <div class="grid grid-cols-5 gap-2">
            <button
              v-for="num in numberButtons"
              :key="num"
              type="button"
              class="h-12 rounded-xl border-2 border-slate-200 bg-white text-xl font-bold shadow-sm transition-colors hover:border-sky-400 hover:text-sky-600"
              @click="handleNumberClick(num)"
            >
              {{ num }}
            </button>
          </div>

          <div class="flex gap-3">
            <button
              type="button"
              class="flex flex-1 items-center justify-center gap-2 rounded-2xl bg-slate-200 py-4 font-bold text-slate-600 transition-colors hover:bg-slate-300"
              @click="userInput = ''"
            >
              ⟳ Xóa
            </button>
            <button
              type="button"
              class="flex flex-[2] items-center justify-center gap-2 rounded-2xl py-4 font-bold text-white shadow-lg transition-all"
              :class="
                userInput === '' || feedback === 'correct'
                  ? 'cursor-not-allowed bg-slate-300'
                  : 'bg-sky-500 hover:bg-sky-600 active:scale-95'
              "
              :disabled="userInput === '' || feedback === 'correct'"
              @click="checkAnswer"
            >
              Kiểm tra <span>▶</span>
            </button>
          </div>
        </div>
      </main>

      <Transition name="pop">
        <div
          v-if="feedback"
          class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center"
        >
          <div
            class="flex flex-col items-center gap-4 rounded-3xl p-8 shadow-2xl"
            :class="feedback === 'correct' ? 'bg-green-500' : 'bg-red-500'"
          >
            <template v-if="feedback === 'correct'">
              <span class="text-7xl text-white">✅</span>
              <span class="text-3xl font-black text-white">Chính xác!</span>
            </template>
            <template v-else>
              <span class="text-7xl text-white">❌</span>
              <span class="text-3xl font-black text-white">Thử lại nhé!</span>
            </template>
          </div>
        </div>
      </Transition>

      <footer
        class="mt-12 max-w-lg text-center text-sm font-medium text-slate-400"
      >
        {{
          mode === 'decompose'
            ? 'Bé hãy tìm số còn thiếu để tách số ở trên thành hai số ở dưới nhé!'
            : 'Bé hãy gộp hai số ở dưới lại để tìm xem số ở trên là bao nhiêu nhé!'
        }}
      </footer>
    </div>
  </div>

  <div v-else-if="isPrintMode" class="min-h-screen bg-white p-2">
    <div class="print-container mx-auto">
      <div class="print-problems grid grid-cols-1 gap-3 md:grid-cols-2">
        <div
          v-for="(prob, idx) in printProblems"
          :key="idx"
          class="problem-card rounded-xl border border-slate-200 p-2"
        >
          <div class="problem-board relative mx-auto h-[250px] w-[250px]">
            <svg
              class="pointer-events-none absolute inset-0 z-0 h-full w-full"
              preserveAspectRatio="none"
              viewBox="0 0 250 250"
            >
              <line
                x1="125"
                y1="72"
                x2="80"
                y2="200"
                stroke="#cbd5e1"
                stroke-linecap="round"
                stroke-width="4"
              />
              <line
                x1="125"
                y1="72"
                x2="170"
                y2="200"
                stroke="#cbd5e1"
                stroke-linecap="round"
                stroke-width="4"
              />
            </svg>

            <div class="absolute left-1/2 top-1 z-20 -translate-x-1/2">
              <div
                class="flex h-12 w-12 items-center justify-center rounded-lg border text-xl font-black shadow-sm"
                :class="
                  prob.missing === 'total'
                    ? 'border-yellow-400 bg-yellow-50 text-yellow-600'
                    : 'border-sky-400 bg-white text-sky-600'
                "
              >
                {{ prob.missing === 'total' ? '?' : prob.total }}
              </div>
            </div>

            <div class="absolute left-1/2 top-8 z-10 -translate-x-1/2">
              <div
                class="flex h-[88px] w-[152px] items-center justify-center overflow-hidden rounded-xl border border-slate-300 bg-white p-2 shadow-sm"
              >
                <div
                  class="fruit-wrap"
                  :class="maxWidthClass(prob.total, true)"
                >
                  <span
                    v-for="i in prob.total"
                    :key="`ptotal-${idx}-${i}`"
                    class="fruit-item"
                    :class="[prob.fruit.color, iconClass(prob.total, true)]"
                    :style="{ animationDelay: (i - 1) * 0.02 + 's' }"
                  >
                    {{ prob.fruit.emoji }}
                  </span>
                </div>
              </div>
            </div>

            <div class="absolute left-[33px] top-[155px] z-10">
              <div
                class="flex h-[78px] w-[78px] items-center justify-center overflow-hidden rounded-xl border border-slate-300 bg-white p-2 shadow-sm"
              >
                <div
                  class="fruit-wrap"
                  :class="maxWidthClass(prob.part1, true)"
                >
                  <span
                    v-for="i in prob.part1"
                    :key="`pp1-${idx}-${i}`"
                    class="fruit-item"
                    :class="[prob.fruit.color, iconClass(prob.part1, true)]"
                    :style="{ animationDelay: (i - 1) * 0.02 + 's' }"
                  >
                    {{ prob.fruit.emoji }}
                  </span>
                </div>
              </div>
            </div>

            <div class="absolute left-[139px] top-[155px] z-10">
              <div
                class="flex h-[78px] w-[78px] items-center justify-center overflow-hidden rounded-xl border border-slate-300 bg-white p-2 shadow-sm"
              >
                <div
                  class="fruit-wrap"
                  :class="maxWidthClass(prob.part2, true)"
                >
                  <span
                    v-for="i in prob.part2"
                    :key="`pp2-${idx}-${i}`"
                    class="fruit-item"
                    :class="[prob.fruit.color, iconClass(prob.part2, true)]"
                    :style="{ animationDelay: (i - 1) * 0.02 + 's' }"
                  >
                    {{ prob.fruit.emoji }}
                  </span>
                </div>
              </div>
            </div>

            <div class="absolute left-[49px] top-[216px] z-20">
              <div
                class="flex h-10 w-10 items-center justify-center rounded-lg border text-lg font-black shadow-sm"
                :class="
                  prob.missing === 'part1'
                    ? 'border-yellow-400 bg-yellow-50 text-yellow-600'
                    : 'border-orange-400 bg-white text-orange-600'
                "
              >
                {{ prob.missing === 'part1' ? '?' : prob.part1 }}
              </div>
            </div>

            <div class="absolute left-[155px] top-[216px] z-20">
              <div
                class="flex h-10 w-10 items-center justify-center rounded-lg border text-lg font-black shadow-sm"
                :class="
                  prob.missing === 'part2'
                    ? 'border-yellow-400 bg-yellow-50 text-yellow-600'
                    : 'border-green-400 bg-white text-green-600'
                "
              >
                {{ prob.missing === 'part2' ? '?' : prob.part2 }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="fixed bottom-4 right-4 flex gap-2">
      <button
        type="button"
        class="rounded-lg bg-blue-500 px-6 py-3 font-bold text-white shadow-lg transition-colors hover:bg-blue-600"
        @click="onPrint"
      >
        🖨️ In
      </button>
      <button
        type="button"
        class="rounded-lg bg-slate-500 px-6 py-3 font-bold text-white shadow-lg transition-colors hover:bg-slate-600"
        @click="isPrintMode = false"
      >
        Quay lại
      </button>
    </div>
  </div>
</template>

<script setup>
import {
  computed,
  nextTick,
  onBeforeUnmount,
  onMounted,
  ref,
  watch,
} from 'vue';
import { useFireworks } from '@/composables/useFireworks';
import { useAnswerSound } from '@/composables/useAnswerSound';

const fruits = [
  { emoji: '🍎', color: 'text-red-500' },
  { emoji: '🍒', color: 'text-rose-500' },
  { emoji: '🍇', color: 'text-purple-500' },
  { emoji: '🍊', color: 'text-orange-500' },
  { emoji: '🍌', color: 'text-yellow-500' },
];

const difficulties = [
  { value: 'easy', label: 'Dễ (5)' },
  { value: 'medium', label: 'Vừa (10)' },
  { value: 'hard', label: 'Khó (20)' },
];

const mode = ref('decompose');
const difficulty = ref('easy');
const problem = ref(null);
const userInput = ref('');
const feedback = ref(null);
const score = ref(0);
const streak = ref(0);
const fruitType = ref(fruits[0]);
const isPrintMode = ref(false);
const printProblems = ref([]);
const problemAreaRef = ref(null);
const part1BoxRef = ref(null);
const part2BoxRef = ref(null);
const totalBoxRef = ref(null);
const triangleLines = ref([]);
let resizeObserver = null;
const fireworks = useFireworks();
const { playAnswerSound } = useAnswerSound();

const numberButtons = computed(() => {
  if (difficulty.value === 'easy') {
    return Array.from({ length: 10 }, (_, i) => i);
  }
  return Array.from({ length: 21 }, (_, i) => i);
});

const iconClass = (count, compact) => {
  if (compact) {
    return count > 10
      ? 'h-3 w-3 text-sm sm:h-4 sm:w-4'
      : 'h-4 w-4 text-base sm:h-5 sm:w-5';
  }
  return count > 10
    ? 'h-5 w-5 text-xl sm:h-6 sm:w-6'
    : 'h-6 w-6 text-2xl sm:h-8 sm:w-8';
};

const maxWidthClass = (count, compact) => {
  if (compact) {
    return count > 10 ? 'max-w-[88px]' : 'max-w-[76px]';
  }
  return count > 10 ? 'max-w-[200px]' : 'max-w-[150px]';
};

const generateProblem = () => {
  const max =
    difficulty.value === 'easy' ? 5 : difficulty.value === 'medium' ? 10 : 20;
  const total = Math.floor(Math.random() * (max - 2)) + 2;
  const part1 = Math.floor(Math.random() * (total - 1)) + 1;
  const part2 = total - part1;

  const missing =
    mode.value === 'compose'
      ? 'total'
      : Math.random() > 0.5
        ? 'part1'
        : 'part2';

  problem.value = { total, part1, part2, missing };
  userInput.value = '';
  feedback.value = null;
  fruitType.value = fruits[Math.floor(Math.random() * fruits.length)];
};

const generatePrintProblems = () => {
  const max =
    difficulty.value === 'easy' ? 5 : difficulty.value === 'medium' ? 10 : 20;
  const nextProblems = [];
  const problemSet = new Set();
  const problemsPerPage = 8;

  while (nextProblems.length < problemsPerPage) {
    const total = Math.floor(Math.random() * (max - 2)) + 2;
    const part1 = Math.floor(Math.random() * (total - 1)) + 1;
    const part2 = total - part1;
    const missing =
      mode.value === 'compose'
        ? 'total'
        : Math.random() > 0.5
          ? 'part1'
          : 'part2';

    const key = `${total}-${part1}-${part2}-${missing}`;
    if (!problemSet.has(key)) {
      problemSet.add(key);
      const fruit = fruits[Math.floor(Math.random() * fruits.length)];
      nextProblems.push({ total, part1, part2, missing, fruit });
    }
  }

  printProblems.value = nextProblems;
  isPrintMode.value = true;
};

const checkAnswer = () => {
  if (!problem.value) {
    return;
  }

  const answer = parseInt(userInput.value, 10);
  if (Number.isNaN(answer)) {
    return;
  }

  let isCorrect = false;
  if (problem.value.missing === 'total') {
    isCorrect = answer === problem.value.total;
  }
  if (problem.value.missing === 'part1') {
    isCorrect = answer === problem.value.part1;
  }
  if (problem.value.missing === 'part2') {
    isCorrect = answer === problem.value.part2;
  }

  if (isCorrect) {
    feedback.value = 'correct';
    score.value += 10;
    streak.value += 1;
    playAnswerSound(true);

    fireworks.burstAt(window.innerWidth / 2, window.innerHeight * 0.6, {
      particleCount: 100,
      spread: 70,
      colors: ['#FFD700', '#FFA500', '#FF4500'],
    });

    setTimeout(() => {
      generateProblem();
    }, 1500);

    return;
  }

  feedback.value = 'wrong';
  streak.value = 0;
  playAnswerSound(false);
  setTimeout(() => {
    feedback.value = null;
  }, 1000);
};

const handleNumberClick = num => {
  if (feedback.value === 'correct') {
    return;
  }
  userInput.value = String(num);
};

const updateTriangleLines = () => {
  const container = problemAreaRef.value;
  const part1Box = part1BoxRef.value;
  const part2Box = part2BoxRef.value;
  const totalBox = totalBoxRef.value;

  if (!container || !part1Box || !part2Box || !totalBox) {
    triangleLines.value = [];
    return;
  }

  const containerRect = container.getBoundingClientRect();
  const center = element => {
    const rect = element.getBoundingClientRect();
    return {
      x: rect.left - containerRect.left + rect.width / 2,
      y: rect.top - containerRect.top + rect.height / 2,
    };
  };

  const p1 = center(part1Box);
  const p2 = center(part2Box);
  const t = center(totalBox);

  triangleLines.value = [
    { x1: t.x, y1: t.y, x2: p1.x, y2: p1.y },
    { x1: t.x, y1: t.y, x2: p2.x, y2: p2.y },
  ];
};

const scheduleTriangleUpdate = () => {
  requestAnimationFrame(() => {
    updateTriangleLines();
  });
};

const onPrint = () => {
  if (typeof window !== 'undefined') {
    window.print();
  }
};

watch([mode, difficulty], () => {
  generateProblem();
});

watch([problem, userInput], () => {
  nextTick(() => {
    scheduleTriangleUpdate();
  });
});

onMounted(() => {
  generateProblem();

  window.addEventListener('resize', scheduleTriangleUpdate);
  resizeObserver = new ResizeObserver(() => {
    scheduleTriangleUpdate();
  });

  if (problemAreaRef.value) {
    resizeObserver.observe(problemAreaRef.value);
  }

  nextTick(() => {
    scheduleTriangleUpdate();
  });
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', scheduleTriangleUpdate);
  if (resizeObserver) {
    resizeObserver.disconnect();
    resizeObserver = null;
  }
});
</script>

<style scoped>
.fruit-wrap {
  display: flex;
  min-height: 60px;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  gap: 4px;
  padding: 8px;
  transition: all 0.3s;
}

.fruit-item {
  display: inline-flex;
  flex-shrink: 0;
  align-items: center;
  justify-content: center;
  animation: fruit-pop 0.25s ease-out both;
}

@keyframes fruit-pop {
  from {
    transform: scale(0);
  }
  to {
    transform: scale(1);
  }
}

.pop-enter-active,
.pop-leave-active {
  transition: all 0.2s ease;
}

.pop-enter-from,
.pop-leave-to {
  opacity: 0;
  transform: scale(0.5);
}

@media print {
  :global(body) {
    margin: 0;
    padding: 0;
    background: white;
  }

  .print-container {
    max-width: 100%;
    margin: 0;
    padding: 0;
  }

  .print-problems {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 0.45rem;
  }

  .problem-card {
    page-break-inside: avoid;
    break-inside: avoid;
  }

  .fixed {
    display: none !important;
  }

  @page {
    size: A4;
    margin: 0.6cm;
  }
}

@page {
  size: A4;
  margin: 0.6cm;
}
</style>
