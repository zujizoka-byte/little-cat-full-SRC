import { computed, onBeforeUnmount, ref } from 'vue';

/**
 * useBookReadingRecorder
 * ─────────────────────────────────────────────────────────────────────────
 * Ghi lồng tiếng màn hình đọc sách (StoryActing-style canvas compositing):
 *   - Quay màn hình bằng getDisplayMedia → vẽ lên canvas
 *   - Camera circle composite vào canvas (top-left, giống StoryActing bottom-right)
 *   - Camera <video> trong DOM bị ẩn khi record để tránh double-circle
 *   - Âm mic qua WebAudio graph (compressor + gain) để cải thiện chất lượng
 *   - iOS fallback: getUserMedia (mic + camera), không có getDisplayMedia
 *
 * @param {object} options
 *   onRecordingReady     {function} (blob, mimeType)
 *   onRecordingStarted   {function}
 *   getCameraVideoEl     {function} () => HTMLVideoElement | null  — hidden canvas source
 *   getCameraEnabled     {function} () => boolean
 *   targetFps            {number}   default 30
 *   audioBitsPerSecond   {number}   default 128000
 *   micGain              {number}   default 1.0
 *   maxCanvasWidth       {number}   default 1920
 *   maxCanvasHeight      {number}   default 1080
 *   echoCancellation     {boolean}  default false
 *   noiseSuppression     {boolean}  default false
 *   autoGainControl      {boolean}  default false
 */

// ── MIME helpers ─────────────────────────────────────────────────────────────

const VIDEO_MIME_CANDIDATES = [
  'video/webm;codecs=vp9,opus',
  'video/webm;codecs=vp8,opus',
  'video/webm',
  'video/mp4;codecs=h264,aac',
  'video/mp4',
];

function pickVideoMime() {
  if (typeof MediaRecorder === 'undefined') return '';
  return (
    VIDEO_MIME_CANDIDATES.find(t => MediaRecorder.isTypeSupported(t)) ?? ''
  );
}

// ── Device detection ─────────────────────────────────────────────────────────

function isIOS() {
  if (typeof navigator === 'undefined') return false;
  return (
    /iPad|iPhone|iPod/.test(navigator.userAgent) ||
    (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)
  );
}

function isLikelyUnreliableWebAudio() {
  return isIOS();
}

// ── Canvas draw helpers ──────────────────────────────────────────────────────

/** Vẽ video/img lên canvas dạng object-fit: cover */
function drawCover(ctx, el, dx, dy, dw, dh) {
  if (!el) return;
  const isVid = el instanceof HTMLVideoElement;
  if (isVid && el.readyState < 2) return;
  const nw = isVid ? el.videoWidth : el.naturalWidth || 0;
  const nh = isVid ? el.videoHeight : el.naturalHeight || 0;
  if (nw < 2 || nh < 2) return;
  const destR = dw / dh;
  const srcR = nw / nh;
  let sx, sy, sw, sh;
  if (srcR > destR) {
    sh = nh;
    sw = nh * destR;
    sx = (nw - sw) / 2;
    sy = 0;
  } else {
    sw = nw;
    sh = nw / destR;
    sx = 0;
    sy = (nh - sh) / 2;
  }
  ctx.drawImage(el, sx, sy, sw, sh, dx, dy, dw, dh);
}

/**
 * Vẽ camera circle lên canvas — top-left, gương ngang (selfie), cover crop.
 * Giống cách StoryActing vẽ camera ở bottom-right.
 */
