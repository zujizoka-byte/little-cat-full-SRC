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
            v-for="item in numbers"
            :key="item.id"
            @click="toggleNumber(item.value)"
            :class="[
              'w-16 h-16 rounded-xl border-2 text-2xl transition-all duration-200',
              selectedNumbers.includes(item.value)
                ? 'border-orange-500 bg-orange-500 text-white scale-110 shadow-lg'
                : 'border-gray-300 bg-white hover:border-orange-300 hover:scale-105',
            ]"
          >
            {{ item.value }}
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
  // Use options from question_data (Builder format)
  if (props.question.question_data && props.question.question_data.options) {
    return props.question.question_data.options;
  }

  // Fallback
  return [];
});

const instruction = computed(() => {
  return props.question.instruction || 'Hãy chọn các số theo yêu cầu';
});

const toggleNumber = value => {
  // Note: value might be number or string depending on input, ensure consistency
  const val = parseInt(value);
  const index = selectedNumbers.value.indexOf(val);

  // Create a copy to trigger reactivity if needed, though ref.value.splice handles it
  let newSelection = [...selectedNumbers.value];

  if (index > -1) {
    newSelection.splice(index, 1);
  } else {
    newSelection.push(val);
  }

  selectedNumbers.value = newSelection;
  emit('answer', props.question.id, newSelection);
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
