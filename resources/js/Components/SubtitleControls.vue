<template>
  <div
    class="absolute bottom-3 left-1/2 -translate-x-1/2 z-50 flex flex-row items-center gap-2 rounded-lg bg-black/60 p-1.5 ring-1 ring-white/15 backdrop-blur transition hover:cursor-pointer pointer-events-auto md:bottom-auto md:left-0 md:right-auto md:top-1/2 md:-translate-x-0 md:-translate-y-1/2 md:flex-col md:gap-1 md:rounded-none md:rounded-r-lg"
  >
    <!-- Toggle Subtitle Visibility - CC Button (Like YouTube) -->
    <button
      type="button"
      class="px-2 py-1 check-control rounded text-[11px] font-extrabold border-2 transition-all outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation cursor-pointer tracking-tight pointer-events-auto"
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
      class="flex h-8 w-8 items-center justify-center rounded-md bg-white/10 text-white ring-1 ring-white/10 transition hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer pointer-events-auto"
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
      class="flex h-8 w-8 items-center justify-center rounded-md bg-white/10 text-white ring-1 ring-white/10 transition hover:bg-white/20 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer pointer-events-auto"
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
