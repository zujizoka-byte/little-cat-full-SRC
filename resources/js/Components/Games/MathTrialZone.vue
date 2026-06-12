<template>
  <section id="math-trial" class="relative py-6">
    <DubbingCameraRecorder
      v-if="state !== 'MENU'"
      file-name-prefix="math-trial-record"
      mode="canvas"
      layout="math"
      :draw-callback="drawMathCustom"
    />
    <Transition name="tz-slide" mode="out-in">
      <!-- ══ MENU ════════════════════════════════════════════════ -->
      <div v-if="state === 'MENU'" key="menu" class="px-2">
        <div v-if="!hideHeader" class="mb-4">
          <div
            class="inline-flex items-center gap-1.5 rounded-full border border-pink-200 bg-white px-3 py-1 text-sm font-black text-pink-500"
          >
            🎮 Trải nghiệm học toán trên Little Cat
          </div>
        </div>

        <!-- Game type cards — compact icon grid -->
        <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
          <button
            v-for="(mode, i) in TRIAL_MODES"
            :key="mode.id"
            type="button"
            class="group flex flex-col items-center gap-2 rounded-2xl border-2 bg-white py-4 px-2 shadow-sm transition-all duration-150 hover:scale-[1.05] hover:shadow-md active:scale-95"
            :class="mode.borderClass"
            @click="startGame(i)"
          >
            <div
              class="flex h-14 w-14 items-center justify-center rounded-2xl text-3xl shadow-sm"
              :style="{ background: mode.headerGradient }"
            >
              {{ mode.emoji }}
            </div>
            <span
              class="text-center text-sm font-black leading-tight text-gray-700"
              >{{ mode.shortTitle }}</span
            >
          </button>

          <!-- Học nhiều hơn -->
          <button
            type="button"
            class="group flex flex-col items-center gap-2 rounded-2xl border-2 border-pink-300 bg-white py-4 px-2 shadow-sm transition-all duration-150 hover:scale-[1.05] hover:shadow-md active:scale-95"
            @click="showVipModal = true"
          >
            <div
              class="flex h-14 w-14 items-center justify-center rounded-2xl shadow-sm"
              style="background: linear-gradient(135deg, #ff4d9e, #ff8830)"
            >
              <span class="flex items-center gap-0.5">
                <span
                  class="block h-2 w-2 rounded-full bg-white opacity-60"
                ></span>
                <span
                  class="block h-2 w-2 rounded-full bg-white opacity-80"
                ></span>
                <span class="block h-2 w-2 rounded-full bg-white"></span>
              </span>
            </div>
            <span
              class="text-center text-sm font-black leading-tight text-pink-600"
              >Học nhiều hơn</span
            >
          </button>
        </div>
      </div>

      <!-- ══ PLAYING / RESULT ════════════════════════════════════ -->
      <div v-else key="playing" class="px-2">
        <!-- Top bar: back + progress + score -->
        <div class="mb-2 flex items-center gap-2">
          <button
            type="button"
            class="shrink-0 rounded-full border border-gray-200 bg-white p-2 text-gray-500 transition hover:bg-gray-50"
            @click="backToMenu"
          >
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M15 19l-7-7 7-7"
              ></path>
            </svg>
          </button>
          <div class="flex flex-1 items-center gap-2">
            <div class="h-2 flex-1 overflow-hidden rounded-full bg-gray-100">
              <div
                class="h-full rounded-full transition-all duration-500"
                :style="{
                  width: progressPct + '%',
                  background: 'linear-gradient(90deg,#ff4d9e,#ff8830)',
                }"
              ></div>
            </div>
            <span class="shrink-0 text-sm font-black text-gray-400"
              >{{ Math.min(questionNum + 1, TOTAL_QUESTIONS) }}/{{
                TOTAL_QUESTIONS
              }}</span
            >
          </div>
        </div>

        <!-- Game area -->
        <div class="relative">
          <!-- RESULT overlay -->
          <Transition name="tz-pop">
            <div
              v-if="state === 'RESULT'"
              class="overflow-hidden rounded-3xl border-2 border-yellow-200 bg-white shadow-xl"
            >
              <div
                class="px-5 py-4 text-center"
                :style="{
                  background: TRIAL_MODES[activeTabIndex].headerGradient,
                }"
              >
                <span class="text-4xl">{{ resultEmoji }}</span>
                <h3 class="mt-1 text-2xl font-black text-white">
                  {{ resultTitle }}
                </h3>
              </div>
              <div class="px-5 py-5 text-center">
                <div class="mb-3 flex justify-center gap-1 text-3xl">
                  <span
                    v-for="s in 3"
                    :key="s"
                    :class="s <= resultStars ? 'tz-star-pop' : 'opacity-20'"
                    :style="{ animationDelay: (s - 1) * 0.18 + 's' }"
                    >⭐</span
                  >
                </div>
                <div class="mb-1 text-4xl font-black text-gray-900">
                  {{ score
                  }}<span class="text-xl font-bold text-gray-400"
                    >/{{ TOTAL_QUESTIONS }}</span
                  >
                </div>
                <p class="mb-4 text-sm font-semibold text-gray-400">
                  {{ TRIAL_MODES[activeTabIndex].title }}
                </p>
                <div class="flex justify-center gap-2">
                  <button
                    type="button"
                    class="rounded-full px-5 py-2.5 text-base font-black text-white shadow transition hover:scale-105"
                    :style="{
                      background: TRIAL_MODES[activeTabIndex].headerGradient,
                    }"
                    @click="restartGame"
                  >
                    🔄 Chơi lại
                  </button>
                  <button
                    type="button"
                    class="rounded-full border-2 border-gray-200 bg-white px-5 py-2.5 text-base font-black text-gray-600 transition hover:scale-105"
                    @click="backToMenu"
                  >
                    🗂️ Dạng khác
                  </button>
                </div>
                <div class="mt-4 border-t border-gray-100 pt-3">
                  <a
                    :href="mathsHref"
                    class="inline-flex items-center gap-1.5 rounded-full px-5 py-2.5 text-base font-black text-white shadow-md shadow-pink-100 transition hover:scale-105"
                    style="background: linear-gradient(90deg, #ff4d9e, #ff8830)"
                    >🌟 Đăng ký học đầy đủ</a
                  >
                </div>
              </div>
            </div>
          </Transition>

          <!-- Game component -->
          <div v-if="state === 'PLAYING'" class="relative w-full">
            <component
              :is="TRIAL_MODES[activeTabIndex].component"
              v-bind="activeModeProps"
              :key="gameKey"
              @correct="onCorrect"
              @wrong="onWrong"
              @next="onNext"
            />
            <!-- Limit overlay: intercepts clicks after daily trial limit -->
            <div
              v-if="limitReached"
              class="absolute inset-0 z-20 cursor-pointer rounded-3xl"
              @click="showVipModal = true"
            />
          </div>
        </div>
      </div>
    </Transition>

    <!-- ══ VIP MODAL ══════════════════════════════════════════════ -->
    <Transition name="tz-vip">
      <div
        v-if="showVipModal"
        class="fixed inset-0 z-50 flex items-center justify-center px-4"
        @click.self="showVipModal = false"
      >
        <!-- Backdrop -->
        <div
          class="absolute inset-0 bg-black/40 backdrop-blur-sm"
          @click="showVipModal = false"
        />

        <!-- Card -->
        <div
          class="relative w-full max-w-sm overflow-hidden rounded-3xl bg-white shadow-2xl"
        >
          <!-- Gradient header -->
          <div
            class="px-6 pt-8 pb-6 text-center"
            style="background: linear-gradient(135deg, #ff4d9e, #ff8830)"
          >
            <div
              class="mx-auto mb-3 flex h-16 w-16 items-center justify-center rounded-2xl bg-white/20 text-4xl shadow-inner"
            >
              🔒
            </div>
            <h3 class="text-2xl font-black text-white">Hết lượt thử!</h3>
          </div>

          <!-- Body -->
          <div class="px-6 py-6 text-center">
            <p class="mb-1 text-base font-black text-gray-800">
              Nâng cấp VIP để học không giới hạn
            </p>
            <p class="mb-5 text-sm font-medium text-gray-500">
              Truy cập toàn bộ bài toán, lưu kết quả & theo dõi tiến trình
            </p>

            <div class="mb-3 flex flex-col gap-2">
              <div
                class="flex items-center gap-2 rounded-xl bg-pink-50 px-4 py-2.5 text-sm font-semibold text-pink-700"
              >
                <span>✅</span> Không giới hạn làm bài
              </div>
              <div
                class="flex items-center gap-2 rounded-xl bg-orange-50 px-4 py-2.5 text-sm font-semibold text-orange-700"
              >
                <span>✅</span> Lưu lịch sử & báo cáo học tập
              </div>
              <div
                class="flex items-center gap-2 rounded-xl bg-yellow-50 px-4 py-2.5 text-sm font-semibold text-yellow-700"
              >
                <span>✅</span> Tất cả dạng toán nâng cao
              </div>
            </div>

            <a
              :href="learnMoreHref"
              class="mt-2 inline-flex w-full items-center justify-center rounded-2xl py-3.5 text-base font-black text-white shadow-lg transition hover:scale-[1.02] active:scale-95"
              style="background: linear-gradient(135deg, #ff4d9e, #ff8830)"
            >
              🌟 Nâng cấp VIP ngay
            </a>

            <button
              type="button"
              class="mt-3 w-full rounded-2xl border border-gray-200 bg-white py-2.5 text-sm font-semibold text-gray-500 transition hover:bg-gray-50"
              @click="showVipModal = false"
            >
              Đóng
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import MathematicsOfQuantity from '@/Components/Games/MathematicsOfQuantity.vue';
import MathematicsOfQuantityAddition from '@/Components/Games/MathematicsOfQuantity/MathematicsOfQuantityAddition.vue';
import MathematicsOfQuantitySubtraction from '@/Components/Games/MathematicsOfQuantity/MathematicsOfQuantitySubtraction.vue';
import MathematicsOfQuantityComparing from '@/Components/Games/MathematicsOfQuantity/MathematicsOfQuantityComparing.vue';
import MathematicsOfQuantityMissingArithmetic from '@/Components/Games/MathematicsOfQuantity/MathematicsOfQuantityMissingArithmetic.vue';
import AdditionAndSubtraction from '@/Components/Games/AdditionAndSubtraction.vue';
import MathTrialReading from '@/Components/Games/MathTrialReading.vue';
import DubbingCameraRecorder from '@/Components/DubbingCameraRecorder.vue';
import {
  drawMathCanvasFrame,
  initGlobalAudioContext,
} from './mathCanvasHelper.js';
import { route } from 'ziggy-js';

