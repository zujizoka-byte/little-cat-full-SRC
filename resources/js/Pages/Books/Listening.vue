<template>
  <Head>
    <title>{{ book.title }} – Nghe</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Baloo+2:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
  </Head>

  <div class="reader">
    <!-- ── Animated background ─────────────────────────────────────────── -->
    <div class="bg-scene" aria-hidden="true">
      <span class="bg-el bg-sun">☀️</span>

      <span
        class="bg-el bg-cloud"
        style="left: 2%; top: 10%; font-size: 3.4rem; animation-duration: 9s"
        >☁️</span
      >
      <span
        class="bg-el bg-cloud"
        style="
          left: 52%;
          top: 4%;
          font-size: 2rem;
          animation-duration: 13s;
          animation-delay: -4s;
        "
        >☁️</span
      >
      <span
        class="bg-el bg-cloud"
        style="
          left: 76%;
          top: 13%;
          font-size: 2.8rem;
          animation-duration: 11s;
          animation-delay: -7s;
        "
        >☁️</span
      >

      <span
        class="bg-el bg-balloon"
        style="left: 1%; animation-duration: 4.2s; animation-delay: 0s"
        >🎈</span
      >
      <span
        class="bg-el bg-balloon"
        style="
          left: 5%;
          bottom: 22%;
          font-size: 1.6rem;
          animation-duration: 5.5s;
          animation-delay: -2.3s;
        "
        >🎈</span
      >
      <span
        class="bg-el bg-balloon"
        style="right: 1%; animation-duration: 3.8s; animation-delay: -1.2s"
        >🎈</span
      >
      <span
        class="bg-el bg-balloon"
        style="
          right: 5%;
          bottom: 24%;
          font-size: 1.6rem;
          animation-duration: 5s;
          animation-delay: -3s;
        "
        >🎈</span
      >

      <span
        class="bg-el bg-star"
        style="left: 9%; top: 32%; animation-delay: 0s"
        >⭐</span
      >
      <span
        class="bg-el bg-star"
        style="right: 8%; top: 25%; animation-delay: 0.9s"
        >✨</span
      >
      <span
        class="bg-el bg-star"
        style="left: 14%; top: 58%; font-size: 0.85rem; animation-delay: 1.7s"
        >⭐</span
      >
      <span
        class="bg-el bg-star"
        style="right: 11%; top: 52%; font-size: 0.85rem; animation-delay: 2.4s"
        >✨</span
      >
      <span
        class="bg-el bg-star"
        style="left: 42%; top: 3%; font-size: 0.8rem; animation-delay: 1.1s"
        >⭐</span
      >

      <span
        class="bg-el bg-flower"
        style="left: 5%; top: 44%; animation-delay: 0s"
        >🌸</span
      >
      <span
        class="bg-el bg-flower"
        style="right: 5%; top: 38%; animation-delay: 1.5s"
        >🌺</span
      >
      <span
        class="bg-el bg-flower"
        style="left: 3%; top: 68%; font-size: 1.2rem; animation-delay: 0.8s"
        >🌼</span
      >
      <span
        class="bg-el bg-flower"
        style="right: 3%; top: 62%; font-size: 1.2rem; animation-delay: 2.2s"
        >🌸</span
      >

      <div class="bg-rainbow" />

      <div class="bg-ground">
        <span>🌸</span><span>🌿</span><span>🌺</span><span>🍀</span>
        <span>🌼</span><span>🌿</span><span>🌸</span><span>🍀</span
        ><span>🌺</span>
      </div>
    </div>

    <!-- ── Top bar ────────────────────────────────────────────────────── -->
    <header class="topbar">
      <Link :href="route('books.index')" class="btn-close" aria-label="Đóng">
        <svg
          width="18"
          height="18"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="3"
          stroke-linecap="round"
        >
          <path d="M18 6L6 18M6 6l12 12" />
        </svg>
      </Link>

      <!-- Mode tabs -->
      <div class="mode-tabs">
        <span class="mode-tab mode-tab--active">🎧 Nghe</span>
        <Link
          :href="route('books.reading', { slug: book.slug })"
          class="mode-tab"
        >
          <svg
            class="mode-tab-icon"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
            />
          </svg>
          Đọc
        </Link>
      </div>

      <span class="topbar-page"
        >{{ currentPage + 1 }} / {{ allPages.length }}</span
      >
    </header>

    <!-- ── Progress bar ───────────────────────────────────────────────── -->
    <div class="progress-bar">
      <div class="progress-fill" :style="{ width: progressPct + '%' }" />
    </div>

    <!-- ── Main area ──────────────────────────────────────────────────── -->
    <main class="scene">
      <div class="page-wrap">
        <Transition :name="slideDir" mode="out-in">
          <div :key="currentPage" class="page-card">
            <component
              :is="
                pageTypeComponents[page.type] ??
                pageTypeComponents['multi_line']
              "
              :page="page"
              :active-line="activeLine"
              :active-word="activeWord"
              :is-playing="isPlaying"
            />
          </div>
        </Transition>
      </div>
    </main>

    <!-- ── Footer controls ────────────────────────────────────────────── -->
    <footer class="controls">
      <!-- Prev -->
      <button
        class="nav-btn"
        :disabled="currentPage === 0 || isAnimating"
        @click="goTo(currentPage - 1)"
        aria-label="Trang trước"
      >
        <svg
          width="22"
          height="22"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="3"
          stroke-linecap="round"
        >
          <path d="M15 18l-6-6 6-6" />
        </svg>
      </button>

      <!-- Play / Stop -->
      <button
        class="btn-read"
        :class="{ active: isPlaying }"
        @click="togglePlaying"
      >
        <svg width="20" height="20" fill="currentColor" viewBox="0 0 24 24">
          <template v-if="!isPlaying">
            <path d="M8 5v14l11-7z" />
          </template>
          <template v-else>
            <rect x="6" y="4" width="4" height="16" rx="1" />
            <rect x="14" y="4" width="4" height="16" rx="1" />
          </template>
        </svg>
        {{ isPlaying ? 'Dừng' : 'Bắt đầu' }}
      </button>

      <!-- Speed -->
      <div class="speed-group">
        <button
          v-for="s in speeds"
          :key="s.rate"
          class="speed-btn"
          :class="{ 'speed-active': playbackRate === s.rate }"
          @click="changeRate(s.rate)"
        >
          {{ s.label }}
        </button>
      </div>

      <!-- Next -->
      <button
        class="nav-btn"
        :disabled="currentPage >= allPages.length - 1 || isAnimating"
        @click="goTo(currentPage + 1)"
        aria-label="Trang sau"
      >
        <svg
          width="22"
          height="22"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="3"
          stroke-linecap="round"
        >
          <path d="M9 18l6-6-6-6" />
        </svg>
      </button>
    </footer>
  </div>
