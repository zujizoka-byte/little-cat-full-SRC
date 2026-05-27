<template>
  <div class="pg-content">
    <!-- Featured image -->
    <div v-if="page.page_image_url" class="page-image-wrap">
      <img :src="page.page_image_url" class="page-image" alt="" />
    </div>

    <!-- Lines -->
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
  justify-content: center;
  align-items: center;
  padding: 12px 20px 16px;
  background: #fff;
  overflow: hidden;
}

.letter-badge {
  align-self: flex-start;
  width: 60px;
  height: 60px;
  border-radius: 14px;
  background: #a8dfc9;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 8px;
  flex-shrink: 0;
  box-shadow: 0 3px 8px rgba(0, 0, 0, 0.1);
}

.letter-badge-inner {
  width: 46px;
  height: 46px;
  border-radius: 9px;
  background: #fff;
  border: 3px solid #1e2d6b;
  display: flex;
  align-items: center;
  justify-content: center;
}

.letter-badge-text {
  font-size: 1.3rem;
  font-weight: 700;
  line-height: 1;
  letter-spacing: -0.02em;
}

/* Featured page image */
.page-image-wrap {
  flex-shrink: 0;
  display: flex;
  justify-content: center;
  width: 100%;
  margin-bottom: 12px;
}

.page-image {
  max-height: clamp(120px, 28vh, 220px);
  max-width: 100%;
  object-fit: contain;
  border-radius: 12px;
}

/* Lines */
.lines {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: clamp(0.2rem, 1.2vh, 0.6rem);
  width: 100%;
}

.line {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  padding: 2px 8px;
  border-radius: 10px;
  transition: background 0.2s;
  width: 100%;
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
  font-size: min(clamp(1.4rem, 4vw, 2.2rem), 5.5svh);
  font-weight: 400;
  color: #111;
  line-height: 1.3;
  text-align: center;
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

@media (min-width: 768px) and (max-width: 1200px) {
  .page-image {
    max-height: clamp(140px, 30vh, 260px);
  }
  .line-text {
    font-size: min(clamp(1.8rem, 3.5vw, 2.8rem), 5.5svh);
  }
}

/* Màn hình thấp */
@media (max-height: 650px) {
  .pg-content {
    padding: 8px 14px 10px;
  }
  .page-image {
    max-height: clamp(70px, 18vh, 140px);
  }
  .page-image-wrap {
    margin-bottom: 5px;
  }
  .line {
    padding: 1px 6px;
    gap: 6px;
  }
}

@media (max-height: 480px) {
  .pg-content {
    padding: 6px 12px 8px;
  }
  .page-image {
    max-height: clamp(50px, 14vh, 100px);
  }
}
</style>
