<template>
  <!--
    BookReadingDubbingBar
    ─────────────────────────────────────────────────────────────────────────
    Overlay lồng tiếng cho màn hình đọc sách.
    - Video output = màn hình đọc (getDisplayMedia) + camera bo tròn (composite vào canvas)
    - UI: nút mic tinh tế + camera circle preview cho user thấy mình
    - Camera preview (trên màn hình) chỉ là UI — không phải output video
  -->

  <!-- ── Camera zone: luôn hiện — video khi ON, avatar khi OFF ── -->
  <div class="dub-cam-zone">
    <div class="dub-cam-wrap">
      <div
        class="dub-cam-circle"
        :class="{ 'dub-cam-circle--recording': isRecording }"
      >
        <!-- Live camera -->
        <video
          ref="cameraPreviewRef"
          v-show="cameraEnabled"
          class="dub-cam-circle__video"
          autoplay
          muted
          playsinline
          webkit-playsinline
        />
        <!-- Avatar fallback khi camera OFF -->
        <img
          v-show="!cameraEnabled"
          :src="avatarSrc"
          class="dub-cam-circle__avatar"
          alt="avatar"
        />
        <!-- Overlay toggle -->
        <Transition name="dub-cam-fade" mode="out-in">
          <button
            v-if="cameraEnabled"
            key="off"
            class="dub-cam-circle__overlay dub-cam-off-btn"
            @click="toggleCameraState"
          >
            Tắt
          </button>
          <button
            v-else
            key="on"
            class="dub-cam-circle__overlay dub-cam-live-btn"
            @click="toggleCameraState"
          >
            Bật live
          </button>
        </Transition>
      </div>

      <!-- Stop button — hiện bên dưới khi đang ghi -->
      <Transition name="dub-pop">
        <button
          v-if="isRecording"
          class="dub-btn dub-btn--stop"
          title="Dừng quay"
          @click="stopRecording"
        >
          <span class="dub-rec-badge">
            <span class="dub-rec-dot" />
            {{ elapsedLabel }}
          </span>
          <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor">
            <rect x="4" y="4" width="16" height="16" rx="2" />
          </svg>
        </button>
      </Transition>
    </div>
  </div>

  <!-- ── Floating control bar (bottom-right) ───────────────────────────── -->
  <div class="dub-bar">
    <!-- Download: chỉ hiện sau khi dừng quay -->
    <Transition name="dub-pop">
      <button
        v-if="recordingBlob && !isRecording"
        class="dub-btn dub-btn--dl"
        title="Tải về"
        @click="downloadRecording(bookTitle)"
      >
        <svg
          width="14"
          height="14"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <path d="M12 15V3M7 10l5 5 5-5M20 21H4" />
        </svg>
      </button>
    </Transition>

    <!-- Discard: luôn hiện khi có video đã lưu -->
    <Transition name="dub-pop">
      <button
        v-if="recordingBlob"
        class="dub-btn dub-btn--discard"
        title="Xoá video"
        @click="discardRecording"
      >
        <svg
          width="13"
          height="13"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.5"
          stroke-linecap="round"
          stroke-linejoin="round"
        >
          <polyline points="3 6 5 6 21 6" />
          <path d="M19 6l-1 14a2 2 0 01-2 2H8a2 2 0 01-2-2L5 6" />
          <path d="M10 11v6M14 11v6M9 6V4a1 1 0 011-1h4a1 1 0 011 1v2" />
        </svg>
      </button>
    </Transition>

    <!-- Mic / Record button -->
    <button
      v-if="!isRecording"
      class="dub-btn dub-btn--mic"
      title="Bắt đầu lồng tiếng"
      @click="startDubbing"
    >
      <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
        <rect x="9" y="2" width="6" height="13" rx="3" />
        <path
          d="M5 10a7 7 0 0014 0"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
        />
        <line
          x1="12"
          y1="21"
          x2="12"
          y2="17"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
        />
        <line
          x1="8"
          y1="21"
          x2="16"
          y2="21"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
        />
      </svg>
    </button>
  </div>

  <!-- ── Error toast ────────────────────────────────────────────────────── -->
  <Teleport to="body">
    <Transition name="dub-toast">
      <div v-if="recordingError" class="dub-toast" role="alert">
        <svg
          width="14"
          height="14"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.2"
          stroke-linecap="round"
        >
          <circle cx="12" cy="12" r="10" />
          <line x1="12" y1="8" x2="12" y2="12" />
          <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        {{ recordingError }}
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, nextTick, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useBookReadingRecorder } from '@/composables/useBookReadingRecorder';
import avatarDefault from '@/assets/img/avatar-default.png';

