<template>
  <button
    type="button"
    :disabled="isPlaying || isLoading"
    class="inline-flex items-center justify-center p-1 text-sky-600 hover:bg-sky-200 hover:text-sky-700 hover:scale-110 rounded-lg shadow-md hover:shadow-lg transition-all focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:scale-100"
    aria-label="Play sentence"
    @click="speak"
  >
    <!-- Loading spinner -->
    <svg
      v-if="isLoading"
      class="h-9 w-9 animate-spin"
      fill="none"
      viewBox="0 0 24 24"
      aria-hidden="true"
    >
      <circle
        class="opacity-25"
        cx="12"
        cy="12"
        r="10"
        stroke="currentColor"
        stroke-width="4"
      />
      <path
        class="opacity-75"
        fill="currentColor"
        d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
      />
    </svg>

    <!-- Normal speaker icon -->
    <svg
      v-else
      class="h-9 w-9"
      fill="none"
      stroke="currentColor"
      viewBox="0 0 24 24"
      aria-hidden="true"
    >
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        d="M11 5L6 9H3v6h3l5 4V5z"
      />
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2"
        d="M15.5 9.5a3.5 3.5 0 010 5"
      />
    </svg>
  </button>
</template>

<script setup>
import { useNarrationAudio } from '@/composables/useNarrationAudio';

const props = defineProps({
  narrations: {
    type: Array,
    default: () => [],
  },
});

const { isPlaying, isLoading, playNarration } = useNarrationAudio();

const speak = async () => {
  const narration = props.narrations?.[0];
  if (!narration) return;
  await playNarration(narration);
};
</script>
