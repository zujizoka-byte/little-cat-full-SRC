<template>
  <Transition
    enter-active-class="transition duration-200 ease-out"
    enter-from-class="opacity-0 scale-95"
    enter-to-class="opacity-100 scale-100"
    leave-active-class="transition duration-150 ease-in"
    leave-from-class="opacity-100 scale-100"
    leave-to-class="opacity-0 scale-95"
  >
    <div
      v-if="show"
      class="fixed inset-0 z-[100] flex items-center justify-center bg-black/40 p-4"
      role="dialog"
      aria-modal="true"
      aria-labelledby="bug-report-title"
      @click="closeModal"
    >
      <div
        class="w-full sm:max-w-md bg-white rounded-2xl shadow-2xl transform transition-all max-h-[90vh] flex flex-col"
        @click.stop
      >
        <!-- Header -->
        <div
          class="sticky top-0 bg-gradient-to-r from-red-50/50 to-orange-50/50 border-b border-gray-200 px-4 sm:px-6 py-4 sm:py-5 flex items-center justify-between"
        >
          <div class="flex items-center gap-3">
            <div
              class="w-10 h-10 rounded-lg bg-red-100 flex items-center justify-center flex-shrink-0"
            >
              <svg
                class="w-6 h-6 text-red-600"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 8v4m0 4v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                />
              </svg>
            </div>
            <div>
              <h2
                id="bug-report-title"
                class="text-lg sm:text-xl font-bold text-gray-900"
              >
                Báo cáo lỗi
              </h2>
              <p class="text-xs sm:text-sm text-gray-500">
                Giúp chúng tôi cải thiện dịch vụ
              </p>
            </div>
          </div>
          <button
            @click="closeModal"
            class="flex-shrink-0 w-8 h-8 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition-all flex items-center justify-center"
            aria-label="Đóng"
          >
            <svg
              class="w-5 h-5"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M6 18L18 6M6 6l12 12"
              />
            </svg>
          </button>
        </div>

        <!-- Content -->
        <div
          class="px-4 sm:px-6 py-4 sm:py-5 max-h-[60vh] sm:max-h-[50vh] overflow-y-auto"
        >
          <!-- Thank You Screen -->
          <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
          >
            <div
              v-if="submitted"
              class="flex flex-col items-center justify-center py-8 text-center gap-5"
            >
              <div
                class="w-20 h-20 rounded-full bg-emerald-100 flex items-center justify-center"
              >
                <svg
                  class="w-11 h-11 text-emerald-600"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    stroke-width="2"
                    d="M5 13l4 4L19 7"
                  />
                </svg>
              </div>
              <div class="space-y-2">
                <p class="text-2xl font-bold text-gray-900">Cảm ơn bạn! 🙏</p>
                <p class="text-base text-gray-600 leading-relaxed">
                  Chúng tôi sẽ xem xét và xử lý sớm nhất có thể.
                </p>
              </div>
            </div>
          </Transition>

          <!-- Form -->
          <form
            v-if="!submitted"
            @submit.prevent="submitReport"
            class="space-y-5"
          >
            <!-- Content Field -->
            <div>
              <label
                for="content"
                class="block text-sm font-semibold text-gray-900 mb-2"
              >
                Mô tả chi tiết lỗi
                <span class="text-red-500 ml-1">*</span>
              </label>
              <div class="relative">
                <textarea
                  id="content"
                  v-model="form.content"
                  @focus="isFocused.content = true"
                  @blur="isFocused.content = false"
                  placeholder="VD: Nút play không hoạt động, video bị lag, âm thanh không rõ..."
                  class="w-full px-4 py-3 sm:py-3.5 rounded-xl border-2 transition-all resize-none"
                  :class="[
                    errors.content
                      ? 'border-red-400 bg-red-50/30 focus:ring-red-100'
                      : isFocused.content
                        ? 'border-indigo-400 bg-indigo-50/30 focus:ring-indigo-100'
                        : 'border-gray-300 hover:border-gray-400',
                  ]"
                  rows="5"
                  minlength="10"
                  maxlength="5000"
                  required
                ></textarea>
                <!-- Character counter -->
                <div
                  class="absolute bottom-2 right-3 text-xs sm:text-xs text-gray-500 pointer-events-none"
                >
                  {{ form.content.length }}/5000
                </div>
              </div>
              <!-- Error message -->
              <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0 -translate-y-1"
                enter-to-class="opacity-100 translate-y-0"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100 translate-y-0"
                leave-to-class="opacity-0 -translate-y-1"
              >
                <p
                  v-if="errors.content"
                  class="mt-2 text-sm text-red-600 flex items-center gap-1"
                >
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path
                      fill-rule="evenodd"
                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                      clip-rule="evenodd"
                    />
                  </svg>
                  {{ errors.content?.[0] }}
                </p>
              </Transition>
              <!-- Helper text -->
              <p class="mt-2 text-xs sm:text-xs text-gray-500">
                💡 Mô tả càng chi tiết giúp chúng tôi xử lý nhanh hơn
              </p>
            </div>
          </form>
        </div>
        <div
          class="sticky bottom-0 border-t border-gray-200 bg-white px-4 sm:px-6 py-3 sm:py-4 flex gap-3 rounded-b-2xl sm:rounded-b-2xl"
        >
          <template v-if="submitted">
            <button
              @click="closeModal"
              class="flex-1 px-4 py-2.5 sm:py-3 rounded-lg font-semibold text-white bg-emerald-600 hover:bg-emerald-700 active:scale-95 transition-all text-sm sm:text-base"
            >
              Đóng
            </button>
          </template>
          <template v-else>
            <button
              @click="closeModal"
              class="flex-1 px-4 py-2.5 sm:py-3 rounded-lg font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 active:scale-95 transition-all text-sm sm:text-base"
              :disabled="processing"
            >
              Hủy
            </button>
            <button
              @click="submitReport"
              :disabled="processing || !isFormValid"
              class="flex-1 px-4 py-2.5 sm:py-3 rounded-lg font-semibold text-white bg-red-600 hover:bg-red-700 active:scale-95 transition-all text-sm sm:text-base disabled:opacity-50 disabled:cursor-not-allowed flex items-center justify-center gap-2"
            >
              <svg
                v-if="!processing"
                class="w-5 h-5"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
              >
                <path
                  stroke-linecap="round"
                  stroke-linejoin="round"
                  stroke-width="2"
                  d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"
                />
              </svg>
              <span v-if="processing" class="inline-block animate-spin">↻</span>
              {{ processing ? 'Đang gửi...' : 'Gửi báo cáo' }}
            </button>
          </template>
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import axios from 'axios';

