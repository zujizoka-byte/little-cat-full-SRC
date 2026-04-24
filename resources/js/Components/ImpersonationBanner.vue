<template>
  <div
    v-if="impersonating"
    class="bg-amber-100 border-b border-amber-200 text-amber-950 text-sm px-3 sm:px-4 py-2 flex flex-wrap items-center justify-center gap-2 sm:gap-3 text-center"
    role="status"
  >
    <span class="font-medium"
      >Bạn đang xem hệ thống với tư cách người dùng (proxy login).</span
    >
    <button
      type="button"
      class="inline-flex items-center rounded-md bg-amber-200/80 px-2.5 py-1 text-xs sm:text-sm font-semibold text-amber-950 hover:bg-amber-300 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-1"
      @click="leave"
    >
      Thoát proxy — quay lại admin
    </button>
  </div>
</template>

<script setup>
import { computed } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();
const impersonating = computed(() => !!page.props.impersonating);

function leave() {
  router.post(route('impersonation.leave'));
}
</script>
