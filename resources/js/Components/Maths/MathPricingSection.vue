<template>
  <section class="lifetime-section reveal" id="pricing">
    <div class="lt-stars"></div>
    <div class="lt-orb lt-orb1"></div>
    <div class="lt-orb lt-orb2"></div>
    <div class="lt-orb lt-orb3"></div>

    <div class="lt-inner lt-inner-wide">
      <div class="lt-eyebrow">💰 Bảng Giá</div>
      <h2 class="lt-heading">Chọn Gói Phù Hợp</h2>
      <p class="lt-sub">
        Tất cả gói đều mở khoá toàn bộ tính năng — chọn thời hạn phù hợp với bé.
      </p>

      <div class="lt-plans-grid">
        <div class="lt-col-card lt-card reveal">
          <div class="lt-col-top">
            <div class="lt-plan-badge-sm">📅 1 NĂM</div>
            <div class="lt-plan-name">Gói 1 Năm</div>
            <div class="lt-plan-tagline">Phù hợp để bé luyện tập đều đặn</div>
            <div class="lt-col-price-block">
              <div class="lt-price-row lt-price-center">
                <span class="lt-currency">đ</span>
                <span class="lt-amount lt-amount-col">{{ price1YrVnd }}</span>
              </div>
              <div class="lt-lifetime-badge">📅 Hết hạn sau 12 tháng</div>
            </div>
          </div>
          <div class="lt-card-body lt-col-body">
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Tất cả bài toán về lượng</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Tất 9 levels toán với 6 dạng bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Tất cả bài về toán tách gộp</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check orange">✓</div>
              <div class="lt-feat-text">
                <strong>Không giới hạn số lần làm bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check blue">✓</div>
              <div class="lt-feat-text">
                <strong>Đánh dấu học xong theo level</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Xem lại lịch sử học bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check purple">✓</div>
              <div class="lt-feat-text">
                <strong>Hỗ trợ ưu tiên 24/7</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Cập nhật nội dung miễn phí</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Thời gian sử dụng 12 tháng</strong>
              </div>
            </div>
          </div>
          <div class="lt-card-cta">
            <a v-if="isAccessGame" :href="goToGameHref" class="lt-buy-btn"
              >Vào học ngay</a
            >
            <button
              v-else
              type="button"
              class="lt-buy-btn"
              @click="$emit('buy-plan', '1y')"
            >
              Mua Gói 1 Năm
            </button>
          </div>
        </div>

        <div class="lt-col-card lt-card lt-col-featured-card reveal">
          <div class="lt-col-top lt-col-top-featured">
            <div class="lt-plan-badge-sm lt-plan-badge-blue">📅 2 NĂM</div>
            <div class="lt-plan-name">Gói 2 Năm</div>
            <div class="lt-plan-tagline">Tiết kiệm hơn mua 2 lần 1 năm</div>
            <div class="lt-col-price-block">
              <div class="lt-price-row lt-price-center">
                <span class="lt-currency">đ</span>
                <span class="lt-amount lt-amount-col">{{ price2YrVnd }}</span>
              </div>
              <div class="lt-lifetime-badge">📅 Hết hạn sau 24 tháng</div>
            </div>
          </div>
          <div class="lt-card-body lt-col-body">
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Tất cả bài toán về lượng</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Tất 9 levels toán với 6 dạng bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Tất cả bài về toán tách gộp</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check orange">✓</div>
              <div class="lt-feat-text">
                <strong>Không giới hạn số lần làm bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check blue">✓</div>
              <div class="lt-feat-text">
                <strong>Đánh dấu học xong theo level</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Xem lại lịch sử học bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check purple">✓</div>
              <div class="lt-feat-text">
                <strong>Hỗ trợ ưu tiên 24/7</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Cập nhật nội dung miễn phí</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Thời gian sử dụng 24 tháng</strong>
              </div>
            </div>
          </div>
          <div class="lt-card-cta">
            <a
              v-if="isAccessGame"
              :href="goToGameHref"
              class="lt-buy-btn lt-buy-blue"
              >Vào học ngay</a
            >
            <button
              v-else
              type="button"
              class="lt-buy-btn lt-buy-blue"
              @click="$emit('buy-plan', '2y')"
            >
              Mua Gói 2 Năm
            </button>
          </div>
        </div>

        <div class="lt-col-card lt-card reveal">
          <div class="lt-col-top">
            <div class="lt-plan-badge">+ VĨNH VIỄN · LIFETIME ACCESS</div>
            <div class="lt-plan-name">Gói Trọn Đời</div>
            <div class="lt-plan-tagline">Không giới hạn thời gian</div>
            <div class="lt-col-price-block">
              <div class="lt-price-row lt-price-center">
                <span class="lt-currency">đ</span>
                <span class="lt-amount lt-amount-col">{{
                  priceLifetimeVnd
                }}</span>
              </div>
              <div class="lt-lifetime-badge">
                🔓 Dùng vĩnh viễn · Chỉ trả 1 lần
              </div>
            </div>
          </div>
          <div class="lt-card-body lt-col-body">
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Tất cả bài toán về lượng</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Tất 9 levels toán với 6 dạng bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Tất cả bài về toán tách gộp</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check orange">✓</div>
              <div class="lt-feat-text">
                <strong>Không giới hạn số lần làm bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check blue">✓</div>
              <div class="lt-feat-text">
                <strong>Đánh dấu học xong theo level</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Xem lại lịch sử học bài</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check purple">✓</div>
              <div class="lt-feat-text">
                <strong>Hỗ trợ ưu tiên 24/7</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Cập nhật nội dung miễn phí</strong>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Dùng vĩnh viễn không hết hạn</strong>
              </div>
            </div>
          </div>
          <div class="lt-card-cta">
            <a v-if="isAccessGame" :href="goToGameHref" class="lt-buy-btn"
              >Vào học ngay</a
            >
            <button
              v-else
              type="button"
              class="lt-buy-btn"
              @click="$emit('buy-plan', 'lifetime')"
            >
              Mua Gói Trọn Đời
            </button>
          </div>
        </div>
      </div>

      <div class="lt-vs reveal">
        <div class="lt-vs-item">
          <div class="lt-vs-val">{{ priceK }}</div>
          <div class="lt-vs-label">Chỉ một lần duy nhất</div>
        </div>
        <div class="lt-vs-divider"></div>
        <div class="lt-vs-item">
          <div class="lt-vs-val accent">≈ {{ pricePerMonthVnd }}đ</div>
          <div class="lt-vs-label">Mỗi tháng nếu dùng 30 tháng</div>
        </div>
        <div class="lt-vs-divider"></div>
        <div class="lt-vs-item">
          <div class="lt-vs-val">9</div>
          <div class="lt-vs-label">Cấp độ mở khóa vĩnh viễn</div>
        </div>
        <div class="lt-vs-divider"></div>
        <div class="lt-vs-item">
          <div class="lt-vs-val accent">∞</div>
          <div class="lt-vs-label">Không giới hạn lượt làm bài</div>
        </div>
        <div class="lt-vs-divider"></div>
        <div class="lt-vs-item">
          <div class="lt-vs-val">Mãi mãi</div>
          <div class="lt-vs-label">Thời gian sử dụng</div>
        </div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
  isAccessGame: { type: Boolean, default: false },
  goToGameHref: { type: String, default: '#' },
  price1Yr: { type: Number, required: true },
  price2Yr: { type: Number, required: true },
  priceLifetime: { type: Number, required: true },
});

