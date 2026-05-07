<template>
  <SeoHead title="Books" description="Danh sách ebooks." />
  <MasterLayout hide-sidebar>
    <div class="pb-12">
      <div class="text-center py-20">
        <div
          class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 max-w-md mx-auto"
        >
          <div
            class="w-24 h-24 bg-gradient-to-br from-blue-50 to-indigo-100 rounded-full flex items-center justify-center mx-auto mb-6"
          >
            <span class="text-4xl">📚</span>
          </div>
          <h3 class="text-xl font-semibold text-gray-900 mb-2">
            Chưa có ebooks nào
          </h3>
          <Link
            :href="route('home.page')"
            class="inline-flex items-center gap-2 text-blue-600 hover:text-blue-700 font-medium transition-colors"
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
                d="M10 19l-7-7m0 0l7-7m-7 7h18"
              />
            </svg>
            Về trang chủ
          </Link>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
</script>
