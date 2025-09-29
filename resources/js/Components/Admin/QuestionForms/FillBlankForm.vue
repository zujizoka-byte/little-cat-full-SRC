<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Đáp án điền chỗ trống</h3>

    <div class="space-y-3">
      <div
        v-for="(answer, index) in localAnswers"
        :key="index"
        class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
      >
        <span class="text-sm font-medium text-gray-600 w-8">Chỗ {{ index + 1 }}:</span>

        <input
          v-model="answer.value"
          type="text"
          :placeholder="`Đáp án cho chỗ trống ${index + 1}`"
          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <button
          type="button"
          @click="removeAnswer(index)"
          class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          :disabled="localAnswers.length <= 1"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
        </button>
      </div>
    </div>

    <button
      type="button"
      @click="addAnswer"
      class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
      </svg>
      <span>Thêm đáp án</span>
    </button>

    <div class="mt-4 p-3 bg-blue-50 rounded-lg">
      <p class="text-sm text-blue-800">
        <strong>Lưu ý:</strong> Trong nội dung câu hỏi, hãy sử dụng dấu <code class="bg-blue-100 px-1 rounded">___</code> để đánh dấu chỗ trống cần điền.
      </p>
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

const localAnswers = ref([
  { value: '' }
])

// Initialize with existing answers
if (props.modelValue.correct_answer?.answers && props.modelValue.correct_answer.answers.length > 0) {
  localAnswers.value = props.modelValue.correct_answer.answers.map(answer => ({
    value: answer
  }))
}

// Watch for changes and emit
watch(localAnswers, (newAnswers) => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      answers: newAnswers.map(answer => answer.value).filter(value => value.trim() !== '')
    }
  })
}, { deep: true })

const addAnswer = () => {
  localAnswers.value.push({ value: '' })
}

const removeAnswer = (index) => {
  if (localAnswers.value.length > 1) {
    localAnswers.value.splice(index, 1)
  }
}
</script>
