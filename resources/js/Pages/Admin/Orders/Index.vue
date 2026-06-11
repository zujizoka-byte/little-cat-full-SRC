<template>
  <AdminLayout>
    <template #header>
      <div
        class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-3 sm:space-y-0"
      >
        <div>
          <h1 class="text-xl sm:text-2xl font-bold text-gray-900">
            Quản lý đơn hàng
          </h1>
          <p class="text-sm sm:text-base text-gray-600">
            Xem danh sách đơn hàng và tạo đơn thủ công (game / thanh toán)
          </p>
        </div>
        <div class="flex space-x-2">
          <Link
            :href="route('admin.orders.create')"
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
              />
            </svg>
            <span>Tạo đơn hàng</span>
          </Link>
        </div>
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
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Tìm kiếm</label
          >
          <input
            v-model="filtersLocal.search"
            type="text"
            placeholder="Mã hóa đơn, mô tả, email người dùng..."
            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
            @input="handleSearch"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2"
            >Trạng thái</label
          >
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

    <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
      <div class="px-6 py-4 bg-gray-50 border-b border-gray-200">
        <h3 class="text-lg font-medium text-gray-900">
          Danh sách đơn ({{ orders.total }})
        </h3>
      </div>

      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
          <thead class="bg-gray-50">
            <tr>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Hóa đơn
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Người dùng
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Game
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Trạng thái
              </th>
              <th
                class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Số tiền
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thanh toán / Hết hạn
              </th>
              <th
                class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Tạo lúc
              </th>
              <th
                class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider"
              >
                Thao tác
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-if="!orders.data || orders.data.length === 0">
              <td
                colspan="8"
                class="px-4 py-8 text-center text-gray-500 text-sm"
              >
                Chưa có đơn hàng nào. Hãy tạo đơn mới hoặc đổi bộ lọc.
              </td>
            </tr>
            <tr v-for="order in orders.data" :key="order.id">
              <td class="px-4 py-3 text-sm">
                <span class="font-mono font-medium text-gray-900">{{
                  order.invoice_number
                }}</span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-700">
                <template v-if="order.user">
                  <div class="font-medium">{{ order.user.name }}</div>
                  <div class="text-xs text-gray-500">
                    {{ order.user.email }}
                  </div>
                </template>
                <span v-else class="text-gray-400">—</span>
              </td>
              <td class="px-4 py-3 text-sm text-gray-700">
                <template v-if="order.orderable">
                  <div class="font-medium">{{ order.orderable.name }}</div>
                  <div class="text-xs text-gray-500 font-mono">
                    {{ order.orderable.slug }}
                  </div>
                </template>
                <span v-else class="text-gray-400 text-xs">{{
                  order.orderable_type || '—'
                }}</span>
              </td>
              <td class="px-4 py-3">
                <select
                  class="block w-full min-w-[10rem] max-w-[14rem] rounded-md border border-gray-300 bg-white py-1.5 pl-2 pr-8 text-sm text-gray-900 focus:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-500 disabled:opacity-60"
                  :value="order.status"
                  :disabled="updatingOrderId === order.id"
                  :aria-label="'Trạng thái đơn ' + order.invoice_number"
                  @change="onStatusChange(order, $event)"
                >
                  <option
                    v-for="opt in statusOptions"
                    :key="opt.value"
                    :value="opt.value"
                  >
                    {{ opt.label }}
                  </option>
                </select>
              </td>
              <td class="px-4 py-3 text-sm text-right tabular-nums">
                {{ formatMoney(order.amount) }}
                <span class="text-gray-500 text-xs ml-1">{{
                  order.currency
                }}</span>
              </td>
              <td class="px-4 py-3 text-xs text-gray-600">
                <div v-if="order.paid_at">
                  TT: {{ formatDateTime(order.paid_at) }}
                </div>
                <div v-if="order.expires_at">
                  Hạn QR: {{ formatDateTime(order.expires_at) }}
                </div>
                <div v-if="order.status === 'PAID'">
                  Gói:
                  {{
                    order.plan_expires_at
                      ? formatDateTime(order.plan_expires_at)
                      : 'Vĩnh viễn'
                  }}
                </div>
                <span
                  v-if="
                    !order.paid_at &&
                    !order.expires_at &&
                    order.status !== 'PAID'
                  "
                  class="text-gray-400"
                  >—</span
                >
              </td>
              <td class="px-4 py-3 text-xs text-gray-600 whitespace-nowrap">
                {{ formatDateTime(order.created_at) }}
              </td>
              <td class="px-4 py-3 text-right">
                <div class="inline-flex items-center gap-2">
                  <Link
                    :href="route('admin.orders.edit', order.id)"
                    class="rounded-md border border-blue-200 bg-blue-50 px-3 py-1.5 text-xs font-semibold text-blue-700 hover:bg-blue-100"
                  >
                    Sửa
                  </Link>
                  <button
                    type="button"
                    class="rounded-md border border-red-200 bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100"
                    @click="onDelete(order)"
                  >
                    Xoá
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <div class="px-6 py-4 bg-gray-50 border-t border-gray-200">
        <Pagination
          :links="orders.links"
          :pagination="{
            from: orders.from,
            to: orders.to,
            total: orders.total,
            current_page: orders.current_page,
            per_page: orders.per_page,
          }"
        />
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref } from 'vue';
import { Link, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/Components/Layouts/Admin/AdminLayout.vue';
import Pagination from '@/Components/Pagination.vue';

const page = usePage();

const props = defineProps({
  orders: { type: Object, required: true },
  filters: { type: Object, default: () => ({}) },
  statusOptions: { type: Array, default: () => [] },
});

const flashSuccess = computed(() => page.props.flash?.success || null);

const updatingOrderId = ref(null);

const filtersLocal = ref({
  search: props.filters.search || '',
  status: props.filters.status || '',
});

const handleSearch = debounce(() => {
  router.get(route('admin.orders.index'), filtersLocal.value, {
    preserveState: true,
    preserveScroll: true,
  });
}, 400);

const handleFilter = () => {
  router.get(route('admin.orders.index'), filtersLocal.value, {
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

function formatMoney(n) {
  const x = Number(n);
  if (Number.isNaN(x)) return '—';
  return new Intl.NumberFormat('vi-VN').format(x);
}

function formatDateTime(iso) {
  if (!iso) return '—';
  try {
    const d = new Date(iso);
    return d.toLocaleString('vi-VN');
  } catch {
    return iso;
  }
}

function onStatusChange(order, event) {
  const select = event.target;
  const newStatus = select.value;
  if (newStatus === order.status) {
    return;
  }

  updatingOrderId.value = order.id;

  router.patch(
    route('admin.orders.update-status', order.id),
    { status: newStatus },
    {
      preserveScroll: true,
      onFinish: () => {
        updatingOrderId.value = null;
      },
      onError: () => {
        select.value = order.status;
      },
    }
  );
}

function onDelete(order) {
  const ok = window.confirm(
    `Bạn có chắc muốn xoá đơn ${order.invoice_number}? Hành động này không thể hoàn tác.`
  );
  if (!ok) return;

  router.delete(route('admin.orders.destroy', order.id), {
    preserveScroll: true,
  });
}
</script>
