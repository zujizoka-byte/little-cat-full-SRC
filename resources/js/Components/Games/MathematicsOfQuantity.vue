<template>
  <Transition name="tq-fade" mode="out-in">
    <!-- THEORY SCREEN — shown once for sequence mode -->
    <div
      v-if="showTheory"
      key="theory"
      class="w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-8 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8"
    >
      <h3 class="mb-1 text-center text-2xl font-black text-blue-700">
        🔢 Numbers 0 – 9
      </h3>
      <p class="mb-4 text-center text-xs font-bold text-slate-500">
        Numbers go in order — each one is 1 bigger than the last!
      </p>

      <!-- Number train 0–9 -->
      <div class="mb-4 flex flex-wrap justify-center gap-2">
        <div
          v-for="n in 10"
          :key="n - 1"
          class="flex flex-col items-center gap-0.5"
          :style="{ animationDelay: (n - 1) * 0.07 + 's' }"
        >
          <div
            :class="[
              'flex h-10 w-10 items-center justify-center rounded-xl text-lg font-black text-white shadow-md tq-train-pop transition-transform hover:-translate-y-1',
              CAR_BG[n - 1],
            ]"
          >
            {{ n - 1 }}
          </div>
          <span class="text-xs leading-none">{{ CAR_EMOJI[n - 1] }}</span>
          <div class="flex gap-1">
            <div class="h-1.5 w-1.5 rounded-full bg-slate-400" />
            <div class="h-1.5 w-1.5 rounded-full bg-slate-400" />
          </div>
        </div>
      </div>

      <!-- Concept cards -->
      <div class="mb-4 grid grid-cols-3 gap-2">
        <div
          class="rounded-2xl border-2 border-blue-200 bg-blue-50 p-2.5 text-center"
        >
          <div class="text-xl">🚂</div>
          <div
            class="mt-1 text-[0.65rem] font-black leading-tight text-blue-700"
          >
            Smallest<br />is <span class="text-pink-500">0</span>
          </div>
        </div>
        <div
          class="rounded-2xl border-2 border-sky-200 bg-sky-50 p-2.5 text-center"
        >
          <div class="text-xl">➡️</div>
          <div
            class="mt-1 text-[0.65rem] font-black leading-tight text-sky-700"
          >
            Left → Right<br /><span class="text-blue-500">gets bigger</span>
          </div>
        </div>
        <div
          class="rounded-2xl border-2 border-purple-200 bg-purple-50 p-2.5 text-center"
        >
          <div class="text-xl">🏁</div>
          <div
            class="mt-1 text-[0.65rem] font-black leading-tight text-purple-700"
          >
            Biggest<br />is <span class="text-purple-500">9</span>
          </div>
        </div>
      </div>

      <!-- Demo sequence -->
      <p class="mb-2 text-center text-xs font-black text-slate-600">
        🔍 Which number is hiding?
      </p>
      <div class="mb-2 flex flex-wrap items-center justify-center gap-1.5">
        <template v-for="(v, i) in [3, 4, '?', 6, 7]" :key="i">
          <span v-if="i > 0" class="text-sm font-black text-slate-300">→</span>
          <div
            :class="[
              'flex h-9 w-9 items-center justify-center rounded-xl text-base font-black',
              v === '?'
                ? 'animate-pulse border-2 border-dashed border-orange-400 bg-orange-50 text-orange-500'
                : CAR_BG[v] + ' text-white shadow-sm',
            ]"
          >
            {{ v }}
          </div>
        </template>
      </div>
      <p class="mb-4 text-center text-xs font-bold text-slate-500">
        After 4 comes
        <span class="font-black text-orange-500">5</span> — before 6 is also
        <span class="font-black text-orange-500">5</span>!
      </p>

      <div class="flex justify-center">
        <button
          type="button"
          class="rounded-full bg-gradient-to-b from-pink-400 to-pink-600 px-10 py-3 text-lg font-black text-white shadow-lg shadow-pink-600/30 transition-transform hover:scale-105 active:scale-95"
          @click="dismissTheory"
        >
          Let's Play! 🎯
        </button>
      </div>
    </div>

    <!-- GAME SCREEN -->
    <div
      v-else-if="problem"
      key="game"
      class="flex w-full flex-col items-center"
    >
      <!-- Main white card -->
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <!-- Question text (hidden for count/match — spoken dynamically) -->
        <p
          v-if="mode !== 'count' && mode !== 'match'"
          class="mb-5 text-center text-[1.05rem] font-black leading-snug text-blue-700 sm:text-xl"
        >
          {{ questionText }}
        </p>

        <!-- ── COUNT ── -->
        <template v-if="mode === 'count'">
          <div
            class="mb-5 flex min-h-[5rem] flex-wrap items-center justify-center gap-2 px-3 py-4"
          >
            <span
              v-for="i in problem.count"
              :key="i"
              class="tq-pop-in inline-block text-5xl sm:text-6xl"
              :style="{ animationDelay: i * 0.07 + 's' }"
            >
              {{ problem.emoji }}
            </span>
          </div>
        </template>

        <!-- ── MATCH ── -->
        <template v-else-if="mode === 'match'">
          <div class="flex items-stretch justify-between gap-0">
            <!-- LEFT: emoji blocks (vertical) -->
            <div class="flex w-5/12 flex-col gap-3">
              <button
                v-for="(block, bi) in problem.blocks"
                :key="'b' + bi"
                type="button"
                :class="matchBlockClass(bi)"
                @click="onMatchBlock(bi)"
              >
                <div class="flex flex-wrap justify-center gap-1 px-1 py-1">
                  <span
                    v-for="j in block.count"
                    :key="j"
                    :class="matchEmojiClass(block.count)"
                    >{{ block.emoji }}</span
                  >
                </div>
              </button>
            </div>

            <!-- MIDDLE: Konva connection lines -->
            <div ref="konvaContainer" class="relative flex-1">
              <Stage :config="konvaStageConfig">
                <Layer>
                  <Line
                    v-for="item in matchedLines"
                    :key="item.key"
                    :config="item.config"
                  />
                </Layer>
              </Stage>
            </div>

            <!-- RIGHT: number tokens (vertical) -->
            <div class="flex w-3/12 flex-col gap-3">
              <button
                v-for="(di, ti) in problem.numOrder"
                :key="'t' + ti"
                type="button"
                :class="matchTokenClass(di, ti)"
                @click="onMatchNum(di)"
              >
                <span class="text-4xl font-black sm:text-5xl">{{
                  problem.blocks[di].count
                }}</span>
              </button>
            </div>
          </div>
        </template>

        <!-- ── COMPARE ── -->
        <template v-else-if="mode === 'compare'">
          <div class="flex items-center gap-3">
            <button
              v-for="side in [0, 1]"
              :key="side"
              type="button"
              :class="compareCardClass(side)"
              @click="pickCompare(side)"
            >
              <div class="flex flex-wrap justify-center gap-1 py-1">
                <span
                  v-for="j in problem.cards[side].count"
                  :key="j"
                  class="tq-pop-in text-2xl sm:text-3xl"
                  :style="{ animationDelay: j * 0.06 + 's' }"
                  >{{ problem.cards[side].emoji }}</span
                >
              </div>
            </button>
            <div class="shrink-0 self-center text-lg font-black text-slate-300">
              VS
            </div>
          </div>
        </template>

        <!-- ── SORT ── -->
        <template v-else-if="mode === 'sort'">
          <!-- Target slots -->
          <div class="mb-1 grid grid-cols-3 gap-2">
            <div
              v-for="(slot, si) in problem.sorted"
              :key="'slot' + si"
              :class="sortSlotClass(si)"
              @click="onSlotClick(si)"
            >
              <template v-if="sortPlaced[si]">
                <div class="flex flex-wrap justify-center gap-0.5 px-1">
                  <span
                    v-for="j in sortPlaced[si].count"
                    :key="j"
                    class="text-lg sm:text-xl"
                    >{{ sortPlaced[si].emoji }}</span
                  >
                </div>
                <div class="mt-1 text-sm font-black text-green-600">
                  {{ sortPlaced[si].count }}
                </div>
              </template>
              <span v-else class="text-xl text-slate-300">{{
                si === 0 ? '①' : si === 1 ? '②' : '③'
              }}</span>
            </div>
          </div>
          <div
            class="mb-4 grid grid-cols-3 gap-2 px-1 text-center text-[0.6rem] font-black text-slate-400"
          >
            <span>Fewest</span><span></span><span>Most</span>
          </div>

          <!-- Source cards -->
          <div class="grid grid-cols-3 gap-2">
            <button
              v-for="(card, ci) in problem.shuffled"
              :key="'sc' + ci"
              type="button"
              :class="sortCardClass(ci)"
              @click="onSortCardClick(ci)"
            >
              <div
                class="flex min-h-[2rem] flex-wrap justify-center gap-0.5 px-1"
              >
                <span
                  v-for="j in card.count"
                  :key="j"
                  class="text-xl sm:text-2xl"
                  >{{ card.emoji }}</span
                >
              </div>
              <div class="mt-1 text-sm font-black text-blue-700">
                {{ card.count }}
              </div>
            </button>
          </div>
        </template>

        <!-- ── SEQUENCE ── -->
        <template v-else-if="mode === 'sequence'">
          <!-- Mini number line 0–9 -->
          <div
            class="mb-4 flex flex-wrap justify-center gap-1 rounded-xl border border-dashed border-slate-200 bg-slate-50 px-2 py-2"
          >
            <div v-for="n in 10" :key="n - 1" :class="seqMiniNumClass(n - 1)">
              {{ n - 1 }}
            </div>
          </div>

          <!-- Sequence with blank -->
          <div class="mb-5 flex flex-wrap items-center justify-center gap-2">
            <template v-for="(n, i) in problem.seq" :key="i">
              <span v-if="i > 0" class="text-base font-black text-slate-300"
                >→</span
              >
              <div :class="seqNumClass(n, i)">
                {{ i === problem.blankIdx ? '?' : n }}
              </div>
            </template>
          </div>

          <!-- 3 choices -->
          <div class="grid grid-cols-3 gap-3">
            <button
              v-for="(opt, idx) in problem.choices"
              :key="opt"
              type="button"
              :class="choiceBtnClass(opt, idx)"
              @click="pickSequence(opt)"
            >
              {{ opt }}
            </button>
          </div>
        </template>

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

      <!-- COUNT: options grid + speak + check -->
      <template v-if="mode === 'count' && !feedback">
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

      <!-- MATCH: speak + clear + check -->
      <template v-else-if="mode === 'match' && !feedback">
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
            :disabled="
              Object.keys(matchUserPairs).length === 0 && matchSelBlock === null
            "
            class="inline-flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white bg-slate-400 shadow-xl transition-transform hover:scale-110 active:scale-90 disabled:opacity-30 md:h-20 md:w-20"
            aria-label="Clear pairings"
            @click="clearMatch"
          >
            <svg
              class="h-7 w-7 text-white"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
          <button
            type="button"
            :disabled="!matchCheckEnabled"
            class="inline-flex h-16 min-w-[7.5rem] flex-1 items-center justify-center rounded-full bg-gradient-to-b from-green-400 to-green-600 px-6 text-xl font-black text-white shadow-[0_6px_0_rgb(22,101,52)] transition-all hover:brightness-105 active:translate-y-1 active:shadow-none disabled:cursor-not-allowed disabled:opacity-40 sm:h-[4.5rem] sm:text-2xl"
            @click="checkMatch"
          >
            CHECK!
          </button>
        </div>
      </template>

      <!-- Other modes: speak only -->
      <template v-else-if="mode !== 'count' && mode !== 'match'">
        <button
          type="button"
          class="mt-10 flex h-16 w-16 shrink-0 items-center justify-center rounded-full border-4 border-white bg-yellow-400 shadow-xl transition-transform hover:scale-110 active:scale-90 md:h-20 md:w-20"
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
      </template>
    </div>
  </Transition>
