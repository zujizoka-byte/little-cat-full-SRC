<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý categories
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Tạo, chỉnh sửa danh mục gắn với khóa học Stories
          </p>
        </div>
        <Link
          :href="route('admin.categories.create')"
          class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors"
        >
          Tạo category mới
        </Link>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Tên hoặc slug..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            @input="applyFilters"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Loại</label
          >
          <select
            v-model="filtersLocal.type"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500"
            @change="applyFilters"
          >
            <option value="">Tất cả</option>
            <option v-for="type in typeOptions" :key="type" :value="type">
              {{ type }}
            </option>
          </select>
        </div>
        <div class="flex items-end">
          <button
            type="button"
            class="w-full px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200"
            @click="clearFilters"
          >
            Xóa bộ lọc
          </button>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div
        class="px-6 py-4 bg-gray-50 border-b border-gray-200 flex justify-between items-center"
      >
        <h3 class="text-lg font-medium text-gray-900">
          Danh sách category ({{ categories.total }})
        </h3>
        <button
          v-if="selectedIds.length > 0"
          type="button"
          class="px-3 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700"
          @click="showBulkDeleteModal = true"
        >
          Xóa nhiều ({{ selectedIds.length }})
        </button>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left">
                <input
                  type="checkbox"
                  :checked="isAllSelected"
                  class="rounded border-gray-300 text-blue-600"
                  @change="toggleSelectAll"
                />
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
              >
                Tên
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
              >
                Slug
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
              >
                Loại
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
              >
                Khóa học
              </th>
              <th
                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase"
              >
                Cập nhật
              </th>
              <th
                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-200">
            <tr v-for="category in categories.data" :key="category.id">
              <td class="px-6 py-4">
                <input
                  v-model="selectedIds"
                  type="checkbox"
                  :value="category.id"
                  class="rounded border-gray-300 text-blue-600"
                />
              </td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                {{ category.name }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">
                {{ category.slug }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">
                {{ category.type }}
              </td>
              <td class="px-6 py-4">
                <span
                  class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800"
                >
                  {{ category.courses_count }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">
                {{ formatDate(category.updated_at) }}
              </td>
              <td class="px-6 py-4 text-right space-x-2">
                <Link
                  :href="route('admin.categories.edit', category.id)"
                  class="text-blue-600 hover:text-blue-700 text-sm font-medium"
                >
                  Sửa
                </Link>
                <button
                  type="button"
                  class="text-red-600 hover:text-red-700 text-sm font-medium"
                  @click="deleteItem(category.id)"
                >
                  Xóa
                </button>
              </td>
            </tr>
            <tr v-if="categories.data.length === 0">
              <td
                colspan="7"
                class="px-6 py-10 text-center text-sm text-gray-500"
              >
                Chưa có category nào.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        v-if="categories.links?.length > 3"
        class="px-6 py-4 border-t border-gray-200 flex justify-between"
      >
        <Link
          v-if="categories.prev_page_url"
          :href="categories.prev_page_url"
          class="text-sm text-blue-600"
          >Trước</Link
        >
        <span v-else />
        <Link
          v-if="categories.next_page_url"
          :href="categories.next_page_url"
          class="text-sm text-blue-600"
          >Sau</Link
        >
      </div>
    </div>

    <div
      v-if="showBulkDeleteModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
    >
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900">Xác nhận xóa</h3>
        <p class="mt-2 text-sm text-gray-600">
          Xóa {{ selectedIds.length }} category đã chọn?
        </p>
        <div class="mt-6 flex justify-end gap-2">
          <button
            type="button"
            class="px-4 py-2 rounded-lg bg-gray-100"
            @click="showBulkDeleteModal = false"
          >
            Hủy
          </button>
          <button
            type="button"
            class="px-4 py-2 rounded-lg bg-red-600 text-white"
            @click="confirmBulkDelete"
          >
            Xóa
          </button>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  categories: Object,
  filters: { type: Object, default: () => ({}) },
  typeOptions: { type: Array, default: () => ['story'] },
});

const { confirm, notice, error } = useAlert();
const filtersLocal = ref({ ...props.filters });
const selectedIds = ref([]);
const showBulkDeleteModal = ref(false);

const isAllSelected = computed(
  () =>
    props.categories.data.length > 0 &&
    selectedIds.value.length === props.categories.data.length
);

const applyFilters = () => {
  router.get(route('admin.categories.index'), filtersLocal.value, {
    preserveState: true,
    replace: true,
  });
};

const clearFilters = () => {
  filtersLocal.value = {};
  router.get(
    route('admin.categories.index'),
    {},
    { preserveState: true, replace: true }
  );
};

const toggleSelectAll = () => {
  selectedIds.value = isAllSelected.value
    ? []
    : props.categories.data.map(item => item.id);
};

const deleteItem = async id => {
  const ok = await confirm(
    'Xác nhận xóa',
    'Bạn có chắc muốn xóa category này?',
    'Xóa',
    'Hủy'
  );
  if (!ok) return;

  router.delete(route('admin.categories.destroy', id), {
    onSuccess: () => notice('Thành công', 'Đã xóa category.'),
    onError: () => error('Lỗi', 'Không thể xóa category.'),
  });
};

const confirmBulkDelete = () => {
  router.post(
    route('admin.categories.bulk-delete'),
    { ids: selectedIds.value },
    {
      onSuccess: () => {
        selectedIds.value = [];
        showBulkDeleteModal.value = false;
        notice('Thành công', 'Đã xóa các category đã chọn.');
      },
      onError: () => error('Lỗi', 'Không thể xóa các category đã chọn.'),
    }
  );
};

const formatDate = date =>
  new Date(date).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
</script>
