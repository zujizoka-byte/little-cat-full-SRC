<template>
  <audio
    v-if="videoSrc"
    ref="audioRef"
    :src="videoSrc"
    preload="metadata"
    class="hidden"
    playsinline
    webkit-playsinline="true"
    x-webkit-airplay="deny"
    disableRemotePlayback
    aria-hidden="true"
    @timeupdate="handleTimeUpdate"
    @ended="handleEnded"
  />

  <div class="px-3 py-3 sm:px-4 sm:py-4">
    <div class="mx-auto max-w-4xl">
      <div
        v-if="linesData.length"
        class="space-y-3 text-2xl leading-8 text-gray-800 sm:text-3xl sm:leading-10"
      >
        <p
          v-for="(line, lineIndex) in linesData"
          :key="`line-${lineIndex}`"
          class="flex max-w-full items-center gap-2 rounded-lg px-2 py-2 font-serif transition-colors duration-200"
          :class="playingIndex === lineIndex ? 'bg-[#f0ebd7] text-sky-900' : ''"
        >
          <button
            type="button"
            class="inline-flex shrink-0 items-center justify-center transition-colors focus:outline-none"
            :class="
              playingIndex === lineIndex
                ? 'text-sky-500'
                : 'text-gray-400 hover:text-sky-500'
            "
            aria-label="Play audio"
            :aria-pressed="playingIndex === lineIndex"
            @click="onSpeakerClick(lineIndex, line.startTime, line.endTime)"
          >
            <svg
              class="h-6 w-6 sm:h-7 sm:w-7"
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
                v-if="playingIndex === lineIndex"
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15.5 8.5a5 5 0 010 7M18.5 6a9 9 0 010 12"
              />
              <path
                v-else
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15.5 9.5a3.5 3.5 0 010 5"
              />
            </svg>
          </button>
          <span class="break-words">
            <template
              v-for="(token, tokenIndex) in tokenize(line.text)"
              :key="`token-${lineIndex}-${tokenIndex}`"
            >
              <button
                v-if="isWord(token)"
                type="button"
                class="inline rounded px-0.5 text-left transition-colors hover:bg-amber-200/60 hover:text-amber-950 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-1"
                @click="onWordClick(token)"
              >
                {{ token }}
              </button>
              <span v-else>{{ token }}</span>
            </template>
          </span>
        </p>
      </div>

      <div v-else class="px-1 py-6 text-center text-sm text-amber-900/80">
        Chua co noi dung reading tu video steps.
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, onBeforeUnmount } from 'vue';
import { parseToSeconds } from '@/utils/time.js';

const props = defineProps({
  steps: {
    type: Array,
    default: () => [],
  },
  videoSrc: {
    type: String,
    default: '',
  },
});

const audioRef = ref(null);
const playingIndex = ref(null);
let endTimeTarget = null;

const linesData = computed(() => {
  return props.steps.flatMap(step => {
    return String(step?.content ?? '')
      .split(/\r?\n/)
      .map(text => text.trim())
      .filter(text => text !== '')
      .map(text => ({
        text,
        startTime: parseToSeconds(step.start_time),
        endTime: parseToSeconds(step.end_time),
      }));
  });
});

const onSpeakerClick = (lineIndex, startTime, endTime) => {
  if (!audioRef.value) return;

  if (playingIndex.value === lineIndex) {
    audioRef.value.pause();
    playingIndex.value = null;
    endTimeTarget = null;
    return;
  }

  const start = Number.isFinite(startTime) ? startTime : 0;
  const end = Number.isFinite(endTime) ? endTime : null;

  endTimeTarget = end;
  playingIndex.value = lineIndex;
  audioRef.value.currentTime = start;
  audioRef.value.play().catch(() => {
    playingIndex.value = null;
    endTimeTarget = null;
  });
};

const handleTimeUpdate = () => {
  if (
    endTimeTarget !== null &&
    audioRef.value &&
    audioRef.value.currentTime >= endTimeTarget
  ) {
    audioRef.value.pause();
    playingIndex.value = null;
    endTimeTarget = null;
  }
};

const handleEnded = () => {
  playingIndex.value = null;
  endTimeTarget = null;
};

const tokenize = line => {
  const tokens = line.match(/[\p{L}\p{N}'']+|[^\p{L}\p{N}'']+/gu);
  return tokens ?? [line];
};

const isWord = token => /^[\p{L}\p{N}'']+$/u.test(token);

const onWordClick = word => {
  if (!('speechSynthesis' in window)) return;

  window.speechSynthesis.cancel();

  // Append a period so the engine treats it as a complete word, not a letter/abbreviation
  const utterance = new SpeechSynthesisUtterance(word + '.');
  utterance.lang = 'en-US';
  utterance.rate = 0.8;
  window.speechSynthesis.speak(utterance);
};

onBeforeUnmount(() => {
  if (audioRef.value) {
    audioRef.value.pause();
  }
});
</script>
