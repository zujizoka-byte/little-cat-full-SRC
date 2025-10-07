<template>
  <div class="interactive-coloring-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Coloring Instructions -->
      <div class="bg-pink-50 rounded-xl p-8 mb-6">
        <div class="text-lg text-gray-700 mb-6" v-html="instruction"></div>

        <!-- Color Palette -->
        <div class="flex justify-center gap-4 mb-6">
          <button
            v-for="color in colors"
            :key="color.name"
            @click="selectColor(color)"
            :class="[
              'w-12 h-12 rounded-full border-2 transition-all duration-200',
              selectedColor?.name === color.name
                ? 'border-gray-800 scale-110 shadow-lg'
                : 'border-gray-300 hover:scale-105',
            ]"
            :style="{ backgroundColor: color.value }"
            :title="color.name"
          ></button>
        </div>

        <!-- Coloring Area -->
        <div class="grid grid-cols-2 gap-4 max-w-md mx-auto">
          <div
            v-for="(item, index) in coloringItems"
            :key="index"
            @click="colorItem(index)"
            :class="[
              'w-20 h-20 rounded-lg border-2 cursor-pointer transition-all duration-200 flex items-center justify-center text-2xl',
              item.color
                ? 'border-gray-400'
                : 'border-gray-300 hover:border-pink-300',
            ]"
            :style="{ backgroundColor: item.color || '#f3f4f6' }"
          >
            {{ item.text }}
          </div>
        </div>
      </div>

      <!-- Answer Display -->
      <div v-if="coloredItems.length > 0" class="mt-6">
        <div class="text-lg text-gray-700">
          Bạn đã tô màu {{ coloredItems.length }} hình
        </div>
        <button
          @click="clearColoring"
          class="mt-2 px-4 py-2 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors"
        >
          Xóa và tô lại
        </button>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

const selectedColor = ref(null);
const coloringItems = ref(props.userAnswer || []);

const questionData = computed(() => {
  return props.question.question_data ? props.question.question_data : {};
});

const instruction = computed(() => {
  return questionData.value.instruction || 'Hãy tô màu các hình theo yêu cầu';
});

const colors = computed(() => {
  return (
    questionData.value.colors || [
      { name: 'Đỏ', value: '#ef4444' },
      { name: 'Xanh lá', value: '#22c55e' },
      { name: 'Xanh dương', value: '#3b82f6' },
      { name: 'Vàng', value: '#eab308' },
      { name: 'Tím', value: '#a855f7' },
      { name: 'Cam', value: '#f97316' },
    ]
  );
});

const coloredItems = computed(() => {
  return coloringItems.value.filter(item => item.color !== null);
});

const initializeItems = () => {
  if (coloringItems.value.length === 0) {
    coloringItems.value = questionData.value.items || [
      { text: '1', color: null },
      { text: '2', color: null },
      { text: '3', color: null },
      { text: '4', color: null },
    ];
  }
};

const selectColor = color => {
  selectedColor.value = color;
};

const colorItem = index => {
  if (selectedColor.value) {
    coloringItems.value[index].color = selectedColor.value.value;
    emit('answer', props.question.id, coloringItems.value);
  }
};

const clearColoring = () => {
  coloringItems.value.forEach(item => {
    item.color = null;
  });
  emit('answer', props.question.id, coloringItems.value);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    coloringItems.value = newValue || [];
  }
);

// Initialize on mount
import { onMounted } from 'vue';
onMounted(() => {
  initializeItems();
});
</script>

<style scoped>
/* Add any additional styles if needed */
</style>