const props = defineProps({
  show: {
    type: Boolean,
    default: false,
  },
  courseId: {
    type: [String, Number],
    required: true,
  },
  lessonId: {
    type: [String, Number],
    default: null,
  },
  screenUrl: {
    type: String,
    default: '',
  },
  courseName: {
    type: String,
    default: 'Khóa học hiện tại',
  },
  lessonName: {
    type: String,
    default: 'Bài học hiện tại',
  },
  questionId: {
    type: [Number, String],
    default: null,
  },
});

const emit = defineEmits(['close', 'submitted']);

const isFocused = ref({ content: false });
const submitted = ref(false);
const processing = ref(false);
const errors = ref({});

const form = ref({
  content: '',
  course_id: null,
  lesson_id: null,
  screen_url: '',
});

watch(
  () => [props.courseId, props.lessonId, props.screenUrl],
  ([cId, lId, sUrl]) => {
    form.value.course_id = cId;
    form.value.lesson_id = lId || null;
    form.value.screen_url = sUrl || '';
  },
  {
    immediate: true,
  }
);

watch(
  () => props.show,
  val => {
    if (val) {
      submitted.value = false;
      errors.value = {};
      form.value.content = '';
    }
  }
);

const isFormValid = computed(() => {
  return form.value.content && form.value.content.trim().length >= 10;
});

const closeModal = () => {
  form.value.content = '';
  isFocused.value.content = false;
  submitted.value = false;
  errors.value = {};
  emit('close');
};

const submitReport = async () => {
  if (!isFormValid.value) return;

  processing.value = true;
  errors.value = {};

  try {
    const payload = {
      content: form.value.content,
      course_id: form.value.course_id,
      lesson_id: form.value.lesson_id,
      screen_url: form.value.screen_url,
    };

    if (props.questionId) {
      payload.question_id = props.questionId;
    }

    await axios.post(route('bug-reports.store'), payload);
    form.value.content = '';
    submitted.value = true;
    emit('submitted', { questionId: props.questionId ?? null });
  } catch (error) {
    if (error.response?.status === 422) {
      errors.value = error.response.data.errors ?? {};
    }
  } finally {
    processing.value = false;
  }
};
</script>