</template>

<script setup>
import {
  computed,
  nextTick,
  onBeforeUnmount,
  onMounted,
  reactive,
  ref,
} from 'vue';
import { Stage, Layer, Line } from 'vue-konva';

const props = defineProps({
  mode: {
    type: String,
    required: true,
    // 'count' | 'match' | 'compare' | 'sort' | 'sequence'
  },
});

const emit = defineEmits(['correct', 'wrong', 'next']);

// ── CONSTANTS ─────────────────────────────────────────────────────────────────

const EMOJI_SETS = [
  ['🐶', '🐱', '🐸', '🐰', '🦊', '🐼', '🐨', '🦁'],
  ['🍎', '🍊', '🍋', '🍇', '🍓', '🍒', '🍑', '🥝'],
  ['⭐', '🌟', '💫', '🌈', '❤️', '💛', '💙', '💜'],
  ['🚗', '🚕', '🚂', '✈️', '🚀', '🎈', '⛵', '🚁'],
  ['🌸', '🌺', '🌻', '🌼', '🌷', '🌹', '💐', '🍀'],
];

const CAR_BG = [
  'bg-pink-500',
  'bg-orange-500',
  'bg-yellow-500',
  'bg-green-500',
  'bg-teal-500',
  'bg-blue-500',
  'bg-purple-500',
  'bg-red-500',
  'bg-amber-600',
  'bg-violet-500',
];

