<template>
  <AdminLayout>
    <!-- ── Top bar ─────────────────────────────────────────────────────────── -->
    <template #header>
      <div class="flex items-center gap-4">
        <!-- Back + title -->
        <Link
          :href="route('admin.books.index')"
          class="text-gray-400 hover:text-gray-600 shrink-0"
        >
          <svg
            class="w-5 h-5"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="2"
              d="M15 19l-7-7 7-7"
            />
          </svg>
        </Link>

        <div class="min-w-0 flex-1">
          <input
            v-model="bookForm.title"
            type="text"
            class="text-lg font-bold bg-transparent border-0 border-b border-transparent hover:border-gray-300 focus:border-blue-500 focus:outline-none focus:ring-0 transition-colors w-full max-w-sm"
          />
          <div class="text-xs text-gray-400 mt-0.5">slug: {{ book.slug }}</div>
        </div>

        <div class="flex items-center gap-2 shrink-0 ml-auto">
          <!-- Status -->
          <select
            v-model="bookForm.status"
            class="text-sm border border-gray-200 rounded-lg px-3 py-1.5 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            <option value="draft">📝 Nháp</option>
            <option value="published">✅ Xuất bản</option>
          </select>
          <!-- Save -->
          <button
            @click="saveBook"
            :disabled="saving"
            class="px-4 py-1.5 bg-blue-600 text-white text-sm font-semibold rounded-lg hover:bg-blue-700 disabled:opacity-50 transition-colors flex items-center gap-2"
          >
            <svg
              v-if="saving"
              class="w-3.5 h-3.5 animate-spin"
              fill="none"
              viewBox="0 0 24 24"
            >
              <circle
                class="opacity-25"
                cx="12"
                cy="12"
                r="10"
                stroke="currentColor"
                stroke-width="4"
              />
              <path
                class="opacity-75"
                fill="currentColor"
                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
              />
            </svg>
            {{ saving ? 'Đang lưu...' : 'Lưu sách' }}
          </button>
          <!-- Preview link -->
          <a
            :href="route('books.reading', { slug: book.slug }) + '?preview=1'"
            target="_blank"
            class="px-3 py-1.5 text-sm border border-gray-200 rounded-lg text-gray-600 hover:bg-gray-50 transition-colors"
            title="Xem trước sách"
            >👁 Xem</a
          >
        </div>
      </div>

      <!-- Save feedback -->
      <Transition name="fade-msg">
        <div
          v-if="saveMsg"
          class="absolute top-full left-1/2 -translate-x-1/2 mt-2 px-4 py-2 rounded-lg text-sm font-semibold shadow-lg z-50"
          :class="
            saveMsg.type === 'ok'
              ? 'bg-green-500 text-white'
              : 'bg-red-500 text-white'
          "
        >
          {{ saveMsg.text }}
        </div>
      </Transition>
    </template>

    <!-- ── Editor body: canvas + bottom page strip ───────────────────────── -->
    <div
      class="flex flex-col rounded-xl overflow-hidden border border-gray-200 bg-white"
      style="height: calc(100vh - 140px)"
    >
      <!-- ════════════════════════════════════════════
           MAIN — Page editor canvas
      ═════════════════════════════════════════════ -->
      <div class="flex-1 overflow-y-auto bg-gray-100 min-h-0">
        <!-- Empty state -->
        <div
          v-if="!currentPage"
          class="h-full flex flex-col items-center justify-center gap-4 text-gray-300"
        >
          <svg
            class="w-20 h-20"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              stroke-width="1"
              d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
            />
          </svg>
          <p class="text-sm">
            Nhấn <strong>+ Thêm trang</strong> ở sidebar để bắt đầu
          </p>
        </div>

        <div v-else class="max-w-2xl mx-auto p-5 space-y-4">
          <!-- ── Page settings bar ─────────────────────────────────────── -->
          <div class="bg-white rounded-xl border border-gray-200 p-4">
            <div class="flex flex-wrap items-center gap-4">
              <!-- Letter badge preview + input -->
              <div class="flex items-center gap-2">
                <div
                  class="w-11 h-11 rounded-lg flex items-center justify-center shrink-0"
                  style="background: #a8dfc9"
                >
                  <div
                    class="w-9 h-9 rounded-md bg-white border-2 border-[#1e2d6b] flex items-center justify-center"
                  >
                    <span
                      class="text-base font-bold leading-none"
                      :style="{ color: currentPage.color || '#1e2d6b' }"
                    >
                      {{ currentPage.letter || '?' }}
                    </span>
                  </div>
                </div>
                <div class="flex flex-col gap-1">
                  <label
                    class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide"
                    >Chữ cái</label
                  >
                  <input
                    v-model="currentPage.letter"
                    @blur="savePage"
                    maxlength="10"
                    placeholder="Aa"
                    class="w-16 px-2 py-1 border border-gray-200 rounded text-sm font-bold text-center focus:outline-none focus:ring-2 focus:ring-blue-500"
                  />
                </div>
              </div>

              <!-- Color -->
              <div class="flex flex-col gap-1">
                <label
                  class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide"
                  >Màu chữ</label
                >
                <input
                  type="color"
                  v-model="currentPage.color"
                  @change="savePage"
                  class="w-10 h-8 rounded border border-gray-200 cursor-pointer p-0.5"
                />
              </div>

              <!-- Page type select -->
              <div class="flex flex-col gap-1">
                <label
                  class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide"
                  >Loại trang</label
                >
                <select
                  :value="currentPage.type"
                  @change="setPageType($event.target.value)"
                  class="border border-gray-200 rounded-lg px-2.5 py-1.5 text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 bg-white cursor-pointer"
                >
                  <option value="multi_line">📄 Nhiều dòng</option>
                  <option value="multi_line_one_image">
                    🖼 1 ảnh + nhiều dòng
                  </option>
                  <option value="multi_line_one_image_full">
                    🌄 Ảnh full + dòng trái
                  </option>
                  <option value="single_line">➖ 1 dòng</option>
                </select>
              </div>

              <div class="ml-auto flex items-center gap-2">
                <!-- Generate all audio -->
                <button
                  @click="generateAllAudio"
                  :disabled="generatingAll || currentPage.lines.length === 0"
                  class="px-3 py-1.5 text-xs font-semibold text-purple-600 border border-purple-200 rounded-lg hover:bg-purple-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors flex items-center gap-1.5"
                  :title="
                    generatingAll
                      ? ''
                      : 'Tạo MP3 + speechmarks cho tất cả dòng chưa có audio'
                  "
                >
                  <svg
                    v-if="generatingAll"
                    class="w-3.5 h-3.5 animate-spin"
                    fill="none"
                    viewBox="0 0 24 24"
                  >
                    <circle
                      class="opacity-25"
                      cx="12"
                      cy="12"
                      r="10"
                      stroke="currentColor"
                      stroke-width="4"
                    />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                    />
                  </svg>
                  <span v-else>🎙</span>
                  {{
                    generatingAll
                      ? `${generatingAllProgress}/${generatingAllTotal}...`
                      : 'Tạo audio'
                  }}
                </button>

                <!-- Delete page -->
                <button
                  @click="confirmDeletePage(selectedIdx)"
                  class="px-3 py-1.5 text-xs text-red-500 border border-red-200 rounded-lg hover:bg-red-50 transition-colors flex items-center gap-1.5"
                >
                  <svg
                    class="w-3.5 h-3.5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="2"
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                  Xóa trang
                </button>
              </div>
            </div>
          </div>

          <!-- ── Page image (chỉ hiện với type multi_line_one_image) ───── -->
          <div
            v-if="
              currentPage.type === 'multi_line_one_image' ||
              currentPage.type === 'multi_line_one_image_full'
            "
            class="bg-white rounded-xl border border-gray-200 p-4"
          >
            <label
              class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide block mb-2"
              >Ảnh đại diện trang</label
            >
            <!-- ── Layout: Ảnh full width (multi_line_one_image_full) ── -->
            <template v-if="currentPage.type === 'multi_line_one_image_full'">
              <!-- Full-width preview -->
              <div v-if="currentPage.page_image_url" class="relative mb-3">
                <img
                  :src="currentPage.page_image_url"
                  class="w-full rounded-xl border border-gray-200 bg-gray-50 object-cover"
                  style="height: 200px"
                  alt=""
                />
                <button
                  @click="removePageImage"
                  class="absolute top-2 right-2 w-6 h-6 bg-red-500 text-white rounded-full text-sm flex items-center justify-center shadow leading-none hover:bg-red-600 transition-colors"
                  title="Xóa ảnh"
                >
                  ×
                </button>
              </div>
              <!-- Upload button — full width -->
              <label
                class="flex flex-col items-center justify-center w-full h-14 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-colors text-gray-400 hover:text-blue-500 gap-1"
              >
                <div class="flex items-center gap-2">
                  <svg
                    v-if="!uploadingPageImage"
                    class="w-4 h-4"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                  <svg
                    v-else
                    class="w-4 h-4 animate-spin"
                    fill="none"
                    viewBox="0 0 24 24"
                  >
                    <circle
                      class="opacity-25"
                      cx="12"
                      cy="12"
                      r="10"
                      stroke="currentColor"
                      stroke-width="4"
                    />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                    />
                  </svg>
                  <span class="text-xs font-semibold">
                    {{
                      uploadingPageImage
                        ? 'Đang upload...'
                        : currentPage.page_image_url
                          ? 'Thay ảnh'
                          : 'Chọn ảnh'
                    }}
                  </span>
                </div>
                <span class="text-[10px]"
                  >JPG, PNG, WebP, SVG — tối đa 5MB</span
                >
                <input
                  type="file"
                  class="hidden"
                  accept="image/*,image/svg+xml,.svg"
                  :disabled="uploadingPageImage"
                  @change="uploadPageImage($event)"
                />
              </label>
            </template>

            <!-- ── Layout: Thumbnail bên trái (multi_line_one_image) ── -->
            <div v-else class="flex items-start gap-4">
              <!-- Preview thumbnail -->
              <div class="relative shrink-0">
                <img
                  v-if="currentPage.page_image_url"
                  :src="currentPage.page_image_url"
                  class="w-32 h-32 object-contain rounded-xl border border-gray-200 bg-gray-50"
                  alt=""
                />
                <div
                  v-else
                  class="w-32 h-32 border-2 border-dashed border-gray-200 rounded-xl flex flex-col items-center justify-center text-gray-300 gap-1"
                >
                  <svg
                    class="w-8 h-8"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                  <span class="text-[10px]">Chưa có ảnh</span>
                </div>
                <!-- Remove btn -->
                <button
                  v-if="currentPage.page_image_url"
                  @click="removePageImage"
                  class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full text-[10px] flex items-center justify-center shadow leading-none"
                  title="Xóa ảnh"
                >
                  ×
                </button>
              </div>

              <!-- Upload -->
              <div class="flex-1">
                <label
                  class="flex flex-col items-center justify-center w-full h-20 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-colors text-gray-400 hover:text-blue-500 gap-1.5"
                >
                  <svg
                    v-if="!uploadingPageImage"
                    class="w-5 h-5"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                  >
                    <path
                      stroke-linecap="round"
                      stroke-linejoin="round"
                      stroke-width="1.5"
                      d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                    />
                  </svg>
                  <svg
                    v-else
                    class="w-5 h-5 animate-spin"
                    fill="none"
                    viewBox="0 0 24 24"
                  >
                    <circle
                      class="opacity-25"
                      cx="12"
                      cy="12"
                      r="10"
                      stroke="currentColor"
                      stroke-width="4"
                    />
                    <path
                      class="opacity-75"
                      fill="currentColor"
                      d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                    />
                  </svg>
                  <span class="text-xs font-semibold">
                    {{
                      uploadingPageImage
                        ? 'Đang upload...'
                        : currentPage.page_image_url
                          ? 'Thay ảnh'
                          : 'Chọn ảnh'
                    }}
                  </span>
                  <span class="text-[10px]"
                    >JPG, PNG, WebP, SVG — tối đa 5MB</span
                  >
                  <input
                    type="file"
                    class="hidden"
                    accept="image/*,image/svg+xml,.svg"
                    :disabled="uploadingPageImage"
                    @change="uploadPageImage($event)"
                  />
                </label>
              </div>
            </div>
          </div>

          <!-- ── Lines ──────────────────────────────────────────────────── -->
          <div class="space-y-3">
            <div
              v-for="(line, li) in currentPage.lines"
              :key="line.id"
              class="bg-white rounded-xl border border-gray-200 p-4 group transition-shadow hover:shadow-sm"
            >
              <div class="flex items-start gap-3">
                <!-- Line number -->
                <span
                  class="text-xs text-gray-300 font-mono mt-2.5 w-4 shrink-0 text-center select-none"
                  >{{ li + 1 }}</span
                >

                <!-- Content area -->
                <div class="flex-1 space-y-3 min-w-0">
                  <!-- Text input -->
                  <input
                    v-model="line.text"
                    @blur="saveLine(line)"
                    type="text"
                    placeholder="Nhập nội dung dòng... (VD: This is an apple.)"
                    class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 transition-colors"
                  />

                  <!-- Image + Audio row -->
                  <div class="flex items-center gap-3 flex-wrap">
                    <!-- Image / Emoji picker -->
                    <div class="shrink-0 relative">
                      <label
                        class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide block mb-1"
                        >Ảnh / Emoji</label
                      >

                      <!-- Current value display -->
                      <div class="group/img relative w-16 h-16">
                        <!-- Image -->
                        <img
                          v-if="line.image_url"
                          :src="line.image_url"
                          :alt="line.text"
                          class="w-16 h-16 object-cover rounded-xl border border-gray-200 cursor-pointer"
                          @click="togglePicker(line.id)"
                        />
                        <!-- Emoji -->
                        <div
                          v-else-if="lineEmoji(line)"
                          class="w-16 h-16 rounded-xl border border-gray-200 flex items-center justify-center text-4xl cursor-pointer hover:bg-gray-50"
                          @click="togglePicker(line.id)"
                        >
                          {{ lineEmoji(line) }}
                        </div>
                        <!-- Empty placeholder -->
                        <div
                          v-else
                          class="w-16 h-16 border-2 border-dashed border-gray-200 rounded-xl flex flex-col items-center justify-center cursor-pointer hover:border-blue-400 text-gray-300 hover:text-blue-400 transition-colors gap-0.5"
                          @click="togglePicker(line.id)"
                        >
                          <svg
                            class="w-5 h-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="1.5"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                          </svg>
                          <span class="text-[8px]">Chọn</span>
                        </div>
                        <!-- Remove btn -->
                        <button
                          v-if="line.image_url || lineEmoji(line)"
                          @click.stop="removeImage(line)"
                          class="absolute -top-1.5 -right-1.5 w-5 h-5 bg-red-500 text-white rounded-full text-[10px] hidden group-hover/img:flex items-center justify-center shadow leading-none"
                        >
                          ×
                        </button>
                      </div>

                      <!-- image_type select — chỉ hiện khi đã có ảnh/emoji -->
                      <div v-if="line.image_path" class="mt-1.5">
                        <select
                          v-model="line.image_type"
                          @change="saveLine(line)"
                          class="w-full text-[10px] border rounded px-1 py-0.5 focus:outline-none focus:ring-1 focus:ring-blue-500 cursor-pointer"
                          :class="
                            !line.image_type
                              ? 'border-amber-300 text-amber-600 bg-amber-50'
                              : 'border-gray-200 text-gray-600 bg-white'
                          "
                          title="Loại ảnh"
                        >
                          <option :value="null" disabled>⚠️ Chưa chọn</option>
                          <option value="emoji">😀 Emoji</option>
                          <option value="upload">🖼 Upload</option>
                        </select>
                      </div>

                      <!-- Picker popover -->
                      <div
                        v-if="activePicker === line.id"
                        class="absolute z-30 top-full mt-2 left-0 bg-white rounded-2xl shadow-xl border border-gray-200 w-72"
                      >
                        <!-- Tabs -->
                        <div
                          class="flex border-b border-gray-100 px-1 pt-1 gap-0.5"
                        >
                          <button
                            @click="pickerTab = 'emoji'"
                            class="flex-1 py-2 text-xs font-bold rounded-t-lg transition-colors"
                            :class="
                              pickerTab === 'emoji'
                                ? 'bg-blue-50 text-blue-600 border-b-2 border-blue-500'
                                : 'text-gray-500 hover:bg-gray-50'
                            "
                          >
                            😀 Emoji
                          </button>
                          <button
                            @click="pickerTab = 'upload'"
                            class="flex-1 py-2 text-xs font-bold rounded-t-lg transition-colors"
                            :class="
                              pickerTab === 'upload'
                                ? 'bg-blue-50 text-blue-600 border-b-2 border-blue-500'
                                : 'text-gray-500 hover:bg-gray-50'
                            "
                          >
                            🖼 Upload ảnh
                          </button>
                        </div>

                        <!-- Emoji tab -->
                        <div
                          v-if="pickerTab === 'emoji'"
                          class="flex flex-col"
                          style="max-height: 300px"
                        >
                          <!-- Search input -->
                          <div
                            class="px-2 py-2 border-b border-gray-100 shrink-0"
                          >
                            <div class="relative">
                              <svg
                                class="absolute left-2.5 top-1/2 -translate-y-1/2 w-3.5 h-3.5 text-gray-400 pointer-events-none"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                              >
                                <path
                                  stroke-linecap="round"
                                  stroke-linejoin="round"
                                  stroke-width="2"
                                  d="M21 21l-4.35-4.35M17 11A6 6 0 105 11a6 6 0 0012 0z"
                                />
                              </svg>
                              <input
                                v-model="emojiSearch"
                                type="text"
                                placeholder="Tìm emoji... (vd: mèo, apple, fire)"
                                class="w-full pl-7 pr-3 py-1.5 text-xs border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                @click.stop
                              />
                              <button
                                v-if="emojiSearch"
                                @click.stop="emojiSearch = ''"
                                class="absolute right-2 top-1/2 -translate-y-1/2 text-gray-400 hover:text-gray-600"
                              >
                                ×
                              </button>
                            </div>
                          </div>

                          <!-- Scrollable grid -->
                          <div class="overflow-y-auto flex-1 p-2">
                            <!-- Search results -->
                            <template v-if="emojiSearchResults !== null">
                              <p
                                v-if="emojiSearchResults.length === 0"
                                class="text-center text-xs text-gray-400 py-6"
                              >
                                Không tìm thấy emoji phù hợp 😕
                              </p>
                              <div v-else class="grid grid-cols-8 gap-0.5">
                                <button
                                  v-for="em in emojiSearchResults"
                                  :key="em"
                                  @click="selectEmoji(line, em)"
                                  class="text-xl p-1 rounded-lg hover:bg-blue-50 transition-colors leading-none"
                                >
                                  {{ em }}
                                </button>
                              </div>
                            </template>

                            <!-- Categories (no search) -->
                            <template v-else>
                              <div
                                v-for="[cat, emojis] in emojiCategories"
                                :key="cat"
                                class="mb-2"
                              >
                                <p
                                  class="text-[9px] text-gray-400 font-bold uppercase tracking-wider px-1 mb-1"
                                >
                                  {{ cat }}
                                </p>
                                <div class="grid grid-cols-8 gap-0.5">
                                  <button
                                    v-for="em in emojis"
                                    :key="em"
                                    @click="selectEmoji(line, em)"
                                    class="text-xl p-1 rounded-lg hover:bg-blue-50 transition-colors leading-none"
                                  >
                                    {{ em }}
                                  </button>
                                </div>
                              </div>
                            </template>
                          </div>
                        </div>

                        <!-- Upload -->
                        <div v-else class="p-4">
                          <label
                            class="flex flex-col items-center justify-center w-full h-24 border-2 border-dashed border-gray-200 rounded-xl cursor-pointer hover:border-blue-400 hover:bg-blue-50 transition-colors text-gray-400 hover:text-blue-500 gap-2"
                          >
                            <svg
                              class="w-6 h-6"
                              fill="none"
                              stroke="currentColor"
                              viewBox="0 0 24 24"
                            >
                              <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                              />
                            </svg>
                            <span class="text-xs font-semibold"
                              >Nhấn để chọn ảnh</span
                            >
                            <span class="text-[10px]"
                              >JPG, PNG, WebP, SVG — tối đa 5MB</span
                            >
                            <input
                              type="file"
                              class="hidden"
                              accept="image/*,image/svg+xml,.svg"
                              @change="uploadImage($event, line)"
                            />
                          </label>
                        </div>
                      </div>
                    </div>

                    <!-- Divider -->
                    <div class="w-px h-12 bg-gray-100 shrink-0" />

                    <!-- Audio section -->
                    <div class="flex-1 min-w-0">
                      <label
                        class="text-[10px] text-gray-400 font-semibold uppercase tracking-wide block mb-1"
                        >Audio (Polly)</label
                      >
                      <div class="flex items-center gap-2 flex-wrap">
                        <!-- Status badge -->
                        <span
                          v-if="line.audio_url"
                          class="inline-flex items-center gap-1 text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full font-semibold"
                        >
                          <svg
                            class="w-3 h-3"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              d="M9 16.17L4.83 12l-1.42 1.41L9 19 21 7l-1.41-1.41L9 16.17z"
                            />
                          </svg>
                          Đã có audio
                        </span>
                        <span v-else class="text-xs text-gray-400"
                          >Chưa có audio</span
                        >

                        <!-- Generate button -->
                        <button
                          @click="generateAudio(line)"
                          :disabled="line.generating || !line.text?.trim()"
                          class="inline-flex items-center gap-1.5 px-3 py-1 text-xs font-semibold rounded-lg border transition-all disabled:opacity-40 disabled:cursor-not-allowed"
                          :class="
                            line.audio_url
                              ? 'border-green-200 text-green-700 hover:bg-green-50'
                              : 'border-blue-200 text-blue-600 hover:bg-blue-50'
                          "
                        >
                          <svg
                            v-if="line.generating"
                            class="w-3 h-3 animate-spin"
                            fill="none"
                            viewBox="0 0 24 24"
                          >
                            <circle
                              class="opacity-25"
                              cx="12"
                              cy="12"
                              r="10"
                              stroke="currentColor"
                              stroke-width="4"
                            />
                            <path
                              class="opacity-75"
                              fill="currentColor"
                              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"
                            />
                          </svg>
                          <span v-else>🎙</span>
                          {{
                            line.generating
                              ? 'Đang tạo audio...'
                              : line.audio_url
                                ? 'Tạo lại'
                                : 'Tạo audio'
                          }}
                        </button>

                        <!-- Play / Stop audio preview -->
                        <button
                          v-if="line.audio_url"
                          @click="playAudio(line)"
                          class="inline-flex items-center justify-center w-7 h-7 rounded-full transition-all shrink-0"
                          :class="
                            playingLineId === line.id
                              ? 'bg-blue-100 text-blue-600'
                              : 'text-gray-400 hover:text-blue-500 hover:bg-blue-50'
                          "
                          :title="
                            playingLineId === line.id
                              ? 'Dừng lại'
                              : 'Nghe thử MP3'
                          "
                        >
                          <!-- Speaker / sound wave icon when idle -->
                          <svg
                            v-if="playingLineId !== line.id"
                            class="w-4 h-4"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              stroke-linecap="round"
                              stroke-linejoin="round"
                              stroke-width="2"
                              d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z"
                            />
                          </svg>
                          <!-- Stop (square) icon when playing -->
                          <svg
                            v-else
                            class="w-4 h-4"
                            fill="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <rect x="6" y="6" width="12" height="12" rx="1.5" />
                          </svg>
                        </button>

                        <!-- Speechmarks badge -->
                        <span
                          v-if="line.has_speechmarks"
                          class="text-[10px] text-purple-500 bg-purple-50 px-2 py-0.5 rounded-full font-semibold"
                          title="Đã có speechmarks để sync highlight"
                          >📍 Speechmarks</span
                        >
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Delete line -->
                <button
                  @click="deleteLine(line, li)"
                  class="opacity-0 group-hover:opacity-100 p-1.5 text-red-400 hover:text-red-600 hover:bg-red-50 rounded-lg transition-all shrink-0 mt-1"
                  title="Xóa dòng"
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
                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                    />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Add line button -->
            <button
              v-if="canAddLine"
              @click="addLine"
              :disabled="addingLine"
              class="w-full py-3.5 border-2 border-dashed border-gray-200 rounded-xl text-sm text-gray-400 hover:border-blue-300 hover:text-blue-500 transition-colors flex items-center justify-center gap-2 disabled:opacity-50"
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
                  d="M12 6v6m0 0v6m0-6h6m-6 0H6"
                />
              </svg>
              {{ addingLine ? 'Đang thêm...' : '+ Thêm dòng text' }}
            </button>
            <p v-else class="text-center text-xs text-gray-400 py-2">
              Loại trang "1 dòng" chỉ cho phép 1 dòng text
            </p>
          </div>
        </div>
      </div>

      <!-- ════════════════════════════════════════════
           BOTTOM — Horizontal page strip
      ═════════════════════════════════════════════ -->
      <div
        class="shrink-0 bg-white border-t border-gray-200 flex items-center gap-2 px-4 py-3 overflow-x-auto"
      >
        <!-- Page chips -->
        <button
          v-for="(pg, idx) in pages"
          :key="pg.id"
          @click="selectPage(idx)"
          class="group relative flex flex-col items-center justify-center gap-1 px-4 py-2.5 rounded-xl border-2 shrink-0 transition-all select-none min-w-[60px]"
          :class="
            selectedIdx === idx
              ? 'border-blue-500 bg-blue-50 text-blue-700'
              : 'border-gray-200 bg-white text-gray-500 hover:border-gray-300 hover:bg-gray-50'
          "
        >
          <!-- Color dot -->
          <span
            class="w-2.5 h-2.5 rounded-full shrink-0"
            :style="{ background: pg.color || '#1e2d6b' }"
          />
          <!-- Letter or page number -->
          <span class="text-sm font-bold leading-none">{{
            pg.letter || idx + 1
          }}</span>
          <!-- Page index -->
          <span class="text-[10px] text-gray-400 leading-none">{{
            idx + 1
          }}</span>
          <!-- Audio dot -->
          <span
            v-if="pg.lines.some(l => l.audio_url)"
            class="w-1.5 h-1.5 rounded-full bg-green-400 shrink-0"
            title="Có audio"
          />
          <!-- Delete on hover -->
          <span
            @click.stop="confirmDeletePage(idx)"
            class="hidden group-hover:flex absolute -top-1.5 -right-1.5 items-center justify-center w-4 h-4 rounded-full bg-red-500 text-white leading-none text-[10px] cursor-pointer shadow"
            >×</span
          >
        </button>

        <!-- Divider -->
        <div
          v-if="pages.length > 0"
          class="w-px h-8 bg-gray-200 shrink-0 mx-1"
        />

        <!-- Add page -->
        <button
          @click="addPage"
          :disabled="addingPage"
          class="flex flex-col items-center justify-center gap-1 px-4 py-2.5 rounded-xl border-2 border-dashed border-gray-200 text-gray-400 hover:border-blue-400 hover:text-blue-500 transition-colors shrink-0 disabled:opacity-50 min-w-[60px]"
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
              d="M12 6v6m0 0v6m0-6h6m-6 0H6"
            />
          </svg>
          <span class="text-[11px] font-semibold">{{
            addingPage ? '...' : 'Thêm'
          }}</span>
        </button>

        <!-- Total count -->
        <span class="ml-auto shrink-0 text-xs text-gray-400 font-medium pr-1">
          {{ pages.length }} trang
        </span>
      </div>
    </div>

    <!-- ── Delete page confirm ────────────────────────────────────────────── -->
    <div
      v-if="deletePageTarget !== null"
      class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
    >
      <div class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
        <h3 class="text-base font-bold text-gray-900 mb-2">
          Xóa trang {{ deletePageTarget + 1 }}?
        </h3>
        <p class="text-sm text-gray-500 mb-5">
          Tất cả dòng và audio của trang này sẽ bị xóa.
        </p>
        <div class="flex justify-end gap-3">
          <button
            @click="deletePageTarget = null"
            class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
          >
            Hủy
          </button>
          <button
            @click="doDeletePage"
            :disabled="deletingPage"
            class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50"
          >
            {{ deletingPage ? 'Đang xóa...' : 'Xóa trang' }}
          </button>
        </div>
      </div>
    </div>

    <!-- ── Delete line confirm ─────────────────────────────────────────────── -->
    <div
      v-if="deleteLineTarget !== null"
      class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
    >
      <div class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
        <h3 class="text-base font-bold text-gray-900 mb-2">Xóa dòng này?</h3>
        <p class="text-sm text-gray-500 mb-5">
          <span v-if="deleteLineTarget.line.text?.trim()" class="italic"
            >"{{ deleteLineTarget.line.text }}"</span
          >
          <span v-else>Dòng chưa có nội dung.</span>
          <br />Audio và ảnh của dòng này cũng sẽ bị xóa.
        </p>
        <div class="flex justify-end gap-3">
          <button
            @click="deleteLineTarget = null"
            class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
          >
            Hủy
          </button>
          <button
            @click="doDeleteLine"
            :disabled="deletingLine"
            class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50"
          >
            {{ deletingLine ? 'Đang xóa...' : 'Xóa dòng' }}
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import axios from 'axios';