const page = usePage();

const props = defineProps({
  gameSlug: {
    type: String,
    default: '',
  },
  hideHeader: {
    type: Boolean,
    default: false,
  },
  unlimited: {
    type: Boolean,
    default: false,
  },
});

// ── Constants ─────────────────────────────────────────────────────────────────
const TOTAL_QUESTIONS = 20;

const TRIAL_MODES = [
  {
    id: 'sequence',
    emoji: '📊',
    title: 'Dãy Số Quy Luật',
    shortTitle: 'Học đếm',
    desc: 'Tìm số tiếp theo trong dãy số theo quy luật tăng/giảm dần.',
    badge: 'Trung bình',
    headerGradient: 'linear-gradient(135deg,#a855f7,#ec4899)',
    borderClass: 'border-purple-200',
    badgeClass: 'bg-purple-50 text-purple-600 border-purple-200',
    component: MathematicsOfQuantity,
    props: { mode: 'sequence' },
  },
  {
    id: 'count',
    emoji: '🔢',
    title: 'Đếm Số Lượng',
    shortTitle: 'Đếm số',
    desc: 'Đếm đồ vật trong hình và chọn đáp án đúng. Luyện tư duy số học từ sớm!',
    badge: 'Cơ bản',
    headerGradient: 'linear-gradient(135deg,#2244ee,#7aa8ff)',
    borderClass: 'border-blue-200',
    badgeClass: 'bg-blue-50 text-blue-600 border-blue-200',
    component: MathematicsOfQuantity,
    props: { mode: 'count' },
  },
  {
    id: 'missing-number',
    emoji: '❓',
    title: 'Missing Number',
    shortTitle: 'Missing Number',
    desc: 'Tìm số còn thiếu trong dãy số.',
    badge: 'Trung bình',
    headerGradient: 'linear-gradient(135deg,#06b6d4,#3b82f6)',
    borderClass: 'border-cyan-200',
    badgeClass: 'bg-cyan-50 text-cyan-600 border-cyan-200',
    component: MathematicsOfQuantity,
    props: { mode: 'sort' },
  },
  {
    id: 'add-easy',
    emoji: '➕',
    title: 'Cộng Trừ 0–5',
    shortTitle: 'Cộng 0–5',
    desc: 'Luyện phép cộng trừ với số nhỏ trong phạm vi 0 đến 5.',
    badge: 'Dễ',
    headerGradient: 'linear-gradient(135deg,#1db85d,#00b4d8)',
    borderClass: 'border-emerald-200',
    badgeClass: 'bg-emerald-50 text-emerald-600 border-emerald-200',
    component: MathematicsOfQuantityAddition,
    props: {},
  },
  {
    id: 'subtract-easy',
    emoji: '➖',
    title: 'Trừ 0–5',
    shortTitle: 'Trừ 0–5',
    desc: 'Luyện phép trừ với số nhỏ trong phạm vi 0 đến 5.',
    badge: 'Dễ',
    headerGradient: 'linear-gradient(135deg,#f43f5e,#fb923c)',
    borderClass: 'border-rose-200',
    badgeClass: 'bg-rose-50 text-rose-600 border-rose-200',
    component: MathematicsOfQuantitySubtraction,
    props: {},
  },
  {
    id: 'add-medium',
    emoji: '🔢',
    title: 'Cộng 5–10',
    shortTitle: 'Cộng 5–10',
    desc: 'Luyện phép cộng với số trong phạm vi 5 đến 10.',
    badge: 'Trung bình',
    headerGradient: 'linear-gradient(135deg,#0ea5e9,#6366f1)',
    borderClass: 'border-sky-200',
    badgeClass: 'bg-sky-50 text-sky-600 border-sky-200',
    component: MathematicsOfQuantityAddition,
    props: { max: 10 },
  },
  {
    id: 'comparing',
    emoji: '⚖️',
    title: 'So Sánh',
    shortTitle: 'So Sánh',
    desc: 'So sánh hai số và chọn dấu đúng.',
    badge: 'Cơ bản',
    headerGradient: 'linear-gradient(135deg,#8b5cf6,#06b6d4)',
    borderClass: 'border-violet-200',
    badgeClass: 'bg-violet-50 text-violet-600 border-violet-200',
    component: MathematicsOfQuantityComparing,
    props: {},
  },
  {
    id: 'find-hidden',
    emoji: '🔍',
    title: 'Tìm Ẩn Số 1–10',
    shortTitle: 'Ẩn số 1–10',
    desc: 'Điền số còn thiếu vào phép tính đúng. Rèn tư duy ngược!',
    badge: 'Trung bình',
    headerGradient: 'linear-gradient(135deg,#f59e0b,#ef4444)',
    borderClass: 'border-orange-200',
    badgeClass: 'bg-orange-50 text-orange-600 border-orange-200',
    component: MathematicsOfQuantityMissingArithmetic,
    props: { min: 1, max: 10 },
  },
  {
    id: 'find-hidden-hard',
    emoji: '🧩',
    title: 'Ẩn Số 20–100',
    shortTitle: 'Ẩn số 20–100',
    desc: 'Điền số còn thiếu trong phạm vi 20 đến 100.',
    badge: 'Khó',
    headerGradient: 'linear-gradient(135deg,#dc2626,#9333ea)',
    borderClass: 'border-red-200',
    badgeClass: 'bg-red-50 text-red-600 border-red-200',
    component: MathematicsOfQuantityMissingArithmetic,
    props: { min: 20, max: 100 },
  },
  {
    id: 'split',
    emoji: '🔀',
    title: 'Toán Tách',
    shortTitle: 'Toán tách',
    desc: 'Tách một số thành hai phần. Hiểu sâu về cấu tạo số!',
    badge: 'Cơ bản',
    headerGradient: 'linear-gradient(135deg,#ff8830,#ffd93d)',
    borderClass: 'border-yellow-200',
    badgeClass: 'bg-yellow-50 text-yellow-600 border-yellow-200',
    component: AdditionAndSubtraction,
    props: { mode: 'decompose', difficulty: 'easy', showHints: true },
  },
  {
    id: 'compose',
    emoji: '🤝',
    title: 'Toán Gộp',
    shortTitle: 'Toán gộp',
    desc: 'Gộp hai nhóm thành một tổng. Nền tảng của phép cộng!',
    badge: 'Cơ bản',
    headerGradient: 'linear-gradient(135deg,#ff4d9e,#ff8830)',
    borderClass: 'border-pink-200',
    badgeClass: 'bg-pink-50 text-pink-600 border-pink-200',
    component: AdditionAndSubtraction,
    props: { mode: 'compose', difficulty: 'medium', showHints: true },
  },
  {
    id: 'reading-rd1',
    emoji: '📖',
    title: 'Toán Lời Văn Cộng Trừ 0–5',
    shortTitle: 'Lời văn 0–5',
    desc: 'Đọc đề tiếng Anh và chọn đáp án số trong phạm vi 0–5.',
    badge: 'Mầm non',
    headerGradient: 'linear-gradient(135deg,#6366f1,#a855f7)',
    borderClass: 'border-indigo-200',
    badgeClass: 'bg-indigo-50 text-indigo-600 border-indigo-200',
    component: MathTrialReading,
    props: { levelKey: 'rd1', showHints: true },
  },
  {
    id: 'reading-rd2',
    emoji: '📚',
    title: 'Toán Lời Văn Cộng Trừ 0–10',
    shortTitle: 'Lời văn 0–10',
    desc: 'Bài toán một bước có lời văn trong phạm vi 0–10.',
    badge: 'Mầm non',
    headerGradient: 'linear-gradient(135deg,#4f46e5,#7c3aed)',
    borderClass: 'border-violet-200',
    badgeClass: 'bg-violet-50 text-violet-700 border-violet-200',
    component: MathTrialReading,
    props: { levelKey: 'rd2', showHints: true },
  },
  {
    id: 'reading-compare',
    emoji: '⚖️',
    title: 'So Sánh Có Lời Văn',
    shortTitle: 'So sánh có lời văn',
    desc: 'Đọc đề và so sánh hai lượng trong bài toán.',
    badge: 'Lớp 1',
    headerGradient: 'linear-gradient(135deg,#0d9488,#06b6d4)',
    borderClass: 'border-teal-200',
    badgeClass: 'bg-teal-50 text-teal-700 border-teal-200',
    component: MathTrialReading,
    props: { levelKey: 'rd5', showHints: true },
  },
  {
    id: 'missing-operation',
    emoji: '🔣',
    title: 'Chọn Phép Tính',
    shortTitle: 'Chọn phép tính',
    desc: 'Chọn dấu + hoặc − để hoàn thành phép tính.',
    badge: 'Nâng cao',
    headerGradient: 'linear-gradient(135deg,#f97316,#eab308)',
    borderClass: 'border-amber-200',
    badgeClass: 'bg-amber-50 text-amber-700 border-amber-200',
    component: MathematicsOfQuantity,
    props: { mode: 'missing-op', showHints: true },
  },
  {
    id: 'compare-expressions',
    emoji: '🧮',
    title: 'Chọn Phép So Sánh',
    shortTitle: 'Chọn phép so sánh',
    desc: 'So sánh hai biểu thức: chọn <, = hoặc >.',
    badge: 'Nâng cao',
    headerGradient: 'linear-gradient(135deg,#ec4899,#8b5cf6)',
    borderClass: 'border-fuchsia-200',
    badgeClass: 'bg-fuchsia-50 text-fuchsia-700 border-fuchsia-200',
    component: MathematicsOfQuantity,
    props: { mode: 'compare-expr', showHints: true },
  },
  {
    id: 'reading-multiply',
    emoji: '✖️',
    title: 'Phép Nhân Có Lời Văn',
    shortTitle: 'Phép nhân có lời văn',
    desc: 'Giải bài toán nhân có lời văn tiếng Anh.',
    badge: 'Lớp 2',
    headerGradient: 'linear-gradient(135deg,#7c3aed,#db2777)',
    borderClass: 'border-purple-200',
    badgeClass: 'bg-purple-50 text-purple-700 border-purple-200',
    component: MathTrialReading,
    props: { levelKey: 'rd8', showHints: true },
  },
];

