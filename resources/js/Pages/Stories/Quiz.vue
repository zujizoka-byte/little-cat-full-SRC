<template>
  <SeoHead :title="pageTitle" :description="metaDescription" />
  <MasterLayout>
    <template #sidebar>
      <StoryLesson :course="course" :active-lesson-id="lesson.id" />
    </template>

    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <div
        class="overflow-hidden border-x-0 border-t-0 border-b border-gray-100 bg-white sm:rounded-xl sm:border sm:border-gray-100 -mx-3 sm:mx-0"
      >
        <div
          class="border-b border-gray-100 bg-gradient-to-r from-sky-50 via-white to-amber-50 p-2 sm:p-2.5"
        >
          <div
            class="flex flex-row flex-nowrap items-center gap-2 sm:flex-wrap sm:items-center sm:justify-between sm:gap-2"
          >
            <StoryModeTabs
              :active-tab="activeTab"
              :course="course"
              :lesson="lesson"
            />
          </div>
        </div>

        <div v-if="questions && questions.length > 0">
          <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-4"
            mode="out-in"
          >
            <!-- Image Selection Questions -->
            <QuizLessonImageSelection
              v-if="
                questions[currentQuestionIndex]?.question_type ===
                'image_selection'
              "
              :key="`image-${currentQuestionIndex}`"
              :question="questions[currentQuestionIndex]"
              :saved-answer="currentQuestionSavedAnswer"
              :current-index="currentQuestionIndex"
              :total-questions="questions.length"
              @next="goToNextQuestion"
              @previous="goToPreviousQuestion"
              @answered="onQuestionAnswered"
            />

            <!-- Unscramble Word Questions -->
            <QuizLessonUnscrambleWord
              v-else-if="
                questions[currentQuestionIndex]?.question_type ===
                'unscramble_word'
              "
              :key="`unscramble-${currentQuestionIndex}`"
              :question="questions[currentQuestionIndex]"
              :saved-answer="currentQuestionSavedAnswer"
              :current-index="currentQuestionIndex"
              :total-questions="questions.length"
              @next="goToNextQuestion"
              @previous="goToPreviousQuestion"
              @answered="onQuestionAnswered"
            />

            <!-- Future: Add other question types here -->
            <!-- <QuizLessonMultipleChoice v-else-if="..." /> -->

            <!-- Fallback for unsupported types -->
            <div v-else class="p-8 text-center text-gray-500">
              Loại câu hỏi này chưa được hỗ trợ.
            </div>
          </Transition>
        </div>
        <div v-else class="p-8 text-center">
          <p class="text-gray-500">Chưa có câu hỏi cho bài học này.</p>
        </div>
      </div>
      <div v-if="lesson.name" class="mt-3 px-0 sm:px-0 sm:pt-1">
        <div
          class="flex flex-wrap items-center justify-between gap-x-2 gap-y-2 sm:gap-x-3"
        >
          <h1
            class="min-w-0 flex-1 text-xl font-semibold leading-snug tracking-tight text-gray-900 sm:text-2xl sm:leading-tight"
          >
            {{ lesson.name }}
          </h1>
          <div class="flex shrink-0 items-center gap-2">
            <LessonProgressCard
              :course="course"
              :lesson="displayLesson"
              activity-key="quiz"
              activity-label="Quiz"
              @history-updated="updateLocalStoryHistory"
            />
            <StoryLessonBugReport :course="course" :lesson="lesson" />
          </div>
        </div>

        <StoryLearningSummary :course="course" :lesson="displayLesson" />
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import axios from 'axios';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import SeoHead from '@/Components/SeoHead.vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import LessonProgressCard from '@/Components/Stories/LessonProgressCard.vue';
import StoryLearningSummary from '@/Components/Stories/StoryLearningSummary.vue';
import StoryLessonBugReport from '@/Components/Stories/StoryLessonBugReport.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import QuizLessonImageSelection from '@/Components/Stories/QuizLessons/QuizLessonImageSelection.vue';
import QuizLessonUnscrambleWord from '@/Components/Stories/QuizLessons/QuizLessonUnscrambleWord.vue';
import { useAlert } from '@/composables/useAlert';
import { useFireworks } from '@/composables/useFireworks';

const props = defineProps({
  course: Object,
  lesson: Object,
});

const page = usePage();
const activeTab = 'quiz';
const currentQuestionIndex = ref(0);
const answerResults = ref({});
const hasHandledFinalStep = ref(false);
const localStoryHistory = ref(props.lesson?.story_history ?? null);
const { alert, confirm } = useAlert();
const fireworks = useFireworks();

