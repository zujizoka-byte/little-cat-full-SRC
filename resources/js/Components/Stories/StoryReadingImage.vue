<template>
  <div class="flex flex-col min-h-0 bg-gray-50/50">
    <!-- Video Frame Container (Large, No Rounded Corners) -->
    <div class="relative w-full bg-black shadow-lg">
      <div class="mx-auto max-w-7xl">
        <video
          ref="videoRef"
          :src="videoSrc"
          class="aspect-video w-full"
          playsinline
          muted
          @loadedmetadata="onVideoLoaded"
        ></video>
      </div>

      <!-- Step Progress Bar -->
      <div
        class="absolute bottom-0 left-0 h-1.5 w-full bg-black/20 backdrop-blur-sm"
      >
        <div
          class="h-full bg-sky-500 transition-all duration-300 ease-out shadow-[0_0_8px_rgba(14,165,233,0.5)]"
          :style="{
            width: `${((currentStepIndex + 1) / steps.length) * 100}%`,
          }"
        ></div>
      </div>

      <!-- Step Counter Overlay -->
      <div
        class="absolute right-4 top-4 rounded-full bg-black/40 px-3 py-1.5 text-xs font-bold text-white backdrop-blur-md ring-1 ring-white/20"
      >
        {{ currentStepIndex + 1 }} / {{ steps.length }}
      </div>
    </div>

    <!-- Content & Navigation Area -->
    <div
      class="mx-auto flex w-full max-w-4xl flex-1 flex-col px-4 py-4 sm:px-6"
    >
      <!-- Text & Primary Controls -->
      <div v-if="currentStep" class="flex-1">
        <div class="flex flex-row items-center gap-4 sm:gap-6">
          <!-- Compact Speaker Button -->
          <button
            type="button"
            class="group relative flex h-12 w-12 shrink-0 cursor-pointer items-center justify-center rounded-xl bg-white text-sky-600 shadow-md ring-1 ring-gray-100 transition-all hover:-translate-y-0.5 hover:shadow-xl active:translate-y-0 active:shadow-md"
            @click="playCurrentStepAudio"
            aria-label="Play audio"
          >
            <div
              class="absolute inset-0 scale-95 rounded-xl bg-sky-50 opacity-0 transition-all group-hover:scale-100 group-hover:opacity-100"
            ></div>
            <svg
              class="relative h-6 w-6 transition-transform group-hover:scale-110"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11 5L6 9H3v6h3l5 4V5z"
              />
              <path
                v-if="isPlaying"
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

          <!-- Text Content -->
          <div class="min-w-0 flex-1">
            <div
              class="whitespace-pre-line text-xl font-medium leading-relaxed text-gray-900 sm:text-2xl sm:leading-snug"
            >
              <template
                v-for="(token, tokenIndex) in tokenize(
                  currentStep.content || ''
                )"
                :key="`token-${tokenIndex}`"
              >
                <button
                  v-if="isWord(token)"
                  type="button"
                  class="inline-block rounded-md px-1 text-left transition-colors hover:bg-amber-100 hover:text-amber-900 focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2"
                  @click="onWordClick(token)"
                >
                  {{ token }}
                </button>
                <span v-else class="text-gray-400">{{ token }}</span>
              </template>
            </div>
          </div>

          <!-- Desktop Navigation Controls -->
          <div class="hidden sm:flex items-center gap-2 shrink-0">
            <button
              @click="prevStep"
              :disabled="currentStepIndex === 0"
              class="flex h-10 w-16 items-center justify-center rounded-xl border border-gray-200 bg-white text-gray-700 shadow-sm transition-all hover:border-gray-300 hover:bg-gray-50 active:scale-95 disabled:opacity-20 disabled:cursor-not-allowed"
              aria-label="Previous step"
            >
              <svg
                class="h-5 w-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M15 19l-7-7 7-7"
                />
              </svg>
            </button>
            <button
              @click="nextStep"
              :disabled="currentStepIndex === steps.length - 1"
              class="flex h-10 w-20 items-center justify-center rounded-xl bg-sky-600 text-white shadow-lg shadow-sky-100 transition-all hover:bg-sky-700 active:scale-95 disabled:opacity-20 disabled:cursor-not-allowed"
              aria-label="Next step"
            >
              <svg
                class="h-6 w-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 5l7 7-7 7"
                />
              </svg>
            </button>
          </div>
        </div>

        <!-- Mobile Navigation Row -->
        <div class="flex sm:hidden mt-6 items-center justify-between gap-4">
          <button
            @click="prevStep"
            :disabled="currentStepIndex === 0"
            class="flex flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white py-2 text-gray-700 shadow-sm transition-all active:scale-95 disabled:opacity-20"
          >
            <svg
              class="h-5 w-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 19l-7-7 7-7"
              />
            </svg>
          </button>
          <button
            @click="nextStep"
            :disabled="currentStepIndex === steps.length - 1"
            class="flex-1 flex items-center justify-center gap-2 rounded-xl bg-sky-600 py-2 text-white shadow-lg transition-all active:scale-95 disabled:opacity-20"
          >
            <svg
              class="h-6 w-6"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M9 5l7 7-7 7"
              />
            </svg>
          </button>
        </div>
      </div>

      <!-- Footer Hints -->
      <div v-if="currentStep" class="mt-auto pt-4">
        <p
          class="text-center text-xs font-medium text-gray-400 hidden sm:block"
        >
          Sử dụng phím
          <kbd
            class="rounded border border-gray-200 bg-white px-1 font-sans shadow-sm"
            >←</kbd
          >
          và
          <kbd
            class="rounded border border-gray-200 bg-white px-1 font-sans shadow-sm"
            >→</kbd
          >
          để đổi trang
        </p>
      </div>

      <div v-else class="py-12 text-center">
        <p class="text-gray-500 font-medium">
          Chưa có nội dung reading cho lesson này.
        </p>
      </div>

      <!-- Hidden audio for playing step -->
      <audio
        ref="audioRef"
        :src="videoSrc"
        class="hidden"
        @timeupdate="handleTimeUpdate"
        @ended="onAudioEnded"
      ></audio>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount, watch } from 'vue';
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