const TOTAL_MODES = TRIAL_MODES.length;

const isAccessMath = computed(() => Boolean(page.props.isAccessMath));

const isUnlimited = computed(() => props.unlimited || isAccessMath.value);

const learnMoreHref = computed(() => {
  const slug = props.gameSlug || page.props.mathGameSlug || '';
  return slug ? route('maths.show', slug) : route('maths.index');
});

// ── Constants ─────────────────────────────────────────────────────────────────
const PLAY_LIMIT = 15;
const LS_KEY = 'math_trial_daily';

// ── localStorage helpers ──────────────────────────────────────────────────────
function todayStr() {
  return new Date().toISOString().slice(0, 10); // 'YYYY-MM-DD'
}

function loadDailyCount() {
  try {
    const raw = localStorage.getItem(LS_KEY);
    if (!raw) return 0;
    const { date, count } = JSON.parse(raw);
    return date === todayStr() ? count || 0 : 0;
  } catch {
    return 0;
  }
}

function saveDailyCount(count) {
  try {
    localStorage.setItem(LS_KEY, JSON.stringify({ date: todayStr(), count }));
  } catch {
    // ignore private mode errors
  }
}

// ── State ─────────────────────────────────────────────────────────────────────
const state = ref('MENU'); // 'MENU' | 'PLAYING' | 'RESULT'
const activeTabIndex = ref(0);
const questionNum = ref(0); // 0-based, increments on @next
const score = ref(0);
const gameKey = ref(0); // force remount on tab switch / restart
const totalAnswers = ref(loadDailyCount()); // khởi tạo từ localStorage theo ngày
const showVipModal = ref(false);

