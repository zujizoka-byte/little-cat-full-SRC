<template>
  <!-- Camera mirror — bé nhìn thấy mặt mình khi đọc + nút ghi hình canvas -->
  <div class="dub-cam-zone">
    <div class="dub-cam-wrap">
      <div class="dub-cam-circle">
        <video
          v-show="cameraEnabled"
          ref="cameraPreviewRef"
          class="dub-cam-circle__video"
          autoplay
          muted
          playsinline
          webkit-playsinline
        />

        <img
          v-show="!cameraEnabled"
          :src="avatarSrc"
          class="dub-cam-circle__avatar"
          alt=""
        />

        <Transition name="dub-cam-fade" mode="out-in">
          <button
            v-if="cameraEnabled"
            key="off"
            type="button"
            class="dub-cam-circle__overlay dub-cam-off-btn"
            @click="toggleCameraState"
          >
            Tắt cam
          </button>
          <button
            v-else
            key="on"
            type="button"
            class="dub-cam-circle__overlay dub-cam-live-btn"
            @click="toggleCameraState"
          >
            Bật cam
          </button>
        </Transition>
      </div>

      <!-- Screen recording control button -->
      <button
        type="button"
        class="dub-rec-btn"
        :class="{ 'dub-rec-btn--recording': isRecording }"
        @click="toggleRecordingState"
      >
        <span class="dub-rec-btn__dot"></span>
        {{
          isRecording
            ? 'Dừng lồng tiếng (' + formatTime(elapsedSeconds) + ')'
            : 'Lồng tiếng'
        }}
      </button>
    </div>
  </div>

  <Teleport to="body">
    <Transition name="dub-toast">
      <div v-if="cameraError" class="dub-toast" role="alert">
        <svg
          width="14"
          height="14"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2.2"
          stroke-linecap="round"
          aria-hidden="true"
        >
          <circle cx="12" cy="12" r="10" />
          <line x1="12" y1="8" x2="12" y2="12" />
          <line x1="12" y1="16" x2="12.01" y2="16" />
        </svg>
        {{ cameraError }}
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import {
  computed,
  nextTick,
  onBeforeUnmount,
  onMounted,
  ref,
  watch,
} from 'vue';
import { usePage } from '@inertiajs/vue3';
import avatarDefault from '@/assets/img/avatar-default.png';

const props = defineProps({
  page: { type: Object, default: () => ({}) },
  activeLine: { type: Number, default: -1 },
  activeWord: { type: Number, default: -1 },
  isReading: { type: Boolean, default: false },
  currentPage: { type: Number, default: 0 },
  totalPages: { type: Number, default: 1 },
  readSpeed: { type: Number, default: 500 },
});

const pageData = usePage();
const avatarSrc = computed(
  () => pageData.props.auth?.user?.avatar || avatarDefault
);

const cameraEnabled = ref(false);
const cameraStream = ref(null);
const cameraPreviewRef = ref(null);
const cameraError = ref('');

// Responsive Layout state for recording
const isMobileLayout = ref(false);

const updateLayoutState = () => {
  if (typeof window !== 'undefined') {
    // Treat as mobile/portrait layout if screen width < 768px OR viewport orientation is portrait (height > width)
    const isSmallScreen = window.matchMedia('(max-width: 767px)').matches;
    const isPortrait = window.innerHeight > window.innerWidth;
    isMobileLayout.value = isSmallScreen || isPortrait;
  }
};

onMounted(() => {
  updateLayoutState();
  if (typeof window !== 'undefined') {
    window.addEventListener('resize', updateLayoutState);
  }
});

// Recording State variables
const isRecording = ref(false);
const elapsedSeconds = ref(0);
let mediaRecorder = null;
let recordChunks = [];
let canvasIntervalId = null;
let timerIntervalId = null;
let mixedStream = null;
let activeMicStream = null;
let activeCanvasStream = null;

// Image caching to prevent canvas flickering and same-origin issues
const imageCache = {};
function getCachedImage(url) {
  if (!url) return null;
  if (imageCache[url]) return imageCache[url];
  const img = new Image();
  img.src = url;
  img.crossOrigin = 'anonymous';
  imageCache[url] = img;
  return img;
}

// Prefetch assets reactively to prevent flickering during recording
function prefetchPageImages(page) {
  if (!page) return;
  if (page.page_image_url) {
    getCachedImage(page.page_image_url);
  }
  page.lines?.forEach(line => {
    if (line.image_url) getCachedImage(line.image_url);
  });
}

watch(
  () => props.page,
  newPage => {
    prefetchPageImages(newPage);
  },
  { immediate: true }
);

watch(
  avatarSrc,
  newSrc => {
    if (newSrc) getCachedImage(newSrc);
  },
  { immediate: true }
);

function assignStream(stream) {
  const el = cameraPreviewRef.value;
  if (!el) return;
  el.srcObject = stream ?? null;
  if (stream) el.play().catch(() => {});
}

watch([cameraStream, cameraPreviewRef], ([stream]) => assignStream(stream), {
  immediate: true,
});

watch(cameraStream, async stream => {
  await nextTick();
  assignStream(stream);
});

function isIOSDevice() {
  if (typeof navigator === 'undefined') return false;
  return (
    /iPad|iPhone|iPod/.test(navigator.userAgent) ||
    (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1)
  );
}

function cameraVideoConstraints() {
  if (isIOSDevice()) {
    return {
      facingMode: 'user',
      width: { ideal: 720 },
      height: { ideal: 960 },
    };
  }
  return {
    width: { ideal: 960 },
    height: { ideal: 960 },
  };
}

function stopCamera() {
  cameraStream.value?.getTracks?.().forEach(t => t.stop());
  cameraStream.value = null;
  cameraEnabled.value = false;
  if (cameraPreviewRef.value) cameraPreviewRef.value.srcObject = null;
}

async function toggleCameraState() {
  cameraError.value = '';

  if (cameraEnabled.value) {
    stopCamera();
    return;
  }

  if (!navigator.mediaDevices?.getUserMedia) {
    cameraError.value = 'Trình duyệt không hỗ trợ camera.';
    return;
  }

  const videoConstraints = cameraVideoConstraints();
  const attempts = [videoConstraints, true];

  for (const video of attempts) {
    try {
      const stream = await navigator.mediaDevices.getUserMedia({
        video,
        audio: false,
      });
      cameraStream.value = stream;
      cameraEnabled.value = true;
      return;
    } catch (e) {
      if (e?.name === 'NotAllowedError') {
        cameraError.value =
          'Bạn cần cho phép camera để bé nhìn thấy mình khi đọc.';
        return;
      }
      if (e?.name === 'NotFoundError') {
        cameraError.value = 'Không tìm thấy camera trên thiết bị.';
        return;
      }
    }
  }

  cameraError.value = 'Không mở được camera. Vui lòng thử lại.';
}

