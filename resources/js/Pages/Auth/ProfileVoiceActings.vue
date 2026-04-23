<template>
  <div class="min-h-screen bg-gray-50">
    <Header />

    <Breadcrumb />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
      <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
        <Sidebar />

        <div class="flex-1">
          <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
              <h1 class="text-lg sm:text-xl font-semibold text-gray-900">
                Danh sách lồng tiếng
              </h1>
              <p class="mt-1 text-sm text-gray-500 hidden md:block">
                Trạng thái xử lý, thời gian tạo, bài học, story — kèm hạn tải
                video trong cột Tải về khi có thời hạn lưu trữ.
              </p>
              <p class="mt-1 text-xs text-gray-500 md:hidden leading-relaxed">
                Mỗi thẻ là một bản ghi: trạng thái ở trên cùng, bấm
                <span class="font-medium text-gray-700">Xem lại</span>
                khi video đã xong.
              </p>
            </div>

            <div
              v-if="!recordings.data?.length"
              class="px-4 sm:px-6 py-12 text-center text-gray-500 text-sm"
            >
              Bạn chưa có bản lồng tiếng nào.
            </div>

            <!-- Desktop -->
            <div v-else class="hidden md:block overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Ngày giờ
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Story
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Bài học
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Trạng thái
                    </th>
                    <th
                      scope="col"
                      class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
                    >
                      Tải về
                    </th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="row in recordings.data" :key="row.id">
                    <td
                      class="px-4 py-3 text-sm text-gray-900 whitespace-nowrap"
                    >
                      {{ row.created_at }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900">
                      {{ row.story_name }}
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900">
                      {{ row.lesson_name }}
                    </td>
                    <td class="px-4 py-3 text-sm">
                      <span :class="statusClass(row.status)">{{
                        row.status_label
                      }}</span>
                      <p
                        v-if="row.status === 'error' && row.error_message"
                        class="mt-1 text-xs text-red-600 max-w-xs truncate"
                        :title="row.error_message"
                      >
                        {{ row.error_message }}
                      </p>
                    </td>
                    <td class="px-4 py-3 text-sm text-right align-top">
                      <div class="flex flex-col items-end gap-1">
                        <button
                          v-if="row.can_download && row.output_url"
                          type="button"
                          class="inline-flex items-center px-3 py-1.5 rounded-lg text-xs sm:text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60 whitespace-nowrap"
                          @click.prevent="openPreview(row)"
                        >
                          Xem lại
                        </button>
                        <p
                          v-if="row.can_download && row.download_deadline_at"
                          class="text-[11px] sm:text-xs text-gray-500 max-w-[14rem] leading-snug text-right"
                        >
                          Hạn tải video:
                          <time :datetime="row.expires_at">{{
                            row.download_deadline_at
                          }}</time>
                        </p>
                        <p
                          v-else-if="
                            row.can_download && !row.download_deadline_at
                          "
                          class="text-[11px] sm:text-xs text-gray-500 max-w-[14rem] leading-snug text-right"
                        >
                          Có thể tải video không giới hạn thời gian (theo chính
                          sách hiện tại).
                        </p>
                        <p
                          v-else-if="
                            row.status === 'done' &&
                            row.is_download_expired &&
                            row.download_deadline_at
                          "
                          class="text-[11px] sm:text-xs text-amber-800 bg-amber-50 rounded px-2 py-1 max-w-[14rem] leading-snug text-right"
                        >
                          Đã hết hạn tải lúc
                          <time :datetime="row.expires_at">{{
                            row.download_deadline_at
                          }}</time>
                        </p>
                        <span
                          v-else-if="!(row.can_download && row.output_url)"
                          class="text-gray-400 text-xs"
                          >—</span
                        >
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Mobile: thẻ từng dòng — dễ quét, trạng thái rõ, vùng chạm đủ lớn -->
            <ul
              v-if="recordings.data?.length"
              class="md:hidden list-none px-3 pb-5 pt-2 sm:px-4 space-y-4"
            >
              <li
                v-for="row in recordings.data"
                :key="`m-${row.id}`"
                class="rounded-2xl border border-gray-200 bg-white shadow-sm ring-1 ring-gray-900/5 overflow-hidden"
                :class="statusStripeClass(row.status)"
              >
                <div class="p-4 space-y-3">
                  <div class="flex items-start justify-between gap-3">
                    <span
                      :class="statusClass(row.status)"
                      class="text-[13px] px-2.5 py-1 font-semibold shadow-sm"
                      >{{ row.status_label }}</span
                    >
                    <div class="text-right shrink-0">
                      <p
                        class="text-[10px] font-bold uppercase tracking-wide text-gray-400"
                      >
                        Tạo lúc
                      </p>
                      <p
                        class="text-[11px] text-gray-700 tabular-nums font-medium leading-tight"
                      >
                        {{ row.created_at }}
                      </p>
                    </div>
                  </div>

                  <div class="space-y-3 pt-1 border-t border-gray-100">
                    <div>
                      <p
                        class="text-[11px] font-semibold uppercase tracking-wide text-gray-400 mb-0.5"
                      >
                        Story
                      </p>
                      <p
                        class="text-base font-semibold text-gray-900 leading-snug"
                      >
                        {{ row.story_name }}
                      </p>
                    </div>
                    <div>
                      <p
                        class="text-[11px] font-semibold uppercase tracking-wide text-gray-400 mb-0.5"
                      >
                        Bài học
                      </p>
                      <p class="text-sm text-gray-800 leading-snug">
                        {{ row.lesson_name }}
                      </p>
                    </div>
                  </div>

                  <p
                    v-if="row.status === 'queued'"
                    class="text-xs text-gray-700 bg-slate-100 rounded-xl px-3 py-2.5 leading-relaxed"
                  >
                    Đang chờ render video
                  </p>
                  <p
                    v-else-if="row.status === 'processing'"
                    class="text-xs text-amber-950 bg-amber-50 rounded-xl px-3 py-2.5 leading-relaxed border border-amber-100"
                  >
                    <span class="font-semibold">Đang xử lý:</span>
                    video đang được ghép — có thể đóng trang và mở lại sau vài
                    phút.
                  </p>

                  <div
                    v-if="row.status === 'error' && row.error_message"
                    class="text-xs text-red-900 bg-red-50 rounded-xl px-3 py-2.5 border border-red-100 break-words leading-relaxed"
                  >
                    <span class="font-semibold block mb-1">Chi tiết lỗi</span>
                    {{ row.error_message }}
                  </div>

                  <div class="space-y-2 pt-2 border-t border-gray-100">
                    <button
                      v-if="row.can_download && row.output_url"
                      type="button"
                      class="inline-flex w-full min-h-[44px] justify-center items-center px-4 py-3 rounded-xl text-sm font-bold text-white bg-blue-600 hover:bg-blue-700 active:scale-[0.99] transition-transform disabled:cursor-not-allowed disabled:opacity-60 shadow-sm"
                      @click.prevent="openPreview(row)"
                    >
                      Xem lại
                    </button>
                    <p
                      v-if="row.can_download && row.download_deadline_at"
                      class="text-xs text-gray-600 text-center leading-snug"
                    >
                      <span class="font-medium text-gray-700">Hạn tải:</span>
                      <time class="tabular-nums" :datetime="row.expires_at">{{
                        row.download_deadline_at
                      }}</time>
                    </p>
                    <p
                      v-else-if="row.can_download && !row.download_deadline_at"
                      class="text-xs text-gray-600 text-center leading-snug"
                    >
                      Có thể tải không giới hạn thời gian (theo chính sách hiện
                      tại).
                    </p>
                    <p
                      v-else-if="
                        row.status === 'done' &&
                        row.is_download_expired &&
                        row.download_deadline_at
                      "
                      class="text-xs text-amber-950 bg-amber-50 rounded-xl px-3 py-2.5 text-center border border-amber-100 leading-snug"
                    >
                      <span class="font-semibold">Đã hết hạn tải</span>
                      —
                      <time class="tabular-nums" :datetime="row.expires_at">{{
                        row.download_deadline_at
                      }}</time>
                    </p>
                    <p
                      v-else-if="
                        row.status === 'queued' || row.status === 'processing'
                      "
                      class="text-xs text-gray-500 text-center py-2"
                    >
                      Chưa có video để xem lại.
                    </p>
                    <p
                      v-else-if="row.status === 'error'"
                      class="text-xs text-gray-500 text-center py-2"
                    >
                      Không xem lại được do lỗi xử lý.
                    </p>
                    <span
                      v-else-if="!(row.can_download && row.output_url)"
                      class="block text-center text-gray-400 text-xs py-2"
                      >—</span
                    >
                  </div>
                </div>
              </li>
            </ul>

            <div
              v-if="recordings.links?.length > 3"
              class="px-4 py-4 border-t border-gray-200"
            >
              <Pagination
                :links="recordings.links"
                :pagination="{
                  from: recordings.from,
                  to: recordings.to,
                  total: recordings.total,
                  current_page: recordings.current_page,
                  per_page: recordings.per_page,
                }"
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Preview modal -->
  <div
    v-if="previewModalOpen"
    class="fixed inset-0 z-50 flex items-center justify-center bg-black/70 p-4"
    @click.self="closePreview"
  >
    <div
      class="w-full max-w-3xl overflow-hidden rounded-2xl bg-white shadow-2xl"
    >
      <div
        class="flex items-center justify-between gap-3 border-b border-gray-200 px-4 py-3 sm:px-6"
      >
        <div class="min-w-0">
          <p class="text-sm font-semibold text-gray-900 truncate">
            Xem lại video lồng tiếng
          </p>
          <p v-if="previewRow" class="mt-0.5 text-xs text-gray-500 truncate">
            {{ previewRow.story_name }} · {{ previewRow.lesson_name }}
          </p>
        </div>
        <button
          type="button"
          class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100"
          @click="closePreview"
          aria-label="Đóng"
        >
          <svg
            class="h-5 w-5"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path
              stroke-linecap="round"
              stroke-linejoin="round"
              d="M6 18L18 6M6 6l12 12"
            />
          </svg>
        </button>
      </div>

      <div class="bg-black">
        <video
          v-if="previewRow?.output_url"
          ref="previewVideoRef"
          class="h-[52vh] w-full bg-black object-contain sm:h-[60vh]"
          :src="previewRow.output_url"
          controls
          playsinline
          preload="metadata"
        />
        <div
          v-else
          class="flex h-[40vh] items-center justify-center px-6 py-10 text-sm text-white/80"
        >
          Không có link video để xem lại.
        </div>
      </div>

      <div
        class="flex flex-col gap-2 border-t border-gray-200 px-4 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-6"
      >
        <p class="text-xs text-gray-500">
          Mẹo: bấm nút Toàn màn hình trong player, hoặc dùng nút bên phải.
        </p>
        <div class="flex items-center justify-end gap-2">
          <button
            type="button"
            class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-800 hover:bg-gray-50"
            @click="enterVideoFullscreen"
          >
            Toàn màn hình
          </button>
          <button
            type="button"
            class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-2 text-sm font-semibold text-white hover:bg-sky-700"
            @click="closePreview"
          >
            Đóng
          </button>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { nextTick, ref } from 'vue';
