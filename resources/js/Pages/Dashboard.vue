<template>
  <div class="min-h-screen bg-white">
    <Header />

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
      <div class="text-center mb-8">
        <h2 class="text-4xl font-bold text-primary-900 mb-4 animate-fade-in">
          Chào mừng đến với Math Quiz Fun! 🎉
        </h2>
        <p class="text-xl text-primary-600 mb-8 animate-fade-in">
          Học tập thật vui với những bài quiz tương tác dành cho mọi lứa tuổi
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        <div
          v-for="quiz in quizzes"
          :key="quiz.id"
          class="quiz-card group relative bg-white/80 backdrop-blur-sm rounded-2xl p-8 cursor-pointer shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:scale-105 border border-white/30 overflow-hidden"
          @click="startQuiz(quiz)"
        >
          <!-- Background overlay (no gradient) -->
          <div class="absolute inset-0 bg-primary-100/10 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

          <!-- Content -->
          <div class="relative z-10">
            <div class="flex items-center justify-between mb-4">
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
              <span class="inline-flex items-center px-3 py-2 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300" style="background-color:#ffe066;color:#000;">
                <span class="mr-2">🚀</span>
                Bắt đầu ngay
              </span>
            </div>
          </div>

          <!-- Decorative elements (no gradient) -->
          <div class="absolute top-4 right-4 w-20 h-20 bg-primary-200/30 rounded-full blur-xl"></div>
          <div class="absolute bottom-4 left-4 w-16 h-16 bg-secondary-200/30 rounded-full blur-lg"></div>
        </div>
      </div>

      <div v-if="quizzes.length === 0" class="text-center py-16">
        <div class="bg-white/70 backdrop-blur-sm rounded-2xl p-12 shadow-lg border border-white/30 max-w-md mx-auto animate-fade-in">
          <div class="w-20 h-20 bg-gradient-to-br from-primary-200 to-primary-300 rounded-full flex items-center justify-center mx-auto mb-6">
            <span class="text-3xl">📚</span>
          </div>
          <p class="text-xl text-primary-500 font-medium">Chưa có bài quiz nào. Hãy quay lại sau nhé!</p>
        </div>
      </div>

      <div class="flex justify-center mt-12 space-x-4">
        <Link
          :href="route('quiz.results.index')"
          class="inline-flex items-center px-6 py-3 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300"
          style="background-color:#ffe066;color:#000;"
        >
          <span class="mr-2">📊</span>
          Xem kết quả
        </Link>
        <Link
          :href="route('quiz.statistics')"
          class="inline-flex items-center px-6 py-3 font-semibold rounded-xl shadow-lg hover:shadow-xl transform hover:scale-105 transition-all duration-300"
          style="background-color:#ffe066;color:#000;"
        >
          <span class="mr-2">📈</span>
          Thống kê
        </Link>
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import Header from '@/Components/Layouts/Header.vue'

const props = defineProps({
  auth: Object,
  quizzes: Array,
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
