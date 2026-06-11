import { ref, watch, onMounted, onUnmounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const LG_MIN_PX = 1024;

function setBodyScrollLocked(locked) {
  if (typeof document === 'undefined') {
    return;
  }
  document.body.style.overflow = locked ? 'hidden' : '';
}

/**
 * Drawer sidebar on viewports below `lg`; always visible from `lg` up.
 */
export function useMobileSidebarDrawer() {
  const isOpen = ref(false);
  const page = usePage();

  function close() {
    isOpen.value = false;
  }

  function open() {
    isOpen.value = true;
  }

  function toggle() {
    isOpen.value = !isOpen.value;
  }

  watch(() => page.url, close);

  watch(isOpen, openVal => {
    if (typeof window === 'undefined') {
      return;
    }
    setBodyScrollLocked(openVal && window.innerWidth < LG_MIN_PX);
  });

  function onResize() {
    if (typeof window === 'undefined') {
      return;
    }
    if (window.innerWidth >= LG_MIN_PX) {
      setBodyScrollLocked(false);
    }
  }

  onMounted(() => {
    window.addEventListener('resize', onResize);
  });

  onUnmounted(() => {
    window.removeEventListener('resize', onResize);
    setBodyScrollLocked(false);
  });

  return { isOpen, open, close, toggle };
}
