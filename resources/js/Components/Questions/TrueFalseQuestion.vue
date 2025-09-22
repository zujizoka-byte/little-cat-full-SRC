<template>
  <div class="true-false-question">
    <div class="text-center mb-8">
      <h3 class="text-2xl font-bold text-gray-800 mb-6">{{ question.question_text }}</h3>

      <!-- Statement Display -->
      <div class="bg-indigo-50 rounded-xl p-8 mb-6">
        <div class="text-2xl font-semibold text-indigo-700 mb-6">{{ statement }}</div>

        <!-- True/False Buttons -->
        <div class="flex justify-center gap-8">
          <button
            @click="selectAnswer(true)"
            :class="[
              'px-8 py-4 rounded-xl border-2 text-2xl font-bold transition-all duration-200',
              selectedAnswer === true
                ? 'border-green-500 bg-green-500 text-white scale-110 shadow-lg'
                : 'border-gray-300 bg-white hover:border-green-300 hover:scale-105'
            ]"
          >
            ✅ Đúng
          </button>

          <button
            @click="selectAnswer(false)"
            :class="[
              'px-8 py-4 rounded-xl border-2 text-2xl font-bold transition-all duration-200',
              selectedAnswer === false
                ? 'border-red-500 bg-red-500 text-white scale-110 shadow-lg'
                : 'border-gray-300 bg-white hover:border-red-300 hover:scale-105'
            ]"
          >
            ❌ Sai
          </button>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="selectedAnswer !== null" class="mt-6">
        <div class="text-lg font-semibold text-gray-700">
          Bạn đã chọn:
          <span :class="selectedAnswer ? 'text-green-600' : 'text-red-600'">
            {{ selectedAnswer ? 'Đúng' : 'Sai' }}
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
  userAnswer: [Boolean, null]
})

const emit = defineEmits(['answer'])

const selectedAnswer = ref(props.userAnswer)

const questionData = computed(() => {
  return props.question.question_data ? props.question.question_data : {}
})

const statement = computed(() => {
  return questionData.value.statement || '2 + 2 = 4'
})

const selectAnswer = (answer) => {
  selectedAnswer.value = answer
  emit('answer', props.question.id, answer)
}

// Watch for external changes to userAnswer
watch(() => props.userAnswer, (newValue) => {
  selectedAnswer.value = newValue
})
</script>

<style scoped>
/* Add any additional styles if needed */
</style>
