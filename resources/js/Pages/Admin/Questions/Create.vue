<template>
  <AdminLayout>
    <!-- Page Header -->
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Tạo câu hỏi mới
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Thêm câu hỏi mới vào hệ thống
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
      :is-edit="false"
      button-text="Tạo câu hỏi"
      submit-text="Đang tạo..."
      @submit="handleSubmit"
    />
  </AdminLayout>
</template>

<script setup>
import { reactive } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import QuestionForm from '@/Components/Admin/Questions/Form.vue';

const props = defineProps({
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

// Initial form data for create
const initialForm = reactive({
  question_text: '',
  instruction: '',
  subject_id:
    props.subjects && props.subjects.length > 0 ? props.subjects[0].id : '',
  grade_level: 'grade_1',
  question_type: '',
  content_type: 'text',
  level: 'easy',
  points: 1,
  quiz_id: '',
  question_data: {},
  correct_answer: {},
  options: [],
});

// Handle form submission
const handleSubmit = (formData, isSubmitting) => {
  console.log('Create.vue - Submitting form data:', formData);

  router.post(route('admin.questions.store'), formData, {
    onFinish: () => {
      isSubmitting.value = false;
    },
    onError: errors => {
      console.error('Validation errors:', errors);
      isSubmitting.value = false;

      // Show user-friendly error messages
      if (errors.question_text) {
        alert('Lỗi: ' + errors.question_text);
      } else if (errors.content_type) {
        alert('Lỗi: ' + errors.content_type);
      } else {
        alert(
          'Có lỗi xảy ra khi tạo câu hỏi. Vui lòng kiểm tra lại thông tin.'
        );
      }
    },
  });
};
</script>
