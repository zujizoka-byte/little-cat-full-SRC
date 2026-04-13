<template>
  <div
    v-if="problem"
    class="min-h-screen bg-sky-50 px-4 py-2 font-sans text-slate-800 sm:px-8 sm:py-4"
  >
    <div class="mx-auto flex w-full max-w-2xl flex-col items-center">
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

        <div class="flex p-1">
          <label
            for="hint-toggle"
            class="flex cursor-pointer items-center gap-3 rounded-lg px-3 py-2"
          >
            <span class="text-sm font-bold text-slate-600">Có gợi ý</span>
            <input
              id="hint-toggle"
              v-model="showHintIcons"
              type="checkbox"
              class="peer sr-only"
            />
            <span
              class="relative h-7 w-12 rounded-full bg-slate-300 transition-colors peer-checked:bg-emerald-500"
            >
              <span
                class="absolute left-1 top-1 h-5 w-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"
              />
            </span>
          </label>
        </div>

        <div
          class="flex items-center gap-4 rounded-full border-2 border-sky-100 bg-white px-5 py-2 shadow-sm"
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
              >Lượt chơi</span
            >
            <span class="text-xl font-black text-orange-500">{{
              playCount
            }}</span>
          </div>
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
                  :class="
                    maxWidthClass(
                      visibleFruitCount('total', problem.total),
                      false
                    )
                  "
                >
                  <span
                    v-for="i in visibleFruitCount('total', problem.total)"
                    :key="`total-${i}`"
                    class="fruit-item"
                    :class="[
                      fruitType.color,
                      iconClass(
                        visibleFruitCount('total', problem.total),
                        false
                      ),
                    ]"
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
                    :class="
                      maxWidthClass(
                        visibleFruitCount('part1', problem.part1),
                        false
                      )
                    "
                  >
                    <span
                      v-for="i in visibleFruitCount('part1', problem.part1)"
                      :key="`part1-${i}`"
                      class="fruit-item"
                      :class="[
                        fruitType.color,
                        iconClass(
                          visibleFruitCount('part1', problem.part1),
                          false
                        ),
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
                    :class="
                      maxWidthClass(
                        visibleFruitCount('part2', problem.part2),
                        false
                      )
                    "
                  >
                    <span
                      v-for="i in visibleFruitCount('part2', problem.part2)"
                      :key="`part2-${i}`"
                      class="fruit-item"
                      :class="[
                        fruitType.color,
                        iconClass(
                          visibleFruitCount('part2', problem.part2),
                          false
                        ),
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
              <span class="text-3xl font-black text-white">Good Job!</span>
            </template>
            <template v-else>
              <span class="text-7xl text-white">❌</span>
              <span class="text-3xl font-black text-white">Try again!</span>
            </template>
          </div>
        </div>
      </Transition>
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
  { value: 'easy', label: 'Dễ' },
  { value: 'medium', label: 'Vừa' },
  { value: 'hard', label: 'Khó' },
  { value: 'expert', label: 'Siêu khó' },
];

const mode = ref('decompose');
const difficulty = ref('easy');
const problem = ref(null);
const userInput = ref('');
const feedback = ref(null);
const score = ref(0);
const playCount = ref(0);
const showHintIcons = ref(true);
const numberButtons = ref([]);
const fruitType = ref(fruits[0]);
const problemAreaRef = ref(null);
const part1BoxRef = ref(null);
const part2BoxRef = ref(null);
const totalBoxRef = ref(null);
const triangleLines = ref([]);
const HINT_ICON_STORAGE_KEY = 'addition-subtraction-show-hint-icons';
let resizeObserver = null;
const fireworks = useFireworks();
const { playAnswerSound } = useAnswerSound();

const visibleFruitCount = (target, count) => {
  if (showHintIcons.value) {
    return count;
  }

  if (problem.value?.missing === target) {
    return 0;
  }

  return count;
};

const getCorrectAnswer = p => {
  if (!p) {
    return 0;
  }

  if (p.missing === 'total') {
    return p.total;
  }
  if (p.missing === 'part1') {
    return p.part1;
  }

  return p.part2;
};

const buildNumberButtons = p => {
  const max =
    difficulty.value === 'easy'
      ? 9
      : difficulty.value === 'medium'
        ? 10
        : difficulty.value === 'hard'
          ? 20
          : 40;

  const answer = getCorrectAnswer(p);
  const values = new Set([answer]);

  // Fill up to 10 options while always keeping the correct answer.
  while (values.size < 10 && values.size < max + 1) {
    values.add(Math.floor(Math.random() * (max + 1)));
  }

  numberButtons.value = Array.from(values).sort(() => Math.random() - 0.5);
};

const iconClass = (count, compact) => {
  if (compact) {
    if (count > 20) return 'h-2 w-2 text-xs sm:h-3 sm:w-3';
    return count > 10
      ? 'h-3 w-3 text-sm sm:h-4 sm:w-4'
      : 'h-4 w-4 text-base sm:h-5 sm:w-5';
  }
  if (count > 20) return 'h-4 w-4 text-lg sm:h-5 sm:w-5';
  return count > 10
    ? 'h-5 w-5 text-xl sm:h-6 sm:w-6'
    : 'h-6 w-6 text-2xl sm:h-8 sm:w-8';
};

const maxWidthClass = (count, compact) => {
  if (compact) {
    if (count > 20) return 'max-w-[100px]';
    return count > 10 ? 'max-w-[88px]' : 'max-w-[76px]';
  }
  if (count > 20) return 'max-w-[280px]';
  return count > 10 ? 'max-w-[200px]' : 'max-w-[150px]';
};

const generateProblem = () => {
  let min, max;

  if (difficulty.value === 'easy') {
    min = 2;
    max = 5;
  } else if (difficulty.value === 'medium') {
    min = 5;
    max = 10;
  } else if (difficulty.value === 'hard') {
    min = 10;
    max = 20;
  } else {
    min = 20;
    max = 40;
  }

  const total = Math.floor(Math.random() * (max - min + 1)) + min;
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
  buildNumberButtons(problem.value);
};

const checkAnswer = () => {
  if (!problem.value) {
    return;
  }

  const answer = parseInt(userInput.value, 10);
  if (Number.isNaN(answer)) {
    return;
  }

  playCount.value += 1;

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

  // Gọi lại sau layout hoàn toàn ổn định
  setTimeout(() => {
    requestAnimationFrame(() => {
      updateTriangleLines();
    });
  }, 50);

  setTimeout(() => {
    requestAnimationFrame(() => {
      updateTriangleLines();
    });
  }, 100);
};

watch([mode, difficulty], () => {
  generateProblem();
});

watch(showHintIcons, value => {
  try {
    localStorage.setItem(HINT_ICON_STORAGE_KEY, value ? 'true' : 'false');
  } catch (error) {
    // Ignore localStorage failures and keep in-memory preference.
  }
});

watch([problem, userInput], () => {
  nextTick(() => {
    scheduleTriangleUpdate();
  });
});

onMounted(() => {
  try {
    const saved = localStorage.getItem(HINT_ICON_STORAGE_KEY);
    if (saved !== null) {
      showHintIcons.value = saved === 'true';
    }
  } catch (error) {
    // Ignore localStorage failures and fallback to default behavior.
  }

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
</style>
