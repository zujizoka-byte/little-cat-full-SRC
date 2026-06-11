<template>
  <SeoHead
    title="Xác thực tài khoản"
    description="Xác thực email để truy cập Stories."
  />
  <MasterLayout hide-sidebar>
    <div class="max-w-md mx-auto py-12 px-4">
      <div
        class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8"
      >
        <!-- STEP 1: Nhập email để gửi OTP -->
        <template v-if="currentStep === 'email'">
          <div class="text-center mb-6">
            <div
              class="w-14 h-14 mx-auto mb-3 rounded-full bg-blue-50 flex items-center justify-center"
            >
              <svg
                class="w-7 h-7 text-blue-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                />
              </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">
              Xác thực tài khoản của bạn
            </h1>
            <p class="text-sm text-gray-600 mt-1">
              Nhập email để chúng tôi gửi mã OTP xác thực.
            </p>
          </div>

          <form @submit.prevent="submitEmail" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1"
                >Email</label
              >
              <input
                v-model="emailForm.email"
                type="email"
                required
                autocomplete="email"
                placeholder="you@example.com"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p
                v-if="emailForm.errors.email"
                class="mt-1 text-sm text-red-600"
              >
                {{ emailForm.errors.email }}
              </p>
            </div>

            <button
              type="submit"
              :disabled="emailForm.processing"
              class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors disabled:opacity-50"
            >
              <span v-if="emailForm.processing">Đang gửi...</span>
              <span v-else>Xác thực</span>
            </button>
          </form>
        </template>

        <!-- STEP 2: Nhập OTP -->
        <template v-else-if="currentStep === 'otp'">
          <div class="text-center mb-6">
            <div
              class="w-14 h-14 mx-auto mb-3 rounded-full bg-amber-50 flex items-center justify-center"
            >
              <svg
                class="w-7 h-7 text-amber-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 11c0-1.657-1.343-3-3-3s-3 1.343-3 3m6 0v2a3 3 0 11-6 0v-2m6 0H9m9 9V5a2 2 0 00-2-2H4a2 2 0 00-2 2v14a2 2 0 002 2h12a2 2 0 002-2z"
                />
              </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">Nhập mã OTP</h1>
            <p class="text-sm text-gray-600 mt-1">
              Chúng tôi đã gửi mã OTP đến email vui lòng kiểm tra hộp thư và
              nhập mã 6 ký tự để xác thực.
            </p>
          </div>

          <form @submit.prevent="submitOtp" class="space-y-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 mb-1"
                >Mã OTP</label
              >
              <input
                v-model="otpForm.otp"
                inputmode="numeric"
                maxlength="6"
                required
                placeholder="123456"
                class="w-full text-center tracking-[0.5em] text-lg px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
              />
              <p v-if="otpForm.errors.otp" class="mt-1 text-sm text-red-600">
                {{ otpForm.errors.otp }}
              </p>
            </div>

            <button
              type="submit"
              :disabled="otpForm.processing || otpCooldownRemaining > 0"
              class="w-full inline-flex justify-center items-center gap-2 px-4 py-2.5 bg-blue-600 text-white rounded-lg font-semibold hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed"
            >
              <span v-if="otpForm.processing">Đang xác thực...</span>
              <span v-else-if="otpCooldownRemaining > 0">
                Vui lòng chờ {{ otpCooldownRemaining }}s
              </span>
              <span v-else>Xác thực</span>
            </button>

            <button
              type="button"
              class="w-full inline-flex justify-center items-center gap-1 text-sm text-blue-600 hover:text-blue-800"
              @click="goBackToEmail"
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
              Làm lại
            </button>
          </form>
        </template>

        <!-- STEP 3: Đã xác thực OTP, chờ admin kích hoạt -->
        <template v-else-if="currentStep === 'pending_admin'">
          <div class="text-center">
            <div
              class="w-14 h-14 mx-auto mb-3 rounded-full bg-emerald-50 flex items-center justify-center"
            >
              <svg
                class="w-7 h-7 text-emerald-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <h1 class="text-xl font-bold text-gray-900">
              Bạn đã xác nhận đúng email
            </h1>
            <p class="text-xs text-gray-500 mt-3">
              Email đã xác thực:
              <span class="font-semibold text-gray-700">{{
                displayedVerifiedEmail
              }}</span>
            </p>
            <p class="text-xs text-gray-500 mt-2">
              Đây là email bạn sẽ dùng để đăng nhập.
            </p>
            <p class="text-sm text-gray-600 mt-4">
              Tài khoản của bạn đang được kiểm tra thủ công thêm 1 lần nữa vui
              lòng chờ. Xin cảm ơn!
            </p>
            <p class="text-sm text-gray-600 mt-2">
              Hãy chat lên page để được hỗ trợ
              <a
                href="https://www.facebook.com/littlecat.vn"
                target="_blank"
                rel="noopener noreferrer"
                class="text-blue-600 hover:text-blue-800 font-medium underline"
              >
                facebook.com/littlecat.vn
              </a>
            </p>
          </div>
        </template>
      </div>
    </div>
  </MasterLayout>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import MasterLayout from '@/Components/Layouts/MasterLayout.vue';
