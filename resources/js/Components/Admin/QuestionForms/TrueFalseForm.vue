<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Đáp án đúng</h3>

    <div class="space-y-3">
      <label class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
        <input
          type="radio"
          v-model="correctAnswer"
          value="true"
          class="w-4 h-4 text-blue-600 focus:ring-blue-500"
        >
        <span class="text-sm font-medium text-gray-900">Đúng</span>
      </label>

      <label class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg cursor-pointer hover:bg-gray-50">
        <input
          type="radio"
          v-model="correctAnswer"
          value="false"
          class="w-4 h-4 text-blue-600 focus:ring-blue-500"
        >
        <span class="text-sm font-medium text-gray-900">Sai</span>
      </label>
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

const correctAnswer = ref(props.modelValue.correct_answer?.answer?.toString() || '')

watch(correctAnswer, (newValue) => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      answer: newValue === 'true'
    }
  })
})
</script>
