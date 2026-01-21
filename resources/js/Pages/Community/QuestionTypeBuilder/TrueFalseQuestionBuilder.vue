<template>
  <div>
    <!-- Question Text Editor -->
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi"
      >
        <template #toolbar-actions>
          <!-- Insert Image Button -->
          <button
            type="button"
            @click="showImageModal = true"
            class="px-3 py-1.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center space-x-2"
            title="Chèn ảnh"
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
                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
              />
            </svg>
            <span>Chèn ảnh</span>
          </button>
        </template>
      </RichTextEditor>
    </div>

    <!-- MediaFile Modals -->
    <MediaFile v-model:show="showImageModal" @select="handleImageSelection" />

    <!-- True/False Options -->
    <div class="mb-8">
      <div class="flex items-center justify-between mb-3">
        <label class="block text-lg text-gray-700">Đáp án</label>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <!-- True Option -->
        <div
          class="bg-white rounded-lg border border-gray-200 p-4 relative cursor-pointer hover:bg-gray-50 transition-colors"
          @click="selectAnswer('true')"
        >
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <div
                class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors"
                :class="
                  correctAnswer === 'true'
                    ? 'border-green-500 bg-green-500'
                    : 'border-gray-300'
                "
              >
                <svg
                  v-if="correctAnswer === 'true'"
                  class="w-4 h-4 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                  />
                </svg>
              </div>
              <span class="text-lg font-medium text-gray-700">True (Đúng)</span>
            </div>

            <div
              v-if="correctAnswer === 'true'"
              class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium"
            >
              Đáp án đúng
            </div>
          </div>
        </div>

        <!-- False Option -->
        <div
          class="bg-white rounded-lg border border-gray-200 p-4 relative cursor-pointer hover:bg-gray-50 transition-colors"
          @click="selectAnswer('false')"
        >
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-3">
              <div
                class="w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors"
                :class="
                  correctAnswer === 'false'
                    ? 'border-red-500 bg-red-500'
                    : 'border-gray-300'
                "
              >
                <svg
                  v-if="correctAnswer === 'false'"
                  class="w-4 h-4 text-white"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                  />
                </svg>
              </div>
              <span class="text-lg font-medium text-gray-700">False (Sai)</span>
            </div>

            <div
              v-if="correctAnswer === 'false'"
              class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium"
            >
              Đáp án đúng
            </div>
          </div>
        </div>
      </div>

      <!-- Warning if no answer selected -->
      <div
        v-if="!correctAnswer"
        class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm"
      >
        ⚠️ Vui lòng chọn đáp án đúng.
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';
import MediaFile from '@/Components/MediaFile.vue';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({
      question_data: {},
      correct_answer: {},
    }),
  },
});

// Internal state
const questionText = ref('');
const richTextEditorRef = ref(null);
const showImageModal = ref(false);
const correctAnswer = ref(null); // 'true' or 'false'

// Initialize from props
onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text || '';
  }

  if (props.initialData?.correct_answer?.answer) {
    correctAnswer.value = props.initialData.correct_answer.answer;
  } else if (props.initialData?.question_data?.correct_answer) {
    // Fallback for some old formats if any
    correctAnswer.value = props.initialData.question_data.correct_answer;
  }
});

// Watch for prop changes
watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text !== undefined) {
      questionText.value = newData.question_text || '';
    }
    if (newData?.correct_answer?.answer) {
      correctAnswer.value = newData.correct_answer.answer;
    }
  }
);

const selectAnswer = answer => {
  correctAnswer.value = answer;
};

// Handle Image Selection for Question Text
const handleImageSelection = images => {
  if (images && images.length > 0) {
    const imageUrl = images[0].original_url; // Adjust based on your Media model
    richTextEditorRef.value?.insertImage(imageUrl);
  }
};

// Expose data to parent
defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        // True/False doesn't really need extra question_data options since it's fixed
        type: 'true_false',
      },
      correct_answer: {
        answer: correctAnswer.value,
      },
    };
  },
});
</script>
