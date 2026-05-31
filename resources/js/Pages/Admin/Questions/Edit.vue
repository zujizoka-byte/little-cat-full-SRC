<template>
  <AdminLayout>
    <!-- Page Header -->
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Chỉnh sửa câu hỏi
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Cập nhật thông tin câu hỏi
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.questions.index')"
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
            <span>Quay lại</span>
          </Link>
        </div>
      </div>
    </template>

    <!-- Form -->
    <QuestionForm
      :subjects="subjects"
      :quizzes="quizzes"
      :question-types="questionTypes"
      :grade-levels="gradeLevels"
      :levels="levels"
      :initial-form="initialForm"
      :is-edit="true"
      :question-id="question.id"
      :supports-question-audio="supportsQuestionAudio"
      :errors="errors"
      :is-submitting="isSubmitting"
      button-text="Cập nhật câu hỏi"
      submit-text="Đang cập nhật..."
      @submit="handleSubmit"
    />
  </AdminLayout>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import QuestionForm from '@/Components/Admin/Questions/Form.vue';
import { useAlert } from '@/composables/useAlert.js';

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  subjects: {
    type: Array,
    default: () => [],
  },
  quizzes: {
    type: Array,
    default: () => [],
  },
  questionTypes: {
    type: Object,
    default: () => ({}),
  },
  gradeLevels: {
    type: Object,
    default: () => ({}),
  },
  levels: {
    type: Object,
    default: () => ({}),
  },
});

// Helper functions
const isImagePath = content => {
  if (!content) return false;
  const imageExtensions = ['.jpg', '.jpeg', '.png', '.gif', '.webp', '.svg'];
  return imageExtensions.some(ext => content.toLowerCase().includes(ext));
};

// Initial form data for edit
const initialForm = reactive({
  question_text: props.question.question_text || '',
  instruction: props.question.instruction || '',
  subject_id:
    props.question.subject_id ||
    (props.subjects && props.subjects.length > 0 ? props.subjects[0].id : ''),
  grade_level: props.question.grade_level || 'grade_1',
  question_type: props.question.question_type || '',
  content_type:
    props.question.content_type ||
    (props.question.question_text && isImagePath(props.question.question_text)
      ? 'image'
      : 'text'),
  level: props.question.level || 'easy',
  points: props.question.points || 1,
  quiz_id:
    props.question.quiz_id ||
    (props.question.quiz ? props.question.quiz.id : ''),
  question_data: props.question.question_data || {},
  correct_answer: props.question.correct_answer || {},
  options: props.question.options || [],
  question_audio: props.question.question_audio || '',
});

const supportsQuestionAudio =
  props.question.quiz?.type === 'math_reading' ||
  props.question.question_data?.category === 'reading_comprehension';

// Error state
const errors = ref({});
const isSubmitting = ref(false);

// Initialize alert
const { error: showError, notice } = useAlert();

// Handle form submission
const handleSubmit = formData => {
  router.put(route('admin.questions.update', props.question.id), formData, {
    onStart: () => {
      isSubmitting.value = true;
    },
    onSuccess: () => {
      notice('Cập nhật câu hỏi thành công');
    },
    onFinish: () => {
      isSubmitting.value = false;
    },
    onError: validationErrors => {
      errors.value = validationErrors;
      isSubmitting.value = false;

      // Show error alert
      let message = '';
      Object.values(validationErrors).forEach(value => {
        message += `• ${value}\n`;
      });
      showError('Lỗi validation', message, true);
    },
  });
};
</script>
