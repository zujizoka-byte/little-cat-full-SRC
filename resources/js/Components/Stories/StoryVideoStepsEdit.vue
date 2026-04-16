<template>
  <div
    class="fixed inset-0 z-[60] flex flex-col bg-slate-50 overflow-hidden font-sans"
  >
    <!-- Header: Focused Action Bar -->
    <header
      class="flex items-center justify-between bg-white border-b border-gray-200 px-4 py-3 shadow-sm shrink-0"
    >
      <div class="flex items-center gap-3">
        <div class="p-2 bg-sky-50 rounded-lg">
          <svg
            class="w-5 h-5 text-sky-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
            />
          </svg>
        </div>
        <div>
          <h2 class="text-base font-bold text-gray-900 leading-tight">
            Reading Practice Editor
          </h2>
          <p
            class="text-[11px] font-medium text-gray-500 uppercase tracking-wider"
          >
            {{ editableSteps.length }} steps to sync
          </p>
        </div>
      </div>

      <div class="flex items-center gap-2">
        <!-- Status Notification -->
        <Transition
          enter-active-class="transition duration-300 ease-out"
          enter-from-class="transform translate-y-2 opacity-0"
          enter-to-class="transform translate-y-0 opacity-100"
          leave-active-class="transition duration-200 ease-in"
          leave-from-class="transform translate-y-0 opacity-100"
          leave-to-class="transform translate-y-2 opacity-0"
        >
          <div
            v-if="saveMessage"
            class="flex items-center gap-2 px-3 py-2 rounded-xl text-xs font-bold shadow-sm border"
            :class="
              saveMessage.type === 'success'
                ? 'bg-emerald-50 text-emerald-700 border-emerald-100'
                : 'bg-rose-50 text-rose-700 border-rose-100'
            "
          >
            <svg
              v-if="saveMessage.type === 'success'"
              class="w-3.5 h-3.5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M5 13l4 4L19 7"
              />
            </svg>
            <svg
              v-else
              class="w-3.5 h-3.5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
              />
            </svg>
            {{ saveMessage.text }}
          </div>
        </Transition>

        <button
          @click="$emit('close')"
          class="px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-xl transition-all"
        >
          Close
        </button>
        <button
          @click="handleSave"
          :disabled="isSaving"
          class="inline-flex items-center gap-2 px-6 py-2 bg-sky-500 text-white text-sm font-bold rounded-xl shadow-lg shadow-sky-500/25 hover:bg-sky-600 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed group/save"
        >
          <svg
            v-if="!isSaving"
            class="w-4 h-4 group-hover/save:rotate-12 transition-transform"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2.5"
              d="M5 13l4 4L19 7"
            />
          </svg>
          <svg
            v-else
            class="animate-spin h-4 w-4 text-white"
            xmlns="http://www.w3.org/2000/svg"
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
            ></circle>
            <path
              class="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            ></path>
          </svg>
          {{ isSaving ? 'Saving...' : 'Save Changes' }}
        </button>
      </div>
    </header>

    <!-- Main Content: Split Pane -->
    <main class="flex-1 flex flex-col lg:flex-row overflow-hidden">
      <!-- Player Pane (Left) -->
      <section
        class="w-full lg:w-[55%] h-auto lg:h-full bg-black flex flex-col shrink-0 lg:border-r lg:border-slate-800"
      >
        <div
          class="relative group bg-black w-full aspect-video"
          ref="playerContainer"
        >
          <!-- Loading Screen -->
          <div
            v-show="isLoading"
            class="absolute inset-0 z-10 grid place-items-center bg-black/70 pointer-events-none"
          >
            <div class="flex flex-col items-center gap-3">
              <svg
                class="h-10 w-10 text-white animate-spin"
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
            </div>
          </div>

          <!-- Video Element -->
          <video
            ref="videoRef"
            class="w-full h-full cursor-pointer transition-opacity duration-300 object-contain"
            :class="isLoading ? 'opacity-0' : 'opacity-100'"
            autoplay
            playsinline
            preload="auto"
            crossorigin="anonymous"
            :src="videoSrc"
            @loadstart="isLoading = true"
            @loadedmetadata="handleLoadedMetadata"
            @canplay="isLoading = false"
            @timeupdate="handleTimeUpdate"
            @play="isPlaying = true"
            @pause="isPlaying = false"
            @click="togglePlay"
          ></video>

          <!-- Live Reactive Subtitle Overlay -->
          <div
            v-if="activeSubtitleStep && isCCEnabled"
            class="absolute bottom-[18%] left-0 right-0 z-30 pointer-events-none flex justify-center px-4"
          >
            <div
              class="bg-black/80 text-amber-400 px-5 py-2.5 rounded-xl font-bold text-center text-xl md:text-2xl max-w-[90%] shadow-2xl border border-white/10 backdrop-blur-sm transition-all duration-200"
            >
              {{ activeSubtitleStep.content }}
            </div>
          </div>

          <!-- Custom Controls -->
          <div
            class="absolute bottom-0 left-0 right-0 z-20 px-3 pb-3 pt-12 bg-gradient-to-t from-black/80 to-transparent transition-opacity duration-300"
          >
            <div
              class="flex flex-col gap-1.5 backdrop-blur-[10px] bg-white/10 rounded-xl p-1.5 border border-white/20 shadow-lg"
            >
              <!-- Progress Bar (Increased height and Draggable) -->
              <div
                ref="progressContainer"
                class="group/progress relative w-full h-4 cursor-pointer bg-white/10 rounded-lg overflow-hidden transition-all hover:bg-white/20 select-none"
                @mousedown="handleDragStart"
              >
                <!-- Buffered Video -->
                <div
                  class="absolute top-0 left-0 h-full bg-white/20 pointer-events-none transition-all duration-300"
                  :style="{ width: `${bufferedPercent}%` }"
                ></div>
                <!-- Current Progress -->
                <div
                  class="absolute top-0 left-0 h-full bg-sky-500 shadow-[0_0_15px_rgba(14,165,233,0.5)] pointer-events-none"
                  :style="{ width: `${progressPercent}%` }"
                  :class="{ 'brightness-125': isDragging }"
                ></div>
                <!-- Current Time Marker (Small white bar at the end of progress) -->
                <div
                  class="absolute top-0 h-full w-1 bg-white shadow-sm pointer-events-none"
                  :style="{ left: `calc(${progressPercent}% - 2px)` }"
                ></div>
              </div>

              <!-- Controls Row -->
              <div class="flex items-center justify-between text-white px-1">
                <div class="flex items-center gap-3">
                  <button
                    @click="togglePlay"
                    class="hover:bg-white/20 p-1.5 rounded-full transition-colors outline-none"
                  >
                    <svg
                      v-if="!isPlaying"
                      class="h-5 w-5 fill-current"
                      viewBox="0 0 24 24"
                    >
                      <path d="M8 5v14l11-7z" />
                    </svg>
                    <svg
                      v-else
                      class="h-5 w-5 fill-current"
                      viewBox="0 0 24 24"
                    >
                      <path d="M6 19h4V5H6v14zm8-14v14h4V5h-4z" />
                    </svg>
                  </button>

                  <div class="flex items-center gap-2 group/volume">
                    <button
                      @click="toggleMute"
                      class="hover:bg-white/20 p-1.5 rounded-full transition-colors"
                    >
                      <svg
                        v-if="isMuted || currentVolume === 0"
                        class="h-5 w-5 fill-current"
                        viewBox="0 0 24 24"
                      >
                        <path
                          d="M16.5 12c0-1.77-1.02-3.29-2.5-4.03v2.21l2.45 2.45c.03-.2.05-.41.05-.63zm2.5 0c0 .94-.2 1.82-.54 2.64l1.51 1.51C20.63 14.91 21 13.5 21 12c0-4.28-2.99-7.86-7-8.77v2.06c2.89.86 5 3.54 5 6.71zM4.27 3L3 4.27 7.73 9H3v6h4l5 5v-6.73l4.25 4.25c-.67.52-1.42.93-2.25 1.18v2.06c1.38-.31 2.63-.95 3.69-1.81L19.73 21 21 19.73l-9-9L4.27 3zM12 4L9.91 6.09 12 8.18V4z"
                        />
                      </svg>
                      <svg
                        v-else
                        class="h-5 w-5 fill-current"
                        viewBox="0 0 24 24"
                      >
                        <path
                          d="M3 9v6h4l5 5V4L7 9H3zm13.5 3c0-1.77-1.02-3.29-2.5-4.03v8.05c1.48-.73 2.5-2.25 2.5-4.02zM14 3.23v2.06c2.89.86 5 3.54 5 6.71s-2.11 5.85-5 6.71v2.06c4.01-.91 7-4.49 7-8.77s-2.99-7.86-7-8.77z"
                        />
                      </svg>
                    </button>
                    <input
                      type="range"
                      min="0"
                      max="1"
                      step="0.05"
                      class="w-16 sm:w-20 h-1 rounded-full bg-white/30 appearance-none accent-sky-500 cursor-pointer opacity-0 group-hover/volume:opacity-100 transition-opacity"
                      v-model.number="currentVolume"
                      @input="videoRef.volume = currentVolume"
                    />
                  </div>

                  <div class="text-[11px] font-bold font-mono tracking-tight">
                    {{ formatTime(currentTime) }}
                    <span class="text-white/40">/</span>
                    {{ formatTime(duration) }}
                  </div>
                </div>

                <div class="flex items-center gap-1">
                  <button
                    @click="toggleCC"
                    class="px-2 py-1 rounded text-[10px] font-bold border transition-all"
                    :class="
                      isCCEnabled
                        ? 'bg-sky-500 border-sky-400'
                        : 'border-white/30 text-white/70 hover:bg-white/20'
                    "
                  >
                    CC
                  </button>
                  <button
                    @click="toggleFullscreen"
                    class="hover:bg-white/20 p-1.5 rounded-full transition-colors"
                  >
                    <svg class="h-5 w-5 fill-current" viewBox="0 0 24 24">
                      <path
                        d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"
                      />
                    </svg>
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Local Playback Status Bar -->
        <div
          class="bg-slate-900 px-4 py-2 border-t border-white/5 flex items-center justify-between overflow-hidden shrink-0"
        >
          <div class="flex items-center gap-2">
            <div
              class="h-2 w-2 rounded-full"
              :class="
                isStepSegmentPlaying
                  ? 'bg-emerald-500 animate-pulse'
                  : 'bg-slate-700'
              "
            ></div>
            <span
              class="text-[10px] font-bold text-slate-400 uppercase tracking-widest"
              >{{
                isStepSegmentPlaying ? 'Previewing Segment' : 'Video IDLE'
              }}</span
            >
          </div>
          <div v-if="activeLineId" class="text-[10px] font-mono text-sky-400">
            Editing Step #{{
              editableSteps.find(s => s.id === activeLineId)?.step
            }}
          </div>
        </div>
      </section>

      <!-- Editor Pane (Right) -->
      <section
        class="flex-1 overflow-y-auto bg-slate-50 scrollbar-thin scrollbar-thumb-gray-300"
      >
        <div class="max-w-3xl mx-auto p-4 lg:p-6 space-y-4 pb-20">
          <div
            v-for="(step, index) in editableSteps"
            :key="step.id"
            :id="'editor-step-' + step.id"
            class="group relative flex flex-col gap-4 rounded-2xl border bg-white p-4 transition-all duration-300 hover:shadow-md"
            :class="
              activeLineId === step.id
                ? 'border-sky-400 ring-2 ring-sky-100 scale-[1.01]'
                : 'border-gray-200 hover:border-sky-200'
            "
            @click="activeLineId = step.id"
          >
            <!-- Step Header Line -->
            <div class="flex items-center justify-between">
              <div class="flex items-center gap-3">
                <div
                  class="flex h-7 w-7 items-center justify-center rounded-full text-xs font-bold transition-colors"
                  :class="
                    activeLineId === step.id
                      ? 'bg-sky-500 text-white'
                      : 'bg-gray-100 text-gray-500'
                  "
                >
                  {{ step.step }}
                </div>
                <span
                  class="text-[10px] font-bold text-gray-400 uppercase tracking-widest"
                  >Step Details</span
                >
              </div>
              <div class="flex items-center gap-2">
                <button
                  @click.stop="previewStep(step)"
                  class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold transition-all"
                  :class="
                    isStepSegmentPlaying && activeLineId === step.id
                      ? 'bg-emerald-500 text-white shadow-lg shadow-emerald-500/20'
                      : 'bg-slate-100 text-slate-700 hover:bg-emerald-50 hover:text-emerald-700'
                  "
                >
                  <svg
                    class="w-3.5 h-3.5"
                    fill="currentColor"
                    viewBox="0 0 20 20"
                  >
                    <path
                      fill-rule="evenodd"
                      d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  PREVIEW
                </button>
                <button
                  @click.stop="removeStep(index)"
                  class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-[11px] font-bold text-rose-600 hover:bg-rose-50 transition-all border border-rose-100 hover:border-rose-200"
                  title="Remove Step"
                >
                  <svg
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2.5"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                </button>
              </div>
            </div>

            <div class="flex flex-col gap-4">
              <div class="flex items-center gap-3">
                <div class="relative flex-1 group/input">
                  <span
                    class="absolute left-3 top-1/2 -translate-y-1/2 text-[9px] font-black uppercase transition-colors"
                    :class="
                      syncTarget.stepId === step.id &&
                      syncTarget.field === 'start_time'
                        ? 'text-emerald-500'
                        : 'text-gray-400'
                    "
                    >Start</span
                  >
                  <input
                    type="text"
                    v-model="step.start_time"
                    @focus="setSyncTarget(step.id, 'start_time')"
                    class="block w-full rounded-xl border-gray-100 bg-gray-50 pl-14 pr-8 py-2.5 text-sm font-mono font-bold text-slate-700 focus:border-sky-500 focus:ring-0 focus:bg-white transition-all"
                    :class="{
                      'ring-2 ring-emerald-100 border-emerald-400':
                        syncTarget.stepId === step.id &&
                        syncTarget.field === 'start_time',
                    }"
                  />
                  <!-- Syncing Indicator -->
                  <div
                    v-if="
                      syncTarget.stepId === step.id &&
                      syncTarget.field === 'start_time'
                    "
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center"
                  >
                    <div
                      class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"
                    ></div>
                  </div>
                </div>
                <div class="text-gray-300">
                  <svg
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M17 8l4 4m0 0l-4 4m4-4H3"
                    />
                  </svg>
                </div>
                <div class="relative flex-1 group/input">
                  <span
                    class="absolute left-3 top-1/2 -translate-y-1/2 text-[9px] font-black uppercase transition-colors"
                    :class="
                      syncTarget.stepId === step.id &&
                      syncTarget.field === 'end_time'
                        ? 'text-amber-500'
                        : 'text-gray-400'
                    "
                    >End</span
                  >
                  <input
                    type="text"
                    v-model="step.end_time"
                    @focus="setSyncTarget(step.id, 'end_time')"
                    class="block w-full rounded-xl border-gray-100 bg-gray-50 pl-14 pr-8 py-2.5 text-sm font-mono font-bold text-slate-700 focus:border-sky-500 focus:ring-0 focus:bg-white transition-all"
                    :class="{
                      'ring-2 ring-amber-100 border-amber-400':
                        syncTarget.stepId === step.id &&
                        syncTarget.field === 'end_time',
                    }"
                  />
                  <!-- Syncing Indicator -->
                  <div
                    v-if="
                      syncTarget.stepId === step.id &&
                      syncTarget.field === 'end_time'
                    "
                    class="absolute right-2.5 top-1/2 -translate-y-1/2 flex items-center"
                  >
                    <div
                      class="h-1.5 w-1.5 rounded-full bg-amber-500 animate-pulse"
                    ></div>
                  </div>
                </div>
              </div>
              <div class="relative">
                <label
                  class="absolute -top-2 left-3 bg-white px-1 text-[9px] font-black text-sky-500 uppercase tracking-widest z-10"
                  >Transcription</label
                >
                <textarea
                  v-model="step.content"
                  rows="1"
                  class="block w-full min-h-[50px] rounded-xl border-gray-200 bg-white px-4 py-3 text-base font-medium text-gray-800 focus:border-sky-500 focus:ring-0 resize-none overflow-hidden transition-all"
                  placeholder="Insert transcription here..."
                  @input="handleInput"
                ></textarea>
              </div>
            </div>
            <div
              v-if="activeLineId === step.id"
              class="absolute -left-[2px] top-4 bottom-4 w-1 bg-sky-500 rounded-full"
            ></div>
          </div>
        </div>
      </section>
    </main>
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
import axios from 'axios';
import { route } from 'ziggy-js';
import { parseToSeconds } from '@/utils/time.js';
import { pauseOtherVideos } from '@/composables/useStoryExclusiveVideo';

