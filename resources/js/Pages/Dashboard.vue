<template>
  <MasterLayout>
    <div class="pb-12">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8 pt-6">
          <div>
            <h1 class="text-2xl font-bold text-gray-900">Math Quiz Courses</h1>
            <p class="text-sm text-gray-600 mt-1">Chọn bài quiz để bắt đầu học tập</p>
          </div>

          <div class="flex items-center gap-3">
            <div class="bg-gray-50 border border-gray-200 inline-flex p-1 rounded-lg">
              <button class="py-2 px-3 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 transition-colors duration-200" data-tippy-placement="top" title="List view">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 5a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM3 15a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"></path></svg>
              </button>
              <button class="py-2 px-3 rounded-md bg-white shadow-sm text-gray-900" data-tippy-placement="top" title="Grid view">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path d="M5 3a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2V5a2 2 0 00-2-2H5zM5 11a2 2 0 00-2 2v2a2 2 0 002 2h2a2 2 0 002-2v-2a2 2 0 00-2-2H5zM11 5a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V5zM11 13a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
              </button>
            </div>
            <button class="bg-gray-50 border border-gray-200 px-4 py-2 rounded-lg hover:bg-gray-100 transition-colors duration-200" data-tippy-placement="top" title="Filter" uk-toggle="target: #course-filter;flip: true">
              <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"><path fill-rule="evenodd" d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L12 11.414V15a1 1 0 01-.293.707l-2 2A1 1 0 018 17v-5.586L3.293 6.707A1 1 0 013 6V3z" clip-rule="evenodd"></path></svg>
            </button>
          </div>
        </div>

        <!-- Quiz list -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
          <div v-for="quiz in quizzes" :key="quiz.id" @click="startQuiz(quiz)" class="group cursor-pointer">
            <div class="bg-white rounded-xl shadow-sm hover:shadow-lg transition-all duration-300 border border-gray-100 hover:border-gray-200 overflow-hidden group-hover:scale-105">
              <div class="relative h-48 bg-gradient-to-br from-blue-50 to-indigo-100">
                <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-10 transition-all duration-300"></div>
                <img src="/courseplus/assets/images/courses/img-4.jpg" alt="Quiz thumbnail" class="w-full h-full object-cover">
                <div class="absolute top-3 right-3">
                  <span class="bg-white text-gray-800 text-xs font-medium px-2 py-1 rounded-full shadow-sm">
                    {{ getDifficultyText(quiz.difficulty) }}
                  </span>
                </div>
              </div>
              <div class="p-5">
                <h3 class="font-semibold text-gray-900 text-lg mb-2 line-clamp-2 group-hover:text-blue-600 transition-colors duration-200">
                  {{ quiz.title }}
                </h3>
                <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                  <span class="flex items-center gap-1">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    {{ quiz.questions_count || 10 }} câu hỏi
                  </span>
                  <span>•</span>
                  <span class="text-blue-600 font-medium">{{ quiz.topic }}</span>
                </div>
                <div class="flex items-center justify-between">
                  <span class="text-sm text-gray-500">Miễn phí</span>
                  <div class="flex items-center text-blue-600 text-sm font-medium group-hover:text-blue-700">
                    Bắt đầu
                    <svg class="w-4 h-4 ml-1 group-hover:translate-x-1 transition-transform duration-200" fill="currentColor" viewBox="0 0 20 20">
                      <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path>
                    </svg>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div v-if="quizzes.length === 0" class="text-center py-20">
          <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 max-w-md mx-auto">
            <div class="w-24 h-24 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6">
              <span class="text-4xl">📚</span>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Chưa có bài quiz nào</h3>
            <p class="text-gray-600">Hãy quay lại sau để xem các bài quiz mới nhé!</p>
          </div>
        </div>

        <!-- Pagination -->
        <div v-if="quizzes.length > 0" class="flex justify-center mt-12">
          <nav class="flex items-center space-x-1">
            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-lg hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200">
              Trước
            </button>
            <button class="px-3 py-2 text-sm font-medium text-white bg-blue-600 border border-blue-600 rounded">
              1
            </button>
            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200">
              2
            </button>
            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200">
              3
            </button>
            <span class="px-3 py-2 text-sm text-gray-500">...</span>
            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200">
              12
            </button>
            <button class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-lg hover:bg-gray-50 hover:text-gray-700 transition-colors duration-200">
              Sau
            </button>
          </nav>
        </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import MasterLayout from '@/Components/Layouts/MasterLayout.vue'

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

<style scoped>
/* Enhanced animations for Tailwind 4.1.13 */
.group:hover .group-hover\:scale-105 {
  transform: scale(1.05);
}

.group:hover .group-hover\:translate-x-1 {
  transform: translateX(0.25rem);
}

/* Smooth transitions for better UX */
.transition-all {
  transition-property: all;
  transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
  transition-duration: 300ms;
}

/* Custom line clamp for better text truncation */
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

/* Enhanced focus states for accessibility */
button:focus,
a:focus {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}

/* Improved hover effects */
.group:hover {
  transform: translateY(-2px);
}

/* Better shadow transitions */
.shadow-sm {
  box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.hover\:shadow-lg:hover {
  box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
}
</style>
