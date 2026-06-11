<template>
  <div class="flex w-full flex-col items-center">
    <div
      class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
    >
      <!-- Range picker -->
      <template v-if="phase === 'pick-range'">
        <h3
          class="mb-2 text-center text-2xl font-black text-blue-700 sm:text-3xl"
        >
          Choose a range
        </h3>
        <p class="mb-6 text-center text-xs font-bold text-slate-500 sm:text-sm">
          Pick which numbers to practice, then tap Replay to count together.
        </p>

        <div class="grid grid-cols-2 gap-2 sm:grid-cols-3 sm:gap-3">
          <button
            v-for="range in COUNT_RANGES"
            :key="range.id"
            type="button"
            class="rounded-2xl border-2 border-blue-100 bg-gradient-to-b from-sky-50 to-blue-50 px-3 py-4 text-center shadow-sm transition-all hover:scale-[1.03] hover:border-blue-300 hover:shadow-md active:scale-[0.98]"
            @click="startRange(range)"
          >
            <span class="block text-lg font-black text-blue-700 sm:text-xl">
              {{ range.label }}
            </span>
            <span
              class="mt-1 block text-[10px] font-bold uppercase tracking-wide text-slate-400 sm:text-xs"
            >
              {{ range.count }} numbers
            </span>
          </button>

          <button
            type="button"
            class="rounded-2xl border-2 border-purple-200 bg-gradient-to-b from-purple-50 to-violet-100 px-3 py-4 text-center shadow-sm transition-all hover:scale-[1.03] hover:border-purple-300 hover:shadow-md active:scale-[0.98]"
            @click="startReadMode"
          >
            <span class="block text-lg font-black text-purple-700 sm:text-xl">
              Read Numbers
            </span>
            <span
              class="mt-1 block text-[10px] font-bold uppercase tracking-wide text-purple-400 sm:text-xs"
            >
              Type &amp; listen
            </span>
          </button>
        </div>
      </template>

      <!-- Learn to read numbers -->
      <template v-else-if="phase === 'read-number'">
        <div class="mb-2 flex items-center justify-between gap-2">
          <button
            type="button"
            class="w-16 rounded-full bg-slate-100 px-2 py-2 text-xs font-black text-slate-600 shadow-sm transition-all hover:bg-slate-200 active:translate-y-0.5 sm:w-20 sm:text-sm"
            @click="backToRangePicker"
          >
            ← Back
          </button>
          <h3
            class="text-center text-xl font-black text-purple-700 sm:text-3xl"
          >
            Read Numbers
          </h3>
          <div class="w-16 sm:w-20" />
        </div>
        <p class="mb-5 text-center text-xs font-bold text-slate-500 sm:text-sm">
          Type a number (0–1,000,000), then tap the speaker to hear how to read
          it.
        </p>

        <div
          class="read-number-display mx-auto mb-2 flex w-full max-w-sm items-center justify-center rounded-[2rem] border-4 border-dashed border-purple-200 bg-gradient-to-b from-white to-purple-50 px-4 shadow-inner"
        >
          <span
            class="read-number-value tabular-nums font-black leading-none tracking-tight"
            :class="readInput === '' ? 'text-purple-300' : 'text-purple-800'"
          >
            {{ readDisplayValue }}
          </span>
        </div>

        <div
          class="read-number-word mb-5 flex items-center justify-center px-2"
        >
          <p
            class="line-clamp-2 text-center text-lg font-bold sm:text-2xl"
            :class="lastSpokenWord ? 'text-violet-600' : 'text-slate-200'"
            aria-live="polite"
          >
            {{ lastSpokenWord || '…' }}
          </p>
        </div>

        <div
          class="mx-auto grid max-w-xs grid-cols-3 gap-2 sm:max-w-sm sm:gap-3"
        >
          <button
            v-for="digit in READ_KEYPAD_DIGITS"
            :key="digit.key"
            type="button"
            :class="readKeyClass(digit)"
            :disabled="digit.type === 'speak' && !canSpeakReadNumber"
            @click="onReadKey(digit)"
          >
            <template v-if="digit.type === 'speak'">
              <svg
                class="h-9 w-9 sm:h-11 sm:w-11"
                viewBox="0 0 24 24"
                fill="currentColor"
                aria-hidden="true"
              >
                <path
                  d="M3 9.5v5c0 .83.67 1.5 1.5 1.5H8l4.2 3.15c.98.73 2.3-.02 2.3-1.2V5.55c0-1.18-1.32-1.93-2.3-1.2L8 7.5H4.5A1.5 1.5 0 0 0 3 9.5Z"
                />
                <path
                  d="M15.54 8.46a5 5 0 0 1 0 7.07M18.07 5.93a9 9 0 0 1 0 12.14"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                />
              </svg>
            </template>
            <template v-else>
              {{ digit.label }}
            </template>
          </button>
        </div>
      </template>

      <!-- Counting -->
      <template v-else>
        <div class="mb-2 flex items-center justify-between gap-2">
          <button
            type="button"
            class="w-16 rounded-full bg-slate-100 px-2 py-2 text-xs font-black text-slate-600 shadow-sm transition-all hover:bg-slate-200 active:translate-y-0.5 sm:w-20 sm:text-sm"
            @click="backToRangePicker"
          >
            ← Back
          </button>
          <h3 class="text-center text-xl font-black text-blue-700 sm:text-3xl">
            Numbers {{ activeRange.label }}
          </h3>
          <button
            type="button"
            :disabled="isPlayingIntro"
            class="w-16 rounded-full bg-gradient-to-b from-sky-400 to-sky-600 px-3 py-2 text-xs font-black text-white shadow-md transition-all hover:brightness-105 active:translate-y-0.5 active:shadow-none disabled:opacity-40 sm:w-20 sm:text-sm"
            @click="replay"
          >
            Replay
          </button>
        </div>
        <p class="mb-6 text-center text-xs font-bold text-slate-500 sm:text-sm">
          Tap a number to hear it, then count the apples.
        </p>

        <div class="flex flex-wrap justify-center gap-2">
          <button
            v-for="n in numbers"
            :key="n"
            type="button"
            :class="numBtnClass(n)"
            @click="selectNumber(n)"
          >
            {{ n }}
          </button>
        </div>

        <div
          class="mt-7 flex min-h-[5.5rem] flex-col items-center justify-center"
        >
          <div
            class="flex max-h-48 w-full flex-wrap justify-center gap-1 overflow-y-auto px-3 sm:max-h-56"
            :class="appleWrapClass"
          >
            <span
              v-for="i in appleCount"
              :key="i"
              class="tq-pop-in inline-block"
              :class="appleEmojiClass"
              :style="{ animationDelay: Math.min(i, 24) * 0.05 + 's' }"
              >🍎</span
            >
          </div>
        </div>
      </template>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, reactive, ref } from 'vue';