const props = defineProps({
  videoId: { type: String, required: true },
  steps: { type: Array, required: true },
  videoSrc: { type: String, required: true },
  subtitleSrc: { type: String, default: '' },
});

const emit = defineEmits(['save', 'close']);

// --- Local Editor State ---
const editableSteps = ref(JSON.parse(JSON.stringify(props.steps)));
const activeLineId = ref(null);
const isStepSegmentPlaying = ref(false);
const currentStepEndSec = ref(0);

// --- Local Player Engine (Merged from StoryVideoPlayer) ---
const playerContainer = ref(null);
const videoRef = ref(null);
const isLoading = ref(true);
const isPlaying = ref(false);
const duration = ref(0);
const currentTime = ref(0);
const isMuted = ref(false);
const currentVolume = ref(1);
const isFullscreen = ref(false);
const isCCEnabled = ref(true);
const isDragging = ref(false);
const wasPlayingBeforeDrag = ref(false);
const isSaving = ref(false);
const saveMessage = ref(null);
const progressContainer = ref(null);
const syncTarget = ref({ stepId: null, field: null });

// Computed: Find the step that matches the current video time
const activeSubtitleStep = computed(() => {
  if (!editableSteps.value.length) return null;

  return editableSteps.value.find(step => {
    const start = parseToSeconds(step.start_time);
    const end = parseToSeconds(step.end_time);
    return currentTime.value >= start && currentTime.value <= end;
  });
});

