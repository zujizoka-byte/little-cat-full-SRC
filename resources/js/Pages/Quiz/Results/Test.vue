<template>
  <div class="min-h-screen bg-gradient-to-br from-blue-100 to-purple-100">
    <div class="max-w-4xl mx-auto p-8">
      <h1 class="text-4xl font-bold text-center mb-8">🧮 Math Quiz Fun - Test Page</h1>

      <div class="bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-semibold mb-4">Quiz Results Test</h2>

        <div class="mb-4">
          <p><strong>Attempts count:</strong> {{ attempts ? attempts.length : 'undefined' }}</p>
          <p><strong>Auth user:</strong> {{ auth?.user?.name || 'undefined' }}</p>
        </div>

        <div v-if="attempts && attempts.length > 0" class="space-y-4">
          <h3 class="text-lg font-semibold">Attempts:</h3>
          <div v-for="attempt in attempts" :key="attempt.id" class="border p-4 rounded">
            <p><strong>ID:</strong> {{ attempt.id }}</p>
            <p><strong>Quiz:</strong> {{ attempt.quiz?.title || 'Unknown' }}</p>
            <p><strong>Score:</strong> {{ attempt.score }}/{{ attempt.total_questions }}</p>
            <p><strong>Completed:</strong> {{ attempt.completed_at }}</p>
            <a :href="`/quiz-results/${attempt.id}`" class="text-blue-600 hover:underline">
              View Details
            </a>
          </div>
        </div>

        <div v-else class="text-center py-8">
          <p class="text-gray-600">No attempts found</p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  attempts: Array,
  auth: Object,
})
</script>
