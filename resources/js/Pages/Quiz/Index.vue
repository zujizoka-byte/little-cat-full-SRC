<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-50 via-purple-50 to-pink-50">
    <header class="bg-white/80 backdrop-blur-md shadow-xl border-b border-white/20 sticky top-0 z-50">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-6">
          <Link href="/" class="text-3xl font-bold bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent font-display hover:scale-105 transition-transform duration-300">🧮 Math Quiz Fun</Link>
          <div class="flex items-center space-x-6">
            <div class="bg-gradient-to-r from-blue-100 to-purple-100 px-4 py-2 rounded-full shadow-md">
              <span class="text-sm font-semibold text-gray-700">
                <span class="text-purple-600">Tuần:</span> {{ currentWeek }}
              </span>
            </div>
            <div class="flex items-center space-x-2 bg-gradient-to-r from-yellow-100 to-orange-100 px-4 py-2 rounded-full shadow-md">
              <span class="text-yellow-500 text-2xl animate-pulse">⭐</span>
              <span class="font-bold text-lg text-orange-600">{{ auth.user.stars }}</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="text-center mb-12">
        <h2 class="text-5xl font-display bg-gradient-to-r from-purple-600 to-blue-600 bg-clip-text text-transparent mb-4">
          Bài Quiz Tuần {{ currentWeek }}
        </h2>
        <p class="text-xl text-gray-600 max-w-2xl mx-auto leading-relaxed">
          Chọn một bài quiz để bắt đầu luyện tập các kỹ năng toán học!
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="quiz in quizzes"
          :key="quiz.id"
          class="quiz-card group relative bg-white/70 backdrop-blur-sm rounded-2xl p-8 cursor-pointer shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105 border border-white/30 overflow-hidden"
          @click="startQuiz(quiz)"
        >
          <!-- Background gradient overlay -->
          <div class="absolute inset-0 bg-gradient-to-br from-blue-500/5 via-purple-500/5 to-pink-500/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>

          <!-- Content -->
          <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
              <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                <span class="text-white text-xl font-bold">{{ quiz.id }}</span>
              </div>
              <div class="flex space-x-1">
                <span
                  v-for="i in 3"
                  :key="i"
                  class="w-2 h-2 rounded-full"
                  :class="i <= quiz.difficulty ? 'bg-yellow-400' : 'bg-gray-200'"
                ></span>
              </div>
            </div>

            <h3 class="text-2xl font-display text-gray-800 mb-3 group-hover:text-purple-600 transition-colors duration-300">
              {{ quiz.title }}
            </h3>

            <p class="text-gray-600 mb-6 leading-relaxed line-clamp-3">
              {{ quiz.description }}
            </p>

            <div class="space-y-3 mb-6">
              <div class="flex items-center text-sm text-gray-500">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                  <span class="text-blue-600">📚</span>
                </div>
                <span class="font-medium">Chủ đề: {{ quiz.topic }}</span>
              </div>
              <div class="flex items-center text-sm text-gray-500">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center mr-3">
                  <span class="text-purple-600">⚡</span>
                </div>
                <span class="font-medium">Độ khó: {{ getDifficultyText(quiz.difficulty) }}</span>
              </div>
            </div>

            <div class="text-center">
              <span class="inline-flex items-center px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 group-hover:from-purple-600 group-hover:to-pink-600">
                <span class="mr-2">🚀</span>
                Bắt đầu ngay!
              </span>
            </div>
          </div>

          <!-- Decorative elements -->
          <div class="absolute top-4 right-4 w-20 h-20 bg-gradient-to-br from-blue-200/30 to-purple-200/30 rounded-full blur-xl"></div>
          <div class="absolute bottom-4 left-4 w-16 h-16 bg-gradient-to-br from-pink-200/30 to-yellow-200/30 rounded-full blur-lg"></div>
        </div>
      </div>

      <div v-if="quizzes.length === 0" class="text-center py-16">
        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-12 shadow-lg border border-white/30 max-w-md mx-auto">
          <div class="w-20 h-20 bg-gradient-to-br from-gray-200 to-gray-300 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl">📚</span>
          </div>
          <p class="text-xl text-gray-500 font-medium">Chưa có bài quiz nào cho tuần này. Hãy quay lại sau nhé!</p>
        </div>
      </div>

      <div class="flex justify-center mt-12 space-x-4">
        <Link
          v-if="currentWeek > 1"
          :href="route('quizzes.index', { week: currentWeek - 1 })"
          class="inline-flex items-center px-6 py-3 bg-white/70 backdrop-blur-sm text-gray-700 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border border-white/30 hover:bg-white/90"
        >
          <span class="mr-2">⬅️</span>
          Tuần trước
        </Link>
        <Link
          v-if="currentWeek < totalWeeks"
          :href="route('quizzes.index', { week: currentWeek + 1 })"
          class="inline-flex items-center px-6 py-3 bg-white/70 backdrop-blur-sm text-gray-700 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300 border border-white/30 hover:bg-white/90"
        >
          Tuần tiếp theo
          <span class="ml-2">➡️</span>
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
