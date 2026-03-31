<template>
  <div class="p-4">
    <!-- Danh mục: chọn nhiều -->
    <section class="mb-8 space-y-2">
      <div
        class="mb-4 flex items-center justify-between gap-2 border-b border-gray-100 pb-2"
      >
        <h3
          class="text-sm font-semibold uppercase tracking-wider text-gray-500"
        >
          Stories
        </h3>
        <button
          v-if="hasCategoryFilter"
          type="button"
          class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700"
          aria-label="Bỏ lọc danh mục"
          title="Bỏ lọc danh mục"
          @click="clearCategories"
        >
          <ion-icon name="close-circle-outline" class="h-4 w-4"></ion-icon>
        </button>
      </div>

      <button
        type="button"
        :class="navItemClass(isAllCategoriesActive)"
        @click="clearCategories"
      >
        <ion-icon name="library" class="mr-3 h-5 w-5 shrink-0"></ion-icon>
        Tất cả
      </button>

      <button
        v-for="cat in storyCategories"
        :key="cat.id"
        type="button"
        :class="navItemClass(isCategorySelected(cat.id))"
        @click="toggleCategory(cat.id)"
      >
        <ion-icon
          name="folder-outline"
          class="mr-3 h-5 w-5 shrink-0"
        ></ion-icon>
        <span class="line-clamp-2 text-left">{{ cat.name }}</span>
      </button>
    </section>

    <!-- Level: chọn nhiều -->
    <section class="space-y-2">
      <div
        class="mb-4 flex items-center justify-between gap-2 border-b border-gray-100 pb-2"
      >
        <h3
          class="text-sm font-semibold uppercase tracking-wider text-gray-500"
        >
          Level
        </h3>
        <button
          v-if="hasLevelFilter"
          type="button"
          class="inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-700"
          aria-label="Bỏ lọc cấp độ"
          title="Bỏ lọc cấp độ"
          @click="clearLevels"
        >
          <ion-icon name="close-circle-outline" class="h-4 w-4"></ion-icon>
        </button>
      </div>

      <button
        v-for="n in 5"
        :key="n"
        type="button"
        :class="navItemClass(isLevelSelected(n))"
        @click="toggleLevel(n)"
      >
        <ion-icon
          name="layers-outline"
          class="mr-3 h-5 w-5 shrink-0"
        ></ion-icon>
        Level {{ n }}
      </button>
    </section>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();

const filters = computed(() => page.props.filters ?? {});

const storyCategories = computed(() => page.props.storyCategories ?? []);

/** Danh sách id category đang chọn (chuỗi, đồng bộ với query categories=1,2,3) */
const selectedCategories = computed(() =>
  normalizeIdList(filters.value.categories)
);

/** Danh sách level 1–5 đang chọn */
const selectedLevels = computed(() => normalizeIdList(filters.value.levels));

const isStoriesListPage = computed(() => {
  const path = page.url.split('?')[0];
  return path === '/stories' || path === '/stories/';
});

const hasCategoryFilter = computed(() => selectedCategories.value.length > 0);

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

function buildStoriesQuery({ categories, levels }) {
  const q = {};
  const cats = categories ?? selectedCategories.value;
  const levs = levels ?? selectedLevels.value;
  if (cats.length) {
    q.categories = cats.join(',');
  }
  if (levs.length) {
    q.levels = levs.join(',');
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
  const next = new Set(selectedLevels.value);
  if (next.has(key)) {
    next.delete(key);
  } else {
    next.add(key);
  }
  visitStories({ levels: [...next] });
}

function clearCategories() {
  visitStories({ categories: [] });
}

function clearLevels() {
  visitStories({ levels: [] });
}

const NAV_ACTIVE = 'bg-blue-50 text-blue-700';
const NAV_INACTIVE = 'text-gray-600 hover:bg-gray-100 hover:text-gray-900';

function navItemClass(active) {
  return [
    'flex w-full items-center rounded-md px-3 py-2 text-left text-sm font-medium transition-colors',
    active ? NAV_ACTIVE : NAV_INACTIVE,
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