// ── Pure Canvas Re-rendering Drawing loop (No Screen-Sharing prompt required) ──

function drawRoundRect(ctx, x, y, width, height, radius) {
  ctx.beginPath();
  ctx.moveTo(x + radius, y);
  ctx.lineTo(x + width - radius, y);
  ctx.quadraticCurveTo(x + width, y, x + width, y + radius);
  ctx.lineTo(x + width, y + height - radius);
  ctx.quadraticCurveTo(x + width, y + height, x + width - radius, y + height);
  ctx.lineTo(x + radius, y + height);
  ctx.quadraticCurveTo(x, y + height, x, y + height - radius);
  ctx.lineTo(x, y + radius);
  ctx.quadraticCurveTo(x, y, x + radius, y);
  ctx.closePath();
}

function drawLineText(
  ctx,
  line,
  li,
  startX,
  lineY,
  centered,
  activeLine,
  activeWord
) {
  const text = line.text || '';
  const words = text.trim().split(/\s+/);

  ctx.font = '32px "Baloo 2", "Segoe UI", Roboto, sans-serif';
  ctx.textBaseline = 'middle';

  if (centered) {
    let totalW = 0;
    const wordWidths = [];
    const spaceW = ctx.measureText(' ').width;

    words.forEach(w => {
      const wWidth = ctx.measureText(w).width;
      wordWidths.push(wWidth);
      totalW += wWidth;
    });
    totalW += (words.length - 1) * spaceW;

    let currentX = startX - totalW / 2;

    words.forEach((word, wi) => {
      const wWidth = wordWidths[wi];

      if (activeLine === li && activeWord === wi) {
        ctx.fillStyle = '#ffe000';
        drawRoundRect(ctx, currentX - 5, lineY - 22, wWidth + 10, 44, 8);
        ctx.fill();
        ctx.fillStyle = '#111111';
      } else {
        ctx.fillStyle = activeLine === li ? '#000000' : '#444444';
      }

      ctx.textAlign = 'left';
      ctx.fillText(word, currentX, lineY);
      currentX += wWidth + spaceW;
    });
  } else {
    let currentX = startX;
    const spaceW = ctx.measureText(' ').width;

    words.forEach((word, wi) => {
      const wWidth = ctx.measureText(word).width;

      if (activeLine === li && activeWord === wi) {
        ctx.fillStyle = '#ffe000';
        drawRoundRect(ctx, currentX - 5, lineY - 22, wWidth + 10, 44, 8);
        ctx.fill();
        ctx.fillStyle = '#111111';
      } else {
        ctx.fillStyle = activeLine === li ? '#000000' : '#444444';
      }

      ctx.textAlign = 'left';
      ctx.fillText(word, currentX, lineY);
      currentX += wWidth + spaceW;
    });
  }
}

