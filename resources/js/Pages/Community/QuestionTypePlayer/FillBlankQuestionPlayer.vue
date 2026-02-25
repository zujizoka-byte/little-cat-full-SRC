<template>
  <div class="fill-blank-question">
    <div class="text-center mb-8">
      <div
        class="text-xl md:text-2xl leading-relaxed text-gray-800 bg-white p-8 rounded-xl shadow-sm border border-gray-100 inline-block text-left max-w-4xl"
      >
        <!-- Render text with inputs -->
        <span v-for="(part, index) in textParts" :key="index">
          <span v-html="part.text"></span>

          <input
            v-if="part.isBlank"
            type="text"
            v-model="answers[part.blankIndex]"
            @input="emitAnswer"
            class="mx-1 px-2 py-1 border-b-2 border-blue-400 focus:border-blue-600 outline-none bg-blue-50 text-center font-bold text-blue-800 min-w-[80px] w-auto inline-block rounded-t transition-colors"
            :placeholder="`(${part.blankIndex + 1})`"
          />
        </span>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Array, Object, null],
});

const emit = defineEmits(['answer']);

const answers = ref({});

const questionText = computed(() => props.question.question_text || '');

const textParts = computed(() => {
  const text = questionText.value;
  if (!text) return [];

  // Split by ___ (triple underscore)
  // Note: RichTextEditor might wrap ___ in tags. The builder logic counted ___ in textContent.
  // Ideally we should process the HTML string carefully.
  // Simple approach: Split by `___`.

  // If HTML contains `___`, we split it.
  const parts = text.split('___');
  const result = [];

  parts.forEach((part, idx) => {
    result.push({ text: part, isBlank: false });
    // Add blank after this part, unless it's the last part
    if (idx < parts.length - 1) {
      result.push({ isBlank: true, blankIndex: idx });
    }
  });

  return result;
});

const emitAnswer = () => {
  // Convert object to array based on index?
  // Builder format expects array of values?
  // Let's emit array of values ordered by index.
  const blankCount = textParts.value.filter(p => p.isBlank).length;
  const ansArray = [];
  for (let i = 0; i < blankCount; i++) {
    ansArray.push(answers.value[i] || '');
  }
  emit('answer', props.question.id, ansArray);
};

onMounted(() => {
  if (props.userAnswer) {
    if (Array.isArray(props.userAnswer)) {
      props.userAnswer.forEach((val, idx) => {
        answers.value[idx] = val;
      });
    }
  }
});

watch(
  () => props.userAnswer,
  newVal => {
    if (newVal && Array.isArray(newVal)) {
      newVal.forEach((val, idx) => {
        answers.value[idx] = val;
      });
    }
  }
);
</script>

<style scoped></style>
