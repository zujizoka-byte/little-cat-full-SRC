<template>
  <div
    class="absolute bottom-3 right-16 z-40 flex flex-row items-center gap-1.5 rounded-lg bg-black/60 p-2 ring-1 ring-white/15 backdrop-blur transition opacity-0 group-hover:opacity-100 md:pointer-events-none md:group-hover:pointer-events-auto"
  >
    <!-- Toggle Subtitle Visibility -->
    <button
      type="button"
      class="px-1.5 py-0.5 md:px-2 md:py-1 check-control rounded text-[9px] md:text-[10px] font-bold border transition-all outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
      :title="isVisible ? 'Tắt phụ đề' : 'Bật phụ đề'"
      :class="
        isVisible
          ? 'bg-sky-500 border-sky-400 text-white'
          : 'border-white/30 hover:bg-white/20 text-white/80'
      "
      @click="toggleVisibility"
    >
      <svg
        class="h-3.5 w-3.5 md:h-4 md:w-4 inline-block"
        viewBox="0 0 24 24"
        fill="currentColor"
      >
        <path
          d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"
        />
      </svg>
    </button>

    <!-- Decrease Font Size -->
    <button
      type="button"
      class="flex h-8 w-8 items-center justify-center rounded-md bg-white/10 text-white ring-1 ring-white/10 transition hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed"
      title="Giảm cỡ chữ (-2)"
      :disabled="fontSize <= fontSizeMin"
      @click="decreaseFontSize"
    >
      <svg
        class="h-4 w-4"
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
      class="flex h-8 w-8 items-center justify-center rounded-md bg-white/10 text-white ring-1 ring-white/10 transition hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed"
      title="Tăng cỡ chữ (+2)"
      :disabled="fontSize >= fontSizeMax"
      @click="increaseFontSize"
    >
      <svg
        class="h-4 w-4"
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
  </div>
</template>

<script setup>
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
</script>
