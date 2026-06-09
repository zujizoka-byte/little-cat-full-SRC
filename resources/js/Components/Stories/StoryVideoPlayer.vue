<template>
  <div
    class="relative w-full bg-black overflow-hidden group"
    :class="useAspectRatio ? 'aspect-video' : 'h-full'"
    ref="playerContainer"
    :style="{ '--story-subtitle-font-size': subtitleFontSizeCss }"
    @mousemove="handleMouseMove"
    @mouseleave="handleMouseLeave"
  >
    <!-- Loading Screen -->
    <div
      v-show="isLoading"
      class="absolute inset-0 z-10 grid place-items-center bg-black/70 pointer-events-none"
    >
      <div class="flex flex-col items-center gap-3">
        <svg
          class="h-10 w-10 md:h-12 md:w-12 text-white animate-spin"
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
        <div class="text-white/90 text-[10px] md:text-sm font-semibold">
          Loading...
        </div>
      </div>
    </div>

    <!-- Video Element -->
    <video
      ref="videoRef"
      class="absolute inset-0 w-full h-full"
      :class="[
        fit === 'cover' ? 'object-cover' : 'object-contain',
        isLoading ? 'opacity-0' : 'opacity-100',
      ]"
      :autoplay="autoplay"
      :loop="loop"
      controlsList="nodownload"
      disablePictureInPicture
      playsinline
      preload="auto"
      crossorigin="anonymous"
      :src="src"
      @loadstart="handleLoadStart"
      @loadedmetadata="handleLoadedMetadata"
      @loadeddata="handleLoadedData"
      @progress="handleBufferProgress"
      @canplay="handleLoaded"
      @error="handleError"
      @ended="$emit('ended')"
      @timeupdate="handleTimeUpdate"
      @play="isPlaying = true"
      @pause="isPlaying = false"
      @click="handleVideoClick"
    >
      <slot />
    </video>

    <!-- Overlay slot: nội dung này nằm trong playerContainer nên vẫn hiển thị khi fullscreen -->
    <slot name="overlay" />

    <!-- Custom Controls UI -->
    <!-- Made the whole control bar smaller and compact -->
    <div
      v-if="!hideControls"
      class="absolute bottom-0 left-0 right-0 z-20 px-2 sm:px-3 pb-2 sm:pb-3 pt-12 bg-gradient-to-t from-black/80 to-transparent transition-opacity duration-300"
      :class="showControls ? 'opacity-100' : 'opacity-0 pointer-events-none'"
    >
      <div
        class="flex flex-col gap-1 sm:gap-1.5 max-w-screen-xl mx-auto backdrop-blur-[10px] bg-white/10 rounded-xl p-1 md:p-1.5 border border-white/20 shadow-lg"
      >
        <!-- Progress Bar -->
        <div
          class="group/progress relative w-full h-1 md:h-1.5 cursor-pointer bg-white/20 rounded-full overflow-hidden hover:h-1.5 md:hover:h-2 transition-all"
          @click="seek"
        >
          <!-- Buffered Video -->
          <div
            class="absolute top-0 left-0 h-full bg-white/30 rounded-full pointer-events-none overflow-hidden"
            :style="{ width: `${bufferedPercent}%` }"
          ></div>
          <!-- Current Progress -->
          <div
            class="absolute top-0 left-0 h-full bg-sky-500 rounded-full group-hover/progress:bg-sky-400 transition-colors pointer-events-none"
            :style="{ width: `${progressPercent}%` }"
          ></div>
        </div>

        <!-- Controls Row -->
        <div class="flex items-center justify-between text-white">
          <div class="flex items-center gap-1 sm:gap-3">
            <!-- Previous Lesson Button -->
            <button
              @click="$emit('prev-lesson')"
              class="hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
              title="Previous lesson"
              aria-label="Previous lesson"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5 fill-current"
                viewBox="0 0 24 24"
              >
                <path d="M15.41 7.41L14 6l-6 6 6 6 1.41-1.41L10.83 12z" />
              </svg>
            </button>

            <!-- Play/Pause Button -->
            <button
              @click="togglePlay"
              class="hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
            >
              <svg
                v-if="!isPlaying"
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5 fill-current"
                viewBox="0 0 24 24"
              >
                <path d="M8 5v14l11-7z" />
              </svg>
              <svg
                v-else
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5 fill-current"
                viewBox="0 0 24 24"
              >
                <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
              </svg>
            </button>

            <!-- Next Lesson Button -->
            <button
              @click="$emit('next-lesson')"
              class="hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
              title="Next lesson"
              aria-label="Next lesson"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5 fill-current"
                viewBox="0 0 24 24"
              >
                <path d="M10 6L8.59 7.41 13.17 12l-4.58 4.59L10 18l6-6z" />
              </svg>
            </button>

            <!-- Volume/Mute Button -->
            <div
              class="flex items-center group/volume relative hidden sm:flex"
              @mouseenter="showVolumeSlider = true"
              @mouseleave="showVolumeSlider = false"
            >
              <button
                @click="toggleMute"
                class="hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
              >
                <svg
                  v-if="isMuted || currentVolume === 0"
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-4 w-4 md:h-5 md:w-5 fill-current"
                  viewBox="0 0 24 24"
                >
                  <path
                    d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"
                  />
                </svg>
                <svg
                  v-else
                  xmlns="http://www.w3.org/2000/svg"
                  class="h-4 w-4 md:h-5 md:w-5 fill-current"
                  viewBox="0 0 24 24"
                >
                  <path
                    d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"
                  />
                </svg>
              </button>
              <!-- Horizontal Slider with smooth animation -->
              <div
                class="w-0 overflow-hidden flex items-center transition-all duration-300 ease-out"
                :class="showVolumeSlider ? 'w-16 sm:w-20 ml-1' : ''"
              >
                <input
                  type="range"
                  min="0"
                  max="1"
                  step="0.05"
                  class="w-full h-1 rounded-full bg-white/30 appearance-none accent-sky-500 cursor-pointer"
                  v-model.number="currentVolume"
                  @input="handleVolumeInput"
                  title="Volume"
                />
              </div>
            </div>

            <!-- Time Display -->
            <div
              class="text-[10px] md:text-xs font-medium tracking-wide drop-shadow-md ml-1 sm:ml-0 font-mono"
            >
              {{ formatTime(currentTime) }}
              <span class="text-white/40 mx-0.5">/</span>
              <span class="text-white/80">{{ formatTime(duration) }}</span>
            </div>
          </div>

          <div class="flex items-center gap-0.5 md:gap-1">
            <!-- CC Toggle -->
            <button
              @click="toggleCC"
              class="px-1.5 py-0.5 md:px-2 md:py-1 mr-0.5 check-control rounded text-[9px] md:text-[10px] font-bold border transition-all outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
              :class="
                isCCEnabled
                  ? 'bg-sky-500 border-sky-400 text-white'
                  : 'border-white/30 hover:bg-white/20 text-white/80'
              "
            >
              CC
            </button>

            <!-- Repeat Toggle -->
            <button
              @click="$emit('toggle-repeat')"
              class="hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation flex"
              :class="
                isRepeatEnabled
                  ? 'text-sky-500'
                  : 'text-white/60 hover:text-white'
              "
              title="Repeat one"
              aria-label="Repeat"
            >
              <svg
                class="h-4 w-4 md:h-5 md:w-5 shrink-0"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
              >
                <polyline points="17 1 21 5 17 9" />
                <path d="M3 11V9a4 4 0 0 1 4-4h14" />
                <polyline points="7 23 3 19 7 15" />
                <path d="M21 13v2a4 4 0 0 1-4 4H3" />
                <text
                  x="12"
                  y="15.5"
                  font-size="8"
                  font-weight="700"
                  text-anchor="middle"
                  fill="currentColor"
                  stroke="none"
                  font-family="system-ui, sans-serif"
                >
                  1
                </text>
              </svg>
            </button>

            <!-- Theater Mode (toggle desktop sidebar) -->
            <button
              @click="toggleTheaterMode"
              class="hidden sm:flex hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation"
              title="Theater mode"
              aria-label="Theater mode"
            >
              <svg
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5"
                fill="none"
                viewBox="0 0 24 24"
                stroke="currentColor"
                stroke-width="2"
              >
                <rect x="3" y="5" width="18" height="14" rx="2" ry="2" />
                <line x1="8" y1="5" x2="8" y2="19" />
              </svg>
            </button>

            <!-- Playback Speed Control -->
            <select
              v-model.number="playbackRate"
              @change="handlePlaybackRateChange"
              class="bg-black/40 text-white text-xs rounded px-2 py-1 border border-white/20 focus:outline-none focus:ring-2 focus:ring-sky-500"
            >
              <option v-for="rate in playbackRates" :key="rate" :value="rate">
                {{ rate }}x
              </option>
            </select>

            <!-- Fullscreen Toggle -->
            <button
              @click="toggleFullscreen"
              class="hover:bg-white/20 p-1 md:p-1.5 rounded-full transition-colors outline-none focus:ring-2 focus:ring-sky-500 touch-manipulation ml-0.5"
            >
              <svg
                v-if="!isFullscreen"
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5 fill-current"
                viewBox="0 0 24 24"
              >
                <path
                  d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"
                />
              </svg>
              <svg
                v-else
                xmlns="http://www.w3.org/2000/svg"
                class="h-4 w-4 md:h-5 md:w-5 fill-current"
                viewBox="0 0 24 24"
              >
                <path
                  d="M5 16h3v3h2v-5H5v2zm3-8H5v2h5V5H8v3zm6 11h2v-3h3v-2h-5v5zm2-11V5h-2v5h5V8h-3z"
                />
              </svg>
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import {
  ref,
  onMounted,
  onBeforeUnmount,
  nextTick,
  computed,
  watch,
} from 'vue';
import { pauseOtherVideos } from '@/composables/useStoryExclusiveVideo';

