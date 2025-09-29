<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Tính toán</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Biểu thức <span class="text-red-500">*</span>
        </label>
        <input
          v-model="expression"
          type="text"
          placeholder="Ví dụ: 2 + 3 * 4"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Kết quả đúng <span class="text-red-500">*</span>
        </label>
        <input
          v-model.number="result"
          type="number"
          step="any"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  modelValue: {
    type: Object,
    required: true
  }
})

const emit = defineEmits(['update:modelValue'])

const expression = ref(props.modelValue.correct_answer?.expression || '')
const result = ref(props.modelValue.correct_answer?.result || null)

watch([expression, result], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      expression: expression.value,
      result: result.value
    }
  })
})
</script>