const CAR_EMOJI = ['🐣', '🐥', '🐣', '🐰', '🦊', '🐸', '🐨', '🦁', '🐯', '🐻'];

const CHOICE_COLORS = [
  'bg-gradient-to-b from-pink-400 to-pink-600 shadow-pink-600/40',
  'bg-gradient-to-b from-teal-400 to-teal-600 shadow-teal-700/40',
  'bg-gradient-to-b from-purple-500 to-purple-700 shadow-purple-800/40',
];

const MATCH_PAIR = [
  {
    blockCls: 'border-pink-400 bg-pink-50',
    dotTopCls: 'bg-pink-400',
    tokenCls: 'bg-gradient-to-b from-pink-400 to-pink-600',
    dotBotCls: 'bg-white',
  },
  {
    blockCls: 'border-teal-400 bg-teal-50',
    dotTopCls: 'bg-teal-400',
    tokenCls: 'bg-gradient-to-b from-teal-400 to-teal-600',
    dotBotCls: 'bg-white',
  },
  {
    blockCls: 'border-purple-400 bg-purple-50',
    dotTopCls: 'bg-purple-400',
    tokenCls: 'bg-gradient-to-b from-purple-500 to-purple-700',
    dotBotCls: 'bg-white',
  },
];

const MATCH_LINE_COLORS = ['#f472b6', '#2dd4bf', '#a855f7'];

