<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý tag
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Tạo, chỉnh sửa tag gắn với khóa học Stories
          </p>
        </div>
        <Link
          :href="route('admin.tags.create')"
          class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center gap-2"
        >
          <span>Tạo tag mới</span>
        </Link>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Tên hoặc slug..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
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
          Danh sách tag ({{ tags.total }})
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
            <tr v-for="tag in tags.data" :key="tag.id">
              <td class="px-6 py-4">
                <input
                  v-model="selectedIds"
                  type="checkbox"
                  :value="tag.id"
                  class="rounded border-gray-300 text-blue-600"
                />
              </td>
              <td class="px-6 py-4 text-sm font-medium text-gray-900">
                {{ tag.name }}
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">{{ tag.slug }}</td>
              <td class="px-6 py-4">
                <span
                  class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                >
                  {{ tag.courses_count }}
                </span>
              </td>
              <td class="px-6 py-4 text-sm text-gray-500">
                {{ formatDate(tag.updated_at) }}
              </td>
              <td class="px-6 py-4 text-right space-x-2">
                <Link
                  :href="route('admin.tags.edit', tag.id)"
                  class="text-blue-600 hover:text-blue-700 text-sm font-medium"
                >
                  Sửa
                </Link>
                <button
                  type="button"
                  class="text-red-600 hover:text-red-700 text-sm font-medium"
                  @click="deleteItem(tag.id)"
                >
                  Xóa
                </button>
              </td>
            </tr>
            <tr v-if="tags.data.length === 0">
              <td
                colspan="6"
                class="px-6 py-10 text-center text-sm text-gray-500"
              >
                Chưa có tag nào.
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        v-if="tags.links?.length > 3"
        class="px-6 py-4 border-t border-gray-200 flex justify-between"
      >
        <Link
          v-if="tags.prev_page_url"
          :href="tags.prev_page_url"
          class="text-sm text-blue-600 hover:text-blue-700"
        >
          Trước
        </Link>
        <span v-else />
        <Link
          v-if="tags.next_page_url"
          :href="tags.next_page_url"
          class="text-sm text-blue-600 hover:text-blue-700"
        >
          Sau
        </Link>
      </div>
    </div>

    <div
      v-if="showBulkDeleteModal"
      class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4"
    >
      <div class="w-full max-w-md rounded-lg bg-white p-6 shadow-xl">
        <h3 class="text-lg font-semibold text-gray-900">Xác nhận xóa</h3>
        <p class="mt-2 text-sm text-gray-600">
          Xóa {{ selectedIds.length }} tag đã chọn? Tag đang gắn khóa học sẽ
          không xóa được.
        </p>
        <div class="mt-6 flex justify-end gap-2">
          <button
            type="button"
            class="px-4 py-2 rounded-lg bg-gray-100 text-gray-700"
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
  tags: Object,
  filters: { type: Object, default: () => ({}) },
});

const { confirm, notice, error } = useAlert();
const filtersLocal = ref({ ...props.filters });
const selectedIds = ref([]);
const showBulkDeleteModal = ref(false);

const isAllSelected = computed(
  () =>
    props.tags.data.length > 0 &&
    selectedIds.value.length === props.tags.data.length
);

const handleSearch = () => {
  router.get(route('admin.tags.index'), filtersLocal.value, {
    preserveState: true,
    replace: true,
  });
};

const clearFilters = () => {
  filtersLocal.value = {};
  router.get(
    route('admin.tags.index'),
    {},
    { preserveState: true, replace: true }
  );
};

const toggleSelectAll = () => {
  selectedIds.value = isAllSelected.value
    ? []
    : props.tags.data.map(tag => tag.id);
};

const deleteItem = async id => {
  const ok = await confirm(
    'Xác nhận xóa',
    'Bạn có chắc muốn xóa tag này?',
    'Xóa',
    'Hủy'
  );
  if (!ok) return;

  router.delete(route('admin.tags.destroy', id), {
    onSuccess: () => notice('Thành công', 'Đã xóa tag.'),
    onError: () => error('Lỗi', 'Không thể xóa tag.'),
  });
};

const confirmBulkDelete = () => {
  router.post(
    route('admin.tags.bulk-delete'),
    { ids: selectedIds.value },
    {
      onSuccess: () => {
        selectedIds.value = [];
        showBulkDeleteModal.value = false;
        notice('Thành công', 'Đã xóa các tag đã chọn.');
      },
      onError: () => error('Lỗi', 'Không thể xóa các tag đã chọn.'),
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
