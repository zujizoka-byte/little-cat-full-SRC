<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Dãy số đúng</h3>

    <div class="space-y-3">
      <div
        v-for="(number, index) in localSequence"
        :key="index"
        class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
      >
        <span class="text-sm font-medium text-gray-600 w-8">{{ index + 1 }}.</span>

        <input
          v-model.number="number.value"
          type="number"
          :placeholder="`Số thứ ${index + 1}`"
          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <button
          type="button"
          @click="removeNumber(index)"
          class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          :disabled="localSequence.length <= 2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
        </button>
      </div>
    </div>

    <button
      type="button"
      @click="addNumber"
      class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
      </svg>
      <span>Thêm số</span>
    </button>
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

const localSequence = ref([
  { value: null },
  { value: null }
])

// Initialize with existing sequence
if (props.modelValue.correct_answer?.sequence && props.modelValue.correct_answer.sequence.length > 0) {
  localSequence.value = props.modelValue.correct_answer.sequence.map(number => ({
    value: number
  }))
}

// Watch for changes and emit
watch(localSequence, (newSequence) => {
  emit('update:modelValue', {
    ...props.modelValue,
    correct_answer: {
      sequence: newSequence.map(item => item.value).filter(value => value !== null)
    }
  })
}, { deep: true })

const addNumber = () => {
  localSequence.value.push({ value: null })
}

const removeNumber = (index) => {
  if (localSequence.value.length > 2) {
    localSequence.value.splice(index, 1)
  }
}
</script>
