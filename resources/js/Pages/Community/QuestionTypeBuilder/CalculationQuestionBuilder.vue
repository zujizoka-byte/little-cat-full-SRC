<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi..."
      />
    </div>

    <div class="mb-8 p-6 bg-blue-50 rounded-xl border border-blue-100">
      <h3 class="text-lg font-medium text-blue-900 mb-4">Cấu hình phép tính</h3>

      <div class="flex items-center space-x-4 mb-6">
        <div class="flex-1">
          <label class="block text-sm font-medium text-blue-700 mb-1"
            >Số trái</label
          >
          <input
            type="number"
            v-model="leftNumber"
            class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-blue-500"
            placeholder="Random 1-10 nếu để trống"
          />
        </div>

        <div class="w-24">
          <label class="block text-sm font-medium text-blue-700 mb-1"
            >Phép tính</label
          >
          <select
            v-model="operator"
            class="w-full px-3 py-2 border border-blue-200 rounded-lg focus:ring-blue-500"
          >
            <option value="">Random</option>
            <option value="+">Cộng (+)</option>
            <option value="-">Trừ (-)</option>
            <option value="×">Nhân (×)</option>
            <option value="÷">Chia (÷)</option>
          </select>
        </div>

        <div class="flex-1">
          <label class="block text-sm font-medium text-blue-700 mb-1"
            >Số phải</label
          >
          <input
            type="number"
            v-model="rightNumber"
            class="w-full px-4 py-2 border border-blue-200 rounded-lg focus:ring-blue-500"
            placeholder="Random 1-10 nếu để trống"
          />
        </div>
      </div>

      <div
        class="bg-white p-4 rounded-lg border border-blue-100 flex items-center justify-between"
      >
        <span class="text-gray-600">Kết quả dự kiến:</span>
        <span class="text-2xl font-bold text-blue-600">{{
          calculatedResult
        }}</span>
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
const leftNumber = ref('');
const rightNumber = ref('');
const operator = ref('');

const calculatedResult = computed(() => {
  const l = parseFloat(leftNumber.value);
  const r = parseFloat(rightNumber.value);

  if (isNaN(l) || isNaN(r)) return '---';

  switch (operator.value) {
    case '+':
      return l + r;
    case '-':
      return l - r;
    case '×':
      return l * r;
    case '÷':
      return r !== 0 ? Math.floor(l / r) : 'Error';
    default:
      return '---';
  }
});

onMounted(() => {
  if (props.initialData?.question_text)
    questionText.value = props.initialData.question_text;
  if (props.initialData?.question_data) {
    leftNumber.value = props.initialData.question_data.left_number ?? '';
    rightNumber.value = props.initialData.question_data.right_number ?? '';
    operator.value = props.initialData.question_data.operator ?? '';
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.question_data) {
      leftNumber.value = newData.question_data.left_number ?? '';
      rightNumber.value = newData.question_data.right_number ?? '';
      operator.value = newData.question_data.operator ?? '';
    }
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'calculation',
        left_number:
          leftNumber.value !== '' ? parseFloat(leftNumber.value) : null,
        right_number:
          rightNumber.value !== '' ? parseFloat(rightNumber.value) : null,
        operator: operator.value || null,
      },
      correct_answer: {
        value: calculatedResult.value,
      },
    };
  },
});
</script>
