<template>
  <div
    ref="studioContainer"
    class="studio-root"
    :class="
      isMobileImmersiveMode
        ? 'fixed inset-0 z-[90] grid h-[100dvh] w-full max-w-[100vw] min-h-0 grid-rows-[minmax(0,50dvh)_minmax(0,50dvh)] overflow-hidden overflow-x-hidden'
        : 'relative grid h-[100dvh] min-h-[520px] w-full max-w-[100vw] grid-rows-[minmax(0,50dvh)_minmax(0,50dvh)] overflow-x-hidden bg-slate-100 md:block md:h-auto md:min-h-0 md:max-w-none'
    "
  >
    <section
      class="relative h-full min-h-0 w-full min-w-0 overflow-hidden border-b border-slate-200 bg-black md:min-h-0 md:w-full md:border-b-0"
      :class="fullscreenActive ? 'md:h-full' : 'md:h-auto md:aspect-video'"
    >
      <StoryVideoPlayer
        v-if="videoSrc"
        :key="voiceActingPlayerKey"
        ref="playerRef"
        :autoplay="false"
        :hide-controls="true"
        :disable-click-toggle="true"
        :use-aspect-ratio="!(fullscreenActive || isMobileLayout)"
        fit="contain"
        :src="videoSrc"
        :subtitle-font-size="subtitleFontSize"
        :retry-on-load-error="true"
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
          <!-- Subtitle Controls (bottom-right on mobile, left-middle on desktop) -->
          <div
            v-if="subtitleSrc"
            class="group absolute inset-0 pointer-events-none"
          >
            <SubtitleControls />
          </div>

          <!-- Fullscreen toggle (bottom-right) -->
          <button
            v-if="!isMobileLayout"
            type="button"
            class="absolute bottom-3 right-3 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full bg-black/55 text-white shadow-lg ring-1 ring-white/15 backdrop-blur transition hover:bg-black/70 disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="
              uploadBusy || queuedFollowUpModalOpen || confirmModalOpen
            "
            title="Fullscreen"
            @click="toggleFullscreen"
          >
            <svg
              v-if="!fullscreenActive"
              class="h-5 w-5"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M8 3H5a2 2 0 00-2 2v3m18 0V5a2 2 0 00-2-2h-3M3 16v3a2 2 0 002 2h3m8 0h3a2 2 0 002-2v-3"
              />
            </svg>
            <svg
              v-else
              class="h-5 w-5"
              viewBox="0 0 24 24"
              fill="none"
              stroke="currentColor"
              stroke-width="2.5"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 9H5V5m10 0h4v4m0 10v4h-4m-10 0H5v-4"
              />
            </svg>
          </button>

          <!-- Center start button (bigger, iconic) -->
          <div
            v-if="!isRecording"
            class="absolute inset-0 z-30 flex items-center justify-center pointer-events-none"
          >
            <button
              type="button"
              class="pointer-events-auto group inline-flex items-center gap-3 rounded-2xl bg-red-600/95 px-6 py-4 text-base font-extrabold text-white shadow-[0_18px_48px_rgba(239,68,68,0.35)] ring-1 ring-white/20 transition hover:bg-red-500 active:scale-[0.98] disabled:cursor-not-allowed disabled:opacity-60 sm:px-7 sm:py-4"
              :disabled="
                !isRecorderSupported ||
                uploadBusy ||
                queuedFollowUpModalOpen ||
                confirmModalOpen
              "
              @click="startDubRecording"
            >
              <span
                class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl bg-white/15 ring-1 ring-white/20"
              >
                <svg
                  class="h-6 w-6 transition-transform group-hover:scale-110"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2.5"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3z"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M19 10v2a7 7 0 01-14 0v-2"
                  />
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M12 19v4"
                  />
                </svg>
              </span>
              <span class="leading-tight">
                <span
                  class="block text-xs font-black uppercase tracking-wider text-white/80"
                >
                  Bắt đầu
                </span>
                <span class="block">lồng tiếng</span>
              </span>
            </button>
          </div>

          <!-- Top-left status while recording -->
          <div
            v-if="isRecording"
            class="absolute left-3 top-3 z-30 flex items-start gap-2"
          >
            <button
              type="button"
              class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-600 px-3 py-1.5 text-xs font-extrabold uppercase tracking-wide text-white shadow-lg transition-colors hover:bg-rose-500 disabled:cursor-not-allowed disabled:opacity-60"
              :disabled="uploadBusy || queuedFollowUpModalOpen"
              @click="stopDubRecording"
            >
              <span class="inline-flex h-2.5 w-2.5 rounded-sm bg-white" />
              Dừng quay
            </button>

            <div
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
            class="absolute bottom-[124px] right-4 z-40 hidden h-40 w-40 overflow-hidden rounded-full border-4 border-white/90 bg-slate-900 shadow-2xl md:block lg:bottom-[140px] lg:h-52 lg:w-52"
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

    <section
      class="relative flex h-full min-h-0 w-full min-w-0 max-w-[100vw] flex-col overflow-hidden bg-black md:hidden"
    >
      <!-- Mobile: thẻ camera full vùng (edge-to-edge trong ô dưới) + bo góc; video vẫn trong ô 3:4 + cover để giữ full mặt. -->
      <div
        class="relative isolate flex min-h-0 min-w-0 flex-1 flex-col bg-black"
      >
        <div
          class="relative flex min-h-0 flex-1 flex-col overflow-hidden rounded-lg bg-black shadow-md ring-1 ring-white/10"
        >
          <div
            class="flex h-full min-h-0 w-full flex-1 items-center justify-center"
          >
            <div
              class="relative z-0 h-full w-auto max-w-full shrink-0 overflow-hidden bg-black [aspect-ratio:3/4]"
            >
              <video
                ref="cameraPreviewMobileRef"
                class="absolute inset-0 z-0 block h-full w-full min-h-0 min-w-0"
                :style="cameraPreviewMobileStyle"
                muted
                autoplay
                playsinline
                webkit-playsinline
              />
            </div>
          </div>

          <div
            v-if="!cameraEnabled"
            class="absolute inset-0 z-[1] flex w-full min-w-0 flex-col"
          >
            <img
              :src="avatarSrc"
              alt="Avatar"
              class="h-full w-full object-cover"
            />
            <div
              class="absolute inset-x-0 bottom-0 flex w-full min-w-0 flex-col items-center gap-2 bg-gradient-to-t from-black/80 to-transparent px-4 pb-6 pt-12"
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
              <p class="text-center text-xs text-white/70">
                Nhấn để dùng camera khi lồng tiếng
              </p>
            </div>
          </div>
        </div>

        <div
          v-if="cameraEnabled"
          class="flex shrink-0 justify-center px-3 pt-1.5 pb-[max(0.375rem,env(safe-area-inset-bottom))]"
        >
          <button
            type="button"
            class="rounded-full bg-rose-600/95 px-3 py-1 text-[11px] font-semibold text-white shadow-md ring-1 ring-white/15 transition-colors hover:bg-rose-500"
            @click="toggleCamera"
          >
            Tắt camera
          </button>
        </div>
      </div>

      <p
        v-if="cameraError"
        class="pointer-events-none absolute bottom-2 left-2 right-2 z-20 rounded-lg bg-amber-100 px-3 py-2 text-xs font-medium text-amber-900 sm:bottom-3 sm:left-3 sm:right-3"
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
          <p>
            3. Bấm <span class="font-semibold">Quay màn hình</span> để bắt đầu
            lồng tiếng.
          </p>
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

    <!-- Chỉ lúc upload file (ngắn) — không phải modal chờ xử lý video dài -->
    <div
      v-if="uploadBusy"
      class="absolute inset-0 z-[65] flex items-center justify-center bg-black/50 p-4"
    >
      <div
        class="flex max-w-sm items-center gap-3 rounded-2xl border border-slate-200 bg-white px-4 py-3 shadow-xl"
      >
        <svg
          class="h-5 w-5 shrink-0 animate-spin text-sky-600"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M12 2v4m0 12v4m10-10h-4M6 12H2m15.07-7.07-2.83 2.83M9.76 14.24l-2.83 2.83m0-12.73 2.83 2.83m7.31 7.31 2.83 2.83"
          />
        </svg>
        <p class="text-sm font-semibold text-slate-800">
          Đang xuất video của bạn...
        </p>
      </div>
    </div>

    <!-- Sau khi lưu WebM — thông báo đã xử lý xong -->
    <div
      v-if="queuedFollowUpModalOpen"
      class="absolute inset-0 z-[70] flex items-center justify-center bg-black/70 p-4"
    >
      <div class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl">
        <div>
          <h3 class="text-base font-extrabold text-slate-900">
            Đã lưu bản lồng tiếng
          </h3>
          <p class="mt-2 text-sm font-medium leading-relaxed text-slate-600">
            Bản lồng tiếng của bạn đã xử lý xong, bạn có thể xem nó bây giờ!
          </p>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2 sm:gap-3">
          <button
            type="button"
            class="order-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50 sm:order-1"
            @click="closeQueuedFollowUpModal"
          >
            Đóng
          </button>
          <button
            type="button"
            class="order-1 w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-extrabold text-white shadow-lg transition hover:bg-sky-500 sm:order-2"
            @click="goToVoiceActingsList"
          >
            Đến danh sách lồng tiếng
          </button>
        </div>
      </div>
    </div>

    <!-- Confirm Modal (Full-screen, blocks UI) -->
    <div
      v-if="confirmModalOpen"
      class="absolute inset-0 z-[80] flex items-center justify-center bg-black/70 p-4"
    >
      <div class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl">
        <div>
          <h3 class="text-base font-extrabold text-slate-900">
            Lưu video lồng tiếng?
          </h3>
          <p class="mt-1 text-sm font-medium text-slate-600">
            Hãy ở lại màn hình này và chờ quá trình hoàn tất để xem lại video
            của bạn
          </p>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-3">
          <button
            type="button"
            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
            @click="cancelCreateVideo"
          >
            Huỷ
          </button>

          <button
            type="button"
            class="w-full rounded-xl bg-emerald-600 px-4 py-3 text-sm font-extrabold text-white shadow-lg transition hover:bg-emerald-500"
            @click="downloadWebmToDevice"
          >
            Tải về máy
          </button>

          <button
            type="button"
            class="w-full rounded-xl bg-sky-600 px-4 py-3 text-sm font-extrabold text-white shadow-lg transition hover:bg-sky-500"
            @click="confirmCreateVideo"
          >
            Lưu lại
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import axios from 'axios';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import avatarDefault from '@/assets/img/avatar-default.png';
import StoryVideoPlayer from '@/Components/Stories/StoryVideoPlayer.vue';
import SubtitleControls from '@/Components/SubtitleControls.vue';
import {
  useVoiceActingRecorderClient,
  VOICE_ACTING_MOBILE_CAMERA_FRAME_SCALE,
  voiceActingMicAudioConstraints,
} from '@/composables/useVoiceActingRecorderClient';
import { useAlert } from '@/composables/useAlert';
import { useSubtitleSettings } from '@/composables/useSubtitleSettings';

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

