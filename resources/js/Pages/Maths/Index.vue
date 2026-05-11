<template>
  <SeoHead
    title="Math Kids! — Luyện Toán Vui Cho Bé"
    description="Học cộng trừ với hình ảnh sinh động, 6 dạng bài phong phú, 9 cấp độ tiến bộ từ số 1–6 đến 1–100. Bé vừa học toán vừa học tiếng anh với trải nghiệm như chơi game"
  />

  <!-- ===== NAVBAR ===== -->
  <nav class="navbar">
    <div class="nav-logo">
      <a
        :href="route('home.page')"
        class="nav-logo-link"
        aria-label="Go to homepage"
      >
        <img
          class="nav-logo-img"
          :src="logoImage"
          alt="Little Cat"
          width="220"
          height="44"
          decoding="async"
        />
      </a>
    </div>
    <ul class="nav-links">
      <li><a href="#qtypes">Dạng bài</a></li>
      <li><a href="#levels">Cấp độ</a></li>
      <li><a href="#features">Tính năng</a></li>
      <li><a href="#pricing" style="color: var(--pink)">💰 Bảng giá</a></li>
    </ul>
    <!-- User authenticated: show CTA + user profile -->
    <div v-if="isUserAuthenticated" class="nav-right">
      <a
        class="nav-cta"
        :class="{ 'nav-cta-hide-mobile': !props.isAccessGame }"
        :href="primaryCtaHref"
        >{{ primaryCtaLabel }}</a
      >
      <div class="nav-user-dropdown-wrap">
        <button class="nav-user-btn" @click.stop="toggleProfileDropdown">
          <span class="nav-user-name">{{ authUser.name }}</span>
          <div class="nav-user-avatar-wrap">
            <img
              :src="userAvatar"
              :alt="authUser.name"
              class="nav-user-avatar"
            />
          </div>
        </button>
        <div v-if="showProfileDropdown" class="nav-dropdown">
          <a href="/profile" class="nav-dropdown-item">
            <svg
              class="nav-dropdown-icon"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
              />
            </svg>
            Thông tin cá nhân
          </a>
          <a :href="route('password.setting.show')" class="nav-dropdown-item">
            <svg
              class="nav-dropdown-icon"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M10.325 4.317a1 1 0 011.35-.936l.674.27a1 1 0 00.866 0l.674-.27a1 1 0 011.35.936l.04.731a1 1 0 00.538.84l.622.36a1 1 0 01.365 1.366l-.366.634a1 1 0 000 .866l.366.634a1 1 0 01-.365 1.366l-.622.36a1 1 0 00-.538.84l-.04.731a1 1 0 01-1.35.936l-.674-.27a1 1 0 00-.866 0l-.674.27a1 1 0 01-1.35-.936l-.04-.731a1 1 0 00-.538-.84l-.622-.36a1 1 0 01-.365-1.366l.366-.634a1 1 0 000-.866l-.366-.634a1 1 0 01.365-1.366l.622-.36a1 1 0 00.538-.84l.04-.731z"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 9a3 3 0 100 6 3 3 0 000-6z"
              />
            </svg>
            Đổi mật khẩu
          </a>
          <hr class="nav-dropdown-divider" />
          <a
            href="#"
            @click.prevent="logout"
            class="nav-dropdown-item nav-dropdown-logout"
          >
            <svg
              class="nav-dropdown-icon"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M17 16l4-4m0 0l-4-4m4 4H7"
              />
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M3 5h8a2 2 0 012 2v2m0 6v2a2 2 0 01-2 2H3"
              />
            </svg>
            Đăng xuất
          </a>
        </div>
      </div>
    </div>
    <!-- Guest: show login button -->
    <a v-else class="nav-cta" :href="route('login')">Đăng nhập</a>
  </nav>

  <!-- ===== HERO ===== -->
  <section class="hero" id="home">
    <div class="hero-blob hb1" />
    <div class="hero-blob hb2" />
    <div class="hero-blob hb3" />
    <div class="hero-blob hb4" />

    <div class="sparkle" style="top: 18%; left: 8%; animation-delay: 0.4s">
      ✦
    </div>
    <div class="sparkle" style="top: 30%; right: 12%; animation-delay: 1s">
      ✦
    </div>
    <div class="sparkle" style="bottom: 22%; left: 14%; animation-delay: 0.7s">
      ✦
    </div>
    <div class="sparkle" style="bottom: 30%; right: 8%; animation-delay: 1.4s">
      ✦
    </div>
    <div
      class="sparkle"
      style="top: 55%; left: 47%; animation-delay: 0.2s; font-size: 13px"
    >
      ✦
    </div>

    <HeroInner
      :register-href="primaryCtaHref"
      :register-label="primaryCtaLabel"
    />
  </section>

  <!-- ===== QUESTION TYPES ===== -->
  <section class="qtypes-section reveal" id="qtypes">
    <div class="section-inner">
      <div class="qtypes-header">
        <div class="section-eyebrow ey-pink">🎯 Dạng Câu Hỏi</div>
        <h2 class="section-title">6 Dạng Bài Phong Phú</h2>
        <p class="section-sub">
          Phù hợp để học và luyện toán cho các bé từ 3 đến 8 tuổi chuẩn bị hành
          trang vững chắc khi vào lớp 1
        </p>
      </div>

      <div class="cat-tabs">
        <div class="cat-tab no-hidden active">✅ Không Ẩn Số</div>
        <div class="cat-tab has-hidden">🔍 Có Ẩn Số</div>
      </div>

      <div class="qtype-grid">
        <div class="qtype-card qt1 reveal">
          <div class="qtype-badge qb1">➕ Cộng — Không ẩn số</div>
          <div class="qtype-name">Tìm Tổng</div>
          <div class="qtype-formula">A + B = ?</div>
          <div class="mh">
            <div class="mhb">🎈🎈</div>
            <span class="mhop">+</span>
            <div class="mhb b">🎈🎈🎈</div>
            <span class="mheq">=</span>
            <div class="mhb g">🎈🎈🎈🎈🎈</div>
          </div>
          <div class="me">
            <span class="mn">2</span><span class="mop2">+</span>
            <span class="mn g">3</span><span class="meq2">=</span>
            <div class="mblank">?</div>
          </div>
        </div>

        <div class="qtype-card qt2 reveal" style="transition-delay: 0.08s">
          <div class="qtype-badge qb2">➖ Trừ — Không ẩn số</div>
          <div class="qtype-name">Tìm Hiệu</div>
          <div class="qtype-formula">A − B = ?</div>
          <div class="mh">
            <div class="mhb">🌈🌈🌈</div>
            <span class="mhop" style="color: #ff4d9e">−</span>
            <div class="mhb b">🌈</div>
            <span class="mheq">=</span>
            <div class="mhb g">🌈🌈</div>
          </div>
          <div class="me">
            <span class="mn">3</span
            ><span class="mop2" style="color: #ff4d9e">−</span>
            <span class="mn g">1</span><span class="meq2">=</span>
            <div class="mblank">?</div>
          </div>
        </div>

        <div class="qtype-card qt3 reveal" style="transition-delay: 0.16s">
          <div class="qtype-badge qb3">🔢 Cộng — Có ẩn số</div>
          <div class="qtype-name">Ẩn Số Hạng Đầu</div>
          <div class="qtype-formula">? + B = C</div>
          <div class="mh">
            <div class="mhb p">🍭</div>
            <span class="mhop">+</span>
            <div class="mhb b">🍭🍭🍭</div>
            <span class="mheq">=</span>
            <div class="mhb g">🍭🍭🍭🍭</div>
          </div>
          <div class="me">
            <div class="mblank">?</div>
            <span class="mop2">+</span> <span class="mn g">3</span
            ><span class="meq2">=</span>
            <span class="mn">4</span>
          </div>
        </div>

        <div class="qtype-card qt4 reveal" style="transition-delay: 0.24s">
          <div class="qtype-badge qb4">🔢 Cộng — Có ẩn số</div>
          <div class="qtype-name">Ẩn Số Hạng Sau</div>
          <div class="qtype-formula">A + ? = C</div>
          <div class="mh">
            <div class="mhb">🍦🍦🍦🍦🍦</div>
            <span class="mhop">+</span>
            <div class="mhb p">🍦</div>
            <span class="mheq">=</span>
            <div class="mhb g">🍦🍦🍦🍦🍦🍦</div>
          </div>
          <div class="me">
            <span class="mn">5</span><span class="mop2">+</span>
            <div class="mblank">?</div>
            <span class="meq2">=</span>
            <span class="mn">6</span>
          </div>
        </div>

        <div class="qtype-card qt5 reveal" style="transition-delay: 0.32s">
          <div class="qtype-badge qb5">🔢 Trừ — Có ẩn số</div>
          <div class="qtype-name">Ẩn Số Bị Trừ</div>
          <div class="qtype-formula">? − B = C</div>
          <div class="mh">
            <div class="mhb" style="background: #fff5f0">
              ⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐⭐
            </div>
            <span class="mhop" style="color: #ff4d9e">−</span>
            <div class="mhb b">⭐⭐⭐⭐⭐⭐</div>
            <span class="mheq">=</span>
            <div class="mhb g">⭐⭐⭐⭐⭐⭐</div>
          </div>
          <div class="me">
            <div class="mblank">?</div>
            <span class="mop2" style="color: #ff4d9e">−</span>
            <span class="mn g">6</span><span class="meq2">=</span>
            <span class="mn">6</span>
          </div>
        </div>

        <div class="qtype-card qt6 reveal" style="transition-delay: 0.4s">
          <div class="qtype-badge qb6">🔢 Trừ — Có ẩn số</div>
          <div class="qtype-name">Ẩn Số Trừ Giữa</div>
          <div class="qtype-formula">A − ? = C</div>
          <div class="mh">
            <div class="mhb" style="background: #fff5f0">
              🐶🐶🐶🐶🐶🐶🐶🐶🐶🐶
            </div>
            <span class="mhop" style="color: #ff4d9e">−</span>
            <div class="mhb p">🐶🐶🐶🐶</div>
            <span class="mheq">=</span>
            <div class="mhb g">🐶🐶🐶🐶🐶🐶</div>
          </div>
          <div class="me">
            <span class="mn">10</span
            ><span class="mop2" style="color: #ff4d9e">−</span>
            <div class="mblank">?</div>
            <span class="meq2">=</span>
            <span class="mn">6</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== LEVELS ===== -->
  <section class="levels-section reveal" id="levels">
    <div class="section-inner">
      <div class="section-eyebrow ey-blue">🐱 9 Cấp Độ</div>
      <h2 class="section-title">Tăng Dần Theo Bé</h2>
      <p class="section-sub">
        Từ số nhỏ 1–6 cho bé mới bắt đầu, đến số lớn 1–100 cho bé tư duy nâng
        cao.
      </p>

      <div class="levels-wrap">
        <div class="levels-grid">
          <div class="lv-card lvc1 reveal">
            <span class="lv-icon">🌱</span><span class="lv-num">Lv. 1</span
            ><span class="lv-range">0 – 6</span>
            <span class="lv-desc">Không ẩn số</span>
          </div>
          <div class="lv-card lvc2 reveal" style="transition-delay: 0.06s">
            <span class="lv-icon">🌿</span><span class="lv-num">Lv. 2</span
            ><span class="lv-range">0 – 6</span>
            <span class="lv-desc">Có ẩn số</span>
          </div>
          <div class="lv-card lvc3 reveal" style="transition-delay: 0.12s">
            <span class="lv-icon">🌳</span><span class="lv-num">Lv. 3</span
            ><span class="lv-range">6 – 10</span>
            <span class="lv-desc">Không ẩn số</span>
          </div>
          <div class="lv-card lvc4 reveal" style="transition-delay: 0.18s">
            <span class="lv-icon">🚀</span><span class="lv-num">Lv. 4</span
            ><span class="lv-range">6 – 10</span>
            <span class="lv-desc">Có ẩn số</span>
          </div>
          <div class="lv-card lvc5 reveal" style="transition-delay: 0.24s">
            <span class="lv-icon">⚡</span><span class="lv-num">Lv. 5</span
            ><span class="lv-range">10 – 20</span>
            <span class="lv-desc">Không ẩn số</span>
          </div>
          <div class="lv-card lvc6 reveal" style="transition-delay: 0.3s">
            <span class="lv-icon">🌟</span><span class="lv-num">Lv. 6</span
            ><span class="lv-range">10 – 20</span>
            <span class="lv-desc">Có ẩn số</span>
          </div>
          <div class="lv-card lvc7 reveal" style="transition-delay: 0.36s">
            <span class="lv-icon">🔥</span><span class="lv-num">Lv. 7</span
            ><span class="lv-range">20 – 100</span>
            <span class="lv-desc">Không ẩn số, không có nhớ</span>
          </div>
          <div class="lv-card lvc8 reveal" style="transition-delay: 0.42s">
            <span class="lv-icon">💎</span><span class="lv-num">Lv. 8</span
            ><span class="lv-range">20 – 100</span>
            <span class="lv-desc">Có ẩn số, không có nhớ</span>
          </div>
          <div class="lv-card lvc9 reveal" style="transition-delay: 0.48s">
            <span class="lv-icon">👑</span><span class="lv-num">Lv. 9</span
            ><span class="lv-range">20 – 100</span>
            <span class="lv-desc">Có ẩn số, có nhớ hàng chục</span>
          </div>
        </div>

        <div class="levels-right reveal">
          <h3>📊 3 Nhóm Phạm Vi Số</h3>
          <div class="range-group">
            <div class="rg-label">NHÓM 1 · CẤP ĐỘ 1–3 · PHẠM VI 0 → 6</div>
            <div class="rg-bar">
              <div class="rg-fill rf1" data-width="33%"></div>
            </div>
            <div class="rg-desc">
              🌱 Phù hợp bé mới bắt đầu học toán — số nhỏ, dễ đếm bằng ngón tay
            </div>
          </div>
          <div class="range-group">
            <div class="rg-label">NHÓM 2 · CẤP ĐỘ 4–6 · PHẠM VI 0 → 20</div>
            <div class="rg-bar">
              <div class="rg-fill rf2" data-width="66%"></div>
            </div>
            <div class="rg-desc">
              🚀 Phạm vi mở rộng — bé học cộng trừ trong phạm vi 20
            </div>
          </div>
          <div class="range-group">
            <div class="rg-label">NHÓM 3 · CẤP ĐỘ 7–9 · PHẠM VI 20 → 100</div>
            <div class="rg-bar">
              <div class="rg-fill rf3" data-width="100%"></div>
            </div>
            <div class="rg-desc">
              🔥 Thử thách cao — tư duy thuần túy, tắt gợi ý hình ảnh
            </div>
          </div>

          <div
            style="
              margin-top: 28px;
              background: linear-gradient(135deg, #2244ee, #9933ff);
              border-radius: 16px;
              padding: 18px 22px;
              color: white;
            "
          >
            <div
              style="
                font-family: 'Nunito', sans-serif;
                font-weight: 900;
                font-size: 16px;
                margin-bottom: 10px;
              "
            >
              💡 Mẹo chọn cấp độ
            </div>
            <div
              style="
                font-size: 14px;
                line-height: 1.7;
                color: rgba(255, 255, 255, 0.8);
                font-weight: 600;
              "
            >
              Bắt đầu từ Lv.1 với gợi ý hình ảnh BẬT. Khi bé quen rồi, tắt gợi ý
              để tăng thử thách tư duy!
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== FEATURES ===== -->
  <section class="features-section reveal" id="features">
    <div class="section-inner">
      <div style="text-align: center; margin-bottom: 0">
        <div
          class="section-eyebrow ey-green"
          style="display: inline-flex; margin-bottom: 16px"
        >
          ✨ Tính Năng
        </div>
        <h2 class="section-title">Tại Sao Bé Thích Math Kids?</h2>
        <p
          class="section-sub"
          style="margin: 0 auto; color: rgba(255, 255, 255, 0.65)"
        >
          Thiết kế dành riêng cho trẻ em với trải nghiệm vui, an toàn và hiệu
          quả.
        </p>
      </div>
      <div class="features-grid" style="margin-top: 56px">
        <div class="feat-card reveal">
          <div class="feat-icon-wrap fi1">🖼️</div>
          <div class="feat-title">Gợi Ý Hình Ảnh</div>
          <div class="feat-desc">
            Sử dụng hình ảnh để giúp các bạn mới làm quen với các con số dễ dàng
            hiểu và làm bài hơn!
          </div>
        </div>
        <div class="feat-card reveal" style="transition-delay: 0.1s">
          <div class="feat-icon-wrap fi2">⭐</div>
          <div class="feat-title">Chấm điểm tự động</div>
          <div class="feat-desc">
            Hệ thống chấm điểm tự động giúp ba mẹ kiểm tra lại bài của con một
            cách dễ ràng!
          </div>
        </div>
        <div class="feat-card reveal" style="transition-delay: 0.2s">
          <div class="feat-icon-wrap fi3">🔊</div>
          <div class="feat-title">Kết hợp học tiếng anh</div>
          <div class="feat-desc">
            Chương trình sẽ đọc câu hỏi và đọc số khi chọn giúp con học tiếng
            anh một cách tự nhiên
          </div>
        </div>
        <div class="feat-card reveal" style="transition-delay: 0.3s">
          <div class="feat-icon-wrap fi4">📈</div>
          <div class="feat-title">Lịch sử làm bài rõ ràng</div>
          <div class="feat-desc">
            Sẽ có thông tin kết quả sau mỗi lần làm bài theo từng level.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== STATS ===== -->
  <section class="stats-section reveal" id="stats">
    <div class="section-inner" style="text-align: center">
      <div
        class="section-eyebrow ey-pink"
        style="display: inline-flex; margin-bottom: 16px"
      >
        📊 Con Số Nói Lên Tất Cả
      </div>
      <h2 class="section-title">Cấu trúc của chương trình</h2>
      <div class="stats-grid">
        <div class="stat-card reveal">
          <div class="stat-num">9</div>
          <div class="stat-label">Cấp độ từ dễ đến khó</div>
        </div>
        <div class="stat-card reveal" style="transition-delay: 0.1s">
          <div class="stat-num">6</div>
          <div class="stat-label">Dạng câu hỏi phong phú</div>
        </div>
        <div class="stat-card reveal" style="transition-delay: 0.2s">
          <div class="stat-num">15</div>
          <div class="stat-label">Câu hỏi mỗi lượt chơi</div>
        </div>
        <div class="stat-card reveal" style="transition-delay: 0.3s">
          <div class="stat-num">100</div>
          <div class="stat-label">Phạm vi số cao nhất</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ===== PRICING (lifetime section from HTML) ===== -->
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
        <!-- ─── GÓI 6 THÁNG ─── -->
        <div class="lt-col-card lt-card reveal">
          <div class="lt-col-top">
            <div class="lt-plan-badge-sm">📅 6 THÁNG</div>
            <div class="lt-plan-name">Gói 6 Tháng</div>
            <div class="lt-plan-tagline">Phù hợp để thử nghiệm</div>
            <div class="lt-col-price-block">
              <div class="lt-price-row lt-price-center">
                <span class="lt-currency">đ</span>
                <span class="lt-amount lt-amount-col">{{ price6MoVnd }}</span>
              </div>
              <div class="lt-lifetime-badge">📅 Hết hạn sau 6 tháng</div>
            </div>
          </div>
          <div class="lt-card-body lt-col-body">
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Toàn bộ Lv.1 – Lv.9</strong
                ><span>Từ phạm vi 1–6 đến 1–100</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Không giới hạn số lần làm bài</strong
                ><span>Luyện bao nhiêu tùy thích</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Cả 6 dạng bài (có & không ẩn số)</strong
                ><span>A+B=? · A−B=? · ?+B=C · A+?=C · ?−B=C · A−?=C</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check orange">✓</div>
              <div class="lt-feat-text">
                <strong>Hỗ trợ ưu tiên 24/7</strong
                ><span>Phản hồi nhanh qua chat & zalo</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check blue">✓</div>
              <div class="lt-feat-text">
                <strong>Nhận dạng bài mới khi cập nhật</strong
                ><span>Dạng bài mới ra — bé được học ngay, miễn phí</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Báo cáo tiến độ học của bé</strong
                ><span>Phụ huynh theo dõi dễ dàng</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check purple">✓</div>
              <div class="lt-feat-text">
                <strong>Đánh dấu học xong theo level</strong
                ><span>Bé biết mình đã chinh phục level nào</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Xem lịch sử làm bài</strong
                ><span>Ôn lại kết quả từng buổi học</span>
              </div>
            </div>
          </div>
          <div class="lt-card-cta">
            <a
              v-if="props.isAccessGame"
              :href="route('maths.show', props.game.slug)"
              class="lt-buy-btn"
              >Vào học ngay</a
            >
            <button
              v-else
              type="button"
              class="lt-buy-btn"
              @click="openPurchaseConfirm('6m')"
            >
              Mua Gói 6 Tháng
            </button>
          </div>
        </div>

        <!-- ─── GÓI 1 NĂM ─── -->
        <div class="lt-col-card lt-card lt-col-featured-card reveal">
          <div class="lt-col-top lt-col-top-featured">
            <div class="lt-plan-badge-sm lt-plan-badge-blue">📅 1 NĂM</div>
            <div class="lt-plan-name">Gói Cả Năm</div>
            <div class="lt-plan-tagline">Tiết kiệm hơn mua 4 lần 6 tháng</div>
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
                <strong>Toàn bộ Lv.1 – Lv.9</strong
                ><span>Từ phạm vi 1–6 đến 1–100</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Không giới hạn số lần làm bài</strong
                ><span>Luyện bao nhiêu tùy thích</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Cả 6 dạng bài (có & không ẩn số)</strong
                ><span>A+B=? · A−B=? · ?+B=C · A+?=C · ?−B=C · A−?=C</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check orange">✓</div>
              <div class="lt-feat-text">
                <strong>Hỗ trợ ưu tiên 24/7</strong
                ><span>Phản hồi nhanh qua chat & zalo</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check blue">✓</div>
              <div class="lt-feat-text">
                <strong>Nhận dạng bài mới khi cập nhật</strong
                ><span>Dạng bài mới ra — bé được học ngay, miễn phí</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Báo cáo tiến độ học của bé</strong
                ><span>Phụ huynh theo dõi dễ dàng</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check purple">✓</div>
              <div class="lt-feat-text">
                <strong>Đánh dấu học xong theo level</strong
                ><span>Bé biết mình đã chinh phục level nào</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Xem lịch sử làm bài</strong
                ><span>Ôn lại kết quả từng buổi học</span>
              </div>
            </div>
          </div>
          <div class="lt-card-cta">
            <a
              v-if="props.isAccessGame"
              :href="route('maths.show', props.game.slug)"
              class="lt-buy-btn lt-buy-blue"
              >Vào học ngay</a
            >
            <button
              v-else
              type="button"
              class="lt-buy-btn lt-buy-blue"
              @click="openPurchaseConfirm('1y')"
            >
              Mua Gói Cả Năm
            </button>
          </div>
        </div>

        <!-- ─── GÓI TRỌN ĐỜI ─── -->
        <div class="lt-col-card lt-card reveal">
          <div class="lt-col-top">
            <div class="lt-plan-badge">+ VĨNH VIỄN · LIFETIME ACCESS</div>
            <div class="lt-plan-name">Gói Trọn Đời</div>
            <div class="lt-plan-tagline">
              Mở khoá toàn bộ — không giới hạn thời gian
            </div>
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
                <strong>Toàn bộ Lv.1 – Lv.9</strong
                ><span>Từ phạm vi 1–6 đến 1–100</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check yellow">✓</div>
              <div class="lt-feat-text">
                <strong>Không giới hạn số lần làm bài</strong
                ><span>Luyện bao nhiêu tùy thích</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Cả 6 dạng bài (có & không ẩn số)</strong
                ><span>A+B=? · A−B=? · ?+B=C · A+?=C · ?−B=C · A−?=C</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check orange">✓</div>
              <div class="lt-feat-text">
                <strong>Hỗ trợ ưu tiên 24/7</strong
                ><span>Phản hồi nhanh qua chat & zalo</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check blue">✓</div>
              <div class="lt-feat-text">
                <strong>Nhận dạng bài mới khi cập nhật</strong
                ><span>Dạng bài mới ra — bé được học ngay, miễn phí</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check pink">✓</div>
              <div class="lt-feat-text">
                <strong>Báo cáo tiến độ học của bé</strong
                ><span>Phụ huynh theo dõi dễ dàng</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check purple">✓</div>
              <div class="lt-feat-text">
                <strong>Đánh dấu học xong theo level</strong
                ><span>Bé biết mình đã chinh phục level nào</span>
              </div>
            </div>
            <div class="lt-feature">
              <div class="lt-feat-check green">✓</div>
              <div class="lt-feat-text">
                <strong>Xem lịch sử làm bài</strong
                ><span>Ôn lại kết quả từng buổi học</span>
              </div>
            </div>
          </div>
          <div class="lt-card-cta">
            <a
              v-if="props.isAccessGame"
              :href="route('maths.show', props.game.slug)"
              class="lt-buy-btn"
              >Vào học ngay</a
            >
            <button
              v-else
              type="button"
              class="lt-buy-btn"
              @click="openPurchaseConfirm('lifetime')"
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

  <!-- ===== CTA ===== -->
  <section class="cta-section reveal" id="cta">
    <div class="cta-blob1" />
    <div class="cta-blob2" />
    <div class="section-inner cta-inner">
      <h2 class="cta-h2">🚀 Bắt Đầu Hành Trình<br />Toán Học Ngay Hôm Nay!</h2>

      <div class="cta-btns">
        <a href="#pricing" class="cta-btn-main">💰 Xem Bảng Giá & Mua Ngay</a>
        <a href="#qtypes" class="cta-btn-ghost">📚 Xem Dạng Bài</a>
      </div>
      <div class="cta-floats">🎈 🌈 ⭐ 🍦 🐱</div>
    </div>
  </section>

  <!-- ===== MOBILE BOTTOM NAV ===== -->
  <nav class="mobile-bottom-nav">
    <a :href="route('home.page')" class="mobile-nav-item">
      <span class="mobile-nav-icon">🏠</span>
      <span class="mobile-nav-label">Home</span>
    </a>
    <a href="#qtypes" class="mobile-nav-item">
      <span class="mobile-nav-icon">🎯</span>
      <span class="mobile-nav-label">Dạng bài</span>
    </a>
    <a href="#levels" class="mobile-nav-item">
      <span class="mobile-nav-icon">🐱</span>
      <span class="mobile-nav-label">Cấp độ</span>
    </a>
    <a href="#features" class="mobile-nav-item">
      <span class="mobile-nav-icon">✨</span>
      <span class="mobile-nav-label">Tính năng</span>
    </a>
    <a href="#pricing" class="mobile-nav-item">
      <span class="mobile-nav-icon">💰</span>
      <span class="mobile-nav-label">Bảng giá</span>
    </a>
  </nav>

  <!-- ===== FOOTER ===== -->
  <footer>
    <p>© 2026 <span>Little Cat</span> — Luyện Toán Vui Cho Bé</p>
  </footer>

  <ShowConfirmPayment
    :open="showConfirmPayment"
    :product-name="confirmProductName"
    :product-detail="confirmProductDetail"
    :price-label="confirmPriceLabel"
    :can-buy="confirmCanBuy"
    :block-message="confirmBlockMessage"
    :block-link-href="confirmBlockLinkHref"
    :block-link-label="confirmBlockLinkLabel"
    @close="closeConfirmPayment"
    @buy="onConfirmBuy"
  />

  <QrPaymentModal
    :open="showPaymentModal"
    :loading="paymentLoading"
    :error="paymentError"
    :qr-image-url="paymentQrImageUrl"
    :sepay-checkout="paymentSepayCheckout"
    :amount-label="paymentAmountVndLabel"
    :transfer-content="paymentTransferContent"
    :expires-at-label="paymentExpiresAtLabel"
    title="Thanh toán để mở chương trình"
    @close="closePaymentModal"
  />
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, onUnmounted, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import SeoHead from '@/Components/SeoHead.vue';
import logoImage from '@/assets/img/logo.png';
import avatarDefault from '@/assets/img/avatar-default.png';
import HeroInner from '@/Components/Maths/HeroInner.vue';
import QrPaymentModal from '@/Components/Payments/QrPaymentModal.vue';
import ShowConfirmPayment from '@/Components/Payments/ShowConfirmPayment.vue';

const page = usePage();
const authUser = computed(() => page.props.auth?.user || null);
const isUserAuthenticated = computed(() => !!authUser.value);
const userAvatar = computed(() => authUser.value?.avatar || avatarDefault);

const showProfileDropdown = ref(false);
const toggleProfileDropdown = () => {
  showProfileDropdown.value = !showProfileDropdown.value;
};
const closeDropdown = event => {
  if (!event.target.closest('.nav-user-dropdown-wrap')) {
    showProfileDropdown.value = false;
  }
};
const logout = () => {
  router.post(route('logout'));
};

const props = defineProps({
  game: {
    type: Object,
    required: true,
  },
  isAccessGame: {
    type: Boolean,
    default: false,
  },
});

const game = computed(() => props.game);

const formatVnd = amount => {
  const n = typeof amount === 'number' ? amount : Number(amount);
  const safe = Number.isFinite(n) ? Math.round(n) : 0;
  return safe.toLocaleString('vi-VN');
};

const price6Mo = ref(290000);
const price1Yr = ref(490000);
const priceLifetime = ref(690000);
const price6MoVnd = computed(() => formatVnd(price6Mo.value));
const price1YrVnd = computed(() => formatVnd(price1Yr.value));
const priceLifetimeVnd = computed(() => formatVnd(priceLifetime.value));
const selectedPlanPrice = ref(690000);
const priceK = computed(() => `${Math.round(priceLifetime.value / 1000)}K`);
const pricePerMonthVnd = computed(() => formatVnd(priceLifetime.value / 30));

const primaryCtaHref = computed(() => {
  if (props.isAccessGame && game.value?.slug)
    return route('maths.show', game.value.slug);
  return '#pricing';
});

const primaryCtaLabel = computed(() => {
  if (props.isAccessGame) return 'Vào học ngay';
  return 'Mua chương trình này';
});

const showConfirmPayment = ref(false);
const confirmBlockMessage = ref('');
const confirmBlockLinkHref = ref('');
const confirmBlockLinkLabel = ref('Đăng nhập');

const showPaymentModal = ref(false);
const paymentLoading = ref(false);
const paymentError = ref('');
const paymentSepayCheckout = ref(null);
const paymentQrImageUrl = ref('');
const paymentTransferContent = ref('');
const paymentAmountVnd = ref(0);
const paymentOrderId = ref('');
const paymentExpiresAtIso = ref('');

let paymentPollTimerId = null;
let paymentPollIntervalMs = 5000;

const confirmProductName = computed(() => {
  const n = typeof props.game?.name === 'string' ? props.game.name.trim() : '';
  return n || 'Math Kids';
});

const confirmProductDetail = computed(() => {
  const slug =
    typeof props.game?.slug === 'string' ? props.game.slug.trim() : '';
  return slug ? `Mã: ${slug}` : '';
});

const confirmPriceLabel = computed(
  () => `${formatVnd(selectedPlanPrice.value)} VND`
);

const confirmCanBuy = computed(
  () => !String(confirmBlockMessage.value || '').trim()
);

const paymentAmountVndLabel = computed(() => {
  if (!paymentAmountVnd.value) return '';
  return `${formatVnd(paymentAmountVnd.value)} VND`;
});

const paymentExpiresAtLabel = computed(() => {
  const iso = String(paymentExpiresAtIso.value || '').trim();
  if (!iso) return '';
  const d = new Date(iso);
  if (Number.isNaN(d.getTime())) return '';
  try {
    return d.toLocaleString('vi-VN');
  } catch {
    return iso;
  }
});

function stopPaymentPolling() {
  if (paymentPollTimerId !== null && typeof window !== 'undefined') {
    window.clearInterval(paymentPollTimerId);
  }
  paymentPollTimerId = null;
}

function closePaymentModal() {
  showPaymentModal.value = false;
  paymentLoading.value = false;
  paymentError.value = '';
  paymentSepayCheckout.value = null;
  stopPaymentPolling();
}

function closeConfirmPayment() {
  showConfirmPayment.value = false;
  confirmBlockMessage.value = '';
  confirmBlockLinkHref.value = '';
  confirmBlockLinkLabel.value = 'Đăng nhập';
}

async function pollPaymentUntilPaid() {
  if (typeof window === 'undefined' || !window.axios?.get) return;
  const orderId = String(paymentOrderId.value || '').trim();
  if (!orderId) return;
  try {
    const { data } = await window.axios.get(
      `/api/orders/${encodeURIComponent(orderId)}/status`
    );
    if (data?.status === 'PAID') {
      closePaymentModal();
      if (props.game?.slug) {
        window.location.href = route('maths.show', props.game.slug);
      }
      return;
    }
    if (data?.status === 'EXPIRED') {
      paymentError.value = 'Đơn thanh toán đã hết hạn. Vui lòng thử lại.';
      stopPaymentPolling();
    }
  } catch {
    // keep polling
  }
}

async function requestGamePayment() {
  const slug = String(props.game?.slug || '').trim();
  if (!slug || typeof window === 'undefined' || !window.axios?.post) return;

  paymentLoading.value = true;
  paymentError.value = '';
  stopPaymentPolling();

  try {
    const { data } = await window.axios.post('/api/orders/checkout', null, {
      params: {
        type: 'math',
        slug,
        return_to: window.location?.href || '/maths',
      },
    });
    paymentOrderId.value = String(data?.order?.id || '');
    paymentSepayCheckout.value = data?.sepay_checkout || null;
    paymentQrImageUrl.value = String(data?.qr?.qr_image_url || '');
    paymentTransferContent.value = String(data?.qr?.transfer_content || '');
    paymentAmountVnd.value = Number(data?.order?.amount || 0);
    paymentExpiresAtIso.value = String(data?.order?.expires_at || '');
    paymentPollIntervalMs = Number(data?.poll_interval_ms || 5000) || 5000;

    paymentLoading.value = false;

    if (!data?.sepay_checkout?.action_url) {
      paymentPollTimerId = window.setInterval(
        () => void pollPaymentUntilPaid(),
        Math.max(1500, paymentPollIntervalMs)
      );
      void pollPaymentUntilPaid();
    }
  } catch (err) {
    paymentLoading.value = false;
    paymentError.value =
      err?.response?.data?.message ||
      'Không tạo được mã thanh toán. Vui lòng thử lại.';
  }
}

async function onConfirmBuy() {
  showConfirmPayment.value = false;
  confirmBlockMessage.value = '';
  showPaymentModal.value = true;
  await requestGamePayment();
}

const openPurchaseConfirm = async (plan = 'lifetime') => {
  selectedPlanPrice.value =
    plan === '6m'
      ? price6Mo.value
      : plan === '1y'
        ? price1Yr.value
        : priceLifetime.value;
  confirmBlockMessage.value = '';
  confirmBlockLinkHref.value = '';
  paymentError.value = '';

  const slug = String(props.game?.slug || '').trim();
  if (!slug) {
    confirmBlockMessage.value = 'Không xác định được chương trình cần mua.';
    showConfirmPayment.value = true;
    return;
  }

  // If user already has access, go straight to game.
  if (props.isAccessGame) {
    window.location.href = route('maths.show', slug);
    return;
  }

  // Access check needs auth — if unauth, show block message.
  try {
    if (typeof window !== 'undefined' && window.axios?.get) {
      const { data } = await window.axios.get(
        `/api/games/${encodeURIComponent(slug)}/access`
      );
      if (data?.hasAccess) {
        window.location.href = route('maths.show', slug);
        return;
      }
    }
  } catch (err) {
    if (err?.response?.status === 401) {
      confirmBlockMessage.value = 'Vui lòng đăng nhập để mua chương trình này.';
      confirmBlockLinkHref.value = route('login');
      confirmBlockLinkLabel.value = 'Đăng nhập';
    }
  }

  showConfirmPayment.value = true;
};

onBeforeUnmount(() => {
  stopPaymentPolling();
});

onUnmounted(() => {
  document.removeEventListener('click', closeDropdown);
});

onMounted(() => {
  document.addEventListener('click', closeDropdown);

  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver(
    entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          e.target.classList.add('visible');
        }
      });
    },
    { threshold: 0.12 }
  );
  reveals.forEach(r => observer.observe(r));

  // Animate range bars when visible
  const bars = document.querySelectorAll('.rg-fill');
  const barObs = new IntersectionObserver(
    entries => {
      entries.forEach(e => {
        if (e.isIntersecting) {
          const w = e.target?.dataset?.width;
          if (w) e.target.style.width = w;
        }
      });
    },
    { threshold: 0.3 }
  );
  bars.forEach(b => barObs.observe(b));

  // Navbar background on scroll
  const onScroll = () => {
    const nb = document.querySelector('.navbar');
    if (!nb) return;
    nb.style.boxShadow =
      window.scrollY > 30 ? '0 4px 24px rgba(0,0,0,0.10)' : 'none';
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Demo choice selection
  document.querySelectorAll('.gp-ch').forEach(ch => {
    ch.addEventListener('click', function () {
      document.querySelectorAll('.gp-ch').forEach(c => c.classList.remove('s'));
      this.classList.add('s');
    });
  });
});
</script>

