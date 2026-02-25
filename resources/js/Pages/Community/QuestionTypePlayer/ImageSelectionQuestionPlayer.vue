<template>
  <div class="image-selection-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <div
        class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 max-w-5xl mx-auto"
      >
        <div
          v-for="image in images"
          :key="image.id"
          class="relative group cursor-pointer transition-all duration-200"
          @click="toggleSelection(image.id)"
        >
          <div
            class="rounded-xl overflow-hidden border-4 shadow-sm aspect-[4/3]"
            :class="
              isSelected(image.id)
                ? 'border-blue-500 ring-4 ring-blue-200'
                : 'border-gray-200 hover:border-blue-300'
            "
          >
            <img :src="image.url" class="w-full h-full object-cover" />
          </div>

          <!-- Checkmark Overlay -->
          <div
            v-if="isSelected(image.id)"
            class="absolute top-3 right-3 bg-blue-500 text-white rounded-full p-1.5 shadow-md z-10"
          >
            <svg
              class="w-6 h-6"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="3"
                d="M5 13l4 4L19 7"
              />
            </svg>
          </div>
        </div>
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

const selectedIds = ref(props.userAnswer || []);

const images = computed(() => {
  return props.question.question_data?.images || [];
});

const isSelected = id => selectedIds.value.includes(id);

const toggleSelection = id => {
  const idx = selectedIds.value.indexOf(id);
  if (idx > -1) {
    selectedIds.value.splice(idx, 1);
  } else {
    selectedIds.value.push(id);
  }
  emit('answer', props.question.id, selectedIds.value);
};

watch(
  () => props.userAnswer,
  newVal => {
    selectedIds.value = newVal || [];
  }
);
</script>

<style scoped></style>
