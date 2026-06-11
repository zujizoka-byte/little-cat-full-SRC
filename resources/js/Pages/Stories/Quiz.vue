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

        <div v-if="hasAnyQuestions">
          <!-- Quiz type selection -->
          <QuizTypeSelector
            v-if="viewMode === 'menu'"
            :questions-by-type="questionsByType"
            @select="startQuizType"
          />

          <!-- Active quiz session -->
          <div v-else>
            <div
              class="flex items-center gap-3 border-b border-gray-100 bg-white px-4 py-3 sm:px-6"
            >
              <button
                type="button"
                @click="backToMenu"
                class="inline-flex items-center gap-1.5 rounded-xl bg-gray-100 px-3 py-2 text-sm font-bold text-gray-700 transition hover:bg-gray-200 active:scale-95"
              >
                <svg
                  class="h-4 w-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2.5"
                    d="M15 19l-7-7 7-7"
                  />
                </svg>
                <span>Đổi bài</span>
              </button>

              <div class="min-w-0 flex-1">
                <div class="flex items-center gap-2">
                  <QuizLessonIcon
                    :name="activeTypeMeta.icon"
                    size="sm"
                    :class="activeTypeMeta.iconColorClass"
                  />
                  <span
                    class="truncate text-sm sm:text-base font-extrabold text-gray-800"
                  >
                    {{ activeTypeMeta.title }}
                  </span>
                </div>
                <div
                  class="mt-1.5 h-2 rounded-full bg-gray-100 overflow-hidden"
                >
                  <div
                    class="h-full rounded-full transition-all duration-300"
                    :class="activeTypeMeta.progressClass"
                    :style="{ width: sessionProgressPercent + '%' }"
                  />
                </div>
              </div>

              <span class="shrink-0 text-xs font-bold text-gray-500">
                {{ currentQuestionIndex + 1 }}/{{ activeQuestions.length }}
              </span>
            </div>

            <Transition
              enter-active-class="transition duration-300 ease-out"
              enter-from-class="opacity-0 translate-y-4"
              enter-to-class="opacity-100 translate-y-0"
              leave-active-class="transition duration-200 ease-in"
              leave-from-class="opacity-100 translate-y-0"
              leave-to-class="opacity-0 -translate-y-4"
              mode="out-in"
            >
              <QuizLessonImageSelection
                v-if="activeQuizType === 'image_selection'"
                :key="`image-${currentQuestion?.id ?? currentQuestionIndex}`"
                :question="activeQuestions[currentQuestionIndex]"
                :saved-answer="currentQuestionSavedAnswer"
                :current-index="currentQuestionIndex"
                :total-questions="activeQuestions.length"
                :video-src="lesson.video?.public_url ?? ''"
                :video-id="lesson.video?.id ?? null"
                @next="goToNextQuestion"
                @previous="goToPreviousQuestion"
                @answered="onQuestionAnswered"
              />

              <QuizLessonUnscrambleWord
                v-else-if="activeQuizType === 'unscramble_word'"
                key="unscramble-session"
                :question="activeQuestions[currentQuestionIndex]"
                :saved-answer="currentQuestionSavedAnswer"
                :current-index="currentQuestionIndex"
                :total-questions="activeQuestions.length"
                :video-src="lesson.video?.public_url ?? ''"
                :video-id="lesson.video?.id ?? null"
                @next="goToNextQuestion"
                @previous="goToPreviousQuestion"
                @answered="onQuestionAnswered"
              />

              <QuizLessonFillBlank
                v-else-if="activeQuizType === 'fill_blank'"
                key="fill-blank-session"
                :question="activeQuestions[currentQuestionIndex]"
                :saved-answer="currentQuestionSavedAnswer"
                :current-index="currentQuestionIndex"
                :total-questions="activeQuestions.length"
                :video-src="lesson.video?.public_url ?? ''"
                :video-id="lesson.video?.id ?? null"
                @next="goToNextQuestion"
                @previous="goToPreviousQuestion"
                @answered="onQuestionAnswered"
              />

              <QuizLessonMultipleChoice
                v-else-if="activeQuizType === 'multiple_choice'"
                key="multiple-choice-session"
                :question="activeQuestions[currentQuestionIndex]"
                :saved-answer="currentQuestionSavedAnswer"
                :current-index="currentQuestionIndex"
                :total-questions="activeQuestions.length"
                :video-src="lesson.video?.public_url ?? ''"
                :video-id="lesson.video?.id ?? null"
                @next="goToNextQuestion"
                @previous="goToPreviousQuestion"
                @answered="onQuestionAnswered"
              />
            </Transition>
          </div>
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
            <StoryLessonBugReport
              :course="course"
              :lesson="lesson"
              :question-id="bugReportQuestionId"
              @submitted="onBugReportSubmitted"
            />
          </div>
        </div>

        <StoryLearningSummary :course="course" :lesson="displayLesson" />
      </div>
    </div>

    <QuizCompletionModal
      :is-open="completionModal.open"
      :quiz-type="completionModal.type"
      :correct-count="completionModal.correctCount"
      :total-questions="completionModal.totalQuestions"
      :score-percentage="completionModal.scorePercentage"
      @save="onCompletionSave"
      @later="onCompletionLater"
    />
  </MasterLayout>