<style>
@import url('https://fonts.googleapis.com/css2?family=Nunito:wght@700;800;900&family=Nunito+Sans:wght@400;600;700;800&display=swap');

/* ===== RESET & BASE ===== */
*,
*::before,
*::after {
  box-sizing: border-box;
  margin: 0;
  padding: 0;
}

:root {
  --pink: #ff4d9e;
  --orange: #ff8830;
  --yellow: #ffd93d;
  --blue: #2244ee;
  --green: #1db85d;
  --purple: #9933ff;
  --soft-pink: #fff0f8;
  --soft-blue: #eef6ff;
  --soft-green: #efffef;
  --soft-yellow: #fffbe8;
}

html {
  scroll-behavior: smooth;
}

body {
  font-family: 'Nunito Sans', sans-serif;
  background: #fff;
  overflow-x: hidden;
  color: #222;
}

/* ===== KEYFRAMES ===== */
@keyframes fadeUp {
  from {
    opacity: 0;
    transform: translateY(36px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}
@keyframes fadeIn {
  from {
    opacity: 0;
  }
  to {
    opacity: 1;
  }
}
@keyframes floatY {
  0%,
  100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-14px);
  }
}
@keyframes floatYSlow {
  0%,
  100% {
    transform: translateY(0) rotate(-8deg);
  }
  50% {
    transform: translateY(-10px) rotate(-8deg);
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
@keyframes blobDrift {
  0%,
  100% {
    border-radius: 60% 40% 55% 45% / 50% 60% 40% 50%;
    transform: translate(0, 0);
  }
  33% {
    border-radius: 40% 60% 45% 55% / 60% 40% 60% 40%;
    transform: translate(10px, -8px);
  }
  66% {
    border-radius: 55% 45% 60% 40% / 45% 55% 45% 55%;
    transform: translate(-8px, 6px);
  }
}
@keyframes twinkle {
  0%,
  100% {
    opacity: 0.3;
    transform: scale(1);
  }
  50% {
    opacity: 0.9;
    transform: scale(1.4);
  }
}
@keyframes dash {
  0%,
  100% {
    border-color: #7aa8ff;
  }
  50% {
    border-color: var(--pink);
  }
}
@keyframes shimmer {
  0% {
    background-position: -400px 0;
  }
  100% {
    background-position: 400px 0;
  }
}

/* ===== NAVBAR ===== */
.navbar {
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 100;
  background: rgba(255, 255, 255, 0.88);
  backdrop-filter: blur(14px);
  border-bottom: 1.5px solid rgba(255, 77, 158, 0.12);
  padding: 0 48px;
  height: 68px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  animation: fadeIn 0.5s ease both;
}
.nav-logo {
  display: flex;
  align-items: center;
  gap: 12px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 26px;
  color: #222;
}
.nav-logo-link {
  display: inline-flex;
  align-items: center;
  text-decoration: none;
}
.nav-logo-img {
  height: 42px;
  width: auto;
  object-fit: contain;
  image-rendering: -webkit-optimize-contrast;
}

@media (max-width: 768px) {
  .nav-logo-img {
    height: 24px;
  }
}
.nav-logo-box {
  width: 42px;
  height: 42px;
  background: linear-gradient(135deg, var(--pink), var(--orange));
  border-radius: 12px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 22px;
  transform: rotate(-8deg);
  box-shadow: 0 4px 14px rgba(255, 77, 158, 0.35);
  animation: floatYSlow 3s ease-in-out infinite;
}
.nav-logo em {
  color: var(--pink);
  font-style: normal;
}
.nav-links {
  display: flex;
  gap: 32px;
  list-style: none;
}
.nav-links a {
  font-weight: 700;
  font-size: 15px;
  color: #555;
  text-decoration: none;
  transition: color 0.2s;
}
.nav-links a:hover {
  color: var(--pink);
}

@media (max-width: 768px) {
  .nav-links {
    display: none !important;
  }
}
.nav-cta {
  background: linear-gradient(90deg, var(--pink), var(--orange));
  color: white;
  border: none;
  border-radius: 50px;
  padding: 11px 28px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 15px;
  cursor: pointer;
  box-shadow: 0 4px 18px rgba(255, 77, 158, 0.35);
  transition:
    transform 0.18s,
    box-shadow 0.18s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  justify-content: center;
}
.nav-cta:hover {
  transform: translateY(-2px) scale(1.04);
  box-shadow: 0 8px 28px rgba(255, 77, 158, 0.5);
}

@media (max-width: 768px) {
  .nav-cta-hide-mobile {
    display: none !important;
  }
  .navbar {
    padding: 0 24px;
  }
  .nav-cta {
    padding: 8px 16px;
    font-size: 12px;
  }
  .nav-user-name {
    display: none;
  }
  .nav-user-chevron {
    display: none;
  }
  body {
    padding-bottom: 64px;
  }
}

/* ===== NAV USER PROFILE ===== */
.nav-right {
  display: flex;
  align-items: center;
  gap: 12px;
}

.nav-user-dropdown-wrap {
  position: relative;
}

.nav-user-btn {
  display: flex;
  align-items: center;
  gap: 8px;
  background: none;
  border: none;
  padding: 4px 0;
  cursor: pointer;
  font-family: 'Nunito', sans-serif;
  font-weight: 700;
  font-size: 14px;
  color: #333;
  transition: color 0.2s;
}

.nav-user-btn:hover {
  color: #111;
}

.nav-user-avatar-wrap {
  width: 32px;
  height: 32px;
  border-radius: 50%;
  overflow: hidden;
  flex-shrink: 0;
}

.nav-user-avatar {
  width: 32px;
  height: 32px;
  object-fit: contain;
}

.nav-user-name {
  max-width: 120px;
  overflow: hidden;
  text-overflow: ellipsis;
  white-space: nowrap;
}

.nav-dropdown {
  position: absolute;
  top: calc(100% + 8px);
  right: 0;
  min-width: 200px;
  background: white;
  border-radius: 16px;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.14);
  border: 1px solid rgba(0, 0, 0, 0.08);
  padding: 6px;
  z-index: 200;
  animation: fadeIn 0.15s ease;
}

.nav-dropdown-item {
  display: flex;
  align-items: center;
  gap: 10px;
  padding: 10px 14px;
  border-radius: 10px;
  font-size: 14px;
  font-weight: 600;
  color: #444;
  text-decoration: none;
  transition: background 0.15s;
}

.nav-dropdown-item:hover {
  background: rgba(255, 77, 158, 0.07);
  color: var(--pink);
}

.nav-dropdown-icon {
  width: 16px;
  height: 16px;
  flex-shrink: 0;
}

.nav-dropdown-divider {
  border: none;
  border-top: 1px solid #f0f0f0;
  margin: 4px 8px;
}

.nav-dropdown-logout {
  color: #888;
}

.nav-dropdown-logout:hover {
  color: #e53e3e;
  background: rgba(229, 62, 62, 0.07);
}

/* ===== MOBILE BOTTOM NAV ===== */
.mobile-bottom-nav {
  position: fixed;
  bottom: 0;
  left: 0;
  right: 0;
  z-index: 99;
  background: white;
  border-top: 1px solid rgba(0, 0, 0, 0.1);
  display: none;
  flex-direction: row;
  align-items: center;
  justify-content: space-around;
  height: 64px;
  box-shadow: 0 -2px 12px rgba(0, 0, 0, 0.08);
}

@media (max-width: 768px) {
  .mobile-bottom-nav {
    display: flex;
  }
}

.mobile-nav-item {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  gap: 4px;
  text-decoration: none;
  color: #555;
  font-weight: 600;
  font-size: 12px;
  transition:
    color 0.2s,
    transform 0.15s;
  flex: 1;
  height: 100%;
  cursor: pointer;
}

.mobile-nav-item:active {
  background: rgba(255, 77, 158, 0.08);
  transform: scale(0.95);
}

.mobile-nav-item:hover {
  color: var(--pink);
}

.mobile-nav-icon {
  font-size: 20px;
  display: block;
}

.mobile-nav-label {
  display: block;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  max-width: 60px;
}

/* ===== HERO ===== */
.hero {
  min-height: 100vh;
  width: 100%;
  background: linear-gradient(
    145deg,
    var(--soft-pink) 0%,
    var(--soft-blue) 40%,
    var(--soft-green) 70%,
    var(--soft-yellow) 100%
  );
  display: flex;
  align-items: center;
  justify-content: center;
  position: relative;
  overflow: hidden;
  padding-top: 68px;
}
.hero-blob {
  position: absolute;
  pointer-events: none;
  animation: blobDrift 9s ease-in-out infinite;
}
.hb1 {
  width: 520px;
  height: 520px;
  background: rgba(255, 150, 210, 0.18);
  top: -140px;
  left: -120px;
  animation-delay: 0s;
}
.hb2 {
  width: 380px;
  height: 380px;
  background: rgba(130, 195, 255, 0.18);
  bottom: -80px;
  right: -60px;
  animation-delay: -3s;
}
.hb3 {
  width: 240px;
  height: 240px;
  background: rgba(130, 255, 190, 0.18);
  top: 120px;
  right: 280px;
  animation-delay: -5s;
}
.hb4 {
  width: 180px;
  height: 180px;
  background: rgba(255, 220, 80, 0.22);
  bottom: 160px;
  left: 300px;
  animation-delay: -2s;
}
.sparkle {
  position: absolute;
  pointer-events: none;
  animation: twinkle 2.5s ease-in-out infinite;
  font-size: 18px;
}
.hero-inner {
  position: relative;
  z-index: 2;
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 64px;
  align-items: center;
  max-width: 1200px;
  width: 100%;
  padding: 64px 48px;
}
.hero-text {
  animation: fadeUp 0.7s ease both;
}
.hero-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  background: rgba(255, 77, 158, 0.1);
  border: 1.5px solid rgba(255, 77, 158, 0.25);
  border-radius: 30px;
  padding: 7px 18px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 14px;
  color: var(--pink);
  margin-bottom: 22px;
}
.hero-h1 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(48px, 6vw, 76px);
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
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
}
.hero-desc {
  font-size: 18px;
  color: #555;
  line-height: 1.7;
  max-width: 480px;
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
  font-family: 'Nunito', sans-serif;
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
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 18px;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition:
    background 0.2s,
    color 0.2s;
}
.btn-secondary:hover {
  background: var(--pink);
  color: white;
}
.hero-trust {
  margin-top: 28px;
  display: flex;
  align-items: center;
  gap: 14px;
  font-size: 14px;
  color: #888;
  font-weight: 700;
}
.trust-stars {
  color: var(--yellow);
  font-size: 18px;
  letter-spacing: 2px;
}
.hero-right {
  animation: fadeUp 0.7s 0.2s ease both;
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
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 16px;
  color: #333;
  background: #fffbe8;
  border-radius: 30px;
  padding: 6px 16px;
}
.gp-progress {
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 15px;
  color: #aaa;
  background: #f5f5f5;
  border-radius: 30px;
  padding: 6px 16px;
}
.gp-hint-btn {
  font-family: 'Nunito', sans-serif;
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
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 52px;
  color: var(--blue);
  line-height: 1;
}
.gp-num.g {
  color: var(--green);
}
.gp-op {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 34px;
  color: var(--pink);
}
.gp-eq {
  font-family: 'Nunito', sans-serif;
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
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 36px;
  color: #7aa8ff;
  animation: dash 2s ease-in-out infinite;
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
  font-family: 'Nunito', sans-serif;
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
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 17px;
  cursor: pointer;
  transition: transform 0.15s;
}
.gp-check:hover {
  transform: scale(1.02);
}

