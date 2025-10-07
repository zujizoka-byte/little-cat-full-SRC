<template>
  <div class="matching-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <!-- Matching Pairs -->
      <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-4xl mx-auto">
        <!-- Left Column -->
        <div class="space-y-4">
          <h4 class="text-lg text-blue-600 mb-4">Cột A</h4>
          <div
            v-for="(item, index) in leftItems"
            :key="`left-${index}`"
            @click="selectLeftItem(index)"
            :class="[
              'p-4 rounded-lg border-2 cursor-pointer transition-all duration-200',
              isLeftItemMatched(index)
                ? getLeftItemMatchColor(index) +
                  ' opacity-60 cursor-not-allowed'
                : selectedLeftIndex === index
                  ? 'border-blue-500 bg-blue-50 text-blue-700 scale-105'
                  : 'border-gray-300 bg-white hover:border-blue-300 hover:scale-102',
            ]"
          >
            {{ item }}
          </div>
        </div>

        <!-- Right Column -->
        <div class="space-y-4">
          <h4 class="text-lg text-green-600 mb-4">Cột B</h4>
          <div
            v-for="(item, index) in rightItems"
            :key="`right-${index}`"
            @click="selectRightItem(index)"
            :class="[
              'p-4 rounded-lg border-2 cursor-pointer transition-all duration-200',
              isRightItemMatched(index)
                ? getRightItemMatchColor(index) +
                  ' opacity-60 cursor-not-allowed'
                : selectedRightIndex === index
                  ? 'border-green-500 bg-green-50 text-green-700 scale-105'
                  : 'border-gray-300 bg-white hover:border-green-300 hover:scale-102',
            ]"
          >
            {{ item }}
          </div>
        </div>
      </div>

      <!-- Matches Display -->
      <div v-if="matches.length > 0" class="mt-8">
        <h4 class="text-lg text-gray-700 mb-4">Các cặp đã nối:</h4>
        <div class="flex flex-wrap justify-center gap-4">
          <div
            v-for="(match, index) in matches"
            :key="index"
            :class="[
              'px-4 py-2 rounded-lg flex items-center gap-2',
              match.color || 'bg-purple-100 text-purple-700',
            ]"
          >
            <span>{{ match.left }}</span>
            <span>↔</span>
            <span>{{ match.right }}</span>
            <button
              @click="removeMatch(index)"
              class="text-red-500 hover:text-red-700 ml-2"
            >
              ✕
            </button>
          </div>
        </div>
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

const selectedLeftIndex = ref(null);
const selectedRightIndex = ref(null);
const matches = ref(props.userAnswer || []);
const matchColors = ref([]);

const questionData = computed(() => {
  return props.question.question_data ? props.question.question_data : {};
});

const leftItems = computed(() => {
  return questionData.value.left_items || ['1', '2', '3', '4'];
});

const rightItems = computed(() => {
  return questionData.value.right_items || ['Một', 'Hai', 'Ba', 'Bốn'];
});

const isLeftItemMatched = index => {
  return matches.value.some(match => match.leftIndex === index);
};

const isRightItemMatched = index => {
  return matches.value.some(match => match.rightIndex === index);
};

const generateRandomColor = () => {
  const colors = [
    'bg-red-100 border-red-500 text-red-700',
    'bg-blue-100 border-blue-500 text-blue-700',
    'bg-green-100 border-green-500 text-green-700',
    'bg-yellow-100 border-yellow-500 text-yellow-700',
    'bg-purple-100 border-purple-500 text-purple-700',
    'bg-pink-100 border-pink-500 text-pink-700',
    'bg-indigo-100 border-indigo-500 text-indigo-700',
    'bg-orange-100 border-orange-500 text-orange-700',
    'bg-teal-100 border-teal-500 text-teal-700',
    'bg-cyan-100 border-cyan-500 text-cyan-700',
  ];
  return colors[Math.floor(Math.random() * colors.length)];
};

const getLeftItemMatchColor = index => {
  const match = matches.value.find(match => match.leftIndex === index);
  return match ? match.color : 'border-green-500 bg-green-100 text-green-700';
};

const getRightItemMatchColor = index => {
  const match = matches.value.find(match => match.rightIndex === index);
  return match ? match.color : 'border-green-500 bg-green-100 text-green-700';
};

const selectLeftItem = index => {
  // Không cho phép chọn item đã được match
  if (isLeftItemMatched(index)) return;

  selectedLeftIndex.value = index;
  selectedRightIndex.value = null;
};

const selectRightItem = index => {
  // Không cho phép chọn item đã được match
  if (isRightItemMatched(index)) return;

  selectedRightIndex.value = index;

  // Tự động tạo match nếu đã chọn cả left và right
  if (selectedLeftIndex.value !== null) {
    createMatch();
  }
};

const createMatch = () => {
  if (selectedLeftIndex.value !== null && selectedRightIndex.value !== null) {
    // Kiểm tra xem match đã tồn tại chưa
    const existingMatch = matches.value.find(
      match =>
        match.leftIndex === selectedLeftIndex.value ||
        match.rightIndex === selectedRightIndex.value
    );

    if (!existingMatch) {
      const matchColor = generateRandomColor();
      const match = {
        left: leftItems.value[selectedLeftIndex.value],
        right: rightItems.value[selectedRightIndex.value],
        leftIndex: selectedLeftIndex.value,
        rightIndex: selectedRightIndex.value,
        color: matchColor,
      };

      matches.value.push(match);
    }

    selectedLeftIndex.value = null;
    selectedRightIndex.value = null;

    emit('answer', props.question.id, matches.value);
  }
};

const removeMatch = index => {
  matches.value.splice(index, 1);
  emit('answer', props.question.id, matches.value);
};

// Watch for external changes to userAnswer
watch(
  () => props.userAnswer,
  newValue => {
    matches.value = newValue || [];
  }
);

// Watch for question changes to reset colors
watch(
  () => props.question,
  () => {
    matches.value = [];
    matchColors.value = [];
  },
  { deep: true }
);
</script>

<style scoped>
.hover\:scale-102:hover {
  transform: scale(1.02);
}
</style>
