<template>
  <div class="mp-demo" aria-hidden="true">
    <div class="mp-play">
      <!-- Word problem (reading comprehension) -->
      <div v-if="demo.story" class="mp-reading">
        <p class="mp-reading-story">{{ demo.story }}</p>
        <div v-if="demo.keypad?.length" class="mp-keypad-grid">
          <span v-for="(n, i) in demo.keypad" :key="i" class="mp-keypad-cell">{{
            n
          }}</span>
        </div>
        <div v-if="demo.choices?.length" class="mp-reading-choices">
          <span v-for="c in demo.choices" :key="c" class="mp-reading-choice">{{
            c
          }}</span>
        </div>
      </div>

      <!-- Visual hint row (emoji / objects) -->
      <div v-else-if="demo.vis" class="mh">
        <template v-for="(part, i) in demo.vis" :key="i">
          <div v-if="part.box" class="mhb" :class="part.boxClass">
            {{ part.box }}
          </div>
          <span v-else-if="part.op" :class="part.eq ? 'mheq' : 'mhop'">{{
            part.op
          }}</span>
        </template>
      </div>

      <!-- Short reading line only when needed -->
      <p v-if="demo.line && !demo.story" class="mp-line">{{ demo.line }}</p>

      <!-- Main equation — numbers prominent -->
      <div v-if="demo.eq?.length && !demo.story" class="me">
        <template v-for="(token, i) in demo.eq" :key="i">
          <div v-if="token === '?'" class="mblank">?</div>
          <span
            v-else-if="
              token === '+' || token === '−' || token === '×' || token === '÷'
            "
            class="mop2"
            >{{ token }}</span
          >
          <span
            v-else-if="token === '=' || token === '>' || token === '<'"
            class="meq2"
            >{{ token }}</span
          >
          <span v-else class="mn" :class="demo.eqTone?.[i]">{{ token }}</span>
        </template>
      </div>

      <!-- Number keypad (count) -->
      <div v-if="demo.keypad?.length && !demo.story" class="mp-keypad">
        <span
          v-for="(n, i) in demo.keypad"
          :key="i"
          :class="{ 'mp-keypad-pick': demo.keypadPick === i }"
          >{{ n }}</span
        >
      </div>

      <!-- Text choices -->
      <div v-if="demo.choices?.length && !demo.story" class="mp-choices">
        <span
          v-for="(c, i) in demo.choices"
          :key="c"
          :class="{ 'mp-choice-pick': demo.choicePick === i }"
          >{{ c }}</span
        >
      </div>

      <!-- Op picker -->
      <div v-if="demo.opPick?.length" class="mp-op-pick">
        <span
          v-for="(op, i) in demo.opPick"
          :key="op"
          :class="{ active: demo.opPickActive === i }"
          >{{ op }}</span
        >
      </div>

      <!-- Sequence pills -->
      <div v-if="demo.seq?.length" class="mp-seq">
        <template v-for="(n, i) in demo.seq" :key="i">
          <span v-if="n === '→'" class="mp-seq-arrow">→</span>
          <span
            v-else
            class="mp-seq-pill"
            :class="{ 'mp-seq-pill--q': n === '?' }"
            >{{ n }}</span
          >
        </template>
      </div>

      <!-- Tách / Gộp số — triangle sitemap (like AdditionAndSubtraction) -->
      <div v-if="demo.tachGop" class="mp-tg">
        <svg
          class="mp-tg-lines"
          viewBox="0 0 220 100"
          preserveAspectRatio="none"
          aria-hidden="true"
        >
          <line
            x1="110"
            y1="36"
            x2="50"
            y2="74"
            stroke="#cad5e2"
            stroke-width="2.5"
            stroke-linecap="round"
          />
          <line
            x1="110"
            y1="36"
            x2="170"
            y2="74"
            stroke="#cad5e2"
            stroke-width="2.5"
            stroke-linecap="round"
          />
        </svg>

        <div class="mp-tg-stack mp-tg-stack--total">
          <div class="mp-tg-num" :class="tachGopNumClass('total')">
            {{ tachGopLabel('total') }}
          </div>
          <div class="mp-tg-fruit mp-tg-fruit--wide">
            {{ tachGopFruit('total') }}
          </div>
        </div>

        <div class="mp-tg-parts">
          <div class="mp-tg-stack mp-tg-stack--part">
            <div class="mp-tg-fruit">{{ tachGopFruit('part1') }}</div>
            <div class="mp-tg-num" :class="tachGopNumClass('part1')">
              {{ tachGopLabel('part1') }}
            </div>
          </div>
          <div class="mp-tg-stack mp-tg-stack--part">
            <div class="mp-tg-fruit">{{ tachGopFruit('part2') }}</div>
            <div class="mp-tg-num" :class="tachGopNumClass('part2')">
              {{ tachGopLabel('part2') }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  type: {
    type: String,
    required: true,
  },
});

