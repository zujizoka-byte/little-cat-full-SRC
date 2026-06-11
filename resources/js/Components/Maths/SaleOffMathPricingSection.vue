<template>
  <section class="lifetime-section reveal" id="pricing">
    <div class="lt-stars"></div>
    <div class="lt-orb lt-orb1"></div>
    <div class="lt-orb lt-orb2"></div>

    <div class="lt-inner">
      <div class="lt-eyebrow">🔥 Ưu Đãi Đặc Biệt</div>
      <h2 class="lt-heading">Ưu Đãi Trọn Đời</h2>
      <p class="lt-sub">
        Chỉ 1 gói duy nhất cho toàn bộ chương trình toán — dùng vĩnh viễn, không
        hết hạn.
      </p>

      <div class="lt-card">
        <div class="lt-col-top">
          <div class="lt-plan-badge">LIFETIME ACCESS</div>
          <div class="lt-plan-name">Gói Trọn Đời</div>
          <div class="lt-price-old">
            <span class="lt-price-old-amount">{{ originalPriceVnd }}</span>
            <span class="lt-price-old-currency">đ</span>
          </div>
          <div class="lt-price-row">
            <span class="lt-currency">đ</span>
            <span class="lt-amount">{{ salePriceVnd }}</span>
          </div>
          <div class="lt-lifetime-badge">🔓 Dùng vĩnh viễn · Chỉ trả 1 lần</div>
        </div>

        <div class="lt-card-body">
          <div class="lt-feature"><span>✓</span> Tất cả bài toán về lượng</div>
          <div class="lt-feature">
            <span>✓</span> Tất 9 levels toán với 6 dạng bài
          </div>
          <div class="lt-feature">
            <span>✓</span> Toán có lời văn từ 5 tuổi trở lên
          </div>
          <div class="lt-feature">
            <span>✓</span> Tất cả bài về toán tách gộp
          </div>
          <div class="lt-feature">
            <span>✓</span> Không giới hạn số lần làm bài
          </div>
          <div class="lt-feature">
            <span>✓</span> Đánh dấu học xong theo level
          </div>
          <div class="lt-feature"><span>✓</span> Xem lại lịch sử học bài</div>
          <div class="lt-feature"><span>✓</span> Hỗ trợ ưu tiên 24/7</div>
          <div class="lt-feature">
            <span>✓</span> Cập nhật nội dung miễn phí
          </div>
          <div class="lt-feature">
            <span>✓</span> Dùng vĩnh viễn không hết hạn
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
            Mua Gói Trọn Đời {{ salePriceVnd }}đ
          </button>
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
  salePrice: { type: Number, default: 390000 },
  originalPrice: { type: Number, default: 690000 },
});

defineEmits(['buy-plan']);