const videoRef = ref(null);
const audioRef = ref(null);
const currentStepIndex = ref(0);
const isPlaying = ref(false);
let endTimeTarget = null;

const currentStep = computed(() => props.steps[currentStepIndex.value]);

const onVideoLoaded = () => {
  seekToCurrentStep();
};

const seekToCurrentStep = () => {
  if (!videoRef.value || !currentStep.value) return;
  const startTime = parseToSeconds(currentStep.value.start_time);
  // Cộng thêm 1 giây để lấy được khung hình rõ nét hơn sau khi chuyển cảnh
  videoRef.value.currentTime = startTime + 1.5;
};

const nextStep = () => {
  if (currentStepIndex.value < props.steps.length - 1) {
    currentStepIndex.value++;
    stopAudio();
    seekToCurrentStep();
  }
};

const prevStep = () => {
  if (currentStepIndex.value > 0) {
    currentStepIndex.value--;
    stopAudio();
    seekToCurrentStep();
  }
};

const handleKeydown = e => {
  if (e.key === 'ArrowRight') nextStep();
  if (e.key === 'ArrowLeft') prevStep();
};

const playCurrentStepAudio = () => {
  if (!audioRef.value || !currentStep.value) return;

  if (isPlaying.value) {
    stopAudio();
    return;
  }

  const startTime = parseToSeconds(currentStep.value.start_time);
  const endTime = parseToSeconds(currentStep.value.end_time);

  endTimeTarget = endTime;
  audioRef.value.currentTime = startTime;
  isPlaying.value = true;
  audioRef.value.play().catch(() => {
    isPlaying.value = false;
  });
};

const stopAudio = () => {
  if (audioRef.value) {
    audioRef.value.pause();
    isPlaying.value = false;
    endTimeTarget = null;
  }
};

const handleTimeUpdate = () => {
  if (
    endTimeTarget !== null &&
    audioRef.value &&
    audioRef.value.currentTime >= endTimeTarget
  ) {
    stopAudio();
  }
};

const onAudioEnded = () => {
  isPlaying.value = false;
};

const tokenize = line => {
  if (!line) return [];
  const tokens = line.match(/[\p{L}\p{N}'']+|[^\p{L}\p{N}'']+/gu);
  return tokens ?? [line];
};

const isWord = token => /^[\p{L}\p{N}'']+$/u.test(token);

const onWordClick = word => {
  if (!('speechSynthesis' in window)) return;
  window.speechSynthesis.cancel();
  const utterance = new SpeechSynthesisUtterance(word + '.');
  utterance.lang = 'en-US';
  utterance.rate = 0.8;
  window.speechSynthesis.speak(utterance);
};

watch(currentStepIndex, () => {
  seekToCurrentStep();
});

onMounted(() => {
  if (videoRef.value && videoRef.value.readyState >= 2) {
    seekToCurrentStep();
  }
  window.addEventListener('keydown', handleKeydown);
});

onBeforeUnmount(() => {
  window.removeEventListener('keydown', handleKeydown);
  stopAudio();
});
</script>

<style scoped>
.aspect-video {
  aspect-ratio: 16 / 9;
}
</style>
