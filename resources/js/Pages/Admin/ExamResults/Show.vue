<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chi tiết kết quả làm bài
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Kết quả làm bài của {{ attempt.user.name }} -
            {{ attempt.quiz.title }}
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.exam-results.index')"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-gray-600 text-white text-sm sm:text-base rounded-lg hover:bg-gray-700 transition-colors flex items-center space-x-2"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              ></path>
            </svg>
            <span class="hidden sm:block">Quay lại</span>
            <span class="sm:hidden">Quay lại</span>
          </Link>
        </div>
      </div>
    </template>

    <div class="space-y-6">
      <!-- Student Info -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
          Thông tin học viên
        </h3>
        <div class="flex items-center space-x-4">
          <div class="flex-shrink-0">
            <img
              v-if="attempt.user.avatar"
              class="h-16 w-16 rounded-full object-cover"
              :src="attempt.user.avatar"
              :alt="attempt.user.name"
            />
            <div
              v-else
              class="h-16 w-16 rounded-full bg-gray-300 flex items-center justify-center"
            >
              <svg
                class="h-8 w-8 text-gray-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                ></path>
              </svg>
            </div>
          </div>
          <div class="flex-1">
            <h4 class="text-lg font-medium text-gray-900">
              {{ attempt.user.name }}
            </h4>
            <p class="text-sm text-gray-600">{{ attempt.user.email }}</p>
            <p v-if="attempt.user.phone" class="text-sm text-gray-600">
              {{ attempt.user.phone }}
            </p>
          </div>
        </div>
      </div>

      <!-- Quiz Info -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
          Thông tin bài làm
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <h4 class="font-medium text-gray-900">{{ attempt.quiz.title }}</h4>
            <p
              v-if="attempt.quiz.description"
              class="text-sm text-gray-600 mt-1"
            >
              {{ attempt.quiz.description }}
            </p>
            <div class="mt-2 flex items-center space-x-4 text-sm text-gray-600">
              <span v-if="attempt.quiz.subject">
                Môn: {{ attempt.quiz.subject.name }}
              </span>
              <span v-if="attempt.quiz.grade_level">
                Khối: {{ attempt.quiz.grade_level_label }}
              </span>
            </div>
          </div>
          <div class="text-sm text-gray-600">
            <div>Tổng số câu: {{ attempt.total_questions }}</div>
            <div v-if="attempt.quiz.time_limit">
              Thời gian: {{ attempt.quiz.time_limit }} phút
            </div>
            <div>Độ khó: {{ getDifficultyLabel(attempt.quiz.difficulty) }}</div>
          </div>
        </div>
      </div>

      <!-- Results Summary -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">Tóm tắt kết quả</h3>
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
          <div class="text-center p-4 bg-blue-50 rounded-lg">
            <div class="text-2xl font-bold text-blue-600">
              {{ attempt.score }}
            </div>
            <div class="text-sm text-gray-600">Điểm số</div>
          </div>
          <div class="text-center p-4 bg-green-50 rounded-lg">
            <div class="text-2xl font-bold text-green-600">
              {{ attempt.correct_answers }}
            </div>
            <div class="text-sm text-gray-600">Câu đúng</div>
          </div>
          <div class="text-center p-4 bg-red-50 rounded-lg">
            <div class="text-2xl font-bold text-red-600">
              {{ attempt.wrong_answers }}
            </div>
            <div class="text-sm text-gray-600">Câu sai</div>
          </div>
          <div class="text-center p-4 bg-yellow-50 rounded-lg">
            <div class="text-2xl font-bold text-yellow-600">
              {{ attempt.percentage }}%
            </div>
            <div class="text-sm text-gray-600">Tỷ lệ đúng</div>
          </div>
        </div>

        <div
          class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm text-gray-600"
        >
          <div>
            <strong>Thời gian làm bài:</strong>
            {{ formatTime(attempt.time_taken) }}
          </div>
          <div>
            <strong>Ngày làm bài:</strong>
            {{ formatDate(attempt.completed_at) }}
          </div>
        </div>
      </div>

      <!-- Detailed Answers -->
      <div class="bg-white rounded-lg border border-gray-200 p-6">
        <h3 class="text-lg font-medium text-gray-900 mb-4">
          Chi tiết câu trả lời
        </h3>
        <div class="space-y-4">
          <div
            v-for="(answer, index) in attempt.attempt_answers"
            :key="answer.id"
            class="border border-gray-200 rounded-lg p-4"
            :class="{
              'bg-green-50 border-green-200': answer.is_correct,
              'bg-red-50 border-red-200': !answer.is_correct,
            }"
          >
            <div class="flex items-start justify-between mb-2">
              <div class="flex items-center space-x-2">
                <span class="font-medium text-gray-900"
                  >Câu {{ index + 1 }}:</span
                >
                <span
                  :class="answer.is_correct ? 'text-green-600' : 'text-red-600'"
                  class="text-sm font-medium"
                >
                  {{ answer.is_correct ? 'Đúng' : 'Sai' }}
                </span>
              </div>
              <span class="text-sm text-gray-500">
                {{ answer.points || 0 }} điểm
              </span>
            </div>

            <div class="text-gray-900 mb-2">
              {{
                answer.question?.content || 'Nội dung câu hỏi không khả dụng'
              }}
            </div>

            <div v-if="answer.question?.options" class="space-y-2">
              <div
                v-for="option in answer.question.options"
                :key="option.id"
                class="flex items-center space-x-2 text-sm"
                :class="{
                  'text-green-600 font-medium': option.is_correct,
                  'text-red-600 font-medium':
                    !option.is_correct &&
                    option.id === answer.selected_option_id,
                  'text-gray-600':
                    !option.is_correct &&
                    option.id !== answer.selected_option_id,
                }"
              >
                <span
                  class="w-4 h-4 rounded-full border-2 flex items-center justify-center"
                  :class="{
                    'border-green-500 bg-green-500': option.is_correct,
                    'border-red-500 bg-red-500':
                      !option.is_correct &&
                      option.id === answer.selected_option_id,
                    'border-gray-300':
                      !option.is_correct &&
                      option.id !== answer.selected_option_id,
                  }"
                >
                  <span v-if="option.is_correct" class="text-white text-xs"
                    >✓</span
                  >
                  <span
                    v-else-if="
                      !option.is_correct &&
                      option.id === answer.selected_option_id
                    "
                    class="text-white text-xs"
                    >✗</span
                  >
                </span>
                <span>{{ option.content }}</span>
                <span v-if="option.is_correct" class="text-green-600 text-xs"
                  >(Đáp án đúng)</span
                >
                <span
                  v-else-if="
                    !option.is_correct &&
                    option.id === answer.selected_option_id
                  "
                  class="text-red-600 text-xs"
                  >(Đã chọn)</span
                >
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

defineProps({
  attempt: { type: Object, required: true },
});

const formatDate = dateString => {
  return new Date(dateString).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

const formatTime = seconds => {
  if (!seconds) return '0 phút';
  const minutes = Math.floor(seconds / 60);
  const remainingSeconds = seconds % 60;
  return `${minutes} phút ${remainingSeconds} giây`;
};

const getDifficultyLabel = difficulty => {
  const difficulties = {
    1: 'Dễ',
    2: 'Trung bình',
    3: 'Khó',
    4: 'Rất khó',
  };
  return difficulties[difficulty] || 'Không xác định';
};
</script>
