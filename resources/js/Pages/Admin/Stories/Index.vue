<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý Stories
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Danh sách khóa học, chỉnh sửa thông tin và quản lý bài học
          </p>
        </div>
        <Link
          :href="route('admin.stories.create')"
          class="px-3 py-2 sm:px-4 sm:py-2 bg-blue-600 text-white text-sm sm:text-base rounded-lg hover:bg-blue-700 transition-colors inline-flex items-center gap-2"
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
          Tạo story
        </Link>
      </div>
    </template>

    <div
      v-if="flashSuccess"
      class="mb-4 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800"
    >
      {{ flashSuccess }}
    </div>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div
        class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4"
      >
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="ID, tên hoặc slug..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tag</label
          >
          <select
            v-model="filtersLocal.tag_id"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option v-for="tag in tags" :key="tag.id" :value="tag.id">
              {{ tag.name }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Level</label
          >
          <select
            v-model="filtersLocal.level"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option
              v-for="opt in levelOptions"
              :key="opt.value"
              :value="opt.value"
            >
              {{ opt.label }}
            </option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Trạng thái</label
          >
          <select
            v-model="filtersLocal.is_draft"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option :value="false">Đã xuất bản</option>
            <option :value="true">Bản nháp</option>
          </select>
        </div>

        <div class="flex items-end">
          <button
            type="button"
            class="w-full inline-flex items-center justify-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors"
            @click="clearFilters"
          >
            Xóa bộ lọc
          </button>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">
          Danh sách Stories ({{ courses.total }})
        </h3>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Story
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Level
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Bài học
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Trạng thái
              </th>
              <th
                class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="!courses.data?.length">
              <td
                colspan="5"
                class="px-4 py-10 text-center text-sm text-gray-500"
              >
                Không tìm thấy story nào.
              </td>
            </tr>
            <tr v-for="course in courses.data" :key="course.id">
              <td class="px-4 py-3 align-middle">
                <div class="flex items-center gap-3 min-w-[12rem]">
                  <div
                    class="h-12 w-12 flex-shrink-0 overflow-hidden rounded-lg border border-gray-200 bg-gray-50"
                  >
                    <img
                      v-if="course.image_url"
                      :src="course.image_url"
                      :alt="course.name"
                      class="h-full w-full object-cover"
                    />
                    <div
                      v-else
                      class="flex h-full w-full items-center justify-center text-gray-300"
                    >
                      <svg
                        class="h-6 w-6"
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
                    </div>
                  </div>
                  <div class="min-w-0">
                    <div class="font-medium text-gray-900 truncate">
                      {{ course.name }}
                    </div>
                    <div class="text-xs text-gray-500 truncate">
                      {{ course.slug }}
                    </div>
                  </div>
                </div>
              </td>
              <td class="px-4 py-3 align-middle">
                <span
                  class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                  :class="levelBadgeClass(course.level)"
                >
                  {{ course.level }}
                </span>
              </td>
              <td class="px-4 py-3 align-middle">
                <span
                  class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700"
                >
                  {{ course.lessons_count }} bài
                </span>
              </td>
              <td class="px-4 py-3 align-middle">
                <span
                  :class="[
                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                    course.is_draft
                      ? 'bg-yellow-100 text-yellow-800'
                      : 'bg-green-100 text-green-800',
                  ]"
                >
                  {{ course.is_draft ? 'Bản nháp' : 'Đã xuất bản' }}
                </span>
              </td>
              <td class="px-4 py-3 align-middle text-right">
                <div class="flex justify-end items-center gap-1">
                  <Link
                    :href="route('admin.stories.edit', course.id)"
                    class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium text-blue-700 hover:bg-blue-50"
                    title="Chỉnh sửa story"
                  >
                    Edit
                  </Link>
                  <Link
                    :href="route('admin.stories.lessons', course.id)"
                    class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium text-indigo-700 hover:bg-indigo-50"
                    title="Quản lý bài học"
                  >
                    Lessons
                  </Link>
                  <button
                    type="button"
                    class="inline-flex items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium text-red-700 hover:bg-red-50"
                    title="Xóa story"
                    @click="deleteCourse(course)"
                  >
                    Delete
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div
        v-if="courses.last_page > 1"
        class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6"
      >
        <div
          class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between"
        >
          <p class="text-sm text-gray-700">
            Hiển thị
            <span class="font-medium">{{ courses.from }}</span>
            đến
            <span class="font-medium">{{ courses.to }}</span>
            trong tổng số
            <span class="font-medium">{{ courses.total }}</span>
            kết quả
          </p>
          <div>
            <nav
              class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px"
            >
              <Link
                v-if="courses.prev_page_url"
                :href="courses.prev_page_url"
                class="relative inline-flex items-center px-3 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              >
                Trước
              </Link>
              <Link
                v-if="courses.next_page_url"
                :href="courses.next_page_url"
                class="relative inline-flex items-center px-3 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50"
              >
                Sau
              </Link>
            </nav>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import { useAlert } from '@/composables/useAlert';

const props = defineProps({
  courses: Object,
  tags: {
    type: Array,
    default: () => [],
  },
  levelOptions: {
    type: Array,
    default: () => [],
  },
  filters: Object,
});

const { confirm, notice, error } = useAlert();

const flashSuccess = computed(() => usePage().props.flash?.success ?? null);

const filtersLocal = ref({
  search: props.filters?.search ?? '',
  tag_id: props.filters?.tag_id ?? '',
  level: props.filters?.level ?? '',
  is_draft: props.filters?.is_draft ?? '',
});

let searchTimer = null;

const handleSearch = () => {
  clearTimeout(searchTimer);
  searchTimer = setTimeout(() => {
    router.get(route('admin.stories.index'), filtersLocal.value, {
      preserveState: true,
      replace: true,
    });
  }, 300);
};

const handleFilter = () => {
  router.get(route('admin.stories.index'), filtersLocal.value, {
    preserveState: true,
    replace: true,
  });
};

const clearFilters = () => {
  filtersLocal.value = { search: '', tag_id: '', level: '', is_draft: '' };
  router.get(
    route('admin.stories.index'),
    {},
    { preserveState: true, replace: true }
  );
};

const levelBadgeClass = level => {
  if (level === 'easy') return 'bg-emerald-100 text-emerald-800';
  if (level === 'medium') return 'bg-amber-100 text-amber-800';
  if (level === 'hard') return 'bg-rose-100 text-rose-800';
  return 'bg-gray-100 text-gray-800';
};

const deleteCourse = async course => {
  const ok = await confirm(
    'Xác nhận xóa',
    `Bạn có chắc muốn xóa story "${course.name}"? Hành động này không thể hoàn tác.`,
    'Xóa',
    'Hủy'
  );

  if (!ok) return;

  router.delete(route('admin.stories.destroy', course.id), {
    onSuccess: () => notice('Thành công', 'Đã xóa story.'),
    onError: () => error('Lỗi', 'Không thể xóa story.'),
  });
};
</script>
