<template>
  <div>
    <div class="mb-6">
      <RichTextEditor
        ref="richTextEditorRef"
        v-model="questionText"
        placeholder="Nội dung câu hỏi (ví dụ: Chỉnh đồng hồ chỉ 10 giờ 30 phút...)"
      />
    </div>

    <div class="mb-8 p-6 bg-yellow-50 rounded-xl border border-yellow-100">
      <h3 class="text-lg font-medium text-yellow-900 mb-4">
        Cấu hình thời gian đúng
      </h3>

      <div class="flex items-center justify-center gap-4">
        <div class="flex flex-col items-center">
          <label class="text-sm font-medium text-gray-500 mb-1"
            >Giờ (0-11)</label
          >
          <input
            type="number"
            v-model="hour"
            min="0"
            max="11"
            class="w-20 text-center text-2xl font-bold py-3 border border-yellow-300 rounded-lg focus:ring-yellow-500"
            placeholder="10"
          />
        </div>

        <span class="text-4xl font-bold text-gray-400 mt-4">:</span>

        <div class="flex flex-col items-center">
          <label class="text-sm font-medium text-gray-500 mb-1"
            >Phút (0-59)</label
          >
          <input
            type="number"
            v-model="minute"
            min="0"
            max="59"
            class="w-20 text-center text-2xl font-bold py-3 border border-yellow-300 rounded-lg focus:ring-yellow-500"
            placeholder="30"
          />
        </div>
      </div>

      <div class="mt-8 flex justify-center">
        <!-- Simple Clock Preview (Canvas or CSS) -->
        <div
          class="relative w-48 h-48 border-4 border-gray-800 rounded-full bg-white shadow-lg"
        >
          <!-- Center Point -->
          <div
            class="absolute top-1/2 left-1/2 w-3 h-3 bg-gray-800 rounded-full transform -translate-x-1/2 -translate-y-1/2 z-10"
          ></div>

          <!-- Hour Hand -->
          <div
            class="absolute top-1/2 left-1/2 w-1.5 h-12 bg-gray-800 origin-bottom rounded-full transition-transform duration-500 ease-in-out"
            :style="{
              transform: `translate(-50%, -100%) rotate(${hourRotation}deg)`,
            }"
          ></div>

          <!-- Minute Hand -->
          <div
            class="absolute top-1/2 left-1/2 w-1 h-16 bg-red-500 origin-bottom rounded-full transition-transform duration-500 ease-in-out"
            :style="{
              transform: `translate(-50%, -100%) rotate(${minuteRotation}deg)`,
            }"
          ></div>

          <!-- Numbers (Simplified) -->
          <div
            class="absolute top-2 left-1/2 transform -translate-x-1/2 font-bold text-gray-400"
          >
            12
          </div>
          <div
            class="absolute bottom-2 left-1/2 transform -translate-x-1/2 font-bold text-gray-400"
          >
            6
          </div>
          <div
            class="absolute right-2 top-1/2 transform -translate-y-1/2 font-bold text-gray-400"
          >
            3
          </div>
          <div
            class="absolute left-2 top-1/2 transform -translate-y-1/2 font-bold text-gray-400"
          >
            9
          </div>
        </div>
      </div>

      <div class="text-center mt-4 text-gray-600 font-medium">
        Thời gian: {{ String(hour).padStart(2, '0') }}:{{
          String(minute).padStart(2, '0')
        }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import RichTextEditor from '@/Components/RichTextEditor.vue';

const props = defineProps({
  initialData: {
    type: Object,
    default: () => ({}),
  },
});

const questionText = ref('');
const hour = ref(10);
const minute = ref(10);

const hourRotation = computed(() => {
  // Hour hand moves slightly as minutes progress
  return (hour.value % 12) * 30 + (minute.value / 60) * 30;
});

const minuteRotation = computed(() => {
  return minute.value * 6;
});

onMounted(() => {
  if (props.initialData?.question_text)
    questionText.value = props.initialData.question_text;
  if (props.initialData?.correct_answer) {
    // Assuming format { hour: H, minute: M }
    if (props.initialData.correct_answer.hour !== undefined)
      hour.value = props.initialData.correct_answer.hour;
    if (props.initialData.correct_answer.minute !== undefined)
      minute.value = props.initialData.correct_answer.minute;
  }
});

watch(
  () => props.initialData,
  newData => {
    if (newData?.question_text) questionText.value = newData.question_text;
    if (newData?.correct_answer) {
      if (newData.correct_answer.hour !== undefined)
        hour.value = newData.correct_answer.hour;
      if (newData.correct_answer.minute !== undefined)
        minute.value = newData.correct_answer.minute;
    }
  }
);

defineExpose({
  getFormattedData: () => {
    return {
      question_text: questionText.value,
      question_data: {
        type: 'clock_interactive',
        initial_hour: 12, // Default start at 12
        initial_minute: 0,
      },
      correct_answer: {
        hour: parseInt(hour.value),
        minute: parseInt(minute.value),
      },
    };
  },
});
</script>
