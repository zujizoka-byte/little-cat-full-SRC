<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Dãy số</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Quy luật <span class="text-red-500">*</span>
        </label>
        <input
          v-model="pattern"
          type="text"
          placeholder="Ví dụ: +2, *3, -1"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Dãy số (cách nhau bởi dấu phẩy)
        </label>
        <input
          v-model="sequenceText"
          type="text"
          placeholder="1, 3, 5, 7, 9"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, computed } from 'vue'

const props = defineProps({
  modelValue: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['update:modelValue'])

const pattern = ref(props.modelValue.correct_answer?.pattern || '')
const sequenceText = ref(props.modelValue.correct_answer?.sequence?.join(', ') || '')

const sequence = computed(() => {
  return sequenceText.value
    .split(',')
    .map(item => parseFloat(item.trim()))
    .filter(num => !isNaN(num))
})

watch([pattern, sequence], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      pattern: pattern.value,
      sequence: sequence.value
    }
  })
})
</script>
