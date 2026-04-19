<template>
  <div
    ref="studioContainer"
    class="studio-root"
    :class="
      isMobileImmersiveMode
        ? 'fixed inset-0 z-[90] h-[100dvh] w-screen overflow-hidden'
        : 'relative grid min-h-[520px] h-[100dvh] grid-rows-2 bg-slate-100 md:block md:h-auto md:min-h-0'
    "
  >
    <section
      class="relative h-full border-b border-slate-200 bg-black md:border-b-0 md:h-auto"
      :class="fullscreenActive ? 'h-full' : 'md:aspect-video'"
    >
      <StoryVideoPlayer
        v-if="videoSrc"
        ref="playerRef"
        :autoplay="false"
        :hide-controls="true"
        :disable-click-toggle="true"
        :use-aspect-ratio="!(fullscreenActive || isMobileLayout)"
        :fit="isMobileLayout ? 'cover' : 'contain'"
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
          <!-- Fullscreen toggle (bottom-right) -->
          <button
            v-if="!isMobileLayout"
            type="button"
            class="absolute bottom-3 right-3 z-40 inline-flex h-11 w-11 items-center justify-center rounded-full bg-black/55 text-white shadow-lg ring-1 ring-white/15 backdrop-blur transition hover:bg-black/70 disabled:cursor-not-allowed disabled:opacity-50"
            :disabled="processingModalOpen || confirmModalOpen"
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
                !isRecorderSupported || processingModalOpen || confirmModalOpen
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
              :disabled="processingModalOpen"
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

    <section class="relative h-full bg-slate-900 md:hidden">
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

    <!-- Processing Modal (Full-screen, blocks UI) -->
    <div
      v-if="processingModalOpen"
      class="absolute inset-0 z-[70] flex items-center justify-center bg-black/70 p-4"
    >
      <div class="w-full max-w-lg rounded-2xl bg-white p-5 shadow-2xl">
        <div>
          <h3 class="text-base font-extrabold text-slate-900">
            {{ processingTitle }}
          </h3>
          <p class="mt-1 text-sm font-medium text-slate-600">
            {{ processingSubtitle }}
          </p>
        </div>

        <div v-if="processingState === 'processing'" class="mt-5">
          <div
            class="flex items-center gap-3 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3"
          >
            <svg
              class="h-5 w-5 animate-spin text-sky-600"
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
            <div class="text-sm font-semibold text-slate-700">
              Đang upload và xử lý video… vui lòng chờ
            </div>
          </div>
        </div>

        <div v-else-if="processingState === 'success'" class="mt-5 space-y-3">
          <div
            class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-800"
          >
            Tạo video thành công.
          </div>

          <button
            v-if="completedRecordingId"
            type="button"
            :disabled="downloadRecordingBusy"
            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-sky-600 px-4 py-3 text-sm font-extrabold text-white shadow-lg transition hover:bg-sky-500 disabled:cursor-not-allowed disabled:opacity-60"
            @click="downloadVoiceActingVideo"
          >
            {{ downloadRecordingBusy ? 'Đang tải xuống…' : 'Tải video về máy' }}
          </button>

          <p class="text-xs font-medium text-slate-600">
            Video sẽ bị xoá sau 1 giờ, vui lòng tải về máy.
          </p>

          <button
            type="button"
            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
            @click="closeProcessingModal"
          >
            Đóng
          </button>
        </div>

        <div v-else class="mt-5 space-y-3">
          <div
            class="rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm font-semibold text-rose-800"
          >
            {{
              processingErrorMessage ||
              'Có lỗi khi xử lý video. Vui lòng thử lại.'
            }}
          </div>
          <button
            type="button"
            class="w-full rounded-xl bg-slate-900 px-4 py-3 text-sm font-extrabold text-white transition hover:bg-slate-800"
            @click="closeProcessingModal"
          >
            Đóng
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
            Upload để server xử lý và nhận video MP4 khi hoàn tất.
          </p>
        </div>

        <div class="mt-5 grid grid-cols-1 gap-2 sm:grid-cols-2">
          <button
            type="button"
            class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-700 transition hover:bg-slate-50"
            @click="cancelCreateVideo"
          >
            Huỷ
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
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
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
const studioContainer = ref(null);
const cameraStream = ref(null);
const cameraEnabled = ref(false);
const cameraError = ref('');
const showGuide = ref(false);
let stopOnEndedHandler = null;
const processingModalOpen = ref(false);
const processingState = ref('idle'); // idle | processing | success | error
const processingErrorMessage = ref('');
const completedRecordingId = ref('');
/** URL MP4 public (S3/CDN) từ API status — dùng để tải trực tiếp khỏi bucket. */
const completedOutputUrl = ref('');
const downloadRecordingBusy = ref(false);
const confirmModalOpen = ref(false);
const pendingRecording = ref(null);
const pendingMimeType = ref('video/webm');
const fullscreenActive = ref(false);
const isMobileLayout = ref(false);

