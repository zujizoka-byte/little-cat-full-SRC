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
          class="border-b border-gray-100 bg-gradient-to-r from-pink-50 via-white to-orange-50 p-2 sm:p-2.5"
        >
          <StoryModeTabs
            :active-tab="activeTab"
            :course="course"
            :lesson="lesson"
          />
        </div>

        <div class="p-3 sm:p-4">
          <StoriesMathTrialPromo :show-collapse-button="false" />
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed } from 'vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import StoriesMathTrialPromo from '@/Components/Stories/StoriesMathTrialPromo.vue';
import StoryLesson from '@/Components/Stories/StoryLesson.vue';
import StoryModeTabs from '@/Components/Stories/StoryModeTabs.vue';
import {
  lessonDocumentTitle,
  lessonMetaDescription,
} from '@/composables/seo.js';

const props = defineProps({
  course: Object,
  lesson: Object,
});

const activeTab = 'math';

const pageTitle = computed(() => {
  const base = lessonDocumentTitle(props.course, props.lesson);
  return base ? `${base} — Học toán` : 'Học toán';
});
const metaDescription = computed(() =>
  lessonMetaDescription(props.course, props.lesson)
);
</script>