// ── KONVA (match mode connection lines) ───────────────────────────────────────
const MATCH_ROW_H = 96; // h-24
const MATCH_GAP = 12; // gap-3
const MATCH_STEP = MATCH_ROW_H + MATCH_GAP; // 108
const MATCH_CENTER_Y = bi => bi * MATCH_STEP + MATCH_ROW_H / 2; // 48, 156, 264
const MATCH_STAGE_H = 3 * MATCH_ROW_H + 2 * MATCH_GAP; // 312

const konvaContainer = ref(null);
const konvaWidth = ref(60);
let konvaResizeObserver = null;

const konvaStageConfig = computed(() => ({
  width: konvaWidth.value,
  height: MATCH_STAGE_H,
}));

function matchLineConfig(bi, block) {
  const w = konvaWidth.value;
  const y1 = MATCH_CENTER_Y(bi);
  const ti = problem.value?.numOrder.indexOf(bi) ?? 0;
  const y2 = MATCH_CENTER_Y(ti);
  return {
    points: [0, y1, w / 2, y1, w / 2, y2, w, y2],
    stroke: MATCH_LINE_COLORS[block.matchColor],
    strokeWidth: 3,
    lineCap: 'round',
    lineJoin: 'round',
    bezier: true,
  };
}

const matchedLines = computed(() => {
  if (!problem.value?.blocks) return [];
  const lines = [];
  const w = konvaWidth.value;

  // Tentative lines (solid) for user pairings not yet confirmed
  for (const [biStr, di] of Object.entries(matchUserPairs)) {
    const bi = Number(biStr);
    if (problem.value.blocks[bi]?.matched) continue;
    const ti = problem.value.numOrder.indexOf(di);
    if (ti < 0) continue;
    const y1 = MATCH_CENTER_Y(bi);
    const y2 = MATCH_CENTER_Y(ti);
    lines.push({
      key: `tent-${bi}`,
      config: {
        points: [0, y1, w / 2, y1, w / 2, y2, w, y2],
        stroke: MATCH_LINE_COLORS[bi % 3],
        strokeWidth: 3,
        lineCap: 'round',
        lineJoin: 'round',
        bezier: true,
      },
    });
  }

  // Confirmed lines (solid colored) for matched blocks
  problem.value.blocks.forEach((block, bi) => {
    if (block.matched) {
      lines.push({
        key: `conf-${bi}-${block.matchColor}`,
        config: matchLineConfig(bi, block),
      });
    }
  });

  return lines;
});

const TOKEN_STYLES = [
  {
    idle: 'bg-rose-50 border-rose-200 text-rose-500 shadow-rose-100 hover:border-rose-400 hover:bg-rose-100',
    sel: 'bg-rose-100 border-rose-400 text-rose-600 scale-110 shadow-rose-200',
    done: 'bg-rose-50 border-rose-200 text-rose-400',
  },
  {
    idle: 'bg-amber-50 border-amber-200 text-amber-500 shadow-amber-100 hover:border-amber-400 hover:bg-amber-100',
    sel: 'bg-amber-100 border-amber-400 text-amber-600 scale-110 shadow-amber-200',
    done: 'bg-amber-50 border-amber-200 text-amber-400',
  },
  {
    idle: 'bg-violet-50 border-violet-200 text-violet-500 shadow-violet-100 hover:border-violet-400 hover:bg-violet-100',
    sel: 'bg-violet-100 border-violet-400 text-violet-600 scale-110 shadow-violet-200',
    done: 'bg-violet-50 border-violet-200 text-violet-400',
  },
];

// ── STATE ─────────────────────────────────────────────────────────────────────

const showTheory = ref(props.mode === 'sequence');
const problem = ref(null);
const feedback = ref(null); // 'CORRECT' | null
const locked = ref(false);
// per-choice answer state for count/sequence
const answerState = reactive({});

// match mode
const matchSelBlock = ref(null); // block currently selected (waiting for number pick)
const matchUserPairs = reactive({}); // bi → di, tentative pairings before CHECK
const matchPairs = ref(0); // confirmed correct pairs so far
const matchWrongBlocks = ref([]); // block indices that were wrong in last CHECK
const matchWrongNums = ref([]); // number indices that were wrong in last CHECK

// compare mode
const compareWrongSide = ref(null);

// count mode
const countSelected = ref(null);

// sort mode
const sortSelected = ref(null);
const sortPlaced = ref({});
const sortShakeCard = ref(null);

let advanceTimer = null;

// ── HELPERS ───────────────────────────────────────────────────────────────────

const rnd = (a, b) => Math.floor(Math.random() * (b - a + 1)) + a;
const shuf = arr => arr.slice().sort(() => Math.random() - 0.5);

function rndEmoji() {
  const set = EMOJI_SETS[rnd(0, EMOJI_SETS.length - 1)];
  return set[rnd(0, set.length - 1)];
}

function genChoices3(ans, lo = 0, hi = 9) {
  const s = new Set([ans]);
  for (let t = 0; t < 80 && s.size < 3; t++) {
    let v = ans + (Math.random() < 0.5 ? 1 : -1) * rnd(1, 3);
    v = Math.max(lo, Math.min(hi, v));
    if (v !== ans) s.add(v);
  }
  while (s.size < 3) s.add(rnd(Math.max(lo, ans - 4), Math.min(hi, ans + 4)));
  return shuf([...s]).slice(0, 3);
}

