<template>
  <div class="interactive-coloring-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Color Palette -->
      <div
        class="flex justify-center gap-4 mb-8 bg-gray-50 p-4 rounded-xl inline-flex"
      >
        <div class="flex flex-col items-center mr-4">
          <span
            class="text-xs font-bold text-gray-400 uppercase tracking-widest mb-2"
            >Bảng màu</span
          >
          <div class="h-8 w-px bg-gray-300"></div>
        </div>

        <button
          v-for="color in colors"
          :key="color.name"
          @click="selectColor(color)"
          :class="[
            'w-12 h-12 rounded-full border-4 transition-all duration-200 focus:outline-none',
            selectedColor?.value === color.value
              ? 'border-gray-800 scale-110 shadow-lg ring-2 ring-offset-2 ring-gray-300'
              : 'border-white shadow-sm hover:scale-105',
          ]"
          :style="{ backgroundColor: color.value }"
          :title="color.name"
        ></button>
      </div>

      <!-- Coloring Area (Items) -->
      <div
        class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6 max-w-3xl mx-auto"
      >
        <div
          v-for="(item, index) in items"
          :key="index"
          @click="colorItem(index)"
          :class="[
            'aspect-square rounded-2xl border-4 cursor-pointer transition-all duration-200 flex items-center justify-center text-3xl font-bold shadow-sm hover:shadow-md transform active:scale-95',
            item.color
              ? 'border-transparent' // if colored, border matches color or transparent
              : 'border-gray-200 hover:border-blue-200 bg-white',
          ]"
          :style="{
            backgroundColor: item.color || '#ffffff',
            color: item.color ? getContrastColor(item.color) : '#374151',
          }"
        >
          {{ item.text }}
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch, onMounted } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

const selectedColor = ref(null);
const items = ref([]); // Local state of items (text + current color)

const questionData = computed(() => props.question.question_data || {});
const colors = computed(() => questionData.value.colors || []);

// Helper for text contrast
const getContrastColor = hexcolor => {
  if (!hexcolor || hexcolor.length < 7) return '#000000';
  const r = parseInt(hexcolor.substr(1, 2), 16);
  const g = parseInt(hexcolor.substr(3, 2), 16);
  const b = parseInt(hexcolor.substr(5, 2), 16);
  const yiq = (r * 299 + g * 587 + b * 114) / 1000;
  return yiq >= 128 ? 'black' : 'white';
};

const selectColor = color => {
  selectedColor.value = color;
};

const colorItem = index => {
  if (!selectedColor.value) return; // Must select color first

  // Update local state
  items.value[index].color = selectedColor.value.value;

  // Emit full items state as answer
  emit('answer', props.question.id, items.value);
};

onMounted(() => {
  // Init items
  if (props.userAnswer && props.userAnswer.length > 0) {
    items.value = JSON.parse(JSON.stringify(props.userAnswer));
  } else {
    // Init from question_data
    const rawItems = questionData.value.items || [];
    // Ensure structure { text:..., color: null }
    items.value = rawItems.map(i => ({
      text: i.text,
      color: i.color || null,
    }));
  }
});

watch(
  () => props.userAnswer,
  newVal => {
    if (newVal) {
      // items.value = newVal;
    }
  }
);
</script>

<style scoped></style>
