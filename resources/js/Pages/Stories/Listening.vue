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
            <div
              class="flex min-w-0 flex-1 items-center gap-2 overflow-x-auto pb-0.5 [-ms-overflow-style:none] [scrollbar-width:none] sm:flex-wrap sm:overflow-visible sm:pb-0 [&::-webkit-scrollbar]:hidden"
            >
              <button
                type="button"
                aria-label="Listening"
                class="shrink-0 rounded-2xl border px-2 py-2 text-xs font-extrabold transition-colors sm:px-3 sm:text-sm md:text-base flex items-center justify-center gap-1.5 sm:gap-2 touch-manipulation"
                :class="
                  activeTab === 'listening'
                    ? 'bg-sky-500 text-white border-sky-500'
                    : 'bg-white text-gray-800 border-gray-200 hover:bg-sky-50 hover:border-sky-200'
                "
                @click="activeTab = 'listening'"
              >
                <span
                  class="flex h-8 w-8 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-9 sm:w-9"
                >
                  <svg
                    class="h-4 w-4 sm:h-5 sm:w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M4 12a8 8 0 0116 0v5a2 2 0 01-2 2h-1v-7h1a1 1 0 011 1v4"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M4 12v5a2 2 0 002 2h1v-7H6a1 1 0 00-1 1v4"
                    />
                  </svg>
                </span>
                <span class="hidden whitespace-nowrap sm:inline"
                  >Listening</span
                >
              </button>
              <button
                type="button"
                aria-label="Reading"
                class="shrink-0 rounded-2xl border px-2 py-2 text-xs font-extrabold transition-colors sm:px-3 sm:text-sm md:text-base flex items-center justify-center gap-1.5 sm:gap-2 touch-manipulation"
                :class="
                  activeTab === 'reading'
                    ? 'bg-emerald-500 text-white border-emerald-500'
                    : 'bg-white text-gray-800 border-gray-200 hover:bg-emerald-50 hover:border-emerald-200'
                "
                @click="activeTab = 'reading'"
              >
                <span
                  class="flex h-8 w-8 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-9 sm:w-9"
                >
                  <svg
                    class="h-4 w-4 sm:h-5 sm:w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79"
                    />
                  </svg>
                </span>
                <span class="hidden whitespace-nowrap sm:inline">Reading</span>
              </button>
              <button
                type="button"
                aria-label="Quiz"
                class="shrink-0 rounded-2xl border px-2 py-2 text-xs font-extrabold transition-colors sm:px-3 sm:text-sm md:text-base flex items-center justify-center gap-1.5 sm:gap-2 touch-manipulation"
                :class="
                  activeTab === 'quiz'
                    ? 'bg-violet-500 text-white border-violet-500'
                    : 'bg-white text-gray-800 border-gray-200 hover:bg-violet-50 hover:border-violet-200'
                "
                @click="activeTab = 'quiz'"
              >
                <span
                  class="flex h-8 w-8 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-9 sm:w-9"
                >
                  <svg
                    class="h-4 w-4 sm:h-5 sm:w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 7h6"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 11h6"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 15h4"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M8 5h8a2 2 0 012 2v12a2 2 0 01-2 2H8a2 2 0 01-2-2V7a2 2 0 012-2z"
                    />
                  </svg>
                </span>
                <span class="hidden whitespace-nowrap sm:inline">Quiz</span>
              </button>
              <button
                type="button"
                aria-label="Game"
                class="shrink-0 rounded-2xl border px-2 py-2 text-xs font-extrabold transition-colors sm:px-3 sm:text-sm md:text-base flex items-center justify-center gap-1.5 sm:gap-2 touch-manipulation"
                :class="
                  activeTab === 'game'
                    ? 'bg-amber-500 text-white border-amber-500'
                    : 'bg-white text-gray-800 border-gray-200 hover:bg-amber-50 hover:border-amber-200'
                "
                @click="activeTab = 'game'"
              >
                <span
                  class="flex h-8 w-8 shrink-0 items-center justify-center rounded-2xl bg-white/20 sm:h-9 sm:w-9"
                >
                  <svg
                    class="h-4 w-4 sm:h-5 sm:w-5"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M7 12h3l1-2h2l1 2h3"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M7 12v4a2 2 0 002 2h6a2 2 0 002-2v-4"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M9 10l-1-2H6l1 2"
                    />
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      d="M15 10l1-2h2l-1 2"
                    />
                  </svg>
                </span>
                <span class="hidden whitespace-nowrap sm:inline">Game</span>
              </button>
            </div>

            <div
              class="flex shrink-0 items-center pl-0.5 sm:ml-auto sm:pl-1"
              title="Lặp lại video đang nghe (không chuyển bài)"
            >
              <button
                type="button"
                role="switch"
                :aria-checked="repeatOneEnabled"
                :aria-label="
                  repeatOneEnabled ? 'Tắt lặp lại video' : 'Bật lặp lại video'
                "
                class="inline-flex min-h-[44px] min-w-[44px] shrink-0 cursor-pointer items-center gap-1.5 rounded-xl border px-2.5 sm:px-2.5 transition-colors focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-1 touch-manipulation"
                :class="
                  repeatOneEnabled
                    ? 'border-blue-600 bg-blue-50 text-blue-600 hover:bg-blue-100'
                    : 'border-gray-200 bg-white text-gray-500 hover:border-gray-300 hover:bg-gray-50'
                "
                @click="toggleRepeatOne"
              >
                <svg
                  class="h-6 w-6 shrink-0"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  aria-hidden="true"
                >
                  <polyline points="17 1 21 5 17 9" />
                  <path d="M3 11V9a4 4 0 0 1 4-4h14" />
                  <polyline points="7 23 3 19 7 15" />
                  <path d="M21 13v2a4 4 0 0 1-4 4H3" />
                  <text
                    x="12"
                    y="15.5"
                    font-size="8"
                    font-weight="700"
                    text-anchor="middle"
                    fill="currentColor"
                    stroke="none"
                    font-family="system-ui, sans-serif"
                  >
                    1
                  </text>
                </svg>
                <span
                  class="hidden text-[11px] font-medium leading-none whitespace-nowrap sm:inline sm:text-xs"
                  >Repeat</span
                >
              </button>
            </div>
          </div>
        </div>

        <div>
          <div>
            <div
              v-if="lesson.video?.public_url"
              class="relative w-full bg-black overflow-hidden aspect-video"
            >
              <div
                v-show="isVideoLoading"
                class="absolute inset-0 grid place-items-center bg-black/70"
              >
                <div class="flex flex-col items-center gap-3">
                  <svg
                    class="h-12 w-12 text-white animate-spin"
                    viewBox="0 0 24 24"
                    fill="none"
                  >
                    <circle
                      class="opacity-25"
                      cx="12"
                      cy="12"
                      r="10"
                      stroke="currentColor"
                      stroke-width="4"
                    />
                    <path
                      class="opacity-90"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"
                    />
                  </svg>
                  <div class="text-white/90 text-sm font-semibold">
                    Loading...
                  </div>
                </div>
              </div>

              <video
                :key="String(lesson.id)"
                ref="videoRef"
                class="absolute inset-0 w-full h-full"
                :class="isVideoLoading ? 'opacity-0' : 'opacity-100'"
                controls
                autoplay
                :loop="repeatOneEnabled"
                controlsList="nodownload"
                disablePictureInPicture
                playsinline
                preload="auto"
                :src="lesson.video.public_url"
                @loadstart="handleLoadStart"
                @loadeddata="handleLoaded"
                @canplay="handleLoaded"
                @error="handleVideoError"
                @play="isPlaying = true"
                @pause="isPlaying = false"
                @ended="handleVideoEnded"
              />
            </div>

            <div v-else class="text-gray-500">
              Không tìm thấy link video cho lesson này.
            </div>
          </div>
        </div>
      </div>

      <div
        v-if="lesson.video?.public_url && lesson.name"
        class="mt-3 px-0 sm:px-0 sm:pt-1"
      >
        <div class="flex flex-wrap items-center gap-x-2 gap-y-2 sm:gap-x-3">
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
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import {
  computed,
  nextTick,
  onBeforeUnmount,
  onMounted,
  ref,
  watch,
} from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import {
  lessonDocumentTitle,
  lessonMetaDescription,
} from '@/composables/seo.js';
import {
  pauseOtherVideos,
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

const pageTitle = computed(() =>
  lessonDocumentTitle(props.course, props.lesson)
);
const metaDescription = computed(() =>
  lessonMetaDescription(props.course, props.lesson)
);

/** Nhãn level (tags gắn khóa, cùng ý Index.vue) */
const levelTagsForCourse = course => {
  const tags = course?.tags;
  if (!Array.isArray(tags) || tags.length === 0) {
    return [];
  }
  return tags;
};

const videoRef = ref(null);
const isPlaying = ref(false);
const activeTab = ref('listening');
const isVideoLoading = ref(true);

const { autoNextLessonEnabled } = useStoryVideoAutoNextLesson();
const { repeatOneEnabled, toggleRepeatOne } = useStoryVideoRepeatOne();

function playWhenReady() {
  const el = videoRef.value;
  if (!el) {
    return;
  }
  pauseOtherVideos(el);
  const run = () => {
    pauseOtherVideos(el);
    el.play()
      .then(() => {
        isPlaying.value = true;
      })
      .catch(() => {
        isPlaying.value = false;
      });
  };
  if (el.readyState >= 2) {
    run();
  } else {
    el.addEventListener('canplay', run, { once: true });
  }
}

watch(
  () => props.lesson?.id,
  (newId, oldId) => {
    if (oldId === undefined) {
      return;
    }
    if (String(newId) === String(oldId)) {
      return;
    }
    isVideoLoading.value = true;
    nextTick(() => {
      requestAnimationFrame(() => {
        playWhenReady();
      });
    });
  }
);

const handleVideoEnded = () => {
  isPlaying.value = false;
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
      const el = videoRef.value;
      if (!el) {
        return;
      }
      el.currentTime = 0;
      el.play().catch(() => {});
    });
    return;
  }
  router.visit(
    route('stories.listening', {
      course: props.course.slug,
      lesson: next.id,
    })
  );
};

const handleLoadStart = () => {
  isVideoLoading.value = true;
};

const handleLoaded = () => {
  isVideoLoading.value = false;
};

const handleVideoError = () => {
  isVideoLoading.value = false;
};

onMounted(async () => {
  isVideoLoading.value = true;

  await nextTick();
  await nextTick();
  requestAnimationFrame(() => {
    playWhenReady();
  });
});

onBeforeUnmount(() => {
  isPlaying.value = false;
  stopAndResetAllVideos();
});
</script>