const progressPercent = computed(() => {
  if (duration.value === 0) return 0;
  return (currentTime.value / duration.value) * 100;
});
const bufferedPercent = computed(() => {
  if (!duration.value || !videoRef.value?.buffered.length) return 0;
  return (
    (videoRef.value.buffered.end(videoRef.value.buffered.length - 1) /
      duration.value) *
    100
  );
});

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

// Precise VTT formatting (HH:MM:SS.mmm or MM:SS.mmm)
const formatSecondsToVtt = seconds => {
  if (seconds === null || isNaN(seconds)) return '00:00.000';
  const hrs = Math.floor(seconds / 3600);
  const mins = Math.floor((seconds % 3600) / 60);
  const secs = Math.floor(seconds % 60);
  const ms = Math.floor((seconds % 1) * 1000);

  const minsStr = String(mins).padStart(2, '0');
  const secsStr = String(secs).padStart(2, '0');
  const msStr = String(ms).padStart(3, '0');

  if (hrs > 0) {
    return (
      String(hrs).padStart(2, '0') + ':' + minsStr + ':' + secsStr + '.' + msStr
    );
  }

  return minsStr + ':' + secsStr + '.' + msStr;
};

const togglePlay = () => {
  if (!videoRef.value) return;
  if (videoRef.value.paused) {
    pauseOtherVideos(videoRef.value);
    videoRef.value.play().catch(() => {});
  } else {
    videoRef.value.pause();
  }
};

