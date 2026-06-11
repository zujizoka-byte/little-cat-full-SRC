<template>
  <section class="mb-3 w-full sm:mb-4">
    <!-- Mobile & tablet: tối đa 4 hàng -->
    <div
      class="overflow-hidden rounded-md border border-slate-200 bg-white xl:hidden"
      role="toolbar"
      aria-label="Lối tắt nhanh"
    >
      <div
        v-for="(row, rowIndex) in mobileRows"
        :key="`row-${rowIndex}`"
        class="flex border-t border-slate-200 first:border-t-0"
      >
        <template v-for="(action, actionIndex) in row" :key="action.key">
          <Link
            v-if="action.kind === 'link'"
            :href="action.href"
            class="action-tile action-tile--touch flex-1"
            :class="[
              actionIndex > 0 ? 'border-l border-slate-200' : '',
              action.toneClass,
            ]"
          >
            <ActionIcon :name="action.icon" size="lg" />
            <span class="action-label action-label--touch">{{
              action.label
            }}</span>
          </Link>
          <a
            v-else
            :href="action.href"
            target="_blank"
            rel="noopener noreferrer"
            class="action-tile action-tile--touch flex-1"
            :class="[
              actionIndex > 0 ? 'border-l border-slate-200' : '',
              action.toneClass,
            ]"
          >
            <ActionIcon :name="action.icon" size="lg" />
            <span class="action-label action-label--touch">{{
              action.label
            }}</span>
          </a>
        </template>
      </div>
    </div>

    <!-- Desktop: một hàng ngang -->
    <div
      class="hidden overflow-hidden rounded-md border border-slate-200 bg-white xl:flex"
      role="toolbar"
      aria-label="Lối tắt nhanh"
    >
      <template v-for="(action, index) in actions" :key="action.key">
        <Link
          v-if="action.kind === 'link'"
          :href="action.href"
          class="action-tile"
          :class="[
            index > 0 ? 'border-l border-slate-200' : '',
            action.toneClass,
          ]"
        >
          <ActionIcon :name="action.icon" />
          <span class="action-label">{{ action.label }}</span>
        </Link>
        <a
          v-else
          :href="action.href"
          target="_blank"
          rel="noopener noreferrer"
          class="action-tile"
          :class="[
            index > 0 ? 'border-l border-slate-200' : '',
            action.toneClass,
          ]"
        >
          <ActionIcon :name="action.icon" />
          <span class="action-label">{{ action.label }}</span>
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
const hasPaidOrder = Boolean(page.props?.hasPaidOrder);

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
    if (hasPaidOrder) {
      items.push({
        key: 'orders',
        kind: 'link',
        icon: 'receipt',
        href: route('profile.orders'),
        label: 'Đơn hàng của bạn',
        toneClass: 'text-amber-800 hover:bg-amber-50',
      });
    }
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

const mobileRows = computed(() => {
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

<style scoped>
.action-tile {
  @apply flex min-h-[2.75rem] min-w-0 flex-1 items-center justify-start gap-1.5 py-2 pl-3 pr-1.5 transition-colors sm:min-h-[3rem] sm:gap-2 sm:pl-3.5 sm:pr-2;
}

.action-label {
  @apply min-w-0 flex-1 text-left text-xs font-semibold leading-snug sm:text-sm;
}

.action-tile--touch {
  @apply min-h-[3rem] gap-2.5 py-2.5 pl-4 pr-2 sm:min-h-[3.25rem] sm:gap-3 sm:pl-5 sm:pr-2.5;
}

.action-label--touch {
  @apply text-left text-sm font-bold leading-snug sm:text-base;
}
</style>
