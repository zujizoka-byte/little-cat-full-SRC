<template>
  <div class="comparison-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Numbers to Compare -->
      <div class="flex justify-center items-center gap-6 md:gap-12 mb-8">
        <!-- Number 1 -->
        <div
          class="w-24 h-24 md:w-32 md:h-32 bg-purple-50 rounded-2xl border-2 border-purple-100 flex items-center justify-center shadow-sm"
        >
          <span class="text-4xl md:text-5xl font-bold text-purple-600">{{
            leftNumber
          }}</span>
        </div>

        <!-- Operator Selection -->
        <div class="flex flex-col gap-3">
          <button
            v-for="op in ['>', '=', '<']"
            :key="op"
            @click="selectOperator(op)"
            :class="[
              'w-16 h-16 rounded-full border-4 text-3xl font-bold transition-all duration-200 transform hover:scale-110 focus:outline-none',
              selectedOperator === op
                ? 'border-purple-500 bg-purple-500 text-white shadow-lg scale-110'
                : 'border-gray-200 bg-white text-gray-400 hover:border-purple-300 hover:text-purple-400',
            ]"
          >
            {{ op }}
          </button>
        </div>

        <!-- Number 2 -->
        <div
          class="w-24 h-24 md:w-32 md:h-32 bg-green-50 rounded-2xl border-2 border-green-100 flex items-center justify-center shadow-sm"
        >
          <span class="text-4xl md:text-5xl font-bold text-green-600">{{
            rightNumber
          }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [String, null],
});

const emit = defineEmits(['answer']);

const selectedOperator = ref(null);

const questionData = computed(() => props.question.question_data || {});

const leftNumber = computed(() => {
  // Try data first, then regex fallack
  if (questionData.value.left_number !== undefined)
    return questionData.value.left_number;

  // Fallback regex
  const match = props.question.question_text?.match(/So sánh (\d+) và (\d+)/);
  return match ? parseInt(match[1]) : '?';
});

const rightNumber = computed(() => {
  if (questionData.value.right_number !== undefined)
    return questionData.value.right_number;

  const match = props.question.question_text?.match(/So sánh (\d+) và (\d+)/);
  return match ? parseInt(match[2]) : '?';
});

const selectOperator = op => {
  selectedOperator.value = op;
  emit('answer', props.question.id, op);
};

onMounted(() => {
  if (props.userAnswer) selectedOperator.value = props.userAnswer;
});

watch(
  () => props.userAnswer,
  newVal => {
    selectedOperator.value = newVal;
  }
);
</script>

<style scoped></style>
