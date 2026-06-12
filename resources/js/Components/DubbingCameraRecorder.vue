<template>
  <!-- Floating Camera preview and recording control button -->
  <div
    class="dub-cam-zone"
    :class="[
      positionClass,
      layout === 'book' ? 'dub-cam-zone--book' : 'dub-cam-zone--math',
    ]"
    :style="stylePosition"
  >
    <div class="dub-cam-wrap">
      <div class="relative">
        <div
          class="dub-cam-circle"
          @mousedown="startDrag"
          @touchstart="startDrag"
        >
          <video
            v-show="cameraEnabled"
            ref="cameraPreviewRef"
            class="dub-cam-circle__video"
            autoplay
            muted
            playsinline
            webkit-playsinline
          />

          <img
            v-show="!cameraEnabled"
            :src="avatarSrc"
            class="dub-cam-circle__avatar"
            alt=""
          />
        </div>

        <!-- Small floating camera status/toggle button at bottom right corner of the circle -->
        <button
          type="button"
          class="dub-cam-status-btn"
          :class="{ 'dub-cam-status-btn--active': cameraEnabled }"
          @click.stop="toggleCameraState"
          @mousedown.stop
          @touchstart.stop
        >
          <svg
            v-if="cameraEnabled"
            class="dub-cam-status-btn__icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path d="M23 7l-7 5 7 5V7z" />
            <rect x="1" y="5" width="15" height="14" rx="2" ry="2" />
          </svg>
          <svg
            v-else
            class="dub-cam-status-btn__icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2.5"
            stroke-linecap="round"
            stroke-linejoin="round"
          >
            <path
              d="M16 16v1a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V7a2 2 0 0 1 2-2h2m5.66 0H14a2 2 0 0 1 2 2v3.34l1 1L23 7v10l-2.5-1.78"
            />
            <line x1="1" y1="1" x2="23" y2="23" />
          </svg>
        </button>
      </div>

      <!-- Screen recording control button -->
      <button
        type="button"
        class="dub-rec-btn"
        :class="{ 'dub-rec-btn--recording': isRecording }"
        @click.stop="toggleRecordingState"
        @mousedown.stop
        @touchstart.stop
      >
        <span class="dub-rec-btn__dot"></span>
        {{
          isRecording
            ? layout === 'book'
              ? 'Dừng lồng tiếng (' + formatTime(elapsedSeconds) + ')'
              : 'Dừng ghi hình (' + formatTime(elapsedSeconds) + ')'
            : layout === 'book'
              ? 'Lồng tiếng'
              : 'Ghi hình'
        }}
      </button>
    </div>
  </div>

  <Teleport to="body">
    <Transition name="dub-toast">
      <div v-if="cameraError" class="dub-toast" role="alert">
        <svg
          width="14"
          height="14"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.2"
          stroke-linecap="round"
          aria-hidden="true"
        >
          <circle cx="12" cy="12" r="10" />
          <line x1="12" y1="8" x2="12" y2="12" />
          <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        {{ cameraError }}
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import {
  computed,
  nextTick,
  onBeforeUnmount,
  onMounted,
  ref,
  watch,
} from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import avatarDefault from '@/assets/img/avatar-default.png';

const props = defineProps({
  // Custom canvas drawing callback: drawCallback(ctx, canvas, cameraVideo)
  drawCallback: {
    type: Function,
    default: null,
  },
  // Prefix for downloadeable recorded video file
  fileNamePrefix: {
    type: String,
    default: 'record',
  },
  // Mode: 'canvas' (custom drawer loop) or 'screen' (screen recording with camera overlay)
  mode: {
    type: String,
    default: 'canvas',
  },
  // CSS class to control floating position
  positionClass: {
    type: String,
    default: '',
  },
  // Layout/theme: 'book' (default) or 'math'
  layout: {
    type: String,
    default: 'book',
  },
});

const emit = defineEmits(['recording-state-change']);

const pageData = usePage();
const avatarSrc = computed(
  () => pageData.props.auth?.user?.avatar || avatarDefault
);

const cameraEnabled = ref(false);
const cameraStream = ref(null);
const cameraPreviewRef = ref(null);
const cameraError = ref('');

// Dragging functionality to reposition floating recorder
const posX = ref(null);
const posY = ref(null);
const isDragging = ref(false);
let isDragged = false;

