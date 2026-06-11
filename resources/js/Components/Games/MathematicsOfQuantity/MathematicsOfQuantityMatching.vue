<template>
  <Transition name="tq-fade" mode="out-in">
    <div v-if="problem" key="game" class="flex w-full flex-col items-center">
      <div
        class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
      >
        <div class="flex items-stretch justify-between gap-0">
          <div class="flex w-5/12 flex-col" :style="{ gap: MATCH_GAP_PX }">
            <button
              v-for="(block, bi) in problem.blocks"
              :key="'b' + bi"
              type="button"
              :class="matchBlockClass(bi)"
              :style="{ height: MATCH_ROW_H_PX }"
              @click="onMatchBlock(bi)"
            >
              <div
                class="tq-emoji-wrap flex flex-wrap justify-center gap-1 px-1 py-1"
              >
                <span
                  v-for="j in block.count"
                  :key="j"
                  :data-count="block.count"
                  class="tq-match-emoji"
                  :class="matchEmojiClass(block.count)"
                  >{{ block.emoji }}</span
                >
              </div>
            </button>
          </div>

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

          <div class="flex w-3/12 flex-col" :style="{ gap: MATCH_GAP_PX }">
            <button
              v-for="(di, ti) in problem.numOrder"
              :key="'t' + ti"
              type="button"
              :class="matchTokenClass(di, ti)"
              :style="{ height: MATCH_ROW_H_PX }"
              @click="onMatchNum(di)"
            >
              <span class="text-4xl font-black sm:text-5xl">{{
                problem.blocks[di].count
              }}</span>
            </button>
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

      <template v-if="!feedback">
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
              Object.keys(matchUserPairs).length === 0 &&
              matchSelBlock === null &&
              matchSelNum === null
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
import { useAnswerSound } from '@/composables/useAnswerSound';
import {
  armQuantityCorrectAdvance,
  burstQuantityConfetti,
  EMOJI_SETS,
  rnd,
  shuf,
  useSpeech,
} from './utils';

const emit = defineEmits(['correct', 'wrong', 'next']);

const { playAnswerSoundAsync } = useAnswerSound();
const { speak } = useSpeech();

const questionText = ref('Match each group to its number! 🔗');
function speakQuestion() {
  speak(questionText.value);
}

// Keep DOM layout and Konva geometry in sync to avoid "jumping" feeling.
// These values control the vertical spacing between rows.
const MATCH_ROW_H = 112;
const MATCH_GAP = 18;
const MATCH_ROW_H_PX = `${MATCH_ROW_H}px`;
const MATCH_GAP_PX = `${MATCH_GAP}px`;
const MATCH_STEP = MATCH_ROW_H + MATCH_GAP;
const MATCH_CENTER_Y = bi => bi * MATCH_STEP + MATCH_ROW_H / 2;
const MATCH_STAGE_H = 3 * MATCH_ROW_H + 2 * MATCH_GAP;

const konvaContainer = ref(null);
const konvaWidth = ref(60);
let konvaResizeObserver = null;

const konvaStageConfig = computed(() => ({
  width: konvaWidth.value,
  height: MATCH_STAGE_H,
}));

const MATCH_LINE_COLORS = ['#f472b6', '#2dd4bf', '#a855f7'];

const problem = ref(null);
const feedback = ref(null);
const locked = ref(false);

const matchSelBlock = ref(null);
const matchSelNum = ref(null);
const matchUserPairs = reactive({});
const matchPairs = ref(0);
const matchWrongBlocks = ref([]);
const matchWrongNums = ref([]);

let advanceTimer = null;
let correctAdvanceArm = null;

const MAX_ROUNDS = 20;
const roundNo = ref(0);
let emojiDeck = [];

function resetSession() {
  roundNo.value = 0;
  emojiDeck = shuf([...new Set(EMOJI_SETS.flat())]);
}

function drawEmojis(n) {
  while (emojiDeck.length < n) {
    // Refill only if ever needed; with our pool size this shouldn't happen
    emojiDeck = shuf([...new Set(EMOJI_SETS.flat())]).concat(emojiDeck);
  }
  return emojiDeck.splice(0, n);
}

function resetRound() {
  correctAdvanceArm?.cancel();
  correctAdvanceArm = null;
  feedback.value = null;
  locked.value = false;
  matchSelBlock.value = null;
  matchSelNum.value = null;
  Object.keys(matchUserPairs).forEach(k => delete matchUserPairs[k]);
  matchPairs.value = 0;
  matchWrongBlocks.value = [];
  matchWrongNums.value = [];
  if (advanceTimer) {
    clearTimeout(advanceTimer);
    advanceTimer = null;
  }
}

function buildMatch() {
  if (roundNo.value >= MAX_ROUNDS) {
    resetSession();
  }
  roundNo.value++;
  resetRound();
  const counts = [];
  while (counts.length < 3) {
    const v = rnd(1, 9);
    if (!counts.includes(v)) counts.push(v);
  }
  const roundEmojis = drawEmojis(3);
  const blocks = counts.map(count => {
    const emoji = roundEmojis.pop();
    return { count, emoji, matched: false, matchColor: null };
  });
  problem.value = { blocks, numOrder: shuf([0, 1, 2]) };
  setTimeout(() => speak(questionText.value), 500);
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
    buildMatch();
  });
}

