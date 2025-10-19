<template>
  <QuizResultBase
    :user-answer="userAnswer"
    :question-index="questionIndex"
    :show-correct-answer="showCorrectAnswer"
  >
    <template #user-answer>
      <div v-if="userAnswerData && Object.keys(userAnswerData).length > 0">
        <div class="space-y-4">
          <fieldset
            v-for="(words, groupId) in groupedUserAnswers"
            :key="groupId"
            class="border border-gray-300 rounded-lg p-3"
          >
            <legend class="px-2 text-sm font-semibold text-gray-700">
              {{ getGroupName(groupId) }}
            </legend>
            <div class="flex flex-wrap gap-2 mt-2">
              <span
                v-for="word in words"
                :key="word"
                class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
              >
                {{ word }}
              </span>
            </div>
          </fieldset>
        </div>
      </div>
      <div v-else class="text-gray-500 italic">Chưa trả lời</div>
    </template>

    <template #correct-answer>
      <div
        v-if="correctAnswerData && Object.keys(correctAnswerData).length > 0"
      >
        <div class="space-y-4">
          <fieldset
            v-for="(words, groupId) in groupedCorrectAnswers"
            :key="groupId"
            class="border border-gray-300 rounded-lg p-3"
          >
            <legend class="px-2 text-sm font-semibold text-gray-700">
              {{ getGroupName(groupId) }}
            </legend>
            <div class="flex flex-wrap gap-2 mt-2">
              <span
                v-for="word in words"
                :key="word"
                class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"
              >
                {{ word }}
              </span>
            </div>
          </fieldset>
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

const userAnswerData = computed(() => {
  if (!props.userAnswer?.answer_data) return {};
  if (typeof props.userAnswer.answer_data === 'object') {
    return props.userAnswer.answer_data;
  }
  return {};
});

const groupedUserAnswers = computed(() => {
  const grouped = {};
  for (const [word, groupId] of Object.entries(userAnswerData.value)) {
    if (!grouped[groupId]) {
      grouped[groupId] = [];
    }
    grouped[groupId].push(word);
  }
  return grouped;
});

const correctAnswerData = computed(() => {
  return {};
});

const groupedCorrectAnswers = computed(() => {
  const grouped = {};
  for (const [word, groupId] of Object.entries(correctAnswerData.value)) {
    if (!grouped[groupId]) {
      grouped[groupId] = [];
    }
    grouped[groupId].push(word);
  }
  return grouped;
});

const questionData = computed(() => {
  return props.userAnswer?.question?.question_data || {};
});

const groups = computed(() => {
  return questionData.value.groups || [];
});

const getGroupName = groupId => {
  const group = groups.value.find(g => g.id === groupId);
  return group ? group.name : `Group ${groupId}`;
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
