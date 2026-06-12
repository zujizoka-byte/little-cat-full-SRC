<template>
  <section class="mb-3 w-full sm:mb-4">
    <!-- &lt; 2xl: nhiều hàng (điện thoại, iPad, laptop nhỏ) -->
    <div
      class="overflow-hidden rounded-md border border-slate-200 bg-white 2xl:hidden"
      role="toolbar"
      aria-label="Lối tắt nhanh"
    >
      <div
        v-for="(row, rowIndex) in stackedRows"
        :key="`row-${rowIndex}`"
        class="flex border-t border-slate-200 first:border-t-0"
      >
        <template v-for="(action, actionIndex) in row" :key="action.key">
          <Link
            v-if="action.kind === 'link'"
            :href="action.href"
            class="flex min-h-[3rem] min-w-0 flex-1 items-center justify-start gap-2.5 py-2.5 pl-4 pr-2 transition-colors sm:min-h-[3.25rem] sm:gap-3 sm:pl-5 sm:pr-2.5"
            :class="[
              actionIndex > 0 ? 'border-l border-slate-200' : '',
              action.toneClass,
            ]"
          >
            <ActionIcon :name="action.icon" size="lg" />
            <span
              class="min-w-0 flex-1 text-left text-sm font-bold leading-snug sm:text-base"
              >{{ action.label }}</span
            >
          </Link>
          <a
            v-else
            :href="action.href"
            target="_blank"
            rel="noopener noreferrer"
            class="flex min-h-[3rem] min-w-0 flex-1 items-center justify-start gap-2.5 py-2.5 pl-4 pr-2 transition-colors sm:min-h-[3.25rem] sm:gap-3 sm:pl-5 sm:pr-2.5"
            :class="[
              actionIndex > 0 ? 'border-l border-slate-200' : '',
              action.toneClass,
            ]"
          >
            <ActionIcon :name="action.icon" size="lg" />
            <span
              class="min-w-0 flex-1 text-left text-sm font-bold leading-snug sm:text-base"
              >{{ action.label }}</span
            >
          </a>
        </template>
      </div>
    </div>

    <!-- 2xl+: một hàng ngang (màn rộng) -->
    <div
      class="hidden overflow-hidden rounded-md border border-slate-200 bg-white 2xl:flex"
      role="toolbar"
      aria-label="Lối tắt nhanh"
    >
      <template v-for="(action, index) in actions" :key="action.key">
        <Link
          v-if="action.kind === 'link'"
          :href="action.href"
          class="flex min-h-[3rem] min-w-0 flex-1 items-center justify-start gap-2 py-2 pl-4 pr-2 transition-colors"
          :class="[
            index > 0 ? 'border-l border-slate-200' : '',
            action.toneClass,
          ]"
        >
          <ActionIcon :name="action.icon" size="lg" />
          <span
            class="min-w-0 flex-1 text-left text-sm font-semibold leading-snug"
            >{{ action.label }}</span
          >
        </Link>
        <a
          v-else
          :href="action.href"
          target="_blank"
          rel="noopener noreferrer"
          class="flex min-h-[3rem] min-w-0 flex-1 items-center justify-start gap-2 py-2 pl-4 pr-2 transition-colors"
          :class="[
            index > 0 ? 'border-l border-slate-200' : '',
            action.toneClass,
          ]"
        >
          <ActionIcon :name="action.icon" size="lg" />
          <span
            class="min-w-0 flex-1 text-left text-sm font-semibold leading-snug"
            >{{ action.label }}</span
          >
        </a>
      </template>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import ActionIcon from '@/Components/HomeUserActionBarIcon.vue';

const page = usePage();
const user = page.props.auth?.user || null;

const actions = computed(() => {
  const items = [];

  if (user) {
    items.push({
      key: 'report',
      kind: 'link',
      icon: 'chart',
      href: route('profile.report'),
      label: 'Xem báo cáo học tập',
      toneClass: 'text-sky-700 hover:bg-sky-50',
    });
    items.push({
      key: 'voice-actings',
      kind: 'link',
      icon: 'mic',
      href: route('profile.voice-actings'),
      label: 'Xem video đã lồng tiếng',
      toneClass: 'text-sky-700 hover:bg-sky-50',
    });
  }

  items.push(
    {
      key: 'fb-phone',
      kind: 'external',
      icon: 'play',
      href: 'https://www.facebook.com/reel/26396345293400909',
      label: 'HD lồng tiếng điện thoại',
      toneClass: 'text-pink-700 hover:bg-pink-50',
    },
    {
      key: 'fb-ipad',
      kind: 'external',
      icon: 'play',
      href: 'https://www.facebook.com/share/v/18kr47FbDR/',
      label: 'HD lồng tiếng iPad',
      toneClass: 'text-pink-700 hover:bg-pink-50',
    },
    {
      key: 'fb-pc',
      kind: 'external',
      icon: 'play',
      href: 'https://www.facebook.com/reel/1004888291991765',
      label: 'HD lồng tiếng máy tính',
      toneClass: 'text-pink-700 hover:bg-pink-50',
    }
  );

  return items;
});

function chunkIntoRows(items, rowSizes) {
  const rows = [];
  let index = 0;

  for (const size of rowSizes) {
    if (index >= items.length) {
      break;
    }
    rows.push(items.slice(index, index + size));
    index += size;
  }

  return rows;
}

const stackedRows = computed(() => {
  const items = actions.value;
  const count = items.length;

  if (count === 0) {
    return [];
  }
  if (count === 6) {
    return chunkIntoRows(items, [2, 2, 1, 1]);
  }
  if (count === 5) {
    return chunkIntoRows(items, [2, 1, 1, 1]);
  }
  if (count === 4) {
    return chunkIntoRows(items, [1, 1, 1, 1]);
  }

  return chunkIntoRows(items, Array(count).fill(1));
});
</script>
