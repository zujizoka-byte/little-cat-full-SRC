import { ref } from 'vue';

const STORAGE_KEY = 'english_stories_video_autoplay';

function readStored() {
  if (typeof window === 'undefined') {
    return true;
  }
  try {
    return localStorage.getItem(STORAGE_KEY) !== '0';
  } catch {
    return true;
  }
}

function writeStored(value) {
  if (typeof window === 'undefined') {
    return;
  }
  try {
    localStorage.setItem(STORAGE_KEY, value ? '1' : '0');
  } catch {
    /* ignore */
  }
}

/** Cùng một ref cho mọi component — bật/tắt tự phát video lesson. */
const autoplayEnabled = ref(readStored());

export function useStoryVideoAutoplay() {
  function setAutoplay(value) {
    autoplayEnabled.value = Boolean(value);
    writeStored(autoplayEnabled.value);
  }

  function toggleAutoplay() {
    setAutoplay(!autoplayEnabled.value);
  }

  return {
    autoplayEnabled,
    setAutoplay,
    toggleAutoplay,
  };
}
