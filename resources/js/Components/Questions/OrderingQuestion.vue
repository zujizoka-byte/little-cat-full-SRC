<template>
  <div class="space-y-6">
    <!-- Question Content -->
    <div class="text-lg text-gray-800 leading-relaxed">
      {{ question.content }}
    </div>

    <!-- Instructions -->
    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
      <div class="flex items-center space-x-2">
        <svg
          class="w-5 h-5 text-blue-600"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
          ></path>
        </svg>
        <span class="text-blue-800 font-medium">Hướng dẫn:</span>
      </div>
      <p class="text-blue-700 mt-2">
        Nhấp vào các mục theo thứ tự đúng để sắp xếp chúng.
      </p>
    </div>

    <!-- Available Options (Unselected) -->
    <div v-if="availableOptions.length > 0" class="space-y-3">
      <h4 class="text-md font-medium text-gray-700">Các mục có sẵn:</h4>
      <div class="flex flex-wrap gap-2">
        <button
          v-for="option in availableOptions"
          :key="`available-${option.id}`"
          @click="selectOption(option)"
          class="px-4 py-3 bg-white border-2 border-gray-300 rounded-lg hover:border-blue-400 hover:bg-blue-50 transition-all duration-200 text-gray-800 font-medium shadow-sm hover:shadow-md"
        >
          {{ option.content }}
        </button>
      </div>
    </div>

    <!-- Selected Options (In Order) -->
    <div v-if="selectedOptions.length > 0" class="space-y-3">
      <h4 class="text-md font-medium text-gray-700">Thứ tự đã chọn:</h4>
      <div class="flex flex-wrap gap-2">
        <div
          v-for="(option, index) in selectedOptions"
          :key="`selected-${option.id}`"
          class="flex items-center space-x-2 p-2 bg-gray-50 border border-gray-200 rounded-lg"
        >
          <span class="text-gray-800 font-medium text-base">{{
            option.content
          }}</span>
          <button
            @click="removeFromSelection(index)"
            class="ml-1 p-1 text-red-600 hover:bg-red-50 rounded transition-colors"
          >
            <svg
              class="w-3 h-3"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              ></path>
            </svg>
          </button>
        </div>
      </div>
    </div>

    <!-- Reset Button -->
    <div v-if="selectedOptions.length > 0" class="flex justify-center">
      <button
        @click="resetSelection"
        class="px-4 py-2 text-sm text-gray-600 hover:text-gray-800 border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
      >
        Làm lại từ đầu
      </button>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: {
    type: Object,
    required: true,
  },
  userAnswer: {
    type: Array,
    default: () => [],
  },
});

const emit = defineEmits(['answer']);

// Local state
const selectedOptions = ref([]);
const availableOptions = ref([]);

// Initialize options from question
onMounted(() => {
  if (props.question.options && props.question.options.length > 0) {
    // Sort options by their order property for initial display
    const sortedOptions = [...props.question.options].sort(
      (a, b) => (a.order || 0) - (b.order || 0)
    );
    availableOptions.value = sortedOptions.map(option => ({
      ...option,
      id: option.id || Math.random().toString(36).substr(2, 9),
    }));
  }

  // Restore user answer if exists
  if (props.userAnswer && props.userAnswer.length > 0) {
    selectedOptions.value = [...props.userAnswer];
    // Remove selected options from available
    availableOptions.value = availableOptions.value.filter(
      option => !props.userAnswer.some(selected => selected.id === option.id)
    );
  }
});

// Watch for changes and emit answer
watch(
  selectedOptions,
  newSelection => {
    emit('answer', props.question.id, [...newSelection]);
  },
  { deep: true }
);

const selectOption = option => {
  // Add to selected options
  selectedOptions.value.push(option);

  // Remove from available options
  const index = availableOptions.value.findIndex(opt => opt.id === option.id);
  if (index > -1) {
    availableOptions.value.splice(index, 1);
  }
};

const removeFromSelection = index => {
  const removedOption = selectedOptions.value[index];

  // Add back to available options
  availableOptions.value.push(removedOption);

  // Remove from selected options
  selectedOptions.value.splice(index, 1);
};

const resetSelection = () => {
  // Move all selected options back to available
  availableOptions.value = [
    ...availableOptions.value,
    ...selectedOptions.value,
  ];
  selectedOptions.value = [];
};
</script>