</template>

<script setup>
import { computed, ref, watch } from 'vue';
import axios from 'axios';
import { route } from 'ziggy-js';
import SeoHead from '@/Components/SeoHead.vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import LessonProgressCard from '@/Components/Stories/LessonProgressCard.vue';
import StoryLearningSummary from '@/Components/Stories/StoryLearningSummary.vue';
import StoryLessonBugReport from '@/Components/Stories/StoryLessonBugReport.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import QuizTypeSelector from '@/Components/Stories/QuizLessons/QuizTypeSelector.vue';
import QuizLessonImageSelection from '@/Components/Stories/QuizLessons/QuizLessonImageSelection.vue';
import QuizLessonUnscrambleWord from '@/Components/Stories/QuizLessons/QuizLessonUnscrambleWord.vue';
import QuizLessonFillBlank from '@/Components/Stories/QuizLessons/QuizLessonFillBlank.vue';
import QuizLessonMultipleChoice from '@/Components/Stories/QuizLessons/QuizLessonMultipleChoice.vue';
import QuizLessonIcon from '@/Components/Stories/QuizLessons/QuizLessonIcon.vue';
import QuizCompletionModal from '@/Components/Stories/QuizLessons/QuizCompletionModal.vue';
import {
  QUIZ_TYPE_CONFIG,
  QUIZ_TYPE_KEYS,
  QUIZ_SESSION_LIMITS,
} from '@/Components/Stories/QuizLessons/quizTypeConfig.js';
import { shuffleAndPick } from '@/utils/shuffleAndPick.js';

const QUIZ_TYPES = QUIZ_TYPE_KEYS;

const ICON_COLOR_CLASSES = {
  image_selection: 'text-sky-600',
  unscramble_word: 'text-amber-600',
  fill_blank: 'text-emerald-600',
  multiple_choice: 'text-purple-600',
};

const props = defineProps({
  course: Object,
  lesson: Object,
});

const activeTab = 'quiz';
const viewMode = ref('menu');
const activeQuizType = ref(null);
const activeSessionQuestions = ref([]);
const currentQuestionIndex = ref(0);
const answerResults = ref({});
const handledFinalSteps = ref({});
const localStoryHistory = ref(props.lesson?.story_history ?? null);
const completionModal = ref({
  open: false,
  type: null,
  correctCount: 0,
  totalQuestions: 0,
  scorePercentage: 0,
});

const displayLesson = computed(() => ({
  ...props.lesson,
  story_history: localStoryHistory.value,
}));

const updateLocalStoryHistory = history => {
  localStoryHistory.value = history;
};

const localQuestions = ref([...(props.lesson?.quiz?.questions ?? [])]);

watch(
  () => props.lesson?.quiz?.questions,
  nextQuestions => {
    localQuestions.value = [...(nextQuestions ?? [])];
  }
);

const questions = computed(() => localQuestions.value);

const questionsByType = computed(() => {
  const grouped = Object.fromEntries(QUIZ_TYPES.map(type => [type, []]));

  questions.value.forEach(question => {
    const type = question?.question_type;
    if (grouped[type]) {
      grouped[type].push(question);
    }
  });

  return grouped;
});

const hasAnyQuestions = computed(() => questions.value.length > 0);

const activeQuestions = computed(() => activeSessionQuestions.value);

const currentQuestion = computed(
  () => activeQuestions.value[currentQuestionIndex.value] ?? null
);

const activeTypeMeta = computed(() => {
  const config =
    QUIZ_TYPE_CONFIG[activeQuizType.value] ?? QUIZ_TYPE_CONFIG.image_selection;

  return {
    ...config,
    iconColorClass: ICON_COLOR_CLASSES[activeQuizType.value] ?? 'text-sky-600',
  };
});

const sessionProgressPercent = computed(() => {
  const total = activeQuestions.value.length;
  if (total === 0) {
    return 0;
  }
  return ((currentQuestionIndex.value + 1) / total) * 100;
});

const getQuestionKey = (question, index) => {
  return question?.id ?? `index-${index}`;
};

const getTypeAnswerResults = type => {
  if (!answerResults.value[type]) {
    answerResults.value[type] = {};
  }
  return answerResults.value[type];
};

const currentQuestionSavedAnswer = computed(() => {
  const question = activeQuestions.value[currentQuestionIndex.value];
  if (!question || !activeQuizType.value) {
    return null;
  }

  const key = getQuestionKey(question, currentQuestionIndex.value);
  return getTypeAnswerResults(activeQuizType.value)[key] ?? null;
});