// ── Emoji picker data (emoji + keywords cho search) ────────────────────────────
const emojiData = [
  // Động vật
  { e: '🐱', k: 'mèo cat kitten animal' },
  { e: '🐶', k: 'chó dog puppy animal' },
  { e: '🐻', k: 'gấu bear animal' },
  { e: '🐼', k: 'gấu trúc panda animal' },
  { e: '🐨', k: 'koala gấu koala animal' },
  { e: '🐯', k: 'hổ tiger animal' },
  { e: '🦁', k: 'sư tử lion animal' },
  { e: '🦊', k: 'cáo fox animal' },
  { e: '🐸', k: 'ếch frog animal' },
  { e: '🐵', k: 'khỉ monkey animal' },
  { e: '🐔', k: 'gà chicken animal' },
  { e: '🐧', k: 'chim cánh cụt penguin animal' },
  { e: '🐦', k: 'chim bird animal' },
  { e: '🦆', k: 'vịt duck animal' },
  { e: '🦅', k: 'đại bàng eagle animal' },
  { e: '🦉', k: 'cú owl animal' },
  { e: '🐺', k: 'sói wolf animal' },
  { e: '🐴', k: 'ngựa horse animal' },
  { e: '🦄', k: 'kỳ lân unicorn animal' },
  { e: '🐝', k: 'ong bee animal insect' },
  { e: '🦋', k: 'bướm butterfly animal insect' },
  { e: '🐌', k: 'ốc sên snail animal' },
  { e: '🐞', k: 'bọ rùa ladybug animal insect' },
  { e: '🐢', k: 'rùa turtle animal' },
  { e: '🐍', k: 'rắn snake animal' },
  { e: '🐙', k: 'bạch tuộc octopus animal' },
  { e: '🐟', k: 'cá fish animal' },
  { e: '🐬', k: 'cá heo dolphin animal' },
  { e: '🐳', k: 'cá voi whale animal' },
  { e: '🦈', k: 'cá mập shark animal' },
  { e: '🦭', k: 'hải cẩu seal animal' },
  { e: '🐊', k: 'cá sấu crocodile alligator animal' },
  { e: '🦒', k: 'hươu cao cổ giraffe animal' },
  { e: '🦓', k: 'ngựa vằn zebra animal' },
  { e: '🐘', k: 'voi elephant animal' },
  { e: '🦏', k: 'tê giác rhinoceros animal' },
  { e: '🐆', k: 'báo leopard animal' },
  { e: '🐅', k: 'hổ tiger animal' },
  { e: '🐄', k: 'bò cow animal' },
  { e: '🐖', k: 'lợn pig animal' },
  { e: '🐑', k: 'cừu sheep animal' },
  { e: '🦌', k: 'hươu deer animal' },
  { e: '🦜', k: 'vẹt parrot animal' },
  { e: '🐇', k: 'thỏ rabbit animal' },
  { e: '🐿️', k: 'sóc squirrel animal' },
  { e: '🦔', k: 'nhím hedgehog animal' },
  // Trái cây
  { e: '🍎', k: 'táo apple fruit red' },
  { e: '🍊', k: 'cam orange fruit' },
  { e: '🍋', k: 'chanh vàng lemon fruit' },
  { e: '🍌', k: 'chuối banana fruit yellow' },
  { e: '🍍', k: 'dứa pineapple fruit' },
  { e: '🍑', k: 'đào peach fruit' },
  { e: '🍒', k: 'anh đào cherry fruit red' },
  { e: '🍓', k: 'dâu strawberry fruit red' },
  { e: '🍇', k: 'nho grape fruit' },
  { e: '🍉', k: 'dưa hấu watermelon fruit' },
  { e: '🍐', k: 'lê pear fruit' },
  { e: '🥝', k: 'kiwi fruit' },
  { e: '🍅', k: 'cà chua tomato fruit' },
  { e: '🥥', k: 'dừa coconut fruit' },
  { e: '🫐', k: 'việt quất blueberry fruit' },
  // Đồ ăn
  { e: '🍆', k: 'cà tím eggplant vegetable' },
  { e: '🥑', k: 'bơ avocado fruit vegetable' },
  { e: '🌽', k: 'ngô bắp corn vegetable' },
  { e: '🥕', k: 'cà rốt carrot vegetable orange' },
  { e: '🥔', k: 'khoai tây potato vegetable' },
  { e: '🍞', k: 'bánh mì bread food' },
  { e: '🧀', k: 'phô mai cheese food' },
  { e: '🥚', k: 'trứng egg food' },
  { e: '🍳', k: 'trứng chiên fried egg food' },
  { e: '🍕', k: 'pizza food' },
  { e: '🍔', k: 'burger hamburger food' },
  { e: '🍟', k: 'khoai chiên french fries food' },
  { e: '🌭', k: 'xúc xích hot dog food' },
  { e: '🍦', k: 'kem ice cream food' },
  { e: '🎂', k: 'bánh sinh nhật cake birthday food' },
  { e: '🍩', k: 'donut bánh vòng food' },
  { e: '🍪', k: 'bánh quy cookie food' },
  { e: '🍫', k: 'chocolate food' },
  { e: '🍬', k: 'kẹo candy food' },
  { e: '🍭', k: 'kẹo mút lollipop candy food' },
  { e: '🍰', k: 'bánh kem cake food' },
  // Thiên nhiên
  { e: '🌲', k: 'cây pine tree nature' },
  { e: '🌳', k: 'cây tree nature' },
  { e: '🌴', k: 'cây dừa palm tree nature' },
  { e: '🌵', k: 'xương rồng cactus nature' },
  { e: '🌿', k: 'lá herb nature green' },
  { e: '🍀', k: 'cỏ ba lá clover nature' },
  { e: '🌺', k: 'hoa hibiscus flower nature' },
  { e: '🌸', k: 'hoa anh đào cherry blossom flower nature' },
  { e: '🌼', k: 'hoa cúc daisy flower nature' },
  { e: '🌻', k: 'hoa hướng dương sunflower nature' },
  { e: '🌹', k: 'hoa hồng rose flower nature' },
  { e: '🌷', k: 'hoa tulip flower nature' },
  { e: '🌏', k: 'trái đất earth globe nature' },
  { e: '☀️', k: 'mặt trời sun nature' },
  { e: '🌙', k: 'mặt trăng moon nature' },
  { e: '⭐', k: 'sao star nature' },
  { e: '🌈', k: 'cầu vồng rainbow nature' },
  { e: '❄️', k: 'tuyết snow ice nature' },
  { e: '🔥', k: 'lửa fire nature' },
  { e: '💧', k: 'nước water drop nature' },
  { e: '🌊', k: 'sóng wave ocean nature' },
  { e: '⚡', k: 'sét lightning thunder nature' },
  { e: '🌾', k: 'lúa wheat rice nature' },
  { e: '🍁', k: 'lá maple leaf nature' },
  { e: '🌱', k: 'cây con sprout plant nature' },
  // Đồ vật
  { e: '📚', k: 'sách book education' },
  { e: '✏️', k: 'bút chì pencil draw education' },
  { e: '🎒', k: 'ba lô backpack school' },
  { e: '🎨', k: 'bảng màu palette art draw' },
  { e: '🏆', k: 'cúp cup trophy award' },
  { e: '🎯', k: 'bia target' },
  { e: '🎲', k: 'xúc xắc dice game' },
  { e: '🎮', k: 'gamepad game controller' },
  { e: '🎸', k: 'đàn ghi ta guitar music' },
  { e: '🎹', k: 'đàn piano keyboard music' },
  { e: '🥁', k: 'trống drum music' },
  { e: '🎤', k: 'micro microphone music' },
  { e: '📷', k: 'máy ảnh camera photo' },
  { e: '💻', k: 'máy tính laptop computer' },
  { e: '📱', k: 'điện thoại phone mobile' },
  { e: '🔑', k: 'chìa khóa key' },
  { e: '💡', k: 'bóng đèn lightbulb idea' },
  { e: '✂️', k: 'kéo scissors cut' },
  { e: '🔧', k: 'cờ lê wrench tool' },
  { e: '🎁', k: 'quà gift present' },
  { e: '🎈', k: 'bóng bay balloon party' },
  { e: '🎉', k: 'tiệc party celebration' },
  { e: '⚽', k: 'bóng đá football soccer ball sport' },
  { e: '🏀', k: 'bóng rổ basketball sport' },
  { e: '🎾', k: 'tennis sport ball' },
  { e: '🏓', k: 'bóng bàn ping pong sport' },
  // Phương tiện
  { e: '🚗', k: 'ô tô xe car vehicle' },
  { e: '🚕', k: 'taxi car vehicle' },
  { e: '🚌', k: 'xe buýt bus vehicle' },
  { e: '🏎️', k: 'xe đua racing car vehicle' },
  { e: '🚓', k: 'xe cảnh sát police car vehicle' },
  { e: '🚑', k: 'xe cứu thương ambulance vehicle' },
  { e: '🚒', k: 'xe cứu hỏa fire truck vehicle' },
  { e: '🚜', k: 'máy cày tractor vehicle farm' },
  { e: '🚲', k: 'xe đạp bicycle bike vehicle' },
  { e: '✈️', k: 'máy bay airplane plane vehicle' },
  { e: '🚀', k: 'tên lửa rocket space vehicle' },
  { e: '🛸', k: 'đĩa bay ufo vehicle' },
  { e: '🚁', k: 'trực thăng helicopter vehicle' },
  { e: '⛵', k: 'thuyền buồm sailboat vehicle' },
  { e: '🚢', k: 'tàu ship boat vehicle' },
  { e: '🚂', k: 'tàu hỏa train vehicle' },
  { e: '🚤', k: 'tàu tốc hành speedboat vehicle' },
];

