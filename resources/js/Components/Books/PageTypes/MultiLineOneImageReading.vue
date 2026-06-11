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

function splitWords(text) {
  return (text ?? '').trim().split(/\s+/);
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
  font-size: min(clamp(1.4rem, 4vw, 2.2rem), 5.5svh);
  font-weight: 400;
  text-align: center;
  color: #111;
  line-height: 1.3;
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
  .line-speaker {
    width: 40px;
    height: 40px;
  }
  .line-speaker-placeholder {
    width: 40px;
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
  .line-speaker {
    width: 28px;
    height: 28px;
  }
  .line-speaker-placeholder {
    width: 28px;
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
