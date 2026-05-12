import { computed, onBeforeUnmount, ref } from 'vue';

// --- MIME helpers ----------------------------------------------------------

const CANDIDATE_VIDEO_MIME_TYPES = [
  'video/webm;codecs=vp9,opus',
  'video/webm;codecs=vp8,opus',
  'video/webm;codecs=vp8',
  'video/webm',
  'video/mp4',
];

const CANDIDATE_AUDIO_MIME_TYPES = [
  'audio/webm;codecs=opus',
  'audio/ogg;codecs=opus',
  'audio/webm',
  'audio/mp4',
];

function pickVideoMimeType() {
  if (typeof MediaRecorder === 'undefined') {
    return '';
  }
  for (const type of CANDIDATE_VIDEO_MIME_TYPES) {
    if (MediaRecorder.isTypeSupported(type)) {
      return type;
    }
  }
  return '';
}

function pickAudioMimeType() {
  if (typeof MediaRecorder === 'undefined') {
    return '';
  }
  for (const type of CANDIDATE_AUDIO_MIME_TYPES) {
    if (MediaRecorder.isTypeSupported(type)) {
      return type;
    }
  }
  return '';
}

/**
 * Ràng buộc audio getUserMedia thống nhất (bật camera + thu âm cùng luồng hoặc chỉ mic).
 *
 * @param {object} options — thường truyền micEchoCancellation, micNoiseSuppression, …
 */
export function voiceActingMicAudioConstraints(options = {}) {
  return {
    echoCancellation: options.micEchoCancellation ?? false,
    noiseSuppression: options.micNoiseSuppression ?? false,
    autoGainControl: options.micAutoGainControl ?? false,
    channelCount: options.micChannelCount ?? 1,
  };
}

function estimateVideoBitsPerSecond(width, height, opts) {
  if (typeof opts.videoBitsPerSecond === 'function') {
    return opts.videoBitsPerSecond(width, height, opts);
  }
  if (typeof opts.videoBitsPerSecond === 'number') {
    return opts.videoBitsPerSecond;
  }
  const pixels = Math.max(1, width * height);
  const heur = Math.round(pixels * 0.4);
  return Math.min(8_000_000, Math.max(1_200_000, heur));
}

// --- Tải xuống (khi không dùng onRecordingReady) -----------------------------

async function saveBlobToDisk(blob, suggestedName) {
  if (typeof window !== 'undefined' && 'showSaveFilePicker' in window) {
    const handle = await window.showSaveFilePicker({ suggestedName });
    const writable = await handle.createWritable();
    await writable.write(blob);
    await writable.close();
    return;
  }
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = suggestedName;
  a.click();
  URL.revokeObjectURL(url);
}

function stopAllTracks(stream) {
  if (!stream?.getTracks) {
    return;
  }
  stream.getTracks().forEach(t => {
    try {
      t.stop();
    } catch {
      // ignore
    }
  });
}

function isIOS() {
  if (typeof navigator === 'undefined') {
    return false;
  }
  return (
    /iPad|iPhone|iPod/.test(navigator.userAgent) ||
    (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)
  );
}

function isLikelyUnreliableWebAudio() {
  return isIOS();
}

function fitDimensions(w, h, maxW, maxH) {
  const aw = w || 1280;
  const ah = h || 720;
  const r = Math.min(maxW / aw, maxH / ah, 1);
  return {
    width: Math.max(2, Math.round(aw * r)),
    height: Math.max(2, Math.round(ah * r)),
  };
}

/** object-fit: cover — video hoặc img vào hình chữ nhật đích */
function drawImageMediaCover(ctx, el, dx, dy, dWidth, dHeight) {
  if (!el) {
    return false;
  }
  const isVideo = el instanceof HTMLVideoElement;
  if (isVideo && el.readyState < 2) {
    return false;
  }
  const nw = isVideo ? el.videoWidth || 0 : el.naturalWidth || el.width || 0;
  const nh = isVideo ? el.videoHeight || 0 : el.naturalHeight || el.height || 0;
  if (nw < 2 || nh < 2) {
    return false;
  }
  const destAspect = dWidth / dHeight;
  const srcAspect = nw / nh;
  let sx;
  let sy;
  let sw;
  let sh;
  if (srcAspect > destAspect) {
    sh = nh;
    sw = nh * destAspect;
    sx = (nw - sw) / 2;
    sy = 0;
  } else {
    sw = nw;
    sh = nw / destAspect;
    sx = 0;
    sy = (nh - sh) / 2;
  }
  ctx.drawImage(el, sx, sy, sw, sh, dx, dy, dWidth, dHeight);
  return true;
}

/**
 * Mobile xếp chồng 9:16: thu nhỏ khung camera trong nửa dưới (0.55–1).
 * Giá trị nhỏ hơn 1 = mặt nhỏ hơn / trông xa hơn; kích thước file canvas vẫn chuẩn 9:16.
 */
/** Thu nhỏ khung mặt trong ô camera (0.55–1). <1 = mặt nhỏ hơn / trông xa hơn; có viền đen quanh nếu <1. */
export const VOICE_ACTING_MOBILE_CAMERA_FRAME_SCALE = 0.83;