function drawCameraCircle(ctx, cameraEl, cw, ch) {
  if (!cameraEl || cameraEl.readyState < 2) return;
  const nw = cameraEl.videoWidth || 0;
  const nh = cameraEl.videoHeight || 0;
  if (nw < 2 || nh < 2) return;

  const diameter = Math.round(Math.min(cw, ch) * 0.18);
  const marginX = Math.round(cw * 0.03);
  const marginY = Math.round(ch * 0.025);
  const x = marginX;
  const y = marginY;
  const r = diameter / 2;

  // Clip tròn
  ctx.save();
  ctx.beginPath();
  ctx.arc(x + r, y + r, r, 0, Math.PI * 2);
  ctx.closePath();
  ctx.clip();

  // Gương ngang (selfie): flip trong vùng clip
  ctx.translate(x + diameter, y);
  ctx.scale(-1, 1);

  // Object-fit: cover
  const scale = Math.max(diameter / nw, diameter / nh);
  const sw = diameter / scale;
  const sh = diameter / scale;
  const sx = (nw - sw) / 2;
  const sy = (nh - sh) / 2;
  ctx.drawImage(cameraEl, sx, sy, sw, sh, 0, 0, diameter, diameter);

  ctx.restore();

  // Viền trắng
  ctx.beginPath();
  ctx.arc(x + r, y + r, r - 1.5, 0, Math.PI * 2);
  ctx.lineWidth = Math.max(2, Math.round(r * 0.05));
  ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
  ctx.stroke();
}

// ── Save blob ─────────────────────────────────────────────────────────────────

async function saveBlobToDisk(blob, filename) {
  if (typeof window !== 'undefined' && 'showSaveFilePicker' in window) {
    try {
      const isMP4 = filename.endsWith('.mp4');
      const handle = await window.showSaveFilePicker({
        suggestedName: filename,
        types: [
          isMP4
            ? { description: 'MP4 file', accept: { 'video/mp4': ['.mp4'] } }
            : { description: 'WebM file', accept: { 'video/webm': ['.webm'] } },
        ],
      });
      const w = await handle.createWritable();
      await w.write(blob);
      await w.close();
      return;
    } catch {
      /* user cancelled → fall through */
    }
  }
  const url = URL.createObjectURL(blob);
  const a = Object.assign(document.createElement('a'), {
    href: url,
    download: filename,
  });
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  setTimeout(() => URL.revokeObjectURL(url), 1_000);
}

function stopAllTracks(stream) {
  stream?.getTracks?.().forEach(t => {
    try {
      t.stop();
    } catch (_) {
      /* ignore */
    }
  });
}

// ── Composable ────────────────────────────────────────────────────────────────

