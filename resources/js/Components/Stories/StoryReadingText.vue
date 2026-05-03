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
          <span class="break-words select-none">
            <template
              v-for="(token, tokenIndex) in tokenize(line.text)"
              :key="`token-${lineIndex}-${tokenIndex}`"
            >
              <button
                v-if="isWord(token)"
                type="button"
                class="inline rounded px-0.5 text-left transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-1"
                :class="
                  activeTokenKey === `${lineIndex}-${tokenIndex}`
                    ? 'bg-amber-200/60 text-amber-950'
                    : 'hover:bg-amber-200/60 hover:text-amber-950'
                "
                style="touch-action: manipulation"
                @pointerdown="
                  onWordPointerDown(token, lineIndex, tokenIndex, $event)
                "
                @pointerup="onWordPointerUp"
                @pointercancel="onWordPointerCancel"
                @click="onWordClick(token, $event)"
                @contextmenu.prevent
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

  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-150 ease-out"
      enter-from-class="opacity-0 scale-95"
      enter-to-class="opacity-100 scale-100"
      leave-active-class="transition duration-100 ease-in"
      leave-from-class="opacity-100 scale-100"
      leave-to-class="opacity-0 scale-95"
    >
      <div
        v-if="tooltip.visible"
        class="pointer-events-none fixed z-50 origin-bottom"
        :style="{
          left: tooltip.x + 'px',
          top: tooltip.y + 'px',
          transform: 'translateX(-50%) translateY(calc(-100% - 10px))',
        }"
      >
        <div
          class="relative min-w-32 rounded-2xl bg-white px-4 py-3 text-center shadow-xl ring-1 ring-black/10"
        >
          <div
            v-if="tooltip.loading"
            class="flex items-center justify-center gap-1.5 py-0.5"
          >
            <svg
              class="h-4 w-4 animate-spin text-sky-400"
              fill="none"
              viewBox="0 0 24 24"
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
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
              />
            </svg>
            <span class="text-sm text-gray-400">Đang dịch...</span>
          </div>
          <template v-else>
            <div
              class="text-base font-bold leading-snug text-sky-600 sm:text-lg"
            >
              {{ tooltip.translation ?? '—' }}
            </div>
            <template v-if="tooltip.alternatives.length">
              <div class="my-2 h-px bg-gray-100" />
              <div class="space-y-1.5 text-left">
                <div
                  v-for="alt in tooltip.alternatives"
                  :key="alt.term"
                  class="flex flex-wrap items-baseline gap-x-1.5 gap-y-1"
                >
                  <span class="text-sm font-semibold text-gray-800">{{
                    alt.term
                  }}</span>
                  <span class="text-xs text-gray-400">{{ alt.pos }}</span>
                  <div v-if="alt.tags?.length" class="flex flex-wrap gap-1">
                    <span
                      v-for="tag in alt.tags"
                      :key="tag"
                      class="rounded bg-gray-100 px-1.5 py-0.5 text-xs text-gray-500"
                      >{{ tag }}</span
                    >
                  </div>
                </div>
              </div>
            </template>
          </template>
          <!-- Arrow: outer border triangle + inner white fill -->
          <div
            class="absolute left-1/2 top-full -translate-x-1/2"
            style="
              width: 0;
              height: 0;
              border-left: 8px solid transparent;
              border-right: 8px solid transparent;
              border-top: 8px solid rgba(0, 0, 0, 0.1);
            "
          />
          <div
            class="absolute left-1/2 -translate-x-1/2"
            style="
              top: calc(100% - 1px);
              width: 0;
              height: 0;
              border-left: 7px solid transparent;
              border-right: 7px solid transparent;
              border-top: 7px solid white;
            "
          />
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { parseToSeconds } from '@/utils/time.js';
import { useWordTranslation } from '@/composables/useWordTranslation.js';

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

const { translate, getCached } = useWordTranslation();

const tooltip = reactive({
  visible: false,
  loading: false,
  translation: null,
  alternatives: [],
  word: '',
  x: 0,
  y: 0,
});

// Long press state
let longPressTimer = null;
let longPressActivated = false;
const LONG_PRESS_DELAY = 400;
const activeTokenKey = ref(null);

const showTooltipForWord = async (word, rect) => {
  tooltip.x = rect.left + rect.width / 2;
  tooltip.y = rect.top;
  tooltip.word = word.toLowerCase();
  tooltip.visible = true;

  const cached = getCached(word);
  if (cached !== undefined) {
    tooltip.loading = false;
    tooltip.translation = cached.translation;
    tooltip.alternatives = cached.alternatives ?? [];
  } else {
    tooltip.loading = true;
    tooltip.translation = null;
    tooltip.alternatives = [];
    const result = await translate(word);
    tooltip.translation = result.translation;
    tooltip.alternatives = result.alternatives ?? [];
    tooltip.loading = false;
  }
};

const onWordPointerDown = (word, lineIndex, tokenIndex, event) => {
  if (event.button !== 0) return;

  longPressActivated = false;
  clearTimeout(longPressTimer);

  const key = `${lineIndex}-${tokenIndex}`;
  const rect = event.currentTarget.getBoundingClientRect();
  longPressTimer = setTimeout(() => {
    longPressActivated = true;
    activeTokenKey.value = key;
    showTooltipForWord(word, rect);
  }, LONG_PRESS_DELAY);
};

const onWordPointerUp = () => {
  clearTimeout(longPressTimer);
  longPressTimer = null;
};

const onWordPointerCancel = () => {
  clearTimeout(longPressTimer);
  longPressTimer = null;
  longPressActivated = false;
};

const onWordClick = (word, event) => {
  event.stopPropagation();

  if (longPressActivated) {
    longPressActivated = false;
    return;
  }

  // Hide tooltip when tapping a different word to play audio
  if (tooltip.visible) {
    tooltip.visible = false;
    activeTokenKey.value = null;
  }

  if ('speechSynthesis' in window) {
    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(word + '.');
    utterance.lang = 'en-US';
    utterance.rate = 0.8;
    window.speechSynthesis.speak(utterance);
  }
};

const hideTooltip = () => {
  tooltip.visible = false;
  activeTokenKey.value = null;
};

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

onMounted(() => {
  document.addEventListener('click', hideTooltip);
});

onBeforeUnmount(() => {
  if (audioRef.value) audioRef.value.pause();
  document.removeEventListener('click', hideTooltip);
  clearTimeout(longPressTimer);
});
</script>