// Categories for display when not searching
const emojiCategories = [
  ['Động vật', emojiData.filter(d => d.k.includes('animal')).map(d => d.e)],
  [
    'Trái cây & Đồ ăn',
    emojiData
      .filter(
        d =>
          d.k.includes('fruit') ||
          d.k.includes('food') ||
          d.k.includes('vegetable')
      )
      .map(d => d.e),
  ],
  ['Thiên nhiên', emojiData.filter(d => d.k.includes('nature')).map(d => d.e)],
  [
    'Đồ vật',
    emojiData
      .filter(
        d =>
          d.k.includes('education') ||
          d.k.includes('music') ||
          d.k.includes('sport') ||
          d.k.includes('tool') ||
          d.k.includes('party') ||
          d.k.includes('game') ||
          d.k.includes('art') ||
          d.k.includes('camera') ||
          d.k.includes('computer') ||
          d.k.includes('phone') ||
          d.k.includes('key') ||
          d.k.includes('gift') ||
          d.k.includes('balloon')
      )
      .map(d => d.e),
  ],
  ['Phương tiện', emojiData.filter(d => d.k.includes('vehicle')).map(d => d.e)],
];

// ── Props ─────────────────────────────────────────────────────────────────────
const props = defineProps({
  book: Object,
  pages: Array,
});

