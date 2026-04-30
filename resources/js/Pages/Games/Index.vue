<template>
  <SeoHead
    title="Games"
    description="Danh sach tro choi hoc tap giup be luyen tu duy, toan va ky nang tieng Anh moi ngay."
  />
  <MasterLayout hide-sidebar>
    <div class="pb-8 pb-[max(2rem,env(safe-area-inset-bottom))]">
      <div
        class="grid grid-cols-2 gap-2.5 sm:gap-4 md:gap-5 lg:grid-cols-3 lg:gap-6 xl:grid-cols-4"
      >
        <div v-for="game in games" :key="game.id" class="group flex h-full">
          <div
            class="group/card flex h-full min-h-0 flex-col overflow-hidden rounded-lg border border-gray-100 bg-white transition-colors duration-300 hover:border-gray-200 sm:rounded-xl"
          >
            <div
              class="relative h-32 overflow-hidden bg-gradient-to-br from-indigo-50 to-cyan-100 sm:h-40 lg:h-48"
            >
              <img
                v-if="game.image"
                :src="game.image"
                :alt="game.name"
                class="h-full w-full object-cover object-center"
              />
              <div
                v-else
                class="flex h-full w-full items-center justify-center text-4xl"
              >
                🎮
              </div>
            </div>

            <div class="flex min-h-0 flex-1 flex-col p-2 sm:p-3 lg:p-4">
              <h3
                class="line-clamp-2 text-sm leading-snug text-gray-900 transition-colors duration-200 group-hover/card:text-blue-600 sm:text-xl"
              >
                {{ game.name }}
              </h3>

              <div class="mt-auto pt-3">
                <button
                  type="button"
                  class="inline-flex min-h-[40px] w-full items-center justify-center rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition active:scale-[0.98] active:bg-blue-100 sm:min-h-[44px] sm:rounded-xl sm:text-sm"
                  @click="openGame(game)"
                >
                  Play now!
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <ShowConfirmPayment
        :open="showConfirmPayment"
        :product-name="confirmProductName"
        :product-detail="confirmProductDetail"
        :price-label="confirmPriceLabel"
        :can-buy="confirmCanBuy"
        :block-message="confirmBlockMessage"
        :block-link-href="confirmBlockLinkHref"
        :block-link-label="confirmBlockLinkLabel"
        @close="closeConfirmPayment"
        @buy="onConfirmBuy"
      />

      <QrPaymentModal
        :open="showPaymentModal"
        :loading="paymentLoading"
        :error="paymentError"
        :qr-image-url="paymentQrImageUrl"
        :sepay-checkout="paymentSepayCheckout"
        :amount-label="paymentAmountVndLabel"
        :transfer-content="paymentTransferContent"
        :expires-at-label="paymentExpiresAtLabel"
        title="Thanh toán để mở game"
        @close="closePaymentModal"
      />

      <div v-if="games.length === 0" class="py-12 text-center sm:py-20">
        <div
          class="mx-auto max-w-md rounded-2xl border border-gray-100 bg-white px-4 py-10 sm:p-12"
        >
          <div
            class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-gradient-to-br from-indigo-50 to-cyan-100"
          >
            <span class="text-4xl">🎮</span>
          </div>
          <h3 class="mb-2 text-xl font-semibold text-gray-900">
            Chua co game nao
          </h3>
          <p class="text-gray-600">Hay quay lai sau de xem game moi nhe.</p>
        </div>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { computed, ref } from 'vue';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';
import QrPaymentModal from '@/Components/Payments/QrPaymentModal.vue';
import ShowConfirmPayment from '@/Components/Payments/ShowConfirmPayment.vue';

const props = defineProps({
  games: {
    type: Array,
    default: () => [],
  },
});

const selectedGame = ref(null);

const showConfirmPayment = ref(false);
const confirmBlockMessage = ref('');
const confirmBlockLinkHref = ref('');
const confirmBlockLinkLabel = ref('Đăng nhập');

const showPaymentModal = ref(false);
const paymentLoading = ref(false);
const paymentError = ref('');
const paymentSepayCheckout = ref(null);
const paymentQrImageUrl = ref('');
const paymentTransferContent = ref('');
const paymentAmountVnd = ref(0);
const paymentOrderId = ref('');
const paymentExpiresAtIso = ref('');

let paymentPollTimerId = null;
let paymentPollIntervalMs = 5000;

const formatVnd = amount => {
  const n = typeof amount === 'number' ? amount : Number(amount);
  const safe = Number.isFinite(n) ? Math.round(n) : 0;
  return safe.toLocaleString('vi-VN');
};

const confirmProductName = computed(() => {
  const n =
    selectedGame.value && typeof selectedGame.value.name === 'string'
      ? selectedGame.value.name.trim()
      : '';
  return n || 'Game';
});

const confirmProductDetail = computed(() => {
  const slug =
    selectedGame.value && typeof selectedGame.value.slug === 'string'
      ? selectedGame.value.slug.trim()
      : '';
  return slug ? `Mã: ${slug}` : '';
});

