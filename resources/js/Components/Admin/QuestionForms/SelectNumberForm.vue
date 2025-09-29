<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Cấu hình chọn số</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Số đúng <span class="text-red-500">*</span>
        </label>
        <input
          v-model.number="correctNumber"
          type="number"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Khoảng từ
        </label>
        <input
          v-model.number="rangeFrom"
          type="number"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Khoảng đến
        </label>
        <input
          v-model.number="rangeTo"
          type="number"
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

const correctNumber = ref(props.modelValue.correct_answer?.number || 0)
const rangeFrom = ref(props.modelValue.correct_answer?.range?.[0] || null)
const rangeTo = ref(props.modelValue.correct_answer?.range?.[1] || null)

watch([correctNumber, rangeFrom, rangeTo], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      number: correctNumber.value,
      range: rangeFrom.value && rangeTo.value ? [rangeFrom.value, rangeTo.value] : null
    }
  })
})
</script>
