<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung yêu cầu (ví dụ: Điền số còn thiếu vào dãy số...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <label class="block text-lg text-gray-700">Cấu hình dãy số</label>
        <button
          type="button"
          @click="addItem"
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
          <span>Thêm ô</span>
        </button>
      </div>

      <p class="text-sm text-gray-500 mb-4">
        Nhập giá trị cho các ô. Tích chọn "Chừa trống" để học sinh điền vào ô
        đó.
      </p>

      <div class="flex flex-wrap gap-4 items-end">
        <div
          v-for="(item, index) in sequence"
          :key="index"
          class="relative group flex flex-col items-center space-y-2"
        >
          <input
            type="text"
            v-model="item.value"
            class="w-20 text-center text-xl font-bold py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
            :class="
              item.isHidden
                ? 'border-dashed border-blue-400 bg-blue-50'
                : 'border-gray-300'
            "
            placeholder="Value"
          />

          <label class="flex items-center space-x-1 cursor-pointer text-xs">
            <input
              type="checkbox"
              v-model="item.isHidden"
              class="rounded text-blue-600"
            />
            <span>Chừa trống</span>
          </label>

          <button
            @click="removeItem(index)"
            class="absolute -top-3 -right-3 bg-red-500 text-white rounded-full p-1 shadow-md opacity-0 group-hover:opacity-100 transition-opacity"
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
const sequence = ref([
  { id: Date.now(), value: '1', isHidden: false },
  { id: Date.now() + 1, value: '2', isHidden: false },
  { id: Date.now() + 2, value: '3', isHidden: true },
]);

const addItem = () => {
  sequence.value.push({
    id: Date.now() + Math.random(),
    value: '',
    isHidden: false,
  });
};

const removeItem = index => {
  sequence.value.splice(index, 1);
};

onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text;
  }
  if (props.initialData?.question_data?.sequence) {
    sequence.value = props.initialData.question_data.sequence;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data?.sequence)
      sequence.value = newData.question_data.sequence;
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'fill_sequence',
        sequence: sequence.value,
      },
      correct_answer: {
        // Map of hidden indices to their values
        hidden_values: sequence.value
          .filter(item => item.isHidden)
          .map(item => item.value),
      },
    };
  },
});
</script>