function drawCanvasFrameMobile(
  ctx,
  canvas,
  page,
  activeLine,
  activeWord,
  cameraVideo,
  cameraEnabled,
  isReading,
  currentPage,
  totalPages,
  readSpeed,
  avatarSrcVal
) {
  const w = canvas.width;

  // 1. Draw Header Bar (Mock) - 80px height
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 0, w, 80);

  // Header bottom border
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 2;
  ctx.beginPath();
  ctx.moveTo(0, 80);
  ctx.lineTo(w, 80);
  ctx.stroke();

  // Close X button on top left
  ctx.fillStyle = '#f9f9f9';
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.arc(50, 40, 20, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  ctx.strokeStyle = '#555555';
  ctx.lineWidth = 2.5;
  ctx.beginPath();
  ctx.moveTo(42, 32);
  ctx.lineTo(58, 48);
  ctx.moveTo(58, 32);
  ctx.lineTo(42, 48);
  ctx.stroke();

  // Mode Tabs (Nghe / Đọc) in center
  const tabW = 200;
  const tabH = 36;
  const tabX = w / 2 - tabW / 2;
  const tabY = 22;
  ctx.fillStyle = '#f0f4ff';
  drawRoundRect(ctx, tabX, tabY, tabW, tabH, 18);
  ctx.fill();

  // Active tab 'Đọc' background
  ctx.fillStyle = '#ffffff';
  drawRoundRect(ctx, tabX + tabW / 2 - 2, tabY + 2, tabW / 2, tabH - 4, 16);
  ctx.fill();

  ctx.font = '800 13px "Arial"';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';
  ctx.fillStyle = '#888888';
  ctx.fillText('🎧 Nghe', tabX + tabW / 4, tabY + tabH / 2);
  ctx.fillStyle = '#4f9cf9';
  ctx.fillText('📖 Đọc', tabX + (tabW * 3) / 4 - 2, tabY + tabH / 2);

  // Page index on right
  ctx.font = '800 14px "Arial"';
  ctx.fillStyle = '#888888';
  ctx.textAlign = 'right';
  ctx.fillText(`${currentPage + 1} / ${totalPages}`, w - 50, 40);

  // 2. Progress Bar
  ctx.fillStyle = '#e8e8e8';
  ctx.fillRect(0, 80, w, 6);
  const progPct = totalPages > 1 ? currentPage / (totalPages - 1) : 1;
  ctx.fillStyle = '#4f9cf9';
  ctx.fillRect(0, 80, w * progPct, 6);

  // 3. Draw gradient background matching .reader styles (y=86 to y=1100)
  const bgGrad = ctx.createLinearGradient(0, 86, 0, 1100);
  bgGrad.addColorStop(0, '#bfdbfe');
  bgGrad.addColorStop(0.4, '#dbeafe');
  bgGrad.addColorStop(0.7, '#e0f2fe');
  bgGrad.addColorStop(1, '#ecfdf5');
  ctx.fillStyle = bgGrad;
  ctx.fillRect(0, 86, w, 1014);

  // Background decals (Optimized positioning for 9:16 layout)
  ctx.font = '48px Arial';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  // Draw Sun
  ctx.fillText('☀️', w - 80, 140);

  // Draw Clouds
  ctx.fillText('☁️', 70, 160);
  ctx.fillText('☁️', w - 180, 200);

  // Draw Balloons
  ctx.fillText('🎈', 60, 480);
  ctx.fillText('🎈', w - 70, 420);

  // Draw Stars
  ctx.font = '24px Arial';
  ctx.fillText('⭐', 115, 230);
  ctx.fillText('✨', w - 110, 180);
  ctx.fillText('⭐', 180, 920);
  ctx.fillText('✨', w - 140, 870);

  // Draw Flowers
  ctx.font = '28px Arial';
  ctx.fillText('🌸', 64, 980);
  ctx.fillText('🌺', w - 70, 940);

  // Draw Rainbow Arc centered
  ctx.save();
  ctx.strokeStyle = 'rgba(248, 113, 113, 0.15)';
  ctx.lineWidth = 16;
  ctx.beginPath();
  ctx.arc(w / 2, -40, 280, 0, Math.PI);
  ctx.stroke();

  ctx.strokeStyle = 'rgba(251, 191, 36, 0.12)';
  ctx.lineWidth = 16;
  ctx.beginPath();
  ctx.arc(w / 2, -40, 296, 0, Math.PI);
  ctx.stroke();

  ctx.strokeStyle = 'rgba(134, 239, 172, 0.11)';
  ctx.lineWidth = 16;
  ctx.beginPath();
  ctx.arc(w / 2, -40, 312, 0, Math.PI);
  ctx.stroke();
  ctx.restore();

  // Draw Ground flowers
  ctx.font = '22px Arial';
  const groundItems = ['🌸', '🌿', '🌺', '🍀', '🌼', '🌿', '🌸', '🍀', '🌺'];
  const itemSpacing = w / (groundItems.length + 1);
  groundItems.forEach((emoji, i) => {
    ctx.fillText(emoji, itemSpacing * (i + 1), 1085);
  });

  // 4. White Card Container in center (9:16 mobile size)
  const cardX = 30;
  const cardY = 290;
  const cardW = w - cardX * 2; // 660px width
  const cardH = 780;

  ctx.save();
  ctx.shadowColor = 'rgba(0, 0, 0, 0.05)';
  ctx.shadowBlur = 16;
  ctx.shadowOffsetY = 6;
  ctx.fillStyle = '#ffffff';
  drawRoundRect(ctx, cardX, cardY, cardW, cardH, 24);
  ctx.fill();
  ctx.restore();

  // 5. Draw Book Layouts
  if (page) {
    const isOneImage = page.type === 'multi_line_one_image';
    const isFullImage = page.type === 'multi_line_one_image_full';

    if (isOneImage && page.page_image_url) {
      // Image at top-center of card
      const img = getCachedImage(page.page_image_url);
      if (img && img.complete && img.naturalWidth > 0) {
        const imgH = 240;
        const imgW = (img.naturalWidth / img.naturalHeight) * imgH;
        const imgX = cardX + (cardW - imgW) / 2;
        const imgY = cardY + 30;
        ctx.drawImage(img, imgX, imgY, imgW, imgH);
      }

      const startY = cardY + 310;
      const lines = page.lines || [];
      const lineSpacing = 64;

      lines.forEach((line, li) => {
        const lineY = startY + li * lineSpacing;

        // Draw active line light-yellow highlighted row
        if (activeLine === li) {
          ctx.fillStyle = 'rgba(254, 243, 199, 0.6)';
          drawRoundRect(ctx, cardX + 20, lineY - 26, cardW - 40, 52, 12);
          ctx.fill();
        }

        drawLineText(
          ctx,
          line,
          li,
          cardX + cardW / 2,
          lineY,
          true,
          activeLine,
          activeWord
        );
      });
    } else if (isFullImage && page.page_image_url) {
      // Full width image at the top of the card
      const img = getCachedImage(page.page_image_url);
      if (img && img.complete && img.naturalWidth > 0) {
        const imgH = 280;
        ctx.save();
        ctx.beginPath();
        ctx.moveTo(cardX + 24, cardY);
        ctx.lineTo(cardX + cardW - 24, cardY);
        ctx.quadraticCurveTo(cardX + cardW, cardY, cardX + cardW, cardY + 24);
        ctx.lineTo(cardX + cardW, cardY + imgH);
        ctx.lineTo(cardX, cardY + imgH);
        ctx.lineTo(cardX, cardY + 24);
        ctx.quadraticCurveTo(cardX, cardY, cardX + 24, cardY);
        ctx.closePath();
        ctx.clip();
        ctx.drawImage(img, cardX, cardY, cardW, imgH);
        ctx.restore();
      }

      const startY = cardY + 320;
      const lines = page.lines || [];
      const lineSpacing = 64;

      lines.forEach((line, li) => {
        const lineY = startY + li * lineSpacing;

        // Draw active line light-yellow highlighted row
        if (activeLine === li) {
          ctx.fillStyle = 'rgba(254, 243, 199, 0.6)';
          drawRoundRect(ctx, cardX + 20, lineY - 26, cardW - 40, 52, 12);
          ctx.fill();
        }

        const speakerX = cardX + 40;
        ctx.fillStyle = activeLine === li ? '#dbeafe' : '#eff6ff';
        ctx.beginPath();
        ctx.arc(speakerX, lineY, 16, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#4f9cf9';
        ctx.beginPath();
        ctx.moveTo(speakerX - 3, lineY - 5);
        ctx.lineTo(speakerX + 6, lineY);
        ctx.lineTo(speakerX - 3, lineY + 5);
        ctx.fill();

        drawLineText(
          ctx,
          line,
          li,
          speakerX + 30,
          lineY,
          false,
          activeLine,
          activeWord
        );

        const rightX = cardX + cardW - 50;
        if (line.image_type !== 'upload' && line.image_path) {
          ctx.font = '32px Arial';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(line.image_path, rightX, lineY);
        }
      });
    } else {
      // Default MultiLine Layout (Letter badge + centered lines)
      if (page.letter) {
        const badgeX = cardX + 24;
        const badgeY = cardY + 24;
        const badgeW = 72;
        const badgeH = 72;

        ctx.fillStyle = '#a8dfc9';
        drawRoundRect(ctx, badgeX, badgeY, badgeW, badgeH, 16);
        ctx.fill();

        ctx.fillStyle = '#ffffff';
        ctx.strokeStyle = '#1e2d6b';
        ctx.lineWidth = 2.5;
        drawRoundRect(
          ctx,
          badgeX + 6,
          badgeY + 6,
          badgeW - 12,
          badgeH - 12,
          11
        );
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = page.color || '#e74c3c';
        ctx.font = 'bold 20px "Baloo 2", sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(page.letter, badgeX + badgeW / 2, badgeY + badgeH / 2);
      }

      const lines = page.lines || [];
      const totalLines = lines.length;

      let startY, lineSpacing;
      if (page.letter) {
        const availH = cardH - 150; // remaining height below badge
        lineSpacing =
          totalLines > 1 ? Math.min(72, availH / (totalLines - 1)) : 72;
        const linesTotalH = (totalLines - 1) * lineSpacing;
        startY = cardY + 115 + (availH - linesTotalH) / 2;
      } else {
        const availH = cardH - 80;
        lineSpacing =
          totalLines > 1 ? Math.min(84, availH / (totalLines - 1)) : 84;
        const linesTotalH = (totalLines - 1) * lineSpacing;
        startY = cardY + 40 + (availH - linesTotalH) / 2;
      }

      lines.forEach((line, li) => {
        const lineY = startY + li * lineSpacing;

        // Draw active line light-yellow highlighted row
        if (activeLine === li) {
          ctx.fillStyle = 'rgba(254, 243, 199, 0.6)';
          drawRoundRect(ctx, cardX + 16, lineY - 26, cardW - 32, 52, 12);
          ctx.fill();
        }

        const speakerX = cardX + 40;
        ctx.fillStyle = activeLine === li ? '#dbeafe' : '#eff6ff';
        ctx.beginPath();
        ctx.arc(speakerX, lineY, 16, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#4f9cf9';
        ctx.beginPath();
        ctx.moveTo(speakerX - 3, lineY - 5);
        ctx.lineTo(speakerX + 6, lineY);
        ctx.lineTo(speakerX - 3, lineY + 5);
        ctx.fill();

        drawLineText(
          ctx,
          line,
          li,
          speakerX + 36,
          lineY,
          false,
          activeLine,
          activeWord
        );

        const rightX = cardX + cardW - 50;
        if (line.image_type !== 'upload' && line.image_path) {
          ctx.font = '32px Arial';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(line.image_path, rightX, lineY);
        } else if (line.image_type === 'upload' && line.image_url) {
          const lineImg = getCachedImage(line.image_url);
          if (lineImg && lineImg.complete && lineImg.naturalWidth > 0) {
            ctx.drawImage(lineImg, rightX - 20, lineY - 20, 40, 40);
          }
        }
      });
    }
  }

  // 6. Draw Footer Controls (Mock) - 180px height
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 1100, w, 180);

  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 2;
  ctx.beginPath();
  ctx.moveTo(0, 1100);
  ctx.lineTo(w, 1100);
  ctx.stroke();

  // Circle buttons
  const ctrlY = 1160;

  // Prev button
  ctx.fillStyle = '#ffffff';
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.arc(w / 2 - 100, ctrlY, 24, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  ctx.strokeStyle = '#555555';
  ctx.lineWidth = 2.5;
  ctx.beginPath();
  ctx.moveTo(w / 2 - 96, ctrlY - 8);
  ctx.lineTo(w / 2 - 104, ctrlY);
  ctx.lineTo(w / 2 - 96, ctrlY + 8);
  ctx.stroke();

  // Play button
  ctx.fillStyle = isReading ? '#ffffff' : '#4f9cf9';
  ctx.strokeStyle = isReading ? '#4f9cf9' : '#4f9cf9';
  ctx.beginPath();
  ctx.arc(w / 2, ctrlY, 32, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  if (isReading) {
    // Pause icon
    ctx.fillStyle = '#4f9cf9';
    ctx.fillRect(w / 2 - 6, ctrlY - 10, 4, 20);
    ctx.fillRect(w / 2 + 2, ctrlY - 10, 4, 20);
  } else {
    // Play icon
    ctx.fillStyle = '#ffffff';
    ctx.beginPath();
    ctx.moveTo(w / 2 - 4, ctrlY - 10);
    ctx.lineTo(w / 2 + 10, ctrlY);
    ctx.lineTo(w / 2 - 4, ctrlY + 10);
    ctx.fill();
  }

  // Next button
  ctx.fillStyle = '#ffffff';
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.arc(w / 2 + 100, ctrlY, 24, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  ctx.strokeStyle = '#555555';
  ctx.lineWidth = 2.5;
  ctx.beginPath();
  ctx.moveTo(w / 2 + 96, ctrlY - 8);
  ctx.lineTo(w / 2 + 104, ctrlY);
  ctx.lineTo(w / 2 + 96, ctrlY + 8);
  ctx.stroke();

  // Draw Speed Buttons in footer on the right
  const speedLabels = [
    { label: 'Chậm', v: 750 },
    { label: 'Vừa', v: 500 },
    { label: 'Nhanh', v: 300 },
  ];

  const ctrlSpeedY = 1230;
  let speedStartX = w / 2 - 110;
  const speedW = 60;
  const speedH = 30;

  ctx.font = 'bold 12px Arial';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  speedLabels.forEach(sObj => {
    const isActive = readSpeed === sObj.v;

    if (isActive) {
      ctx.fillStyle = '#4f9cf9';
      drawRoundRect(
        ctx,
        speedStartX - 4,
        ctrlSpeedY - speedH / 2,
        speedW + 8,
        speedH,
        15
      );
      ctx.fill();
      ctx.fillStyle = '#ffffff';
    } else {
      ctx.fillStyle = '#ffffff';
      ctx.strokeStyle = '#e8e8e8';
      ctx.lineWidth = 1;
      drawRoundRect(
        ctx,
        speedStartX - 4,
        ctrlSpeedY - speedH / 2,
        speedW + 8,
        speedH,
        15
      );
      ctx.fill();
      ctx.stroke();
      ctx.fillStyle = '#888888';
    }
    ctx.fillText(sObj.label, speedStartX + speedW / 2, ctrlSpeedY);
    speedStartX += speedW + 16;
  });

  // 7. Draw Circular Webcam Video Overlay or Avatar (centered at the top of scene)
  const diameter = 160;
  const radius = diameter / 2;
  const camX = w / 2 - radius;
  const camY = 110;

  if (cameraEnabled && cameraVideo && cameraVideo.readyState >= 2) {
    ctx.save();
    ctx.beginPath();
    ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
    ctx.closePath();
    ctx.clip();

    ctx.translate(camX + diameter, camY);
    ctx.scale(-1, 1);
    ctx.drawImage(cameraVideo, 0, 0, diameter, diameter);
    ctx.restore();

    ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
    ctx.stroke();
  } else {
    // Draw avatar circle if camera is off
    const avatarImg = getCachedImage(avatarSrcVal);
    if (avatarImg && avatarImg.complete && avatarImg.naturalWidth > 0) {
      ctx.save();
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
      ctx.closePath();
      ctx.clip();
      ctx.drawImage(avatarImg, camX, camY, diameter, diameter);
      ctx.restore();

      ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
      ctx.lineWidth = 4;
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
      ctx.stroke();
    } else {
      ctx.fillStyle = '#0f172a';
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
      ctx.fill();

      ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
      ctx.lineWidth = 4;
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
      ctx.stroke();
    }
  }
}

function drawCanvasFrameDesktop(
  ctx,
  canvas,
  page,
  activeLine,
  activeWord,
  cameraVideo,
  cameraEnabled,
  isReading,
  currentPage,
  totalPages,
  readSpeed,
  avatarSrcVal
) {
  const w = canvas.width;

  // 1. Draw Header Bar (Mock) - 52px height
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 0, w, 52);

  // Header bottom border
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 2;
  ctx.beginPath();
  ctx.moveTo(0, 52);
  ctx.lineTo(w, 52);
  ctx.stroke();

  // Close X button on top left
  ctx.fillStyle = '#f9f9f9';
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.arc(40, 26, 16, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  ctx.strokeStyle = '#555555';
  ctx.lineWidth = 2.5;
  ctx.beginPath();
  ctx.moveTo(33, 19);
  ctx.lineTo(47, 33);
  ctx.moveTo(47, 19);
  ctx.lineTo(33, 33);
  ctx.stroke();

  // Mode Tabs (Nghe / Đọc) in center
  const tabW = 200;
  const tabH = 34;
  const tabX = w / 2 - tabW / 2;
  const tabY = 9;
  ctx.fillStyle = '#f0f4ff';
  drawRoundRect(ctx, tabX, tabY, tabW, tabH, 17);
  ctx.fill();

  // Active tab 'Đọc' background
  ctx.fillStyle = '#ffffff';
  drawRoundRect(ctx, tabX + tabW / 2 - 2, tabY + 2, tabW / 2, tabH - 4, 15);
  ctx.fill();

  ctx.font = '800 13px "Arial"';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';
  ctx.fillStyle = '#888888';
  ctx.fillText('🎧 Nghe', tabX + tabW / 4, tabY + tabH / 2);
  ctx.fillStyle = '#4f9cf9';
  ctx.fillText('📖 Đọc', tabX + (tabW * 3) / 4 - 2, tabY + tabH / 2);

  // Page index on right
  ctx.font = '800 14px "Arial"';
  ctx.fillStyle = '#888888';
  ctx.textAlign = 'right';
  ctx.fillText(`${currentPage + 1} / ${totalPages}`, w - 40, 26);

  // 2. Progress Bar
  ctx.fillStyle = '#e8e8e8';
  ctx.fillRect(0, 52, w, 6);
  const progPct = totalPages > 1 ? currentPage / (totalPages - 1) : 1;
  ctx.fillStyle = '#4f9cf9';
  ctx.fillRect(0, 52, w * progPct, 6);

  // 3. Draw gradient background matching .reader styles (y=58 to y=640)
  const bgGrad = ctx.createLinearGradient(0, 58, 0, 640);
  bgGrad.addColorStop(0, '#bfdbfe');
  bgGrad.addColorStop(0.4, '#dbeafe');
  bgGrad.addColorStop(0.7, '#e0f2fe');
  bgGrad.addColorStop(1, '#ecfdf5');
  ctx.fillStyle = bgGrad;
  ctx.fillRect(0, 58, w, 582);

  // Background decals
  ctx.font = '48px Arial';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  // Draw Sun
  ctx.fillText('☀️', w - 100, 110);

  // Draw Clouds
  ctx.fillText('☁️', 60, 120);
  ctx.fillText('☁️', w - 260, 140);

  // Draw Balloons
  ctx.fillText('🎈', 50, 600);
  ctx.fillText('🎈', w - 80, 550);

  // Draw Stars
  ctx.font = '24px Arial';
  ctx.fillText('⭐', 120, 240);
  ctx.fillText('✨', w - 160, 220);
  ctx.fillText('⭐', 140, 500);
  ctx.fillText('✨', w - 110, 480);

  // Draw Rainbow Arc
  ctx.save();
  ctx.strokeStyle = 'rgba(248, 113, 113, 0.15)';
  ctx.lineWidth = 16;
  ctx.beginPath();
  ctx.arc(w / 2, -40, 280, 0, Math.PI);
  ctx.stroke();

  ctx.strokeStyle = 'rgba(251, 191, 36, 0.12)';
  ctx.lineWidth = 16;
  ctx.beginPath();
  ctx.arc(w / 2, -40, 296, 0, Math.PI);
  ctx.stroke();

  ctx.strokeStyle = 'rgba(134, 239, 172, 0.11)';
  ctx.lineWidth = 16;
  ctx.beginPath();
  ctx.arc(w / 2, -40, 312, 0, Math.PI);
  ctx.stroke();
  ctx.restore();

  // Draw Ground flowers
  ctx.font = '22px Arial';
  const groundItems = ['🌸', '🌿', '🌺', '🍀', '🌼', '🌿', '🌸', '🍀', '🌺'];
  const itemSpacing = w / (groundItems.length + 1);
  groundItems.forEach((emoji, i) => {
    ctx.fillText(emoji, itemSpacing * (i + 1), 630);
  });

  // 4. White Card Container in center
  const cardX = 220; // leaves space on left for camera mirror
  const cardY = 88;
  const cardW = w - cardX - 100; // leaves 100px margin on right
  const cardH = 520;

  ctx.save();
  ctx.shadowColor = 'rgba(0, 0, 0, 0.06)';
  ctx.shadowBlur = 18;
  ctx.shadowOffsetY = 6;
  ctx.fillStyle = '#ffffff';
  drawRoundRect(ctx, cardX, cardY, cardW, cardH, 20);
  ctx.fill();
  ctx.restore();

  // 5. Draw Book Layouts
  if (page) {
    const isOneImage = page.type === 'multi_line_one_image';
    const isFullImage = page.type === 'multi_line_one_image_full';

    if (isOneImage && page.page_image_url) {
      // Image at top-center of card
      const img = getCachedImage(page.page_image_url);
      if (img && img.complete && img.naturalWidth > 0) {
        const imgH = 180;
        const imgW = (img.naturalWidth / img.naturalHeight) * imgH;
        const imgX = cardX + (cardW - imgW) / 2;
        const imgY = cardY + 40;
        ctx.drawImage(img, imgX, imgY, imgW, imgH);
      }

      const startY = cardY + 280;
      const lines = page.lines || [];
      const lineSpacing = 50;

      lines.forEach((line, li) => {
        const lineY = startY + li * lineSpacing;

        // Draw active line light-yellow highlighted row
        if (activeLine === li) {
          ctx.fillStyle = 'rgba(254, 243, 199, 0.6)';
          drawRoundRect(ctx, cardX + 20, lineY - 24, cardW - 40, 48, 12);
          ctx.fill();
        }

        drawLineText(
          ctx,
          line,
          li,
          cardX + cardW / 2,
          lineY,
          true,
          activeLine,
          activeWord
        );
      });
    } else if (isFullImage && page.page_image_url) {
      // Full width image at the top of the card
      const img = getCachedImage(page.page_image_url);
      if (img && img.complete && img.naturalWidth > 0) {
        const imgH = 220;
        ctx.save();
        ctx.beginPath();
        ctx.moveTo(cardX + 20, cardY);
        ctx.lineTo(cardX + cardW - 20, cardY);
        ctx.quadraticCurveTo(cardX + cardW, cardY, cardX + cardW, cardY + 20);
        ctx.lineTo(cardX + cardW, cardY + imgH);
        ctx.lineTo(cardX, cardY + imgH);
        ctx.lineTo(cardX, cardY + 20);
        ctx.quadraticCurveTo(cardX, cardY, cardX + 20, cardY);
        ctx.closePath();
        ctx.clip();
        ctx.drawImage(img, cardX, cardY, cardW, imgH);
        ctx.restore();
      }

      const startY = cardY + 270;
      const lines = page.lines || [];
      const lineSpacing = 52;

      lines.forEach((line, li) => {
        const lineY = startY + li * lineSpacing;

        // Draw active line light-yellow highlighted row
        if (activeLine === li) {
          ctx.fillStyle = 'rgba(254, 243, 199, 0.6)';
          drawRoundRect(ctx, cardX + 20, lineY - 24, cardW - 40, 48, 12);
          ctx.fill();
        }

        const speakerX = cardX + 50;
        ctx.fillStyle = activeLine === li ? '#dbeafe' : '#eff6ff';
        ctx.beginPath();
        ctx.arc(speakerX, lineY, 15, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#4f9cf9';
        ctx.beginPath();
        ctx.moveTo(speakerX - 3, lineY - 5);
        ctx.lineTo(speakerX + 6, lineY);
        ctx.lineTo(speakerX - 3, lineY + 5);
        ctx.fill();

        drawLineText(
          ctx,
          line,
          li,
          speakerX + 30,
          lineY,
          false,
          activeLine,
          activeWord
        );

        const rightX = cardX + cardW - 60;
        if (line.image_type !== 'upload' && line.image_path) {
          ctx.font = '30px Arial';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(line.image_path, rightX, lineY);
        }
      });
    } else {
      // Default MultiLine Layout (Letter badge + centered lines)
      if (page.letter) {
        const badgeX = cardX + 24;
        const badgeY = cardY + 24;
        const badgeW = 60;
        const badgeH = 60;

        ctx.fillStyle = '#a8dfc9';
        drawRoundRect(ctx, badgeX, badgeY, badgeW, badgeH, 12);
        ctx.fill();

        ctx.fillStyle = '#ffffff';
        ctx.strokeStyle = '#1e2d6b';
        ctx.lineWidth = 2.5;
        drawRoundRect(ctx, badgeX + 6, badgeY + 6, badgeW - 12, badgeH - 12, 8);
        ctx.fill();
        ctx.stroke();

        ctx.fillStyle = page.color || '#e74c3c';
        ctx.font = 'bold 18px "Baloo 2", sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(page.letter, badgeX + badgeW / 2, badgeY + badgeH / 2);
      }

      const lines = page.lines || [];
      const totalLines = lines.length;

      let startY, lineSpacing;
      if (page.letter) {
        const availH = cardH - 150; // remaining height below badge (approx. 370px)
        lineSpacing =
          totalLines > 1 ? Math.min(52, availH / (totalLines - 1)) : 52;
        const linesTotalH = (totalLines - 1) * lineSpacing;
        startY = cardY + 110 + (availH - linesTotalH) / 2;
      } else {
        const availH = cardH - 80; // center lines in the entire card height
        lineSpacing =
          totalLines > 1 ? Math.min(62, availH / (totalLines - 1)) : 62;
        const linesTotalH = (totalLines - 1) * lineSpacing;
        startY = cardY + 40 + (availH - linesTotalH) / 2;
      }

      lines.forEach((line, li) => {
        const lineY = startY + li * lineSpacing;

        // Draw active line light-yellow highlighted row
        if (activeLine === li) {
          ctx.fillStyle = 'rgba(254, 243, 199, 0.6)';
          drawRoundRect(ctx, cardX + 20, lineY - 24, cardW - 40, 48, 12);
          ctx.fill();
        }

        const speakerX = cardX + 50;
        ctx.fillStyle = activeLine === li ? '#dbeafe' : '#eff6ff';
        ctx.beginPath();
        ctx.arc(speakerX, lineY, 15, 0, Math.PI * 2);
        ctx.fill();

        ctx.fillStyle = '#4f9cf9';
        ctx.beginPath();
        ctx.moveTo(speakerX - 3, lineY - 5);
        ctx.lineTo(speakerX + 6, lineY);
        ctx.lineTo(speakerX - 3, lineY + 5);
        ctx.fill();

        drawLineText(
          ctx,
          line,
          li,
          speakerX + 32,
          lineY,
          false,
          activeLine,
          activeWord
        );

        const rightX = cardX + cardW - 60;
        if (line.image_type !== 'upload' && line.image_path) {
          ctx.font = '30px Arial';
          ctx.textAlign = 'center';
          ctx.textBaseline = 'middle';
          ctx.fillText(line.image_path, rightX, lineY);
        } else if (line.image_type === 'upload' && line.image_url) {
          const lineImg = getCachedImage(line.image_url);
          if (lineImg && lineImg.complete && lineImg.naturalWidth > 0) {
            ctx.drawImage(lineImg, rightX - 18, lineY - 18, 36, 36);
          }
        }
      });
    }
  }

  // 6. Draw Footer Controls (Mock) - 80px height
  ctx.fillStyle = '#ffffff';
  ctx.fillRect(0, 640, w, 80);

  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 2;
  ctx.beginPath();
  ctx.moveTo(0, 640);
  ctx.lineTo(w, 640);
  ctx.stroke();

  // Circle buttons
  const ctrlY = 680;

  // Prev button
  ctx.fillStyle = '#ffffff';
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.arc(w / 2 - 60, ctrlY, 18, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  ctx.strokeStyle = '#555555';
  ctx.lineWidth = 2.5;
  ctx.beginPath();
  ctx.moveTo(w / 2 - 57, ctrlY - 6);
  ctx.lineTo(w / 2 - 63, ctrlY);
  ctx.lineTo(w / 2 - 57, ctrlY + 6);
  ctx.stroke();

  // Play button
  ctx.fillStyle = isReading ? '#ffffff' : '#4f9cf9';
  ctx.strokeStyle = isReading ? '#4f9cf9' : '#4f9cf9';
  ctx.beginPath();
  ctx.arc(w / 2, ctrlY, 22, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  if (isReading) {
    // Pause icon
    ctx.fillStyle = '#4f9cf9';
    ctx.fillRect(w / 2 - 5, ctrlY - 7, 3, 14);
    ctx.fillRect(w / 2 + 2, ctrlY - 7, 3, 14);
  } else {
    // Play icon
    ctx.fillStyle = '#ffffff';
    ctx.beginPath();
    ctx.moveTo(w / 2 - 3, ctrlY - 7);
    ctx.lineTo(w / 2 + 7, ctrlY);
    ctx.lineTo(w / 2 - 3, ctrlY + 7);
    ctx.fill();
  }

  // Next button
  ctx.fillStyle = '#ffffff';
  ctx.strokeStyle = '#e8e8e8';
  ctx.lineWidth = 1.5;
  ctx.beginPath();
  ctx.arc(w / 2 + 60, ctrlY, 18, 0, Math.PI * 2);
  ctx.fill();
  ctx.stroke();

  ctx.strokeStyle = '#555555';
  ctx.lineWidth = 2.5;
  ctx.beginPath();
  ctx.moveTo(w / 2 + 57, ctrlY - 6);
  ctx.lineTo(w / 2 + 63, ctrlY);
  ctx.lineTo(w / 2 + 57, ctrlY + 6);
  ctx.stroke();

  // Draw Speed Buttons in footer on the right
  const speedLabels = [
    { label: 'Chậm', v: 750 },
    { label: 'Vừa', v: 500 },
    { label: 'Nhanh', v: 300 },
  ];
  ctx.font = 'bold 12px Arial';
  ctx.textAlign = 'center';
  ctx.textBaseline = 'middle';

  let speedStartX = w - 240;
  const speedW = 50;
  const speedH = 24;

  speedLabels.forEach(sObj => {
    const isActive = readSpeed === sObj.v;

    if (isActive) {
      ctx.fillStyle = '#4f9cf9';
      drawRoundRect(
        ctx,
        speedStartX - 4,
        ctrlY - speedH / 2,
        speedW + 8,
        speedH,
        12
      );
      ctx.fill();
      ctx.fillStyle = '#ffffff';
    } else {
      ctx.fillStyle = '#ffffff';
      ctx.strokeStyle = '#e8e8e8';
      ctx.lineWidth = 1;
      drawRoundRect(
        ctx,
        speedStartX - 4,
        ctrlY - speedH / 2,
        speedW + 8,
        speedH,
        12
      );
      ctx.fill();
      ctx.stroke();
      ctx.fillStyle = '#888888';
    }
    ctx.fillText(sObj.label, speedStartX + speedW / 2, ctrlY);
    speedStartX += speedW + 16;
  });

  // 7. Draw Circular Webcam Video Overlay or Avatar (on left side)
  const diameter = 130;
  const radius = diameter / 2;
  const camX = 50;
  const camY = 160;

  if (cameraEnabled && cameraVideo && cameraVideo.readyState >= 2) {
    ctx.save();
    ctx.beginPath();
    ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
    ctx.closePath();
    ctx.clip();

    ctx.translate(camX + diameter, camY);
    ctx.scale(-1, 1);
    ctx.drawImage(cameraVideo, 0, 0, diameter, diameter);
    ctx.restore();

    ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
    ctx.lineWidth = 4;
    ctx.beginPath();
    ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
    ctx.stroke();
  } else {
    // Draw avatar circle if camera is off
    const avatarImg = getCachedImage(avatarSrcVal);
    if (avatarImg && avatarImg.complete && avatarImg.naturalWidth > 0) {
      ctx.save();
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
      ctx.closePath();
      ctx.clip();
      ctx.drawImage(avatarImg, camX, camY, diameter, diameter);
      ctx.restore();

      ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
      ctx.lineWidth = 4;
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
      ctx.stroke();
    } else {
      ctx.fillStyle = '#0f172a';
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius, 0, Math.PI * 2);
      ctx.fill();

      ctx.strokeStyle = 'rgba(255, 255, 255, 0.9)';
      ctx.lineWidth = 4;
      ctx.beginPath();
      ctx.arc(camX + radius, camY + radius, radius - 2, 0, Math.PI * 2);
      ctx.stroke();
    }
  }
}

function drawCanvasFrame(
  ctx,
  canvas,
  page,
  activeLine,
  activeWord,
  cameraVideo,
  cameraEnabled,
  isReading,
  currentPage,
  totalPages,
  readSpeed,
  avatarSrcVal
) {
  if (canvas.width < canvas.height) {
    drawCanvasFrameMobile(
      ctx,
      canvas,
      page,
      activeLine,
      activeWord,
      cameraVideo,
      cameraEnabled,
      isReading,
      currentPage,
      totalPages,
      readSpeed,
      avatarSrcVal
    );
  } else {
    drawCanvasFrameDesktop(
      ctx,
      canvas,
      page,
      activeLine,
      activeWord,
      cameraVideo,
      cameraEnabled,
      isReading,
      currentPage,
      totalPages,
      readSpeed,
      avatarSrcVal
    );
  }
}

function getSupportedMimeType() {
  const types = [
    'video/mp4;codecs=h264,aac',
    'video/mp4;codecs=h264',
    'video/mp4',
    'video/webm;codecs=vp9,opus',
    'video/webm;codecs=vp8,opus',
    'video/webm',
  ];
  for (const type of types) {
    if (MediaRecorder.isTypeSupported(type)) {
      return type;
    }
  }
  return '';
}

async function startRecording() {
  cameraError.value = '';
  recordChunks = [];
  elapsedSeconds.value = 0;

  // 1. Get audio microphone stream
  let micStream = null;
  try {
    micStream = await navigator.mediaDevices.getUserMedia({ audio: true });
  } catch (err) {
    cameraError.value = 'Bạn cần cấp quyền truy cập micro để ghi âm.';
    return;
  }

  activeMicStream = micStream;

  // 2. Setup canvas based on layout (720x1280 for mobile, 1280x720 for desktop)
  const canvas = document.createElement('canvas');
  if (isMobileLayout.value) {
    canvas.width = 720;
    canvas.height = 1280;
  } else {
    canvas.width = 1280;
    canvas.height = 720;
  }
  const ctx = canvas.getContext('2d');

  // Pre-fetch images to cache immediately
  prefetchPageImages(props.page);

  // 3. Animation frame loop (30 FPS for smooth video)
  const fps = 30;
  const intervalMs = 1000 / fps;
  const tick = () => {
    const videoEl = cameraPreviewRef.value;
    drawCanvasFrame(
      ctx,
      canvas,
      props.page,
      props.activeLine,
      props.activeWord,
      videoEl,
      cameraEnabled.value,
      props.isReading,
      props.currentPage,
      props.totalPages,
      props.readSpeed,
      avatarSrc.value
    );
  };

  tick();
  canvasIntervalId = setInterval(tick, intervalMs);

  // 4. Capture canvas video stream
  const canvasStream = canvas.captureStream(fps);
  activeCanvasStream = canvasStream;

  const videoTrack = canvasStream.getVideoTracks()[0];
  const audioTrack = micStream.getAudioTracks()[0];

  mixedStream = new MediaStream([videoTrack, audioTrack]);

  // 5. Initialize MediaRecorder with resolution quality and device fallbacks
  const mimeType = getSupportedMimeType();
  const isMp4 = mimeType.includes('mp4');
  const extension = isMp4 ? 'mp4' : 'webm';

  const recOptions = {
    videoBitsPerSecond: 2500000, // 2.5 Mbps for crisp HD text and visuals
  };
  if (mimeType) {
    recOptions.mimeType = mimeType;
  }

  try {
    mediaRecorder = new MediaRecorder(mixedStream, recOptions);
  } catch (e) {
    mediaRecorder = new MediaRecorder(mixedStream);
  }

  mediaRecorder.ondataavailable = e => {
    if (e.data && e.data.size > 0) {
      recordChunks.push(e.data);
    }
  };

  mediaRecorder.onstop = () => {
    // Stop tracks after recording ends to ensure final frames and audio are saved cleanly without truncation
    if (activeMicStream) {
      activeMicStream.getTracks().forEach(t => t.stop());
      activeMicStream = null;
    }
    if (activeCanvasStream) {
      activeCanvasStream.getTracks().forEach(t => t.stop());
      activeCanvasStream = null;
    }

    const blob = new Blob(recordChunks, { type: mimeType || 'video/webm' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url;
    a.download = `reading-record-${props.page?.letter || 'page'}-${Date.now()}.${extension}`;
    document.body.appendChild(a);
    a.click();
    document.body.removeChild(a);
    URL.revokeObjectURL(url);
  };

  mediaRecorder.start();
  isRecording.value = true;

  timerIntervalId = setInterval(() => {
    elapsedSeconds.value++;
  }, 1000);
}

function stopRecording() {
  if (mediaRecorder && mediaRecorder.state !== 'inactive') {
    mediaRecorder.stop();
  }
  if (canvasIntervalId) {
    clearInterval(canvasIntervalId);
    canvasIntervalId = null;
  }
  if (timerIntervalId) {
    clearInterval(timerIntervalId);
    timerIntervalId = null;
  }
  isRecording.value = false;
}

function toggleRecordingState() {
  if (isRecording.value) {
    stopRecording();
  } else {
    startRecording();
  }
}

function formatTime(sec) {
  const m = Math.floor(sec / 60);
  const s = sec % 60;
  return `${m}:${s < 10 ? '0' : ''}${s}`;
}

onBeforeUnmount(() => {
  stopCamera();
  stopRecording();
  if (typeof window !== 'undefined') {
    window.removeEventListener('resize', updateLayoutState);
  }
});
</script>

<style scoped>
.dub-cam-zone {
  position: absolute;
  top: 16px;
  left: 40px;
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 6px;
  z-index: 20;
}

.dub-cam-wrap {
  display: flex;
  flex-direction: column;
  align-items: center;
  gap: 5px;
}

.dub-cam-circle {
  width: 120px;
  height: 120px;
  border-radius: 50%;
  overflow: hidden;
  background: #0f172a;
  border: 3px solid rgba(255, 255, 255, 0.82);
  box-shadow: 0 4px 18px rgba(0, 0, 0, 0.38);
  flex-shrink: 0;
  position: relative;
}

.dub-cam-circle__video {
  width: 100%;
  height: 100%;
  object-fit: cover;
  transform: scaleX(-1);
  display: block;
}

.dub-cam-circle__avatar {
  width: 100%;
  height: 100%;
  object-fit: cover;
  display: block;
}

.dub-cam-circle__overlay {
  position: absolute;
  bottom: 10px;
  left: 50%;
  transform: translateX(-50%);
  border: none;
  border-radius: 20px;
  padding: 3px 10px;
  font-size: 0.6rem;
  font-weight: 700;
  cursor: pointer;
  white-space: nowrap;
  letter-spacing: 0.03em;
  transition:
    background 0.15s,
    color 0.15s;
  z-index: 2;
}

.dub-cam-off-btn {
  background: rgba(20, 20, 30, 0.55);
  color: rgba(255, 255, 255, 0.85);
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}
.dub-cam-off-btn:hover {
  background: rgba(220, 38, 38, 0.75);
  color: #fff;
}

.dub-cam-live-btn {
  background: rgba(59, 130, 246, 0.82);
  color: #fff;
  backdrop-filter: blur(4px);
  -webkit-backdrop-filter: blur(4px);
}
.dub-cam-live-btn:hover {
  background: rgba(37, 99, 235, 0.95);
}

/* Screen recording button styles */
.dub-rec-btn {
  margin-top: 6px;
  background: #ef4444;
  color: #fff;
  border: none;
  border-radius: 20px;
  padding: 6px 14px;
  font-size: 0.75rem;
  font-weight: 800;
  cursor: pointer;
  display: flex;
  align-items: center;
  gap: 6px;
  box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
  transition: all 0.2s;
  font-family: inherit;
}
.dub-rec-btn:hover {
  background: #dc2626;
  transform: translateY(-1px);
}
.dub-rec-btn--recording {
  background: #374151;
  box-shadow: 0 4px 12px rgba(55, 65, 81, 0.3);
  animation: rec-pulse 1.5s infinite;
}
.dub-rec-btn__dot {
  width: 8px;
  height: 8px;
  border-radius: 50%;
  background: #fff;
}
.dub-rec-btn--recording .dub-rec-btn__dot {
  background: #ef4444;
}

@keyframes rec-pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.04);
  }
  100% {
    transform: scale(1);
  }
}

.dub-toast {
  position: fixed;
  bottom: 80px;
  left: 50%;
  transform: translateX(-50%);
  background: rgba(15, 15, 20, 0.92);
  color: #fff;
  padding: 10px 16px;
  border-radius: 14px;
  font-size: 0.8rem;
  display: flex;
  align-items: center;
  gap: 8px;
  max-width: calc(100vw - 32px);
  z-index: 9999;
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  box-shadow: 0 4px 20px rgba(0, 0, 0, 0.4);
}

.dub-cam-fade-enter-active,
.dub-cam-fade-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}
.dub-cam-fade-enter-from,
.dub-cam-fade-leave-to {
  opacity: 0;
  transform: scale(0.85);
}

.dub-toast-enter-active,
.dub-toast-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s ease;
}
.dub-toast-enter-from,
.dub-toast-leave-to {
  opacity: 0;
  transform: translateX(-50%) translateY(8px);
}

@media (min-width: 768px) {
  .dub-cam-zone {
    top: 24px;
    left: 48px;
  }
  .dub-cam-circle {
    width: 150px;
    height: 150px;
  }
  .dub-rec-btn {
    padding: 8px 16px;
    font-size: 0.8rem;
  }
}

/* Mobile / tablet nhỏ */
@media (max-width: 767px) {
  .dub-cam-zone {
    top: 6px;
    right: 16px;
    left: auto;
    transform: translateY(-24px);
  }

  .dub-cam-circle {
    width: 76px;
    height: 76px;
    border-width: 2.5px;
    box-shadow: 0 3px 12px rgba(0, 0, 0, 0.25);
  }

  .dub-cam-circle__video {
    height: 118%;
    object-position: center 22%;
    transform: scaleX(-1) translateY(-10%);
  }

  .dub-rec-btn {
    padding: 4px 10px;
    font-size: 0.7rem;
    margin-top: 4px;
  }
}
</style>
