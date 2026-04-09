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

/** Mọi lần Inertia bắt đầu visit: gỡ src video cũ để không còn phát chồng (Stories lesson, v.v.). */
router.on('start', () => {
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
