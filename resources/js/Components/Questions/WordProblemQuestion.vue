<template>
  <div class="word-problem-question">
    <div class="text-center mb-8">
      <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ question.question_text }}</h3>

      <!-- Problem Image/Visual -->
      <div class="bg-yellow-50 rounded-xl p-8 mb-6">
        <div class="text-6xl mb-4">{{ problemImage }}</div>
        <div class="text-lg text-gray-700 mb-4">{{ problemDescription }}</div>

        <!-- Answer Input -->
        <div class="flex justify-center items-center gap-4">
          <span class="text-xl font-semibold">Có tất cả:</span>
          <input
            v-model="userAnswer"
            type="number"
            class="w-20 h-12 text-center text-2xl font-bold border-2 border-yellow-300 rounded-lg focus:border-yellow-500 focus:outline-none"
            placeholder="?"
            @input="handleInput"
          />
          <span class="text-xl font-semibold">{{ unit }}</span>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="userAnswer !== null && userAnswer !== ''" class="mt-6">
        <div class="text-lg font-semibold text-gray-700">
          Câu trả lời của bạn: <span class="text-yellow-600">{{ userAnswer }} {{ unit }}</span>
        </div>
        <div v-if="isCorrect !== null" class="mt-2">
          <span :class="isCorrect ? 'text-green-600' : 'text-red-600'" class="font-bold">
            {{ isCorrect ? '✅ Đúng rồi!' : '❌ Chưa đúng' }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue'

const props = defineProps({
  question: Object,
  userAnswer: [String, Number, null]
})

const emit = defineEmits(['answer'])

const userAnswer = ref(props.userAnswer || null)

const questionData = computed(() => {
  return props.question.question_data ? props.question.question_data : {}
})

const problemImage = computed(() => {
  return questionData.value.image || '🍎'
})

const problemDescription = computed(() => {
  return questionData.value.description || 'Có 3 quả táo, mẹ mua thêm 2 quả nữa. Hỏi có tất cả bao nhiêu quả táo?'
})

const unit = computed(() => {
  return questionData.value.unit || 'quả'
})

const correctAnswer = computed(() => {
  return questionData.value.correct_answer || 5
})

const isCorrect = computed(() => {
  if (userAnswer.value === null || userAnswer.value === '') return null
  return parseInt(userAnswer.value) === correctAnswer.value
})

const handleInput = () => {
  emit('answer', props.question.id, userAnswer.value)
}

// Watch for external changes to userAnswer
watch(() => props.userAnswer, (newValue) => {
  userAnswer.value = newValue
})
</script>

<style scoped>
input[type="number"]::-webkit-outer-spin-button,
input[type="number"]::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type="number"] {
  -moz-appearance: textfield;
}
</style>