// ── Computed ──────────────────────────────────────────────────────────────────
const progressPct = computed(() =>
  Math.min(100, (questionNum.value / TOTAL_QUESTIONS) * 100)
);

const limitReached = computed(
  () => !isUnlimited.value && totalAnswers.value >= PLAY_LIMIT
);

const activeModeProps = computed(() => {
  const mode = TRIAL_MODES[activeTabIndex.value];
  const base = { ...(mode?.props ?? {}) };
  if (mode?.component === MathTrialReading) {
    base.gameSlug = props.gameSlug;
  }
  return base;
});

const resultStars = computed(() => {
  const pct = score.value / TOTAL_QUESTIONS;
  if (pct >= 0.9) return 3;
  if (pct >= 0.6) return 2;
  if (pct >= 0.3) return 1;
  return 0;
});

const resultEmoji = computed(() => {
  const stars = resultStars.value;
  if (stars === 3) return '🎉';
  if (stars === 2) return '😊';
  if (stars === 1) return '🙂';
  return '😅';
});

const resultTitle = computed(() => {
  const stars = resultStars.value;
  if (stars === 3) return 'Xuất sắc! Tuyệt vời!';
  if (stars === 2) return 'Khá tốt! Cố lên!';
  if (stars === 1) return 'Cần luyện thêm!';
  return 'Đừng nản, thử lại nhé!';
});