const toggleMute = () => {
  if (!videoRef.value) return;
  isMuted.value = !isMuted.value;
  videoRef.value.muted = isMuted.value;
  if (!isMuted.value && currentVolume.value === 0) currentVolume.value = 1;
};

// --- DRAG TO SEEK ENGINE ---
const handleSeek = clientX => {
  if (!progressContainer.value || !videoRef.value || !duration.value) return;
  const rect = progressContainer.value.getBoundingClientRect();
  const boxWidth = rect.width;
  const offsetX = Math.max(0, Math.min(clientX - rect.left, boxWidth));
  const ratio = offsetX / boxWidth;

  const targetTime = ratio * duration.value;
  videoRef.value.currentTime = targetTime;
  currentTime.value = targetTime; // Immediate visual update

  // SMART SYNC: If an input is focused, inject the time
  if (syncTarget.value.stepId !== null) {
    const step = editableSteps.value.find(
      s => s.id === syncTarget.value.stepId
    );
    if (step) {
      step[syncTarget.value.field] = formatSecondsToVtt(targetTime);
    }
  }
};

const handleDragStart = e => {
  isDragging.value = true;
  wasPlayingBeforeDrag.value = !videoRef.value.paused;

  if (wasPlayingBeforeDrag.value) {
    videoRef.value.pause();
  }

  handleSeek(e.clientX);
  window.addEventListener('mousemove', handleDragging);
  window.addEventListener('mouseup', handleDragEnd);
};

