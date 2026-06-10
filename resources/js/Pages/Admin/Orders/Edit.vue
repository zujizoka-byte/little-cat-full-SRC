<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Sửa đơn hàng
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Cập nhật thông tin đơn, giá tiền và trạng thái thanh toán
          </p>
        </div>
        <Link
          :href="route('admin.orders.index')"
          class="px-3 py-2 sm:px-4 sm:py-2 bg-gray-600 text-white text-sm sm:text-base rounded-lg hover:bg-gray-700 transition-colors inline-flex items-center gap-2"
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
              d="M10 19l-7-7m0 0l7-7m-7 7h18"
            />
          </svg>
          Danh sách đơn
        </Link>
      </div>
    </template>

    <form @submit.prevent="submitForm" class="space-y-6">
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Người dùng <span class="text-red-500">*</span></label
            >
            <div class="relative">
              <div
                v-if="selectedUser"
                class="flex flex-wrap items-center justify-between gap-2 rounded-lg border border-gray-300 bg-gray-50 px-3 py-2"
              >
                <div class="min-w-0 flex-1">
                  <div class="truncate font-medium text-gray-900">
                    {{ selectedUser.name }}
                  </div>
                  <div class="truncate text-sm text-gray-600">
                    {{ selectedUser.email }}
                  </div>
                </div>
                <button
                  type="button"
                  class="shrink-0 rounded-md px-2 py-1 text-sm font-medium text-blue-700 hover:bg-blue-50"
                  @click="clearSelectedUser"
                >
                  Đổi
                </button>
              </div>
              <template v-else>
                <input
                  v-model="userSearchQuery"
                  type="search"
                  autocomplete="off"
                  placeholder="Tìm theo tên, email, SĐT hoặc ID…"
                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                  :class="{ 'border-red-500': form.errors.user_id }"
                  @focus="onUserSearchFocus"
                  @blur="onUserSearchBlur"
                  @input="scheduleUserSearch"
                />
                <ul
                  v-show="
                    userDropdownOpen &&
                    (searchResults.length > 0 || userSearchLoading)
                  "
                  class="absolute z-30 mt-1 max-h-60 w-full overflow-auto rounded-lg border border-gray-200 bg-white py-1 shadow-lg"
                  role="listbox"
                >
                  <li
                    v-if="userSearchLoading"
                    class="px-3 py-2 text-sm text-gray-500"
                  >
                    Đang tìm…
                  </li>
                  <li
                    v-for="u in searchResults"
                    :key="u.id"
                    class="cursor-pointer px-3 py-2 text-sm hover:bg-blue-50"
                    role="option"
                    @mousedown.prevent="selectUser(u)"
                  >
                    <span class="font-medium text-gray-900">{{ u.name }}</span>
                    <span class="block truncate text-gray-600">{{
                      u.email
                    }}</span>
                  </li>
                </ul>
              </template>
            </div>
            <p v-if="form.errors.user_id" class="mt-1 text-sm text-red-600">
              {{ form.errors.user_id }}
            </p>
            <p v-if="userSearchError" class="mt-1 text-sm text-red-600">
              {{ userSearchError }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Game <span class="text-red-500">*</span></label
            >
            <select
              v-model="form.game_id"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': form.errors.game_id }"
            >
              <option disabled value="">— Chọn game —</option>
              <option v-for="g in games" :key="g.id" :value="g.id">
                {{ g.name }} ({{ g.slug }})
              </option>
            </select>
            <p v-if="form.errors.game_id" class="mt-1 text-sm text-red-600">
              {{ form.errors.game_id }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Trạng thái <span class="text-red-500">*</span></label
            >
            <select
              v-model="form.status"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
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

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Gói</label
            >
            <select
              v-model="form.plan"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': form.errors.plan }"
            >
              <option value="">— Không xác định —</option>
              <option
                v-for="opt in planOptions"
                :key="opt.value"
                :value="opt.value"
              >
                {{ opt.label }}
              </option>
            </select>
            <p v-if="form.errors.plan" class="mt-1 text-sm text-red-600">
              {{ form.errors.plan }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Giá tiền (VND) <span class="text-red-500">*</span></label
            >
            <input
              v-model="form.amount"
              type="number"
              min="1000"
              step="1000"
              required
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': form.errors.amount }"
            />
            <p v-if="form.errors.amount" class="mt-1 text-sm text-red-600">
              {{ form.errors.amount }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Tiền tệ</label
            >
            <input
              v-model="form.currency"
              type="text"
              maxlength="10"
              class="w-full max-w-xs px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Mô tả</label
            >
            <textarea
              v-model="form.description"
              rows="2"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Thời điểm thanh toán</label
            >
            <input
              v-model="form.paid_at"
              type="datetime-local"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.paid_at" class="mt-1 text-sm text-red-600">
              {{ form.errors.paid_at }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Hết hạn gói (tự tính khi PAID)</label
            >
            <p
              class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-gray-700"
            >
              {{
                order.plan_expires_at
                  ? formatDateTime(order.plan_expires_at)
                  : order.status === 'PAID'
                    ? 'Vĩnh viễn'
                    : '—'
              }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Hết hạn thanh toán</label
            >
            <input
              v-model="form.expires_at"
              type="datetime-local"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            />
            <p v-if="form.errors.expires_at" class="mt-1 text-sm text-red-600">
              {{ form.errors.expires_at }}
            </p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1"
              >Meta (JSON tùy chọn)</label
            >
            <textarea
              v-model="form.meta"
              rows="3"
              class="w-full px-3 py-2 border border-gray-300 rounded-lg font-mono text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
              :class="{ 'border-red-500': form.errors.meta }"
            />
            <p v-if="form.errors.meta" class="mt-1 text-sm text-red-600">
              {{ form.errors.meta }}
            </p>
          </div>
        </div>
      </div>

      <div class="flex justify-end gap-3 pt-2 border-t border-gray-200">
        <Link
          :href="route('admin.orders.index')"
          class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50"
        >
          Hủy
        </Link>
        <button
          type="submit"
          :disabled="processing"
          class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed inline-flex items-center gap-2"
        >
          <svg
            v-if="processing"
            class="animate-spin h-4 w-4"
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
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
          {{ processing ? 'Đang lưu…' : 'Lưu thay đổi' }}
        </button>
      </div>
    </form>
  </AdminLayout>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';

const props = defineProps({
  order: { type: Object, required: true },
  games: { type: Array, default: () => [] },
  statusOptions: { type: Array, default: () => [] },
  planOptions: { type: Array, default: () => [] },
});

const processing = ref(false);

const selectedUser = ref(
  props.order?.user
    ? {
        id: props.order.user.id,
        name: props.order.user.name,
        email: props.order.user.email,
      }
    : null
);
const userSearchQuery = ref('');
const searchResults = ref([]);
const userDropdownOpen = ref(false);
const userSearchLoading = ref(false);
const userSearchError = ref('');
let userSearchTimer = null;
let userSearchAbort = null;
let userBlurTimer = null;

const toLocalInputDateTime = value => {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';
  const pad = n => String(n).padStart(2, '0');
  return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(
    d.getHours()
  )}:${pad(d.getMinutes())}`;
};

const form = useForm({
  user_id: props.order?.user_id || props.order?.user?.id || '',
  game_id: props.order?.orderable_id || props.order?.orderable?.id || '',
  plan: props.order?.meta?.plan || '',
  amount: String(Math.round(Number(props.order?.amount || 0))),
  status: props.order?.status || 'PENDING',
  currency: props.order?.currency || 'VND',
  description: props.order?.description || '',
  paid_at: toLocalInputDateTime(props.order?.paid_at),
  expires_at: toLocalInputDateTime(props.order?.expires_at),
  meta: props.order?.meta ? JSON.stringify(props.order.meta) : '',
});

const formatDateTime = value => {
  if (!value) return '—';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '—';
  return d.toLocaleString('vi-VN');
};

const submitForm = () => {
  processing.value = true;
  form.put(route('admin.orders.update', props.order.id), {
    preserveScroll: true,
    onFinish: () => {
      processing.value = false;
    },
  });
};

function onUserSearchFocus() {
  const q = userSearchQuery.value.trim();
  if (q.length >= 2 || /^\d+$/.test(q)) {
    userDropdownOpen.value = true;
    scheduleUserSearch();
  }
}

function onUserSearchBlur() {
  userBlurTimer = window.setTimeout(() => {
    userDropdownOpen.value = false;
  }, 200);
}

function scheduleUserSearch() {
  clearTimeout(userBlurTimer);
  userSearchError.value = '';
  clearTimeout(userSearchTimer);
  const q = userSearchQuery.value.trim();
  if (q.length < 2 && !/^\d+$/.test(q)) {
    searchResults.value = [];
    userDropdownOpen.value = false;
    return;
  }
  userDropdownOpen.value = true;
  userSearchTimer = window.setTimeout(() => {
    runUserSearch();
  }, 350);
}

async function runUserSearch() {
  const q = userSearchQuery.value.trim();
  if (q.length < 2 && !/^\d+$/.test(q)) {
    searchResults.value = [];
    return;
  }
  userSearchLoading.value = true;
  userSearchAbort?.abort();
  userSearchAbort = new AbortController();
  try {
    const url =
      route('admin.orders.users-search') + '?q=' + encodeURIComponent(q);
    const res = await fetch(url, {
      signal: userSearchAbort.signal,
      headers: {
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
      },
      credentials: 'same-origin',
    });
    if (!res.ok) {
      throw new Error('Không tải được danh sách người dùng.');
    }
    const data = await res.json();
    searchResults.value = data.users ?? [];
  } catch (e) {
    if (e?.name === 'AbortError') {
      return;
    }
    userSearchError.value = e?.message || 'Lỗi tìm kiếm';
    searchResults.value = [];
  } finally {
    userSearchLoading.value = false;
  }
}

function selectUser(u) {
  clearTimeout(userBlurTimer);
  selectedUser.value = u;
  form.user_id = u.id;
  userSearchQuery.value = '';
  searchResults.value = [];
  userDropdownOpen.value = false;
  userSearchError.value = '';
}

function clearSelectedUser() {
  selectedUser.value = null;
  form.user_id = '';
  userSearchQuery.value = '';
  searchResults.value = [];
  userDropdownOpen.value = false;
}

onMounted(async () => {
  if (!selectedUser.value && form.user_id) {
    userSearchQuery.value = String(form.user_id);
    await runUserSearch();
    const u = searchResults.value.find(
      x => String(x.id) === String(form.user_id)
    );
    if (u) selectUser(u);
  }
});
</script>
