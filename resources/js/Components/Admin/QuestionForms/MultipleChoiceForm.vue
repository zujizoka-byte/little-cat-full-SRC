<template>
  <div class="space-y-4">
    <h3 class="text-md font-medium text-gray-900">Tùy chọn trả lời</h3>

    <div class="space-y-3">
      <div
        v-for="(option, index) in localOptions"
        :key="index"
        class="flex items-center space-x-3 p-3 border border-gray-200 rounded-lg"
      >
        <input
          type="radio"
          :name="`correct_option_${index}`"
          :checked="option.is_correct"
          @change="setCorrectOption(index)"
          class="w-4 h-4 text-blue-600 focus:ring-blue-500"
        >

        <input
          v-model="option.content"
          type="text"
          :placeholder="`Tùy chọn ${index + 1}`"
          class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >

        <select
          v-model="option.option_type"
          class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
        >
          <option value="text">Văn bản</option>
          <option value="image">Hình ảnh</option>
        </select>

        <button
          type="button"
          @click="removeOption(index)"
          class="p-2 text-red-600 hover:bg-red-50 rounded-lg transition-colors"
          :disabled="localOptions.length <= 2"
        >
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
          </svg>
        </button>
      </div>
    </div>

    <button
      type="button"
      @click="addOption"
      class="w-full p-3 border-2 border-dashed border-gray-300 rounded-lg text-gray-600 hover:border-blue-400 hover:text-blue-600 transition-colors flex items-center justify-center space-x-2"
      :disabled="localOptions.length >= 6"
    >
      <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
      </svg>
      <span>Thêm tùy chọn</span>
    </button>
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

const localOptions = ref([
  { content: '', option_type: 'text', is_correct: false },
  { content: '', option_type: 'text', is_correct: false }
])

// Initialize with existing options
if (props.modelValue.options && props.modelValue.options.length > 0) {
  localOptions.value = props.modelValue.options.map(option => ({
    content: option.content || '',
    option_type: option.option_type || 'text',
    is_correct: option.is_correct || false
  }))
}

// Watch for changes and emit
watch(localOptions, (newOptions) => {
  emit('update:modelValue', {
    ...props.modelValue,
    options: newOptions
  })
}, { deep: true })

const addOption = () => {
  if (localOptions.value.length < 6) {
    localOptions.value.push({
      content: '',
      option_type: 'text',
      is_correct: false
    })
  }
}

const removeOption = (index) => {
  if (localOptions.value.length > 2) {
    localOptions.value.splice(index, 1)
  }
}

const setCorrectOption = (index) => {
  // Uncheck all options first
  localOptions.value.forEach(option => {
    option.is_correct = false
  })
  // Set the selected option as correct
  localOptions.value[index].is_correct = true
}
</script>
