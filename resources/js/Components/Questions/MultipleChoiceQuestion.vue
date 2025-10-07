<template>
  <div class="multiple-choice-question">
    <div class="mb-8">
      <!-- Display image if content_type is image -->
      <div v-if="question.content_type === 'image'" class="mb-8">
        <img
          :src="resolveQuestionImageUrl(question.question_text)"
          :alt="'Question image'"
          class="max-w-full h-auto max-h-96 mx-auto rounded-lg shadow-lg"
        />
      </div>
      <!-- Display text if content_type is not image -->
      <div
        v-else
        class="text-2xl text-default-color mb-4 p-3 rounded-lg"
        v-bind:class="{ 'bg-gray-50': !question.instruction }"
      >
        {{ question.question_text }}
      </div>

      <!-- Display instruction for both content types -->
      <div
        v-if="question.instruction"
        class="mt-4 mb-4 text-2xl text-gray-700 bg-blue-50 p-3 rounded-lg border-l-4 border-blue-400"
      >
        {{ question.instruction }}
      </div>

      <!-- Options Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
        <button
          v-for="(option, index) in options"
          :key="option.id"
          @click="selectOption(option)"
          :class="[
            'p-5 rounded-lg border border-gray-200 border-dashed transition-colors duration-200 text-left',
            isOptionSelected(option.id)
              ? 'border border-primary-bg-color'
              : 'border border-gray-200 border-dashed hover:border-purple-700',
          ]"
        >
          <div class="flex items-center">
            <div
              class="w-8 h-8 rounded-full mr-4 flex items-center justify-center flex-shrink-0 mt-1"
              :class="[
                isOptionSelected(option.id)
                  ? 'bg-primary-bg-color'
                  : 'border-gray-300',
                isMultiSelect ? 'border-2' : 'border',
              ]"
            >
              <!-- Show checkbox icon for multi-select, letter for single-select -->
              <template v-if="isMultiSelect">
                <svg
                  v-if="isOptionSelected(option.id)"
                  class="w-4 h-4 text-white"
                  fill="currentColor"
                  viewBox="0 0 20 20"
                >
                  <path
                    fill-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  ></path>
                </svg>
                <svg
                  v-else
                  class="w-4 h-4 text-gray-400"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                  ></path>
                </svg>
              </template>
              <template v-else>
                {{ String.fromCharCode(65 + index) }}
              </template>
            </div>
            <div class="text-xl">
              <template v-if="isImageOption(option)">
                <img
                  :src="resolveImageUrl(option.content)"
                  alt="option image"
                  class="max-h-24 rounded"
                />
              </template>
              <template v-else>
                {{ option.content }}
              </template>
            </div>
          </div>
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [String, Array, null],
});

const emit = defineEmits(['answer']);

// Initialize selected options based on userAnswer type
const selectedOptionIds = ref(
  (() => {
    if (Array.isArray(props.userAnswer)) {
      return props.userAnswer;
    } else if (props.userAnswer) {
      return [props.userAnswer];
    }
    return [];
  })()
);

const rawOptions = computed(() => props.question.options || []);
const options = computed(() => {
  if (rawOptions.value.length > 0) {
    return rawOptions.value;
  }
  // Fallback options with unique IDs for testing
  return [
    { id: 'option-A', content: 'A', is_correct: false },
    { id: 'option-B', content: 'B', is_correct: false },
    { id: 'option-C', content: 'C', is_correct: false },
    { id: 'option-D', content: 'D', is_correct: false },
  ];
});

// Calculate number of correct answers
const correctAnswersCount = computed(() => {
  return options.value.filter(option => option.is_correct === true).length;
});

// Determine if this is a single-select (radio) or multi-select (checkbox) question
const isSingleSelect = computed(() => correctAnswersCount.value === 1);
const isMultiSelect = computed(() => correctAnswersCount.value > 1);

const selectOption = option => {
  if (isSingleSelect.value) {
    // Radio button behavior - only one selection allowed
    selectedOptionIds.value = [option.id];
    emit('answer', props.question.id, option.id);
  } else if (isMultiSelect.value) {
    // Checkbox behavior - multiple selections allowed
    const currentSelections = [...selectedOptionIds.value];
    const optionIndex = currentSelections.indexOf(option.id);

    if (optionIndex > -1) {
      // Remove if already selected
      currentSelections.splice(optionIndex, 1);
    } else {
      // Add if not selected
      currentSelections.push(option.id);
    }

    selectedOptionIds.value = currentSelections;
    emit('answer', props.question.id, currentSelections);
  }
};

// Check if an option is selected
const isOptionSelected = optionId => {
  return selectedOptionIds.value.includes(optionId);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    if (Array.isArray(newValue)) {
      selectedOptionIds.value = newValue;
    } else if (newValue) {
      selectedOptionIds.value = [newValue];
    } else {
      selectedOptionIds.value = [];
    }
  }
);

// Watch for question changes to reset selection
watch(
  () => props.question,
  () => {
    selectedOptionIds.value = [];
  },
  { deep: true }
);

function isImageOption(option) {
  return option.option_type === 'image';
}

function resolveImageUrl(path) {
  if (!path) return '';
  if (/^https?:\/\//.test(path)) return path;
  return `/storage/${path}`;
}

function resolveQuestionImageUrl(path) {
  if (!path) return '';
  if (/^https?:\/\//.test(path)) return path;
  return `/storage/${path}`;
}
</script>

<style scoped>
.hover\:scale-102:hover {
  transform: scale(1.02);
}
</style>
