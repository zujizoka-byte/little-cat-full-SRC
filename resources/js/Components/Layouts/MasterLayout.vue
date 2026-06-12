<template>
  <div class="min-h-screen bg-gray-50">
    <ImpersonationBanner v-if="isQuizPage" />
    <Header v-if="!isQuizPage" />
    <div v-if="showSidebarLayout" class="flex min-h-[calc(100dvh-4rem)]">
      <div
        v-show="isOpen"
        class="lg:hidden fixed inset-0 z-30 bg-black/40"
        aria-hidden="true"
        @click="close"
      />
      <aside
        class="fixed z-40 top-16 bottom-0 left-0 flex flex-col overflow-hidden border-r bg-white transition-[width,transform] duration-300 ease-in-out lg:relative lg:top-auto lg:bottom-auto lg:z-0 lg:h-[calc(100dvh-4rem)] lg:min-h-0"
        :class="[
          isOpen
            ? 'translate-x-0 w-[min(22rem,88vw)] max-w-sm border-gray-100'
            : '-translate-x-full w-[min(22rem,88vw)] max-w-sm border-gray-100',
          isDesktopOpen
            ? 'lg:translate-x-0 lg:w-96 lg:max-w-none lg:shrink-0 lg:border-gray-100'
            : 'lg:w-0 lg:border-transparent lg:overflow-hidden',
        ]"
      >
        <div
          class="flex min-h-0 flex-1 flex-col overflow-hidden w-[min(22rem,88vw)] lg:w-96"
        >
          <slot name="sidebar" />
        </div>
      </aside>
      <div
        class="flex min-w-0 flex-1 flex-col relative transition-all duration-300"
      >
        <!-- Nút toggle sidebar trên Desktop -->
        <div
          class="hidden lg:flex absolute top-6 z-30 items-center gap-2"
          :class="isDesktopOpen ? '-left-4' : 'left-4'"
        >
          <button
            type="button"
            @click="toggleDesktopSidebar"
            class="inline-flex items-center justify-center w-8 h-8 bg-white border border-gray-200 rounded-full shadow-sm text-gray-500 hover:text-sky-600 hover:border-sky-300 hover:bg-sky-50 transition-all duration-300 ease-in-out focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-1"
            :class="isDesktopOpen ? 'rotate-180' : 'rotate-0'"
            title="Ẩn/Hiện danh sách bài học"
          >
            <svg
              class="w-4 h-4"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
              stroke-width="2"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M9 5l7 7-7 7"
              />
            </svg>
          </button>

          <button
            v-if="!isDesktopOpen && currentLessonName"
            type="button"
            class="hidden xl:inline-flex max-w-[11rem] truncate rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-700 shadow-sm transition hover:border-sky-200 hover:bg-sky-50 hover:text-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-500 focus:ring-offset-1"
            :title="currentLessonName"
            @click="toggleDesktopSidebar"
          >
            {{ currentLessonName }}
          </button>
        </div>

        <div
          class="max-w-7xl mx-auto w-full flex-1 px-3 sm:px-4 md:px-6 lg:px-8 pt-2 sm:pt-3 pb-4 sm:pb-6 md:space-y-10 space-y-5"
        >
          <slot />
        </div>
      </div>
    </div>
    <div
      v-else
      class="max-w-7xl mx-auto px-3 sm:px-4 md:px-6 lg:px-8 pt-2 sm:pt-3 pb-4 sm:pb-6 md:space-y-10 space-y-5"
    >
      <slot />
    </div>

    <!-- System Info Modal (Home Page Only) -->
    <SystemInfoModal
      v-if="currentRoute === '/' && !isStoriesPage"
      :show="showSystemInfoModal"
      @close="handleSystemInfoClose"
    />

    <!-- Math Info Modal (Global) -->
    <MathProgramPromotion v-if="!isGamePage" :disabled="isVoiceActingPage" />

    <!-- Zalo Join Group Modal (Global) -->
    <ZaloJoinGroupModal v-if="!isGamePage && !isStoriesPage" />

    <!-- Facebook Messenger Chat Widget (Global) -->
    <FacebookMessengerChat v-if="!isStoriesPage" />
  </div>
</template>

<script setup>
import { computed, ref, onMounted, onBeforeUnmount, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Header from './Header.vue';
import ImpersonationBanner from '@/Components/ImpersonationBanner.vue';
import ZaloJoinGroupModal from '@/Components/Layouts/ZaloJoinGroupModal.vue';
import { useMobileSidebarDrawer } from '@/composables/useMobileSidebarDrawer';
import MathProgramPromotion from '@/Components/Maths/MathProgramPromotion.vue';
import SystemInfoModal from '@/Components/SystemInfoModal.vue';

const props = defineProps({
  /** Khi true: chỉ nội dung chính, không sidebar / drawer (vd. Stories Show). */
  hideSidebar: {
    type: Boolean,
    default: false,
  },
});

const page = usePage();
const currentRoute = page.url;
const currentLessonName = computed(() => page.props?.lesson?.name ?? null);
const isVoiceActingPage = computed(() => {
  const url = String(page.url || '');
  const comp = String(page.component || '');
  return (
    comp === 'Stories/VoiceActing' ||
    url.includes('/voice-acting') ||
    url.startsWith('/profile/voice-actings')
  );
});

const isGamePage = computed(() => {
  const url = String(page.url || '');
  const comp = String(page.component || '');
  return comp === 'Games/Show' || url.includes('/maths/');
});

const isStoriesPage = computed(() => {
  const url = String(page.url || '').split('?')[0];
  return url === '/stories' || url.startsWith('/stories/');
});

const { isOpen, open, close } = useMobileSidebarDrawer();

const showSystemInfoModal = ref(false);

const handleSystemInfoClose = () => {
  showSystemInfoModal.value = false;
};

// Desktop sidebar state, stored in localStorage to remember user preference
const isDesktopOpen = ref(true);
const toggleDesktopSidebar = () => {
  isDesktopOpen.value = !isDesktopOpen.value;
};

const handleTheaterModeToggle = () => {
  toggleDesktopSidebar();
};

const handleOpenMobileSidebar = () => {
  open();
};

const handleOpenSystemInfoModal = () => {
  if (isStoriesPage.value) {
    return;
  }
  showSystemInfoModal.value = true;
};

onMounted(() => {
  if (typeof window !== 'undefined') {
    const stored = localStorage.getItem('desktopSidebarOpen');
    if (stored !== null) {
      isDesktopOpen.value = stored === 'true';
    }

    window.addEventListener(
      'app:toggle-desktop-sidebar',
      handleTheaterModeToggle
    );
    window.addEventListener('app:open-mobile-sidebar', handleOpenMobileSidebar);
    window.addEventListener('systemInfoModal:open', handleOpenSystemInfoModal);
  }
});

onBeforeUnmount(() => {
  if (typeof window !== 'undefined') {
    window.removeEventListener(
      'app:toggle-desktop-sidebar',
      handleTheaterModeToggle
    );
    window.removeEventListener(
      'app:open-mobile-sidebar',
      handleOpenMobileSidebar
    );
    window.removeEventListener(
      'systemInfoModal:open',
      handleOpenSystemInfoModal
    );
  }
});

watch(isDesktopOpen, val => {
  if (typeof window !== 'undefined') {
    localStorage.setItem('desktopSidebarOpen', val);
  }
});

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