const handleDragging = e => {
  if (isDragging.value) {
    handleSeek(e.clientX);
  }
};

const handleDragEnd = e => {
  if (isDragging.value) {
    isDragging.value = false;
    if (wasPlayingBeforeDrag.value) {
      videoRef.value.play().catch(() => {});
    }
  }
  window.removeEventListener('mousemove', handleDragging);
  window.removeEventListener('mouseup', handleDragEnd);
};

// --- SMART SYNC HELPERS ---
const setSyncTarget = (stepId, field) => {
  syncTarget.value = { stepId, field };
  activeLineId.value = stepId; // Also make the row active
};

const handleTimeUpdate = () => {
  if (!videoRef.value) return;
  currentTime.value = videoRef.value.currentTime;

  // Segment Playback logic
  if (
    isStepSegmentPlaying.value &&
    currentTime.value >= currentStepEndSec.value
  ) {
    videoRef.value.pause();
    isStepSegmentPlaying.value = false;
  }
};

const handleLoadedMetadata = () => {
  if (videoRef.value) {
    duration.value = videoRef.value.duration || 0;

    // Auto-enable CC on load if enabled
    nextTick(() => {
      const tracks = videoRef.value?.textTracks;
      if (tracks?.length && isCCEnabled.value) {
        tracks[0].mode = 'showing';
      }
    });
  }
};