function genChoices6(ans, lo = 1, hi = 9) {
  const s = new Set([ans]);
  for (let t = 0; t < 200 && s.size < 6; t++) {
    let v = rnd(lo, hi);
    s.add(v);
  }
  while (s.size < 6) s.add(rnd(lo, hi));
  return shuf([...s]).slice(0, 6);
}

// ── SOUND EFFECTS ─────────────────────────────────────────────────────────────

let audioCtx = null;

function getAudioCtx() {
  if (!audioCtx && typeof window !== 'undefined') {
    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
  }
  return audioCtx;
}

function playTone(freq, startDelay, duration, type = 'sine', vol = 0.28) {
  const ctx = getAudioCtx();
  if (!ctx) return;
  const osc = ctx.createOscillator();
  const gain = ctx.createGain();
  osc.connect(gain);
  gain.connect(ctx.destination);
  osc.type = type;
  osc.frequency.value = freq;
  const t = ctx.currentTime + startDelay;
  gain.gain.setValueAtTime(vol, t);
  gain.gain.exponentialRampToValueAtTime(0.001, t + duration);
  osc.start(t);
  osc.stop(t + duration + 0.01);
}

function soundCorrect() {
  // Cheerful ascending arpeggio
  playTone(523, 0, 0.12);
  playTone(659, 0.1, 0.12);
  playTone(784, 0.2, 0.18);
  playTone(1047, 0.32, 0.25);
}

function soundWrong() {
  // Gentle low buzz
  playTone(220, 0, 0.08, 'square', 0.15);
  playTone(185, 0.1, 0.15, 'square', 0.1);
}

// ── SPEECH ────────────────────────────────────────────────────────────────────

function speak(text) {
  if (typeof window === 'undefined' || !('speechSynthesis' in window)) return;
  window.speechSynthesis.cancel();
  const utt = new SpeechSynthesisUtterance(text);
  const voices = window.speechSynthesis.getVoices();
  const voice =
    voices.find(v => v.lang === 'en-US' && v.name.includes('Google')) ||
    voices.find(v => v.lang.startsWith('en-US')) ||
    voices.find(v => v.lang.startsWith('en'));
  if (voice) {
    utt.voice = voice;
    utt.lang = 'en-US';
  }
  utt.rate = 0.75;
  window.speechSynthesis.speak(utt);
}

const EMOJI_NAMES = {
  '🐶': 'dog',
  '🐱': 'cat',
  '🐸': 'frog',
  '🐰': 'bunny',
  '🦊': 'fox',
  '🐼': 'panda',
  '🐨': 'koala',
  '🦁': 'lion',
  '🍎': 'apple',
  '🍊': 'orange',
  '🍋': 'lemon',
  '🍇': 'grape',
  '🍓': 'strawberry',
  '🍒': 'cherry',
  '🍑': 'peach',
  '🥝': 'kiwi',
  '⭐': 'star',
  '🌟': 'star',
  '💫': 'star',
  '🌈': 'rainbow',
  '❤️': 'heart',
  '💛': 'heart',
  '💙': 'heart',
  '💜': 'heart',
  '🚗': 'car',
  '🚕': 'car',
  '🚂': 'train',
  '✈️': 'airplane',
  '🚀': 'rocket',
  '🎈': 'balloon',
  '⛵': 'boat',
  '🚁': 'helicopter',
  '🌸': 'flower',
  '🌺': 'flower',
  '🌻': 'sunflower',
  '🌼': 'flower',
  '🌷': 'tulip',
  '🌹': 'rose',
  '💐': 'flower',
  '🍀': 'clover',
};

function pluralize(word) {
  if (word.endsWith('y')) return word.slice(0, -1) + 'ies';
  if (word.endsWith('ch') || word.endsWith('x')) return word + 'es';
  return word + 's';
}

const QUESTION_TEXTS = {
  match: 'Match each group to its number! 🔗',
  sort: 'Sort from FEWEST to MOST! 🔄',
  sequence: 'Which number is missing? ❓',
};

function getQuestionText() {
  if (props.mode === 'count' && problem.value) {
    const name = EMOJI_NAMES[problem.value.emoji] ?? 'item';
    return `How many ${pluralize(name)} can you see?`;
  }
  if (props.mode === 'compare' && problem.value) {
    return problem.value.task === 'more'
      ? 'Which group has MORE? 🔢'
      : 'Which group has FEWER? 🔢';
  }
  return QUESTION_TEXTS[props.mode] ?? '';
}

const questionText = ref('');

function speakQuestion() {
  speak(questionText.value);
}

// ── PROBLEM BUILDERS ──────────────────────────────────────────────────────────