const stylePosition = computed(() => {
  if (posX.value === null || posY.value === null) {
    return {};
  }
  return {
    left: `${posX.value}px`,
    top: `${posY.value}px`,
    right: 'auto',
    bottom: 'auto',
    position: props.layout === 'math' ? 'fixed' : 'absolute',
    transform: 'none',
  };
});

let startMouseX = 0;
let startMouseY = 0;
let startPosX = 0;
let startPosY = 0;
let parentWidth = 0;
let parentHeight = 0;
let elWidth = 0;
let elHeight = 0;

function startDrag(e) {
  // Only drag with left mouse click or touch
  if (e.type === 'mousedown' && e.button !== 0) return;

  isDragged = false;
  const touch = e.type === 'touchstart' ? e.touches[0] : e;
  startMouseX = touch.clientX;
  startMouseY = touch.clientY;

  const el = e.currentTarget.closest('.dub-cam-zone');
  if (!el) return;

  if (props.layout === 'math') {
    // Math mode: fixed positioning relative to viewport
    parentWidth = window.innerWidth;
    parentHeight = window.innerHeight;
    elWidth = el.offsetWidth;
    elHeight = el.offsetHeight;

    const rect = el.getBoundingClientRect();
    startPosX = rect.left;
    startPosY = rect.top;
  } else {
    // Book mode: absolute positioning relative to parent container
    const parent = el.offsetParent || document.body;
    parentWidth = parent.clientWidth;
    parentHeight = parent.clientHeight;
    elWidth = el.offsetWidth;
    elHeight = el.offsetHeight;

    startPosX = el.offsetLeft;
    startPosY = el.offsetTop;
  }

  posX.value = startPosX;
  posY.value = startPosY;

  isDragging.value = true;

  if (e.type === 'mousedown') {
    window.addEventListener('mousemove', onDrag);
    window.addEventListener('mouseup', stopDrag);
  } else {
    window.addEventListener('touchmove', onDrag, { passive: false });
    window.addEventListener('touchend', stopDrag);
  }
}

function onDrag(e) {
  if (!isDragging.value) return;

  // Prevent scroll bounce on mobile Safari
  if (e.cancelable) {
    e.preventDefault();
  }

  const touch = e.type === 'touchmove' ? e.touches[0] : e;
  const deltaX = touch.clientX - startMouseX;
  const deltaY = touch.clientY - startMouseY;

  if (Math.abs(deltaX) > 4 || Math.abs(deltaY) > 4) {
    isDragged = true;
  }

  let newX = startPosX + deltaX;
  let newY = startPosY + deltaY;

  const minX = 8;
  const maxX = parentWidth - elWidth - 8;
  const minY = 8;
  const maxY = parentHeight - elHeight - 8;

  posX.value = Math.max(minX, Math.min(newX, maxX));
  posY.value = Math.max(minY, Math.min(newY, maxY));
}

function stopDrag() {
  isDragging.value = false;
  window.removeEventListener('mousemove', onDrag);
  window.removeEventListener('mouseup', stopDrag);
  window.removeEventListener('touchmove', onDrag);
  window.removeEventListener('touchend', stopDrag);

  if (!isDragged) {
    toggleCameraState();
  }
}

// Responsive Layout state for recording
const isMobileLayout = ref(false);

const updateLayoutState = () => {
  if (typeof window !== 'undefined') {
    const isSmallScreen =
      props.layout === 'math'
        ? window.matchMedia('(max-width: 1024px)').matches
        : window.matchMedia('(max-width: 767px)').matches;
    const isPortrait = window.innerHeight > window.innerWidth;
    isMobileLayout.value = isSmallScreen || isPortrait;
  }
};

let inertiaBeforeHook = null;

onMounted(() => {
  updateLayoutState();
  if (typeof window !== 'undefined') {
    window.addEventListener('resize', updateLayoutState);
  }

  inertiaBeforeHook = router.on('before', event => {
    if (isRecording.value) {
      const confirmLeave = confirm(
        'Bạn đang lồng tiếng/ghi hình. Nếu chuyển trang, tiến trình quay sẽ dừng và lưu lại. Bạn có chắc chắn muốn chuyển trang?'
      );
      if (!confirmLeave) {
        event.preventDefault();
      }
    }
  });
});