const resultMessage = computed(() => {
  const pct = Math.round((score.value / TOTAL_QUESTIONS) * 100);
  return `Đúng ${score.value}/${TOTAL_QUESTIONS} câu (${pct}%) — ${TRIAL_MODES[activeTabIndex.value].title}`;
});

// ── Actions ───────────────────────────────────────────────────────────────────
function startGame(index) {
  if (limitReached.value) {
    showVipModal.value = true;
    return;
  }
  activeTabIndex.value = index;
  questionNum.value = 0;
  score.value = 0;
  gameKey.value++;
  state.value = 'PLAYING';
}

function switchTab(index) {
  if (index === activeTabIndex.value && state.value === 'PLAYING') return;
  activeTabIndex.value = index;
  questionNum.value = 0;
  score.value = 0;
  gameKey.value++;
  state.value = 'PLAYING';
}

function restartGame() {
  questionNum.value = 0;
  score.value = 0;
  gameKey.value++;
  state.value = 'PLAYING';
}

function backToMenu() {
  state.value = 'MENU';
}

// ── Game event handlers ───────────────────────────────────────────────────────
function recordAnswer() {
  totalAnswers.value++;
  saveDailyCount(totalAnswers.value);
  if (limitReached.value) showVipModal.value = true;
}

function onCorrect() {
  score.value++;
  recordAnswer();
}

