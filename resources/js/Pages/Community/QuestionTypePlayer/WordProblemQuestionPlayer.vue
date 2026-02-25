<template>
  <div class="word-problem-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Problem Image/Visual -->
      <div class="bg-yellow-50 rounded-xl p-8 mb-6">
        <div class="text-6xl mb-4">{{ problemImage }}</div>
        <div class="text-lg text-gray-700 mb-4">{{ problemDescription }}</div>

        <!-- Answer Input -->
        <div class="flex justify-center items-center gap-4">
          <span class="text-xl">Có tất cả:</span>
          <input
            v-model="userAnswer"
            type="number"
            class="w-20 h-12 text-center text-2xl border-2 border-yellow-300 rounded-lg focus:border-yellow-500 focus:outline-none"
            placeholder="?"
            @input="handleInput"
          />
          <span class="text-xl">{{ unit }}</span>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="userAnswer !== null && userAnswer !== ''" class="mt-6">
        <div class="text-lg text-gray-700">
          Câu trả lời của bạn:
          <span class="text-yellow-600">{{ userAnswer }} {{ unit }}</span>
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

const problemImage = computed(() => {
  // Use image from question_data if available, otherwise default
  // Note: Implementation might need to check how images are stored (url vs emoji)
  return questionData.value.image || '🍎';
});

const problemDescription = computed(() => {
  return questionData.value.problem_text || '';
});

const unit = computed(() => {
  return questionData.value.unit || '';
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