function resetRound() {
  feedback.value = null;
  locked.value = false;
  Object.keys(answerState).forEach(k => delete answerState[k]);
  matchSelBlock.value = null;
  Object.keys(matchUserPairs).forEach(k => delete matchUserPairs[k]);
  matchPairs.value = 0;
  matchWrongBlocks.value = [];
  matchWrongNums.value = [];
  compareWrongSide.value = null;
  countSelected.value = null;
  sortSelected.value = null;
  sortPlaced.value = {};
  sortShakeCard.value = null;
  if (advanceTimer) {
    clearTimeout(advanceTimer);
    advanceTimer = null;
  }
}

function buildProblem() {
  resetRound();
  switch (props.mode) {
    case 'count':
      buildCount();
      break;
    case 'match':
      buildMatch();
      break;
    case 'compare':
      buildCompare();
      break;
    case 'sort':
      buildSort();
      break;
    case 'sequence':
      buildSequence();
      break;
  }
  questionText.value = getQuestionText();
  setTimeout(() => speak(questionText.value), 500);
}

function buildCount() {
  const count = rnd(1, 9);
  problem.value = {
    count,
    emoji: rndEmoji(),
    choices: genChoices6(count, 1, 9),
  };
}

function buildMatch() {
  const counts = [];
  while (counts.length < 3) {
    const v = rnd(1, 9);
    if (!counts.includes(v)) counts.push(v);
  }
  const used = new Set();
  const blocks = counts.map(count => {
    let emoji;
    do {
      emoji = rndEmoji();
    } while (used.has(emoji));
    used.add(emoji);
    return { count, emoji, matched: false, matchColor: null };
  });
  problem.value = { blocks, numOrder: shuf([0, 1, 2]) };
}

function buildCompare() {
  let a = rnd(1, 8);
  let b = rnd(1, 8);
  while (a === b) b = rnd(1, 8);
  const em1 = rndEmoji();
  let em2;
  do {
    em2 = rndEmoji();
  } while (em2 === em1);
  const task = Math.random() < 0.5 ? 'more' : 'fewer';
  const correctSide = task === 'more' ? (a > b ? 0 : 1) : a < b ? 0 : 1;
  problem.value = {
    cards: [
      { count: a, emoji: em1 },
      { count: b, emoji: em2 },
    ],
    task,
    correctSide,
  };
}

function buildSort() {
  const counts = [];
  while (counts.length < 3) {
    const v = rnd(1, 8);
    if (!counts.includes(v)) counts.push(v);
  }
  const used = new Set();
  const items = counts.map(count => {
    let emoji;
    do {
      emoji = rndEmoji();
    } while (used.has(emoji));
    used.add(emoji);
    return { count, emoji, placed: false };
  });
  const sorted = [...items].sort((a, b) => a.count - b.count);
  problem.value = { sorted, shuffled: shuf(items.map(i => ({ ...i }))) };
}

function buildSequence() {
  const start = rnd(0, 6);
  const seq = [start, start + 1, start + 2, start + 3];
  const blankIdx = rnd(1, 2);
  const ans = seq[blankIdx];
  problem.value = { seq, blankIdx, ans, choices: genChoices3(ans, 0, 9) };
}

// ── ANSWER HANDLERS ───────────────────────────────────────────────────────────

function onCorrect() {
  soundCorrect();
  feedback.value = 'CORRECT';
  locked.value = true;
  emit('correct');
  advanceTimer = setTimeout(() => {
    feedback.value = null;
    emit('next');
    buildProblem();
  }, 1300);
}

// COUNT
function pickCount(opt) {
  if (locked.value) return;
  speak(String(opt));
  countSelected.value = opt;
}

function checkCount() {
  if (locked.value || countSelected.value === null) return;
  const opt = countSelected.value;
  if (opt === problem.value.count) {
    answerState[opt] = 'correct';
    onCorrect();
  } else {
    soundWrong();
    answerState[opt] = 'wrong';
    feedback.value = 'WRONG';
    locked.value = true;
    emit('wrong');
    advanceTimer = setTimeout(() => {
      feedback.value = null;
      emit('next');
      buildProblem();
    }, 1300);
  }
}

// MATCH
function onMatchBlock(bi) {
  if (locked.value || problem.value.blocks[bi].matched) return;
  matchSelBlock.value = matchSelBlock.value === bi ? null : bi;
}

function onMatchNum(di) {
  if (locked.value || problem.value.blocks[di].matched) return;
  const bi = matchSelBlock.value;

  if (bi !== null) {
    // Remove any existing pairing that uses this number slot
    for (const [k, v] of Object.entries(matchUserPairs)) {
      if (v === di) {
        delete matchUserPairs[k];
        break;
      }
    }
    matchUserPairs[bi] = di;
    matchSelBlock.value = null;
  } else {
    // No block selected — clicking a number that's already paired selects its block for re-pairing
    for (const [k, v] of Object.entries(matchUserPairs)) {
      if (v === di) {
        matchSelBlock.value = Number(k);
        return;
      }
    }
  }
}

function clearMatch() {
  Object.keys(matchUserPairs).forEach(k => delete matchUserPairs[k]);
  matchSelBlock.value = null;
}

const matchCheckEnabled = computed(
  () => !locked.value && Object.keys(matchUserPairs).length === 3
);

