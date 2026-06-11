<template>
  <!-- Floating reopen button (after dismissed) -->
  <!--
  <button
    v-if="showReopenButton"
    type="button"
    class="fixed right-4 z-[190] inline-flex flex-col items-center gap-1 rounded-2xl bg-gradient-to-b from-pink-500 to-orange-500 px-3 py-3 text-xs font-black text-white shadow-lg ring-1 ring-white/30 transition hover:brightness-105 active:scale-[0.98] sm:right-5"
    style="bottom: 55%"
    @click="openFromButton"
  >
    <span
      class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-white/20"
    >
      <img
        src="/favicon.png"
        alt="Math Kids"
        class="h-6 w-6 rounded"
        decoding="async"
        loading="lazy"
      />
    </span>
    <span class="leading-none text-sm">Học</span>
    <span class="leading-none text-sm">toán</span>
  </button>
  -->

  <Teleport to="body">
    <Transition name="tm-fade">
      <div
        v-if="open"
        class="fixed inset-0 z-[200] flex min-h-[100svh] items-center justify-center bg-slate-900/60 p-2 sm:p-4"
        role="dialog"
        aria-modal="true"
      >
        <div
          class="w-full max-w-6xl max-h-[calc(100vh-1rem)] sm:max-h-[calc(100vh-2rem)] overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-black/5 flex flex-col"
          @click.stop
        >
          <div
            class="sticky top-0 z-10 flex items-center justify-between gap-3 border-b border-slate-100 px-3 py-2 sm:px-5 sm:py-3 bg-white"
          >
            <div class="min-w-0">
              <p
                class="text-xs font-extrabold uppercase tracking-wide text-slate-500"
              >
                Chương trình Toán cho bé
              </p>
              <h3
                class="truncate text-base font-black text-slate-900 sm:text-lg"
              >
                Math Kids trên Little Cat
              </h3>
            </div>

            <button
              type="button"
              class="inline-flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full border-2 border-pink-500 bg-gradient-to-br from-pink-500 to-pink-600 text-white shadow-md transition hover:brightness-110 active:scale-95"
              aria-label="Đóng"
              @click="close('x')"
            >
              <span class="text-xl leading-none font-bold">×</span>
            </button>
          </div>

          <div
            class="min-w-0 overflow-y-auto flex-1 bg-gradient-to-br from-sky-50 via-white to-indigo-50"
          >
            <div
              class="mx-2 mt-2 sm:mx-4 sm:mt-3 rounded-2xl border border-amber-200 bg-gradient-to-r from-amber-50 via-orange-50 to-pink-50 px-4 py-3 sm:px-5 sm:py-4 shadow-sm"
            >
              <p
                class="text-[11px] font-extrabold uppercase tracking-wide text-orange-600"
              >
                Ưu đãi trọn đời
              </p>
              <div class="mt-1 flex flex-wrap items-end gap-x-3 gap-y-1">
                <p class="text-2xl sm:text-3xl font-black text-slate-900">
                  {{ salePriceLabel }}đ
                </p>
                <p class="text-sm font-semibold text-slate-400 line-through">
                  {{ originalPriceLabel }}đ
                </p>
              </div>
              <p class="mt-1 text-sm text-slate-600">
                Mở khoá toàn bộ Math Kids — dùng vĩnh viễn, chỉ trả một lần.
              </p>
              <a
                :href="pricingHref"
                class="mt-3 inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-pink-500 to-orange-500 px-4 py-2 text-sm font-black text-white shadow-md transition hover:brightness-105"
                @click="close('promo-cta')"
              >
                Xem bảng giá & mua ngay
              </a>
            </div>

            <div class="px-2 py-2 sm:px-4 sm:py-3">
              <HeroInner
                :register-href="registerHref"
                :qtypes-href="qtypesHref"
                :register-label="registerLabel"
                :qtypes-label="qtypesLabel"
              />
            </div>
          </div>

          <div
            class="border-t border-slate-100 bg-white px-3 py-2 sm:px-5 sm:py-3"
          >
            <div class="flex items-center justify-end">
              <button
                type="button"
                class="relative inline-flex items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white px-3 py-2 sm:px-4 sm:py-2 text-xs sm:text-sm font-black text-slate-800 shadow-sm transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-70"
                @click="close('footer')"
                :disabled="!openedByUser && !dismissed && countdown > 0"
              >
                <span
                  v-if="!openedByUser && !dismissed && countdown > 0"
                  class="absolute inset-0 bg-sky-100 transition-all duration-1000 ease-linear origin-left"
                  :style="{
                    transform: `scaleX(${(AUTO_CLOSE_SECONDS - countdown) / AUTO_CLOSE_SECONDS})`,
                  }"
                  aria-hidden="true"
                />
                <span class="relative">
                  {{
                    !openedByUser && !dismissed && countdown > 0
                      ? `Đóng (${countdown}s)`
                      : 'Đóng'
                  }}
                </span>
              </button>
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import HeroInner from '@/Components/Maths/HeroInner.vue';