// Playback Rate
const playbackRates = [0.5, 0.75, 0.8, 0.9, 1, 1.25, 1.5, 2];
const playbackRate = ref(1);

const handlePlaybackRateChange = () => {
  if (videoRef.value) {
    videoRef.value.playbackRate = playbackRate.value;
  }
};

const props = defineProps({
  src: { type: String, required: true },
  autoplay: { type: Boolean, default: true },
  loop: { type: Boolean, default: false },
  isRepeatEnabled: { type: Boolean, default: false },
  hideControls: { type: Boolean, default: false },
  disableClickToggle: { type: Boolean, default: false },
  useAspectRatio: { type: Boolean, default: true },
  fit: { type: String, default: 'contain' }, // contain|cover
  subtitleFontSize: { type: Number, default: null },
  /** Lồng tiếng: mobile thỉnh thoảng lỗi tải lần đầu — gọi `load()` thử thêm 1 lần. */
  retryOnLoadError: { type: Boolean, default: false },
});

const emit = defineEmits([
  'ended',
  'timeupdate',
  'prev-lesson',
  'next-lesson',
  'toggle-repeat',
]);

// Refs
const playerContainer = ref(null);
const videoRef = ref(null);

// UI State
const isLoading = ref(true);
const isPlaying = ref(false);
const duration = ref(0);
const currentTime = ref(0);
const isMuted = ref(false);
const currentVolume = ref(1); // Mức volume hiện tại (0 -> 1)
const showVolumeSlider = ref(false);
const isFullscreen = ref(false);
const isCCEnabled = ref(false);
const hasUserSetCCPreference = ref(false);
const forceHideControls = ref(false);