function onWrong() {
  recordAnswer();
}

function onNext() {
  questionNum.value++;
  if (questionNum.value >= TOTAL_QUESTIONS) {
    state.value = 'RESULT';
  }
}

function drawMathCustom(ctx, canvas, cameraVideo, cameraEnabled) {
  const modeId = TRIAL_MODES[activeTabIndex.value]?.id || '';
  drawMathCanvasFrame(ctx, canvas, cameraVideo, cameraEnabled, {
    levelName: TRIAL_MODES[activeTabIndex.value]?.title || 'Học Toán',
    score: score.value,
    questionCount: questionNum.value,
    questionsPerSession: TOTAL_QUESTIONS,
    showHints: true,
    problem: null,
    isReadingComprehension: modeId.startsWith('reading'),
    readingQuestion: null,
    isTachGop: modeId === 'split' || modeId === 'compose',
    isQuantity: [
      'count',
      'sequence',
      'missing-number',
      'comparing',
      'find-hidden',
      'find-hidden-hard',
      'missing-operation',
      'compare-expressions',
    ].includes(modeId),
    userAnswer: null,
    feedback: null,
    feedbackEmoji: '',
  });
}

onMounted(() => {
  initGlobalAudioContext();
});
</script>

<style scoped>
/* Float animation for background decorations */
@keyframes tz-floatY {
  0%,
  100% {
    transform: translateY(0);
  }
  50% {
    transform: translateY(-12px);
  }
}
.tz-float {
  animation: tz-floatY 4s ease-in-out infinite;
}