import { useFireworks } from '@/composables/useFireworks';
import { CAR_BG, numToEnglishWord, useSpeech } from './utils';

const { speak } = useSpeech();
const fireworks = useFireworks();

const COUNT_RANGES = [
  { id: '0-9', min: 0, max: 9, label: '0 – 9' },
  ...Array.from({ length: 8 }, (_, i) => {
    const min = 10 + i * 10;
    const max = min + 9;
    return {
      id: `${min}-${max}`,
      min,
      max,
      label: `${min} – ${max}`,
    };
  }),
  { id: '90-100', min: 90, max: 100, label: '90 – 100' },
].map(range => ({
  ...range,
  count: range.max - range.min + 1,
}));

const READ_MAX_VALUE = 1_000_000;
const READ_MAX_DIGITS = 7;
const READ_KEYPAD_DIGITS = [
  { key: '1', type: 'digit', label: '1', value: '1' },
  { key: '2', type: 'digit', label: '2', value: '2' },
  { key: '3', type: 'digit', label: '3', value: '3' },
  { key: '4', type: 'digit', label: '4', value: '4' },
  { key: '5', type: 'digit', label: '5', value: '5' },
  { key: '6', type: 'digit', label: '6', value: '6' },
  { key: '7', type: 'digit', label: '7', value: '7' },
  { key: '8', type: 'digit', label: '8', value: '8' },
  { key: '9', type: 'digit', label: '9', value: '9' },
  { key: 'clear', type: 'clear', label: '⌫' },
  { key: '0', type: 'digit', label: '0', value: '0' },
  { key: 'speak', type: 'speak', label: '🔊' },
];

const phase = ref('pick-range');
const activeRange = ref(null);
const revealed = reactive({});
const activeN = ref(null);
const selectedNumber = ref(null);
const isPlayingIntro = ref(false);
const introRunId = ref(0);
const readInput = ref('');
const lastSpokenWord = ref('');
const isSpeakingRead = ref(false);
let cancelled = false;

