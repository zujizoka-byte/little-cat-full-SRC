import { ref } from 'vue';

const STORAGE_KEY = 'english_stories_auto_next_lesson';
const LEGACY_AUTOPLAY_KEY = 'english_stories_video_autoplay';

function readStored() {
  if (typeof window === 'undefined') {
    return true;
  }
  try {
    const v = localStorage.getItem(STORAGE_KEY);
    if (v !== null) {
      return v !== '0';
    }
    const legacy = localStorage.getItem(LEGACY_AUTOPLAY_KEY);
    if (legacy !== null) {
      return legacy !== '0';
    }
    return true;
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

/** Chỉ điều khiển: hết video → tự chuyển sang lesson tiếp. Không liên quan phát khi mở bài. */
const autoNextLessonEnabled = ref(readStored());

export function useStoryVideoAutoNextLesson() {
  function setAutoNextLesson(value) {
    autoNextLessonEnabled.value = Boolean(value);
    writeStored(autoNextLessonEnabled.value);
  }

  function toggleAutoNextLesson() {
    setAutoNextLesson(!autoNextLessonEnabled.value);
  }

  return {
    autoNextLessonEnabled,
    setAutoNextLesson,
    toggleAutoNextLesson,
  };
}
