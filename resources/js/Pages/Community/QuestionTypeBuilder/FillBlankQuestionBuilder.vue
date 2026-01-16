<template>
  <div>
    <!-- Question Text Editor -->
    <div class="">
      <RichTextEditor v-model="questionTextWithBlanks">
        <template #toolbar-actions>
          <button
            type="button"
            @click="insertBlank"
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
                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
              />
            </svg>
            <span>Chèn chỗ trống (___)</span>
          </button>
        </template>
      </RichTextEditor>
    </div>

    <!-- Preview -->
    <p class="text-sm text-gray-600">
      Sử dụng <code class="bg-gray-100 px-2 py-1 rounded">___</code> (3 dấu gạch
      dưới) để đánh dấu chỗ trống cần điền
    </p>

    <div class="mb-6 mt-6">
      <label class="block text-lg text-gray-700 mb-3">Xem trước</label>
      <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
        <div class="text-gray-800 text-lg" v-html="previewText"></div>
      </div>
    </div>

    <!-- Answers Builder -->
    <div class="mb-8">
      <div class="flex items-center justify-between mb-3">
        <label class="block text-lg text-gray-700">
          Đáp án đúng cho từng chỗ trống
        </label>
        <span v-if="blankCount > 0" class="text-sm text-gray-500">
          {{ correctAnswers.length }}/{{ blankCount }} đáp án
        </span>
      </div>

      <div
        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4"
      >
        <div
          v-for="(answer, index) in correctAnswers"
          :key="answer.id"
          class="bg-white rounded-lg border border-gray-200 p-4 relative"
        >
          <!-- Answer Number Badge -->
          <div
            class="absolute top-0 left-0 bg-green-600 text-white px-3 py-1 rounded-br-lg rounded-tl-lg text-sm font-semibold shadow-md z-10"
          >
            #{{ index + 1 }}
          </div>

          <div class="pt-8">
            <label class="block text-sm font-medium text-gray-700 mb-1">
              Đáp án đúng <span class="text-red-500">*</span>
            </label>
            <input
              v-model="answer.value"
              type="text"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
              :placeholder="`Chỗ trống ${index + 1}`"
            />
          </div>
        </div>
      </div>

      <!-- Empty State -->
      <div
        v-if="blankCount === 0"
        class="text-center py-8 text-gray-500 bg-white rounded-lg border border-gray-200"
      >
        Chưa có chỗ trống nào. Hãy thêm
        <code class="bg-gray-100 px-2 py-1 rounded">___</code> vào nội dung câu
        hỏi.
      </div>

      <!-- Warning if answers don't match blanks -->
      <div
        v-if="blankCount > 0 && correctAnswers.length !== blankCount"
        class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg text-yellow-800 text-sm"
      >
        ⚠️ Số lượng đáp án ({{ correctAnswers.length }}) không khớp với số chỗ
        trống ({{ blankCount }}). Vui lòng kiểm tra lại.
      </div>

      <!-- Warning if some answers are empty -->
      <div
        v-if="blankCount > 0 && hasEmptyAnswers"
        class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg text-red-800 text-sm"
      >
        ⚠️ Một số đáp án đang trống. Vui lòng nhập đáp án cho tất cả các chỗ
        trống.
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, watch, onMounted, computed } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({
      question_data: {},
      correct_answer: {},
      question_text: '',
    }),
  },
});

// Internal state - question text with blanks
const questionTextWithBlanks = ref('');
const correctAnswers = ref([]);

// Track if component has been initialized
const isInitialized = ref(false);
const lastSerializedData = ref(null);

// Count blanks in question text
const blankCount = computed(() => {
  if (!questionTextWithBlanks.value) return 0;
  // Remove HTML tags to count ___ correctly
  const textContent = questionTextWithBlanks.value.replace(/<[^>]*>/g, '');
  const matches = textContent.match(/___/g);
  return matches ? matches.length : 0;
});

// Check if there are empty answers
const hasEmptyAnswers = computed(() => {
  return correctAnswers.value.some(
    answer => !answer.value || !answer.value.trim()
  );
});

// Generate unique answer ID
function generateAnswerId() {
  return `answer_${Date.now()}_${Math.random().toString(36).substr(2, 9)}`;
}

// Helper to serialize current data for comparison
const serializeForComparison = (questionText, questionData, correctAnswer) => {
  return JSON.stringify({
    question_text: questionText,
    question_data: questionData,
    correct_answer: correctAnswer,
  });
};

// Initialize from props (for edit mode)
onMounted(() => {
  // Get question_text from initialData
  questionTextWithBlanks.value = props.initialData?.question_text || '';

  if (props.initialData?.question_data) {
    const deserialized = deserializeData(
      props.initialData.question_data,
      props.initialData.correct_answer || {}
    );

    if (deserialized) {
      correctAnswers.value = deserialized.answers || [];
      syncAnswersWithBlanks(); // Sync with current blank count
      isInitialized.value = true;
      lastSerializedData.value = serializeForComparison(
        questionTextWithBlanks.value,
        props.initialData.question_data,
        props.initialData.correct_answer || {}
      );
    } else {
      // Initialize answers based on blank count
      syncAnswersWithBlanks();
    }
  } else {
    // Initialize answers based on blank count
    syncAnswersWithBlanks();
  }
});

