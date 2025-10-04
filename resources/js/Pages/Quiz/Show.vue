<template>
  <MasterLayout>
    <!-- Main Content -->
    <main class="py-8">
      <!-- Quiz Info -->
      <div class="text-center mb-8">
        <h1 class="text-4xl font-display text-default-color mb-2">
          {{ quiz.title }}
        </h1>
        <p class="text-lg text-gray-600">{{ quiz.subject?.name }}</p>
      </div>

      <!-- Two Column Layout -->
      <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
        <!-- Left: Question Container -->
        <div class="lg:col-span-3">
          <div class="bg-white rounded-xl shadow-lg">
            <div class="p-6">
              <div v-if="currentQuestion" class="question-container">
                <!-- Question Number and Type -->
                <div class="flex justify-between items-center mb-6">
                  <h2 class="text-2xl text-default-color underline">
                    Câu hỏi {{ currentQuestionIndex + 1 }}:
                  </h2>
                  <span
                    class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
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
              class="border-t px-4 py-3 rounded-b-xl flex items-center gap-4"
            >
              <button
                @click="previousQuestion"
                :disabled="currentQuestionIndex === 0"
                :class="[
                  'px-6 py-3 transition-all duration-200',
                  currentQuestionIndex === 0
                    ? 'text-gray-300 cursor-not-allowed'
                    : 'quiz-button-secondary hover:scale-105 active:scale-95',
                ]"
              >
                <span class="inline-flex items-center">
                  <ion-icon
                    name="chevron-back-outline"
                    class="text-xl mr-2"
                  ></ion-icon>
                  Câu trước
                </span>
              </button>

              <!-- Progress Bar between buttons -->
              <div class="flex-1">
                <div class="w-full bg-gray-200 rounded-full h-3">
                  <div
                    class="h-3 rounded-full bg-primary-bg-color transition-all duration-300"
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
                  'px-6 py-3 transition-all duration-200',
                  currentQuestionIndex === questions.length - 1
                    ? 'text-gray-300 cursor-not-allowed'
                    : ' hover:scale-105 active:scale-95',
                ]"
              >
                <span class="inline-flex items-center">
                  Câu tiếp theo
                  <ion-icon
                    name="chevron-forward-outline"
                    class="text-xl ml-2"
                  ></ion-icon>
                </span>
              </button>
            </div>
          </div>
        </div>

        <!-- Right: Sidebar with Question List and Timer -->
        <div class="lg:col-span-1">
          <div class="bg-white rounded-xl shadow-lg p-6 sticky top-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">
              Danh sách câu hỏi
            </h3>
            <div
              class="grid grid-cols-6 sm:grid-cols-8 md:grid-cols-10 lg:grid-cols-4 xl:grid-cols-5 gap-2"
            >
              <button
                v-for="(question, index) in questions"
                :key="question.id"
                @click="goToQuestion(index)"
                :class="[
                  'w-9 h-9 rounded-full text-sm font-semibold transition-all duration-200',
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
              class="mt-6 p-4 rounded-lg border border-gray-200 bg-gray-50 text-center"
            >
              <div class="text-sm text-gray-600 mb-1">Thời gian còn lại</div>
              <div
                class="text-3xl font-bold"
                :class="timerSeconds <= 60 ? 'text-red-600' : 'text-gray-800'"
              >
                {{ formattedTime }}
              </div>
            </div>

            <!-- Submit Button -->
            <div class="mt-4 text-center">
              <div class="relative group">
                <button
                  @click="submitQuiz"
                  :disabled="!isAllAnswered"
                  :class="[
                    'w-full flex items-center justify-center gap-2',
                    isAllAnswered
                      ? 'btn-primary-custom'
                      : 'rounded-lg px-4 py-2 bg-gray-300 text-gray-500 cursor-not-allowed',
                  ]"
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
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                  </svg>
                  Nộp bài ngay
                </button>

                <!-- Tooltip -->
                <div
                  v-if="!isAllAnswered"
                  class="absolute top-full left-1/2 transform -translate-x-1/2 mt-2 px-3 py-2 bg-gray-800 text-white text-sm rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none z-10 max-w-sm"
                >
                  Vui lòng trả lời hết tất cả các câu hỏi để nộp bài!
                  <div
                    class="absolute bottom-full left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-4 border-r-4 border-b-4 border-transparent border-b-gray-800"
                  ></div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>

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
  </MasterLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';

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

const props = defineProps({
  quiz: Object,
  questions: Array,
  auth: Object,
});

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
    fill_blank: 'Điền số',
    word_problem: 'Bài toán',
    matching: 'Nối cặp',
    select_number: 'Chọn số',
    true_false: 'Đúng/Sai',
    interactive_coloring: 'Tô màu',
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

  // Start countdown timer
  startTimer();
});

// Helpers for timer
function quizDurationSeconds() {
  // Prefer server-provided duration if available; fallback to 20 minutes
  const minutes =
    (props.quiz && (props.quiz.duration_minutes || props.quiz.duration)) || 20;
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
