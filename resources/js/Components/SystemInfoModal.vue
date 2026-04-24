<template>
  <Transition
    enter-active-class="transition duration-300 ease-out"
    enter-from-class="opacity-0 translate-y-4"
    enter-to-class="opacity-100 translate-y-0"
    leave-active-class="transition duration-200 ease-in"
    leave-from-class="opacity-100 translate-y-0"
    leave-to-class="opacity-0 translate-y-4"
  >
    <div
      v-if="show"
      class="fixed inset-0 z-40 flex items-center justify-center bg-black/20 p-4"
    >
      <div
        class="w-full sm:max-w-sm bg-white rounded-2xl shadow-lg transform transition-all"
        @click.stop
      >
        <!-- Content -->
        <div class="p-6 sm:p-8">
          <div class="flex gap-4">
            <!-- Icon -->
            <div class="flex-shrink-0">
              <div
                class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center"
              >
                <svg
                  class="w-6 h-6 text-blue-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                  />
                </svg>
              </div>
            </div>

            <!-- Message -->
            <div class="flex-1 min-w-0">
              <h3 class="text-xl font-semibold text-gray-900 mb-2">
                Hệ thống đang phát triển
              </h3>
              <p class="text-base text-gray-700 leading-relaxed">
                Chúng tôi đang hoàn thiện để mang lại trải nghiệm học tập tốt
                nhất. Nếu gặp bất kỳ lỗi nào, vui lòng:
              </p>
              <ul class="mt-3 space-y-2 text-base text-gray-700">
                <li class="flex items-start gap-2">
                  <span class="text-blue-600 mt-0.5">•</span>
                  <span>Tham gia nhóm Facebook để nhận hỗ trợ</span>
                </li>
                <li class="flex items-start gap-2">
                  <span class="text-blue-600 mt-0.5">•</span>
                  <span
                    >Sử dụng nút "Báo cáo lỗi" ở dưới video bài học để báo lỗi
                    giúp chúng tôi</span
                  >
                </li>
              </ul>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div
          class="border-t border-gray-100 px-6 sm:px-8 py-4 flex justify-end"
        >
          <button
            @click="closeModal"
            :disabled="countdown > 0"
            class="relative px-5 py-2 text-sm font-medium rounded-lg transition-all overflow-hidden"
            :class="
              countdown > 0
                ? 'text-gray-400 bg-gray-100 cursor-not-allowed'
                : 'text-white bg-blue-600 hover:bg-blue-700 active:scale-95 cursor-pointer'
            "
          >
            <!-- Progress bar background -->
            <span
              v-if="countdown > 0"
              class="absolute inset-0 bg-blue-200 transition-all duration-1000 ease-linear origin-left"
              :style="{
                transform: `scaleX(${(TOTAL_SECONDS - countdown) / TOTAL_SECONDS})`,
              }"
            ></span>
            <span class="relative">
              {{ countdown > 0 ? `Đã hiểu (${countdown}s)` : 'Đã hiểu' }}
            </span>
          </button>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, watch, onBeforeUnmount } from 'vue';

const TOTAL_SECONDS = 6;

const props = defineProps({
  show: {
    type: Boolean,
    default: true,
  },
});

const emit = defineEmits(['close']);

const countdown = ref(TOTAL_SECONDS);
let timer = null;

const startCountdown = () => {
  countdown.value = TOTAL_SECONDS;
  clearInterval(timer);
  timer = setInterval(() => {
    countdown.value--;
    if (countdown.value <= 0) {
      clearInterval(timer);
    }
  }, 1000);
};

watch(
  () => props.show,
  val => {
    if (val) {
      startCountdown();
    } else {
      clearInterval(timer);
    }
  },
  { immediate: true }
);

onBeforeUnmount(() => {
  clearInterval(timer);
});

const closeModal = () => {
  if (countdown.value > 0) return;
  emit('close');
};
</script>
