<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Email đã xác thực OTP (Stories)
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Danh sách user đã xác thực email qua OTP để truy cập mục Stories.
            Bấm "Kích hoạt" để cấp quyền truy cập (sẽ cập nhật email user nếu
            khác).
          </p>
        </div>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="sm:col-span-2">
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Tìm kiếm
          </label>
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Nhập tên user, email user hoặc email đã verify..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">
            Trạng thái kích hoạt
          </label>
          <select
            v-model="filtersLocal.status"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option value="pending">Chưa kích hoạt</option>
            <option value="activated">Đã kích hoạt</option>
          </select>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">
          Danh sách ({{ otps.total }} bản ghi)
        </h3>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                User ID
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Tên
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Email user
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Email đã verify
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Verified at
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Ngày đăng ký
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="otps.data.length === 0">
              <td
                colspan="7"
                class="px-6 py-12 text-center text-sm text-gray-500"
              >
                Chưa có bản ghi nào.
              </td>
            </tr>
            <tr v-for="row in otps.data" :key="row.id" class="hover:bg-gray-50">
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900"
              >
                #{{ row.user?.id }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900"
              >
                {{ row.user?.name || '-' }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-900"
              >
                <span
                  :class="
                    isSyntheticEmail(row.user?.email)
                      ? 'text-amber-700'
                      : 'text-gray-900'
                  "
                >
                  {{ row.user?.email || '-' }}
                </span>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900"
              >
                {{ row.email }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-600"
              >
                {{ formatDateTime(row.consumed_at) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-sm text-gray-600"
              >
                {{ formatDateTime(row.user?.created_at) }}
              </td>
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap text-right">
                <div class="flex justify-end items-center gap-2">
                  <button
                    v-if="row.user && row.user.type !== 3"
                    type="button"
                    class="text-violet-600 hover:text-violet-700 p-1.5 rounded hover:bg-violet-50"
                    title="Đăng nhập proxy theo email user này"
                    @click="confirmProxyLogin(row.user)"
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
                        d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"
                      />
                    </svg>
                  </button>
                  <span
                    v-if="row.user?.is_manual_verify"
                    class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded text-blue-700 bg-blue-50"
                  >
                    Đã kích hoạt
                  </span>
                  <button
                    v-else
                    type="button"
                    class="inline-flex items-center gap-1 px-3 py-1.5 text-xs font-semibold rounded text-white bg-emerald-600 hover:bg-emerald-700"
                    @click="confirmActivate(row)"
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
                        d="M5 13l4 4L19 7"
                      />
                    </svg>
                    Kích hoạt
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <Pagination
          :links="otps.links"
          :pagination="{
            from: otps.from,
            to: otps.to,
            total: otps.total,
            current_page: otps.current_page,
            per_page: otps.per_page,
          }"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';

const props = defineProps({
  otps: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
});

const filtersLocal = ref({
  search: props.filters.search || '',
  status: props.filters.status || '',
});

const handleSearch = debounce(() => {
  router.get(
    route('admin.story-access.verified-otps.index'),
    normalizeFilters(filtersLocal.value),
    { preserveState: true, preserveScroll: true }
  );
}, 500);

const handleFilter = () => {
  router.get(
    route('admin.story-access.verified-otps.index'),
    normalizeFilters(filtersLocal.value),
    { preserveState: true, preserveScroll: true }
  );
};

function isSyntheticEmail(email) {
  return (
    typeof email === 'string' && email.toLowerCase().endsWith('@from.zalo')
  );
}

function formatDateTime(value) {
  if (!value) return '-';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '-';
  const pad = n => String(n).padStart(2, '0');
  return (
    `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())} ` +
    `${pad(d.getHours())}:${pad(d.getMinutes())}`
  );
}

function confirmProxyLogin(user) {
  if (!user?.id) return;
  if (
    !confirm(
      `Đăng nhập proxy với tài khoản:\n${user.email}\n\nBạn sẽ thấy hệ thống như user này cho đến khi bấm "Thoát proxy". Tiếp tục?`
    )
  ) {
    return;
  }
  router.post(route('admin.users.proxy-login', user.id));
}

function confirmActivate(row) {
  const willChangeEmail = row.email && row.user?.email !== row.email;
  const lines = [
    `Kích hoạt người dùng:\n#${row.user?.id} - ${row.user?.name || ''}`,
  ];
  if (willChangeEmail) {
    lines.push(`\nEmail của user sẽ được cập nhật thành:\n${row.email}`);
  }
  lines.push(
    '\nSau khi kích hoạt, user sẽ truy cập được mục Stories. Tiếp tục?'
  );
  if (!confirm(lines.join('\n'))) return;
  router.post(
    route('admin.users.activate', row.user?.id),
    {},
    {
      preserveScroll: true,
      onSuccess: () => {
        router.reload({ only: ['otps'], preserveScroll: true });
      },
    }
  );
}

function normalizeFilters(f) {
  return {
    search: f.search || undefined,
    status: f.status || undefined,
  };
}

function debounce(func, wait) {
  let timeout;
  return function (...args) {
    clearTimeout(timeout);
    timeout = setTimeout(() => func.apply(this, args), wait);
  };
}
</script>
