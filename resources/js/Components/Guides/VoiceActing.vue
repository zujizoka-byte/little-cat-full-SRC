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
            <rect
              x="8"
              y="10"
              width="28"
              height="18"
              rx="2"
              fill="white"
              stroke="white"
              stroke-width="1.5"
            />
            <rect x="10" y="12" width="24" height="14" fill="#FF4D8F" />
            <path d="M14 28h16v1.5H14z" fill="white" />
            <circle cx="22" cy="32" r="1.5" fill="white" />
          </svg>
        </div>

        <div class="notice-text-lines">
          <div class="notice-line">Hướng dẫn lồng tiếng trên máy tính</div>
          <div class="notice-line">
            <a
              href="https://www.facebook.com/reel/1004888291991765"
              target="_blank"
              rel="noopener noreferrer"
              class="notice-blue"
              >Xem ngay</a
            >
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
            <rect
              x="9"
              y="8"
              width="26"
              height="20"
              rx="1.5"
              fill="white"
              stroke="white"
              stroke-width="1.5"
            />
            <rect x="11" y="10" width="22" height="16" fill="#FF0000" />
            <circle cx="22" cy="32" r="1.5" fill="white" />
          </svg>
        </div>

        <div class="notice-text-lines">
          <div class="notice-line">
            Hướng dẫn lồng tiếng trên ipad (máy tính bảng)
          </div>
          <div class="notice-line">
            <a
              href="https://www.facebook.com/share/v/18kr47FbDR/"
              target="_blank"
              rel="noopener noreferrer"
              class="notice-blue"
              >Xem ngay</a
            >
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
            <rect
              x="12"
              y="7"
              width="20"
              height="28"
              rx="2"
              fill="white"
              stroke="white"
              stroke-width="1.5"
            />
            <rect x="14" y="9" width="16" height="22" fill="#22C55E" />
            <circle cx="22" cy="34" r="1.2" fill="white" />
          </svg>
        </div>

        <div class="notice-text-lines">
          <div class="notice-line">Hướng dẫn lồng tiếng trên điện thoại</div>
          <div class="notice-line">
            <a
              href="https://www.facebook.com/reel/26396345293400909"
              target="_blank"
              rel="noopener noreferrer"
              class="notice-blue"
              >Xem ngay</a
            >
          </div>
        </div>
      </div>
    </div>
  </section>
</template>

<style scoped>
.notice-shell {
  margin: 0 auto;
  max-width: 80rem;
  font-family: 'Baloo 2', 'Nunito', sans-serif;
  margin-bottom: 10px;
}

.notice-banner {
  width: 100%;
  background: linear-gradient(90deg, #eff6ff 0%, #fff7ed 50%, #ecfeff 100%);
  border: 1.5px solid #93c5fd;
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
  color: #0ea5e9;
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
    #bfdbfe 0,
    #bfdbfe 4px,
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
  font-size: 16px;
  color: #334155;
  font-weight: 500;
  white-space: normal;
  word-wrap: break-word;
  overflow-wrap: break-word;
}

.notice-line-main {
  font-size: 18px;
  font-weight: 800;
  color: #0f172a;
}

.notice-pink,
.notice-rose {
  color: #c2185b;
  font-weight: 800;
}

.notice-blue {
  color: #1d4ed8;
  font-weight: 700;
  text-decoration: underline;
  cursor: pointer;
  transition: color 0.2s ease;
}

.notice-blue:hover {
  color: #1e40af;
}

a.notice-blue {
  text-decoration: underline;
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
  color: #64748b;
  font-weight: 500;
}

.notice-link {
  color: #0f4c81;
  font-weight: 800;
  text-decoration: none;
}

.notice-star {
  position: absolute;
  pointer-events: none;
  font-size: 11px;
  color: #0ea5e9;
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
}

@media (max-width: 1000px) and (min-width: 768px) {
  .notice-block {
    flex-wrap: nowrap;
    gap: 10px;
    padding: 12px 14px;
  }

  .notice-icon-wrap,
  .notice-icon-wrap svg {
    width: 40px;
    height: 40px;
  }

  .notice-line {
    font-size: 13px;
  }
}

@media (max-width: 900px) {
  .notice-banner {
    border-radius: 14px;
  }

  .notice-block {
    gap: 10px;
    padding: 14px 16px;
    flex-wrap: nowrap;
  }

  .notice-icon-wrap,
  .notice-icon-wrap svg {
    width: 36px;
    height: 36px;
  }

  .notice-line {
    font-size: 14px;
  }

  .notice-line-main {
    font-size: 15px;
  }
}

@media (max-width: 600px) {
  .notice-banner {
    flex-direction: column;
    border-radius: 20px;
    background: linear-gradient(180deg, #eff6ff 0%, #fff7ed 50%, #ecfeff 100%);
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
      #bfdbfe 0,
      #bfdbfe 4px,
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
    gap: 6px;
    flex: 1;
    min-width: 0;
  }

  .notice-line {
    font-size: 15px;
    white-space: normal;
    line-height: 1.5;
  }

  .notice-line a {
    display: inline-block;
    word-wrap: break-word;
    overflow-wrap: break-word;
  }

  .notice-line-main {
    font-size: 18px;
  }

  .notice-star {
    display: none;
  }

  .notice-block-3 {
    padding-bottom: 0;
  }
}

@media (max-width: 380px) {
  .notice-line {
    font-size: 15px;
  }

  .notice-line-main {
    font-size: 17px;
  }

  .notice-icon-wrap,
  .notice-icon-wrap svg {
    width: 40px;
    height: 40px;
  }
}
</style>