const { noticeError } = useAlert();

// -----------------------------------------------------------------------------
// Cấu hình camera lồng tiếng — zoom kỹ thuật số (khi thiết bị/trình duyệt hỗ trợ
// getCapabilities().zoom, thường là Android + Chrome; Safari iOS thường bỏ qua).
// Không tương đương chế độ 0,5x / 1x ống kính như app Camera, chỉ trượt min…max
// trên cùng một luồng. Đổi số 0…1 tại đây rồi build lại.
// -----------------------------------------------------------------------------
/** 0 = zoom out tối đa (góc rộng nhất). 0.25 = hơi cận. 1 = zoom in tối đa. */
const VOICE_ACTING_CAMERA_ZOOM_IN_LEVEL = 0;

const cameraPreviewMobileRef = ref(null);
const cameraPreviewDesktopRef = ref(null);
const playerRef = ref(null);
const subtitleTrackRef = ref(null);
const studioContainer = ref(null);
const cameraStream = ref(null);
const cameraEnabled = ref(false);
const cameraError = ref('');
const showGuide = ref(false);
let stopOnEndedHandler = null;
/** Upload WebM sau khi bấm Lưu — chặn thao tác khác trong lúc gửi file. */
const uploadBusy = ref(false);
/** Sau upload WebM thành công — hướng dẫn /profile/voice-actings. */
const queuedFollowUpModalOpen = ref(false);
const confirmModalOpen = ref(false);
const pendingRecording = ref(null);
const pendingMimeType = ref('video/webm');
const fullscreenActive = ref(false);
/** Cùng lý do VoiceActing.vue: gán đúng mobile trước paint, tránh layout/video lệch 1 frame. */
const isMobileLayout = ref(
  typeof window !== 'undefined' &&
    window.matchMedia('(max-width: 767px)').matches
);
/** Listener matchMedia (gỡ khi unmount) */
let layoutMediaQuery = null;
let layoutMediaQueryHandler = null;

