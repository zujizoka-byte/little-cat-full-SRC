<template>
  <div class="pg-content">
    <div v-if="page.letter" class="letter-badge">
      <div class="letter-badge-inner">
        <span class="letter-badge-text" :style="{ color: page.color }">{{
          page.letter
        }}</span>
      </div>
    </div>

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
            width="24"
            height="24"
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
            width="24"
            height="24"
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
  padding: 12px 16px 16px;
  position: relative;
  background: #fff;
}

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
}

.line {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 2px 8px;
  border-radius: 12px;
  transition: background 0.2s;
}

.line-active {
  background: #fff9c4;
}

.line-speaker {
  flex-shrink: 0;
  width: 36px;
  height: 36px;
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
  width: 36px;
  display: inline-block;
}

.line-text {
  flex: 1;
  font-size: min(clamp(1.7rem, 5vw, 2.6rem), 6svh);
  font-weight: 400;
  color: #111;
  line-height: 1.3;
}

.line-emoji {
  font-size: min(clamp(1.6rem, 7vw, 2.8rem), 7svh);
  flex-shrink: 0;
}

.line-img {
  width: clamp(2.4rem, 8vw, 3.6rem);
  height: clamp(2.4rem, 8vw, 3.6rem);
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

@media (min-width: 768px) and (max-width: 1200px) {
  .line-text {
    font-size: min(clamp(2.2rem, 4vw, 3.2rem), 6svh);
  }
  .line-emoji {
    font-size: min(clamp(2.5rem, 5vw, 3.6rem), 7svh);
  }
  .line-speaker {
    width: 48px;
    height: 48px;
  }
  .line-speaker svg {
    width: 32px;
    height: 32px;
  }
  .line-speaker-placeholder {
    width: 48px;
  }
}

/* iPad xoay ngang — font co theo chiều cao màn hình, tiết kiệm không gian */
@media (orientation: landscape) and (min-width: 768px) {
  .pg-content {
    padding: 6px 14px 8px;
  }
  .letter-badge {
    width: 44px;
    height: 44px;
    margin-bottom: 4px;
    border-radius: 10px;
  }
  .letter-badge-inner {
    width: 34px;
    height: 34px;
    border-radius: 8px;
  }
  .letter-badge-text {
    font-size: 1rem;
  }
  .line-text {
    /* 4svh: 768px→30px, 1024px→41px — tự co theo chiều cao */
    font-size: min(clamp(1.3rem, 2.8vw, 2rem), 4svh);
  }
  .line-emoji {
    font-size: min(clamp(1.4rem, 3vw, 2.2rem), 5svh);
  }
  .line {
    padding: 1px 6px;
    gap: 6px;
  }
  .line-speaker {
    width: 30px;
    height: 30px;
  }
  .line-speaker svg {
    width: 20px;
    height: 20px;
  }
  .line-speaker-placeholder {
    width: 30px;
  }
}

/* Màn hình thấp (landscape phone, v.v.) */
@media (max-height: 650px) {
  .pg-content {
    padding: 8px 14px 10px;
  }
  .letter-badge {
    width: 52px;
    height: 52px;
    margin-bottom: 6px;
  }
  .letter-badge-inner {
    width: 40px;
    height: 40px;
  }
  .letter-badge-text {
    font-size: 1.1rem;
  }
  .line {
    padding: 1px 8px;
    gap: 7px;
  }
  .line-speaker {
    width: 30px;
    height: 30px;
  }
  .line-speaker-placeholder {
    width: 30px;
  }
}

@media (max-height: 480px) {
  .pg-content {
    padding: 6px 12px 8px;
  }
  .letter-badge {
    width: 42px;
    height: 42px;
    margin-bottom: 4px;
  }
  .letter-badge-inner {
    width: 32px;
    height: 32px;
  }
  .letter-badge-text {
    font-size: 0.9rem;
  }
}
</style>
