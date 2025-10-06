<template>
  <!-- Modal Overlay -->
  <div
    v-if="isOpen"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 w-full h-full"
    @click="handleOverlayClick"
  >
    <!-- Modal Content -->
    <div
      class="bg-white rounded-xl shadow-2xl max-w-md w-full mx-4 transform transition-all duration-300"
      :class="isOpen ? 'scale-100 opacity-100' : 'scale-95 opacity-0'"
      @click.stop
    >
      <!-- Modal Header -->
      <div
        class="flex items-center justify-between px-6 py-3 border-b border-gray-200"
      >
        <h3 class="text-lg font-semibold text-gray-900">
          {{ title }}
        </h3>
        <button
          v-if="showCloseButton"
          @click="close"
          class="text-gray-400 hover:text-gray-600 transition-colors"
        >
          <svg
            class="w-6 h-6"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6">
        <div class="flex items-start">
          <!-- Icon -->
          <div v-if="icon" class="flex-shrink-0 mr-4">
            <div
              :class="[
                'w-10 h-10 rounded-full flex items-center justify-center',
                iconClass || 'bg-blue-100 text-blue-600',
              ]"
            >
              <svg
                v-if="icon === 'warning'"
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"
                />
              </svg>
              <svg
                v-else-if="icon === 'info'"
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <svg
                v-else-if="icon === 'success'"
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <svg
                v-else-if="icon === 'error'"
                class="w-6 h-6"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
          </div>

          <!-- Content -->
          <div class="flex-1">
            <p class="text-gray-700 leading-relaxed">
              {{ message }}
            </p>
          </div>
        </div>
      </div>

      <!-- Modal Footer -->
      <div
        class="flex items-center justify-end gap-3 px-6 py-3 border-t border-gray-200"
      >
        <button
          v-if="showCancel"
          @click="handleCancel"
          :class="[
            'px-4 py-2 rounded-lg font-medium transition-colors',
            cancelClass || 'bg-gray-100 text-gray-700 hover:bg-gray-200',
          ]"
        >
          {{ cancelText }}
        </button>
        <button
          @click="handleConfirm"
          :class="[
            'px-4 py-2 rounded-lg font-medium transition-colors',
            confirmClass || 'btn-primary-custom',
          ]"
        >
          {{ confirmText }}
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue';

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false,
  },
  title: {
    type: String,
    default: 'Xác nhận',
  },
  message: {
    type: String,
    required: true,
  },
  confirmText: {
    type: String,
    default: 'Xác nhận',
  },
  cancelText: {
    type: String,
    default: 'Hủy',
  },
  showCancel: {
    type: Boolean,
    default: true,
  },
  showCloseButton: {
    type: Boolean,
    default: true,
  },
  icon: {
    type: String,
    default: 'warning',
    validator: value => ['warning', 'info', 'success', 'error'].includes(value),
  },
  iconClass: {
    type: String,
    default: '',
  },
  confirmClass: {
    type: String,
    default: '',
  },
  cancelClass: {
    type: String,
    default: '',
  },
  closeOnOverlay: {
    type: Boolean,
    default: true,
  },
});

const emit = defineEmits(['confirm', 'cancel', 'close']);

const handleConfirm = () => {
  emit('confirm');
};

const handleCancel = () => {
  emit('cancel');
};

const close = () => {
  emit('close');
};

const handleOverlayClick = () => {
  if (props.closeOnOverlay) {
    close();
  }
};

// Close modal on Escape key
const handleKeydown = event => {
  if (event.key === 'Escape' && props.isOpen) {
    close();
  }
};

watch(
  () => props.isOpen,
  isOpen => {
    if (isOpen) {
      document.addEventListener('keydown', handleKeydown);
      document.body.style.overflow = 'hidden';
    } else {
      document.removeEventListener('keydown', handleKeydown);
      document.body.style.overflow = '';
    }
  }
);
</script>