</template>

<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { route } from 'ziggy-js';
import MultiLineListening from '@/Components/Books/PageTypes/MultiLineListening.vue';
import MultiLineOneImageListening from '@/Components/Books/PageTypes/MultiLineOneImageListening.vue';
import MultiLineOneImageFullListening from '@/Components/Books/PageTypes/MultiLineOneImageFullListening.vue';

const pageTypeComponents = {
  multi_line: MultiLineListening,
  single_line: MultiLineListening,
  multi_line_one_image: MultiLineOneImageListening,
  multi_line_one_image_full: MultiLineOneImageFullListening,
};

// ── Props ─────────────────────────────────────────────────────────────────────
const props = defineProps({
  book: { type: Object, required: true },
});

// ── Pages ─────────────────────────────────────────────────────────────────────
const allPages = computed(() => props.book.pages ?? []);
const currentPage = ref(0);
const page = computed(() => allPages.value[currentPage.value] ?? {});
const progressPct = computed(() =>
  allPages.value.length > 1
    ? Math.round((currentPage.value / (allPages.value.length - 1)) * 100)
    : 100
);

// ── Navigation ────────────────────────────────────────────────────────────────
const isAnimating = ref(false);
const slideDir = ref('slide-left');

function goTo(idx) {
  if (isAnimating.value) return;
  if (idx < 0 || idx >= allPages.value.length) return;
  stopAll();
  slideDir.value = idx > currentPage.value ? 'slide-left' : 'slide-right';
  isAnimating.value = true;
  currentPage.value = idx;
  setTimeout(() => {
    isAnimating.value = false;
  }, 350);
}

// ── Playback state ────────────────────────────────────────────────────────────
const isPlaying = ref(false);
const activeLine = ref(-1);
const activeWord = ref(-1);

