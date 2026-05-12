import { ref, computed } from 'vue';

const FONT_SIZE_MIN = 12;
const FONT_SIZE_MAX = 999;
const FONT_SIZE_STEP = 2;
const STORAGE_KEY = 'subtitle-settings';

const defaultSettings = {
  visible: true,
  fontSize: 12, // default font size in px (minimum)
};

let globalSettings = null;

function loadSettingsFromStorage() {
  if (typeof window === 'undefined') {
    return { ...defaultSettings };
  }
  try {
    const stored = window.localStorage?.getItem(STORAGE_KEY);
    if (stored) {
      return { ...defaultSettings, ...JSON.parse(stored) };
    }
  } catch (e) {
    console.warn('Failed to load subtitle settings from storage:', e);
  }
  return { ...defaultSettings };
}

function saveSettingsToStorage(settings) {
  if (typeof window === 'undefined') {
    return;
  }
  try {
    window.localStorage?.setItem(STORAGE_KEY, JSON.stringify(settings));
  } catch (e) {
    console.warn('Failed to save subtitle settings to storage:', e);
  }
}

export function useSubtitleSettings() {
  if (!globalSettings) {
    globalSettings = ref(loadSettingsFromStorage());
  }

  const isVisible = computed({
    get: () => globalSettings.value.visible,
    set: value => {
      globalSettings.value.visible = value;
      saveSettingsToStorage(globalSettings.value);
    },
  });

  const fontSize = computed({
    get: () => globalSettings.value.fontSize,
    set: value => {
      const clamped = Math.max(FONT_SIZE_MIN, Math.min(FONT_SIZE_MAX, value));
      globalSettings.value.fontSize = clamped;
      saveSettingsToStorage(globalSettings.value);
    },
  });

  const toggleVisibility = () => {
    isVisible.value = !isVisible.value;
  };

  const increaseFontSize = () => {
    if (fontSize.value < FONT_SIZE_MAX) {
      fontSize.value = fontSize.value + FONT_SIZE_STEP;
    }
  };

  const decreaseFontSize = () => {
    if (fontSize.value > FONT_SIZE_MIN) {
      fontSize.value = fontSize.value - FONT_SIZE_STEP;
    }
  };

  const setFontSize = size => {
    fontSize.value = size;
  };

  return {
    isVisible,
    fontSize,
    fontSizeMin: FONT_SIZE_MIN,
    fontSizeMax: FONT_SIZE_MAX,
    toggleVisibility,
    increaseFontSize,
    decreaseFontSize,
    setFontSize,
  };
}
