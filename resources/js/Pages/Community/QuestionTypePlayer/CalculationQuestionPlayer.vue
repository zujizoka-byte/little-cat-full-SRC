<template>
  <div class="calculation-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Math Expression Display -->
      <div class="bg-blue-50 rounded-xl p-8 mb-6 inline-block">
        <div
          class="flex items-center text-5xl text-blue-800 font-bold space-x-6"
        >
          <span>{{ leftNumber }}</span>
          <span>{{ operator }}</span>
          <span>{{ rightNumber }}</span>
          <span>=</span>
          <div class="relative">
            <input
              v-model="localUserAnswer"
              type="number"
              class="w-32 h-20 text-center text-4xl border-4 border-blue-300 rounded-xl focus:border-blue-600 focus:outline-none focus:ring-4 focus:ring-blue-100 transition-all bg-white"
              placeholder="?"
              @input="handleInput"
            />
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
});

const emit = defineEmits(['answer']);

const localUserAnswer = ref(null);

const questionData = computed(() => {
  return props.question.question_data || {};
});

const leftNumber = computed(() => questionData.value.left_number);
const rightNumber = computed(() => questionData.value.right_number);
const operator = computed(() => questionData.value.operator);

const handleInput = () => {
  emit('answer', props.question.id, localUserAnswer.value);
};

onMounted(() => {
  if (props.userAnswer !== undefined && props.userAnswer !== null) {
    localUserAnswer.value = props.userAnswer;
  }
});

watch(
  () => props.userAnswer,
  newValue => {
    localUserAnswer.value = newValue;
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
