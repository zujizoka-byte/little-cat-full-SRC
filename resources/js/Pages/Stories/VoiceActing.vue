<template>
  <SeoHead :title="pageTitle" :description="metaDescription" />
  <!-- Mobile (TikTok-like) immersive view -->
  <div v-if="isMobile" class="fixed inset-0 z-[80] bg-black">
    <StoryVoiceActingStudio
      ref="studioRef"
      :course-slug="course.slug"
      :lesson-id="lesson.id"
      :video-src="voiceActingVideoSrc"
      :subtitle-src="subtitleVttSrc"
      :user-avatar="userAvatar"
    />
    <div
      class="absolute inset-x-0 bottom-0 z-[95] border-t border-white/10 bg-black/90"
      :style="{
        paddingBottom: 'max(0.5rem, env(safe-area-inset-bottom))',
        paddingTop: '0.5rem',
        paddingLeft: '0.75rem',
        paddingRight: '0.75rem',
      }"
    >
      <div class="flex min-w-0 flex-nowrap items-center justify-end gap-2">
        <LessonProgressCard
          :course="course"
          :lesson="displayLesson"
          activity-key="voice_acting"
          activity-label="Voice Acting"
          @history-updated="updateLocalStoryHistory"
        />
        <StoryLessonBugReport
          :course="course"
          :lesson="lesson"
          compact
          class="shrink-0"
        />
      </div>
    </div>
  </div>

  <!-- Desktop / Tablet view (existing layout) -->
  <MasterLayout v-else>
    <template #sidebar>
      <StoryLesson :course="course" :active-lesson-id="lesson.id" />
    </template>

    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <div
        class="overflow-hidden border-x-0 border-t-0 border-b border-gray-100 bg-white sm:rounded-xl sm:border sm:border-gray-100 -mx-3 sm:mx-0"
      >
        <div
          class="border-b border-gray-100 bg-gradient-to-r from-rose-50 via-white to-sky-50 p-2 sm:p-2.5"
        >
          <div
            class="flex flex-row flex-nowrap items-center gap-2 sm:flex-wrap sm:items-center sm:justify-between sm:gap-2"
          >
            <StoryModeTabs
              :active-tab="activeTab"
              :course="course"
              :lesson="lesson"
            />

            <button
              type="button"
              class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-white/90 text-slate-700 shadow-sm ring-1 ring-slate-200 transition hover:bg-white"
              aria-label="Huong dan long tieng"
              @click="openGuide"
            >
              <svg
                class="h-5 w-5"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
              >
                <circle cx="12" cy="12" r="10" />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M9.09 9a3 3 0 015.82 1c0 2-3 2-3 4"
                />
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  d="M12 17h.01"
                />
              </svg>
            </button>
          </div>
        </div>

        <StoryVoiceActingStudio
          ref="studioRef"
          :course-slug="course.slug"
          :lesson-id="lesson.id"
          :video-src="voiceActingVideoSrc"
          :subtitle-src="subtitleVttSrc"
          :user-avatar="userAvatar"
        />
      </div>

      <div class="mt-3 px-0 sm:px-0 sm:pt-1">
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
              activity-key="voice_acting"
              activity-label="Voice Acting"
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
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SeoHead from '@/Components/SeoHead.vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import LessonProgressCard from '@/Components/Stories/LessonProgressCard.vue';
import StoryLearningSummary from '@/Components/Stories/StoryLearningSummary.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import StoryLessonBugReport from '@/Components/Stories/StoryLessonBugReport.vue';
import StoryVoiceActingStudio from '@/Components/Stories/StoryVoiceActingStudio.vue';

const props = defineProps({
  course: Object,
  lesson: Object,
});

const activeTab = 'voice-acting';
const studioRef = ref(null);
const page = usePage();
const userAvatar = computed(() => page.props.auth?.user?.avatar || '');
const localStoryHistory = ref(props.lesson?.story_history ?? null);
const isMobile = ref(false);

let mq = null;
let mqHandler = null;

onMounted(() => {
  if (typeof window === 'undefined') {
    return;
  }
  mq = window.matchMedia('(max-width: 767px)');
  mqHandler = () => {
    isMobile.value = !!mq?.matches;
  };
  mqHandler();
  mq.addEventListener?.('change', mqHandler);
});

onBeforeUnmount(() => {
  mq?.removeEventListener?.('change', mqHandler);
  mq = null;
  mqHandler = null;
});

const displayLesson = computed(() => ({
  ...props.lesson,
  story_history: localStoryHistory.value,
}));

const updateLocalStoryHistory = history => {
  localStoryHistory.value = history;
};

const openGuide = () => {
  studioRef.value?.openGuide?.();
};

const levelTagsForCourse = course => {
  const tags = course?.tags;
  if (!Array.isArray(tags) || tags.length === 0) {
    return [];
  }
  return tags;
};

const voiceActingVideoSrc = computed(
  () => props.lesson?.video?.voice_acting_public_url || ''
);

const subtitleVttSrc = computed(() => {
  const raw = props.lesson?.video?.subtitle_vtt;
  if (typeof raw !== 'string') {
    return '';
  }

  const src = raw.trim();

  return src === '' ? '' : src;
});

const pageTitle = computed(
  () => `${props.lesson?.name ?? 'Voice Acting'} - Voice Acting - Stories`
);

const metaDescription = computed(
  () => `Practice voice acting with ${props.lesson?.name ?? 'this lesson'}`
);
</script>
