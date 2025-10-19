<template>
  <QuizResultBase
    :user-answer="userAnswer"
    :question-index="questionIndex"
    :show-correct-answer="showCorrectAnswer"
  >
    <template #user-answer>
      <div class="text-gray-700">
        {{ formatAnswer(userAnswer.answer_data) }}
      </div>
    </template>

    <template #correct-answer>
      <div class="text-green-600 font-medium">
        {{ formatAnswer(correctAnswer) }}
      </div>
    </template>
  </QuizResultBase>
</template>

<script setup>
import { computed } from 'vue';
import QuizResultBase from './QuizResultBase.vue';

const props = defineProps({
  userAnswer: Object,
  questionIndex: Number,
  showCorrectAnswer: {
    type: Boolean,
    default: false,
  },
});

const correctAnswer = computed(() => {
  // This would need to be provided from the backend
  return 'Không có đáp án';
});

const formatAnswer = answerData => {
  if (answerData === null || answerData === undefined) return 'Chưa trả lời';
  if (typeof answerData === 'object') {
    return JSON.stringify(answerData);
  }
  return String(answerData);
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