// Recording State variables
const isRecording = ref(false);
const elapsedSeconds = ref(0);
let mediaRecorder = null;
let recordChunks = [];
let canvasIntervalId = null;
let timerIntervalId = null;
let mixedStream = null;
let activeMicStream = null;
let activeDisplayStream = null;
let activeCanvasStream = null;
let screenVideoElement = null;
let activeAudioCtx = null;

// Image caching helpers
const imageCache = {};
function getCachedImage(url) {
  if (!url) return null;
  if (imageCache[url]) return imageCache[url];
  const img = new Image();
  img.src = url;
  img.crossOrigin = 'anonymous';
  imageCache[url] = img;
  return img;
}

watch(
  avatarSrc,
  newSrc => {
    if (newSrc) getCachedImage(newSrc);
  },
  { immediate: true }
);

function assignStream(stream) {
  const el = cameraPreviewRef.value;
  if (!el) return;
  el.srcObject = stream ?? null;
  if (stream) el.play().catch(() => {});
}

watch([cameraStream, cameraPreviewRef], ([stream]) => assignStream(stream), {
  immediate: true,
});

watch(cameraStream, async stream => {
  await nextTick();
  assignStream(stream);
});

function isIOSDevice() {
  if (typeof navigator === 'undefined') return false;
  return (
    /iPad|iPhone|iPod/.test(navigator.userAgent) ||
    (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)
  );
}

function cameraVideoConstraints() {
  if (isIOSDevice()) {
    return {
      facingMode: 'user',
      width: { ideal: 720 },
      height: { ideal: 960 },
    };
  }
  return {
    width: { ideal: 960 },
    height: { ideal: 960 },
  };
}

function stopCamera() {
  cameraStream.value?.getTracks?.().forEach(t => t.stop());
  cameraStream.value = null;
  cameraEnabled.value = false;
  if (cameraPreviewRef.value) cameraPreviewRef.value.srcObject = null;
}

async function toggleCameraState() {
  cameraError.value = '';

  if (cameraEnabled.value) {
    stopCamera();
    return;
  }

  if (!navigator.mediaDevices?.getUserMedia) {
    cameraError.value = 'Trình duyệt không hỗ trợ camera.';
    return;
  }

  const videoConstraints = cameraVideoConstraints();
  const attempts = [videoConstraints, true];

  for (const video of attempts) {
    try {
      const stream = await navigator.mediaDevices.getUserMedia({
        video,
        audio: false,
      });
      cameraStream.value = stream;
      cameraEnabled.value = true;
      return;
    } catch (e) {
      if (e?.name === 'NotAllowedError') {
        cameraError.value =
          'Bạn cần cho phép camera để bé nhìn thấy mình khi đọc.';
        return;
      }
      if (e?.name === 'NotFoundError') {
        cameraError.value = 'Không tìm thấy camera trên thiết bị.';
        return;
      }
    }
  }

  cameraError.value = 'Không mở được camera. Vui lòng thử lại.';
}

function getSupportedMimeType() {
  const types = [
    'video/mp4;codecs=h264,aac',
    'video/mp4;codecs=h264',
    'video/mp4',
    'video/webm;codecs=vp9,opus',
    'video/webm;codecs=vp8,opus',
    'video/webm',
  ];
  for (const type of types) {
    if (MediaRecorder.isTypeSupported(type)) {
      return type;
    }
  }
  return '';
}

// ── Screen Recording Canvas Drawer ──
function drawScreenFrame(
  ctx,
  canvas,
  screenVideo,
  cameraVideo,
  isCamEnabled,
  avatarSrcVal
) {
  const w = canvas.width;
  const h = canvas.height;

  // 1. Draw screen stream background
  if (screenVideo && screenVideo.readyState >= 2) {
    ctx.drawImage(screenVideo, 0, 0, w, h);
  } else {
    // Fill placeholder background if screen video not ready
    ctx.fillStyle = '#0f172a';
    ctx.fillRect(0, 0, w, h);
    ctx.fillStyle = '#ffffff';
    ctx.font = '24px sans-serif';
    ctx.textAlign = 'center';
    ctx.fillText('Đang chuẩn bị màn hình...', w / 2, h / 2);
  }

  // 2. Draw circular camera video overlay or avatar
  const diameter = 160;
  const radius = diameter / 2;

  // Responsive camera positioning in the final recorded video
  let camX, camY;
  if (w < h) {
    // Mobile/Portrait: Top-right (or centered top)
    camX = w - diameter - 24;
    camY = 40;
  } else {
    // Desktop/Landscape: Top-left
    camX = 40;
    camY = 40;
  }

  if (isCamEnabled && cameraVideo && cameraVideo.readyState >= 2) {
    ctx.save();
    ctx.beginPath();
    ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
    ctx.closePath();
    ctx.clip();

    ctx.translate(camX + diameter, camY);
    ctx.scale(-1, 1);
    ctx.drawImage(cameraVideo, 0, 0, diameter, diameter);
    ctx.restore();

    ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
    ctx.stroke();
  } else {
    // Draw avatar circle if camera is off
    const avatarImg = getCachedImage(avatarSrcVal);
    if (avatarImg && avatarImg.complete && avatarImg.naturalWidth > 0) {
      ctx.save();
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
      ctx.closePath();
      ctx.clip();
      ctx.drawImage(avatarImg, camX, camY, diameter, diameter);
      ctx.restore();

      ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
      ctx.lineWidth = 4;
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
      ctx.stroke();
    }
  }
}

