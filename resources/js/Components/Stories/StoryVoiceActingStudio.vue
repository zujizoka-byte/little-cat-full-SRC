<template>
  <div
    class="relative grid min-h-[520px] h-[calc(100vh-12rem)] grid-rows-2 bg-slate-100 md:block md:h-auto md:min-h-0"
    :class="
      isMobileImmersiveMode
        ? 'fixed inset-0 z-[90] h-[100dvh] w-screen !min-h-0 overflow-hidden'
        : ''
    "
  >
    <section
      class="relative border-b border-slate-200 bg-black md:border-b-0 md:aspect-video"
    >
      <StoryVideoPlayer
        v-if="videoSrc"
        ref="playerRef"
        :autoplay="false"
        :src="videoSrc"
      >
        <track
          v-if="subtitleSrc"
          ref="subtitleTrackRef"
          default
          kind="subtitles"
          srclang="en"
          label="English"
          :src="subtitleSrc"
          @load="handleSubtitleTrackLoaded"
        />

        <template #overlay>
          <div class="absolute left-3 top-3 z-30 flex items-start gap-2">
            <button
              v-if="!isRecording"
              type="button"
              class="inline-flex items-center gap-2 rounded-full border border-red-300/80 bg-red-600/95 px-3 py-1.5 text-xs font-extrabold uppercase tracking-wide text-white shadow-[0_0_18px_rgba(239,68,68,0.55)] transition-all hover:bg-red-500 hover:shadow-[0_0_22px_rgba(239,68,68,0.75)] disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="!isRecorderSupported"
              @click="startDubRecording"
            >
              <span class="relative inline-flex h-2.5 w-2.5">
                <span
                  class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white/80 opacity-75"
                />
                <span
                  class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"
                />
              </span>
              Quay màn hình
            </button>

            <button
              v-else
              type="button"
              class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-600 px-3 py-1.5 text-xs font-extrabold uppercase tracking-wide text-white shadow-lg transition-colors hover:bg-rose-500"
              @click="stopDubRecording"
            >
              <span class="inline-flex h-2.5 w-2.5 rounded-sm bg-white" />
              Dừng quay
            </button>

            <div
              v-if="isRecording"
              class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-black/55 px-2.5 py-1 text-[11px] font-bold text-white backdrop-blur"
            >
              <span
                class="inline-flex h-2 w-2 animate-pulse rounded-full bg-red-400"
              />
              {{ recordingElapsedLabel }}
            </div>
          </div>

          <p
            v-if="recordingError"
            class="absolute left-3 right-3 top-14 z-30 rounded-lg bg-amber-100 px-3 py-2 text-xs font-medium text-amber-900 md:right-auto md:max-w-sm"
          >
            {{ recordingError }}
          </p>

          <div
            class="absolute bottom-16 right-4 z-40 hidden h-40 w-40 overflow-hidden rounded-full border-4 border-white/90 bg-slate-900 shadow-2xl md:block lg:bottom-20 lg:h-52 lg:w-52"
          >
            <video
              ref="cameraPreviewDesktopRef"
              class="h-full w-full object-cover"
              muted
              playsinline
            />

            <div v-if="!cameraEnabled" class="absolute inset-0">
              <img
                :src="avatarSrc"
                alt="Avatar"
                class="h-full w-full object-cover"
              />
              <div
                class="absolute inset-x-0 bottom-0 flex flex-col items-center justify-end bg-gradient-to-t from-black/75 to-transparent pb-3 pt-6"
              >
                <button
                  type="button"
                  class="group inline-flex items-center gap-1 rounded-full border border-red-300/70 bg-red-600/95 px-2.5 py-1 text-[10px] font-extrabold uppercase tracking-wide text-white shadow-[0_0_18px_rgba(239,68,68,0.55)] transition-all hover:bg-red-500 hover:shadow-[0_0_22px_rgba(239,68,68,0.75)]"
                  @click="toggleCamera"
                >
                  <span class="relative inline-flex h-2.5 w-2.5">
                    <span
                      class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white/80 opacity-75"
                    />
                    <span
                      class="relative inline-flex h-2.5 w-2.5 rounded-full bg-white"
                    />
                  </span>
                  <svg
                    class="h-3.5 w-3.5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14"
                    />
                    <rect x="3" y="6" width="12" height="12" rx="2" ry="2" />
                  </svg>
                  <span>Bật live</span>
                </button>
              </div>
            </div>

            <div
              v-if="cameraEnabled"
              class="absolute inset-x-0 bottom-0 flex justify-center bg-gradient-to-t from-black/60 to-transparent pb-3 pt-6"
            >
              <button
                type="button"
                class="text-[9px] font-bold text-rose-400 transition-opacity hover:opacity-80"
                @click="toggleCamera"
              >
                Tắt
              </button>
            </div>
          </div>
        </template>
      </StoryVideoPlayer>
      <div
        v-else
        class="absolute inset-0 flex items-center justify-center p-5 text-center text-sm font-semibold text-white/90"
      >
        Chua co file voice acting cho bai hoc nay.
      </div>
    </section>

    <section class="relative bg-slate-900 md:hidden">
      <video
        ref="cameraPreviewMobileRef"
        class="h-full w-full object-cover"
        muted
        playsinline
      />

      <div v-if="!cameraEnabled" class="absolute inset-0">
        <img :src="avatarSrc" alt="Avatar" class="h-full w-full object-cover" />
        <div
          class="absolute inset-x-0 bottom-0 flex flex-col items-center gap-2 bg-gradient-to-t from-black/80 to-transparent px-4 pb-6 pt-12"
        >
          <button
            type="button"
            class="flex items-center gap-2 rounded-full bg-emerald-600 px-5 py-2.5 text-sm font-bold text-white shadow-lg transition-colors hover:bg-emerald-500 active:scale-95"
            @click="toggleCamera"
          >
            <svg
              class="h-4 w-4"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14"
              />
              <rect x="3" y="6" width="12" height="12" rx="2" ry="2" />
            </svg>
            Bật camera live
          </button>
          <p class="text-xs text-white/70">
            Nhấn để dùng camera khi lồng tiếng
          </p>
        </div>
      </div>

      <div
        v-if="cameraEnabled"
        class="absolute inset-x-0 bottom-0 flex justify-center bg-gradient-to-t from-black/60 to-transparent pb-4 pt-8"
      >
        <button
          type="button"
          class="rounded-full bg-rose-600 px-5 py-2 text-sm font-bold text-white shadow-lg transition-colors hover:bg-rose-500"
          @click="toggleCamera"
        >
          Tắt camera
        </button>
      </div>

      <p
        v-if="cameraError"
        class="absolute bottom-2 left-2 right-2 rounded-lg bg-amber-100 px-3 py-2 text-xs font-medium text-amber-900 sm:bottom-3 sm:left-3 sm:right-3"
      >
        {{ cameraError }}
      </p>
    </section>

    <div
      v-if="showGuide"
      class="absolute inset-0 z-50 flex items-center justify-center bg-black/60 p-3 sm:p-4"
      @click.self="showGuide = false"
    >
      <div class="w-full max-w-md rounded-2xl bg-white p-4 shadow-2xl sm:p-5">
        <div class="mb-3 flex items-start justify-between gap-3">
          <h3 class="text-base font-extrabold text-slate-900 sm:text-lg">
            Hướng dẫn lồng tiếng
          </h3>
          <button
            type="button"
            class="inline-flex h-8 w-8 items-center justify-center rounded-full text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
            aria-label="Dong huong dan"
            @click="showGuide = false"
          >
            <svg
              class="h-5 w-5"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M18 6L6 18M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <div class="space-y-2 text-sm text-slate-700">
          <p>
            1. Bấm <span class="font-semibold">Bật camera</span> để xem khung
            hình của bạn.
          </p>
          <p>
            2. Cài đặt trong trình duyệt cho phép:
            <span class="font-semibold">Mở Camera</span> va
            <span class="font-semibold">Mở Microphone</span> để sẵn sàng lồng
            tiếng.
          </p>
          <p>3. Bấm play vào video để bắt đầu lồng tiếng hinh.</p>
          <p>4. Hướng dẫn con nhìn video và nói theo!</p>
          <p>5. Tham gia nhóm Zalo nếu chưa làm được</p>
        </div>

        <div class="mt-4">
          <button
            type="button"
            class="w-full rounded-xl bg-sky-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-sky-500"
            @click="showGuide = false"
          >
            Đóng lại
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref } from 'vue';
import axios from 'axios';
import { route } from 'ziggy-js';
import avatarDefault from '@/assets/img/avatar-default.png';
import StoryVideoPlayer from '@/Components/Stories/StoryVideoPlayer.vue';
import { useVoiceActingRecorder } from '@/composables/useVoiceActingRecorder';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  courseSlug: {
    type: String,
    required: true,
  },
  lessonId: {
    type: [String, Number],
    required: true,
  },
  videoSrc: {
    type: String,
    default: '',
  },
  subtitleSrc: {
    type: String,
    default: '',
  },
  userAvatar: {
    type: String,
    default: '',
  },
});

