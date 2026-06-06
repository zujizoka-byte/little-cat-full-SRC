<template>
  <div class="p-4 sm:p-8">
    <div class="mb-6 text-center">
      <div class="flex items-center justify-center gap-2">
        <QuizLessonIcon name="game" size="lg" class="text-purple-500" />
        <h2
          class="text-2xl sm:text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-sky-500 via-purple-500 to-amber-500"
        >
          Chọn bài test
        </h2>
      </div>
    </div>

    <div
      class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5 max-w-3xl mx-auto"
    >
      <button
        v-for="quizType in visibleTypes"
        :key="quizType.key"
        type="button"
        @click="$emit('select', quizType.key)"
        class="group relative overflow-hidden rounded-3xl border-2 p-5 sm:p-6 text-left transition-all duration-200 active:scale-[0.97] focus:outline-none focus-visible:ring-4 focus-visible:ring-offset-2"
        :class="[
          quizType.cardClass,
          quizType.count > 0
            ? 'hover:shadow-xl hover:-translate-y-1 cursor-pointer'
            : 'opacity-50 cursor-not-allowed',
        ]"
        :disabled="quizType.count === 0"
      >
        <div
          class="absolute -right-4 -top-4 h-24 w-24 rounded-full opacity-20 transition-transform duration-300 group-hover:scale-110"
          :class="quizType.blobClass"
        />

        <div class="relative flex items-start gap-4">
          <div
            class="flex h-16 w-16 sm:h-20 sm:w-20 shrink-0 items-center justify-center rounded-2xl shadow-md"
            :class="quizType.iconBgClass"
          >
            <QuizLessonIcon :name="quizType.icon" size="2xl" />
          </div>

          <div class="min-w-0 flex-1 pt-1">
            <h3 class="text-lg sm:text-xl font-extrabold text-gray-800">
              {{ quizType.title }}
            </h3>
            <p class="mt-1 text-sm text-gray-600 leading-snug">
              {{ quizType.subtitle }}
            </p>
          </div>
        </div>
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import QuizLessonIcon from './QuizLessonIcon.vue';
import { QUIZ_TYPE_CONFIG } from './quizTypeConfig.js';

const props = defineProps({
  questionsByType: {
    type: Object,
    required: true,
  },
});

defineEmits(['select']);

const visibleTypes = computed(() => {
  return Object.entries(QUIZ_TYPE_CONFIG).map(([key, config]) => {
    const count = props.questionsByType[key]?.length ?? 0;

    return {
      key,
      ...config,
      count,
    };
  });
});
</script>