// ── State ─────────────────────────────────────────────────────────────────────
const pages = ref(
  props.pages.map(pg => ({
    ...pg,
    lines: pg.lines.map(ln => ({ ...ln, generating: false })),
  }))
);

const selectedIdx = ref(pages.value.length > 0 ? 0 : -1);
const currentPage = computed(() => pages.value[selectedIdx.value] ?? null);

const bookForm = ref({
  title: props.book.title,
  slug: props.book.slug,
  status: props.book.status,
});
const saving = ref(false);
const saveMsg = ref(null);

const addingPage = ref(false);
const addingLine = ref(false);
const deletePageTarget = ref(null);
const deletingPage = ref(false);

const deleteLineTarget = ref(null); // { line, li }
const deletingLine = ref(false);

const generatingAll = ref(false);
const generatingAllProgress = ref(0);
const generatingAllTotal = ref(0);

// ── Emoji / image picker ──────────────────────────────────────────────────────
const activePicker = ref(null); // line.id | null
const pickerTab = ref('emoji');
const emojiSearch = ref('');

const emojiSearchResults = computed(() => {
  const q = emojiSearch.value.trim().toLowerCase();
  if (!q) return null;
  return emojiData.filter(d => d.k.includes(q)).map(d => d.e);
});

function lineEmoji(line) {
  if (line.image_type === 'upload') return null;
  return line.image_path || null;
}