/* Slide transition between MENU and PLAYING */
.tz-slide-enter-active,
.tz-slide-leave-active {
  transition:
    opacity 0.3s ease,
    transform 0.3s ease;
}
.tz-slide-enter-from {
  opacity: 0;
  transform: translateX(24px);
}
.tz-slide-leave-to {
  opacity: 0;
  transform: translateX(-24px);
}

/* Pop transition for result overlay */
.tz-pop-enter-active {
  transition:
    opacity 0.35s ease,
    transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.tz-pop-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s ease;
}
.tz-pop-enter-from,
.tz-pop-leave-to {
  opacity: 0;
  transform: scale(0.88);
}

/* Star pop-in animation */
@keyframes tz-star-pop {
  0% {
    transform: scale(0) rotate(-30deg);
    opacity: 0;
  }
  70% {
    transform: scale(1.3) rotate(10deg);
    opacity: 1;
  }
  100% {
    transform: scale(1) rotate(0);
    opacity: 1;
  }
}
.tz-star-pop {
  animation: tz-star-pop 0.5s cubic-bezier(0.36, 1.6, 0.4, 1) both;
}

/* Hide scrollbar on tab bar */
div::-webkit-scrollbar {
  display: none;
}

/* VIP modal transition */
.tz-vip-enter-active {
  transition:
    opacity 0.25s ease,
    transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
}
.tz-vip-leave-active {
  transition:
    opacity 0.2s ease,
    transform 0.2s ease;
}
.tz-vip-enter-from,
.tz-vip-leave-to {
  opacity: 0;
  transform: scale(0.9);
}
</style>
