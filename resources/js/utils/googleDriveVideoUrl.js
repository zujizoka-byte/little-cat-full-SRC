/**
 * Trích file ID từ URL Google Drive hoặc chuỗi gdrive:FILE_ID.
 * Trả về URL phù hợp đặt vào thuộc tính src của thẻ video (dạng uc).
 *
 * @param {string} driveUrlOrId — ví dụ https://drive.google.com/file/d/XXX/view hoặc gdrive:XXX
 * @returns {{ fileId: string | null, videoSrc: string | null }}
 */
export function resolveGoogleDriveVideoSrc(driveUrlOrId) {
  const fileId = parseGoogleDriveFileId(driveUrlOrId);
  if (!fileId) {
    return { fileId: null, videoSrc: null };
  }
  return {
    fileId,
    videoSrc: toUcVideoUrl(fileId),
  };
}

export function parseGoogleDriveFileId(input) {
  if (input == null || typeof input !== 'string') {
    return null;
  }
  const s = input.trim();
  if (s === '') {
    return null;
  }
  if (s.toLowerCase().startsWith('gdrive:')) {
    const id = s.slice('gdrive:'.length).trim();
    return /^[a-zA-Z0-9_-]{20,}$/.test(id) ? id : null;
  }
  const fileInPath = /drive\.google\.com\/file\/d\/([a-zA-Z0-9_-]+)/;
  const m1 = s.match(fileInPath);
  if (m1) {
    return m1[1];
  }
  const fileU = /drive\.google\.com\/file\/u\/\d+\/d\/([a-zA-Z0-9_-]+)/;
  const m2 = s.match(fileU);
  if (m2) {
    return m2[1];
  }
  const openId = /drive\.google\.com\/open\?[^#]*id=([a-zA-Z0-9_-]+)/;
  const m3 = s.match(openId);
  if (m3) {
    return m3[1];
  }
  if (
    s.includes('drive.google.com') ||
    s.includes('drive.usercontent.google.com')
  ) {
    const q = /[?&]id=([a-zA-Z0-9_-]+)/;
    const m4 = s.match(q);
    if (m4) {
      return m4[1];
    }
  }
  return null;
}

/** Link tải/stream phổ biến cho video tag (file public). */
export function toUcVideoUrl(fileId) {
  return `https://drive.google.com/uc?export=download&id=${encodeURIComponent(fileId)}`;
}

/** Biến thể usercontent. */
export function toUsercontentVideoUrl(fileId) {
  return `https://drive.usercontent.google.com/download?id=${encodeURIComponent(fileId)}&export=download`;
}