// Subtitle reliability: Some browsers like Safari or Chrome under certain conditions
// may load the <track> element after metadata. This ensures it displays when ready.
watch(
  () => videoRef.value?.textTracks?.length,
  len => {
    if (len && isCCEnabled.value) {
      const tracks = videoRef.value.textTracks;
      if (tracks[0]) tracks[0].mode = 'showing';
    }
  },
  { immediate: true }
);

const toggleCC = () => {
  const tracks = videoRef.value?.textTracks;
  if (!tracks?.length) return;
  isCCEnabled.value = !isCCEnabled.value;
  for (let i = 0; i < tracks.length; i++) {
    tracks[i].mode = isCCEnabled.value ? 'showing' : 'hidden';
  }
};

const toggleFullscreen = () => {
  if (!document.fullscreenElement) {
    playerContainer.value?.requestFullscreen().catch(() => {});
  } else {
    document.exitFullscreen();
  }
};

// --- Editor Specific Methods ---
const removeStep = index => {
  if (confirm('Are you sure you want to remove this step?')) {
    const deletedId = editableSteps.value[index].id;
    editableSteps.value.splice(index, 1);

    // Re-index the sequence
    editableSteps.value.forEach((step, i) => {
      step.step = i + 1;
    });

    if (activeLineId.value === deletedId) {
      activeLineId.value = null;
    }
  }
};

