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

            <!-- Reading Mode Toggle -->
            <div
              class="flex items-center gap-1 rounded-xl bg-gray-100/80 p-1 sm:gap-1.5"
            >
              <button
                @click="readingMode = 'text'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition-all sm:px-4 sm:text-sm"
                :class="
                  readingMode === 'text'
                    ? 'bg-white text-sky-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'
                "
              >
                <svg
                  class="h-3.5 w-3.5 sm:h-4 sm:w-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 6h16M4 12h16M4 18h7"
                  />
                </svg>
                <span class="whitespace-nowrap">Text</span>
              </button>
              <button
                @click="readingMode = 'image'"
                class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-bold transition-all sm:px-4 sm:text-sm"
                :class="
                  readingMode === 'image'
                    ? 'bg-white text-sky-600 shadow-sm'
                    : 'text-gray-500 hover:text-gray-700'
                "
              >
                <svg
                  class="h-3.5 w-3.5 sm:h-4 sm:w-4"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                  />
                </svg>
                <span class="whitespace-nowrap">Image</span>
              </button>
            </div>
          </div>
        </div>

        <div>
          <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 translate-y-4"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition duration-200 ease-in"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 -translate-y-4"
            mode="out-in"
          >
            <div :key="readingMode">
              <StoryReadingText
                v-if="readingMode === 'text'"
                :steps="lesson.video?.video_steps ?? []"
                :video-src="lesson.video?.public_url ?? ''"
                :initial-translations="translations"
                translatable-type="lesson"
                :translatable-id="lesson.id"
              />
              <StoryReadingImage
                v-else
                :steps="lesson.video?.video_steps ?? []"
                :video-src="lesson.video?.public_url ?? ''"
              />
            </div>
          </Transition>
        </div>
      </div>

      <div
        v-if="lesson.video?.public_url && lesson.name"
        class="mt-3 px-0 sm:px-0 sm:pt-1"
      >
        <div
          class="flex flex-wrap items-center justify-between gap-x-2 gap-y-2 sm:gap-x-3"
        >
          <div class="flex items-center gap-x-2 gap-y-2 min-w-0 flex-1">
            <div
              v-if="levelTagsForCourse(course).length"
              class="flex shrink-0 flex-wrap items-center gap-1.5"
            >
              <span
                v-for="tag in levelTagsForCourse(course)"
                :key="tag.id"
                class="inline-flex items-center rounded-md bg-red-600 px-2.5 py-1 text-xs font-semibold text-white shadow-sm ring-1 ring-red-700/30 sm:text-sm"
              >
                {{ tag.name }}
              </span>
            </div>
            <h1
              class="min-w-0 flex-1 text-xl font-semibold leading-snug tracking-tight text-gray-900 sm:text-2xl sm:leading-tight"
            >
              {{ lesson.name }}
            </h1>
          </div>
          <div class="flex shrink-0 items-center gap-2">
            <LessonProgressCard
              :course="course"
              :lesson="displayLesson"
              activity-key="reading"
              activity-label="Reading"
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
import SeoHead from '@/Components/SeoHead.vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import LessonProgressCard from '@/Components/Stories/LessonProgressCard.vue';
import StoryLearningSummary from '@/Components/Stories/StoryLearningSummary.vue';
import StoryLessonBugReport from '@/Components/Stories/StoryLessonBugReport.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import StoryReadingText from '@/Components/Stories/StoryReadingText.vue';
import StoryReadingImage from '@/Components/Stories/StoryReadingImage.vue';

const props = defineProps({
  course: Object,
  lesson: Object,
  translations: {
    type: Object,
    default: () => ({}),
  },
});

const activeTab = 'reading';
const readingMode = ref('text');
const localStoryHistory = ref(props.lesson?.story_history ?? null);

const displayLesson = computed(() => ({
  ...props.lesson,
  story_history: localStoryHistory.value,
}));

const updateLocalStoryHistory = history => {
  localStoryHistory.value = history;
};

const levelTagsForCourse = course => {
  const tags = course?.tags;
  if (!Array.isArray(tags) || tags.length === 0) {
    return [];
  }
  return tags;
};

const pageTitle = computed(
  () => `${props.lesson?.name ?? 'Reading'} - Stories`
);
const metaDescription = computed(
  () => `Read and learn from ${props.lesson?.name ?? 'this lesson'}`
);
</script>
