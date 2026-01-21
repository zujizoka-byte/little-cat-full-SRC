<template>
  <div>
    <!-- Question Text Editor -->
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung bài toán đố..."
      >
        <template #toolbar-actions>
          <button
            type="button"
            @click="showImageModal = true"
            class="px-3 py-1.5 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center space-x-2"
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

    <MediaFile v-model:show="showImageModal" @select="handleImageSelection" />

    <!-- Answer Configuration -->
    <div class="mb-8 p-4 bg-gray-50 rounded-lg border border-gray-200">
      <h3 class="text-lg font-medium text-gray-800 mb-4">
        Cấu hình câu trả lời
      </h3>

      <div class="space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >Loại câu trả lời</label
          >
          <div class="flex space-x-4">
            <label class="flex items-center space-x-2 cursor-pointer">
              <input
                type="radio"
                v-model="answerType"
                value="exact"
                class="text-blue-600 focus:ring-blue-500"
              />
              <span>Chính xác (Khớp hoàn toàn)</span>
            </label>
            <label class="flex items-center space-x-2 cursor-pointer">
              <input
                type="radio"
                v-model="answerType"
                value="numeric"
                class="text-blue-600 focus:ring-blue-500"
              />
              <span>Số học (Chấp nhận sai số nhỏ)</span>
            </label>
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1">
            Đáp án đúng
            <span class="text-xs text-gray-500 font-normal"
              >(Có thể nhập nhiều phương án, cách nhau bởi dấu `|`)</span
            >
          </label>
          <input
            type="text"
            v-model="correctAnswers"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Ví dụ: 10 | mười | ten"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-1"
            >Giải thích (Optional)</label
          >
          <textarea
            v-model="explanation"
            rows="3"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="Giải thích cách làm..."
          ></textarea>
        </div>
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

const questionText = ref('');
const richTextEditorRef = ref(null);
const showImageModal = ref(false);
const answerType = ref('exact');
const correctAnswers = ref('');
const explanation = ref('');

// Initialize
onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text || '';
  }

  if (props.initialData?.question_data) {
    answerType.value = props.initialData.question_data.answer_type || 'exact';
    explanation.value = props.initialData.question_data.explanation || '';
  }

  if (props.initialData?.correct_answer?.answers) {
    correctAnswers.value = Array.isArray(
      props.initialData.correct_answer.answers
    )
      ? props.initialData.correct_answer.answers.join(' | ')
      : props.initialData.correct_answer.answers;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text !== undefined)
      questionText.value = newData.question_text;
  }
);

const handleImageSelection = images => {
  if (images && images.length > 0) {
    richTextEditorRef.value?.insertImage(images[0].original_url);
  }
};

defineExpose({
  getFormattedData: () => {
    // Split answers by pipe and trim
    const answersList = correctAnswers.value
      .split('|')
      .map(s => s.trim())
      .filter(Boolean);

    return {
      question_text: questionText.value,
      question_data: {
        type: 'word_problem',
        answer_type: answerType.value,
        explanation: explanation.value,
      },
      correct_answer: {
        answers: answersList,
      },
    };
  },
});
</script>
