import confetti from 'canvas-confetti';

/** Shared correct / wrong emoji for all Math Little Cat modes. */
export const MATH_CORRECT_EMOJI = '😍';
export const MATH_WRONG_EMOJI = '😢';

export function mathFeedbackEmoji(isCorrect) {
  return isCorrect ? MATH_CORRECT_EMOJI : MATH_WRONG_EMOJI;
}

/** @param {'CORRECT'|'WRONG'|'correct'|'wrong'|string|null|undefined} feedback */
export function mathFeedbackEmojiFromValue(feedback) {
  const ok = feedback === 'CORRECT' || feedback === 'correct';
  return mathFeedbackEmoji(ok);
}

/** Confetti burst — same colors & motion across quantity, 9-level, word-problem, tách/gộp. */
export function burstMathConfetti() {
  let particleCount = 72;
  let spread = 68;
  if (typeof navigator !== 'undefined') {
    const cores = navigator.hardwareConcurrency;
    if (typeof cores === 'number' && cores <= 2) {
      particleCount = 36;
      spread = 56;
    }
    const ua = navigator.userAgent || '';
    if (/iPad|iPhone|iPod/.test(ua) && /OS [4-9]_|OS 10_/.test(ua)) {
      particleCount = Math.min(particleCount, 32);
      spread = Math.min(spread, 54);
    }
  }
  confetti({
    particleCount,
    spread,
    origin: { y: 0.6 },
    colors: ['#FF69B4', '#87CEEB', '#98FB98'],
  });
}