const playbackRate = ref(1.0);

const speeds = [
  { label: 'Chậm', rate: 0.75 },
  { label: 'Vừa', rate: 1.0 },
  { label: 'Nhanh', rate: 1.25 },
];

function changeRate(rate) {
  playbackRate.value = rate;
  // Áp dụng ngay nếu đang phát
  if (currentAudio) {
    currentAudio.playbackRate = rate;
  }
}

// Generation counter — increment on stop to cancel stale async loops
let playGen = 0;

// Current HTML5 Audio instance
let currentAudio = null;
// Current requestAnimationFrame id for speechmarks polling
let rafId = null;

// ── Helpers ───────────────────────────────────────────────────────────────────
function splitWords(text) {
  return (text ?? '').trim().split(/\s+/);
}

/**
 * Kiểm tra word thứ wi trong line có đang được highlight không.
 * activeWord là index trong mảng speechmarks (đã lọc word marks).
 * Speechmarks được tạo theo thứ tự từ trái sang phải → khớp với splitWords().
 */
function isWordActive(line, wi) {
  if (activeWord.value < 0) return false;
  // Nếu line có speechmarks → dùng index speechmarks
  if (line.speechmarks && line.speechmarks.length > 0) {
    return activeWord.value === wi;
  }
  // Không có speechmarks → không highlight từng word
  return false;
}

const pause = ms => new Promise(r => setTimeout(r, ms));

// ── Stop everything ───────────────────────────────────────────────────────────
function stopAll() {
  playGen++;
  isPlaying.value = false;
  activeLine.value = -1;
  activeWord.value = -1;
  if (rafId) {
    cancelAnimationFrame(rafId);
    rafId = null;
  }
  if (currentAudio) {
    currentAudio.pause();
    currentAudio.src = '';
    currentAudio = null;
  }
}

function togglePlaying() {
  isPlaying.value ? stopAll() : startPlaying();
}

// ── Word highlight via speechmarks ────────────────────────────────────────────
/**
 * speechmarks format (Google TTS / Polly compatible):
 *   [{ time: ms, type: "word", value: "Hello", start: 0, end: 5 }, ...]
 *
 * Poll audio.currentTime via rAF, find the last mark whose time ≤ currentTime.
 */
function startSpeechmarksTracking(audio, speechmarks, lineIdx) {
  if (!speechmarks || speechmarks.length === 0) return;

  // Pre-filter word marks only, sorted by time
  const marks = speechmarks
    .filter(m => m.type === 'word')
    .sort((a, b) => a.time - b.time);

  let lastIdx = -1;

  function tick() {
    if (!isPlaying.value || activeLine.value !== lineIdx) return;

    const nowMs = audio.currentTime * 1000;
    // Find the last mark whose time ≤ nowMs
    let found = -1;
    for (let i = 0; i < marks.length; i++) {
      if (marks[i].time <= nowMs) found = i;
      else break;
    }

    if (found !== lastIdx) {
      lastIdx = found;
      activeWord.value = found; // index into speechmarks array (not word array)
    }

    rafId = requestAnimationFrame(tick);
  }

  rafId = requestAnimationFrame(tick);
}

// ── Play a single line's audio ────────────────────────────────────────────────
/**
 * Returns a Promise that resolves when audio ends (or if no audio_url, resolves immediately).
 *
 * Dùng audio.play() trực tiếp thay vì chờ canplaythrough:
 * - canplaythrough không fire ổn định sau auto-advance (await/setTimeout chain)
 * - audio.play() tự xử lý buffer; resolve khi bắt đầu phát được
 * - Nếu bị block (autoplay policy), fallback về canplaythrough + load()
 */