const avatarSrc = computed(() => props.userAvatar || avatarDefault);

/** Preview mobile: cover trong wrapper đúng 3:4 + gương + scale (khớp canvas). */
const cameraPreviewMobileStyle = {
  width: '100%',
  height: '100%',
  objectFit: 'cover',
  transform: `scaleX(-1) scale(${VOICE_ACTING_MOBILE_CAMERA_FRAME_SCALE})`,
  transformOrigin: 'center center',
};

/** Khóa portrait khi bật camera mobile (user gesture); gỡ khi tắt camera. */
let cameraOrientationLockHeld = false;

const tryLockPortraitForVoiceCamera = async () => {
  if (typeof window === 'undefined' || !window.screen?.orientation?.lock) {
    return;
  }
  try {
    await window.screen.orientation.lock('portrait');
    cameraOrientationLockHeld = true;
  } catch {
    try {
      await window.screen.orientation.lock('portrait-primary');
      cameraOrientationLockHeld = true;
    } catch {
      // Một số trình duyệt chỉ lock được trong fullscreen — bỏ qua.
    }
  }
};

const unlockPortraitForVoiceCamera = () => {
  if (!cameraOrientationLockHeld) {
    return;
  }
  cameraOrientationLockHeld = false;
  try {
    window.screen.orientation?.unlock?.();
  } catch {
    // ignore
  }
};