const confirmPriceLabel = computed(() => {
  const raw = selectedGame.value?.price ?? 0;
  const n = Number(raw);
  if (Number.isFinite(n) && n > 0) return `${formatVnd(n)} VND`;
  return 'Xác định khi thanh toán';
});

const confirmCanBuy = computed(
  () => !String(confirmBlockMessage.value || '').trim()
);

const paymentAmountVndLabel = computed(() => {
  if (!paymentAmountVnd.value) return '';
  return `${formatVnd(paymentAmountVnd.value)} VND`;
});

const paymentExpiresAtLabel = computed(() => {
  const iso = String(paymentExpiresAtIso.value || '').trim();
  if (!iso) return '';
  const d = new Date(iso);
  if (Number.isNaN(d.getTime())) return '';
  try {
    return d.toLocaleString('vi-VN');
  } catch {
    return iso;
  }
});

function stopPaymentPolling() {
  if (paymentPollTimerId !== null && typeof window !== 'undefined') {
    window.clearInterval(paymentPollTimerId);
  }
  paymentPollTimerId = null;
}

function closePaymentModal() {
  showPaymentModal.value = false;
  paymentLoading.value = false;
  paymentError.value = '';
  paymentSepayCheckout.value = null;
  stopPaymentPolling();
}

function closeConfirmPayment() {
  showConfirmPayment.value = false;
  confirmBlockMessage.value = '';
  confirmBlockLinkHref.value = '';
  confirmBlockLinkLabel.value = 'Đăng nhập';
}

async function pollPaymentUntilPaid() {
  if (typeof window === 'undefined' || !window.axios?.get) return;
  const orderId = String(paymentOrderId.value || '').trim();
  if (!orderId) return;
  try {
    const { data } = await window.axios.get(
      `/api/orders/${encodeURIComponent(orderId)}/status`
    );
    if (data?.status === 'PAID') {
      closePaymentModal();
      const slug = selectedGame.value?.slug;
      if (slug) router.visit(route('games.show', slug));
      return;
    }
    if (data?.status === 'EXPIRED') {
      paymentError.value = 'Đơn thanh toán đã hết hạn. Vui lòng thử lại.';
      stopPaymentPolling();
    }
  } catch (err) {
    // keep polling
  }
}

async function requestGamePayment() {
  const slug = String(selectedGame.value?.slug || '').trim();
  if (!slug || typeof window === 'undefined' || !window.axios?.post) return;

  paymentLoading.value = true;
  paymentError.value = '';
  stopPaymentPolling();

  try {
    const { data } = await window.axios.post('/api/orders/checkout', null, {
      params: {
        type: 'game',
        slug,
        return_to: window.location?.href || '/games',
      },
    });
    paymentOrderId.value = String(data?.order?.id || '');
    paymentSepayCheckout.value = data?.sepay_checkout || null;
    paymentQrImageUrl.value = String(data?.qr?.qr_image_url || '');
    paymentTransferContent.value = String(data?.qr?.transfer_content || '');
    paymentAmountVnd.value = Number(data?.order?.amount || 0);
    paymentExpiresAtIso.value = String(data?.order?.expires_at || '');
    paymentPollIntervalMs = Number(data?.poll_interval_ms || 5000) || 5000;

    paymentLoading.value = false;

    // SePay static QR flow: poll until PAID. Payment Gateway redirects away — no poll.
    if (!data?.sepay_checkout?.action_url) {
      paymentPollTimerId = window.setInterval(
        () => void pollPaymentUntilPaid(),
        Math.max(1500, paymentPollIntervalMs)
      );
      void pollPaymentUntilPaid();
    }
  } catch (err) {
    paymentLoading.value = false;
    paymentError.value =
      err?.response?.data?.message ||
      'Không tạo được mã thanh toán. Vui lòng thử lại.';
  }
}

async function onConfirmBuy() {
  showConfirmPayment.value = false;
  confirmBlockMessage.value = '';
  showPaymentModal.value = true;
  await requestGamePayment();
}

const openGame = async game => {
  selectedGame.value = game || null;
  confirmBlockMessage.value = '';
  confirmBlockLinkHref.value = '';
  paymentError.value = '';

  const slug = String(game?.slug || '').trim();
  if (!slug) return;

  // First try access check (requires auth)
  try {
    if (typeof window !== 'undefined' && window.axios?.get) {
      const { data } = await window.axios.get(
        `/api/games/${encodeURIComponent(slug)}/access`
      );
      if (data?.hasAccess) {
        router.visit(route('games.show', slug));
        return;
      }
    }
  } catch (err) {
    if (err?.response?.status === 401) {
      confirmBlockMessage.value = 'Vui lòng đăng nhập để mua và chơi game này.';
      confirmBlockLinkHref.value = route('login');
      confirmBlockLinkLabel.value = 'Đăng nhập';
    }
  }

  showConfirmPayment.value = true;
};
</script>

<style scoped>
.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
