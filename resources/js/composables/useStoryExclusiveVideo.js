import { onBeforeUnmount, onMounted } from 'vue';

/**
 * Dừng hẳn và giải phóng media (tránh audio/video chạy nền sau Inertia SPA).
 */
export function stopAndResetVideoElement(v) {
  if (typeof document === 'undefined' || !v || v.tagName !== 'VIDEO') {
    return;
  }
  // Never reset camera/mic stream elements.
  if (v.srcObject) {
    return;
  }
  try {
    v.pause();
    v.removeAttribute('src');
    v.src = '';
    v.srcObject = null;
    v.querySelectorAll?.('source').forEach(s => s.remove());
    v.load();
  } catch {
    /* ignore */
  }
}

export function stopAndResetAllVideos() {
  if (typeof document === 'undefined') {
    return;
  }
  document.querySelectorAll('video').forEach(stopAndResetVideoElement);
}

export function pauseAllVideos() {
  if (typeof document === 'undefined') {
    return;
  }
  document.querySelectorAll('video').forEach(v => {
    if (v.srcObject) {
      return;
    }
    try {
      v.pause();
    } catch {
      /* ignore */
    }
  });
}

export function pauseOtherVideos(except) {
  if (typeof document === 'undefined' || !except) {
    return;
  }
  document.querySelectorAll('video').forEach(v => {
    // Skip the video that triggered playback and skip camera/mic stream elements.
    if (v === except || v.srcObject) {
      return;
    }
    try {
      v.pause();
    } catch {
      /* ignore */
    }
  });
}

/**
 * Trong SPA có thể có tạm thời >1 thẻ video (chuyển bài / Inertia).
 * Capture phase: mỗi khi một video phát, dừng mọi video khác.
 */
export function useStoryExclusiveVideoPlayback() {
  let onPlayCapture;

  onMounted(() => {
    onPlayCapture = e => {
      const t = e.target;
      if (!t || t.tagName !== 'VIDEO') {
        return;
      }
      // Don't treat camera/mic stream elements as "exclusive" players.
      if (t.srcObject) {
        return;
      }
      pauseOtherVideos(t);
    };
    document.addEventListener('play', onPlayCapture, true);
  });

  onBeforeUnmount(() => {
    if (onPlayCapture) {
      document.removeEventListener('play', onPlayCapture, true);
    }
  });
}
