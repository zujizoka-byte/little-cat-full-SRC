<template>
  <div class="fill-blank-question">
    <p
      v-if="question.instruction"
      class="mt-5 mb-5 text-left text-2xl text-gray-700 bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400"
      v-html="question.instruction"
    ></p>
    <div class="text-left mb-8">
      <div class="text-3xl text-gray-800 mb-6 question-content">
        <span v-for="(part, index) in questionParts" :key="index">
          <span v-if="part.type === 'text'" v-html="part.content"></span>
          <input
            v-else-if="part.type === 'input'"
            v-model="userAnswers[part.index]"
            type="text"
            @input="handleInput(part.index)"
            class="fill-blank-input"
            placeholder="?"
          />
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [String, Number, Array, null],
});

const emit = defineEmits(['answer']);

// Khởi tạo userAnswers là array để lưu nhiều câu trả lời
const userAnswers = ref([]);

// Khởi tạo từ userAnswer hiện tại
if (props.userAnswer) {
  if (Array.isArray(props.userAnswer)) {
    userAnswers.value = [...props.userAnswer];
  } else {
    userAnswers.value = [props.userAnswer];
  }
} else {
  const optionsCount = props.question.options
    ? props.question.options.length
    : 0;
  userAnswers.value = new Array(optionsCount).fill('');
}

// Tạo questionParts với input fields thay thế cho ___
const questionParts = computed(() => {
  if (!props.question.question_text) return [];

  const text = props.question.question_text;
  const parts = [];
  let inputIndex = 0;

  // Tách text thành các phần
  const segments = text.split(/___/);

  for (let i = 0; i < segments.length; i++) {
    // Thêm phần text
    if (segments[i]) {
      parts.push({
        type: 'text',
        content: segments[i],
      });
    }

    // Thêm input field (trừ phần cuối nếu không có ___ ở cuối)
    if (i < segments.length - 1) {
      parts.push({
        type: 'input',
        index: inputIndex,
      });
      inputIndex++;
    }
  }

  return parts;
});

// Xử lý input cho từng chỗ trống
const handleInput = index => {
  // Đảm bảo userAnswers có đủ phần tử
  while (userAnswers.value.length <= index) {
    userAnswers.value.push('');
  }

  // Emit câu trả lời dưới dạng array
  emit('answer', props.question.id, userAnswers.value);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    if (newValue) {
      if (Array.isArray(newValue)) {
        userAnswers.value = [...newValue];
      } else {
        userAnswers.value = [newValue];
      }
    } else {
      userAnswers.value = [];
    }
  }
);
</script>

<style>
.fill-blank-question img {
  max-width: 500px !important;
  margin: auto;
}
</style>

<style scoped>
input[type='number']::-webkit-outer-spin-button,
input[type='number']::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type='number'] {
  -moz-appearance: textfield;
  appearance: textfield;
}

/* Container cho câu hỏi - đảm bảo tất cả elements đều inline */
.question-content {
  display: inline;
  line-height: 1.6;
  text-align: center;
}

.question-content * {
  display: inline !important;
  vertical-align: middle;
}

/* Style cho input trong fill blank */
.fill-blank-input {
  border: 1px solid #d1d5db;
  border-radius: 0px;
  padding: 2px 4px 2px 4px;
  font-size: 1.75rem;
  font-weight: bold;
  line-height: 1.2;
  background-color: white;
  transition: border-color 0.2s ease;
  min-width: 75px;
  max-width: 120px;
  width: auto;
  margin: 0 4px;
  min-height: 45px;
  text-align: center;
  vertical-align: middle;
  display: inline-block !important;
}

.fill-blank-input:focus {
  border-color: #3b82f6;
  outline: 2px solid rgba(59, 130, 246, 0.45);
  outline-offset: 0;
}

.fill-blank-input:hover {
  border-color: #9ca3af;
}
</style>