function checkMatch() {
  if (!matchCheckEnabled.value) return;

  const entries = Object.entries(matchUserPairs).map(([k, v]) => [
    Number(k),
    v,
  ]);
  const allCorrect = entries.every(([bi, di]) => bi === di);

  if (allCorrect) {
    entries.forEach(([bi]) => {
      problem.value.blocks[bi].matched = true;
      problem.value.blocks[bi].matchColor = matchPairs.value % 3;
      matchPairs.value++;
    });
    onCorrect();
  } else {
    const wrongBis = entries.filter(([bi, di]) => bi !== di).map(([bi]) => bi);
    const wrongDis = entries
      .filter(([bi, di]) => bi !== di)
      .map(([, di]) => di);
    matchWrongBlocks.value = wrongBis;
    matchWrongNums.value = wrongDis;
    soundWrong();
    feedback.value = 'WRONG';
    locked.value = true;
    emit('wrong');
    advanceTimer = setTimeout(() => {
      feedback.value = null;
      emit('next');
      buildProblem();
    }, 1300);
  }
}

// COMPARE
function pickCompare(side) {
  if (locked.value) return;
  if (side === problem.value.correctSide) {
    onCorrect();
  } else {
    soundWrong();
    compareWrongSide.value = side;
    locked.value = true;
    emit('wrong');
    advanceTimer = setTimeout(() => {
      compareWrongSide.value = null;
      locked.value = false;
    }, 700);
  }
}

// SORT — tap-to-select card, tap-slot-to-place
function onSortCardClick(ci) {
  if (locked.value || problem.value.shuffled[ci].placed) return;
  sortSelected.value = sortSelected.value === ci ? null : ci;
}

function onSlotClick(si) {
  if (locked.value || sortPlaced.value[si] !== undefined) return;
  if (sortSelected.value === null) return;

  const card = problem.value.shuffled[sortSelected.value];
  const expected = problem.value.sorted[si].count;

  if (card.count === expected) {
    sortPlaced.value = { ...sortPlaced.value, [si]: card };
    problem.value.shuffled[sortSelected.value].placed = true;
    sortSelected.value = null;

    if (Object.keys(sortPlaced.value).length === 3) {
      onCorrect();
    }
  } else {
    sortShakeCard.value = sortSelected.value;
    sortSelected.value = null;
    emit('wrong');
    setTimeout(() => {
      sortShakeCard.value = null;
    }, 500);
  }
}

// SEQUENCE
function pickSequence(opt) {
  if (locked.value) return;
  speak(String(opt));
  if (opt === problem.value.ans) {
    answerState[opt] = 'correct';
    onCorrect();
  } else {
    soundWrong();
    answerState[opt] = 'wrong';
    locked.value = true;
    emit('wrong');
    advanceTimer = setTimeout(() => {
      delete answerState[opt];
      locked.value = false;
    }, 700);
  }
}

// THEORY
function dismissTheory() {
  showTheory.value = false;
  buildProblem();
}

// ── CSS CLASS HELPERS ─────────────────────────────────────────────────────────

