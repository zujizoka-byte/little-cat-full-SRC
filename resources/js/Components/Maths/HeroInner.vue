<template>
  <div class="hero-inner">
    <!-- Left text -->
    <div class="hero-text">
      <div class="hero-eyebrow">🎮 Ứng dụng học toán trên Little Cat</div>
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

    <!-- Right game preview -->
    <div class="hero-right">
      <div class="float-deco fd1">🌈</div>
      <div class="float-deco fd2">⭐</div>
      <div class="float-deco fd3">🎈</div>

      <div class="game-preview">
        <div class="gp-top">
          <div class="gp-score">⭐ ĐIỂM: 0</div>
          <div class="gp-progress">1 / 15</div>
          <div class="gp-hint-btn">💡 HINTS ON</div>
        </div>

        <div class="gp-card">
          <div class="gp-hints">
            <div class="gp-hcol">
              <div class="gp-hbox">🎈🎈🎈🎈</div>
              <div class="gp-hlbl">Start</div>
            </div>
            <span class="gp-hop">+</span>
            <div class="gp-hcol">
              <div class="gp-hbox b">🎈</div>
              <div class="gp-hlbl">Then</div>
            </div>
            <span class="gp-heq">=</span>
            <div class="gp-hcol">
              <div class="gp-hbox g">🎈🎈🎈🎈🎈</div>
              <div class="gp-hlbl">Total</div>
            </div>
          </div>
          <div class="gp-equation">
            <span class="gp-num">4</span>
            <span class="gp-op">+</span>
            <span class="gp-num g">1</span>
            <span class="gp-eq">=</span>
            <div class="gp-blank">?</div>
          </div>
        </div>

        <div class="gp-choices">
          <div class="gp-ch s">5</div>
          <div class="gp-ch">3</div>
          <div class="gp-ch">7</div>
          <div class="gp-ch">9</div>
          <div class="gp-ch">2</div>
        </div>
        <button class="gp-check" type="button">CHECK! ✓</button>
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

.game-preview {
  background: white;
  border-radius: 28px;
  box-shadow: 0 24px 80px rgba(0, 0, 0, 0.13);
  padding: 28px;
  width: 100%;
  max-width: 440px;
  position: relative;
  animation: floatY 4s ease-in-out infinite;
  border: 2px solid rgba(255, 77, 158, 0.1);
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

.gp-top {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 18px;
  gap: 10px;
  flex-wrap: wrap;
}
.gp-score {
  display: flex;
  align-items: center;
  gap: 7px;
  font-weight: 900;
  font-size: 16px;
  color: #333;
  background: #fffbe8;
  border-radius: 30px;
  padding: 6px 16px;
}
.gp-progress {
  font-weight: 800;
  font-size: 15px;
  color: #aaa;
  background: #f5f5f5;
  border-radius: 30px;
  padding: 6px 16px;
}
.gp-hint-btn {
  font-weight: 800;
  font-size: 13px;
  background: linear-gradient(90deg, var(--pink), var(--orange));
  color: white;
  border-radius: 30px;
  padding: 6px 14px;
}
.gp-card {
  background: #f9f9fb;
  border-radius: 20px;
  padding: 20px 18px;
  border: 2.5px solid #ffd93d;
  margin-bottom: 18px;
}
.gp-hints {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-bottom: 16px;
}
.gp-hbox {
  flex: 1;
  background: #fff8ee;
  border-radius: 10px;
  padding: 6px 8px;
  text-align: center;
  font-size: 16px;
  min-height: 38px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 1px;
}
.gp-hbox.b {
  background: #edf3ff;
}
.gp-hbox.g {
  background: #edfff5;
}
.gp-hop {
  font-size: 15px;
  font-weight: 900;
  color: var(--pink);
}
.gp-heq {
  font-size: 15px;
  font-weight: 900;
  color: #7aa8ff;
}
.gp-hlbl {
  font-size: 9px;
  color: #ccc;
  margin-top: 2px;
}
.gp-hcol {
  display: flex;
  flex-direction: column;
  align-items: center;
  flex: 1;
}
.gp-equation {
  display: flex;
  align-items: center;
  gap: 12px;
  justify-content: center;
}
.gp-num {
  font-weight: 900;
  font-size: 52px;
  color: var(--blue);
  line-height: 1;
}
.gp-num.g {
  color: var(--green);
}
.gp-op {
  font-weight: 900;
  font-size: 34px;
  color: var(--pink);
}
.gp-eq {
  font-weight: 900;
  font-size: 34px;
  color: #7aa8ff;
}
.gp-blank {
  width: 74px;
  height: 74px;
  border: 3.5px dashed #7aa8ff;
  border-radius: 18px;
  background: #f0f6ff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 900;
  font-size: 36px;
  color: #7aa8ff;
}
.gp-choices {
  display: flex;
  gap: 9px;
  justify-content: center;
  margin-bottom: 14px;
  flex-wrap: wrap;
}
.gp-ch {
  width: 52px;
  height: 52px;
  background: #f2f5ff;
  border: 2px solid #dce6ff;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 18px;
  color: var(--blue);
  cursor: pointer;
  transition: all 0.15s;
}
.gp-ch:hover,
.gp-ch.s {
  background: var(--blue);
  color: white;
  border-color: var(--blue);
  transform: scale(1.1);
}
.gp-check {
  width: 100%;
  padding: 13px;
  background: linear-gradient(90deg, var(--pink), var(--orange));
  color: white;
  border: none;
  border-radius: 50px;
  font-weight: 900;
  font-size: 17px;
  cursor: pointer;
  transition: transform 0.15s;
}
.gp-check:hover {
  transform: scale(1.02);
}

@media (max-width: 900px) {
  .hero-inner {
    grid-template-columns: 1fr;
    gap: 36px;
    padding: 40px 18px;
  }
  .game-preview {
    max-width: 100%;
  }
}
</style>
