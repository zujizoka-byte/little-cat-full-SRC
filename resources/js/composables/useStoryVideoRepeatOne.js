import { ref } from 'vue';

const STORAGE_KEY = 'english_stories_video_repeat_one';

function readStored() {
  if (typeof window === 'undefined') {
    return false;
  }
  try {
    return localStorage.getItem(STORAGE_KEY) === '1';
  } catch {
    return false;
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

/** Lặp lại đúng video đang nghe (không chuyển bài tự động). */
const repeatOneEnabled = ref(readStored());

export function useStoryVideoRepeatOne() {
  function setRepeatOne(value) {
    repeatOneEnabled.value = Boolean(value);
    writeStored(repeatOneEnabled.value);
  }

  function toggleRepeatOne() {
    setRepeatOne(!repeatOneEnabled.value);
  }

  return {
    repeatOneEnabled,
    setRepeatOne,
    toggleRepeatOne,
  };
}