function playLine(line, lineIdx) {
  return new Promise(resolve => {
    if (!line.audio_url) {
      // No audio — just highlight line briefly then move on
      activeLine.value = lineIdx;
      activeWord.value = -1;
      setTimeout(resolve, 800);
      return;
    }

    const audio = new Audio(line.audio_url);
    currentAudio = audio;
    activeLine.value = lineIdx;
    activeWord.value = -1;

    // Set playback rate trước khi play
    audio.playbackRate = playbackRate.value;

    audio.addEventListener(
      'ended',
      () => {
        if (rafId) {
          cancelAnimationFrame(rafId);
          rafId = null;
        }
        activeWord.value = -1;
        resolve();
      },
      { once: true }
    );

    audio.addEventListener(
      'error',
      () => {
        if (rafId) {
          cancelAnimationFrame(rafId);
          rafId = null;
        }
        resolve();
      },
      { once: true }
    );

    // Thử play ngay — browser tự buffer nếu chưa load đủ.
    audio
      .play()
      .then(() => {
        // Play thành công → bắt đầu tracking speechmarks
        startSpeechmarksTracking(audio, line.speechmarks ?? [], lineIdx);
      })
      .catch(() => {
        // play() bị reject (chưa đủ data hoặc autoplay policy) →
        // fallback: chờ canplaythrough rồi thử lại
        audio.addEventListener(
          'canplaythrough',
          () => {
            audio.playbackRate = playbackRate.value;
            audio
              .play()
              .then(() =>
                startSpeechmarksTracking(audio, line.speechmarks ?? [], lineIdx)
              )
              .catch(() => resolve()); // Vẫn bị block → bỏ qua, tiếp tục
          },
          { once: true }
        );
        audio.load();
      });
  });
}

// ── Main playback loop ────────────────────────────────────────────────────────
async function startPlaying() {
  stopAll();
  const gen = ++playGen;
  isPlaying.value = true;

  const lines = page.value.lines ?? [];

  for (let li = 0; li < lines.length; li++) {
    if (playGen !== gen) return;

    await playLine(lines[li], li);

    if (playGen !== gen) return;
    activeWord.value = -1;

    // Short gap between lines
    await pause(250);
    if (playGen !== gen) return;
  }

  // Finished page
  activeLine.value = -1;
  activeWord.value = -1;

  // Auto-flip to next page — navigate trực tiếp, KHÔNG dùng goTo()
  // vì goTo() gọi stopAll() → tăng playGen → loop bị hủy trước khi startPlaying()
  if (currentPage.value < allPages.value.length - 1) {
    await pause(700);
    if (playGen !== gen) return;

    // Animate sang trang tiếp theo
    slideDir.value = 'slide-left';
    isAnimating.value = true;
    currentPage.value = currentPage.value + 1;
    await pause(350); // khớp với transition duration
    isAnimating.value = false;

    if (playGen !== gen) return;
    await pause(150);
    if (playGen !== gen) return;

    // Tiếp tục play trang mới (playGen không đổi → loop còn sống)
    startPlaying();
    return;
  }

  isPlaying.value = false;
}

// ── Keyboard ──────────────────────────────────────────────────────────────────
function onKey(e) {
  if (e.key === 'ArrowRight') goTo(currentPage.value + 1);
  if (e.key === 'ArrowLeft') goTo(currentPage.value - 1);
  if (e.key === ' ') {
    e.preventDefault();
    togglePlaying();
  }
}

// ── Lifecycle ─────────────────────────────────────────────────────────────────
onMounted(() => window.addEventListener('keydown', onKey));
onBeforeUnmount(() => {
  stopAll();
  window.removeEventListener('keydown', onKey);
});
</script>

<style scoped>
/* ── Base ── */
* {
  box-sizing: border-box;
}

.reader {
  position: fixed;
  inset: 0;
  display: flex;
  flex-direction: column;
  background: linear-gradient(
    180deg,
    #bfdbfe 0%,
    #dbeafe 40%,
    #e0f2fe 70%,
    #ecfdf5 100%
  );
  overflow: hidden;
}

/* ══════════════════════════════════════════════
   ANIMATED BACKGROUND
══════════════════════════════════════════════ */
.bg-scene {
  position: absolute;
  inset: 0;
  pointer-events: none;
  overflow: hidden;
  z-index: 0;
}

.bg-el {
  position: absolute;
  line-height: 1;
  user-select: none;
}

/* Sun */
.bg-sun {
  font-size: 2.8rem;
  top: 7%;
  right: 5%;
  animation: sun-pulse 4s ease-in-out infinite;
  filter: drop-shadow(0 0 12px rgba(250, 204, 21, 0.45));
}
@keyframes sun-pulse {
  0%,
  100% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
    filter: drop-shadow(0 0 20px rgba(250, 204, 21, 0.65));
  }
}

/* Clouds */
.bg-cloud {
  opacity: 0.72;
  animation: cloud-drift ease-in-out infinite;
}
@keyframes cloud-drift {
  0%,
  100% {
    transform: translateX(0px);
  }
  50% {
    transform: translateX(24px);
  }
}

