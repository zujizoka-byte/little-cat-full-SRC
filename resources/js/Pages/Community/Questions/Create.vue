<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Header -->
    <div class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
          <!-- Left side -->
          <div class="flex items-center space-x-4">
            <button
              @click="$router.back()"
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
            <QuestionType v-model="questionType" />
          </div>

          <!-- Right side -->
          <div class="flex items-center space-x-3">
            <select
              v-model="points"
              class="bg-gray-100 px-3 py-1 rounded-lg text-sm border-none outline-none"
            >
              <option value="1">✓ 1 point</option>
              <option value="2">✓ 2 points</option>
              <option value="3">✓ 3 points</option>
              <option value="5">✓ 5 points</option>
            </select>
            <select
              v-model="timeLimit"
              class="bg-gray-100 px-3 py-1 rounded-lg text-sm border-none outline-none"
            >
              <option value="1.5">🕒 1.5 minutes</option>
              <option value="2">🕒 2 minutes</option>
              <option value="3">🕒 3 minutes</option>
              <option value="5">🕒 5 minutes</option>
            </select>
            <button
              class="bg-gray-100 px-3 py-1 rounded-lg text-sm hover:bg-gray-200"
            >
              💬 Tag topics
            </button>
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
        <div class="mb-8">
          <RichTextEditor
            v-model="questionText"
            placeholder="Nội dung yêu cầu"
          />
        </div>

        <!-- Resource Data Question -->
        <ResourceDataQuestion />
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
import { ref } from 'vue';
import QuestionType from './QuestionType.vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import ResourceDataQuestion from './ResourceDataQuestion.vue';

// Reactive data
const questionType = ref('');
const points = ref(1);
const timeLimit = ref(1.5);
const questionText = ref('');
const orderType = ref('ascending');

const answerOptions = ref([
  { text: 'Same' },
  { text: '' },
  { text: '' },
  { text: '' },
  { text: '' },
]);

const saveQuestion = () => {
  // TODO: Implement save functionality
  console.log('Saving question:', {
    questionType: questionType.value,
    points: points.value,
    timeLimit: timeLimit.value,
    questionText: questionText.value,
    answerOptions: answerOptions.value,
    orderType: orderType.value,
  });
};
</script>

<style scoped></style>
