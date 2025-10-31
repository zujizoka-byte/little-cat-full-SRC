<template>
  <div class="flex items-center space-x-2">
    <div class="flex items-center space-x-2 bg-gray-100 px-3 py-1 rounded-lg">
      <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
        <path
          d="M3 4a1 1 0 011-1h12a1 1 0 011 1v2a1 1 0 01-1 1H4a1 1 0 01-1-1V4zM3 10a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H4a1 1 0 01-1-1v-6zM14 9a1 1 0 00-1 1v6a1 1 0 001 1h2a1 1 0 001-1v-6a1 1 0 00-1-1h-2z"
        />
      </svg>
      <select
        :value="modelValue"
        @input="$emit('update:modelValue', $event.target.value)"
        class="bg-transparent border-none outline-none text-sm font-medium"
      >
        <option value="reorder">Reorder</option>
      </select>
    </div>
  </div>
</template>

<script setup>
defineProps({
  modelValue: {
    type: String,
    required: true,
  },
});

defineEmits(['update:modelValue']);
</script>