/* Balloons */
.bg-balloon {
  font-size: 2rem;
  bottom: 14%;
  animation: balloon-bob ease-in-out infinite;
  filter: drop-shadow(2px 4px 8px rgba(0, 0, 0, 0.1));
}
@keyframes balloon-bob {
  0%,
  100% {
    transform: translateY(0px) rotate(-5deg);
  }
  30% {
    transform: translateY(-22px) rotate(5deg);
  }
  65% {
    transform: translateY(-10px) rotate(-3deg);
  }
}

/* Stars */
.bg-star {
  font-size: 1.1rem;
  animation: twinkle ease-in-out infinite;
  animation-duration: 2.5s;
}
@keyframes twinkle {
  0%,
  100% {
    opacity: 1;
    transform: scale(1) rotate(0deg);
  }
  50% {
    opacity: 0.15;
    transform: scale(0.4) rotate(25deg);
  }
}

/* Flowers */
.bg-flower {
  font-size: 1.5rem;
  animation: flower-sway ease-in-out infinite;
  animation-duration: 3.5s;
}
@keyframes flower-sway {
  0%,
  100% {
    transform: rotate(-8deg) scale(1);
  }
  50% {
    transform: rotate(8deg) scale(1.1);
  }
}

/* Rainbow arc */
.bg-rainbow {
  position: absolute;
  left: 50%;
  top: -80px;
  transform: translateX(-50%);
  width: 520px;
  height: 260px;
  border-radius: 260px 260px 0 0;
  background: transparent;
  border: 22px solid transparent;
  box-shadow:
    0 0 0 0px transparent,
    0 0 0 22px rgba(248, 113, 113, 0.18),
    0 0 0 44px rgba(251, 191, 36, 0.15),
    0 0 0 66px rgba(134, 239, 172, 0.14),
    0 0 0 88px rgba(147, 197, 253, 0.13);
  pointer-events: none;
}

/* Ground flowers */
.bg-ground {
  position: absolute;
  bottom: 52px;
  left: 0;
  right: 0;
  display: flex;
  justify-content: space-around;
  padding: 0 4%;
  font-size: 1.3rem;
  opacity: 0.55;
}

/* Ensure content layers above bg */
.topbar,
.progress-bar,
.scene,
.controls {
  position: relative;
  z-index: 1;
}

/* Hide side decorations on tiny screens */
@media (max-width: 540px) {
  .bg-balloon,
  .bg-flower,
  .bg-ground {
    display: none;
  }
  .bg-cloud {
    opacity: 0.45;
  }
  .bg-star {
    font-size: 0.8rem;
  }
}

/* ── Top bar ── */
.topbar {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 6px 14px;
  background: #fff;
  border-bottom: 2px solid #e8e8e8;
  flex-shrink: 0;
}

.btn-close {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 2px solid #e8e8e8;
  background: #f9f9f9;
  color: #555;
  text-decoration: none;
  cursor: pointer;
  transition:
    background 0.15s,
    transform 0.15s;
}
.btn-close:hover {
  background: #fee2e2;
  color: #e53e3e;
  transform: scale(1.08);
}

/* Mode tabs */
.mode-tabs {
  display: flex;
  background: #f0f4ff;
  border-radius: 50px;
  padding: 3px;
  gap: 2px;
}
.mode-tab {
  font-family: inherit;
  font-size: 0.82rem;
  font-weight: 800;
  padding: 5px 14px;
  border-radius: 50px;
  color: #888;
  text-decoration: none;
  cursor: pointer;
  transition: all 0.18s;
  white-space: nowrap;
  display: inline-flex;
  align-items: center;
  gap: 5px;
}
.mode-tab-icon {
  width: 15px;
  height: 15px;
  flex-shrink: 0;
}
.mode-tab:hover:not(.mode-tab--active) {
  background: rgba(139, 92, 246, 0.12);
  color: #4f9cf9;
}
.mode-tab--active {
  background: #fff;
  color: #4f9cf9;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
  cursor: default;
}

.topbar-page {
  font-size: 0.85rem;
  font-weight: 800;
  color: #888;
  min-width: 48px;
  text-align: right;
}

