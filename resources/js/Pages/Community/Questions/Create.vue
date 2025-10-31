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

    <!-- Editor Toolbar -->
    <div class="bg-white border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-4 py-3">
          <!-- Text formatting -->
          <div class="flex items-center space-x-2">
            <button class="p-2 hover:bg-gray-100 rounded" title="Bold">
              <span class="font-bold text-sm">A</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Italic">
              <span class="italic text-sm">B</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Underline">
              <span class="underline text-sm">I</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Strikethrough">
              <span class="line-through text-sm">U</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Subscript">
              <span class="text-sm">S</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Superscript">
              <span class="text-sm">X²</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Subscript">
              <span class="text-sm">X₁</span>
            </button>
            <button class="p-2 hover:bg-gray-100 rounded" title="Summation">
              <span class="text-sm">Σ</span>
            </button>
          </div>

          <!-- Equation -->
          <button
            class="bg-gray-100 px-3 py-1 rounded text-sm hover:bg-gray-200"
          >
            f(x) Insert equation
          </button>

          <!-- Answer explanation -->
          <div class="ml-auto">
            <button
              @click="showAnswerExplanation = !showAnswerExplanation"
              class="text-blue-600 hover:text-blue-700 text-sm font-medium"
            >
              Add answer explanation
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
      <div class="bg-blue-900 rounded-2xl p-8">
        <!-- Question Input -->
        <div class="mb-8">
          <div class="bg-white rounded-lg p-6 min-h-[200px] relative">
            <!-- Media buttons -->
            <div class="absolute top-4 right-4 flex space-x-2">
              <button class="p-2 hover:bg-gray-100 rounded">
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
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
              </button>
              <button class="p-2 hover:bg-gray-100 rounded">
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
                    d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"
                  />
                </svg>
              </button>
              <button class="p-2 hover:bg-gray-100 rounded">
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
                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"
                  />
                </svg>
              </button>
            </div>

            <textarea
              v-model="questionText"
              placeholder="Enter your question here..."
              class="w-full h-32 resize-none border-none outline-none text-lg"
            ></textarea>
          </div>
        </div>

        <!-- Answer Options -->
        <div class="mb-8">
          <div class="grid grid-cols-5 gap-4">
            <div
              v-for="(option, index) in answerOptions"
              :key="index"
              :class="getOptionColor(index)"
              class="rounded-lg p-4 relative min-h-[120px] flex flex-col"
            >
              <!-- Delete and Image buttons -->
              <div class="flex justify-between items-start mb-2">
                <button
                  @click="deleteOption(index)"
                  class="p-1 hover:bg-black hover:bg-opacity-10 rounded"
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
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                </button>
                <button class="p-1 hover:bg-black hover:bg-opacity-10 rounded">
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
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                </button>
              </div>

              <!-- Drag handle -->
              <div class="absolute top-2 right-2">
                <svg
                  class="w-4 h-4 cursor-move"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    d="M3 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm0 4a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z"
                  />
                </svg>
              </div>

              <!-- Text input -->
              <input
                v-model="option.text"
                :placeholder="index === 0 ? 'Same' : 'Type answer here'"
                class="flex-1 bg-transparent border-none outline-none text-center text-white placeholder-white placeholder-opacity-70"
              />

              <!-- Number -->
              <div class="mt-auto">
                <div
                  class="bg-black bg-opacity-20 rounded px-2 py-1 text-center text-sm font-medium text-white"
                >
                  {{ index + 1 }}
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Ordering Options -->
        <div class="flex space-x-4">
          <button
            @click="orderType = 'ascending'"
            :class="
              orderType === 'ascending'
                ? 'bg-blue-800 text-white'
                : 'bg-gray-700 text-gray-300'
            "
            class="px-6 py-3 rounded-lg font-medium transition-colors"
          >
            Ascending order
          </button>
          <button
            @click="orderType = 'descending'"
            :class="
              orderType === 'descending'
                ? 'bg-blue-800 text-white'
                : 'bg-gray-700 text-gray-300'
            "
            class="px-6 py-3 rounded-lg font-medium transition-colors"
          >
            Descending order
          </button>
        </div>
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

// Reactive data
const questionType = ref('reorder');
const points = ref(1);
const timeLimit = ref(1.5);
const questionText = ref('');
const orderType = ref('ascending');
const showAnswerExplanation = ref(false);

const answerOptions = ref([
  { text: 'Same' },
  { text: '' },
  { text: '' },
  { text: '' },
  { text: '' },
]);

// Methods
const getOptionColor = index => {
  const colors = [
    'bg-blue-500',
    'bg-teal-500',
    'bg-orange-500',
    'bg-pink-500',
    'bg-purple-500',
  ];
  return colors[index] || 'bg-gray-500';
};

const deleteOption = index => {
  if (answerOptions.value.length > 2) {
    answerOptions.value.splice(index, 1);
  }
};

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
