<template>
  <Teleport to="body">
    <Transition name="tm-fade">
      <div
        v-if="open"
        class="fixed inset-0 z-[205] flex items-center justify-center bg-slate-900/60 p-4"
        role="dialog"
        aria-modal="true"
        aria-labelledby="confirm-payment-title"
        @click.self="emit('close')"
      >
        <div
          class="w-full max-w-md rounded-2xl bg-white p-4 shadow-2xl sm:p-5"
          @click.stop
        >
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <h3
                id="confirm-payment-title"
                class="text-lg font-black tracking-tight text-slate-900"
              >
                {{ title }}
              </h3>
              <p class="mt-0.5 text-xs font-semibold text-slate-500">
                {{ subtitle }}
              </p>
            </div>
            <button
              type="button"
              class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50"
              aria-label="Đóng"
              @click="emit('close')"
            >
              <XMarkIcon class="h-6 w-6" aria-hidden="true" />
            </button>
          </div>

          <div
            v-if="blockMessage"
            class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-800"
            lang="vi"
          >
            <div class="flex flex-col gap-2">
              <div>{{ blockMessage }}</div>
              <a
                v-if="blockLinkHref"
                :href="blockLinkHref"
                class="inline-flex w-fit items-center justify-center rounded-lg bg-rose-600 px-3 py-2 text-xs font-black text-white shadow-sm transition hover:bg-rose-700"
              >
                {{ blockLinkLabel }}
              </a>
            </div>
          </div>

          <div
            class="mt-4 space-y-4 rounded-2xl border border-slate-200 bg-slate-50 p-4"
          >
            <div>
              <p
                class="text-xs font-bold uppercase tracking-wide text-slate-500"
              >
                Sản phẩm
              </p>
              <p class="mt-1 text-base font-black text-slate-900">
                {{ productName }}
              </p>
              <p
                v-if="productDetail"
                class="mt-0.5 text-xs font-semibold text-slate-600"
              >
                {{ productDetail }}
              </p>
            </div>
            <div
              class="flex items-center justify-between gap-3 border-t border-slate-200/80 pt-3"
            >
              <span
                class="text-xs font-bold uppercase tracking-wide text-slate-500"
              >
                Giá
              </span>
              <span class="text-lg font-black text-slate-900">{{
                priceLabel
              }}</span>
            </div>
          </div>

          <div class="mt-5 flex flex-col gap-2 sm:flex-row sm:justify-end">
            <button
              type="button"
              class="order-2 w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-bold text-slate-800 shadow-sm transition hover:bg-slate-50 sm:order-1 sm:w-auto"
              @click="emit('close')"
            >
              Hủy
            </button>
            <button
              type="button"
              class="order-1 w-full rounded-xl bg-gradient-to-b from-amber-400 to-amber-500 px-4 py-3 text-sm font-black text-white shadow-sm ring-1 ring-amber-600/20 transition hover:brightness-105 disabled:cursor-not-allowed disabled:opacity-50 sm:order-2 sm:min-w-[8.5rem]"
              :disabled="!canBuy"
              @click="emit('buy')"
            >
              Mua ngay
            </button>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { XMarkIcon } from '@heroicons/vue/24/solid';

defineProps({
  open: { type: Boolean, default: false },
  title: { type: String, default: 'Xác nhận thanh toán' },
  subtitle: {
    type: String,
    default: 'Hãy kiểm tra thông tin lại một lần nữa trước khi thanh toán!',
  },
  productName: { type: String, default: '' },
  productDetail: { type: String, default: '' },
  priceLabel: { type: String, default: '' },
  canBuy: { type: Boolean, default: true },
  blockMessage: { type: String, default: '' },
  blockLinkHref: { type: String, default: '' },
  blockLinkLabel: { type: String, default: 'Đăng nhập' },
});

const emit = defineEmits(['close', 'buy']);
</script>

<style scoped>
.tm-fade-enter-active,
.tm-fade-leave-active {
  transition:
    opacity 0.25s ease,
    transform 0.25s ease;
}
.tm-fade-enter-from,
.tm-fade-leave-to {
  opacity: 0;
  transform: scale(0.98);
}
</style>
