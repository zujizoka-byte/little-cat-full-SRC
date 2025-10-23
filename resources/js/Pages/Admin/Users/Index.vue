<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý người dùng
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Tạo, chỉnh sửa và quản lý danh sách người dùng
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.users.create')"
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
            <span class="hidden sm:block">Tạo người dùng mới</span>
            <span class="sm:hidden">Tạo mới</span>
          </Link>
        </div>
      </div>
    </template>

    <div
      class="bg-white rounded-lg border border-gray-200 p-4 sm:p-6 mb-4 sm:mb-6"
    >
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="sm:col-span-1">
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Nhập tên, email hoặc số điện thoại..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Loại người dùng</label
          >
          <select
            v-model="filtersLocal.type"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả loại</option>
            <option :value="1">Member</option>
            <option :value="2">Parent</option>
            <option :value="3">Admin</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Trạng thái</label
          >
          <select
            v-model="filtersLocal.is_active"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="">Tất cả</option>
            <option :value="true">Đang hoạt động</option>
            <option :value="false">Ngừng hoạt động</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Sắp xếp</label
          >
          <select
            v-model="filtersLocal.sort"
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @change="handleFilter"
          >
            <option value="created_at_desc">Mới nhất</option>
            <option value="created_at_asc">Cũ nhất</option>
            <option value="name_asc">Tên A-Z</option>
            <option value="name_desc">Tên Z-A</option>
            <option value="email_asc">Email A-Z</option>
            <option value="email_desc">Email Z-A</option>
          </select>
        </div>
      </div>
    </div>

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <div class="flex justify-between items-center">
          <h3 class="text-lg font-medium text-gray-900">
            Danh sách người dùng ({{ users.total }} người dùng)
          </h3>
        </div>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thông tin
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell"
              >
                Email
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell"
              >
                Loại
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Trạng thái
              </th>
              <th
                class="px-3 sm:px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell"
              >
                Ngày tạo
              </th>
              <th
                class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr
              v-for="user in users.data"
              :key="user.id"
              class="hover:bg-gray-50"
            >
              <td class="px-3 sm:px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <img
                      v-if="user.avatar"
                      class="h-10 w-10 rounded-full object-cover"
                      :src="user.avatar"
                      :alt="user.name"
                    />
                    <div
                      v-else
                      class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center"
                    >
                      <svg
                        class="h-6 w-6 text-gray-600"
                        fill="none"
                        stroke="currentColor"
                        viewBox="0 0 24 24"
                      >
                        <path
                          stroke-linecap="round"
                          stroke-linejoin="round"
                          stroke-width="2"
                          d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                        ></path>
                      </svg>
                    </div>
                  </div>
                  <div class="ml-4">
                    <div class="text-sm font-medium text-gray-900">
                      {{ user.name }}
                    </div>
                    <div class="text-xs text-gray-500 sm:hidden">
                      {{ user.email }}
                    </div>
                    <div class="text-xs text-gray-500 sm:hidden">
                      {{ getUserTypeLabel(user.type) }} •
                      <span
                        :class="
                          user.is_active ? 'text-green-600' : 'text-red-600'
                        "
                      >
                        {{ user.is_active ? 'Hoạt động' : 'Ngừng hoạt động' }}
                      </span>
                    </div>
                  </div>
                </div>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden sm:table-cell text-sm text-gray-900"
              >
                {{ user.email }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden md:table-cell text-sm text-gray-900"
              >
                <span
                  :class="getUserTypeBadgeClass(user.type)"
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                >
                  {{ getUserTypeLabel(user.type) }}
                </span>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                <span
                  :class="
                    user.is_active
                      ? 'bg-green-100 text-green-800'
                      : 'bg-red-100 text-red-800'
                  "
                  class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                >
                  {{ user.is_active ? 'Hoạt động' : 'Ngừng hoạt động' }}
                </span>
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap hidden lg:table-cell text-sm text-gray-900"
              >
                {{ formatDate(user.created_at) }}
              </td>
              <td
                class="px-3 sm:px-6 py-4 whitespace-nowrap text-right text-sm font-medium"
              >
                <div class="flex justify-end space-x-1 sm:space-x-2">
                  <Link
                    :href="route('admin.users.edit', user.id)"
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
                    @click="toggleUserStatus(user)"
                    :class="
                      user.is_active
                        ? 'text-orange-600 hover:text-orange-700 hover:bg-orange-50'
                        : 'text-green-600 hover:text-green-700 hover:bg-green-50'
                    "
                    class="p-1.5 sm:p-1 rounded"
                    :title="user.is_active ? 'Vô hiệu hóa' : 'Kích hoạt'"
                  >
                    <svg
                      v-if="user.is_active"
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636M5.636 18.364l12.728-12.728"
                      ></path>
                    </svg>
                    <svg
                      v-else
                      class="w-4 h-4"
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                      ></path>
                    </svg>
                  </button>
                  <button
                    @click="resetUserPassword(user)"
                    class="text-purple-600 hover:text-purple-700 p-1.5 sm:p-1 rounded hover:bg-purple-50"
                    title="Đặt lại mật khẩu"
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
                      ></path>
                    </svg>
                  </button>
                  <button
                    @click="confirmDelete(user)"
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

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <Pagination
          :links="users.links"
          :pagination="{
            from: users.from,
            to: users.to,
            total: users.total,
            current_page: users.current_page,
            per_page: users.per_page,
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
  users: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
});

const filtersLocal = ref({
  search: props.filters.search || '',
  type: props.filters.type || '',
  is_active: props.filters.is_active ?? '',
  sort: props.filters.sort || 'created_at_desc',
});

const handleSearch = debounce(() => {
  router.get(route('admin.users.index'), normalizeFilters(filtersLocal.value), {
    preserveState: true,
    preserveScroll: true,
  });
}, 500);

const handleFilter = () => {
  router.get(route('admin.users.index'), normalizeFilters(filtersLocal.value), {
    preserveState: true,
    preserveScroll: true,
  });
};

function getUserTypeLabel(type) {
  const types = {
    1: 'Member',
    2: 'Parent',
    3: 'Admin',
  };
  return types[type] || 'Không xác định';
}

function getUserTypeBadgeClass(type) {
  const classes = {
    1: 'bg-blue-100 text-blue-800',
    2: 'bg-green-100 text-green-800',
    3: 'bg-red-100 text-red-800',
  };
  return classes[type] || 'bg-gray-100 text-gray-800';
}

function formatDate(dateString) {
  return new Date(dateString).toLocaleDateString('vi-VN');
}

function confirmDelete(user) {
  if (confirm(`Bạn có chắc chắn muốn xóa người dùng "${user.name}"?`)) {
    router.delete(route('admin.users.destroy', user.id));
  }
}

function toggleUserStatus(user) {
  const action = user.is_active ? 'vô hiệu hóa' : 'kích hoạt';
  if (confirm(`Bạn có chắc chắn muốn ${action} người dùng "${user.name}"?`)) {
    router.post(route('admin.users.toggle-status', user.id));
  }
}

function resetUserPassword(user) {
  if (
    confirm(
      `Bạn có chắc chắn muốn đặt lại mật khẩu cho người dùng "${user.name}"?`
    )
  ) {
    router.post(route('admin.users.reset-password', user.id));
  }
}

function normalizeFilters(f) {
  return {
    search: f.search || undefined,
    type: f.type || undefined,
    is_active: f.is_active === '' ? undefined : f.is_active,
    sort: f.sort || undefined,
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
