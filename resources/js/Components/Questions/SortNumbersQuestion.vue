<template>
  <div class="sort-numbers-question">
    <div class="max-w-4xl mx-auto">
      <!-- Question Text -->
      <div class="text-center mb-8">
        <h3
          class="text-3xl text-gray-800 mb-4"
          v-html="question.question_text"
        ></h3>
        <p
          v-if="question.instruction"
          class="text-lg text-gray-600 mb-6"
          v-html="question.instruction"
        ></p>
      </div>

      <!-- Sortable Numbers -->
      <div class="bg-blue-50 rounded-xl p-6 mb-6">
        <VueDraggable
          v-model="sortedNumbers"
          class="flex flex-wrap justify-center gap-3"
          :animation="500"
          ghost-class="ghost-item"
          chosen-class="chosen-item"
          drag-class="drag-item"
          @end="handleDragEnd"
          @change="handleDragChange"
        >
          <div
            v-for="(number, index) in sortedNumbers"
            :key="`number-${number}-${index}`"
            class="number-item"
          >
            {{ number }}
          </div>
        </VueDraggable>

        <!-- Clear Button -->
        <div class="text-center mt-4">
          <button @click="resetOrder" class="reset-button">Sắp xếp lại</button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

const sortedNumbers = ref([]);

const questionOptions = computed(() => {
  return props.question.options || [];
});

const initializeNumbers = () => {
  const numbers = questionOptions.value
    .map(option => parseInt(option.content))
    .filter(num => !isNaN(num));

  if (numbers.length === 0) {
    return;
  }

  // Shuffle the numbers for display
  sortedNumbers.value = [...numbers].sort(() => Math.random() - 0.5);

  // Emit initial answer
  emit('answer', props.question.id, [...sortedNumbers.value]);
};

// VueDraggablePlus event handlers
const handleDragEnd = () => {
  // Emit the new order whenever drag ends
  emit('answer', props.question.id, [...sortedNumbers.value]);
};

const handleDragChange = () => {
  // Emit the new order whenever the order changes
  emit('answer', props.question.id, [...sortedNumbers.value]);
};

const resetOrder = () => {
  initializeNumbers();
};

// Watch for question changes
watch(
  () => props.question,
  newQuestion => {
    if (newQuestion) {
      // Check if we have a saved answer for this question
      if (props.userAnswer && Array.isArray(props.userAnswer)) {
        // Use the saved answer
        sortedNumbers.value = [...props.userAnswer];
      } else {
        // Initialize new numbers only if no saved answer
        initializeNumbers();
      }
    }
  },
  { deep: true }
);

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    if (newValue && Array.isArray(newValue)) {
      sortedNumbers.value = [...newValue];
    }
  }
);

// Initialize on mount
onMounted(() => {
  initializeNumbers();
});
</script>

<style scoped>
/* Number item base styles */
.number-item {
  width: 5rem;
  height: 5rem;
  border-radius: 1rem;
  border: 2px solid #93c5fd;
  background-color: white;
  color: #1d4ed8;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 2.25rem;
  font-weight: 600;
  cursor: default;
  user-select: none;
  position: relative;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.15);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.number-item:hover {
  border-color: #3b82f6;
  transform: scale(1.05);
}

.reset-button {
  padding: 0.25rem 0.75rem;
  background-color: #6b7280;
  color: white;
  border-radius: 0.375rem;
  font-size: 0.75rem;
  transition: all 0.2s ease;
  border: none;
}

.reset-button:hover {
  background-color: #4b5563;
  transform: scale(1.02);
}

/* Vuedraggable states */
.ghost-item {
  opacity: 0.4;
  background-color: #f3f4f6;
  border: 2px dashed #9ca3af;
  transform: rotate(2deg) scale(0.95);
}

.chosen-item {
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
  border-color: #3b82f6;
  background-color: #dbeafe;
}

.drag-item {
  transform: rotate(5deg) scale(1.1);
  opacity: 0.8;
  box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
  border-color: #ef4444;
  background-color: #fef2f2;
}

/* Focus states for accessibility */
.number-item:focus {
  outline: none;
  box-shadow:
    0 0 0 2px #3b82f6,
    0 0 0 4px rgba(59, 130, 246, 0.1);
}

/* Mobile optimizations */
@media (max-width: 640px) {
  .number-item {
    width: 4.5rem;
    height: 4.5rem;
    font-size: 1.875rem;
  }
}
</style>
