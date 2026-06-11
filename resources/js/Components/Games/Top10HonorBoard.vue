<template>
  <section
    class="w-full max-w-2xl rounded-3xl border border-white/70 bg-white/75 p-3 shadow-[0_14px_40px_rgba(15,23,42,0.08)] backdrop-blur-md sm:p-5 max-md:landscape:max-h-[60vh]"
  >
    <ul
      class="grid grid-cols-1 gap-1.5 sm:gap-2 max-md:landscape:overflow-y-auto"
    >
      <li
        v-for="(entry, idx) in safeEntries"
        :key="entry.id"
        class="flex items-center justify-between rounded-xl border px-3 py-2 transition-all"
        :class="topListItemClass(idx)"
      >
        <div class="flex min-w-0 items-center gap-2">
          <span
            class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-slate-100 text-xs font-bold text-slate-700"
          >
            {{ idx + 1 }}
          </span>
          <img
            :src="entry.avatar"
            :alt="'Avatar ' + entry.name"
            class="h-8 w-8 shrink-0 rounded-full border object-cover"
            :class="avatarBorderClass(idx)"
            loading="lazy"
            decoding="async"
            @error="onAvatarError"
          />
          <div class="min-w-0">
            <p class="truncate text-sm font-bold text-slate-800">
              {{ entry.name }}
            </p>
          </div>
        </div>
      </li>
    </ul>
  </section>
</template>

<script setup>
import { computed } from 'vue';
import defaultAvatarSrc from '@/assets/img/cat-game.png';

const props = defineProps({
  entries: {
    type: Array,
    default: () => [],
  },
});

function resolveAvatar(userLike) {
  const avatar = userLike?.avatar || userLike?.avatarUrl;
  if (typeof avatar === 'string' && avatar.trim() !== '') {
    return avatar;
  }
  return defaultAvatarSrc;
}

function avatarBorderClass(index) {
  if (index === 0) {
    return 'border-amber-400 bg-amber-50';
  }
  if (index === 1) {
    return 'border-slate-400 bg-slate-100';
  }
  if (index === 2) {
    return 'border-orange-400 bg-orange-50';
  }
  return 'border-sky-200 bg-sky-50';
}

function topListItemClass(index) {
  if (index === 0) {
    return 'border-amber-400 bg-gradient-to-r from-amber-50 to-yellow-50 shadow-md';
  }
  if (index === 1) {
    return 'border-slate-400 bg-gradient-to-r from-slate-50 to-stone-50 shadow-md';
  }
  if (index === 2) {
    return 'border-orange-300 bg-gradient-to-r from-orange-50 to-amber-50 shadow-md';
  }
  return 'border-slate-200 bg-white/85';
}

const safeEntries = computed(() => {
  if (!Array.isArray(props.entries)) {
    return [];
  }
  return props.entries
    .map((item, i) => ({
      id: `${item?.name || 'player'}-${item?.score || 0}-${i}`,
      name: String(item?.name || 'Nguoi choi'),
      avatar: resolveAvatar(item),
      score: Number(item?.score || 0),
      level: String(item?.level || '-'),
      accuracy: Number(item?.accuracy || 0),
    }))
    .slice(0, 10);
});

function onAvatarError(event) {
  const img = event?.target;
  if (!img) {
    return;
  }
  img.onerror = null;
  img.src = defaultAvatarSrc;
}
</script>
