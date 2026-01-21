<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung yêu cầu (ví dụ: Sắp xếp các số theo thứ tự tăng dần...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <label class="block text-lg text-gray-700">Các số cần sắp xếp</label>
        <div class="flex space-x-2">
          <select
            v-model="sortOrder"
            class="px-3 py-2 border border-gray-300 rounded-lg text-sm bg-white"
          >
            <option value="asc">Tăng dần (Bé -> Lớn)</option>
            <option value="desc">Giảm dần (Lớn -> Bé)</option>
          </select>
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
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
        <div
          v-for="(number, index) in numbers"
          :key="index"
          class="relative group"
        >
          <input
            type="number"
            v-model="number.value"
            class="w-full text-center text-xl font-bold py-4 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            placeholder="0"
          />
          <button
            @click="removeNumber(index)"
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
const sortOrder = ref('asc');
const numbers = ref([{ id: Date.now(), value: '' }]);

const addNumber = () => {
  numbers.value.push({ id: Date.now() + Math.random(), value: '' });
};

const removeNumber = index => {
  numbers.value.splice(index, 1);
};

onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text;
  }
  if (props.initialData?.question_data) {
    sortOrder.value = props.initialData.question_data.sort_order || 'asc';
    numbers.value = props.initialData.question_data.numbers || [];
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data) {
      sortOrder.value = newData.question_data.sort_order || 'asc';
      numbers.value = newData.question_data.numbers || [];
    }
  }
);

defineExpose({
  getFormattedData: () => {
    // Automatically calculate correct answer based on values and order
    const values = numbers.value
      .map(n => parseFloat(n.value))
      .filter(n => !isNaN(n));
    const sorted = [...values].sort((a, b) =>
      sortOrder.value === 'asc' ? a - b : b - a
    );

    return {
      question_text: questionText.value,
      question_data: {
        type: 'sort_numbers',
        sort_order: sortOrder.value,
        numbers: numbers.value,
      },
      correct_answer: {
        sorted_sequence: sorted,
      },
    };
  },
});
</script>
