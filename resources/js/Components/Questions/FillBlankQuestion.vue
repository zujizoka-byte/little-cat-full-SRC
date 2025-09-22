<template>
  <div class="fill-blank-question">
    <div class="text-center mb-8">
      <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ question.question_text }}</h3>
      <p v-if="question.instruction" class="text-lg text-gray-600 mb-6">{{ question.instruction }}</p>

      <!-- Math Expression with Blank -->
      <div class="bg-green-50 rounded-xl p-8 mb-6">
        <div class="text-4xl font-bold text-green-700 mb-4">
          <!-- Input trước toán tử -->
          <input
            v-if="inputPosition === 'before_operator'"
            v-model="userAnswer"
            type="number"
            class="w-20 h-12 text-center text-3xl font-bold border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none mx-2"
            :placeholder="placeholder"
            @input="handleInput"
          />
          <span v-else>{{ leftNumber }}</span>

          {{ operator }}

          <!-- Input sau toán tử -->
          <input
            v-if="inputPosition === 'after_operator'"
            v-model="userAnswer"
            type="number"
            class="w-20 h-12 text-center text-3xl font-bold border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none mx-2"
            :placeholder="placeholder"
            @input="handleInput"
          />
          <span v-else>{{ rightNumber }}</span>

          =

          <!-- Input sau dấu bằng -->
          <input
            v-if="inputPosition === 'after_equals'"
            v-model="userAnswer"
            type="number"
            class="w-20 h-12 text-center text-3xl font-bold border-2 border-green-300 rounded-lg focus:border-green-500 focus:outline-none mx-2"
            :placeholder="placeholder"
            @input="handleInput"
          />
          <span v-else>{{ result }}</span>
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

// Lấy thông tin từ question_options thay vì question_data
const questionOption = computed(() => {
  if (props.question.options && props.question.options.length > 0) {
    return props.question.options[0] // Fill blank chỉ có 1 option
  }
  return null
})

const inputPosition = computed(() => {
  if (questionOption.value && questionOption.value.option_data) {
    return questionOption.value.option_data.input_position || 'after_equals'
  }
  return 'after_equals'
})

const placeholder = computed(() => {
  return '?'
})

const correctAnswer = computed(() => {
  if (props.question.correct_answer && props.question.correct_answer.value) {
    return parseInt(props.question.correct_answer.value)
  }
  return null
})

// Parse question_text để lấy các số và toán tử
const parsedQuestion = computed(() => {
  const text = props.question.question_text

  // Pattern cho các dạng câu hỏi
  const patterns = [
    // ___ + 3 = 7
    { regex: /^___\s*([+\-×÷])\s*(\d+)\s*=\s*(\d+)$/, type: 'before_operator' },
    // 3 + ___ = 7
    { regex: /^(\d+)\s*([+\-×÷])\s*___\s*=\s*(\d+)$/, type: 'after_operator' },
    // 3 + 4 = ___
    { regex: /^(\d+)\s*([+\-×÷])\s*(\d+)\s*=\s*___$/, type: 'after_equals' }
  ]

  for (const pattern of patterns) {
    const match = text.match(pattern.regex)
    if (match) {
      if (pattern.type === 'before_operator') {
        // ___ + 3 = 7
        return {
          leftNumber: null,
          operator: match[1],
          rightNumber: parseInt(match[2]),
          result: parseInt(match[3])
        }
      } else if (pattern.type === 'after_operator') {
        // 3 + ___ = 7
        return {
          leftNumber: parseInt(match[1]),
          operator: match[2],
          rightNumber: null,
          result: parseInt(match[3])
        }
      } else if (pattern.type === 'after_equals') {
        // 3 + 4 = ___
        return {
          leftNumber: parseInt(match[1]),
          operator: match[2],
          rightNumber: parseInt(match[3]),
          result: null
        }
      }
    }
  }

  return {
    leftNumber: null,
    operator: '+',
    rightNumber: null,
    result: null
  }
})

const leftNumber = computed(() => {
  return parsedQuestion.value.leftNumber
})

const rightNumber = computed(() => {
  return parsedQuestion.value.rightNumber
})

const operator = computed(() => {
  return parsedQuestion.value.operator
})

const result = computed(() => {
  return parsedQuestion.value.result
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
  appearance: textfield;
}
</style>