function onMatchBlock(bi) {
  if (locked.value || problem.value.blocks[bi].matched) return;

  if (matchSelBlock.value === bi) {
    matchSelBlock.value = null;
    return;
  }

  // Số đang được chọn → tạo cặp ngay
  if (matchSelNum.value !== null) {
    const di = matchSelNum.value;
    const keys = Object.entries(matchUserPairs)
      .filter(([k, v]) => Number(k) === bi || v === di)
      .map(([k]) => k);
    keys.forEach(k => delete matchUserPairs[k]);
    matchUserPairs[bi] = di;
    matchSelNum.value = null;
    return;
  }

  matchSelBlock.value = bi;
}

function onMatchNum(di) {
  if (locked.value || problem.value.blocks[di].matched) return;

  if (matchSelNum.value === di) {
    matchSelNum.value = null;
    return;
  }

  // Hình đang được chọn → tạo cặp ngay
  if (matchSelBlock.value !== null) {
    const bi = matchSelBlock.value;
    const keys = Object.entries(matchUserPairs)
      .filter(([k, v]) => Number(k) === bi || v === di)
      .map(([k]) => k);
    keys.forEach(k => delete matchUserPairs[k]);
    matchUserPairs[bi] = di;
    matchSelBlock.value = null;
    return;
  }

  matchSelNum.value = di;
}

function clearMatch() {
  Object.keys(matchUserPairs).forEach(k => delete matchUserPairs[k]);
  matchSelBlock.value = null;
  matchSelNum.value = null;
}

const matchCheckEnabled = computed(
  () => !locked.value && Object.keys(matchUserPairs).length === 3
);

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
        buildMatch();
      }, remain);
    });
  }
}

function matchEmojiClass(count) {
  if (count <= 3) return 'text-5xl sm:text-6xl';
  if (count <= 6) return 'text-4xl sm:text-5xl';
  return 'text-3xl sm:text-4xl';
}

function matchBlockClass(bi) {
  const base =
    'flex flex-col items-center justify-center rounded-2xl border-2 px-2 transition-all';
  const block = problem.value?.blocks[bi];
  if (!block) return `${base} border-blue-200 bg-blue-50`;
  if (block.matched)
    return `${base} border-slate-200 bg-slate-50 opacity-60 pointer-events-none`;
  if (matchWrongBlocks.value.includes(bi))
    return `${base} border-red-400 bg-red-50 tq-shake`;
  if (matchSelBlock.value === bi)
    return `${base} border-orange-400 bg-orange-50 scale-105 shadow-md`;
  if (matchUserPairs[bi] !== undefined)
    return `${base} border-blue-300 bg-blue-50 shadow-sm`;
  return `${base} border-blue-200 bg-blue-50 hover:border-blue-400 hover:scale-105`;
}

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

function matchTokenClass(di, ti) {
  const base =
    'flex items-center justify-center rounded-3xl border-[3px] shadow-md transition-all';
  const s = TOKEN_STYLES[ti % 3];
  const block = problem.value?.blocks[di];
  if (!block) return `${base} ${s.idle}`;
  if (block.matched) return `${base} ${s.done} opacity-60 pointer-events-none`;
  if (matchWrongNums.value.includes(di))
    return `${base} bg-red-50 border-red-300 text-red-500 tq-shake`;
  if (matchSelNum.value === di) return `${base} ${s.sel}`;
  const isPaired = Object.values(matchUserPairs).includes(di);
  if (isPaired) return `${base} ${s.sel}`;
  return `${base} ${s.idle} hover:scale-105`;
}

onMounted(() => {
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  resetSession();
  buildMatch();
  nextTick(() => {
    if (konvaContainer.value) {
      konvaWidth.value = konvaContainer.value.offsetWidth;
      if (typeof ResizeObserver !== 'undefined') {
        konvaResizeObserver = new ResizeObserver(entries => {
          konvaWidth.value = entries[0]?.contentRect.width ?? konvaWidth.value;
        });
        konvaResizeObserver.observe(konvaContainer.value);
      }
    }
  });
});

onBeforeUnmount(() => {
  if (advanceTimer) clearTimeout(advanceTimer);
  if (konvaResizeObserver) konvaResizeObserver.disconnect();
});
</script>

<style scoped>
.tq-match-emoji {
  line-height: 1;
}

@media (max-width: 639.98px) {
  /* Mobile only: force a compact 3-column emoji layout to avoid overflow. */
  .tq-emoji-wrap {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.2rem;
    width: 100%;
    align-items: center;
    justify-items: center;
    overflow: hidden;
  }

  .tq-match-emoji {
    font-size: 1.55rem !important;
  }

  .tq-match-emoji[data-count='1'],
  .tq-match-emoji[data-count='2'],
  .tq-match-emoji[data-count='3'] {
    font-size: 2rem !important;
  }

  .tq-match-emoji[data-count='4'],
  .tq-match-emoji[data-count='5'],
  .tq-match-emoji[data-count='6'] {
    font-size: 1.75rem !important;
  }
}
</style>
