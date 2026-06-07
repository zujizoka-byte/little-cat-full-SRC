<template>
  <AdminLayout>
    <template #header>
      <div>
        <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
          Báo lỗi từ người dùng
        </h1>
        <p class="text-sm sm:text-base text-gray-600">
          Danh sách bug report từ Stories — xem chi tiết và cập nhật trạng thái
        </p>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6 -mx-3 sm:mx-0"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Tìm kiếm
          </label>
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Nội dung, khóa học, bài học, email người dùng..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Trạng thái
          </label>
          <select
            v-model="filtersLocal.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option
              v-for="opt in statusOptions"
              :key="opt.value"
              :value="opt.value"
            >
              {{ opt.label }}
            </option>
          </select>
        </div>
      </div>
    </div>

    <div
      class="bg-white rounded-lg border border-gray-200 overflow-hidden -mx-3 sm:mx-0"
    >
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">
          Danh sách ({{ reports.total }})
        </h3>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                ID
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Người báo
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Bài học
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Nội dung
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Trạng thái
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thời gian
              </th>
              <th
                class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="reports.data.length === 0">
              <td
                colspan="7"
                class="px-6 py-12 text-center text-sm text-gray-500"
              >
                Chưa có báo lỗi nào.
              </td>
            </tr>
            <tr
              v-for="report in reports.data"
              :key="report.id"
              class="hover:bg-gray-50"
            >
              <td class="px-4 py-3 text-sm text-gray-700">#{{ report.id }}</td>
              <td class="px-4 py-3 text-sm">
                <div class="font-medium text-gray-900">
                  {{ report.user?.name || '—' }}
                </div>
                <div class="text-gray-500 text-xs">
                  {{ report.user?.email || '' }}
                </div>
              </td>
              <td class="px-4 py-3 text-sm">
                <div class="text-gray-900">
                  {{ report.lesson?.name || '—' }}
                </div>
                <div class="text-xs text-gray-500">
                  {{ report.course?.name || '' }}
                </div>
                <a
                  v-if="report.lesson_url"
                  :href="report.lesson_url"
                  target="_blank"
                  rel="noopener noreferrer"
                  class="mt-1 inline-flex text-xs font-semibold text-sky-600 hover:text-sky-700"
                >
                  Mở bài học ↗
                </a>
              </td>
              <td class="px-4 py-3 text-sm text-gray-700 max-w-xs">
                <p class="line-clamp-2">{{ report.content_preview }}</p>
                <p
                  v-if="report.question_id"
                  class="mt-1 text-xs text-amber-700"
                >
                  question_id: {{ report.question_id }}
                </p>
              </td>
              <td class="px-4 py-3 text-sm">
                <span
                  class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold"
                  :class="statusBadgeClass(report.status)"
                >
                  {{ report.status_label }}
                </span>
              </td>
              <td class="px-4 py-3 text-xs text-gray-600 whitespace-nowrap">
                {{ formatDateTime(report.created_at) }}
              </td>
              <td class="px-4 py-3 text-right">
                <Link
                  :href="route('admin.bug-reports.show', report.id)"
                  class="rounded-md border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100"
                >
                  Chi tiết
                </Link>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <Pagination
          :links="reports.links"
          :pagination="{
            from: reports.from,
            to: reports.to,
            total: reports.total,
            current_page: reports.current_page,
            per_page: reports.per_page,
          }"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  reports: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
  statusOptions: { type: Array, default: () => [] },
});

const filtersLocal = ref({
  search: props.filters.search || '',
  status: props.filters.status || '',
});

const handleSearch = debounce(() => {
  router.get(route('admin.bug-reports.index'), filtersLocal.value, {
    preserveState: true,
    preserveScroll: true,
  });
}, 400);

const handleFilter = () => {
  router.get(route('admin.bug-reports.index'), filtersLocal.value, {
    preserveState: true,
    preserveScroll: true,
  });
};

function debounce(fn, ms) {
  let t;
  return (...args) => {
    clearTimeout(t);
    t = setTimeout(() => fn(...args), ms);
  };
}

function formatDateTime(iso) {
  if (!iso) return '—';
  try {
    return new Date(iso).toLocaleString('vi-VN');
  } catch {
    return iso;
  }
}

function statusBadgeClass(status) {
  const map = {
    open: 'bg-amber-100 text-amber-800',
    in_progress: 'bg-sky-100 text-sky-800',
    resolved: 'bg-green-100 text-green-800',
    closed: 'bg-gray-100 text-gray-700',
  };

  return map[status] || 'bg-gray-100 text-gray-700';
}
</script>
