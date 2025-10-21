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
              <div
                v-for="word in words"
                :key="word.id"
                class="px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-sm"
              >
                <!-- Text content -->
                <span v-if="word.type === 'text'">{{ word.content }}</span>
                <!-- Image content -->
                <img
                  v-else
                  :src="resolveImageUrl(word.content)"
                  :alt="`Ảnh ${word.id}`"
                  class="w-16 h-16 object-contain rounded"
                />
              </div>
            </div>
          </fieldset>
        </div>
      </div>
      <div v-else class="text-gray-500 italic">
        Chưa trả lời
        <!-- Debug info -->
        <div class="text-xs text-gray-400 mt-1">
          Debug: userAnswerData = {{ JSON.stringify(userAnswerData) }}
        </div>
        <div class="text-xs text-gray-400 mt-1">
          Debug: questionData = {{ JSON.stringify(questionData) }}
        </div>
        <div class="text-xs text-gray-400 mt-1">
          Debug: groupedUserAnswers = {{ JSON.stringify(groupedUserAnswers) }}
        </div>
      </div>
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
              <div
                v-for="word in words"
                :key="word.id"
                class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm"
              >
                <!-- Text content -->
                <span v-if="word.type === 'text'">{{ word.content }}</span>
                <!-- Image content -->
                <img
                  v-else
                  :src="resolveImageUrl(word.content)"
                  :alt="`Ảnh ${word.id}`"
                  class="w-16 h-16 object-contain rounded"
                />
              </div>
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
  // The user answer data is stored in the answer_data field
  if (!props.userAnswer?.answer_data) return {};
  if (typeof props.userAnswer.answer_data === 'object') {
    return props.userAnswer.answer_data;
  }
  return {};
});

const groupedUserAnswers = computed(() => {
  const grouped = {};
  for (const [wordId, groupId] of Object.entries(userAnswerData.value)) {
    if (!grouped[groupId]) {
      grouped[groupId] = [];
    }

    // Find the word content from question data
    // Check both words array and groups.words
    const allWords = questionData.value.words || [];
    let word = allWords.find(w => w.id === wordId);

    // If not found in words array, check in groups.words
    if (!word && questionData.value.groups) {
      for (const group of questionData.value.groups) {
        if (group.words && Array.isArray(group.words)) {
          word = group.words.find(w => w.id === wordId);
          if (word) break;
        }
      }
    }

    if (word) {
      grouped[groupId].push(word);
    } else {
      // If word not found, create a fallback object
      grouped[groupId].push({
        id: wordId,
        type: 'text',
        content: wordId, // Use wordId as content if word not found
      });
    }
  }
  return grouped;
});

const correctAnswerData = computed(() => {
  if (!questionData.value.groups) return {};

  const correctAnswers = {};
  questionData.value.groups.forEach(group => {
    if (group.words && Array.isArray(group.words)) {
      group.words.forEach(word => {
        const wordId = typeof word === 'object' ? word.id : word;
        correctAnswers[wordId] = group.id;
      });
    }
  });

  return correctAnswers;
});

const groupedCorrectAnswers = computed(() => {
  const grouped = {};
  for (const [wordId, groupId] of Object.entries(correctAnswerData.value)) {
    if (!grouped[groupId]) {
      grouped[groupId] = [];
    }

    // Find the word content from question data
    // Check both words array and groups.words
    const allWords = questionData.value.words || [];
    let word = allWords.find(w => w.id === wordId);

    // If not found in words array, check in groups.words
    if (!word && questionData.value.groups) {
      for (const group of questionData.value.groups) {
        if (group.words && Array.isArray(group.words)) {
          word = group.words.find(w => w.id === wordId);
          if (word) break;
        }
      }
    }

    if (word) {
      grouped[groupId].push(word);
    } else {
      // If word not found, create a fallback object
      grouped[groupId].push({
        id: wordId,
        type: 'text',
        content: wordId, // Use wordId as content if word not found
      });
    }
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

// Helper function for word image URLs
const resolveImageUrl = imagePath => {
  if (!imagePath) return '';
  if (imagePath.startsWith('http')) return imagePath;
  if (imagePath.startsWith('/storage/')) return imagePath;
  return `/storage/${imagePath}`;
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