const bugReportQuestionId = computed(() => {
  if (viewMode.value !== 'quiz') {
    return null;
  }

  const question = activeQuestions.value[currentQuestionIndex.value];
  return question?.id ?? null;
});

const getSessionQuestionsForType = type => {
  if (
    type === activeQuizType.value &&
    activeSessionQuestions.value.length > 0
  ) {
    return activeSessionQuestions.value;
  }

  const pool = questionsByType.value[type] ?? [];
  const limit = QUIZ_SESSION_LIMITS[type];

  return limit ? shuffleAndPick(pool, limit) : pool;
};

const getTypeCorrectCount = (type, sessionQuestions = null) => {
  const typeQuestions = sessionQuestions ?? getSessionQuestionsForType(type);
  return typeQuestions.filter((question, index) => {
    const key = getQuestionKey(question, index);
    return getTypeAnswerResults(type)[key]?.isCorrect === true;
  }).length;
};

const getTypeScore = (type, sessionQuestions = null) => {
  const typeQuestions = sessionQuestions ?? getSessionQuestionsForType(type);
  if (typeQuestions.length === 0) {
    return 0;
  }
  return (
    (getTypeCorrectCount(type, typeQuestions) / typeQuestions.length) * 100
  );
};

const startQuizType = type => {
  const pool = questionsByType.value[type] ?? [];
  if (pool.length === 0) {
    return;
  }

  const limit = QUIZ_SESSION_LIMITS[type];
  activeSessionQuestions.value = limit
    ? shuffleAndPick(pool, limit)
    : [...pool];
  answerResults.value[type] = {};
  handledFinalSteps.value[type] = false;

  activeQuizType.value = type;
  viewMode.value = 'quiz';
  currentQuestionIndex.value = 0;
};

const backToMenu = () => {
  viewMode.value = 'menu';
  activeQuizType.value = null;
  activeSessionQuestions.value = [];
  currentQuestionIndex.value = 0;
};

const removeAnswerResultForQuestion = (question, index) => {
  if (!activeQuizType.value || !question) {
    return;
  }

  const typeResults = getTypeAnswerResults(activeQuizType.value);
  delete typeResults[getQuestionKey(question, index)];
  delete typeResults[question.id];
};

const onBugReportSubmitted = payload => {
  const reportedId = Number(payload?.questionId);
  if (!Number.isFinite(reportedId) || reportedId <= 0) {
    return;
  }

  const reportedIndex = activeSessionQuestions.value.findIndex(
    question => Number(question?.id) === reportedId
  );
  const reportedQuestion =
    reportedIndex >= 0
      ? activeSessionQuestions.value[reportedIndex]
      : localQuestions.value.find(
          question => Number(question?.id) === reportedId
        );

  removeAnswerResultForQuestion(reportedQuestion, reportedIndex);

  localQuestions.value = localQuestions.value.filter(
    question => Number(question?.id) !== reportedId
  );

  if (viewMode.value !== 'quiz') {
    return;
  }

  activeSessionQuestions.value = activeSessionQuestions.value.filter(
    question => Number(question?.id) !== reportedId
  );

  if (activeSessionQuestions.value.length === 0) {
    backToMenu();
    return;
  }

  if (currentQuestionIndex.value >= activeSessionQuestions.value.length) {
    currentQuestionIndex.value = activeSessionQuestions.value.length - 1;
  }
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

const handleTypeFinalStep = type => {
  const sessionQuestions = [...activeSessionQuestions.value];
  const correctCount = getTypeCorrectCount(type, sessionQuestions);
  const totalQuestions = sessionQuestions.length;
  const scorePercentage = Math.round(getTypeScore(type, sessionQuestions));

  completionModal.value = {
    open: true,
    type,
    correctCount,
    totalQuestions,
    scorePercentage,
  };
};

const onCompletionSave = async () => {
  completionModal.value.open = false;
  await updateQuizProgress();
  backToMenu();
};

const onCompletionLater = () => {
  completionModal.value.open = false;
  backToMenu();
};

const onQuestionAnswered = async payload => {
  if (!activeQuizType.value) {
    return;
  }

  const type = activeQuizType.value;
  const question = activeQuestions.value[payload.index];
  const key = getQuestionKey(question, payload.index);
  const typeResults = getTypeAnswerResults(type);

  if (typeResults[key]) {
    return;
  }

  typeResults[key] = payload;

  const answeredCount = Object.keys(typeResults).length;
  const isOnLastQuestion = payload.index === activeQuestions.value.length - 1;
  const isLastQuestion =
    isOnLastQuestion && answeredCount >= activeQuestions.value.length;

  if (isLastQuestion && !handledFinalSteps.value[type]) {
    handledFinalSteps.value[type] = true;
    handleTypeFinalStep(type);
  }
};

const goToNextQuestion = () => {
  const targetIndex = currentQuestionIndex.value + 1;
  if (targetIndex < activeQuestions.value.length) {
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
