<template>
  <div class="clock-interactive-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <div
        class="inline-block p-8 bg-white rounded-3xl shadow-xl border border-gray-100"
      >
        <div
          class="relative w-64 h-64 md:w-80 md:h-80 border-8 border-gray-800 rounded-full bg-white shadow-inner mx-auto"
          @mousemove="handleDrag"
          @mouseup="stopDrag"
          @mouseleave="stopDrag"
          @touchmove="handleDrag"
          @touchend="stopDrag"
        >
          <!-- Clock Face Numbers -->
          <div
            v-for="n in 12"
            :key="n"
            class="absolute font-bold text-gray-400 text-xl"
            :style="getNumberStyle(n)"
          >
            {{ n }}
          </div>

          <!-- Center Point -->
          <div
            class="absolute top-1/2 left-1/2 w-4 h-4 bg-gray-800 rounded-full transform -translate-x-1/2 -translate-y-1/2 z-20 shadow-sm"
          ></div>

          <!-- Hour Hand -->
          <div
            class="absolute top-1/2 left-1/2 w-2 h-20 md:h-24 bg-gray-800 origin-bottom rounded-full cursor-pointer hover:bg-gray-600 transition-colors z-10"
            :style="{
              transform: `translate(-50%, -100%) rotate(${hourRotation}deg)`,
            }"
            @mousedown="startDrag('hour')"
            @touchstart.prevent="startDrag('hour')"
          ></div>

          <!-- Minute Hand -->
          <div
            class="absolute top-1/2 left-1/2 w-1.5 h-28 md:h-32 bg-red-500 origin-bottom rounded-full cursor-pointer hover:bg-red-400 transition-colors z-10"
            :style="{
              transform: `translate(-50%, -100%) rotate(${minuteRotation}deg)`,
            }"
            @mousedown="startDrag('minute')"
            @touchstart.prevent="startDrag('minute')"
          ></div>
        </div>

        <!-- Digital Display (Optional helper) -->
        <div
          class="mt-8 bg-gray-100 px-6 py-2 rounded-lg inline-block font-mono text-2xl text-gray-700"
        >
          {{ formatTime(hour, minute) }}
        </div>

        <div class="mt-4 text-sm text-gray-400">
          Kéo kim đồng hồ để chỉnh giờ
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Object, null],
});

const emit = defineEmits(['answer']);

const hour = ref(12);
const minute = ref(0);

const dragging = ref(null); // 'hour' or 'minute'

// Rotations
const hourRotation = computed(
  () => (hour.value % 12) * 30 + (minute.value / 60) * 30
);
const minuteRotation = computed(() => minute.value * 6);

const getNumberStyle = n => {
  return {
    left: '50%',
    top: '50%',
    transform: `rotate(${n * 30}deg) translate(0, -130px) rotate(-${n * 30}deg)`, // -140px based on size
    // Adjust translation based on container size (w-80 is 320px, radius ~160px. -130px puts it inside)
  };
};

const formatTime = (h, m) => {
  return `${String(h).padStart(2, '0')}:${String(m).padStart(2, '0')}`;
};

// Drag Logic (simplified)
const startDrag = hand => {
  dragging.value = hand;
};

const stopDrag = () => {
  if (dragging.value) {
    dragging.value = null;
    emitAnswer();
  }
};

const handleDrag = e => {
  if (!dragging.value) return;

  // Calculate angle from center
  const rect = e.currentTarget.getBoundingClientRect();
  const centerX = rect.width / 2;
  const centerY = rect.height / 2;

  const clientX = e.touches ? e.touches[0].clientX : e.clientX;
  const clientY = e.touches ? e.touches[0].clientY : e.clientY;

  const x = clientX - rect.left - centerX;
  const y = clientY - rect.top - centerY;

  let angle = Math.atan2(y, x) * (180 / Math.PI) + 90;
  if (angle < 0) angle += 360;

  if (dragging.value === 'minute') {
    // Snap to generic minutes (optional)
    minute.value = Math.round(angle / 6) % 60;
  } else if (dragging.value === 'hour') {
    // This is rough. For smooth hour hand dragging we usually update minute too or just hour?
    // Let's stick to discrete hours for simplicity if user drags hour hand,
    // OR better: Clock logic is complex.
    // Alternative: Input fields for H/M if drag is too buggy?
    // Let's implement simpler click-to-increment or inputs if drag fails.
    // But for now, simple connection:

    // If hour hand angle is X, hour is X / 30.
    // handle wrap around 12 = 0
    let hVal = Math.floor(angle / 30);
    if (hVal === 0) hVal = 12;
    hour.value = hVal;
  }
};

const emitAnswer = () => {
  emit('answer', props.question.id, { hour: hour.value, minute: minute.value });
};

onMounted(() => {
  if (props.userAnswer) {
    hour.value = props.userAnswer.hour || 12;
    minute.value = props.userAnswer.minute || 0;
  } else {
    // Initial from data
    const data = props.question.question_data || {};
    hour.value = data.initial_hour || 12;
    minute.value = data.initial_minute || 0;
  }
});

watch(
  () => props.userAnswer,
  newVal => {
    if (newVal) {
      hour.value = newVal.hour;
      minute.value = newVal.minute;
    }
  }
);
</script>

<style scoped></style>