const DEMO_MAP = {
  sequence: {
    seq: ['0', '1', '2', '3', '4'],
    vis: [{ box: '🍎🍎🍎', boxClass: 'g' }],
  },
  'missing-number': {
    seq: ['1', '→', '2', '→', '?', '→', '4'],
  },
  count: {
    vis: [{ box: '🦆🦆🦆🦆🦆', boxClass: 'b' }],
    keypad: ['3', '4', '5', '6'],
    keypadPick: 2,
  },
  match: {
    vis: [
      { box: '🎈🎈🎈', boxClass: '' },
      { op: '↗' },
      { box: '3', boxClass: 'b' },
    ],
  },
  compare: {
    vis: [
      { box: '🍎🍎🍎🍎', boxClass: '' },
      { op: '?', eq: false },
      { box: '🍎🍎🍎🍎🍎🍎', boxClass: 'g' },
    ],
  },
  'add-small': {
    vis: [
      { box: '🍎', boxClass: '' },
      { op: '+' },
      { box: '🍎🍎🍎🍎', boxClass: 'b' },
      { op: '=', eq: true },
      { box: '🍎×5', boxClass: 'g' },
    ],
    eq: ['1', '+', '4', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'subtract-small': {
    vis: [
      { box: '🌟🌟🌟🌟🌟', boxClass: '' },
      { op: '−' },
      { box: '🌟🌟', boxClass: 'b' },
      { op: '=', eq: true },
      { box: '🌟🌟🌟', boxClass: 'g' },
    ],
    eq: ['5', '−', '2', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'add-medium': {
    vis: [
      { box: '🍦🍦🍦🍦🍦🍦', boxClass: '' },
      { op: '+' },
      { box: '🍦🍦🍦🍦', boxClass: 'b' },
      { op: '=', eq: true },
      { box: '🍦×10', boxClass: 'g' },
    ],
    eq: ['6', '+', '4', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'subtract-medium': {
    vis: [
      { box: '⭐×10', boxClass: '' },
      { op: '−' },
      { box: '⭐×3', boxClass: 'b' },
      { op: '=', eq: true },
      { box: '⭐×7', boxClass: 'g' },
    ],
    eq: ['10', '−', '3', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'missing-op': {
    eq: ['3', '?', '2', '=', '5'],
    opPick: ['+', '−'],
    opPickActive: 0,
  },
  'compare-to-number': {
    eq: ['4', '+', '2', '>', '5'],
    eqTone: ['', '', 'g', '', ''],
  },
  'compare-expr': {
    eq: ['5', '+', '2', '=', '3', '+', '4'],
    eqTone: ['', '', 'g', '', '', '', 'g'],
  },
  'level-1': {
    vis: [
      { box: '🎈🎈🎈', boxClass: '' },
      { op: '+' },
      { box: '🎈🎈', boxClass: 'b' },
      { op: '=', eq: true },
      { box: '🎈×5', boxClass: 'g' },
    ],
    eq: ['3', '+', '2', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-2': {
    eq: ['?', '+', '5', '=', '9'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-3': {
    vis: [
      { box: '🐟🐟🐟🐟🐟🐟🐟🐟', boxClass: '' },
      { op: '+' },
      { box: '🐟', boxClass: 'b' },
      { op: '=', eq: true },
      { box: '🐟×9', boxClass: 'g' },
    ],
    eq: ['8', '+', '1', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-4': {
    eq: ['7', '+', '?', '=', '12'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-5': {
    eq: ['13', '+', '5', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-6': {
    eq: ['16', '−', '?', '=', '7'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-7': {
    eq: ['41', '+', '24', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-8': {
    eq: ['52', '+', '?', '=', '81'],
    eqTone: ['', '', 'g', '', ''],
  },
  'level-9': {
    eq: ['35', '+', '28', '=', '?'],
    eqTone: ['', '', 'g', '', ''],
  },
  'decompose-6': {
    tachGop: { total: 6, part1: 2, part2: 4, missing: 'part2', emoji: '🍎' },
  },
  'decompose-10': {
    tachGop: { total: 10, part1: 6, part2: 4, missing: 'part1', emoji: '🍌' },
  },
  'decompose-17': {
    tachGop: { total: 17, part1: 9, part2: 8, missing: 'part2', emoji: '🍊' },
  },
  'decompose-40': {
    tachGop: { total: 40, part1: 25, part2: 15, missing: 'part1', emoji: '🍇' },
  },
  'compose-6': {
    tachGop: { total: 6, part1: 1, part2: 5, missing: 'total', emoji: '🍓' },
  },
  'compose-10': {
    tachGop: { total: 10, part1: 3, part2: 7, missing: 'total', emoji: '🐱' },
  },
  'compose-18': {
    tachGop: { total: 18, part1: 9, part2: 9, missing: 'total', emoji: '⭐' },
  },
  'compose-45': {
    tachGop: { total: 45, part1: 20, part2: 25, missing: 'total', emoji: '🎈' },
  },
  'reading-number': {
    story:
      'Tom has 2 apples. Mom gives him 3 more apples. How many apples does Tom have now?',
    keypad: ['5', '4', '3', '2'],
  },
  'reading-number-10': {
    story:
      'Mai has 4 cookies. She eats 1 cookie. How many cookies does Mai have left?',
    keypad: ['2', '5', '3', '4'],
  },
  'reading-number-20': {
    story:
      'Tom has 9 candies. He eats 4 candies at snack time. How many candies does he have left?',
    keypad: ['5', '4', '9', '13'],
  },
  'reading-number-100': {
    story:
      'There are 34 books on the library shelf. The librarian adds 25 more books. How many books are on the shelf now?',
    keypad: ['59', '58', '54', '60'],
  },
  'reading-compare': {
    story: 'Look: Jack has 3 pencils, and Mai has 3. Is it a tie?',
    choices: ['Jack', 'Both the same', 'Mai'],
  },
  'reading-trap': {
    story:
      'Tom has 5 balls. His favorite color is blue. He gets 3 more balls from his friend. How many balls does Tom have now?',
    keypad: ['6', '3', '5', '8'],
  },
  'reading-missing': {
    story:
      'A shelf should hold 20 crayons. Right now there are 16. How many more crayons should be added?',
    keypad: ['4', '3', '5', '6'],
  },
  'reading-multiply': {
    story:
      'Tom has 2 bags. Each bag has 2 apples. How many apples does Tom have?',
    keypad: ['2', '3', '5', '4'],
  },
  'reading-divide': {
    story:
      'A shop has 6 balloons to sell today. They are divided equally into 2 boxes. How many balloons are in each box?',
    keypad: ['2', '3', '1', '4'],
  },
};

const demo = computed(() => DEMO_MAP[props.type] ?? DEMO_MAP['add-small']);

const tachGop = computed(() => demo.value.tachGop);

function tachGopLabel(target) {
  const p = tachGop.value;
  if (!p) {
    return '';
  }
  if (p.missing === target) {
    return '?';
  }
  if (target === 'total') {
    return String(p.total);
  }
  if (target === 'part1') {
    return String(p.part1);
  }
  return String(p.part2);
}

function tachGopNumClass(target) {
  const p = tachGop.value;
  if (!p) {
    return '';
  }
  if (p.missing === target) {
    return 'mp-tg-num--missing';
  }
  if (target === 'total') {
    return 'mp-tg-num--total';
  }
  if (target === 'part1') {
    return 'mp-tg-num--part1';
  }
  return 'mp-tg-num--part2';
}

function tachGopFruit(target) {
  const p = tachGop.value;
  if (!p || p.missing === target) {
    return '';
  }
  const count =
    target === 'total' ? p.total : target === 'part1' ? p.part1 : p.part2;
  const emoji = p.emoji || '🍎';
  if (count <= 10) {
    return emoji.repeat(count);
  }
  return `${emoji}×${count}`;
}
</script>

<style scoped>
.mp-demo {
  width: 100%;
  margin: 8px 0 10px;
}

.mp-play {
  border-radius: 16px;
  background: #fff;
  padding: 12px 10px 14px;
  border: 1px solid rgba(0, 0, 0, 0.06);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.05);
}

/* Visual hint row — like qtype card */
.mh {
  display: flex;
  align-items: center;
  gap: 4px;
  margin-bottom: 12px;
}

.mhb {
  flex: 1;
  min-width: 0;
  background: #fff8ee;
  border-radius: 8px;
  padding: 4px 5px;
  font-size: 11px;
  min-height: 28px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 1px;
  text-align: center;
  line-height: 1.2;
}

.mhb.b {
  background: #edf3ff;
}

.mhb.g {
  background: #edfff5;
}

.mhop {
  font-size: 13px;
  font-weight: 900;
  color: #ff4d9e;
  flex-shrink: 0;
  font-family: 'Nunito', sans-serif;
}

.mheq {
  font-size: 13px;
  font-weight: 900;
  color: #7aa8ff;
  flex-shrink: 0;
  font-family: 'Nunito', sans-serif;
}

/* Big equation row */
.me {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 6px;
  flex-wrap: wrap;
}

.mn {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(2.25rem, 6vw, 2.75rem);
  color: #2244ee;
  line-height: 1;
}

.mn.g {
  color: #1db85d;
}

.mop2 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(1.625rem, 4.5vw, 2rem);
  color: #ff4d9e;
  line-height: 1;
}

.meq2 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(1.625rem, 4.5vw, 2rem);
  color: #7aa8ff;
  line-height: 1;
}

.mblank {
  width: clamp(3rem, 9vw, 3.75rem);
  height: clamp(3rem, 9vw, 3.75rem);
  border: 2.5px dashed #7aa8ff;
  border-radius: 12px;
  background: #f0f6ff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(1.625rem, 5vw, 2rem);
  color: #7aa8ff;
  line-height: 1;
}

.mp-line {
  margin: 0 0 10px;
  text-align: center;
  font-size: 11px;
  font-weight: 700;
  color: #94a3b8;
  line-height: 1.35;
}

.mp-keypad,
.mp-choices,
.mp-op-pick {
  display: flex;
  justify-content: center;
  gap: 6px;
  margin-top: 10px;
  flex-wrap: wrap;
}

.mp-keypad span {
  width: 2.125rem;
  height: 2.125rem;
  border-radius: 999px;
  background: #eef2ff;
  color: #3730a3;
  font-family: 'Nunito', sans-serif;
  font-size: 1rem;
  font-weight: 900;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.mp-keypad-pick {
  background: #2244ee !important;
  color: #fff !important;
}

.mp-choices span {
  border-radius: 999px;
  padding: 5px 12px;
  font-size: 11px;
  font-weight: 800;
  background: #eef2ff;
  color: #3730a3;
}

.mp-choice-pick {
  background: #2244ee !important;
  color: #fff !important;
}

.mp-op-pick span {
  width: 2.125rem;
  height: 2.125rem;
  border-radius: 999px;
  background: #f1f5f9;
  font-family: 'Nunito', sans-serif;
  font-size: 1.125rem;
  font-weight: 900;
  color: #64748b;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.mp-op-pick span.active {
  background: #2244ee;
  color: #fff;
}

.mp-seq {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 4px;
  flex-wrap: wrap;
}

.mp-seq-pill {
  min-width: 2.25rem;
  height: 2.25rem;
  padding: 0 7px;
  border-radius: 10px;
  background: #eff6ff;
  color: #2244ee;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 1.375rem;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}

.mp-seq-pill--q {
  border: 2.5px dashed #7aa8ff;
  background: #f0f6ff;
  color: #7aa8ff;
}

.mp-seq-arrow {
  color: #cbd5e1;
  font-size: 11px;
  font-weight: 900;
}

/* Tách / Gộp — triangle sitemap */
.mp-tg {
  position: relative;
  width: 100%;
  min-height: 168px;
  padding: 4px 2px 2px;
}

.mp-tg-lines {
  position: absolute;
  inset: 0;
  z-index: 0;
  width: 100%;
  height: 100%;
  pointer-events: none;
}

.mp-tg-stack {
  position: relative;
  z-index: 1;
  display: flex;
  flex-direction: column;
  align-items: center;
}

.mp-tg-stack--total {
  margin-bottom: 10px;
}

.mp-tg-stack--part {
  flex: 1;
  min-width: 0;
}

.mp-tg-parts {
  position: relative;
  z-index: 1;
  display: flex;
  justify-content: center;
  gap: 10px;
}

.mp-tg-num {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  line-height: 1;
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 10px;
  border: 3px solid;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  margin-bottom: -8px;
  position: relative;
  z-index: 2;
}

.mp-tg-stack--part .mp-tg-num {
  margin-bottom: 0;
  margin-top: -8px;
}

.mp-tg-num--total {
  width: 2.5rem;
  height: 2.5rem;
  font-size: 1.25rem;
  border-color: #38bdf8;
  background: #fff;
  color: #0284c7;
}

.mp-tg-num--part1 {
  width: 2.125rem;
  height: 2.125rem;
  font-size: 1.0625rem;
  border-color: #fb923c;
  background: #fff;
  color: #ea580c;
}

.mp-tg-num--part2 {
  width: 2.125rem;
  height: 2.125rem;
  font-size: 1.0625rem;
  border-color: #4ade80;
  background: #fff;
  color: #16a34a;
}

.mp-tg-num--missing {
  width: 2.125rem;
  height: 2.125rem;
  font-size: 1.0625rem;
  border-color: #facc15;
  background: #fef9c3;
  color: #ca8a04;
}

.mp-tg-stack--total .mp-tg-num--missing {
  width: 2.5rem;
  height: 2.5rem;
  font-size: 1.25rem;
}

.mp-tg-fruit {
  min-height: 2.75rem;
  min-width: 4.5rem;
  max-width: 5.5rem;
  padding: 4px 5px;
  border-radius: 10px;
  border: 2px solid #cbd5e1;
  background: #fff;
  display: flex;
  flex-wrap: wrap;
  align-items: center;
  justify-content: center;
  gap: 1px;
  font-size: 9px;
  line-height: 1.1;
  text-align: center;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06);
  word-break: break-all;
}

.mp-tg-fruit--wide {
  min-width: 7rem;
  max-width: 8.5rem;
  min-height: 3rem;
}

/* Reading comprehension preview */
.mp-reading {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.mp-reading-story {
  margin: 0;
  padding: 10px 11px;
  border-radius: 12px;
  border: 3px solid #fde68a;
  background: #fff;
  text-align: left;
  font-family: 'Nunito', sans-serif;
  font-size: 12px;
  font-weight: 800;
  line-height: 1.45;
  color: #1e293b;
}

.mp-keypad-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 5px;
}

.mp-keypad-cell {
  min-height: 2.25rem;
  border-radius: 10px;
  border: 3px solid #dbeafe;
  background: #fff;
  font-family: 'Nunito', sans-serif;
  font-size: 1.125rem;
  font-weight: 900;
  color: #1e40af;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
}

.mp-reading-choices {
  display: grid;
  grid-template-columns: 1fr;
  gap: 5px;
}

.mp-reading-choice {
  min-height: 2.125rem;
  border-radius: 10px;
  border: 3px solid #dbeafe;
  background: #fff;
  padding: 6px 10px;
  font-family: 'Nunito', sans-serif;
  font-size: 11px;
  font-weight: 800;
  color: #1e40af;
  text-align: center;
  line-height: 1.3;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.06);
}
</style>
