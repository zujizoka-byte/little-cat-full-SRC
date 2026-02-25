<template>
  <div class="true-false-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Options -->
      <div class="flex justify-center gap-6">
        <button
          v-for="option in options"
          :key="option.id"
          @click="selectOption(option.id)"
          :class="[
            'px-8 py-4 rounded-xl text-xl font-bold border-2 transition-all duration-200 min-w-[150px]',
            selectedOptionId === option.id
              ? 'bg-blue-600 border-blue-600 text-white shadow-lg scale-105'
              : 'bg-white border-gray-200 text-gray-700 hover:border-blue-300 hover:bg-blue-50',
          ]"
        >
          {{ option.content }}
        </button>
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

const selectedOptionId = ref(null);

const options = computed(() => {
  // If options are provided in question_data, use them.
  // Otherwise fallback to standard True/False
  // Actually, usually True/False options are static or stored in `options` table?
  // Let's check builder. TrueFalse builder typically has fixed options or custom text for True/False.
  // The builder refactoring suggests it uses standard options structure now.

  if (props.question.options && props.question.options.length > 0) {
    return props.question.options;
  }

  // Fallback if no options found (legacy compatibility)
  return [
    { id: 'true', content: 'Đúng' },
    { id: 'false', content: 'Sai' },
  ];
});

const selectOption = id => {
  selectedOptionId.value = id;
  emit('answer', props.question.id, id);
};

onMounted(() => {
  if (props.userAnswer) {
    selectedOptionId.value = props.userAnswer;
  }
});

watch(
  () => props.userAnswer,
  newVal => {
    selectedOptionId.value = newVal;
  }
);
</script>

<style scoped></style>