const displayLesson = computed(() => ({
  ...props.lesson,
  story_history: localStoryHistory.value,
}));

const updateLocalStoryHistory = history => {
  localStoryHistory.value = history;
};

const questions = computed(() => {
  return props.lesson?.quiz?.questions ?? [];
});

const getQuestionKey = (question, index) => {
  return question?.id ?? `index-${index}`;
};

const currentQuestionSavedAnswer = computed(() => {
  const question = questions.value[currentQuestionIndex.value];
  if (!question) {
    return null;
  }

  const key = getQuestionKey(question, currentQuestionIndex.value);
  return answerResults.value[key] ?? null;
});

const getCorrectCount = () => {
  return questions.value.filter((question, index) => {
    const key = getQuestionKey(question, index);
    return answerResults.value[key]?.isCorrect === true;
  }).length;
};

const getScore = () => {
  if (questions.value.length === 0) {
    return 0;
  }

  const correctCount = getCorrectCount();

  return (correctCount / questions.value.length) * 100;
};

const reloadQuizRoute = () => {
  router.visit(page.url, {
    method: 'get',
    replace: true,
    preserveState: false,
    preserveScroll: false,
  });
};

const updateQuizProgress = async () => {
  const currentHistory = props.lesson?.story_history ?? {};
  const nextHistory = {
    listening: Boolean(currentHistory.listening),
    reading: Boolean(currentHistory.reading),
    quiz: true,
    voice_acting: Boolean(currentHistory.voice_acting),
    is_done: Boolean(currentHistory.is_done),
  };

  try {
    const response = await axios.put(
      route('stories.history.update', {
        course: props.course.slug,
        lesson: props.lesson.id,
      }),
      nextHistory
    );
    localStoryHistory.value = response.data?.history ?? nextHistory;
  } catch (_err) {
    // Keeping quiz usable is more important than blocking on progress sync.
  }
};

const handleFinalStep = async () => {
  const correctCount = getCorrectCount();
  const totalQuestions = questions.value.length;
  const scorePercentage = Math.round(getScore());
  const isExcellent = scorePercentage >= 90;

  if (isExcellent) {
    // Celebrate with fireworks for 90% and above
    fireworks.burstAtCenter({
      particles: 50,
      minDistance: 85,
      maxDistance: 320,
    });
    window.setTimeout(() => {
      fireworks.burstAtCenter({
        particles: 35,
        minDistance: 60,
        maxDistance: 260,
      });
    }, 200);

    alert(
      '🎉 Fantastic Job! 🎉',
      `You got ${scorePercentage}% correct! You're amazing! Keep it up! 🌟`,
      'success'
    );
  } else {
    // Encouraging message for under 90%
    alert(
      '💪 Great Effort! 💪',
      `You got ${scorePercentage}% correct! You're doing great! Keep practicing and you'll be perfect! 🚀`,
      'info'
    );
  }

  await confirm(
    'Save Your Progress?',
    `Your score: ${correctCount}/${totalQuestions}. We'll use this to track how much you've improved. Let's see your growth! 📈`,
    'Save',
    'Maybe Later',
    isExcellent ? 'success' : 'warning'
  );

  await updateQuizProgress();
  reloadQuizRoute();
};

const onQuestionAnswered = async payload => {
  const question = questions.value[payload.index];
  const key = getQuestionKey(question, payload.index);

  if (answerResults.value[key]) {
    return;
  }

  answerResults.value[key] = payload;

  const isLastQuestion = payload.index === questions.value.length - 1;
  if (isLastQuestion && !hasHandledFinalStep.value) {
    hasHandledFinalStep.value = true;
    await handleFinalStep();
  }
};

const goToNextQuestion = () => {
  const targetIndex = currentQuestionIndex.value + 1;
  if (targetIndex < questions.value.length) {
    currentQuestionIndex.value = targetIndex;
  }
};

const goToPreviousQuestion = () => {
  const targetIndex = currentQuestionIndex.value - 1;
  if (targetIndex >= 0) {
    currentQuestionIndex.value = targetIndex;
  }
};

const pageTitle = computed(() => `${props.lesson?.name ?? 'Quiz'} - Stories`);

const metaDescription = computed(
  () =>
    `Test your knowledge with quiz from ${props.lesson?.name ?? 'this lesson'}`
);
</script>