async function startRecording() {
  cameraError.value = '';
  recordChunks = [];
  elapsedSeconds.value = 0;

  // 1. Get audio microphone stream (always try to request microphone for both layouts)
  let micStream = null;
  try {
    micStream = await navigator.mediaDevices.getUserMedia({ audio: true });
    activeMicStream = micStream;
  } catch (err) {
    console.warn('Microphone access denied or not available:', err);
    if (props.layout !== 'math') {
      cameraError.value = 'Bạn cần cấp quyền truy cập micro để ghi âm.';
      return;
    }
  }

  // Resume intercepted system audio context if suspended
  if (typeof window !== 'undefined') {
    if (window.globalAudioCtx && window.globalAudioCtx.state === 'suspended') {
      window.globalAudioCtx.resume().catch(() => {});
    }
  }

  // 2. Setup screen sharing stream if mode === 'screen'
  let displayStream = null;
  if (props.mode === 'screen') {
    if (!navigator.mediaDevices?.getDisplayMedia) {
      cameraError.value = 'Trình duyệt không hỗ trợ quay màn hình.';
      if (micStream) micStream.getTracks().forEach(t => t.stop());
      activeMicStream = null;
      return;
    }
    try {
      displayStream = await navigator.mediaDevices.getDisplayMedia({
        video: { frameRate: 30 },
        audio: true,
      });
      activeDisplayStream = displayStream;

      // Create video element to feed the stream into canvas
      screenVideoElement = document.createElement('video');
      screenVideoElement.srcObject = displayStream;
      screenVideoElement.muted = true;
      screenVideoElement.playsInline = true;
      screenVideoElement.play().catch(() => {});
    } catch (err) {
      cameraError.value = 'Bạn cần cho phép quay màn hình để lồng tiếng.';
      if (micStream) micStream.getTracks().forEach(t => t.stop());
      activeMicStream = null;
      return;
    }
  }

  // 3. Setup canvas based on layout (720x1280 for mobile 9:16, 1280x720 for ipad/desktop 16:9)
  const canvas = document.createElement('canvas');
  if (isMobileLayout.value) {
    canvas.width = 720;
    canvas.height = 1280;
  } else {
    canvas.width = 1280;
    canvas.height = 720;
  }
  const ctx = canvas.getContext('2d');

  // 4. Animation frame loop (30 FPS for smooth video)
  const fps = 30;
  const intervalMs = 1000 / fps;
  const tick = () => {
    const cameraVideoEl = cameraPreviewRef.value;

    if (props.drawCallback) {
      props.drawCallback(ctx, canvas, cameraVideoEl, cameraEnabled.value);
    } else {
      drawScreenFrame(
        ctx,
        canvas,
        screenVideoElement,
        cameraVideoEl,
        cameraEnabled.value,
        avatarSrc.value
      );
    }
  };

  tick();
  canvasIntervalId = setInterval(tick, intervalMs);

  // 5. Capture canvas video stream
  const canvasStream = canvas.captureStream(fps);
  activeCanvasStream = canvasStream;

  const videoTrack = canvasStream.getVideoTracks()[0];
  let mixedAudioTrack = null;

  const AudioContextClass = window.AudioContext || window.webkitAudioContext;
  if (AudioContextClass) {
    try {
      activeAudioCtx = new AudioContextClass();
      const destination = activeAudioCtx.createMediaStreamDestination();
      let hasSource = false;

      // 1. Connect mic stream
      if (micStream && micStream.getAudioTracks().length > 0) {
        const micSource = activeAudioCtx.createMediaStreamSource(micStream);
        micSource.connect(destination);
        hasSource = true;
      }

      // 2. Connect intercepted game audio
      if (typeof window !== 'undefined' && window.globalAudioDestination) {
        const gameSource = activeAudioCtx.createMediaStreamSource(
          window.globalAudioDestination.stream
        );
        gameSource.connect(destination);
        hasSource = true;
      }

      // 3. Connect screen sharing/display audio (if available)
      const displayAudioTrack = displayStream?.getAudioTracks()[0];
      if (displayAudioTrack) {
        const displaySource = activeAudioCtx.createMediaStreamSource(
          new MediaStream([displayAudioTrack])
        );
        displaySource.connect(destination);
        hasSource = true;
      }

      if (hasSource) {
        mixedAudioTrack = destination.stream.getAudioTracks()[0];
      }
    } catch (e) {
      console.warn(
        'Web Audio API mixing failed, falling back to single source:',
        e
      );
      if (micStream && micStream.getAudioTracks().length > 0) {
        mixedAudioTrack = micStream.getAudioTracks()[0];
      } else if (
        typeof window !== 'undefined' &&
        window.globalAudioDestination
      ) {
        mixedAudioTrack =
          window.globalAudioDestination.stream.getAudioTracks()[0];
      }
    }
  } else {
    // Web Audio API not supported fallback
    if (micStream && micStream.getAudioTracks().length > 0) {
      mixedAudioTrack = micStream.getAudioTracks()[0];
    } else if (typeof window !== 'undefined' && window.globalAudioDestination) {
      mixedAudioTrack =
        window.globalAudioDestination.stream.getAudioTracks()[0];
    }
  }

  const tracks = [videoTrack];
  if (mixedAudioTrack) {
    tracks.push(mixedAudioTrack);
  }
  mixedStream = new MediaStream(tracks);

  // 6. Initialize MediaRecorder with resolution quality and device fallbacks
  const mimeType = getSupportedMimeType();
  const isMp4 = mimeType.includes('mp4');
  const extension = isMp4 ? 'mp4' : 'webm';

  const recOptions = {
    videoBitsPerSecond: 2500000, // 2.5 Mbps for crisp HD text and visuals
  };
  if (mimeType) {
    recOptions.mimeType = mimeType;
  }

  try {
    mediaRecorder = new MediaRecorder(mixedStream, recOptions);
  } catch (e) {
    mediaRecorder = new MediaRecorder(mixedStream);
  }

  mediaRecorder.ondataavailable = e => {
    if (e.data && e.data.size > 0) {
      recordChunks.push(e.data);
    }
  };

  mediaRecorder.onstop = () => {
    // Stop tracks after recording ends
    if (activeMicStream) {
      activeMicStream.getTracks().forEach(t => t.stop());
      activeMicStream = null;
    }
    if (activeDisplayStream) {
      activeDisplayStream.getTracks().forEach(t => t.stop());
      activeDisplayStream = null;
    }
    if (activeCanvasStream) {
      activeCanvasStream.getTracks().forEach(t => t.stop());
      activeCanvasStream = null;
    }
    if (screenVideoElement) {
      screenVideoElement.srcObject = null;
      screenVideoElement = null;
    }
    if (activeAudioCtx) {
      try {
        activeAudioCtx.close();
      } catch (e) {
        // Ignore audio context close errors
      }
      activeAudioCtx = null;
    }

    const blob = new Blob(recordChunks, { type: mimeType || 'video/webm' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `${props.fileNamePrefix}-${Date.now()}.${extension}`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  };

  mediaRecorder.start();
  isRecording.value = true;
  emit('recording-state-change', true);

  timerIntervalId = setInterval(() => {
    elapsedSeconds.value++;
  }, 1000);
}

function stopRecording() {
  if (mediaRecorder && mediaRecorder.state !== 'inactive') {
    mediaRecorder.stop();
  }
  if (canvasIntervalId) {
    clearInterval(canvasIntervalId);
    canvasIntervalId = null;
  }
  if (timerIntervalId) {
    clearInterval(timerIntervalId);
    timerIntervalId = null;
  }
  isRecording.value = false;
  emit('recording-state-change', false);
}

function toggleRecordingState() {
  if (isRecording.value) {
    stopRecording();
  } else {
    startRecording();
  }
}

function formatTime(sec) {
  const m = Math.floor(sec / 60);
  const s = sec % 60;
  return `${m}:${s < 10 ? '0' : ''}${s}`;
}

const handleBeforeUnload = e => {
  if (isRecording.value) {
    e.preventDefault();
    e.returnValue =
      'Hệ thống đang ghi hình/lồng tiếng. Nếu tải lại trang, video đang quay sẽ bị mất. Bạn có chắc chắn muốn tải lại?';
    return e.returnValue;
  }
};

watch(isRecording, recording => {
  if (typeof window !== 'undefined') {
    if (recording) {
      window.addEventListener('beforeunload', handleBeforeUnload);
    } else {
      window.removeEventListener('beforeunload', handleBeforeUnload);
    }
  }
});

onBeforeUnmount(() => {
  stopCamera();
  stopRecording();
  if (typeof window !== 'undefined') {
    window.removeEventListener('resize', updateLayoutState);
    window.removeEventListener('beforeunload', handleBeforeUnload);
  }
  if (inertiaBeforeHook) {
    inertiaBeforeHook();
  }
});
</script>

<style scoped>
/* Common styles */
.dub-cam-zone {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.dub-cam-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
}

.dub-cam-circle {
  border-radius: 50%;
  overflow: hidden;
  background: #0f172a;
  border-style: solid;
  border-color: rgba(255, 255, 255, 0.82);
  flex-shrink: 0;
  position: relative;
  cursor: grab;
  user-select: none;
  touch-action: none;
}
.dub-cam-circle:active {
  cursor: grabbing;
}

.dub-cam-circle__video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scaleX(-1);
  display: block;
}

.dub-cam-circle__avatar {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.dub-cam-circle__overlay {
  position: absolute;
  left: 0;
  right: 0;
  bottom: 0;
  width: 100%;
  border: none;
  cursor: pointer;
  white-space: nowrap;
  letter-spacing: 0.02em;
  transition:
    background 0.15s,
    color 0.15s;
  z-index: 2;
  display: flex;
  align-items: center;
  justify-content: center;
}

.dub-cam-off-btn {
  background: rgba(15, 23, 42, 0.65);
  color: #fff;
}
.dub-cam-off-btn:hover {
  background: rgba(239, 68, 68, 0.85);
  color: #fff;
}

.dub-cam-live-btn {
  background: rgba(59, 130, 246, 0.85);
  color: #fff;
}
.dub-cam-live-btn:hover {
  background: rgba(37, 99, 235, 0.95);
}

.dub-rec-btn {
  color: #fff;
  border: none;
  cursor: pointer;
  display: flex;
  align-items: center;
  transition: all 0.2s;
  font-family: inherit;
}
.dub-rec-btn:hover {
  background: #dc2626;
  transform: translateY(-1px);
}
.dub-rec-btn__dot {
  border-radius: 50%;
  background: #fff;
}

/* --- Mode: Book (mode="canvas") --- */
.dub-cam-zone--book {
  position: absolute;
  top: 16px;
  left: 40px;
  gap: 6px;
  z-index: 20;
}
.dub-cam-zone--book .dub-cam-wrap {
  gap: 5px;
}
.dub-cam-zone--book .dub-cam-circle {
  width: 120px;
  height: 120px;
  border-width: 3px;
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.38);
}
.dub-cam-zone--book .dub-cam-circle__overlay {
  bottom: 0;
  height: 35%;
  font-size: 0.75rem;
  font-weight: 800;
}
.dub-cam-zone--book .dub-rec-btn {
  margin-top: 6px;
  background: #ef4444;
  border-radius: 20px;
  padding: 6px 14px;
  font-size: 0.75rem;
  font-weight: 800;
  gap: 6px;
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
}
.dub-cam-zone--book .dub-rec-btn--recording {
  background: #374151;
  box-shadow: 0 4px 12px rgba(55, 65, 81, 0.3);
  animation: rec-pulse 1.5s infinite;
}
.dub-cam-zone--book .dub-rec-btn__dot {
  width: 8px;
  height: 8px;
}
.dub-cam-zone--book .dub-rec-btn--recording .dub-rec-btn__dot {
  background: #ef4444;
}

/* --- Mode: Math (mode="screen") --- */
.dub-cam-zone--math {
  position: fixed;
  top: 16px;
  left: 24px;
  right: auto;
  bottom: auto;
  transform: none;
  gap: 4px;
  z-index: 9999;
}
.dub-cam-zone--math .dub-cam-wrap {
  gap: 4px;
}
.dub-cam-zone--math .dub-cam-circle {
  width: 100px;
  height: 100px;
  border-width: 2px;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
}
.dub-cam-zone--math .dub-cam-circle__overlay {
  bottom: 0;
  height: 35%;
  font-size: 0.75rem;
  font-weight: 800;
}
.dub-cam-zone--math .dub-rec-btn {
  margin-top: 2px;
  background: #ef4444;
  border-radius: 14px;
  padding: 6px 12px;
  font-size: 0.75rem;
  font-weight: 800;
  gap: 4px;
  box-shadow: 0 3px 8px rgba(239, 68, 68, 0.25);
}
.dub-cam-zone--math .dub-rec-btn--recording {
  background: #374151;
  box-shadow: 0 3px 8px rgba(55, 65, 81, 0.25);
  animation: rec-pulse 1.5s infinite;
}
.dub-cam-zone--math .dub-rec-btn__dot {
  width: 6px;
  height: 6px;
}
.dub-cam-zone--math .dub-rec-btn--recording .dub-rec-btn__dot {
  background: #ef4444;
}

@keyframes rec-pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.04);
  }
  100% {
    transform: scale(1);
  }
}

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

