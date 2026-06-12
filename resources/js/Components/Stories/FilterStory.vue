<template>
  <div class="rounded-xl border border-gray-200 bg-white p-3 sm:p-4">
    <div class="flex flex-wrap items-center gap-2">
      <button
        type="button"
        :class="pillClass(isAllLevelsActive)"
        aria-label="Tất cả cấp độ"
        title="Tất cả cấp độ"
        @click="clearLevels"
      >
        <svg
          class="h-4 w-4 shrink-0"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M8 6h11M8 12h11M8 18h11M3 6h.01M3 12h.01M3 18h.01"
          />
        </svg>
        Tất cả
      </button>
      <button
        v-for="n in 5"
        :key="n"
        type="button"
        :class="pillClass(isLevelSelected(n))"
        @click="toggleLevel(n)"
      >
        <svg
          class="h-4 w-4 shrink-0"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M12 3l2.2 4.46L19 8.2l-3.5 3.4.83 4.8L12 14.1l-4.33 2.3.83-4.8L5 8.2l4.8-.74L12 3z"
          />
        </svg>
        Level {{ n }}
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

const filters = computed(() => page.props.filters ?? {});

const selectedLevels = computed(() => normalizeIdList(filters.value.levels));

const isStoriesListPage = computed(() => {
  const path = page.url.split('?')[0];
  return path === '/stories' || path === '/stories/';
});

const hasLevelFilter = computed(() => selectedLevels.value.length > 0);

function normalizeIdList(raw) {
  if (raw == null || raw === '') {
    return [];
  }
  if (Array.isArray(raw)) {
    return raw.map(String).filter(Boolean);
  }
  if (typeof raw === 'string') {
    return raw
      .split(',')
      .map(s => s.trim())
      .filter(Boolean);
  }
  return [];
}

function buildStoriesQuery(levels) {
  const q = {};
  const levs = levels ?? selectedLevels.value;
  if (levs.length > 0) {
    q.levels = String(levs[0]);
  }
  return q;
}

function visitStories(levels) {
  router.get(route('stories.index'), buildStoriesQuery(levels), {
    preserveScroll: true,
  });
}

function toggleLevel(num) {
  const key = String(num);
  const current = selectedLevels.value[0] ?? null;
  const nextLevels = current === key ? [] : [key];

  visitStories(nextLevels);
}

function clearLevels() {
  visitStories([]);
}

function pillClass(active) {
  return [
    'inline-flex max-w-full min-h-[2.25rem] items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-medium transition-colors',
    active
      ? 'bg-blue-50 text-blue-800 ring-1 ring-blue-200'
      : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
  ];
}

const isAllLevelsActive = computed(
  () => isStoriesListPage.value && !hasLevelFilter.value
);

function isLevelSelected(n) {
  return isStoriesListPage.value && selectedLevels.value.includes(String(n));
}
</script>
