<template>
  <Teleport to="body">
    <Transition
      enter-active-class="transition duration-300 ease-out"
      enter-from-class="opacity-0"
      enter-to-class="opacity-100"
      leave-active-class="transition duration-200 ease-in"
      leave-from-class="opacity-100"
      leave-to-class="opacity-0"
    >
      <div
        v-if="isOpen"
        class="fixed inset-0 z-[120] flex items-center justify-center p-4 sm:p-6"
        role="dialog"
        aria-modal="true"
        aria-labelledby="quiz-completion-title"
      >
        <div
          class="absolute inset-0 bg-sky-900/35 backdrop-blur-sm"
          @click="$emit('later')"
        />

        <Transition
          appear
          enter-active-class="transition duration-500 ease-out"
          enter-from-class="opacity-0 scale-90 translate-y-6"
          enter-to-class="opacity-100 scale-100 translate-y-0"
        >
          <div
            v-if="isOpen"
            class="relative w-full max-w-md overflow-hidden rounded-[2rem] border-4 border-white bg-gradient-to-b from-sky-50 via-white to-amber-50 shadow-2xl shadow-sky-200/60"
          >
            <div
              class="absolute -right-8 -top-8 h-32 w-32 rounded-full opacity-30"
              :class="typeStyle.blobClass"
            />
            <div
              class="absolute -left-6 bottom-16 h-24 w-24 rounded-full opacity-20"
              :class="typeStyle.blobClass"
            />

            <div class="relative px-6 pb-6 pt-8 text-center sm:px-8">
              <div
                class="mx-auto mb-4 flex h-20 w-20 items-center justify-center rounded-3xl shadow-lg"
                :class="typeStyle.iconBgClass"
              >
                <QuizLessonIcon :name="typeStyle.icon" size="2xl" />
              </div>

              <h2
                id="quiz-completion-title"
                class="text-2xl sm:text-3xl font-extrabold text-gray-800 leading-tight"
              >
                {{ titleText }}
              </h2>

              <p class="mt-2 text-sm sm:text-base font-semibold text-gray-600">
                {{ subtitleText }}
              </p>

              <div
                class="mx-auto mt-5 inline-flex min-w-[10rem] flex-col items-center rounded-3xl border-2 border-white bg-white/90 px-6 py-4 shadow-md"
              >
                <div class="flex items-center gap-1.5">
                  <QuizLessonIcon
                    v-if="isExcellent"
                    name="star"
                    size="sm"
                    class="text-amber-400"
                  />
                  <span
                    class="text-4xl sm:text-5xl font-extrabold tabular-nums"
                    :class="typeStyle.scoreClass"
                  >
                    {{ correctCount }}/{{ totalQuestions }}
                  </span>
                  <QuizLessonIcon
                    v-if="isExcellent"
                    name="star"
                    size="sm"
                    class="text-amber-400"
                  />
                </div>
                <span
                  class="mt-1 text-xs font-bold uppercase tracking-wider text-gray-400"
                >
                  Điểm của bé
                </span>
              </div>

              <p class="mt-5 text-sm leading-relaxed text-gray-500">
                Lưu điểm lại để xem bé tiến bộ thêm mỗi lần học nhé!
              </p>

              <div
                class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-center"
              >
                <button
                  type="button"
                  class="inline-flex min-h-12 items-center justify-center gap-2 rounded-2xl px-6 py-3 text-base font-extrabold text-white shadow-lg transition active:scale-95"
                  :class="typeStyle.saveButtonClass"
                  @click="$emit('save')"
                >
                  <QuizLessonIcon name="success" size="sm" class="text-white" />
                  Lưu điểm
                </button>

                <button
                  type="button"
                  class="inline-flex min-h-12 items-center justify-center rounded-2xl border-2 border-gray-200 bg-white px-6 py-3 text-base font-bold text-gray-600 transition hover:bg-gray-50 active:scale-95"
                  @click="$emit('later')"
                >
                  Để sau
                </button>
              </div>
            </div>
          </div>
        </Transition>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, watch, onBeforeUnmount } from 'vue';