/** object-fit: contain — hiện trọn khung nguồn, viền đen nếu tỷ lệ khác (mobile camera gần mặt). */
function drawImageMediaContain(
  ctx,
  el,
  dx,
  dy,
  dWidth,
  dHeight,
  frameScale = 1
) {
  if (!el) {
    return false;
  }
  const isVideo = el instanceof HTMLVideoElement;
  if (isVideo && el.readyState < 2) {
    return false;
  }
  const nw = isVideo ? el.videoWidth || 0 : el.naturalWidth || el.width || 0;
  const nh = isVideo ? el.videoHeight || 0 : el.naturalHeight || el.height || 0;
  if (nw < 2 || nh < 2) {
    return false;
  }
  const scale = Math.min(dWidth / nw, dHeight / nh);
  let dw = Math.max(2, Math.round(nw * scale));
  let dh = Math.max(2, Math.round(nh * scale));
  const fs = Math.max(0.55, Math.min(1, Number(frameScale) || 1));
  if (fs < 1) {
    dw = Math.max(2, Math.round(dw * fs));
    dh = Math.max(2, Math.round(dh * fs));
  }
  const ox = dx + Math.round((dWidth - dw) / 2);
  const oy = dy + Math.round((dHeight - dh) / 2);
  ctx.drawImage(el, 0, 0, nw, nh, ox, oy, dw, dh);
  return true;
}

/**
 * Mobile camera trước: object-fit cover (khớp preview khi ô đúng 3:4) + gương ngang;
 * frameScale thu nhỏ thêm trong ô.
 */
function drawMobileSelfieCamera(
  ctx,
  el,
  dx,
  dy,
  dWidth,
  dHeight,
  frameScale = 1
) {
  if (!el) {
    return false;
  }
  const isVideo = el instanceof HTMLVideoElement;
  if (isVideo && el.readyState < 2) {
    return false;
  }
  const nw = isVideo ? el.videoWidth || 0 : el.naturalWidth || el.width || 0;
  const nh = isVideo ? el.videoHeight || 0 : el.naturalHeight || el.height || 0;
  if (nw < 2 || nh < 2) {
    return false;
  }
  const fs = Math.max(0.55, Math.min(1, Number(frameScale) || 1));
  let ix = dx;
  let iy = dy;
  let iw = dWidth;
  let ih = dHeight;
  if (fs < 1) {
    iw = Math.max(2, Math.round(dWidth * fs));
    ih = Math.max(2, Math.round(dHeight * fs));
    ix = dx + Math.round((dWidth - iw) / 2);
    iy = dy + Math.round((dHeight - ih) / 2);
  }
  // object-fit: cover — khớp preview mobile (wrapper 3:4 + cover).
  const scale = Math.max(iw / nw, ih / nh);
  const sw = iw / scale;
  const sh = ih / scale;
  const sx = Math.max(0, Math.round((nw - sw) / 2));
  const sy = Math.max(0, Math.round((nh - sh) / 2));
  const cx = ix + iw / 2;
  const cy = iy + ih / 2;
  ctx.save();
  ctx.translate(cx, cy);
  ctx.scale(-1, 1);
  ctx.drawImage(el, sx, sy, sw, sh, -iw / 2, -ih / 2, iw, ih);
  ctx.restore();
  return true;
}

// --- Burn-in phụ đề (canvas chỉ có pixel video; WebVTT không tự vào bản ghi) -----

