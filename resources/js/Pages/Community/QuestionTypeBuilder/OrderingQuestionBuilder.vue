<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi (ví dụ: Sắp xếp các từ thành câu hoàn chỉnh...)"
      />
    </div>

    <div class="mb-8">
      <div class="flex items-center justify-between mb-3">
        <label class="block text-lg text-gray-700"
          >Các phần tử cần sắp xếp</label
        >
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
          <span>Thêm phần tử</span>
        </button>
      </div>

      <p class="text-sm text-gray-500 mb-4">
        Nhập các phần tử theo đúng thứ tự. Học sinh sẽ thấy chúng bị xáo trộn.
      </p>

      <div class="space-y-3">
        <div
          v-for="(item, index) in items"
          :key="index"
          class="flex items-center space-x-3"
        >
          <div class="bg-gray-100 p-2 rounded cursor-move">
            <svg
              class="w-5 h-5 text-gray-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
          </div>
          <div class="flex-1">
            <input
              type="text"
              v-model="item.content"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
              placeholder="Nội dung..."
            />
          </div>
          <button
            @click="removeItem(index)"
            class="p-2 text-red-500 hover:bg-red-50 rounded-lg transition-colors"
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
                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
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
const items = ref([{ id: Date.now(), content: '' }]);

const addItem = () => {
  items.value.push({ id: Date.now() + Math.random(), content: '' });
};

const removeItem = index => {
  items.value.splice(index, 1);
};

onMounted(() => {
  if (props.initialData?.question_text) {
    questionText.value = props.initialData.question_text;
  }
  if (props.initialData?.question_data?.items) {
    items.value = props.initialData.question_data.items;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data?.items)
      items.value = newData.question_data.items;
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'ordering',
        items: items.value,
      },
      correct_answer: {
        ordered_items: items.value.map(i => i.content), // Store correct order
      },
    };
  },
});
</script>
