<template>
  <SeoHead
    title="Games"
    description="Danh sach tro choi hoc tap giup be luyen tu duy, toan va ky nang tieng Anh moi ngay."
  />
  <MasterLayout hide-sidebar>
    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <div
        class="grid grid-cols-2 gap-2.5 sm:gap-4 md:gap-5 lg:grid-cols-3 lg:gap-6 xl:grid-cols-4"
      >
        <div v-for="game in games" :key="game.id" class="group flex h-full">
          <div
            class="group/card flex h-full min-h-0 flex-col overflow-hidden rounded-lg border border-gray-100 bg-white transition-colors duration-300 hover:border-gray-200 sm:rounded-xl"
          >
            <div
              class="relative h-32 overflow-hidden bg-gradient-to-br from-indigo-50 to-cyan-100 sm:h-40 lg:h-48"
            >
              <img
                v-if="game.image"
                :src="game.image"
                :alt="game.name"
                class="h-full w-full object-cover object-center"
              />
              <div
                v-else
                class="flex h-full w-full items-center justify-center text-4xl"
              >
                🎮
              </div>
            </div>

            <div class="flex min-h-0 flex-1 flex-col p-2 sm:p-3 lg:p-4">
              <h3
                class="line-clamp-2 text-sm leading-snug text-gray-900 transition-colors duration-200 group-hover/card:text-blue-600 sm:text-xl"
              >
                {{ game.name }}
              </h3>

              <div class="mt-auto pt-3">
                <button
                  type="button"
                  class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition active:scale-[0.98] active:bg-blue-100 sm:min-h-[44px] sm:rounded-xl sm:text-sm"
                  @click="openGame(game)"
                >
                  Play now!
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div v-if="games.length === 0" class="py-12 text-center sm:py-20">
        <div
          class="mx-auto max-w-md rounded-2xl border border-gray-100 bg-white px-4 py-10 sm:p-12"
        >
          <div
            class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-indigo-50 to-cyan-100"
          >
            <span class="text-4xl">🎮</span>
          </div>
          <h3 class="mb-2 text-xl font-semibold text-gray-900">
            Chua co game nao
          </h3>
          <p class="text-gray-600">Hay quay lai sau de xem game moi nhe.</p>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';

const props = defineProps({
  games: {
    type: Array,
    default: () => [],
  },
});

const openGame = game => {
  router.visit(route('games.show', game.slug));
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
