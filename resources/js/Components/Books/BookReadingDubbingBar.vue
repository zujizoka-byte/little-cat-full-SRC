<template>
  <!-- Camera mirror — bé nhìn thấy mặt mình khi đọc (không ghi hình / lồng tiếng) -->
  <div class="dub-cam-zone">
    <div class="dub-cam-wrap">
      <div class="dub-cam-circle">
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

        <Transition name="dub-cam-fade" mode="out-in">
          <button
            v-if="cameraEnabled"
            key="off"
            type="button"
            class="dub-cam-circle__overlay dub-cam-off-btn"
            @click="toggleCameraState"
          >
            Tắt
          </button>
          <button
            v-else
            key="on"
            type="button"
            class="dub-cam-circle__overlay dub-cam-live-btn"
            @click="toggleCameraState"
          >
            Bật camera
          </button>
        </Transition>
      </div>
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
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import avatarDefault from '@/assets/img/avatar-default.png';

const page = usePage();
const avatarSrc = computed(
  () => page.props.auth?.user?.avatar || avatarDefault
);

const cameraEnabled = ref(false);
const cameraStream = ref(null);
const cameraPreviewRef = ref(null);
const cameraError = ref('');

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

onBeforeUnmount(() => {
  stopCamera();
});
</script>

<style scoped>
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

.dub-cam-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
}

.dub-cam-circle {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  overflow: hidden;
  background: #0f172a;
  border: 3px solid rgba(255, 255, 255, 0.82);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.38);
  flex-shrink: 0;
  position: relative;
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

.dub-cam-live-btn {
  background: rgba(59, 130, 246, 0.82);
  color: #fff;
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}
.dub-cam-live-btn:hover {
  background: rgba(37, 99, 235, 0.95);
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

@media (min-width: 768px) {
  .dub-cam-zone {
    top: 24px;
    left: 48px;
  }
  .dub-cam-circle {
    width: 150px;
    height: 150px;
  }
}

/* Mobile / tablet nhỏ: đẩy camera lên, video lệch lên trong khung tròn */
@media (max-width: 767px) {
  .dub-cam-zone {
    top: 6px;
    left: 20px;
    transform: translateY(-24px);
  }

  .dub-cam-circle {
    width: 90px;
    height: 90px;
  }

  .dub-cam-circle__video {
    height: 118%;
    object-position: center 22%;
    transform: scaleX(-1) translateY(-10%);
  }
}
</style>
