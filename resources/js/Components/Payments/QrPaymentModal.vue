<template>
  <Teleport to="body">
    <Transition name="tm-fade">
      <div
        v-if="open"
        class="fixed inset-0 z-[210] flex items-center justify-center bg-slate-900/60 p-4"
        role="dialog"
        aria-modal="true"
        @click.self="emit('close')"
      >
        <div
          class="w-full max-w-md rounded-2xl bg-white p-4 shadow-2xl sm:p-5"
          @click.stop
        >
          <div class="flex items-start justify-between gap-3">
            <div class="min-w-0">
              <h3 class="text-lg font-black tracking-tight text-slate-900">
                {{ title }}
              </h3>
              <p class="mt-0.5 text-xs font-semibold text-slate-500">
                {{ effectiveSubtitle }}
              </p>
            </div>
            <button
              type="button"
              class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50"
              aria-label="Close payment"
              @click="emit('close')"
            >
              <XMarkIcon class="h-6 w-6" aria-hidden="true" />
            </button>
          </div>

          <div
            v-if="error"
            class="mt-4 rounded-xl border border-rose-200 bg-rose-50 px-3 py-2 text-sm font-semibold text-rose-800"
          >
            {{ error }}
          </div>

          <div v-if="loading" class="mt-6 flex items-center justify-center">
            <div
              class="rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-bold text-slate-700"
            >
              {{ loadingText }}
            </div>
          </div>

          <div
            v-else-if="sepayCheckout?.action_url && sepayCheckout?.fields"
            class="mt-6 flex flex-col items-center justify-center gap-3"
          >
            <p class="text-center text-sm font-semibold text-slate-700">
              Đang chuyển đến cổng thanh toán SePay…
            </p>
            <!-- POST → https://pay*.sepay.vn/v1/checkout/init -->
            <form
              ref="sepayFormRef"
              class="sr-only"
              :action="sepayCheckout.action_url"
              method="POST"
              aria-hidden="true"
            >
              <input
                v-for="(value, name) in sepayCheckout.fields"
                :key="name"
                type="hidden"
                :name="String(name)"
                :value="value"
              />
            </form>
          </div>

          <div v-else class="mt-4">
            <div class="rounded-2xl border border-slate-200 bg-slate-50 p-3">
              <img
                v-if="qrImageUrl"
                :src="qrImageUrl"
                alt="Payment QR"
                class="mx-auto w-full max-w-[260px] rounded-xl bg-white p-2 shadow-sm"
              />
              <div
                v-else
                class="text-center text-sm font-semibold text-slate-700"
              >
                Chưa cấu hình SePay QR (thiếu SEPAY_QR_BANK_CODE /
                SEPAY_QR_ACCOUNT_NUMBER).
              </div>
            </div>

            <div
              class="mt-3 space-y-2 rounded-2xl border border-slate-200 bg-white p-3"
            >
              <div class="flex items-center justify-between gap-3">
                <span
                  class="text-xs font-bold uppercase tracking-wide text-slate-500"
                  >Số tiền</span
                >
                <span class="text-sm font-black text-slate-900">{{
                  amountLabel
                }}</span>
              </div>
              <div class="flex items-center justify-between gap-3">
                <span
                  class="text-xs font-bold uppercase tracking-wide text-slate-500"
                  >Nội dung</span
                >
                <span class="text-sm font-black text-slate-900">{{
                  transferContent
                }}</span>
              </div>
              <div
                v-if="expiresAtLabel"
                class="flex items-center justify-between gap-3"
              >
                <span
                  class="text-xs font-bold uppercase tracking-wide text-slate-500"
                  >Hết hạn</span
                >
                <span class="text-sm font-black text-slate-900">{{
                  expiresAtLabel
                }}</span>
              </div>
            </div>

            <div
              class="mt-3 rounded-2xl border border-dashed border-amber-200 bg-amber-50 px-3 py-2 text-xs font-semibold text-amber-900"
              lang="vi"
            >
              Lưu ý: Vui lòng chuyển đúng <b>nội dung</b> để hệ thống tự xác
              nhận qua webhook SePay.
            </div>
          </div>
        </div>
      </div>
    </Transition>
  </Teleport>
</template>

<script setup>
import { XMarkIcon } from '@heroicons/vue/24/solid';
import { computed, nextTick, ref, watch } from 'vue';

const props = defineProps({
  open: { type: Boolean, default: false },
  loading: { type: Boolean, default: false },
  error: { type: String, default: '' },
  qrImageUrl: { type: String, default: '' },
  /** When set, modal auto-POSTs to SePay checkout (official PG flow). */
  sepayCheckout: { type: Object, default: null },
  amountLabel: { type: String, default: '' },
  transferContent: { type: String, default: '' },
  expiresAtLabel: { type: String, default: '' },
  title: { type: String, default: 'Thanh toán để mở game' },
  subtitle: {
    type: String,
    default:
      'Quét QR để chuyển khoản. Sau khi thanh toán thành công, popup sẽ tự đóng.',
  },
  loadingText: { type: String, default: 'Đang tạo thanh toán SePay...' },
});

const emit = defineEmits(['close']);

const sepayFormRef = ref(null);
const didSubmitSepay = ref(false);

const effectiveSubtitle = computed(() => {
  if (props.sepayCheckout?.action_url) {
    return 'Đang chuyển bạn sang cổng thanh toán SePay…';
  }
  return props.subtitle;
});

watch(
  () => [props.open, props.loading, props.sepayCheckout],
  async ([open, loading, sc]) => {
    if (!open || loading || !sc?.action_url || !sc?.fields) {
      return;
    }
    if (didSubmitSepay.value) {
      return;
    }
    await nextTick();
    didSubmitSepay.value = true;
    sepayFormRef.value?.submit?.();
  },
  { flush: 'post' }
);

watch(
  () => props.open,
  open => {
    if (!open) {
      didSubmitSepay.value = false;
    }
  }
);
</script>
