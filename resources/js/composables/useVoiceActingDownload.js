import { route } from 'ziggy-js';

function triggerBlobFileDownload(blob, filename) {
  const blobObj =
    blob instanceof Blob
      ? blob.type && blob.type !== 'application/octet-stream'
        ? blob
        : new Blob([blob], { type: 'video/mp4' })
      : new Blob([blob], { type: 'video/mp4' });
  const blobUrl = URL.createObjectURL(blobObj);
  const a = document.createElement('a');
  a.href = blobUrl;
  a.download = filename;
  a.rel = 'noopener';
  a.style.display = 'none';
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  window.setTimeout(() => {
    URL.revokeObjectURL(blobUrl);
  }, 2500);
}

function trySameOriginAnchorDownload(url, filename) {
  try {
    const resolved = new URL(url, window.location.href);
    if (resolved.origin !== window.location.origin) {
      return false;
    }
    const a = document.createElement('a');
    a.href = url;
    a.download = filename;
    a.rel = 'noopener';
    a.style.display = 'none';
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    return true;
  } catch {
    return false;
  }
}

async function savePublicUrlAsFile(url, fallbackFilename) {
  const res = await fetch(url, {
    mode: 'cors',
    credentials: 'omit',
    cache: 'no-store',
  });
  if (!res.ok) {
    throw new Error(`HTTP ${res.status}`);
  }
  const cd = res.headers.get('content-disposition');
  const parsed = filenameFromContentDisposition(cd);
  const filename = parsed || fallbackFilename;
  const buf = await res.arrayBuffer();
  const blob = new Blob([buf], { type: 'video/mp4' });
  triggerBlobFileDownload(blob, filename);
}

function filenameFromContentDisposition(header) {
  if (!header || typeof header !== 'string') {
    return null;
  }
  const star = /filename\*=(?:UTF-8'')?([^;]+)/i.exec(header);
  if (star) {
    const raw = star[1].trim().replace(/^["']|["']$/g, '');
    try {
      return decodeURIComponent(raw);
    } catch {
      return raw;
    }
  }
  const quoted = /filename="([^"]+)"/i.exec(header);
  if (quoted) {
    return quoted[1];
  }
  const plain = /filename=([^;\s]+)/i.exec(header);
  if (plain) {
    return plain[1].trim().replace(/^["']|["']$/g, '');
  }
  return null;
}

function noticeDownloadError(err, onError) {
  const msg = typeof err?.message === 'string' ? err.message : '';
  const http = /HTTP (\d+)/.exec(msg);
  const status = http ? parseInt(http[1], 10) : err?.response?.status;
  const text =
    status === 404
      ? 'Video đã hết hạn hoặc không tìm thấy.'
      : 'Không tải được video. Vui lòng thử lại.';
  onError?.(text, 7000);
}

/**
 * Cùng luồng tải như StoryVoiceActingStudio: public URL → same-origin anchor → fetch public → Laravel download.
 *
 * @param {object} p
 * @param {string} [p.outputUrl]
 * @param {string} p.courseSlug
 * @param {string} p.lessonId
 * @param {string} p.recordingId
 * @param {(msg: string, duration?: number) => void} [p.onSuccess]
 * @param {(msg: string, duration?: number) => void} [p.onError]
 */
export async function runVoiceActingDownload({
  outputUrl,
  courseSlug,
  lessonId,
  recordingId,
  onSuccess,
  onError,
}) {
  const defaultFilename = `long-tieng-lesson-${lessonId}.mp4`;
  const directUrl = (outputUrl && String(outputUrl).trim()) || '';

  try {
    if (directUrl && /^https?:\/\//i.test(directUrl)) {
      if (trySameOriginAnchorDownload(directUrl, defaultFilename)) {
        onSuccess?.('Đã bắt đầu tải video.', 2500);
        return { ok: true };
      }
      try {
        await savePublicUrlAsFile(directUrl, defaultFilename);
        onSuccess?.('Đã bắt đầu tải video.', 2500);
        return { ok: true };
      } catch {
        // CORS / lỗi mạng → proxy qua Laravel.
      }
    }

    const url = route('stories.voice-acting.recordings.download', {
      course: courseSlug,
      lesson: lessonId,
      recording: recordingId,
    });

    if (trySameOriginAnchorDownload(url, defaultFilename)) {
      onSuccess?.('Đã bắt đầu tải video.', 2500);
      return { ok: true };
    }

    const res = await fetch(url, {
      credentials: 'include',
      cache: 'no-store',
    });
    if (!res.ok) {
      throw new Error(`HTTP ${res.status}`);
    }
    let filename = defaultFilename;
    const parsed = filenameFromContentDisposition(
      res.headers.get('content-disposition')
    );
    if (parsed) {
      filename = parsed;
    }
    const buf = await res.arrayBuffer();
    const blob = new Blob([buf], { type: 'video/mp4' });
    triggerBlobFileDownload(blob, filename);
    onSuccess?.('Đã bắt đầu tải video.', 2500);
    return { ok: true };
  } catch (err) {
    noticeDownloadError(err, onError);
    return { ok: false };
  }
}
