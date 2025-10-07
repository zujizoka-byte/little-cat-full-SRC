<template>
  <div class="comparison-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Instruction -->
      <div class="text-center mb-6">
        <p class="text-lg text-gray-600" v-html="instruction"></p>
      </div>

      <!-- Numbers to Compare -->
      <div class="flex justify-center items-center gap-8 mb-8">
        <div class="number-box">
          <div class="text-6xl text-blue-600">{{ leftNumber }}</div>
        </div>

        <div class="comparison-operator">
          <button
            v-for="option in operators"
            :key="option.content"
            @click="selectOperator(option.content)"
            :class="[
              'w-16 h-16 rounded-full border-3 text-2xl font-bold transition-all duration-200',
              selectedOperator === option.content
                ? 'border-purple-500 bg-purple-500 text-white scale-110 shadow-lg'
                : 'border-gray-300 bg-white hover:border-purple-300 hover:scale-105',
            ]"
          >
            {{ option.content }}
          </button>
        </div>

        <div class="number-box">
          <div class="text-6xl text-green-600">{{ rightNumber }}</div>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="selectedOperator" class="mt-6">
        <div class="text-lg text-gray-700">
          So sánh: <span class="text-blue-600">{{ leftNumber }}</span>
          <span class="text-purple-600 mx-2">{{ selectedOperator }}</span>
          <span class="text-green-600">{{ rightNumber }}</span>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [String, null],
});

const emit = defineEmits(['answer']);

const selectedOperator = ref(props.userAnswer || null);

const instruction = computed(() => {
  return props.question.instruction || 'Chọn dấu so sánh đúng';
});

const leftNumber = computed(() => {
  // Lấy số đầu tiên từ question_text "So sánh X và Y"
  const match = props.question.question_text.match(/So sánh (\d+) và (\d+)/);
  return match ? parseInt(match[1]) : Math.floor(Math.random() * 10) + 1;
});

const rightNumber = computed(() => {
  // Lấy số thứ hai từ question_text "So sánh X và Y"
  const match = props.question.question_text.match(/So sánh (\d+) và (\d+)/);
  return match ? parseInt(match[2]) : Math.floor(Math.random() * 10) + 1;
});

const operators = computed(() => {
  // Lấy operators từ question_options để có thứ tự đã random
  if (props.question.options && props.question.options.length > 0) {
    return [...props.question.options]
      .sort((a, b) => a.order_index - b.order_index)
      .map(option => ({
        content: option.content,
        is_correct: option.is_correct,
      }));
  }

  // Fallback nếu không có options - không nên xảy ra nếu seeder chạy đúng
  console.warn(
    'ComparisonQuestion: No options found, using fallback operators'
  );
  return [
    { content: '>', is_correct: false },
    { content: '<', is_correct: false },
    { content: '=', is_correct: false },
  ];
});

const selectOperator = operator => {
  selectedOperator.value = operator;
  emit('answer', props.question.id, operator);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    selectedOperator.value = newValue;
  }
);
</script>

<style scoped>
.number-box {
  @apply bg-gray-50 rounded-xl p-8 shadow-lg;
  min-width: 120px;
}

.comparison-operator {
  @apply flex flex-col gap-2;
}
</style>
