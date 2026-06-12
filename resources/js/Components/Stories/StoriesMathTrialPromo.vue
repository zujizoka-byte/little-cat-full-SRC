<template>
  <div
    v-if="!isAccessMath"
    ref="trialPanelRef"
    class="not-prose overflow-hidden rounded-xl border border-pink-200 bg-gradient-to-br from-pink-50/80 via-white to-orange-50/80 shadow-md sm:rounded-2xl"
  >
    <div
      class="flex items-center justify-between gap-3 bg-white/80 px-3 py-2.5 sm:px-4 sm:py-3"
      :class="showCollapseButton && expanded ? 'border-b border-pink-100' : ''"
    >
      <component
        :is="showCollapseButton ? 'button' : 'div'"
        :type="showCollapseButton ? 'button' : undefined"
        class="flex min-w-0 flex-1 items-center gap-2.5 sm:gap-3 text-left"
        :class="showCollapseButton ? 'cursor-pointer' : ''"
        @click="showCollapseButton ? toggleExpanded() : undefined"
      >
        <span
          class="inline-flex shrink-0 items-center gap-0.5 sm:gap-1"
          aria-hidden="true"
        >
          <span
            v-for="(digit, i) in mathDigits"
            :key="digit"
            class="inline-flex h-7 w-7 items-center justify-center rounded-lg text-sm font-black text-white shadow-sm sm:h-8 sm:w-8 sm:rounded-xl sm:text-base"
            :class="digitColors[i]"
          >
            {{ digit }}
          </span>
        </span>
        <p
          class="text-base font-black leading-snug text-pink-600 sm:text-lg md:text-xl"
        >
          Trải nghiệm học toán trên Little Cat
        </p>
      </component>
      <button
        v-if="showCollapseButton"
        type="button"
        class="inline-flex shrink-0 items-center gap-1 rounded-lg border border-slate-200 bg-white px-2.5 py-1.5 text-xs font-bold text-slate-600 transition hover:bg-slate-50 sm:px-3 sm:text-sm"
        @click="toggleExpanded"
      >
        {{ expanded ? 'Thu gọn' : 'Thử ngay' }}
      </button>
    </div>

    <div v-show="isContentVisible">
      <MathTrialZone hide-header :game-slug="resolvedGameSlug" />
    </div>
  </div>
</template>

<script setup>
import { computed, nextTick, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import MathTrialZone from '@/Components/Games/MathTrialZone.vue';

const page = usePage();

const props = defineProps({
  gameSlug: {
    type: String,
    default: '',
  },
  /** Mặc định mở rộng (Thu gọn) hay thu gọn (Thử ngay). */
  defaultExpanded: {
    type: Boolean,
    default: true,
  },
  /** Hiển thị nút Thu gọn / Thử ngay. */
  showCollapseButton: {
    type: Boolean,
    default: true,
  },
});

const isAccessMath = computed(() => Boolean(page.props.isAccessMath));

const resolvedGameSlug = computed(
  () => props.gameSlug || page.props.mathGameSlug || ''
);

const mathDigits = ['1', '2', '3'];
const digitColors = [
  'bg-gradient-to-br from-sky-500 to-blue-600',
  'bg-gradient-to-br from-pink-500 to-rose-600',
  'bg-gradient-to-br from-amber-400 to-orange-500',
];

const expanded = ref(props.showCollapseButton ? props.defaultExpanded : true);
const trialPanelRef = ref(null);

const isContentVisible = computed(
  () => !props.showCollapseButton || expanded.value
);

async function toggleExpanded() {
  expanded.value = !expanded.value;
  if (expanded.value) {
    await nextTick();
    trialPanelRef.value?.scrollIntoView?.({
      behavior: 'smooth',
      block: 'nearest',
    });
  }
}
</script>