/* ===== SECTION BASE ===== */
section {
  width: 100%;
  padding: 96px 48px;
}
.section-inner {
  max-width: 1200px;
  margin: 0 auto;
}
.section-eyebrow {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 13px;
  border-radius: 30px;
  padding: 6px 16px;
  margin-bottom: 16px;
}
.ey-pink {
  background: #fff0f8;
  color: var(--pink);
  border: 1.5px solid rgba(255, 77, 158, 0.2);
}
.ey-blue {
  background: #eef0ff;
  color: var(--blue);
  border: 1.5px solid rgba(34, 68, 238, 0.15);
}
.ey-green {
  background: #edfff5;
  color: #0d8a45;
  border: 1.5px solid rgba(13, 138, 69, 0.15);
}
.section-title {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(32px, 4vw, 50px);
  color: #111;
  line-height: 1.1;
  margin-bottom: 14px;
}
.section-sub {
  font-size: 17px;
  color: #666;
  line-height: 1.7;
  font-weight: 600;
  max-width: 560px;
}
.reveal {
  opacity: 0;
  transform: translateY(32px);
  transition:
    opacity 0.65s ease,
    transform 0.65s ease;
}
.reveal.visible {
  opacity: 1;
  transform: translateY(0);
}

/* ===== QUESTION TYPES SECTION ===== */
.qtypes-section {
  background: linear-gradient(
    145deg,
    var(--soft-pink) 0%,
    var(--soft-blue) 55%,
    var(--soft-green) 100%
  );
}
.qtypes-header {
  text-align: center;
  margin-bottom: 56px;
}
.qtypes-header .section-sub {
  margin: 0 auto;
}
.cat-tabs {
  display: flex;
  gap: 12px;
  justify-content: center;
  margin-bottom: 48px;
  flex-wrap: wrap;
}
.cat-tab {
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 15px;
  border-radius: 50px;
  padding: 10px 24px;
  cursor: pointer;
  border: 2px solid transparent;
  transition: all 0.2s;
}
.cat-tab.no-hidden {
  background: #e0fce8;
  color: #1a7038;
  border-color: #b6f0c8;
}
.cat-tab.no-hidden.active,
.cat-tab.no-hidden:hover {
  background: #1a7038;
  color: white;
}
.cat-tab.has-hidden {
  background: #ede0ff;
  color: #6022b8;
  border-color: #cdb6f5;
}
.cat-tab.has-hidden.active,
.cat-tab.has-hidden:hover {
  background: #6022b8;
  color: white;
}
.qtype-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 20px;
}
.qtype-card {
  background: white;
  border-radius: 22px;
  padding: 24px 22px;
  box-shadow: 0 6px 28px rgba(0, 0, 0, 0.08);
  position: relative;
  overflow: hidden;
  transition:
    transform 0.22s,
    box-shadow 0.22s;
  cursor: pointer;
}
.qtype-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 16px 44px rgba(0, 0, 0, 0.13);
}
.qtype-card::before {
  content: '';
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  height: 5px;
  border-radius: 22px 22px 0 0;
}
.qt1::before {
  background: linear-gradient(90deg, #ff4d9e, #ff8830);
}
.qt2::before {
  background: linear-gradient(90deg, #3388ff, #33ccff);
}
.qt3::before {
  background: linear-gradient(90deg, #22bb66, #88dd22);
}
.qt4::before {
  background: linear-gradient(90deg, #aa33ff, #ff33cc);
}
.qt5::before {
  background: linear-gradient(90deg, #ff8800, #ffcc00);
}
.qt6::before {
  background: linear-gradient(90deg, #ff3355, #ff7755);
}
.qtype-badge {
  display: inline-flex;
  align-items: center;
  gap: 5px;
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 12px;
  border-radius: 20px;
  padding: 4px 12px;
  margin-bottom: 10px;
}
.qb1 {
  background: #ffe0ef;
  color: #c4285a;
}
.qb2 {
  background: #ddeeff;
  color: #1155bb;
}
.qb3 {
  background: #e0fce8;
  color: #1a7038;
}
.qb4 {
  background: #ede0ff;
  color: #6022b8;
}
.qb5 {
  background: #fff3cc;
  color: #996600;
}
.qb6 {
  background: #ffe0e0;
  color: #bb2222;
}
.qtype-name {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 16px;
  color: #222;
  margin-bottom: 4px;
}
.qtype-formula {
  font-size: 13px;
  color: #aaa;
  font-weight: 700;
  margin-bottom: 14px;
}
.mh {
  display: flex;
  align-items: center;
  gap: 5px;
  margin-bottom: 10px;
}
.mhb {
  flex: 1;
  background: #fff8ee;
  border-radius: 8px;
  padding: 5px 7px;
  font-size: 13px;
  min-height: 30px;
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 1px;
  text-align: center;
}
.mhb.b {
  background: #edf3ff;
}
.mhb.g {
  background: #edfff5;
}
.mhb.p {
  background: #f5eeff;
}
.mhop {
  font-size: 12px;
  font-weight: 900;
  color: var(--pink);
  flex-shrink: 0;
}
.mheq {
  font-size: 12px;
  font-weight: 900;
  color: #7aa8ff;
  flex-shrink: 0;
}
.me {
  display: flex;
  align-items: center;
  gap: 8px;
  justify-content: center;
}
.mn {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 34px;
  color: var(--blue);
  line-height: 1;
}
.mn.g {
  color: var(--green);
}
.mop2 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 24px;
  color: var(--pink);
}
.meq2 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 24px;
  color: #7aa8ff;
}
.mblank {
  width: 50px;
  height: 50px;
  border: 2.5px dashed #7aa8ff;
  border-radius: 12px;
  background: #f0f6ff;
  display: flex;
  align-items: center;
  justify-content: center;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 24px;
  color: #7aa8ff;
}

/* ===== LEVELS SECTION ===== */
.levels-section {
  background: #fff;
}
.levels-wrap {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 64px;
  align-items: center;
  margin-top: 56px;
}
.levels-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 14px;
}
.lv-card {
  background: white;
  border-radius: 18px;
  padding: 18px 16px;
  text-align: center;
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
  cursor: pointer;
  transition:
    transform 0.2s,
    box-shadow 0.2s;
  position: relative;
  overflow: hidden;
}
.lv-card:hover {
  transform: translateY(-5px) scale(1.03);
  box-shadow: 0 12px 36px rgba(0, 0, 0, 0.13);
}
.lv-card::after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  height: 4px;
}
.lvc1::after {
  background: linear-gradient(90deg, #ff4d9e, #ff88bb);
}
.lvc2::after {
  background: linear-gradient(90deg, #ff8830, #ffaa55);
}
.lvc3::after {
  background: linear-gradient(90deg, #ffd93d, #ffe880);
}
.lvc4::after {
  background: linear-gradient(90deg, #22cc66, #66ee99);
}
.lvc5::after {
  background: linear-gradient(90deg, #2288ff, #55aaff);
}
.lvc6::after {
  background: linear-gradient(90deg, #8833ff, #bb77ff);
}
.lvc7::after {
  background: linear-gradient(90deg, #ff3333, #ff7766);
}
.lvc8::after {
  background: linear-gradient(90deg, #cc22aa, #ff55dd);
}
.lvc9::after {
  background: linear-gradient(90deg, #ff6600, #ffaa33);
}
.lv-icon {
  font-size: 28px;
  margin-bottom: 8px;
  display: block;
}
.lv-num {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 22px;
  color: #222;
  display: block;
}
.lv-range {
  font-size: 12px;
  font-weight: 700;
  color: #aaa;
  display: block;
  margin-top: 3px;
}
.lv-desc {
  font-size: 11px;
  font-weight: 700;
  color: #888;
  display: block;
  margin-top: 6px;
  line-height: 1.35;
}
.levels-right h3 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 26px;
  color: #222;
  margin-bottom: 24px;
}
.range-group {
  margin-bottom: 24px;
}
.rg-label {
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 13px;
  color: #aaa;
  letter-spacing: 0.5px;
  margin-bottom: 10px;
}
.rg-bar {
  background: #f5f5f5;
  border-radius: 30px;
  height: 12px;
  overflow: hidden;
  margin-bottom: 6px;
}
.rg-fill {
  height: 100%;
  border-radius: 30px;
  transition: width 1.2s ease;
}
.rf1 {
  background: linear-gradient(90deg, #ff4d9e, #ff8830);
  width: 0;
}
.rf2 {
  background: linear-gradient(90deg, #2288ff, #22cc88);
  width: 0;
}
.rf3 {
  background: linear-gradient(90deg, #9933ff, #ff3355);
  width: 0;
}
.rg-desc {
  font-size: 13px;
  color: #888;
  font-weight: 600;
}

/* ===== FEATURES SECTION ===== */
.features-section {
  background: linear-gradient(135deg, #1a1a40 0%, #2d1860 50%, #0f3020 100%);
}
.features-section .section-title {
  color: white;
}
.features-section .section-sub {
  color: rgba(255, 255, 255, 0.65);
}
.features-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 20px;
  margin-top: 56px;
}
.feat-card {
  background: rgba(255, 255, 255, 0.07);
  border: 1px solid rgba(255, 255, 255, 0.12);
  border-radius: 20px;
  padding: 28px 22px;
  text-align: center;
  transition:
    background 0.2s,
    transform 0.2s;
}
.feat-card:hover {
  background: rgba(255, 255, 255, 0.13);
  transform: translateY(-4px);
}
.feat-icon-wrap {
  width: 64px;
  height: 64px;
  border-radius: 18px;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 30px;
  margin: 0 auto 16px;
}
.fi1 {
  background: rgba(255, 77, 158, 0.25);
}
.fi2 {
  background: rgba(34, 68, 238, 0.25);
}
.fi3 {
  background: rgba(29, 184, 93, 0.25);
}
.fi4 {
  background: rgba(255, 136, 48, 0.25);
}
.feat-title {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 18px;
  color: white;
  margin-bottom: 8px;
}
.feat-desc {
  font-size: 14px;
  color: rgba(255, 255, 255, 0.6);
  line-height: 1.7;
  font-weight: 600;
}

/* ===== STATS SECTION ===== */
.stats-section {
  background: #fff;
}
.stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 24px;
  margin-top: 48px;
}
.stat-card {
  background: linear-gradient(145deg, var(--soft-pink), var(--soft-blue));
  border-radius: 22px;
  padding: 32px 24px;
  text-align: center;
  border: 2px solid rgba(255, 77, 158, 0.1);
  transition:
    transform 0.2s,
    box-shadow 0.2s;
}
.stat-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 12px 36px rgba(0, 0, 0, 0.1);
}
.stat-num {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 52px;
  color: var(--pink);
  line-height: 1;
  margin-bottom: 8px;
}
.stat-label {
  font-family: 'Nunito', sans-serif;
  font-weight: 800;
  font-size: 16px;
  color: #444;
}

/* ===== CTA SECTION ===== */
.cta-section {
  background: linear-gradient(
    135deg,
    var(--pink) 0%,
    var(--orange) 50%,
    var(--yellow) 100%
  );
  text-align: center;
  position: relative;
  overflow: hidden;
}
.cta-blob1 {
  position: absolute;
  width: 400px;
  height: 400px;
  background: rgba(255, 255, 255, 0.12);
  border-radius: 50%;
  top: -150px;
  left: -100px;
  animation: blobDrift 10s ease-in-out infinite;
}
.cta-blob2 {
  position: absolute;
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.1);
  border-radius: 50%;
  bottom: -100px;
  right: -60px;
  animation: blobDrift 8s -4s ease-in-out infinite;
}
.cta-inner {
  position: relative;
  z-index: 2;
}
.cta-h2 {
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: clamp(36px, 5vw, 60px);
  color: white;
  text-shadow: 3px 3px 0 rgba(0, 0, 0, 0.1);
  margin-bottom: 16px;
}
.cta-sub {
  font-size: 18px;
  color: rgba(255, 255, 255, 0.88);
  font-weight: 700;
  margin-bottom: 40px;
}
.cta-btns {
  display: flex;
  gap: 16px;
  justify-content: center;
  flex-wrap: wrap;
}
.cta-btn-main {
  background: white;
  color: var(--pink);
  border: none;
  border-radius: 50px;
  padding: 18px 48px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 20px;
  cursor: pointer;
  box-shadow: 0 8px 32px rgba(0, 0, 0, 0.18);
  transition:
    transform 0.18s,
    box-shadow 0.18s;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  animation: pulse 2.4s ease-in-out infinite;
}
.cta-btn-main:hover {
  transform: scale(1.06) translateY(-3px);
}
.cta-btn-ghost {
  background: transparent;
  color: white;
  border: 2.5px solid rgba(255, 255, 255, 0.7);
  border-radius: 50px;
  padding: 18px 36px;
  font-family: 'Nunito', sans-serif;
  font-weight: 900;
  font-size: 20px;
  cursor: pointer;
  text-decoration: none;
  display: inline-flex;
  align-items: center;
  gap: 8px;
  transition: background 0.2s;
}
.cta-btn-ghost:hover {
  background: rgba(255, 255, 255, 0.15);
}
.cta-floats {
  margin-top: 36px;
  font-size: 28px;
  letter-spacing: 12px;
  opacity: 0.7;
}

/* ===== FOOTER ===== */
footer {
  background: #111;
  color: #aaa;
  text-align: center;
  padding: 32px 48px;
  font-size: 14px;
  font-weight: 700;
}
footer span {
  color: var(--pink);
}

/* ===== Lifetime pricing section (from HTML) ===== */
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
@media (max-width: 900px) {
  .lt-plans-grid {
    grid-template-columns: 1fr;
    max-width: 460px;
    margin-left: auto;
    margin-right: auto;
  }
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
.lt-card-top {
  background: linear-gradient(
    135deg,
    rgba(255, 77, 158, 0.2) 0%,
    rgba(34, 68, 238, 0.2) 100%
  );
  padding: 32px 40px 28px;
  display: flex;
  align-items: center;
  justify-content: space-between;
  border-bottom: 1px solid rgba(255, 255, 255, 0.08);
  flex-wrap: wrap;
  gap: 20px;
}
.lt-plan-left {
  text-align: left;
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
.lt-price-wrap {
  text-align: right;
}
.lt-old-price {
  font-family: 'Nunito', sans-serif;
  font-weight: 700;
  font-size: 18px;
  color: rgba(255, 255, 255, 0.35);
  text-decoration: line-through;
  display: block;
  margin-bottom: 2px;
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
.lt-feat-text span {
  font-size: 14px;
  color: rgba(255, 255, 255, 0.6);
  font-weight: 650;
  line-height: 1.5;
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
.lt-guarantee {
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.lt-guar-item {
  display: flex;
  align-items: center;
  gap: 7px;
  font-size: 13px;
  color: rgba(255, 255, 255, 0.5);
  font-weight: 600;
}
.lt-guar-item span {
  font-size: 15px;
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
.lt-trust {
  margin-top: 32px;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 28px;
  flex-wrap: wrap;
}
.lt-trust-item {
  display: flex;
  align-items: center;
  gap: 8px;
  font-family: 'Nunito', sans-serif;
  font-weight: 700;
  font-size: 14px;
  color: rgba(255, 255, 255, 0.55);
}
.lt-trust-item span {
  font-size: 18px;
}
.lt-trust-sep {
  width: 4px;
  height: 4px;
  background: rgba(255, 255, 255, 0.2);
  border-radius: 50%;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 900px) {
  .hero-inner {
    grid-template-columns: 1fr;
    gap: 40px;
    padding: 40px 24px;
  }
  .game-preview {
    max-width: 100%;
  }
  .qtype-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .levels-wrap {
    grid-template-columns: 1fr;
  }
  .features-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  section {
    padding: 64px 24px;
  }
  .navbar {
    padding: 0 24px;
  }
  .nav-links {
    display: none;
  }
  .lt-card-body {
    grid-template-columns: 1fr;
  }
}
@media (max-width: 600px) {
  .qtype-grid {
    grid-template-columns: 1fr;
  }
  .features-grid {
    grid-template-columns: 1fr;
  }
  .stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .levels-grid {
    grid-template-columns: repeat(3, 1fr);
  }
}
</style>