/** Đổi lesson hoặc URL → reset hẳn player, tránh video kẹt buffer khi chuyển bài. */
const voiceActingPlayerKey = computed(
  () => `${String(props.lessonId)}::${props.videoSrc}`
);

const closeQueuedFollowUpModal = () => {
  queuedFollowUpModalOpen.value = false;
};

const goToVoiceActingsList = () => {
  router.visit(route('profile.voice-actings'));
};

const openConfirmModal = () => {
  confirmModalOpen.value = true;
};
const closeConfirmModal = () => {
  confirmModalOpen.value = false;
};

const syncFullscreenState = () => {
  if (typeof document === 'undefined') {
    fullscreenActive.value = false;
    return;
  }
  fullscreenActive.value = !!document.fullscreenElement;
};

onMounted(() => {
  syncFullscreenState();
  if (typeof window !== 'undefined') {
    layoutMediaQuery = window.matchMedia('(max-width: 767px)');
    layoutMediaQueryHandler = () => {
      isMobileLayout.value = !!layoutMediaQuery?.matches;
    };
    layoutMediaQueryHandler();
    layoutMediaQuery.addEventListener?.('change', layoutMediaQueryHandler);
  }
  if (typeof document !== 'undefined') {
    document.addEventListener('fullscreenchange', syncFullscreenState);
  }
});

