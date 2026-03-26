<template>
  <MasterLayout>
    <template #sidebar>
      <StoryLesson
        :course="course"
        :active-lesson-id="lesson.id"
        :is-playing="isPlaying"
      />
    </template>

    <div class="pb-12">
      <div
        class="overflow-hidden bg-white rounded-2xl border border-gray-100 shadow-sm"
      >
        <div
          class="p-4 sm:p-6 border-b border-gray-100 bg-gradient-to-r from-sky-50 via-white to-amber-50"
        >
          <div class="flex flex-wrap gap-3 items-center">
            <button
              type="button"
              class="px-3 py-2 rounded-2xl text-sm sm:text-base font-extrabold border transition-all shadow-sm flex items-center gap-2"
              :class="
                activeTab === 'listening'
                  ? 'bg-sky-500 text-white border-sky-500 shadow-sky-200'
                  : 'bg-white text-gray-800 border-gray-200 hover:bg-sky-50 hover:border-sky-200'
              "
              @click="activeTab = 'listening'"
            >
              <span
                class="h-9 w-9 rounded-2xl bg-white/20 flex items-center justify-center"
              >
                <svg
                  class="h-5 w-5"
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
              Listening
            </button>
            <button
              type="button"
              class="px-3 py-2 rounded-2xl text-sm sm:text-base font-extrabold border transition-all shadow-sm flex items-center gap-2"
              :class="
                activeTab === 'reading'
                  ? 'bg-emerald-500 text-white border-emerald-500 shadow-emerald-200'
                  : 'bg-white text-gray-800 border-gray-200 hover:bg-emerald-50 hover:border-emerald-200'
              "
              @click="activeTab = 'reading'"
            >
              <span
                class="h-9 w-9 rounded-2xl bg-white/20 flex items-center justify-center"
              >
                <svg
                  class="h-5 w-5"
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
              Reading
            </button>
            <button
              type="button"
              class="px-3 py-2 rounded-2xl text-sm sm:text-base font-extrabold border transition-all shadow-sm flex items-center gap-2"
              :class="
                activeTab === 'quiz'
                  ? 'bg-violet-500 text-white border-violet-500 shadow-violet-200'
                  : 'bg-white text-gray-800 border-gray-200 hover:bg-violet-50 hover:border-violet-200'
              "
              @click="activeTab = 'quiz'"
            >
              <span
                class="h-9 w-9 rounded-2xl bg-white/20 flex items-center justify-center"
              >
                <svg
                  class="h-5 w-5"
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
              Quiz
            </button>
            <button
              type="button"
              class="px-3 py-2 rounded-2xl text-sm sm:text-base font-extrabold border transition-all shadow-sm flex items-center gap-2"
              :class="
                activeTab === 'game'
                  ? 'bg-amber-500 text-white border-amber-500 shadow-amber-200'
                  : 'bg-white text-gray-800 border-gray-200 hover:bg-amber-50 hover:border-amber-200'
              "
              @click="activeTab = 'game'"
            >
              <span
                class="h-9 w-9 rounded-2xl bg-white/20 flex items-center justify-center"
              >
                <svg
                  class="h-5 w-5"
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
              Game
            </button>
          </div>
        </div>

        <div class="">
          <div class="">
            <div
              v-if="lesson.video?.public_url"
              class="bg-black overflow-hidden"
            >
              <video
                ref="videoRef"
                class="w-full h-auto"
                controls
                autoplay
                controlsList="nodownload"
                disablePictureInPicture
                playsinline
                preload="metadata"
                :src="lesson.video.public_url"
                @play="isPlaying = true"
                @pause="isPlaying = false"
                @ended="isPlaying = false"
              />
            </div>

            <div v-else class="text-gray-500">
              Không tìm thấy link video cho lesson này.
            </div>
          </div>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';

defineProps({
  course: Object,
  lesson: Object,
});

const videoRef = ref(null);
const isPlaying = ref(false);
const activeTab = ref('listening');

onMounted(async () => {
  if (!videoRef.value) return;

  // Try autoplay when opening a lesson.
  await nextTick();
  try {
    await videoRef.value.play();
    isPlaying.value = true;
  } catch (_) {
    // Autoplay can be blocked by browser policy.
    isPlaying.value = false;
  }
});

onBeforeUnmount(() => {
  isPlaying.value = false;
});
</script>