const mouseIdleTimeout = ref(null);
const isMouseIdle = ref(false);
const loadErrorRetryCount = ref(0);
/** Một số thiết bị (iOS) sau F5: canplay chậm/không tới; dùng load() hậu kiểm lần. */
let nudgeLoadTimeoutId = 0;

// Computed
const progressPercent = computed(() => {
  if (duration.value === 0) return 0;
  return (currentTime.value / duration.value) * 100;
});

const bufferedPercent = computed(() => {
  if (duration.value === 0) return 0;
  let highestBuffered = 0;
  if (videoRef.value && videoRef.value.buffered.length > 0) {
    highestBuffered = videoRef.value.buffered.end(
      videoRef.value.buffered.length - 1
    );
  }
  return (highestBuffered / duration.value) * 100;
});

const showControls = computed(() => {
  if (forceHideControls.value && isPlaying.value) {
    return false;
  }

  return !isPlaying.value || !isMouseIdle.value || showVolumeSlider.value;
});

const subtitleFontSizeCss = computed(() => {
  if (
    typeof props.subtitleFontSize === 'number' &&
    props.subtitleFontSize > 0
  ) {
    return `${props.subtitleFontSize}px`;
  }
  return null;
});

// Format time utility
const formatTime = seconds => {
  if (!seconds || isNaN(seconds)) return '0:00';
  const h = Math.floor(seconds / 3600);
  const m = Math.floor((seconds % 3600) / 60);
  const s = Math.floor(seconds % 60);
  if (h > 0) {
    return `${h}:${m.toString().padStart(2, '0')}:${s.toString().padStart(2, '0')}`;
  }
  return `${m}:${s.toString().padStart(2, '0')}`;
};

