// Shared helpers for MathematicsOfQuantity mini-games.
import { onBeforeUnmount } from 'vue';

export {
  burstMathConfetti as burstQuantityConfetti,
  MATH_CORRECT_EMOJI,
  MATH_WRONG_EMOJI,
  mathFeedbackEmoji,
  mathFeedbackEmojiFromValue,
} from '../mathGameFeedback';

export const EMOJI_SETS = [
  // Kid-friendly animals
  ['🐶', '🐱', '🐰', '🐻', '🐼', '🐨', '🐯', '🐷'],
  // More kid-friendly animals & bugs (extra pool for non-repeating sessions)
  ['🐵', '🐮', '🐔', '🐧', '🐹', '🦉', '🦋', '🐞'],
  // Sea animals
  ['🐟', '🐠', '🐬', '🐳', '🐙', '🦀', '🦐', '🦑'],
  // Fruits & snacks
  ['🍎', '🍌', '🍊', '🍉', '🍇', '🍓', '🍒', '🍪'],
  // School supplies
  ['✏️', '🖍️', '📚', '📓', '📌', '🧸', '🎒', '📏'],
  // Toys & fun (no glowing star 🌟)
  ['⚽', '🏀', '🧩', '🎲', '🎨', '🎵', '🌈', '❤️'],
  ['🚗', '🚕', '🚂', '✈️', '🚀', '🎈', '⛵', '🚁'],
  ['🌸', '🌺', '🌻', '🌼', '🌷', '🌹', '💐', '🍀'],
];

export const CAR_BG = [
  'bg-pink-500',
  'bg-orange-500',
  'bg-yellow-500',
  'bg-green-500',
  'bg-teal-500',
  'bg-blue-500',
  'bg-purple-500',
  'bg-red-500',
  'bg-amber-600',
  'bg-violet-500',
];

export const CAR_EMOJI = [
  '🐣',
  '🐥',
  '🐣',
  '🐰',
  '🦊',
  '🐸',
  '🐨',
  '🦁',
  '🐯',
  '🐻',
];

export const CHOICE_COLORS = [
  'bg-gradient-to-b from-pink-400 to-pink-600 shadow-pink-600/40',
  'bg-gradient-to-b from-teal-400 to-teal-600 shadow-teal-700/40',
  'bg-gradient-to-b from-purple-500 to-purple-700 shadow-purple-800/40',
];

export const rnd = (a, b) => Math.floor(Math.random() * (b - a + 1)) + a;
export const shuf = arr => arr.slice().sort(() => Math.random() - 0.5);

export function rndEmoji() {
  const set = EMOJI_SETS[rnd(0, EMOJI_SETS.length - 1)];
  return set[rnd(0, set.length - 1)];
}

export function genChoices3(ans, lo = 0, hi = 9) {
  const s = new Set([ans]);
  for (let t = 0; t < 80 && s.size < 3; t++) {
    let v = ans + (Math.random() < 0.5 ? 1 : -1) * rnd(1, 3);
    v = Math.max(lo, Math.min(hi, v));
    if (v !== ans) s.add(v);
  }
  while (s.size < 3) s.add(rnd(Math.max(lo, ans - 4), Math.min(hi, ans + 4)));
  return shuf([...s]).slice(0, 3);
}

export function genChoices6(ans, lo = 1, hi = 9) {
  const s = new Set([ans]);
  for (let t = 0; t < 200 && s.size < 6; t++) {
    s.add(rnd(lo, hi));
  }
  while (s.size < 6) s.add(rnd(lo, hi));
  return shuf([...s]).slice(0, 6);
}

