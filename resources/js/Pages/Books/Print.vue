<template>
  <Head
    ><title>{{ book.title }} – In sách</title></Head
  >

  <!-- Toolbar -->
  <div class="toolbar no-print">
    <span class="toolbar-title">{{ book.title }}</span>
    <button class="btn-print" @click="window.print()">
      <svg
        width="18"
        height="18"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm1-10V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2"
        />
      </svg>
      In sách
    </button>
  </div>

  <!-- Pages -->
  <div class="pages-wrap">
    <div v-for="pg in book.pages" :key="pg.id" class="book-page">
      <!-- Sọc trái -->
      <div class="stripe stripe-v stripe-v--left"></div>

      <!-- Sọc phải -->
      <div class="stripe stripe-v stripe-v--right"></div>

      <!-- Card trắng -->
      <div class="card">
        <!-- Letter badge -->
        <div class="letter-badge" :style="{ background: lighten(pg.color) }">
          <div class="letter-inner" :style="{ borderColor: pg.color }">
            <span class="letter-text" :style="{ color: pg.color }">{{
              pg.letter
            }}</span>
          </div>
        </div>

        <!-- Lines -->
        <div class="lines">
          <div v-for="line in pg.lines" :key="line.id" class="line-row">
            <span class="line-text">{{ line.text }}</span>
            <!-- Emoji -->
            <span v-if="line.image_type === 'emoji'" class="line-emoji">{{
              line.image_path
            }}</span>
            <!-- Ảnh upload -->
            <img
              v-else-if="line.image_url"
              :src="line.image_url"
              class="line-img"
              alt=""
            />
          </div>
        </div>
      </div>

      <!-- Số trang -->
      <div class="page-num">{{ book.pages.indexOf(pg) + 1 }}</div>
    </div>
  </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3';

defineProps({
  book: { type: Object, required: true },
});

function lighten(hex) {
  if (!hex || hex.length < 7) return 'rgba(100,180,150,0.18)';
  const r = parseInt(hex.slice(1, 3), 16);
  const g = parseInt(hex.slice(3, 5), 16);
  const b = parseInt(hex.slice(5, 7), 16);
  return `rgba(${r},${g},${b},0.18)`;
}
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Baloo+2:wght@600;700;800&display=swap');

*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

body {
  font-family: 'Baloo 2', system-ui, sans-serif;
  background: #f1f5f9;
}

/* ── Toolbar ── */
.toolbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 200;
  background: #1e293b;
  color: #fff;
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 12px 28px;
  gap: 16px;
}
.toolbar-title {
  font-size: 1rem;
  font-weight: 700;
}
.btn-print {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: #3b82f6;
  color: #fff;
  border: none;
  border-radius: 8px;
  padding: 8px 22px;
  font-family: inherit;
  font-size: 0.9rem;
  font-weight: 700;
  cursor: pointer;
}
.btn-print:hover {
  background: #2563eb;
}

/* ── Pages wrap ── */
.pages-wrap {
  padding-top: 72px;
  padding-bottom: 48px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 32px;
}

/* ── Book page ── */
.book-page {
  position: relative;
  width: 210mm;
  height: 297mm;
  background: #fdf6f9;
  display: flex;
  flex-direction: column;
  overflow: hidden;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
  print-color-adjust: exact;
  -webkit-print-color-adjust: exact;
}

/* ── Sọc dọc (trái & phải) — màu pastel nhẹ ── */
.stripe-v {
  position: absolute;
  top: 0;
  bottom: 0;
  width: 9mm;
  background: repeating-linear-gradient(
    180deg,
    #f9c4d4 0,
    #f9c4d4 9mm,
    #fde9b0 9mm,
    #fde9b0 18mm,
    #c9e8d0 18mm,
    #c9e8d0 27mm,
    #c5dff8 27mm,
    #c5dff8 36mm,
    #ddd0f5 36mm,
    #ddd0f5 45mm,
    #fdd5b8 45mm,
    #fdd5b8 54mm
  );
}
.stripe-v--left {
  left: 0;
}
.stripe-v--right {
  right: 0;
}

.page-num {
  position: absolute;
  bottom: 3mm;
  left: 0;
  right: 0;
  text-align: center;
  font-family: 'Baloo 2', system-ui, sans-serif;
  font-size: 11pt;
  font-weight: 700;
  color: rgba(0, 0, 0, 0.35);
  letter-spacing: 0.05em;
  z-index: 1;
}

/* ── Card trắng ── */
.card {
  position: absolute;
  top: 12mm;
  left: 11mm;
  right: 11mm;
  bottom: 12mm;
  background: #fff;
  border-radius: 7mm;
  padding: 6mm 8mm;
  display: flex;
  flex-direction: column;
}

/* ── Letter badge ── */
.letter-badge {
  align-self: flex-start;
  width: 26mm;
  height: 26mm;
  border-radius: 5mm;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 4mm;
  flex-shrink: 0;
}
.letter-inner {
  width: 20mm;
  height: 20mm;
  border-radius: 3.5mm;
  border: 3px solid;
  background: #fff;
  display: flex;
  align-items: center;
  justify-content: center;
}
.letter-text {
  font-size: 22pt;
  font-weight: 800;
  line-height: 1;
}

/* ── Lines ── */
.lines {
  flex: 1;
  display: grid;
  grid-template-columns: 1fr auto;
  align-content: space-evenly;
  gap: 0 4mm;
}
.line-row {
  display: contents;
}
.line-text {
  font-size: 34pt;
  font-weight: 400;
  color: #111;
  line-height: 1.3;
  align-self: center;
}
.line-emoji {
  font-size: 36pt;
  line-height: 1;
  align-self: center;
  text-align: right;
}
.line-img {
  width: 14mm;
  height: 14mm;
  object-fit: contain;
  align-self: center;
  print-color-adjust: exact;
  -webkit-print-color-adjust: exact;
}

/* ══════════════════════════════════════════
   PRINT
══════════════════════════════════════════ */
@media print {
  @page {
    size: A4 portrait;
    margin: 0;
  }

  body {
    background: #fff;
  }

  .no-print {
    display: none !important;
  }

  .pages-wrap {
    padding: 0;
    gap: 0;
    background: #fff;
  }

  .book-page {
    width: 210mm;
    height: 297mm;
    box-shadow: none;
    page-break-after: always;
    break-after: page;
  }
}
</style>
