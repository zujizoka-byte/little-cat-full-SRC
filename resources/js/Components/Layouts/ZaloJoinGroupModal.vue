<template>
  <Transition
    enter-active-class="transition duration-200 ease-out"
    enter-from-class="opacity-0"
    enter-to-class="opacity-100"
    leave-active-class="transition duration-150 ease-in"
    leave-from-class="opacity-100"
    leave-to-class="opacity-0"
  >
    <div
      v-if="showJoinModal"
      class="fixed inset-0 z-[90] flex items-center justify-center bg-black/60 p-3 sm:p-4"
      role="dialog"
      aria-modal="true"
      aria-label="Nhóm Facebook"
    >
      <div class="w-full max-w-sm rounded-2xl bg-white p-4 shadow-2xl sm:p-5">
        <div class="space-y-4 text-center max-h-[82dvh] overflow-y-auto pr-1">
          <h3 class="text-lg font-bold text-gray-900">Cộng đồng</h3>
          <p class="text-gray-600">
            Tham gia nhóm Facebook để trao đổi kinh nghiệm đồng hành cùng con và
            nhận hỗ trợ khi gặp lỗi.
          </p>

          <div class="rounded-2xl border border-sky-100 bg-sky-50 px-4 py-5">
            <p class="text-sm font-medium text-sky-900">
              Tham gia nhóm Facebook bằng link bên dưới
            </p>
          </div>

          <p class="text-sm text-gray-600">
            <a
              href="https://www.facebook.com/littlecat.vn"
              target="_blank"
              rel="noopener noreferrer"
              class="font-semibold text-sky-600 underline underline-offset-2 transition hover:text-sky-500"
            >
              Chat lên page để được hỗ trợ nhanh hơn
            </a>
          </p>

          <p class="text-sm text-gray-600">
            <a
              href="https://www.facebook.com/share/g/1CN16vPAtb/?mibextid=wwXIfr"
              target="_blank"
              rel="noopener noreferrer"
              class="font-semibold text-sky-600 underline underline-offset-2 transition hover:text-sky-500"
            >
              Tham gia nhóm Facebook
            </a>
          </p>

          <button
            type="button"
            class="inline-flex rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-500 active:scale-[0.99]"
            @click="closeJoinModal"
          >
            Đóng lại
          </button>
        </div>
      </div>
    </div>
  </Transition>

  <div
    v-if="showReopenButton"
    class="fixed right-4 z-[80] flex flex-col items-center gap-1 sm:right-5"
    style="bottom: 35%"
  >
    <a
      href="/guides/"
      target="_blank"
      rel="noopener noreferrer"
      class="inline-flex items-center justify-center rounded-xl bg-sky-500 p-2 shadow transition hover:scale-110"
      aria-label="Hướng dẫn sử dụng"
    >
      <svg
        class="h-5 w-5 text-white"
        viewBox="0 0 24 24"
        fill="none"
        stroke="currentColor"
        stroke-width="2"
      >
        <circle cx="12" cy="12" r="10"></circle>
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M9.09 9a3 3 0 015.82 1c0 2-3 2-3 4"
        ></path>
        <path
          stroke-linecap="round"
          stroke-linejoin="round"
          d="M12 17h.01"
        ></path>
      </svg>
    </a>
    <button
      type="button"
      class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-[#1877F2] p-0 text-white shadow-md transition hover:scale-105 focus:outline-none"
      aria-label="Mo lai modal tham gia nhom Facebook"
      @click="openJoinModal"
    >
      <svg
        class="h-5 w-5"
        viewBox="0 0 24 24"
        fill="currentColor"
        aria-hidden="true"
      >
        <path
          d="M13.5 22v-8.2h2.8l.4-3.2h-3.2V8.5c0-.9.3-1.5 1.6-1.5H17V4.1c-.3 0-1.2-.1-2.4-.1-2.4 0-4 1.5-4 4.2v2.4H8v3.2h2.6V22h2.9Z"
        />
      </svg>
    </button>

    <a
      href="https://www.facebook.com/littlecat.vn"
      target="_blank"
      rel="noopener noreferrer"
      class="inline-flex h-10 w-10 items-center justify-center rounded-xl p-0 text-white shadow-md transition hover:scale-105 focus:outline-none"
      style="background: linear-gradient(135deg, #00c6ff 0%, #0072ff 100%)"
      aria-label="Đến page Facebook LittleCat.vn"
    >
      <svg
        class="h-5 w-5"
        viewBox="0 0 24 24"
        fill="currentColor"
        aria-hidden="true"
      >
        <path
          d="M12 2C6.477 2 2 6.145 2 11.243c0 2.903 1.44 5.49 3.699 7.19V22l3.379-1.854A10.7 10.7 0 0 0 12 20.486c5.523 0 10-4.144 10-9.243S17.523 2 12 2Zm1.02 12.443-2.55-2.72-4.979 2.72 5.479-5.816 2.612 2.72 4.916-2.72-5.478 5.816Z"
        />
      </svg>
    </a>

    <!-- Messenger button removed as requested -->
  </div>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';

const FACEBOOK_GROUP_JOINED_KEY = 'facebookGroupJoined';
const FACEBOOK_JOIN_MODAL_CLOSED_KEY = 'facebookJoinModalClosed';

const showJoinModal = ref(false);
const hasJoinedZaloGroup = ref(false);
const hasClosedJoinModal = ref(false);
const showReopenButton = ref(false);
let joinModalTimer = null;

const openJoinModal = () => {
  if (hasJoinedZaloGroup.value) {
    return;
  }

  showJoinModal.value = true;
  hasClosedJoinModal.value = false;
  showReopenButton.value = false;
};

const closeJoinModal = () => {
  showJoinModal.value = false;
  hasClosedJoinModal.value = true;
  showReopenButton.value = !hasJoinedZaloGroup.value;

  if (typeof window !== 'undefined') {
    localStorage.setItem(FACEBOOK_JOIN_MODAL_CLOSED_KEY, 'true');
  }
};

const openMessengerChat = () => {
  const url = 'https://m.me/littlecat.vn';
  const width = 400;
  const height = 600;
  const left = Math.max(0, (window.screen.width - width) / 2);
  const top = Math.max(0, (window.screen.height - height) / 2);
  const popup = window.open(
    url,
    'messenger_chat',
    `width=${width},height=${height},left=${left},top=${top},resizable=yes,scrollbars=yes`
  );
  if (!popup || popup.closed) {
    window.open(url, '_blank', 'noopener');
  }
};

onMounted(() => {
  if (typeof window !== 'undefined') {
    hasJoinedZaloGroup.value =
      localStorage.getItem(FACEBOOK_GROUP_JOINED_KEY) === 'true';
    hasClosedJoinModal.value =
      localStorage.getItem(FACEBOOK_JOIN_MODAL_CLOSED_KEY) === 'true';
    showReopenButton.value =
      !hasJoinedZaloGroup.value && hasClosedJoinModal.value;

    if (!hasJoinedZaloGroup.value && !hasClosedJoinModal.value) {
      joinModalTimer = window.setTimeout(() => {
        openJoinModal();
      }, 5000);
    }
  }
});

onBeforeUnmount(() => {
  if (joinModalTimer) {
    clearTimeout(joinModalTimer);
    joinModalTimer = null;
  }
});
</script>
