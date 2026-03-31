import { onBeforeUnmount, onMounted } from 'vue';

export function pauseAllVideos() {
  if (typeof document === 'undefined') {
    return;
  }
  document.querySelectorAll('video').forEach(v => {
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
    if (v !== except) {
      try {
        v.pause();
      } catch {
        /* ignore */
      }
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
