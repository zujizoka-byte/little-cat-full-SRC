<template>
    <MasterLayout>
        <!-- Main Content -->
        <main class="py-8">
            <!-- Quiz Info -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-display text-gray-800 mb-2">
                    {{ quiz.title }}
                </h1>
                <p class="text-lg text-gray-600">{{ quiz.subject?.name }}</p>
            </div>

            <!-- Two Column Layout -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-8 items-start">
                <!-- Left: Question Container -->
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-xl shadow-lg">
                        <div class="p-8">
                            <div
                                v-if="currentQuestion"
                                class="question-container"
                            >
                                <!-- Question Number and Type -->
                                <div
                                    class="flex justify-between items-center mb-6"
                                >
                                    <h2 class="text-2xl text-purple-700">
                                        Câu hỏi {{ currentQuestionIndex + 1 }}
                                    </h2>
                                    <span
                                        class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm font-semibold"
                                    >
                                        {{
                                            getQuestionTypeLabel(
                                                currentQuestion.question_type
                                            )
                                        }}
                                    </span>
                                </div>

                                <!-- Dynamic Question Component -->
                                <component
                                    :is="
                                        getQuestionComponent(
                                            currentQuestion.question_type
                                        )
                                    "
                                    :question="currentQuestion"
                                    :user-answer="
                                        userAnswers[currentQuestion.id]
                                    "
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
                                    'px-6 py-3 rounded-lg font-semibold transition-all duration-200',
                                    currentQuestionIndex === 0
                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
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
                                <div
                                    class="w-full bg-gray-200 rounded-full h-3"
                                >
                                    <div
                                        class="h-3 rounded-full transition-all duration-300"
                                        style="background-color: #ffe066"
                                        :style="{
                                            width: progressPercentage + '%',
                                        }"
                                    ></div>
                                </div>
                            </div>

                            <button
                                @click="nextQuestion"
                                :disabled="
                                    currentQuestionIndex ===
                                    questions.length - 1
                                "
                                :class="[
                                    'px-6 py-3 rounded-lg font-semibold transition-all duration-200',
                                    currentQuestionIndex ===
                                    questions.length - 1
                                        ? 'bg-gray-300 text-gray-500 cursor-not-allowed'
                                        : 'quiz-button-primary hover:scale-105 active:scale-95',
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

                    <!-- Submit Button -->
                    <div v-if="isAllAnswered" class="text-center mt-8">
                        <button
                            @click="submitQuiz"
                            class="quiz-button-success text-xl px-8 py-4"
                        >
                            🎉 Hoàn thành bài quiz!
                        </button>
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
                                          ? 'bg-green-500 text-white'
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
                            <div class="text-sm text-gray-600 mb-1">
                                Thời gian còn lại
                            </div>
                            <div
                                class="text-3xl font-bold"
                                :class="
                                    timerSeconds <= 60
                                        ? 'text-red-600'
                                        : 'text-gray-800'
                                "
                            >
                                {{ formattedTime }}
                            </div>
                            <div class="mt-3">
                                <button
                                    @click="submitQuiz"
                                    class="quiz-button-primary px-4 py-2"
                                >
                                    Nộp bài ngay
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </MasterLayout>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { Link, router } from '@inertiajs/vue3';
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
    if (
        confirm(
            'Bạn có chắc chắn muốn nộp bài? Bạn sẽ không thể thay đổi câu trả lời sau khi nộp.'
        )
    ) {
        // Submit answers directly - the controller will create attempt
        router.post(route('quizzes.submit', props.quiz.id), {
            answers: userAnswers.value,
        });
    }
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
        (props.quiz && (props.quiz.duration_minutes || props.quiz.duration)) ||
        20;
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
