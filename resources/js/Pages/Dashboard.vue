<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100">
    <header class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center py-4">
          <div class="flex items-center">
            <h1 class="text-3xl font-bold text-purple-600 font-display">🧮 Math Quiz Fun</h1>
          </div>
          <div class="flex items-center space-x-4">
            <div class="text-sm text-gray-600">
              <span class="font-semibold">Tuần:</span> {{ currentWeek }}
            </div>
            <div class="flex items-center space-x-2">
              <span class="text-yellow-500 text-2xl">⭐</span>
              <span class="font-bold text-lg">{{ stars }}</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="text-center mb-8">
        <h2 class="text-4xl font-bold text-gray-900 mb-4">
          Chào mừng đến với Math Quiz Fun! 🎉
        </h2>
        <p class="text-xl text-gray-600 mb-8">
          Học toán thật vui với những bài quiz tương tác dành cho học sinh lớp 1
        </p>
      </div>

      <!-- Week Navigation -->
      <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
        <h3 class="text-2xl font-bold text-gray-800 mb-4">Chọn tuần học</h3>
        <div class="grid grid-cols-6 md:grid-cols-12 gap-2">
          <button
            v-for="week in 36"
            :key="week"
            @click="selectWeek(week)"
            :class="[
              'px-3 py-2 rounded-lg font-semibold transition-all duration-200',
              currentWeek === week
                ? 'bg-purple-500 text-white transform scale-105'
                : 'bg-gray-200 text-gray-700 hover:bg-purple-300 hover:text-white'
            ]"
          >
            {{ week }}
          </button>
        </div>
      </div>

      <!-- Quick Stats -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="quiz-card p-6 text-center">
          <div class="text-4xl mb-2">📚</div>
          <h4 class="text-xl font-bold text-gray-800 mb-2">Bài học</h4>
          <p class="text-3xl font-bold text-purple-600">{{ totalLessons }}</p>
        </div>
        <div class="quiz-card p-6 text-center">
          <div class="text-4xl mb-2">🎯</div>
          <h4 class="text-xl font-bold text-gray-800 mb-2">Điểm số</h4>
          <p class="text-3xl font-bold text-green-600">{{ totalScore }}</p>
        </div>
        <div class="quiz-card p-6 text-center">
          <div class="text-4xl mb-2">🏆</div>
          <h4 class="text-xl font-bold text-gray-800 mb-2">Cấp độ</h4>
          <p class="text-3xl font-bold text-yellow-600">{{ level }}</p>
        </div>
      </div>

      <!-- Action Buttons -->
      <div class="text-center space-y-4">
        <div>
          <Link
            :href="route('quizzes.index', { week: currentWeek })"
            class="quiz-button-primary text-xl px-8 py-4 inline-block mr-4"
          >
            Bắt đầu học ngay! 🚀
          </Link>
        </div>
        <div class="flex justify-center space-x-4">
          <Link
            :href="route('quiz.results.index')"
            class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
          >
            📊 Xem kết quả
          </Link>
          <Link
            :href="route('quiz.statistics')"
            class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors"
          >
            📈 Thống kê
          </Link>
        </div>
      </div>
    </main>
  </div>
</template>

<script setup>
import { ref } from 'vue'
import { Link } from '@inertiajs/vue3'
import { route } from '@/helpers/route'

defineProps({
  auth: Object,
})

const currentWeek = ref(1)
const stars = ref(0)
const totalLessons = ref(0)
const totalScore = ref(0)
const level = ref(1)

const selectWeek = (week) => {
  currentWeek.value = week
}
</script>
