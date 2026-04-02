<template>
  <div class="relative w-full bg-black overflow-hidden aspect-video">
    <div
      v-show="isLoading"
      class="absolute inset-0 z-10 grid place-items-center bg-black/70 pointer-events-none"
    >
      <div class="flex flex-col items-center gap-3">
        <svg
          class="h-12 w-12 text-white animate-spin"
          viewBox="0 0 24 24"
          fill="none"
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
            class="opacity-90"
            fill="currentColor"
            d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"
          />
        </svg>
        <div class="text-white/90 text-sm font-semibold">Loading...</div>
      </div>
    </div>

    <video
      ref="videoRef"
      class="absolute inset-0 w-full h-full"
      :class="isLoading ? 'opacity-0' : 'opacity-100'"
      controls
      autoplay
      :loop="loop"
      controlsList="nodownload"
      disablePictureInPicture
      playsinline
      preload="auto"
      :src="src"
      @loadstart="handleLoadStart"
      @loadeddata="handleLoaded"
      @canplay="handleLoaded"
      @error="handleError"
      @ended="$emit('ended')"
    >
      <slot />
    </video>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { pauseOtherVideos } from '@/composables/useStoryExclusiveVideo';

const props = defineProps({
  src: { type: String, required: true },
  loop: { type: Boolean, default: false },
});

const emit = defineEmits(['ended']);

const videoRef = ref(null);
const isLoading = ref(true);

function playWhenReady() {
  const el = videoRef.value;
  if (!el) {
    return;
  }
  pauseOtherVideos(el);
  const run = () => {
    pauseOtherVideos(el);
    el.play().catch(() => {});
  };
  if (el.readyState >= 2) {
    run();
  } else {
    el.addEventListener('canplay', run, { once: true });
  }
}

const handleLoadStart = () => {
  isLoading.value = true;
};

const handleLoaded = () => {
  isLoading.value = false;
  playWhenReady();
};

const handleError = () => {
  isLoading.value = false;
};

defineExpose({
  play: () => videoRef.value?.play(),
  pause: () => videoRef.value?.pause(),
  currentTime: time => {
    if (videoRef.value) {
      videoRef.value.currentTime = time;
    }
  },
});

onMounted(() => {
  isLoading.value = true;
  nextTick(() => {
    requestAnimationFrame(() => {
      playWhenReady();
    });
  });
});
</script>
