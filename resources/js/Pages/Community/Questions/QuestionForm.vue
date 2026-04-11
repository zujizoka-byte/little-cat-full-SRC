<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <!-- Left side -->
          <div class="flex items-center space-x-4">
            <button
              @click="router.visit('/bank-questions/')"
              class="p-2 hover:bg-gray-100 rounded-lg"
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
                  d="M15 19l-7-7 7-7"
                />
              </svg>
            </button>
            <QuestionType v-model="questionForm.question_type" />
          </div>

          <!-- Right side -->
          <div class="flex items-center space-x-3">
            <QuestionSetting v-model:points="questionForm.points" />
            <button
              @click="saveQuestion"
              class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-medium"
            >
              💾 Save question
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="rounded-2xl">
        <!-- Question Type Builder -->
        <component
          v-if="questionTypeBuilderComponent"
          :is="questionTypeBuilderComponent"
          :key="questionForm.question_type"
          ref="questionTypeBuilderRef"
          :initial-data="initialDataForBuilder"
        />
      </div>
    </div>

    <!-- Help Button -->
    <div class="fixed bottom-6 right-6">
      <button
        class="bg-blue-600 text-white w-12 h-12 rounded-full shadow-lg hover:bg-blue-700 flex items-center justify-center"
      >
        <svg
          class="w-6 h-6"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, markRaw } from 'vue';
import { route } from 'ziggy-js';
import QuestionType from './QuestionType.vue';
import QuestionSetting from './QuestionSetting.vue';
import MatchGroupQuestionBuilder from '../QuestionTypeBuilder/MatchGroupQuestionBuilder.vue';
import MultipleChoiceQuestionBuilder from '../QuestionTypeBuilder/MultipleChoiceQuestionBuilder.vue';
import FillBlankQuestionBuilder from '../QuestionTypeBuilder/FillBlankQuestionBuilder.vue';
import UnscrambleWordQuestionBuilder from '../QuestionTypeBuilder/UnscrambleWordQuestionBuilder.vue';
import TrueFalseQuestionBuilder from '../QuestionTypeBuilder/TrueFalseQuestionBuilder.vue';
import SelectNumberQuestionBuilder from '../QuestionTypeBuilder/SelectNumberQuestionBuilder.vue';
import WordProblemQuestionBuilder from '../QuestionTypeBuilder/WordProblemQuestionBuilder.vue';
import OrderingQuestionBuilder from '../QuestionTypeBuilder/OrderingQuestionBuilder.vue';
import SortNumbersQuestionBuilder from '../QuestionTypeBuilder/SortNumbersQuestionBuilder.vue';
import FillSequenceQuestionBuilder from '../QuestionTypeBuilder/FillSequenceQuestionBuilder.vue';
import MatchingQuestionBuilder from '../QuestionTypeBuilder/MatchingQuestionBuilder.vue';
import ImageSelectionQuestionBuilder from '../QuestionTypeBuilder/ImageSelectionQuestionBuilder.vue';
import DragDropQuestionBuilder from '../QuestionTypeBuilder/DragDropQuestionBuilder.vue';
import CalculationQuestionBuilder from '../QuestionTypeBuilder/CalculationQuestionBuilder.vue';
import ComparisonQuestionBuilder from '../QuestionTypeBuilder/ComparisonQuestionBuilder.vue';
import ClockInteractiveQuestionBuilder from '../QuestionTypeBuilder/ClockInteractiveQuestionBuilder.vue';
import InteractiveColoringQuestionBuilder from '../QuestionTypeBuilder/InteractiveColoringQuestionBuilder.vue';
import { request } from '@/utils/request';
import { useAlert } from '@/composables/useAlert';
import { router } from '@inertiajs/vue3';

const props = defineProps({
  question: {
    type: Object,
    default: () => ({
      id: null,
      question_type: '',
      question_text: '',
      instruction: '',
      level: 'easy',
      grade_level: 'grade_1',
      points: null,
      question_data: {},
      correct_answer: {},
      removed_option_ids: [],
    }),
  },
});

const questionForm = ref(props.question);
const questionTypeBuilderRef = ref(null);
const { notice } = useAlert();

// Computed property để giữ reference ổn định cho initialData
// Chỉ thay đổi khi question_data hoặc correct_answer thực sự thay đổi
const initialDataForBuilder = computed(() => ({
  question_data: questionForm.value.question_data,
  correct_answer: questionForm.value.correct_answer,
  question_text: questionForm.value.question_text,
}));

// Question Type Builder component mapping
const questionTypeBuilderComponents = {
  matched_group: markRaw(MatchGroupQuestionBuilder),
  multiple_choice: markRaw(MultipleChoiceQuestionBuilder),
  fill_blank: markRaw(FillBlankQuestionBuilder),
  unscramble_word: markRaw(UnscrambleWordQuestionBuilder),
  true_false: markRaw(TrueFalseQuestionBuilder),
  select_number: markRaw(SelectNumberQuestionBuilder),
  word_problem: markRaw(WordProblemQuestionBuilder),
  ordering: markRaw(OrderingQuestionBuilder),
  sort_numbers: markRaw(SortNumbersQuestionBuilder),
  fill_sequence: markRaw(FillSequenceQuestionBuilder),
  matching: markRaw(MatchingQuestionBuilder),
  image_selection: markRaw(ImageSelectionQuestionBuilder),
  drag_drop: markRaw(DragDropQuestionBuilder),
  calculation: markRaw(CalculationQuestionBuilder),
  comparison: markRaw(ComparisonQuestionBuilder),
  clock_interactive: markRaw(ClockInteractiveQuestionBuilder),
  interactive_coloring: markRaw(InteractiveColoringQuestionBuilder),
};

// Get the appropriate question type builder component
const questionTypeBuilderComponent = computed(() => {
  return (
    questionTypeBuilderComponents[questionForm.value.question_type] || null
  );
});

// Save question - get formatted data from builder and submit
const saveQuestion = async () => {
  if (!questionTypeBuilderRef.value) {
    return;
  }

  // Get formatted data from question type builder (includes question_text)
  const formattedData = questionTypeBuilderRef.value.getFormattedData();

  // Merge với các field khác từ questionForm
  const requestData = {
    ...formattedData,
    question_type: questionForm.value.question_type,
    instruction: questionForm.value.instruction || '',
    level: questionForm.value.level || 'easy',
    grade_level: questionForm.value.grade_level || 'grade_1',
    points: questionForm.value.points || null,
  };

  try {
    // Kiểm tra nếu có id thì update, không thì create
    const isUpdate = questionForm.value.id;
    let response;

    if (isUpdate) {
      // Update existing question
      response = await request.put(
        route('bank-questions.update', questionForm.value.id),
        requestData
      );
      notice('Câu hỏi đã được cập nhật thành công!');
    } else {
      // Create new question
      response = await request.post(route('bank-questions.store'), requestData);
      notice('Câu hỏi đã được lưu thành công!');
      router.visit(route('bank-questions.edit', response.data.data.id));
    }

    // Update questionForm.id sau khi create thành công
    if (!isUpdate && response?.data?.data?.id) {
      questionForm.value.id = response.data.data.id;
    }
  } catch (error) {
    console.error('Error saving question:', error);
  }
};
</script>
