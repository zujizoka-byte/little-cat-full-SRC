<template>
  <div class="pg-content">
    <!-- Full-width image -->
    <div v-if="page.page_image_url" class="page-image-wrap">
      <img :src="page.page_image_url" class="page-image" alt="" />
    </div>

    <!-- Lines — left-aligned, Raz-Kids style -->
    <div class="lines">
      <div
        v-for="(line, li) in page.lines"
        :key="li"
        class="line"
        :class="{ 'line-active': activeLine === li }"
      >
        <!-- Speaker button -->
        <button
          v-if="line.audio_url"
          class="line-speaker"
          :class="{ 'line-speaker--playing': playingLineId === line.id }"
          @click.stop="$emit('play-line', line, li)"
          :title="playingLineId === line.id ? 'Dừng' : 'Nghe câu này'"
        >
          <svg
            v-if="playingLineId !== line.id"
            width="20"
            height="20"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M11 5L6 9H3v6h3l5 4V5z"
            />
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15.5 9.5a3.5 3.5 0 010 5"
            />
          </svg>
          <svg
            v-else
            width="20"
            height="20"
            fill="currentColor"
            viewBox="0 0 24 24"
          >
            <rect x="6" y="4" width="4" height="16" rx="1" />
            <rect x="14" y="4" width="4" height="16" rx="1" />
          </svg>
        </button>
        <span v-else class="line-speaker-placeholder" />

        <span class="line-text">
          <span
            v-for="(word, wi) in splitWords(line.text)"
            :key="wi"
            class="word"
            :class="{ 'word-active': activeLine === li && activeWord === wi }"
            >{{ word }}&thinsp;</span
          >
        </span>

        <!-- Inline emoji / image for the line (optional) -->
        <span v-if="isEmoji(line)" class="line-emoji">{{
          line.image_path
        }}</span>
        <img
          v-else-if="line.image_type === 'upload' && line.image_url"
          :src="line.image_url"
          class="line-img"
          alt=""
        />
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  page: { type: Object, required: true },
  activeLine: { type: Number, default: -1 },
  activeWord: { type: Number, default: -1 },
  playingLineId: { type: [String, null], default: null },
});

defineEmits(['play-line']);

function isEmoji(line) {
  return line.image_type !== 'upload' && !!line.image_path;
}

function splitWords(text) {
  return (text ?? '').trim().split(/\s+/);
}
</script>

<style scoped>
.pg-content {
  flex: 1;
  display: flex;
  flex-direction: column;
  background: #fff;
  overflow: hidden;
}

/* Full-width hero image — chiếm phần còn lại sau khi text đã lấy chỗ */
.page-image-wrap {
  flex: 1 1 0; /* grow + shrink tự động */
  min-height: clamp(90px, 28svh, 280px); /* không thu nhỏ quá */
  overflow: hidden;
}

.page-image {
  width: 100%;
  height: 100%; /* điền đầy flex container */
  object-fit: cover;
  display: block;
}

/* Text area — cao tự nhiên, nằm sát dưới ảnh, không scroll */
.lines {
  flex: 0 0 auto;
  display: flex;
  flex-direction: column;
  gap: clamp(0.1rem, 0.8vh, 0.4rem);
  padding: 8px 16px 12px;
  overflow: hidden;
}

.line {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 3px 8px;
  border-radius: 10px;
  transition: background 0.2s;
}

.line-active {
  background: #fff9c4;
}

.line-speaker {
  flex-shrink: 0;
  width: 32px;
  height: 32px;
  border-radius: 50%;
  border: none;
  background: transparent;
  color: #bbb;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  transition:
    color 0.15s,
    background 0.15s;
  padding: 0;
}
.line-speaker:hover {
  color: #4f9cf9;
  background: #eff6ff;
}
.line-speaker--playing {
  color: #4f9cf9;
  background: #dbeafe;
}

.line-speaker-placeholder {
  flex-shrink: 0;
  width: 32px;
  display: inline-block;
}

.line-text {
  flex: 1;
  font-size: min(clamp(1.5rem, 4.5vw, 2.2rem), 5svh);
  font-weight: 400;
  color: #111;
  line-height: 1.35;
  text-align: left;
}

.line-emoji {
  font-size: min(clamp(1.4rem, 5vw, 2.2rem), 5svh);
  flex-shrink: 0;
}

.line-img {
  width: clamp(2rem, 6vw, 3rem);
  height: clamp(2rem, 6vw, 3rem);
  object-fit: contain;
  flex-shrink: 0;
  align-self: center;
}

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

/* Màn hình dọc (portrait) — ảnh full width, chiều cao auto theo tỉ lệ gốc */
@media (orientation: portrait) {
  .page-image-wrap {
    flex: 0 0 auto;
    width: 100%;
  }
  .page-image {
    height: auto;
    max-height: 55svh;
  }
}

/* Tablet — font lớn hơn, speaker lớn hơn */
@media (min-width: 768px) and (max-width: 1200px) {
  .line-text {
    font-size: min(clamp(1.9rem, 3.5vw, 2.8rem), 5svh);
  }
  .line-speaker {
    width: 40px;
    height: 40px;
  }
  .line-speaker-placeholder {
    width: 40px;
  }
}

/* iPad xoay ngang — giới hạn chiều cao ảnh để text luôn hiển thị đủ */
@media (orientation: landscape) and (max-height: 900px) {
  .page-image-wrap {
    min-height: clamp(60px, 18svh, 150px);
    max-height: 48svh;
  }
  .lines {
    gap: clamp(0.05rem, 0.5vh, 0.3rem);
    padding: 6px 14px 8px;
  }
  .line {
    padding: 2px 7px;
  }
}

/* Màn hình thấp — thu nhỏ ảnh để text vừa màn hình */
@media (max-height: 650px) {
  .page-image-wrap {
    min-height: clamp(70px, 22svh, 200px);
  }
  .lines {
    padding: 6px 12px 8px;
  }
  .line {
    padding: 1px 6px;
    gap: 7px;
  }
  .line-speaker {
    width: 28px;
    height: 28px;
  }
  .line-speaker-placeholder {
    width: 28px;
  }
}

@media (max-height: 480px) {
  .page-image-wrap {
    min-height: clamp(50px, 16svh, 140px);
  }
  .lines {
    padding: 4px 10px 6px;
  }
}
</style>
