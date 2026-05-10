<template>
  <section class="notice-shell">
    <div class="notice-banner">
      <div class="notice-block notice-block-1">
        <span class="notice-star" aria-hidden="true">*</span>

        <div class="notice-icon-wrap" aria-hidden="true">
          <svg
            viewBox="0 0 44 44"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <circle cx="22" cy="22" r="22" fill="#FFE4F2" />
            <circle cx="22" cy="22" r="18" fill="#FF4D8F" />
            <path
              d="M22 8 L32 13 L32 22 Q32 32 22 36 Q12 32 12 22 L12 13 Z"
              fill="white"
              opacity="0.2"
            />
            <text
              x="22"
              y="28"
              text-anchor="middle"
              font-size="16"
              font-weight="800"
              fill="white"
              font-family="Baloo 2, sans-serif"
            >
              ©
            </text>
          </svg>
        </div>

        <div class="notice-text-lines">
          <div class="notice-line">Theo quy định mới về luật bản quyền,</div>
          <div class="notice-line">
            <span class="notice-rose">Little Cat</span>
            có gắn link
            <span class="notice-blue">YouTube chính chủ</span>
          </div>
          <div class="notice-line notice-muted">
            để đảm bảo duy trì hoạt động lâu dài.
          </div>
        </div>
      </div>

      <div class="notice-block notice-block-2">
        <span class="notice-star" aria-hidden="true">*</span>

        <div class="notice-icon-wrap" aria-hidden="true">
          <svg
            viewBox="0 0 44 44"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <circle cx="22" cy="22" r="22" fill="#FFE8E8" />
            <circle cx="22" cy="22" r="18" fill="#FF0000" />
            <rect x="10" y="15" width="24" height="16" rx="4" fill="#FF0000" />
            <polygon points="18,17 18,29 30,23" fill="white" />
          </svg>
        </div>

        <div class="notice-text-lines">
          <div class="notice-line">Các bác vẫn xem video</div>
          <div class="notice-line notice-line-main notice-pink">
            trực tiếp bình thường
          </div>
          <div class="notice-line">
            trên website
            <a
              href="https://littlecat.vn"
              class="notice-link"
              target="_blank"
              rel="noopener noreferrer"
            >
              LittleCat.vn
            </a>
            để thuận tiện và tập trung
          </div>
        </div>
      </div>

      <div class="notice-block notice-block-3">
        <div class="notice-icon-wrap" aria-hidden="true">
          <svg
            viewBox="0 0 44 44"
            fill="none"
            xmlns="http://www.w3.org/2000/svg"
          >
            <circle cx="22" cy="22" r="22" fill="#E8FFF2" />
            <circle cx="22" cy="22" r="18" fill="#22C55E" />
            <ellipse
              cx="22"
              cy="22"
              rx="11"
              ry="7.5"
              fill="white"
              opacity="0.25"
            />
            <ellipse
              cx="22"
              cy="22"
              rx="11"
              ry="7.5"
              stroke="white"
              stroke-width="1.8"
            />
            <circle cx="22" cy="22" r="4.5" fill="white" />
            <circle cx="20.5" cy="20.5" r="1.5" fill="#22C55E" />
          </svg>
        </div>

        <div class="notice-text-lines">
          <div class="notice-line">
            Vẫn ủng hộ <span class="notice-green"></span> được cho
          </div>
          <div class="notice-line notice-line-main notice-dgreen">
            kênh YouTube chính chủ
          </div>
          <div class="notice-line notice-muted">
            thông qua link gắn dưới video bài học
          </div>
        </div>
      </div>

      <button @click="openSystemInfoModal" class="notice-view-more-btn">
        Xem thêm
      </button>
    </div>
  </section>
</template>

<script setup>
const openSystemInfoModal = () => {
  if (typeof window !== 'undefined') {
    // Xóa flag dismissal để cho phép modal hiển thị lại
    localStorage.removeItem('systemInfoModalDismissed_v2');
    // Emit event để MasterLayout biết mở modal
    window.dispatchEvent(new CustomEvent('systemInfoModal:open'));
  }
};
</script>

<style scoped>
.notice-shell {
  margin: 12px auto 0;
  max-width: 80rem;
  font-family: 'Baloo 2', 'Nunito', sans-serif;
}

.notice-footer {
  display: flex;
  justify-content: center;
  margin-top: 12px;
}

.notice-view-more-btn {
  position: absolute;
  top: 50%;
  right: 16px;
  transform: translateY(-50%);
  padding: 4px 12px;
  font-size: 12px;
  font-weight: 600;
  color: #2563eb;
  background: transparent;
  border: 1.5px solid #2563eb;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.2s ease;
  white-space: nowrap;
  flex-shrink: 0;
}

.notice-view-more-btn:hover {
  background: #eff6ff;
  border-color: #1d4ed8;
  color: #1d4ed8;
}

.notice-view-more-btn:active {
  transform: scale(0.95);
}