defineProps({
  bookTitle: { type: String, default: 'reading' },
});

/* ── User avatar ─────────────────────────────────────────────────────────── */
const page = usePage();
const avatarSrc = computed(
  () => page.props.auth?.user?.avatar || avatarDefault
);

/* ── Camera state (UI) ───────────────────────────────────────────────────── */
const cameraEnabled = ref(false);
const cameraStream = ref(null);
const cameraPreviewRef = ref(null); // <video> hiển thị preview cho user

/* ── Recorder composable ─────────────────────────────────────────────────── */
const {
  isRecording,
  recordingBlob,
  elapsedLabel,
  recordingError,
  startRecording,
  stopRecording,
  downloadRecording,
  discardRecording,
} = useBookReadingRecorder({
  getCameraStream: () => cameraStream.value,
});

/* ── Gán stream vào <video> preview ─────────────────────────────────────── */
watch(
  [cameraStream, cameraPreviewRef],
  ([stream, el]) => {
    if (!el) return;
    el.srcObject = stream ?? null;
    if (stream) el.play().catch(() => {});
  },
  { immediate: true }
);

watch(cameraStream, async stream => {
  if (!stream) return;
  await nextTick();
  if (cameraPreviewRef.value) {
    cameraPreviewRef.value.srcObject = stream;
    cameraPreviewRef.value.play().catch(() => {});
  }
});

/* ── Camera toggle ───────────────────────────────────────────────────────── */
async function toggleCameraState() {
  if (cameraEnabled.value) {
    cameraStream.value?.getTracks?.().forEach(t => t.stop());
    cameraStream.value = null;
    cameraEnabled.value = false;
    if (cameraPreviewRef.value) cameraPreviewRef.value.srcObject = null;
    return;
  }

  try {
    const stream = await navigator.mediaDevices.getUserMedia({
      video: {
        facingMode: 'user',
        width: { ideal: 960 },
        height: { ideal: 960 },
      },
      audio: false,
    });
    cameraStream.value = stream;
    cameraEnabled.value = true;
  } catch (e) {
    // Error sẽ hiển thị qua recordingError từ composable nếu cần
  }
}

/* ── Start dubbing ────────────────────────────────────────────────────────── */
async function startDubbing() {
  await startRecording();
}
</script>

<style scoped>
/* ── Camera zone — góc trên phải ───────────────────────────────────────── */
.dub-cam-zone {
  position: absolute;
  top: 16px;
  left: 40px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  z-index: 20;
}

/* Camera wrap: circle + nút Tắt */
.dub-cam-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
}

/* Circle */
.dub-cam-circle {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  overflow: hidden;
  background: #0f172a;
  border: 3px solid rgba(255, 255, 255, 0.82);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.38);
  transition:
    border-color 0.2s,
    box-shadow 0.2s;
  flex-shrink: 0;
  position: relative;
}

.dub-cam-circle--recording {
  border-color: rgba(239, 68, 68, 0.88);
  box-shadow:
    0 0 0 3px rgba(239, 68, 68, 0.28),
    0 4px 18px rgba(0, 0, 0, 0.38);
}

.dub-cam-circle__video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scaleX(-1); /* selfie gương ngang */
  display: block;
}

.dub-cam-circle__avatar {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

/* Nút Tắt bên dưới circle */
/* Overlay bên trong circle — căn giữa dưới */
.dub-cam-circle__overlay {
  position: absolute;
  bottom: 10px;
  left: 50%;
  transform: translateX(-50%);
  border: none;
  border-radius: 20px;
  padding: 3px 10px;
  font-size: 0.6rem;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  letter-spacing: 0.03em;
  transition:
    background 0.15s,
    color 0.15s;
  z-index: 2;
}

/* "Tắt" */
.dub-cam-off-btn {
  background: rgba(20, 20, 30, 0.55);
  color: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}
.dub-cam-off-btn:hover {
  background: rgba(220, 38, 38, 0.75);
  color: #fff;
}

/* "Bật live" */
.dub-cam-live-btn {
  background: rgba(59, 130, 246, 0.82);
  color: #fff;
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}
.dub-cam-live-btn:hover {
  background: rgba(37, 99, 235, 0.95);
}

/* ── Floating control bar ───────────────────────────────────────────────── */
.dub-bar {
  position: absolute;
  bottom: 30svh;
  left: 14px;
  display: flex;
  flex-direction: column-reverse;
  align-items: center;
  gap: 8px;
  z-index: 30;
}

/* ── Common button ──────────────────────────────────────────────────────── */
.dub-btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 5px;
  border: none;
  cursor: pointer;
  border-radius: 50%;
  font-size: 0.72rem;
  font-weight: 700;
  transition:
    transform 0.15s,
    background 0.15s,
    opacity 0.15s;
  -webkit-tap-highlight-color: transparent;
  flex-shrink: 0;
}
.dub-btn:active {
  transform: scale(0.9);
}
.dub-btn:disabled {
  opacity: 0.4;
  cursor: not-allowed;
}