import QuizLessonIcon from './QuizLessonIcon.vue';
import { QUIZ_TYPE_CONFIG } from './quizTypeConfig.js';
import { useFireworks } from '@/composables/useFireworks';

const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false,
  },
  quizType: {
    type: String,
    default: 'image_selection',
  },
  correctCount: {
    type: Number,
    default: 0,
  },
  totalQuestions: {
    type: Number,
    default: 0,
  },
  scorePercentage: {
    type: Number,
    default: 0,
  },
});

defineEmits(['save', 'later']);

const fireworks = useFireworks();
let fireworksTimer = null;

const isExcellent = computed(() => props.scorePercentage >= 90);

const typeStyle = computed(() => {
  const config =
    QUIZ_TYPE_CONFIG[props.quizType] ?? QUIZ_TYPE_CONFIG.image_selection;

  const styleMap = {
    image_selection: {
      scoreClass: 'text-sky-600',
      saveButtonClass:
        'bg-gradient-to-r from-sky-500 to-blue-600 shadow-sky-200',
    },
    unscramble_word: {
      scoreClass: 'text-amber-600',
      saveButtonClass:
        'bg-gradient-to-r from-amber-500 to-orange-500 shadow-amber-200',
    },
    fill_blank: {
      scoreClass: 'text-emerald-600',
      saveButtonClass:
        'bg-gradient-to-r from-emerald-500 to-green-600 shadow-emerald-200',
    },
    multiple_choice: {
      scoreClass: 'text-purple-600',
      saveButtonClass:
        'bg-gradient-to-r from-purple-500 to-violet-600 shadow-purple-200',
    },
  };

  return {
    ...config,
    ...(styleMap[props.quizType] ?? styleMap.image_selection),
  };
});

const titleText = computed(() => {
  if (isExcellent.value) {
    return 'Tuyệt vời!';
  }

  if (props.scorePercentage >= 60) {
    return 'Giỏi lắm!';
  }

  return 'Cố lên nào!';
});

const subtitleText = computed(() => {
  if (isExcellent.value) {
    return 'Bé làm rất xuất sắc! Hãy lưu điểm nhé!';
  }

  if (props.scorePercentage >= 60) {
    return 'Bé đang học rất tốt! Luyện thêm chút nữa nhé!';
  }

  return 'Bé đã cố gắng rồi! Luyện thêm sẽ giỏi hơn!';
});

const celebrate = () => {
  fireworks.burstTopCenter({
    particles: 55,
    spread: 85,
    colors: ['#38bdf8', '#fbbf24', '#a78bfa', '#34d399', '#f472b6'],
  });

  window.setTimeout(() => {
    fireworks.burstAtCenter({
      particles: 40,
      spread: 100,
      colors: ['#fde047', '#fb923c', '#60a5fa', '#4ade80'],
    });
  }, 220);

  window.setTimeout(() => {
    fireworks.burstTopCenter({
      particles: 30,
      spread: 70,
      colors: ['#f9a8d4', '#93c5fd', '#fcd34d'],
    });
  }, 480);

  fireworks.startAuto({
    interval: 900,
    particles: 18,
    spread: 60,
    colors: ['#38bdf8', '#fbbf24', '#a78bfa', '#34d399'],
  });

  fireworksTimer = window.setTimeout(() => {
    fireworks.stopAuto();
    fireworksTimer = null;
  }, 4200);
};

const stopCelebration = () => {
  if (fireworksTimer) {
    window.clearTimeout(fireworksTimer);
    fireworksTimer = null;
  }
  fireworks.stopAuto();
};

watch(
  () => props.isOpen,
  isOpen => {
    if (isOpen) {
      celebrate();
      return;
    }

    stopCelebration();
  }
);

onBeforeUnmount(() => {
  stopCelebration();
});
</script>
