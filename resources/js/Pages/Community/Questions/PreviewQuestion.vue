<template>
  <div class="min-h-screen bg-gray-50 py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="bg-white rounded-xl shadow-lg overflow-hidden">
        <!-- Header -->
        <div class="bg-blue-600 px-6 py-4 flex items-center justify-between">
          <h1 class="text-xl font-bold text-white">Xem trước câu hỏi</h1>
          <button
            @click="$inertia.visit('/bank-questions/')"
            class="text-blue-100 hover:text-white flex items-center space-x-2"
          >
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              />
            </svg>
            <span>Quay lại</span>
          </button>
        </div>

        <!-- Question Content -->
        <div class="p-8">
          <div class="mb-6">
            <span
              class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800"
            >
              {{ formatQuestionType(question.question_type) }}
            </span>
          </div>

          <!-- Dynamic Player Component -->
          <component
            v-if="playerComponent"
            :is="playerComponent"
            :question="question"
            :user-answer="userAnswer"
            @answer="handleAnswer"
          />

          <div v-else class="text-center py-12 text-gray-500">
            Chưa hỗ trợ xem trước loại câu hỏi này: {{ question.question_type }}
          </div>
        </div>

        <!-- Debug Info (Optional) -->
        <div class="bg-gray-50 px-6 py-4 border-t border-gray-100">
          <details>
            <summary class="text-sm text-gray-500 cursor-pointer">
              Debug Data
            </summary>
            <div
              class="mt-2 text-xs text-gray-600 font-mono whitespace-pre-wrap"
            >
              {{
                JSON.stringify(
                  {
                    question_data: question.question_data,
                    correct_answer: question.question_text,
                  },
                  null,
                  2
                )
              }}
            </div>
          </details>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, defineAsyncComponent } from 'vue';

const props = defineProps({
  question: Object,
});

const userAnswer = ref(null);

const handleAnswer = (questionId, answer) => {
  userAnswer.value = answer;
  console.log('User answered:', answer);
};

const playerComponents = {
  // Batch 0 (Missing)
  multiple_choice: defineAsyncComponent(
    () => import('../QuestionTypePlayer/MultipleChoiceQuestionPlayer.vue')
  ),
  fill_blank: defineAsyncComponent(
    () => import('../QuestionTypePlayer/FillBlankQuestionPlayer.vue')
  ),
  unscramble_word: defineAsyncComponent(
    () => import('../QuestionTypePlayer/UnscrambleWordQuestionPlayer.vue')
  ),
  matched_group: defineAsyncComponent(
    () => import('../QuestionTypePlayer/MatchGroupQuestionPlayer.vue')
  ),

  // Batch 1
  true_false: defineAsyncComponent(
    () => import('../QuestionTypePlayer/TrueFalseQuestionPlayer.vue')
  ),
  select_number: defineAsyncComponent(
    () => import('../QuestionTypePlayer/SelectNumberQuestionPlayer.vue')
  ),
  word_problem: defineAsyncComponent(
    () => import('../QuestionTypePlayer/WordProblemQuestionPlayer.vue')
  ),

  // Batch 2
  ordering: defineAsyncComponent(
    () => import('../QuestionTypePlayer/OrderingQuestionPlayer.vue')
  ),
  sort_numbers: defineAsyncComponent(
    () => import('../QuestionTypePlayer/SortNumbersQuestionPlayer.vue')
  ),
  fill_sequence: defineAsyncComponent(
    () => import('../QuestionTypePlayer/FillSequenceQuestionPlayer.vue')
  ),

  // Batch 3
  matching: defineAsyncComponent(
    () => import('../QuestionTypePlayer/MatchingQuestionPlayer.vue')
  ),
  image_selection: defineAsyncComponent(
    () => import('../QuestionTypePlayer/ImageSelectionQuestionPlayer.vue')
  ),
  drag_drop: defineAsyncComponent(
    () => import('../QuestionTypePlayer/DragDropQuestionPlayer.vue')
  ),

  // Batch 4
  calculation: defineAsyncComponent(
    () => import('../QuestionTypePlayer/CalculationQuestionPlayer.vue')
  ),
  comparison: defineAsyncComponent(
    () => import('../QuestionTypePlayer/ComparisonQuestionPlayer.vue')
  ),
  clock_interactive: defineAsyncComponent(
    () => import('../QuestionTypePlayer/ClockInteractiveQuestionPlayer.vue')
  ),
  interactive_coloring: defineAsyncComponent(
    () => import('../QuestionTypePlayer/InteractiveColoringQuestionPlayer.vue')
  ),
};

const playerComponent = computed(() => {
  return playerComponents[props.question.question_type] || null;
});

const formatQuestionType = type => {
  const types = {
    multiple_choice: 'Trắc nghiệm',
    fill_blank: 'Điền từ',
    unscramble_word: 'Sắp xếp từ',
    matched_group: 'Nối nhóm',

    true_false: 'Đúng/Sai',
    select_number: 'Chọn số',
    word_problem: 'Toán đố',
    ordering: 'Sắp xếp',
    sort_numbers: 'Sắp xếp số',
    fill_sequence: 'Điền dãy số',
    matching: 'Nối cặp',
    image_selection: 'Chọn ảnh',
    drag_drop: 'Kéo thả',
    calculation: 'Phép tính',
    comparison: 'So sánh',
    clock_interactive: 'Đồng hồ',
    interactive_coloring: 'Tô màu',
  };
  return types[type] || type;
};
</script>
