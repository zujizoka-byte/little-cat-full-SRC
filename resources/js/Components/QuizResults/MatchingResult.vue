<template>
  <QuizResultBase
    :user-answer="userAnswer"
    :question-index="questionIndex"
    :show-correct-answer="showCorrectAnswer"
  >
    <template #user-answer>
      <div v-if="userMatches.length > 0" class="space-y-2">
        <div
          v-for="(match, index) in userMatches"
          :key="index"
          class="flex items-center space-x-2"
        >
          <span
            class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
          >
            {{ match.left }}
          </span>
          <span class="text-gray-500">↔</span>
          <span
            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"
          >
            {{ match.right }}
          </span>
        </div>
      </div>
      <div v-else class="text-gray-500 italic">Chưa trả lời</div>
    </template>

    <template #correct-answer>
      <div v-if="correctMatches.length > 0" class="space-y-2">
        <div
          v-for="(match, index) in correctMatches"
          :key="index"
          class="flex items-center space-x-2"
        >
          <span
            class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
          >
            {{ match.left }}
          </span>
          <span class="text-gray-500">↔</span>
          <span
            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"
          >
            {{ match.right }}
          </span>
        </div>
      </div>
      <div v-else class="text-gray-500 italic">Không có đáp án</div>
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

const questionData = computed(() => {
  return props.userAnswer?.question?.question_data || {};
});

const leftItems = computed(() => {
  return questionData.value.left_items || [];
});

const rightItems = computed(() => {
  return questionData.value.right_items || [];
});

const userMatches = computed(() => {
  if (!props.userAnswer?.answer_data) return [];

  const answerData = props.userAnswer.answer_data;
  if (!Array.isArray(answerData)) return [];

  return answerData.map(match => {
    const leftItem = leftItems.value.find(item => item.id === match.left_id);
    const rightItem = rightItems.value.find(item => item.id === match.right_id);

    return {
      left: leftItem ? leftItem.content : `Item ${match.left_id}`,
      right: rightItem ? rightItem.content : `Item ${match.right_id}`,
    };
  });
});

const correctMatches = computed(() => {
  // This would need to be provided from the backend
  // For now, return empty array
  return [];
});
</script>

<style scoped>
/* Custom styles if needed */
</style>
