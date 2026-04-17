import { computed, onBeforeUnmount, ref } from 'vue';

const CANDIDATE_MIME_TYPES = [
  'video/webm;codecs=vp9,opus',
  'video/webm;codecs=vp8,opus',
  'video/webm;codecs=vp8',
  'video/webm',
];

function pickMimeType() {
  if (typeof MediaRecorder === 'undefined') {
    return '';
  }

  for (const type of CANDIDATE_MIME_TYPES) {
    if (MediaRecorder.isTypeSupported(type)) {
      return type;
    }
  }

  return '';
}

async function saveRecordingBlob(blob) {
  const time = new Date().toISOString().replace(/[:.]/g, '-');
  const suggestedName = `voice-acting-${time}.webm`;

  if (typeof window !== 'undefined' && 'showSaveFilePicker' in window) {
    const handle = await window.showSaveFilePicker({
      suggestedName,
      types: [
        {
          description: 'WebM Video',
          accept: {
            'video/webm': ['.webm'],
          },
        },
      ],
    });

    const writable = await handle.createWritable();
    await writable.write(blob);
    await writable.close();
    return;
  }

  const url = URL.createObjectURL(blob);
  const anchor = document.createElement('a');
  anchor.href = url;
  anchor.download = suggestedName;
  anchor.click();
  URL.revokeObjectURL(url);
}

