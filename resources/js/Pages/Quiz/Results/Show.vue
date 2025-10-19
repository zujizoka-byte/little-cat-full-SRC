<template>
  <div class="min-h-screen bg-gradient-to-br from-green-100 to-blue-100">
    <Header />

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
        <p class="text-xl text-gray-600">
          Đề thi: <span class="font-bold">{{ attempt.quiz.title }}</span>
        </p>

        <!-- Quiz Information -->
        <div class="flex flex-wrap justify-center gap-4 mt-4 text-sm">
          <div
            v-if="attempt.quiz.topic"
            class="flex items-center bg-blue-100 text-blue-800 px-3 py-1 rounded-full"
          >
            <span class="mr-1">📚</span>
            {{ attempt.quiz.topic.name }}
          </div>
          <div
            v-if="attempt.quiz.subject"
            class="flex items-center bg-green-100 text-green-800 px-3 py-1 rounded-full"
          >
            <span class="mr-1">🎓</span>
            {{ attempt.quiz.subject.name }}
          </div>
          <div
            v-if="attempt.quiz.grade_level"
            class="flex items-center bg-purple-100 text-purple-800 px-3 py-1 rounded-full"
          >
            <span class="mr-1">📖</span>
            {{ attempt.quiz.grade_level_label }}
          </div>
          <div
            v-if="attempt.quiz.difficulty"
            class="flex items-center bg-orange-100 text-orange-800 px-3 py-1 rounded-full"
          >
            <span class="mr-1">⭐</span>
            Cấp độ: {{ getDifficultyLabel(attempt.quiz.difficulty) }}
          </div>
        </div>

        <p class="text-lg text-gray-500 mt-4">
          Hoàn thành lúc: {{ formatDateTime(attempt.completed_at) }}
        </p>
      </div>

      <!-- Score Card -->
      <div class="bg-white rounded-xl shadow-lg p-8 mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <!-- Score -->
          <div class="text-center">
            <div
              class="relative inline-flex items-center justify-center w-32 h-32 mb-4"
            >
              <!-- Background circle -->
              <svg class="w-32 h-32 transform -rotate-90" viewBox="0 0 100 100">
                <circle
                  cx="50"
                  cy="50"
                  r="40"
                  stroke="#e5e7eb"
                  stroke-width="8"
                  fill="none"
                />
                <!-- Progress circle -->
                <circle
                  cx="50"
                  cy="50"
                  r="40"
                  stroke="#3b82f6"
                  stroke-width="8"
                  fill="none"
                  :stroke-dasharray="`${2 * Math.PI * 40}`"
                  :stroke-dashoffset="`${2 * Math.PI * 40 * (1 - scorePercentage / 100)}`"
                  stroke-linecap="round"
                  class="transition-all duration-1000 ease-out"
                />
              </svg>
              <!-- Score text in center -->
              <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center">
                  <div class="text-3xl font-bold text-blue-600">
                    {{ scoreOutOf100 }}
                  </div>
                  <div class="text-sm text-gray-500">Điểm</div>
                </div>
              </div>
            </div>
          </div>

          <!-- Correct Answers -->
          <div class="text-center">
            <div class="text-4xl font-bold text-green-500 mb-2">
              {{ attempt.score }}/{{ attempt.total_questions }}
            </div>
            <div class="text-lg text-gray-600">Trả lời đúng</div>
            <div class="text-2xl font-semibold text-gray-800 mt-2">
              {{ scorePercentage }}%
            </div>
          </div>

          <!-- In-Correct Answers -->
          <div class="text-center">
            <div class="text-4xl font-bold text-red-500 mb-2">
              {{ incorrectAnswers }}/{{ attempt.total_questions }}
            </div>
            <div class="text-lg text-gray-600">Trả lời sai</div>
            <div class="text-2xl font-semibold text-gray-800 mt-2">
              {{
                Math.round((incorrectAnswers / attempt.total_questions) * 100)
              }}%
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
          <component
            v-for="(userAnswer, index) in attempt.user_answers"
            :key="userAnswer.id"
            :is="getResultComponent(userAnswer.question.question_type)"
            :user-answer="userAnswer"
            :question-index="index"
            :show-correct-answer="false"
          />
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
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import Header from '@/Components/Layouts/Header.vue';
import MatchedGroupResult from '@/Components/QuizResults/MatchedGroupResult.vue';
import MultipleChoiceResult from '@/Components/QuizResults/MultipleChoiceResult.vue';
import MatchingResult from '@/Components/QuizResults/MatchingResult.vue';
import TrueFalseResult from '@/Components/QuizResults/TrueFalseResult.vue';
import FillBlankResult from '@/Components/QuizResults/FillBlankResult.vue';
import DefaultResult from '@/Components/QuizResults/DefaultResult.vue';

const props = defineProps({
  attempt: Object,
  auth: Object,
});

const scorePercentage = computed(() => {
  if (props.attempt.total_questions === 0) return 0;
  return Math.round(
    (props.attempt.score / props.attempt.total_questions) * 100
  );
});

const incorrectAnswers = computed(() => {
  return props.attempt.total_questions - props.attempt.score;
});

const scoreOutOf100 = computed(() => {
  if (props.attempt.total_questions === 0) return 0;
  return Math.round(
    (props.attempt.score / props.attempt.total_questions) * 100
  );
});

const getResultTitle = () => {
  const percentage = scorePercentage.value;
  if (percentage >= 90) return 'Xuất sắc! 🌟';
  if (percentage >= 80) return 'Tuyệt vời! 🎉';
  if (percentage >= 70) return 'Tốt lắm! 👍';
  if (percentage >= 60) return 'Khá ổn! 😊';
  if (percentage >= 50) return 'Cần cố gắng thêm! 💪';
  return 'Hãy thử lại nhé! 🔄';
};

const getDifficultyLabel = difficulty => {
  const labels = {
    1: 'Dễ',
    2: 'Trung bình',
    3: 'Khó',
    4: 'Rất khó',
    5: 'Cực khó',
  };
  return labels[difficulty] || 'Không xác định';
};

const formatDateTime = dateTime => {
  if (!dateTime) return '';
  const date = new Date(dateTime);
  return date.toLocaleString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const getResultComponent = questionType => {
  const components = {
    matched_group: MatchedGroupResult,
    multiple_choice: MultipleChoiceResult,
    matching: MatchingResult,
    true_false: TrueFalseResult,
    fill_blank: FillBlankResult,
  };
  return components[questionType] || DefaultResult;
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