const handleSave = async () => {
  if (isSaving.value) return;

  isSaving.value = true;
  saveMessage.value = null;

  try {
    const response = await axios.post(
      route('media.video-steps.bulk-update', props.videoId),
      {
        steps: editableSteps.value,
      }
    );

    if (response.data.success) {
      saveMessage.value = { type: 'success', text: 'All changes saved!' };
      emit('save', JSON.parse(JSON.stringify(editableSteps.value)));

      // Auto-clear success message after 3 seconds
      setTimeout(() => {
        saveMessage.value = null;
      }, 3000);
    } else {
      throw new Error(response.data.message || 'Failed to save');
    }
  } catch (err) {
    console.error('Save error:', err);
    saveMessage.value = {
      type: 'error',
      text:
        err.response?.data?.message ||
        err.message ||
        'An error occurred while saving.',
    };
  } finally {
    isSaving.value = false;
  }
};

const handleInput = e => {
  e.target.style.height = 'auto';
  e.target.style.height = e.target.scrollHeight + 'px';
};

const previewStep = step => {
  const startSec = parseToSeconds(step.start_time);
  const endSec = parseToSeconds(step.end_time);

  activeLineId.value = step.id;
  currentStepEndSec.value = endSec;
  isStepSegmentPlaying.value = true;

  if (videoRef.value) {
    videoRef.value.currentTime = startSec;
    pauseOtherVideos(videoRef.value);
    videoRef.value.play().catch(() => {});
  }
};

const resizeAllTextareas = () => {
  nextTick(() => {
    document.querySelectorAll('textarea').forEach(el => {
      el.style.height = 'auto';
      el.style.height = el.scrollHeight + 'px';
    });
  });
};

onMounted(() => {
  resizeAllTextareas();
  document.body.style.overflow = 'hidden';
  document.addEventListener(
    'fullscreenchange',
    () => (isFullscreen.value = !!document.fullscreenElement)
  );
});

onBeforeUnmount(() => {
  document.body.style.overflow = '';
});
</script>

<style scoped>
.scrollbar-thin::-webkit-scrollbar {
  width: 6px;
}
.scrollbar-thin::-webkit-scrollbar-track {
  background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
  background: #cbd5e1;
  border-radius: 10px;
}
.scrollbar-thin::-webkit-scrollbar-thumb:hover {
  background: #94a3b8;
}

/* No entries here, moving to unscoped block below */

input[type='range'] {
  appearance: none;
  background: transparent;
}
input[type='range']::-webkit-slider-thumb {
  -webkit-appearance: none;
  height: 12px;
  width: 12px;
  border-radius: 50%;
  background: #0ea5e9;
  cursor: pointer;
  margin-top: -4px;
}
input[type='range']::-webkit-slider-runnable-track {
  width: 100%;
  height: 4px;
  cursor: pointer;
  background: rgba(255, 255, 255, 0.3);
  border-radius: 2px;
}
</style>

<style>
/* Global cue styling (shadow DOM elements ignore scoped styles) */
video::cue {
  background-color: rgba(0, 0, 0, 0.7) !important;
  color: #fbbf24 !important;
  font-family: ui-sans-serif, system-ui, sans-serif !important;
  font-size: 1.8rem !important;
  font-weight: 600 !important;
  border-radius: 4px !important;
  text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.8) !important;
}

video::-webkit-media-text-track-display {
  /* Shift subtitles up significantly to clear the persistent control bar */
  transform: translateY(-6.5rem) !important;
}

@media (max-width: 640px) {
  video::cue {
    font-size: 1.2rem !important;
  }
}
</style>
