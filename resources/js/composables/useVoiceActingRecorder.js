import { computed, onBeforeUnmount, ref } from 'vue';

const CANDIDATE_MIME_TYPES = [
  'video/webm;codecs=vp9,opus',
  'video/webm;codecs=vp8,opus',
  'video/webm;codecs=vp8',
  'video/webm',
];

const RECORDER_VIDEO_BPS = 6_000_000;
const RECORDER_AUDIO_BPS = 160_000;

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
    }

    mediaRecorder = null;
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

    const subtitleLines = (() => {
      const tracks = mainVideo?.textTracks;
      if (!tracks || tracks.length === 0) {
        return [];
      }

      for (let i = 0; i < tracks.length; i += 1) {
        const track = tracks[i];
        if (!track || track.mode === 'disabled') {
          continue;
        }

        const activeCues = track.activeCues;
        if (!activeCues || activeCues.length === 0) {
          continue;
        }

        const lines = [];
        for (let j = 0; j < activeCues.length; j += 1) {
          const cueText = activeCues[j]?.text;
          if (!cueText) {
            continue;
          }

          cueText.split('\n').forEach(line => {
            const trimmed = line.trim();
            if (trimmed) {
              lines.push(trimmed);
            }
          });
        }

        if (lines.length > 0) {
          return lines;
        }
      }

      return [];
    })();

    if (subtitleLines.length > 0) {
      const fontSize = Math.max(22, Math.round(canvas.height * 0.04));
      const lineHeight = Math.round(fontSize * 1.25);
      const paddingX = Math.round(fontSize * 0.8);
      const paddingY = Math.round(fontSize * 0.45);
      const blockHeight =
        subtitleLines.length * lineHeight +
        paddingY * 2 +
        Math.round(fontSize * 0.18);
      const blockY = Math.max(
        Math.round(canvas.height * 0.66),
        canvas.height - blockHeight - Math.round(canvas.height * 0.04)
      );

      ctx.save();
      ctx.font = `700 ${fontSize}px Arial, sans-serif`;
      ctx.textAlign = 'center';
      ctx.textBaseline = 'top';

      let maxTextWidth = 0;
      subtitleLines.forEach(line => {
        const width = ctx.measureText(line).width;
        if (width > maxTextWidth) {
          maxTextWidth = width;
        }
      });

      const blockWidth = Math.min(
        canvas.width - Math.round(canvas.width * 0.06),
        Math.round(maxTextWidth + paddingX * 2)
      );
      const blockX = Math.round((canvas.width - blockWidth) / 2);

      ctx.fillStyle = 'rgba(0, 0, 0, 0.55)';
      ctx.fillRect(blockX, blockY, blockWidth, blockHeight);

      let y = blockY + paddingY;
      subtitleLines.forEach(line => {
        const x = canvas.width / 2;
        ctx.lineWidth = Math.max(3, Math.round(fontSize * 0.12));
        ctx.strokeStyle = 'rgba(0, 0, 0, 0.9)';
        ctx.strokeText(line, x, y);
        ctx.fillStyle = '#ffffff';
        ctx.fillText(line, x, y);
        y += lineHeight;
      });

      ctx.restore();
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

    const mainVideo = options.getMainVideo?.();
    if (!mainVideo) {
      setRecordingError('Khong tim thay video de quay.');
      return false;
    }

    if (mainVideo.readyState < 2) {
      setRecordingError('Video chua san sang. Vui long bam Play roi thu lai.');
      return false;
    }

    const didEnterFullscreen = await requestRecordingFullscreen();
    if (shouldUseMobileFullscreen() && !didEnterFullscreen) {
      setMobileImmersiveMode(true);
    }

    const sourceWidth = Math.max(640, mainVideo.videoWidth || 1280);
    const sourceHeight = Math.max(360, mainVideo.videoHeight || 720);
    const maxWidth = 1920;
    const scaleRatio = sourceWidth > maxWidth ? maxWidth / sourceWidth : 1;

    const canvas = document.createElement('canvas');
    canvas.width = Math.round(sourceWidth * scaleRatio);
    canvas.height = Math.round(sourceHeight * scaleRatio);

    const ctx = canvas.getContext('2d', { alpha: false });
    if (!ctx) {
      setRecordingError('Khong khoi tao duoc bo ve hinh.');
      return false;
    }

    const cameraVideo = options.getCameraVideo?.() ?? null;

    drawFrame(ctx, canvas, mainVideo, cameraVideo);

    captureStream = canvas.captureStream(30);

    try {
      audioContext = new window.AudioContext();

      // Dùng 1 destination duy nhất để tạo 1 mixed audio track ổn định.
      const mixDestinationNode = audioContext.createMediaStreamDestination();

      // Tách riêng try-catch cho video audio: nếu fail (CORS, SecurityError...)
      // thì vẫn tiếp tục setup mic bình thường.
      if (typeof mainVideo.captureStream === 'function') {
        try {
          const sourceVideoStream = mainVideo.captureStream();
          const hasAudio = sourceVideoStream.getAudioTracks().length > 0;

          if (hasAudio) {
            const sourceNode =
              audioContext.createMediaStreamSource(sourceVideoStream);
            // Giảm âm video xuống 0.4x (40%) để mic có ưu tiên hơn
            const videoGainNode = audioContext.createGain();
            videoGainNode.gain.value = 0.4;
            sourceNode.connect(videoGainNode);
            videoGainNode.connect(mixDestinationNode);
          }
        } catch {
          // Video audio không capture được (thường do CORS) — bỏ qua,
          // tiếp tục để mic vẫn được ghi âm.
        }
      }

      micStream = await navigator.mediaDevices.getUserMedia({
        audio: {
          echoCancellation: true,
          noiseSuppression: true,
          autoGainControl: true,
          channelCount: 1,
        },
        video: false,
      });

      // Chrome khởi động AudioContext ở trạng thái "suspended" —
      // resume ngay sau khi có user gesture (permission mic) để đảm bảo audio chạy.
      if (audioContext.state === 'suspended') {
        await audioContext.resume();
      }

      const micNode = audioContext.createMediaStreamSource(micStream);

      // Tăng âm mic lên 1.5x để nó rõ hơn
      const micGainNode = audioContext.createGain();
      micGainNode.gain.value = 1.2;
      micNode.connect(micGainNode);

      // Thêm compressor để normalize âm lượng, prevent distortion
      // Compressor sẽ kiểm soát level khi quá to, tránh bị rè
      const compressor = audioContext.createDynamicsCompressor();
      compressor.threshold.value = -24;
      compressor.knee.value = 20;
      compressor.ratio.value = 4;
      compressor.attack.value = 0.003; // Thời gian phản ứng nhanh
      compressor.release.value = 0.25; // Thời gian phục hồi

      micGainNode.connect(compressor);
      compressor.connect(mixDestinationNode);

      const mixedTrack = mixDestinationNode.stream.getAudioTracks()[0];
      if (mixedTrack) {
        captureStream.addTrack(mixedTrack);
      }
    } catch (error) {
      // Mic là bắt buộc để lồng tiếng — thông báo lỗi rõ ràng.
      setRecordingError(
        error?.name === 'NotAllowedError'
          ? 'Bạn đã từ chối quyền microphone. Video vẫn quay, nhưng không có giọng nói.'
          : 'Không thể mở microphone, video vẫn quay nhưng không có tiếng'
      );
    }

    const mimeType = pickMimeType();
    const chunks = [];

    try {
      const recorderOptions = {
        videoBitsPerSecond: RECORDER_VIDEO_BPS,
        audioBitsPerSecond: RECORDER_AUDIO_BPS,
      };

      if (mimeType) {
        recorderOptions.mimeType = mimeType;
      }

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
          await saveRecordingBlob(blob);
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