/* ── Progress ── */
.progress-bar {
  height: 5px;
  background: #e8e8e8;
  flex-shrink: 0;
}
.progress-fill {
  height: 100%;
  background: #4f9cf9;
  transition: width 0.4s ease;
  border-radius: 0 3px 3px 0;
}

/* ── Scene ── */
.scene {
  flex: 1;
  display: flex;
  align-items: stretch;
  justify-content: center;
  padding: 16px;
  min-height: 0;
}

/* ── Nav buttons ── */
.nav-btn {
  flex-shrink: 0;
  width: 48px;
  height: 48px;
  border-radius: 50%;
  border: 2px solid #ddd;
  background: #fff;
  color: #333;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
  transition:
    transform 0.15s,
    box-shadow 0.15s;
}
.nav-btn:hover:not(:disabled) {
  transform: scale(1.1);
  box-shadow: 0 4px 14px rgba(0, 0, 0, 0.14);
  background: #f5f5f5;
}
.nav-btn:active:not(:disabled) {
  transform: scale(0.94);
}
.nav-btn:disabled {
  opacity: 0.25;
  cursor: default;
}

/* ── Page card ── */
.page-wrap {
  flex: 1;
  max-width: 780px;
  height: 100%;
  display: flex;
  align-items: stretch;
}

.page-card {
  flex: 1;
  background: #fff;
  border-radius: 20px;
  box-shadow:
    0 8px 32px rgba(0, 0, 0, 0.12),
    0 2px 8px rgba(0, 0, 0, 0.06);
  overflow: hidden;
  display: flex;
  flex-direction: column;
}

/* ── Slide transitions ── */
.slide-left-enter-active,
.slide-left-leave-active,
.slide-right-enter-active,
.slide-right-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}
.slide-left-enter-from {
  opacity: 0;
  transform: translateX(40px);
}
.slide-left-leave-to {
  opacity: 0;
  transform: translateX(-40px);
}
.slide-right-enter-from {
  opacity: 0;
  transform: translateX(-40px);
}
.slide-right-leave-to {
  opacity: 0;
  transform: translateX(40px);
}

/* ── Content ── */
.pg-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  padding: 16px 20px 20px;
  position: relative;
  background: #fff;
}

/* ── Letter badge ── */
.letter-badge {
  align-self: flex-start;
  width: 68px;
  height: 68px;
  border-radius: 16px;
  background: #a8dfc9;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 10px;
  flex-shrink: 0;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
}

.letter-badge-inner {
  width: 54px;
  height: 54px;
  border-radius: 11px;
  background: #fff;
  border: 3px solid #1e2d6b;
  display: flex;
  align-items: center;
  justify-content: center;
}

.letter-badge-text {
  font-size: 1.45rem;
  font-weight: 700;
  line-height: 1;
  letter-spacing: -0.02em;
}

.lines {
  flex: 1;
  display: flex;
  flex-direction: column;
  justify-content: space-evenly;
  gap: 0;
}

/* Line row */
.line {
  display: flex;
  align-items: center;
  gap: 8px;
  padding: 3px 10px;
  border-radius: 12px;
  transition: background 0.2s;
}
.line-active {
  background: #fff9c4;
}

/* Wave icon (TTS indicator) */
.wave-icon {
  display: flex;
  align-items: flex-end;
  gap: 2px;
  width: 18px;
  height: 18px;
  flex-shrink: 0;
  opacity: 0;
  transition: opacity 0.2s;
}
.wave-icon span {
  display: block;
  width: 3px;
  background: #4f9cf9;
  border-radius: 2px;
  height: 6px;
}
.wave-icon span:nth-child(1) {
  height: 10px;
}
.wave-icon span:nth-child(2) {
  height: 16px;
}
.wave-icon span:nth-child(3) {
  height: 7px;
}

.wave-playing {
  opacity: 1;
}
.wave-playing span:nth-child(1) {
  animation: wave-bar 0.7s ease-in-out infinite;
}
.wave-playing span:nth-child(2) {
  animation: wave-bar 0.7s ease-in-out infinite 0.15s;
}
.wave-playing span:nth-child(3) {
  animation: wave-bar 0.7s ease-in-out infinite 0.3s;
}

@keyframes wave-bar {
  0%,
  100% {
    transform: scaleY(1);
  }
  50% {
    transform: scaleY(0.3);
  }
}