const { notice, noticeError } = useAlert();

const cameraPreviewMobileRef = ref(null);
const cameraPreviewDesktopRef = ref(null);
const playerRef = ref(null);
const cameraStream = ref(null);
const cameraEnabled = ref(false);
const cameraError = ref('');
const showGuide = ref(false);
let stopOnEndedHandler = null;

const avatarSrc = computed(() => props.userAvatar || avatarDefault);

const pickCameraPreviewVideo = () => {
  if (
    typeof window !== 'undefined' &&
    window.matchMedia('(min-width: 768px)').matches
  ) {
    return (
      cameraPreviewDesktopRef.value || cameraPreviewMobileRef.value || null
    );
  }

  return cameraPreviewMobileRef.value || cameraPreviewDesktopRef.value || null;
};

const {
  isSupported: isRecorderSupported,
  isRecording,
  isMobileImmersiveMode,
  recordingError,
  elapsedLabel: recordingElapsedLabel,
  startRecording,
  stopRecording,
} = useVoiceActingRecorder({
  getMainVideo: () => playerRef.value?.getVideoElement?.() || null,
  getContainerElement: () => playerRef.value?.getContainerElement?.() || null,
  getCameraVideo: pickCameraPreviewVideo,
  getCameraEnabled: () => cameraEnabled.value,
  preferFullscreenOnMobile: true,
  mode: 'canvas',
  includeVideoAudio: false,
  // Avoid aggressive browser audio processing (can cause speech gating).
  micEchoCancellation: false,
  micNoiseSuppression: false,
  micAutoGainControl: false,
  micChannelCount: 1,
  audioBitsPerSecond: 128000,
  onRecordingStarted: async () => {
    const videoEl = playerRef.value?.getVideoElement?.();
    if (!videoEl) {
      return;
    }

    // Force sync: restart and play immediately when recording starts.
    try {
      videoEl.pause();
      videoEl.currentTime = 0;
      await videoEl.play();
    } catch (_err) {
      noticeError(
        'Không thể tự phát video khi bắt đầu ghi. Vui lòng thử lại.',
        8000
      );
      stopRecording();
      return;
    }

    // Auto-stop recording exactly when video ends.
    if (stopOnEndedHandler) {
      videoEl.removeEventListener('ended', stopOnEndedHandler);
      stopOnEndedHandler = null;
    }
    stopOnEndedHandler = () => {
      stopRecording();
    };
    videoEl.addEventListener('ended', stopOnEndedHandler, { once: true });
  },
  onRecordingReady: async (blob, mimeType) => {
    try {
      const file = new File([blob], 'voice-acting.webm', {
        type: mimeType || 'video/webm',
      });
      const form = new FormData();
      form.append('recording', file);

      const res = await axios.post(
        route('stories.voice-acting.recordings.store', {
          course: props.courseSlug,
          lesson: props.lessonId,
        }),
        form,
        { headers: { 'Content-Type': 'multipart/form-data' } }
      );

      if (res.data?.success && res.data?.url) {
        notice('Đã upload bản ghi. Đang lưu MP4.', 3500);
      } else {
        noticeError(res.data?.message || 'Upload thất bại.', 8000);
      }
    } catch (err) {
      noticeError(
        err.response?.data?.message ||
          err.message ||
          'Upload thất bại. Vui lòng thử lại.',
        8000
      );
    }
  },
});