const toggleFullscreen = async () => {
  if (typeof document === 'undefined') {
    return;
  }

  if (document.fullscreenElement) {
    try {
      await document.exitFullscreen();
    } catch {
      // ignore
    }
    return;
  }

  const container =
    studioContainer.value || playerRef.value?.getContainerElement?.();
  if (!container || typeof container.requestFullscreen !== 'function') {
    noticeError('Trình duyệt không hỗ trợ Fullscreen.', 5000);
    return;
  }

  try {
    await container.requestFullscreen();
  } catch {
    noticeError('Không bật được Fullscreen.', 5000);
  }
};

const cancelCreateVideo = () => {
  pendingRecording.value = null;
  pendingMimeType.value = 'video/webm';
  closeConfirmModal();
};

const runStartDubRecording = async () => {
  const videoEl = playerRef.value?.getVideoElement?.();
  if (videoEl && videoEl.readyState < 2) {
    noticeError(
      'Video chưa sẵn sàng. Vui lòng bấm Play một lần rồi thử lại.',
      6000
    );
    return;
  }

  uploadBusy.value = false;
  queuedFollowUpModalOpen.value = false;
  confirmModalOpen.value = false;
  pendingRecording.value = null;
  pendingMimeType.value = 'video/webm';

  await startRecording();
};

const uploadRecording = async (blob, mimeType) => {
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

  return res;
};

const confirmCreateVideo = async () => {
  const blob = pendingRecording.value;
  const mimeType = pendingMimeType.value;
  if (!blob) {
    closeConfirmModal();
    return;
  }

  closeConfirmModal();
  uploadBusy.value = true;

  try {
    const startRes = await uploadRecording(blob, mimeType);
    const recordingId = startRes.data?.recording_id;
    if (!startRes.data?.success || !recordingId) {
      throw new Error(startRes.data?.message || 'Không thể gửi bản ghi.');
    }
    queuedFollowUpModalOpen.value = true;
  } catch (err) {
    const msg =
      err.response?.data?.message ||
      err.__serverMessage ||
      err.message ||
      'Upload thất bại. Vui lòng thử lại.';
    noticeError(msg, 8000);
  } finally {
    uploadBusy.value = false;
    pendingRecording.value = null;
    pendingMimeType.value = 'video/webm';
  }
};

const buildWebmFileName = () => {
  const now = new Date();
  const timestamp = now
    .toISOString()
    .replace(/[:.]/g, '-')
    .replace('T', '_')
    .replace('Z', '');
  const safeCourse = String(props.courseSlug || 'course').replace(
    /[^a-zA-Z0-9_-]+/g,
    '-'
  );
  const safeLesson = String(props.lessonId || 'lesson').replace(
    /[^a-zA-Z0-9_-]+/g,
    '-'
  );
  return `voice-acting_${safeCourse}_lesson-${safeLesson}_${timestamp}.webm`;
};

const downloadWebmToDevice = async () => {
  const blob = pendingRecording.value;
  if (!blob) {
    closeConfirmModal();
    return;
  }

  const fileName = buildWebmFileName();

  // Trigger download theo flow chuẩn của browser để tăng khả năng ghi Download History.
  const downloadUrl = URL.createObjectURL(blob);
  const anchor = document.createElement('a');
  anchor.href = downloadUrl;
  anchor.download = fileName;
  anchor.rel = 'noopener';
  document.body.appendChild(anchor);
  anchor.click();
  anchor.remove();
  URL.revokeObjectURL(downloadUrl);

  pendingRecording.value = null;
  pendingMimeType.value = 'video/webm';
  closeConfirmModal();
};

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

/** Dùng chung cho getUserMedia camera (video+audio) và recorder — tránh hai lần mở mic trên một số máy. */
const voiceActingMicOpts = {
  micEchoCancellation: false,
  micNoiseSuppression: false,
  micAutoGainControl: false,
  micChannelCount: 1,
};