function togglePicker(lineId) {
  activePicker.value = activePicker.value === lineId ? null : lineId;
  pickerTab.value = 'emoji';
  emojiSearch.value = '';
}

function closePicker() {
  activePicker.value = null;
  emojiSearch.value = '';
}

// Close picker when clicking outside
function onDocClick(e) {
  if (!e.target.closest('.relative')) closePicker();
}
onMounted(() => document.addEventListener('click', onDocClick, true));
onBeforeUnmount(() => {
  document.removeEventListener('click', onDocClick, true);
  // Stop any playing audio when leaving the page
  if (currentAudio) {
    currentAudio.pause();
    currentAudio = null;
  }
});

const canAddLine = computed(() => {
  if (!currentPage.value) return false;
  if (currentPage.value.type === 'single_line')
    return currentPage.value.lines.length === 0;
  return true;
});

// ── Helpers ───────────────────────────────────────────────────────────────────
function showMsg(text, type = 'ok', ms = 2500) {
  saveMsg.value = { text, type };
  setTimeout(() => {
    saveMsg.value = null;
  }, ms);
}

// ── Book ──────────────────────────────────────────────────────────────────────
async function saveBook() {
  saving.value = true;
  try {
    await axios.put(route('admin.books.update', props.book.id), bookForm.value);
    showMsg('✅ Đã lưu thông tin sách');
  } catch (e) {
    showMsg(
      '❌ Lỗi khi lưu: ' + (e.response?.data?.message ?? e.message),
      'err'
    );
  } finally {
    saving.value = false;
  }
}