export const EMOJI_NAMES = {
  '🐶': 'dog',
  '🐱': 'cat',
  '🐰': 'bunny',
  '🐼': 'panda',
  '🐨': 'koala',
  '🐻': 'bear',
  '🐯': 'tiger',
  '🐷': 'pig',
  '🐵': 'monkey',
  '🐮': 'cow',
  '🐔': 'chicken',
  '🐧': 'penguin',
  '🐹': 'hamster',
  '🦉': 'owl',
  '🦋': 'butterfly',
  '🐞': 'ladybug',
  '🐟': 'fish',
  '🐠': 'fish',
  '🐬': 'dolphin',
  '🐳': 'whale',
  '🐙': 'octopus',
  '🦀': 'crab',
  '🦐': 'shrimp',
  '🦑': 'squid',
  '🍎': 'apple',
  '🍌': 'banana',
  '🍊': 'orange',
  '🍉': 'watermelon',
  '🍇': 'grape',
  '🍓': 'strawberry',
  '🍒': 'cherry',
  '🍪': 'cookie',
  '✏️': 'pencil',
  '🖍️': 'crayon',
  '📚': 'book',
  '📓': 'notebook',
  '📌': 'pin',
  '🧸': 'teddy bear',
  '🎒': 'backpack',
  '📏': 'ruler',
  '⚽': 'ball',
  '🏀': 'basketball',
  '🧩': 'puzzle',
  '🎲': 'dice',
  '🎨': 'paint',
  '🎵': 'music note',
  '🚗': 'car',
  '🚕': 'car',
  '🚂': 'train',
  '✈️': 'airplane',
  '🚀': 'rocket',
  '🎈': 'balloon',
  '⛵': 'boat',
  '🚁': 'helicopter',
  '🌈': 'rainbow',
  '❤️': 'heart',
  '🌸': 'flower',
  '🌺': 'flower',
  '🌻': 'sunflower',
  '🌼': 'flower',
  '🌷': 'tulip',
  '🌹': 'rose',
  '💐': 'flower',
  '🍀': 'clover',
  '🐣': 'chick',
  '🐥': 'chick',
  '🦊': 'fox',
  '🐸': 'frog',
  '🦁': 'lion',
};

export function pluralize(word) {
  if (word.endsWith('y')) return word.slice(0, -1) + 'ies';
  if (word.endsWith('ch') || word.endsWith('x')) return word + 'es';
  return word + 's';
}

/** Correct-answer celebration; lighter on low-core devices (older tablets). */
/**
 * After CHECK → correct: keep feedback visible at least `min` ms, but never wait
 * longer than `max` ms before advancing (iOS speech often stalls; avoids UI freeze).
 */
export const QTY_ADV_MIN_VISIBLE_MS = 420;
export const QTY_ADV_MAX_WAIT_MS = 880;

/**
 * @param {(text: string, opts?: object) => void} speak from useSpeech()
 * @param {() => void} onAdvance clear feedback + emit next + build problem
 */
export function armQuantityCorrectAdvance(speak, onAdvance) {
  const t0 =
    typeof performance !== 'undefined' && typeof performance.now === 'function'
      ? performance.now()
      : Date.now();
  let settled = false;
  let capTimer = null;
  let advanceTimerId = null;

  const go = () => {
    if (settled) return;
    settled = true;
    if (capTimer != null) {
      clearTimeout(capTimer);
      capTimer = null;
    }
    const elapsed =
      (typeof performance !== 'undefined' &&
      typeof performance.now === 'function'
        ? performance.now()
        : Date.now()) - t0;
    const remain = Math.max(0, QTY_ADV_MIN_VISIBLE_MS - elapsed);
    advanceTimerId = window.setTimeout(onAdvance, remain);
  };

  capTimer = window.setTimeout(go, QTY_ADV_MAX_WAIT_MS);
  speak('Great job!', {
    fallbackMs: QTY_ADV_MAX_WAIT_MS,
    onEnd: go,
  });

  return {
    cancel() {
      if (capTimer != null) {
        clearTimeout(capTimer);
        capTimer = null;
      }
      if (advanceTimerId != null) {
        clearTimeout(advanceTimerId);
        advanceTimerId = null;
      }
    },
  };
}

const SPEECH_ONES = [
  'zero',
  'one',
  'two',
  'three',
  'four',
  'five',
  'six',
  'seven',
  'eight',
  'nine',
];
const SPEECH_TEENS = [
  'ten',
  'eleven',
  'twelve',
  'thirteen',
  'fourteen',
  'fifteen',
  'sixteen',
  'seventeen',
  'eighteen',
  'nineteen',
];
const SPEECH_TENS = [
  '',
  '',
  'twenty',
  'thirty',
  'forty',
  'fifty',
  'sixty',
  'seventy',
  'eighty',
  'ninety',
];

function numToEnglishWordNonNegative(n) {
  if (n < 10) {
    return SPEECH_ONES[n];
  }
  if (n < 20) {
    return SPEECH_TEENS[n - 10];
  }
  if (n < 100) {
    const t = Math.floor(n / 10);
    const o = n % 10;
    if (o === 0) {
      return SPEECH_TENS[t];
    }
    return `${SPEECH_TENS[t]} ${SPEECH_ONES[o]}`;
  }
  if (n < 1000) {
    const h = Math.floor(n / 100);
    const rest = n % 100;
    if (rest === 0) {
      return `${SPEECH_ONES[h]} hundred`;
    }
    return `${SPEECH_ONES[h]} hundred ${numToEnglishWordNonNegative(rest)}`;
  }
  if (n < 1_000_000) {
    const thousands = Math.floor(n / 1000);
    const rest = n % 1000;
    const thousandPart =
      thousands === 1
        ? 'one thousand'
        : `${numToEnglishWordNonNegative(thousands)} thousand`;
    if (rest === 0) {
      return thousandPart;
    }
    return `${thousandPart} ${numToEnglishWordNonNegative(rest)}`;
  }
  if (n === 1_000_000) {
    return 'one million';
  }
  return String(n);
}

