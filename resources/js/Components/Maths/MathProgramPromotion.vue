<template>
  <!-- Floating reopen button (after dismissed) -->
  <button
    v-if="showReopenButton"
    type="button"
    class="fixed left-4 z-[190] inline-flex items-center gap-2 rounded-full bg-gradient-to-r from-pink-500 to-orange-500 px-4 py-2.5 text-sm font-black text-white shadow-lg ring-1 ring-white/30 transition hover:brightness-105 active:scale-[0.98] sm:left-5"
    style="bottom: calc(max(1rem, env(safe-area-inset-bottom)) + 6.25rem)"
    @click="openFromButton"
  >
    <span
      class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-white/20"
    >
      <img
        src="/favicon.png"
        alt="Math Kids"
        class="h-5 w-5 rounded"
        decoding="async"
        loading="lazy"
      />
    </span>
    Math Kids
  </button>

  <Teleport to="body">
    <Transition name="tm-fade">
      <div
        v-if="open"
        class="fixed inset-0 z-[200] flex min-h-[100svh] items-center justify-center bg-slate-900/60 p-4"
        role="dialog"
        aria-modal="true"
      >
        <div
          class="w-full max-w-6xl overflow-hidden rounded-3xl bg-white shadow-2xl ring-1 ring-black/5"
          @click.stop
        >
          <div
            class="flex items-center justify-between gap-3 border-b border-slate-100 px-4 py-3 sm:px-5"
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
              class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-700 shadow-sm transition hover:bg-slate-50"
              aria-label="Đóng"
              @click="close('x')"
            >
              <span class="text-xl leading-none">×</span>
            </button>
          </div>

          <div
            class="max-h-[80vh] overflow-y-auto bg-gradient-to-br from-sky-50 via-white to-indigo-50"
          >
            <div class="px-2 py-2 sm:px-4 sm:py-4">
              <HeroInner
                :register-href="registerHref"
                :qtypes-href="qtypesHref"
                :register-label="registerLabel"
                :qtypes-label="qtypesLabel"
              />
            </div>
          </div>

          <div class="border-t border-slate-100 bg-white px-4 py-3 sm:px-5">
            <div class="flex items-center justify-end">
              <button
                type="button"
                class="relative inline-flex items-center justify-center overflow-hidden rounded-xl border border-slate-200 bg-white px-4 py-2 text-sm font-black text-slate-800 shadow-sm transition hover:bg-slate-50 disabled:cursor-not-allowed disabled:opacity-70"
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

const open = ref(false);
const dismissed = ref(false);
const openedByUser = ref(false);
const countdown = ref(AUTO_CLOSE_SECONDS);
let timerId = null;

const registerHref = computed(() => route('maths.index'));
const qtypesHref = computed(() => `${route('maths.index')}#pricing`);
const registerLabel = computed(() => 'Đăng ký ngay!');
const qtypesLabel = computed(() => 'Xem lộ trình!');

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
  openedByUser.value = true;
  open.value = true;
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
