<template>
  <div>
    <!-- Question Text Editor -->
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi (ví dụ: Chọn số lớn nhất, Chọn số lẻ...)"
      />
    </div>

    <!-- Number Selection Builder -->
    <div class="mb-8">
      <div class="flex items-center justify-between mb-3">
        <label class="block text-lg text-gray-700">Danh sách số</label>
        <button
          type="button"
          @click="addNumber"
          class="px-4 py-2 bg-blue-500 text-white text-sm rounded-lg hover:bg-blue-600 transition-colors flex items-center space-x-2"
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
          <span>Thêm số</span>
        </button>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div
          v-for="(item, index) in options"
          :key="index"
          class="relative group"
        >
          <input
            type="number"
            v-model="item.value"
            class="w-full text-center text-xl font-bold py-4 rounded-lg border-2 focus:ring-2 focus:ring-blue-500 transition-all"
            :class="
              isCorrect(item.id)
                ? 'border-green-500 bg-green-50 text-green-700'
                : 'border-gray-200 text-gray-700'
            "
            placeholder="0"
          />

          <!-- Delete button -->
          <button
            @click="removeOption(index)"
            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow-md opacity-0 group-hover:opacity-100 transition-opacity"
          >
            <svg
              class="w-3 h-3"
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
          </button>

          <!-- Correct toggle -->
          <div class="mt-2 flex justify-center">
            <label class="flex items-center space-x-2 cursor-pointer">
              <input
                type="checkbox"
                :checked="isCorrect(item.id)"
                @change="toggleCorrect(item.id)"
                class="rounded text-green-600 focus:ring-green-500"
              />
              <span class="text-xs text-gray-500">Đúng</span>
            </label>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted, watch } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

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
const options = ref([
  { id: 1, value: '' },
  { id: 2, value: '' },
  { id: 3, value: '' },
  { id: 4, value: '' },
]);
const correctAnswerIds = ref([]); // Store IDs directly in an array for simple lookup

// Helpers
const generateId = () => Date.now() + Math.random();
const isCorrect = id => correctAnswerIds.value.includes(id);

const toggleCorrect = id => {
  if (isCorrect(id)) {
    correctAnswerIds.value = correctAnswerIds.value.filter(
      itemId => itemId !== id
    );
  } else {
    correctAnswerIds.value.push(id);
  }
};

const addNumber = () => {
  options.value.push({
    id: generateId(),
    value: '',
  });
};

const removeOption = index => {
  const id = options.value[index].id;
  options.value.splice(index, 1);
  // Remove from correct answers if present
  correctAnswerIds.value = correctAnswerIds.value.filter(
    itemId => itemId !== id
  );
};

// Data Management
onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text;
  }

  if (props.initialData?.question_data?.options) {
    options.value = props.initialData.question_data.options;
  }

  if (props.initialData?.correct_answer?.correct_ids) {
    correctAnswerIds.value = props.initialData.correct_answer.correct_ids;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data?.options)
      options.value = newData.question_data.options;
    if (newData?.correct_answer?.correct_ids)
      correctAnswerIds.value = newData.correct_answer.correct_ids;
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'select_number',
        options: options.value,
      },
      correct_answer: {
        correct_ids: correctAnswerIds.value,
        correct_values: options.value
          .filter(o => correctAnswerIds.value.includes(o.id))
          .map(o => o.value),
      },
    };
  },
});
</script>