const startDubRecording = async () => {
  const videoEl = playerRef.value?.getVideoElement?.();
  if (videoEl && videoEl.readyState < 2) {
    noticeError(
      'Video chưa sẵn sàng. Vui lòng bấm Play một lần rồi thử lại.',
      6000
    );
    return;
  }

  await startRecording();
};

const stopDubRecording = () => {
  const videoEl = playerRef.value?.getVideoElement?.();
  if (videoEl && stopOnEndedHandler) {
    videoEl.removeEventListener('ended', stopOnEndedHandler);
    stopOnEndedHandler = null;
  }
  stopRecording();
};

const openGuide = () => {
  showGuide.value = true;
};

defineExpose({
  openGuide,
});

const handleSubtitleTrackLoaded = event => {
  const loadedTrack = event?.target?.track;
  if (!loadedTrack || !loadedTrack.cues) {
    return;
  }

  loadedTrack.mode = 'showing';

  for (let i = 0; i < loadedTrack.cues.length; i++) {
    const cue = loadedTrack.cues[i];
    if (!cue) {
      continue;
    }

    try {
      cue.snapToLines = false;
      cue.line = 86;
    } catch (error) {
      // Ignore unsupported cue APIs in some browsers.
    }
  }
};

const stopCamera = () => {
  const stream = cameraStream.value;
  if (stream) {
    stream.getTracks().forEach(track => track.stop());
  }

  if (cameraPreviewMobileRef.value) {
    cameraPreviewMobileRef.value.srcObject = null;
  }

  if (cameraPreviewDesktopRef.value) {
    cameraPreviewDesktopRef.value.srcObject = null;
  }

  cameraStream.value = null;
  cameraEnabled.value = false;
};