// Initial Setup
function playWhenReady() {
  if (!props.autoplay) {
    return;
  }

  const el = videoRef.value;
  if (!el) return;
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

// Event Handlers
const handleLoadStart = () => {
  isLoading.value = true;
};

const handleLoadedMetadata = () => {
  if (videoRef.value) {
    duration.value = videoRef.value.duration || 0;
  }
};

const handleLoadedData = () => {
  clearNudgeLoadTimeout();
  isLoading.value = false;
  if (videoRef.value) {
    duration.value = videoRef.value.duration || 0;
  }
  setupCC();
  playWhenReady();
};

const handleBufferProgress = () => {
  const el = videoRef.value;
  if (el && el.buffered && el.buffered.length > 0) {
    isLoading.value = false;
  }
};

const handleLoaded = () => {
  clearNudgeLoadTimeout();
  isLoading.value = false;
  if (videoRef.value) {
    duration.value = videoRef.value.duration || 0;
    // Check CC mode initially
    setupCC();
  }
  playWhenReady();
};

const handleError = () => {
  isLoading.value = false;
  const el = videoRef.value;
  if (
    props.retryOnLoadError &&
    el &&
    props.src &&
    loadErrorRetryCount.value < 1
  ) {
    loadErrorRetryCount.value += 1;
    isLoading.value = true;
    nextTick(() => {
      el.load();
    });
  }
};

watch(
  () => props.src,
  () => {
    loadErrorRetryCount.value = 0;
    hasUserSetCCPreference.value = false;
    isCCEnabled.value = false;
    clearNudgeLoadTimeout();
    if (typeof window !== 'undefined' && props.src) {
      scheduleNudgeLoad();
    }
  }
);

const clearNudgeLoadTimeout = () => {
  if (nudgeLoadTimeoutId && typeof window !== 'undefined') {
    clearTimeout(nudgeLoadTimeoutId);
  }
  nudgeLoadTimeoutId = 0;
};

const scheduleNudgeLoad = () => {
  if (typeof window === 'undefined') {
    return;
  }
  clearNudgeLoadTimeout();
  nudgeLoadTimeoutId = window.setTimeout(() => {
    nudgeLoadTimeoutId = 0;
    const el = videoRef.value;
    if (!el || !props.src || !isLoading.value) {
      return;
    }
    if (el.readyState >= 2) {
      return;
    }
    if (el.error) {
      return;
    }
    try {
      el.load();
    } catch {
      // ignore
    }
  }, 1800);
};

const handleTimeUpdate = () => {
  if (videoRef.value) {
    currentTime.value = videoRef.value.currentTime;
    emit('timeupdate', currentTime.value);
  }
};

const handleVideoClick = () => {
  if (props.disableClickToggle) {
    return;
  }
  forceHideControls.value = false;

  // Click vào video thì tắt hết các options đang mở
  if (showVolumeSlider.value) {
    showVolumeSlider.value = false;
  }

  // Hành vi toggle play/pause nếu click vào video
  // Nhưng nếu người dùng đang cố ấn đóng các options thì ta có thể không pause,
  // nhưng thường người dùng kỳ vọng click ngoài sẽ pause video luôn.
  togglePlay();
};

// Controls
const togglePlay = () => {
  const el = videoRef.value;
  if (!el) return;
  if (el.paused) {
    pauseOtherVideos(el);
    el.play().catch(() => {});
  } else {
    el.pause();
  }
};

const handleVolumeInput = () => {
  if (videoRef.value) {
    videoRef.value.volume = currentVolume.value;
    if (currentVolume.value > 0) {
      videoRef.value.muted = false;
      isMuted.value = false;
    } else {
      videoRef.value.muted = true;
      isMuted.value = true;
    }
  }
};

const toggleMute = () => {
  if (videoRef.value) {
    videoRef.value.muted = !videoRef.value.muted;
    isMuted.value = videoRef.value.muted;

    // Nếu huỷ mute mà volume bằng 0 thì kéo lên 1 (100%)
    if (!isMuted.value && currentVolume.value === 0) {
      currentVolume.value = 1;
      videoRef.value.volume = 1;
    }
  }
};

const seek = e => {
  const rect = e.currentTarget.getBoundingClientRect();
  const clickPos = (e.clientX - rect.left) / rect.width;
  if (videoRef.value && duration.value) {
    videoRef.value.currentTime = clickPos * duration.value;
    currentTime.value = videoRef.value.currentTime;
  }
};

// CC Subtitles
const syncTextTrackMode = () => {
  const tracks = videoRef.value?.textTracks;
  if (!tracks || tracks.length === 0) {
    return;
  }

  const mode = isCCEnabled.value ? 'showing' : 'hidden';
  for (let i = 0; i < tracks.length; i++) {
    tracks[i].mode = mode;
  }
};

const setupCC = () => {
  const tracks = videoRef.value?.textTracks;
  if (!tracks || tracks.length === 0) {
    return;
  }

  if (hasUserSetCCPreference.value) {
    syncTextTrackMode();
    return;
  }

  const isShowing = Array.from(tracks).some(t => t.mode === 'showing');
  if (!isShowing) {
    tracks[0].mode = 'showing';
  }
  isCCEnabled.value = true;
};

const toggleCC = () => {
  const tracks = videoRef.value?.textTracks;
  if (tracks && tracks.length > 0) {
    hasUserSetCCPreference.value = true;
    isCCEnabled.value = !isCCEnabled.value;
    syncTextTrackMode();
  } else {
    console.warn('No subtitles available.');
  }
};

const toggleTheaterMode = () => {
  if (typeof window === 'undefined') {
    return;
  }
  window.dispatchEvent(new CustomEvent('app:toggle-desktop-sidebar'));
};

// Fullscreen
const toggleFullscreen = () => {
  if (!document.fullscreenElement) {
    playerContainer.value?.requestFullscreen().catch(err => {
      console.warn(`Error attempting to enable fullscreen: ${err.message}`);
    });
  } else {
    document.exitFullscreen();
  }
};

const handleFullscreenChange = () => {
  isFullscreen.value = !!document.fullscreenElement;
};

// Mouse Inactivity for Auto-Hide
const resetIdleTimer = () => {
  isMouseIdle.value = false;
  clearTimeout(mouseIdleTimeout.value);
  if (isPlaying.value) {
    mouseIdleTimeout.value = setTimeout(() => {
      if (!showVolumeSlider.value) {
        isMouseIdle.value = true;
      }
    }, 2500);
  }
};

const handleMouseMove = () => {
  forceHideControls.value = false;
  resetIdleTimer();
};

const handleMouseLeave = () => {
  if (isPlaying.value && !showVolumeSlider.value) {
    isMouseIdle.value = true;
  }
};

// Expose methods for parent
defineExpose({
  play: () => videoRef.value?.play(),
  pause: () => videoRef.value?.pause(),
  getVideoElement: () => videoRef.value,
  getContainerElement: () => playerContainer.value,
  currentTime: time => {
    if (videoRef.value) {
      videoRef.value.currentTime = time;
    }
  },
  playFromStep: time => {
    const el = videoRef.value;
    if (!el) return;

    const target = Math.max(0, Number(time) || 0);

    forceHideControls.value = true;
    isMouseIdle.value = true;
    showVolumeSlider.value = false;
    syncTextTrackMode();

    const startPlayback = () => {
      syncTextTrackMode();
      pauseOtherVideos(el);
      el.play().catch(() => {});
    };

    const seekToTarget = () => {
      if (Math.abs(el.currentTime - target) < 0.12) {
        currentTime.value = el.currentTime;
        startPlayback();
        return;
      }

      let settled = false;

      const finish = () => {
        if (settled) {
          return;
        }
        settled = true;
        cleanup();
        currentTime.value = el.currentTime;
        startPlayback();
      };

      const cleanup = () => {
        clearTimeout(timeoutId);
        el.removeEventListener('seeked', onSeeked);
      };

      const onSeeked = () => {
        if (Math.abs(el.currentTime - target) > 0.6) {
          return;
        }
        finish();
      };

      const timeoutId = setTimeout(finish, 4500);

      el.pause();
      el.addEventListener('seeked', onSeeked);
      el.currentTime = target;
      currentTime.value = target;
    };

    if (el.readyState >= 1) {
      seekToTarget();
      return;
    }

    const onMetadata = () => {
      el.removeEventListener('loadedmetadata', onMetadata);
      seekToTarget();
    };

    el.addEventListener('loadedmetadata', onMetadata);
  },
  isCCEnabled: () => isCCEnabled.value,
});

onMounted(() => {
  document.addEventListener('fullscreenchange', handleFullscreenChange);

  nextTick(() => {
    requestAnimationFrame(() => {
      const el = videoRef.value;
      if (el) {
        if (el.readyState >= 2) {
          isLoading.value = false;
          duration.value = el.duration || 0;
          setupCC();
          // Đặt playbackRate khi video đã sẵn sàng
          el.playbackRate = playbackRate.value;
        } else {
          isLoading.value = true;
        }
        scheduleNudgeLoad();
      }
      playWhenReady();
    });
  });
});

onBeforeUnmount(() => {
  clearNudgeLoadTimeout();
  document.removeEventListener('fullscreenchange', handleFullscreenChange);
  clearTimeout(mouseIdleTimeout.value);
});
</script>

<style scoped>
/* Range slider styling cho mượt hơn trên Webkit (Chrome/Safari) */
input[type='range'] {
  appearance: none;
  -webkit-appearance: none;
  background: transparent;
}

input[type='range']::-webkit-slider-thumb {
  -webkit-appearance: none;
  height: 12px;
  width: 12px;
  border-radius: 50%;
  background: #0ea5e9;
  /* sky-500 */
  cursor: pointer;
  margin-top: -4px;
  /* Center thumb */
  box-shadow: 0 0 4px rgba(0, 0, 0, 0.3);
}

input[type='range']::-webkit-slider-runnable-track {
  width: 100%;
  height: 4px;
  cursor: pointer;
  background: rgba(255, 255, 255, 0.3);
  border-radius: 2px;
}

input[type='range']:focus::-webkit-slider-runnable-track {
  background: rgba(255, 255, 255, 0.5);
}

/* Mozilla Firefox */
input[type='range']::-moz-range-thumb {
  height: 12px;
  width: 12px;
  border-radius: 50%;
  background: #0ea5e9;
  cursor: pointer;
  border: none;
}

input[type='range']::-moz-range-track {
  width: 100%;
  height: 4px;
  cursor: pointer;
  background: rgba(255, 255, 255, 0.3);
  border-radius: 2px;
}

/* Thể hiện subtitle với thẻ track */
video::-webkit-media-text-track-display {
  /* Đẩy text-track (phụ đề) gốc lên trên để không bao giờ bị đè bởi toolbar */
  transform: translateY(-4rem) !important;
}

video::cue {
  background-color: rgba(0, 0, 0, 0.7);
  color: #fbbf24;
  /* amber-400 */
  font-family:
    ui-sans-serif,
    system-ui,
    -apple-system,
    BlinkMacSystemFont,
    'Segoe UI',
    Roboto,
    'Helvetica Neue',
    Arial,
    sans-serif;
  font-size: var(--story-subtitle-font-size, 2.6rem);
  font-weight: 600;
  border-radius: 4px;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8);
}

@media (max-width: 640px) {
  video::cue {
    font-size: var(--story-subtitle-font-size, 1.2rem);
  }
}
</style>
