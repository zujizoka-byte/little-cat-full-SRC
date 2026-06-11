<template>
  <SeoHead title="Books" description="Danh sách ebooks dành cho trẻ em." />
  <MasterLayout hide-sidebar>
    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <StoriesMathTrialPromo class="mb-5 sm:mb-6" />

      <!-- Empty state -->
      <div v-if="books.length === 0" class="text-center py-12 sm:py-20">
        <div
          class="mx-auto max-w-md rounded-2xl border border-gray-100 bg-white px-4 py-10 sm:p-12"
        >
          <div
            class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-blue-50 to-indigo-100"
          >
            <span class="text-4xl">📚</span>
          </div>
          <h3 class="mb-2 text-xl font-semibold text-gray-900">
            Chưa có ebooks nào
          </h3>
          <Link
            :href="route('home.page')"
            class="inline-flex items-center gap-2 font-medium text-blue-600 transition-colors hover:text-blue-700"
          >
            <svg
              class="h-4 w-4"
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
        class="grid grid-cols-2 gap-2.5 sm:gap-4 md:grid-cols-3 md:gap-5 lg:gap-6 xl:grid-cols-4"
      >
        <div
          v-for="book in books"
          :key="book.id"
          class="group flex h-full touch-manipulation"
        >
          <div
            class="group/card flex h-full min-h-0 w-full flex-col overflow-hidden rounded-lg border border-gray-100 bg-white transition-colors duration-300 hover:border-gray-200 sm:rounded-xl"
          >
            <!-- Cover: full width của card, chiều cao theo tỷ lệ ảnh gốc -->
            <div
              class="relative w-full max-w-full overflow-hidden bg-gradient-to-br from-blue-50 to-indigo-100"
            >
              <img
                v-if="hasBookCover(book)"
                :src="bookCoverSrc(book)"
                :alt="book.title"
                class="block h-auto w-full max-w-full"
                loading="lazy"
                decoding="async"
              />
              <span
                v-else
                class="flex min-h-32 items-center justify-center select-none py-8 text-4xl sm:min-h-36 sm:text-5xl"
                >📖</span
              >

              <div
                class="pointer-events-none absolute inset-0 bg-black opacity-0 transition-opacity duration-300 group-hover:opacity-10"
              />
            </div>

            <!-- Info -->
            <div class="flex min-h-0 flex-1 flex-col gap-1 p-2 sm:p-3 lg:p-4">
              <h3
                class="line-clamp-2 text-sm leading-snug text-gray-900 transition-colors duration-200 group-hover/card:text-blue-600 sm:text-base"
              >
                {{ book.title }}
              </h3>

              <!-- Actions: Nghe → Đọc → Quiz -->
              <div
                class="mt-auto flex items-stretch justify-center gap-1.5 pt-2 sm:gap-2 sm:pt-3"
                @click.stop
              >
                <button
                  type="button"
                  class="inline-flex min-h-[3.25rem] min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-lg border border-sky-200 bg-sky-50 px-1 py-1.5 text-sky-900 transition active:scale-[0.98] active:bg-sky-100 touch-manipulation sm:min-h-[3.5rem] sm:rounded-xl sm:px-1.5"
                  aria-label="Nghe"
                  @click="openListening(book)"
                >
                  <svg
                    class="h-4 w-4 shrink-0 text-sky-600 sm:h-5 sm:w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M3 13a9 9 0 0118 0v6a2 2 0 01-2 2h-2v-6h2v-2a7 7 0 10-14 0v2h2v6H5a2 2 0 01-2-2v-6z"
                    />
                  </svg>
                  <span class="text-[9px] font-bold leading-none sm:text-[10px]"
                    >Nghe</span
                  >
                </button>
                <button
                  type="button"
                  class="inline-flex min-h-[3.25rem] min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-lg border border-emerald-200 bg-emerald-50 px-1 py-1.5 text-emerald-900 transition active:scale-[0.98] active:bg-emerald-100 touch-manipulation sm:min-h-[3.5rem] sm:rounded-xl sm:px-1.5"
                  aria-label="Đọc"
                  @click="openRead(book)"
                >
                  <svg
                    class="h-4 w-4 shrink-0 text-emerald-600 sm:h-5 sm:w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                    />
                  </svg>
                  <span class="text-[9px] font-bold leading-none sm:text-[10px]"
                    >Đọc</span
                  >
                </button>
                <button
                  type="button"
                  class="inline-flex min-h-[3.25rem] min-w-0 flex-1 flex-col items-center justify-center gap-0.5 rounded-lg border border-violet-200 bg-violet-50 px-1 py-1.5 text-violet-900 transition active:scale-[0.98] active:bg-violet-100 touch-manipulation sm:min-h-[3.5rem] sm:rounded-xl sm:px-1.5"
                  aria-label="Quiz"
                  @click="openQuiz"
                >
                  <svg
                    class="h-4 w-4 shrink-0 text-violet-600 sm:h-5 sm:w-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                    aria-hidden="true"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M12 18h.01M9.09 9a3 3 0 115.82 1c0 2-3 2-3 4m0 8a10 10 0 100-20 10 10 0 000 20z"
                    />
                  </svg>
                  <span class="text-[9px] font-bold leading-none sm:text-[10px]"
                    >Quiz</span
                  >
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import StoriesMathTrialPromo from '@/Components/Stories/StoriesMathTrialPromo.vue';
import SeoHead from '@/Components/SeoHead.vue';

defineProps({
  books: {
    type: Array,
    default: () => [],
  },
});

function hasBookCover(book) {
  const path = book?.cover_image_path;
  return typeof path === 'string' && path.trim() !== '';
}

function bookCoverSrc(book) {
  if (!hasBookCover(book)) {
    return '';
  }
  return book.cover_image_url || book.cover_image_path;
}

function openRead(book) {
  router.visit(route('books.reading', { slug: book.slug }));
}

function openListening(book) {
  router.visit(route('books.listening', { slug: book.slug }));
}

function openQuiz() {
  router.visit(route('exams.index'));
}
</script>

<style scoped>
@media (hover: hover) and (pointer: fine) {
  .group:hover {
    transform: translateY(-2px);
  }
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

button:focus-visible,
a:focus-visible {
  outline: 2px solid #3b82f6;
  outline-offset: 2px;
}
</style>