export function useVoiceActingRecorder(options) {
  const isRecording = ref(false);
  const isMobileImmersiveMode = ref(false);
  const recordingError = ref('');
  const elapsedSeconds = ref(0);

  const isSupported = computed(
    () => typeof window !== 'undefined' && typeof MediaRecorder !== 'undefined'
  );

  const elapsedLabel = computed(() => {
    const sec = elapsedSeconds.value;
    const m = String(Math.floor(sec / 60)).padStart(2, '0');
    const s = String(sec % 60).padStart(2, '0');
    return `${m}:${s}`;
  });

  let animationFrameId = 0;
  let timerId = 0;
  let mediaRecorder = null;
  let captureStream = null;
  let micStream = null;
  let audioContext = null;
  let destinationNode = null;
  let errorTimeoutId = 0;
  let previousBodyOverflow = '';
  let previousHtmlOverflow = '';

  const clearErrorTimer = () => {
    if (errorTimeoutId) {
      window.clearTimeout(errorTimeoutId);
      errorTimeoutId = 0;
    }
  };

  const setRecordingError = message => {
    clearErrorTimer();
    recordingError.value = message;

    if (!message) {
      return;
    }

    errorTimeoutId = window.setTimeout(() => {
      recordingError.value = '';
      errorTimeoutId = 0;
    }, 3000);
  };

  const shouldUseMobileFullscreen = () => {
    if (typeof window === 'undefined') {
      return false;
    }

    const preferFullscreen = options.preferFullscreenOnMobile ?? true;
    if (!preferFullscreen) {
      return false;
    }

    return window.matchMedia('(max-width: 767px)').matches;
  };

  const setMobileImmersiveMode = enabled => {
    isMobileImmersiveMode.value = enabled;

    if (typeof document === 'undefined') {
      return;
    }

    if (enabled) {
      previousBodyOverflow = document.body.style.overflow;
      previousHtmlOverflow = document.documentElement.style.overflow;
      document.body.style.overflow = 'hidden';
      document.documentElement.style.overflow = 'hidden';
      return;
    }

    document.body.style.overflow = previousBodyOverflow;
    document.documentElement.style.overflow = previousHtmlOverflow;
  };

  const requestRecordingFullscreen = async () => {
    if (!shouldUseMobileFullscreen()) {
      return false;
    }

    if (document.fullscreenElement) {
      return true;
    }

    const container = options.getContainerElement?.();
    if (!container || typeof container.requestFullscreen !== 'function') {
      return false;
    }

    try {
      await container.requestFullscreen();
      return true;
    } catch (error) {
      // Ignore when browser blocks fullscreen; recording can still proceed.
      return false;
    }
  };

  const exitRecordingFullscreen = async () => {
    if (typeof document === 'undefined' || !document.fullscreenElement) {
      return;
    }

    try {
      await document.exitFullscreen();
    } catch (error) {
      // Ignore fullscreen exit errors.
    }
  };

  const stopTicker = () => {
    if (timerId) {
      window.clearInterval(timerId);
      timerId = 0;
    }
  };

  const stopCanvasLoop = () => {
    if (animationFrameId) {
      window.cancelAnimationFrame(animationFrameId);
      animationFrameId = 0;
    }
  };

  const releaseMediaResources = () => {
    stopTicker();
    stopCanvasLoop();

    if (captureStream) {
      captureStream.getTracks().forEach(track => track.stop());
      captureStream = null;
    }

    if (micStream) {
      micStream.getTracks().forEach(track => track.stop());
      micStream = null;
    }

    if (audioContext) {
      audioContext.close().catch(() => {});
      audioContext = null;
      destinationNode = null;
    }

    mediaRecorder = null;
  };

  const buildMixedAudioTrack = async baseStream => {
    audioContext = new window.AudioContext();
    destinationNode = audioContext.createMediaStreamDestination();

    // Add any audio tracks present on the base stream (screen/tab audio or video capture).
    try {
      const baseHasAudio = baseStream?.getAudioTracks?.().length > 0;
      if (baseHasAudio) {
        const baseSource = audioContext.createMediaStreamSource(baseStream);
        baseSource.connect(destinationNode);
      }
    } catch {
      // Some streams can't be used as a source in AudioContext; ignore.
    }

    // Mic is the primary input for voice acting.
    // NOTE: Browser "enhancements" (noiseSuppression/autoGainControl) can cause
    // aggressive gating (mất tiếng nói câu được câu không) on some devices.
    micStream = await navigator.mediaDevices.getUserMedia({
      audio: {
        echoCancellation: options.micEchoCancellation ?? false,
        noiseSuppression: options.micNoiseSuppression ?? false,
        autoGainControl: options.micAutoGainControl ?? false,
        channelCount: options.micChannelCount ?? 1,
      },
      video: false,
    });

    if (audioContext.state === 'suspended') {
      await audioContext.resume();
    }

    const micNode = audioContext.createMediaStreamSource(micStream);
    micNode.connect(destinationNode);

    return destinationNode.stream.getAudioTracks()[0] ?? null;
  };

  const drawFrame = (ctx, canvas, mainVideo, cameraVideo) => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(mainVideo, 0, 0, canvas.width, canvas.height);

    const canDrawCamera =
      cameraVideo &&
      cameraVideo.readyState >= 2 &&
      options.getCameraEnabled?.() === true;

    if (canDrawCamera) {
      const diameter = Math.round(Math.min(canvas.width, canvas.height) * 0.24);
      const margin = Math.round(diameter * 0.15);
      const x = canvas.width - diameter - margin;
      const y = canvas.height - diameter - margin;
      const radius = diameter / 2;

      ctx.save();
      ctx.beginPath();
      ctx.arc(x + radius, y + radius, radius, 0, Math.PI * 2);
      ctx.closePath();
      ctx.clip();
      ctx.drawImage(cameraVideo, x, y, diameter, diameter);
      ctx.restore();

      ctx.beginPath();
      ctx.arc(x + radius, y + radius, radius - 2, 0, Math.PI * 2);
      ctx.lineWidth = 4;
      ctx.strokeStyle = 'rgba(255,255,255,0.92)';
      ctx.stroke();
    }

    animationFrameId = window.requestAnimationFrame(() => {
      drawFrame(ctx, canvas, mainVideo, cameraVideo);
    });
  };

  const startRecording = async () => {
    setRecordingError('');

    if (!isSupported.value) {
      setRecordingError('Trinh duyet khong ho tro MediaRecorder.');
      return false;
    }

    const didEnterFullscreen = await requestRecordingFullscreen();
    if (shouldUseMobileFullscreen() && !didEnterFullscreen) {
      setMobileImmersiveMode(true);
    }

    const mode = options.mode || 'canvas'; // 'screen' | 'canvas'

    if (mode === 'screen') {
      let displayStream = null;
      try {
        displayStream = await navigator.mediaDevices.getDisplayMedia({
          video: { frameRate: 30 },
          audio: true,
        });
      } catch (error) {
        setRecordingError(
          error?.name === 'NotAllowedError'
            ? 'Bạn đã từ chối quyền quay màn hình.'
            : 'Không thể quay màn hình. Vui lòng thử lại.'
        );
        await exitRecordingFullscreen();
        setMobileImmersiveMode(false);
        return false;
      }

      captureStream = new MediaStream();
      const displayVideoTrack = displayStream.getVideoTracks()[0] ?? null;
      if (displayVideoTrack) {
        captureStream.addTrack(displayVideoTrack);
        // If user stops sharing from browser UI, stop the recorder too.
        displayVideoTrack.onended = () => {
          stopRecording();
        };
      }

      try {
        const mixedTrack = await buildMixedAudioTrack(displayStream);
        if (mixedTrack) {
          captureStream.addTrack(mixedTrack);
        }
      } catch (error) {
        setRecordingError(
          error?.name === 'NotAllowedError'
            ? 'Bạn đã từ chối quyền microphone. Bản ghi sẽ không có giọng nói.'
            : 'Không thể mở microphone, bản ghi sẽ không có tiếng.'
        );

        const fallbackAudio = displayStream.getAudioTracks()[0] ?? null;
        if (fallbackAudio) {
          captureStream.addTrack(fallbackAudio);
        }
      }
    } else {
      const mainVideo = options.getMainVideo?.();
      if (!mainVideo) {
        setRecordingError('Khong tim thay video de quay.');
        return false;
      }

      if (mainVideo.readyState < 2) {
        setRecordingError(
          'Video chua san sang. Vui long bam Play roi thu lai.'
        );
        return false;
      }

      const canvas = document.createElement('canvas');
      canvas.width = Math.max(640, mainVideo.videoWidth || 1280);
      canvas.height = Math.max(360, mainVideo.videoHeight || 720);

      const ctx = canvas.getContext('2d', { alpha: false });
      if (!ctx) {
        setRecordingError('Khong khoi tao duoc bo ve hinh.');
        return false;
      }

      const cameraVideo = options.getCameraVideo?.() ?? null;
      drawFrame(ctx, canvas, mainVideo, cameraVideo);

      const canvasStream = canvas.captureStream(30);
      captureStream = new MediaStream();
      const canvasVideoTrack = canvasStream.getVideoTracks()[0] ?? null;
      if (canvasVideoTrack) {
        captureStream.addTrack(canvasVideoTrack);
      }

      try {
        // In canvas mode, default to mic-only to avoid duplicating audio
        // when "system audio" is being captured separately outside the app.
        const includeVideoAudio = options.includeVideoAudio === true;

        let baseForMix = null;
        if (
          includeVideoAudio &&
          typeof mainVideo.captureStream === 'function'
        ) {
          try {
            baseForMix = mainVideo.captureStream();
          } catch {
            baseForMix = null;
          }
        }

        const mixedTrack = await buildMixedAudioTrack(baseForMix);
        if (mixedTrack) {
          captureStream.addTrack(mixedTrack);
        }
      } catch (error) {
        // Keep behavior of old recorder: still allow recording even if mic fails,
        // but inform the user clearly.
        setRecordingError(
          error?.name === 'NotAllowedError'
            ? 'Bạn đã từ chối quyền microphone. Video vẫn quay, nhưng không có giọng nói.'
            : 'Không thể mở microphone, video vẫn quay nhưng không có tiếng'
        );
      }
    }

    const mimeType = pickMimeType();
    const chunks = [];

    try {
      const recorderOptions = {
        ...(mimeType ? { mimeType } : {}),
        audioBitsPerSecond: options.audioBitsPerSecond ?? 128000,
        videoBitsPerSecond: options.videoBitsPerSecond ?? 2500000,
      };
      mediaRecorder = new MediaRecorder(captureStream, recorderOptions);
    } catch (error) {
      releaseMediaResources();
      setRecordingError(
        'Không thể khởi tạo bộ ghi video trên trình duyệt này.'
      );
      return false;
    }

    mediaRecorder.ondataavailable = event => {
      if (event.data && event.data.size > 0) {
        chunks.push(event.data);
      }
    };

    mediaRecorder.onerror = () => {
      setRecordingError('Đã có lỗi trong quá trình quay.');
    };

    mediaRecorder.onstop = async () => {
      try {
        const blob = new Blob(chunks, {
          type: mimeType || 'video/webm',
        });

        if (blob.size > 0) {
          if (typeof options.onRecordingReady === 'function') {
            await options.onRecordingReady(blob, mimeType || 'video/webm');
          } else {
            await saveRecordingBlob(blob);
          }
        }
      } catch (error) {
        setRecordingError('Không lưu được video. Vui lòng thử lại.');
      } finally {
        releaseMediaResources();
        isRecording.value = false;
        setMobileImmersiveMode(false);
        await exitRecordingFullscreen();
      }
    };

    elapsedSeconds.value = 0;
    timerId = window.setInterval(() => {
      elapsedSeconds.value += 1;
    }, 1000);

    isRecording.value = true;
    mediaRecorder.start(250);

    try {
      options.onRecordingStarted?.();
    } catch {
      // Ignore hook errors.
    }

    return true;
  };

  const stopRecording = () => {
    if (!mediaRecorder || mediaRecorder.state === 'inactive') {
      return;
    }

    stopTicker();
    mediaRecorder.stop();
  };

  onBeforeUnmount(() => {
    if (mediaRecorder && mediaRecorder.state !== 'inactive') {
      mediaRecorder.stop();
    }
    clearErrorTimer();
    setMobileImmersiveMode(false);
    releaseMediaResources();
    exitRecordingFullscreen();
  });

  return {
    isSupported,
    isRecording,
    isMobileImmersiveMode,
    recordingError,
    elapsedLabel,
    startRecording,
    stopRecording,
  };
}