// ── Pages ─────────────────────────────────────────────────────────────────────
function selectPage(idx) {
  selectedIdx.value = idx;
}

async function addPage() {
  addingPage.value = true;
  try {
    const { data } = await axios.post(
      route('admin.books.pages.store', props.book.id),
      {
        type: 'multi_line',
        sort_order: pages.value.length,
      }
    );
    pages.value.push({ ...data.page, lines: [] });
    selectedIdx.value = pages.value.length - 1;
  } catch (e) {
    showMsg('❌ Lỗi khi thêm trang', 'err');
  } finally {
    addingPage.value = false;
  }
}

async function savePage() {
  if (!currentPage.value) return;
  try {
    await axios.put(
      route('admin.books.pages.update', {
        book: props.book.id,
        page: currentPage.value.id,
      }),
      {
        type: currentPage.value.type,
        letter: currentPage.value.letter,
        color: currentPage.value.color,
        sort_order: currentPage.value.sort_order,
      }
    );
  } catch (e) {
    console.error('savePage error', e);
  }
}

function setPageType(type) {
  currentPage.value.type = type;
  savePage();
}

function confirmDeletePage(idx) {
  deletePageTarget.value = idx;
}

async function doDeletePage() {
  const idx = deletePageTarget.value;
  const pg = pages.value[idx];
  deletingPage.value = true;
  try {
    await axios.delete(
      route('admin.books.pages.destroy', { book: props.book.id, page: pg.id })
    );
    pages.value.splice(idx, 1);
    if (selectedIdx.value >= pages.value.length)
      selectedIdx.value = pages.value.length - 1;
  } catch (e) {
    showMsg('❌ Lỗi khi xóa trang', 'err');
  } finally {
    deletingPage.value = false;
    deletePageTarget.value = null;
  }
}

