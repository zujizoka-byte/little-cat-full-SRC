<template>
  <div class="calculation-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Math Expression Display -->
      <div class="bg-blue-50 rounded-xl p-8 mb-6">
        <div class="text-4xl text-blue-700 mb-4">
          {{ leftNumber }} {{ operator }} {{ rightNumber }} = ?
        </div>

        <!-- Answer Input -->
        <div class="flex justify-center">
          <input
            v-model="userAnswer"
            type="number"
            class="w-24 h-16 text-center text-3xl border-2 border-blue-300 rounded-lg focus:border-blue-500 focus:outline-none"
            placeholder="?"
            @input="handleInput"
          />
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="userAnswer !== null && userAnswer !== ''" class="mt-6">
        <div class="text-lg text-gray-700">
          Câu trả lời của bạn:
          <span class="text-blue-600">{{ userAnswer }}</span>
        </div>
        <div v-if="isCorrect !== null" class="mt-2">
          <span :class="isCorrect ? 'text-green-600' : 'text-red-600'">
            {{ isCorrect ? '✅ Đúng rồi!' : '❌ Chưa đúng' }}
          </span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [String, Number, null],
});

const emit = defineEmits(['answer']);

const userAnswer = ref(props.userAnswer || null);

const questionData = computed(() => {
  return props.question.question_data ? props.question.question_data : {};
});

const leftNumber = computed(() => {
  return questionData.value.left_number || Math.floor(Math.random() * 10) + 1;
});

const rightNumber = computed(() => {
  return questionData.value.right_number || Math.floor(Math.random() * 10) + 1;
});

const operator = computed(() => {
  return questionData.value.operator || (Math.random() > 0.5 ? '+' : '-');
});

const correctAnswer = computed(() => {
  const left = leftNumber.value;
  const right = rightNumber.value;
  const op = operator.value;

  switch (op) {
    case '+':
      return left + right;
    case '-':
      return left - right;
    case '×':
      return left * right;
    case '÷':
      return Math.floor(left / right);
    default:
      return left + right;
  }
});

const isCorrect = computed(() => {
  if (userAnswer.value === null || userAnswer.value === '') return null;
  return parseInt(userAnswer.value) === correctAnswer.value;
});

const handleInput = () => {
  emit('answer', props.question.id, userAnswer.value);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    userAnswer.value = newValue;
  }
);
</script>

<style scoped>
input[type='number']::-webkit-outer-spin-button,
input[type='number']::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type='number'] {
  -moz-appearance: textfield;
}
</style>
