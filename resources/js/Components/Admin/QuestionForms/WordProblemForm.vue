<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Bài toán có lời văn</h3>

    <div class="space-y-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Đáp án <span class="text-red-500">*</span>
        </label>
        <textarea
          v-model="answer"
          rows="3"
          placeholder="Nhập đáp án cho bài toán..."
          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
          required
        ></textarea>
      </div>

      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">
          Các bước giải (tùy chọn)
        </label>
        <div class="space-y-2">
          <div
            v-for="(step, index) in localSteps"
            :key="index"
            class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
          >
            <span class="text-sm font-medium text-gray-600 w-8">Bước {{ index + 1 }}:</span>

            <input
              v-model="step.value"
              type="text"
              :placeholder="`Bước giải ${index + 1}`"
              class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >

            <button
              type="button"
              @click="removeStep(index)"
              class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
              :disabled="localSteps.length <= 1"
            >
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
              </svg>
            </button>
          </div>
        </div>

        <button
          type="button"
          @click="addStep"
          class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2 mt-2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
          </svg>
          <span>Thêm bước giải</span>
        </button>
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

const answer = ref(props.modelValue.correct_answer?.answer || '')
const localSteps = ref([
  { value: '' }
])

// Initialize with existing steps
if (props.modelValue.correct_answer?.steps && props.modelValue.correct_answer.steps.length > 0) {
  localSteps.value = props.modelValue.correct_answer.steps.map(step => ({
    value: step
  }))
}

// Watch for changes and emit
watch([answer, localSteps], () => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      answer: answer.value,
      steps: localSteps.value.map(step => step.value).filter(value => value.trim() !== '')
    }
  })
}, { deep: true })

const addStep = () => {
  localSteps.value.push({ value: '' })
}

const removeStep = (index) => {
  if (localSteps.value.length > 1) {
    localSteps.value.splice(index, 1)
  }
}
</script>
