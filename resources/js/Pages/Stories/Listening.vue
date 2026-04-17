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

        <div>
          <div>
            <StoryVideoPlayer
              v-if="lesson.video?.public_url"
              :key="String(lesson.id)"
              ref="playerRef"
              :src="lesson.video.public_url"
              :loop="repeatOneEnabled"
              @ended="handleVideoEnded"
              @timeupdate="handlePlayerTimeUpdate"
              @prev-lesson="handlePrevLesson"
              @next-lesson="handleNextLesson"
              :is-repeat-enabled="repeatOneEnabled"
              @toggle-repeat="toggleRepeatOne"
            >
              <track
                v-if="subtitleVttSrc"
                default
                kind="subtitles"
                srclang="en"
                label="English"
                :src="subtitleVttSrc"
              />
            </StoryVideoPlayer>

            <div v-else class="text-gray-500">
              Không tìm thấy link video cho lesson này.
            </div>
          </div>
        </div>
      </div>

      <!-- Các bước luyện tập (Từ VTT) -->
      <StoryVideoSteps
        v-if="activeTab === 'listening' && localVideoSteps.length > 0"
        :video-id="lesson.video.id"
        :steps="localVideoSteps"
        :video-src="lesson.video.public_url"
        :subtitle-src="subtitleVttSrc"
        :current-time-sec="currentPlayerTimeSec"
        @seek-and-play="handleSeekAndPlay"
        @pause="handlePause"
        @update:steps="onVideoStepsUpdated"
      />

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
          <div class="flex items-center gap-2">
            <LessonProgressCard
              :course="course"
              :lesson="displayLesson"
              activity-key="listening"
              activity-label="Listening"
              @history-updated="updateLocalStoryHistory"
            />
            <button
              @click="showBugReportModal = true"
              class="shrink-0 inline-flex items-center justify-center gap-1.5 rounded-lg px-3 py-2 text-red-500 transition-colors hover:bg-red-50 hover:text-red-600"
              title="Báo cáo lỗi"
            >
              <svg
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
              <span class="text-sm font-medium">Báo lỗi</span>
            </button>
          </div>
        </div>

        <StoryLearningSummary :course="course" :lesson="displayLesson" />
      </div>
    </div>

    <!-- Bug Report Modal -->
    <BugReportModal
      :show="showBugReportModal"
      :course-id="lesson.course_id || course.id"
      :lesson-id="lesson.id"
      :screen-url="currentPageUrl"
      :course-name="course.name"
      :lesson-name="lesson.name"
      @close="showBugReportModal = false"
    />
  </MasterLayout>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import LessonProgressCard from '@/Components/Stories/LessonProgressCard.vue';
import StoryLearningSummary from '@/Components/Stories/StoryLearningSummary.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import StoryVideoPlayer from '@/Components/Stories/StoryVideoPlayer.vue';
import StoryVideoSteps from '@/Components/Stories/StoryVideoSteps.vue';
import BugReportModal from '@/Components/BugReportModal.vue';
import {
  lessonDocumentTitle,
  lessonMetaDescription,
} from '@/composables/seo.js';
import {
  stopAndResetAllVideos,
  useStoryExclusiveVideoPlayback,
} from '@/composables/useStoryExclusiveVideo';
import { useStoryVideoAutoNextLesson } from '@/composables/useStoryVideoAutoNextLesson';
import { useStoryVideoRepeatOne } from '@/composables/useStoryVideoRepeatOne';

useStoryExclusiveVideoPlayback();

const props = defineProps({
  course: Object,
  lesson: Object,
});

const showBugReportModal = ref(false);
const localStoryHistory = ref(props.lesson?.story_history ?? null);

const cloneVideoSteps = raw =>
  Array.isArray(raw) ? raw.map(s => ({ ...s })) : [];

const localVideoSteps = ref(cloneVideoSteps(props.lesson?.video?.video_steps));

watch(
  () => props.lesson?.id,
  () => {
    localVideoSteps.value = cloneVideoSteps(props.lesson?.video?.video_steps);
  }
);