const avatarSrc = computed(() => props.userAvatar || avatarDefault);
const processingTitle = computed(() =>
  processingState.value === 'success'
    ? 'Hoàn tất'
    : processingState.value === 'error'
      ? 'Không thể tạo video'
      : 'Đang tạo video'
);
const processingSubtitle = computed(() =>
  processingState.value === 'success'
    ? 'Bạn có thể tải video về máy ngay bây giờ.'
    : processingState.value === 'error'
      ? 'Vui lòng thử lại sau.'
      : 'Đang xử lý trên server.'
);

const openProcessingModal = () => {
  processingModalOpen.value = true;
};
const closeProcessingModal = () => {
  processingModalOpen.value = false;
  processingState.value = 'idle';
  processingErrorMessage.value = '';
  completedRecordingId.value = '';
  completedOutputUrl.value = '';
  downloadRecordingBusy.value = false;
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
    const mq = window.matchMedia('(max-width: 767px)');
    const apply = () => {
      isMobileLayout.value = !!mq.matches;
    };
    apply();
    mq.addEventListener?.('change', apply);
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

  processingModalOpen.value = false;
  processingState.value = 'idle';
  processingErrorMessage.value = '';
  completedRecordingId.value = '';
  completedOutputUrl.value = '';
  downloadRecordingBusy.value = false;
  confirmModalOpen.value = false;
  pendingRecording.value = null;
  pendingMimeType.value = 'video/webm';

  await startRecording();
};

