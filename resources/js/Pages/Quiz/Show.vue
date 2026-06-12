<template>
  <SeoHead :title="pageTitle" :description="metaDescription" />
  <div class="min-h-screen bg-gray-50">
    <!-- Quiz Header -->
    <QuizHeader :quiz="quiz" />

    <!-- Main Content -->
    <main class="py-4 sm:py-8">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Two Column Layout -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-4 sm:gap-8 items-start">
          <!-- Left: Question Container -->
          <div class="lg:col-span-3">
            <div class="bg-white rounded-xl shadow-lg">
              <div class="p-4 sm:p-6">
                <div v-if="currentQuestion" class="question-container">
                  <!-- Question Number and Type -->
                  <div
                    class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-2 sm:gap-0 mb-4 sm:mb-6"
                  >
                    <h2
                      class="text-lg sm:text-2xl text-default-color underline"
                    >
                      Câu hỏi {{ currentQuestionIndex + 1 }}:
                    </h2>
                    <span
                      class="px-2 sm:px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs sm:text-sm self-start sm:self-auto"
                    >
                      {{ getQuestionTypeLabel(currentQuestion.question_type) }}
                    </span>
                  </div>

                  <!-- Dynamic Question Component -->
                  <component
                    :is="getQuestionComponent(currentQuestion.question_type)"
                    :question="currentQuestion"
                    :user-answer="userAnswers[currentQuestion.id]"
                    @answer="handleAnswer"
                  />
                </div>
              </div>

              <!-- Footer Navigation Buttons -->
              <div
                class="border-t px-2 sm:px-4 py-3 rounded-b-xl flex flex-col sm:flex-row items-center gap-2 sm:gap-4"
              >
                <button
                  @click="previousQuestion"
                  :disabled="currentQuestionIndex === 0"
                  :class="[
                    'px-3 sm:px-6 py-2 sm:py-3 transition-all duration-200 text-sm sm:text-base',
                    currentQuestionIndex === 0
                      ? 'text-gray-300 cursor-not-allowed'
                      : 'quiz-button-secondary hover:scale-105 active:scale-95',
                  ]"
                >
                  <span class="inline-flex items-center">
                    <svg
                      class="text-lg sm:text-xl mr-1 sm:mr-2 h-5 w-5"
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
                    <span class="hidden sm:inline">Câu trước</span>
                    <span class="sm:hidden">Trước</span>
                  </span>
                </button>

                <!-- Progress Bar between buttons -->
                <div class="flex-1 w-full sm:w-auto">
                  <div class="w-full bg-gray-200 rounded-full h-2 sm:h-3">
                    <div
                      class="h-2 sm:h-3 rounded-full bg-primary-bg-color transition-all duration-300"
                      :style="{
                        width: progressPercentage + '%',
                      }"
                    ></div>
                  </div>
                </div>

                <button
                  @click="nextQuestion"
                  :disabled="currentQuestionIndex === questions.length - 1"
                  :class="[
                    'px-3 sm:px-6 py-2 sm:py-3 transition-all duration-200 text-sm sm:text-base',
                    currentQuestionIndex === questions.length - 1
                      ? 'text-gray-300 cursor-not-allowed'
                      : ' hover:scale-105 active:scale-95',
                  ]"
                >
                  <span class="inline-flex items-center">
                    <span class="hidden sm:inline">Câu tiếp theo</span>
                    <span class="sm:hidden">Tiếp</span>
                    <svg
                      class="text-lg sm:text-xl ml-1 sm:ml-2 h-5 w-5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 5l7 7-7 7"
                      />
                    </svg>
                  </span>
                </button>
              </div>
            </div>
          </div>

          <!-- Right: Sidebar with Question List and Timer -->
          <div class="lg:col-span-1">
            <div
              class="bg-white rounded-xl shadow-lg p-4 sm:p-6 sticky top-4 sm:top-6"
            >
              <h3
                class="text-base sm:text-lg font-semibold text-gray-800 mb-3 sm:mb-4"
              >
                Danh sách câu hỏi ({{ currentQuestionIndex + 1 }}/{{
                  questions.length
                }})
              </h3>
              <div
                class="grid grid-cols-5 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-4 xl:grid-cols-5 gap-1 sm:gap-2"
              >
                <button
                  v-for="(question, index) in questions"
                  :key="question.id"
                  @click="goToQuestion(index)"
                  :class="[
                    'w-7 h-7 sm:w-9 sm:h-9 rounded-full text-xs sm:text-sm font-semibold transition-all duration-200',
                    index === currentQuestionIndex
                      ? 'bg-purple-500 text-white scale-110'
                      : userAnswers[question.id]
                        ? 'bg-primary-bg-color'
                        : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
                  ]"
                >
                  {{ index + 1 }}
                </button>
              </div>

              <!-- Countdown Timer -->
              <div
                class="mt-4 sm:mt-6 p-3 sm:p-4 rounded-lg border border-gray-200 bg-gray-50 text-center"
              >
                <div class="text-xs sm:text-sm text-gray-600 mb-1">
                  Thời gian còn lại
                </div>
                <div
                  class="text-xl sm:text-3xl font-bold"
                  :class="timerSeconds <= 60 ? 'text-red-600' : 'text-gray-800'"
                >
                  {{ formattedTime }}
                </div>
              </div>

              <!-- Submit Button -->
              <div class="mt-3 sm:mt-4 text-center">
                <div class="relative group">
                  <button
                    @click="submitQuiz"
                    :disabled="!isAllAnswered"
                    :class="[
                      'w-full flex items-center justify-center gap-1 sm:gap-2 text-sm sm:text-base',
                      isAllAnswered
                        ? 'btn-primary-custom'
                        : 'rounded-lg px-3 sm:px-4 py-2 bg-gray-300 text-gray-500 cursor-not-allowed',
                    ]"
                  >
                    <svg
                      class="w-4 h-4 sm:w-5 sm:h-5"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                      />
                    </svg>
                    <span class="hidden sm:inline">Nộp bài ngay</span>
                    <span class="sm:hidden">Nộp bài</span>
                  </button>

                  <!-- Tooltip -->
                  <div
                    v-if="!isAllAnswered"
                    class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 px-2 sm:px-3 py-1 sm:py-2 bg-gray-800 text-white text-xs sm:text-sm rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none z-10 max-w-xs sm:max-w-sm"
                  >
                    <span class="hidden sm:inline"
                      >Vui lòng trả lời hết tất cả các câu hỏi để nộp bài!</span
                    >
                    <span class="sm:hidden">Trả lời hết câu hỏi!</span>
                    <div
                      class="absolute bottom-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-b-4 border-transparent border-b-gray-800"
                    ></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

    <div
      class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-8 sm:pb-12 pt-2 sm:pt-4"
    >
      <StoriesMathTrialPromo />
    </div>

    <!-- Submit Confirmation Modal -->
    <Modal
      :is-open="showSubmitModal"
      title="Xác nhận nộp bài"
      message="Bạn có chắc chắn muốn nộp bài? Bạn sẽ không thể thay đổi câu trả lời sau khi nộp."
      confirm-text="Nộp bài"
      cancel-text="Hủy"
      icon="warning"
      @confirm="confirmSubmit"
      @cancel="cancelSubmit"
      @close="cancelSubmit"
    />
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import QuizHeader from '@/Components/Layouts/QuizHeader.vue';
import StoriesMathTrialPromo from '@/Components/Stories/StoriesMathTrialPromo.vue';
import SeoHead from '@/Components/SeoHead.vue';
import { quizDocumentTitle, quizMetaDescription } from '@/composables/seo.js';

