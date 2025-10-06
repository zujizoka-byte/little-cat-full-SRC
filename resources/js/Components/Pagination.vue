<template>
  <nav class="flex items-center justify-between" v-if="links.length > 3">
    <div class="flex items-center">
      <p class="text-sm text-gray-700">
        Hiển thị
        <span class="font-medium">{{ from }}</span>
        đến
        <span class="font-medium">{{ to }}</span>
        trong tổng số
        <span class="font-medium">{{ total }}</span>
        kết quả
      </p>
    </div>

    <div class="flex items-center space-x-1">
      <!-- Previous Page -->
      <Link
        v-if="links[0].url"
        :href="links[0].url"
        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-l-md hover:bg-gray-50 hover:text-gray-700"
        :class="{ 'opacity-50 cursor-not-allowed': !links[0].url }"
      >
        <svg
          class="w-4 h-4"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M15 19l-7-7 7-7"
          ></path>
        </svg>
      </Link>

      <!-- Page Numbers -->
      <template v-for="(link, index) in links.slice(1, -1)" :key="index">
        <Link
          v-if="link.url"
          :href="link.url"
          class="px-3 py-2 text-sm font-medium border border-gray-300"
          :class="[
            link.active
              ? 'z-10 bg-blue-50 border-blue-500 text-blue-600'
              : 'bg-white text-gray-500 hover:bg-gray-50 hover:text-gray-700',
          ]"
        >
          {{ link.label }}
        </Link>
        <span
          v-else
          class="px-3 py-2 text-sm font-medium text-gray-400 bg-white border border-gray-300"
        >
          {{ link.label }}
        </span>
      </template>

      <!-- Next Page -->
      <Link
        v-if="links[links.length - 1].url"
        :href="links[links.length - 1].url"
        class="px-3 py-2 text-sm font-medium text-gray-500 bg-white border border-gray-300 rounded-r-md hover:bg-gray-50 hover:text-gray-700"
        :class="{
          'opacity-50 cursor-not-allowed': !links[links.length - 1].url,
        }"
      >
        <svg
          class="w-4 h-4"
          fill="none"
          stroke="currentColor"
          viewBox="0 0 24 24"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            stroke-width="2"
            d="M9 5l7 7-7 7"
          ></path>
        </svg>
      </Link>
    </div>
  </nav>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
  links: {
    type: Array,
    required: true,
  },
  pagination: {
    type: Object,
    default: () => ({
      from: 0,
      to: 0,
      total: 0,
      current_page: 1,
      per_page: 15,
    }),
  },
});

// Computed properties for pagination info
const from = computed(() => {
  return props.pagination.from || 0;
});

const to = computed(() => {
  return props.pagination.to || 0;
});

const total = computed(() => {
  return props.pagination.total || 0;
});
</script>
