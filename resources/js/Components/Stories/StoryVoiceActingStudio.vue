<template>
  <div
    class="relative grid min-h-[520px] h-[calc(100vh-12rem)] grid-rows-2 bg-slate-100 md:block md:h-auto md:min-h-0"
  >
    <section
      class="relative border-b border-slate-200 bg-black md:border-b-0 md:aspect-video"
    >
      <video
        v-if="videoSrc"
        ref="practiceVideoRef"
        class="h-full w-full object-contain"
        controls
        playsinline
        preload="auto"
        controlsList="nodownload noplaybackrate nofullscreen noremoteplayback"
        disablepictureinpicture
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
      </video>
      <div
        v-else
        class="absolute inset-0 flex items-center justify-center p-5 text-center text-sm font-semibold text-white/90"
      >
        Chua co file voice acting cho bai hoc nay.
      </div>
      <div
        class="absolute bottom-16 right-4 z-20 hidden h-36 w-36 overflow-hidden rounded-full border-4 border-white/90 bg-slate-900 shadow-2xl md:block lg:bottom-20 lg:h-44 lg:w-44"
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
              <span>Bat live</span>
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
      class="absolute inset-0 z-50 flex items-end bg-black/60 p-3 sm:items-center sm:justify-center sm:p-4"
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
            1. Bam <span class="font-semibold">Bat camera</span> de xem khung
            hinh cua ban.
          </p>
          <p>
            2. Khi trinh duyet hoi quyen, hay cho phep
            <span class="font-semibold">Camera</span> va
            <span class="font-semibold">Microphone</span> de san sang cho ghi am
            long tieng.
          </p>
          <p>
            3. Bam Play o video mau, nghe mau va noi theo subtitle tren man
            hinh.
          </p>
          <p>
            4. Neu khong thay camera, kiem tra lai quyen trong trinh duyet roi
            bat lai.
          </p>
        </div>

        <div class="mt-4">
          <button
            type="button"
            class="w-full rounded-xl bg-sky-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-sky-500"
            @click="showGuide = false"
          >
            Da hieu
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, ref } from 'vue';
import avatarDefault from '@/assets/img/avatar-default.png';

const props = defineProps({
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

const cameraPreviewMobileRef = ref(null);
const cameraPreviewDesktopRef = ref(null);
const practiceVideoRef = ref(null);
const cameraStream = ref(null);
const cameraEnabled = ref(false);
const cameraError = ref('');
const showGuide = ref(false);

const avatarSrc = computed(() => props.userAvatar || avatarDefault);

const openGuide = () => {
  showGuide.value = true;
};

defineExpose({
  openGuide,
});

const handleSubtitleTrackLoaded = () => {
  const videoEl = practiceVideoRef.value;
  if (!videoEl || !videoEl.textTracks || videoEl.textTracks.length === 0) {
    return;
  }

  const track = videoEl.textTracks[0];
  if (!track || !track.cues) {
    return;
  }

  for (let i = 0; i < track.cues.length; i++) {
    const cue = track.cues[i];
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
  stopCamera();

  if (practiceVideoRef.value) {
    practiceVideoRef.value.pause();
  }
});
</script>

<style scoped>
video::-webkit-media-controls-toggle-closed-captions-button,
video::-webkit-media-controls-closed-captions-container,
video::-webkit-media-controls-fullscreen-button,
video::-webkit-media-controls-mute-button,
video::-webkit-media-controls-volume-slider,
video::-webkit-media-controls-overflow-button {
  display: none !important;
}
</style>