// Import question components
import FillSequenceQuestion from '@/Components/Questions/FillSequenceQuestion.vue';
import MultipleChoiceQuestion from '@/Components/Questions/MultipleChoiceQuestion.vue';
import ComparisonQuestion from '@/Components/Questions/ComparisonQuestion.vue';
import SortNumbersQuestion from '@/Components/Questions/SortNumbersQuestion.vue';
import CalculationQuestion from '@/Components/Questions/CalculationQuestion.vue';
import FillBlankQuestion from '@/Components/Questions/FillBlankQuestion.vue';
import WordProblemQuestion from '@/Components/Questions/WordProblemQuestion.vue';
import MatchingQuestion from '@/Components/Questions/MatchingQuestion.vue';
import SelectNumberQuestion from '@/Components/Questions/SelectNumberQuestion.vue';
import TrueFalseQuestion from '@/Components/Questions/TrueFalseQuestion.vue';
import InteractiveColoringQuestion from '@/Components/Questions/InteractiveColoringQuestion.vue';
import MatchedGroupQuestion from '@/Components/Questions/MatchedGroupQuestion.vue';

const props = defineProps({
  quiz: Object,
  questions: Array,
  auth: Object,
});

const pageTitle = computed(() => quizDocumentTitle(props.quiz));
const metaDescription = computed(() => quizMetaDescription(props.quiz));

