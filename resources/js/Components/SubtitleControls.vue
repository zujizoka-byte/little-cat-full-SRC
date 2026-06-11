<template>
  <div
    class="absolute left-1 top-1/2 -translate-y-1/2 z-50 flex flex-col items-center gap-1 rounded-lg bg-black/60 p-1.5 ring-1 ring-white/15 backdrop-blur transition hover:cursor-pointer pointer-events-auto md:left-0 md:right-auto md:rounded-none md:rounded-r-lg"
  >
    <!-- Toggle Subtitle Visibility - CC Button (Like YouTube) -->
    <button
      type="button"
      class="px-1.5 py-0.5 check-control rounded text-[10px] font-extrabold border-2 transition-all outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation cursor-pointer tracking-tight pointer-events-auto md:px-2 md:py-1 md:text-[11px]"
      :title="isVisible ? 'Tắt phụ đề' : 'Bật phụ đề'"
      :class="
        isVisible
          ? 'bg-white text-black border-white'
          : 'bg-transparent text-white/80 border-white/50 hover:border-white hover:text-white'
      "
      @click="toggleVisibility"
    >
      CC
    </button>

    <!-- Decrease Font Size -->
    <button
      type="button"
      class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10 text-white ring-1 ring-white/10 transition hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer pointer-events-auto md:h-8 md:w-8"
      title="Giảm cỡ chữ (-2)"
      :disabled="fontSize <= fontSizeMin"
      @click="decreaseFontSize"
    >
      <svg
        class="h-3.5 w-3.5 md:h-4 md:w-4"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2.5"
      >
        <path stroke-linecap="round" stroke-linejoin="round" d="M20 12H4" />
      </svg>
    </button>

    <!-- Increase Font Size -->
    <button
      type="button"
      class="flex h-7 w-7 items-center justify-center rounded-md bg-white/10 text-white ring-1 ring-white/10 transition hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer pointer-events-auto md:h-8 md:w-8"
      title="Tăng cỡ chữ (+2)"
      :disabled="fontSize >= fontSizeMax"
      @click="increaseFontSize"
    >
      <svg
        class="h-3.5 w-3.5 md:h-4 md:w-4"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2.5"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M12 4v16m8-8H4"
        />
      </svg>
    </button>

    <!-- Playback Speed Buttons (vertical) -->
    <div class="flex flex-col gap-1 mt-1">
      <button
        v-for="rate in speedButtons"
        :key="rate"
        type="button"
        class="h-7 w-7 flex items-center justify-center rounded-md border-2 text-[11px] font-bold transition-all focus:ring-2 focus:ring-sky-500 border-white/40 bg-white/10 text-white hover:bg-white/20 hover:border-white/80"
        :class="
          playbackRate === rate ? '!bg-white !text-black border-white' : ''
        "
        @click="setPlaybackRate(rate)"
        :title="rate + 'x tốc độ'"
      >
        {{ rate }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { useSubtitleSettings } from '@/composables/useSubtitleSettings';

const {
  isVisible,
  fontSize,
  fontSizeMin,
  fontSizeMax,
  toggleVisibility,
  increaseFontSize,
  decreaseFontSize,
} = useSubtitleSettings();

// Playback speed control (compact buttons)
const speedButtons = [0.8, 0.9, 1.0];
const playbackRate = ref(1.0); // default is 1.0

const setPlaybackRate = rate => {
  playbackRate.value = rate;
  const video = document.querySelector('video');
  if (video) video.playbackRate = rate;
};
</script>
