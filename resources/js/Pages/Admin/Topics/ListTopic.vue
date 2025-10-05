<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý chủ đề
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Tạo, chỉnh sửa và quản lý danh sách chủ đề
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.topics.create')"
            class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors flex items-center space-x-2"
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
              ></path>
            </svg>
            <span class="hidden sm:block">Tạo chủ đề mới</span>
            <span class="sm:hidden">Tạo mới</span>
          </Link>
        </div>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="sm:col-span-1">
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Nhập tên chủ đề hoặc slug..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>

        <div class="flex items-end">
          <button
            @click="clearFilters"
            class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
          >
            <svg
              class="w-4 h-4 mr-2"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              ></path>
            </svg>
            Xóa bộ lọc
          </button>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-medium text-gray-900">
            Danh sách chủ đề ({{ topics.total }} chủ đề)
          </h3>
          <div class="flex items-center space-x-2">
            <button
              v-if="selectedTopics.length > 0"
              @click="showBulkDeleteModal = true"
              class="inline-flex items-center px-3 py-2 bg-red-600 text-white text-sm rounded-lg hover:bg-red-700 transition-colors"
            >
              <svg
                class="w-4 h-4 mr-2"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                ></path>
              </svg>
              Xóa nhiều ({{ selectedTopics.length }})
            </button>
          </div>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                <input
                  type="checkbox"
                  :checked="isAllSelected"
                  @change="toggleSelectAll"
                  class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                />
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Tên chủ đề
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Slug
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Cập nhật
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="topic in topics.data" :key="topic.id">
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                <input
                  type="checkbox"
                  :value="topic.id"
                  v-model="selectedTopics"
                  class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                />
              </td>
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                <div class="text-sm font-medium text-gray-900">
                  {{ topic.name }}
                </div>
              </td>
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                <div class="text-sm text-gray-500">{{ topic.slug }}</div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-500"
              >
                {{ formatDate(topic.updated_at) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
              >
                <div class="flex justify-end space-x-1 sm:space-x-2">
                  <Link
                    :href="route('admin.topics.edit', topic.id)"
                    class="text-blue-600 hover:text-blue-700 p-1.5 sm:p-1 rounded hover:bg-blue-50"
                    title="Chỉnh sửa"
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
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                      ></path>
                    </svg>
                  </Link>
                  <button
                    @click="duplicateTopic(topic.id)"
                    class="text-green-600 hover:text-green-700 p-1.5 sm:p-1 rounded hover:bg-green-50"
                    title="Sao chép"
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
                        d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"
                      ></path>
                    </svg>
                  </button>
                  <button
                    @click="deleteTopic(topic.id)"
                    class="text-red-600 hover:text-red-700 p-1.5 sm:p-1 rounded hover:bg-red-50"
                    title="Xóa"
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
                      ></path>
                    </svg>
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div
        class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6"
      >
        <div class="flex-1 flex justify-between sm:hidden">
          <Link
            v-if="topics.prev_page_url"
            :href="topics.prev_page_url"
            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          >
            Trước
          </Link>
          <Link
            v-if="topics.next_page_url"
            :href="topics.next_page_url"
            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50"
          >
            Sau
          </Link>
        </div>
        <div
          class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between"
        >
          <div>
            <p class="text-sm text-gray-700">
              Hiển thị
              <span class="font-medium">{{ topics.from }}</span>
              đến
              <span class="font-medium">{{ topics.to }}</span>
              trong tổng số
              <span class="font-medium">{{ topics.total }}</span>
              kết quả
            </p>
          </div>
          <div>
            <nav
              class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px"
            >
              <Link
                v-if="topics.prev_page_url"
                :href="topics.prev_page_url"
                class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              >
                <span class="sr-only">Trước</span>
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </Link>
              <Link
                v-if="topics.next_page_url"
                :href="topics.next_page_url"
                class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              >
                <span class="sr-only">Sau</span>
                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                  <path
                    fill-rule="evenodd"
                    d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z"
                    clip-rule="evenodd"
                  />
                </svg>
              </Link>
            </nav>
          </div>
        </div>
      </div>
    </div>

    <!-- Bulk Delete Modal -->
    <div
      v-if="showBulkDeleteModal"
      class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50"
    >
      <div
        class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white"
      >
        <div class="mt-3 text-center">
          <div
            class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100"
          >
            <svg
              class="h-6 w-6 text-red-600"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.732-.833-2.5 0L4.268 19.5c-.77.833.192 2.5 1.732 2.5z"
              />
            </svg>
          </div>
          <h3 class="text-lg font-medium text-gray-900 mt-2">Xác nhận xóa</h3>
          <div class="mt-2 px-7 py-3">
            <p class="text-sm text-gray-500">
              Bạn có chắc chắn muốn xóa {{ selectedTopics.length }} chủ đề đã
              chọn? Hành động này không thể hoàn tác.
            </p>
          </div>
          <div class="items-center px-4 py-3">
            <button
              @click="confirmBulkDelete"
              class="px-4 py-2 bg-red-600 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
            >
              Xóa
            </button>
            <button
              @click="showBulkDeleteModal = false"
              class="px-4 py-2 bg-gray-300 text-gray-800 text-base font-medium rounded-md w-24 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-500"
            >
              Hủy
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  topics: Object,
  filters: Object,
});

