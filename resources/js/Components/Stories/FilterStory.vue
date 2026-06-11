<template>
  <div class="rounded-xl border border-gray-200 bg-white p-3 sm:p-4">
    <!-- Mobile: header thu gọn -->
    <button
      type="button"
      class="flex w-full items-center justify-between gap-3 rounded-lg py-1 text-left lg:hidden"
      :aria-expanded="mobileExpanded"
      aria-controls="filter-story-panel"
      @click="mobileExpanded = !mobileExpanded"
    >
      <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
          <svg
            class="h-5 w-5 shrink-0 text-gray-600"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M4 6h16M7 12h10M10 18h4"
            />
          </svg>
          <span class="text-sm font-semibold text-gray-900">Bộ lọc</span>
        </div>
        <p v-if="filterSummary" class="mt-1 truncate text-xs text-gray-600">
          {{ filterSummary }}
        </p>
        <p v-else class="mt-0.5 text-xs text-gray-500">
          Chạm để chọn danh mục &amp; cấp độ
        </p>
      </div>
      <svg
        class="h-5 w-5 shrink-0 text-gray-500 transition-transform"
        :class="mobileExpanded ? 'rotate-180' : 'rotate-0'"
        fill="none"
        stroke="currentColor"
        viewBox="0 0 24 24"
        aria-hidden="true"
      >
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          stroke-width="2"
          d="M19 9l-7 7-7-7"
        />
      </svg>
    </button>

    <div
      id="filter-story-panel"
      class="lg:block"
      :class="mobileExpanded ? 'block' : 'hidden lg:block'"
    >
      <div
        class="flex flex-col gap-3 pt-3 lg:flex-row lg:flex-wrap lg:items-start lg:gap-x-6 lg:gap-y-2 lg:pt-0"
      >
        <!-- Danh mục: nút xóa luôn render (invisible khi không lọc) để không giật layout -->
        <div class="min-w-0 flex-1">
          <div class="mb-2 flex min-h-8 items-center justify-between gap-2">
            <span
              class="text-xs font-semibold uppercase tracking-wide text-gray-500"
              >Danh mục</span
            >
            <button
              type="button"
              class="inline-flex h-8 min-w-[4.25rem] shrink-0 items-center justify-end gap-1 rounded-lg px-2 text-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-800"
              :class="[
                !hasCategoryFilter ? 'pointer-events-none invisible' : '',
              ]"
              :tabindex="hasCategoryFilter ? 0 : -1"
              :aria-hidden="!hasCategoryFilter"
              aria-label="Bỏ lọc danh mục"
              title="Bỏ lọc danh mục"
              @click="clearCategories"
            >
              <svg
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"
                />
              </svg>
              Xóa
            </button>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <button
              type="button"
              :class="pillClass(isAllCategoriesActive)"
              @click="clearCategories"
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
              v-for="cat in storyCategories"
              :key="cat.id"
              type="button"
              :class="[
                ...pillClass(isCategorySelected(cat.id)),
                'max-w-[min(100%,14rem)]',
              ]"
              @click="toggleCategory(cat.id)"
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
                  d="M3 7a2 2 0 012-2h5l2 2h7a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"
                />
              </svg>
              <span class="line-clamp-1 text-left">{{ cat.name }}</span>
            </button>
          </div>
        </div>

        <!-- Level -->
        <div
          class="min-w-0 shrink-0 border-t border-gray-100 pt-3 lg:border-l lg:border-t-0 lg:pl-6 lg:pt-0"
        >
          <div class="mb-2 flex min-h-8 items-center justify-between gap-2">
            <span
              class="text-xs font-semibold uppercase tracking-wide text-gray-500"
              >Level</span
            >
            <button
              type="button"
              class="inline-flex h-8 min-w-[4.25rem] shrink-0 items-center justify-end gap-1 rounded-lg px-2 text-xs font-medium text-gray-500 hover:bg-gray-100 hover:text-gray-800"
              :class="[!hasLevelFilter ? 'pointer-events-none invisible' : '']"
              :tabindex="hasLevelFilter ? 0 : -1"
              :aria-hidden="!hasLevelFilter"
              aria-label="Bỏ lọc cấp độ"
              title="Bỏ lọc cấp độ"
              @click="clearLevels"
            >
              <svg
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M6 18L18 6M6 6l12 12"
                />
              </svg>
              Xóa
            </button>
          </div>
          <div class="flex flex-wrap items-center gap-2">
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
      </div>
    </div>
  </div>