.line-text {
  flex: 1;
  font-size: clamp(1.7rem, 5vw, 2.6rem);
  font-weight: 400;
  color: #111;
  line-height: 1.3;
}

.line-emoji {
  font-size: clamp(1.6rem, 7vw, 2.8rem);
  flex-shrink: 0;
}

.line-img {
  width: clamp(2.4rem, 8vw, 3.6rem);
  height: clamp(2.4rem, 8vw, 3.6rem);
  object-fit: contain;
  flex-shrink: 0;
  align-self: center;
}

/* Word highlight */
.word {
  display: inline;
  border-radius: 5px;
  padding: 0 2px;
  transition:
    background 0.1s,
    color 0.1s;
}
.word-active {
  background: #ffe000;
  color: #111;
  border-radius: 5px;
  padding: 0 4px;
}

/* ── Bottom controls ── */
.controls {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 6px 14px 8px;
  background: #fff;
  border-top: 2px solid #e8e8e8;
  flex-shrink: 0;
  flex-wrap: wrap;
}

.btn-read {
  display: flex;
  align-items: center;
  gap: 6px;
  padding: 6px 16px;
  border-radius: 50px;
  border: 2px solid #4f9cf9;
  background: #fff;
  color: #4f9cf9;
  font-family: inherit;
  font-size: 0.88rem;
  font-weight: 900;
  cursor: pointer;
  transition: all 0.18s;
}
.btn-read:hover:not(:disabled) {
  background: #4f9cf9;
  color: #fff;
}
.btn-read.active {
  background: #4f9cf9;
  color: #fff;
}
.btn-read:disabled {
  opacity: 0.3;
  cursor: default;
}

.speed-group {
  display: flex;
  background: #f0f0f0;
  border-radius: 50px;
  padding: 3px;
  gap: 2px;
}
.speed-btn {
  font-family: inherit;
  font-size: 0.78rem;
  font-weight: 900;
  padding: 4px 12px;
  border: none;
  border-radius: 50px;
  background: transparent;
  color: #888;
  cursor: pointer;
  transition: all 0.15s;
}
.speed-active {
  background: #fff;
  color: #111;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
}

.speed-group {
  display: flex;
  background: #f0f0f0;
  border-radius: 50px;
  padding: 3px;
  gap: 2px;
}
.speed-btn {
  font-family: inherit;
  font-size: 0.78rem;
  font-weight: 900;
  padding: 4px 12px;
  border: none;
  border-radius: 50px;
  background: transparent;
  color: #888;
  cursor: pointer;
  transition: all 0.15s;
}
.speed-active {
  background: #fff;
  color: #111;
  box-shadow: 0 1px 4px rgba(0, 0, 0, 0.1);
}

/* ── TTS not supported ── */
.tts-warning {
  position: fixed;
  bottom: 80px;
  left: 50%;
  transform: translateX(-50%);
  background: #fef3c7;
  color: #92400e;
  border: 1.5px solid #fbbf24;
  border-radius: 12px;
  padding: 10px 20px;
  font-size: 0.85rem;
  font-weight: 700;
  z-index: 10;
  text-align: center;
  max-width: 90vw;
}

/* ── iPad ── */
@media (min-width: 768px) and (max-width: 1200px) {
  .line-text {
    font-size: clamp(2.2rem, 4vw, 3.2rem);
  }
  .line-emoji {
    font-size: clamp(2.5rem, 5vw, 3.6rem);
  }
}

/* ── Responsive ── */
@media (max-width: 480px) {
  .scene {
    padding: 10px 4px;
    gap: 6px;
  }
  .nav-btn {
    width: 40px;
    height: 40px;
  }
  .controls {
    gap: 7px;
    padding: 8px 10px 12px;
  }
  .btn-read {
    padding: 8px 14px;
    font-size: 0.88rem;
  }
  .page-card {
    border-radius: 14px;
  }
}

/* ── Màn hình thấp ── */
@media (max-height: 650px) {
  .scene {
    padding: 8px;
  }
  .controls {
    padding: 6px 12px 8px;
  }
  .topbar {
    padding: 6px 12px;
  }
}

@media (max-height: 480px) {
  .scene {
    padding: 4px 8px;
  }
  .controls {
    padding: 4px 10px 6px;
  }
  .topbar {
    padding: 4px 12px;
  }
  .nav-btn {
    width: 36px;
    height: 36px;
  }
}
</style>