import SeoHead from '@/Components/SeoHead.vue';

const OTP_COOLDOWN_SECONDS = 15;

const props = defineProps({
  email: {
    type: String,
    default: '',
  },
  // Nếu user đã verify (users.email_verified_at != null) thì server pass email này xuống
  // và frontend sẽ vào thẳng step pending_admin khi mới load trang.
  verifiedEmail: {
    type: String,
    default: null,
  },
});

const displayedVerifiedEmail = ref(props.verifiedEmail || '');

const currentStep = ref(props.verifiedEmail ? 'pending_admin' : 'email');

const emailForm = useForm({
  email: props.email || '',
});

const otpForm = useForm({
  otp: '',
});

// Cooldown 15s sau mỗi lần submit OTP để tránh spam request liên tục.
// Lưu timestamp (ms) thời điểm cooldown kết thúc; tick `nowMs` mỗi giây
// để render countdown reactively. Cooldown vẫn tiếp tục dù user back ra
// step email rồi quay lại — vì state component không bị unmount.
const otpCooldownEndsAt = ref(0);
const nowMs = ref(Date.now());
let cooldownTickerId = null;

const otpCooldownRemaining = computed(() => {
  const diff = otpCooldownEndsAt.value - nowMs.value;
  return diff > 0 ? Math.ceil(diff / 1000) : 0;
});

onMounted(() => {
  cooldownTickerId = window.setInterval(() => {
    nowMs.value = Date.now();
  }, 1000);
});

onBeforeUnmount(() => {
  if (cooldownTickerId !== null) {
    window.clearInterval(cooldownTickerId);
    cooldownTickerId = null;
  }
});

const submitEmail = () => {
  emailForm.post(route('stories-access.verify.send-otp'), {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => {
      currentStep.value = 'otp';
    },
  });
};

const submitOtp = () => {
  if (otpCooldownRemaining.value > 0 || otpForm.processing) {
    return;
  }

  // Bật cooldown ngay khi nhấn submit, không chờ server response —
  // đảm bảo dù response nhanh hay chậm, button vẫn bị khoá đủ 15s.
  otpCooldownEndsAt.value = Date.now() + OTP_COOLDOWN_SECONDS * 1000;

  otpForm.post(route('stories-access.verify.confirm'), {
    preserveScroll: true,
    preserveState: true,
    onSuccess: () => {
      otpForm.reset('otp');
      displayedVerifiedEmail.value = emailForm.email;
      currentStep.value = 'pending_admin';
    },
  });
};

const goBackToEmail = () => {
  otpForm.reset('otp');
  otpForm.clearErrors();
  currentStep.value = 'email';
};
</script>
