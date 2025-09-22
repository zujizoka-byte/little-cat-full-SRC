<template>
  <div class="min-h-screen bg-gradient-to-br from-green-100 to-blue-100">
    <!-- Header -->
    <header class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <Link href="/" class="text-3xl font-bold text-purple-600 font-display">
            🧮 Math Quiz Fun
          </Link>
          <div class="flex items-center space-x-4">
            <div class="flex items-center space-x-2">
              <span class="text-yellow-500 text-2xl">⭐</span>
              <span class="font-bold text-lg">{{ auth.user.stars }}</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Result Header -->
      <div class="text-center mb-8">
        <div class="text-6xl mb-4">
          <span v-if="scorePercentage >= 80">🎉</span>
          <span v-else-if="scorePercentage >= 60">😊</span>
          <span v-else>😔</span>
        </div>
        <h1 class="text-4xl font-display text-gray-800 mb-2">
          {{ getResultTitle() }}
        </h1>
        <p class="text-lg text-gray-600">{{ attempt.quiz.title }}</p>
        <p class="text-sm text-gray-500 mt-2">
          Hoàn thành lúc: {{ formatDateTime(attempt.completed_at) }}
        </p>
      </div>

      <!-- Score Card -->
      <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Score -->
          <div class="text-center">
            <div class="text-4xl font-bold text-blue-600 mb-2">
              {{ attempt.score }}/{{ attempt.total_questions }}
            </div>
            <div class="text-lg text-gray-600">Điểm số</div>
            <div class="text-2xl font-semibold text-gray-800 mt-2">
              {{ scorePercentage }}%
            </div>
          </div>

          <!-- Stars Earned -->
          <div class="text-center">
            <div class="text-4xl font-bold text-yellow-500 mb-2">
              {{ starsEarned }}
            </div>
            <div class="text-lg text-gray-600">Sao nhận được</div>
            <div class="flex justify-center mt-2">
              <span v-for="i in 5" :key="i" class="text-2xl">
                <span v-if="i <= starsEarned">⭐</span>
                <span v-else class="text-gray-300">⭐</span>
              </span>
            </div>
          </div>

          <!-- Time Taken -->
          <div class="text-center">
            <div class="text-4xl font-bold text-green-600 mb-2">
              {{ formatTime(attempt.time_taken) }}
            </div>
            <div class="text-lg text-gray-600">Thời gian</div>
            <div class="text-sm text-gray-500 mt-1">
              {{ formatDateTime(attempt.completed_at) }}
            </div>
          </div>
        </div>
      </div>

      <!-- Detailed Results -->
      <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
          Chi tiết câu trả lời
        </h2>

        <div class="space-y-4">
          <div
            v-for="(userAnswer, index) in attempt.user_answers"
            :key="userAnswer.id"
            class="border rounded-lg p-4"
            :class="userAnswer.is_correct ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200'"
          >
            <div class="flex items-start justify-between">
              <div class="flex-1">
                <div class="flex items-center mb-2">
                  <span class="text-lg font-semibold text-gray-700 mr-3">
                    Câu {{ index + 1 }}
                  </span>
                  <span
                    class="px-3 py-1 rounded-full text-sm font-medium"
                    :class="userAnswer.is_correct ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'"
                  >
                    {{ userAnswer.is_correct ? '✅ Đúng' : '❌ Sai' }}
                  </span>
                  <span class="ml-2 text-sm text-gray-500">
                    +{{ userAnswer.points_earned }} điểm
                  </span>
                </div>

                <div class="text-gray-700 mb-2">
                  {{ userAnswer.question.question_text }}
                </div>

                <div class="text-sm">
                  <span class="text-gray-600">Câu trả lời của bạn: </span>
                  <span class="font-semibold">{{ formatAnswer(userAnswer.answer_data) }}</span>
                </div>

                <div v-if="!userAnswer.is_correct" class="text-sm mt-1">
                  <span class="text-gray-600">Đáp án đúng: </span>
                  <span class="font-semibold text-green-600">
                    {{ formatCorrectAnswer(userAnswer.question) }}
                  </span>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="text-center space-y-4">
        <Link
          :href="route('quizzes.show', attempt.quiz.id)"
          class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-8 rounded-lg transition-colors duration-200"
        >
          🔄 Làm lại bài quiz
        </Link>

        <div class="flex justify-center space-x-4">
          <Link
            :href="route('quiz.results.index')"
            class="inline-block bg-gray-600 hover:bg-gray-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-200"
          >
            📊 Xem tất cả kết quả
          </Link>

          <Link
            href="/"
            class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition-colors duration-200"
          >
            🏠 Về trang chủ
          </Link>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { Link } from '@inertiajs/vue3'
import { route } from '@/helpers/route'

const props = defineProps({
  attempt: Object,
  auth: Object,
})

const scorePercentage = computed(() => {
  if (props.attempt.total_questions === 0) return 0
  return Math.round((props.attempt.score / props.attempt.total_questions) * 100)
})

const starsEarned = computed(() => {
  return Math.max(1, Math.round((props.attempt.score / props.attempt.total_questions) * 5))
})

const getResultTitle = () => {
  const percentage = scorePercentage.value
  if (percentage >= 90) return 'Xuất sắc! 🌟'
  if (percentage >= 80) return 'Tuyệt vời! 🎉'
  if (percentage >= 70) return 'Tốt lắm! 👍'
  if (percentage >= 60) return 'Khá ổn! 😊'
  if (percentage >= 50) return 'Cần cố gắng thêm! 💪'
  return 'Hãy thử lại nhé! 🔄'
}

const formatTime = (seconds) => {
  if (!seconds) return '0:00'
  const minutes = Math.floor(seconds / 60)
  const remainingSeconds = seconds % 60
  return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`
}

const formatDateTime = (dateTime) => {
  if (!dateTime) return ''
  const date = new Date(dateTime)
  return date.toLocaleString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatAnswer = (answerData) => {
  if (answerData === null || answerData === undefined) return 'Chưa trả lời'
  if (typeof answerData === 'object') {
    return JSON.stringify(answerData)
  }
  return String(answerData)
}

const formatCorrectAnswer = (question) => {
  if (question.correct_answer && question.correct_answer.value) {
    return question.correct_answer.value
  }
  return 'Không có đáp án'
}
</script>

<style scoped>
/* Custom styles if needed */
</style>
