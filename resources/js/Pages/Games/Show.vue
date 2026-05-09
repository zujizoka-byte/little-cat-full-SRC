<template>
  <SeoHead
    :title="game.seo_title || game.name"
    :description="game.seo_description || game.name"
  />

  <GameMasterLayout hide-sidebar>
    <component
      :is="resolvedGameComponent"
      v-if="resolvedGameComponent"
      :game="game"
      :gameAccess="gameAccess"
    />

    <div
      v-else
      class="mx-auto max-w-3xl rounded-2xl border border-red-200 bg-red-50 p-6 text-red-700"
    >
      <h1 class="text-xl font-bold">Khong tim thay component game</h1>
      <p class="mt-2 text-sm">
        Component <strong>{{ game.component_name }}</strong> chua ton tai trong
        thu muc <strong>resources/js/Components/Games</strong>.
      </p>
    </div>
  </GameMasterLayout>
</template>

<script setup>
import { computed, defineAsyncComponent } from 'vue';
import GameMasterLayout from '@/Components/Layouts/GameMasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';

const props = defineProps({
  game: {
    type: Object,
    required: true,
  },
  gameAccess: {
    type: Object,
    default: null,
  },
});

const gameComponents = import.meta.glob('../../Components/Games/*.vue');

const componentFileName = computed(() => {
  const rawName = String(props.game?.component_name || '').trim();
  if (rawName === '') {
    return '';
  }

  return rawName.endsWith('.vue') ? rawName : `${rawName}.vue`;
});

const resolvedGameComponent = computed(() => {
  if (!componentFileName.value) {
    return null;
  }

  const key = `../../Components/Games/${componentFileName.value}`;
  const loader = gameComponents[key];

  if (!loader) {
    return null;
  }

  return defineAsyncComponent(loader);
});
</script>
