<template>
  <div class="min-h-screen bg-gray-50 pb-20 md:pb-0">
    <Header />
    <Breadcrumb />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 sm:py-8">
      <div class="flex flex-col lg:flex-row gap-4 sm:gap-6 lg:gap-8">
        <Sidebar />

        <div class="flex-1">
          <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="px-4 sm:px-6 py-4 border-b border-gray-200">
              <h1 class="text-lg sm:text-xl font-semibold text-gray-900">
                Đơn hàng của bạn
              </h1>
              <p class="mt-1 text-sm text-gray-500">
                Danh sách đơn thanh toán của bạn và lối tắt vào màn hình học.
              </p>
            </div>

            <div v-if="!orders?.length" class="px-6 py-12 text-center">
              <div
                class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-50 text-slate-500"
                aria-hidden="true"
              >
                <svg
                  class="h-7 w-7"
                  viewBox="0 0 24 24"
                  fill="none"
                  stroke="currentColor"
                  stroke-width="2"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M9 5h6m-6 4h6m-7 4h8m-9 8h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"
                  />
                </svg>
              </div>
              <p class="mt-3 text-sm font-semibold text-gray-700">
                Bạn chưa có đơn hàng nào.
              </p>
            </div>

            <div v-else class="divide-y divide-gray-100">
              <div
                v-for="order in orders"
                :key="order.id"
                class="px-4 sm:px-6 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between"
              >
                <div class="min-w-0">
                  <div class="flex flex-wrap items-center gap-2">
                    <span
                      class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-bold"
                      :class="statusPillClass(order.status)"
                    >
                      {{ statusLabel(order.status) }}
                    </span>
                    <p class="text-sm font-black text-gray-900 truncate">
                      {{ orderTitle(order) }}
                    </p>
                  </div>

                  <div class="mt-1 flex flex-wrap items-center gap-x-4 gap-y-1">
                    <p class="text-xs font-semibold text-gray-600">
                      Mã đơn:
                      <span class="font-black">{{ order.invoice_number }}</span>
                    </p>
                    <p class="text-xs font-semibold text-gray-600">
                      Số tiền:
                      <span class="font-black"
                        >{{ formatVnd(order.amount) }}
                        {{ order.currency || 'VND' }}</span
                      >
                    </p>
                    <p class="text-xs font-semibold text-gray-600">
                      Ngày tạo:
                      <span class="font-black">{{
                        formatDateTime(order.created_at)
                      }}</span>
                    </p>
                  </div>
                </div>

                <div class="flex flex-wrap gap-2 sm:justify-end">
                  <a
                    v-if="order.status === 'PAID' && learnHref(order)"
                    :href="learnHref(order)"
                    class="inline-flex items-center justify-center rounded-xl bg-sky-600 px-4 py-2 text-sm font-black text-white shadow-sm transition hover:bg-sky-700"
                  >
                    Vào học
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import Header from '@/Components/Layouts/Header.vue';
import Breadcrumb from '@/Components/Profiles/Breadcrumb.vue';
import Sidebar from '@/Components/Profiles/Sidebar.vue';
import { route } from 'ziggy-js';

const props = defineProps({
  orders: { type: Array, default: () => [] },
});

const formatVnd = amount => {
  const n = typeof amount === 'number' ? amount : Number(amount);
  const safe = Number.isFinite(n) ? Math.round(n) : 0;
  return safe.toLocaleString('vi-VN');
};

const formatDateTime = value => {
  if (!value) return '';
  const d = new Date(value);
  if (Number.isNaN(d.getTime())) return '';
  try {
    return d.toLocaleString('vi-VN');
  } catch {
    return '';
  }
};

const statusLabel = status => {
  const s = String(status || '').toUpperCase();
  if (s === 'PAID') return 'Đã thanh toán';
  if (s === 'PENDING') return 'Đang chờ';
  if (s === 'EXPIRED') return 'Hết hạn';
  return s || '—';
};

const statusPillClass = status => {
  const s = String(status || '').toUpperCase();
  if (s === 'PAID')
    return 'bg-emerald-50 text-emerald-700 border border-emerald-100';
  if (s === 'PENDING')
    return 'bg-amber-50 text-amber-800 border border-amber-100';
  if (s === 'EXPIRED') return 'bg-rose-50 text-rose-700 border border-rose-100';
  return 'bg-gray-50 text-gray-700 border border-gray-100';
};

const orderTitle = order => {
  const name = order?.orderable?.name;
  if (typeof name === 'string' && name.trim()) return name.trim();
  const slug = order?.orderable?.slug || order?.meta?.game_slug;
  if (typeof slug === 'string' && slug.trim())
    return `Nội dung: ${slug.trim()}`;
  return 'Nội dung đã mua';
};

const learnHref = order => {
  const slug = order?.orderable?.slug || order?.meta?.game_slug;
  if (typeof slug !== 'string' || !slug.trim()) return '';
  // Current app routes paid games under /maths/{slug}
  return route('maths.show', slug.trim());
};
</script>
