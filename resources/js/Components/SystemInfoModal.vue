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
      class="fixed inset-0 z-40 grid place-items-center bg-black/20 p-4 h-[100dvh]"
    >
      <div
        class="w-full sm:max-w-2xl bg-white rounded-2xl shadow-lg transform transition-all max-h-[85dvh] md:max-h-[80dvh] lg:max-h-[90dvh] flex flex-col overflow-hidden"
        @click.stop
      >
        <!-- Content -->
        <div class="p-6 sm:p-8 flex-1 min-h-0 overflow-y-auto">
          <div class="flex gap-4">
            <!-- Message -->
            <div class="flex-1 min-w-0">
              <h3
                class="mb-3 flex items-center gap-2 text-xl font-semibold text-gray-900"
              >
                <svg
                  class="h-6 w-6 flex-shrink-0 text-blue-600"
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
                Thông báo quan trọng nội cho dung tiếng anh
              </h3>
              <div class="space-y-3 text-base text-gray-700 leading-relaxed">
                <p>
                  Từ những ngày đầu đồng hành cùng các con trong việc học tiếng
                  Anh tại nhà, mình nhận thấy tài liệu trên YouTube, Google
                  Drive là vô cùng nhiều và đầy đủ cho mọi lứa tuổi. Tuy nhiên,
                  để tổng hợp và sắp xếp thành lộ trình phù hợp lại cực kỳ khó
                  khăn vì lượng tài nguyên quá lớn.
                </p>
                <p>
                  Hơn nữa, học tiếng Anh không chỉ là luyện nghe mà các con còn
                  phải nói, lặp lại và cao hơn nữa là có thể lồng tiếng được. Để
                  làm được những điều này đòi hỏi nhiều công sức tìm công cụ và
                  xử lý video.
                </p>
                <p>
                  Chính vì vậy, Little Cat được tạo ra với mục tiêu tổng hợp
                  những nội dung đã có sẵn (hoàn toàn miễn phí từ YouTube), đưa
                  tất cả về cùng một màn hình theo một danh sách và thứ tự nhất
                  định, kèm theo các tính năng như: luyện nghe, luyện nói, luyện
                  đọc, làm bài quiz…
                </p>
                <p>
                  Theo quy định luật bản quyền mới, tất cả các video bài học
                  được tổng hợp từ YouTube đều gắn kèm link YouTube gốc để mọi
                  người biết và có thể ủng hộ tác giả, hãy cùng nhau tuân thủ
                  luật bản quyền!
                </p>
              </div>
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
