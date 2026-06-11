<template>
  <button
    type="button"
    :disabled="disabled"
    class="inline-flex items-center gap-1.5 rounded-md border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-500 transition hover:bg-gray-50 hover:text-gray-600 disabled:cursor-not-allowed disabled:opacity-50"
    :class="buttonClass"
    aria-label="Tải lại audio"
    title="Tải lại audio"
    @click="$emit('click')"
  >
    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path
        stroke-linecap="round"
        stroke-linejoin="round"
        stroke-width="2.2"
        d="M20 12a8 8 0 11-2.34-5.66M20 12V6.8m0 5.2h-5.2"
      />
    </svg>
    <span>{{ label }}</span>
  </button>
</template>

<script setup>
defineProps({
  disabled: {
    type: Boolean,
    default: false,
  },
  label: {
    type: String,
    default: 'Tải lại audio',
  },
  buttonClass: {
    type: String,
    default: '',
  },
});

defineEmits(['click']);
</script>
