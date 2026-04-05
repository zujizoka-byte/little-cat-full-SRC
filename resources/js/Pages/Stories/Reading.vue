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
            <StoryReading
              :steps="lesson.video?.video_steps ?? []"
              :video-src="lesson.video?.public_url ?? ''"
            />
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
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import SeoHead from '@/Components/SeoHead.vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import StoryReading from '@/Components/Stories/StoryReading.vue';

const props = defineProps({
  course: Object,
  lesson: Object,
});

const page = usePage();
const activeTab = 'reading';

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