const uploadRecording = async (blob, mimeType) => {
  openProcessingModal();
  processingState.value = 'processing';
  processingErrorMessage.value = '';
  completedRecordingId.value = '';
  completedOutputUrl.value = '';
  downloadRecordingBusy.value = false;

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

const pollRecordingStatus = async recordingId => {
  // Ubuntu CPU + S3: job có thể lâu. Poll đều 10s cho đến khi DB có status terminal (`done` | `error`).
  // Lỗi HTTP mạng / 5xx trên một lần gọi không được báo hỏng sớm — chờ 10s rồi gọi lại.
  const maxWaitMs = 20 * 60 * 1000; // 20 minutes
  const start = Date.now();
  const sleepMs = 10_000; // 10 seconds

  while (Date.now() - start < maxWaitMs) {
    try {
      const res = await axios.get(
        route('stories.voice-acting.recordings.status', {
          course: props.courseSlug,
          lesson: props.lessonId,
          recording: recordingId,
        }),
        { timeout: 120_000 }
      );

      const status = String(res.data?.status || '');

      if (status === 'done') {
        return res.data;
      }

      if (status === 'error') {
        const msg = res.data?.message || 'Có lỗi khi xử lý video.';
        const err = new Error(msg);
        err.__serverMessage = msg;
        err.__isTerminalRecordingError = true;
        throw err;
      }

      // queued | processing | rỗng — chưa xong, tiếp tục poll.
    } catch (e) {
      if (e.__isTerminalRecordingError) {
        throw e;
      }

      const st = e.response?.status;
      if (st === 401 || st === 403) {
        throw e;
      }
      if (st === 404) {
        const err = new Error('Không tìm thấy bản ghi xử lý.');
        err.__serverMessage = err.message;
        err.__isTerminalRecordingError = true;
        throw err;
      }
      // Còn lại: timeout, network, 5xx… — không ném lỗi UI, chờ rồi poll lại.
    }

    await new Promise(r => setTimeout(r, sleepMs));
  }

  throw new Error('Xử lý quá lâu. Vui lòng thử lại.');
};

function triggerBlobFileDownload(blob, filename) {
  const blobObj =
    blob instanceof Blob
      ? blob.type && blob.type !== 'application/octet-stream'
        ? blob
        : new Blob([blob], { type: 'video/mp4' })
      : new Blob([blob], { type: 'video/mp4' });
  const blobUrl = URL.createObjectURL(blobObj);
  const a = document.createElement('a');
  a.href = blobUrl;
  a.download = filename;
  a.rel = 'noopener';
  a.style.display = 'none';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  window.setTimeout(() => {
    URL.revokeObjectURL(blobUrl);
  }, 2500);
}

/**
 * Cùng origin: trình duyệt cho phép thuộc tính `download` — gọi Save trực tiếp.
 * Khác origin (S3…): không dùng được — phải fetch blob rồi mới đặt tên file khi lưu.
 */
function trySameOriginAnchorDownload(url, filename) {
  try {
    const resolved = new URL(url, window.location.href);
    if (resolved.origin !== window.location.origin) {
      return false;
    }
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.rel = 'noopener';
    a.style.display = 'none';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    return true;
  } catch {
    return false;
  }
}

/** Tải file public (CORS cho phép) → byte-for-byte giống URL gốc (S3/CDN). */
async function savePublicUrlAsFile(url, fallbackFilename) {
  const res = await fetch(url, {
    mode: 'cors',
    credentials: 'omit',
    cache: 'no-store',
  });
  if (!res.ok) {
    throw new Error(`HTTP ${res.status}`);
  }
  const cd = res.headers.get('content-disposition');
  const parsed = filenameFromContentDisposition(cd);
  const filename = parsed || fallbackFilename;
  const buf = await res.arrayBuffer();
  const blob = new Blob([buf], { type: 'video/mp4' });
  triggerBlobFileDownload(blob, filename);
}

function filenameFromContentDisposition(header) {
  if (!header || typeof header !== 'string') {
    return null;
  }
  const star = /filename\*=(?:UTF-8'')?([^;]+)/i.exec(header);
  if (star) {
    const raw = star[1].trim().replace(/^["']|["']$/g, '');
    try {
      return decodeURIComponent(raw);
    } catch {
      return raw;
    }
  }
  const quoted = /filename="([^"]+)"/i.exec(header);
  if (quoted) {
    return quoted[1];
  }
  const plain = /filename=([^;\s]+)/i.exec(header);
  if (plain) {
    return plain[1].trim().replace(/^["']|["']$/g, '');
  }
  return null;
}

const downloadVoiceActingVideo = async () => {
  const id = completedRecordingId.value;
  if (!id || downloadRecordingBusy.value) {
    return;
  }
  const defaultFilename = `long-tieng-lesson-${props.lessonId}.mp4`;

  downloadRecordingBusy.value = true;
  try {
    const directUrl = completedOutputUrl.value?.trim();

    // 1) URL public (S3/CDN): ưu tiên lưu file trực tiếp — cùng origin thì chỉ cần <a download>.
    if (directUrl && /^https?:\/\//i.test(directUrl)) {
      if (trySameOriginAnchorDownload(directUrl, defaultFilename)) {
        notice('Đã bắt đầu tải video.', 2500);
        return;
      }
      try {
        await savePublicUrlAsFile(directUrl, defaultFilename);
        notice('Đã bắt đầu tải video.', 2500);
        return;
      } catch {
        // CORS / lỗi mạng → proxy qua Laravel.
      }
    }

    const url = route('stories.voice-acting.recordings.download', {
      course: props.courseSlug,
      lesson: props.lessonId,
      recording: id,
    });
    // Cùng origin: để trình duyệt tải trực tiếp (stream → file), khớp byte với server — tránh wrap Blob/axios.
    if (trySameOriginAnchorDownload(url, defaultFilename)) {
      notice('Đã bắt đầu tải video.', 2500);
      return;
    }
    const res = await fetch(url, {
      credentials: 'include',
      cache: 'no-store',
    });
    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`);
    }
    let filename = defaultFilename;
    const parsed = filenameFromContentDisposition(
      res.headers.get('content-disposition')
    );
    if (parsed) {
      filename = parsed;
    }
    const buf = await res.arrayBuffer();
    const blob = new Blob([buf], { type: 'video/mp4' });
    triggerBlobFileDownload(blob, filename);
    notice('Đã bắt đầu tải video.', 2500);
  } catch (err) {
    noticeError(
      err.response?.status === 404
        ? 'Video đã hết hạn hoặc không tìm thấy.'
        : 'Không tải được video. Vui lòng thử lại.',
      7000
    );
  } finally {
    downloadRecordingBusy.value = false;
  }
};

const confirmCreateVideo = async () => {
  const blob = pendingRecording.value;
  const mimeType = pendingMimeType.value;
  if (!blob) {
    closeConfirmModal();
    return;
  }

  closeConfirmModal();

  try {
    const startRes = await uploadRecording(blob, mimeType);
    const recordingId = startRes.data?.recording_id;
    if (!startRes.data?.success || !recordingId) {
      throw new Error(startRes.data?.message || 'Không thể bắt đầu xử lý.');
    }

    const done = await pollRecordingStatus(recordingId);
    if (done?.success && done?.status === 'done') {
      processingState.value = 'success';
      completedRecordingId.value = String(done.recording_id || recordingId);
      completedOutputUrl.value =
        typeof done.url === 'string' && /^https?:\/\//i.test(done.url.trim())
          ? done.url.trim()
          : '';
      notice('Tạo video thành công. Hãy tải về máy.', 3500);
    } else {
      processingState.value = 'error';
      processingErrorMessage.value = done?.message || 'Có lỗi khi xử lý video.';
      noticeError(processingErrorMessage.value, 8000);
    }
  } catch (err) {
    processingState.value = 'error';
    processingErrorMessage.value =
      err.response?.data?.message ||
      err.__serverMessage ||
      err.message ||
      'Upload thất bại. Vui lòng thử lại.';
    noticeError(processingErrorMessage.value, 8000);
  } finally {
    pendingRecording.value = null;
    pendingMimeType.value = 'video/webm';
  }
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
/* When the studio container itself is fullscreen, force a clean full-viewport layout
   (avoid grid rows leaving empty space / black screen glitches). */
.studio-root:fullscreen {
  display: block;
  width: 100vw;
  height: 100vh;
  background: #000;
}

.studio-root:fullscreen > section {
  height: 100%;
  border-bottom: 0;
}
</style>