// ── Lines ─────────────────────────────────────────────────────────────────────
async function addLine() {
  const pg = currentPage.value;
  addingLine.value = true;
  try {
    const { data } = await axios.post(
      route('admin.books.lines.store', { book: props.book.id, page: pg.id }),
      { text: '', sort_order: pg.lines.length }
    );
    pg.lines.push({ ...data.line, generating: false });
  } catch (e) {
    showMsg('❌ Lỗi khi thêm dòng', 'err');
  } finally {
    addingLine.value = false;
  }
}

async function saveLine(line) {
  if (!currentPage.value) return;
  try {
    await axios.put(
      route('admin.books.lines.update', {
        book: props.book.id,
        page: currentPage.value.id,
        line: line.id,
      }),
      {
        text: line.text,
        image_path: line.image_path,
        image_type: line.image_type ?? null,
        sort_order: line.sort_order,
      }
    );
  } catch (e) {
    console.error('saveLine error', e);
  }
}

function deleteLine(line, li) {
  deleteLineTarget.value = { line, li };
}

async function doDeleteLine() {
  const { line, li } = deleteLineTarget.value;
  deletingLine.value = true;
  try {
    await axios.delete(
      route('admin.books.lines.destroy', {
        book: props.book.id,
        page: currentPage.value.id,
        line: line.id,
      })
    );
    currentPage.value.lines.splice(li, 1);
  } catch (e) {
    showMsg('❌ Lỗi khi xóa dòng', 'err');
  } finally {
    deletingLine.value = false;
    deleteLineTarget.value = null;
  }
}

