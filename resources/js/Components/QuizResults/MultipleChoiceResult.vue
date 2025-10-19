<template>
  <QuizResultBase
    :user-answer="userAnswer"
    :question-index="questionIndex"
    :show-correct-answer="showCorrectAnswer"
  >
    <template #user-answer>
      <div v-if="selectedOptions.length > 0" class="flex flex-wrap gap-2">
        <div
          v-for="option in selectedOptions"
          :key="option.id"
          class="flex items-center"
        >
          <!-- Display image if option_type is image -->
          <div v-if="option.option_type === 'image'" class="flex items-center">
            <img
              :src="resolveQuestionImageUrl(option.content)"
              :alt="'Selected option image'"
              class="w-16 h-16 object-cover rounded border"
            />
          </div>
          <!-- Display text if option_type is not image -->
          <div
            v-else
            class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
            v-html="option.content"
          ></div>
        </div>
      </div>
      <div v-else class="text-gray-500 italic">Chưa trả lời</div>
    </template>

    <template #correct-answer>
      <div v-if="correctOptions.length > 0" class="flex flex-wrap gap-2">
        <div
          v-for="option in correctOptions"
          :key="option.id"
          class="flex items-center"
        >
          <!-- Display image if option_type is image -->
          <div v-if="option.option_type === 'image'" class="flex items-center">
            <img
              :src="resolveQuestionImageUrl(option.content)"
              :alt="'Correct option image'"
              class="w-16 h-16 object-cover rounded border"
            />
          </div>
          <!-- Display text if option_type is not image -->
          <div
            v-else
            class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"
            v-html="option.content"
          ></div>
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

const options = computed(() => {
  return props.userAnswer?.question?.options || [];
});

const selectedOptions = computed(() => {
  if (!props.userAnswer?.answer_data) return [];

  const answerData = props.userAnswer.answer_data;
  const options = props.userAnswer.question.options || [];

  // Handle array of selected option IDs (multi-choice)
  if (Array.isArray(answerData)) {
    return options.filter(option => {
      return (
        answerData.includes(option.id) ||
        answerData.includes(String(option.id)) ||
        answerData.includes(Number(option.id))
      );
    });
  }

  // Handle single selected option ID
  if (typeof answerData === 'string' || typeof answerData === 'number') {
    const selectedOption = options.value.find(option => {
      return (
        option.id == answerData ||
        String(option.id) === String(answerData) ||
        Number(option.id) === Number(answerData)
      );
    });
    return selectedOption ? [selectedOption] : [];
  }

  return [];
});

const correctOptions = computed(() => {
  // This would need to be provided from the backend
  // For now, return empty array
  return [];
});

const resolveQuestionImageUrl = path => {
  if (!path) return '';
  if (/^https?:\/\//.test(path)) return path;
  return `/storage/${path}`;
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