const props = defineProps({
  /** If true, global promo is disabled for this page. */
  disabled: { type: Boolean, default: false },
});

const page = usePage();

const DISMISSED_KEY = 'promotion_math_program_dismissed';
const AUTO_CLOSE_SECONDS = 5;
const SALE_LIFETIME_PRICE = 390000;
const REGULAR_LIFETIME_PRICE = 690000;

const open = ref(false);
const dismissed = ref(false);
const openedByUser = ref(false);
const countdown = ref(AUTO_CLOSE_SECONDS);
let timerId = null;

const registerHref = computed(() => `${route('maths.index')}#pricing`);
const pricingHref = computed(() => `${route('maths.index')}#pricing`);
const qtypesHref = computed(() => `${route('maths.index')}#qtypes`);
const registerLabel = computed(() => 'Mua gói 390.000đ');
const qtypesLabel = computed(() => 'Xem lộ trình!');

const formatVnd = amount => Number(amount).toLocaleString('vi-VN');

const salePriceLabel = computed(() => formatVnd(SALE_LIFETIME_PRICE));
const originalPriceLabel = computed(() => formatVnd(REGULAR_LIFETIME_PRICE));

const isMathKidsPlayPage = computed(() => {
  const url = String(page.url || '');
  // Landing: /maths — play screen: /maths/{slug}
  return (
    url.startsWith('/maths/') && url !== '/maths' && !url.startsWith('/maths?')
  );
});

const showReopenButton = computed(
  () =>
    !props.disabled &&
    !isMathKidsPlayPage.value &&
    dismissed.value &&
    !open.value
);

function stopTimer() {
  if (timerId) {
    clearInterval(timerId);
    timerId = null;
  }
}

function persistDismissed() {
  dismissed.value = true;
  try {
    if (typeof window !== 'undefined') {
      localStorage.setItem(DISMISSED_KEY, '1');
    }
  } catch {
    //
  }
}

function close() {
  open.value = false;
  stopTimer();
  // After first auto-show, we consider it dismissed (show only button later).
  persistDismissed();
  openedByUser.value = false;
}

function openFromButton() {
  if (typeof window !== 'undefined') {
    window.location.assign(route('maths.index'));
  }
}

function openAutoOnce() {
  if (props.disabled) return;
  if (isMathKidsPlayPage.value) return;
  if (dismissed.value) return;
  open.value = true;
  openedByUser.value = false;
}

onMounted(() => {
  if (props.disabled) return;
  try {
    const v =
      typeof window !== 'undefined'
        ? localStorage.getItem(DISMISSED_KEY)
        : null;
    dismissed.value = Boolean(v);
  } catch {
    dismissed.value = false;
  }
  openAutoOnce();
});

watch(
  () => page.url,
  () => {
    if (isMathKidsPlayPage.value) {
      open.value = false;
      openedByUser.value = false;
      stopTimer();
    }
  }
);

watch(
  () => open.value,
  isOpen => {
    stopTimer();
    countdown.value = AUTO_CLOSE_SECONDS;

    // Only auto-close the first time it auto-opens (like SystemInfoModal countdown).
    if (isOpen && !openedByUser.value && !dismissed.value) {
      timerId = setInterval(() => {
        countdown.value -= 1;
        if (countdown.value <= 0) {
          stopTimer();
          // Unlock close button; do not auto-close.
        }
      }, 1000);
    }
  }
);

onBeforeUnmount(() => {
  stopTimer();
});
</script>

<style scoped>
.tm-fade-enter-active,
.tm-fade-leave-active {
  transition:
    opacity 0.22s ease,
    transform 0.22s ease;
}
.tm-fade-enter-from,
.tm-fade-leave-to {
  opacity: 0;
  transform: scale(0.99);
}
</style>