const salePriceVnd = computed(() =>
  Number(props.salePrice).toLocaleString('vi-VN')
);
const originalPriceVnd = computed(() =>
  Number(props.originalPrice).toLocaleString('vi-VN')
);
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
      1px 1px at 15% 20%,
      rgba(255, 255, 255, 0.5) 0%,
      transparent 100%
    ),
    radial-gradient(
      1.2px 1.2px at 40% 10%,
      rgba(255, 255, 255, 0.4) 0%,
      transparent 100%
    ),
    radial-gradient(
      1px 1px at 75% 32%,
      rgba(255, 255, 255, 0.45) 0%,
      transparent 100%
    ),
    radial-gradient(
      1.4px 1.4px at 88% 72%,
      rgba(255, 255, 255, 0.45) 0%,
      transparent 100%
    );
}
.lt-orb {
  position: absolute;
  border-radius: 50%;
  filter: blur(80px);
  opacity: 0.32;
  pointer-events: none;
}
.lt-orb1 {
  width: 420px;
  height: 420px;
  background: #ff4d9e;
  top: -140px;
  left: -120px;
}
.lt-orb2 {
  width: 360px;
  height: 360px;
  background: #2244ee;
  bottom: -120px;
  right: -90px;
}
.lt-inner {
  max-width: 900px;
  margin: 0 auto;
  position: relative;
  z-index: 2;
  text-align: center;
}
.lt-eyebrow {
  display: inline-flex;
  align-items: center;
  background: rgba(255, 215, 0, 0.15);
  border: 1.5px solid rgba(255, 215, 0, 0.4);
  border-radius: 30px;
  padding: 7px 20px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 14px;
  color: #ffd93d;
  margin-bottom: 20px;
}
.lt-heading {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(34px, 4.5vw, 54px);
  color: white;
  line-height: 1.1;
  margin-bottom: 12px;
}
.lt-sub {
  font-size: 17px;
  color: rgba(255, 255, 255, 0.62);
  font-weight: 600;
  margin-bottom: 42px;
}
.lt-card {
  background: rgba(255, 255, 255, 0.06);
  border: 1.5px solid rgba(255, 255, 255, 0.14);
  border-radius: 32px;
  overflow: hidden;
  box-shadow: 0 30px 70px rgba(0, 0, 0, 0.45);
}
.lt-col-top {
  padding: 30px 28px 24px;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  background: linear-gradient(
    135deg,
    rgba(255, 77, 158, 0.28),
    rgba(34, 68, 238, 0.28)
  );
}
.lt-plan-badge {
  display: inline-flex;
  border-radius: 999px;
  padding: 5px 14px;
  background: linear-gradient(90deg, #ff4d9e, #ff8830);
  color: white;
  font-size: 12px;
  font-weight: 900;
}
.lt-plan-name {
  margin-top: 10px;
  color: white;
  font:
    900 30px/1 'Nunito',
    sans-serif;
}
.lt-plan-tagline {
  margin-top: 6px;
  color: rgba(255, 255, 255, 0.68);
  font-weight: 700;
}
.lt-price-old {
  display: flex;
  justify-content: center;
  align-items: baseline;
  gap: 4px;
  margin-top: 12px;
}
.lt-price-old-amount {
  color: rgba(255, 255, 255, 0.45);
  font:
    700 28px/1 'Nunito',
    sans-serif;
  text-decoration: line-through;
  text-decoration-thickness: 2px;
}
.lt-price-old-currency {
  color: rgba(255, 255, 255, 0.45);
  font:
    700 18px/1 'Nunito',
    sans-serif;
  text-decoration: line-through;
}
.lt-price-row {
  display: flex;
  justify-content: center;
  align-items: baseline;
  margin-top: 6px;
  gap: 4px;
}
.lt-currency {
  color: #ffd93d;
  font:
    900 24px/1 'Nunito',
    sans-serif;
}
.lt-amount {
  color: #ffd93d;
  font:
    900 64px/1 'Nunito',
    sans-serif;
  text-shadow: 0 0 35px rgba(255, 217, 61, 0.42);
}
.lt-lifetime-badge {
  margin-top: 10px;
  display: inline-flex;
  border-radius: 20px;
  padding: 4px 12px;
  background: rgba(255, 217, 61, 0.16);
  border: 1px solid rgba(255, 217, 61, 0.35);
  color: #ffd93d;
  font-size: 13px;
  font-weight: 800;
}
.lt-card-body {
  padding: 24px 28px;
  display: grid;
  grid-template-columns: repeat(2, minmax(0, 1fr));
  gap: 12px 20px;
}
.lt-feature {
  color: white;
  font-weight: 700;
  text-align: left;
  font-size: 15px;
}
.lt-feature span {
  color: #7dffa8;
  margin-right: 6px;
}
.lt-card-cta {
  padding: 24px 28px 30px;
  border-top: 1px solid rgba(255, 255, 255, 0.08);
}
.lt-buy-btn {
  width: 100%;
  background: linear-gradient(90deg, #ff4d9e, #ff8830, #ffd93d);
  color: white;
  border: none;
  border-radius: 50px;
  padding: 16px 24px;
  font:
    900 20px/1.2 'Nunito',
    sans-serif;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
}

@media (max-width: 900px) {
  .lifetime-section {
    padding: 72px 24px;
  }
  .lt-card-body {
    grid-template-columns: 1fr;
  }
}
</style>
