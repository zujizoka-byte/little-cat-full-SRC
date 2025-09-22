<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100">
    <header class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <Link href="/" class="text-3xl font-bold text-purple-600 font-display">🧮 Math Quiz Fun</Link>
          <div class="flex items-center space-x-4">
            <div class="text-sm text-gray-600">
              <span class="font-semibold">Tuần:</span> {{ currentWeek }}
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-yellow-500 text-2xl">⭐</span>
              <span class="font-bold text-lg">{{ auth.user.stars }}</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <h2 class="text-4xl font-display text-gray-800 mb-6 text-center">Bài Quiz Tuần {{ currentWeek }}</h2>
      <p class="text-lg text-gray-600 text-center mb-8">
        Chọn một bài quiz để bắt đầu luyện tập các kỹ năng toán học!
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div
          v-for="quiz in quizzes"
          :key="quiz.id"
          class="quiz-card p-6 cursor-pointer"
          @click="startQuiz(quiz)"
        >
          <h3 class="text-2xl font-display text-blue-600 mb-2">{{ quiz.title }}</h3>
          <p class="text-gray-600 mb-4">{{ quiz.description }}</p>
          <div class="flex justify-between items-center text-sm text-gray-500 mb-4">
            <span><i class="fas fa-tag"></i> Chủ đề: {{ quiz.topic }}</span>
            <span><i class="fas fa-star"></i> Độ khó: {{ getDifficultyText(quiz.difficulty) }}</span>
          </div>
          <div class="text-center">
            <span class="quiz-button-primary inline-block">
              Bắt đầu ngay!
            </span>
          </div>
        </div>
      </div>

      <div v-if="quizzes.length === 0" class="text-center py-12">
        <p class="text-xl text-gray-500">Chưa có bài quiz nào cho tuần này. Hãy quay lại sau nhé!</p>
      </div>

      <div class="flex justify-center mt-8 space-x-4">
        <Link
          v-if="currentWeek > 1"
          :href="route('quizzes.index', { week: currentWeek - 1 })"
          class="quiz-button-secondary"
        >
          &larr; Tuần trước
        </Link>
        <Link
          v-if="currentWeek < totalWeeks"
          :href="route('quizzes.index', { week: currentWeek + 1 })"
          class="quiz-button-secondary"
        >
          Tuần tiếp theo &rarr;
        </Link>
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { route } from '@/helpers/route'

defineProps({
  quizzes: Array,
  currentWeek: Number,
  totalWeeks: Number,
  auth: Object,
})

const startQuiz = (quiz) => {
  router.visit(route('quizzes.show', quiz.id))
}

const getDifficultyText = (level) => {
  switch (level) {
    case 1: return 'Dễ'
    case 2: return 'Trung bình'
    case 3: return 'Khó'
    default: return 'Không xác định'
  }
}
</script>
