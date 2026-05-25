<template>
  <SeoHead title="Books" description="Danh sách ebooks dành cho trẻ em." />
  <MasterLayout hide-sidebar>
    <div class="max-w-6xl mx-auto px-4 py-10">
      <!-- Empty state -->
      <div v-if="books.length === 0" class="text-center py-20">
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

      <!-- Book grid -->
      <div
        v-else
        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5"
      >
        <Link
          v-for="book in books"
          :key="book.id"
          :href="route('books.reading', { slug: book.slug })"
          class="group flex flex-col rounded-2xl overflow-hidden bg-white border border-gray-100 shadow-sm hover:shadow-md transition-all hover:-translate-y-0.5"
        >
          <!-- Cover -->
          <div
            class="aspect-[3/4] bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center overflow-hidden relative"
          >
            <img
              v-if="book.cover_image_url"
              :src="book.cover_image_url"
              :alt="book.title"
              class="w-full h-full object-cover"
            />
            <span v-else class="text-6xl select-none">📖</span>

            <!-- Age badge -->
            <span
              v-if="book.target_age_min || book.target_age_max"
              class="absolute top-2 right-2 bg-white/90 backdrop-blur-sm text-xs font-semibold text-gray-600 px-2 py-0.5 rounded-full shadow-sm"
            >
              {{ book.target_age_min }}–{{ book.target_age_max }}
              <span class="text-[10px] font-normal">tuổi</span>
            </span>
          </div>

          <!-- Info -->
          <div class="p-3 flex flex-col gap-1 flex-1">
            <h3
              class="text-sm font-semibold text-gray-800 leading-snug line-clamp-2 group-hover:text-blue-600 transition-colors"
            >
              {{ book.title }}
            </h3>
            <p
              v-if="book.description"
              class="text-xs text-gray-400 line-clamp-2 leading-relaxed"
            >
              {{ book.description }}
            </p>

            <!-- Actions -->
            <div class="flex gap-2 mt-auto pt-2">
              <span
                class="inline-flex items-center gap-1 text-[11px] text-blue-600 font-medium"
              >
                <svg
                  class="w-3 h-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                  />
                </svg>
                Đọc
              </span>
              <Link
                :href="route('books.listening', { slug: book.slug })"
                @click.stop
                class="inline-flex items-center gap-1 text-[11px] text-purple-600 font-medium hover:underline"
              >
                <svg
                  class="w-3 h-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M15.536 8.464a5 5 0 010 7.072M12 6a7 7 0 010 12m0 0a7 7 0 010-12"
                  />
                </svg>
                Nghe
              </Link>

              <!-- Print / Download -->
              <Link
                :href="route('books.print', { slug: book.slug })"
                @click.stop
                target="_blank"
                class="inline-flex items-center gap-1 text-[11px] text-gray-500 font-medium hover:text-gray-700 hover:underline ml-auto"
                title="In / Tải về"
              >
                <svg
                  class="w-3 h-3"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"
                  />
                </svg>
              </Link>
            </div>
          </div>
        </Link>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';

defineProps({
  books: {
    type: Array,
    default: () => [],
  },
});
</script>
