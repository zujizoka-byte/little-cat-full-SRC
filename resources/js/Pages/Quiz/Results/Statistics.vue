<template>
    <div class="quiz-statistics">
        <div class="max-w-6xl mx-auto">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-4">
                    Thống kê học tập
                </h1>
                <p class="text-lg text-gray-600">
                    Theo dõi tiến độ và hiệu suất học tập của bạn
                </p>
            </div>

            <!-- Overall Statistics -->
            <div
                class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8"
            >
                <div
                    class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl p-6 text-white"
                >
                    <div class="text-3xl font-bold mb-2">
                        {{ overall.total_attempts }}
                    </div>
                    <div class="text-blue-100">Tổng số bài làm</div>
                </div>
                <div
                    class="bg-gradient-to-r from-green-500 to-green-600 rounded-xl p-6 text-white"
                >
                    <div class="text-3xl font-bold mb-2">
                        {{ overall.completed_attempts }}
                    </div>
                    <div class="text-green-100">Bài đã hoàn thành</div>
                </div>
                <div
                    class="bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl p-6 text-white"
                >
                    <div class="text-3xl font-bold mb-2">
                        {{ overall.average_score }}
                    </div>
                    <div class="text-purple-100">Điểm trung bình</div>
                </div>
                <div
                    class="bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl p-6 text-white"
                >
                    <div class="text-3xl font-bold mb-2">
                        {{ overall.completion_rate }}%
                    </div>
                    <div class="text-yellow-100">Tỷ lệ hoàn thành</div>
                </div>
            </div>

            <!-- Performance by Question Type -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Hiệu suất theo loại câu hỏi
                </h2>

                <div
                    v-if="Object.keys(question_type_stats).length === 0"
                    class="text-center text-gray-500 py-8"
                >
                    Chưa có dữ liệu thống kê
                </div>

                <div
                    v-else
                    class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4"
                >
                    <div
                        v-for="(stats, type) in question_type_stats"
                        :key="type"
                        class="border rounded-lg p-4"
                    >
                        <div class="text-lg font-semibold text-gray-800 mb-2">
                            {{ getQuestionTypeName(type) }}
                        </div>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span>Đã làm:</span>
                                <span class="font-semibold"
                                    >{{ stats.total }} câu</span
                                >
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Đúng:</span>
                                <span class="font-semibold text-green-600"
                                    >{{ stats.correct }} câu</span
                                >
                            </div>
                            <div class="flex justify-between text-sm">
                                <span>Độ chính xác:</span>
                                <span class="font-semibold text-blue-600"
                                    >{{ stats.accuracy }}%</span
                                >
                            </div>
                            <div
                                class="w-full bg-gray-200 rounded-full h-2 mt-2"
                            >
                                <div
                                    class="bg-blue-600 h-2 rounded-full transition-all duration-300"
                                    :style="{ width: stats.accuracy + '%' }"
                                ></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Attempts -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Bài làm gần đây
                </h2>

                <div
                    v-if="recent_attempts.length === 0"
                    class="text-center text-gray-500 py-8"
                >
                    Chưa có bài làm nào
                </div>

                <div v-else class="space-y-4">
                    <div
                        v-for="attempt in recent_attempts"
                        :key="attempt.id"
                        class="flex items-center justify-between p-4 border rounded-lg hover:bg-gray-50 transition-colors"
                    >
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">
                                {{ attempt.quiz.title }}
                            </div>
                            <div class="text-sm text-gray-600">
                                {{ attempt.quiz.description }}
                            </div>
                            <div class="text-xs text-gray-500 mt-1">
                                {{ formatDate(attempt.completed_at) }}
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            <div class="text-center">
                                <div class="text-lg font-bold text-blue-600">
                                    {{ attempt.score }}
                                </div>
                                <div class="text-xs text-gray-500">điểm</div>
                            </div>
                            <div class="text-center">
                                <div
                                    class="text-sm font-semibold text-gray-700"
                                >
                                    {{ formatTime(attempt.time_taken) }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    thời gian
                                </div>
                            </div>
                            <Link
                                :href="route('quiz.results.show', attempt.id)"
                                class="px-3 py-1 bg-blue-100 text-blue-700 rounded hover:bg-blue-200 transition-colors text-sm"
                            >
                                Xem
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Progress -->
            <div class="bg-white rounded-xl shadow-sm p-6 mb-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6">
                    Tiến độ theo tuần
                </h2>

                <div
                    v-if="weekly_progress.length === 0"
                    class="text-center text-gray-500 py-8"
                >
                    Chưa có dữ liệu tiến độ
                </div>

                <div v-else class="space-y-4">
                    <div
                        v-for="week in weekly_progress"
                        :key="week.quiz_id"
                        class="flex items-center justify-between p-4 border rounded-lg"
                    >
                        <div class="flex-1">
                            <div class="font-semibold text-gray-800">
                                {{ week.quiz.title }}
                            </div>
                        </div>
                        <div class="flex items-center space-x-6">
                            <div class="text-center">
                                <div class="text-lg font-bold text-green-600">
                                    {{ week.avg_score }}
                                </div>
                                <div class="text-xs text-gray-500">điểm TB</div>
                            </div>
                            <div class="text-center">
                                <div class="text-lg font-bold text-blue-600">
                                    {{ week.attempts }}
                                </div>
                                <div class="text-xs text-gray-500">lần làm</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="text-center">
                <Link
                    :href="route('quiz.results.index')"
                    class="inline-block px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors mr-4"
                >
                    Xem lịch sử
                </Link>
                <Link
                    :href="route('dashboard')"
                    class="inline-block px-6 py-3 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors"
                >
                    Về trang chủ
                </Link>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps({
    overall: Object,
    recent_attempts: Array,
    question_type_stats: Object,
    weekly_progress: Array,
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
.quiz-statistics {
    min-height: 100vh;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    padding: 2rem 0;
}
</style>
