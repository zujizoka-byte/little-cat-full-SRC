<template>
  <div class="min-h-screen bg-gray-50">
    <Header v-if="!isQuizPage" />
    <div v-if="showSidebarLayout" class="flex min-h-[calc(100dvh-4rem)]">
      <div
        v-show="isOpen"
        class="lg:hidden fixed inset-0 z-30 bg-black/40"
        aria-hidden="true"
        @click="close"
      />
      <aside
        class="fixed z-40 top-16 bottom-0 left-0 flex w-[min(22rem,88vw)] max-w-sm flex-col overflow-hidden border-r border-gray-100 bg-white transition-transform duration-300 ease-out lg:relative lg:top-auto lg:bottom-auto lg:z-0 lg:h-[calc(100dvh-4rem)] lg:min-h-0 lg:w-96 lg:max-w-none lg:shrink-0 lg:translate-x-0"
        :class="isOpen ? 'translate-x-0' : '-translate-x-full'"
      >
        <div class="flex min-h-0 flex-1 flex-col overflow-hidden">
          <slot name="sidebar" />
        </div>
      </aside>
      <div class="flex min-w-0 flex-1 flex-col">
        <div
          class="sticky top-16 z-20 flex items-center gap-2 border-b border-gray-200 bg-gray-50/95 px-3 py-2 backdrop-blur-sm lg:hidden"
        >
          <button
            type="button"
            class="inline-flex min-h-[44px] min-w-[44px] flex-1 items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-3 py-2 text-sm font-semibold text-gray-800 touch-manipulation active:bg-gray-50 mt-2"
            @click="open"
          >
            <svg
              class="h-5 w-5 shrink-0 text-gray-600"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"
              />
            </svg>
            <span>Lessons</span>
          </button>
        </div>
        <div
          class="max-w-7xl mx-auto w-full flex-1 px-3 sm:px-4 md:px-6 lg:px-8 py-4 sm:py-6 md:space-y-10 space-y-5"
        >
          <slot />
        </div>
      </div>
    </div>
    <div
      v-else
      class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8 py-4 sm:py-6 md:space-y-10 space-y-5"
    >
      <slot />
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Header from './Header.vue';
import { useMobileSidebarDrawer } from '@/composables/useMobileSidebarDrawer';

const props = defineProps({
  /** Khi true: chỉ nội dung chính, không sidebar / drawer (vd. Stories Show). */
  hideSidebar: {
    type: Boolean,
    default: false,
  },
});

const page = usePage();
const currentRoute = page.url;

const { isOpen, open, close } = useMobileSidebarDrawer();

const isQuizPage = computed(() => {
  return (
    currentRoute.startsWith('/quizzes/') && currentRoute.includes('/start')
  );
});

const showSidebarByRoute = computed(() => {
  return (
    currentRoute !== '/' &&
    !currentRoute.startsWith('/home') &&
    !currentRoute.startsWith('/quizzes/') &&
    !currentRoute.startsWith('/quiz/')
  );
});

const showSidebarLayout = computed(() => {
  if (props.hideSidebar) {
    return false;
  }
  return showSidebarByRoute.value;
});
</script>
