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
        <!-- Display instruction below image if available -->
        <div
          v-if="question.instruction"
          class="mt-4 text-lg text-gray-700 bg-blue-50 p-4 rounded-lg border-l-4 border-blue-400"
        >
          {{ question.instruction }}
        </div>
      </div>
      <!-- Display text if content_type is not image -->
      <div
        v-else
        class="text-2xl text-default-color mb-8 bg-gray-50 p-3 rounded-lg"
      >
        {{ question.question_text }}
      </div>

      <!-- Options Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 max-w-4xl mx-auto">
        <button
          v-for="(option, index) in options"
          :key="option.id"
          @click="selectOption(option)"
          :class="[
            'p-5 rounded-lg border border-gray-200 border-dashed transition-colors duration-200 text-left',
            selectedOptionId === option.id
              ? 'border border-primary-bg-color'
              : 'border border-gray-200 border-dashed hover:border-purple-700',
          ]"
        >
          <div class="flex items-center">
            <div
              class="w-8 h-8 rounded-full mr-4 flex items-center justify-center flex-shrink-0 mt-1"
              :class="
                selectedOptionId === option.id
                  ? 'bg-primary-bg-color'
                  : 'border-gray-300'
              "
            >
              {{ String.fromCharCode(65 + index) }}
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
  userAnswer: [String, null],
});

const emit = defineEmits(['answer']);

const selectedOptionId = ref(props.userAnswer || null);

const rawOptions = computed(() => props.question.options || []);
const options = computed(() => {
  if (rawOptions.value.length > 0) {
    return rawOptions.value;
  }
  return [
    { id: 'A', content: 'A' },
    { id: 'B', content: 'B' },
    { id: 'C', content: 'C' },
    { id: 'D', content: 'D' },
  ];
});

const selectOption = option => {
  selectedOptionId.value = option.id;
  emit('answer', props.question.id, option.id);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    selectedOptionId.value = newValue;
  }
);

// Watch for question changes to reset selection
watch(
  () => props.question,
  () => {
    selectedOptionId.value = null;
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
