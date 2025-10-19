<template>
  <div class="border rounded-lg p-4" :class="resultClasses">
    <div class="flex items-start justify-between">
      <div class="flex-1">
        <div class="flex items-center mb-2">
          <span class="text-lg font-semibold text-gray-700 mr-3">
            Câu hỏi {{ questionIndex + 1 }}
          </span>
          <span
            class="px-3 py-1 rounded-full text-sm font-medium"
            :class="
              isCorrect
                ? 'bg-green-100 text-green-800'
                : 'bg-red-100 text-red-800'
            "
          >
            {{ isCorrect ? '✅ Đúng' : '❌ Sai' }}
          </span>
          <span class="ml-2 text-sm text-gray-500">
            +{{ pointsEarned }} điểm
          </span>
        </div>

        <!-- Question Content with Fill Blank Display -->
        <div class="mb-4">
          <!-- Display image if content_type is image -->
          <div v-if="question.content_type === 'image'" class="mb-4">
            <img
              :src="resolveQuestionImageUrl(question.question_text)"
              :alt="'Question image'"
              class="w-32 h-auto max-h-96 mx-auto rounded-lg shadow-lg"
            />
            <!-- Display instruction below image if available -->
            <div
              v-if="question.instruction"
              class="mt-4 text-lg text-gray-700 bg-blue-50 p-4 rounded-lg border-l-4 border-blue-400"
              v-html="question.instruction"
            ></div>
          </div>
          <!-- Display text with fill blank answers -->
          <div
            v-else
            class="text-gray-700 mb-2 text-2xl"
            v-html="formatFillBlankQuestion(question, answerData, isCorrect)"
          ></div>
        </div>

        <!-- Correct Answer Display (if wrong) -->
        <div v-if="!isCorrect && showCorrectAnswer" class="mt-4 text-sm">
          <span class="text-gray-600">Đáp án đúng: </span>
          <div class="mt-2">
            <div class="text-green-600 font-medium">
              {{ formatCorrectAnswer(question) }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  userAnswer: Object,
  questionIndex: Number,
  showCorrectAnswer: {
    type: Boolean,
    default: false,
  },
});

const question = computed(() => props.userAnswer.question);
const answerData = computed(() => props.userAnswer.answer_data);
const isCorrect = computed(() => props.userAnswer.is_correct);
const pointsEarned = computed(() => props.userAnswer.points_earned);

const resultClasses = computed(() => {
  return isCorrect.value
    ? 'bg-green-50 border-green-200'
    : 'bg-red-50 border-red-200';
});

const formatFillBlankQuestion = (question, userAnswer, isCorrect) => {
  if (!question.question_text) return '';

  let questionText = question.question_text;

  // Nếu userAnswer là array (multiple blanks)
  if (Array.isArray(userAnswer)) {
    let inputIndex = 0;
    questionText = questionText.replace(/___/g, () => {
      const answer = userAnswer[inputIndex] || 'Chưa trả lời';
      const color = isCorrect ? 'rgb(34, 197, 94)' : 'red';
      inputIndex++;
      return `<span style="color: ${color}; font-weight: bold; background-color: rgba(0,0,0,0.1); padding: 2px 6px; border-radius: 4px; margin: 0 2px; display: inline-block;">${answer}</span>`;
    });
  } else {
    // Single answer hoặc string
    const answer = userAnswer || 'Chưa trả lời';
    const color = isCorrect ? 'rgb(34, 197, 94)' : 'red';
    questionText = questionText.replace(
      /___/g,
      `<span style="color: ${color}; font-weight: bold; background-color: rgba(0,0,0,0.1); padding: 2px 6px; border-radius: 4px; margin: 0 2px; display: inline-block;">${answer}</span>`
    );
  }

  return questionText;
};

const formatCorrectAnswer = question => {
  if (question.correct_answer && question.correct_answer.value) {
    return question.correct_answer.value;
  }
  return 'Không có đáp án';
};

const resolveQuestionImageUrl = path => {
  if (!path) return '';
  if (/^https?:\/\//.test(path)) return path;
  return `/storage/${path}`;
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
