<template>
  <div class="game-home-exit-wrap" aria-live="polite">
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
      <span class="game-home-exit-label">Trang chủ</span>
    </button>
  </div>

  <!-- Confirm Modal -->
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
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';
import ConfirmModal from './ConfirmModal.vue';

const homeHref = computed(() => route('home.page'));
const showConfirm = ref(false);

const navigateHome = () => {
  window.location.href = homeHref.value;
};
</script>

<style scoped>
.game-home-exit-wrap {
  pointer-events: none;
  position: fixed;
  right: 14px;
  bottom: calc(env(safe-area-inset-bottom, 0px) + 14px);
  z-index: 120;
}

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

.game-home-exit-btn:hover {
  transform: translateY(-1px);
  box-shadow: 0 14px 32px rgba(14, 116, 144, 0.28);
  background: rgba(255, 255, 255, 0.98);
}

.game-home-exit-btn:active {
  transform: translateY(0);
}

.game-home-exit-btn:focus-visible {
  outline: none;
  box-shadow:
    0 0 0 3px rgba(14, 165, 233, 0.25),
    0 12px 30px rgba(14, 116, 144, 0.28);
}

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

.game-home-exit-icon svg {
  width: 20px;
  height: 20px;
}

.game-home-exit-label {
  font-size: 15px;
  line-height: 1;
  white-space: nowrap;
}

@media (max-width: 768px) {
  .game-home-exit-wrap {
    right: 10px;
    bottom: calc(env(safe-area-inset-bottom, 0px) + 10px);
  }

  .game-home-exit-btn {
    min-height: 50px;
    padding: 9px 14px 9px 10px;
    gap: 8px;
  }

  .game-home-exit-icon {
    width: 32px;
    height: 32px;
  }

  .game-home-exit-label {
    font-size: 14px;
  }
}
</style>
