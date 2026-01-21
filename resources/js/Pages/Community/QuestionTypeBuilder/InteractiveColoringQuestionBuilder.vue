<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi (ví dụ: Tô màu số 1 màu đỏ, số 2 màu xanh...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-4">
        <label class="block text-lg text-gray-700">Cấu hình tô màu</label>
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
          <span>Thêm vùng tô</span>
        </button>
      </div>

      <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
        <div
          v-for="(item, index) in items"
          :key="index"
          class="relative group border rounded-lg p-3 bg-gray-50"
        >
          <label class="block text-xs font-semibold text-gray-500 mb-1"
            >Nội dung (Text/Số)</label
          >
          <input
            v-model="item.text"
            class="w-full px-2 py-1 mb-2 border rounded"
            placeholder="VD: 1, A, Hình tròn..."
          />

          <label class="block text-xs font-semibold text-gray-500 mb-1"
            >Màu đúng</label
          >
          <div class="flex items-center space-x-2">
            <input
              type="color"
              v-model="item.correct_color_value"
              class="h-8 w-8 p-0 border-0 rounded cursor-pointer"
            />
            <input
              v-model="item.correct_color_name"
              class="flex-1 px-2 py-1 border rounded text-xs"
              placeholder="Tên màu (Đỏ...)"
            />
          </div>

          <button
            @click="removeItem(index)"
            class="absolute -top-2 -right-2 bg-red-500 text-white rounded-full p-1 shadow opacity-0 group-hover:opacity-100 transition-opacity"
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

      <div class="p-4 bg-gray-50 border rounded-lg">
        <h4 class="font-medium text-gray-700 mb-3">
          Bảng màu cho phép (Học sinh sẽ chọn từ đây)
        </h4>
        <div class="flex flex-wrap gap-3">
          <div
            v-for="(color, idx) in palette"
            :key="idx"
            class="flex flex-col items-center"
          >
            <input
              type="color"
              v-model="color.value"
              class="w-10 h-10 p-0 border-0 rounded-full cursor-pointer shadow-sm"
            />
            <input
              v-model="color.name"
              class="w-20 mt-1 text-xs text-center border-none bg-transparent focus:bg-white focus:ring-0"
              placeholder="Tên màu"
            />
          </div>
          <button
            @click="addColorToPalette"
            class="w-10 h-10 rounded-full border-2 border-dashed border-gray-300 flex items-center justify-center text-gray-400 hover:border-blue-400 hover:text-blue-500"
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
                d="M12 6v6m0 0v6m0-6h6m-6 0H6"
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
    default: () => ({}),
  },
});

const questionText = ref('');
const items = ref([
  { text: '1', correct_color_name: 'Đỏ', correct_color_value: '#ef4444' },
]);
const palette = ref([
  { name: 'Đỏ', value: '#ef4444' },
  { name: 'Xanh lá', value: '#22c55e' },
  { name: 'Xanh dương', value: '#3b82f6' },
  { name: 'Vàng', value: '#eab308' },
]);

const addItem = () => {
  items.value.push({
    text: '',
    correct_color_name: '',
    correct_color_value: '#000000',
  });
};

const removeItem = index => {
  items.value.splice(index, 1);
};

const addColorToPalette = () => {
  palette.value.push({ name: 'Mới', value: '#000000' });
};

onMounted(() => {
  if (props.initialData?.question_text)
    questionText.value = props.initialData.question_text;
  if (props.initialData?.question_data) {
    if (props.initialData.question_data.items)
      items.value = props.initialData.question_data.items;
    if (props.initialData.question_data.colors)
      palette.value = props.initialData.question_data.colors;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data) {
      if (newData.question_data.items)
        items.value = newData.question_data.items;
      if (newData.question_data.colors)
        palette.value = newData.question_data.colors;
    }
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'interactive_coloring',
        instruction: questionText.value, // Usually instruction is same as question text here
        items: items.value.map(i => ({ text: i.text, color: null })), // Initial state for learner
        colors: palette.value,
      },
      correct_answer: {
        // Map item text/index to correct color
        items: items.value.map(i => ({
          text: i.text,
          correct_color: i.correct_color_value,
        })),
      },
    };
  },
});
</script>