const startCamera = async () => {
  cameraError.value = '';

  if (!navigator?.mediaDevices?.getUserMedia) {
    cameraError.value = 'Trình duyệt không hỗ trợ bật camera!';
    return;
  }

  try {
    const stream = await navigator.mediaDevices.getUserMedia({
      video: {
        facingMode: 'user',
        width: { ideal: 1280 },
        height: { ideal: 720 },
      },
      audio: false,
    });

    if (!cameraPreviewMobileRef.value && !cameraPreviewDesktopRef.value) {
      stream.getTracks().forEach(track => track.stop());
      return;
    }

    if (cameraPreviewMobileRef.value) {
      cameraPreviewMobileRef.value.srcObject = stream;
      cameraPreviewMobileRef.value.play().catch(() => {});
    }

    if (cameraPreviewDesktopRef.value) {
      cameraPreviewDesktopRef.value.srcObject = stream;
      cameraPreviewDesktopRef.value.play().catch(() => {});
    }

    cameraStream.value = stream;
    cameraEnabled.value = true;
  } catch (error) {
    cameraError.value =
      error?.name === 'NotAllowedError'
        ? 'Ban da tu choi quyen camera. Hay cap quyen de long tieng.'
        : 'Khong mo duoc camera. Vui long thu lai.';
  }
};

const toggleCamera = async () => {
  if (cameraEnabled.value) {
    stopCamera();
    return;
  }

  await startCamera();
};

onBeforeUnmount(() => {
  const videoEl = playerRef.value?.getVideoElement?.();
  if (videoEl && stopOnEndedHandler) {
    videoEl.removeEventListener('ended', stopOnEndedHandler);
    stopOnEndedHandler = null;
  }
  stopDubRecording();
  stopCamera();
  playerRef.value?.pause?.();
});
</script>
