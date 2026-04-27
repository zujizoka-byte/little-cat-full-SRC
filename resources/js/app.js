import './bootstrap';
import '../css/app.css';

import { createApp, h } from 'vue';
import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';

import { stopAndResetAllVideos } from './composables/useStoryExclusiveVideo';

// Import global components
import Modal from './Components/Common/Modal.vue';

const appName = import.meta.env.VITE_APP_NAME || 'Math Quiz App';

createInertiaApp({
  title: title => (title ? `${title} - ${appName}` : appName),
  resolve: name =>
    resolvePageComponent(
      `./Pages/${name}.vue`,
      import.meta.glob('./Pages/**/*.vue')
    ),
  setup({ el, App, props, plugin }) {
    return createApp({ render: () => h(App, props) })
      .use(plugin)
      .component('Modal', Modal)
      .mount(el);
  },
  progress: {
    color: '#4F46E5',
  },
});

/**
 * Gỡ src video cũ khi đổi trang để không phát chồng.
 * Bỏ qua khi chỉ merge `course` (sidebar Stories) — ví dụ sau kéo thả sắp bài;
 * `router.reload({ only: ['course'] })` dùng preserveState nên không được reset player.
 */
function isCourseOnlySidebarInertiaVisit(visit) {
  if (!visit || typeof visit !== 'object') {
    return false;
  }
  if (!visit.preserveState) {
    return false;
  }
  const { only } = visit;
  return Array.isArray(only) && only.length === 1 && only[0] === 'course';
}

router.on('start', event => {
  const visit = event.detail?.visit;
  if (isCourseOnlySidebarInertiaVisit(visit)) {
    return;
  }
  stopAndResetAllVideos();
});

// Disable right-click globally (not in local — see meta[name="app-env"] in app.blade.php)
const appEnv =
  document.querySelector('meta[name="app-env"]')?.getAttribute('content') || '';

if (appEnv !== 'local') {
  document.addEventListener(
    'contextmenu',
    e => {
      e.preventDefault();
    },
    false
  );
}
