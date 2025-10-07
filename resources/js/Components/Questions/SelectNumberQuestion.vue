<template>
  <div class="select-number-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Number Grid -->
      <div class="bg-orange-50 rounded-xl p-8 mb-6">
        <div class="text-lg text-gray-700 mb-6" v-html="instruction"></div>

        <div class="grid grid-cols-5 gap-4 max-w-2xl mx-auto">
          <button
            v-for="number in numbers"
            :key="number"
            @click="toggleNumber(number)"
            :class="[
              'w-16 h-16 rounded-xl border-2 text-2xl transition-all duration-200',
              selectedNumbers.includes(number)
                ? 'border-orange-500 bg-orange-500 text-white scale-110 shadow-lg'
                : 'border-gray-300 bg-white hover:border-orange-300 hover:scale-105',
            ]"
          >
            {{ number }}
          </button>
        </div>
      </div>

      <!-- Selected Numbers Display -->
      <div v-if="selectedNumbers.length > 0" class="mt-6">
        <div class="text-lg text-gray-700 mb-2">
          Các số bạn đã chọn:
          <span class="text-orange-600">{{ selectedNumbers.join(', ') }}</span>
        </div>
        <button
          @click="clearSelection"
          class="px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
        >
          Xóa và chọn lại
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

const selectedNumbers = ref(props.userAnswer || []);

const numbers = computed(() => {
  // Lấy numbers từ question_options để có thứ tự đã random
  if (props.question.options && props.question.options.length > 0) {
    return [...props.question.options]
      .sort((a, b) => a.order_index - b.order_index)
      .map(option => parseInt(option.content));
  }

  // Fallback nếu không có options - không nên xảy ra nếu seeder chạy đúng
  console.warn(
    'SelectNumberQuestion: No options found, using fallback numbers'
  );
  return [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];
});

const instruction = computed(() => {
  return props.question.instruction || 'Hãy chọn các số theo yêu cầu';
});

const toggleNumber = number => {
  const index = selectedNumbers.value.indexOf(number);
  if (index > -1) {
    selectedNumbers.value.splice(index, 1);
  } else {
    selectedNumbers.value.push(number);
  }

  emit('answer', props.question.id, [...selectedNumbers.value]);
};

const clearSelection = () => {
  selectedNumbers.value = [];
  emit('answer', props.question.id, []);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    selectedNumbers.value = newValue || [];
  }
);
</script>

<style scoped>
/* Add any additional styles if needed */
</style>
