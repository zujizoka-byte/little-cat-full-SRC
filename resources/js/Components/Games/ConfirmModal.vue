<template>
  <Teleport to="body">
    <Transition name="confirm-fade">
      <div
        v-if="isOpen"
        class="confirm-overlay"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-modal-title"
        @click.self="handleCancel"
      >
        <div class="confirm-modal">
          <div v-if="$slots.icon" class="confirm-icon-wrap" aria-hidden="true">
            <slot name="icon" />
          </div>
          <h2 id="confirm-modal-title" class="confirm-title">{{ title }}</h2>
          <p v-if="description" class="confirm-description">
            {{ description }}
          </p>
          <slot v-if="$slots.default" name="default" />
          <div class="confirm-actions">
            <button
              type="button"
              class="confirm-btn confirm-btn-cancel"
              @click="handleCancel"
            >
              {{ cancelText }}
            </button>
            <button
              type="button"
              :class="[
                'confirm-btn',
                `confirm-btn-confirm confirm-btn-${confirmColor}`,
              ]"
              @click="handleConfirm"
            >
              {{ confirmText }}
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount, watch } from 'vue';

const props = defineProps({
  isOpen: { type: Boolean, required: true },
  title: { type: String, required: true },
  description: { type: String, default: '' },
  cancelText: { type: String, default: 'Ở lại' },
  confirmText: { type: String, default: 'Đồng ý' },
  confirmColor: { type: String, default: 'blue' }, // 'blue', 'red', etc.
});

const emit = defineEmits(['update:isOpen', 'confirm', 'cancel']);

const handleCancel = () => {
  emit('update:isOpen', false);
  emit('cancel');
};

const handleConfirm = () => {
  emit('update:isOpen', false);
  emit('confirm');
};

const onKeydown = e => {
  if (e.key === 'Escape' && props.isOpen) {
    handleCancel();
  }
};

onMounted(() => {
  window.addEventListener('keydown', onKeydown);
});

onBeforeUnmount(() => {
  window.removeEventListener('keydown', onKeydown);
});
</script>

<style scoped>
.confirm-overlay {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 16px;
  background: rgba(15, 23, 42, 0.55);
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}

.confirm-modal {
  width: 100%;
  max-width: 360px;
  background: #fff;
  border-radius: 24px;
  padding: 32px 28px 28px;
  text-align: center;
  box-shadow: 0 24px 60px rgba(0, 0, 0, 0.18);
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 0;
}

.confirm-icon-wrap {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 56px;
  height: 56px;
  border-radius: 999px;
  background: linear-gradient(135deg, #0ea5e9, #06b6d4);
  color: #fff;
  margin-bottom: 18px;
  box-shadow: 0 6px 16px rgba(14, 165, 233, 0.35);
}

.confirm-icon-wrap svg {
  width: 28px;
  height: 28px;
}

.confirm-title {
  font-size: 18px;
  font-weight: 800;
  color: #0f172a;
  margin: 0 0 10px;
  line-height: 1.3;
}

.confirm-description {
  font-size: 14px;
  color: #64748b;
  margin: 0 0 28px;
  line-height: 1.65;
}

.confirm-actions {
  display: flex;
  gap: 10px;
  width: 100%;
}

.confirm-btn {
  flex: 1;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  min-height: 46px;
  border-radius: 999px;
  font-size: 15px;
  font-weight: 800;
  text-decoration: none;
  cursor: pointer;
  transition:
    transform 0.15s ease,
    box-shadow 0.15s ease;
  border: none;
}

.confirm-btn:active {
  transform: scale(0.97);
}

.confirm-btn-cancel {
  background: #f1f5f9;
  color: #475569;
}

.confirm-btn-cancel:hover {
  background: #e2e8f0;
}

.confirm-btn-confirm {
  color: #fff;
  box-shadow: 0 4px 14px rgba(14, 165, 233, 0.4);
}

.confirm-btn-confirm:hover {
  box-shadow: 0 6px 20px rgba(14, 165, 233, 0.5);
  transform: translateY(-1px);
}

/* Blue (default) */
.confirm-btn-blue {
  background: linear-gradient(135deg, #0ea5e9, #06b6d4);
}

/* Red */
.confirm-btn-red {
  background: linear-gradient(135deg, #f87171, #dc2626);
}

.confirm-btn-red:hover {
  box-shadow: 0 6px 20px rgba(239, 68, 68, 0.5);
}

/* Transition */
.confirm-fade-enter-active,
.confirm-fade-leave-active {
  transition: opacity 0.2s ease;
}

.confirm-fade-enter-active .confirm-modal,
.confirm-fade-leave-active .confirm-modal {
  transition:
    transform 0.2s ease,
    opacity 0.2s ease;
}

.confirm-fade-enter-from,
.confirm-fade-leave-to {
  opacity: 0;
}

.confirm-fade-enter-from .confirm-modal {
  transform: scale(0.95) translateY(8px);
  opacity: 0;
}

.confirm-fade-leave-to .confirm-modal {
  transform: scale(0.95) translateY(8px);
  opacity: 0;
}
</style>