// ── Page image upload ─────────────────────────────────────────────────────────
const uploadingPageImage = ref(false);

async function uploadPageImage(event) {
  const file = event.target.files?.[0];
  if (!file || !currentPage.value) return;
  uploadingPageImage.value = true;
  const fd = new FormData();
  fd.append('image', file);
  try {
    const { data } = await axios.post(
      route('admin.books.pages.update-image', {
        book: props.book.id,
        page: currentPage.value.id,
      }),
      fd
    );
    currentPage.value.page_image_url = data.page_image_url;
    showMsg('✅ Đã upload ảnh trang');
  } catch (e) {
    showMsg(
      '❌ Lỗi upload ảnh: ' + (e.response?.data?.message ?? e.message),
      'err'
    );
  } finally {
    uploadingPageImage.value = false;
    event.target.value = '';
  }
}

async function removePageImage() {
  if (!currentPage.value) return;
  currentPage.value.page_image_url = null;
  try {
    await axios.put(
      route('admin.books.pages.update', {
        book: props.book.id,
        page: currentPage.value.id,
      }),
      { page_image_path: null }
    );
  } catch (e) {
    console.error('removePageImage error', e);
  }
}

// ── Image upload ──────────────────────────────────────────────────────────────
async function uploadImage(event, line) {
  const file = event.target.files?.[0];
  if (!file) return;
  const fd = new FormData();
  fd.append('image', file);
  try {
    const { data } = await axios.post(route('admin.media.upload-image'), fd);
    line.image_path = data.path;
    line.image_url = data.url;
    line.image_type = 'upload';
    await saveLine(line);
    closePicker();
  } catch (e) {
    showMsg(
      '❌ Lỗi upload ảnh: ' + (e.response?.data?.message ?? e.message),
      'err'
    );
  }
  event.target.value = '';
}

async function removeImage(line) {
  line.image_path = null;
  line.image_url = null;
  line.image_type = null;
  await saveLine(line);
}

// ── Emoji select ──────────────────────────────────────────────────────────────
async function selectEmoji(line, emoji) {
  line.image_path = emoji;
  line.image_url = null;
  line.image_type = 'emoji';
  await saveLine(line);
  closePicker();
}

// ── Audio playback ────────────────────────────────────────────────────────────
const playingLineId = ref(null);
let currentAudio = null;

function playAudio(line) {
  // If same line — stop
  if (playingLineId.value === line.id) {
    currentAudio?.pause();
    currentAudio = null;
    playingLineId.value = null;
    return;
  }
  // Stop whatever is playing
  if (currentAudio) {
    currentAudio.pause();
    currentAudio = null;
    playingLineId.value = null;
  }
  // Play new
  const audio = new Audio(line.audio_url);
  currentAudio = audio;
  playingLineId.value = line.id;
  audio.play().catch(err => {
    console.error('Audio play error:', err);
    playingLineId.value = null;
    currentAudio = null;
  });
  audio.addEventListener('ended', () => {
    playingLineId.value = null;
    currentAudio = null;
  });
  audio.addEventListener('error', () => {
    playingLineId.value = null;
    currentAudio = null;
  });
}

// ── Audio generation ──────────────────────────────────────────────────────────
async function generateAudio(line) {
  if (!line.text?.trim() || line.generating) return;
  line.generating = true;
  try {
    const { data } = await axios.post(
      route('admin.books.lines.generate-audio', {
        book: props.book.id,
        page: currentPage.value.id,
        line: line.id,
      })
    );
    line.audio_url = data.audio_url;
    line.has_speechmarks = data.speechmarks?.length > 0;
    showMsg('🎙 Audio đã được tạo thành công!');
  } catch (e) {
    showMsg(
      '❌ Lỗi tạo audio: ' + (e.response?.data?.error ?? e.message),
      'err'
    );
  } finally {
    line.generating = false;
  }
}

async function generateAllAudio() {
  if (!currentPage.value) return;
  const pending = currentPage.value.lines.filter(
    l => l.text?.trim() && !l.audio_url
  );
  if (pending.length === 0) {
    showMsg('Tất cả dòng đã có audio rồi!');
    return;
  }
  generatingAll.value = true;
  generatingAllProgress.value = 0;
  generatingAllTotal.value = pending.length;
  for (const line of pending) {
    await generateAudio(line);
    generatingAllProgress.value++;
  }
  generatingAll.value = false;
  showMsg(`✅ Đã tạo audio cho ${pending.length} dòng!`);
}
</script>

<style scoped>
.fade-msg-enter-active,
.fade-msg-leave-active {
  transition:
    opacity 0.3s,
    transform 0.3s;
}
.fade-msg-enter-from,
.fade-msg-leave-to {
  opacity: 0;
  transform: translateX(-50%) translateY(-6px);
}
</style>