/** Cardinal words for integers 0–1,000,000 (speech-friendly for kids). */
export function numToEnglishWord(n) {
  const x = Number(n);
  if (!Number.isFinite(x)) {
    return String(n);
  }
  const rounded = Math.trunc(Math.abs(x));
  const neg = x < 0;
  let s = numToEnglishWordNonNegative(rounded);
  if (neg && rounded !== 0) {
    s = `minus ${s}`;
  }
  return s;
}

export function useSpeech() {
  /**
   * @param {string} text
   * @param {{ onEnd?: () => void, fallbackMs?: number | null }} [options]
   * `fallbackMs`: if `onEnd` is set, also call it after this many ms when the
   * browser never fires `onend` (common on older WebKit). Default 5000; pass `null` to disable.
   */
  function speak(text, options = {}) {
    const onEnd = typeof options.onEnd === 'function' ? options.onEnd : null;
    const fallbackMsRaw = options.fallbackMs;
    const fallbackMs = !onEnd
      ? null
      : fallbackMsRaw === null
        ? null
        : typeof fallbackMsRaw === 'number'
          ? fallbackMsRaw
          : 5000;

    let finished = false;
    let fallbackTimer = null;

    const finish = () => {
      if (finished) return;
      finished = true;
      if (fallbackTimer !== null) {
        clearTimeout(fallbackTimer);
        fallbackTimer = null;
      }
      onEnd();
    };

    if (typeof window === 'undefined' || !('speechSynthesis' in window)) {
      if (onEnd) finish();
      return;
    }
    window.speechSynthesis.cancel();
    const utterance = new SpeechSynthesisUtterance(text);
    const voices = window.speechSynthesis.getVoices();
    const bestVoice =
      voices.find(v => v.lang === 'en-US' && v.name.includes('Google')) ||
      voices.find(v => v.lang === 'en-US' && v.name.includes('Natural')) ||
      voices.find(v => v.lang.startsWith('en-US')) ||
      voices.find(v => v.lang.startsWith('en'));
    if (bestVoice) {
      utterance.voice = bestVoice;
      utterance.lang = 'en-US';
    }
    utterance.rate = 0.7;
    utterance.pitch = 1;
    if (onEnd) {
      utterance.onend = finish;
      utterance.onerror = finish;
      if (fallbackMs !== null && fallbackMs > 0) {
        fallbackTimer = setTimeout(finish, fallbackMs);
      }
    }
    window.speechSynthesis.speak(utterance);
  }

  onBeforeUnmount(() => {
    if (typeof window !== 'undefined' && 'speechSynthesis' in window) {
      window.speechSynthesis.cancel();
    }
  });

  return { speak };
}

export function useSfx() {
  let audioCtx = null;

  function getAudioCtx() {
    if (!audioCtx && typeof window !== 'undefined') {
      audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    }
    return audioCtx;
  }

  function playTone(freq, startDelay, duration, type = 'sine', vol = 0.28) {
    const ctx = getAudioCtx();
    if (!ctx) return;
    const osc = ctx.createOscillator();
    const gain = ctx.createGain();
    osc.connect(gain);
    gain.connect(ctx.destination);
    osc.type = type;
    osc.frequency.value = freq;
    const t = ctx.currentTime + startDelay;
    gain.gain.setValueAtTime(vol, t);
    gain.gain.exponentialRampToValueAtTime(0.001, t + duration);
    osc.start(t);
    osc.stop(t + duration + 0.01);
  }

  function soundCorrect() {
    playTone(523, 0, 0.12);
    playTone(659, 0.1, 0.12);
    playTone(784, 0.2, 0.18);
    playTone(1047, 0.32, 0.25);
  }

  function soundWrong() {
    playTone(220, 0, 0.08, 'square', 0.15);
    playTone(185, 0.1, 0.15, 'square', 0.1);
  }

  onBeforeUnmount(() => {
    if (audioCtx) {
      audioCtx.close();
      audioCtx = null;
    }
  });

  return { soundCorrect, soundWrong };
}
