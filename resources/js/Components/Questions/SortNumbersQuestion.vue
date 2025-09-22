<template>
  <div class="sort-numbers-question">
    <div class="max-w-4xl mx-auto">
      <!-- Question Text -->
      <div class="text-center mb-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ question.question_text }}</h3>
        <p v-if="question.instruction" class="text-lg text-gray-600 mb-6">
          {{ question.instruction }}
        </p>
        <div v-if="question.level" class="inline-block px-3 py-1 rounded-full text-sm font-medium mb-4"
             :class="{
               'bg-green-100 text-green-700': question.level === 'easy',
               'bg-yellow-100 text-yellow-700': question.level === 'medium',
               'bg-red-100 text-red-700': question.level === 'hard'
             }">
          {{ getLevelText(question.level) }}
        </div>
      </div>

      <!-- Available Numbers (to select from) -->
      <div class="bg-blue-50 rounded-xl p-6 mb-6">
        <h4 class="text-lg font-semibold text-blue-700 mb-4 text-center">Các số có sẵn:</h4>
        <div class="flex flex-wrap justify-center gap-3">
          <button
            v-for="(number, index) in availableNumbers"
            :key="`available-${number}-${index}`"
            @click="selectNumber(number)"
            :disabled="selectedNumbers.includes(number)"
            :class="[
              'w-16 h-16 rounded-xl border-2 flex items-center justify-center text-2xl font-bold transition-all duration-200',
              selectedNumbers.includes(number)
                ? 'border-gray-300 bg-gray-100 text-gray-400 cursor-not-allowed opacity-50'
                : 'border-blue-300 bg-white text-blue-700 hover:border-blue-500 hover:scale-105 cursor-pointer shadow-sm'
            ]"
          >
            {{ number }}
          </button>
        </div>
      </div>

      <!-- Selected Numbers (in order) -->
      <div class="bg-green-50 rounded-xl p-6 mb-6">
        <h4 class="text-lg font-semibold text-green-700 mb-4 text-center">Thứ tự bạn đã chọn:</h4>
        <div class="flex flex-wrap justify-center gap-3 min-h-[80px]">
          <div
            v-for="(number, index) in selectedNumbers"
            :key="`selected-${number}-${index}`"
            class="w-16 h-16 rounded-xl bg-green-500 text-white flex items-center justify-center text-2xl font-bold shadow-lg relative"
          >
            {{ number }}
            <span class="absolute -top-2 -right-2 w-6 h-6 bg-green-600 rounded-full flex items-center justify-center text-xs font-bold">
              {{ index + 1 }}
            </span>
          </div>
          <div
            v-if="selectedNumbers.length === 0"
            class="flex items-center justify-center text-gray-400 text-lg"
          >
            Chưa chọn số nào
          </div>
        </div>

        <!-- Clear Button -->
        <div v-if="selectedNumbers.length > 0" class="text-center mt-4">
          <button
            @click="clearSelection"
            class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors text-sm"
          >
            Xóa và chọn lại
          </button>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="selectedNumbers.length === shuffledNumbers.length" class="text-center">
        <div class="bg-purple-50 rounded-xl p-6">
          <h4 class="text-lg font-semibold text-purple-700 mb-2">Kết quả cuối cùng:</h4>
          <div class="text-2xl font-bold text-purple-800">
            {{ selectedNumbers.join(' → ') }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue'

const props = defineProps({
  question: Object,
  userAnswer: [Array, null]
})

const emit = defineEmits(['answer'])

const selectedNumbers = ref(props.userAnswer || [])
const shuffledNumbers = ref([])

const questionData = computed(() => {
  return props.question.question_data ? props.question.question_data : {}
})

const questionOptions = computed(() => {
  return props.question.options || []
})

const sortOrder = computed(() => {
  return questionData.value.sort_order || 'asc'
})

const availableNumbers = computed(() => {
  return shuffledNumbers.value.filter(number => !selectedNumbers.value.includes(number))
})

const getLevelText = (level) => {
  const levelMap = {
    'easy': 'Dễ',
    'medium': 'Trung bình',
    'hard': 'Khó'
  }
  return levelMap[level] || level
}

const initializeNumbers = () => {
  // Sử dụng question_options thay vì question_data.numbers để đảm bảo consistency
  const numbers = questionOptions.value.map(option => parseInt(option.content)).filter(num => !isNaN(num))

  if (numbers.length === 0) {
    // Fallback: sử dụng question_data.numbers nếu không có options
    const fallbackNumbers = questionData.value.numbers || []
    if (fallbackNumbers.length === 0) {
      console.warn('No numbers found in question_options or question_data')
      return
    }
    shuffledNumbers.value = [...fallbackNumbers].sort(() => Math.random() - 0.5)
  } else {
    // Shuffle the numbers for display
    shuffledNumbers.value = [...numbers].sort(() => Math.random() - 0.5)
  }
}

const selectNumber = (number) => {
  if (selectedNumbers.value.includes(number)) {
    // Remove if already selected
    const index = selectedNumbers.value.indexOf(number)
    selectedNumbers.value.splice(index, 1)
  } else {
    // Add to selection
    selectedNumbers.value.push(number)
  }

  emit('answer', props.question.id, [...selectedNumbers.value])
}

const clearSelection = () => {
  selectedNumbers.value = []
  emit('answer', props.question.id, [])
}

// Watch for external changes to userAnswer
watch(() => props.userAnswer, (newValue) => {
  selectedNumbers.value = newValue || []
})

// Watch for question changes to re-initialize numbers
watch(() => props.question, () => {
  initializeNumbers()
  selectedNumbers.value = []
}, { deep: true })

// Initialize on mount
onMounted(() => {
  initializeNumbers()
})
</script>

<style scoped>
/* Add any additional styles if needed */
</style>
