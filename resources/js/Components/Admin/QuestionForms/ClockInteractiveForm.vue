<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Đồng hồ tương tác</h3>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Thời gian đúng <span class="text-red-500">*</span>
        </label>
        <input
          v-model="time"
          type="time"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Định dạng <span class="text-red-500">*</span>
        </label>
        <select
          v-model="format"
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        >
          <option value="12h">12 giờ (AM/PM)</option>
          <option value="24h">24 giờ</option>
        </select>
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

const time = ref(props.modelValue.correct_answer?.time || '')
const format = ref(props.modelValue.correct_answer?.format || '12h')

watch([time, format], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      time: time.value,
      format: format.value
    }
  })
})
</script>
