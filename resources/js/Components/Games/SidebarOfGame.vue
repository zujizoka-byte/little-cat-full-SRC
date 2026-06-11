<template>
  <div
    class="gts-topbar flex w-full flex-row flex-wrap items-center justify-between gap-1.5 px-2 mb-3 sm:gap-2"
  >
    <!-- Score pill -->
    <div
      v-if="!isTeachingSequence"
      class="gts-score flex items-center gap-1.5 rounded-full border border-white/40 bg-white/40 px-3 py-1.5 shadow backdrop-blur-md sm:gap-2 sm:px-4 sm:py-2"
    >
      <span class="text-base leading-none text-yellow-500 sm:text-xl">⭐</span>
      <span class="text-xs font-black uppercase text-blue-700 sm:text-base">
        {{ score }}
      </span>
    </div>

    <!-- Progress pill -->
    <div
      v-if="!isTeachingSequence"
      class="gts-progress rounded-full border border-white bg-white/40 px-3 py-1.5 text-center text-xs font-black text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
    >
      {{ questionCount + 1 }}<span class="opacity-60">/</span
      >{{ questionsPerSession }}
    </div>

    <!-- Spacer để đẩy controls sang phải trên desktop -->
    <div class="hidden flex-1 sm:block" />

    <!-- Level badge -->
    <div
      v-if="levelConfig?.isQuantity"
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      :aria-label="'Current mode ' + levelConfig?.name"
    >
      {{ levelConfig.name }}
    </div>
    <div
      v-else-if="levelConfig?.isReadingComprehension"
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      :aria-label="'Word problems — ' + (levelConfig?.name || '')"
    >
      Words
    </div>
    <div
      v-else-if="levelConfig?.isTachGop"
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      :aria-label="'Current mode ' + levelConfig?.name"
    >
      {{ levelConfig.mode === 'decompose' ? 'Tách' : 'Gộp' }}
      <span class="tabular-nums text-blue-900"
        >({{ levelConfig.name.split(' ')[1] }})</span
      >
    </div>
    <div
      v-else-if="levelConfig?.isMultiplication"
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      :aria-label="'Bảng nhân ' + levelConfig.table"
    >
      ×<span class="tabular-nums text-blue-900">{{ levelConfig.table }}</span>
    </div>
    <div
      v-else-if="levelConfig?.isDivision"
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      :aria-label="'Bảng chia ' + levelConfig.table"
    >
      ÷<span class="tabular-nums text-blue-900">{{ levelConfig.table }}</span>
    </div>
    <div
      v-else-if="levelConfig?.regroupPractice"
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      aria-label="Current mode Cộng trừ có nhớ"
    >
      Cộng trừ có nhớ
    </div>
    <div
      v-else
      class="gts-badge rounded-full border border-white bg-white/40 px-3 py-1.5 text-xs font-black uppercase text-blue-700 sm:px-4 sm:py-2 sm:text-sm"
      :aria-label="'Current level ' + level"
    >
      Level<span class="tabular-nums text-blue-900">·{{ level }}</span>
    </div>

    <!-- Hints toggle -->
    <button
      v-if="showHintsToggleUi"
      type="button"
      :class="[
        'gts-hints rounded-full border border-white px-3 py-1.5 text-xs font-black transition-all sm:px-4 sm:py-2 sm:text-sm',
        showHints
          ? 'bg-yellow-400 text-white shadow'
          : 'bg-white/40 text-blue-700',
      ]"
      @click="$emit('toggleHints')"
    >
      {{ showHints ? 'HINTS ✓' : 'HINTS' }}
    </button>

    <!-- History icon -->
    <button
      v-if="!isTeachingSequence"
      type="button"
      class="gts-icon-btn inline-flex h-8 w-8 shrink-0 items-center justify-center rounded-full border border-white bg-white/40 text-blue-700 shadow transition-colors hover:bg-white focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white sm:h-10 sm:w-10"
      aria-label="Lịch sử làm bài"
      title="History"
      @click="$emit('openHistory')"
    >
      <ClockIcon class="h-4 w-4 sm:h-5 sm:w-5" aria-hidden="true" />
    </button>
  </div>
</template>

<script setup>
import { ref } from 'vue';
import { ClockIcon } from '@heroicons/vue/24/outline';
import ConfirmModal from './ConfirmModal.vue';

defineProps({
  /** sessionScore * 10 */
  score: { type: Number, required: true },
  questionCount: { type: Number, required: true },
  questionsPerSession: { type: Number, required: true },
  level: { type: [String, Number], required: true },
  /** LEVEL_CONFIG[level] object */
  levelConfig: { type: Object, default: null },
  isTeachingSequence: { type: Boolean, default: false },
  showHintsToggleUi: { type: Boolean, default: false },
  showHints: { type: Boolean, default: true },
});

const emit = defineEmits(['toggleHints', 'openHistory', 'goBack']);
</script>

<style scoped>
.gts-topbar {
  /* Single-row on mobile, allow wrapping only for score+progress if very narrow */
  column-gap: 0.375rem;
  row-gap: 0.375rem;
}

/* Shrink score text more aggressively on very small screens */
@media (max-width: 370px) {
  .gts-score,
  .gts-progress,
  .gts-badge,
  .gts-hints {
    padding-left: 0.5rem;
    padding-right: 0.5rem;
    font-size: 0.65rem;
  }
  .gts-icon-btn {
    height: 1.75rem;
    width: 1.75rem;
  }
  .gts-icon-btn svg {
    height: 0.875rem;
    width: 0.875rem;
  }
}
</style>