export function useBookReadingRecorder(options = {}) {
  /* ── state ── */
  const isRecording = ref(false);
  const recordingBlob = ref(null);
  const elapsedSeconds = ref(0);
  const recordingError = ref('');

  const isSupported = computed(
    () => typeof window !== 'undefined' && typeof MediaRecorder !== 'undefined'
  );

  const hasScreenCapture = computed(
    () => typeof navigator?.mediaDevices?.getDisplayMedia === 'function'
  );

  const elapsedLabel = computed(() => {
    const s = elapsedSeconds.value;
    return `${String(Math.floor(s / 60)).padStart(2, '0')}:${String(s % 60).padStart(2, '0')}`;
  });

  /* ── internals ── */
  let _recorder = null;
  let _chunks = [];
  let _mimeType = '';
  let _screenStream = null;
  let _micStream = null;
  let _audioContext = null;
  let _dubDestination = null;
  let _screenVideoEl = null;
  let _drawInterval = 0;
  let _timer = 0;
  let _errTimer = 0;

  const _setError = (msg, ms = 5_000) => {
    if (_errTimer) {
      clearTimeout(_errTimer);
      _errTimer = 0;
    }
    recordingError.value = msg;
    if (msg && ms > 0)
      _errTimer = setTimeout(() => {
        recordingError.value = '';
        _errTimer = 0;
      }, ms);
  };

  const _teardownAudioGraph = () => {
    if (_dubDestination) {
      try {
        _dubDestination.disconnect?.();
      } catch {
        /* ignore */
      }
      _dubDestination = null;
    }
    if (_audioContext) {
      _audioContext.close().catch(() => {});
      _audioContext = null;
    }
  };

  const _cleanup = () => {
    clearInterval(_drawInterval);
    _drawInterval = 0;
    clearInterval(_timer);
    _timer = 0;
    isRecording.value = false;

    stopAllTracks(_screenStream);
    _screenStream = null;
    stopAllTracks(_micStream);
    _micStream = null;
    _teardownAudioGraph();

    if (_screenVideoEl) {
      _screenVideoEl.srcObject = null;
      _screenVideoEl.remove?.();
      _screenVideoEl = null;
    }

    _recorder = null;
    _chunks = [];
  };

  /**
   * WebAudio pipeline: mic → gain → compressor → MediaStreamDestination.
   * Bỏ qua trên iOS (WebAudio không ổn định).
   * Ném NotAllowedError nếu user từ chối mic.
   */
  const _buildDubStream = async () => {
    const AC = window.AudioContext || window.webkitAudioContext;
    if (!AC) return null;
    if (isLikelyUnreliableWebAudio()) return null;

    if (_audioContext) _teardownAudioGraph();
    _audioContext = new AC();
    if (_audioContext.state === 'suspended') await _audioContext.resume();
    _dubDestination = _audioContext.createMediaStreamDestination();

    const compressor = _audioContext.createDynamicsCompressor();
    compressor.threshold.setValueAtTime(-24, _audioContext.currentTime);
    compressor.knee.setValueAtTime(20, _audioContext.currentTime);
    compressor.ratio.setValueAtTime(4, _audioContext.currentTime);
    compressor.attack.setValueAtTime(0.006, _audioContext.currentTime);
    compressor.release.setValueAtTime(0.2, _audioContext.currentTime);

    const gain = _audioContext.createGain();
    gain.gain.setValueAtTime(
      Math.min(4, Math.max(0, options.micGain ?? 1.0)),
      _audioContext.currentTime
    );

    _micStream = await navigator.mediaDevices.getUserMedia({
      audio: {
        echoCancellation: options.echoCancellation ?? false,
        noiseSuppression: options.noiseSuppression ?? false,
        autoGainControl: options.autoGainControl ?? false,
        channelCount: 1,
      },
      video: false,
    });

    if (_audioContext.state === 'suspended') await _audioContext.resume();

    const micNode = _audioContext.createMediaStreamSource(_micStream);
    micNode.connect(gain);
    gain.connect(compressor);
    compressor.connect(_dubDestination);

    return new MediaStream(Array.from(_dubDestination.stream.getAudioTracks()));
  };

  /** Lấy audio stream — ưu tiên shared stream (camera+mic), rồi WebAudio, rồi getUserMedia */
  const _getMicAudioStream = async () => {
    // 1. Shared stream: camera + mic trong cùng 1 getUserMedia (Safari-safe)
    const shared = options.getMicStream?.();
    const sharedAudioTracks =
      shared?.getAudioTracks?.().filter(t => t.readyState === 'live') ?? [];
    if (sharedAudioTracks.length > 0) {
      return new MediaStream(sharedAudioTracks);
    }

    // 2. WebAudio graph (desktop, bỏ qua trên iOS)
    try {
      const dubStream = await _buildDubStream();
      if (dubStream) return dubStream;
    } catch (e) {
      _teardownAudioGraph();
      if (e?.name === 'NotAllowedError') throw e;
    }

    // 3. Fallback: raw getUserMedia riêng cho mic
    _micStream = await navigator.mediaDevices.getUserMedia({
      audio: {
        echoCancellation: options.echoCancellation ?? false,
        noiseSuppression: options.noiseSuppression ?? false,
        autoGainControl: options.autoGainControl ?? false,
        channelCount: 1,
      },
      video: false,
    });
    return new MediaStream(_micStream.getAudioTracks());
  };

  const _startCombinedRecorder = stream => {
    _mimeType = pickVideoMime();
    try {
      _recorder = new MediaRecorder(
        stream,
        _mimeType
          ? {
              mimeType: _mimeType,
              audioBitsPerSecond: options.audioBitsPerSecond ?? 128_000,
            }
          : {}
      );
    } catch {
      return false;
    }
    _recorder.ondataavailable = e => {
      if (e.data?.size > 0) _chunks.push(e.data);
    };
    _recorder.onstop = async () => {
      const blob = new Blob(_chunks, { type: _mimeType || 'video/webm' });
      _cleanup();
      if (blob.size > 0) {
        recordingBlob.value = blob;
        if (typeof options.onRecordingReady === 'function')
          await options.onRecordingReady(blob, _mimeType);
      }
    };
    _recorder.onerror = () => {
      _setError('Lỗi trong quá trình ghi.');
      _cleanup();
    };
    return true;
  };

  /* ── _startMicCamera: fallback cho iOS ──────────────────────────────────── */
  const _startMicCamera = async () => {
    _setError('');
    _chunks = [];
    recordingBlob.value = null;
    elapsedSeconds.value = 0;

    let audioStream;
    try {
      audioStream = await _getMicAudioStream();
    } catch (e) {
      _cleanup();
      _setError(
        e?.name === 'NotAllowedError'
          ? 'Bạn đã từ chối quyền micro.'
          : 'Không thể truy cập micro.'
      );
      return false;
    }

    // iOS: dùng camera stream trực tiếp (getCameraVideoEl là hidden video)
    const camEl = options.getCameraVideoEl?.();
    const camTracks = camEl?.srcObject
      ? new MediaStream(
          camEl.srcObject.getVideoTracks?.() ?? []
        ).getVideoTracks()
      : [];

    const out = new MediaStream([
      ...audioStream.getAudioTracks(),
      ...camTracks,
    ]);

    if (!_startCombinedRecorder(out)) {
      _cleanup();
      _setError('Không thể khởi tạo bộ ghi trên thiết bị này.');
      return false;
    }

    _recorder.start(1_000);
    isRecording.value = true;
    elapsedSeconds.value = 0;
    _timer = setInterval(() => elapsedSeconds.value++, 1_000);

    try {
      options.onRecordingStarted?.();
    } catch (_) {
      /* ignore */
    }
    return true;
  };

  /* ── startRecording ───────────────────────────────────────────────────── */
  const startRecording = async () => {
    if (!isSupported.value) {
      _setError('Trình duyệt không hỗ trợ ghi âm.');
      return false;
    }

    if (!hasScreenCapture.value) {
      return await _startMicCamera();
    }

    _setError('');
    _chunks = [];
    recordingBlob.value = null;
    elapsedSeconds.value = 0;

    /* 1 ── Capture tab/browser hiện tại */
    try {
      _screenStream = await navigator.mediaDevices.getDisplayMedia({
        video: {
          frameRate: { ideal: options.targetFps ?? 30 },
          displaySurface: 'browser',
        },
        audio: false,
        preferCurrentTab: true,
        selfBrowserSurface: 'include',
        systemAudio: 'exclude',
      });
    } catch (e) {
      _setError(
        e?.name === 'NotAllowedError'
          ? 'Bạn đã huỷ chọn màn hình. Hãy thử lại và chọn tab muốn quay.'
          : 'Không thể quay màn hình. Vui lòng thử lại.'
      );
      return false;
    }

    _screenStream.getVideoTracks()[0].onended = () => stopRecording();

    /* 2 ── Hidden <video> để draw screen lên canvas */
    _screenVideoEl = document.createElement('video');
    _screenVideoEl.srcObject = _screenStream;
    _screenVideoEl.muted = true;
    _screenVideoEl.playsInline = true;
    _screenVideoEl.style.cssText =
      'position:fixed;top:-9999px;left:-9999px;width:1px;height:1px;opacity:0;pointer-events:none;';
    document.body.appendChild(_screenVideoEl);

    await new Promise((resolve, reject) => {
      _screenVideoEl.oncanplay = resolve;
      _screenVideoEl.onerror = reject;
      _screenVideoEl.play().catch(reject);
    }).catch(() => {});

    /* 3 ── Canvas size từ actual tab resolution */
    const maxW = options.maxCanvasWidth ?? 1920;
    const maxH = options.maxCanvasHeight ?? 1080;
    const vt = _screenStream.getVideoTracks()[0];
    const vset = vt?.getSettings?.() ?? {};
    const srcW =
      vset.width || _screenVideoEl.videoWidth || window.innerWidth || 1280;
    const srcH =
      vset.height || _screenVideoEl.videoHeight || window.innerHeight || 720;
    const ratio = Math.min(maxW / srcW, maxH / srcH, 1);
    const cw = Math.max(2, Math.round(srcW * ratio));
    const ch = Math.max(2, Math.round(srcH * ratio));

    /* 4 ── Canvas + draw loop: screen + camera circle (StoryActing style) */
    const canvas = document.createElement('canvas');
    canvas.width = cw;
    canvas.height = ch;
    const ctx = canvas.getContext('2d', { alpha: false });
    if (!ctx) {
      _cleanup();
      _setError('Không khởi tạo được canvas.');
      return false;
    }

    const fps = Math.max(6, Math.min(60, options.targetFps ?? 30));

    const drawTick = () => {
      // Vẽ toàn bộ màn hình tab
      drawCover(ctx, _screenVideoEl, 0, 0, cw, ch);
      // Composite camera circle — chỉ khi camera đang bật
      if (options.getCameraEnabled?.()) {
        const camEl = options.getCameraVideoEl?.();
        if (camEl) drawCameraCircle(ctx, camEl, cw, ch);
      }
    };

    drawTick();
    _drawInterval = setInterval(drawTick, 1_000 / fps);

    /* 5 ── Mic qua WebAudio graph */
    let audioStream;
    try {
      audioStream = await _getMicAudioStream();
    } catch (e) {
      _cleanup();
      _setError(
        e?.name === 'NotAllowedError'
          ? 'Bạn đã từ chối quyền micro.'
          : 'Không thể truy cập micro.'
      );
      return false;
    }

    /* 6 ── Combined stream: canvas video + processed mic audio */
    const canvasVideoTrack = canvas.captureStream(fps).getVideoTracks()[0];
    const out = new MediaStream([
      canvasVideoTrack,
      ...audioStream.getAudioTracks(),
    ]);

    if (!_startCombinedRecorder(out)) {
      _cleanup();
      _setError('Không thể khởi tạo bộ ghi trên trình duyệt này.');
      return false;
    }

    try {
      _recorder.start(1_000);
    } catch {
      _cleanup();
      _setError('Không bắt đầu được ghi.');
      return false;
    }

    isRecording.value = true;
    elapsedSeconds.value = 0;
    _timer = setInterval(() => elapsedSeconds.value++, 1_000);

    try {
      options.onRecordingStarted?.();
    } catch (_) {
      /* ignore */
    }
    return true;
  };

  /* ── stopRecording ────────────────────────────────────────────────────── */
  const stopRecording = () => {
    clearInterval(_drawInterval);
    _drawInterval = 0;
    clearInterval(_timer);
    _timer = 0;
    isRecording.value = false;
    if (_recorder?.state === 'recording') _recorder.stop();
  };

  /* ── downloadRecording ────────────────────────────────────────────────── */
  const downloadRecording = async (bookTitle = 'reading') => {
    if (!recordingBlob.value) return;
    const ts = new Date().toISOString().replace(/[:.]/g, '-');
    const ext = recordingBlob.value.type.includes('mp4') ? 'mp4' : 'webm';
    await saveBlobToDisk(
      recordingBlob.value,
      `${bookTitle}-dubbing-${ts}.${ext}`
    );
  };

  const discardRecording = () => {
    recordingBlob.value = null;
  };

  /* ── cleanup ──────────────────────────────────────────────────────────── */
  onBeforeUnmount(() => {
    if (_recorder?.state !== 'inactive') _recorder?.stop();
    clearTimeout(_errTimer);
    _cleanup();
  });

  return {
    isSupported,
    hasScreenCapture,
    isRecording,
    recordingBlob,
    elapsedSeconds,
    elapsedLabel,
    recordingError,
    startRecording,
    stopRecording,
    downloadRecording,
    discardRecording,
  };
}
