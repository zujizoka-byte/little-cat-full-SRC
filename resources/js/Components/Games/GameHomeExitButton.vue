<template>
  <div class="game-exit-controls" aria-live="polite">
    <!-- Back button (left) - show only if not on initial LOBBY screen -->
    <button
      v-if="showBackButton"
      type="button"
      class="game-back-btn"
      aria-label="Quay lại danh sách cấp độ"
      title="Quay lại"
      @click="onBackClick"
    >
      <span class="game-back-icon" aria-hidden="true">
        <svg
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M15 19l-7-7 7-7"
          />
        </svg>
      </span>
      <span class="game-back-label">Back</span>
    </button>

    <!-- Home button (right) -->
    <button
      type="button"
      class="game-home-exit-btn"
      aria-label="Về trang chủ"
      title="Về trang chủ"
      @click="showConfirm = true"
    >
      <span class="game-home-exit-icon" aria-hidden="true">
        <svg
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M3 10.5L12 3l9 7.5"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M5.5 9.5V21h13V9.5"
          />
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M9.5 21v-6h5v6"
          />
        </svg>
      </span>
      <span class="game-home-exit-label">Home</span>
    </button>
  </div>

  <!-- Back confirm modal -->
  <ConfirmModal
    :is-open="showBackConfirm"
    title="Quay lại danh sách cấp độ?"
    description="Bài làm của bạn không được lưu."
    cancel-text="Ở lại"
    confirm-text="Đồng ý, quay lại"
    confirm-color="blue"
    @update:is-open="showBackConfirm = $event"
    @confirm="navigateBack"
  />

  <!-- Home confirm modal -->
  <ConfirmModal
    :is-open="showConfirm"
    title="Quay về trang chủ?"
    description="Nếu bạn đang làm bài thì kết quả sẽ không được lưu khi quay về trang chủ. Bạn có chắc muốn thoát không?"
    cancel-text="Ở lại"
    confirm-text="Đồng ý, thoát"
    @update:is-open="showConfirm = $event"
    @confirm="navigateHome"
  >
    <template #icon>
      <svg
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M3 10.5L12 3l9 7.5"
        />
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M5.5 9.5V21h13V9.5"
        />
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M9.5 21v-6h5v6"
        />
      </svg>
    </template>
  </ConfirmModal>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { route } from 'ziggy-js';
import ConfirmModal from './ConfirmModal.vue';

const homeHref = computed(() => route('home.page'));
const showConfirm = ref(false);
const showBackConfirm = ref(false);
const currentGameState = ref('LOBBY');
const showBackButton = computed(() => currentGameState.value !== 'LOBBY');

function dispatchGameBackRequest() {
  if (typeof window === 'undefined') {
    return;
  }
  window.dispatchEvent(new CustomEvent('math-kids:back-request'));
}

function onBackClick() {
  if (currentGameState.value === 'PLAYING') {
    showBackConfirm.value = true;
    return;
  }
  dispatchGameBackRequest();
}

const navigateHome = () => {
  window.location.href = homeHref.value;
};

const navigateBack = () => {
  dispatchGameBackRequest();
};

function onGameStateChange(event) {
  const nextState = String(event?.detail?.state || '').trim();
  if (!nextState) {
    return;
  }
  currentGameState.value = nextState;
  if (nextState !== 'PLAYING') {
    showBackConfirm.value = false;
  }
}

onMounted(() => {
  if (typeof window === 'undefined') {
    return;
  }
  window.addEventListener('math-kids:state-change', onGameStateChange);
  // Ask game component to publish current state immediately.
  window.dispatchEvent(new CustomEvent('math-kids:state-request'));
});

onBeforeUnmount(() => {
  if (typeof window === 'undefined') {
    return;
  }
  window.removeEventListener('math-kids:state-change', onGameStateChange);
});
</script>

<style scoped>
.game-exit-controls {
  pointer-events: none;
  position: fixed;
  inset: 0;
  z-index: 120;
  display: flex;
  justify-content: flex-start;
  align-items: flex-end;
  padding: 14px;
  padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 14px);
}

.game-back-btn,
.game-home-exit-btn {
  pointer-events: auto;
  display: inline-flex;
  align-items: center;
  gap: 10px;
  min-height: 52px;
  border-radius: 999px;
  padding: 10px 16px 10px 12px;
  color: #0f172a;
  background: rgba(255, 255, 255, 0.94);
  border: 1px solid rgba(14, 116, 144, 0.25);
  box-shadow: 0 10px 28px rgba(14, 116, 144, 0.22);
  text-decoration: none;
  font-weight: 800;
  letter-spacing: 0.01em;
  backdrop-filter: blur(8px);
  -webkit-backdrop-filter: blur(8px);
  transition:
    transform 0.18s ease,
    box-shadow 0.18s ease,
    background-color 0.18s ease;
}

.game-home-exit-btn {
  margin-left: auto;
}

.game-back-btn:hover,
.game-home-exit-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 14px 32px rgba(14, 116, 144, 0.28);
  background: rgba(255, 255, 255, 0.98);
}

.game-back-btn:active,
.game-home-exit-btn:active {
  transform: translateY(0);
}

.game-back-btn:focus-visible,
.game-home-exit-btn:focus-visible {
  outline: none;
  box-shadow:
    0 0 0 3px rgba(14, 165, 233, 0.25),
    0 12px 30px rgba(14, 116, 144, 0.28);
}

.game-back-icon,
.game-home-exit-icon {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  width: 34px;
  height: 34px;
  border-radius: 999px;
  background: linear-gradient(135deg, #0ea5e9, #06b6d4);
  color: #fff;
  box-shadow: inset 0 -2px 4px rgba(255, 255, 255, 0.2);
}

.game-back-icon svg,
.game-home-exit-icon svg {
  width: 20px;
  height: 20px;
}

.game-back-label,
.game-home-exit-label {
  display: flex;
  align-items: center;
  font-size: 15px;
  line-height: 1.2;
  white-space: nowrap;
}

@media (max-width: 768px) {
  .game-exit-controls {
    padding: 10px;
    padding-bottom: calc(env(safe-area-inset-bottom, 0px) + 10px);
  }

  .game-back-btn,
  .game-home-exit-btn {
    min-height: 50px;
    padding: 9px 14px 9px 10px;
    gap: 8px;
  }

  .game-back-icon,
  .game-home-exit-icon {
    width: 32px;
    height: 32px;
  }

  .game-back-label,
  .game-home-exit-label {
    font-size: 14px;
  }
}
</style>
