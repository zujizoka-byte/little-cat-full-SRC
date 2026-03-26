<template>
  <MasterLayout>
    <div class="w-full">
      <!-- Hero -->
      <section
        class="relative overflow-hidden bg-gradient-to-br from-sky-600 via-blue-700 to-indigo-800"
      >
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
                Học tiếng anh
              </p>
              <h1
                class="mt-5 text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight leading-tight"
              >
                Học tiếng Anh vui vẻ,
                <span class="text-yellow-300">giỏi thật nhanh</span>
              </h1>
              <p class="mt-5 text-base sm:text-lg text-blue-100 max-w-2xl">
                Luyện nghe • luyện đọc • luyện nói • luyện làm bài tập thực hành
                — kèm mini game theo độ tuổi để bé học đều và hứng thú mỗi ngày.
              </p>

              <div class="mt-8 flex flex-col sm:flex-row gap-3 sm:gap-4">
                <Link
                  href="/exams"
                  class="inline-flex items-center justify-center rounded-xl bg-yellow-300 px-6 py-3.5 font-bold text-blue-900 shadow-lg shadow-yellow-300/20 hover:bg-yellow-200 transition-colors"
                >
                  Bắt đầu luyện tập
                </Link>
                <a
                  href="#games"
                  class="inline-flex items-center justify-center rounded-xl border border-white/30 bg-white/10 px-6 py-3.5 font-bold text-white hover:bg-white/15 transition-colors"
                >
                  Xem mini game
                </a>
              </div>

              <div
                class="mt-10 grid grid-cols-2 sm:grid-cols-4 gap-4 max-w-2xl"
              >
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
                    <p class="text-base text-white/95 leading-tight">
                      Luyện nghe
                    </p>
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
                          d="M12 6.253c-2.27-1.19-4.64-1.79-7-1.79v14c2.36 0 4.73.6 7 1.79"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M12 6.253c2.27-1.19 4.64-1.79 7-1.79v14c-2.36 0-4.73.6-7 1.79"
                        />
                      </svg>
                    </div>
                    <p class="text-base text-white/95 leading-tight">
                      Đọc sách
                    </p>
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
                          d="M6 12h4l2 3 3-6h3"
                        />
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          d="M5 19a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5z"
                        />
                      </svg>
                    </div>
                    <p class="text-base text-white/95 leading-tight">Game</p>
                  </div>
                </Link>
              </div>
            </div>

            <div class="lg:col-span-5">
              <div
                class="rounded-3xl bg-white/10 border border-white/20 p-6 sm:p-8 backdrop-blur"
              >
                <div
                  class="rounded-2xl bg-white/95 border border-white/30 overflow-hidden"
                >
                  <div class="px-6 py-5 border-b border-gray-100">
                    <p class="text-sm font-semibold text-gray-500">
                      Hôm nay bé học gì?
                    </p>
                    <p class="mt-1 text-xl font-extrabold text-gray-900">
                      Chủ đề: Colors & Animals
                    </p>
                  </div>
                  <div class="p-6 space-y-4">
                    <div class="flex items-center gap-3">
                      <div
                        class="h-10 w-10 rounded-xl bg-sky-100 flex items-center justify-center text-sky-700 font-extrabold"
                      >
                        L
                      </div>
                      <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">
                          Luyện nghe
                        </p>
                        <p class="text-sm text-gray-600">
                          Nghe và chọn hình đúng
                        </p>
                      </div>
                      <span
                        class="text-xs font-bold text-sky-700 bg-sky-50 border border-sky-100 px-2 py-1 rounded-full"
                        >3 phút</span
                      >
                    </div>
                    <div class="flex items-center gap-3">
                      <div
                        class="h-10 w-10 rounded-xl bg-emerald-100 flex items-center justify-center text-emerald-700 font-extrabold"
                      >
                        R
                      </div>
                      <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">Luyện đọc</p>
                        <p class="text-sm text-gray-600">
                          Đọc câu ngắn theo tranh
                        </p>
                      </div>
                      <span
                        class="text-xs font-bold text-emerald-700 bg-emerald-50 border border-emerald-100 px-2 py-1 rounded-full"
                        >5 phút</span
                      >
                    </div>
                    <div class="flex items-center gap-3">
                      <div
                        class="h-10 w-10 rounded-xl bg-violet-100 flex items-center justify-center text-violet-700 font-extrabold"
                      >
                        S
                      </div>
                      <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">Luyện nói</p>
                        <p class="text-sm text-gray-600">
                          Nói theo mẫu + từ khóa
                        </p>
                      </div>
                      <span
                        class="text-xs font-bold text-violet-700 bg-violet-50 border border-violet-100 px-2 py-1 rounded-full"
                        >4 phút</span
                      >
                    </div>
                    <div class="flex items-center gap-3">
                      <div
                        class="h-10 w-10 rounded-xl bg-amber-100 flex items-center justify-center text-amber-700 font-extrabold"
                      >
                        P
                      </div>
                      <div class="flex-1">
                        <p class="text-sm font-bold text-gray-900">
                          Bài tập thực hành
                        </p>
                        <p class="text-sm text-gray-600">Điền từ + nối cặp</p>
                      </div>
                      <span
                        class="text-xs font-bold text-amber-700 bg-amber-50 border border-amber-100 px-2 py-1 rounded-full"
                        >6 phút</span
                      >
                    </div>
                  </div>
                  <div class="px-6 py-5 bg-gray-50 border-t border-gray-100">
                    <Link
                      href="/exams"
                      class="w-full inline-flex items-center justify-center rounded-xl bg-blue-700 px-5 py-3 font-bold text-white hover:bg-blue-800 transition-colors"
                    >
                      Vào danh sách bài luyện
                    </Link>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Mini games -->
      <section id="games" class="bg-gray-50">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
          <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
            <div class="lg:col-span-5">
              <h2
                class="mt-2 text-3xl sm:text-4xl font-extrabold text-gray-900"
              >
                Học như chơi theo từng độ tuổi
              </h2>
              <p class="mt-3 text-gray-600">
                Mỗi cấp lớp có dạng trò chơi phù hợp: thao tác đơn giản cho mầm
                non, tăng dần độ khó lên lớp 5.
              </p>
              <div class="mt-6 rounded-3xl border border-gray-200 bg-white p-6">
                <p class="text-sm font-bold text-gray-900">Gợi ý mini game</p>
                <div
                  class="mt-4 overflow-hidden rounded-2xl border border-gray-200 bg-gradient-to-br from-sky-50 via-white to-amber-50"
                >
                  <div
                    class="aspect-[16/9] w-full flex items-center justify-center"
                  >
                    <div class="text-center px-6">
                      <div
                        class="mx-auto h-48 w-48 rounded-[2.5rem] bg-blue-700 text-white flex items-center justify-center shadow-sm"
                      >
                        <svg
                          class="h-27 w-27"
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
                      <p class="mt-4 text-lg font-extrabold text-gray-900">
                        Mini game preview
                      </p>
                      <p class="mt-1 text-sm text-gray-600">
                        Ảnh minh hoạ tạm thời (sẽ thay ảnh thật sau)
                      </p>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <div class="lg:col-span-7">
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <Link
                  href="/exams"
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
                  href="/exams"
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
                  href="/exams"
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
                  href="/exams"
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
                    Đọc hiểu mini
                  </h3>
                  <p class="mt-2 text-gray-600">
                    Đoạn ngắn + câu hỏi nhanh để bé luyện kỹ năng đọc hiểu theo
                    ngữ cảnh.
                  </p>
                </Link>
              </div>

              <div
                class="mt-8 rounded-3xl bg-gradient-to-br from-blue-700 to-indigo-800 p-7 text-white overflow-hidden relative"
              >
                <div
                  class="absolute -top-10 -right-10 h-40 w-40 rounded-full bg-white/15 blur-2xl"
                ></div>
                <div class="relative">
                  <h3 class="text-2xl font-extrabold">Bé sẵn sàng bắt đầu?</h3>
                  <p class="mt-2 text-blue-100 max-w-2xl">
                    Vào danh sách bài luyện để chọn kỹ năng, cấp lớp và chủ đề
                    phù hợp.
                  </p>
                  <div class="mt-6 flex flex-col sm:flex-row gap-3">
                    <Link
                      href="/exams"
                      class="inline-flex items-center justify-center rounded-xl bg-yellow-300 px-6 py-3.5 font-bold text-blue-900 hover:bg-yellow-200 transition-colors"
                    >
                      Chọn bài luyện theo chủ đề
                    </Link>
                    <a
                      href="#games"
                      class="inline-flex items-center justify-center rounded-xl border border-white/25 bg-white/10 px-6 py-3.5 font-bold text-white hover:bg-white/15 transition-colors"
                    >
                      Xem mini game
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- Footer spacer -->
      <section class="bg-white">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10">
          <div
            class="rounded-3xl border border-gray-200 bg-white p-7 flex flex-col md:flex-row md:items-center md:justify-between gap-4"
          >
            <div>
              <p class="mt-1 text-2xl font-extrabold text-gray-900">
                10–15 phút luyện đều, tiến bộ rõ rệt
              </p>
              <p class="mt-2 text-gray-600">
                Chọn một kỹ năng + một mini game. Ngắn gọn nhưng hiệu quả cho
                trẻ em.
              </p>
            </div>
            <Link
              href="/exams"
              class="inline-flex items-center justify-center rounded-xl bg-blue-700 px-6 py-3.5 font-bold text-white hover:bg-blue-800 transition-colors"
            >
              Vào trang luyện thi
            </Link>
          </div>
        </div>
      </section>
    </div>
  </MasterLayout>
</template>

<script setup>
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import { Link } from '@inertiajs/vue3';
</script>
