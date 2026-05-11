<template>
  <div class="hero-inner">
    <!-- Left text -->
    <div class="hero-text">
      <div class="hero-eyebrow">🎮 Học toán trên Little Cat</div>
      <h1 class="hero-h1">
        <span class="hero-h1-line1"
          >Luyện <span class="grad">Toán Vui</span></span
        ><br />
        <span class="mt-2">Dành Cho Bé<br />3 – 8 Tuổi!</span>
      </h1>
      <p class="hero-desc">
        Học cộng trừ với hình ảnh sinh động, 6 dạng bài phong phú, 9 cấp độ tiến
        bộ từ số 1–6 đến 1–100. Bé vừa học toán vừa học tiếng anh với trải
        nghiệm như chơi game
      </p>
      <div class="hero-btns">
        <a :href="registerHref" class="btn-primary">{{ registerLabel }}</a>
        <a :href="qtypesHref" class="btn-secondary">{{ qtypesLabel }}</a>
      </div>
    </div>

    <!-- Right leaderboard -->
    <div class="hero-right">
      <div class="float-deco fd1">🌈</div>
      <div class="float-deco fd2">⭐</div>
      <div class="float-deco fd3">🎈</div>

      <div class="lb-card">
        <div class="lb-header">
          <span class="lb-title">🏆 Bảng Xếp Hạng</span>
          <span class="lb-top-badge">Top 5</span>
        </div>

        <div class="lb-podium">
          <!-- 2nd -->
          <div class="lb-pod lb-pod2">
            <div class="lb-pod-box lb-box-silver">
              <div class="lb-pod-avatar lb-av-silver">M</div>
              <div class="lb-pod-medal">🥈</div>
              <div class="lb-pod-name">Minh Tuấn</div>
              <div class="lb-pod-score">⭐ 350</div>
              <div class="lb-pod-rounds">📋 3 vòng</div>
            </div>
          </div>
          <!-- 1st -->
          <div class="lb-pod lb-pod1">
            <div class="lb-pod-crown">👑</div>
            <div class="lb-pod-box lb-box-gold">
              <div class="lb-pod-avatar lb-av-gold">T</div>
              <div class="lb-pod-medal">🥇</div>
              <div class="lb-pod-name">Tung NgVan</div>
              <div class="lb-pod-score">⭐ 400</div>
              <div class="lb-pod-rounds">📋 2 vòng</div>
            </div>
          </div>
          <!-- 3rd -->
          <div class="lb-pod lb-pod3">
            <div class="lb-pod-box lb-box-bronze">
              <div class="lb-pod-avatar lb-av-bronze">M</div>
              <div class="lb-pod-medal">🥉</div>
              <div class="lb-pod-name">Mai Linh</div>
              <div class="lb-pod-score">⭐ 330</div>
              <div class="lb-pod-rounds">📋 3 vòng</div>
            </div>
          </div>
        </div>

        <div class="lb-list">
          <div class="lb-row">
            <span class="lb-row-rank">4</span>
            <div class="lb-row-avatar">T</div>
            <span class="lb-row-name">Thu Hà</span>
            <span class="lb-row-score">⭐ 290</span>
          </div>
          <div class="lb-row">
            <span class="lb-row-rank">5</span>
            <div class="lb-row-avatar">L</div>
            <span class="lb-row-name">Lan Anh</span>
            <span class="lb-row-score">⭐ 270</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  registerHref: {
    type: String,
    required: true,
  },
  registerLabel: {
    type: String,
    default: 'Vào học ngay',
  },
  qtypesHref: {
    type: String,
    default: '#qtypes',
  },
  qtypesLabel: {
    type: String,
    default: '📚 Xem Dạng Bài',
  },
});
</script>

<style scoped>
@keyframes floatY {
  0%,
  100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-14px);
  }
}

@keyframes pulse {
  0%,
  100% {
    transform: scale(1);
    box-shadow: 0 8px 32px rgba(255, 77, 158, 0.35);
  }
  50% {
    transform: scale(1.04);
    box-shadow: 0 14px 48px rgba(255, 77, 158, 0.55);
  }
}

.hero-inner {
  --pink: #ff4d9e;
  --orange: #ff8830;
  --yellow: #ffd93d;
  --blue: #2244ee;
  --green: #1db85d;

  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 64px;
  align-items: center;
  max-width: 1200px;
  width: 100%;
  padding: 64px 48px;
  margin: 0 auto;
}

.hero-text {
  animation: none;
}

.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 77, 158, 0.1);
  border: 1.5px solid rgba(255, 77, 158, 0.25);
  border-radius: 30px;
  padding: 7px 18px;
  font-weight: 800;
  font-size: 14px;
  color: var(--pink);
  margin-bottom: 22px;
}

.hero-h1 {
  font-weight: 900;
  font-size: clamp(40px, 5.2vw, 72px);
  line-height: 1.05;
  color: #111;
  margin-bottom: 20px;
}

.hero-h1-line1 {
  display: inline-block;
  white-space: nowrap;
}

.hero-h1 .grad {
  background: linear-gradient(90deg, var(--pink), var(--orange), var(--yellow));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
  font-weight: 900;
}

.hero-desc {
  font-size: 18px;
  color: #555;
  line-height: 1.7;
  max-width: 560px;
  margin-bottom: 36px;
  font-weight: 600;
}