const {
  isSupported: isRecorderSupported,
  isRecording,
  isMobileImmersiveMode,
  recordingError,
  elapsedLabel: recordingElapsedLabel,
  startRecording,
  stopRecording,
} = useVoiceActingRecorderClient({
  getMainVideo: () => playerRef.value?.getVideoElement?.() || null,
  /** Trên điện thoại, fullscreen phải là cả studio (2 hàng: video + camera), không phải chỉ vùng video. */
  getContainerElement: () => {
    if (
      typeof window !== 'undefined' &&
      window.matchMedia('(max-width: 767px)').matches
    ) {
      return studioContainer.value || null;
    }
    return playerRef.value?.getContainerElement?.() || null;
  },
  getCameraVideo: pickCameraPreviewVideo,
  getCameraEnabled: () => cameraEnabled.value,
  /** Khi webcam đã mở kèm mic (cùng luồng), recorder dùng audio từ đây thay vì getUserMedia chỉ-audio lần hai. */
  getSharedAudioMediaStream: () =>
    cameraEnabled.value && cameraStream.value ? cameraStream.value : null,
  preferFullscreenOnMobile: true,
  mode: 'canvas',
  /** Một file video+audio như flow cũ (upload server). Đặt true khi muốn thử tách video + dub. */
  preferSplitRecording: false,
  micOnlyAudio: false,
  includeVideoAudio: true,
  allowWebAudioOnIOS: true,
  ...voiceActingMicOpts,
  /**
   * Mic path: GainNode trước compressor (mặc định composable 1.25).
   * Tăng nhẹ để tiếng video vọng vào mic rõ hơn; giọng cũng lớn tỷ lệ — tránh nói quá sát mic nếu bị méo.
   */
  micGain: 2.0,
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
    pendingRecording.value = blob;
    pendingMimeType.value = mimeType || 'video/webm';
    openConfirmModal();
  },
});

const startDubRecording = async () => {
  // Mobile: keep 2-frame layout stable; don't auto-trigger camera permission.
  // User can tap "Bật live" manually if they want camera.
  if (!isMobileLayout.value && !cameraEnabled.value) {
    // Best-effort: on non-mobile, enable camera like clicking "Bật live".
    // If not supported / permission denied, still allow voice acting without camera.
    try {
      await startCamera();
    } catch {
      // Ignore.
    }
  }
  await runStartDubRecording();
};