const numbers = computed(() => {
  if (!activeRange.value) return [];
  const { min, max } = activeRange.value;
  return Array.from({ length: max - min + 1 }, (_, i) => min + i);
});

const appleCount = computed(() => selectedNumber.value ?? 0);

const readDisplayValue = computed(() => {
  if (readInput.value === '') return '?';
  const n = Number(readInput.value);
  return Number.isFinite(n) ? n.toLocaleString('en-US') : readInput.value;
});

const canSpeakReadNumber = computed(
  () => readInput.value !== '' && !isSpeakingRead.value
);

const appleEmojiClass = computed(() => {
  const max = activeRange.value?.max ?? 10;
  if (max <= 10) return 'text-5xl sm:text-6xl';
  if (max <= 30) return 'text-3xl sm:text-4xl';
  if (max <= 60) return 'text-2xl sm:text-3xl';
  return 'text-xl sm:text-2xl';
});

const appleWrapClass = computed(() => {
  const max = activeRange.value?.max ?? 10;
  return max > 30 ? 'gap-0.5' : 'gap-2';
});

function resetRevealed() {
  for (const key of Object.keys(revealed)) {
    delete revealed[key];
  }
  for (const n of numbers.value) {
    revealed[n] = false;
  }
}

function numBtnClass(n) {
  let base;
  if (n < 10) {
    base =
      'relative flex h-16 w-16 items-center justify-center rounded-2xl text-4xl font-black shadow-md transition-all sm:h-[4.5rem] sm:w-[4.5rem] sm:text-5xl';
  } else if (n < 100) {
    base =
      'relative flex h-16 w-[4.25rem] items-center justify-center rounded-2xl text-2xl font-black shadow-md transition-all sm:h-[4.5rem] sm:w-[4.75rem] sm:text-4xl';
  } else {
    base =
      'relative flex h-16 w-[5rem] items-center justify-center rounded-2xl text-xl font-black shadow-md transition-all sm:h-[4.5rem] sm:w-[5.25rem] sm:text-3xl';
  }
  if (!revealed[n]) return `${base} invisible pointer-events-none`;
  const isActive = activeN.value === n;
  const isSelected = selectedNumber.value === n;
  const color = CAR_BG[n % CAR_BG.length];
  if (isSelected)
    return `${base} ${color} text-white ring-4 ring-yellow-300 ring-offset-2`;
  if (isActive)
    return `${base} ${color} text-white tq-num-fly shadow-lg scale-110`;
  return `${base} ${color} text-white hover:scale-110`;
}

function readKeyClass(digit) {
  if (digit.type === 'speak') {
    return [
      'flex h-[4.25rem] items-center justify-center rounded-2xl font-black shadow-lg transition-all sm:h-[4.75rem]',
      canSpeakReadNumber.value
        ? 'bg-gradient-to-b from-emerald-400 to-emerald-600 text-white hover:brightness-105 active:scale-95'
        : 'cursor-not-allowed bg-slate-200 text-slate-400 shadow-none',
    ].join(' ');
  }
  if (digit.type === 'clear') {
    return 'flex h-[4.25rem] items-center justify-center rounded-2xl bg-gradient-to-b from-rose-300 to-rose-500 text-2xl font-black text-white shadow-md transition-all hover:brightness-105 active:scale-95 sm:h-[4.75rem] sm:text-3xl';
  }
  const color = CAR_BG[Number(digit.value) % CAR_BG.length];
  return `flex h-[4.25rem] items-center justify-center rounded-2xl text-3xl font-black text-white shadow-md transition-all hover:scale-105 active:scale-95 sm:h-[4.75rem] sm:text-4xl ${color}`;
}

function speakAsync(text) {
  return new Promise(resolve => {
    speak(text, { onEnd: resolve });
  });
}

async function playIntro() {
  if (!activeRange.value) return;

  const runId = introRunId.value;
  isPlayingIntro.value = true;
  await speakAsync("Let's count together.");
  await new Promise(r => setTimeout(r, 1200));

  for (const n of numbers.value) {
    if (cancelled || introRunId.value !== runId) break;
    revealed[n] = true;
    activeN.value = n;
    await speakAsync(String(n));
    await new Promise(r => setTimeout(r, 120));
  }

  if (!cancelled && introRunId.value === runId) {
    activeN.value = null;
    isPlayingIntro.value = false;
    fireworks.burstTopCenter({
      particles: 140,
      spread: 85,
      colors: ['#FFD700', '#22c55e', '#60a5fa', '#fb7185', '#a855f7'],
    });
  }
}

