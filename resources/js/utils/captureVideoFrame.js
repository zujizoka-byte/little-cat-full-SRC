import { parseToSeconds } from '@/utils/time.js';

/**
 * Seek video tới timeStr rồi chụp frame lên canvas.
 * Chỉ draw khi video.currentTime khớp target để tránh trùng frame giữa các option.
 */
export function captureVideoFrameAt(
  video,
  canvas,
  timeStr,
  {
    attempt = 0,
    attemptOffsetSec = 0.2,
    seekToleranceSec = 0.12,
    seekTimeoutMs = 2000,
    postSeekDelayMs = 50,
    isCanceled = () => false,
  } = {}
) {
  return new Promise(resolve => {
    if (!video || !canvas || !timeStr || isCanceled()) {
      resolve(false);
      return;
    }

    const seekTime = Math.max(
      0,
      parseToSeconds(timeStr) + attempt * attemptOffsetSec
    );
    let settled = false;

    const isAtTarget = () =>
      Math.abs(video.currentTime - seekTime) <= seekToleranceSec;

    const finish = success => {
      if (settled || isCanceled()) {
        return;
      }

      settled = true;
      cleanup();
      resolve(success);
    };

    const drawFrame = () => {
      try {
        const ctx = canvas.getContext('2d');
        if (!ctx || video.videoWidth <= 0 || video.videoHeight <= 0) {
          return false;
        }

        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        ctx.drawImage(video, 0, 0, canvas.width, canvas.height);
        return true;
      } catch {
        return false;
      }
    };

    const tryDraw = () => {
      if (settled || isCanceled()) {
        return;
      }

      if (!isAtTarget()) {
        return;
      }

      finish(drawFrame());
    };

    const scheduleTryDraw = () => {
      if (typeof video.requestVideoFrameCallback === 'function') {
        video.requestVideoFrameCallback(() => {
          setTimeout(tryDraw, postSeekDelayMs);
        });
        return;
      }

      requestAnimationFrame(() => {
        setTimeout(tryDraw, postSeekDelayMs);
      });
    };

    const onSeeked = () => {
      if (settled || isCanceled() || !isAtTarget()) {
        return;
      }

      scheduleTryDraw();
    };

    const timeoutId = setTimeout(() => {
      if (settled || isCanceled()) {
        return;
      }

      if (isAtTarget()) {
        tryDraw();
      }

      if (!settled) {
        finish(false);
      }
    }, seekTimeoutMs);

    const fallbackId = setTimeout(
      () => {
        if (!settled && !isCanceled() && isAtTarget()) {
          scheduleTryDraw();
        }
      },
      Math.min(180, postSeekDelayMs + 60)
    );

    const cleanup = () => {
      clearTimeout(timeoutId);
      clearTimeout(fallbackId);
      video.removeEventListener('seeked', onSeeked);
    };

    video.pause();

    if (isAtTarget()) {
      scheduleTryDraw();
    } else {
      video.addEventListener('seeked', onSeeked);
      video.currentTime = seekTime;
    }
  });
}