.hero-btns {
  display: flex;
  gap: 14px;
  flex-wrap: wrap;
}

.btn-primary {
  background: linear-gradient(90deg, var(--pink), var(--orange));
  color: white;
  border: none;
  border-radius: 50px;
  padding: 16px 38px;
  font-weight: 900;
  font-size: 18px;
  cursor: pointer;
  animation: pulse 2.4s ease-in-out infinite;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-secondary {
  background: white;
  color: var(--pink);
  border: 2px solid var(--pink);
  border-radius: 50px;
  padding: 16px 32px;
  font-weight: 900;
  font-size: 18px;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.btn-secondary:hover {
  background: var(--pink);
  color: white;
}

.hero-right {
  position: relative;
  display: flex;
  justify-content: center;
}

.float-deco {
  position: absolute;
  font-size: 28px;
  pointer-events: none;
}
.fd1 {
  top: -20px;
  right: -16px;
  animation: floatY 3.5s ease-in-out infinite;
}
.fd2 {
  bottom: 20px;
  left: -20px;
  animation: floatY 4.2s 0.5s ease-in-out infinite;
}
.fd3 {
  top: 50%;
  right: -28px;
  animation: floatY 3.8s 1s ease-in-out infinite;
}

/* ── Leaderboard card ── */
.lb-card {
  background: white;
  border-radius: 28px;
  box-shadow: 0 24px 80px rgba(0, 0, 0, 0.13);
  padding: 24px 24px 20px;
  width: 100%;
  max-width: 440px;
  position: relative;
  animation: floatY 4s ease-in-out infinite;
  border: 2px solid rgba(255, 77, 158, 0.08);
}

.lb-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 20px;
}
.lb-title {
  font-weight: 900;
  font-size: 17px;
  color: #222;
}
.lb-top-badge {
  background: linear-gradient(90deg, var(--pink), var(--orange));
  color: white;
  font-weight: 900;
  font-size: 13px;
  border-radius: 30px;
  padding: 4px 14px;
}

/* Podium */
.lb-podium {
  display: flex;
  align-items: flex-end;
  justify-content: center;
  gap: 8px;
  margin-bottom: 16px;
}
.lb-pod {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
}
.lb-pod1 {
  order: 2;
}
.lb-pod2 {
  order: 1;
}
.lb-pod3 {
  order: 3;
}

.lb-pod-crown {
  font-size: 22px;
  margin-bottom: 4px;
}

.lb-pod-box {
  width: 100%;
  border-radius: 18px;
  padding: 14px 8px 12px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
  border: 2px solid transparent;
}
.lb-box-gold {
  background: linear-gradient(160deg, #fffbe8, #fff3c4);
  border-color: #f6d365;
  box-shadow: 0 6px 20px rgba(246, 211, 101, 0.35);
}
.lb-box-silver {
  background: linear-gradient(160deg, #f5f6f8, #eaecef);
  border-color: #c8d0d8;
}
.lb-box-bronze {
  background: linear-gradient(160deg, #fff6f0, #ffe8d6);
  border-color: #f0a070;
}

.lb-pod-avatar {
  width: 48px;
  height: 48px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 900;
  font-size: 19px;
  color: white;
  border: 3px solid transparent;
}
.lb-pod1 .lb-pod-avatar {
  width: 58px;
  height: 58px;
  font-size: 22px;
}
.lb-av-gold {
  background: linear-gradient(135deg, #f6d365, #f09819);
  border-color: #f6d365;
  box-shadow: 0 4px 14px rgba(246, 211, 101, 0.55);
}
.lb-av-silver {
  background: linear-gradient(135deg, #c8d0d8, #96a4b0);
  border-color: #c8d0d8;
}
.lb-av-bronze {
  background: linear-gradient(135deg, #f0a070, #c86830);
  border-color: #f0a070;
}
.lb-pod-medal {
  font-size: 17px;
}
.lb-pod-name {
  font-weight: 800;
  font-size: 12px;
  color: #333;
  text-align: center;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 88px;
}
.lb-pod-score {
  font-weight: 900;
  font-size: 13px;
  color: #e08800;
}
.lb-pod-rounds {
  font-size: 11px;
  color: #999;
  font-weight: 600;
}

/* List rows 4-5 */
.lb-list {
  display: flex;
  flex-direction: column;
  gap: 8px;
}
.lb-row {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #f8f9fb;
  border-radius: 12px;
  padding: 10px 14px;
}
.lb-row-rank {
  font-weight: 900;
  font-size: 14px;
  color: #aaa;
  width: 20px;
  text-align: center;
  flex-shrink: 0;
}
.lb-row-avatar {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  background: linear-gradient(135deg, #a8edea, #fed6e3);
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 900;
  font-size: 14px;
  color: #555;
  flex-shrink: 0;
}
.lb-row-name {
  font-weight: 800;
  font-size: 14px;
  color: #333;
  flex: 1;
}
.lb-row-score {
  font-weight: 900;
  font-size: 14px;
  color: #f09819;
}

@media (max-width: 900px) {
  .hero-inner {
    grid-template-columns: 1fr;
    gap: 36px;
    padding: 40px 18px;
  }
  .lb-card {
    max-width: 100%;
  }
}
</style>
