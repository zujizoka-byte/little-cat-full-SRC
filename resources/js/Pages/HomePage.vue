<template>
  <SeoHead
    title="Trang chủ"
    description="Học tiếng Anh vui, luyện đề và Stories — phù hợp trẻ em và người mới bắt đầu."
  />
  <MasterLayout>
    <div class="w-full">
      <section
        v-if="user"
        class="border-b border-sky-100 bg-gradient-to-r from-sky-50 via-white to-indigo-50"
      >
        <div class="mx-auto max-w-7xl py-3">
          <div
            class="flex flex-col gap-3 rounded-2xl border border-sky-100 bg-white/80 px-4 py-4 shadow-sm backdrop-blur sm:flex-row sm:items-center sm:justify-between"
          >
            <div class="flex items-start gap-3">
              <div
                class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sky-100 text-sky-600"
              >
                <svg
                  class="h-5 w-5"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                  stroke-width="2"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 17v-6m4 6V7m4 10v-3M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                  />
                </svg>
              </div>

              <div>
                <p class="text-sm font-semibold text-gray-900">
                  Xem nhanh báo cáo học tập của bạn
                </p>
                <p class="mt-1 text-sm text-gray-600">
                  Theo dõi lesson đã học gần đây và tiến độ hoàn thành story tại
                  trang báo cáo.
                </p>
              </div>
            </div>

            <div
              class="flex w-full flex-col gap-2 sm:w-auto sm:flex-shrink-0 sm:flex-row sm:justify-end"
            >
              <Link
                :href="route('profile.report')"
                class="inline-flex w-full items-center justify-center rounded-xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 sm:w-auto"
              >
                Xem báo cáo học tập
              </Link>
              <Link
                :href="route('profile.voice-actings')"
                class="inline-flex w-full items-center justify-center rounded-xl border-2 border-sky-600 bg-white px-4 py-2 text-sm font-semibold text-sky-700 transition hover:bg-sky-50 focus:outline-none focus:ring-2 focus:ring-sky-400 focus:ring-offset-2 sm:w-auto"
              >
                Xem video đã lồng tiếng
              </Link>
              <Link
                v-if="hasPaidOrder"
                :href="route('profile.orders')"
                class="inline-flex w-full items-center justify-center rounded-xl border border-amber-200 bg-amber-50 px-4 py-2 text-sm font-semibold text-amber-900 transition hover:bg-amber-100 focus:outline-none focus:ring-2 focus:ring-amber-300 focus:ring-offset-2 sm:w-auto"
              >
                Đơn hàng của bạn
              </Link>
            </div>
          </div>
        </div>
      </section>

      <!-- Hero -->
      <section class="relative overflow-hidden bg-[#4f67ff]">
        <div class="absolute inset-0 opacity-20">
          <div
            class="absolute -top-24 -left-24 h-80 w-80 rounded-full bg-white/20 blur-2xl"
          ></div>
          <div
            class="absolute -bottom-28 -right-28 h-96 w-96 rounded-full bg-yellow-300/20 blur-2xl"
          ></div>
        </div>

        <div
          class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-14 sm:py-16 lg:py-20"
        >
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 text-white">
              <p
                class="inline-flex items-center gap-2 rounded-full bg-white/10 px-4 py-2 text-sm font-semibold"
              >
                Cộng đồng
              </p>
              <h1
                class="mt-5 text-5xl sm:text-5xl lg:text-5xl font-extrabold tracking-tight leading-tight"
              >
                Cùng nhau học tiếng anh,
                <span class="text-yellow-300 pt-3">giỏi thật nhanh</span>
              </h1>
              <p class="mt-5 text-base sm:text-lg text-blue-100 max-w-2xl">
                • Luyện nghe
                <br />
                • Luyện đọc
                <br />
                • Luyện nói
                <br />
                • Thực hành để ghi nhớ
                <br />
                • Kèm mini game tạo hứng thú mỗi ngày
              </p>

              <div
                class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-2xl"
              >
                <Link
                  href="/stories"
                  class="rounded-2xl bg-white/10 border border-white/15 px-4 py-4 hover:bg-white/15 transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
                >
                  <div class="flex items-center gap-4">
                    <div
                      class="h-12 w-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center"
                    >
                      <svg
                        class="h-7 w-7 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 19V6l12-2v13"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M9 10l12-2"
                        />
                        <circle cx="7" cy="18" r="2" />
                        <circle cx="19" cy="16" r="2" />
                      </svg>
                    </div>
                    <p class="text-base text-white/95 leading-tight">Stories</p>
                  </div>
                </Link>
                <Link
                  href="/stories/l1-bat-and-friends-72-l1/01kn4gwees3j09pnps0j17jan1/quiz"
                  class="rounded-2xl bg-white/10 border border-white/15 px-4 py-4 hover:bg-white/15 transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
                >
                  <div class="flex items-center gap-4">
                    <div
                      class="h-12 w-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center"
                    >
                      <svg
                        class="h-7 w-7 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79"
                        />
                      </svg>
                    </div>
                    <p class="text-base text-white/95 leading-tight">Books</p>
                  </div>
                </Link>
                <Link
                  href="/exams"
                  class="rounded-2xl bg-white/10 border border-white/15 px-4 py-4 hover:bg-white/15 transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
                >
                  <div class="flex items-center gap-4">
                    <div
                      class="h-12 w-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center"
                    >
                      <svg
                        class="h-7 w-7 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M16 18a2 2 0 01-2 2H8a2 2 0 01-2-2v-6a2 2 0 012-2h6a2 2 0 012 2v6z"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 10V7a3 3 0 016 0v3"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M8 14h.01M12 14h.01M10 16h.01M14 16h.01"
                        />
                      </svg>
                    </div>
                    <p class="text-base text-white/95 leading-tight">Quiz</p>
                  </div>
                </Link>
                <Link
                  href="/maths"
                  class="rounded-2xl bg-white/10 border border-white/15 px-4 py-4 hover:bg-white/15 transition-colors focus:outline-none focus:ring-2 focus:ring-white/50"
                >
                  <div class="flex items-center gap-4">
                    <div
                      class="h-12 w-12 rounded-2xl bg-white/10 border border-white/15 flex items-center justify-center"
                    >
                      <svg
                        class="h-7 w-7 text-white"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="2"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M6 12h4l2 3 3-6h3"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5z"
                        />
                      </svg>
                    </div>
                    <p class="text-base text-white/95 leading-tight">Maths</p>
                  </div>
                </Link>
              </div>
            </div>

            <div class="lg:col-span-5">
              <div class="overflow-hidden">
                <img
                  src="/storage/homepage/english-for-children-4-to-6-years-old-1.png"
                  alt="Tiếng Anh cho trẻ 4–6 tuổi"
                  class="h-auto w-full object-cover"
                  loading="lazy"
                  decoding="async"
                />
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Banner: phương pháp học toàn diện -->
      <section class="bg-white">
        <div class="mx-auto w-full overflow-hidden">
          <HeroInner
            :registerLabel="`Xem ngay`"
            :register-href="route('maths.index')"
            :qtypesHref="`/maths#qtypes`"
          />
        </div>
      </section>

      <!-- Mini games -->
      <section id="games" class="bg-gray-50">
        <div class="mx-auto py-12 sm:py-16">
          <p
            class="inline-flex items-center gap-2 rounded-full border border-amber-200 bg-gradient-to-r from-amber-50 to-rose-50 px-4 py-2 text-[15px] font-bold text-amber-900 shadow-sm ring-1 ring-amber-100/70 sm:text-base"
          >
            <span class="text-lg" aria-hidden="true">🔔</span>
            Nội dung sẽ có trong thời gian sắp tới
          </p>
          <div
            class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:items-stretch lg:min-h-0"
          >
            <div
              class="flex min-h-0 flex-col lg:col-span-5 lg:h-full lg:min-h-0"
            >
              <div
                class="flex min-h-0 flex-1 flex-col overflow-hidden bg-white shadow-sm"
              >
                <img
                  src="/storage/homepage/activities.png"
                  alt="The 4 Pillars of Learning — nghe, đọc, nói và bài tập thực hành"
                  class="h-full w-full min-h-64 flex-1 object-cover object-center max-lg:max-h-[70vh] lg:min-h-0"
                  loading="lazy"
                  decoding="async"
                />
              </div>
            </div>

            <div class="flex min-h-0 flex-col lg:col-span-7">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <Link
                  href="/maths"
                  class="rounded-3xl bg-white border border-gray-200 p-6 hover:shadow-md transition-shadow focus:outline-none focus:ring-2 focus:ring-sky-300"
                >
                  <div
                    class="text-sky-700 bg-sky-50 border border-sky-100 inline-flex items-center justify-center h-12 w-12 rounded-2xl"
                    aria-label="Mục tiêu: Phản xạ nghe"
                    title="Mục tiêu: Phản xạ nghe"
                  >
                    <svg
                      class="h-7 w-7"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 3a9 9 0 00-9 9v3a3 3 0 003 3h1v-6H6a1 1 0 00-1 1v2a7 7 0 0114 0v-2a1 1 0 00-1-1h-1v6h1a3 3 0 003-3v-3a9 9 0 00-9-9z"
                      />
                    </svg>
                  </div>
                  <h3 class="mt-3 text-xl font-extrabold text-gray-900">
                    Nghe & chọn hình
                  </h3>
                  <p class="mt-2 text-gray-600">
                    Bé nghe một từ và chạm vào đúng hình. Đơn giản, phản xạ
                    nhanh.
                  </p>
                </Link>

                <Link
                  href="/maths"
                  class="rounded-3xl bg-white border border-gray-200 p-6 hover:shadow-md transition-shadow focus:outline-none focus:ring-2 focus:ring-emerald-300"
                >
                  <div
                    class="text-emerald-700 bg-emerald-50 border border-emerald-100 inline-flex items-center justify-center h-12 w-12 rounded-2xl"
                    aria-label="Mục tiêu: Ghép chữ tạo từ"
                    title="Mục tiêu: Ghép chữ tạo từ"
                  >
                    <svg
                      class="h-7 w-7"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M8 8h8M8 12h6M8 16h8"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 6a2 2 0 012-2h9a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6z"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M17 8l3 3m0 0l-3 3m3-3H14"
                      />
                    </svg>
                  </div>
                  <h3 class="mt-3 text-xl font-extrabold text-gray-900">
                    Kéo thả ghép từ
                  </h3>
                  <p class="mt-2 text-gray-600">
                    Kéo chữ cái/âm đầu để ghép thành từ theo hình minh hoạ.
                  </p>
                </Link>

                <Link
                  href="/maths"
                  class="rounded-3xl bg-white border border-gray-200 p-6 hover:shadow-md transition-shadow focus:outline-none focus:ring-2 focus:ring-violet-300"
                >
                  <div
                    class="text-violet-700 bg-violet-50 border border-violet-100 inline-flex items-center justify-center h-12 w-12 rounded-2xl"
                    aria-label="Mục tiêu: Sắp xếp câu đúng"
                    title="Mục tiêu: Sắp xếp câu đúng"
                  >
                    <svg
                      class="h-7 w-7"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M10 6h10M10 12h10M10 18h10"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M4 7l2-2 2 2M6 5v14"
                      />
                    </svg>
                  </div>
                  <h3 class="mt-3 text-xl font-extrabold text-gray-900">
                    Sắp xếp câu
                  </h3>
                  <p class="mt-2 text-gray-600">
                    Kéo thả để xếp câu đúng theo mẫu, luyện ngữ pháp nhẹ nhàng.
                  </p>
                </Link>

                <Link
                  href="/maths"
                  class="rounded-3xl bg-white border border-gray-200 p-6 hover:shadow-md transition-shadow focus:outline-none focus:ring-2 focus:ring-amber-300"
                >
                  <div
                    class="text-amber-700 bg-amber-50 border border-amber-100 inline-flex items-center justify-center h-12 w-12 rounded-2xl"
                    aria-label="Mục tiêu: Đọc hiểu ngữ cảnh"
                    title="Mục tiêu: Đọc hiểu ngữ cảnh"
                  >
                    <svg
                      class="h-7 w-7"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                      stroke-width="2"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79"
                      />
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M16.5 9.5l3 3m0 0l-3 3m3-3H12"
                      />
                    </svg>
                  </div>
                  <h3 class="mt-3 text-xl font-extrabold text-gray-900">
                    Đọc hiểu
                  </h3>
                  <p class="mt-2 text-gray-600">
                    Đoạn ngắn + câu hỏi nhanh để bé luyện kỹ năng đọc hiểu theo
                    ngữ cảnh.
                  </p>
                </Link>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>
  </MasterLayout>
</template>

<script setup>
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import HeroInner from '@/Components/Maths/HeroInner.vue';
import SeoHead from '@/Components/SeoHead.vue';
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const page = usePage();
const user = page.props.auth?.user || null;
const hasPaidOrder = Boolean(page.props?.hasPaidOrder);
</script>
