<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi (sẽ tự động thêm 'So sánh X và Y' nếu không nhập)..."
      />
    </div>

    <div class="mb-8 p-6 bg-purple-50 rounded-xl border border-purple-100">
      <h3 class="text-lg font-medium text-purple-900 mb-4">Cấu hình so sánh</h3>

      <div class="flex items-center gap-6 mb-6">
        <div class="flex-1">
          <label class="block text-sm font-medium text-purple-700 mb-1"
            >Số thứ nhất (X)</label
          >
          <input
            type="number"
            v-model="leftNumber"
            class="w-full px-4 py-2 text-center text-xl font-bold border border-purple-200 rounded-lg focus:ring-purple-500 text-blue-600"
            placeholder="10"
          />
        </div>

        <div class="flex items-center justify-center">
          <div
            class="w-12 h-12 rounded-full bg-white border-2 border-purple-300 flex items-center justify-center font-bold text-xl text-purple-600 shadow-sm"
          >
            {{ correctOperator }}
          </div>
        </div>

        <div class="flex-1">
          <label class="block text-sm font-medium text-purple-700 mb-1"
            >Số thứ hai (Y)</label
          >
          <input
            type="number"
            v-model="rightNumber"
            class="w-full px-4 py-2 text-center text-xl font-bold border border-purple-200 rounded-lg focus:ring-purple-500 text-green-600"
            placeholder="20"
          />
        </div>
      </div>

      <div
        class="flex items-center space-x-2 text-sm text-gray-500 bg-white p-3 rounded border border-purple-100"
      >
        <svg
          class="w-5 h-5 text-purple-500"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          />
        </svg>
        <span
          >Hệ thống sẽ tự động tạo tiêu đề "So sánh {{ leftNumber || 'X' }} và
          {{ rightNumber || 'Y' }}" nếu bạn chưa nhập tiêu đề.</span
        >
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({}),
  },
});

const questionText = ref('');
const leftNumber = ref(10);
const rightNumber = ref(5);

const correctOperator = computed(() => {
  if (leftNumber.value === '' || rightNumber.value === '') return '?';
  const l = parseFloat(leftNumber.value);
  const r = parseFloat(rightNumber.value);
  if (l > r) return '>';
  if (l < r) return '<';
  return '=';
});

onMounted(() => {
  if (props.initialData?.question_text)
    questionText.value = props.initialData.question_text;

  // Extract numbers from text if not in data, or use defaults
  if (props.initialData?.question_text) {
    const match = props.initialData.question_text.match(
      /So sánh (\d+) và (\d+)/
    );
    if (match) {
      leftNumber.value = parseFloat(match[1]);
      rightNumber.value = parseFloat(match[2]);
    }
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) {
      questionText.value = newData.question_text;
      const match = newData.question_text.match(/So sánh (\d+) và (\d+)/);
      if (match) {
        leftNumber.value = parseFloat(match[1]);
        rightNumber.value = parseFloat(match[2]);
      }
    }
  }
);

defineExpose({
  getFormattedData: () => {
    // Determine title
    let title = questionText.value;
    if (
      !title ||
      (!title.includes(leftNumber.value) && !title.includes(rightNumber.value))
    ) {
      title = `So sánh ${leftNumber.value} và ${rightNumber.value}`;
    }

    return {
      question_text: title,
      question_data: {
        type: 'comparison',
        // ComparisonQuestion component seems to extract numbers from title,
        // but we should probably store them too if the component changes later
        left_number: leftNumber.value,
        right_number: rightNumber.value,
      },
      correct_answer: {
        operator: correctOperator.value,
      },
      // Provide standard options for the component
      options: [
        {
          content: '>',
          is_correct: correctOperator.value === '>',
          order_index: 0,
        },
        {
          content: '<',
          is_correct: correctOperator.value === '<',
          order_index: 1,
        },
        {
          content: '=',
          is_correct: correctOperator.value === '=',
          order_index: 2,
        },
      ],
    };
  },
});
</script>
