import { ref } from 'vue';
import { parseToSeconds } from '@/utils/time.js';

export function useVideoStepAudio() {
  const videoRef = ref(null);
  const isPlaying = ref(false);
  const isLoading = ref(false);
  let timeUpdateHandler = null;

  const clearTimeUpdateHandler = () => {
    const video = videoRef.value;
    if (video && timeUpdateHandler) {
      video.removeEventListener('timeupdate', timeUpdateHandler);
    }
    timeUpdateHandler = null;
  };

  const stopPlayback = () => {
    clearTimeUpdateHandler();

    const video = videoRef.value;
    if (video) {
      video.pause();
    }

    isPlaying.value = false;
    isLoading.value = false;
  };

  const playSegment = async ({ startTime, endTime }) => {
    const video = videoRef.value;
    if (!video || !startTime || !endTime) {
      return;
    }

    stopPlayback();

    const startSec = parseToSeconds(startTime);
    const endSec = parseToSeconds(endTime);

    if (endSec <= startSec) {
      return;
    }

    isLoading.value = true;

    const beginPlayback = () => {
      video.currentTime = startSec;

      timeUpdateHandler = () => {
        if (video.currentTime >= endSec) {
          stopPlayback();
        }
      };

      video.addEventListener('timeupdate', timeUpdateHandler);

      video
        .play()
        .then(() => {
          isPlaying.value = true;
          isLoading.value = false;
        })
        .catch(() => {
          stopPlayback();
        });
    };

    if (video.readyState >= 1) {
      beginPlayback();
      return;
    }

    const onReady = () => {
      video.removeEventListener('loadedmetadata', onReady);
      beginPlayback();
    };

    video.addEventListener('loadedmetadata', onReady);

    if (!video.src && video.dataset.src) {
      video.src = video.dataset.src;
      video.load();
    } else if (video.networkState === HTMLMediaElement.NETWORK_EMPTY) {
      video.load();
    }
  };

  const preloadVideo = src => {
    const video = videoRef.value;
    if (!video || !src) {
      return;
    }

    if (video.src !== src) {
      video.src = src;
    }

    video.preload = 'auto';
    video.load();
  };

  const reloadVideo = src => {
    const video = videoRef.value;
    const targetSrc = src || video?.src;

    if (!video || !targetSrc) {
      return;
    }

    stopPlayback();
    isLoading.value = true;
    video.src = targetSrc;
    video.preload = 'auto';
    video.load();

    const finishLoading = () => {
      isLoading.value = false;
    };

    if (video.readyState >= 1) {
      finishLoading();
      return;
    }

    video.addEventListener('loadedmetadata', finishLoading, { once: true });
    video.addEventListener('error', finishLoading, { once: true });
  };

  return {
    videoRef,
    isPlaying,
    isLoading,
    playSegment,
    stopPlayback,
    preloadVideo,
    reloadVideo,
  };
}
