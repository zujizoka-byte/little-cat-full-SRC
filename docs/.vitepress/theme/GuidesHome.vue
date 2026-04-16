<script setup>
import { withBase } from 'vitepress'

const guides = [
  {
    title: 'Giới thiệu chung',
    description: 'Tổng quan nền tảng Little Cat, lộ trình học và cách tận dụng các tính năng để học hiệu quả hơn.',
    link: '/general-introduction',
    badge: 'Nên đọc trước',
    badgeType: 'tip',
  },
  {
    title: 'Hướng dẫn Đăng ký / Đăng nhập',
    description: 'Các bước tạo tài khoản, đăng nhập và xử lý các lỗi thường gặp khi truy cập hệ thống.',
    link: '/register-login',
    badge: null,
  },
  {
    title: 'Hướng dẫn đổi mật khẩu',
    description: 'Cập nhật mật khẩu an toàn, xử lý trường hợp quên mật khẩu và các lưu ý bảo mật.',
    link: '/change-password',
    badge: null,
  },
  {
    title: 'Hướng dẫn luyện nghe',
    description: 'Phương pháp luyện nghe theo từng cấp độ, cách dùng phụ đề và mẹo tăng khả năng bắt từ.',
    link: '/listening-practice',
    badge: 'Phổ biến',
    badgeType: 'warning',
  },
  {
    title: 'Hướng dẫn luyện đọc',
    description: 'Cách luyện đọc hiểu, mở rộng từ vựng và nâng tốc độ đọc mà vẫn giữ độ chính xác.',
    link: '/reading-practice',
    badge: null,
  },
  {
    title: 'Hướng dẫn lồng tiếng',
    description: 'Sử dụng tính năng voice acting để luyện phát âm, ngữ điệu và phản xạ nói tiếng Anh.',
    link: '/voice-acting-guide',
    badge: null,
  },
  {
    title: 'Hướng dẫn đọc sách',
    description: 'Quy trình đọc sách tiếng Anh theo cấp độ, ghi chú thông minh và ôn lại hiệu quả.',
    link: '/book-reading-guide',
    badge: null,
  },
  {
    title: 'Hướng dẫn học qua game',
    description: 'Tận dụng game để học từ vựng, ngữ pháp và duy trì động lực học mỗi ngày.',
    link: '/learning-through-games',
    badge: null,
  },
]
</script>

<template>
  <div class="guides-home">
    <div class="hero">
      <h1>📚 Hướng Dẫn Sử Dụng</h1>
      <p>Hướng dẫn học và sử dụng nền tảng Little Cat</p>
    </div>

    <div class="guide-grid">
      <a
        v-for="guide in guides"
        :key="guide.link"
        :href="withBase(guide.link)"
        class="guide-card"
      >
        <div class="card-header">
          <h3>{{ guide.title }}</h3>
          <span v-if="guide.badge" :class="['badge', `badge-${guide.badgeType}`]">
            {{ guide.badge }}
          </span>
        </div>
        <p>{{ guide.description }}</p>
        <span class="read-link">Đọc ngay →</span>
      </a>
    </div>
  </div>
</template>

<style scoped>
.guides-home {
  max-width: 900px;
  margin: 0 auto;
  padding: 48px 24px 80px;
}

.hero {
  text-align: center;
  margin-bottom: 56px;
}

.hero h1 {
  font-size: 2.6rem;
  font-weight: 700;
  line-height: 1.4;
  padding-bottom: 4px;
  margin-bottom: 12px;
  background: linear-gradient(135deg, var(--vp-c-brand-1), var(--vp-c-brand-2, #a78bfa));
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
  background-clip: text;
}

.hero p {
  font-size: 1.2rem;
  color: var(--vp-c-text-2);
}

.guide-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
  gap: 16px;
}

.guide-card {
  display: flex;
  flex-direction: column;
  padding: 20px 24px;
  border: 1px solid var(--vp-c-divider);
  border-radius: 12px;
  background: var(--vp-c-bg-soft);
  text-decoration: none;
  transition: border-color 0.2s, box-shadow 0.2s, transform 0.15s;
  cursor: pointer;
}

.guide-card:hover {
  border-color: var(--vp-c-brand-1);
  box-shadow: 0 4px 16px rgba(0,0,0,0.08);
  transform: translateY(-2px);
}

.card-header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 8px;
  margin-bottom: 8px;
}

.card-header h3 {
  font-size: 1.08rem;
  font-weight: 600;
  color: var(--vp-c-text-1);
  margin: 0;
  line-height: 1.4;
}

.guide-card p {
  font-size: 0.95rem;
  color: var(--vp-c-text-2);
  line-height: 1.6;
  flex: 1;
  margin: 0 0 16px 0;
}

.read-link {
  font-size: 0.95rem;
  font-weight: 500;
  color: var(--vp-c-brand-1);
  margin-top: auto;
}

.guide-card:hover .read-link {
  text-decoration: underline;
}

.badge {
  flex-shrink: 0;
  font-size: 0.7rem;
  font-weight: 600;
  padding: 2px 8px;
  border-radius: 99px;
  white-space: nowrap;
}

.badge-tip {
  background: var(--vp-badge-tip-bg, #dbeafe);
  color: var(--vp-badge-tip-text, #1d4ed8);
}

.badge-warning {
  background: var(--vp-badge-warning-bg, #fef3c7);
  color: var(--vp-badge-warning-text, #92400e);
}
</style>