const stopDubRecording = () => {
  const videoEl = playerRef.value?.getVideoElement?.();
  if (videoEl && stopOnEndedHandler) {
    videoEl.removeEventListener('ended', stopOnEndedHandler);
    stopOnEndedHandler = null;
  }
  // Stop playback immediately when recording stops (prepare to submit).
  playerRef.value?.pause?.();
  try {
    const el = playerRef.value?.getVideoElement?.();
    el?.pause?.();
  } catch {
    // ignore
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

  // Apply subtitle visibility setting
  loadedTrack.mode = subtitleVisible.value ? 'showing' : 'hidden';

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

// Subtitle settings management
const { isVisible: subtitleVisible, fontSize: subtitleFontSize } =
  useSubtitleSettings();

const updateSubtitleTrackMode = () => {
  if (!subtitleTrackRef.value?.track) {
    return;
  }
  subtitleTrackRef.value.track.mode = subtitleVisible.value
    ? 'showing'
    : 'hidden';
};

const updateSubtitleFontSize = () => {
  // No-op: font size is now applied via CSS variable in StoryVideoPlayer.
};

// Watch subtitle visibility changes and update track mode
watch(subtitleVisible, () => {
  updateSubtitleTrackMode();
});

// Watch subtitle font size changes and update cue styles
watch(subtitleFontSize, () => {
  updateSubtitleFontSize();
});

const applyOptionalCameraZoom = async (videoTrack, zoomInLevel = 0) => {
  if (!videoTrack || typeof videoTrack.getCapabilities !== 'function') {
    return;
  }
  let caps;
  try {
    caps = videoTrack.getCapabilities();
  } catch {
    return;
  }
  const z = caps?.zoom;
  if (!z || typeof z !== 'object') {
    return;
  }
  const minZ = z.min;
  const maxZ = z.max;
  if (minZ == null || maxZ == null || minZ > maxZ) {
    return;
  }
  if (minZ === maxZ) {
    return;
  }
  const t = Math.max(0, Math.min(1, Number(zoomInLevel) || 0));
  let targetZ = minZ + t * (maxZ - minZ);
  if (z.step != null && z.step > 0) {
    const n = Math.round((targetZ - minZ) / z.step);
    targetZ = minZ + n * z.step;
    if (targetZ < minZ) {
      targetZ = minZ;
    }
    if (targetZ > maxZ) {
      targetZ = maxZ;
    }
  }
  try {
    await videoTrack.applyConstraints({ advanced: [{ zoom: targetZ }] });
  } catch {
    try {
      await videoTrack.applyConstraints({ zoom: targetZ });
    } catch {
      // bỏ qua — máy / trình duyệt không áp dụng được
    }
  }
};

const stopCamera = () => {
  unlockPortraitForVoiceCamera();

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
    const isNarrow =
      typeof window !== 'undefined' &&
      window.matchMedia('(max-width: 767px)').matches;
    // Mobile (đặc biệt iPhone/Safari): ép gần 3:4 (4:3 dọc) — giảm crop/zoom sai khi khung hiển thị lệch tỷ lệ.
    const stream = await navigator.mediaDevices.getUserMedia({
      video: isNarrow
        ? {
            facingMode: 'user',
            aspectRatio: { ideal: 3 / 4 },
            width: { ideal: 720, max: 1280 },
            height: { ideal: 960, max: 1920 },
          }
        : {
            facingMode: 'user',
            width: { ideal: 1280 },
            height: { ideal: 720 },
          },
      audio: voiceActingMicAudioConstraints(voiceActingMicOpts),
    });

    if (!cameraPreviewMobileRef.value && !cameraPreviewDesktopRef.value) {
      stream.getTracks().forEach(track => track.stop());
      return;
    }

    if (isNarrow) {
      await tryLockPortraitForVoiceCamera();
    }

    const videoTrack = stream.getVideoTracks?.()[0];
    if (videoTrack) {
      await applyOptionalCameraZoom(
        videoTrack,
        VOICE_ACTING_CAMERA_ZOOM_IN_LEVEL
      );
      if (isNarrow && typeof window !== 'undefined') {
        window.setTimeout(() => {
          if (videoTrack.readyState !== 'live') {
            return;
          }
          if (cameraStream.value?.getVideoTracks?.()[0] !== videoTrack) {
            return;
          }
          applyOptionalCameraZoom(
            videoTrack,
            VOICE_ACTING_CAMERA_ZOOM_IN_LEVEL
          ).catch(() => {});
        }, 300);
      }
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
        ? 'Ban da tu choi quyen camera hoac micro. Hay cap quyen de long tieng.'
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
  layoutMediaQuery?.removeEventListener?.('change', layoutMediaQueryHandler);
  layoutMediaQuery = null;
  layoutMediaQueryHandler = null;
  if (typeof document !== 'undefined') {
    document.removeEventListener('fullscreenchange', syncFullscreenState);
  }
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
<style scoped>
/*
 * Fullscreen: chỉ ép grid 50/50 ở mobile (cùng max-width: 767px như còn lại).
 * Desktop / iPad: section camera có md:hidden nên không nằm trong grid; nếu dùng grid
 * 2 hàng, chỉ còn 1 section sẽ chỉ cao 50% màn hình (lỗi).
 */
.studio-root:fullscreen {
  width: 100%;
  max-width: 100vw;
  height: 100dvh;
  max-height: 100dvh;
  background: #000;
}

@media (max-width: 767px) {
  .studio-root:fullscreen {
    display: grid;
    width: 100%;
    max-width: 100vw;
    min-height: 0;
    height: 100dvh;
    grid-template-rows: minmax(0, 50dvh) minmax(0, 50dvh);
    grid-template-columns: minmax(0, 1fr);
  }

  .studio-root:fullscreen > section {
    min-height: 0;
    overflow: hidden;
    height: auto;
    border-bottom: 0;
  }
}

@media (min-width: 768px) {
  .studio-root:fullscreen {
    display: block;
  }

  .studio-root:fullscreen > section {
    min-height: 0;
    overflow: hidden;
    height: 100%;
    border-bottom: 0;
  }
}
</style>