/* Media Queries: Book vs Math */
@media (min-width: 768px) {
  .dub-cam-zone--book {
    top: 24px;
    left: 48px;
  }
  .dub-cam-zone--book .dub-cam-circle {
    width: 150px;
    height: 150px;
  }
  .dub-cam-zone--book .dub-rec-btn {
    padding: 8px 16px;
    font-size: 0.8rem;
  }
}

@media (max-width: 767px) {
  .dub-cam-zone--book {
    top: 6px;
    right: 16px;
    left: auto;
    transform: translateY(-24px);
  }
  .dub-cam-zone--book .dub-cam-circle {
    width: 76px;
    height: 76px;
    border-width: 2.5px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.25);
  }
  .dub-cam-zone--book .dub-cam-circle__video {
    height: 118%;
    object-position: center 22%;
    transform: scaleX(-1) translateY(-10%);
  }
  .dub-cam-zone--book .dub-rec-btn {
    padding: 4px 10px;
    font-size: 0.7rem;
    margin-top: 4px;
  }
}

@media (max-width: 767px) {
  .dub-cam-zone--math {
    position: fixed;
    top: 10px;
    left: 50%;
    right: auto;
    bottom: auto;
    transform: translateX(-50%);
  }
  .dub-cam-zone--math .dub-cam-circle {
    width: 80px;
    height: 80px;
    border-width: 2px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.22);
  }
  .dub-cam-zone--math .dub-cam-circle__video {
    height: 118%;
    object-position: center 22%;
    transform: scaleX(-1) translateY(-10%);
  }
  .dub-cam-zone--math .dub-cam-circle__overlay {
    bottom: 0;
    height: 38%;
    font-size: 0.65rem;
    font-weight: 800;
  }
  .dub-cam-zone--math .dub-rec-btn {
    padding: 4px 10px;
    font-size: 0.65rem;
    margin-top: 2px;
    border-radius: 12px;
  }
  .dub-cam-zone--math .dub-rec-btn__dot {
    width: 4px;
    height: 4px;
  }
}

.dub-cam-status-btn {
  position: absolute;
  bottom: 0;
  right: 0;
  width: 38px;
  height: 38px;
  border-radius: 50%;
  border: 2px solid #fff;
  background: #ef4444;
  color: #fff;
  cursor: pointer;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
  z-index: 10;
  transition: all 0.15s;
}
.dub-cam-status-btn--active {
  background: #10b981;
}
.dub-cam-status-btn__icon {
  width: 18px;
  height: 18px;
}

@media (max-width: 1024px) {
  .dub-cam-status-btn {
    width: 26px;
    height: 26px;
    border-width: 1.5px;
  }
  .dub-cam-status-btn__icon {
    width: 12px;
    height: 12px;
  }
}
</style>
