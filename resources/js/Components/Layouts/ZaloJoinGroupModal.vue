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
      aria-label="Nhóm Zalo"
    >
      <div class="w-full max-w-sm rounded-2xl bg-white p-4 shadow-2xl sm:p-5">
        <div class="space-y-4 text-center max-h-[82dvh] overflow-y-auto pr-1">
          <h3 class="text-lg font-bold text-gray-900">Cộng đồng</h3>
          <p class="text-gray-600">
            Tham gia nhóm Zalo trao đổi kinh nghiệm đồng hành cùng con và được
            hỗ trợ khi có lỗi!
          </p>

          <img
            src="/images/zalo-qr.png"
            alt="Fake QR Zalo"
            class="mx-auto h-44 w-44 rounded-xl border border-gray-200 object-cover sm:h-52 sm:w-52"
          />

          <p class="text-sm text-gray-600">
            <a
              href="https://zalo.me/g/9si7lpnzaqyeomgg2qj5"
              target="_blank"
              rel="noopener noreferrer"
              class="font-semibold text-sky-600 underline underline-offset-2 transition hover:text-sky-500"
            >
              Join nhóm bằng link nhóm!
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

  <button
    v-if="showReopenButton"
    type="button"
    class="fixed left-4 z-[80] inline-flex items-center justify-center bg-transparent p-0 transition hover:scale-105 focus:outline-none sm:left-5"
    style="bottom: max(1rem, env(safe-area-inset-bottom))"
    aria-label="Mo lai modal tham gia nhom Zalo"
    @click="openJoinModal"
  >
    <img
      src="/images/thongbao.png"
      alt="Thong bao"
      class="h-16 w-16 rounded-xl object-contain sm:h-20 sm:w-20"
    />
  </button>
</template>

<script setup>
import { ref, onMounted, onBeforeUnmount } from 'vue';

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
    localStorage.setItem('zaloJoinModalClosed', 'true');
  }
};

onMounted(() => {
  if (typeof window !== 'undefined') {
    hasJoinedZaloGroup.value =
      localStorage.getItem('zaloGroupJoined') === 'true';
    hasClosedJoinModal.value =
      localStorage.getItem('zaloJoinModalClosed') === 'true';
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