const onVideoStepsUpdated = steps => {
  localVideoSteps.value = cloneVideoSteps(steps);
};

const pageTitle = computed(() =>
  lessonDocumentTitle(props.course, props.lesson)
);
const metaDescription = computed(() =>
  lessonMetaDescription(props.course, props.lesson)
);

const displayLesson = computed(() => {
  const lesson = props.lesson;
  if (!lesson?.video) {
    return {
      ...lesson,
      story_history: localStoryHistory.value,
    };
  }
  return {
    ...lesson,
    story_history: localStoryHistory.value,
    video: {
      ...lesson.video,
      video_steps: localVideoSteps.value,
    },
  };
});

const updateLocalStoryHistory = history => {
  localStoryHistory.value = history;
};

const subtitleVttSrc = computed(() => {
  const raw = props.lesson?.video?.subtitle_vtt;
  if (typeof raw !== 'string') {
    return '';
  }

  const src = raw.trim();

  return src === '' ? '' : src;
});

/** Nhãn level (tags gắn khóa, cùng ý Index.vue) */
const levelTagsForCourse = course => {
  const tags = course?.tags;
  if (!Array.isArray(tags) || tags.length === 0) {
    return [];
  }
  return tags;
};

const currentPageUrl = computed(() => {
  if (typeof window !== 'undefined') {
    return window.location.href;
  }
  return '';
});

const playerRef = ref(null);
const activeTab = 'listening';

const currentPlayerTimeSec = ref(0);

const handlePlayerTimeUpdate = currentTimeSec => {
  currentPlayerTimeSec.value = currentTimeSec;
};

const handleSeekAndPlay = startSec => {
  if (playerRef.value) {
    if (typeof playerRef.value.playFromStep === 'function') {
      playerRef.value.playFromStep(startSec);
      return;
    }

    playerRef.value.currentTime(startSec);
    playerRef.value.play();
  }
};

const handlePause = () => {
  if (playerRef.value) {
    playerRef.value.pause();
  }
};

const navigateToLesson = lessonId => {
  router.visit(
    route('stories.listening', {
      course: props.course.slug,
      lesson: lessonId,
    })
  );
};

const handlePrevLesson = () => {
  const lessons = props.course?.lessons ?? [];
  if (lessons.length === 0) return;

  const idx = lessons.findIndex(l => String(l.id) === String(props.lesson.id));
  if (idx <= 0) return; // Không có lesson trước

  const prev = lessons[idx - 1];
  navigateToLesson(prev.id);
};

const handleNextLesson = () => {
  const lessons = props.course?.lessons ?? [];
  if (lessons.length === 0) return;

  const idx = lessons.findIndex(l => String(l.id) === String(props.lesson.id));
  if (idx < 0 || idx >= lessons.length - 1) return; // Không có lesson tiếp theo

  const next = lessons[idx + 1];
  navigateToLesson(next.id);
};

const { autoNextLessonEnabled } = useStoryVideoAutoNextLesson();
const { repeatOneEnabled, toggleRepeatOne } = useStoryVideoRepeatOne();

const handleVideoEnded = () => {
  if (repeatOneEnabled.value) {
    return;
  }
  if (!autoNextLessonEnabled.value) {
    return;
  }
  const lessons = props.course?.lessons ?? [];
  if (lessons.length === 0) {
    return;
  }
  const idx = lessons.findIndex(l => String(l.id) === String(props.lesson.id));
  if (idx < 0) {
    return;
  }
  const next = idx < lessons.length - 1 ? lessons[idx + 1] : lessons[0];
  if (String(next.id) === String(props.lesson.id)) {
    nextTick(() => {
      const player = playerRef.value;
      if (!player) {
        return;
      }
      player.currentTime(0);
      player.play();
    });
    return;
  }
  navigateToLesson(next.id);
};

onBeforeUnmount(() => {
  stopAndResetAllVideos();
});
</script>