import Header from '@/Components/Layouts/Header.vue';
import Breadcrumb from '@/Components/Profiles/Breadcrumb.vue';
import Sidebar from '@/Components/Profiles/Sidebar.vue';
import Pagination from '@/Components/Pagination.vue';

defineProps({
  recordings: {
    type: Object,
    required: true,
  },
});

const previewModalOpen = ref(false);
const previewRow = ref(null);
const previewVideoRef = ref(null);

async function openPreview(row) {
  if (!row?.can_download || !row.output_url) {
    return;
  }
  previewRow.value = row;
  previewModalOpen.value = true;
  await nextTick();
  try {
    previewVideoRef.value?.focus?.();
  } catch {
    // ignore
  }
}

function closePreview() {
  previewModalOpen.value = false;
  previewRow.value = null;
  try {
    previewVideoRef.value?.pause?.();
  } catch {
    // ignore
  }
}

function enterVideoFullscreen() {
  const el = previewVideoRef.value;
  if (!el) return;

  if (typeof el.webkitEnterFullscreen === 'function') {
    try {
      el.webkitEnterFullscreen();
      return;
    } catch {
      // ignore
    }
  }

  if (typeof el.requestFullscreen === 'function') {
    try {
      el.requestFullscreen();
    } catch {
      // ignore
    }
  }
}

function statusClass(status) {
  const base = 'inline-flex px-2 py-0.5 rounded-md text-xs font-medium';
  switch (status) {
    case 'done':
      return `${base} bg-green-100 text-green-800`;
    case 'error':
      return `${base} bg-red-100 text-red-800`;
    case 'processing':
      return `${base} bg-amber-100 text-amber-800`;
    case 'queued':
      return `${base} bg-gray-100 text-gray-700`;
    default:
      return `${base} bg-gray-100 text-gray-700`;
  }
}

/** Viền trái màu theo trạng thái — mobile dễ quét danh sách */
function statusStripeClass(status) {
  switch (status) {
    case 'done':
      return 'border-l-[5px] border-l-emerald-500';
    case 'error':
      return 'border-l-[5px] border-l-red-500';
    case 'processing':
      return 'border-l-[5px] border-l-amber-500';
    case 'queued':
      return 'border-l-[5px] border-l-slate-400';
    default:
      return 'border-l-[5px] border-l-gray-300';
  }
}
</script>
