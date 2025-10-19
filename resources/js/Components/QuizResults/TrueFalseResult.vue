<template>
  <QuizResultBase
    :user-answer="userAnswer"
    :question-index="questionIndex"
    :show-correct-answer="showCorrectAnswer"
  >
    <template #user-answer>
      <div class="flex items-center space-x-2">
        <span
          class="px-4 py-2 rounded-full text-sm font-medium"
          :class="
            userAnswerValue
              ? 'bg-green-100 text-green-800'
              : 'bg-red-100 text-red-800'
          "
        >
          {{ userAnswerValue ? '✅ Đúng' : '❌ Sai' }}
        </span>
      </div>
    </template>

    <template #correct-answer>
      <div class="flex items-center space-x-2">
        <span
          class="px-4 py-2 rounded-full text-sm font-medium"
          :class="
            correctAnswerValue
              ? 'bg-green-100 text-green-800'
              : 'bg-red-100 text-red-800'
          "
        >
          {{ correctAnswerValue ? '✅ Đúng' : '❌ Sai' }}
        </span>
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

const userAnswerValue = computed(() => {
  const answerData = props.userAnswer?.answer_data;
  if (typeof answerData === 'boolean') return answerData;
  if (typeof answerData === 'string') {
    return answerData.toLowerCase() === 'true' || answerData === '1';
  }
  if (typeof answerData === 'number') {
    return answerData === 1;
  }
  return false;
});

const correctAnswerValue = computed(() => {
  // This would need to be provided from the backend
  // For now, return false
  return false;
});
</script>

<style scoped>
/* Custom styles if needed */
</style>