// Watch for prop changes (when editing different questions)
watch(
  () => props.initialData,
  newData => {
    // Update question_text if available
    if (newData?.question_text !== undefined) {
      questionTextWithBlanks.value = newData.question_text || '';
    }

    if (!newData?.question_data) return;

    const currentSerialized = serializeForComparison(
      questionTextWithBlanks.value,
      newData.question_data,
      newData.correct_answer || {}
    );

    if (
      !isInitialized.value ||
      lastSerializedData.value !== currentSerialized
    ) {
      const deserialized = deserializeData(
        newData.question_data,
        newData.correct_answer || {}
      );

      if (deserialized) {
        correctAnswers.value = deserialized.answers || [];
        syncAnswersWithBlanks();
        lastSerializedData.value = currentSerialized;
        isInitialized.value = true;
      }
    }
  },
  { deep: true }
);

// Watch questionTextWithBlanks to sync answers
watch(
  () => questionTextWithBlanks.value,
  () => {
    syncAnswersWithBlanks();
  }
);

// Deserialize data from question_data and correct_answer
function deserializeData(questionData, correctAnswer) {
  try {
    // Extract answers from correct_answer
    let answers = [];
    if (correctAnswer) {
      let answerValues = [];

      if (Array.isArray(correctAnswer)) {
        answerValues = correctAnswer;
      } else if (typeof correctAnswer === 'object' && correctAnswer.value) {
        if (Array.isArray(correctAnswer.value)) {
          answerValues = correctAnswer.value;
        } else {
          answerValues = [correctAnswer.value];
        }
      } else if (typeof correctAnswer === 'string') {
        answerValues = [correctAnswer];
      }

      // Also check question_data for answers if available
      if (questionData.answers && Array.isArray(questionData.answers)) {
        answers = questionData.answers.map((ans, index) => ({
          id: ans.id || generateAnswerId(),
          value: ans.value || ans.content || answerValues[index] || '',
          order_index: ans.order_index ?? index,
        }));
      } else {
        // Create answers from correct_answer values
        answers = answerValues.map((value, index) => ({
          id: generateAnswerId(),
          value: value || '',
          order_index: index,
        }));
      }
    }

    return {
      answers,
    };
  } catch (error) {
    console.error('Error deserializing data:', error);
    return null;
  }
}

// Handle question text with blanks change (handled by v-model on RichTextEditor)

// Sync correct answers with blank count
const syncAnswersWithBlanks = () => {
  const currentCount = correctAnswers.value.length;
  const newCount = blankCount.value;

  if (newCount > currentCount) {
    // Add new answers
    for (let i = currentCount; i < newCount; i++) {
      correctAnswers.value.push({
        id: generateAnswerId(),
        value: '',
        order_index: i,
      });
    }
  } else if (newCount < currentCount) {
    // Remove excess answers
    correctAnswers.value = correctAnswers.value.slice(0, newCount);
  }
};

// Insert blank placeholder
const insertBlank = () => {
  // Find the RichTextEditor contenteditable div in this component
  const editor = document.querySelector('.rich-text-editor .editor-content');
  if (editor) {
    const selection = window.getSelection();
    const range = selection.rangeCount > 0 ? selection.getRangeAt(0) : null;

    if (
      range &&
      (range.commonAncestorContainer.nodeType === Node.TEXT_NODE ||
        range.commonAncestorContainer.parentElement === editor)
    ) {
      // Insert ___ at cursor position
      const textNode = document.createTextNode('___');
      range.deleteContents();
      range.insertNode(textNode);

      // Move cursor after ___
      range.setStartAfter(textNode);
      range.setEndAfter(textNode);
      selection.removeAllRanges();
      selection.addRange(range);

      // Update v-model directly from editor content
      questionTextWithBlanks.value = editor.innerHTML;

      // Trigger input event to ensure RichTextEditor updates
      editor.dispatchEvent(new Event('input', { bubbles: true }));
    } else {
      // Fallback: append to end
      const textNode = document.createTextNode('___');
      editor.appendChild(textNode);
      questionTextWithBlanks.value = editor.innerHTML;
      editor.dispatchEvent(new Event('input', { bubbles: true }));
    }

    editor.focus();
  } else {
    // Fallback: just append to text
    questionTextWithBlanks.value = (questionTextWithBlanks.value || '') + '___';
  }

  // Sync answers immediately
  syncAnswersWithBlanks();
};

// Watch blank count to auto-sync answers
watch(blankCount, (newCount, oldCount) => {
  if (newCount !== oldCount) {
    syncAnswersWithBlanks();
  }
});

// Preview text with numbered blanks
const previewText = computed(() => {
  if (!questionTextWithBlanks.value) return 'Chưa có nội dung câu hỏi';

  let text = questionTextWithBlanks.value;
  let blankIndex = 0;

  // Replace ___ with numbered placeholder (handle both plain text and HTML)
  text = text.replace(/___/g, () => {
    blankIndex++;
    return `<span class="inline-block mx-1 mt-3 px-3 py-1 bg-blue-100 border-2 border-blue-300 rounded text-blue-800 font-semibold text-sm">[${blankIndex}]</span>`;
  });

  return text;
});

// Expose method to get formatted data for submission
const getFormattedData = () => {
  // Filter out empty answers
  const validAnswers = correctAnswers.value
    .filter(ans => ans.value && ans.value.trim())
    .map((ans, index) => ({
      id: ans.id,
      value: ans.value.trim(),
      order_index: index,
    }));

  // Format question_data
  const questionData = {
    blanks_count: blankCount.value,
    answers: validAnswers,
  };

  // Format correct_answer
  const answerValues = validAnswers.map(ans => ans.value);
  const correctAnswer =
    answerValues.length > 0
      ? { value: answerValues.length === 1 ? answerValues[0] : answerValues }
      : null;

  return {
    question_data: questionData,
    correct_answer: correctAnswer,
    question_text: questionTextWithBlanks.value,
  };
};

defineExpose({
  getFormattedData,
});
</script>

<style scoped>
code {
  font-family: 'Courier New', monospace;
  font-size: 0.9em;
}
</style>