function selectNumber(n) {
  if (!revealed[n]) return;
  selectedNumber.value = n;
  activeN.value = n;
  speak(String(n));
  setTimeout(() => {
    if (!cancelled && activeN.value === n && !isPlayingIntro.value) {
      activeN.value = null;
    }
  }, 500);
}

function appendReadDigit(digit) {
  const next = readInput.value === '0' ? digit : readInput.value + digit;
  if (next.length > READ_MAX_DIGITS) return;
  const n = Number(next);
  if (!Number.isFinite(n) || n > READ_MAX_VALUE) return;
  readInput.value = next;
  lastSpokenWord.value = '';
}

function clearReadInput() {
  if (readInput.value === '') return;
  readInput.value = readInput.value.slice(0, -1);
  lastSpokenWord.value = '';
}

function speakReadNumber() {
  if (!canSpeakReadNumber.value) return;

  const n = Number(readInput.value);
  if (!Number.isFinite(n) || n > READ_MAX_VALUE) return;

  const word = numToEnglishWord(n);
  lastSpokenWord.value = word;
  isSpeakingRead.value = true;

  speak(word, {
    onEnd: () => {
      isSpeakingRead.value = false;
    },
  });
}

function onReadKey(digit) {
  if (digit.type === 'digit') {
    appendReadDigit(digit.value);
    return;
  }
  if (digit.type === 'clear') {
    clearReadInput();
    return;
  }
  if (digit.type === 'speak') {
    speakReadNumber();
  }
}

function startRange(range) {
  activeRange.value = range;
  phase.value = 'counting';
  selectedNumber.value = null;
  activeN.value = null;
  resetRevealed();
  introRunId.value++;
  playIntro();
}

function startReadMode() {
  activeRange.value = null;
  phase.value = 'read-number';
  readInput.value = '';
  lastSpokenWord.value = '';
  isSpeakingRead.value = false;
}

function backToRangePicker() {
  cancelled = true;
  introRunId.value++;
  isPlayingIntro.value = false;
  isSpeakingRead.value = false;
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.cancel();
  }
  phase.value = 'pick-range';
  activeRange.value = null;
  selectedNumber.value = null;
  activeN.value = null;
  readInput.value = '';
  lastSpokenWord.value = '';
  cancelled = false;
}

function replay() {
  introRunId.value++;
  selectedNumber.value = null;
  activeN.value = null;
  resetRevealed();
  playIntro();
}

onBeforeUnmount(() => {
  cancelled = true;
  introRunId.value++;
  isPlayingIntro.value = false;
  isSpeakingRead.value = false;
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.cancel();
  }
});
</script>

<style scoped>
@keyframes tq-num-fly {
  0% {
    transform: translateY(26px) scale(0.6) rotate(-10deg);
    filter: drop-shadow(0 0 0 rgba(0, 0, 0, 0))
      drop-shadow(0 0 0 rgba(250, 204, 21, 0));
    opacity: 0.15;
  }
  55% {
    transform: translateY(-18px) scale(1.28) rotate(6deg);
    filter: drop-shadow(0 22px 18px rgba(0, 0, 0, 0.16))
      drop-shadow(0 0 20px rgba(250, 204, 21, 0.45));
    opacity: 1;
  }
  78% {
    transform: translateY(6px) scale(1.08) rotate(-2deg);
    filter: drop-shadow(0 12px 12px rgba(0, 0, 0, 0.12))
      drop-shadow(0 0 12px rgba(250, 204, 21, 0.25));
  }
  100% {
    transform: translateY(0) scale(1.12) rotate(0deg);
    filter: drop-shadow(0 10px 10px rgba(0, 0, 0, 0.1))
      drop-shadow(0 0 10px rgba(250, 204, 21, 0.18));
    opacity: 1;
  }
}

.tq-num-fly {
  animation: tq-num-fly 560ms cubic-bezier(0.2, 1.5, 0.2, 1) both;
}

.read-number-display {
  height: 7.5rem;
}

.read-number-value {
  font-size: clamp(1.75rem, 7vw, 3.25rem);
}

.read-number-word {
  min-height: 3.25rem;
}

@media (min-width: 640px) {
  .read-number-display {
    height: 8.5rem;
  }

  .read-number-word {
    min-height: 3.75rem;
  }
}
</style>