</template>

<script setup>
import { computed, onMounted, ref, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

const filters = computed(() => page.props.filters ?? {});

const storyCategories = computed(() => page.props.storyCategories ?? []);

const selectedCategories = computed(() =>
  normalizeIdList(filters.value.categories)
);

const selectedLevels = computed(() => normalizeIdList(filters.value.levels));

const isStoriesListPage = computed(() => {
  const path = page.url.split('?')[0];
  return path === '/stories' || path === '/stories/';
});

const hasCategoryFilter = computed(() => selectedCategories.value.length > 0);

const hasLevelFilter = computed(() => selectedLevels.value.length > 0);

const mobileExpanded = ref(false);

/** Trên mobile: mở sẵn khi URL đã có lọc. */
onMounted(() => {
  if (hasCategoryFilter.value || hasLevelFilter.value) {
    mobileExpanded.value = true;
  }
});

watch([hasCategoryFilter, hasLevelFilter], ([cat, lev]) => {
  if (cat || lev) {
    mobileExpanded.value = true;
  }
});

const filterSummary = computed(() => {
  const parts = [];
  if (selectedCategories.value.length > 0) {
    const names = selectedCategories.value
      .map(id => {
        const c = storyCategories.value.find(x => String(x.id) === String(id));
        return c?.name;
      })
      .filter(Boolean);
    if (names.length) {
      parts.push(`Danh mục: ${names.join(', ')}`);
    } else {
      parts.push(`Danh mục: ${selectedCategories.value.length} đã chọn`);
    }
  }
  if (selectedLevels.value.length > 0) {
    const lv = [...selectedLevels.value]
      .map(Number)
      .sort((a, b) => a - b)
      .map(n => `Level ${n}`);
    parts.push(`Cấp: ${lv.join(', ')}`);
  }
  return parts.length ? parts.join(' · ') : '';
});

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

function buildStoriesQuery({ categories, levels }) {
  const q = {};
  const cats = categories ?? selectedCategories.value;
  const levs = levels ?? selectedLevels.value;
  const singleLevel = levs.length > 0 ? [String(levs[0])] : [];
  if (cats.length) {
    q.categories = cats.join(',');
  }
  if (singleLevel.length) {
    q.levels = singleLevel[0];
  }
  return q;
}

function visitStories(partial) {
  router.get(route('stories.index'), buildStoriesQuery(partial), {
    preserveScroll: true,
  });
}

function toggleCategory(id) {
  const key = String(id);
  const next = new Set(selectedCategories.value);
  if (next.has(key)) {
    next.delete(key);
  } else {
    next.add(key);
  }
  visitStories({ categories: [...next] });
}

function toggleLevel(num) {
  const key = String(num);
  const current = selectedLevels.value[0] ?? null;
  const nextLevels = current === key ? [] : [key];

  visitStories({ levels: nextLevels });
}

function clearCategories() {
  visitStories({ categories: [] });
}

function clearLevels() {
  visitStories({ levels: [] });
}

function pillClass(active) {
  return [
    'inline-flex max-w-full min-h-[2.25rem] items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-medium transition-colors',
    active
      ? 'bg-blue-50 text-blue-800 ring-1 ring-blue-200'
      : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
  ];
}

const isAllCategoriesActive = computed(
  () => isStoriesListPage.value && !hasCategoryFilter.value
);

function isCategorySelected(id) {
  return (
    isStoriesListPage.value && selectedCategories.value.includes(String(id))
  );
}

function isLevelSelected(n) {
  return isStoriesListPage.value && selectedLevels.value.includes(String(n));
}
</script>

<style scoped>
.line-clamp-1 {
  display: -webkit-box;
  -webkit-line-clamp: 1;
  line-clamp: 1;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
