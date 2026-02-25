<template>
  <div class="sort-numbers-question">
    <div class="text-center mb-8">
      <h3
        class="text-2xl text-gray-800 mb-6"
        v-html="question.question_text"
      ></h3>

      <p class="text-gray-500 mb-4 italic">
        Sắp xếp các số theo thứ tự:
        <span class="font-bold text-blue-600">{{ sortOrderText }}</span>
      </p>

      <div class="max-w-4xl mx-auto flex justify-center">
        <VueDraggable
          v-model="list"
          :animation="150"
          ghostClass="ghost"
          class="flex flex-wrap gap-4 justify-center"
          @end="updateAnswer"
        >
          <div
            v-for="item in list"
            :key="item.id"
            class="w-20 h-20 flex items-center justify-center bg-white rounded-xl border-2 border-indigo-200 shadow-sm cursor-move hover:border-indigo-500 hover:shadow-md transition-all text-2xl font-bold text-indigo-700"
          >
            {{ item.value }}
          </div>
        </VueDraggable>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import { VueDraggable } from 'vue-draggable-plus';

const props = defineProps({
  question: Object,
  userAnswer: [Array, null],
});

const emit = defineEmits(['answer']);

const list = ref([]);

const originalItems = computed(() => {
  return props.question.question_data?.numbers || [];
});

const sortOrder = computed(() => {
  return props.question.question_data?.sort_order || 'asc';
});

const sortOrderText = computed(() => {
  return sortOrder.value === 'asc'
    ? 'Tăng dần (Bé → Lớn)'
    : 'Giảm dần (Lớn → Bé)';
});

onMounted(() => {
  if (props.userAnswer && props.userAnswer.length > 0) {
    // Reconstruct based on values
    const reordered = [];
    const pool = [...originalItems.value];

    props.userAnswer.forEach(val => {
      // val might be number or string, ensure match
      const idx = pool.findIndex(i => i.value == val);
      if (idx !== -1) {
        reordered.push(pool[idx]);
        pool.splice(idx, 1);
      }
    });
    list.value = [...reordered, ...pool];
  } else {
    list.value = shuffle([...originalItems.value]);
  }
});

const shuffle = array => {
  let currentIndex = array.length;
  let randomIndex;
  while (currentIndex > 0) {
    randomIndex = Math.floor(Math.random() * currentIndex);
    currentIndex--;
    [array[currentIndex], array[randomIndex]] = [
      array[randomIndex],
      array[currentIndex],
    ];
  }
  return array;
};

const updateAnswer = () => {
  // Answer is array of values
  const answer = list.value.map(item => parseFloat(item.value));
  emit('answer', props.question.id, answer);
};
</script>

<style scoped>
.ghost {
  opacity: 0.5;
  background: #eef2ff;
  border-style: dashed;
}
</style>
