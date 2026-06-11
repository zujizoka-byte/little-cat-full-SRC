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
        <!-- Wave indicator -->
        <span
          class="wave-icon"
          :class="{ 'wave-playing': isPlaying && activeLine === li }"
        >
          <span /><span /><span />
        </span>

        <span class="line-text">
          <span
            v-for="(word, wi) in splitWords(line.text)"
            :key="wi"
            class="word"
            :class="{
              'word-active': activeLine === li && isWordActive(line, wi),
            }"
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
const props = defineProps({
  page: { type: Object, required: true },
  activeLine: { type: Number, default: -1 },
  activeWord: { type: Number, default: -1 },
  isPlaying: { type: Boolean, default: false },
});

function isEmoji(line) {
  return line.image_type !== 'upload' && !!line.image_path;
}

function splitWords(text) {
  return (text ?? '').trim().split(/\s+/);
}

function isWordActive(line, wi) {
  if (props.activeWord < 0) return false;
  if (line.speechmarks && line.speechmarks.length > 0) {
    return props.activeWord === wi;
  }
  return false;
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

/* Wave icon */
.wave-icon {
  display: flex;
  align-items: flex-end;
  gap: 2px;
  width: 16px;
  height: 16px;
  flex-shrink: 0;
  opacity: 0;
  transition: opacity 0.2s;
}
.wave-icon span {
  display: block;
  width: 3px;
  background: #4f9cf9;
  border-radius: 2px;
  height: 5px;
}
.wave-icon span:nth-child(1) {
  height: 9px;
}
.wave-icon span:nth-child(2) {
  height: 14px;
}
.wave-icon span:nth-child(3) {
  height: 6px;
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

/* Tablet — font lớn hơn */
@media (min-width: 768px) and (max-width: 1200px) {
  .line-text {
    font-size: min(clamp(1.9rem, 3.5vw, 2.8rem), 5svh);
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
