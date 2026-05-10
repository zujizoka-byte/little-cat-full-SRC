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
                  Ngay từ những ngày đầu khi đồng hành cùng 2 bạn nhỏ trong việc
                  học tiếng anh tại nhà, đồng thời theo dõi trên các cộng đồng
                  tự học tiếng anh cùng con ở nhà. Mình nhận thấy tài liệu để
                  học trên Youtube, Driver là vô cùng nhiều và có đủ với mọi lứa
                  tuổi, nhưng để tổng hợp và sắp xếp nó thành một lộ trình mong
                  muốn theo đúng thứ mình cần thì cực kỳ khó khăn vì nó quá
                  nhiều. Đặc biệt là nhưng ba mẹ không quá rành về công nghệ thì
                  việc này lại càng khó.
                </p>
                <p>
                  Chưa kể đến sau khi tổng hợp được rồi thì học trên những tài
                  nguyên này sẽ gặp khá nhiều điểm bất cập (ngoại trừ việc học
                  nghe). Mà học tiếng anh thì nghe là chưa đủ, phải nói, phải
                  lặp lại và đỉnh hơn nữa là phải lồng tiếng lại được… Để làm
                  được những việc này, mình thấy nhiều bác phụ huynh phải rất
                  mất công để tìm công cụ, xử lý video và rất nhiều việc nhỏ nhỏ
                  khác nữa.
                </p>
                <p>
                  Đây chính là lý do mà mình tạo ra app Little Cat với mục tiêu,
                  tổng hợp lại những nội dung đã có sẵn (hoàn toàn miễn phí trên
                  youtube), để đưa nó về cùng một màn hình trên app, theo một
                  danh sách và thứ tự nhất định, cùng với đó là xây dựng thêm
                  các tính năng xoay quanh video đó giúp việc học của các con
                  trở nên dễ dàng hơn từ việc luyện nghe, luyện nói, luyện đọc,
                  làm bài Quiz, tất cả những thứ này đều trên một màn hình.
                </p>
                <p>
                  Và thực tế thì mình cũng đã nhận được sự đón nhận từ rất nhiều
                  các bác khi cho con học tại Little Cat, với lý do chính là các
                  con thấy thích thú hơn, nhanh nắm bắt được nội dung video hơn,
                  nhanh lồng tiếng được hơn và quan trọng là các bác tiết kiệm
                  được nhiều thời gian hơn.
                </p>
                <p>
                  Theo quy định của luật bản quyền mới, để đảm bảo duy trì hoạt
                  động lâu dài và phục vụ tốt hơn cho tất cả mọi người về nội
                  dung tiếng anh. Nên tất cả các video bài học mà được tổng hợp
                  từ Youtube sẽ có gắn link Youtube của video đó để mọi người có
                  thể ủng hộ tác giả và tuân thủ luật bản quyền!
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
