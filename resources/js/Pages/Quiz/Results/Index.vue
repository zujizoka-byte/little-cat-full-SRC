<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100">
    <Header />

    <!-- Main Content -->
    <main class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <!-- Page Header -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-display text-gray-800 mb-2">
          📊 Kết quả làm bài
        </h1>
        <p class="text-lg text-gray-600">
          Xem lại tất cả các lần làm bài quiz của bạn
        </p>
      </div>

      <!-- Results List -->
      <div v-if="attempts && attempts.length > 0" class="space-y-6">
        <div
          v-for="attempt in attempts"
          :key="attempt.id"
          class="bg-white rounded-xl shadow-lg p-6 hover:shadow-xl transition-shadow duration-200"
        >
          <div class="flex items-center justify-between">
            <div class="flex-1">
              <div class="flex items-center justify-between mb-4">
                <h3 class="text-xl font-bold text-gray-800">
                  {{ attempt.quiz.title }}
                </h3>

                <!-- Quiz Information -->
                <div class="flex flex-wrap gap-2 mt-2 text-sm">
                  <div
                    v-if="attempt.quiz.topic"
                    class="flex items-center bg-blue-100 text-blue-800 px-2 py-1 rounded-full"
                  >
                    <span class="mr-1">📚</span>
                    {{ attempt.quiz.topic.name }}
                  </div>
                  <div
                    v-if="attempt.quiz.subject"
                    class="flex items-center bg-green-100 text-green-800 px-2 py-1 rounded-full"
                  >
                    <span class="mr-1">🎓</span>
                    {{ attempt.quiz.subject.name }}
                  </div>
                  <div
                    v-if="attempt.quiz.grade_level"
                    class="flex items-center bg-purple-100 text-purple-800 px-2 py-1 rounded-full"
                  >
                    <span class="mr-1">📖</span>
                    Lớp {{ attempt.quiz.grade_level_label }}
                  </div>
                </div>

                <div class="flex items-center space-x-4">
                  <!-- Score -->
                  <div class="text-center">
                    <div
                      class="relative inline-flex items-center justify-center w-20 h-20 mb-2"
                    >
                      <!-- Background circle -->
                      <svg
                        class="w-20 h-20 transform -rotate-90"
                        viewBox="0 0 100 100"
                      >
                        <circle
                          cx="50"
                          cy="50"
                          r="35"
                          stroke="#e5e7eb"
                          stroke-width="6"
                          fill="none"
                        />
                        <!-- Progress circle -->
                        <circle
                          cx="50"
                          cy="50"
                          r="35"
                          stroke="#3b82f6"
                          stroke-width="6"
                          fill="none"
                          :stroke-dasharray="`${2 * Math.PI * 35}`"
                          :stroke-dashoffset="`${2 * Math.PI * 35 * (1 - attempt.score / attempt.total_questions)}`"
                          stroke-linecap="round"
                          class="transition-all duration-1000 ease-out"
                        />
                      </svg>
                      <!-- Score text in center -->
                      <div
                        class="absolute inset-0 flex items-center justify-center"
                      >
                        <div class="text-center">
                          <div class="text-lg font-bold text-blue-600">
                            {{
                              Math.round(
                                (attempt.score / attempt.total_questions) * 100
                              )
                            }}
                          </div>
                          <div class="text-xs text-gray-500">Điểm</div>
                        </div>
                      </div>
                    </div>
                  </div>

                  <!-- Correct Answers -->
                  <div class="text-center">
                    <div class="text-2xl font-bold text-green-600">
                      {{ attempt.score }}/{{ attempt.total_questions }}
                    </div>
                    <div class="text-sm text-gray-500">Trả lời đúng</div>
                  </div>

                  <!-- In-Correct Answers -->
                  <div class="text-center">
                    <div class="text-2xl font-bold text-red-600">
                      {{ attempt.total_questions - attempt.score }}/{{
                        attempt.total_questions
                      }}
                    </div>
                    <div class="text-sm text-gray-500">Trả lời sai</div>
                  </div>

                  <!-- Stars -->
                  <div class="text-center">
                    <div class="text-2xl font-bold text-yellow-500">
                      {{
                        Math.max(
                          1,
                          Math.round(
                            (attempt.score / attempt.total_questions) * 5
                          )
                        )
                      }}
                    </div>
                    <div class="text-sm text-gray-500">Sao</div>
                  </div>
                </div>
              </div>

              <div
                class="flex items-center justify-between text-sm text-gray-600"
              >
                <div class="flex items-center space-x-4">
                  <span>{{ formatDate(attempt.completed_at) }}</span>
                </div>

                <div class="flex items-center justify-between">
                  <div class="flex items-center space-x-2">
                    <span
                      class="px-3 py-1 rounded-full text-sm font-medium"
                      :class="
                        getPerformanceClass(
                          attempt.score,
                          attempt.total_questions
                        )
                      "
                    >
                      {{
                        getPerformanceText(
                          attempt.score,
                          attempt.total_questions
                        )
                      }}
                    </span>
                  </div>

                  <!-- Action Buttons -->
                  <div class="flex space-x-2 ml-2">
                    <Link
                      :href="`/quiz-results/${attempt.id}`"
                      class="px-3 py-1 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm"
                    >
                      👁️ Xem chi tiết
                    </Link>

                    <Link
                      :href="`/quizzes/${attempt.quiz.id}`"
                      class="px-3 py-1 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm"
                    >
                      🔄 Thi lại
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <div class="text-6xl mb-4">📝</div>
        <h3 class="text-2xl font-bold text-gray-800 mb-2">
          Chưa có kết quả nào
        </h3>
        <p class="text-gray-600 mb-6">Hãy làm bài quiz để xem kết quả ở đây!</p>
        <Link
          href="/quizzes"
          class="inline-block bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 px-6 rounded-lg transition-colors"
        >
          🚀 Bắt đầu làm bài
        </Link>
      </div>
    </main>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import Header from '@/Components/Layouts/Header.vue';

defineProps({
  attempts: Object,
  auth: Object,
});

const formatDate = dateString => {
  if (!dateString) return 'Chưa hoàn thành';
  const date = new Date(dateString);
  return date.toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const getPerformanceClass = (score, total) => {
  const percentage = (score / total) * 100;
  if (percentage >= 90) return 'bg-green-100 text-green-800';
  if (percentage >= 80) return 'bg-blue-100 text-blue-800';
  if (percentage >= 70) return 'bg-yellow-100 text-yellow-800';
  if (percentage >= 60) return 'bg-orange-100 text-orange-800';
  return 'bg-red-100 text-red-800';
};

const getPerformanceText = (score, total) => {
  const percentage = (score / total) * 100;
  if (percentage >= 90) return 'Xuất sắc';
  if (percentage >= 80) return 'Tuyệt vời';
  if (percentage >= 70) return 'Tốt';
  if (percentage >= 60) return 'Khá';
  return 'Cần cố gắng';
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
