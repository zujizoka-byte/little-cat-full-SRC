<template>
  <div class="flex w-full flex-col items-center">
    <div
      class="relative w-full overflow-visible rounded-[48px] border-[12px] border-yellow-200 bg-white px-4 py-10 shadow-[0_25px_0_rgba(0,0,0,0.05)] shadow-2xl sm:rounded-[70px] sm:px-8 sm:py-12"
    >
      <div class="mb-2 flex items-center justify-between gap-2">
        <div class="w-16 sm:w-20" />
        <h3 class="text-center text-2xl font-black text-blue-700 sm:text-3xl">
          Numbers 0 – 10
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
          v-for="n in NUMBERS"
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
        <div class="flex flex-wrap justify-center gap-2 px-3">
          <span
            v-for="i in appleCount"
            :key="i"
            class="tq-pop-in inline-block text-5xl sm:text-6xl"
            :style="{ animationDelay: i * 0.05 + 's' }"
            >🍎</span
          >
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { useFireworks } from '@/composables/useFireworks';
import { CAR_BG, useSpeech } from './utils';

const { speak } = useSpeech();
const fireworks = useFireworks();

const NUMBERS = Array.from({ length: 11 }, (_, i) => i);
const revealed = reactive(Object.fromEntries(NUMBERS.map(n => [n, false])));
const activeN = ref(null);
const selectedNumber = ref(null);
const isPlayingIntro = ref(false);
const introRunId = ref(0);
let cancelled = false;

const appleCount = computed(() => selectedNumber.value ?? 0);

function numBtnClass(n) {
  const base =
    'relative flex h-14 w-14 items-center justify-center rounded-2xl text-2xl font-black shadow-md transition-all sm:h-16 sm:w-16 sm:text-3xl';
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

function speakAsync(text) {
  return new Promise(resolve => {
    speak(text, { onEnd: resolve });
  });
}

async function playIntro() {
  const runId = introRunId.value;
  isPlayingIntro.value = true;
  await speakAsync("Let's count together.");
  await new Promise(r => setTimeout(r, 1200));
  for (const n of NUMBERS) {
    if (cancelled || introRunId.value !== runId) break;
    revealed[n] = true;
    activeN.value = n;
    await speakAsync(String(n));
    // tiny pause so it feels like "pop-pop-pop"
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

function replay() {
  introRunId.value++;
  selectedNumber.value = null;
  activeN.value = null;
  for (const n of NUMBERS) {
    revealed[n] = false;
  }
  playIntro();
}

onMounted(() => {
  if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
    window.speechSynthesis.getVoices();
  }
  cancelled = false;
  introRunId.value++;
  playIntro();
});

onBeforeUnmount(() => {
  cancelled = true;
  introRunId.value++;
  isPlayingIntro.value = false;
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
</style>
