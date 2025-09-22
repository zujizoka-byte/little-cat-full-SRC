<template>
  <div class="multiple-choice-question">
    <div class="text-center mb-8">
      <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ question.question_text }}</h3>

      <!-- Options Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
        <button
          v-for="(option, index) in options"
          :key="index"
          @click="selectOption(option)"
          :class="[
            'p-6 rounded-xl border-2 transition-all duration-200 text-left',
            selectedOption === option
              ? 'border-purple-500 bg-purple-50 text-purple-700 scale-105 shadow-lg'
              : 'border-gray-200 bg-white hover:border-purple-300 hover:bg-purple-25 hover:scale-102'
          ]"
        >
          <div class="flex items-center">
            <div class="w-8 h-8 rounded-full border-2 mr-4 flex items-center justify-center font-bold"
                 :class="selectedOption === option ? 'border-purple-500 bg-purple-500 text-white' : 'border-gray-300'">
              {{ String.fromCharCode(65 + index) }}
            </div>
            <div class="text-lg font-semibold">{{ option }}</div>
          </div>
        </button>
      </div>

      <!-- Answer Display -->
      <div v-if="selectedOption" class="mt-6">
        <div class="text-lg font-semibold text-gray-700">
          Bạn đã chọn: <span class="text-purple-600">{{ selectedOption }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  question: Object,
  userAnswer: [String, null]
})

const emit = defineEmits(['answer'])

const selectedOption = ref(props.userAnswer || null)

const options = computed(() => {
  // Lấy options từ question_options table
  if (props.question.options && props.question.options.length > 0) {
    return props.question.options.map(option => option.content)
  }

  // Fallback nếu không có options
  return ['A', 'B', 'C', 'D']
})

const selectOption = (option) => {
  selectedOption.value = option
  emit('answer', props.question.id, option)
}

// Watch for external changes to userAnswer
watch(() => props.userAnswer, (newValue) => {
  selectedOption.value = newValue
})

// Watch for question changes to reset selection
watch(() => props.question, () => {
  selectedOption.value = null
}, { deep: true })
</script>

<style scoped>
.hover\:scale-102:hover {
  transform: scale(1.02);
}
</style>
