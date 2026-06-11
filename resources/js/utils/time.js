/**
 * Convert a time string (HH:MM:SS or MM:SS) to total seconds.
 *
 * @param {string|null|undefined} timeStr
 * @returns {number}
 */
export const parseToSeconds = timeStr => {
  if (!timeStr) return 0;
  const parts = String(timeStr).split(':');
  let seconds = 0;
  if (parts.length === 3) {
    seconds += parseInt(parts[0], 10) * 3600;
    seconds += parseInt(parts[1], 10) * 60;
    seconds += parseFloat(parts[2]);
  } else if (parts.length === 2) {
    seconds += parseInt(parts[0], 10) * 60;
    seconds += parseFloat(parts[1]);
  }
  return seconds;
};