const { confirm, notice, error } = useAlert();

const filtersLocal = ref({ ...props.filters });
const selectedTopics = ref([]);
const showBulkDeleteModal = ref(false);

const isAllSelected = computed(() => {
  return (
    props.topics.data.length > 0 &&
    selectedTopics.value.length === props.topics.data.length
  );
});

const handleSearch = () => {
  router.get(route('admin.topics.index'), filtersLocal.value, {
    preserveState: true,
    replace: true,
  });
};

const clearFilters = () => {
  filtersLocal.value = {};
  router.get(
    route('admin.topics.index'),
    {},
    {
      preserveState: true,
      replace: true,
    }
  );
};

const toggleSelectAll = () => {
  if (isAllSelected.value) {
    selectedTopics.value = [];
  } else {
    selectedTopics.value = props.topics.data.map(topic => topic.id);
  }
};

const duplicateTopic = topicId => {
  router.post(
    route('admin.topics.duplicate', topicId),
    {},
    {
      onSuccess: () => {
        notice('Thành công', 'Chủ đề đã được sao chép thành công!');
      },
      onError: () => {
        error('Lỗi', 'Không thể sao chép chủ đề. Vui lòng thử lại.');
      },
    }
  );
};

const deleteTopic = async topicId => {
  const confirmed = await confirm(
    'Xác nhận xóa',
    'Bạn có chắc chắn muốn xóa chủ đề này?',
    'Xóa',
    'Hủy'
  );

  if (confirmed) {
    router.delete(route('admin.topics.destroy', topicId), {
      onSuccess: () => {
        notice('Thành công', 'Chủ đề đã được xóa thành công!');
      },
      onError: () => {
        error('Lỗi', 'Không thể xóa chủ đề. Vui lòng thử lại.');
      },
    });
  }
};

const confirmBulkDelete = () => {
  router.post(
    route('admin.topics.bulk-delete'),
    {
      ids: selectedTopics.value,
    },
    {
      onSuccess: () => {
        selectedTopics.value = [];
        showBulkDeleteModal.value = false;
        notice(
          'Thành công',
          `${selectedTopics.value.length} chủ đề đã được xóa thành công!`
        );
      },
      onError: () => {
        error('Lỗi', 'Không thể xóa các chủ đề đã chọn. Vui lòng thử lại.');
      },
    }
  );
};

const formatDate = date => {
  return new Date(date).toLocaleDateString('vi-VN', {
    year: 'numeric',
    month: '2-digit',
    day: '2-digit',
    hour: '2-digit',
    minute: '2-digit',
  });
};

// Watch for changes in filters and update URL
watch(
  filtersLocal,
  newFilters => {
    const hasChanges = Object.keys(newFilters).some(
      key => newFilters[key] !== props.filters[key]
    );
    if (hasChanges) {
      router.get(route('admin.topics.index'), newFilters, {
        preserveState: true,
        replace: true,
      });
    }
  },
  { deep: true }
);
</script>