defineEmits(['buy-plan']);

const formatVnd = amount => {
  const n = typeof amount === 'number' ? amount : Number(amount);
  const safe = Number.isFinite(n) ? Math.round(n) : 0;
  return safe.toLocaleString('vi-VN');
};

const price1YrVnd = computed(() => formatVnd(props.price1Yr));
const price2YrVnd = computed(() => formatVnd(props.price2Yr));
const priceLifetimeVnd = computed(() => formatVnd(props.priceLifetime));
const priceK = computed(() => `${Math.round(props.priceLifetime / 1000)}K`);
const pricePerMonthVnd = computed(() => formatVnd(props.priceLifetime / 30));
</script>

<style scoped>
.lifetime-section {
  background: linear-gradient(160deg, #0f0c29 0%, #1a1060 45%, #0d2818 100%);
  padding: 96px 48px;
  position: relative;
  overflow: hidden;
}
.lt-stars {
  position: absolute;
  inset: 0;
  pointer-events: none;
  background-image:
    radial-gradient(
      1.5px 1.5px at 12% 18%,
      rgba(255, 255, 255, 0.55) 0%,
      transparent 100%
    ),
    radial-gradient(
      1px 1px at 28% 62%,
      rgba(255, 255, 255, 0.4) 0%,
      transparent 100%
    ),
    radial-gradient(
      2px 2px at 44% 9%,
      rgba(255, 255, 255, 0.5) 0%,
      transparent 100%
    ),
    radial-gradient(
      1px 1px at 67% 38%,
      rgba(255, 255, 255, 0.45) 0%,
      transparent 100%
    ),
    radial-gradient(
      1.5px 1.5px at 78% 74%,
      rgba(255, 255, 255, 0.5) 0%,
      transparent 100%
    ),
    radial-gradient(
      1px 1px at 90% 22%,
      rgba(255, 255, 255, 0.35) 0%,
      transparent 100%
    ),
    radial-gradient(
      2px 2px at 55% 88%,
      rgba(255, 255, 255, 0.4) 0%,
      transparent 100%
    ),
    radial-gradient(
      1px 1px at 8% 80%,
      rgba(255, 255, 255, 0.3) 0%,
      transparent 100%
    ),
    radial-gradient(
      1.5px 1.5px at 35% 44%,
      rgba(255, 255, 255, 0.35) 0%,
      transparent 100%
    ),
    radial-gradient(
      1px 1px at 82% 52%,
      rgba(255, 255, 255, 0.4) 0%,
      transparent 100%
    );
}
.lt-orb {
  position: absolute;
  border-radius: 50%;
  pointer-events: none;
  filter: blur(80px);
  opacity: 0.35;
  animation: blobDrift 12s ease-in-out infinite;
}
.lt-orb1 {
  width: 500px;
  height: 500px;
  background: #ff4d9e;
  top: -180px;
  left: -140px;
  animation-delay: 0s;
}
.lt-orb2 {
  width: 400px;
  height: 400px;
  background: #2244ee;
  bottom: -140px;
  right: -100px;
  animation-delay: -5s;
}
.lt-orb3 {
  width: 280px;
  height: 280px;
  background: #ffd93d;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  animation-delay: -3s;
}
.lt-inner {
  max-width: 860px;
  margin: 0 auto;
  position: relative;
  z-index: 2;
  text-align: center;
}
.lt-inner-wide {
  max-width: 1160px;
}
.lt-plans-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 24px;
  align-items: stretch;
  margin-bottom: 52px;
}
.lt-col-card {
  display: flex;
  flex-direction: column;
}
.lt-col-top {
  padding: 28px 28px 24px;
  text-align: center;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(
    135deg,
    rgba(255, 77, 158, 0.2) 0%,
    rgba(34, 68, 238, 0.2) 100%
  );
  display: flex;
  flex-direction: column;
  align-items: center;
}
.lt-col-top-featured {
  background: linear-gradient(
    135deg,
    rgba(34, 68, 238, 0.4) 0%,
    rgba(153, 51, 255, 0.4) 100%
  );
}
.lt-col-price-block {
  margin-top: 12px;
  text-align: center;
}
.lt-price-center {
  justify-content: center !important;
}
.lt-amount-col {
  font-size: 56px;
}
.lt-col-body {
  flex: 1;
  grid-template-columns: 1fr !important;
  padding: 24px 24px 20px;
  gap: 12px 0;
}
.lt-col-featured-card {
  border-color: rgba(100, 130, 255, 0.45);
  box-shadow:
    0 32px 80px rgba(0, 0, 0, 0.55),
    0 0 0 2px rgba(100, 130, 255, 0.3);
}
.lt-plan-badge-sm {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: rgba(80, 60, 200, 0.55);
  border: 1px solid rgba(130, 110, 255, 0.5);
  border-radius: 30px;
  padding: 5px 16px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 12px;
  color: white;
  letter-spacing: 0.5px;
  margin-bottom: 10px;
  box-shadow: 0 3px 10px rgba(80, 60, 200, 0.35);
}
.lt-plan-badge-blue {
  background: rgba(34, 68, 238, 0.65);
  border-color: rgba(100, 140, 255, 0.6);
  color: white;
  box-shadow: 0 3px 10px rgba(34, 68, 238, 0.4);
}
.lt-buy-blue {
  background: linear-gradient(90deg, #2244ee, #9933ff);
  background-size: 200% 100%;
  box-shadow: 0 8px 32px rgba(34, 68, 238, 0.45);
}
.lt-buy-blue:hover {
  background-position: 100% 0;
}
.lt-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 215, 0, 0.15);
  border: 1.5px solid rgba(255, 215, 0, 0.4);
  border-radius: 30px;
  padding: 7px 20px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 14px;
  color: #ffd93d;
  margin-bottom: 20px;
  animation: twinkle 3s ease-in-out infinite;
}
.lt-heading {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(34px, 4.5vw, 54px);
  color: white;
  text-shadow: 0 2px 20px rgba(255, 77, 158, 0.3);
  line-height: 1.1;
  margin-bottom: 12px;
}
.lt-sub {
  font-size: 17px;
  color: rgba(255, 255, 255, 0.6);
  font-weight: 600;
  margin-bottom: 52px;
  line-height: 1.6;
}
.lt-card {
  background: rgba(255, 255, 255, 0.05);
  border: 1.5px solid rgba(255, 255, 255, 0.12);
  border-radius: 32px;
  padding: 0;
  overflow: hidden;
  box-shadow:
    0 32px 80px rgba(0, 0, 0, 0.5),
    0 0 0 1px rgba(255, 255, 255, 0.06);
  backdrop-filter: blur(20px);
  position: relative;
}
.lt-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 4px;
  background: linear-gradient(
    90deg,
    #ff4d9e,
    #ff8830,
    #ffd93d,
    #22cc66,
    #2244ee,
    #9933ff,
    #ff4d9e
  );
  background-size: 300% 100%;
  animation: shimmer 3s linear infinite;
}
.lt-plan-badge {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  background: linear-gradient(90deg, #ff4d9e, #ff8830);
  border-radius: 30px;
  padding: 5px 16px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 12px;
  color: white;
  letter-spacing: 0.5px;
  margin-bottom: 10px;
  box-shadow: 0 4px 14px rgba(255, 77, 158, 0.4);
}
.lt-plan-name {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 28px;
  color: white;
  line-height: 1;
}
.lt-plan-tagline {
  font-size: 14px;
  color: rgba(255, 255, 255, 0.55);
  font-weight: 600;
  margin-top: 4px;
}
.lt-price-row {
  display: flex;
  align-items: baseline;
  gap: 4px;
  justify-content: flex-end;
}
.lt-currency {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 22px;
  color: #ffd93d;
  margin-bottom: 8px;
}
.lt-amount {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 64px;
  color: #ffd93d;
  line-height: 1;
  text-shadow: 0 0 40px rgba(255, 217, 61, 0.5);
}
.lt-lifetime-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  background: rgba(255, 217, 61, 0.18);
  border: 1px solid rgba(255, 217, 61, 0.4);
  border-radius: 20px;
  padding: 4px 12px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 13px;
  color: #ffd93d;
  margin-top: 6px;
}
.lt-card-body {
  padding: 36px 40px 40px;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 14px 40px;
}
.lt-feature {
  display: flex;
  align-items: flex-start;
  gap: 12px;
}
.lt-feat-check {
  width: 30px;
  height: 30px;
  border-radius: 50%;
  flex-shrink: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 15px;
  font-weight: 900;
  margin-top: 1px;
}
.lt-feat-check.pink {
  background: rgba(255, 77, 158, 0.2);
  color: #ff88c0;
}
.lt-feat-check.yellow {
  background: rgba(255, 217, 61, 0.2);
  color: #ffd93d;
}
.lt-feat-check.green {
  background: rgba(29, 184, 93, 0.2);
  color: #44dd88;
}
.lt-feat-check.blue {
  background: rgba(34, 68, 238, 0.2);
  color: #88aaff;
}
.lt-feat-check.purple {
  background: rgba(153, 51, 255, 0.2);
  color: #cc88ff;
}
.lt-feat-check.orange {
  background: rgba(255, 136, 48, 0.2);
  color: #ffaa66;
}
.lt-feat-text strong {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 16px;
  color: white;
  display: block;
  line-height: 1.25;
}
.lt-card-cta {
  border-top: 1px solid rgba(255, 255, 255, 0.08);
  padding: 28px 40px;
  display: flex;
  align-items: center;
  gap: 20px;
  flex-wrap: wrap;
}
.lt-buy-btn {
  flex: 1;
  min-width: 240px;
  background: linear-gradient(90deg, #ff4d9e, #ff8830, #ffd93d);
  background-size: 200% 100%;
  color: white;
  border: none;
  border-radius: 50px;
  padding: 18px 40px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 20px;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
  box-shadow: 0 8px 32px rgba(255, 77, 158, 0.45);
  animation: pulse 2.4s ease-in-out infinite;
  transition: background-position 0.3s;
  text-align: center;
}
.lt-buy-btn:hover {
  background-position: 100% 0;
}
.lt-vs {
  margin-top: 40px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
  border-radius: 20px;
  padding: 24px 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 32px;
  flex-wrap: wrap;
}
.lt-vs-item {
  text-align: center;
}
.lt-vs-val {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 26px;
  color: white;
  line-height: 1;
}
.lt-vs-val.accent {
  color: #ffd93d;
}
.lt-vs-label {
  font-size: 12px;
  color: rgba(255, 255, 255, 0.45);
  font-weight: 700;
  margin-top: 4px;
}
.lt-vs-divider {
  width: 1px;
  height: 40px;
  background: rgba(255, 255, 255, 0.12);
}

@media (max-width: 900px) {
  .lt-plans-grid {
    grid-template-columns: 1fr;
    max-width: 460px;
    margin-left: auto;
    margin-right: auto;
  }
  .lt-card-body {
    grid-template-columns: 1fr;
  }
}
</style>
