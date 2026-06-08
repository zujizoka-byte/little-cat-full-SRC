/**
 * Thời điểm seek video để chụp frame quiz (tách khỏi start_time dùng cho audio).
 */
export function getQuizFrameTime(option) {
  if (!option) {
    return '';
  }

  const frameTime = option.time_of_frame_quiz;
  if (frameTime != null && String(frameTime).trim() !== '') {
    return String(frameTime).trim();
  }

  const startTime = option.start_time;
  return startTime != null ? String(startTime).trim() : '';
}