function choiceBtnClass(opt, idx) {
  const base =
    'rounded-2xl py-4 text-3xl font-black text-white shadow-lg transition-all active:scale-95 sm:py-5';
  if (answerState[opt] === 'correct')
    return `${base} bg-gradient-to-b from-green-400 to-green-600 shadow-green-700/40 scale-105`;
  if (answerState[opt] === 'wrong')
    return `${base} bg-gradient-to-b from-red-400 to-red-600 shadow-red-700/40 tq-shake`;
  if (locked.value)
    return `${base} ${CHOICE_COLORS[idx]} opacity-60 pointer-events-none`;
  return `${base} ${CHOICE_COLORS[idx]} hover:scale-105`;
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

function matchEmojiClass(count) {
  if (count <= 3) return 'text-4xl sm:text-5xl';
  if (count <= 6) return 'text-3xl sm:text-4xl';
  return 'text-2xl sm:text-3xl';
}

function matchBlockClass(bi) {
  const base =
    'flex h-24 flex-col items-center justify-center rounded-2xl border-2 px-2 transition-all';
  const block = problem.value?.blocks[bi];
  if (!block) return `${base} border-blue-200 bg-blue-50`;
  if (block.matched)
    return `${base} ${MATCH_PAIR[block.matchColor].blockCls} pointer-events-none`;
  if (matchWrongBlocks.value.includes(bi))
    return `${base} border-red-400 bg-red-50 tq-shake`;
  if (matchSelBlock.value === bi)
    return `${base} border-orange-400 bg-orange-50 scale-105 shadow-md`;
  if (matchUserPairs[bi] !== undefined)
    return `${base} border-blue-300 bg-blue-50 shadow-sm`;
  return `${base} border-blue-200 bg-blue-50 hover:border-blue-400 hover:scale-105`;
}

function matchTokenClass(di, ti) {
  const base =
    'flex h-24 items-center justify-center rounded-3xl border-[3px] shadow-md transition-all';
  const s = TOKEN_STYLES[ti % 3];
  const block = problem.value?.blocks[di];
  if (!block) return `${base} ${s.idle}`;
  if (block.matched) return `${base} ${s.done} opacity-60 pointer-events-none`;
  if (matchWrongNums.value.includes(di))
    return `${base} bg-red-50 border-red-300 text-red-500 tq-shake`;
  const isPaired = Object.values(matchUserPairs).includes(di);
  if (isPaired) return `${base} ${s.sel}`;
  return `${base} ${s.idle} hover:scale-105`;
}

function compareCardClass(side) {
  const base =
    'flex-1 max-w-[44%] flex flex-col items-center justify-center rounded-2xl border-2 p-3 min-h-[6rem] transition-all';
  if (compareWrongSide.value === side)
    return `${base} border-red-400 bg-red-50 tq-shake`;
  if (feedback.value === 'CORRECT' && side === problem.value?.correctSide)
    return `${base} border-green-400 bg-green-50 scale-105`;
  if (locked.value)
    return `${base} border-blue-200 bg-blue-50 pointer-events-none`;
  return `${base} border-blue-200 bg-blue-50 hover:border-blue-400 hover:scale-105 cursor-pointer`;
}

function sortSlotClass(si) {
  const base =
    'min-h-[5.5rem] rounded-2xl border-2 border-dashed flex flex-col items-center justify-center transition-all cursor-pointer';
  if (sortPlaced.value[si]) return `${base} border-green-400 bg-green-50`;
  return `${base} border-purple-200 bg-purple-50/50 hover:border-purple-400`;
}

function sortCardClass(ci) {
  const base =
    'flex flex-col items-center rounded-2xl border-2 px-2 py-2.5 transition-all';
  const card = problem.value?.shuffled[ci];
  if (!card) return `${base} border-blue-200 bg-blue-50`;
  if (card.placed)
    return `${base} border-slate-200 bg-slate-50 opacity-30 pointer-events-none`;
  if (sortShakeCard.value === ci)
    return `${base} border-red-400 bg-red-50 tq-shake`;
  if (sortSelected.value === ci)
    return `${base} border-orange-400 bg-orange-50 scale-105 shadow-md`;
  return `${base} border-blue-200 bg-blue-50 hover:border-blue-400 hover:scale-105 cursor-pointer`;
}

function seqMiniNumClass(n) {
  const base =
    'flex h-7 w-7 items-center justify-center rounded-lg text-sm font-black transition-all';
  if (!problem.value) return `${base} bg-slate-100 text-slate-300`;
  const { seq, ans } = problem.value;
  if (n === ans)
    return `${base} border border-dashed border-orange-400 bg-orange-50 text-orange-500`;
  if (seq.includes(n))
    return `${base} ${CAR_BG[n]} text-white scale-110 shadow-sm`;
  return `${base} bg-slate-100 text-slate-300`;
}

function seqNumClass(n, i) {
  const base =
    'flex h-12 w-12 items-center justify-center rounded-xl text-xl font-black sm:h-14 sm:w-14 sm:text-2xl';
  if (i === problem.value?.blankIdx)
    return `${base} animate-pulse border-2 border-dashed border-orange-400 bg-orange-50 text-orange-400`;
  return `${base} ${CAR_BG[n]} text-white shadow-md`;
}

// ── LIFECYCLE ─────────────────────────────────────────────────────────────────

onMounted(() => {
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  if (props.mode !== 'sequence') {
    buildProblem();
  }
  nextTick(() => {
    if (konvaContainer.value) {
      konvaWidth.value = konvaContainer.value.offsetWidth;
      konvaResizeObserver = new ResizeObserver(entries => {
        konvaWidth.value = entries[0]?.contentRect.width ?? konvaWidth.value;
      });
      konvaResizeObserver.observe(konvaContainer.value);
    }
  });
});

onBeforeUnmount(() => {
  if (advanceTimer) clearTimeout(advanceTimer);
  if (konvaResizeObserver) konvaResizeObserver.disconnect();
  if (audioCtx) {
    audioCtx.close();
    audioCtx = null;
  }
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.cancel();
  }
});
</script>

<style scoped>
@keyframes tq-shake {
  0%,
  100% {
    transform: translateX(0);
  }
  20% {
    transform: translateX(-8px);
  }
  40% {
    transform: translateX(8px);
  }
  60% {
    transform: translateX(-5px);
  }
  80% {
    transform: translateX(5px);
  }
}

.tq-shake {
  animation: tq-shake 0.42s ease both;
}

@keyframes tq-pop-in {
  from {
    opacity: 0;
    transform: scale(0.4) rotate(-15deg);
  }
  to {
    opacity: 1;
    transform: scale(1) rotate(0);
  }
}

.tq-pop-in {
  animation: tq-pop-in 0.38s cubic-bezier(0.36, 1.6, 0.4, 1) both;
}

@keyframes tq-train-pop {
  from {
    opacity: 0;
    transform: translateY(20px) scale(0.5);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

.tq-train-pop {
  animation: tq-train-pop 0.45s cubic-bezier(0.36, 1.6, 0.4, 1) both;
}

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