.notice-banner {
  width: 100%;
  background: linear-gradient(90deg, #fff0f8 0%, #fff8f0 50%, #f0fff8 100%);
  border: 1.5px solid #ffb3d1;
  border-radius: 16px;
  display: flex;
  align-items: stretch;
  overflow: hidden;
  position: relative;
}

.notice-banner::after {
  content: '*';
  position: absolute;
  right: 14px;
  top: 8px;
  font-size: 16px;
  color: #f59e0b;
  pointer-events: none;
  line-height: 1;
}

.notice-block {
  flex: 1;
  display: flex;
  align-items: center;
  gap: 12px;
  padding: 14px 18px;
  position: relative;
  min-width: 0;
}

.notice-block:not(:last-child)::after {
  content: '';
  position: absolute;
  right: 0;
  top: 10px;
  bottom: 10px;
  width: 1.5px;
  background: repeating-linear-gradient(
    to bottom,
    #ffcce3 0,
    #ffcce3 4px,
    transparent 4px,
    transparent 7px
  );
}

.notice-icon-wrap {
  width: 44px;
  height: 44px;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-shrink: 0;
}

.notice-icon-wrap svg {
  width: 44px;
  height: 44px;
}

.notice-block-1 .notice-icon-wrap {
  background: #ffe4f2;
}

.notice-block-2 .notice-icon-wrap {
  background: #ffe8e8;
}

.notice-block-3 .notice-icon-wrap {
  background: #e8fff2;
}

.notice-text-lines {
  display: flex;
  flex-direction: column;
  gap: 2px;
  line-height: 1.35;
  min-width: 0;
}

.notice-line {
  font-size: 14px;
  color: #555;
  font-weight: 500;
  white-space: nowrap;
}

.notice-line-main {
  font-size: 16px;
  font-weight: 800;
}

.notice-pink,
.notice-rose {
  color: #c2185b;
  font-weight: 800;
}

.notice-blue {
  color: #2563eb;
  font-weight: 700;
}

.notice-green {
  color: #22c55e;
  font-weight: 800;
}

.notice-dgreen {
  color: #15803d;
  font-weight: 800;
}

.notice-muted {
  color: #888;
  font-weight: 500;
}

.notice-link {
  color: #c2185b;
  font-weight: 800;
  text-decoration: none;
}

.notice-star {
  position: absolute;
  pointer-events: none;
  font-size: 11px;
  color: #f59e0b;
}

.notice-block-1 .notice-star {
  top: 5px;
  right: 8px;
}

.notice-block-2 .notice-star {
  bottom: 5px;
  right: 8px;
}

@media (max-width: 1024px) {
  .notice-banner {
    flex-wrap: wrap;
  }

  .notice-view-more-btn {
    position: relative;
    top: auto;
    right: auto;
    transform: none;
    order: 4;
    width: 100%;
    border: none;
    border-top: 1.5px dashed #ffcce3;
    border-radius: 0;
    padding: 10px 20px;
    background: transparent;
  }
}

@media (max-width: 900px) {
  .notice-banner {
    border-radius: 14px;
  }

  .notice-block {
    gap: 8px;
    padding: 12px;
  }

  .notice-icon-wrap,
  .notice-icon-wrap svg {
    width: 36px;
    height: 36px;
  }

  .notice-line {
    font-size: 12px;
  }

  .notice-line-main {
    font-size: 13px;
  }
}

@media (max-width: 600px) {
  .notice-banner {
    flex-direction: column;
    border-radius: 20px;
    background: linear-gradient(180deg, #fff0f8 0%, #fff8f0 50%, #f0fff8 100%);
  }

  .notice-banner::after {
    top: 12px;
    right: 16px;
  }

  .notice-block:not(:last-child)::after {
    top: auto;
    bottom: 0;
    left: 16px;
    right: 16px;
    width: auto;
    height: 1.5px;
    background: repeating-linear-gradient(
      to right,
      #ffcce3 0,
      #ffcce3 4px,
      transparent 4px,
      transparent 7px
    );
  }

  .notice-block {
    padding: 16px 20px;
    gap: 14px;
    align-items: flex-start;
  }

  .notice-icon-wrap,
  .notice-icon-wrap svg {
    width: 48px;
    height: 48px;
    margin-top: 2px;
  }

  .notice-text-lines {
    gap: 3px;
  }

  .notice-line {
    font-size: 14px;
    white-space: normal;
  }

  .notice-line-main {
    font-size: 16px;
  }

  .notice-star {
    display: none;
  }

  .notice-block-3 {
    padding-bottom: 0;
  }

  .notice-view-more-btn {
    position: relative !important;
    top: auto !important;
    right: auto !important;
    transform: none !important;
    width: 100%;
    order: 4;
    border: none;
    border-top: 1.5px dashed #ffcce3;
    border-radius: 0;
    padding: 12px 20px;
    font-size: 12px;
    background: transparent;
  }
}

@media (max-width: 380px) {
  .notice-line {
    font-size: 13px;
  }

  .notice-line-main {
    font-size: 15px;
  }

  .notice-icon-wrap,
  .notice-icon-wrap svg {
    width: 40px;
    height: 40px;
  }

  .notice-view-more-btn {
    font-size: 11px;
    padding: 10px 20px;
  }
}
</style>
