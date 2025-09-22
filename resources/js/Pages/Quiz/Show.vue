<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100">
    <!-- Header -->
    <header class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <Link href="/" class="text-3xl font-bold text-purple-600 font-display">
            🧮 Math Quiz Fun
          </Link>
          <div class="flex items-center space-x-4">
            <div class="text-sm text-gray-600">
              <span class="font-semibold">Câu hỏi:</span> {{ currentQuestionIndex + 1 }}/{{ questions.length }}
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-yellow-500 text-2xl">⭐</span>
              <span class="font-bold text-lg">{{ auth.user.stars }}</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Progress Bar -->
    <div class="bg-white shadow-sm">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-2">
        <div class="w-full bg-gray-200 rounded-full h-3">
          <div
            class="bg-gradient-to-r from-purple-500 to-pink-500 h-3 rounded-full transition-all duration-300"
            :style="{ width: progressPercentage + '%' }"
          ></div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Quiz Info -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-display text-gray-800 mb-2">{{ quiz.title }}</h1>
        <p class="text-lg text-gray-600">{{ quiz.description }}</p>
      </div>

      <!-- Question Container -->
      <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <div v-if="currentQuestion" class="question-container">
          <!-- Question Number and Type -->
          <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-purple-700">
              Câu hỏi {{ currentQuestionIndex + 1 }}
            </h2>
            <span class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold">
              {{ getQuestionTypeLabel(currentQuestion.question_type) }}
            </span>
          </div>

          <!-- Dynamic Question Component -->
          <component
            :is="getQuestionComponent(currentQuestion.question_type)"
            :question="currentQuestion"
            :user-answer="userAnswers[currentQuestion.id]"
            @answer="handleAnswer"
          />
        </div>

        <!-- Navigation Buttons -->
        <div class="flex justify-between items-center mt-8">
          <button
            @click="previousQuestion"
            :disabled="currentQuestionIndex === 0"
            :class="[
              'px-6 py-3 rounded-lg font-semibold transition-all duration-200',
              currentQuestionIndex === 0
                ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                : 'quiz-button-secondary hover:scale-105 active:scale-95'
            ]"
          >
            ← Câu trước
          </button>

          <div class="flex space-x-2">
            <button
              v-for="(question, index) in questions"
              :key="question.id"
              @click="goToQuestion(index)"
              :class="[
                'w-8 h-8 rounded-full text-sm font-semibold transition-all duration-200',
                index === currentQuestionIndex
                  ? 'bg-purple-500 text-white scale-110'
                  : userAnswers[question.id]
                    ? 'bg-green-500 text-white'
                    : 'bg-gray-200 text-gray-700 hover:bg-gray-300'
              ]"
            >
              {{ index + 1 }}
            </button>
          </div>

          <button
            @click="nextQuestion"
            :disabled="currentQuestionIndex === questions.length - 1"
            :class="[
              'px-6 py-3 rounded-lg font-semibold transition-all duration-200',
              currentQuestionIndex === questions.length - 1
                ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                : 'quiz-button-primary hover:scale-105 active:scale-95'
            ]"
          >
            Câu tiếp →
          </button>
        </div>
      </div>

      <!-- Submit Button -->
      <div v-if="isAllAnswered" class="text-center">
        <button
          @click="submitQuiz"
          class="quiz-button-success text-xl px-8 py-4"
        >
          🎉 Hoàn thành bài quiz!
        </button>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import { route } from '@/helpers/route'

// Import question components
import FillSequenceQuestion from '@/Components/Questions/FillSequenceQuestion.vue'
import MultipleChoiceQuestion from '@/Components/Questions/MultipleChoiceQuestion.vue'
import ComparisonQuestion from '@/Components/Questions/ComparisonQuestion.vue'
import SortNumbersQuestion from '@/Components/Questions/SortNumbersQuestion.vue'
import CalculationQuestion from '@/Components/Questions/CalculationQuestion.vue'
import FillBlankQuestion from '@/Components/Questions/FillBlankQuestion.vue'
import WordProblemQuestion from '@/Components/Questions/WordProblemQuestion.vue'
import MatchingQuestion from '@/Components/Questions/MatchingQuestion.vue'
import SelectNumberQuestion from '@/Components/Questions/SelectNumberQuestion.vue'
import TrueFalseQuestion from '@/Components/Questions/TrueFalseQuestion.vue'
import InteractiveColoringQuestion from '@/Components/Questions/InteractiveColoringQuestion.vue'

const props = defineProps({
  quiz: Object,
  questions: Array,
  auth: Object,
})

const currentQuestionIndex = ref(0)
const userAnswers = ref({})

const currentQuestion = computed(() => {
  return props.questions[currentQuestionIndex.value] || null
})

const progressPercentage = computed(() => {
  return ((currentQuestionIndex.value + 1) / props.questions.length) * 100
})

const isAllAnswered = computed(() => {
  return props.questions.every(question => userAnswers.value[question.id])
})

const getQuestionTypeLabel = (type) => {
  const labels = {
    'fill_sequence': 'Điền dãy số',
    'multiple_choice': 'Trắc nghiệm',
    'comparison': 'So sánh',
    'sort_numbers': 'Sắp xếp',
    'calculation': 'Tính toán',
    'fill_blank': 'Điền số',
    'word_problem': 'Bài toán',
    'matching': 'Nối cặp',
    'select_number': 'Chọn số',
    'true_false': 'Đúng/Sai',
    'interactive_coloring': 'Tô màu'
  }
  return labels[type] || type
}

const getQuestionComponent = (type) => {
  const components = {
    'fill_sequence': FillSequenceQuestion,
    'multiple_choice': MultipleChoiceQuestion,
    'comparison': ComparisonQuestion,
    'sort_numbers': SortNumbersQuestion,
    'calculation': CalculationQuestion,
    'fill_blank': FillBlankQuestion,
    'word_problem': WordProblemQuestion,
    'matching': MatchingQuestion,
    'select_number': SelectNumberQuestion,
    'true_false': TrueFalseQuestion,
    'interactive_coloring': InteractiveColoringQuestion,
  }
  return components[type] || MultipleChoiceQuestion
}

const handleAnswer = (questionId, answer) => {
  userAnswers.value[questionId] = answer
}

const nextQuestion = () => {
  if (currentQuestionIndex.value < props.questions.length - 1) {
    currentQuestionIndex.value++
  }
}

const previousQuestion = () => {
  if (currentQuestionIndex.value > 0) {
    currentQuestionIndex.value--
  }
}

const goToQuestion = (index) => {
  currentQuestionIndex.value = index
}

const submitQuiz = () => {
  if (confirm('Bạn có chắc chắn muốn nộp bài? Bạn sẽ không thể thay đổi câu trả lời sau khi nộp.')) {
    // Submit answers directly - the controller will create attempt
    router.post(route('quizzes.submit', props.quiz.id), {
      answers: userAnswers.value
    })
  }
}

onMounted(() => {
  // Initialize user answers
  props.questions.forEach(question => {
    userAnswers.value[question.id] = null
  })
})
</script>
