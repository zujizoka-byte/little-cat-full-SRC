<template>
    <div class="quiz-result-detailed">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">
                    Phân tích chi tiết
                </h1>
                <h2 class="text-2xl text-gray-600">{{ attempt.quiz.title }}</h2>
                <div class="text-sm text-gray-500 mt-2">
                    Hoàn thành lúc: {{ formatDate(attempt.completed_at) }}
                </div>
            </div>

            <!-- Overall Score -->
            <div
                class="bg-gradient-to-r from-blue-50 to-purple-50 rounded-xl p-8 mb-8"
            >
                <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <div class="text-center">
                        <div class="text-5xl font-bold text-blue-600 mb-2">
                            {{ attempt.score }}
                        </div>
                        <div class="text-lg text-gray-600">Tổng điểm</div>
                        <div class="text-sm text-gray-500">
                            / {{ attempt.total_questions }} câu
                        </div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-green-600 mb-2">
                            {{
                                Math.round(
                                    (attempt.score / attempt.total_questions) *
                                        100
                                )
                            }}%
                        </div>
                        <div class="text-lg text-gray-600">Tỷ lệ đúng</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-purple-600 mb-2">
                            {{ formatTime(attempt.time_taken) }}
                        </div>
                        <div class="text-lg text-gray-600">Thời gian</div>
                    </div>
                    <div class="text-center">
                        <div class="text-5xl font-bold text-yellow-600 mb-2">
                            {{
                                Math.round(
                                    (attempt.score / attempt.total_questions) *
                                        5
                                )
                            }}/5
                        </div>
                        <div class="text-lg text-gray-600">Đánh giá</div>
                    </div>
                </div>
            </div>

            <!-- Performance by Question Type -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Hiệu suất theo loại câu hỏi
                </h3>

                <div
                    v-if="Object.keys(answers_by_type).length === 0"
                    class="text-center text-gray-500 py-8"
                >
                    Không có dữ liệu phân tích
                </div>

                <div
                    v-else
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6"
                >
                    <div
                        v-for="(answers, type) in answers_by_type"
                        :key="type"
                        class="border rounded-lg p-6"
                    >
                        <div class="text-lg font-semibold text-gray-800 mb-4">
                            {{ getQuestionTypeName(type) }}
                        </div>

                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span>Tổng câu:</span>
                                <span class="font-semibold">{{
                                    answers.length
                                }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Đúng:</span>
                                <span class="font-semibold text-green-600">{{
                                    answers.filter(a => a.is_correct).length
                                }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Sai:</span>
                                <span class="font-semibold text-red-600">{{
                                    answers.filter(a => !a.is_correct).length
                                }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Độ chính xác:</span>
                                <span class="font-semibold text-blue-600">
                                    {{
                                        Math.round(
                                            (answers.filter(a => a.is_correct)
                                                .length /
                                                answers.length) *
                                                100
                                        )
                                    }}%
                                </span>
                            </div>
                            <div
                                class="w-full bg-gray-200 rounded-full h-3 mt-3"
                            >
                                <div
                                    class="bg-blue-600 h-3 rounded-full transition-all duration-300"
                                    :style="{
                                        width:
                                            Math.round(
                                                (answers.filter(
                                                    a => a.is_correct
                                                ).length /
                                                    answers.length) *
                                                    100
                                            ) + '%',
                                    }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detailed Question Analysis -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h3 class="text-2xl font-bold text-gray-800 mb-6">
                    Phân tích từng câu hỏi
                </h3>

                <div class="space-y-6">
                    <div
                        v-for="(userAnswer, index) in attempt.user_answers"
                        :key="userAnswer.id"
                        class="border rounded-lg p-6"
                        :class="
                            userAnswer.is_correct
                                ? 'border-green-200 bg-green-50'
                                : 'border-red-200 bg-red-50'
                        "
                    >
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center">
                                <span
                                    class="text-xl font-bold text-gray-700 mr-3"
                                >
                                    Câu {{ index + 1 }}
                                </span>
                                <span
                                    class="px-3 py-1 text-sm rounded-full"
                                    :class="
                                        userAnswer.is_correct
                                            ? 'bg-green-100 text-green-800'
                                            : 'bg-red-100 text-red-800'
                                    "
                                >
                                    {{ userAnswer.is_correct ? 'Đúng' : 'Sai' }}
                                </span>
                                <span
                                    class="ml-2 px-2 py-1 text-xs bg-gray-100 text-gray-700 rounded"
                                >
                                    {{
                                        getQuestionTypeName(
                                            userAnswer.question.question_type
                                        )
                                    }}
                                </span>
                            </div>
                            <div class="text-right">
                                <div class="text-sm text-gray-500">Điểm</div>
                                <div
                                    class="font-semibold text-lg"
                                    :class="
                                        userAnswer.is_correct
                                            ? 'text-green-600'
                                            : 'text-red-600'
                                    "
                                >
                                    {{ userAnswer.points_earned }}/{{
                                        userAnswer.question.points
                                    }}
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <div
                                class="text-lg font-semibold text-gray-800 mb-2"
                            >
                                {{ userAnswer.question.question_text }}
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <div
                                    class="text-sm font-medium text-gray-700 mb-2"
                                >
                                    Câu trả lời của bạn:
                                </div>
                                <div class="p-3 bg-white rounded border">
                                    <span class="text-gray-800">{{
                                        formatAnswer(userAnswer.answer_data)
                                    }}</span>
                                </div>
                            </div>
                            <div>
                                <div
                                    class="text-sm font-medium text-gray-700 mb-2"
                                >
                                    Đáp án đúng:
                                </div>
                                <div class="p-3 bg-white rounded border">
                                    <span class="text-gray-800">{{
                                        formatCorrectAnswer(userAnswer.question)
                                    }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- Question Data Analysis -->
                        <div
                            v-if="userAnswer.question.question_data"
                            class="mt-4"
                        >
                            <div class="text-sm font-medium text-gray-700 mb-2">
                                Dữ liệu câu hỏi:
                            </div>
                            <div
                                class="p-3 bg-gray-100 rounded text-sm text-gray-600"
                            >
                                <pre>{{
                                    JSON.stringify(
                                        JSON.parse(
                                            userAnswer.question.question_data
                                        ),
                                        null,
                                        2
                                    )
                                }}</pre>
                            </div>
                        </div>

                        <!-- Answer Analysis -->
                        <div
                            class="mt-4 p-3 rounded"
                            :class="
                                userAnswer.is_correct
                                    ? 'bg-green-100'
                                    : 'bg-red-100'
                            "
                        >
                            <div
                                class="text-sm font-medium mb-1"
                                :class="
                                    userAnswer.is_correct
                                        ? 'text-green-800'
                                        : 'text-red-800'
                                "
                            >
                                {{
                                    userAnswer.is_correct
                                        ? '✅ Câu trả lời chính xác!'
                                        : '❌ Câu trả lời chưa đúng'
                                }}
                            </div>
                            <div
                                class="text-xs"
                                :class="
                                    userAnswer.is_correct
                                        ? 'text-green-700'
                                        : 'text-red-700'
                                "
                            >
                                {{
                                    userAnswer.is_correct
                                        ? 'Bạn đã trả lời đúng và nhận được ' +
                                          userAnswer.points_earned +
                                          ' điểm.'
                                        : 'Hãy xem lại đáp án đúng và cố gắng hơn ở lần sau.'
                                }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <Link
                    :href="route('quiz.results.index')"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-center"
                >
                    Quay lại danh sách
                </Link>
                <Link
                    :href="route('quiz.results.show', attempt.id)"
                    class="px-6 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-center"
                >
                    Xem kết quả
                </Link>
                <Link
                    :href="route('quiz.statistics')"
                    class="px-6 py-3 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors text-center"
                >
                    Xem thống kê
                </Link>
                <Link
                    :href="route('dashboard')"
                    class="px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors text-center"
                >
                    Làm quiz mới
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps({
    attempt: Object,
    answers_by_type: Object,
});

const formatDate = date => {
    return new Date(date).toLocaleString('vi-VN');
};

const formatTime = seconds => {
    if (!seconds) return '0 phút';
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = seconds % 60;
    return `${minutes}p ${remainingSeconds}s`;
};

const formatAnswer = answer => {
    if (Array.isArray(answer)) {
        return answer.join(', ');
    }
    return answer || 'Không trả lời';
};

const formatCorrectAnswer = question => {
    const correctAnswer = JSON.parse(question.correct_answer);
    if (Array.isArray(correctAnswer.value)) {
        return correctAnswer.value.join(', ');
    }
    return correctAnswer.value;
};

const getQuestionTypeName = type => {
    const typeNames = {
        fill_sequence: 'Điền dãy số',
        multiple_choice: 'Trắc nghiệm',
        comparison: 'So sánh',
        sort_numbers: 'Sắp xếp số',
        calculation: 'Tính toán',
        fill_blank: 'Điền vào chỗ trống',
        word_problem: 'Bài toán có lời văn',
        matching: 'Ghép cặp',
        select_number: 'Chọn số',
        true_false: 'Đúng/Sai',
        interactive_coloring: 'Tô màu tương tác',
    };
    return typeNames[type] || type;
};
</script>

<style scoped>
.quiz-result-detailed {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem 0;
}
</style>
