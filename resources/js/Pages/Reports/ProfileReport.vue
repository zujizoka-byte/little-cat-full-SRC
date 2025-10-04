<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <Breadcrumb />

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
      <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
        <Sidebar />

        <!-- Main Content Area -->
        <div class="flex-1">
          <!-- Page Header -->
          <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6 mb-6">
            <div
              class="flex flex-col sm:flex-row sm:items-center sm:justify-between"
            >
              <div>
                <h1 class="text-xl sm:text-xl font-bold text-gray-900">
                  Báo cáo kết quả học tập
                </h1>
                <p class="text-sm text-gray-600 mt-1">
                  Xem chi tiết về hoạt động học tập của bạn
                </p>
              </div>

              <!-- Time Period Filter -->
              <div class="mt-4 sm:mt-0">
                <select
                  v-model="selectedPeriod"
                  @change="updateCharts"
                  class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                  <option value="daily">Theo ngày</option>
                  <option value="monthly">Theo tháng</option>
                  <option value="yearly">Theo năm</option>
                </select>
              </div>
            </div>
          </div>

          <!-- Statistics Cards -->
          <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6"
          >
            <!-- Total Attempts -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-blue-600"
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
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">
                    Tổng số lần thi
                  </p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.total_attempts }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Total Quizzes -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-green-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">
                    Tổng số đề thi
                  </p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.total_quizzes }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Total Points -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-yellow-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-yellow-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Tổng điểm</p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.total_points }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Average Score -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-purple-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">
                    Điểm trung bình
                  </p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.average_score }}%
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Additional Statistics -->
          <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-6"
          >
            <!-- Perfect Scores -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-red-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-red-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">
                    Điểm tuyệt đối
                  </p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.perfect_scores }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Total Downloads -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-indigo-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-indigo-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Tải tài liệu</p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.total_downloads }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Wrong Answers -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-orange-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-orange-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">
                    Câu trả lời sai
                  </p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.wrong_answers }}
                  </p>
                </div>
              </div>
            </div>

            <!-- Current Stars -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <div class="flex items-center">
                <div class="p-3 bg-pink-100 rounded-lg">
                  <svg
                    class="w-6 h-6 text-pink-600"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                    />
                  </svg>
                </div>
                <div class="ml-4">
                  <p class="text-sm font-medium text-gray-600">Sao hiện tại</p>
                  <p class="text-2xl font-bold text-gray-900">
                    {{ statistics.current_stars }}
                  </p>
                </div>
              </div>
            </div>
          </div>

          <!-- Charts Section -->
          <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- Quiz Attempts Chart -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">
                Số lần thi theo thời gian
              </h3>
              <div class="h-64">
                <canvas ref="attemptsChart"></canvas>
              </div>
            </div>

            <!-- Score Progress Chart -->
            <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
              <h3 class="text-lg font-semibold text-gray-900 mb-4">
                Điểm số theo thời gian
              </h3>
              <div class="h-64">
                <canvas ref="scoresChart"></canvas>
              </div>
            </div>
          </div>

          <!-- Recent Activity -->
          <div class="bg-white rounded-xl shadow-lg p-4 sm:p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">
              Hoạt động gần đây
            </h3>
            <div class="space-y-4">
              <div
                v-for="(activity, index) in recentActivity"
                :key="index"
                class="flex items-center p-3 bg-gray-50 rounded-lg"
              >
                <div class="flex-shrink-0">
                  <div
                    :class="[
                      'w-10 h-10 rounded-full flex items-center justify-center',
                      activity.type === 'quiz_completed'
                        ? 'bg-green-100'
                        : 'bg-blue-100',
                    ]"
                  >
                    <svg
                      v-if="activity.type === 'quiz_completed'"
                      class="w-5 h-5 text-green-600"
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
                    <svg
                      v-else
                      class="w-5 h-5 text-blue-600"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                      />
                    </svg>
                  </div>
                </div>
                <div class="ml-4 flex-1">
                  <p class="text-sm font-medium text-gray-900">
                    {{ activity.title }}
                  </p>
                  <p class="text-sm text-gray-500">
                    {{ formatDate(activity.date) }} lúc {{ activity.time }}
                    <span
                      v-if="activity.score"
                      class="ml-2 text-green-600 font-medium"
                    >
                      - {{ activity.score }} điểm
                    </span>
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, nextTick } from 'vue';
import { Chart, registerables } from 'chart.js';
import Header from '@/Components/Layouts/Header.vue';
import Breadcrumb from '@/Components/Profiles/Breadcrumb.vue';
import Sidebar from '@/Components/Profiles/Sidebar.vue';

// Register Chart.js components
Chart.register(...registerables);

const props = defineProps({
  statistics: Object,
  chartData: Object,
  recentActivity: Array,
});

const selectedPeriod = ref('daily');
const attemptsChart = ref(null);
const scoresChart = ref(null);

let attemptsChartInstance = null;
let scoresChartInstance = null;

// Format date for display
const formatDate = dateString => {
  const date = new Date(dateString);
  return date.toLocaleDateString('vi-VN');
};

// Update charts when period changes
const updateCharts = () => {
  if (attemptsChartInstance && scoresChartInstance) {
    const data = props.chartData[selectedPeriod.value];

    // Update attempts chart
    attemptsChartInstance.data.labels = data.labels;
    attemptsChartInstance.data.datasets[0].data = data.attempts;
    attemptsChartInstance.update();

    // Update scores chart
    scoresChartInstance.data.labels = data.labels;
    scoresChartInstance.data.datasets[0].data = data.scores;
    scoresChartInstance.update();
  }
};

// Initialize charts
const initializeCharts = () => {
  const data = props.chartData[selectedPeriod.value];

  // Attempts Chart
  const attemptsCtx = attemptsChart.value.getContext('2d');
  attemptsChartInstance = new Chart(attemptsCtx, {
    type: 'bar',
    data: {
      labels: data.labels,
      datasets: [
        {
          label: 'Số lần thi',
          data: data.attempts,
          backgroundColor: 'rgba(59, 130, 246, 0.5)',
          borderColor: 'rgba(59, 130, 246, 1)',
          borderWidth: 1,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
        },
      },
    },
  });

  // Scores Chart
  const scoresCtx = scoresChart.value.getContext('2d');
  scoresChartInstance = new Chart(scoresCtx, {
    type: 'line',
    data: {
      labels: data.labels,
      datasets: [
        {
          label: 'Điểm số',
          data: data.scores,
          borderColor: 'rgba(34, 197, 94, 1)',
          backgroundColor: 'rgba(34, 197, 94, 0.1)',
          borderWidth: 2,
          fill: true,
          tension: 0.4,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true,
          max: 100,
        },
      },
    },
  });
};

onMounted(() => {
  nextTick(() => {
    initializeCharts();
  });
});
</script>