const currentQuestionIndex = ref(0);
const userAnswers = ref({});
const timerSeconds = ref(quizDurationSeconds());
const showSubmitModal = ref(false);
let timerIntervalId = null;

const currentQuestion = computed(() => {
  return props.questions[currentQuestionIndex.value] || null;
});

const progressPercentage = computed(() => {
  return ((currentQuestionIndex.value + 1) / props.questions.length) * 100;
});

const isAllAnswered = computed(() => {
  return props.questions.every(question => userAnswers.value[question.id]);
});

const getQuestionTypeLabel = type => {
  const labels = {
    fill_sequence: 'Điền dãy số',
    multiple_choice: 'Trắc nghiệm',
    comparison: 'So sánh',
    sort_numbers: 'Sắp xếp',
    calculation: 'Tính toán',
    fill_blank: 'Điền vào chỗ trống',
    word_problem: 'Bài toán',
    matching: 'Nối cặp',
    select_number: 'Chọn số',
    true_false: 'Đúng/Sai',
    interactive_coloring: 'Tô màu',
    matched_group: 'Phân nhóm từ',
  };
  return labels[type] || type;
};

const getQuestionComponent = type => {
  const components = {
    fill_sequence: FillSequenceQuestion,
    multiple_choice: MultipleChoiceQuestion,
    comparison: ComparisonQuestion,
    sort_numbers: SortNumbersQuestion,
    calculation: CalculationQuestion,
    fill_blank: FillBlankQuestion,
    word_problem: WordProblemQuestion,
    matching: MatchingQuestion,
    select_number: SelectNumberQuestion,
    true_false: TrueFalseQuestion,
    interactive_coloring: InteractiveColoringQuestion,
    matched_group: MatchedGroupQuestion,
  };
  return components[type] || MultipleChoiceQuestion;
};

const handleAnswer = (questionId, answer) => {
  userAnswers.value[questionId] = answer;
};

const nextQuestion = () => {
  if (currentQuestionIndex.value < props.questions.length - 1) {
    currentQuestionIndex.value++;
  }
};

const previousQuestion = () => {
  if (currentQuestionIndex.value > 0) {
    currentQuestionIndex.value--;
  }
};

const goToQuestion = index => {
  currentQuestionIndex.value = index;
};

const submitQuiz = () => {
  showSubmitModal.value = true;
};

const confirmSubmit = () => {
  showSubmitModal.value = false;
  // Submit answers directly - the controller will create attempt
  router.post(route('quizzes.submit', props.quiz.id), {
    answers: userAnswers.value,
  });
};

const cancelSubmit = () => {
  showSubmitModal.value = false;
};

onMounted(() => {
  // Initialize user answers
  props.questions.forEach(question => {
    userAnswers.value[question.id] = null;
  });

  // Handle param_question_id from URL
  const urlParams = new URLSearchParams(window.location.search);
  const paramQuestionId = urlParams.get('param_question_id');

  if (paramQuestionId) {
    // Find the index of the question with the specified ID
    const questionIndex = props.questions.findIndex(
      question => question.id == paramQuestionId
    );

    if (questionIndex !== -1) {
      currentQuestionIndex.value = questionIndex;
    }
  }

  // Start countdown timer
  startTimer();
});

// Helpers for timer
function quizDurationSeconds() {
  // Use quiz time_limit in minutes, fallback to 20 minutes if not set
  const minutes = props.quiz?.time_limit || 20;
  return Math.max(1, Number(minutes) * 60);
}

const formattedTime = computed(() => {
  const mins = Math.floor(timerSeconds.value / 60);
  const secs = timerSeconds.value % 60;
  return `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
});

function startTimer() {
  if (timerIntervalId) return;
  timerIntervalId = setInterval(() => {
    if (timerSeconds.value > 0) {
      timerSeconds.value -= 1;
    } else {
      clearInterval(timerIntervalId);
      timerIntervalId = null;
      // Auto submit without confirmation
      router.post(route('quizzes.submit', props.quiz.id), {
        answers: userAnswers.value,
        auto_submit: true,
      });
    }
  }, 1000);
}
</script>
