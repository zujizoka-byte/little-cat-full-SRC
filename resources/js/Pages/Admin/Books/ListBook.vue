<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý sách
          </h1>
          <p class="text-sm text-gray-500">Tạo, chỉnh sửa và quản lý ebooks</p>
        </div>
        <Link
          :href="route('admin.books.create')"
          class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700 transition-colors"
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
          Tạo sách mới
        </Link>
      </div>
    </template>

    <!-- Filters -->
    <div
      class="bg-white rounded-lg border border-gray-200 p-4 mb-4 flex flex-wrap gap-3"
    >
      <input
        v-model="filtersLocal.search"
        type="text"
        placeholder="Tìm tên sách hoặc slug..."
        class="flex-1 min-w-48 px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        @input="handleSearch"
      />
      <select
        v-model="filtersLocal.status"
        class="px-3 py-2 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
        @change="applyFilters"
      >
        <option value="">Tất cả trạng thái</option>
        <option value="draft">Nháp</option>
        <option value="published">Đã xuất bản</option>
      </select>
      <button
        @click="clearFilters"
        class="px-3 py-2 bg-gray-100 text-gray-600 rounded-lg text-sm hover:bg-gray-200 transition-colors"
      >
        Xóa bộ lọc
      </button>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <table class="min-w-full divide-y divide-gray-200">
        <thead class="bg-gray-50">
          <tr>
            <th
              class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase"
            >
              Sách
            </th>
            <th
              class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase"
            >
              Trang
            </th>
            <th
              class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase"
            >
              Ngôn ngữ
            </th>
            <th
              class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase"
            >
              Độ tuổi
            </th>
            <th
              class="px-4 py-3 text-center text-xs font-semibold text-gray-500 uppercase"
            >
              Trạng thái
            </th>
            <th
              class="px-4 py-3 text-right text-xs font-semibold text-gray-500 uppercase"
            >
              Thao tác
            </th>
          </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
          <tr v-if="books.data.length === 0">
            <td colspan="6" class="py-16 text-center text-gray-400 text-sm">
              Chưa có sách nào.
              <Link
                :href="route('admin.books.create')"
                class="text-blue-500 hover:underline"
                >Tạo sách đầu tiên</Link
              >
            </td>
          </tr>
          <tr
            v-for="book in books.data"
            :key="book.id"
            class="hover:bg-gray-50 transition-colors"
          >
            <td class="px-6 py-4">
              <div class="font-semibold text-gray-900 text-sm">
                {{ book.title }}
              </div>
              <div class="text-xs text-gray-400 mt-0.5">{{ book.slug }}</div>
            </td>
            <td class="px-4 py-4 text-center">
              <span class="text-sm font-semibold text-gray-700">{{
                book.pages_count
              }}</span>
              <span class="text-xs text-gray-400 ml-1">trang</span>
            </td>
            <td class="px-4 py-4 text-center">
              <span class="text-sm text-gray-600 uppercase">{{
                book.language
              }}</span>
            </td>
            <td class="px-4 py-4 text-center text-sm text-gray-600">
              <span v-if="book.target_age_min || book.target_age_max">
                {{ book.target_age_min ?? '?' }}–{{
                  book.target_age_max ?? '?'
                }}
                tuổi
              </span>
              <span v-else class="text-gray-300">—</span>
            </td>
            <td class="px-4 py-4 text-center">
              <span
                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold"
                :class="
                  book.status === 'published'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-yellow-100 text-yellow-700'
                "
              >
                {{ book.status === 'published' ? 'Xuất bản' : 'Nháp' }}
              </span>
            </td>
            <td class="px-4 py-4">
              <div class="flex items-center justify-end gap-2">
                <Link
                  :href="route('admin.books.edit', book.id)"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-gray-50 text-gray-600 rounded-lg hover:bg-gray-100 transition-colors"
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
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                    />
                  </svg>
                  Thông tin
                </Link>
                <Link
                  :href="route('admin.books.editor', book.id)"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-blue-50 text-blue-700 rounded-lg hover:bg-blue-100 transition-colors"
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
                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                    />
                  </svg>
                  Editor
                </Link>
                <button
                  @click="confirmDelete(book)"
                  class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold bg-red-50 text-red-600 rounded-lg hover:bg-red-100 transition-colors"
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
                  Xóa
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <!-- Pagination -->
      <div
        v-if="books.last_page > 1"
        class="flex items-center justify-between px-6 py-4 border-t border-gray-100"
      >
        <p class="text-sm text-gray-500">
          Hiển thị {{ books.from }}–{{ books.to }} / {{ books.total }} sách
        </p>
        <div class="flex gap-1">
          <Link
            v-for="link in books.links"
            :key="link.label"
            :href="link.url ?? '#'"
            class="px-3 py-1.5 text-sm rounded border"
            :class="
              link.active
                ? 'bg-blue-600 text-white border-blue-600'
                : link.url
                  ? 'border-gray-200 text-gray-600 hover:bg-gray-50'
                  : 'border-gray-100 text-gray-300 cursor-default'
            "
          >
            {{ link.label }}
          </Link>
        </div>
      </div>
    </div>

    <!-- Delete confirm modal -->
    <div
      v-if="deleteTarget"
      class="fixed inset-0 bg-black/40 z-50 flex items-center justify-center p-4"
    >
      <div class="bg-white rounded-xl shadow-xl max-w-md w-full p-6">
        <h3 class="text-lg font-bold text-gray-900 mb-2">Xóa sách?</h3>
        <p class="text-sm text-gray-500 mb-6">
          Sách "<strong>{{ deleteTarget.title }}</strong
          >" và tất cả trang, dòng sẽ bị xóa vĩnh viễn.
        </p>
        <div class="flex justify-end gap-3">
          <button
            @click="deleteTarget = null"
            class="px-4 py-2 text-sm bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
          >
            Hủy
          </button>
          <button
            @click="doDelete"
            :disabled="deleting"
            class="px-4 py-2 text-sm bg-red-600 text-white rounded-lg hover:bg-red-700 disabled:opacity-50"
          >
            {{ deleting ? 'Đang xóa...' : 'Xóa sách' }}
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  books: Object,
  filters: Object,
});

// ── Filters ───────────────────────────────────────────────────────────────────
const filtersLocal = ref({
  search: props.filters?.search ?? '',
  status: props.filters?.status ?? '',
});

let searchTimer = null;
function handleSearch() {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => applyFilters(), 400);
}
function applyFilters() {
  router.get(route('admin.books.index'), filtersLocal.value, {
    preserveState: true,
    replace: true,
  });
}
function clearFilters() {
  filtersLocal.value = { search: '', status: '' };
  applyFilters();
}

// ── Delete ────────────────────────────────────────────────────────────────────
const deleteTarget = ref(null);
const deleting = ref(false);

function confirmDelete(book) {
  deleteTarget.value = book;
}
function doDelete() {
  deleting.value = true;
  router.delete(route('admin.books.destroy', deleteTarget.value.id), {
    onFinish: () => {
      deleting.value = false;
      deleteTarget.value = null;
    },
  });
}
</script>