/* Mic — main button */
.dub-btn--mic {
  width: 44px;
  height: 44px;
  background: rgba(20, 20, 30, 0.72);
  color: #ddd;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  box-shadow: 0 2px 10px rgba(0, 0, 0, 0.35);
}
.dub-btn--mic:hover:not(:disabled) {
  background: rgba(40, 40, 55, 0.88);
  color: #fff;
}

/* Stop — while recording */
.dub-btn--stop {
  width: auto;
  height: 36px;
  padding: 0 10px;
  border-radius: 20px;
  background: rgba(220, 38, 38, 0.9);
  color: #fff;
  box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.5);
  animation: rec-pulse 2s ease-in-out infinite;
}
.dub-btn--stop:hover {
  background: rgba(185, 28, 28, 0.95);
}

/* Recording badge inside stop btn */
.dub-rec-badge {
  display: inline-flex;
  align-items: center;
  gap: 4px;
  font-size: 0.7rem;
  font-weight: 800;
  font-variant-numeric: tabular-nums;
  letter-spacing: 0.04em;
}

.dub-rec-dot {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #fff;
  animation: rec-blink 1.1s ease-in-out infinite;
  flex-shrink: 0;
}

.dub-btn--dl {
  width: 32px;
  height: 32px;
  background: rgba(34, 197, 94, 0.88);
  color: #fff;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}
.dub-btn--dl:hover {
  background: rgba(22, 163, 74, 0.95);
}

.dub-btn--discard {
  width: 30px;
  height: 30px;
  background: rgba(220, 38, 38, 0.9);
  color: #fff;
}
.dub-btn--discard:hover {
  background: rgba(185, 28, 28, 1);
}

/* ── Error toast ─────────────────────────────────────────────────────────── */
.dub-toast {
  position: fixed;
  bottom: 80px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(15, 15, 20, 0.92);
  color: #fff;
  padding: 10px 16px;
  border-radius: 14px;
  font-size: 0.8rem;
  display: flex;
  align-items: center;
  gap: 8px;
  max-width: calc(100vw - 32px);
  z-index: 9999;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
}

/* ── Animations ──────────────────────────────────────────────────────────── */
@keyframes rec-pulse {
  0%,
  100% {
    box-shadow: 0 0 0 0 rgba(220, 38, 38, 0.45);
  }
  50% {
    box-shadow: 0 0 0 7px rgba(220, 38, 38, 0);
  }
}
@keyframes rec-blink {
  0%,
  100% {
    opacity: 1;
  }
  50% {
    opacity: 0.2;
  }
}

/* ── Vue Transitions ─────────────────────────────────────────────────────── */
.dub-cam-fade-enter-active,
.dub-cam-fade-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}
.dub-cam-fade-enter-from,
.dub-cam-fade-leave-to {
  opacity: 0;
  transform: scale(0.85);
}

.dub-pop-enter-active,
.dub-pop-leave-active {
  transition:
    opacity 0.18s ease,
    transform 0.18s ease;
}
.dub-pop-enter-from,
.dub-pop-leave-to {
  opacity: 0;
  transform: scale(0.7) translateY(6px);
}

.dub-toast-enter-active,
.dub-toast-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s ease;
}
.dub-toast-enter-from,
.dub-toast-leave-to {
  opacity: 0;
  transform: translateX(-50%) translateY(8px);
}

/* ── Responsive ──────────────────────────────────────────────────────────── */
@media (min-width: 768px) {
  .dub-cam-zone {
    top: 24px;
    left: 48px;
  }

  .dub-cam-circle {
    width: 150px;
    height: 150px;
  }

  .dub-bar {
    bottom: 30svh;
    left: 48px;
  }

  .dub-btn--mic {
    width: 48px;
    height: 48px;
  }
}

@media (max-width: 480px) {
  .dub-cam-zone {
    top: 10px;
    left: 24px;
  }

  .dub-cam-circle {
    width: 90px;
    height: 90px;
  }

  .dub-bar {
    bottom: 30svh;
    left: 24px;
  }

  .dub-btn--mic {
    width: 40px;
    height: 40px;
  }
}
</style>