function stripVttCueText(raw) {
  if (raw == null) {
    return '';
  }
  return String(raw)
    .replace(/<[^>]+>/g, '')
    .replace(/&nbsp;/gi, ' ')
    .replace(/&amp;/g, '&')
    .replace(/&lt;/g, '<')
    .replace(/&gt;/g, '>')
    .replace(/&quot;/g, '"')
    .replace(/&#39;/g, "'")
    .trim();
}

function cueTextsAtTime(track, videoEl) {
  const t = Number(videoEl?.currentTime) || 0;
  const lines = [];
  try {
    const active = track?.activeCues;
    if (active && active.length > 0) {
      for (let i = 0; i < active.length; i++) {
        const c = active[i];
        if (c?.text) {
          lines.push(stripVttCueText(c.text));
        }
      }
      const joined = lines.filter(Boolean).join('\n').trim();
      if (joined) {
        return joined;
      }
    }
  } catch {
    // fallback bên dưới
  }
  const cues = track?.cues;
  if (!cues || cues.length === 0) {
    return '';
  }
  const fb = [];
  for (let i = 0; i < cues.length; i++) {
    const c = cues[i];
    if (c && t >= c.startTime && t < c.endTime && c.text) {
      fb.push(stripVttCueText(c.text));
    }
  }
  return fb.filter(Boolean).join('\n').trim();
}

function getActiveBurnInSubtitleText(videoEl) {
  if (!videoEl || typeof videoEl !== 'object') {
    return '';
  }
  try {
    const tracks = videoEl.textTracks;
    if (!tracks || tracks.length === 0) {
      return '';
    }
    for (let i = 0; i < tracks.length; i++) {
      const track = tracks[i];
      if (!track || (track.kind !== 'subtitles' && track.kind !== 'captions')) {
        continue;
      }
      if (track.mode === 'disabled') {
        continue;
      }
      const text = cueTextsAtTime(track, videoEl);
      if (text) {
        return text;
      }
    }
  } catch {
    return '';
  }
  return '';
}

function wrapSubtitleLines(ctx, text, maxWidth) {
  const lines = [];
  const paragraphs = String(text).split(/\n/);
  for (let p = 0; p < paragraphs.length; p++) {
    const words = paragraphs[p].trim().split(/\s+/).filter(Boolean);
    let line = '';
    for (let w = 0; w < words.length; w++) {
      const word = words[w];
      const test = line ? `${line} ${word}` : word;
      if (ctx.measureText(test).width <= maxWidth) {
        line = test;
      } else {
        if (line) {
          lines.push(line);
        }
        line = word;
      }
    }
    if (line) {
      lines.push(line);
    }
  }
  return lines;
}

function drawBurnInSubtitlesInRect(ctx, rectX, rectY, rectW, rectH, text) {
  const t = String(text || '').trim();
  if (!t || rectW < 8 || rectH < 8) {
    return;
  }
  const pad = Math.max(6, Math.round(rectW * 0.02));
  const fontSize = Math.max(12, Math.min(52, Math.round(rectH * 0.052)));
  ctx.save();
  ctx.font = `600 ${fontSize}px ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif`;
  ctx.textAlign = 'center';
  ctx.textBaseline = 'bottom';
  const maxW = Math.max(48, rectW - pad * 2);
  const lines = wrapSubtitleLines(ctx, t, maxW);
  if (!lines.length) {
    ctx.restore();
    return;
  }
  const lineHeight = Math.round(fontSize * 1.28);
  const subtitleCenterY = rectY + rectH * 0.68;
  const stackHeight = (lines.length - 1) * lineHeight;
  let y = subtitleCenterY + stackHeight / 2;
  for (let i = lines.length - 1; i >= 0; i--) {
    const line = lines[i];
    const cx = rectX + rectW / 2;
    ctx.lineJoin = 'round';
    ctx.lineWidth = Math.max(2, Math.round(fontSize * 0.14));
    ctx.strokeStyle = 'rgba(0,0,0,0.9)';
    ctx.fillStyle = '#ffffff';
    ctx.strokeText(line, cx, y);
    ctx.fillText(line, cx, y);
    y -= lineHeight;
  }
  ctx.restore();
}

// ============================================================================
// useVoiceActingRecorderClient
// ============================================================================

/**
 * Ghi lồng tiếng phía client: file video (WebM/…) + (tuỳ chọn) bản lồng tách
 * (audio, thường là Opus/WebM). Phát lại: `<video src=...>` + `<audio src=...>`,
 * cùng `currentTime` để đồng bộ. MP3 thuần cần encoder ngoài (ffmpeg.wasm, v.v.).
 *
 * Tương thích: `onRecordingReady(videoBlob, videoMime)` — giống bản cũ.
 * Mở rộng: `onDubAudioReady(dubBlob, audioMime)` khi ghi tách thành công.
 *
 * Mặc định `micOnlyAudio: true` — bản ghi WebM chỉ gồm tiếng mic, không tích hợp
 * âm thanh bài / tab / màn hình. Đặt `micOnlyAudio: false` nếu cần cộng tín hiệu hệ thống.
 *
 * @param {object} options
 */
export function useVoiceActingRecorderClient(options) {
  const isRecording = ref(false);
  const isMobileImmersiveMode = ref(false);
  const recordingError = ref('');
  const elapsedSeconds = ref(0);
  const usedSplitRecording = ref(false);
  /** Lệch gợi ý giữa start video vs start audio (giây), để client chỉnh sync */
  const syncHintSeconds = ref(0);

  const isSupported = computed(
    () => typeof window !== 'undefined' && typeof MediaRecorder !== 'undefined'
  );

  const elapsedLabel = computed(() => {
    const sec = elapsedSeconds.value;
    const m = String(Math.floor(sec / 60)).padStart(2, '0');
    const s = String(sec % 60).padStart(2, '0');
    return `${m}:${s}`;
  });

  const opt = { ...options };
  if (opt.micGain === undefined) {
    opt.micGain = 1.25;
  }
  if (opt.targetFps === undefined) {
    opt.targetFps = 30;
  }
  if (opt.maxCanvasWidth === undefined) {
    opt.maxCanvasWidth = 1280;
  }
  if (opt.maxCanvasHeight === undefined) {
    opt.maxCanvasHeight = 720;
  }
  if (opt.mediaRecorderTimesliceMs === undefined) {
    opt.mediaRecorderTimesliceMs = 1000;
  }
  if (opt.preferSplitRecording === undefined) {
    opt.preferSplitRecording = true;
  }
  if (opt.micOnlyAudio === undefined) {
    opt.micOnlyAudio = true;
  }
  if (opt.includeDisplayAudio === undefined) {
    opt.includeDisplayAudio = false;
  }
  if (opt.includeVideoAudio === undefined) {
    opt.includeVideoAudio = false;
  }
  if (opt.useWakeLockOnRecord === undefined) {
    opt.useWakeLockOnRecord = true;
  }
  if (opt.useOrientationLockOnMobile === undefined) {
    opt.useOrientationLockOnMobile = true;
  }
  if (opt.audioBitsPerSecond === undefined) {
    opt.audioBitsPerSecond = 128000;
  }
  if (opt.mobile9x16Stacked === undefined) {
    opt.mobile9x16Stacked = true;
  }
  if (opt.burnInSubtitles === undefined) {
    opt.burnInSubtitles = true;
  }

  let drawIntervalId = 0;
  let timerId = 0;
  let videoRecorder = null;
  let audioRecorder = null;
  let combinedRecorder = null;
  let captureStream = null;
  let displayStreamRef = null;
  let micStream = null;
  let audioContext = null;
  let dubDestination = null;
  let errorTimeoutId = 0;
  let previousBodyOverflow = '';
  let previousHtmlOverflow = '';
  let wakeLock = null;
  let useCombinedFallback = false;
  let syncVideoStart = 0;
  let syncAudioStart = 0;
  let videoChunks = [];
  let audioChunks = [];
  let combinedChunks = [];
  let videoMimeUsed = '';
  let audioMimeUsed = '';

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
    const prefer = options.preferFullscreenOnMobile ?? true;
    if (!prefer) {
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
    } catch {
      return false;
    }
  };

  const exitRecordingFullscreen = async () => {
    if (typeof document === 'undefined' || !document.fullscreenElement) {
      return;
    }
    try {
      await document.exitFullscreen();
    } catch {
      // ignore
    }
  };

  const releaseWakeLock = async () => {
    if (wakeLock) {
      try {
        await wakeLock.release();
      } catch {
        // ignore
      }
      wakeLock = null;
    }
  };

  const requestWakeLock = async () => {
    if (!opt.useWakeLockOnRecord) {
      return;
    }
    if (typeof navigator === 'undefined' || !navigator.wakeLock) {
      return;
    }
    try {
      wakeLock = await navigator.wakeLock.request('screen');
    } catch {
      // ignore
    }
  };

  const lockOrientation = async () => {
    if (!opt.useOrientationLockOnMobile) {
      return;
    }
    if (typeof window === 'undefined' || !window.screen?.orientation?.lock) {
      return;
    }
    const so = window.screen.orientation;
    try {
      await so.lock('portrait');
    } catch {
      try {
        await so.lock('portrait-primary');
      } catch {
        // Không fallback landscape — mobile lồng tiếng cần dọc để khớp camera/mặt.
      }
    }
  };

  const unlockOrientation = () => {
    if (typeof window === 'undefined' || !window.screen?.orientation) {
      return;
    }
    if (typeof window.screen.orientation.unlock === 'function') {
      try {
        window.screen.orientation.unlock();
      } catch {
        // ignore
      }
    }
  };

  const stopTicker = () => {
    if (timerId) {
      window.clearInterval(timerId);
      timerId = 0;
    }
  };

  const stopDrawLoop = () => {
    if (drawIntervalId) {
      window.clearInterval(drawIntervalId);
      drawIntervalId = 0;
    }
  };

  const teardownAudioGraph = () => {
    if (dubDestination) {
      try {
        dubDestination.disconnect?.();
      } catch {
        // ignore
      }
      dubDestination = null;
    }
    if (audioContext) {
      audioContext.close().catch(() => {});
      audioContext = null;
    }
  };

  const releaseMediaResources = () => {
    stopTicker();
    stopDrawLoop();
    releaseWakeLock();
    unlockOrientation();
    if (displayStreamRef) {
      stopAllTracks(displayStreamRef);
      displayStreamRef = null;
    }
    if (captureStream) {
      stopAllTracks(captureStream);
      captureStream = null;
    }
    if (micStream) {
      stopAllTracks(micStream);
      micStream = null;
    }
    teardownAudioGraph();
    videoRecorder = null;
    audioRecorder = null;
    combinedRecorder = null;
  };

  const getAudioContextClass = () =>
    window.AudioContext || window.webkitAudioContext;

  const buildDubStream = async baseForMix => {
    const AC = getAudioContextClass();
    if (!AC) {
      return { dubStream: null, graph: null };
    }
    if (isLikelyUnreliableWebAudio() && !options.allowWebAudioOnIOS) {
      return { dubStream: null, graph: null };
    }

    if (audioContext) {
      teardownAudioGraph();
    }
    audioContext = new AC();
    if (audioContext.state === 'suspended') {
      await audioContext.resume();
    }
    dubDestination = audioContext.createMediaStreamDestination();

    const c = {
      ...opt.compressor,
    };
    const compressor = audioContext.createDynamicsCompressor();
    compressor.threshold.setValueAtTime(
      c.threshold ?? -24,
      audioContext.currentTime
    );
    compressor.knee.setValueAtTime(c.knee ?? 20, audioContext.currentTime);
    compressor.ratio.setValueAtTime(c.ratio ?? 4, audioContext.currentTime);
    compressor.attack.setValueAtTime(
      c.attack ?? 0.006,
      audioContext.currentTime
    );
    compressor.release.setValueAtTime(
      c.release ?? 0.2,
      audioContext.currentTime
    );

    const gain = audioContext.createGain();
    gain.gain.setValueAtTime(
      Math.min(4, Math.max(0, opt.micGain)),
      audioContext.currentTime
    );

    const sharedForMic =
      typeof options.getSharedAudioMediaStream === 'function'
        ? options.getSharedAudioMediaStream()
        : null;
    const sharedAudioOk =
      sharedForMic?.getAudioTracks?.()?.some(t => t.readyState === 'live') ??
      false;

    let micSourceStream = null;
    try {
      if (sharedAudioOk) {
        /** Một số máy không cho mic thứ hai khi đã mở camera chỉ-video — dùng mic từ cùng luồng camera. */
        micSourceStream = sharedForMic;
      } else {
        micStream = await navigator.mediaDevices.getUserMedia({
          audio: voiceActingMicAudioConstraints(options),
          video: false,
        });
        micSourceStream = micStream;
      }
    } catch (e) {
      teardownAudioGraph();
      throw e;
    }

    if (audioContext.state === 'suspended') {
      await audioContext.resume();
    }

    const micNode = audioContext.createMediaStreamSource(micSourceStream);
    micNode.connect(gain);
    gain.connect(compressor);
    compressor.connect(dubDestination);

    const mode = options.mode || 'canvas';
    if (!opt.micOnlyAudio) {
      if (mode === 'screen' && baseForMix && opt.includeDisplayAudio) {
        const has =
          baseForMix.getAudioTracks && baseForMix.getAudioTracks().length > 0;
        if (has) {
          const disp = audioContext.createMediaStreamSource(baseForMix);
          const dispGain = audioContext.createGain();
          dispGain.gain.setValueAtTime(0.85, audioContext.currentTime);
          disp.connect(dispGain);
          dispGain.connect(dubDestination);
        }
      }
      if (mode === 'canvas' && opt.includeVideoAudio && baseForMix) {
        try {
          const has =
            baseForMix.getAudioTracks && baseForMix.getAudioTracks().length > 0;
          if (has) {
            const vid = audioContext.createMediaStreamSource(baseForMix);
            const vGain = audioContext.createGain();
            vGain.gain.setValueAtTime(0.6, audioContext.currentTime);
            vid.connect(vGain);
            vGain.connect(dubDestination);
          }
        } catch {
          // ignore
        }
      }
    }

    return {
      dubStream: new MediaStream(
        Array.from(dubDestination.stream.getAudioTracks())
      ),
      graph: { compressor, gain },
    };
  };

  const drawFrame = (ctx, canvas, mainVideo, cameraVideo) => {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    ctx.drawImage(mainVideo, 0, 0, canvas.width, canvas.height);
    // Apply copyright mask only after 10 seconds of video playback
    if (mainVideo?.currentTime >= 10) {
      drawCopyrightMaskInRect(ctx, 0, 0, canvas.width, canvas.height);
    }
    const canDrawCamera =
      cameraVideo &&
      cameraVideo.readyState >= 2 &&
      options.getCameraEnabled?.() === true;
    if (canDrawCamera) {
      const diameter = Math.round(Math.min(canvas.width, canvas.height) * 0.24);
      const margin = Math.round(diameter * 0.15);
      const x = canvas.width - diameter - margin;
      const y = canvas.height - diameter - margin - 60;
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
    if (opt.burnInSubtitles !== false && mainVideo) {
      const txt = getActiveBurnInSubtitleText(mainVideo);
      drawBurnInSubtitlesInRect(ctx, 0, 0, canvas.width, canvas.height, txt);
    }
  };

  const drawCopyrightMaskInRect = (ctx, x, y, width, height) => {
    if (!ctx || width <= 0 || height <= 0) {
      return;
    }

    const maskMargin = 0;
    const maskWidth = Math.max(64, Math.round(width * 0.36));
    const maskHeight = 85;
    const maskX = x + maskMargin;
    const maskY = y + maskMargin;

    ctx.save();
    // Darker background to better hide content behind it
    ctx.fillStyle = 'rgba(15, 23, 42, 0.94)';
    ctx.fillRect(maskX, maskY, maskWidth, maskHeight);

    // Draw watermark text
    const fontSize = Math.max(9, Math.round(maskHeight * 0.35));
    ctx.font = `bold ${fontSize}px Arial, sans-serif`;
    ctx.fillStyle = 'rgba(255, 255, 255, 0.95)';
    ctx.textAlign = 'center';
    ctx.textBaseline = 'middle';

    const centerX = maskX + maskWidth / 2;
    const line1Y = maskY + maskHeight * 0.35;
    const line2Y = maskY + maskHeight * 0.7;

    ctx.fillText('#longtieng100day', centerX, line1Y);
    ctx.fillText('Trên Little Cat', centerX, line2Y);

    ctx.restore();
  };

  /** Mobile: canvas 9:16 — nửa trên video bài (cover); nửa dưới camera 3:4 căn giữa (khớp preview iPhone). */
  const drawFrameMobile9x16 = (ctx, canvas, mainVideo, cameraVideo) => {
    const w = canvas.width;
    const h = canvas.height;
    const h2 = h / 2;
    ctx.fillStyle = '#000000';
    ctx.fillRect(0, 0, w, h);
    drawImageMediaCover(ctx, mainVideo, 0, 0, w, h2);
    // Apply copyright mask only after 10 seconds of video playback
    if (mainVideo?.currentTime >= 10) {
      drawCopyrightMaskInRect(ctx, 0, 0, w, h2);
    }
    if (opt.burnInSubtitles !== false && mainVideo) {
      const txt = getActiveBurnInSubtitleText(mainVideo);
      drawBurnInSubtitlesInRect(ctx, 0, 0, w, h2, txt);
    }
    const canCam =
      cameraVideo &&
      cameraVideo.readyState >= 2 &&
      options.getCameraEnabled?.() === true;
    if (canCam) {
      ctx.fillStyle = '#000000';
      ctx.fillRect(0, h2, w, h2);
      let camH = h2;
      let camW = Math.round((camH * 3) / 4);
      if (camW > w) {
        camW = w;
        camH = Math.round((camW * 4) / 3);
      }
      const camX = Math.floor((w - camW) / 2);
      const camY = h2 + Math.floor((h2 - camH) / 2) - 60;
      drawMobileSelfieCamera(
        ctx,
        cameraVideo,
        camX,
        camY,
        camW,
        camH,
        VOICE_ACTING_MOBILE_CAMERA_FRAME_SCALE
      );
    } else {
      ctx.fillStyle = '#0f172a';
      ctx.fillRect(0, h2, w, h2);
    }
    ctx.strokeStyle = 'rgba(255,255,255,0.2)';
    ctx.lineWidth = Math.max(1, Math.round(w / 540));
    ctx.beginPath();
    ctx.moveTo(0, h2);
    ctx.lineTo(w, h2);
    ctx.stroke();
  };

  const finishRecordingFlow = async () => {
    if (useCombinedFallback && combinedRecorder) {
      const blob = new Blob(combinedChunks, {
        type: videoMimeUsed || 'video/webm',
      });
      if (blob.size > 0) {
        if (typeof options.onRecordingReady === 'function') {
          await options.onRecordingReady(blob, videoMimeUsed || 'video/webm');
        } else {
          const time = new Date().toISOString().replace(/[:.]/g, '-');
          await saveBlobToDisk(blob, `voice-acting-combined-${time}.webm`);
        }
      }
      return;
    }

    const vBlob = new Blob(videoChunks, {
      type: videoMimeUsed || 'video/webm',
    });
    if (vBlob.size > 0) {
      if (typeof options.onRecordingReady === 'function') {
        await options.onRecordingReady(vBlob, videoMimeUsed || 'video/webm');
      } else {
        const time = new Date().toISOString().replace(/[:.]/g, '-');
        await saveBlobToDisk(vBlob, `voice-acting-video-${time}.webm`);
      }
    }

    if (usedSplitRecording.value && options.onDubAudioReady) {
      const aBlob = new Blob(audioChunks, {
        type: audioMimeUsed || 'audio/webm',
      });
      if (aBlob.size > 0) {
        await options.onDubAudioReady(aBlob, audioMimeUsed || 'audio/webm');
      }
    }
  };

  const startRecording = async () => {
    setRecordingError('');
    usedSplitRecording.value = false;
    useCombinedFallback = false;
    syncHintSeconds.value = 0;
    videoChunks.length = 0;
    audioChunks.length = 0;
    combinedChunks.length = 0;
    if (!isSupported.value) {
      setRecordingError('Trình duyệt không hỗ trợ MediaRecorder.');
      return false;
    }

    const didEnterFullscreen = await requestRecordingFullscreen();
    if (shouldUseMobileFullscreen() && !didEnterFullscreen) {
      setMobileImmersiveMode(true);
    }
    await requestWakeLock();
    await lockOrientation();

    const mode = options.mode || 'canvas';
    let displayStream = null;
    let mainVideo = null;
    let baseForDub = null;
    let outputW = 1280;
    let outputH = 720;
    const preferSplit = opt.preferSplitRecording;
    const forceCombine =
      (isIOS() && options.forceSingleMediaRecorderOnIOS !== false) ||
      !preferSplit;

    if (mode === 'screen') {
      try {
        // micOnly: không xin quyền / không ghi system audio; chỉ track video
        const wantSystemAudio = !opt.micOnlyAudio;
        displayStream = await navigator.mediaDevices.getDisplayMedia({
          video: { frameRate: { ideal: opt.targetFps } },
          audio: wantSystemAudio,
        });
      } catch (error) {
        setRecordingError(
          error?.name === 'NotAllowedError'
            ? 'Bạn đã từ chối quyền quay màn hình.'
            : 'Không thể quay màn hình. Vui lòng thử lại.'
        );
        await releaseWakeLock();
        unlockOrientation();
        await exitRecordingFullscreen();
        setMobileImmersiveMode(false);
        return false;
      }
      displayStreamRef = displayStream;
      const vt = displayStream.getVideoTracks()[0] ?? null;
      captureStream = new MediaStream();
      if (vt) {
        captureStream.addTrack(vt);
        vt.onended = () => {
          stopRecording();
        };
        const vs = vt.getSettings?.() || {};
        outputW = vs.width || 1280;
        outputH = vs.height || 720;
      }
      if (opt.micOnlyAudio) {
        displayStream.getAudioTracks().forEach(track => {
          try {
            track.stop();
          } catch {
            // ignore
          }
        });
        baseForDub = null;
      } else {
        baseForDub = displayStream;
      }
    } else {
      mainVideo = options.getMainVideo?.();
      if (!mainVideo) {
        setRecordingError('Không tìm thấy video để quay.');
        await releaseWakeLock();
        unlockOrientation();
        return false;
      }
      if (mainVideo.readyState < 2) {
        setRecordingError(
          'Video chưa sẵn sàng. Vui lòng bấm Play rồi thử lại.'
        );
        await releaseWakeLock();
        unlockOrientation();
        return false;
      }
      if (opt.burnInSubtitles !== false) {
        try {
          const tracks = mainVideo.textTracks;
          if (tracks?.length) {
            for (let i = 0; i < tracks.length; i++) {
              const tr = tracks[i];
              if (
                tr &&
                (tr.kind === 'subtitles' || tr.kind === 'captions') &&
                tr.mode === 'disabled'
              ) {
                tr.mode = 'hidden';
              }
            }
          }
        } catch {
          // ignore
        }
      }
      const mobileStack9x16 =
        opt.mobile9x16Stacked &&
        typeof window !== 'undefined' &&
        window.matchMedia('(max-width: 767px)').matches;

      let cw;
      let ch;
      if (mobileStack9x16) {
        const maxW = Math.min(1080, opt.maxCanvasWidth || 1280);
        cw = Math.max(360, Math.round(maxW));
        ch = Math.round((cw * 16) / 9);
      } else {
        const fitted = fitDimensions(
          mainVideo.videoWidth,
          mainVideo.videoHeight,
          opt.maxCanvasWidth,
          opt.maxCanvasHeight
        );
        cw = fitted.width;
        ch = fitted.height;
      }
      const canvas = document.createElement('canvas');
      canvas.width = cw;
      canvas.height = ch;
      const ctx = canvas.getContext('2d', { alpha: false });
      if (!ctx) {
        setRecordingError('Không khởi tạo được bộ vẽ hình.');
        await releaseWakeLock();
        unlockOrientation();
        return false;
      }
      const cameraVideo = options.getCameraVideo?.() ?? null;
      const fps = Math.max(6, Math.min(60, opt.targetFps));
      const intervalMs = 1000 / fps;
      const tick = () => {
        if (mobileStack9x16) {
          drawFrameMobile9x16(ctx, canvas, mainVideo, cameraVideo);
        } else {
          drawFrame(ctx, canvas, mainVideo, cameraVideo);
        }
      };
      tick();
      drawIntervalId = window.setInterval(tick, intervalMs);

      captureStream = new MediaStream();
      const cap = canvas.captureStream(fps);
      const vtr = cap.getVideoTracks()[0] ?? null;
      if (vtr) {
        captureStream.addTrack(vtr);
      }
      const set = vtr?.getSettings?.() || {};
      outputW = set.width || cw;
      outputH = set.height || ch;

      const includeVideoAudio =
        !opt.micOnlyAudio && options.includeVideoAudio === true;
      if (includeVideoAudio && typeof mainVideo.captureStream === 'function') {
        try {
          baseForDub = mainVideo.captureStream();
        } catch {
          baseForDub = null;
        }
      } else {
        baseForDub = null;
      }
    }

    let dubInfo = { dubStream: null };
    try {
      dubInfo = await buildDubStream(baseForDub);
    } catch (error) {
      teardownAudioGraph();
      if (!isLikelyUnreliableWebAudio()) {
        setRecordingError(
          error?.name === 'NotAllowedError'
            ? 'Bạn đã từ chối quyền microphone. Video có thể không có tiếng lồng.'
            : 'Không mở được microphone.'
        );
      }
    }
    if (
      !dubInfo.dubStream ||
      (dubInfo.dubStream.getAudioTracks() || []).length === 0
    ) {
      dubInfo = { dubStream: null };
    }
    if (!dubInfo.dubStream) {
      try {
        const shared = options.getSharedAudioMediaStream?.();
        const sharedTracks =
          shared?.getAudioTracks?.()?.filter(t => t.readyState === 'live') ??
          [];
        if (sharedTracks.length > 0) {
          dubInfo = {
            dubStream: new MediaStream(sharedTracks),
          };
        } else {
          micStream = await navigator.mediaDevices.getUserMedia({
            audio: voiceActingMicAudioConstraints(options),
            video: false,
          });
          dubInfo = {
            dubStream: new MediaStream(Array.from(micStream.getAudioTracks())),
          };
        }
      } catch (e) {
        setRecordingError(
          e?.name === 'NotAllowedError'
            ? 'Cần microphone để lồng tiếng.'
            : 'Không mở được microphone.'
        );
        if (forceCombine && mode === 'canvas') {
          // video tĩnh không tiếng
        }
        if (mode === 'screen' && !displayStream) {
          releaseMediaResources();
          return false;
        }
      }
    }

    const vBps = estimateVideoBitsPerSecond(outputW, outputH, opt);
    const ts = opt.mediaRecorderTimesliceMs;
    const useSplit = Boolean(
      preferSplit &&
        dubInfo.dubStream &&
        dubInfo.dubStream.getAudioTracks().length > 0 &&
        !forceCombine
    );
    if (useSplit && !isLikelyUnreliableWebAudio()) {
      const trySplit = () => {
        const vm = pickVideoMimeType();
        const am = pickAudioMimeType();
        if (!vm || !am) {
          return false;
        }
        if (!dubInfo.dubStream?.getAudioTracks?.().length) {
          return false;
        }
        let vr;
        let ar;
        try {
          vr = new MediaRecorder(captureStream, {
            mimeType: vm,
            videoBitsPerSecond: vBps,
          });
          ar = new MediaRecorder(dubInfo.dubStream, {
            mimeType: am,
            audioBitsPerSecond: opt.audioBitsPerSecond,
          });
        } catch {
          return false;
        }
        usedSplitRecording.value = true;
        videoMimeUsed = vm;
        audioMimeUsed = am;
        videoRecorder = vr;
        audioRecorder = ar;
        videoRecorder.ondataavailable = e => {
          if (e.data?.size) {
            videoChunks.push(e.data);
          }
        };
        audioRecorder.ondataavailable = e => {
          if (e.data?.size) {
            audioChunks.push(e.data);
          }
        };
        let vDone = false;
        let aDone = false;
        const maybeFinish = () => {
          if (!vDone || !aDone) {
            return;
          }
          Promise.resolve(finishRecordingFlow())
            .catch(() => setRecordingError('Không lưu được. Vui lòng thử lại.'))
            .finally(() => {
              releaseMediaResources();
              isRecording.value = false;
              setMobileImmersiveMode(false);
              exitRecordingFullscreen();
            });
        };
        videoRecorder.onstop = () => {
          vDone = true;
          maybeFinish();
        };
        audioRecorder.onstop = () => {
          aDone = true;
          maybeFinish();
        };
        return true;
      };
      if (trySplit()) {
        // đã tạo videoRecorder + audioRecorder
      } else {
        useCombinedFallback = true;
        usedSplitRecording.value = false;
        videoRecorder = null;
        audioRecorder = null;
      }
    } else {
      useCombinedFallback = true;
      usedSplitRecording.value = false;
    }

    if (useCombinedFallback) {
      const out = new MediaStream();
      captureStream.getVideoTracks().forEach(t => out.addTrack(t));
      if (dubInfo.dubStream) {
        dubInfo.dubStream.getAudioTracks().forEach(t => out.addTrack(t));
      } else if (micStream) {
        micStream.getAudioTracks().forEach(t => out.addTrack(t));
      }
      videoMimeUsed = pickVideoMimeType();
      if (!videoMimeUsed) {
        releaseMediaResources();
        setRecordingError(
          'Không thể ghi với định dạng hợp lệ trên trình duyệt này.'
        );
        return false;
      }
      try {
        combinedRecorder = new MediaRecorder(out, {
          mimeType: videoMimeUsed,
          videoBitsPerSecond: vBps,
          audioBitsPerSecond: opt.audioBitsPerSecond,
        });
      } catch {
        try {
          combinedRecorder = new MediaRecorder(out);
        } catch {
          releaseMediaResources();
          setRecordingError('Không thể khởi tạo ghi hình.');
          return false;
        }
        videoMimeUsed = combinedRecorder.mimeType || videoMimeUsed;
      }
      combinedRecorder.ondataavailable = e => {
        if (e.data?.size) {
          combinedChunks.push(e.data);
        }
      };
      combinedRecorder.onstop = () => {
        Promise.resolve(finishRecordingFlow())
          .catch(() => setRecordingError('Không lưu được. Vui lòng thử lại.'))
          .finally(() => {
            releaseMediaResources();
            isRecording.value = false;
            setMobileImmersiveMode(false);
            exitRecordingFullscreen();
          });
      };
    }

    elapsedSeconds.value = 0;
    timerId = window.setInterval(() => {
      elapsedSeconds.value += 1;
    }, 1000);
    isRecording.value = true;
    const now = performance.now();
    if (useCombinedFallback && combinedRecorder) {
      try {
        combinedRecorder.start(ts);
        syncVideoStart = now;
        syncAudioStart = now;
      } catch (e) {
        releaseMediaResources();
        isRecording.value = false;
        setRecordingError('Không bắt đầu được ghi.');
        return false;
      }
    } else {
      try {
        syncVideoStart = performance.now();
        videoRecorder.start(ts);
        syncAudioStart = performance.now();
        audioRecorder.start(ts);
        syncHintSeconds.value = (syncAudioStart - syncVideoStart) / 1000;
      } catch (e) {
        releaseMediaResources();
        isRecording.value = false;
        setRecordingError('Không bắt đầu được ghi tách. Vui lòng thử lại.');
        return false;
      }
    }

    try {
      options.onRecordingStarted?.();
    } catch {
      // ignore
    }
    return true;
  };

  const stopRecording = () => {
    if (useCombinedFallback && combinedRecorder) {
      if (combinedRecorder.state === 'inactive') {
        return;
      }
      stopTicker();
      combinedRecorder.stop();
      return;
    }
    if (videoRecorder && videoRecorder.state !== 'inactive') {
      stopTicker();
      videoRecorder.stop();
    }
    if (audioRecorder && audioRecorder.state !== 'inactive') {
      audioRecorder.stop();
    }
  };

  onBeforeUnmount(() => {
    if (videoRecorder && videoRecorder.state !== 'inactive') {
      videoRecorder.stop();
    }
    if (audioRecorder && audioRecorder.state !== 'inactive') {
      audioRecorder.stop();
    }
    if (combinedRecorder && combinedRecorder.state !== 'inactive') {
      combinedRecorder.stop();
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
    /** Có tách file video + dub audio không (ổn định desktop Chrome; iOS thường false) */
    usedSplitRecording,
    /** Số dư gợi ý nếu cần căn lại sync lúc phát lại (giây) */
    syncHintSeconds,
    startRecording,
    stopRecording,
  };
}
