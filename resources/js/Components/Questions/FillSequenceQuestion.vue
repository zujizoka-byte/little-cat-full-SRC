<template>
  <div class="fill-sequence-question">
    <div class="max-w-4xl mx-auto">
      <!-- Question Text -->
      <div class="text-center mb-8">
        <h3
          class="text-2xl text-gray-800 mb-4"
          v-html="question.question_text"
        ></h3>
        <p
          v-if="question.instruction"
          class="text-lg text-gray-600 mb-6"
          v-html="question.instruction"
        ></p>
      </div>

      <!-- Sequence Display -->
      <div class="bg-blue-50 rounded-xl p-8 mb-6">
        <div
          class="flex flex-wrap justify-center items-center gap-4 text-3xl text-blue-700"
        >
          <div
            v-for="(item, index) in sequenceItems"
            :key="index"
            class="sequence-item"
          >
            <input
              v-if="item === '?'"
              v-model="userAnswers[index]"
              type="number"
              class="w-16 h-16 text-center text-2xl border-2 border-blue-300 rounded-lg focus:border-blue-500 focus:outline-none"
              :placeholder="'?'"
              min="1"
              max="20"
              @input="handleInput"
            />
            <div
              v-else
              class="w-16 h-16 flex items-center justify-center bg-blue-200 rounded-lg shadow-sm"
            >
              {{ item }}
            </div>
          </div>
        </div>
      </div>

      <!-- Answer Options Display (for reference) -->
      <div v-if="showOptions" class="bg-gray-50 rounded-xl p-6 mb-6">
        <h4 class="text-lg text-gray-700 mb-4">Các lựa chọn có thể:</h4>
        <div class="flex flex-wrap gap-2 justify-center">
          <span
            v-for="option in availableOptions"
            :key="option.id"
            class="px-4 py-2 bg-white rounded-lg border border-gray-300 text-lg"
            :class="{
              'bg-green-100 border-green-300 text-green-700': option.is_correct,
              'bg-gray-100 border-gray-300 text-gray-600': !option.is_correct,
            }"
          >
            {{ option.content }}
          </span>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="hasAnswers" class="text-center">
        <div class="bg-green-50 rounded-xl p-6">
          <h4 class="text-lg text-green-700 mb-2">Câu trả lời của bạn:</h4>
          <div class="text-xl text-green-800">
            {{ getAnswerString() }}
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [String, Number, null],
  showOptions: {
    type: Boolean,
    default: false,
  },
});

const emit = defineEmits(['answer']);

const userAnswers = ref([]);

// Lấy dữ liệu từ question options thay vì question_data
const questionOptions = computed(() => {
  return props.question.options || [];
});

// Lấy các options có thể (tất cả options)
const availableOptions = computed(() => {
  return questionOptions.value || [];
});

// Lấy dữ liệu sequence từ question_data
const sequenceData = computed(() => {
  // Sử dụng question_data (đã được cast thành array trong Model)
  return (
    props.question.question_data || {
      sequence: [],
      blank_positions: [],
    }
  );
});

// Make sequenceItems reactive to question changes
const sequenceItems = computed(() => {
  return generateSequence();
});

const hasAnswers = computed(() => {
  return userAnswers.value.some(answer => answer !== null && answer !== '');
});

const getAnswerString = () => {
  // Chỉ trả về các câu trả lời cho các vị trí blank, cách nhau bởi dấu phẩy
  const blankAnswers = [];
  for (let i = 0; i < sequenceItems.value.length; i++) {
    if (sequenceItems.value[i] === '?') {
      blankAnswers.push(userAnswers.value[i] || '');
    }
  }
  return blankAnswers.join(',');
};

// Removed getInstructions() function as we now use question.instruction directly

const handleInput = () => {
  // Convert array to string for storage
  const answerString = getAnswerString();
  emit('answer', props.question.id, answerString);
};

const generateSequence = () => {
  // Sử dụng dữ liệu từ sequence_data
  const sequence = sequenceData.value.sequence || [];
  const blankPositions = sequenceData.value.blank_positions || [];

  // Tạo sequence với các vị trí blank được đánh dấu
  return sequence.map((item, index) => {
    if (blankPositions.includes(index)) {
      return '?';
    }
    return item;
  });
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    if (newValue && typeof newValue === 'string') {
      // Parse the answer string back to array if needed
      // This is for when user navigates back to this question
      const parts = newValue.split(',');
      let answerIndex = 0;
      userAnswers.value = sequenceItems.value.map(item => {
        if (item === '?') {
          const answer = parts[answerIndex] ? parts[answerIndex].trim() : null;
          answerIndex++;
          return answer;
        }
        return null;
      });
    }
  }
);

// Watch for question changes to reinitialize userAnswers
watch(
  () => props.question,
  () => {
    userAnswers.value = sequenceItems.value.map(item =>
      item === '?' ? null : null
    );
  },
  { deep: true }
);

onMounted(() => {
  userAnswers.value = sequenceItems.value.map(item =>
    item === '?' ? null : null
  );
});
</script>

<style scoped>
.sequence-item {
  min-width: 64px;
  min-height: 64px;
  display: flex;
  align-items: center;
  justify-content: center;
}

input[type='number']::-webkit-outer-spin-button,
input[type='number']::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

input[type='number'] {
  -moz-appearance: textfield;
  appearance: textfield;
}
</style>
